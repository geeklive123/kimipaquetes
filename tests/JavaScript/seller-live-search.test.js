import assert from 'node:assert/strict';
import test from 'node:test';
import { buildSellerSearchUrl, initSellerLiveSearch } from '../../resources/js/seller-live-search.js';

function createClassList(initial = []) {
    const set = new Set(initial);
    return {
        toggle(name, force) {
            if (force === undefined) {
                if (set.has(name)) {
                    set.delete(name);
                } else {
                    set.add(name);
                }
            } else if (force) {
                set.add(name);
            } else {
                set.delete(name);
            }
        },
        contains(name) {
            return set.has(name);
        },
    };
}

function createFakeElement({ value = '', action = '/sellers', classes = [] } = {}) {
    const listeners = new Map();
    const attributes = new Map([['action', action]]);
    let focused = false;

    return {
        value,
        innerHTML: '',
        classList: createClassList(classes),
        get focused() {
            return focused;
        },
        focus() {
            focused = true;
        },
        getAttribute(name) {
            return attributes.get(name) ?? null;
        },
        setAttribute(name, val) {
            attributes.set(name, String(val));
        },
        addEventListener(type, handler) {
            if (!listeners.has(type)) {
                listeners.set(type, []);
            }
            listeners.get(type).push(handler);
        },
        dispatch(type, event = {}) {
            for (const handler of listeners.get(type) ?? []) {
                handler(event);
            }
        },
    };
}

function createHarness({ initialValue = '', action = '/sellers', fetchObject, debounceMs = 15 } = {}) {
    const input = createFakeElement({ value: initialValue });
    const spinner = createFakeElement({ classes: ['hidden'] });
    const clearButton = createFakeElement({ classes: ['hidden'] });
    const resultsContainer = createFakeElement();
    const form = createFakeElement({ action });

    form.querySelector = (selector) => {
        if (selector === '[data-seller-live-search-input]') return input;
        if (selector === '[data-seller-search-spinner]') return spinner;
        if (selector === '[data-seller-search-clear]') return clearButton;
        return null;
    };

    const documentObject = {
        querySelector(selector) {
            if (selector === '[data-seller-live-search-form]') return form;
            if (selector === '[data-sellers-results]') return resultsContainer;
            return null;
        },
    };

    const replacedUrls = [];
    const windowObject = {
        setTimeout: globalThis.setTimeout.bind(globalThis),
        clearTimeout: globalThis.clearTimeout.bind(globalThis),
        history: {
            replaceState(_state, _title, url) {
                replacedUrls.push(url);
            },
        },
    };

    class FakeDOMParser {
        parseFromString(html) {
            const match = html.match(/<div data-sellers-results>([\s\S]*?)<\/div>/);
            return {
                querySelector(selector) {
                    if (selector === '[data-sellers-results]' && match) {
                        return { innerHTML: match[1] };
                    }
                    return null;
                },
            };
        }
    }

    initSellerLiveSearch({
        documentObject,
        windowObject,
        fetchObject,
        DOMParserClass: FakeDOMParser,
        debounceMs,
    });

    return { form, input, spinner, clearButton, resultsContainer, replacedUrls };
}

test('buildSellerSearchUrl sets trimmed search and resets page param', () => {
    assert.equal(buildSellerSearchUrl('/sellers?page=3', '  DEMO A  '), '/sellers?search=DEMO+A');
    assert.equal(buildSellerSearchUrl('/sellers?page=2&search=old', '   '), '/sellers');
    assert.equal(buildSellerSearchUrl('/sellers?status=active&page=4', '70000001'), '/sellers?status=active&search=70000001');
});

test('initSellerLiveSearch debounces rapid typing and updates results without full reload', async () => {
    const calls = [];
    const fetchObject = async (url, options) => {
        calls.push({ url, options });
        return {
            ok: true,
            text: async () => '<html><body><div data-sellers-results>ROWS:DEMO A</div></body></html>',
        };
    };

    const { input, resultsContainer, clearButton, replacedUrls } = createHarness({
        fetchObject,
        debounceMs: 20,
    });

    input.value = 'D';
    input.dispatch('input');
    input.value = 'DE';
    input.dispatch('input');
    input.value = 'DEMO A';
    input.dispatch('input');

    assert.equal(clearButton.classList.contains('hidden'), false);
    assert.equal(calls.length, 0);

    await new Promise((resolve) => setTimeout(resolve, 45));

    assert.equal(calls.length, 1);
    assert.equal(calls[0].url, '/sellers?search=DEMO+A');
    assert.equal(calls[0].options.headers['X-Requested-With'], 'XMLHttpRequest');
    assert.equal(resultsContainer.innerHTML, 'ROWS:DEMO A');
    assert.equal(resultsContainer.getAttribute('aria-busy'), 'false');
    assert.deepEqual(replacedUrls, ['/sellers?search=DEMO+A']);
});

test('initSellerLiveSearch aborts previous request and ignores stale out-of-order response', async () => {
    const signals = [];
    let resolveFirst;
    let resolveSecond;

    const fetchObject = (url, options) => {
        signals.push(options.signal);
        return new Promise((resolve) => {
            if (url.includes('first')) {
                resolveFirst = () =>
                    resolve({
                        ok: true,
                        text: async () => '<div data-sellers-results>STALE</div>',
                    });
            } else {
                resolveSecond = () =>
                    resolve({
                        ok: true,
                        text: async () => '<div data-sellers-results>FRESH</div>',
                    });
            }
        });
    };

    const { input, resultsContainer } = createHarness({
        fetchObject,
        debounceMs: 10,
    });

    input.value = 'first';
    input.dispatch('input');
    await new Promise((resolve) => setTimeout(resolve, 25));

    input.value = 'second';
    input.dispatch('input');
    await new Promise((resolve) => setTimeout(resolve, 25));

    assert.equal(signals.length, 2);
    assert.equal(signals[0].aborted, true);
    assert.equal(signals[1].aborted, false);

    resolveSecond();
    await new Promise((resolve) => setTimeout(resolve, 10));
    assert.equal(resultsContainer.innerHTML, 'FRESH');

    resolveFirst();
    await new Promise((resolve) => setTimeout(resolve, 10));
    assert.equal(resultsContainer.innerHTML, 'FRESH');
});

test('initSellerLiveSearch clear button resets input, keeps focus, and reloads full list', async () => {
    const calls = [];
    const fetchObject = async (url) => {
        calls.push(url);
        return {
            ok: true,
            text: async () => '<div data-sellers-results>ALL_SELLERS</div>',
        };
    };

    const { input, clearButton, resultsContainer, replacedUrls } = createHarness({
        initialValue: 'DEMO A',
        fetchObject,
        debounceMs: 15,
    });

    assert.equal(clearButton.classList.contains('hidden'), false);

    clearButton.dispatch('click');
    await new Promise((resolve) => setTimeout(resolve, 10));

    assert.equal(input.value, '');
    assert.equal(input.focused, true);
    assert.equal(clearButton.classList.contains('hidden'), true);
    assert.deepEqual(calls, ['/sellers']);
    assert.equal(resultsContainer.innerHTML, 'ALL_SELLERS');
    assert.deepEqual(replacedUrls, ['/sellers']);
});

test('initSellerLiveSearch prevents full page submit and triggers live search immediately', async () => {
    const calls = [];
    const fetchObject = async (url) => {
        calls.push(url);
        return {
            ok: true,
            text: async () => '<div data-sellers-results>SUBMITTED</div>',
        };
    };

    const { form, input, resultsContainer } = createHarness({
        fetchObject,
        debounceMs: 500,
    });

    let prevented = false;
    input.value = '70000002';
    form.dispatch('submit', {
        preventDefault() {
            prevented = true;
        },
    });

    await new Promise((resolve) => setTimeout(resolve, 15));

    assert.equal(prevented, true);
    assert.deepEqual(calls, ['/sellers?search=70000002']);
    assert.equal(resultsContainer.innerHTML, 'SUBMITTED');
});
