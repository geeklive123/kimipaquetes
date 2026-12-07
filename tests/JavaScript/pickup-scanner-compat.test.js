import assert from 'node:assert/strict';
import { createRequire } from 'node:module';
import test from 'node:test';

const require = createRequire(import.meta.url);
const { BrowserQRCodeReader } = require('@zxing/browser');
const { BarcodeFormat, BinaryBitmap, HybridBinarizer, QRCodeReader, QRCodeWriter, RGBLuminanceSource } = require('@zxing/library');

test('the installed ZXing decoder reads a pickup QR payload', () => {
    const payload = 'https://example.test/pickup/fictional-token-for-testing';
    const size = 192;
    const matrix = new QRCodeWriter().encode(payload, BarcodeFormat.QR_CODE, size, size, new Map());
    const pixels = new Uint8ClampedArray(size * size);
    for (let y = 0; y < size; y++) {
        for (let x = 0; x < size; x++) {
            pixels[y * size + x] = matrix.get(x, y) ? 0 : 255;
        }
    }

    const bitmap = new BinaryBitmap(new HybridBinarizer(new RGBLuminanceSource(pixels, size, size)));
    assert.equal(new QRCodeReader().decode(bitmap).getText(), payload);
});

test('the scanner sends a detected QR for consultation only once', async (t) => {
    const originalDocument = globalThis.document;
    const originalWindow = globalThis.window;
    const originalDecode = BrowserQRCodeReader.prototype.decodeFromConstraints;
    let callback;
    let submitted = 0;
    let stopped = 0;
    const input = { value: '' };
    const video = {};
    const status = { textContent: '', classList: { toggle() {} } };
    const button = { disabled: false, addEventListener() {} };
    const form = { requestSubmit() { submitted++; } };
    const elements = {
        '[data-scanner-video]': video,
        '[data-scanner-status]': status,
        '[data-scanner-start]': button,
        '[data-scanner-form]': form,
        '[data-scanner-code]': input,
    };
    globalThis.document = { querySelector: () => ({ querySelector: (selector) => elements[selector] }) };
    globalThis.window = { addEventListener() {} };
    BrowserQRCodeReader.prototype.decodeFromConstraints = async (constraints, preview, onResult) => {
        assert.deepEqual(constraints, { video: { facingMode: { ideal: 'environment' } }, audio: false });
        assert.equal(preview, video);
        callback = onResult;
        return { stop() { stopped++; } };
    };
    t.after(() => {
        globalThis.document = originalDocument;
        globalThis.window = originalWindow;
        BrowserQRCodeReader.prototype.decodeFromConstraints = originalDecode;
    });

    await import('../../resources/js/pickup-scanner.js');
    await new Promise((resolve) => setImmediate(resolve));
    assert.equal(typeof callback, 'function');
    callback({ getText: () => 'fictional-qr-token' });
    callback({ getText: () => 'duplicate-token' });
    assert.equal(input.value, 'fictional-qr-token');
    assert.equal(submitted, 1);
    assert.equal(stopped, 1);
});
