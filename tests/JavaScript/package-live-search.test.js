import test from 'node:test';
import assert from 'node:assert/strict';
import { initPackageLiveSearch, splitHighlightSegments } from '../../resources/js/package-live-search.js';

test('busca desde el primer dígito, conserva estado e ignora respuestas anteriores', async () => {
    const listeners = {};
    const input = { value: '', addEventListener: (name, fn) => { listeners[name] = fn; } };
    const status = { value: 'received' };
    const form = { action: 'https://kimy.test/packages', querySelector: (selector) => selector.includes('search') ? input : status, addEventListener: (name, fn) => { listeners[name] = fn; }, submit: () => assert.fail('No debe enviar el formulario') };
    const results = { innerHTML: '', setAttribute() {} };
    const documentObject = { querySelector: (selector) => selector.includes('form') ? form : results };
    const urls = [];
    let resolveFirst;
    const fetchObject = (url) => {
        urls.push(url.toString());
        if (urls.length === 1) return new Promise((resolve) => { resolveFirst = resolve; });
        return Promise.resolve({ ok: true, text: async () => 'nuevo' });
    };
    const windowObject = { location: { href: 'https://kimy.test/packages' }, setTimeout, clearTimeout, history: { replaceState() {} }, DOMParser: class { parseFromString(html) { return { querySelector: () => ({ innerHTML: html }) }; } } };
    initPackageLiveSearch({ documentObject, windowObject, fetchObject, debounceMs: 0 });
    input.value = '7';
    listeners.input();
    await new Promise((resolve) => setTimeout(resolve, 10));
    assert.equal(urls[0], 'https://kimy.test/packages?search=7&status=received');
    input.value = '71';
    listeners.input();
    resolveFirst({ ok: true, text: async () => 'antiguo' });
    await new Promise((resolve) => setTimeout(resolve, 10));
    assert.equal(results.innerHTML, 'nuevo');
    assert.equal(urls[1], 'https://kimy.test/packages?search=71&status=received');
});

test('soporta navegación con teclado, Escape, botón limpiar y cambio de estado', async () => {
    const inputListeners = {};
    const statusListeners = {};
    const clearListeners = {};
    const createClassList = (initial = []) => {
        const set = new Set(initial);
        return {
            toggle: (name, force) => (force ? set.add(name) : set.delete(name)),
            add: (name) => set.add(name),
            contains: (name) => set.has(name),
        };
    };

    let focused = false;
    const input = {
        value: '7',
        focus: () => { focused = true; },
        addEventListener: (name, fn) => { inputListeners[name] = fn; },
    };
    const status = {
        value: '',
        addEventListener: (name, fn) => { statusListeners[name] = fn; },
    };
    const clearButton = {
        classList: createClassList(['hidden']),
        addEventListener: (name, fn) => { clearListeners[name] = fn; },
    };
    const spinner = { classList: createClassList(['hidden']) };

    let clickedHref = null;
    const suggestionPanel = { classList: createClassList() };
    const items = [
        { href: '/packages/a', attrs: {}, classList: createClassList(), setAttribute(k, v) { this.attrs[k] = v; }, click() { clickedHref = this.href; } },
        { href: '/packages/b', attrs: {}, classList: createClassList(), setAttribute(k, v) { this.attrs[k] = v; }, click() { clickedHref = this.href; } },
    ];
    const results = {
        innerHTML: '',
        setAttribute() {},
        querySelector: (selector) => (selector.includes('suggestions') ? suggestionPanel : null),
        querySelectorAll: (selector) => (selector.includes('suggestion-item') ? items : []),
        addEventListener() {},
    };
    const form = {
        action: 'https://kimy.test/packages',
        querySelector: (selector) => {
            if (selector.includes('search-clear')) return clearButton;
            if (selector.includes('search-spinner')) return spinner;
            if (selector.includes('search')) return input;
            if (selector.includes('status')) return status;
            return null;
        },
        addEventListener() {},
        submit: () => assert.fail('No debe enviar el formulario'),
    };
    const documentObject = { querySelector: (selector) => (selector.includes('form') ? form : results) };
    const urls = [];
    const fetchObject = (url) => {
        urls.push(url.toString());
        return Promise.resolve({ ok: true, text: async () => 'ok' });
    };
    const windowObject = {
        location: { href: 'https://kimy.test/packages' },
        setTimeout,
        clearTimeout,
        history: { replaceState() {} },
        DOMParser: class { parseFromString(html) { return { querySelector: () => ({ innerHTML: html }) }; } },
    };

    initPackageLiveSearch({ documentObject, windowObject, fetchObject, debounceMs: 0 });

    assert.equal(clearButton.classList.contains('hidden'), false);

    // ArrowDown -> selecciona primero, ArrowDown -> segundo, Enter -> abre segundo
    inputListeners.keydown({ key: 'ArrowDown', preventDefault() {} });
    assert.equal(items[0].attrs['aria-selected'], 'true');
    inputListeners.keydown({ key: 'ArrowDown', preventDefault() {} });
    assert.equal(items[1].attrs['aria-selected'], 'true');
    inputListeners.keydown({ key: 'Enter', preventDefault() {} });
    assert.equal(clickedHref, '/packages/b');

    // Escape -> oculta sugerencias
    inputListeners.keydown({ key: 'Escape', preventDefault() {} });
    assert.equal(suggestionPanel.classList.contains('hidden'), true);

    // Botón limpiar -> borra, mantiene foco y recarga lista completa
    clearListeners.click();
    await new Promise((resolve) => setTimeout(resolve, 10));
    assert.equal(input.value, '');
    assert.equal(focused, true);
    assert.equal(clearButton.classList.contains('hidden'), true);
    assert.equal(urls[0], 'https://kimy.test/packages');

    // Cambio de estado -> filtra automáticamente
    status.value = 'ready_for_pickup';
    statusListeners.change();
    await new Promise((resolve) => setTimeout(resolve, 10));
    assert.equal(urls[1], 'https://kimy.test/packages?status=ready_for_pickup');
});

test('splitHighlightSegments resalta dígitos parciales del celular y códigos KIM sin distinguir mayúsculas', () => {
    assert.deepEqual(splitHighlightSegments('76543210', '765'), [
        { text: '765', match: true },
        { text: '43210', match: false },
    ]);
    assert.deepEqual(splitHighlightSegments('70076501', '765'), [
        { text: '700', match: false },
        { text: '765', match: true },
        { text: '01', match: false },
    ]);
    assert.deepEqual(splitHighlightSegments('KIM-261208-0001', 'kim'), [
        { text: 'KIM', match: true },
        { text: '-261208-0001', match: false },
    ]);
});
