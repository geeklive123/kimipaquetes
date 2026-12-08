const initialized = new WeakSet();

export function splitHighlightSegments(text, query) {
    const source = String(text ?? '');
    const needle = String(query ?? '').trim();
    if (!needle) {
        return [{ text: source, match: false }];
    }

    const lowerSource = source.toLocaleLowerCase();
    const lowerNeedle = needle.toLocaleLowerCase();
    const segments = [];
    let cursor = 0;
    let index = lowerSource.indexOf(lowerNeedle, cursor);

    while (index !== -1) {
        if (index > cursor) {
            segments.push({ text: source.slice(cursor, index), match: false });
        }
        segments.push({ text: source.slice(index, index + needle.length), match: true });
        cursor = index + needle.length;
        index = lowerSource.indexOf(lowerNeedle, cursor);
    }

    if (cursor < source.length) {
        segments.push({ text: source.slice(cursor), match: false });
    }

    return segments.length > 0 ? segments : [{ text: source, match: false }];
}

function applyHighlight(element, query, documentObject) {
    if (!element || typeof documentObject?.createElement !== 'function') return;
    const rawText = element.getAttribute?.('data-raw-text') ?? element.textContent ?? '';
    const segments = splitHighlightSegments(rawText, query);
    element.textContent = '';

    for (const segment of segments) {
        if (segment.match) {
            const mark = documentObject.createElement('mark');
            mark.className = 'rounded bg-[#EDE2F7] px-0.5 font-extrabold text-[#43216D]';
            mark.textContent = segment.text;
            element.appendChild(mark);
        } else {
            element.appendChild(documentObject.createTextNode(segment.text));
        }
    }
}

export function initPackageLiveSearch({ documentObject = document, windowObject = window, fetchObject = window.fetch.bind(window), debounceMs = 220 } = {}) {
    const form = documentObject.querySelector('[data-package-search-form]');
    const results = documentObject.querySelector('[data-package-results]');
    const input = form?.querySelector('[name="search"]');
    const status = form?.querySelector('[name="status"]');
    if (!form || !results || !input || initialized.has(form)) return;
    initialized.add(form);

    const spinner = form.querySelector?.('[data-package-search-spinner]') ?? null;
    const clearButton = form.querySelector?.('[data-package-search-clear]') ?? null;
    const dropdown = form.querySelector?.('[data-package-dropdown]') ?? null;
    const searchField = form.querySelector?.('[data-package-search-field]') ?? null;
    let timer;
    let controller;
    let sequence = 0;
    let activeSuggestionIndex = -1;

    const syncClearButton = () => {
        if (clearButton?.classList) {
            clearButton.classList.toggle('hidden', String(input.value ?? '').trim() === '');
        }
    };

    const setLoading = (isLoading) => {
        results.setAttribute('aria-busy', isLoading ? 'true' : 'false');
        if (spinner?.classList) {
            spinner.classList.toggle('hidden', !isLoading);
        }
        if (dropdown && isLoading && String(input.value ?? '').trim() !== '') {
            dropdown.setAttribute?.('aria-busy', 'true');
            if (dropdown.classList?.contains('hidden')) {
                dropdown.innerHTML = '<div class="flex items-center gap-2.5 px-4 py-3 text-xs font-semibold text-kimy-muted"><span class="inline-block h-3.5 w-3.5 animate-spin rounded-full border-2 border-[#43216D]/25 border-t-[#43216D]"></span><span>Buscando coincidencias…</span></div>';
                dropdown.classList.remove('hidden');
            }
        } else if (dropdown) {
            dropdown.setAttribute?.('aria-busy', 'false');
        }
    };

    const getSuggestionScope = () => {
        if (dropdown && !dropdown.classList?.contains('hidden')) {
            return dropdown;
        }
        return results;
    };

    const getSuggestionItems = () => {
        const scope = getSuggestionScope();
        if (typeof scope?.querySelectorAll !== 'function') return [];
        if (scope === results) {
            const panel = results.querySelector?.('[data-package-suggestions]');
            if (panel?.classList?.contains('hidden')) return [];
        }
        return Array.from(scope.querySelectorAll('[data-package-suggestion-item]'));
    };

    const highlightSuggestion = (nextIndex) => {
        const items = getSuggestionItems();
        if (items.length === 0) {
            activeSuggestionIndex = -1;
            return;
        }
        activeSuggestionIndex = ((nextIndex % items.length) + items.length) % items.length;
        items.forEach((item, index) => {
            const isActive = index === activeSuggestionIndex;
            item.setAttribute('aria-selected', isActive ? 'true' : 'false');
            item.classList?.toggle('bg-[#F2ECF8]', isActive);
            item.classList?.toggle('ring-1', isActive);
            item.classList?.toggle('ring-inset', isActive);
            item.classList?.toggle('ring-[#8251A1]', isActive);
        });
        items[activeSuggestionIndex]?.scrollIntoView?.({ block: 'nearest' });
    };

    const hideSuggestions = () => {
        if (dropdown?.classList) {
            dropdown.classList.add('hidden');
        }
        const panel = results.querySelector?.('[data-package-suggestions]');
        if (panel?.classList) {
            panel.classList.add('hidden');
        }
        input.setAttribute?.('aria-expanded', 'false');
        activeSuggestionIndex = -1;
    };

    const syncDropdownFromResults = (query) => {
        if (!dropdown) return;
        const trimmed = String(query ?? '').trim();
        if (trimmed === '') {
            dropdown.innerHTML = '';
            dropdown.classList?.add('hidden');
            input.setAttribute?.('aria-expanded', 'false');
            activeSuggestionIndex = -1;
            return;
        }

        const source = results.querySelector?.('[data-package-dropdown-source]');
        if (!source) {
            dropdown.innerHTML = '';
            dropdown.classList?.add('hidden');
            input.setAttribute?.('aria-expanded', 'false');
            return;
        }

        dropdown.innerHTML = source.innerHTML;
        if (typeof dropdown.querySelectorAll === 'function') {
            dropdown.querySelectorAll('[data-highlight-target]').forEach((el) => {
                applyHighlight(el, trimmed, documentObject);
            });
        }
        dropdown.classList?.remove('hidden');
        input.setAttribute?.('aria-expanded', 'true');
        activeSuggestionIndex = -1;
    };

    const search = async () => {
        controller?.abort();
        controller = new AbortController();
        const current = ++sequence;
        const query = input.value.trim();
        const url = new URL(form.action, windowObject.location.href);
        if (query) url.searchParams.set('search', query);
        if (status?.value) url.searchParams.set('status', status.value);
        setLoading(true);
        try {
            const response = await fetchObject(url, { credentials: 'same-origin', signal: controller.signal, headers: { Accept: 'text/html' } });
            if (!response.ok) throw new Error('Search failed');
            const html = await response.text();
            if (current !== sequence) return;
            const next = new windowObject.DOMParser().parseFromString(html, 'text/html').querySelector('[data-package-results]');
            if (!next) throw new Error('Search results missing');
            results.innerHTML = next.innerHTML;
            syncDropdownFromResults(query);
            windowObject.history.replaceState({}, '', url.pathname + url.search);
        } catch (error) {
            if (error.name !== 'AbortError' && current === sequence) form.submit();
        } finally {
            if (current === sequence) setLoading(false);
        }
    };

    const triggerImmediateClear = () => {
        windowObject.clearTimeout(timer);
        input.value = '';
        syncClearButton();
        hideSuggestions();
        if (dropdown) dropdown.innerHTML = '';
        input.focus?.();
        search();
    };

    input.addEventListener('input', () => {
        syncClearButton();
        windowObject.clearTimeout(timer);
        // Invalidate an in-flight result immediately, including during debounce.
        controller?.abort();
        sequence++;
        if (input.value.trim() === '') {
            hideSuggestions();
            if (dropdown) dropdown.innerHTML = '';
        }
        timer = windowObject.setTimeout(search, debounceMs);
    });

    input.addEventListener('focus', () => {
        if (dropdown && input.value.trim() !== '' && dropdown.innerHTML.trim() !== '') {
            dropdown.classList?.remove('hidden');
            input.setAttribute?.('aria-expanded', 'true');
        }
    });

    input.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            hideSuggestions();
            return;
        }
        if (event.key === 'ArrowDown') {
            const items = getSuggestionItems();
            if (items.length > 0) {
                event.preventDefault();
                highlightSuggestion(activeSuggestionIndex + 1);
            }
            return;
        }
        if (event.key === 'ArrowUp') {
            const items = getSuggestionItems();
            if (items.length > 0) {
                event.preventDefault();
                highlightSuggestion(activeSuggestionIndex <= 0 ? items.length - 1 : activeSuggestionIndex - 1);
            }
            return;
        }
        if (event.key === 'Enter' && activeSuggestionIndex >= 0) {
            const items = getSuggestionItems();
            const chosen = items[activeSuggestionIndex];
            if (chosen) {
                event.preventDefault();
                if (typeof chosen.click === 'function') {
                    chosen.click();
                } else if (chosen.href && windowObject.location?.assign) {
                    windowObject.location.assign(chosen.href);
                }
            }
        }
    });

    documentObject.addEventListener?.('click', (event) => {
        if (!dropdown || dropdown.classList?.contains('hidden')) return;
        const container = searchField || form;
        if (container && typeof container.contains === 'function' && !container.contains(event.target)) {
            hideSuggestions();
        }
    });

    status?.addEventListener?.('change', () => {
        windowObject.clearTimeout(timer);
        search();
    });

    clearButton?.addEventListener?.('click', triggerImmediateClear);

    results.addEventListener?.('click', (event) => {
        const resetTrigger = event.target?.closest?.('[data-package-search-reset]');
        if (resetTrigger) {
            event.preventDefault();
            triggerImmediateClear();
        }
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        windowObject.clearTimeout(timer);
        search();
    });

    syncClearButton();
    if (String(input.value ?? '').trim() !== '') {
        syncDropdownFromResults(input.value);
    }
}

if (typeof document !== 'undefined' && typeof window.fetch === 'function') initPackageLiveSearch();
