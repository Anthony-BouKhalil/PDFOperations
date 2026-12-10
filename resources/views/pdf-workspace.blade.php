<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f4f1e8">
    <title>PDF Studio — private PDF tools</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body>
<header class="site-header">
    <a class="brand" href="{{ route('pdf.home') }}" aria-label="PDF Studio home">
        <span class="brand-mark" aria-hidden="true">P</span>
        <span>paper<span class="brand-light">work</span></span>
    </a>
    <span class="privacy-pill"><span class="privacy-dot" aria-hidden="true"></span> Files stay on your device</span>
</header>

<main class="page-shell">
    <section class="hero" aria-labelledby="page-title">
        <div class="hero-copy-block">
            <span class="eyebrow">A small set of useful PDF tools</span>
            <h1 id="page-title">Six ways to fix a PDF.<br><span>Zero uploads.</span></h1>
            <p class="hero-copy">Merge, split, reorder, rotate, watermark, or password-protect your documents. Everything runs in this browser; your files are never uploaded.</p>
        </div>
    </section>

    <div class="workspace">
        <aside class="tool-sidebar" aria-label="PDF tools">
            <p class="sidebar-label">YOUR TOOLS</p>
            <nav class="tool-tabs" role="tablist" aria-label="Choose a PDF operation">
                <button class="tool-tab" type="button" role="tab" data-tool-tab="merge" aria-controls="panel-merge" aria-selected="true"><span class="tool-tab-icon" aria-hidden="true">＋</span>Merge PDFs</button>
                <button class="tool-tab" type="button" role="tab" data-tool-tab="split" aria-controls="panel-split" aria-selected="false"><span class="tool-tab-icon" aria-hidden="true">↗</span>Split PDF</button>
                <button class="tool-tab" type="button" role="tab" data-tool-tab="protect" aria-controls="panel-protect" aria-selected="false"><span class="tool-tab-icon" aria-hidden="true">▣</span>Password protect</button>
                <button class="tool-tab" type="button" role="tab" data-tool-tab="watermark" aria-controls="panel-watermark" aria-selected="false"><span class="tool-tab-icon" aria-hidden="true">T</span>Add watermark</button>
                <button class="tool-tab" type="button" role="tab" data-tool-tab="reorder" aria-controls="panel-reorder" aria-selected="false"><span class="tool-tab-icon" aria-hidden="true">☷</span>Reorder pages</button>
                <button class="tool-tab" type="button" role="tab" data-tool-tab="rotate" aria-controls="panel-rotate" aria-selected="false"><span class="tool-tab-icon" aria-hidden="true">↻</span>Rotate pages</button>
            </nav>
            <div class="sidebar-note"><strong>Private by design</strong>Your PDFs are processed locally and are not sent to a server.</div>
        </aside>

        <div class="tool-main">
            <section class="tool-panel" id="panel-merge" role="tabpanel" data-tool-panel="merge" aria-labelledby="heading-merge" tabindex="0">
                <div class="tool-heading"><span class="tool-heading-icon" aria-hidden="true">＋</span><div><h2 id="heading-merge">Merge PDFs</h2><p>Combine multiple documents into one PDF in the order you select them.</p></div></div>
                <form class="form-stack" data-tool-form="merge">
                    <label class="upload-zone" data-dropzone>
                        <input class="upload-input" type="file" accept="application/pdf,.pdf" multiple required data-pdf-input aria-label="Choose PDF files to merge">
                        <span class="upload-symbol" aria-hidden="true">↑</span><span class="upload-content"><strong>Drop your PDFs here</strong><small>or click to choose two or more files</small></span>
                    </label>
                    <ul class="file-list" data-file-list aria-live="polite"></ul>
                    <p class="form-hint">Files will be merged in the order shown above. Choose them in your preferred order.</p>
                    <button class="primary-button" type="submit">Merge PDFs</button>
                    <p class="form-status" role="status" aria-live="polite" data-form-status></p>
                    <div class="download-results" data-download-results></div>
                </form>
            </section>

            <section class="tool-panel" id="panel-split" role="tabpanel" data-tool-panel="split" aria-labelledby="heading-split" tabindex="0" hidden>
                <div class="tool-heading"><span class="tool-heading-icon" aria-hidden="true">↗</span><div><h2 id="heading-split">Split a PDF</h2><p>Export page ranges as separate PDF files.</p></div></div>
                <form class="form-stack" data-tool-form="split">
                    <label class="upload-zone" data-dropzone><input class="upload-input" type="file" accept="application/pdf,.pdf" required data-pdf-input aria-label="Choose a PDF to split"><span class="upload-symbol" aria-hidden="true">↑</span><span class="upload-content"><strong>Drop a PDF here</strong><small>or click to choose a file</small></span></label>
                    <ul class="file-list" data-file-list aria-live="polite"></ul>
                    <div><label class="form-label" for="split-ranges">Page ranges</label><input class="text-input" id="split-ranges" type="text" placeholder="1-3, 4, 7-9" required data-split-ranges><span class="form-hint">Each comma-separated range becomes its own PDF. For example, 1-3, 4 creates two files.</span></div>
                    <button class="primary-button" type="submit">Split PDF</button>
                    <p class="form-status" role="status" aria-live="polite" data-form-status></p>
                    <div class="download-results" data-download-results></div>
                </form>
            </section>

            <section class="tool-panel" id="panel-protect" role="tabpanel" data-tool-panel="protect" aria-labelledby="heading-protect" tabindex="0" hidden>
                <div class="tool-heading"><span class="tool-heading-icon" aria-hidden="true">▣</span><div><h2 id="heading-protect">Password protect</h2><p>Encrypt a PDF with strong AES-256 password protection.</p></div></div>
                <form class="form-stack" data-tool-form="protect">
                    <label class="upload-zone" data-dropzone><input class="upload-input" type="file" accept="application/pdf,.pdf" required data-pdf-input aria-label="Choose a PDF to protect"><span class="upload-symbol" aria-hidden="true">↑</span><span class="upload-content"><strong>Drop a PDF here</strong><small>or click to choose a file</small></span></label>
                    <ul class="file-list" data-file-list aria-live="polite"></ul>
                    <div class="form-row"><div><label class="form-label" for="protect-password">Open password</label><input class="text-input" id="protect-password" type="password" autocomplete="new-password" minlength="8" maxlength="128" required data-protect-password><span class="form-hint">Use at least 8 characters.</span></div><div><label class="form-label" for="protect-confirm">Confirm password</label><input class="text-input" id="protect-confirm" type="password" autocomplete="new-password" minlength="8" maxlength="128" required data-protect-confirm></div></div>
                    <div class="security-caption"><span aria-hidden="true">🔒</span><span>Encryption runs in your browser using qpdf WebAssembly. A private owner password is generated locally; neither password nor PDF is uploaded.</span></div>
                    <button class="primary-button" type="submit">Protect PDF</button>
                    <p class="form-status" role="status" aria-live="polite" data-form-status></p>
                    <div class="download-results" data-download-results></div>
                </form>
            </section>

            <section class="tool-panel" id="panel-watermark" role="tabpanel" data-tool-panel="watermark" aria-labelledby="heading-watermark" tabindex="0" hidden>
                <div class="tool-heading"><span class="tool-heading-icon" aria-hidden="true">T</span><div><h2 id="heading-watermark">Add a watermark</h2><p>Stamp custom text across every page of your document.</p></div></div>
                <form class="form-stack" data-tool-form="watermark">
                    <label class="upload-zone" data-dropzone><input class="upload-input" type="file" accept="application/pdf,.pdf" required data-pdf-input aria-label="Choose a PDF to watermark"><span class="upload-symbol" aria-hidden="true">↑</span><span class="upload-content"><strong>Drop a PDF here</strong><small>or click to choose a file</small></span></label>
                    <ul class="file-list" data-file-list aria-live="polite"></ul>
                    <div><label class="form-label" for="watermark-text">Watermark text</label><input class="text-input" id="watermark-text" type="text" maxlength="120" placeholder="DRAFT" required data-watermark-text></div>
                    <div class="form-row"><div><label class="form-label" for="watermark-size">Text size</label><input class="text-input" id="watermark-size" type="number" min="8" max="72" value="36" data-watermark-size></div><div><label class="form-label" for="watermark-color">Text color</label><input class="text-input" id="watermark-color" type="color" value="#73738a" data-watermark-color></div></div>
                    <button class="primary-button" type="submit">Add watermark</button>
                    <p class="form-status" role="status" aria-live="polite" data-form-status></p>
                    <div class="download-results" data-download-results></div>
                </form>
            </section>

            <section class="tool-panel" id="panel-reorder" role="tabpanel" data-tool-panel="reorder" aria-labelledby="heading-reorder" tabindex="0" hidden>
                <div class="tool-heading"><span class="tool-heading-icon" aria-hidden="true">☷</span><div><h2 id="heading-reorder">Reorder pages</h2><p>Enter every page number in the order you want them to appear.</p></div></div>
                <form class="form-stack" data-tool-form="reorder">
                    <label class="upload-zone" data-dropzone><input class="upload-input" type="file" accept="application/pdf,.pdf" required data-pdf-input aria-label="Choose a PDF to reorder"><span class="upload-symbol" aria-hidden="true">↑</span><span class="upload-content"><strong>Drop a PDF here</strong><small>or click to choose a file</small></span></label>
                    <ul class="file-list" data-file-list aria-live="polite"></ul>
                    <div><label class="form-label" for="page-order">New page order</label><input class="text-input" id="page-order" type="text" placeholder="Choose a PDF to load its pages" required data-page-order><span class="form-hint" data-page-order-hint>Select a PDF and the current page order will be filled in automatically. Reorder the numbers; include each page exactly once.</span></div>
                    <button class="primary-button" type="submit">Reorder pages</button>
                    <p class="form-status" role="status" aria-live="polite" data-form-status></p>
                    <div class="download-results" data-download-results></div>
                </form>
            </section>

            <section class="tool-panel" id="panel-rotate" role="tabpanel" data-tool-panel="rotate" aria-labelledby="heading-rotate" tabindex="0" hidden>
                <div class="tool-heading"><span class="tool-heading-icon" aria-hidden="true">↻</span><div><h2 id="heading-rotate">Rotate pages</h2><p>Rotate the entire document or choose specific pages.</p></div></div>
                <form class="form-stack" data-tool-form="rotate">
                    <label class="upload-zone" data-dropzone><input class="upload-input" type="file" accept="application/pdf,.pdf" required data-pdf-input aria-label="Choose a PDF to rotate"><span class="upload-symbol" aria-hidden="true">↑</span><span class="upload-content"><strong>Drop a PDF here</strong><small>or click to choose a file</small></span></label>
                    <ul class="file-list" data-file-list aria-live="polite"></ul>
                    <div class="form-row"><div><label class="form-label" for="rotation-degrees">Rotate by</label><select class="select-input" id="rotation-degrees" data-rotation-degrees><option value="90">90° clockwise</option><option value="180">180°</option><option value="270">270° clockwise</option></select></div><div><label class="form-label" for="rotation-pages">Pages (optional)</label><input class="text-input" id="rotation-pages" type="text" placeholder="All pages" data-rotation-pages></div></div>
                    <span class="form-hint">Page selection accepts ranges like 1-3, 5. Leave blank to rotate every page.</span>
                    <button class="primary-button" type="submit">Rotate PDF</button>
                    <p class="form-status" role="status" aria-live="polite" data-form-status></p>
                    <div class="download-results" data-download-results></div>
                </form>
            </section>
        </div>
    </div>
    <p class="site-footer">Fast, simple PDF tools — your documents stay yours.</p>
</main>
</body>
</html>