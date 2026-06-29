<div>

{{-- ═══════════════════════════════════════════
     HERO
═══════════════════════════════════════════ --}}
<section style="position:relative;min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:120px 24px 80px;overflow:hidden;" class="grid-bg noise">

    {{-- Orbs --}}
    <div class="orb" style="width:600px;height:600px;background:radial-gradient(circle,rgba(220,38,38,.18),transparent 70%);top:-100px;left:-200px;"></div>
    <div class="orb" style="width:500px;height:500px;background:radial-gradient(circle,rgba(220,38,38,.1),transparent 70%);bottom:-80px;right:-100px;animation-delay:3s;"></div>
    <div class="orb" style="width:300px;height:300px;background:radial-gradient(circle,rgba(185,28,28,.08),transparent 70%);top:30%;left:60%;animation-delay:1.5s;"></div>

    {{-- Badge --}}
    <div class="animate-fade-up" style="margin-bottom:28px;">
        <div class="badge" style="background:rgba(220,38,38,.1);border-color:rgba(220,38,38,.35);color:#fca5a5;">
            <span style="width:7px;height:7px;background:#f87171;border-radius:50%;animation:orb-pulse 2s ease-in-out infinite;display:inline-block;"></span>
            No sign-up &middot; No install &middot; 100% Free
        </div>
    </div>

    {{-- Headline --}}
    <div class="animate-fade-up" style="text-align:center;max-width:860px;animation-delay:.1s;">
        <h1 style="font-size:clamp(42px,7vw,88px);font-weight:900;line-height:1.05;letter-spacing:-.03em;margin-bottom:24px;">
            <span class="grad-text">Edit PDFs online.</span><br>
            <span style="color:rgba(255,255,255,.55);">Free, fast &amp; private.</span>
        </h1>
        <p style="font-size:clamp(16px,2vw,20px);color:var(--txt-2);line-height:1.65;max-width:600px;margin:0 auto 40px;">
            Add text, highlight, draw, sign, whiteout and annotate any PDF &mdash; directly in your browser. Zero server uploads. Your files never leave your device.
        </p>
    </div>

    {{-- CTA buttons --}}
    <div class="animate-fade-up" style="display:flex;gap:12px;flex-wrap:wrap;justify-content:center;margin-bottom:48px;animation-delay:.2s;">
        <a href="{{ route('editor') }}" class="btn-primary animate-glow" style="font-size:16px;padding:16px 36px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6z"/><polyline points="14,2 14,8 20,8"/><line x1="12" y1="18" x2="12" y2="12"/><polyline points="9,15 12,12 15,15"/></svg>
            Start Editing &mdash; It&rsquo;s Free
        </a>
        <a href="#features" class="btn-ghost">
            See all features
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6,9 12,15 18,9"/></svg>
        </a>
    </div>

    {{-- Hero upload drop zone --}}
    <div class="animate-fade-up" style="width:100%;max-width:580px;animation-delay:.3s;">
        <div id="hero-drop" style="padding:28px 24px;text-align:center;cursor:pointer;border:1.5px dashed rgba(220,38,38,.4);border-radius:16px;transition:all .25s;" onclick="document.getElementById('hero-file').click()">
            <div style="font-size:36px;margin-bottom:12px;">&#128194;</div>
            <p style="font-weight:600;color:var(--txt);margin-bottom:4px;">Drop your PDF here</p>
            <p style="font-size:13px;color:var(--txt-3);">or click to browse &mdash; up to 10MB</p>
            <input type="file" id="hero-file" accept=".pdf" style="display:none" onchange="handleHeroFile(this.files[0])">
        </div>
    </div>

    {{-- Trusted by badge --}}
    <div class="animate-fade-up" style="margin-top:40px;display:flex;align-items:center;gap:16px;animation-delay:.4s;">
        <div style="display:flex;">
            @foreach(['&#129489;&#8205;&#128188;','&#128105;&#8205;&#127891;','&#128104;&#8205;&#9878;&#65039;','&#128105;&#8205;&#128105;','&#129489;&#8205;&#128187;'] as $e)
            <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#3d1010,#1e0606);border:2px solid var(--bg);display:flex;align-items:center;justify-content:center;font-size:14px;margin-left:-8px;">{!! $e !!}</div>
            @endforeach
        </div>
        <div style="font-size:13px;color:var(--txt-3);">
            Trusted by <strong style="color:var(--txt-2);">50,000+</strong> students, lawyers, teachers &amp; professionals
        </div>
    </div>

    {{-- Scroll indicator --}}
    <div style="position:absolute;bottom:32px;left:50%;transform:translateX(-50%);">
        <div style="width:22px;height:36px;border:2px solid var(--border-2);border-radius:12px;display:flex;align-items:flex-start;justify-content:center;padding-top:6px;">
            <div style="width:3px;height:8px;background:var(--red-l);border-radius:2px;animation:float-med 1.8s ease-in-out infinite;"></div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════
     TICKER / MARQUEE
═══════════════════════════════════════════ --}}
<div style="border-top:1px solid var(--border);border-bottom:1px solid var(--border);background:var(--bg-2);padding:14px 0;overflow:hidden;">
    <div class="ticker-track">
        @php
        $items = [
            ['&#9999;&#65039;', 'Edit Existing PDF Text'],
            ['&#128993;', 'Highlight Passages'],
            ['&#128394;&#65039;', 'Freehand Drawing'],
            ['&#9645;', 'Add Shapes'],
            ['&#9999;&#65039;', 'Digital Signatures'],
            ['&#128247;', 'Insert Images'],
            ['&#11035;', 'Whiteout Content'],
            ['&#128172;', 'Underline & Strikethrough'],
            ['&#128274;', 'Files never uploaded'],
            ['&#9889;', 'Works in < 2 seconds'],
            ['&#128241;', 'Mobile friendly'],
            ['&#127760;', 'No install required'],
        ];
        @endphp
        @foreach(array_merge($items, $items) as $item)
        <div class="ticker-item">
            <span>{!! $item[0] !!}</span>
            <span>{{ $item[1] }}</span>
            <span class="dot" style="background:var(--border-2);"></span>
        </div>
        @endforeach
    </div>
</div>

{{-- ═══════════════════════════════════════════
     STATS
═══════════════════════════════════════════ --}}
<section style="padding:80px 24px;border-bottom:1px solid var(--border);">
    <div style="max-width:1200px;margin:0 auto;display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1px;background:var(--border);">
        @foreach([
            ['50000', '+', 'PDFs Edited'],
            ['12',    '',  'Editing Tools'],
            ['0',     '',  'Server Uploads'],
        ] as [$target, $suffix, $label])
        <div class="reveal" style="background:var(--bg-2);padding:40px 32px;text-align:center;">
            <div class="stat-val grad-text-purple" data-target="{{ $target }}" data-suffix="{{ $suffix }}">0{{ $suffix }}</div>
            <div style="font-size:14px;color:var(--txt-3);margin-top:8px;font-weight:500;">{{ $label }}</div>
        </div>
        @endforeach
        <div class="reveal" style="background:var(--bg-2);padding:40px 32px;text-align:center;">
            <div class="stat-val grad-text-purple">&lt;2s</div>
            <div style="font-size:14px;color:var(--txt-3);margin-top:8px;font-weight:500;">Load Time</div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════
     FEATURES — FIG.01–FIG.08
═══════════════════════════════════════════ --}}
<section id="features" style="padding:100px 24px;">
    <div style="max-width:1200px;margin:0 auto;">

        <div style="text-align:center;margin-bottom:72px;" class="reveal">
            <div class="sec-label" style="margin-bottom:14px;">&#8212; Everything you need</div>
            <h2 style="font-size:clamp(30px,4vw,52px);font-weight:800;letter-spacing:-.02em;line-height:1.1;margin-bottom:16px;">
                Professional PDF editing.<br>
                <span class="grad-text">Right in your browser.</span>
            </h2>
            <p style="color:var(--txt-2);font-size:17px;max-width:520px;margin:0 auto;line-height:1.65;">Every tool you&rsquo;d find in premium desktop software &mdash; available instantly, for free.</p>
        </div>

        @php
        $features = [
            ['FIG.01', '&#9999;&#65039;', 'Edit Existing Text', '#dc2626', 'rgba(220,38,38,.14)',
             'Click directly on any existing PDF text to edit it inline. Our cover-and-replace engine preserves original formatting while giving you full control.',
             ['Click to select any text', 'Preserves font & size', 'Undo anytime']],
            ['FIG.02', 'T', 'Add New Text', '#f87171', 'rgba(248,113,113,.14)',
             'Click anywhere on the PDF to place a new text block. Choose font, size, color, alignment, bold, italic — everything you expect from a real text editor.',
             ['16 font families', 'Color picker', 'Bold / Italic / Underline']],
            ['FIG.03', '&#128394;&#65039;', 'Freehand Drawing', '#e11d48', 'rgba(225,29,72,.13)',
             'Draw arrows, circles, annotations or diagrams with a smooth pen tool. Adjust brush size and color, with a dedicated eraser to fix mistakes.',
             ['Smooth pen strokes', 'Adjustable brush size', 'Built-in eraser']],
            ['FIG.04', '&#128993;', 'Highlight Text', '#fb923c', 'rgba(251,146,60,.13)',
             'Select any region to add a semi-transparent highlight. Pick from 10 preset colors with adjustable opacity — perfect for study notes or document review.',
             ['10 color presets', 'Opacity control', 'Precise regions']],
            ['FIG.05', '&#9999;&#65039;', 'Digital Signature', '#fca5a5', 'rgba(252,165,165,.12)',
             'Draw your signature with mouse or touch, type it in a handwritten font, or upload a signature image. Insert it anywhere on any page.',
             ['Draw / Type / Upload', 'Multiple font styles', 'Resizable placement']],
            ['FIG.06', '&#9645;', 'Shapes & Arrows', '#ef4444', 'rgba(239,68,68,.13)',
             'Insert rectangles, circles, lines, triangles and arrows. Control stroke color, fill color, opacity, and stroke width with live preview.',
             ['5 shape types', 'Fill & stroke control', 'Arrow connectors']],
            ['FIG.07', '&#128247;', 'Insert Images', '#b91c1c', 'rgba(185,28,28,.14)',
             'Upload any JPG, PNG or GIF and place it directly on your PDF. Drag to position, resize with handles, or layer over existing content.',
             ['JPG, PNG, GIF', 'Drag & resize', 'Layer ordering']],
            ['FIG.08', '&#11035;', 'Whiteout & Redact', '#ffffff', 'rgba(255,255,255,.08)',
             'Cover sensitive information with a solid white rectangle. Perfect for redacting private details before sharing documents.',
             ['Cover any content', 'Solid white fill', 'Exact positioning']],
        ];
        @endphp

        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:16px;">
            @foreach($features as $i => [$fig,$icon,$title,$color,$bgColor,$desc,$bullets])
            <div class="feat-card reveal glass-hover" style="animation-delay:{{ $i * 60 }}ms;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
                    <div class="tool-icon" style="background:{{ $bgColor }};">
                        <span style="font-size:22px;position:relative;z-index:1;">{!! $icon !!}</span>
                    </div>
                    <span style="font-size:10px;font-weight:700;letter-spacing:.12em;color:var(--txt-3);">{{ $fig }}</span>
                </div>
                <h3 style="font-size:17px;font-weight:700;margin-bottom:10px;color:var(--txt);">{{ $title }}</h3>
                <p style="font-size:13px;color:var(--txt-2);line-height:1.65;margin-bottom:16px;">{{ $desc }}</p>
                <div style="display:flex;flex-direction:column;gap:6px;">
                    @foreach($bullets as $b)
                    <div style="display:flex;align-items:center;gap:8px;font-size:12px;color:var(--txt-3);">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="{{ $color }}" stroke-width="2.5"><polyline points="20,6 9,17 4,12"/></svg>
                        {{ $b }}
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════
     LIVE DEMO INVITE STRIP
═══════════════════════════════════════════ --}}
<section style="padding:0 24px 100px;">
    <div style="max-width:1200px;margin:0 auto;">
        <div class="reveal glass" style="border-radius:24px;padding:60px;text-align:center;position:relative;overflow:hidden;">
            <div class="orb" style="width:400px;height:400px;background:radial-gradient(circle,rgba(220,38,38,.1),transparent 70%);top:-100px;left:50%;transform:translateX(-50%);pointer-events:none;"></div>
            <div class="sec-label" style="margin-bottom:14px;">&#8212; Try it now</div>
            <h2 style="font-size:clamp(26px,3.5vw,44px);font-weight:800;letter-spacing:-.02em;margin-bottom:16px;">
                Your PDF editor is <span class="grad-text">ready and waiting.</span>
            </h2>
            <p style="color:var(--txt-2);font-size:16px;max-width:480px;margin:0 auto 36px;line-height:1.65;">
                No sign-up form. No credit card. No waiting. Drop a file and start editing in under 2 seconds.
            </p>
            <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin-bottom:32px;">
                @foreach(['&#128221; Edit Text','&#128993; Highlight','&#9999;&#65039; Draw','&#9999;&#65039; Sign','&#128247; Image','&#9645; Shapes'] as $tool)
                <div style="padding:8px 16px;background:rgba(255,255,255,.05);border:1px solid var(--border);border-radius:100px;font-size:13px;font-weight:500;color:var(--txt-2);">{!! $tool !!}</div>
                @endforeach
            </div>
            <a href="{{ route('editor') }}" class="btn-primary" style="font-size:16px;padding:16px 40px;">
                Open PDF Editor
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12,5 19,12 12,19"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════
     HOW IT WORKS
═══════════════════════════════════════════ --}}
<section style="padding:100px 24px;background:var(--bg-2);border-top:1px solid var(--border);border-bottom:1px solid var(--border);">
    <div style="max-width:1200px;margin:0 auto;">
        <div style="text-align:center;margin-bottom:64px;" class="reveal">
            <div class="sec-label" style="margin-bottom:14px;">&#8212; Simple workflow</div>
            <h2 style="font-size:clamp(28px,4vw,48px);font-weight:800;letter-spacing:-.02em;margin-bottom:12px;">
                Edit your PDF in <span class="grad-text">3 steps.</span>
            </h2>
            <p style="color:var(--txt-2);font-size:16px;">No learning curve. Just open, edit, and download.</p>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:24px;">
            @foreach([
                ['01','Upload Your PDF','Drag and drop your PDF onto the editor, or click to browse. Files load instantly — no server upload needed. Works with any PDF up to 10MB.','&#128194;','linear-gradient(135deg,rgba(220,38,38,.2),rgba(185,28,28,.08))'],
                ['02','Apply Your Edits','Use the full toolbar: edit existing text, add new text boxes, highlight passages, draw, sign, insert images, add shapes, or whiteout content.','&#127912;','linear-gradient(135deg,rgba(248,113,113,.18),rgba(220,38,38,.08))'],
                ['03','Download & Share','Hit "Save PDF" — your annotations are baked directly into the PDF. Download instantly. Share, print, or email the clean edited file.','&#11015;&#65039;','linear-gradient(135deg,rgba(255,255,255,.08),rgba(220,38,38,.06))'],
            ] as [$num,$title,$desc,$icon,$grad])
            <div class="reveal feat-card" style="padding:32px;">
                <div style="width:56px;height:56px;background:{{ $grad }};border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:26px;margin-bottom:20px;">{!! $icon !!}</div>
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px;">
                    <div class="step-num">{{ $num }}</div>
                    <h3 style="font-size:18px;font-weight:700;">{{ $title }}</h3>
                </div>
                <p style="font-size:14px;color:var(--txt-2);line-height:1.7;">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════
     PRIVACY
═══════════════════════════════════════════ --}}
<section style="padding:100px 24px;">
    <div style="max-width:1200px;margin:0 auto;display:grid;grid-template-columns:1fr 1fr;gap:80px;align-items:center;" class="responsive-grid">
        <div class="reveal">
            <div class="sec-label" style="margin-bottom:14px;">&#8212; Privacy first</div>
            <h2 style="font-size:clamp(28px,3.5vw,44px);font-weight:800;letter-spacing:-.02em;line-height:1.15;margin-bottom:20px;">
                Your files <span class="grad-text">never leave<br>your device.</span>
            </h2>
            <p style="color:var(--txt-2);font-size:16px;line-height:1.7;margin-bottom:32px;">
                All PDF processing happens locally in your browser using WebAssembly technology. We have no servers receiving your files &mdash; because your files never go to any server.
            </p>
            <div style="display:flex;flex-direction:column;gap:16px;">
                @foreach([
                    ['&#128274;','Zero server uploads','PDF data stays 100% in your browser tab.'],
                    ['&#128465;&#65039;','No data retention','Close the tab — everything is gone permanently.'],
                    ['&#128065;&#65039;','No tracking of content','We track page views, never file contents.'],
                    ['&#9889;','Instant processing','No upload wait time. Edit starts immediately.'],
                ] as [$icon,$title,$desc])
                <div style="display:flex;align-items:flex-start;gap:14px;">
                    <div style="width:40px;height:40px;background:rgba(220,38,38,.09);border:1px solid rgba(220,38,38,.18);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">{!! $icon !!}</div>
                    <div>
                        <div style="font-weight:600;font-size:14px;margin-bottom:3px;">{{ $title }}</div>
                        <div style="font-size:13px;color:var(--txt-3);">{{ $desc }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        <div class="reveal" style="animation-delay:.15s;">
            <div class="glass" style="border-radius:20px;padding:36px;text-align:center;position:relative;overflow:hidden;">
                <div class="orb" style="width:280px;height:280px;background:radial-gradient(circle,rgba(220,38,38,.12),transparent 70%);top:-50px;right:-50px;"></div>
                <div style="font-size:64px;margin-bottom:20px;">&#128737;&#65039;</div>
                <h3 style="font-size:22px;font-weight:700;margin-bottom:12px;">100% Client-Side</h3>
                <p style="color:var(--txt-2);font-size:14px;line-height:1.65;margin-bottom:24px;">Built with PDF.js, Fabric.js &amp; pdf-lib &mdash; all running locally in your browser. GDPR-safe by design.</p>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                    @foreach(['GDPR Safe','CCPA Ready','End-to-End Private','No Account Needed'] as $tag)
                    <div style="padding:8px 10px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.15);border-radius:8px;font-size:12px;font-weight:600;color:#fca5a5;text-align:center;">&#10003; {{ $tag }}</div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════
     USE CASES
═══════════════════════════════════════════ --}}
<section style="padding:80px 24px;background:var(--bg-2);border-top:1px solid var(--border);border-bottom:1px solid var(--border);">
    <div style="max-width:1200px;margin:0 auto;">
        <div style="text-align:center;margin-bottom:56px;" class="reveal">
            <div class="sec-label" style="margin-bottom:14px;">&#8212; Who uses PDF Editor</div>
            <h2 style="font-size:clamp(26px,3.5vw,42px);font-weight:800;letter-spacing:-.02em;">
                Built for <span class="grad-text">every workflow.</span>
            </h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:16px;">
            @foreach([
                ['&#127891;','Students','Highlight lecture notes, fill in assignment PDFs, annotate research papers.','#f87171','rgba(248,113,113,.1)'],
                ['&#9878;&#65039;','Lawyers','Redact sensitive information, add signatures, annotate contracts.','#dc2626','rgba(220,38,38,.12)'],
                ['&#128105;&#8205;&#128105;','Teachers','Mark up student work, add comments, create annotated study guides.','#fca5a5','rgba(252,165,165,.1)'],
                ['&#128188;','Business','Sign agreements, whiteout confidential data, add company stamps.','#e11d48','rgba(225,29,72,.1)'],
                ['&#127968;','Real Estate','Sign leases, annotate property plans, redact personal details.','#fb923c','rgba(251,146,60,.1)'],
                ['&#127973;&#65039;','Healthcare','Fill patient forms, annotate medical reports safely and privately.','#ffffff','rgba(255,255,255,.06)'],
            ] as [$icon,$role,$desc,$color,$bg])
            <div class="feat-card reveal glass-hover" style="padding:24px;">
                <div style="width:44px;height:44px;background:{{ $bg }};border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;margin-bottom:14px;">{!! $icon !!}</div>
                <h3 style="font-weight:700;font-size:15px;margin-bottom:8px;color:{{ $color }};">{{ $role }}</h3>
                <p style="font-size:13px;color:var(--txt-3);line-height:1.6;">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════
     BLOG
═══════════════════════════════════════════ --}}
@if(count($recentBlogs))
<section style="padding:100px 24px;">
    <div style="max-width:1200px;margin:0 auto;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:48px;flex-wrap:wrap;gap:16px;" class="reveal">
            <div>
                <div class="sec-label" style="margin-bottom:10px;">&#8212; From the blog</div>
                <h2 style="font-size:clamp(24px,3vw,38px);font-weight:800;letter-spacing:-.02em;">PDF editing guides &amp; <span class="grad-text">tutorials</span></h2>
            </div>
            <a href="{{ route('blog.index') }}" class="btn-ghost" style="font-size:14px;padding:10px 20px;">View all articles &rarr;</a>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:20px;">
            @foreach($recentBlogs as $blog)
            <a href="{{ route('blog.show', $blog['slug'] ?? '') }}" style="text-decoration:none;" class="reveal">
                <div class="feat-card glass-hover" style="height:100%;">
                    <div style="width:40px;height:40px;background:rgba(220,38,38,.1);border:1px solid rgba(220,38,38,.18);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;margin-bottom:16px;">&#128214;</div>
                    <div style="font-size:11px;font-weight:600;color:var(--red-l);margin-bottom:8px;text-transform:uppercase;letter-spacing:.08em;">{{ $blog['read_time'] ?? '5' }} min read</div>
                    <h3 style="font-size:16px;font-weight:700;color:var(--txt);margin-bottom:10px;line-height:1.4;">{{ $blog['title'] ?? '' }}</h3>
                    <p style="font-size:13px;color:var(--txt-3);line-height:1.65;margin-bottom:16px;">{{ Str::limit($blog['excerpt'] ?? '', 110) }}</p>
                    <div style="font-size:12px;color:var(--red-l);font-weight:600;">Read article &rarr;</div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ═══════════════════════════════════════════
     FAQ
═══════════════════════════════════════════ --}}
<section style="padding:100px 24px;background:var(--bg-2);border-top:1px solid var(--border);">
    <div style="max-width:760px;margin:0 auto;">
        <div style="text-align:center;margin-bottom:56px;" class="reveal">
            <div class="sec-label" style="margin-bottom:14px;">&#8212; Common questions</div>
            <h2 style="font-size:clamp(26px,3.5vw,44px);font-weight:800;letter-spacing:-.02em;">
                Frequently asked <span class="grad-text">questions</span>
            </h2>
        </div>
        <div style="display:flex;flex-direction:column;gap:10px;">
            @foreach($faqs as $i => $faq)
            <details class="reveal feat-card glass-hover" style="padding:0;" @if($i===0) open @endif>
                <summary style="display:flex;align-items:center;justify-content:space-between;padding:20px 24px;cursor:pointer;gap:16px;">
                    <span style="font-weight:600;font-size:15px;color:var(--txt);">{{ $faq['question'] }}</span>
                    <svg class="faq-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--red-l)" stroke-width="2" style="flex-shrink:0;"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                </summary>
                <p style="padding:0 24px 20px;padding-top:16px;font-size:14px;color:var(--txt-2);line-height:1.75;border-top:1px solid var(--border);">{{ $faq['answer'] }}</p>
            </details>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════
     FINAL CTA
═══════════════════════════════════════════ --}}
<section style="padding:120px 24px;position:relative;overflow:hidden;">
    <div class="orb" style="width:700px;height:700px;background:radial-gradient(circle,rgba(220,38,38,.18),transparent 70%);top:50%;left:50%;transform:translate(-50%,-50%);"></div>
    <div style="max-width:720px;margin:0 auto;text-align:center;position:relative;">
        <div class="reveal">
            <div style="font-size:56px;margin-bottom:24px;animation:float-slow 5s ease-in-out infinite;display:inline-block;">&#128196;</div>
            <h2 style="font-size:clamp(32px,5vw,64px);font-weight:900;letter-spacing:-.03em;line-height:1.08;margin-bottom:20px;">
                Start editing your PDF<br><span class="grad-text">right now.</span>
            </h2>
            <p style="color:var(--txt-2);font-size:17px;line-height:1.65;max-width:480px;margin:0 auto 40px;">
                Free forever. No account. No software. Just drag, drop, edit and download.
            </p>
            <a href="{{ route('editor') }}" class="btn-primary animate-glow" style="padding:18px 48px;font-size:18px;">
                Edit PDF for Free
            </a>
            <p style="margin-top:20px;font-size:13px;color:var(--txt-3);">
                &#128274; 100% private &nbsp;&middot;&nbsp; &#9889; Instant &nbsp;&middot;&nbsp; &#128241; Mobile friendly &nbsp;&middot;&nbsp; &#127760; All browsers
            </p>
        </div>
    </div>
</section>

@push('schema')
@foreach($schemas as $schema)
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>
@endforeach
@endpush

@push('scripts')
<script>
function handleHeroFile(file) {
    if (!file || file.type !== 'application/pdf') return;
    const reader = new FileReader();
    reader.onload = ev => {
        try {
            sessionStorage.setItem('pdf_bytes', btoa(String.fromCharCode(...new Uint8Array(ev.target.result))));
            sessionStorage.setItem('pdf_name', file.name);
        } catch(e) {}
        window.location = '{{ route('editor') }}';
    };
    reader.readAsArrayBuffer(file);
}
// Hero drop zone
const hd = document.getElementById('hero-drop');
if (hd) {
    hd.addEventListener('dragover', e => { e.preventDefault(); hd.style.borderColor='var(--red-l)'; hd.style.background='rgba(220,38,38,.06)'; });
    hd.addEventListener('dragleave', () => { hd.style.borderColor='rgba(220,38,38,.4)'; hd.style.background=''; });
    hd.addEventListener('drop', e => {
        e.preventDefault(); hd.style.borderColor='rgba(220,38,38,.4)'; hd.style.background='';
        handleHeroFile(e.dataTransfer.files[0]);
    });
}
</script>
@endpush

<style>
@media(max-width:768px){
    .responsive-grid { grid-template-columns:1fr !important; gap:40px !important; }
}
</style>
</div>
