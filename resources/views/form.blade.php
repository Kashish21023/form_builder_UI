@extends('layouts.admin')

@section('content')

{{-- ═══════════════════════════════════════════════════════
     FORM BUILDER — complete rewrite
     Tech: vanilla JS, HTML5 DnD, Bootstrap 4/5 (from layout),
           no extra libraries, no inline style soup
  ═══════════════════════════════════════════════════════ --}}

<style>
/* ── Reset & base ─────────────────────────────────────── */
*, *::before, *::after { box-sizing: border-box; }

:root {
  --fb-primary:   #4361ee;
  --fb-primary-h: #3451d1;
  --fb-danger:    #ef233c;
  --fb-success:   #06d6a0;
  --fb-warn:      #f4a261;
  --fb-surface:   #f8f9fe;
  --fb-card:      #ffffff;
  --fb-border:    #e2e8f0;
  --fb-text:      #1e293b;
  --fb-muted:     #64748b;
  --fb-radius:    10px;
  --fb-shadow:    0 2px 12px rgba(67,97,238,.08);
}

/* ── Layout wrapper ───────────────────────────────────── */
.fb-wrapper {
  margin-left: 260px;
  padding: 0 0 40px;
  min-height: 100vh;
  background: var(--fb-surface);
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
  color: var(--fb-text);
}

@media (max-width: 1024px) {
  .fb-wrapper { margin-left: 0; padding-top: 70px; }
}

/* ── Header bar ───────────────────────────────────────── */
.fb-header {
  background: var(--fb-card);
  border-bottom: 1px solid var(--fb-border);
  padding: 16px 28px;
  position: sticky;
  top: 0;
  z-index: 100;
  display: flex;
  align-items: flex-start;
  gap: 12px;
  flex-wrap: wrap;
}

.fb-title-wrap { flex: 1; min-width: 260px; }

.fb-title-input {
  width: 100%;
  font-size: 1.25rem;
  font-weight: 600;
  border: none;
  border-bottom: 2px solid transparent;
  background: transparent;
  color: var(--fb-text);
  padding: 4px 0;
  outline: none;
  transition: border-color .2s;
}
.fb-title-input:focus { border-bottom-color: var(--fb-primary); }
.fb-title-meta { font-size: .75rem; color: var(--fb-muted); margin-top: 2px; }
.fb-title-meta a { color: var(--fb-primary); text-decoration: none; }

/* ── Tab bar ──────────────────────────────────────────── */
.fb-tabs {
  background: var(--fb-card);
  border-bottom: 1px solid var(--fb-border);
  padding: 0 28px;
  display: flex;
  gap: 0;
}
.fb-tab {
  padding: 12px 20px;
  font-size: .875rem;
  font-weight: 500;
  color: var(--fb-muted);
  border: none;
  background: none;
  cursor: pointer;
  border-bottom: 3px solid transparent;
  transition: color .2s, border-color .2s;
}
.fb-tab.active { color: var(--fb-primary); border-bottom-color: var(--fb-primary); }

/* ── Main two-col layout ──────────────────────────────── */
.fb-body {
  display: grid;
  grid-template-columns: 1fr 320px;
  gap: 0;
  min-height: calc(100vh - 120px);
}
@media (max-width: 1024px) {
  .fb-body { grid-template-columns: 1fr; }
}

/* ── Canvas (left) ────────────────────────────────────── */
.fb-canvas-wrap {
  padding: 24px 28px;
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.fb-canvas {
  min-height: 460px;
  border: 2px dashed var(--fb-border);
  border-radius: var(--fb-radius);
  background: var(--fb-card);
  padding: 20px;
  position: relative;
  transition: border-color .2s, background .2s;
}
.fb-canvas.drag-over {
  border-color: var(--fb-primary);
  background: #f0f3ff;
}

.fb-empty {
  position: absolute;
  inset: 0;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 12px;
  color: var(--fb-muted);
  pointer-events: none;
}
.fb-empty svg { opacity: .3; }
.fb-empty p { font-size: .875rem; margin: 0; }

/* ── Placed field card ────────────────────────────────── */
.fb-field-card {
  background: var(--fb-card);
  border: 1.5px solid var(--fb-border);
  border-radius: var(--fb-radius);
  padding: 14px 16px;
  margin-bottom: 12px;
  cursor: default;
  transition: border-color .2s, box-shadow .2s;
  position: relative;
}
.fb-field-card:hover { border-color: var(--fb-primary); box-shadow: var(--fb-shadow); }
.fb-field-card.selected { border-color: var(--fb-primary); box-shadow: 0 0 0 3px rgba(67,97,238,.15); }
.fb-field-card.drag-placeholder { opacity: .4; border: 2px dashed var(--fb-primary); }

.fb-field-header {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 10px;
}
.fb-drag-handle {
  cursor: grab;
  color: var(--fb-muted);
  flex-shrink: 0;
  user-select: none;
}
.fb-drag-handle:active { cursor: grabbing; }

.fb-field-label {
  font-size: .825rem;
  font-weight: 600;
  color: var(--fb-text);
  flex: 1;
}
.fb-field-label .required-star { color: var(--fb-danger); margin-left: 2px; }

.fb-field-actions {
  display: flex;
  gap: 4px;
  margin-left: auto;
}
.fb-action-btn {
  width: 28px; height: 28px;
  border-radius: 6px;
  border: 1px solid var(--fb-border);
  background: var(--fb-surface);
  color: var(--fb-muted);
  cursor: pointer;
  display: flex; align-items: center; justify-content: center;
  font-size: 13px;
  transition: background .15s, color .15s, border-color .15s;
}
.fb-action-btn:hover { background: var(--fb-primary); color: #fff; border-color: var(--fb-primary); }
.fb-action-btn.danger:hover { background: var(--fb-danger); border-color: var(--fb-danger); }

/* Preview inputs — interactive */
.fb-preview { pointer-events: auto; }
.fb-preview input,
.fb-preview select,
.fb-preview textarea {
  width: 100%;
  padding: 8px 12px;
  border: 1px solid var(--fb-border);
  border-radius: 6px;
  background: var(--fb-surface);
  font-size: .825rem;
  color: var(--fb-muted);
  outline: none;
  resize: none;
}
.fb-preview textarea { min-height: 70px; }
.fb-preview .radio-group,
.fb-preview .check-group { display: flex; flex-wrap: wrap; gap: 12px; }
.fb-preview .radio-group label,
.fb-preview .check-group label {
  display: flex; align-items: center; gap: 6px;
  font-size: .8rem; color: var(--fb-muted);
}

/* structural fields */
.fb-field-title   { font-size: 1.1rem; font-weight: 700; color: var(--fb-text); padding: 4px 0; }
.fb-field-desc    { font-size: .85rem; color: var(--fb-muted); font-style: italic; }
.fb-field-newline { height: 12px; }
.fb-field-pagebreak { border: none; border-top: 2px dashed #cbd5e1; margin: 4px 0; }
.fb-field-hidden  { display: flex; align-items: center; gap: 8px; font-size: .78rem; color: var(--fb-muted); background: #fff7ed; border: 1px dashed var(--fb-warn); border-radius: 6px; padding: 6px 10px; }
.fb-field-hidden svg { color: var(--fb-warn); flex-shrink:0; }

/* ── Footer actions ───────────────────────────────────── */
.fb-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 16px 28px;
  background: var(--fb-card);
  border-top: 1px solid var(--fb-border);
  margin-top: auto;
}
.fb-btn {
  padding: 9px 22px;
  border-radius: 8px;
  font-size: .875rem;
  font-weight: 500;
  cursor: pointer;
  border: none;
  transition: background .15s, transform .1s;
}
.fb-btn:active { transform: scale(.97); }
.fb-btn-outline { background: transparent; border: 1.5px solid var(--fb-border); color: var(--fb-muted); }
.fb-btn-outline:hover { border-color: var(--fb-danger); color: var(--fb-danger); }
.fb-btn-primary { background: var(--fb-primary); color: #fff; }
.fb-btn-primary:hover { background: var(--fb-primary-h); }

/* ── Right panel ──────────────────────────────────────── */
.fb-panel {
  background: var(--fb-card);
  border-left: 1px solid var(--fb-border);
  display: flex;
  flex-direction: column;
}

.fb-panel-tabs {
  display: flex;
  border-bottom: 1px solid var(--fb-border);
}
.fb-panel-tab {
  flex: 1;
  padding: 13px 8px;
  font-size: .8rem;
  font-weight: 600;
  color: var(--fb-muted);
  border: none;
  background: none;
  cursor: pointer;
  border-bottom: 3px solid transparent;
  transition: color .2s, border-color .2s;
  letter-spacing: .02em;
  text-transform: uppercase;
}
.fb-panel-tab.active { color: var(--fb-primary); border-bottom-color: var(--fb-primary); }

.fb-panel-body { padding: 16px; flex: 1; overflow-y: auto; }

/* ── Field palette grid ───────────────────────────────── */
.fb-palette-section { margin-bottom: 18px; }
.fb-palette-label {
  font-size: .7rem;
  font-weight: 700;
  letter-spacing: .06em;
  text-transform: uppercase;
  color: var(--fb-muted);
  margin-bottom: 8px;
}
.fb-palette-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }

.fb-tile {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 5px;
  padding: 10px 6px;
  border: 1.5px solid var(--fb-border);
  border-radius: 8px;
  background: var(--fb-surface);
  cursor: grab;
  font-size: .75rem;
  font-weight: 500;
  color: var(--fb-text);
  text-align: center;
  transition: border-color .15s, background .15s, transform .1s;
  user-select: none;
}
.fb-tile:hover { border-color: var(--fb-primary); background: #f0f3ff; color: var(--fb-primary); }
.fb-tile:active { transform: scale(.95); }
.fb-tile svg { opacity: .7; }
.fb-tile:hover svg { opacity: 1; }

/* ── Field options panel ──────────────────────────────── */
.fb-options-empty {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 10px;
  padding: 40px 16px;
  color: var(--fb-muted);
  text-align: center;
  font-size: .825rem;
}

.fb-form-group { margin-bottom: 14px; }
.fb-form-label {
  display: block;
  font-size: .75rem;
  font-weight: 600;
  color: var(--fb-muted);
  margin-bottom: 5px;
  text-transform: uppercase;
  letter-spacing: .04em;
}
.fb-form-control {
  width: 100%;
  padding: 7px 11px;
  border: 1.5px solid var(--fb-border);
  border-radius: 7px;
  font-size: .825rem;
  color: var(--fb-text);
  background: var(--fb-surface);
  outline: none;
  transition: border-color .2s;
}
.fb-form-control:focus { border-color: var(--fb-primary); background: #fff; }

.fb-toggle-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 8px 0;
  border-bottom: 1px solid var(--fb-border);
}
.fb-toggle-row:last-child { border-bottom: none; }
.fb-toggle-label { font-size: .825rem; color: var(--fb-text); }

/* toggle switch */
.fb-switch { position: relative; display: inline-flex; width: 38px; height: 22px; }
.fb-switch input { opacity: 0; width: 0; height: 0; }
.fb-slider {
  position: absolute; inset: 0;
  background: var(--fb-border);
  border-radius: 22px;
  cursor: pointer;
  transition: background .2s;
}
.fb-slider::before {
  content: '';
  position: absolute;
  width: 16px; height: 16px;
  left: 3px; top: 3px;
  background: #fff;
  border-radius: 50%;
  transition: transform .2s;
}
.fb-switch input:checked + .fb-slider { background: var(--fb-primary); }
.fb-switch input:checked + .fb-slider::before { transform: translateX(16px); }

/* options list (dropdown/radio/checkbox) */
.fb-option-row {
  display: flex;
  align-items: center;
  gap: 6px;
  margin-bottom: 7px;
}
.fb-option-row input { flex: 1; }
.fb-option-remove {
  width: 26px; height: 26px;
  border-radius: 6px;
  border: 1px solid var(--fb-border);
  background: var(--fb-surface);
  color: var(--fb-danger);
  cursor: pointer;
  display: flex; align-items: center; justify-content: center;
  font-size: 15px;
  flex-shrink: 0;
  transition: background .15s;
}
.fb-option-remove:hover { background: #ffeef2; }

.fb-add-option {
  font-size: .8rem;
  color: var(--fb-primary);
  background: none;
  border: none;
  cursor: pointer;
  padding: 4px 0;
  font-weight: 600;
}
.fb-add-option:hover { text-decoration: underline; }

.fb-delete-field {
  width: 100%;
  padding: 9px;
  border-radius: 8px;
  border: 1.5px solid var(--fb-danger);
  background: transparent;
  color: var(--fb-danger);
  font-size: .825rem;
  font-weight: 600;
  cursor: pointer;
  margin-top: 18px;
  transition: background .15s;
}
.fb-delete-field:hover { background: #ffeef2; }

/* ── Section divider ──────────────────────────────────── */
.fb-divider {
  font-size: .7rem;
  font-weight: 700;
  letter-spacing: .06em;
  text-transform: uppercase;
  color: var(--fb-muted);
  margin: 18px 0 10px;
  display: flex;
  align-items: center;
  gap: 8px;
}
.fb-divider::after { content: ''; flex: 1; height: 1px; background: var(--fb-border); }

/* ── Toast ────────────────────────────────────────────── */
.fb-toast-container {
  position: fixed;
  bottom: 24px;
  right: 24px;
  z-index: 9999;
  display: flex;
  flex-direction: column;
  gap: 8px;
}
.fb-toast {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 12px 18px;
  border-radius: 10px;
  background: var(--fb-text);
  color: #fff;
  font-size: .825rem;
  font-weight: 500;
  box-shadow: 0 4px 20px rgba(0,0,0,.2);
  animation: toastIn .25s ease;
  min-width: 220px;
}
.fb-toast.success { background: #0f766e; }
.fb-toast.warning { background: #b45309; }
@keyframes toastIn { from { opacity:0; transform: translateY(10px); } to { opacity:1; transform:none; } }

/* ── Delete confirm inline ────────────────────────────── */
.fb-delete-confirm {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 6px 10px;
  background: #fff1f2;
  border: 1px solid #fecdd3;
  border-radius: 7px;
  font-size: .78rem;
  color: var(--fb-danger);
  font-weight: 500;
}
.fb-delete-confirm button {
  padding: 3px 10px;
  border-radius: 5px;
  border: none;
  cursor: pointer;
  font-size: .75rem;
  font-weight: 600;
}
.fb-delete-confirm .confirm-yes { background: var(--fb-danger); color: #fff; }
.fb-delete-confirm .confirm-no  { background: var(--fb-border); color: var(--fb-text); }

/* ── JSON Modal ───────────────────────────────────────── */
.fb-modal-backdrop {
  position: fixed; inset: 0;
  background: rgba(15,23,42,.5);
  z-index: 1000;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
}
.fb-modal {
  background: var(--fb-card);
  border-radius: 14px;
  width: 100%;
  max-width: 680px;
  max-height: 85vh;
  display: flex;
  flex-direction: column;
  box-shadow: 0 20px 60px rgba(0,0,0,.25);
  animation: modalIn .2s ease;
}
@keyframes modalIn { from { opacity:0; transform:scale(.95); } to { opacity:1; transform:none; } }
.fb-modal-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 18px 22px;
  border-bottom: 1px solid var(--fb-border);
}
.fb-modal-title { font-size: 1rem; font-weight: 700; color: var(--fb-text); }
.fb-modal-close {
  width: 32px; height: 32px;
  border-radius: 8px;
  border: 1px solid var(--fb-border);
  background: var(--fb-surface);
  cursor: pointer;
  display: flex; align-items: center; justify-content: center;
  font-size: 16px;
  color: var(--fb-muted);
}
.fb-modal-close:hover { background: var(--fb-border); }
.fb-modal-body { padding: 18px 22px; overflow-y: auto; flex: 1; }
.fb-json-output {
  background: #0f172a;
  color: #e2e8f0;
  padding: 18px;
  border-radius: 8px;
  font-family: 'Fira Code', 'Cascadia Code', monospace;
  font-size: .8rem;
  line-height: 1.7;
  overflow-x: auto;
  white-space: pre;
  margin: 0;
}
.fb-modal-footer {
  padding: 14px 22px;
  border-top: 1px solid var(--fb-border);
  display: flex;
  justify-content: flex-end;
  gap: 10px;
}

/* ── Undo/redo bar ────────────────────────────────────── */
.fb-history-bar {
  display: flex;
  gap: 6px;
  align-items: center;
}
.fb-history-btn {
  width: 30px; height: 30px;
  border-radius: 7px;
  border: 1.5px solid var(--fb-border);
  background: var(--fb-surface);
  cursor: pointer;
  display: flex; align-items: center; justify-content: center;
  color: var(--fb-muted);
  transition: all .15s;
}
.fb-history-btn:hover:not(:disabled) { background: var(--fb-primary); color: #fff; border-color: var(--fb-primary); }
.fb-history-btn:disabled { opacity: .35; cursor: not-allowed; }

/* ── Scrollbar polish ─────────────────────────────────── */
.fb-panel-body::-webkit-scrollbar { width: 4px; }
.fb-panel-body::-webkit-scrollbar-track { background: transparent; }
.fb-panel-body::-webkit-scrollbar-thumb { background: var(--fb-border); border-radius: 4px; }
</style>

<div class="fb-wrapper">

  {{-- ── HEADER ── --}}
  <div class="fb-header">
    <div class="fb-title-wrap">
      <input type="text" id="fbFormTitle" class="fb-title-input"
             placeholder="Untitled Form" maxlength="200" autocomplete="off">
      <div class="fb-title-meta">
        <span id="fbTitleCount">0</span>/200 &nbsp;·&nbsp;
        Submission URL: <a href="#">{{ $title }}</a>
      </div>
    </div>
    <div class="fb-history-bar">
      <button class="fb-history-btn" id="btnUndo" title="Undo (Ctrl+Z)" disabled>
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-4.5"/></svg>
      </button>
      <button class="fb-history-btn" id="btnRedo" title="Redo (Ctrl+Y)" disabled>
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-.49-4.5"/></svg>
      </button>
    </div>
  </div>

  {{-- ── TAB BAR ── --}}
  <div class="fb-tabs">
    <button class="fb-tab active" id="tabEditor">Form Editor</button>
    <button class="fb-tab" id="tabSettings">Settings</button>
  </div>

  {{-- ── BODY ── --}}
  <div class="fb-body">

    {{-- ── LEFT: CANVAS ── --}}
    <div class="fb-canvas-wrap">
      <div id="fbCanvas" class="fb-canvas">
        <div id="fbEmpty" class="fb-empty">
          <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
            <rect x="3" y="3" width="18" height="18" rx="3"/>
            <path d="M8 12h8M12 8v8"/>
          </svg>
          <p><strong>Drop fields here</strong></p>
          <p>Drag elements from the right panel to build your form →</p>
        </div>
      </div>
    </div>

    {{-- ── RIGHT: PANEL ── --}}
    <div class="fb-panel">
      <div class="fb-panel-tabs">
        <button class="fb-panel-tab active" id="panelTabAdd">Add Fields</button>
        <button class="fb-panel-tab" id="panelTabOpts">Field Options</button>
      </div>

      {{-- Add Fields palette --}}
      <div id="fbPalettePanel" class="fb-panel-body">

        <div class="fb-palette-section">
          <div class="fb-palette-label">Input Fields</div>
          <div class="fb-palette-grid">
            <div class="fb-tile" draggable="true" data-type="text">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="14" y2="12"/></svg>
              Text Input
            </div>
            <div class="fb-tile" draggable="true" data-type="textarea">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="7" y1="8" x2="17" y2="8"/><line x1="7" y1="12" x2="17" y2="12"/><line x1="7" y1="16" x2="12" y2="16"/></svg>
              Text Area
            </div>
            <div class="fb-tile" draggable="true" data-type="number">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 12V8H6a2 2 0 0 1 0-4h14v4"/><path d="M4 6v12"/><path d="M20 12a2 2 0 0 0 0 4H4"/></svg>
              Number
            </div>
            <div class="fb-tile" draggable="true" data-type="email">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
              Email
            </div>
            <div class="fb-tile" draggable="true" data-type="phone">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.38 2 2 0 0 1 3.58 1h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 8.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
              Phone
            </div>
            <div class="fb-tile" draggable="true" data-type="date">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              Date Picker
            </div>
            <div class="fb-tile" draggable="true" data-type="file">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
              File Upload
            </div>
            <div class="fb-tile" draggable="true" data-type="hidden">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
              Hidden
            </div>
          </div>
        </div>

        <div class="fb-palette-section">
          <div class="fb-palette-label">Choice Fields</div>
          <div class="fb-palette-grid">
            <div class="fb-tile" draggable="true" data-type="dropdown">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
              Dropdown
            </div>
            <div class="fb-tile" draggable="true" data-type="radio">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="3"/></svg>
              Radio
            </div>
            <div class="fb-tile" draggable="true" data-type="checkbox">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
              Checkboxes
            </div>
          </div>
        </div>

        <div class="fb-palette-section">
          <div class="fb-palette-label">Layout / Structure</div>
          <div class="fb-palette-grid">
            <div class="fb-tile" draggable="true" data-type="title">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h8M4 18h12"/></svg>
              Title
            </div>
            <div class="fb-tile" draggable="true" data-type="description">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="10" x2="20" y2="10"/><line x1="4" y1="14" x2="14" y2="14"/></svg>
              Description
            </div>
            <div class="fb-tile" draggable="true" data-type="newline">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18H3l3-3m0 0l-3-3"/><path d="M21 6v4a2 2 0 0 1-2 2H9"/></svg>
              New Line
            </div>
            <div class="fb-tile" draggable="true" data-type="pagebreak">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="12" x2="20" y2="12" stroke-dasharray="3 2"/></svg>
              Page Break
            </div>
          </div>
        </div>

        <div class="fb-palette-section">
          <div class="fb-palette-label">Location</div>
          <div class="fb-palette-grid">
            <div class="fb-tile" draggable="true" data-type="state">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
              State
            </div>
            <div class="fb-tile" draggable="true" data-type="city">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
              City
            </div>
            <div class="fb-tile" draggable="true" data-type="statecity">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
              State & City
            </div>
          </div>
        </div>

      </div>{{-- /palette --}}

      {{-- Field Options panel --}}
      <div id="fbOptionsPanel" class="fb-panel-body" style="display:none;">

        <div id="fbOptionsEmpty" class="fb-options-empty">
          <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" opacity=".4">
            <circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
          </svg>
          <p>Click the <strong>edit</strong> icon on a field<br>to configure it here.</p>
        </div>

        <div id="fbOptionsForm" style="display:none;">
          <div class="fb-form-group">
            <label class="fb-form-label">Label</label>
            <input type="text" id="optLabel" class="fb-form-control" placeholder="Field label">
          </div>

          <div class="fb-form-group" id="wrapPlaceholder">
            <label class="fb-form-label">Placeholder</label>
            <input type="text" id="optPlaceholder" class="fb-form-control" placeholder="Hint text">
          </div>

          <div id="wrapMinMax">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;" class="fb-form-group">
              <div>
                <label class="fb-form-label">Min chars</label>
                <input type="number" id="optMin" class="fb-form-control" min="0">
              </div>
              <div>
                <label class="fb-form-label">Max chars</label>
                <input type="number" id="optMax" class="fb-form-control" min="0">
              </div>
            </div>
          </div>

          <div class="fb-form-group" id="wrapDefault">
            <label class="fb-form-label">Default Value</label>
            <input type="text" id="optDefault" class="fb-form-control" placeholder="Default value">
          </div>

          <div class="fb-form-group" id="wrapOptions" style="display:none;">
            <label class="fb-form-label">Options</label>
            <div id="optionsList"></div>
            <button type="button" class="fb-add-option" onclick="FB.addOption()">+ Add option</button>
          </div>

          <div class="fb-form-group">
            <label class="fb-form-label">CSS Class</label>
            <input type="text" id="optCssClass" class="fb-form-control" placeholder="e.g. col-md-6">
          </div>

          <div class="fb-toggle-row">
            <span class="fb-toggle-label">Required field</span>
            <label class="fb-switch">
              <input type="checkbox" id="optRequired">
              <span class="fb-slider"></span>
            </label>
          </div>

          <button type="button" class="fb-delete-field" id="btnDeleteField" onclick="if(selectedId) FB.deleteField(selectedId)">
            Remove Field
          </button>
        </div>

      </div>{{-- /options --}}

    </div>{{-- /panel --}}

  </div>{{-- /body --}}

  {{-- ── FOOTER ── --}}
  <div class="fb-footer">
    <button class="fb-btn fb-btn-outline" id="btnCancel">Cancel</button>
    <button class="fb-btn fb-btn-primary" id="btnNext">Next →</button>
  </div>

</div>{{-- /wrapper --}}

{{-- ── TOAST CONTAINER ── --}}
<div class="fb-toast-container" id="fbToasts"></div>

{{-- ── JSON MODAL ── --}}
<div id="fbModal" class="fb-modal-backdrop" style="display:none;" onclick="if(event.target===this)FB.closeModal()">
  <div class="fb-modal">
    <div class="fb-modal-header">
      <span class="fb-modal-title">Form JSON Schema</span>
      <button class="fb-modal-close" onclick="FB.closeModal()">✕</button>
    </div>
    <div class="fb-modal-body">
      <pre id="fbJsonOutput" class="fb-json-output"></pre>
    </div>
    <div class="fb-modal-footer">
      <button class="fb-btn fb-btn-outline" onclick="FB.copyJson()">Copy JSON</button>
      <button class="fb-btn fb-btn-primary" onclick="FB.closeModal()">Close</button>
    </div>
  </div>
</div>

<script>
/* ═══════════════════════════════════════════════════════
   FORM BUILDER — JavaScript
   ─ HTML5 DnD (palette → canvas + reorder within canvas)
   ─ Full field config with live preview
   ─ Undo / Redo (history stack)
   ─ LocalStorage persistence
   ─ Delete confirmation (inline toast)
   ─ Drag-over visual feedback (blue border)
 ═══════════════════════════════════════════════════════ */

const FB = (() => {

  /* ── State ─────────────────────────────────────────── */
  let fields        = [];           // current state
  let selectedId    = null;
  let dragType      = null;         // from palette
  let dragFieldId   = null;         // reorder within canvas
  let dragOverId    = null;

  // history
  let history       = [];
  let historyIdx    = -1;
  const MAX_HISTORY = 50;

  /* ── DOM refs ──────────────────────────────────────── */
  const canvas      = document.getElementById('fbCanvas');
  const empty       = document.getElementById('fbEmpty');
  const palettePanel= document.getElementById('fbPalettePanel');
  const optionsPanel= document.getElementById('fbOptionsPanel');
  const optionsForm = document.getElementById('fbOptionsForm');
  const optionsEmpty= document.getElementById('fbOptionsEmpty');
  const panelTabAdd = document.getElementById('panelTabAdd');
  const panelTabOpts= document.getElementById('panelTabOpts');
  const btnUndo     = document.getElementById('btnUndo');
  const btnRedo     = document.getElementById('btnRedo');

  /* ── Field metadata ────────────────────────────────── */
  const FIELD_LABELS = {
    text:'Text Input', textarea:'Text Area', number:'Number Input',
    email:'Email Input', phone:'Phone Input', dropdown:'Dropdown',
    radio:'Radio Buttons', checkbox:'Checkboxes', date:'Date Picker',
    file:'File Upload', title:'Title', description:'Description',
    newline:'New Line', pagebreak:'Page Break', hidden:'Hidden Field',
    state:'State', city:'City', statecity:'State & City',
  };

  const HAS_PLACEHOLDER = ['text','textarea','number','email','phone'];
  const HAS_MINMAX      = ['text','textarea'];
  const HAS_DEFAULT     = ['text','number','email','hidden'];
  const HAS_OPTIONS     = ['dropdown','radio','checkbox'];
  const STRUCTURAL      = ['title','description','newline','pagebreak'];

  /* ── History helpers ───────────────────────────────── */
  function snapshot() {
    const s = JSON.stringify(fields);
    // truncate forward history
    history = history.slice(0, historyIdx + 1);
    history.push(s);
    if (history.length > MAX_HISTORY) history.shift();
    historyIdx = history.length - 1;
    updateHistoryBtns();
    persist();
  }

  function updateHistoryBtns() {
    btnUndo.disabled = historyIdx <= 0;
    btnRedo.disabled = historyIdx >= history.length - 1;
  }

  function undo() {
    if (historyIdx <= 0) return;
    historyIdx--;
    fields = JSON.parse(history[historyIdx]);
    selectedId = null;
    render();
    showOptionsEmpty();
    updateHistoryBtns();
    persist();
    toast('Undone');
  }

  function redo() {
    if (historyIdx >= history.length - 1) return;
    historyIdx++;
    fields = JSON.parse(history[historyIdx]);
    selectedId = null;
    render();
    showOptionsEmpty();
    updateHistoryBtns();
    persist();
    toast('Redone');
  }

  /* ── LocalStorage ──────────────────────────────────── */
  const LS_KEY = 'fb_state_v1';

  function persist() {
    const title = document.getElementById('fbFormTitle').value;
    localStorage.setItem(LS_KEY, JSON.stringify({ title, fields }));
  }

  function restore() {
    try {
      const raw = localStorage.getItem(LS_KEY);
      if (!raw) return;
      const { title, fields: f } = JSON.parse(raw);
      if (title) {
        document.getElementById('fbFormTitle').value = title;
        document.getElementById('fbTitleCount').textContent = title.length;
      }
      if (Array.isArray(f) && f.length) {
        fields = f;
        render();
        // seed history with restored state
        history = [JSON.stringify(fields)];
        historyIdx = 0;
        updateHistoryBtns();
        toast('Restored from last session', 'success');
      }
    } catch(e) { /* silently ignore corrupt data */ }
  }

  /* ── Render canvas ─────────────────────────────────── */
  function render() {
    // clear canvas (but keep the empty-state div)
    Array.from(canvas.children).forEach(c => {
      if (c.id !== 'fbEmpty') c.remove();
    });

    empty.style.display = fields.length ? 'none' : '';

    fields.forEach((field, idx) => {
      const card = document.createElement('div');
      card.className = 'fb-field-card' + (field.id === selectedId ? ' selected' : '');
      card.dataset.id  = field.id;
      card.dataset.idx = idx;

      // drag handle + header
      const isStructural = STRUCTURAL.includes(field.type);

      card.innerHTML = `
        <div class="fb-field-header">
          <span class="fb-drag-handle" data-drag-id="${field.id}" title="Drag to reorder">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
              <circle cx="9" cy="6" r="1" fill="currentColor" stroke="none"/>
              <circle cx="15" cy="6" r="1" fill="currentColor" stroke="none"/>
              <circle cx="9" cy="12" r="1" fill="currentColor" stroke="none"/>
              <circle cx="15" cy="12" r="1" fill="currentColor" stroke="none"/>
              <circle cx="9" cy="18" r="1" fill="currentColor" stroke="none"/>
              <circle cx="15" cy="18" r="1" fill="currentColor" stroke="none"/>
            </svg>
          </span>
          <span class="fb-field-label">
            ${escHtml(field.label)}
            ${field.required ? '<span class="required-star">*</span>' : ''}
          </span>
          <div class="fb-field-actions">
            <button class="fb-action-btn" onclick="FB.editField(${field.id})" title="Edit">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            </button>
            <button class="fb-action-btn" onclick="FB.duplicateField(${field.id})" title="Duplicate">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
            </button>
            <button class="fb-action-btn danger" onclick="FB.confirmDelete(${field.id})" title="Delete">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
            </button>
          </div>
        </div>
        <div class="fb-preview">${getPreview(field)}</div>
      `;

      // reorder drag — card is always draggable from the handle
      card.draggable = true;
      card.addEventListener('dragstart', e => {
        // only allow drag if starting from handle or header area
        dragFieldId = field.id;
        dragType    = null;
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/plain', field.id);
        setTimeout(() => card.classList.add('drag-placeholder'), 0);
      });
      card.addEventListener('dragend', () => {
        card.classList.remove('drag-placeholder');
        dragFieldId = null;
        dragOverId  = null;
        canvas.querySelectorAll('.fb-field-card').forEach(c => c.style.borderTop = '');
      });
      card.addEventListener('dragover', e => {
        e.preventDefault();
        if (dragFieldId === null) return; // palette drag — handled by canvas
        if (dragFieldId === field.id) return;
        dragOverId = field.id;
        // visual indicator
        canvas.querySelectorAll('.fb-field-card').forEach(c => c.style.borderTop = '');
        card.style.borderTop = '3px solid var(--fb-primary)';
      });
      card.addEventListener('drop', e => {
        e.preventDefault();
        e.stopPropagation();
        if (dragFieldId === null) return;
        card.style.borderTop = '';
        if (dragFieldId === field.id) return;
        reorder(dragFieldId, field.id);
      });

      canvas.appendChild(card);
    });
  }

  /* ── Field preview HTML ────────────────────────────── */
  function getPreview(f) {
    const ph  = escHtml(f.placeholder || '');
    const cls = escHtml(f.cssClass || '');

    switch(f.type) {
      case 'textarea':
        return `<textarea class="${cls}" placeholder="${ph}" rows="3" onclick="event.stopPropagation()"></textarea>`;
      case 'dropdown':
        return `<select class="${cls}" onclick="event.stopPropagation()"><option value="">— Select —</option>${(f.options||[]).map(o=>`<option>${escHtml(o)}</option>`).join('')}</select>`;
      case 'radio':
        return `<div class="radio-group">${(f.options||[]).map(o=>`<label><input type="radio" disabled> ${escHtml(o)}</label>`).join('')}</div>`;
      case 'checkbox':
        return `<div class="check-group">${(f.options||[]).map(o=>`<label><input type="checkbox" disabled> ${escHtml(o)}</label>`).join('')}</div>`;
      case 'date':
        return `<input type="date" class="${cls}">`;
      case 'file':
        return `<label onclick="event.stopPropagation()" style="display:block;border:2px dashed #cbd5e1;border-radius:8px;padding:18px;text-align:center;color:#94a3b8;font-size:.8rem;cursor:pointer;"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-bottom:6px;display:block;margin:0 auto 6px"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>Click to upload or drag &amp; drop<input type="file" style="display:none"></label>`;
      case 'title':
        return `<div class="fb-field-title">${escHtml(f.label)}</div>`;
      case 'description':
        return `<div class="fb-field-desc">${escHtml(f.defaultValue || 'Description text...')}</div>`;
      case 'newline':
        return `<div class="fb-field-newline"></div>`;
      case 'pagebreak':
        return `<hr class="fb-field-pagebreak">`;
      case 'hidden':
        return `<div class="fb-field-hidden"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>Hidden field · value: <em>${escHtml(f.defaultValue||'(empty)')}</em></div>`;
      case 'state':
        return `<select class="${cls}" onclick="event.stopPropagation()"><option>— Select State —</option><option>Gujarat</option><option>Maharashtra</option><option>Rajasthan</option><option>Delhi</option></select>`;
      case 'city':
        return `<select class="${cls}" onclick="event.stopPropagation()"><option>— Select City —</option><option>Ahmedabad</option><option>Mumbai</option><option>Jaipur</option><option>Delhi</option></select>`;
      case 'statecity':
        return `<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;"><select><option>— State —</option><option>Gujarat</option><option>Maharashtra</option></select><select><option>— City —</option><option>Ahmedabad</option><option>Mumbai</option></select></div>`;
      default:
        return `<input type="${f.type === 'phone' ? 'tel' : f.type}" class="${cls}" placeholder="${ph}" value="${escHtml(f.defaultValue||'')}" onclick="event.stopPropagation()">`;
    }
  }

  /* ── Palette drag ──────────────────────────────────── */
  document.querySelectorAll('.fb-tile').forEach(tile => {
    tile.addEventListener('dragstart', e => {
      dragType    = tile.dataset.type;
      dragFieldId = null;
      e.dataTransfer.effectAllowed = 'copy';
    });
    tile.addEventListener('dragend', () => { dragType = null; });
  });

  canvas.addEventListener('dragover', e => {
    e.preventDefault();
    canvas.classList.add('drag-over');
  });

  canvas.addEventListener('dragleave', e => {
    if (!canvas.contains(e.relatedTarget)) {
      canvas.classList.remove('drag-over');
    }
  });

  canvas.addEventListener('drop', e => {
    e.preventDefault();
    canvas.classList.remove('drag-over');

    if (!dragType) return; // reorder handled per-card
    addField(dragType);
  });

  /* ── Add field ─────────────────────────────────────── */
  function addField(type) {
    const field = {
      id:           Date.now() + Math.floor(Math.random() * 1000),
      type,
      label:        FIELD_LABELS[type] || type,
      placeholder:  '',
      cssClass:     '',
      required:     false,
      options:      HAS_OPTIONS.includes(type) ? ['Option 1','Option 2','Option 3'] : [],
      min:          '',
      max:          '',
      defaultValue: '',
    };
    fields.push(field);
    snapshot();
    render();
  }

  /* ── Reorder ───────────────────────────────────────── */
  function reorder(fromId, toId) {
    const fi = fields.findIndex(f => f.id === fromId);
    const ti = fields.findIndex(f => f.id === toId);
    if (fi === -1 || ti === -1) return;
    const [moved] = fields.splice(fi, 1);
    fields.splice(ti, 0, moved);
    snapshot();
    render();
  }

  /* ── Edit field ────────────────────────────────────── */
  function editField(id) {
    selectedId = id;
    const f = fields.find(x => x.id === id);
    if (!f) return;

    // switch panel
    switchPanel('options');

    // populate form
    optionsEmpty.style.display = 'none';
    optionsForm.style.display  = '';

    document.getElementById('optLabel').value       = f.label;
    document.getElementById('optPlaceholder').value = f.placeholder || '';
    document.getElementById('optMin').value         = f.min || '';
    document.getElementById('optMax').value         = f.max || '';
    document.getElementById('optDefault').value     = f.defaultValue || '';
    document.getElementById('optCssClass').value    = f.cssClass || '';
    document.getElementById('optRequired').checked  = f.required || false;

    // conditional visibility
    const showPh  = HAS_PLACEHOLDER.includes(f.type);
    const showMM  = HAS_MINMAX.includes(f.type);
    const showDef = HAS_DEFAULT.includes(f.type);
    const showOpt = HAS_OPTIONS.includes(f.type);

    document.getElementById('wrapPlaceholder').style.display = showPh  ? '' : 'none';
    document.getElementById('wrapMinMax').style.display      = showMM  ? '' : 'none';
    document.getElementById('wrapDefault').style.display     = showDef ? '' : 'none';
    document.getElementById('wrapOptions').style.display     = showOpt ? '' : 'none';

    if (showOpt) renderOptionsList(f);

    render(); // re-render to show selected highlight
  }

  /* ── Live update selected field ────────────────────── */
  function bindOptionInputs() {
    ['optLabel','optPlaceholder','optMin','optMax','optDefault','optCssClass'].forEach(id => {
      document.getElementById(id).addEventListener('input', applyOptions);
    });
    document.getElementById('optRequired').addEventListener('change', applyOptions);
  }

  function applyOptions() {
    const f = fields.find(x => x.id === selectedId);
    if (!f) return;
    f.label        = document.getElementById('optLabel').value;
    f.placeholder  = document.getElementById('optPlaceholder').value;
    f.min          = document.getElementById('optMin').value;
    f.max          = document.getElementById('optMax').value;
    f.defaultValue = document.getElementById('optDefault').value;
    f.cssClass     = document.getElementById('optCssClass').value;
    f.required     = document.getElementById('optRequired').checked;
    render();
    // don't snapshot on every keystroke — only on blur
  }

  ['optLabel','optPlaceholder','optMin','optMax','optDefault','optCssClass'].forEach(id => {
    document.getElementById(id).addEventListener('blur', snapshot);
  });
  document.getElementById('optRequired').addEventListener('change', snapshot);

  /* ── Options list (dropdown / radio / checkbox) ───── */
  function renderOptionsList(f) {
    const list = document.getElementById('optionsList');
    list.innerHTML = '';
    (f.options || []).forEach((opt, idx) => {
      const row = document.createElement('div');
      row.className = 'fb-option-row';
      row.innerHTML = `
        <input type="text" class="fb-form-control" value="${escHtml(opt)}"
               oninput="FB.updateOption(${idx}, this.value)"
               onblur="FB.snapshotPublic()">
        <button type="button" class="fb-option-remove" onclick="FB.removeOption(${idx})">×</button>
      `;
      list.appendChild(row);
    });
  }

  function updateOption(idx, val) {
    const f = fields.find(x => x.id === selectedId);
    if (!f) return;
    f.options[idx] = val;
    render();
  }

  function addOption() {
    const f = fields.find(x => x.id === selectedId);
    if (!f) return;
    f.options.push('New Option');
    renderOptionsList(f);
    render();
    snapshot();
  }

  function removeOption(idx) {
    const f = fields.find(x => x.id === selectedId);
    if (!f) return;
    f.options.splice(idx, 1);
    renderOptionsList(f);
    render();
    snapshot();
  }

  /* ── Duplicate ─────────────────────────────────────── */
  function duplicateField(id) {
    const idx = fields.findIndex(f => f.id === id);
    if (idx === -1) return;
    const copy = JSON.parse(JSON.stringify(fields[idx]));
    copy.id = Date.now() + Math.floor(Math.random() * 1000);
    fields.splice(idx + 1, 0, copy);
    snapshot();
    render();
    toast('Field duplicated', 'success');
  }

  /* ── Delete with inline confirm ────────────────────── */
  function confirmDelete(id) {
    const card = canvas.querySelector(`[data-id="${id}"]`);
    if (!card) return;

    // Remove any existing confirm
    const existing = card.querySelector('.fb-delete-confirm');
    if (existing) { existing.remove(); return; }

    const confirm = document.createElement('div');
    confirm.className = 'fb-delete-confirm';
    confirm.innerHTML = `
      <span>Remove this field?</span>
      <button class="confirm-yes" onclick="FB.deleteField(${id})">Yes, remove</button>
      <button class="confirm-no" onclick="this.closest('.fb-delete-confirm').remove()">Cancel</button>
    `;
    card.appendChild(confirm);
  }

  function deleteField(id) {
    fields = fields.filter(f => f.id !== id);
    if (selectedId === id) {
      selectedId = null;
      showOptionsEmpty();
    }
    snapshot();
    render();
    toast('Field removed');
  }

  /* ── Panel switching ───────────────────────────────── */
  function switchPanel(which) {
    if (which === 'add') {
      palettePanel.style.display  = '';
      optionsPanel.style.display  = 'none';
      panelTabAdd.classList.add('active');
      panelTabOpts.classList.remove('active');
    } else {
      palettePanel.style.display  = 'none';
      optionsPanel.style.display  = '';
      panelTabAdd.classList.remove('active');
      panelTabOpts.classList.add('active');
    }
  }

  function showOptionsEmpty() {
    optionsEmpty.style.display = '';
    optionsForm.style.display  = 'none';
  }

  panelTabAdd.addEventListener('click',  () => switchPanel('add'));
  panelTabOpts.addEventListener('click', () => {
    switchPanel('options');
    if (!selectedId) showOptionsEmpty();
  });

  /* ── Title char counter ────────────────────────────── */
  document.getElementById('fbFormTitle').addEventListener('input', function () {
    document.getElementById('fbTitleCount').textContent = this.value.length;
    persist();
  });

  /* ── Cancel / Next ─────────────────────────────────── */
  document.getElementById('btnCancel').addEventListener('click', () => {
    if (!fields.length && !document.getElementById('fbFormTitle').value) return;
    if (!confirm('Clear the entire form? This cannot be undone.')) return;
    fields     = [];
    selectedId = null;
    document.getElementById('fbFormTitle').value = '';
    document.getElementById('fbTitleCount').textContent = '0';
    render();
    showOptionsEmpty();
    snapshot();
    localStorage.removeItem(LS_KEY);
    toast('Form cleared');
  });

  document.getElementById('btnNext').addEventListener('click', () => {
    const schema = {
      title:  document.getElementById('fbFormTitle').value || 'Untitled Form',
      fields: fields.map(({ id, ...rest }) => rest),  // strip internal id
    };
    document.getElementById('fbJsonOutput').textContent = JSON.stringify(schema, null, 2);
    document.getElementById('fbModal').style.display = 'flex';
  });

  function closeModal() {
    document.getElementById('fbModal').style.display = 'none';
  }

  function copyJson() {
    const text = document.getElementById('fbJsonOutput').textContent;
    navigator.clipboard.writeText(text).then(() => toast('Copied to clipboard', 'success'));
  }

  /* ── Undo / Redo ───────────────────────────────────── */
  btnUndo.addEventListener('click', undo);
  btnRedo.addEventListener('click', redo);

  document.addEventListener('keydown', e => {
    if ((e.ctrlKey || e.metaKey) && e.key === 'z' && !e.shiftKey) { e.preventDefault(); undo(); }
    if ((e.ctrlKey || e.metaKey) && (e.key === 'y' || (e.key === 'z' && e.shiftKey))) { e.preventDefault(); redo(); }
  });

  /* ── Toast ─────────────────────────────────────────── */
  function toast(msg, type = '') {
    const t = document.createElement('div');
    t.className = 'fb-toast' + (type ? ` ${type}` : '');
    t.textContent = msg;
    document.getElementById('fbToasts').appendChild(t);
    setTimeout(() => t.remove(), 2800);
  }

  /* ── Utility ───────────────────────────────────────── */
  function escHtml(str) {
    return String(str)
      .replace(/&/g,'&amp;').replace(/</g,'&lt;')
      .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }

  /* ── Init ──────────────────────────────────────────── */
  bindOptionInputs();
  restore();  // load localStorage first
  if (history.length === 0) snapshot(); // only snapshot empty state if nothing restored

  // wire up Remove Field button
  document.getElementById('btnDeleteField').addEventListener('click', () => {
    if (selectedId) deleteField(selectedId);
  });

  /* ── Public API ────────────────────────────────────── */
  return {
    editField, duplicateField, confirmDelete, deleteField,
    addOption, removeOption, updateOption,
    closeModal, copyJson,
    snapshotPublic: snapshot,
  };

})();
</script>

@endsection
