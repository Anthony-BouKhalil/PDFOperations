import assert from 'node:assert/strict';
import { readFile } from 'node:fs/promises';
import test from 'node:test';

const template = await readFile(new URL('../../poc/resources/views/layout/default.blade.php', import.meta.url), 'utf8');

test('Cleaver workspace exposes the shared PDF processing hooks for every tool', () => {
    for (const operation of ['merge', 'split', 'protect', 'watermark', 'reorder', 'rotate']) {
        assert.match(template, new RegExp(`data-tool-tab="${operation}"`));
        assert.match(template, new RegExp(`data-tool-panel="${operation}"`));

        const form = template.match(new RegExp(`<form[^>]*data-tool-form="${operation}"[^>]*>([\\s\\S]*?)<\\/form>`));
        assert.ok(form, `Expected a ${operation} form`);

        for (const hook of ['data-pdf-input', 'data-dropzone', 'data-file-list', 'data-form-status', 'data-download-results']) {
            assert.ok(form[1].includes(hook), `Expected ${hook} in the ${operation} form`);
        }
    }

    assert.match(template, /<script type="module" src="\.\/assets\/pdf-workspace\.js"><\/script>/);
});