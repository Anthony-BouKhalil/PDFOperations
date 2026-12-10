import assert from 'node:assert/strict';
import { test } from 'node:test';
import { PDFDocument } from 'pdf-lib';
import {
    getPdfErrorMessage,
    mergePdfs,
    parsePageOrder,
    parsePageRanges,
    reorderPdf,
    rotatePdf,
    splitPdf,
    watermarkPdf,
} from '../../resources/js/pdf-engine.js';

async function pdfFile(sizes, name = 'sample.pdf') {
    const document = await PDFDocument.create();
    for (const [width, height] of sizes) {
        document.addPage([width, height]);
    }
    const bytes = await document.save();
    return {
        name,
        arrayBuffer: async () => bytes.buffer.slice(bytes.byteOffset, bytes.byteOffset + bytes.byteLength),
    };
}

async function loadOutput(bytes) {
    return PDFDocument.load(bytes);
}

test('merges pages from multiple PDFs in order', async () => {
    const first = await pdfFile([[100, 100]], 'first.pdf');
    const second = await pdfFile([[200, 100], [300, 100]], 'second.pdf');
    const output = await loadOutput(await mergePdfs([first, second]));

    assert.equal(output.getPageCount(), 3);
    assert.deepEqual(output.getPages().map((page) => page.getWidth()), [100, 200, 300]);
});

test('splits selected page ranges into separate PDFs', async () => {
    const file = await pdfFile([[100, 100], [200, 100], [300, 100]]);
    const outputs = await splitPdf(file, '1-2, 3');
    const counts = await Promise.all(outputs.map(async (bytes) => (await loadOutput(bytes)).getPageCount()));

    assert.deepEqual(counts, [2, 1]);
});

test('reorders every page and rotates only selected pages', async () => {
    const file = await pdfFile([[100, 100], [200, 100], [300, 100]]);
    const reordered = await loadOutput(await reorderPdf(file, '3, 1, 2'));
    assert.deepEqual(reordered.getPages().map((page) => page.getWidth()), [300, 100, 200]);

    const rotated = await loadOutput(await rotatePdf(file, 90, '2'));
    assert.deepEqual(rotated.getPages().map((page) => page.getRotation().angle), [0, 90, 0]);
});

test('adds a watermark to all pages', async () => {
    const file = await pdfFile([[300, 300], [400, 400]]);
    const output = await loadOutput(await watermarkPdf(file, 'INTERNAL', 30, '#555577'));

    assert.equal(output.getPageCount(), 2);
    assert.ok(output.getPages().every((page) => page.node.Contents()));
});

test('rejects invalid page ranges and incomplete page orders', () => {
    assert.throws(() => parsePageRanges('1-4', 3), /outside this PDF/);
    assert.throws(() => parsePageRanges('1-2, 2-3', 3), /appears more than once/);
    assert.throws(() => parsePageOrder('2, 2, 1', 3), /exactly once/);
    assert.deepEqual(parsePageOrder('3, 1, 2', 3), [2, 0, 1]);
});

test('distinguishes password validation errors from encrypted PDF errors', () => {
    assert.equal(getPdfErrorMessage(new Error('The passwords do not match.')), 'The passwords do not match.');
    assert.match(getPdfErrorMessage(new Error('This PDF is encrypted.')), /Unlock it in a trusted PDF reader/);
});