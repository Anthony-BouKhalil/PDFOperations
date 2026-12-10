const loadPdfLib = () => import('pdf-lib');

export function getPdfErrorMessage(error) {
    const message = error instanceof Error ? error.message : 'Something went wrong while processing this PDF.';

    if (/encrypted|password-protected|wrong password|incorrect password|invalid password|password required/i.test(message)) {
        return 'This PDF is already password-protected or encrypted. Unlock it in a trusted PDF reader, then try again.';
    }

    return message;
}

async function loadPdf(file) {
    const { PDFDocument } = await loadPdfLib();
    return PDFDocument.load(await file.arrayBuffer());
}

async function savePdf(document) {
    return new Uint8Array(await document.save());
}

export function parsePageRanges(value, pageCount) {
    const groups = value.split(',').map((part) => part.trim());

    if (!value.trim() || groups.some((group) => !group)) {
        throw new Error('Enter one or more page numbers or ranges, such as 1-3, 5.');
    }

    const seen = new Set();

    return groups.map((group) => {
        const parts = group.split('-').map((part) => part.trim());

        if (parts.length > 2 || parts.some((part) => !/^\d+$/.test(part))) {
            throw new Error(`Invalid page range: ${group}.`);
        }

        const first = Number(parts[0]);
        const last = parts.length === 2 ? Number(parts[1]) : first;

        if (first < 1 || last < first || last > pageCount) {
            throw new Error(`Page range ${group} is outside this PDF's ${pageCount} pages.`);
        }

        const indexes = [];

        for (let page = first; page <= last; page += 1) {
            if (seen.has(page)) {
                throw new Error(`Page ${page} appears more than once in the ranges.`);
            }

            seen.add(page);
            indexes.push(page - 1);
        }

        return indexes;
    });
}

export function parsePageOrder(value, pageCount) {
    const parts = value.split(',').map((part) => part.trim());

    if (!value.trim() || parts.some((part) => !/^\d+$/.test(part))) {
        throw new Error('Enter the page numbers separated by commas, for example 3, 1, 2.');
    }

    const pages = parts.map(Number);

    if (pages.length !== pageCount || new Set(pages).size !== pageCount || pages.some((page) => page < 1 || page > pageCount)) {
        throw new Error(`Enter each page from 1 to ${pageCount} exactly once.`);
    }

    return pages.map((page) => page - 1);
}

export async function mergePdfs(files) {
    if (files.length < 2) {
        throw new Error('Choose at least two PDF files to merge.');
    }

    const { PDFDocument } = await loadPdfLib();
    const merged = await PDFDocument.create();

    for (const file of files) {
        const source = await loadPdf(file);

        for (const page of await merged.copyPages(source, source.getPageIndices())) {
            merged.addPage(page);
        }
    }

    return savePdf(merged);
}

export async function splitPdf(file, ranges) {
    const { PDFDocument } = await loadPdfLib();
    const source = await loadPdf(file);
    const groups = parsePageRanges(ranges, source.getPageCount());
    const outputs = [];

    for (const indexes of groups) {
        const part = await PDFDocument.create();

        for (const page of await part.copyPages(source, indexes)) {
            part.addPage(page);
        }

        outputs.push(await savePdf(part));
    }

    return outputs;
}

export async function watermarkPdf(file, text, size, hexColor) {
    const { PDFDocument, rgb, StandardFonts, degrees } = await loadPdfLib();
    const document = await loadPdf(file);
    const font = await document.embedFont(StandardFonts.HelveticaBold);
    const color = rgb(
        Number.parseInt(hexColor.slice(1, 3), 16) / 255,
        Number.parseInt(hexColor.slice(3, 5), 16) / 255,
        Number.parseInt(hexColor.slice(5, 7), 16) / 255,
    );

    for (const page of document.getPages()) {
        const { width, height } = page.getSize();
        const textWidth = font.widthOfTextAtSize(text, size);

        page.drawText(text, {
            x: Math.max(12, (width - textWidth) / 2),
            y: height / 2,
            size,
            font,
            color,
            opacity: 0.27,
            rotate: degrees(-35),
        });
    }

    return savePdf(document);
}

export async function reorderPdf(file, order) {
    const { PDFDocument } = await loadPdfLib();
    const source = await loadPdf(file);
    const indexes = parsePageOrder(order, source.getPageCount());
    const reordered = await PDFDocument.create();

    for (const page of await reordered.copyPages(source, indexes)) {
        reordered.addPage(page);
    }

    return savePdf(reordered);
}

export async function rotatePdf(file, rotation, pageRanges = '') {
    const { degrees } = await loadPdfLib();
    const document = await loadPdf(file);
    const pages = document.getPages();
    const indexes = pageRanges.trim()
        ? parsePageRanges(pageRanges, pages.length).flat()
        : pages.map((_, index) => index);

    for (const index of indexes) {
        const page = pages[index];
        page.setRotation(degrees((page.getRotation().angle + rotation) % 360));
    }

    return savePdf(document);
}