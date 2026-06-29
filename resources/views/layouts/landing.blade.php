<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'PDF Editor Online — Free, Fast, Private' }}</title>
    <meta name="description" content="Edit PDF files online for free. Add text, highlight, draw, sign and annotate PDFs instantly in your browser. No registration. No software install.">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="{{ $title ?? 'PDF Editor Online' }}">
    <meta property="og:description" content="Edit PDF files online for free. Add text, highlight, draw, sign and annotate PDFs instantly.">
    <meta property="og:type" content="website">
    <meta property="og:image" content="/og-image.png">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    @if(config('analytics.gtm_id'))
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ config('analytics.gtm_id') }}');</script>
    @endif
    @stack('schema')
    @livewireStyles
    <style>
        :root {
            --bg:      #0a0404;
            --bg-2:    #110606;
            --bg-3:    #180808;
            --border:  rgba(255,255,255,.07);
            --border-2:rgba(255,255,255,.13);
            --txt:     #fff5f5;
            --txt-2:   #c4a8a8;
            --txt-3:   #7a5555;
            --red:     #dc2626;
            --red-l:   #f87171;
            --red-d:   #991b1b;
            --rose:    #e11d48;
            --crimson: #b91c1c;
            --coral:   #fb923c;
            --white:   #ffffff;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { font-family: 'Inter', system-ui, sans-serif; background: var(--bg); color: var(--txt); }
        body { min-height: 100vh; overflow-x: hidden; }
        ::selection { background: rgba(220,38,38,.35); color: #fff; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg); }
        ::-webkit-scrollbar-thumb { background: #3d1a1a; border-radius: 3px; }

        /* ── Animations ── */
        @keyframes float-slow   { 0%,100%{transform:translateY(0) rotate(0deg)} 50%{transform:translateY(-24px) rotate(3deg)} }
        @keyframes float-med    { 0%,100%{transform:translateY(0) rotate(0deg)} 50%{transform:translateY(-16px) rotate(-2deg)} }
        @keyframes orb-pulse    { 0%,100%{opacity:.4;transform:scale(1)} 50%{opacity:.7;transform:scale(1.08)} }
        @keyframes gradient-x   { 0%,100%{background-position:0% 50%} 50%{background-position:100% 50%} }
        @keyframes shimmer      { 0%{transform:translateX(-100%)} 100%{transform:translateX(100%)} }
        @keyframes ticker-left  { 0%{transform:translateX(0)} 100%{transform:translateX(-50%)} }
        @keyframes spin-slow    { to{transform:rotate(360deg)} }
        @keyframes blink-cursor { 0%,100%{opacity:1} 50%{opacity:0} }
        @keyframes fade-up      { from{opacity:0;transform:translateY(28px)} to{opacity:1;transform:translateY(0)} }
        @keyframes scale-in     { from{opacity:0;transform:scale(.94)} to{opacity:1;transform:scale(1)} }
        @keyframes count-up     { from{opacity:0} to{opacity:1} }
        @keyframes glow-pulse   { 0%,100%{box-shadow:0 0 20px rgba(220,38,38,.35)} 50%{box-shadow:0 0 55px rgba(220,38,38,.65), 0 0 100px rgba(185,28,28,.25)} }

        .animate-fade-up   { animation: fade-up .7s ease both; }
        .animate-scale-in  { animation: scale-in .6s ease both; }
        .animate-float     { animation: float-slow 6s ease-in-out infinite; }
        .animate-float-med { animation: float-med 4.5s ease-in-out infinite; }
        .animate-glow      { animation: glow-pulse 3s ease-in-out infinite; }

        /* ── Gradient text — white → rose → red ── */
        .grad-text {
            background: linear-gradient(135deg, #ffffff 0%, #fecaca 30%, #f87171 60%, #dc2626 100%);
            background-size: 200% 200%;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradient-x 5s ease infinite;
        }
        .grad-text-purple {
            background: linear-gradient(135deg, #fca5a5, #ef4444, #b91c1c);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* ── Glass card ── */
        .glass {
            background: rgba(255,255,255,.03);
            border: 1px solid var(--border);
            backdrop-filter: blur(20px);
        }
        .glass-hover:hover {
            background: rgba(255,255,255,.055);
            border-color: var(--border-2);
        }

        /* ── Noise texture overlay ── */
        .noise::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.03'/%3E%3C/svg%3E");
            pointer-events: none;
        }

        /* ── Grid background ── */
        .grid-bg {
            background-image:
                linear-gradient(rgba(220,38,38,.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(220,38,38,.05) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        /* ── Orbs ── */
        .orb { position: absolute; border-radius: 50%; filter: blur(80px); animation: orb-pulse 8s ease-in-out infinite; pointer-events: none; }

        /* ── Feature card ── */
        .feat-card {
            position: relative;
            background: var(--bg-2);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 28px;
            transition: all .3s ease;
            overflow: hidden;
        }
        .feat-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(220,38,38,.07) 0%, transparent 60%);
            opacity: 0;
            transition: opacity .3s;
        }
        .feat-card:hover { border-color: rgba(220,38,38,.4); transform: translateY(-4px); }
        .feat-card:hover::before { opacity: 1; }

        /* ── Tool icon ── */
        .tool-icon {
            width: 48px; height: 48px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            margin-bottom: 16px;
            position: relative;
            overflow: hidden;
        }
        .tool-icon::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,.18) 0%, transparent 70%);
        }

        /* ── Shimmer button ── */
        .btn-primary {
            position: relative;
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            padding: 14px 32px;
            background: linear-gradient(135deg, var(--rose), var(--red), var(--crimson));
            border-radius: 12px;
            font-weight: 600; font-size: 15px; color: #fff;
            text-decoration: none;
            border: none; cursor: pointer;
            overflow: hidden;
            transition: all .25s;
        }
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0; left: -100%; width: 60%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.22), transparent);
            transition: left .5s;
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 12px 44px rgba(220,38,38,.5); }
        .btn-primary:hover::before { left: 130%; }

        .btn-ghost {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 13px 28px;
            border: 1px solid var(--border-2);
            border-radius: 12px;
            font-weight: 500; font-size: 15px; color: var(--txt-2);
            text-decoration: none; cursor: pointer; background: transparent;
            transition: all .25s;
        }
        .btn-ghost:hover { border-color: rgba(220,38,38,.5); color: #fff; background: rgba(220,38,38,.08); }

        /* ── Ticker ── */
        .ticker-wrap { overflow: hidden; }
        .ticker-track { display: flex; width: max-content; animation: ticker-left 30s linear infinite; }
        .ticker-item {
            display: flex; align-items: center; gap: 10px;
            padding: 0 40px;
            font-size: 13px; font-weight: 500; color: var(--txt-3);
            white-space: nowrap;
        }
        .ticker-item .dot { width: 6px; height: 6px; border-radius: 50%; }

        /* ── Badge ── */
        .badge {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 5px 12px;
            border-radius: 100px;
            font-size: 12px; font-weight: 600;
            border: 1px solid;
        }

        /* ── Step ── */
        .step-num {
            width: 40px; height: 40px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 14px;
            background: linear-gradient(135deg, rgba(220,38,38,.25), rgba(185,28,28,.15));
            border: 1px solid rgba(220,38,38,.35);
            color: var(--red-l);
            flex-shrink: 0;
        }

        /* ── Stat ── */
        .stat-val { font-size: 42px; font-weight: 800; line-height: 1; }

        /* ── Section label ── */
        .sec-label {
            font-size: 11px; font-weight: 700; letter-spacing: .14em;
            text-transform: uppercase; color: var(--red-l);
        }

        /* ── Reveal on scroll ── */
        .reveal { opacity: 0; transform: translateY(24px); transition: opacity .7s ease, transform .7s ease; }
        .reveal.visible { opacity: 1; transform: none; }

        /* ── FAQ ── */
        details summary { cursor: pointer; list-style: none; }
        details summary::-webkit-details-marker { display: none; }
        details[open] .faq-icon { transform: rotate(45deg); }
        .faq-icon { transition: transform .25s ease; }

        /* ── Nav ── */
        #site-nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 999;
            height: 64px;
            transition: background .3s, border-color .3s;
        }
        #site-nav.scrolled {
            background: rgba(10,4,4,.9);
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(20px);
        }

        /* ── Upload zone ── */
        #hero-drop {
            border: 1.5px dashed rgba(220,38,38,.4);
            border-radius: 16px;
            transition: all .25s;
        }
        #hero-drop:hover, #hero-drop.drag-over {
            border-color: var(--red-l);
            background: rgba(220,38,38,.06);
        }

        /* ── Cursor blink ── */
        .cursor { display: inline-block; width: 2px; height: 1em; background: var(--red-l); margin-left: 2px; vertical-align: text-bottom; animation: blink-cursor 1s step-start infinite; }

        /* Tool preview mini demo */
        .demo-dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }

        @media (max-width:768px) {
            .stat-val { font-size: 30px; }
        }
    </style>
</head>
<body>
    @if(config('analytics.gtm_id'))
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ config('analytics.gtm_id') }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif

    {{-- ── NAV ── --}}
    <nav id="site-nav">
        <div style="max-width:1200px;margin:0 auto;padding:0 24px;height:64px;display:flex;align-items:center;justify-content:space-between;">
            <a href="{{ route('home') }}" style="display:flex;align-items:center;gap:10px;text-decoration:none;">
                <div style="width:32px;height:32px;background:linear-gradient(135deg,#e11d48,#b91c1c);border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:16px;">📄</div>
                <span style="font-weight:700;font-size:16px;color:#fff;">PDF<span style="color:var(--red-l);">Editor</span></span>
            </a>
            <div style="display:flex;align-items:center;gap:6px;" class="hidden md:flex">
                <a href="{{ route('editor') }}" style="padding:7px 14px;border-radius:8px;color:var(--txt-2);font-size:14px;font-weight:500;text-decoration:none;transition:color .2s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='var(--txt-2)'">Editor</a>
                <a href="{{ route('blog.index') }}" style="padding:7px 14px;border-radius:8px;color:var(--txt-2);font-size:14px;font-weight:500;text-decoration:none;transition:color .2s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='var(--txt-2)'">Blog</a>
                <a href="/sign-pdf-online" style="padding:7px 14px;border-radius:8px;color:var(--txt-2);font-size:14px;font-weight:500;text-decoration:none;transition:color .2s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='var(--txt-2)'">Sign PDF</a>
            </div>
            <a href="{{ route('editor') }}" class="btn-primary" style="padding:10px 22px;font-size:14px;">
                Edit PDF Free →
            </a>
        </div>
    </nav>

    <main>{{ $slot }}</main>

    <footer style="border-top:1px solid var(--border);padding:60px 24px 40px;">
        <div style="max-width:1200px;margin:0 auto;">
            <div style="display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:48px;" class="footer-grid">
                <div>
                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px;">
                        <div style="width:32px;height:32px;background:linear-gradient(135deg,#e11d48,#b91c1c);border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:16px;">📄</div>
                        <span style="font-weight:700;font-size:16px;">PDF<span style="color:var(--red-l);">Editor</span> Online</span>
                    </div>
                    <p style="color:var(--txt-3);font-size:14px;line-height:1.7;max-width:280px;">Free browser-based PDF editor. No sign-up, no software, no limits. Edit your PDFs privately, instantly.</p>
                </div>
                <div>
                    <div style="font-size:11px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--txt-3);margin-bottom:16px;">Tools</div>
                    @foreach([['Edit PDF Online','/edit-pdf-online'],['Add Text to PDF','/add-text-to-pdf'],['Highlight PDF','/highlight-pdf-online'],['Sign PDF','/sign-pdf-online'],['Draw on PDF','/draw-on-pdf']] as [$l,$h])
                    <a href="{{ $h }}" style="display:block;color:var(--txt-2);font-size:14px;text-decoration:none;margin-bottom:8px;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='var(--txt-2)'">{{ $l }}</a>
                    @endforeach
                </div>
                <div>
                    <div style="font-size:11px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--txt-3);margin-bottom:16px;">Use Cases</div>
                    @foreach([['For Students','/pdf-editor-for-students'],['For Lawyers','/pdf-editor-for-lawyers'],['For Teachers','/pdf-editor-for-teachers'],['For Business','/pdf-editor-for-businesses']] as [$l,$h])
                    <a href="{{ $h }}" style="display:block;color:var(--txt-2);font-size:14px;text-decoration:none;margin-bottom:8px;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='var(--txt-2)'">{{ $l }}</a>
                    @endforeach
                </div>
                <div>
                    <div style="font-size:11px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--txt-3);margin-bottom:16px;">Company</div>
                    <a href="{{ route('blog.index') }}" style="display:block;color:var(--txt-2);font-size:14px;text-decoration:none;margin-bottom:8px;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='var(--txt-2)'">Blog</a>
                    <a href="/privacy-policy" style="display:block;color:var(--txt-2);font-size:14px;text-decoration:none;margin-bottom:8px;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='var(--txt-2)'">Privacy</a>
                </div>
            </div>
            <div style="margin-top:48px;padding-top:24px;border-top:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;">
                <span style="color:var(--txt-3);font-size:13px;">© {{ date('Y') }} PDF Editor Online. All files processed in your browser.</span>
                <span style="color:var(--txt-3);font-size:13px;">🔒 Zero server storage · No registration · 100% Free</span>
            </div>
        </div>
    </footer>

    @if(config('analytics.ga4_id'))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ config('analytics.ga4_id') }}"></script>
    <script>
        window.dataLayer=window.dataLayer||[];
        function gtag(){dataLayer.push(arguments);}
        gtag('js',new Date());
        gtag('config','{{ config('analytics.ga4_id') }}');
    </script>
    @endif

    <script src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.13.3/cdn.min.js" defer></script>
    @livewireScripts

    <script>
    // Nav scroll effect
    const nav = document.getElementById('site-nav');
    window.addEventListener('scroll', () => nav.classList.toggle('scrolled', window.scrollY > 20));

    // Scroll reveal
    const reveals = document.querySelectorAll('.reveal');
    const observer = new IntersectionObserver(entries => {
        entries.forEach((e, i) => { if (e.isIntersecting) { setTimeout(() => e.target.classList.add('visible'), i * 80); } });
    }, { threshold: 0.08 });
    reveals.forEach(el => observer.observe(el));

    // Animated counter
    function animateCounter(el) {
        const target = parseInt(el.dataset.target);
        const suffix = el.dataset.suffix || '';
        const duration = 1800;
        const start = performance.now();
        function tick(now) {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.floor(eased * target).toLocaleString() + suffix;
            if (progress < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
    }
    const counterObs = new IntersectionObserver(entries => {
        entries.forEach(e => { if (e.isIntersecting) { animateCounter(e.target); counterObs.unobserve(e.target); } });
    }, { threshold: 0.5 });
    document.querySelectorAll('[data-target]').forEach(el => counterObs.observe(el));

    // Hero drop zone
    const heroDropEl = document.getElementById('hero-drop');
    if (heroDropEl) {
        heroDropEl.addEventListener('dragover', e => { e.preventDefault(); heroDropEl.classList.add('drag-over'); });
        heroDropEl.addEventListener('dragleave', () => heroDropEl.classList.remove('drag-over'));
        heroDropEl.addEventListener('drop', e => {
            e.preventDefault(); heroDropEl.classList.remove('drag-over');
            const f = e.dataTransfer.files[0];
            if (f?.type === 'application/pdf') {
                sessionStorage.setItem('drop_file_name', f.name);
                const reader = new FileReader();
                reader.onload = ev => { try { sessionStorage.setItem('pdf_bytes', btoa(String.fromCharCode(...new Uint8Array(ev.target.result)))); sessionStorage.setItem('pdf_name', f.name); } catch(err){} window.location = '{{ route('editor') }}'; };
                reader.readAsArrayBuffer(f);
            }
        });
    }
    </script>

    @stack('scripts')
</body>
</html>
