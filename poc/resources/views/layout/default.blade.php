<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $description }}">
    <title>{{ $title }} — Private PDF workspace</title>
    <style>
        :root {
            color-scheme: light;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #172033;
            background: #f1f5f9;
            font-synthesis: none;
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
        }

        * { box-sizing: border-box; }
        body { min-width: 320px; min-height: 100vh; margin: 0; }
        header { height: 72px; display: flex; align-items: center; justify-content: space-between; padding: 0 clamp(20px, 6vw, 88px); border-bottom: 1px solid #dbe3ee; background: #fff; }
        .brand { display: flex; align-items: center; gap: 11px; color: #172033; font-size: 17px; font-weight: 750; letter-spacing: -.5px; }
        .brand-mark { width: 35px; height: 35px; display: grid; place-items: center; color: #fff; background: #2563eb; font: 700 20px Georgia, serif; }
        .privacy-pill { display: inline-flex; align-items: center; gap: 8px; color: #64748b; font-size: 11px; font-weight: 650; }
        .privacy-dot { width: 7px; height: 7px; border-radius: 50%; background: #0f9f8f; }
        main { width: min(1120px, calc(100% - 48px)); margin: 0 auto; padding: 78px 0 64px; }
        .hero { display: grid; grid-template-columns: minmax(0, 1fr) minmax(300px, .75fr); align-items: center; gap: clamp(32px, 7vw, 90px); }
        .eyebrow { color: #1d4ed8; font: 700 10px/1.5 ui-monospace, SFMono-Regular, Menlo, monospace; letter-spacing: 1.2px; text-transform: uppercase; }
        h1 { max-width: 620px; margin: 15px 0 17px; color: #172033; font: 500 clamp(42px, 6vw, 68px)/1.02 Georgia, "Times New Roman", serif; letter-spacing: -2px; }
        h1 span { color: #2563eb; font-style: italic; }
        .hero-copy { max-width: 540px; margin: 0; color: #64748b; font-size: 14px; line-height: 1.8; }
        .workspace-card { padding: 22px; border: 1px solid #cbd5e1; background: #fff; box-shadow: 0 18px 45px rgb(23 32 51 / 8%); }
        .workspace-top { display: flex; align-items: center; justify-content: space-between; padding-bottom: 17px; border-bottom: 1px solid #e2e8f0; color: #64748b; font: 700 9px ui-monospace, SFMono-Regular, Menlo, monospace; letter-spacing: .8px; text-transform: uppercase; }
        .workspace-status { display: inline-flex; align-items: center; gap: 6px; color: #0f766e; letter-spacing: 0; text-transform: none; }
        .document { display: flex; align-items: center; gap: 13px; margin: 20px 0; padding: 14px; background: #f8fafc; }
        .document-icon { width: 38px; height: 44px; display: grid; place-items: center; border: 1px solid #bfdbfe; color: #2563eb; background: #eff6ff; font: 700 9px ui-monospace, SFMono-Regular, Menlo, monospace; }
        .document-name { color: #172033; font-size: 12px; font-weight: 700; }
        .document-meta { margin-top: 5px; color: #64748b; font-size: 10px; }
        .workspace-action { display: flex; align-items: center; justify-content: center; min-height: 42px; color: #fff; background: #2563eb; font-size: 11px; font-weight: 700; }
        .feature-heading { margin: 76px 0 18px; font: 500 28px Georgia, "Times New Roman", serif; }
        .features { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); border: 1px solid #dbe3ee; background: #fff; }
        .feature { min-height: 175px; padding: 21px 19px; border-right: 1px solid #dbe3ee; }
        .feature:last-child { border-right: 0; }
        .feature-number { color: #2563eb; font: 700 10px ui-monospace, SFMono-Regular, Menlo, monospace; }
        .feature h3 { margin: 22px 0 8px; font: 600 14px Georgia, "Times New Roman", serif; }
        .feature p { margin: 0; color: #64748b; font-size: 11px; line-height: 1.65; }
        .privacy-note { display: flex; align-items: flex-start; gap: 10px; margin-top: 20px; padding: 14px 16px; border-left: 2px solid #0f9f8f; color: #475569; background: #ecfdf5; font-size: 11px; line-height: 1.6; }
        .privacy-note strong { color: #172033; }
        footer { margin-top: 30px; color: #64748b; font: 10px ui-monospace, SFMono-Regular, Menlo, monospace; }

        @media (max-width: 760px) {
            main { padding-top: 54px; }
            .hero { grid-template-columns: 1fr; }
            .workspace-card { max-width: 480px; }
            .features { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .feature:nth-child(2) { border-right: 0; }
            .feature:nth-child(-n+2) { border-bottom: 1px solid #dbe3ee; }
        }

        @media (max-width: 440px) {
            header { height: 64px; padding: 0 15px; }
            .privacy-pill { gap: 6px; font-size: 9px; }
            main { width: calc(100% - 28px); padding-top: 42px; }
            h1 { font-size: 43px; }
            .feature { min-height: 165px; padding: 16px 13px; }
        }
    </style>
</head>
<body>
    <header>
        <div class="brand"><span class="brand-mark" aria-hidden="true">P</span>PDF Operations</div>
        <div class="privacy-pill"><span class="privacy-dot" aria-hidden="true"></span>Private by design</div>
    </header>
    <main>
        <section class="hero" aria-labelledby="page-title">
            <div>
                <p class="eyebrow">{{ $eyebrow }}</p>
                <h1 id="page-title">{{ $headline }}</h1>
                <p class="hero-copy">{{ $description }}</p>
            </div>
            <div class="workspace-card" aria-label="PDF workspace preview">
                <div class="workspace-top"><span>PDF workspace</span><span class="workspace-status"><span class="privacy-dot" aria-hidden="true"></span>On this device</span></div>
                <div class="document">
                    <span class="document-icon" aria-hidden="true">PDF</span>
                    <div><div class="document-name">project-proposal.pdf</div><div class="document-meta">12 pages · Ready to edit</div></div>
                </div>
                <div class="workspace-action">Ready when you are — no upload needed</div>
            </div>
        </section>

        <h2 class="feature-heading">The essentials, without the detours.</h2>
        <section class="features" aria-label="PDF tools">
            @foreach($features as $feature)
                <article class="feature">
                    <span class="feature-number">{{ $feature->number }}</span>
                    <h3>{{ $feature->title }}</h3>
                    <p>{{ $feature->description }}</p>
                </article>
            @endforeach
        </section>

        <aside class="privacy-note"><span class="privacy-dot" aria-hidden="true"></span><span><strong>Files stay yours.</strong> {{ $privacy_note }}</span></aside>
        <footer>PDF Operations · A private browser-based PDF workspace</footer>
    </main>
</body>
</html>