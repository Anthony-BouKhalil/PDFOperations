<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $description }}">
    <meta name="theme-color" content="#f1f5f9">
    <title>{{ $title }} — Private PDF workspace</title>
    <style>
        :root {
            --paper: #f1f5f9;
            --paper-white: #ffffff;
            --ink: #172033;
            --muted: #64748b;
            --line: #dbe3ee;
            --accent: #2563eb;
            --accent-dark: #1d4ed8;
            --navy: #24334b;
            color-scheme: light;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: var(--ink);
            background: var(--paper);
            font-synthesis: none;
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        * { box-sizing: border-box; }
        body { margin: 0; min-width: 320px; min-height: 100vh; }
        button, input, select { font: inherit; }
        button { cursor: pointer; }
        .site-header { height: 72px; padding: 0 clamp(20px, 6vw, 88px); display: flex; align-items: center; justify-content: space-between; background: var(--paper-white); border-bottom: 1px solid var(--line); }
        .brand { display: inline-flex; align-items: center; gap: 11px; color: var(--ink); text-decoration: none; font-size: 19px; font-weight: 750; letter-spacing: -.7px; }
        .brand-mark { width: 35px; height: 35px; display: grid; place-items: center; border-radius: 2px; color: var(--paper-white); background: var(--accent); font-family: Georgia, 'Times New Roman', serif; font-size: 20px; font-weight: 700; }
        .brand-light { color: var(--muted); font-weight: 500; }
        .privacy-pill { display: inline-flex; align-items: center; gap: 8px; padding: 8px 0 8px 13px; border-left: 1px solid var(--line); color: var(--muted); font-size: 11px; font-weight: 600; }
        .privacy-dot { width: 7px; height: 7px; flex: 0 0 7px; border-radius: 50%; background: #0f9f8f; }
        .page-shell { width: min(1180px, calc(100% - 48px)); margin: 0 auto; padding: 58px 0 64px; }
        .hero { margin: 0 0 37px; }
        .hero-copy-block { max-width: 760px; }
        .eyebrow { color: var(--accent-dark); font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 10px; font-weight: 700; letter-spacing: 1.1px; text-transform: uppercase; }
        .hero h1 { margin: 14px 0; color: var(--ink); font-family: Georgia, 'Times New Roman', serif; font-size: clamp(38px, 5vw, 58px); font-weight: 500; letter-spacing: -2.1px; line-height: 1.04; }
        .hero h1 span { color: var(--accent); font-style: italic; }
        .hero-copy { max-width: 590px; margin: 0; color: var(--muted); font-size: 14px; line-height: 1.75; }
        .workspace { display: grid; grid-template-columns: 225px minmax(0, 1fr); min-height: 525px; overflow: hidden; border: 1px solid #cbd5e1; background: var(--paper-white); }
        .tool-sidebar { padding: 24px 14px; border-right: 1px solid #172033; background: var(--navy); }
        .sidebar-label { margin: 0 10px 12px; color: #cbd5e1; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 9px; font-weight: 700; letter-spacing: 1.2px; }
        .tool-tabs { display: grid; gap: 5px; }
        .tool-tab { display: flex; align-items: center; gap: 11px; width: 100%; padding: 10px; border: 0; border-left: 2px solid transparent; color: #e2e8f0; background: transparent; text-align: left; font-size: 12px; font-weight: 550; transition: background .16s, color .16s; }
        .tool-tab:hover { color: #fff; background: #34445f; }
        .tool-tab[aria-selected="true"] { border-left-color: #60a5fa; color: #fff; background: #34445f; font-weight: 700; }
        .tool-tab-icon { width: 25px; height: 25px; flex: 0 0 25px; display: grid; place-items: center; border: 1px solid #71819a; color: #e2e8f0; font-size: 13px; font-weight: 750; }
        .tool-tab[aria-selected="true"] .tool-tab-icon { border-color: #60a5fa; color: #93c5fd; }
        .sidebar-note { margin: 27px 8px 0; padding: 13px 0 0; border-top: 1px solid #71819a; color: #cbd5e1; font-size: 10px; line-height: 1.6; }
        .sidebar-note strong { display: block; margin-bottom: 4px; color: #fff; font-size: 10px; }
        .tool-main { min-width: 0; padding: clamp(24px, 4.5vw, 42px); }
        .tool-panel[hidden] { display: none; }
        .tool-heading { display: flex; align-items: flex-start; gap: 15px; margin-bottom: 25px; }
        .tool-heading-icon { width: 43px; height: 43px; flex: 0 0 43px; display: grid; place-items: center; border: 1px solid #bfdbfe; color: var(--accent); background: #eff6ff; font-family: Georgia, 'Times New Roman', serif; font-size: 17px; font-weight: 700; }
        .tool-heading h2 { margin: 1px 0 5px; color: var(--ink); font-family: Georgia, 'Times New Roman', serif; font-size: 22px; font-weight: 500; letter-spacing: -.3px; }
        .tool-heading p { margin: 0; color: var(--muted); font-size: 12px; line-height: 1.6; }
        .form-stack { display: grid; gap: 19px; }
        .form-label { display: block; margin-bottom: 8px; color: var(--ink); font-size: 12px; font-weight: 700; }
        .form-hint { display: block; margin-top: 7px; color: var(--muted); font-size: 11px; line-height: 1.5; }
        .text-input, .select-input { width: 100%; min-height: 43px; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 2px; outline: none; color: var(--ink); background: var(--paper-white); font-size: 13px; transition: border-color .15s, box-shadow .15s; }
        .text-input:focus, .select-input:focus { border-color: var(--accent); box-shadow: 0 0 0 2px #dbeafe; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .upload-zone { position: relative; min-height: 132px; display: flex; align-items: center; justify-content: center; gap: 14px; padding: 20px; border: 1px dashed #a8b6c8; background: #f8fafc; text-align: left; cursor: pointer; transition: border-color .15s, background .15s; }
        .upload-zone:hover, .upload-zone.is-dragging { border-color: var(--accent); background: #eff6ff; }
        .upload-input { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; }
        .upload-input:focus-visible ~ .upload-content { outline: 2px solid var(--accent); outline-offset: 7px; }
        .upload-symbol { width: 39px; height: 39px; flex: 0 0 39px; display: grid; place-items: center; border: 1px solid #bfdbfe; color: var(--accent); background: #eff6ff; font-size: 19px; font-weight: 700; }
        .upload-content strong { display: block; margin-bottom: 5px; color: var(--ink); font-size: 13px; }
        .upload-content small { color: var(--muted); font-size: 11px; }
        .file-list { display: grid; gap: 7px; margin: -9px 0 0; padding: 0; list-style: none; }
        .file-list:empty { display: none; }
        .file-list li { display: flex; align-items: center; gap: 9px; min-width: 0; padding: 8px 10px; border: 1px solid #e2e8f0; color: var(--muted); font-size: 11px; }
        .file-list li span:last-child { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .file-type { flex: 0 0 auto; color: var(--accent); font-size: 9px; font-weight: 800; }
        .primary-button { justify-self: start; min-height: 43px; padding: 0 18px; border: 0; color: #fff; background: var(--accent); font-size: 12px; font-weight: 700; transition: background .15s; }
        .primary-button:hover:not(:disabled) { background: var(--accent-dark); }
        .primary-button:disabled { cursor: wait; opacity: .7; }
        .form-status { min-height: 18px; margin: -7px 0 0; color: var(--muted); font-size: 12px; line-height: 1.5; }
        .form-status[data-state="error"] { color: #a3312c; }
        .form-status[data-state="success"] { color: #3e684b; }
        .download-results { display: grid; gap: 8px; }
        .download-results:empty { display: none; }
        .download-link { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 11px 13px; border: 1px solid var(--line); color: var(--accent-dark); background: #f8fafc; text-decoration: none; font-size: 12px; font-weight: 680; }
        .download-link:hover { border-color: var(--accent); background: #eff6ff; }
        .download-link span:last-child { color: var(--muted); font-size: 11px; }
        .security-caption { display: flex; align-items: flex-start; gap: 8px; padding: 11px 12px; border-left: 2px solid #0f9f8f; color: var(--muted); background: #ecfdf5; font-size: 11px; line-height: 1.55; }
        .site-footer { margin-top: 19px; color: var(--muted); text-align: left; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 10px; }

        @media (max-width: 760px) {
            .page-shell { width: min(100% - 32px, 620px); padding-top: 42px; }
            .hero { margin-bottom: 29px; }
            .hero h1 { letter-spacing: -1.6px; }
            .workspace { grid-template-columns: 1fr; }
            .tool-sidebar { padding: 13px 12px 10px; border-right: 0; border-bottom: 1px solid #172033; }
            .sidebar-label, .sidebar-note { display: none; }
            .tool-tabs { display: flex; overflow-x: auto; gap: 6px; }
            .tool-tab { flex: 0 0 auto; width: auto; gap: 7px; padding: 7px 8px; font-size: 10px; }
            .tool-tab-icon { width: 22px; height: 22px; flex-basis: 22px; }
            .tool-main { padding: 25px 20px; }
        }

        @media (max-width: 440px) {
            .site-header { height: 64px; padding: 0 15px; }
            .brand { gap: 8px; font-size: 16px; }
            .privacy-pill { gap: 6px; padding-left: 9px; font-size: 9px; }
            .page-shell { width: calc(100% - 24px); padding-top: 34px; }
            .hero h1 { font-size: 38px; }
            .form-row { grid-template-columns: 1fr; }
            .tool-heading { gap: 11px; }
            .tool-heading-icon { width: 38px; height: 38px; flex-basis: 38px; }
        }
    </style>
    <script type="module" src="./assets/pdf-workspace.js"></script>
</head>
<body>
<header class="site-header">
    <a class="brand" href="./" aria-label="PDF Operations home">
        <span class="brand-mark" aria-hidden="true">P</span>
        <span>paper<span class="brand-light">work</span></span>
    </a>
    <span class="privacy-pill"><span class="privacy-dot" aria-hidden="true"></span>Files stay on your device</span>
</header>

<main class="page-shell">
    <section class="hero" aria-labelledby="page-title">
        <div class="hero-copy-block">
            <span class="eyebrow">{{ $eyebrow }}</span>
            <h1 id="page-title">{{ $headline }}<br><span>{{ $headline_accent }}</span></h1>
            <p class="hero-copy">{{ $description }}</p>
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