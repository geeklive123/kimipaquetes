const initializedForms = new WeakSet();

export function buildSellerSearchUrl(baseAction, query) {
    const url = new URL(baseAction, 'http://localhost');
    const trimmed = String(query ?? '').trim();

    if (trimmed !== '') {
        url.searchParams.set('search', trimmed);
    } else {
        url.searchParams.delete('search');
    }

    url.searchParams.delete('page');

    return url.pathname + url.search;
}

export function initSellerLiveSearch({
    documentObject = typeof document !== 'undefined' ? document : null,
    windowObject = typeof window !== 'undefined' ? window : null,
    fetchObject = typeof window !== 'undefined' && typeof window.fetch === 'function' ? window.fetch.bind(window) : null,
    DOMParserClass = typeof DOMParser !== 'undefined' ? DOMParser : null,
    debounceMs = 300,
} = {}) {
    if (!documentObject || !windowObject || !fetchObject) {
        return;
    }

    const form = documentObject.querySelector('[data-seller-live-search-form]');

    if (!form || initializedForms.has(form)) {
        return;
    }

    const input = form.querySelector('[data-seller-live-search-input]');
    const resultsContainer = documentObject.querySelector('[data-sellers-results]');

    if (!input || !resultsContainer) {
        return;
    }

    initializedForms.add(form);

    const spinner = form.querySelector('[data-seller-search-spinner]');
    const clearButton = form.querySelector('[data-seller-search-clear]');
    let debounceTimer = null;
    let activeController = null;
    let requestSequence = 0;
    let lastRequestedQuery = input.value.trim();

    const setLoading = (isLoading) => {
        if (spinner) {
            spinner.classList.toggle('hidden', !isLoading);
        }
        resultsContainer.setAttribute('aria-busy', isLoading ? 'true' : 'false');
    };

    const syncClearButton = () => {
        if (clearButton) {
            clearButton.classList.toggle('hidden', input.value.trim() === '');
        }
    };

    const performSearch = async (rawQuery, { force = false } = {}) => {
        const normalized = String(rawQuery ?? '').trim();

        if (!force && normalized === lastRequestedQuery) {
            return;
        }

        lastRequestedQuery = normalized;

        if (activeController) {
            activeController.abort();
        }

        const currentSeq = ++requestSequence;
        activeController = typeof AbortController !== 'undefined' ? new AbortController() : null;
        const targetUrl = buildSellerSearchUrl(form.getAttribute('action') || '/sellers', normalized);

        setLoading(true);

        try {
            const response = await fetchObject(targetUrl, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    Accept: 'text/html',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                signal: activeController?.signal,
            });

            if (currentSeq !== requestSequence || !response.ok) {
                return;
            }

            const html = await response.text();

            if (currentSeq !== requestSequence) {
                return;
            }

            if (DOMParserClass) {
                const parsed = new DOMParserClass().parseFromString(html, 'text/html');
                const nextResults = parsed.querySelector('[data-sellers-results]');

                if (nextResults) {
                    resultsContainer.innerHTML = nextResults.innerHTML;
                }
            } else {
                resultsContainer.innerHTML = html;
            }

            if (windowObject.history && typeof windowObject.history.replaceState === 'function') {
                windowObject.history.replaceState({}, '', targetUrl);
            }
        } catch (error) {
            if (error?.name === 'AbortError') {
                return;
            }
        } finally {
            if (currentSeq === requestSequence) {
                setLoading(false);
            }
        }
    };

    const scheduleSearch = () => {
        syncClearButton();
        if (debounceTimer !== null) {
            windowObject.clearTimeout(debounceTimer);
        }
        debounceTimer = windowObject.setTimeout(() => {
            debounceTimer = null;
            performSearch(input.value);
        }, debounceMs);
    };

    input.addEventListener('input', scheduleSearch);

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        if (debounceTimer !== null) {
            windowObject.clearTimeout(debounceTimer);
            debounceTimer = null;
        }
        performSearch(input.value, { force: true });
    });

    if (clearButton) {
        clearButton.addEventListener('click', () => {
            input.value = '';
            syncClearButton();
            input.focus();
            if (debounceTimer !== null) {
                windowObject.clearTimeout(debounceTimer);
                debounceTimer = null;
            }
            performSearch('', { force: true });
        });
    }

    resultsContainer.addEventListener('click', (event) => {
        const clearTrigger = event.target?.closest?.('[data-seller-clear-filters]');
        if (clearTrigger) {
            event.preventDefault();
            input.value = '';
            syncClearButton();
            input.focus();
            performSearch('', { force: true });
        }
    });

    syncClearButton();
}

if (typeof document !== 'undefined') {
    initSellerLiveSearch();
}
