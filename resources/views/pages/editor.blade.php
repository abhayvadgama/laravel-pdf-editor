<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PDF Editor - Edit PDF Online Free</title>
    <meta name="robots" content="noindex">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Caveat:wght@600&family=Dancing+Script:wght@600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #1e1e2e; color: #cdd6f4; height: 100vh; overflow: hidden; display: flex; flex-direction: column; }

        /* ── Top Bar ── */
        #topbar { height: 52px; background: #181825; border-bottom: 1px solid #313244; display: flex; align-items: center; padding: 0 12px; gap: 8px; flex-shrink: 0; z-index: 100; }
        #topbar .logo { font-weight: 700; font-size: 15px; color: #cba6f7; white-space: nowrap; }
        #topbar .logo span { color: #89b4fa; }
        #filename-display { font-size: 13px; color: #a6adc8; max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .tb-btn { display: flex; align-items: center; gap: 5px; padding: 5px 10px; border-radius: 7px; font-size: 12px; font-weight: 500; background: transparent; border: 1px solid transparent; color: #a6adc8; cursor: pointer; transition: all .15s; white-space: nowrap; }
        .tb-btn:hover { background: #313244; color: #cdd6f4; }
        .tb-btn.primary { background: #89b4fa; color: #1e1e2e; border-color: #89b4fa; }
        .tb-btn.primary:hover { background: #74c7ec; }
        .tb-btn.success { background: #a6e3a1; color: #1e1e2e; }
        .tb-btn.success:hover { background: #94e2d5; }
        .tb-btn:disabled { opacity: .4; cursor: not-allowed; }
        .separator { width: 1px; height: 28px; background: #313244; margin: 0 4px; }
        .tb-spacer { flex: 1; }

        /* ── Main Layout ── */
        #main-layout { display: flex; flex: 1; overflow: hidden; }

        /* ── Left: Tool Sidebar ── */
        #tool-sidebar { width: 64px; background: #181825; border-right: 1px solid #313244; display: flex; flex-direction: column; align-items: center; padding: 8px 0; gap: 2px; flex-shrink: 0; overflow-y: auto; }
        .tool-item { display: flex; flex-direction: column; align-items: center; gap: 3px; padding: 8px 4px; border-radius: 8px; cursor: pointer; width: 56px; color: #6c7086; transition: all .15s; border: 1px solid transparent; font-size: 9px; font-weight: 500; text-align: center; line-height: 1.2; }
        .tool-item:hover { background: #313244; color: #cdd6f4; }
        .tool-item.active { background: #1e1e2e; border-color: #89b4fa; color: #89b4fa; }
        .tool-item svg { width: 20px; height: 20px; flex-shrink: 0; }
        .tool-group-label { font-size: 9px; color: #45475a; text-transform: uppercase; letter-spacing: .05em; margin: 8px 0 2px; width: 100%; text-align: center; }
        .tool-divider { width: 40px; height: 1px; background: #313244; margin: 4px 0; }

        /* ── Center: Canvas ── */
        #canvas-area { flex: 1; overflow: auto; background: #11111b; display: flex; justify-content: flex-start; align-items: flex-start; padding: 20px; }
        #pdf-pages-wrapper { display: flex; flex-direction: column; align-items: center; gap: 16px; min-width: max-content; }
        .page-container { position: relative; background: #fff; box-shadow: 0 4px 32px rgba(0,0,0,.5); }

        /* ── Right: Properties Panel ── */
        #props-panel { width: 240px; background: #181825; border-left: 1px solid #313244; display: flex; flex-direction: column; flex-shrink: 0; overflow-y: auto; }
        #props-panel.hidden { display: none; }
        .panel-section { padding: 14px 14px 10px; border-bottom: 1px solid #313244; }
        .panel-title { font-size: 11px; font-weight: 600; color: #6c7086; text-transform: uppercase; letter-spacing: .07em; margin-bottom: 10px; }
        .prop-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; gap: 8px; }
        .prop-label { font-size: 11px; color: #a6adc8; flex-shrink: 0; }
        .prop-input { background: #313244; border: 1px solid #45475a; border-radius: 6px; color: #cdd6f4; font-size: 12px; padding: 4px 8px; width: 100%; outline: none; }
        .prop-input:focus { border-color: #89b4fa; }
        .prop-select { background: #313244; border: 1px solid #45475a; border-radius: 6px; color: #cdd6f4; font-size: 12px; padding: 4px 6px; width: 100%; outline: none; }
        .prop-color { width: 32px; height: 28px; border-radius: 6px; border: 1px solid #45475a; cursor: pointer; padding: 2px; background: #313244; }
        .icon-btn { display: flex; align-items: center; justify-content: center; width: 30px; height: 28px; border-radius: 6px; background: #313244; border: 1px solid #45475a; color: #a6adc8; cursor: pointer; font-size: 13px; font-weight: 700; transition: all .15s; }
        .icon-btn:hover, .icon-btn.active { background: #45475a; color: #cdd6f4; border-color: #89b4fa; }
        .btn-row { display: flex; gap: 4px; }
        .full-btn { width: 100%; padding: 7px; border-radius: 7px; font-size: 12px; font-weight: 500; cursor: pointer; border: none; transition: all .15s; }
        .full-btn.blue { background: #89b4fa; color: #1e1e2e; }
        .full-btn.blue:hover { background: #74c7ec; }
        .full-btn.ghost { background: #313244; color: #cdd6f4; }
        .full-btn.ghost:hover { background: #45475a; }
        .full-btn.red { background: #f38ba8; color: #1e1e2e; }

        /* Color swatches */
        .color-swatches { display: flex; flex-wrap: wrap; gap: 5px; }
        .swatch { width: 22px; height: 22px; border-radius: 50%; cursor: pointer; border: 2px solid transparent; transition: all .15s; }
        .swatch:hover, .swatch.active { border-color: #89b4fa; transform: scale(1.15); }

        /* ── Bottom Bar ── */
        #bottombar { height: 42px; background: #181825; border-top: 1px solid #313244; display: flex; align-items: center; padding: 0 14px; gap: 10px; flex-shrink: 0; }
        .bb-btn { display: flex; align-items: center; gap: 4px; padding: 4px 8px; border-radius: 6px; background: #313244; border: 1px solid #45475a; color: #a6adc8; cursor: pointer; font-size: 12px; transition: all .15s; }
        .bb-btn:hover { background: #45475a; color: #cdd6f4; }
        #page-info { font-size: 12px; color: #a6adc8; }
        #zoom-display { font-size: 12px; color: #a6adc8; min-width: 42px; text-align: center; }

        /* ── Thumbnail Sidebar ── */
        #thumb-sidebar { width: 110px; background: #11111b; border-right: 1px solid #313244; overflow-y: auto; flex-shrink: 0; padding: 8px 6px; display: flex; flex-direction: column; gap: 8px; }
        .thumb-item { cursor: pointer; border-radius: 6px; overflow: hidden; border: 2px solid transparent; transition: all .15s; }
        .thumb-item:hover { border-color: #585b70; }
        .thumb-item.active { border-color: #89b4fa; }
        .thumb-num { font-size: 10px; color: #6c7086; text-align: center; padding: 2px 0; }

        /* ── Upload State ── */
        #upload-state { flex: 1; display: flex; align-items: center; justify-content: center; }
        #drop-zone { border: 2px dashed #45475a; border-radius: 16px; padding: 48px 40px; text-align: center; cursor: pointer; transition: all .2s; max-width: 420px; width: 100%; }
        #drop-zone:hover, #drop-zone.drag-over { border-color: #89b4fa; background: rgba(137,180,250,.04); }

        /* ── Modals ── */
        .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.7); z-index: 1000; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(2px); }
        .modal-box { background: #181825; border: 1px solid #313244; border-radius: 14px; padding: 0; width: 480px; max-width: 95vw; box-shadow: 0 20px 60px rgba(0,0,0,.6); }
        .modal-header { display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; border-bottom: 1px solid #313244; }
        .modal-title { font-size: 15px; font-weight: 600; color: #cdd6f4; }
        .modal-close { width: 28px; height: 28px; border-radius: 6px; background: #313244; border: none; color: #a6adc8; cursor: pointer; font-size: 16px; display: flex; align-items: center; justify-content: center; }
        .modal-close:hover { background: #45475a; color: #cdd6f4; }
        .modal-body { padding: 20px; }
        .modal-footer { padding: 14px 20px; border-top: 1px solid #313244; display: flex; gap: 8px; justify-content: flex-end; }
        .tab-row { display: flex; border-bottom: 1px solid #313244; margin-bottom: 16px; }
        .sig-tab { padding: 8px 16px; font-size: 13px; color: #6c7086; cursor: pointer; border-bottom: 2px solid transparent; transition: all .15s; }
        .sig-tab.active { color: #89b4fa; border-bottom-color: #89b4fa; }

        /* ── Toast ── */
        #editor-toast { position: fixed; bottom: 56px; left: 50%; transform: translateX(-50%); background: rgba(24,24,37,.96); color: #cdd6f4; padding: 8px 18px; border-radius: 10px; font-size: 12px; z-index: 9999; pointer-events: none; transition: opacity .3s; white-space: nowrap; border: 1px solid #313244; opacity: 0; }

        /* ── Autosave indicator ── */
        #autosave-dot { width: 7px; height: 7px; border-radius: 50%; background: #a6e3a1; display: none; }

        /* ── Upload progress ── */
        #progress-bar-wrap { height: 4px; background: #313244; border-radius: 4px; overflow: hidden; margin-top: 12px; display: none; }
        #progress-bar { height: 100%; width: 0%; background: linear-gradient(90deg,#89b4fa,#cba6f7); border-radius: 4px; transition: width .2s; }

        /* ── Signature canvas ── */
        #sig-draw-canvas { background: #fff; border-radius: 8px; cursor: crosshair; touch-action: none; display: block; }
        .sig-type-preview { font-family: 'Caveat', cursive; font-size: 48px; color: #1e1e2e; text-align: center; padding: 20px 10px; background: #fff; border-radius: 8px; min-height: 100px; display: flex; align-items: center; justify-content: center; }

        /* ── Image upload ── */
        #img-upload-zone { border: 2px dashed #45475a; border-radius: 10px; padding: 32px; text-align: center; cursor: pointer; transition: all .15s; }
        #img-upload-zone:hover { border-color: #89b4fa; }

        /* Page management modal */
        .page-thumb-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; max-height: 360px; overflow-y: auto; }
        .page-grid-item { border: 2px solid #313244; border-radius: 8px; overflow: hidden; cursor: pointer; position: relative; transition: all .15s; }
        .page-grid-item:hover { border-color: #89b4fa; }
        .page-grid-item.selected { border-color: #cba6f7; }
        .page-grid-overlay { position: absolute; inset: 0; background: rgba(0,0,0,.5); display: none; align-items: center; justify-content: center; gap: 6px; }
        .page-grid-item:hover .page-grid-overlay { display: flex; }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #313244; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #45475a; }
    </style>
</head>
<body>

{{-- ════════════════════════════════════════
     TOP BAR
════════════════════════════════════════ --}}
<div id="topbar">
    <a href="{{ route('home') }}" class="logo">PDF<span>Editor</span></a>
    <div class="separator"></div>
    <span id="filename-display">No file loaded</span>
    <div class="separator"></div>
    <button class="tb-btn" id="btn-undo" onclick="undo()" title="Undo (Ctrl+Z)" disabled>
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 10h10a8 8 0 010 16H3"/><polyline points="3,6 3,10 7,10"/></svg>
        Undo
    </button>
    <button class="tb-btn" id="btn-redo" onclick="redo()" title="Redo (Ctrl+Y)" disabled>
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10H11a8 8 0 000 16h10"/><polyline points="21,6 21,10 17,10"/></svg>
        Redo
    </button>
    <div class="separator"></div>
    <button class="tb-btn" id="btn-pages" onclick="openPagesModal()" title="Manage Pages">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
        Pages
    </button>
    <div class="separator"></div>
    <div id="autosave-dot" title="Auto-saved"></div>
    <span id="autosave-label" style="font-size:11px;color:#a6adc8;display:none;">Saved</span>
    <div class="tb-spacer"></div>
    <button class="tb-btn" id="btn-save" onclick="savePdf()" disabled>
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/><polyline points="17,21 17,13 7,13 7,21"/><polyline points="7,3 7,8 15,8"/></svg>
        Save PDF
    </button>
    <a id="btn-download" class="tb-btn success" style="display:none;text-decoration:none;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7,10 12,15 17,10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        Download
    </a>
</div>

{{-- ════════════════════════════════════════
     MAIN LAYOUT
════════════════════════════════════════ --}}
<div id="main-layout">

    {{-- Tool Sidebar --}}
    <div id="tool-sidebar">
        <div class="tool-group-label">Navigate</div>
        <div class="tool-item active" id="t-select" onclick="setTool('select')" title="Select (V)">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 3l14 9-7 1-4 7z"/></svg>
            Select
        </div>

        <div class="tool-divider"></div>
        <div class="tool-group-label">Edit</div>

        <div class="tool-item" id="t-edit-text" onclick="setTool('edit-text')" title="Edit PDF Text (E)">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            Edit Text
        </div>
        <div class="tool-item" id="t-text" onclick="setTool('text')" title="Add Text (T)">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9.17 15.5H5.83L5 18H3l3.5-10h3L13 18h-2l-.83-2.5zM7.5 8.6L6.3 12.5h2.4L7.5 8.6zM11 4v2h6v2h-6v2h6v2h-6v1h-2V4h2zm7 0h2v11h-2V4z"/></svg>
            Add Text
        </div>
        <div class="tool-item" id="t-image" onclick="setTool('image')" title="Add Image (I)">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21,15 16,10 5,21"/></svg>
            Image
        </div>
        <div class="tool-item" id="t-whiteout" onclick="setTool('whiteout')" title="Whiteout (W)">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="2" fill="white" stroke="currentColor"/><line x1="8" y1="12" x2="16" y2="12" stroke-width="2.5"/></svg>
            Whiteout
        </div>

        <div class="tool-divider"></div>
        <div class="tool-group-label">Annotate</div>

        <div class="tool-item" id="t-highlight" onclick="setTool('highlight')" title="Highlight (H)">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 7H5L3 17h18l-2-10h-4"/><rect x="9" y="3" width="6" height="8" rx="1" fill="#FFFF00" stroke="currentColor" stroke-width="1.5"/></svg>
            Highlight
        </div>
        <div class="tool-item" id="t-underline" onclick="setTool('underline')" title="Underline (U)">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 17a6 6 0 006-6V3h-2.5v8a3.5 3.5 0 01-7 0V3H6v8a6 6 0 006 6zm-7 2v2h14v-2H5z"/></svg>
            Underline
        </div>
        <div class="tool-item" id="t-strikethrough" onclick="setTool('strikethrough')" title="Strikethrough">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M7 11h10v2H7zm1.5-5.9C9.1 4.45 10.06 4 11.16 4c1.17 0 2.11.41 2.79 1.22.68.8 1.03 1.82 1.03 3.07h-2.4c0-.67-.12-1.2-.37-1.59a1.25 1.25 0 00-1.1-.58c-.48 0-.87.15-1.15.45-.28.3-.42.68-.42 1.14 0 .4.18.77.53 1.1H7.55C7.2 8.25 7 7.62 7 6.9c0-.96.34-1.74 1-2.32zm7.58 10.13c-.47 1.17-1.56 1.77-3.27 1.77-1.17 0-2.08-.4-2.7-1.2-.58-.76-.87-1.82-.87-3.18h2.41c0 .79.15 1.38.44 1.79.3.4.73.6 1.27.6.54 0 .95-.16 1.23-.48.28-.32.42-.73.42-1.21 0-.1 0-.2-.02-.29h2.44c.02.19.03.39.03.59 0 .66-.13 1.24-.38 1.61z"/></svg>
            Strike
        </div>
        <div class="tool-item" id="t-draw" onclick="setTool('draw')" title="Draw (D)">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17 3a2.828 2.828 0 114 4L7.5 20.5 2 22l1.5-5.5L17 3z"/></svg>
            Draw
        </div>
        <div class="tool-item" id="t-shape" onclick="setTool('shape')" title="Shapes (S)">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="8" height="8"/><circle cx="17" cy="7" r="4"/><polygon points="12,17 22,22 2,22"/></svg>
            Shapes
        </div>
        <div class="tool-item" id="t-erase" onclick="setTool('erase')" title="Eraser">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 20H7L3 16l9-9 8 8-2.5 2.5"/><path d="M6.0001 13.5l4.5 4.5"/></svg>
            Eraser
        </div>

        <div class="tool-divider"></div>
        <div class="tool-group-label">Sign</div>

        <div class="tool-item" id="t-signature" onclick="openSignatureModal()" title="Signature">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 17c3-2 5-6 8-6 1.5 0 2 1.5 2 3s.5 3 2 3c2 0 3-4 5-4"/><line x1="3" y1="21" x2="21" y2="21"/></svg>
            Sign
        </div>
    </div>

    {{-- Thumbnail Sidebar --}}
    <div id="thumb-sidebar"></div>

    {{-- Canvas / Upload Area --}}
    <div id="canvas-area">

        {{-- Upload State --}}
        <div id="upload-state" style="flex:1;width:100%;">
            <div id="drop-zone"
                 ondragover="event.preventDefault();this.classList.add('drag-over')"
                 ondragleave="this.classList.remove('drag-over')"
                 ondrop="handleDrop(event)">
                <svg width="52" height="52" fill="none" stroke="#45475a" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 16px"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6z"/><polyline points="14,2 14,8 20,8"/><line x1="12" y1="18" x2="12" y2="12"/><polyline points="9,15 12,12 15,15"/></svg>
                <p style="font-size:18px;font-weight:600;color:#cdd6f4;margin-bottom:8px;">Upload your PDF</p>
                <p style="font-size:13px;color:#6c7086;margin-bottom:20px;">Drag &amp; drop or click to browse — up to 10MB</p>
                <label for="pdf-file-input" style="display:inline-block;background:#89b4fa;color:#1e1e2e;padding:10px 28px;border-radius:9px;font-size:13px;font-weight:600;cursor:pointer;">
                    Choose PDF File
                    <input type="file" id="pdf-file-input" accept=".pdf,application/pdf" style="display:none" onchange="loadPdfFile(this.files[0])">
                </label>
                <div id="progress-bar-wrap"><div id="progress-bar"></div></div>
                <p id="upload-error" style="color:#f38ba8;font-size:12px;margin-top:10px;display:none;"></p>
            </div>
        </div>

        {{-- PDF pages rendered here --}}
        <div id="pdf-pages-wrapper" style="display:none;"></div>
    </div>

    {{-- Properties Panel --}}
    <div id="props-panel" class="hidden">
        {{-- Filled dynamically by showProps() --}}
    </div>
</div>

{{-- ════════════════════════════════════════
     BOTTOM BAR
════════════════════════════════════════ --}}
<div id="bottombar">
    <button class="bb-btn" onclick="changePage(-1)">‹ Prev</button>
    <span id="page-info" style="font-size:12px;color:#a6adc8;">Page 1 / 1</span>
    <button class="bb-btn" onclick="changePage(1)">Next ›</button>
    <div style="flex:1"></div>
    <button class="bb-btn" onclick="adjustZoom(-0.15)">−</button>
    <span id="zoom-display">100%</span>
    <button class="bb-btn" onclick="adjustZoom(0.15)">+</button>
    <button class="bb-btn" onclick="setZoom(1.0)">Reset</button>
    <button class="bb-btn" onclick="fitPage()">Fit</button>
    <div style="flex:1"></div>
    <button class="bb-btn" onclick="deleteSelected()" title="Delete selected (Del)">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3,6 5,6 21,6"/><path d="M19,6l-1,14H6L5,6"/><path d="M10,11v6M14,11v6"/><path d="M9,6V4h6v2"/></svg>
        Delete
    </button>
    <button class="bb-btn" onclick="duplicateSelected()" title="Duplicate (Ctrl+D)">⧉ Duplicate</button>
    <button class="bb-btn" onclick="bringForward()" title="Layer up">↑ Forward</button>
    <button class="bb-btn" onclick="sendBackward()" title="Layer down">↓ Back</button>
</div>

{{-- ════════════════════════════════════════
     SIGNATURE MODAL
════════════════════════════════════════ --}}
<div id="sig-modal" class="modal-overlay" style="display:none" onclick="if(event.target===this)closeSigModal()">
    <div class="modal-box">
        <div class="modal-header">
            <span class="modal-title">Add Signature</span>
            <button class="modal-close" onclick="closeSigModal()">✕</button>
        </div>
        <div class="modal-body">
            <div class="tab-row">
                <div class="sig-tab active" onclick="switchSigTab('draw')">✏ Draw</div>
                <div class="sig-tab" onclick="switchSigTab('type')">T Type</div>
                <div class="sig-tab" onclick="switchSigTab('upload')">⬆ Upload</div>
            </div>
            {{-- Draw tab --}}
            <div id="sig-draw-tab">
                <canvas id="sig-draw-canvas" width="420" height="140" style="width:100%;"></canvas>
                <div style="display:flex;justify-content:flex-end;margin-top:8px;">
                    <button class="full-btn ghost" style="width:auto;padding:6px 14px;" onclick="clearSigDraw()">Clear</button>
                </div>
            </div>
            {{-- Type tab --}}
            <div id="sig-type-tab" style="display:none">
                <input type="text" id="sig-type-input" class="prop-input" placeholder="Type your name…" oninput="updateSigPreview()" style="margin-bottom:10px;font-size:14px;">
                <div class="prop-row">
                    <span class="prop-label">Font</span>
                    <select id="sig-font-select" class="prop-select" onchange="updateSigPreview()">
                        <option value="Caveat">Handwritten</option>
                        <option value="Dancing Script">Elegant</option>
                        <option value="Georgia">Classic</option>
                        <option value="Arial">Simple</option>
                    </select>
                </div>
                <div id="sig-type-preview" class="sig-type-preview">Your Signature</div>
            </div>
            {{-- Upload tab --}}
            <div id="sig-upload-tab" style="display:none">
                <div id="img-upload-zone" onclick="document.getElementById('sig-upload-input').click()">
                    <p style="color:#6c7086;font-size:13px;">Click to upload signature image</p>
                    <p style="color:#45475a;font-size:11px;margin-top:4px;">PNG with transparent background works best</p>
                    <input type="file" id="sig-upload-input" accept="image/*" style="display:none" onchange="loadSigUpload(event)">
                </div>
                <canvas id="sig-upload-preview" style="display:none;max-width:100%;border-radius:8px;margin-top:10px;background:#fff;"></canvas>
            </div>
        </div>
        <div class="modal-footer">
            <button class="full-btn ghost" style="width:auto;padding:7px 18px;" onclick="closeSigModal()">Cancel</button>
            <button class="full-btn blue" style="width:auto;padding:7px 18px;" onclick="insertSignature()">Insert Signature</button>
        </div>
    </div>
</div>

{{-- ════════════════════════════════════════
     PAGE MANAGEMENT MODAL
════════════════════════════════════════ --}}
<div id="pages-modal" class="modal-overlay" style="display:none" onclick="if(event.target===this)closePagesModal()">
    <div class="modal-box" style="width:560px;">
        <div class="modal-header">
            <span class="modal-title">Page Manager</span>
            <button class="modal-close" onclick="closePagesModal()">✕</button>
        </div>
        <div class="modal-body">
            <div id="page-grid" class="page-thumb-grid"></div>
            <div style="margin-top:14px;display:flex;gap:8px;flex-wrap:wrap;">
                <button class="full-btn ghost" style="flex:1;" onclick="rotatePage(-90)">↺ Rotate Left</button>
                <button class="full-btn ghost" style="flex:1;" onclick="rotatePage(90)">↻ Rotate Right</button>
                <button class="full-btn red" style="flex:1;" onclick="deletePage()">🗑 Delete Page</button>
            </div>
        </div>
    </div>
</div>

{{-- ════════════════════════════════════════
     IMAGE UPLOAD MODAL
════════════════════════════════════════ --}}
<div id="img-modal" class="modal-overlay" style="display:none" onclick="if(event.target===this)closeImgModal()">
    <div class="modal-box" style="width:400px;">
        <div class="modal-header">
            <span class="modal-title">Insert Image</span>
            <button class="modal-close" onclick="closeImgModal()">✕</button>
        </div>
        <div class="modal-body">
            <div id="img-drop-zone" class="img-upload-zone" onclick="document.getElementById('img-file-input').click()"
                 ondragover="event.preventDefault();this.style.borderColor='#89b4fa'"
                 ondragleave="this.style.borderColor=''"
                 ondrop="handleImgDrop(event)">
                <svg width="36" height="36" fill="none" stroke="#6c7086" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 8px"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21,15 16,10 5,21"/></svg>
                <p style="color:#6c7086;font-size:13px;">Click or drag to upload image</p>
                <p style="color:#45475a;font-size:11px;margin-top:4px;">JPG, PNG, GIF, WebP</p>
                <input type="file" id="img-file-input" accept="image/*" style="display:none" onchange="loadImageFile(event)">
            </div>
        </div>
    </div>
</div>

{{-- Toast --}}
<div id="editor-toast"></div>

{{-- ════════════════════════════════════════
     LIBRARIES
════════════════════════════════════════ --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.3.1/fabric.min.js"></script>
<script src="https://unpkg.com/pdf-lib@1.17.1/dist/pdf-lib.min.js"></script>

<script>
'use strict';

pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

// ═══════════════════════════════════════════════
//  STATE
// ═══════════════════════════════════════════════
let pdfDoc        = null;
let pdfBytes      = null;         // Original PDF uint8array
let pdfName       = 'document.pdf';
let totalPages    = 0;
let currentPage   = 1;
let zoom          = 1.0;
let currentTool   = 'select';
let fabricCanvases= {};           // { pageNum: fabric.Canvas }
let pageViewports = {};           // { pageNum: PDFjsViewport }
let textLayerData = {};           // { pageNum: [{str,x,y,w,h,fontSize,fontName}] }
let coveredItems  = {};           // { 'pageNum_idx': true }
let rotations     = {};           // { pageNum: degrees }
let pageOrder     = [];           // [1,2,3,...] — for page reorder/delete
let undoStack     = {};           // { pageNum: [jsonSnapshot...] }
let redoStack     = {};           // { pageNum: [jsonSnapshot...] }
let autosaveTimer = null;
let activeSigMode = 'draw';
let sigUploadDataUrl = null;
let selectedPageInModal = null;
const UNDO_LIMIT  = 30;

// ═══════════════════════════════════════════════
//  FILE LOADING
// ═══════════════════════════════════════════════
function handleDrop(e) {
    e.preventDefault();
    document.getElementById('drop-zone').classList.remove('drag-over');
    const file = e.dataTransfer.files[0];
    if (file?.type === 'application/pdf') loadPdfFile(file);
    else showToast('Please drop a PDF file.');
}

async function loadPdfFile(file) {
    if (!file) return;
    if (file.size > 10 * 1024 * 1024) return showError('File exceeds 10MB limit.');
    if (file.type !== 'application/pdf') return showError('Only PDF files are allowed.');

    showProgressBar();
    pdfName = file.name;
    document.getElementById('filename-display').textContent = file.name;

    try {
        const buffer = await file.arrayBuffer();
        pdfBytes = new Uint8Array(buffer);

        // Cache in sessionStorage (chunked to avoid stack overflow on large PDFs)
        try {
            let binary = '';
            const chunk = 8192;
            for (let i = 0; i < pdfBytes.length; i += chunk) {
                binary += String.fromCharCode(...pdfBytes.subarray(i, i + chunk));
            }
            sessionStorage.setItem('pdf_bytes', btoa(binary));
            sessionStorage.setItem('pdf_name', pdfName);
        } catch(e) { /* storage full or too large */ }

        await initEditor(pdfBytes);
    } catch(err) {
        showError('Failed to load PDF. ' + err.message);
    }
}

async function initEditor(bytes) {
    // Keep an independent copy — PDF.js may transfer the ArrayBuffer to its worker,
    // detaching the original buffer and making any shared Uint8Array view read as zeros.
    pdfBytes = bytes.slice();
    // Give PDF.js its own copy so transferring it doesn't affect pdfBytes
    pdfDoc = await pdfjsLib.getDocument({ data: bytes.slice() }).promise;
    totalPages = pdfDoc.numPages;
    pageOrder  = Array.from({ length: totalPages }, (_, i) => i + 1);

    // Init undo/redo stacks
    for (let i = 1; i <= totalPages; i++) { undoStack[i] = []; redoStack[i] = []; }

    // Show editor UI
    document.getElementById('upload-state').style.display   = 'none';
    document.getElementById('pdf-pages-wrapper').style.display = 'flex';
    document.getElementById('pdf-pages-wrapper').style.flexDirection = 'column';
    document.getElementById('pdf-pages-wrapper').style.alignItems = 'center';
    document.getElementById('btn-save').disabled = false;
    document.getElementById('btn-pages').disabled = false;

    await renderAllPages();
    restoreEditorState();
    startAutosave();
    hideProgressBar();

    gtag('event', 'pdf_opened', { page_count: totalPages });
}

// ═══════════════════════════════════════════════
//  RENDERING
// ═══════════════════════════════════════════════
async function renderAllPages() {
    const wrapper = document.getElementById('pdf-pages-wrapper');
    wrapper.innerHTML = '';
    document.getElementById('thumb-sidebar').innerHTML = '';
    fabricCanvases = {}; pageViewports = {}; textLayerData = {}; coveredItems = {};

    for (const pageNum of pageOrder) {
        await renderPage(pageNum, wrapper);
    }
    updatePageInfo();
}

async function renderPage(pageNum, wrapper) {
    const page     = await pdfDoc.getPage(pageNum);
    const rotation = (rotations[pageNum] || 0);
    const viewport = page.getViewport({ scale: zoom, rotation });
    pageViewports[pageNum] = viewport;

    // Page container
    const div = document.createElement('div');
    div.id = `pc-${pageNum}`;
    div.className = 'page-container';
    div.style.width  = viewport.width  + 'px';
    div.style.height = viewport.height + 'px';

    // PDF raster canvas
    const pdfCanvas = document.createElement('canvas');
    pdfCanvas.width  = viewport.width;
    pdfCanvas.height = viewport.height;
    pdfCanvas.style.display = 'block';
    pdfCanvas.style.position = 'absolute';

    // Text highlight overlay (shown in edit-text mode)
    const textLayer = document.createElement('div');
    textLayer.id = `tl-${pageNum}`;
    textLayer.style.cssText = `position:absolute;top:0;left:0;width:${viewport.width}px;height:${viewport.height}px;pointer-events:none;display:none;`;

    // Fabric canvas container
    const fabricWrap = document.createElement('div');
    fabricWrap.style.cssText = `position:absolute;top:0;left:0;width:${viewport.width}px;height:${viewport.height}px;`;
    const fabricEl = document.createElement('canvas');
    fabricEl.id = `fc-${pageNum}`;
    fabricWrap.appendChild(fabricEl);

    div.appendChild(pdfCanvas);
    div.appendChild(textLayer);
    div.appendChild(fabricWrap);
    wrapper.appendChild(div);

    // Render PDF
    await page.render({ canvasContext: pdfCanvas.getContext('2d'), viewport }).promise;

    // Extract text layer async
    extractTextLayer(page, viewport, pageNum, textLayer);

    // Init Fabric
    const fc = new fabric.Canvas(`fc-${pageNum}`, {
        width: viewport.width, height: viewport.height,
        isDrawingMode: false, selection: true,
        preserveObjectStacking: true,
    });

    fc.on('object:added',    () => scheduleAutosave());
    fc.on('object:modified', () => { captureUndo(pageNum); scheduleAutosave(); });
    fc.on('object:removed',  () => { captureUndo(pageNum); scheduleAutosave(); });
    fc.on('mouse:down',    opt => onMouseDown(opt, pageNum));
    fc.on('mouse:move',    opt => onMouseMove(opt, pageNum));
    fc.on('mouse:up',      opt => onMouseUp(opt, pageNum));
    fc.on('mouse:dblclick',opt => onDblClick(opt, pageNum));
    fc.on('selection:created', opt => onSelection(opt.selected[0]));
    fc.on('selection:updated', opt => onSelection(opt.selected[0]));
    fc.on('selection:cleared', () => onSelection(null));

    fabricCanvases[pageNum] = fc;

    // Thumbnail
    buildThumbnail(page, pageNum, viewport);
}

async function buildThumbnail(page, pageNum, viewport) {
    const scale = 90 / viewport.width;
    const tv = page.getViewport({ scale, rotation: rotations[pageNum] || 0 });
    const tc = document.createElement('canvas');
    tc.width = tv.width; tc.height = tv.height; tc.style.width = '100%';
    await page.render({ canvasContext: tc.getContext('2d'), viewport: tv }).promise;

    const wrap = document.createElement('div');
    wrap.className = 'thumb-item';
    wrap.id = `thumb-${pageNum}`;
    wrap.onclick = () => scrollToPage(pageNum);
    wrap.appendChild(tc);
    const lbl = document.createElement('div');
    lbl.className = 'thumb-num';
    lbl.textContent = pageNum;
    wrap.appendChild(lbl);
    document.getElementById('thumb-sidebar').appendChild(wrap);
}

// ═══════════════════════════════════════════════
//  PDF TEXT EXTRACTION (for edit-text tool)
// ═══════════════════════════════════════════════
async function extractTextLayer(page, viewport, pageNum, textLayerDiv) {
    try {
        const tc = await page.getTextContent();
        const groups = mergeTextRuns(tc.items, viewport);
        textLayerData[pageNum] = groups;

        for (let i = 0; i < groups.length; i++) {
            const g = groups[i];
            const zone = document.createElement('div');
            zone.dataset.g = i; zone.dataset.p = pageNum;
            zone.style.cssText = `position:absolute;left:${g.x}px;top:${g.y}px;width:${g.w}px;height:${g.h}px;cursor:text;border-radius:2px;`;
            zone.addEventListener('mouseenter', () => { if (currentTool === 'edit-text') zone.style.background = 'rgba(137,180,250,.18)'; });
            zone.addEventListener('mouseleave', () => { zone.style.background = ''; });
            zone.addEventListener('click', e => { e.stopPropagation(); if (currentTool === 'edit-text') captureTextGroup(pageNum, i); });
            textLayerDiv.appendChild(zone);
        }
    } catch(e) { textLayerData[pageNum] = []; }
}

// Merge consecutive text items on the same line into word groups
function mergeTextRuns(items, viewport) {
    const mapped = [];
    for (const item of items) {
        if (!item.str?.trim()) continue;
        const tx   = pdfjsLib.Util.transform(viewport.transform, item.transform);
        const bbox = [0,0,0,0];
        pdfjsLib.Util.axialAlignedBoundingBox([0, 0, item.width, item.height], tx, bbox);
        const x = bbox[0], y = bbox[1], w = bbox[2]-bbox[0], h = bbox[3]-bbox[1];
        if (w <= 0 || h <= 0) continue;
        const fontSize = Math.round(Math.sqrt(tx[0]*tx[0]+tx[1]*tx[1]));
        mapped.push({ str: item.str, x, y, w, h, fontSize, fontName: item.fontName });
    }

    // Sort top-to-bottom, left-to-right
    mapped.sort((a,b) => a.y - b.y || a.x - b.x);

    // Merge runs on same line
    const groups = [];
    let cur = null;
    for (const item of mapped) {
        if (cur && Math.abs(item.y - cur.y) < cur.h * 0.5 && (item.x - (cur.x + cur.w)) < cur.fontSize * 2) {
            cur.str += ' ' + item.str;
            cur.w    = (item.x + item.w) - cur.x;
            cur.h    = Math.max(cur.h, item.h);
        } else {
            if (cur) groups.push(cur);
            cur = { ...item };
        }
    }
    if (cur) groups.push(cur);
    return groups;
}

function captureTextGroup(pageNum, idx) {
    const key = `${pageNum}_${idx}`;
    if (coveredItems[key]) return;
    const g  = textLayerData[pageNum]?.[idx];
    if (!g)  return;
    const fc = fabricCanvases[pageNum];

    const cover = new fabric.Rect({
        left: g.x - 1, top: g.y - 1, width: g.w + 2, height: g.h + 6,
        fill: '#ffffff', selectable: false, evented: false,
        data: { type: 'cover' },
    });
    const itext = new fabric.IText(g.str, {
        left: g.x, top: g.y,
        fontSize: Math.max(g.fontSize || 12, 8),
        fontFamily: resolveFontFamily(g.fontName),
        fill: '#000000', selectable: true, evented: true, editable: true,
        data: { type: 'pdf-text' },
    });

    fc.add(cover, itext);
    fc.setActiveObject(itext);
    itext.enterEditing(); itext.selectAll();
    coveredItems[key] = true;

    // Hide the zone
    const zone = document.querySelector(`[data-g="${idx}"][data-p="${pageNum}"]`);
    if (zone) { zone.style.pointerEvents = 'none'; zone.style.background = ''; }

    syncProps(itext);
    fc.renderAll();
    captureUndo(pageNum);
}

function resolveFontFamily(name) {
    if (!name) return 'Arial';
    const n = name.toLowerCase();
    if (n.includes('times')||n.includes('roman')) return 'Times New Roman';
    if (n.includes('courier')||n.includes('mono')) return 'Courier New';
    if (n.includes('georgia')) return 'Georgia';
    if (n.includes('verdana')) return 'Verdana';
    return 'Arial';
}

function toggleTextLayer(show) {
    for (let p = 1; p <= totalPages; p++) {
        const el = document.getElementById(`tl-${p}`);
        if (el) { el.style.display = show ? 'block' : 'none'; el.style.pointerEvents = show ? 'auto' : 'none'; }
    }
}

// ═══════════════════════════════════════════════
//  TOOLS
// ═══════════════════════════════════════════════
const TOOL_DEFS = {
    'select':        { cursor: 'default', draw: false, selection: true },
    'edit-text':     { cursor: 'text',    draw: false, selection: true },
    'text':          { cursor: 'text',    draw: false, selection: false },
    'image':         { cursor: 'default', draw: false, selection: false },
    'whiteout':      { cursor: 'crosshair', draw: false, selection: false },
    'highlight':     { cursor: 'crosshair', draw: false, selection: false },
    'underline':     { cursor: 'crosshair', draw: false, selection: false },
    'strikethrough': { cursor: 'crosshair', draw: false, selection: false },
    'draw':          { cursor: 'crosshair', draw: true,  selection: false },
    'shape':         { cursor: 'crosshair', draw: false, selection: false },
    'erase':         { cursor: 'crosshair', draw: true,  selection: false },
};

function setTool(tool) {
    currentTool = tool;

    // Update sidebar
    document.querySelectorAll('.tool-item').forEach(el => el.classList.remove('active'));
    const btn = document.getElementById(`t-${tool}`);
    if (btn) btn.classList.add('active');

    // Configure all canvases
    const def = TOOL_DEFS[tool] || TOOL_DEFS['select'];
    Object.entries(fabricCanvases).forEach(([p, fc]) => {
        fc.isDrawingMode = def.draw;
        fc.selection     = def.selection;
        fc.defaultCursor = def.cursor;

        fc.getObjects().forEach(obj => {
            // Cover rects must always stay non-interactive
            if (obj.data?.type === 'cover') { obj.selectable = false; obj.evented = false; return; }
            const isText = obj.type === 'i-text' || obj.type === 'text';
            if (tool === 'select') {
                obj.selectable = true; obj.evented = true;
            } else if (tool === 'text' || tool === 'edit-text') {
                // Keep placed text objects interactive so user can click to re-edit them
                obj.selectable = isText; obj.evented = isText;
            } else {
                obj.selectable = false; obj.evented = false;
            }
        });
        fc.renderAll();

        if (tool === 'draw') {
            const color = document.getElementById('pp-draw-color')?.value || '#e11d48';
            const size  = parseInt(document.getElementById('pp-brush-size')?.value || 3);
            fc.freeDrawingBrush = new fabric.PencilBrush(fc);
            fc.freeDrawingBrush.color = color;
            fc.freeDrawingBrush.width = size;
            fc.freeDrawingBrush.strokeLineCap = 'round';
        } else if (tool === 'erase') {
            fc.freeDrawingBrush = new fabric.PencilBrush(fc);
            fc.freeDrawingBrush.color = '#ffffff';
            fc.freeDrawingBrush.width = parseInt(document.getElementById('pp-erase-size')?.value || 20);
        }
        fc.renderAll();
    });

    // Text layer visibility
    toggleTextLayer(tool === 'edit-text');

    // Show properties panel
    showProps(tool);

    // Tool hints
    const hints = {
        'edit-text':     '💡 Click on existing PDF text to edit it.',
        'text':          '💡 Click anywhere on the PDF to add text.',
        'whiteout':      '💡 Click and drag to draw a white rectangle (covers content).',
        'highlight':     '💡 Click and drag to highlight an area.',
        'underline':     '💡 Click and drag under text to underline.',
        'strikethrough': '💡 Click and drag across text to strikethrough.',
        'draw':          '💡 Draw freehand. Hold Shift to draw straight lines.',
        'shape':         '💡 Click and drag to draw a shape.',
        'erase':         '💡 Draw over any annotation to erase it.',
        'image':         '💡 Choose an image to insert.',
    };
    if (hints[tool]) showToast(hints[tool], 3500);

    if (tool === 'image') { openImgModal(); }
}

// ═══════════════════════════════════════════════
//  MOUSE HANDLERS
// ═══════════════════════════════════════════════
let _shapeStart = null, _activeShape = null, _shapePageNum = null;
let _annotStart = null, _activeAnnot = null;

function onMouseDown(opt, pageNum) {
    const fc  = fabricCanvases[pageNum];
    if (!fc)  return;
    const ptr = fc.getPointer(opt.e);

    if (currentTool === 'select') {
        if (opt.target?.type === 'i-text' || opt.target?.type === 'text') {
            // Single-click on placed text → enter edit mode immediately (like Sejda)
            fc.setActiveObject(opt.target);
            opt.target.enterEditing();
        }
    } else if (currentTool === 'edit-text') {
        if (opt.target?.type === 'i-text' || opt.target?.type === 'text') {
            fc.setActiveObject(opt.target); opt.target.enterEditing(); opt.target.selectAll(); return;
        }
        // No fabric object at click → hit-test against original PDF text
        if (!opt.target) { const hit = hitTestText(pageNum, ptr.x, ptr.y); if (hit !== null) captureTextGroup(pageNum, hit); }
    } else if (currentTool === 'text') {
        if (opt.target?.type === 'i-text' || opt.target?.type === 'text') {
            // Click on existing text → re-enter edit mode
            fc.setActiveObject(opt.target);
            opt.target.enterEditing();
        } else if (!opt.target) {
            addText(fc, ptr.x, ptr.y);
        }
    } else if (currentTool === 'whiteout' && !opt.target) {
        startAnnotRect(fc, ptr, '#ffffff', '#ffffff', 0, pageNum, 'whiteout');
    } else if (currentTool === 'highlight' && !opt.target) {
        const color = getSwatchColor('pp-hl-swatches') || '#FFFF00';
        const opacity = (parseInt(document.getElementById('pp-hl-opacity')?.value || 50)) / 100;
        startAnnotRect(fc, ptr, color, color, opacity, pageNum, 'highlight');
    } else if (currentTool === 'underline' && !opt.target) {
        startAnnotLine(fc, ptr, pageNum, 'underline', getSwatchColor('pp-ul-swatches') || '#1d4ed8', 2.5);
    } else if (currentTool === 'strikethrough' && !opt.target) {
        startAnnotLine(fc, ptr, pageNum, 'strikethrough', getSwatchColor('pp-st-swatches') || '#dc2626', 2.5);
    } else if (currentTool === 'shape' && !opt.target) {
        startShape(fc, ptr, pageNum);
    }
}

function onMouseMove(opt, pageNum) {
    const fc = fabricCanvases[pageNum];
    if (!fc) return;
    const ptr = fc.getPointer(opt.e);
    if (_activeAnnot && _annotStart && _shapePageNum === pageNum) updateAnnot(ptr);
    if (_activeShape && _shapeStart && _shapePageNum === pageNum) updateShape(ptr, opt.e.shiftKey);
}

function onMouseUp(opt, pageNum) {
    if (_activeAnnot) { _activeAnnot = null; _annotStart = null; captureUndo(pageNum); }
    if (_activeShape) { _activeShape = null; _shapeStart = null; captureUndo(pageNum); }
    _shapePageNum = null;
}

function onDblClick(opt, pageNum) {
    if (!opt.target) return;
    const fc = fabricCanvases[pageNum];
    if (opt.target.type === 'i-text') {
        fc.setActiveObject(opt.target); opt.target.enterEditing(); opt.target.selectAll();
        if (currentTool !== 'edit-text' && currentTool !== 'text') setTool('edit-text');
    }
}

function onSelection(obj) { syncProps(obj); }

// ═══════════════════════════════════════════════
//  ANNOTATION HELPERS
// ═══════════════════════════════════════════════
function startAnnotRect(fc, ptr, stroke, fill, opacity, pageNum, type) {
    _annotStart = { x: ptr.x, y: ptr.y };
    _shapePageNum = pageNum;
    const rect = new fabric.Rect({
        left: ptr.x, top: ptr.y, width: 1, height: 1,
        fill, stroke, opacity, strokeWidth: type === 'whiteout' ? 0 : 1,
        selectable: false, evented: false, data: { type },
    });
    fc.add(rect);
    _activeAnnot = rect;
}

function startAnnotLine(fc, ptr, pageNum, type, stroke, strokeWidth) {
    _annotStart = { x: ptr.x, y: ptr.y };
    _shapePageNum = pageNum;
    const line = new fabric.Line([ptr.x, ptr.y, ptr.x, ptr.y], {
        stroke, strokeWidth, selectable: false, evented: false, data: { type },
    });
    fc.add(line);
    _activeAnnot = line;
}

function updateAnnot(ptr) {
    const obj = _activeAnnot;
    if (!obj) return;
    if (obj.type === 'rect') {
        const x = Math.min(ptr.x, _annotStart.x), y = Math.min(ptr.y, _annotStart.y);
        obj.set({ left: x, top: y, width: Math.abs(ptr.x - _annotStart.x), height: Math.abs(ptr.y - _annotStart.y) });
    } else if (obj.type === 'line') {
        obj.set({ x2: ptr.x, y2: ptr.y });
    }
    _activeAnnot.canvas?.renderAll();
}

// ═══════════════════════════════════════════════
//  TEXT
// ═══════════════════════════════════════════════
function addText(fc, x, y) {
    const family = document.getElementById('pp-font-family')?.value || 'Arial';
    const size   = parseInt(document.getElementById('pp-font-size')?.value || 16);
    const color  = document.getElementById('pp-text-color')?.value || '#000000';
    const bold   = document.getElementById('pp-bold')?.classList.contains('active');
    const italic = document.getElementById('pp-italic')?.classList.contains('active');

    const t = new fabric.IText('Type here', {
        left: x, top: y, fontFamily: family, fontSize: size, fill: color,
        fontWeight: bold ? 'bold' : 'normal', fontStyle: italic ? 'italic' : 'normal',
        selectable: true, evented: true, editable: true,
    });
    fc.add(t);
    fc.setActiveObject(t);
    t.enterEditing(); t.selectAll();
    syncProps(t);
    captureUndo(currentPage);
}

function hitTestText(pageNum, x, y) {
    const items = textLayerData[pageNum] || [];
    for (let i = 0; i < items.length; i++) {
        const key = `${pageNum}_${i}`;
        if (coveredItems[key]) continue;
        const { x: ix, y: iy, w, h } = items[i];
        if (x >= ix - 4 && x <= ix + w + 4 && y >= iy - 4 && y <= iy + h + 4) return i;
    }
    return null;
}

// ═══════════════════════════════════════════════
//  SHAPES
// ═══════════════════════════════════════════════
let _shapeType = 'rect';
function setShapeType(t) {
    _shapeType = t;
    document.querySelectorAll('.shape-type-btn').forEach(b => b.classList.toggle('active', b.dataset.shape === t));
}

function startShape(fc, ptr, pageNum) {
    _shapeStart  = { x: ptr.x, y: ptr.y };
    _shapePageNum = pageNum;
    const stroke = document.getElementById('pp-shape-stroke')?.value || '#e11d48';
    const fill   = document.getElementById('pp-shape-fill')?.value   || 'transparent';
    const sw     = parseInt(document.getElementById('pp-shape-sw')?.value || 2);
    let shape;

    if (_shapeType === 'rect') {
        shape = new fabric.Rect({ left: ptr.x, top: ptr.y, width: 1, height: 1, fill, stroke, strokeWidth: sw });
    } else if (_shapeType === 'circle') {
        shape = new fabric.Ellipse({ left: ptr.x, top: ptr.y, rx: 1, ry: 1, fill, stroke, strokeWidth: sw });
    } else if (_shapeType === 'line') {
        shape = new fabric.Line([ptr.x, ptr.y, ptr.x, ptr.y], { stroke, strokeWidth: sw });
    } else if (_shapeType === 'arrow') {
        shape = new fabric.Line([ptr.x, ptr.y, ptr.x, ptr.y], { stroke, strokeWidth: sw, data: { type: 'arrow' } });
    } else if (_shapeType === 'triangle') {
        shape = new fabric.Triangle({ left: ptr.x, top: ptr.y, width: 1, height: 1, fill, stroke, strokeWidth: sw });
    }
    if (shape) { fc.add(shape); _activeShape = shape; }
}

function updateShape(ptr, shift) {
    const obj = _activeShape;
    if (!obj) return;
    let w = ptr.x - _shapeStart.x, h = ptr.y - _shapeStart.y;
    if (shift) h = w; // Constrain proportions

    if (obj.type === 'rect' || obj.type === 'triangle') {
        obj.set({ left: Math.min(ptr.x, _shapeStart.x), top: Math.min(ptr.y, _shapeStart.y), width: Math.abs(w), height: Math.abs(h) });
    } else if (obj.type === 'ellipse') {
        obj.set({ left: Math.min(ptr.x, _shapeStart.x), top: Math.min(ptr.y, _shapeStart.y), rx: Math.abs(w)/2, ry: Math.abs(h)/2 });
    } else if (obj.type === 'line') {
        obj.set({ x2: ptr.x, y2: ptr.y });
    }
    obj.canvas?.renderAll();
}

// ═══════════════════════════════════════════════
//  IMAGE INSERT
// ═══════════════════════════════════════════════
function openImgModal()  { document.getElementById('img-modal').style.display = 'flex'; }
function closeImgModal() { document.getElementById('img-modal').style.display = 'none'; }

function handleImgDrop(e) {
    e.preventDefault();
    loadImageFile({ target: { files: e.dataTransfer.files } });
}

function loadImageFile(e) {
    const file = e.target?.files?.[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = ev => {
        fabric.Image.fromURL(ev.target.result, img => {
            const fc = fabricCanvases[currentPage];
            if (!fc) return;
            const vp = pageViewports[currentPage];
            const maxW = vp.width * 0.6;
            if (img.width > maxW) img.scaleToWidth(maxW);
            img.set({ left: (vp.width - img.getScaledWidth()) / 2, top: (vp.height - img.getScaledHeight()) / 2 });
            fc.add(img);
            fc.setActiveObject(img);
            fc.renderAll();
            captureUndo(currentPage);
            closeImgModal();
        });
    };
    reader.readAsDataURL(file);
}

// ═══════════════════════════════════════════════
//  SIGNATURE
// ═══════════════════════════════════════════════
let sigCtx = null, sigDrawing = false;

function openSignatureModal() {
    document.getElementById('sig-modal').style.display = 'flex';
    setTimeout(initSigCanvas, 50);
}
function closeSigModal() { document.getElementById('sig-modal').style.display = 'none'; }

function switchSigTab(tab) {
    activeSigMode = tab;
    document.querySelectorAll('.sig-tab').forEach((el, i) => {
        el.classList.toggle('active', ['draw','type','upload'][i] === tab);
    });
    document.getElementById('sig-draw-tab').style.display   = tab === 'draw'   ? 'block' : 'none';
    document.getElementById('sig-type-tab').style.display   = tab === 'type'   ? 'block' : 'none';
    document.getElementById('sig-upload-tab').style.display = tab === 'upload' ? 'block' : 'none';
    if (tab === 'draw') initSigCanvas();
}

function initSigCanvas() {
    const canvas = document.getElementById('sig-draw-canvas');
    if (canvas._init) return;
    canvas._init = true;
    sigCtx = canvas.getContext('2d');
    sigCtx.strokeStyle = '#1e1e2e'; sigCtx.lineWidth = 2.5; sigCtx.lineCap = 'round'; sigCtx.lineJoin = 'round';

    const getPos = e => {
        const r = canvas.getBoundingClientRect();
        const src = e.touches?.[0] || e;
        return [(src.clientX - r.left) * (canvas.width / r.width), (src.clientY - r.top) * (canvas.height / r.height)];
    };
    let lastX, lastY;
    const start = e => { sigDrawing = true; [lastX,lastY] = getPos(e); };
    const move  = e => {
        if (!sigDrawing) return; e.preventDefault();
        const [x,y] = getPos(e);
        sigCtx.beginPath(); sigCtx.moveTo(lastX,lastY); sigCtx.lineTo(x,y); sigCtx.stroke();
        [lastX,lastY] = [x,y];
    };
    const end = () => sigDrawing = false;
    canvas.addEventListener('mousedown', start); canvas.addEventListener('mousemove', move); canvas.addEventListener('mouseup', end);
    canvas.addEventListener('touchstart', start, {passive:false}); canvas.addEventListener('touchmove', move, {passive:false}); canvas.addEventListener('touchend', end);
}

function clearSigDraw() {
    const c = document.getElementById('sig-draw-canvas');
    c.getContext('2d').clearRect(0, 0, c.width, c.height);
}

function updateSigPreview() {
    const text = document.getElementById('sig-type-input').value || 'Your Signature';
    const font = document.getElementById('sig-font-select').value;
    const el   = document.getElementById('sig-type-preview');
    el.textContent = text;
    el.style.fontFamily = font;
}

function loadSigUpload(e) {
    const file = e.target.files[0]; if (!file) return;
    const reader = new FileReader();
    reader.onload = ev => {
        sigUploadDataUrl = ev.target.result;
        const prev = document.getElementById('sig-upload-preview');
        prev.style.display = 'block';
        const img = new Image();
        img.onload = () => {
            prev.width = img.width; prev.height = img.height;
            prev.style.maxWidth = '100%';
            prev.getContext('2d').drawImage(img, 0, 0);
        };
        img.src = ev.target.result;
    };
    reader.readAsDataURL(file);
}

function insertSignature() {
    const fc = fabricCanvases[currentPage]; if (!fc) return;
    const vp = pageViewports[currentPage];

    const placeImage = dataUrl => {
        fabric.Image.fromURL(dataUrl, img => {
            const maxW = vp.width * 0.4;
            if (img.width > maxW) img.scaleToWidth(maxW);
            img.set({ left: (vp.width - img.getScaledWidth()) / 2, top: vp.height * 0.7 });
            fc.add(img); fc.setActiveObject(img); fc.renderAll();
            captureUndo(currentPage); closeSigModal();
        });
    };

    if (activeSigMode === 'draw') {
        const c = document.getElementById('sig-draw-canvas');
        // Check if canvas is empty
        const data = c.getContext('2d').getImageData(0,0,c.width,c.height).data;
        if (!data.some(v => v !== 0)) return showToast('Please draw your signature first.');
        placeImage(c.toDataURL());
    } else if (activeSigMode === 'type') {
        const text = document.getElementById('sig-type-input').value.trim();
        if (!text) return showToast('Please type your signature.');
        const font = document.getElementById('sig-font-select').value;
        // Render typed signature to offscreen canvas
        const oc = document.createElement('canvas');
        oc.width = 400; oc.height = 120;
        const ctx = oc.getContext('2d');
        ctx.font = `56px "${font}"`;
        ctx.fillStyle = '#1e1e2e';
        ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
        ctx.fillText(text, 200, 60);
        placeImage(oc.toDataURL());
    } else if (activeSigMode === 'upload') {
        if (!sigUploadDataUrl) return showToast('Please upload a signature image.');
        placeImage(sigUploadDataUrl);
    }
}

// ═══════════════════════════════════════════════
//  PROPERTIES PANEL (Context-sensitive)
// ═══════════════════════════════════════════════
function showProps(toolOrObj) {
    const panel = document.getElementById('props-panel');

    const templates = {
        'select': selectProps,
        'edit-text': textProps,
        'text': textProps,
        'highlight': highlightProps,
        'underline': annotLineProps('Underline Color', 'pp-ul-swatches', '#1d4ed8'),
        'strikethrough': annotLineProps('Strike Color', 'pp-st-swatches', '#dc2626'),
        'draw': drawProps,
        'shape': shapeProps,
        'erase': eraseProps,
        'whiteout': whiteoutInfo,
        'image': imageInfo,
    };

    const html = templates[toolOrObj] ? templates[toolOrObj]() : '';
    if (!html) { panel.classList.add('hidden'); return; }
    panel.classList.remove('hidden');
    panel.innerHTML = html;
    bindPropEvents();
}

function syncProps(obj) {
    if (!obj) { showProps(currentTool); return; }
    if (obj.type === 'i-text' || obj.type === 'text') {
        showPropsForTextObj(obj);
    } else {
        showProps(currentTool);
    }
}

function showPropsForTextObj(obj) {
    const panel = document.getElementById('props-panel');
    panel.classList.remove('hidden');
    panel.innerHTML = textProps();
    bindPropEvents();
    // Sync values
    const set = (id, val) => { const el = document.getElementById(id); if (el) el.value = val; };
    set('pp-font-family', obj.fontFamily || 'Arial');
    set('pp-font-size',   obj.fontSize   || 16);
    set('pp-text-color',  obj.fill       || '#000000');
    const setActive = (id, cond) => document.getElementById(id)?.classList.toggle('active', cond);
    setActive('pp-bold',      obj.fontWeight === 'bold');
    setActive('pp-italic',    obj.fontStyle  === 'italic');
    setActive('pp-underline', !!obj.underline);
    // Text alignment
    document.querySelectorAll('.pp-align').forEach(btn => btn.classList.toggle('active', btn.dataset.align === (obj.textAlign || 'left')));
}

function textProps() {
    return `
    <div class="panel-section">
        <div class="panel-title">Text</div>
        <div style="margin-bottom:8px;">
            <select id="pp-font-family" class="prop-select" style="width:100%">
                ${['Arial','Times New Roman','Courier New','Georgia','Verdana','Helvetica','Trebuchet MS','Impact','Comic Sans MS'].map(f=>`<option>${f}</option>`).join('')}
            </select>
        </div>
        <div class="prop-row">
            <span class="prop-label">Size</span>
            <input id="pp-font-size" class="prop-input" type="number" value="16" min="6" max="144" style="width:70px;">
            <input id="pp-text-color" class="prop-color" type="color" value="#000000">
        </div>
        <div class="prop-row">
            <div class="btn-row">
                <div class="icon-btn" id="pp-bold"      onclick="toggleStyle('bold')">B</div>
                <div class="icon-btn" id="pp-italic"    onclick="toggleStyle('italic')" style="font-style:italic">I</div>
                <div class="icon-btn" id="pp-underline" onclick="toggleStyle('underline')" style="text-decoration:underline">U</div>
                <div class="icon-btn pp-align" data-align="left"   onclick="setAlign('left')"  title="Align left">≡</div>
                <div class="icon-btn pp-align" data-align="center" onclick="setAlign('center')" title="Center">≡</div>
                <div class="icon-btn pp-align" data-align="right"  onclick="setAlign('right')"  title="Align right">≡</div>
            </div>
        </div>
    </div>
    <div class="panel-section">
        <div class="panel-title">Line Height</div>
        <input type="range" id="pp-line-height" min="0.8" max="3" step="0.1" value="1.2" class="prop-input" style="padding:0;border:none;background:transparent;">
    </div>`;
}

function highlightProps() {
    const colors = ['#FFFF00','#FF6B6B','#4ADE80','#60A5FA','#F97316','#E879F9','#FB923C','#34D399','#FCD34D','#A78BFA'];
    return `
    <div class="panel-section">
        <div class="panel-title">Highlight</div>
        <div class="color-swatches" id="pp-hl-swatches">
            ${colors.map((c,i)=>`<div class="swatch${i===0?' active':''}" style="background:${c}" onclick="selectSwatch(this,'pp-hl-swatches','${c}')"></div>`).join('')}
        </div>
        <div style="margin-top:10px;">
            <div class="prop-row">
                <span class="prop-label">Opacity</span>
                <input id="pp-hl-opacity" type="range" min="10" max="90" value="50" style="flex:1">
                <span id="pp-hl-opacity-val" class="prop-label">50%</span>
            </div>
        </div>
    </div>`;
}

function annotLineProps(label, swatchId, defaultColor) {
    return () => {
        const colors = ['#1d4ed8','#dc2626','#16a34a','#ca8a04','#7c3aed','#0e7490','#000000'];
        return `
        <div class="panel-section">
            <div class="panel-title">${label}</div>
            <div class="color-swatches" id="${swatchId}">
                ${colors.map((c,i)=>`<div class="swatch${i===0?' active':''}" style="background:${c}" onclick="selectSwatch(this,'${swatchId}','${c}')"></div>`).join('')}
            </div>
        </div>`;
    };
}

function drawProps() {
    return `
    <div class="panel-section">
        <div class="panel-title">Draw</div>
        <div class="prop-row">
            <span class="prop-label">Color</span>
            <input id="pp-draw-color" class="prop-color" type="color" value="#e11d48">
        </div>
        <div class="prop-row">
            <span class="prop-label">Size</span>
            <input id="pp-brush-size" type="range" min="1" max="50" value="3" style="flex:1">
            <span id="pp-brush-val" class="prop-label">3px</span>
        </div>
        <div class="prop-row">
            <span class="prop-label">Opacity</span>
            <input id="pp-draw-opacity" type="range" min="10" max="100" value="100" style="flex:1">
        </div>
    </div>`;
}

function eraseProps() {
    return `
    <div class="panel-section">
        <div class="panel-title">Eraser</div>
        <div class="prop-row">
            <span class="prop-label">Size</span>
            <input id="pp-erase-size" type="range" min="5" max="80" value="20" style="flex:1">
            <span id="pp-erase-val" class="prop-label">20px</span>
        </div>
    </div>`;
}

function shapeProps() {
    return `
    <div class="panel-section">
        <div class="panel-title">Shape Type</div>
        <div style="display:flex;flex-wrap:wrap;gap:5px;margin-bottom:6px;">
            ${[['rect','▭ Rect'],['circle','○ Circle'],['line','— Line'],['arrow','→ Arrow'],['triangle','△ Triangle']].map(
                ([s,l])=>`<div class="icon-btn shape-type-btn${s==='rect'?' active':''}" data-shape="${s}" onclick="setShapeType('${s}')" style="width:auto;padding:4px 8px;font-size:11px;">${l}</div>`
            ).join('')}
        </div>
    </div>
    <div class="panel-section">
        <div class="panel-title">Style</div>
        <div class="prop-row">
            <span class="prop-label">Border</span>
            <input id="pp-shape-stroke" class="prop-color" type="color" value="#e11d48">
        </div>
        <div class="prop-row">
            <span class="prop-label">Fill</span>
            <input id="pp-shape-fill" class="prop-color" type="color" value="#e11d48">
            <input id="pp-shape-fill-opacity" type="range" min="0" max="100" value="0" style="flex:1;margin-left:6px;" title="Fill opacity">
        </div>
        <div class="prop-row">
            <span class="prop-label">Width</span>
            <input id="pp-shape-sw" type="range" min="1" max="20" value="2" style="flex:1">
            <span id="pp-shape-sw-val" class="prop-label">2px</span>
        </div>
    </div>`;
}

function selectProps() {
    return `
    <div class="panel-section">
        <div class="panel-title">Selection</div>
        <p style="font-size:11px;color:#6c7086;line-height:1.6;">
            Click an object to select it.<br>
            Drag to move or resize.<br>
            Double-click text to edit.<br>
            <kbd style="background:#313244;padding:1px 5px;border-radius:3px;font-size:10px;">Del</kbd> to delete.
        </p>
    </div>
    <div class="panel-section">
        <div class="panel-title">Arrange</div>
        <div style="display:flex;flex-direction:column;gap:5px;">
            <button class="full-btn ghost" onclick="bringForward()">↑ Bring Forward</button>
            <button class="full-btn ghost" onclick="sendBackward()">↓ Send Backward</button>
            <button class="full-btn ghost" onclick="bringToFront()">⤒ Bring to Front</button>
            <button class="full-btn ghost" onclick="sendToBack()">⤓ Send to Back</button>
        </div>
    </div>`;
}

function whiteoutInfo() {
    return `
    <div class="panel-section">
        <div class="panel-title">Whiteout</div>
        <p style="font-size:11px;color:#6c7086;line-height:1.6;">Draw a white rectangle to cover content you want to hide or replace.</p>
    </div>`;
}

function imageInfo() {
    return `
    <div class="panel-section">
        <div class="panel-title">Image</div>
        <p style="font-size:11px;color:#6c7086;line-height:1.6;">Upload and place an image on the PDF page.</p>
        <button class="full-btn blue" style="margin-top:8px;" onclick="openImgModal()">Choose Image…</button>
    </div>`;
}

function bindPropEvents() {
    // Font family
    document.getElementById('pp-font-family')?.addEventListener('change', e => applyToActiveText('fontFamily', e.target.value));
    // Font size
    document.getElementById('pp-font-size')?.addEventListener('input', e => applyToActiveText('fontSize', parseInt(e.target.value)));
    // Text color
    document.getElementById('pp-text-color')?.addEventListener('input', e => applyToActiveText('fill', e.target.value));
    // Line height
    document.getElementById('pp-line-height')?.addEventListener('input', e => applyToActiveText('lineHeight', parseFloat(e.target.value)));
    // Highlight opacity
    const hlOp = document.getElementById('pp-hl-opacity');
    if (hlOp) hlOp.addEventListener('input', e => { document.getElementById('pp-hl-opacity-val').textContent = e.target.value + '%'; });
    // Brush size
    const bs = document.getElementById('pp-brush-size');
    if (bs) bs.addEventListener('input', e => {
        document.getElementById('pp-brush-val').textContent = e.target.value + 'px';
        Object.values(fabricCanvases).forEach(fc => { if (fc.freeDrawingBrush) fc.freeDrawingBrush.width = parseInt(e.target.value); });
    });
    // Erase size
    const es = document.getElementById('pp-erase-size');
    if (es) es.addEventListener('input', e => {
        document.getElementById('pp-erase-val').textContent = e.target.value + 'px';
        Object.values(fabricCanvases).forEach(fc => { if (fc.freeDrawingBrush && currentTool === 'erase') fc.freeDrawingBrush.width = parseInt(e.target.value); });
    });
    // Draw color
    document.getElementById('pp-draw-color')?.addEventListener('input', e => {
        Object.values(fabricCanvases).forEach(fc => { if (fc.freeDrawingBrush && currentTool === 'draw') fc.freeDrawingBrush.color = e.target.value; });
    });
    // Shape stroke width
    const ssw = document.getElementById('pp-shape-sw');
    if (ssw) ssw.addEventListener('input', e => { document.getElementById('pp-shape-sw-val').textContent = e.target.value + 'px'; });
}

function applyToActiveText(prop, value) {
    for (const fc of Object.values(fabricCanvases)) {
        const obj = fc.getActiveObject();
        if (obj && (obj.type === 'i-text' || obj.type === 'text')) {
            obj.set(prop, value); fc.renderAll(); scheduleAutosave(); return;
        }
    }
}

function toggleStyle(style) {
    const btn = document.getElementById(`pp-${style}`);
    btn?.classList.toggle('active');
    for (const fc of Object.values(fabricCanvases)) {
        const obj = fc.getActiveObject();
        if (!obj || (obj.type !== 'i-text' && obj.type !== 'text')) continue;
        if (style === 'bold')      obj.set('fontWeight', obj.fontWeight === 'bold'   ? 'normal' : 'bold');
        if (style === 'italic')    obj.set('fontStyle',  obj.fontStyle  === 'italic' ? 'normal' : 'italic');
        if (style === 'underline') obj.set('underline', !obj.underline);
        fc.renderAll(); scheduleAutosave(); return;
    }
}

function setAlign(align) {
    document.querySelectorAll('.pp-align').forEach(b => b.classList.toggle('active', b.dataset.align === align));
    applyToActiveText('textAlign', align);
}

function getSwatchColor(swatchContainerId) {
    return document.querySelector(`#${swatchContainerId} .swatch.active`)?.style.background || null;
}

function selectSwatch(el, containerId, color) {
    document.querySelectorAll(`#${containerId} .swatch`).forEach(s => s.classList.remove('active'));
    el.classList.add('active');
}

// ═══════════════════════════════════════════════
//  OBJECT OPERATIONS
// ═══════════════════════════════════════════════
function getActiveFC() {
    for (const fc of Object.values(fabricCanvases)) { if (fc.getActiveObject()) return fc; }
    return fabricCanvases[currentPage];
}

function deleteSelected() {
    const fc = getActiveFC(); if (!fc) return;
    const obj = fc.getActiveObject();
    if (obj) { fc.remove(obj); fc.discardActiveObject(); fc.renderAll(); captureUndo(currentPage); }
}

function duplicateSelected() {
    const fc = getActiveFC(); if (!fc) return;
    const obj = fc.getActiveObject(); if (!obj) return;
    obj.clone(cloned => {
        cloned.set({ left: obj.left + 20, top: obj.top + 20, evented: true });
        fc.add(cloned); fc.setActiveObject(cloned); fc.renderAll(); captureUndo(currentPage);
    });
}

function bringForward()  { const fc = getActiveFC(); fc?.getActiveObject() && fc.bringForward(fc.getActiveObject()); fc?.renderAll(); }
function sendBackward()  { const fc = getActiveFC(); fc?.getActiveObject() && fc.sendBackwards(fc.getActiveObject()); fc?.renderAll(); }
function bringToFront()  { const fc = getActiveFC(); fc?.getActiveObject() && fc.bringToFront(fc.getActiveObject()); fc?.renderAll(); }
function sendToBack()    { const fc = getActiveFC(); fc?.getActiveObject() && fc.sendToBack(fc.getActiveObject()); fc?.renderAll(); }

// ═══════════════════════════════════════════════
//  UNDO / REDO
// ═══════════════════════════════════════════════
function captureUndo(pageNum) {
    const fc = fabricCanvases[pageNum]; if (!fc) return;
    const json = JSON.stringify(fc.toJSON(['data']));
    if (!undoStack[pageNum]) undoStack[pageNum] = [];
    undoStack[pageNum].push(json);
    if (undoStack[pageNum].length > UNDO_LIMIT) undoStack[pageNum].shift();
    if (!redoStack[pageNum]) redoStack[pageNum] = [];
    redoStack[pageNum] = [];
    updateUndoButtons();
}

function undo() {
    const stack = undoStack[currentPage]; if (!stack?.length) return;
    const fc = fabricCanvases[currentPage]; if (!fc) return;
    if (!redoStack[currentPage]) redoStack[currentPage] = [];
    redoStack[currentPage].push(JSON.stringify(fc.toJSON(['data'])));
    const state = stack.pop();
    fc.loadFromJSON(JSON.parse(state), () => fc.renderAll());
    updateUndoButtons();
}

function redo() {
    const stack = redoStack[currentPage]; if (!stack?.length) return;
    const fc = fabricCanvases[currentPage]; if (!fc) return;
    if (!undoStack[currentPage]) undoStack[currentPage] = [];
    undoStack[currentPage].push(JSON.stringify(fc.toJSON(['data'])));
    const state = stack.pop();
    fc.loadFromJSON(JSON.parse(state), () => fc.renderAll());
    updateUndoButtons();
}

function updateUndoButtons() {
    document.getElementById('btn-undo').disabled = !(undoStack[currentPage]?.length > 0);
    document.getElementById('btn-redo').disabled = !(redoStack[currentPage]?.length > 0);
}

// ═══════════════════════════════════════════════
//  NAVIGATION & ZOOM
// ═══════════════════════════════════════════════
function changePage(delta) {
    const newPage = currentPage + delta;
    if (newPage >= 1 && newPage <= totalPages) scrollToPage(newPage);
}

function scrollToPage(pageNum) {
    currentPage = pageNum;
    const el = document.getElementById(`pc-${pageNum}`);
    el?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    document.querySelectorAll('.thumb-item').forEach(t => t.classList.toggle('active', t.id === `thumb-${pageNum}`));
    updatePageInfo();
}

function updatePageInfo() {
    document.getElementById('page-info').textContent = `Page ${currentPage} / ${totalPages}`;
}

function adjustZoom(delta) { setZoom(zoom + delta); }
function setZoom(z) {
    zoom = Math.max(0.25, Math.min(4, z));
    document.getElementById('zoom-display').textContent = Math.round(zoom * 100) + '%';
    const states = {};
    for (const [p, fc] of Object.entries(fabricCanvases)) states[p] = fc.toJSON(['data']);
    renderAllPages().then(() => {
        for (const [p, state] of Object.entries(states)) {
            fabricCanvases[p]?.loadFromJSON(state, () => fabricCanvases[p].renderAll());
        }
        restoreTextHighlight();
    });
}

function fitPage() {
    const area = document.getElementById('canvas-area');
    const vp   = pageViewports[currentPage];
    if (!vp) return;
    const z = Math.min((area.clientWidth - 60) / (vp.width / zoom), (area.clientHeight - 40) / (vp.height / zoom));
    setZoom(z);
}

function restoreTextHighlight() {
    if (currentTool === 'edit-text') toggleTextLayer(true);
}

// ═══════════════════════════════════════════════
//  PAGE MANAGEMENT
// ═══════════════════════════════════════════════
function openPagesModal() {
    if (!pdfDoc) { showToast('Load a PDF first.'); return; }
    const grid = document.getElementById('page-grid');
    grid.innerHTML = '';
    selectedPageInModal = null;

    pageOrder.forEach(async (pageNum) => {
        const item = document.createElement('div');
        item.className = 'page-grid-item';
        item.dataset.page = pageNum;

        const page = await pdfDoc.getPage(pageNum);
        const vp   = page.getViewport({ scale: 0.15 });
        const tc   = document.createElement('canvas');
        tc.width   = vp.width; tc.height = vp.height; tc.style.width = '100%';
        await page.render({ canvasContext: tc.getContext('2d'), viewport: vp }).promise;

        const overlay = document.createElement('div');
        overlay.className = 'page-grid-overlay';
        overlay.innerHTML = `<span style="color:#fff;font-size:11px;font-weight:600;">Page ${pageNum}</span>`;

        const numBadge = document.createElement('div');
        numBadge.textContent = pageNum;
        numBadge.style.cssText = 'font-size:10px;color:#6c7086;text-align:center;padding:3px;';

        item.appendChild(tc);
        item.appendChild(overlay);
        item.appendChild(numBadge);
        item.addEventListener('click', () => {
            selectedPageInModal = pageNum;
            document.querySelectorAll('.page-grid-item').forEach(el => el.classList.remove('selected'));
            item.classList.add('selected');
        });
        grid.appendChild(item);
    });

    document.getElementById('pages-modal').style.display = 'flex';
}

function closePagesModal() { document.getElementById('pages-modal').style.display = 'none'; }

async function rotatePage(degrees) {
    const p = selectedPageInModal || currentPage;
    rotations[p] = ((rotations[p] || 0) + degrees + 360) % 360;
    closePagesModal();
    await rerenderPage(p);
    showToast(`Page ${p} rotated ${degrees > 0 ? 'right' : 'left'}.`);
}

async function deletePage() {
    if (totalPages <= 1) { showToast('Cannot delete the only page.'); return; }
    const p = selectedPageInModal || currentPage;
    if (!confirm(`Delete page ${p}?`)) return;
    pageOrder = pageOrder.filter(n => n !== p);
    totalPages = pageOrder.length;
    delete fabricCanvases[p]; delete textLayerData[p]; delete coveredItems[p];
    closePagesModal();
    await renderAllPages();
    scrollToPage(Math.min(currentPage, totalPages));
    showToast(`Page ${p} deleted.`);
}

async function rerenderPage(pageNum) {
    const oldDiv = document.getElementById(`pc-${pageNum}`);
    if (oldDiv) oldDiv.remove();
    delete fabricCanvases[pageNum];
    const wrapper = document.getElementById('pdf-pages-wrapper');
    await renderPage(pageNum, wrapper);
    showToast(`Page ${pageNum} re-rendered.`);
}

// ═══════════════════════════════════════════════
//  AUTOSAVE
// ═══════════════════════════════════════════════
function startAutosave() { autosaveTimer = setInterval(performAutosave, 30000); }

function scheduleAutosave() { clearTimeout(window._asDly); window._asDly = setTimeout(performAutosave, 4000); }

function performAutosave() {
    if (!pdfDoc) return;
    try {
        const state = {};
        for (const [p, fc] of Object.entries(fabricCanvases)) state[p] = fc.toJSON(['data']);
        localStorage.setItem('peo_editor_state', JSON.stringify(state));
        localStorage.setItem('peo_rotations',    JSON.stringify(rotations));
        showAutosaved();
    } catch(e) { /* storage full */ }
}

function restoreEditorState() {
    try {
        const saved = localStorage.getItem('peo_editor_state');
        if (!saved) return;
        const state = JSON.parse(saved);
        for (const [p, json] of Object.entries(state)) {
            const fc = fabricCanvases[parseInt(p)];
            if (fc) fc.loadFromJSON(json, () => fc.renderAll());
        }
    } catch(e) { /* corrupt */ }
}

function showAutosaved() {
    document.getElementById('autosave-dot').style.display = 'inline-block';
    document.getElementById('autosave-label').style.display = 'inline';
    clearTimeout(window._asDotTimer);
    window._asDotTimer = setTimeout(() => {
        document.getElementById('autosave-dot').style.display = 'none';
        document.getElementById('autosave-label').style.display = 'none';
    }, 2500);
}

// ═══════════════════════════════════════════════
//  SAVE & DOWNLOAD
// ═══════════════════════════════════════════════
async function savePdf() {
    const btn = document.getElementById('btn-save');
    btn.disabled = true; btn.textContent = '⏳ Saving…';

    try {
        if (!pdfBytes) throw new Error('No PDF loaded. Please upload a file first.');

        // Use pdf-lib from window global (UMD bundle)
        const pdfLibMod = window.PDFLib;
        if (!pdfLibMod) throw new Error('pdf-lib not loaded. Please refresh and try again.');

        const pdfLibDoc = await pdfLibMod.PDFDocument.load(pdfBytes, { ignoreEncryption: true });
        const pdfPages  = pdfLibDoc.getPages();

        for (let i = 0; i < pageOrder.length; i++) {
            const pageNum = pageOrder[i];
            const fc = fabricCanvases[pageNum];
            if (!fc || fc.getObjects().length === 0) continue;

            const pdfPage = pdfPages[pageNum - 1];
            if (!pdfPage) continue;
            const { width: pgW, height: pgH } = pdfPage.getSize();

            // Export Fabric canvas to PNG (no multiplier to keep memory manageable)
            const dataUrl  = fc.toDataURL({ format: 'png', multiplier: 1 });
            const base64   = dataUrl.split(',')[1];

            // Fast base64 → Uint8Array (avoid Uint8Array.from spread which is O(n) slow)
            const binary   = atob(base64);
            const imgBytes = new Uint8Array(binary.length);
            for (let j = 0; j < binary.length; j++) imgBytes[j] = binary.charCodeAt(j);

            const pngImage = await pdfLibDoc.embedPng(imgBytes);

            // PDF origin is bottom-left; draw annotation layer covering full page
            pdfPage.drawImage(pngImage, { x: 0, y: 0, width: pgW, height: pgH });
        }

        const editedBytes = await pdfLibDoc.save();
        const blob = new Blob([editedBytes], { type: 'application/pdf' });
        const url  = URL.createObjectURL(blob);

        // Show download button
        const dl = document.getElementById('btn-download');
        dl.href = url;
        dl.download = 'edited_' + pdfName;
        dl.style.display = 'flex';

        // Auto-trigger download
        const a = document.createElement('a');
        a.href = url; a.download = 'edited_' + pdfName;
        document.body.appendChild(a); a.click(); document.body.removeChild(a);

        showToast('✓ PDF saved and downloaded!', 3000);

        gtag('event', 'pdf_saved');
        @if(config('analytics.ads_conversion_id'))
        gtag('event', 'conversion', { send_to: '{{ config('analytics.ads_conversion_id') }}/{{ config('analytics.ads_conversion_label') }}' });
        @endif

    } catch(err) {
        console.error('savePdf error:', err);
        showToast('⚠ Save failed: ' + err.message, 5000);
    } finally {
        btn.disabled = false;
        btn.innerHTML = `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/><polyline points="17,21 17,13 7,13 7,21"/><polyline points="7,3 7,8 15,8"/></svg> Save PDF`;
    }
}

// ═══════════════════════════════════════════════
//  KEYBOARD SHORTCUTS
// ═══════════════════════════════════════════════
document.addEventListener('keydown', e => {
    const tag = document.activeElement.tagName;
    if (tag === 'INPUT' || tag === 'TEXTAREA' || document.activeElement.contentEditable === 'true') return;

    if (e.ctrlKey || e.metaKey) {
        if (e.key === 'z') { e.preventDefault(); undo(); }
        if (e.key === 'y') { e.preventDefault(); redo(); }
        if (e.key === 's') { e.preventDefault(); savePdf(); }
        if (e.key === 'd') { e.preventDefault(); duplicateSelected(); }
        if (e.key === 'a') {
            e.preventDefault();
            const fc = fabricCanvases[currentPage]; if (fc) { fc.discardActiveObject(); fc.getObjects().forEach(o => fc._activeObjects?.push(o)); fc.renderAll(); }
        }
    } else {
        if (e.key === 'Delete' || e.key === 'Backspace') { e.preventDefault(); deleteSelected(); }
        if (e.key === 'Escape') {
            const fc = fabricCanvases[currentPage]; fc?.discardActiveObject(); fc?.renderAll();
            if (currentTool !== 'select') setTool('select');
        }
        if (e.key === 'v' || e.key === 'V') setTool('select');
        if (e.key === 'e' || e.key === 'E') setTool('edit-text');
        if (e.key === 't' || e.key === 'T') setTool('text');
        if (e.key === 'h' || e.key === 'H') setTool('highlight');
        if (e.key === 'd' || e.key === 'D') setTool('draw');
        if (e.key === 's' || e.key === 'S') setTool('shape');
        if (e.key === 'w' || e.key === 'W') setTool('whiteout');
        if (e.key === 'i' || e.key === 'I') setTool('image');
    }
});

// Mouse wheel zoom
document.getElementById('canvas-area').addEventListener('wheel', e => {
    if (!e.ctrlKey) return;
    e.preventDefault();
    adjustZoom(e.deltaY > 0 ? -0.1 : 0.1);
}, { passive: false });

// ═══════════════════════════════════════════════
//  UTILITIES
// ═══════════════════════════════════════════════
let _toastT = null;
function showToast(msg, ms = 3000) {
    const el = document.getElementById('editor-toast');
    el.textContent = msg; el.style.opacity = '1';
    clearTimeout(_toastT);
    _toastT = setTimeout(() => el.style.opacity = '0', ms);
}

function showError(msg) {
    const el = document.getElementById('upload-error');
    el.textContent = msg; el.style.display = 'block';
    hideProgressBar();
}

function showProgressBar() { document.getElementById('progress-bar-wrap').style.display = 'block'; animateProgressBar(); }
function hideProgressBar() { document.getElementById('progress-bar-wrap').style.display = 'none'; document.getElementById('progress-bar').style.width = '0%'; }
function animateProgressBar() {
    let p = 0;
    const bar = document.getElementById('progress-bar');
    const iv = setInterval(() => { p = Math.min(p + Math.random() * 12, 85); bar.style.width = p + '%'; if (p >= 85) clearInterval(iv); }, 200);
}

function gtag() { window.dataLayer = window.dataLayer || []; window.dataLayer.push(arguments); }
window.dataLayer = window.dataLayer || [];

// ═══════════════════════════════════════════════
//  BOOT — restore from session if available
// ═══════════════════════════════════════════════
window.addEventListener('DOMContentLoaded', () => {
    const saved = sessionStorage.getItem('pdf_bytes');
    const name  = sessionStorage.getItem('pdf_name');
    if (saved && name) {
        showToast('Restoring your previous session…', 2500);
        const bytes = Uint8Array.from(atob(saved), c => c.charCodeAt(0));
        pdfName = name;
        document.getElementById('filename-display').textContent = name;
        initEditor(bytes);
    }

    // Show select props on load
    showProps('select');
});
</script>
@livewireScripts
</body>
</html>
