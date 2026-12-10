import assert from 'node:assert/strict';
import { test } from 'node:test';
import { decrypt, encrypt, inspect } from '@arshad-shah/qpdf-wasm';
import { PDFDocument } from 'pdf-lib';

test('protects a PDF with an open password and rejects an incorrect password', async () => {
    const source = await PDFDocument.create();
    source.addPage([300, 400]);
    const encrypted = await encrypt(new Uint8Array(await source.save()), {
        userPassword: 'a-strong-user-password',
        ownerPassword: 'a-separate-owner-password',
    });

    assert.equal((await inspect(encrypted.bytes)).needsPassword, true);
    assert.equal((await inspect(encrypted.bytes, 'a-strong-user-password')).needsPassword, false);
    await assert.rejects(inspect(encrypted.bytes, 'incorrect-password'), /password/i);

    const decrypted = await decrypt(encrypted.bytes, 'a-strong-user-password');
    assert.equal((await PDFDocument.load(decrypted.bytes)).getPageCount(), 1);
});