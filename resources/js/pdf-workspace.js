import {
    getPdfErrorMessage,
    mergePdfs,
    reorderPdf,
    rotatePdf,
    splitPdf,
    watermarkPdf,
} from './pdf-engine.js';

const tabs = Array.from(document.querySelectorAll('[data-tool-tab]'));
const panels = Array.from(document.querySelectorAll('[data-tool-panel]'));
const objectUrls = new Set();

for (const tab of tabs) {
    tab.tabIndex = tab.getAttribute('aria-selected') === 'true' ? 0 : -1;
    tab.addEventListener('click', () => {
        for (const item of tabs) {
            item.setAttribute('aria-selected', String(item === tab));
            item.tabIndex = item === tab ? 0 : -1;
        }

        for (const panel of panels) {
            panel.hidden = panel.dataset.toolPanel !== tab.dataset.toolTab;
        }
    });
    tab.addEventListener('keydown', (event) => {
        const index = tabs.indexOf(tab);
        let nextIndex;

        if (event.key === 'ArrowRight' || event.key === 'ArrowDown') {
            nextIndex = (index + 1) % tabs.length;
        } else if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') {
            nextIndex = (index - 1 + tabs.length) % tabs.length;
        } else if (event.key === 'Home') {
            nextIndex = 0;
        } else if (event.key === 'End') {
            nextIndex = tabs.length - 1;
        } else {
            return;
        }

        event.preventDefault();
        tabs[nextIndex].focus();
        tabs[nextIndex].click();
    });
}

function safeFilename(filename) {
    return filename
        .replace(/\.pdf$/i, '')
        .normalize('NFKD')
        .replace(/[^a-zA-Z0-9_-]+/g, '-')
        .replace(/^-+|-+$/g, '') || 'document';
}

function updateFileList(form) {
    const input = form.querySelector('[data-pdf-input]');
    const list = form.querySelector('[data-file-list]');
    list.replaceChildren();

    for (const file of Array.from(input.files || [])) {
        const item = document.createElement('li');
        const type = document.createElement('span');
        const name = document.createElement('span');
        type.className = 'file-type';
        type.textContent = 'PDF';
        name.textContent = file.name;
        item.append(type, name);
        list.append(item);
    }
}

function clearDownloads(form) {
    const results = form.querySelector('[data-download-results]');

    for (const link of results.querySelectorAll('a[data-object-url]')) {
        URL.revokeObjectURL(link.href);
        objectUrls.delete(link.href);
    }

    results.replaceChildren();
}

function displayDownloads(form, outputs) {
    const results = form.querySelector('[data-download-results]');

    for (const output of outputs) {
        const link = document.createElement('a');
        const label = document.createElement('span');
        const action = document.createElement('span');
        const url = URL.createObjectURL(new Blob([output.bytes], { type: 'application/pdf' }));
        link.className = 'download-link';
        link.href = url;
        link.download = output.name;
        link.dataset.objectUrl = '';
        label.textContent = output.name;
        action.textContent = 'Download ↓';
        link.append(label, action);
        results.append(link);
        objectUrls.add(url);
    }
}

function protectPdf(file, password) {
    return new Promise(async (resolve, reject) => {
        let worker;

        try {
            const bytes = await file.arrayBuffer();
            worker = new Worker(new URL('./qpdf.worker.js', import.meta.url), { type: 'module' });
            worker.addEventListener('message', ({ data }) => {
                worker.terminate();
                if (data.error) {
                    reject(new Error(data.error));
                } else {
                    resolve(new Uint8Array(data.bytes));
                }
            }, { once: true });
            worker.addEventListener('error', () => {
                worker.terminate();
                reject(new Error('Could not start the local PDF encryption engine. Try again in a modern browser.'));
            }, { once: true });
            worker.postMessage({ bytes, password }, [bytes]);
        } catch (error) {
            worker?.terminate();
            reject(error);
        }
    });
}

async function prepareReorder(form, file) {
    const order = form.querySelector('[data-page-order]');
    const hint = form.querySelector('[data-page-order-hint]');

    if (!file) {
        order.value = '';
        hint.textContent = 'Select a PDF and the current page order will be filled in automatically. Reorder the numbers; include each page exactly once.';
        return;
    }

    try {
        const { PDFDocument } = await import('pdf-lib');
        const document = await PDFDocument.load(await file.arrayBuffer());
        const pageCount = document.getPageCount();
        order.value = Array.from({ length: pageCount }, (_, index) => index + 1).join(', ');
        hint.textContent = `${pageCount} page${pageCount === 1 ? '' : 's'} loaded. Enter all page numbers exactly once in the order you want.`;
    } catch (error) {
        order.value = '';
        hint.textContent = getPdfErrorMessage(error);
    }
}

for (const form of document.querySelectorAll('[data-tool-form]')) {
    const input = form.querySelector('[data-pdf-input]');
    const dropzone = form.querySelector('[data-dropzone]');

    input.addEventListener('change', () => {
        updateFileList(form);
        if (form.dataset.toolForm === 'reorder') {
            prepareReorder(form, input.files[0]);
        }
    });

    for (const eventName of ['dragenter', 'dragover']) {
        dropzone.addEventListener(eventName, (event) => {
            event.preventDefault();
            dropzone.classList.add('is-dragging');
        });
    }

    for (const eventName of ['dragleave', 'drop']) {
        dropzone.addEventListener(eventName, (event) => {
            event.preventDefault();
            dropzone.classList.remove('is-dragging');
        });
    }

    dropzone.addEventListener('drop', (event) => {
        const files = Array.from(event.dataTransfer.files).filter((file) => file.name.toLowerCase().endsWith('.pdf') || file.type === 'application/pdf');
        const transfer = new DataTransfer();
        for (const file of input.multiple ? files : files.slice(0, 1)) {
            transfer.items.add(file);
        }
        input.files = transfer.files;
        input.dispatchEvent(new Event('change', { bubbles: true }));
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const status = form.querySelector('[data-form-status]');
        const button = form.querySelector('[type="submit"]');
        const files = Array.from(input.files || []);
        const operation = form.dataset.toolForm;
        clearDownloads(form);
        status.dataset.state = '';

        if (files.length === 0 || (operation === 'merge' && files.length < 2)) {
            status.dataset.state = 'error';
            status.textContent = operation === 'merge' ? 'Choose at least two PDF files.' : 'Choose a PDF to continue.';
            return;
        }

        button.disabled = true;
        button.dataset.originalText = button.textContent;
        button.textContent = operation === 'protect' ? 'Encrypting locally…' : 'Processing…';
        status.textContent = operation === 'protect' ? 'Encrypting your PDF in this browser…' : 'Processing your PDF in this browser…';

        try {
            const file = files[0];
            let outputs;

            if (operation === 'merge') {
                outputs = [{ name: 'merged.pdf', bytes: await mergePdfs(files) }];
            } else if (operation === 'split') {
                const parts = await splitPdf(file, form.querySelector('[data-split-ranges]').value);
                const base = safeFilename(file.name);
                outputs = parts.map((bytes, index) => ({ name: `${base}-part-${index + 1}.pdf`, bytes }));
            } else if (operation === 'protect') {
                const password = form.querySelector('[data-protect-password]').value;
                const confirmation = form.querySelector('[data-protect-confirm]').value;
                if (password !== confirmation) {
                    throw new Error('The passwords do not match.');
                }
                if (password.length < 8) {
                    throw new Error('Use a password with at least 8 characters.');
                }
                outputs = [{ name: `${safeFilename(file.name)}-protected.pdf`, bytes: await protectPdf(file, password) }];
            } else if (operation === 'watermark') {
                const text = form.querySelector('[data-watermark-text]').value.trim();
                const size = Number(form.querySelector('[data-watermark-size]').value);
                if (!text || !Number.isFinite(size) || size < 8 || size > 72) {
                    throw new Error('Enter watermark text and a size from 8 to 72.');
                }
                outputs = [{ name: `${safeFilename(file.name)}-watermarked.pdf`, bytes: await watermarkPdf(file, text, size, form.querySelector('[data-watermark-color]').value) }];
            } else if (operation === 'reorder') {
                outputs = [{ name: `${safeFilename(file.name)}-reordered.pdf`, bytes: await reorderPdf(file, form.querySelector('[data-page-order]').value) }];
            } else {
                const rotation = Number(form.querySelector('[data-rotation-degrees]').value);
                const ranges = form.querySelector('[data-rotation-pages]').value;
                outputs = [{ name: `${safeFilename(file.name)}-rotated.pdf`, bytes: await rotatePdf(file, rotation, ranges) }];
            }

            displayDownloads(form, outputs);
            status.dataset.state = 'success';
            status.textContent = outputs.length === 1 ? 'Your PDF is ready to download.' : `${outputs.length} PDF files are ready to download.`;
        } catch (error) {
            status.dataset.state = 'error';
            status.textContent = getPdfErrorMessage(error);
        } finally {
            if (operation === 'protect') {
                form.querySelector('[data-protect-password]').value = '';
                form.querySelector('[data-protect-confirm]').value = '';
            }
            button.disabled = false;
            button.textContent = button.dataset.originalText;
        }
    });
}

window.addEventListener('pagehide', () => {
    for (const url of objectUrls) {
        URL.revokeObjectURL(url);
    }
});