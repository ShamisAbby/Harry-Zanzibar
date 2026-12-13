{{-- Shared look for the sectioned editors (Settings, Site Content → Home Page). --}}
<style>
    .st-shell { display: grid; gap: 1.5rem; grid-template-columns: minmax(0, 1fr); align-items: start; }
    @media (min-width: 1024px) { .st-shell { grid-template-columns: 16rem minmax(0, 1fr); } }

    /* section navigation */
    .st-nav { position: sticky; top: 5.75rem; display: flex; flex-direction: column; gap: .3rem; padding: .6rem; border-radius: 1.1rem; background: #fff; border: 1px solid var(--zw-line); }
    .st-tab { display: flex; align-items: center; gap: .75rem; width: 100%; padding: .7rem .75rem; border-radius: .8rem; text-align: left; color: #475569; transition: background .15s, color .15s; }
    .st-tab:hover { background: #f5f9fe; color: #0f172a; }
    .st-tab-ico { display: grid; place-items: center; width: 2.25rem; height: 2.25rem; flex: none; border-radius: .7rem; background: #f1f5f9; color: #64748b; font-size: .9rem; transition: inherit; }
    .st-tab b { display: block; font-size: .86rem; font-weight: 700; }
    .st-tab small { display: block; font-size: .72rem; color: #94a3b8; line-height: 1.3; }
    .st-tab.is-active { background: var(--zw-blue-soft); color: #0f172a; }
    .st-tab.is-active .st-tab-ico { background: var(--zw-blue); color: #fff; box-shadow: 0 8px 16px -8px rgba(59,157,243,.7); }
    .st-tab .st-dot { margin-left: auto; width: .5rem; height: .5rem; border-radius: 99px; background: #ef4444; }
    @media (max-width: 1023px) {
        .st-nav { top: 4.1rem; z-index: 20; flex-direction: row; overflow-x: auto; scrollbar-width: none; padding: .4rem; border-radius: .95rem; box-shadow: 0 8px 20px -18px rgba(15,23,42,.5); }
        .st-nav::-webkit-scrollbar { display: none; }
        .st-tab { width: auto; flex: none; padding: .5rem .8rem .5rem .5rem; gap: .5rem; }
        .st-tab small { display: none; }
        .st-tab-ico { width: 1.9rem; height: 1.9rem; font-size: .8rem; }
        .st-tab b { white-space: nowrap; font-size: .82rem; }
    }

    /* panels */
    .st-panel { display: none; border-radius: 1.25rem; background: #fff; border: 1px solid var(--zw-line); overflow: hidden; }
    .st-panel.is-active { display: block; animation: stIn .22s ease; }
    @keyframes stIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: none; } }
    .st-head { display: flex; align-items: center; gap: .9rem; padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--zw-line); }
    .st-head-ico { display: grid; place-items: center; width: 2.75rem; height: 2.75rem; flex: none; border-radius: .9rem; background: var(--zw-blue-soft); color: var(--zw-blue-dark); }
    .st-head h2 { font-size: 1.05rem; font-weight: 800; color: #0f172a; }
    .st-head p { font-size: .8rem; color: #94a3b8; }
    .st-body { padding: 1.5rem; }
    .st-grid { display: grid; gap: 1.1rem 1.25rem; grid-template-columns: minmax(0, 1fr); }
    @media (min-width: 640px) { .st-grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); } .st-span-2 { grid-column: span 2; } }
    .st-sub { margin: 1.75rem 0 1rem; padding-top: 1.5rem; border-top: 1px dashed var(--zw-line); font-size: .72rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #94a3b8; }

    /* fields */
    .st-label { display: block; margin-bottom: .4rem; font-size: .8rem; font-weight: 700; color: #334155; }
    .st-help { margin-top: .35rem; font-size: .73rem; color: #94a3b8; }
    .st-error { margin-top: .35rem; font-size: .75rem; font-weight: 600; color: #dc2626; }
    .st-field { position: relative; }
    .st-field > i { position: absolute; left: .95rem; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: .9rem; pointer-events: none; width: 1rem; text-align: center; }
    .st-input { width: 100%; height: 2.85rem; padding: 0 .95rem; border: 1px solid #dbe5f0; border-radius: .8rem; background: #fbfdff; font-size: .88rem; color: #0f172a; transition: border-color .15s, box-shadow .15s, background .15s; }
    .st-field > i + .st-input { padding-left: 2.65rem; }
    .st-input:focus { outline: none; border-color: var(--zw-blue); background: #fff; box-shadow: 0 0 0 4px rgba(59,157,243,.14); }
    .st-input.is-invalid { border-color: #f87171; }
    .st-input::placeholder { color: #b6c2d1; }
    .st-field:focus-within > i { color: var(--zw-blue); }

    /* switch row */
    .st-switch-row { display: flex; align-items: center; gap: 1rem; padding: 1rem 1.1rem; border: 1px solid var(--zw-line); border-radius: 1rem; background: #fbfdff; cursor: pointer; transition: background .2s, border-color .2s; }
    .st-switch-row:has(input:checked) { background: #fff7ed; border-color: #fed7aa; }
    .st-switch-row b { display: block; font-size: .88rem; color: #0f172a; }
    .st-switch-row small { display: block; font-size: .76rem; color: #94a3b8; }
    .st-switch { position: relative; margin-left: auto; width: 2.9rem; height: 1.65rem; flex: none; }
    .st-switch input { position: absolute; opacity: 0; inset: 0; cursor: pointer; }
    .st-switch span { position: absolute; inset: 0; border-radius: 99px; background: #cbd5e1; transition: background .2s; pointer-events: none; }
    .st-switch span::after { content: ''; position: absolute; top: .2rem; left: .2rem; width: 1.25rem; height: 1.25rem; border-radius: 99px; background: #fff; box-shadow: 0 2px 4px rgba(15,23,42,.2); transition: transform .2s; }
    .st-switch input:checked + span { background: #f97316; }
    .st-switch input:checked + span::after { transform: translateX(1.25rem); }
    .st-switch input:focus-visible + span { box-shadow: 0 0 0 4px rgba(249,115,22,.25); }
    .st-badge { display: inline-flex; align-items: center; gap: .3rem; padding: .15rem .55rem; border-radius: 99px; font-size: .68rem; font-weight: 700; }

    /* colours */
    .st-presets { display: grid; gap: .6rem; grid-template-columns: repeat(auto-fill, minmax(9rem, 1fr)); }
    .st-preset { display: flex; align-items: center; gap: .6rem; padding: .55rem .7rem; border: 1px solid var(--zw-line); border-radius: .85rem; background: #fff; font-size: .78rem; font-weight: 600; color: #334155; text-align: left; transition: border-color .15s, box-shadow .15s; }
    .st-preset:hover { border-color: var(--zw-blue-mid); }
    .st-preset.is-on { border-color: var(--zw-blue); box-shadow: 0 0 0 3px rgba(59,157,243,.15); }
    .st-swatches { display: flex; flex: none; }
    .st-swatches i { width: 1.2rem; height: 1.2rem; border-radius: 99px; border: 2px solid #fff; box-shadow: 0 0 0 1px rgba(15,23,42,.08); }
    .st-swatches i + i { margin-left: -.4rem; }
    .st-color { display: flex; align-items: center; gap: .9rem; padding: .85rem; border: 1px solid var(--zw-line); border-radius: 1rem; }
    .st-color-pick { position: relative; width: 3.25rem; height: 3.25rem; flex: none; border-radius: .85rem; overflow: hidden; box-shadow: inset 0 0 0 1px rgba(15,23,42,.1); cursor: pointer; }
    .st-color-pick input { position: absolute; inset: -.5rem; width: calc(100% + 1rem); height: calc(100% + 1rem); border: 0; padding: 0; cursor: pointer; }
    .st-color .st-input { height: 2.4rem; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; text-transform: lowercase; max-width: 9rem; }
    .st-color-txt { min-width: 0; flex: 1; }
    .st-color-txt b { display: block; font-size: .85rem; color: #0f172a; }
    .st-color-txt small { display: block; margin-bottom: .45rem; font-size: .73rem; color: #94a3b8; line-height: 1.35; }

    /* live preview (a tiny version of the public site) */
    .st-preview { --p: #0d3a48; --h: #d5e880; --b: #dcf7ff; border-radius: 1rem; overflow: hidden; border: 1px solid var(--zw-line); font-size: .72rem; background: #fff; }
    .st-pv-bar { display: flex; align-items: center; justify-content: space-between; padding: .6rem .85rem; background: var(--p); color: #fff; }
    .st-pv-bar b { font-family: Georgia, serif; font-size: .85rem; font-weight: 400; }
    .st-pv-bar span { display: flex; gap: .7rem; opacity: .8; }
    .st-pv-hero { padding: 1.3rem .95rem 1.1rem; background: var(--b); color: var(--p); }
    .st-pv-hero small { font-size: .58rem; font-weight: 700; letter-spacing: .18em; text-transform: uppercase; opacity: .75; }
    .st-pv-hero h4 { margin: .3rem 0 .75rem; font-family: Georgia, serif; font-size: 1.2rem; line-height: 1.15; }
    .st-pv-btns { display: flex; gap: .45rem; flex-wrap: wrap; }
    .st-pv-btn { padding: .38rem .75rem; border-radius: 99px; font-weight: 700; font-size: .66rem; border: 1px solid transparent; }
    .st-pv-cards { display: grid; grid-template-columns: 1fr 1fr; gap: .55rem; padding: .85rem .95rem 1rem; }
    .st-pv-card { border-radius: .6rem; overflow: hidden; border: 1px solid #eef2f6; }
    .st-pv-card div { height: 3rem; background: linear-gradient(135deg, var(--p), color-mix(in srgb, var(--p) 55%, #fff)); }
    .st-pv-card p { padding: .4rem .5rem; color: var(--p); font-weight: 700; }
    .st-pv-card em { display: inline-block; margin: 0 .5rem .5rem; padding: .1rem .4rem; border-radius: 99px; background: var(--h); color: var(--p); font-style: normal; font-size: .58rem; font-weight: 700; }
    .st-colors-grid { display: grid; gap: 1.5rem; grid-template-columns: minmax(0, 1fr); }
    @media (min-width: 1280px) { .st-colors-grid { grid-template-columns: minmax(0, 1fr) 18rem; } .st-preview-wrap { position: sticky; top: 6rem; } }

    /* save bar */
    .st-save { position: sticky; bottom: 1rem; z-index: 25; display: flex; align-items: center; gap: .75rem; margin-top: 1.25rem; padding: .7rem .7rem .7rem 1.1rem; border-radius: 1.1rem; background: #fff; border: 1px solid var(--zw-line); box-shadow: 0 18px 40px -22px rgba(15,23,42,.45); }
    .st-save-msg { display: flex; align-items: center; gap: .5rem; min-width: 0; font-size: .8rem; color: #94a3b8; }
    .st-save-msg i { color: #22c55e; }
    .st-save.is-dirty .st-save-msg { color: #b45309; font-weight: 600; }
    .st-save.is-dirty .st-save-msg i { color: #f59e0b; }
    .st-btn { display: inline-flex; align-items: center; justify-content: center; gap: .45rem; height: 2.6rem; padding: 0 1.2rem; border-radius: .8rem; font-size: .84rem; font-weight: 700; white-space: nowrap; transition: background .15s, opacity .15s; }
    .st-btn-primary { background: var(--zw-blue); color: #fff; box-shadow: 0 10px 20px -12px rgba(59,157,243,.9); }
    .st-btn-primary:hover { background: var(--zw-blue-dark); }
    .st-btn-ghost { color: #64748b; }
    .st-btn-ghost:hover { background: #f1f5f9; color: #0f172a; }
    .st-btn-ghost[disabled] { opacity: .4; pointer-events: none; }
    @media (max-width: 767px) {
        .st-head, .st-body { padding-left: 1rem; padding-right: 1rem; }
        .st-save { bottom: .6rem; padding-left: .9rem; }
        .st-save-msg span { display: none; }
        .st-save .st-btn-primary { flex: 1; }
        .st-color .st-input { max-width: none; }
    }

    [data-theme="dark"] .st-nav, [data-theme="dark"] .st-panel, [data-theme="dark"] .st-save, [data-theme="dark"] .st-preset { background: #131c2e; border-color: #23314a; }
    [data-theme="dark"] .st-head, [data-theme="dark"] .st-color, [data-theme="dark"] .st-switch-row { border-color: #23314a; }
    [data-theme="dark"] .st-input, [data-theme="dark"] .st-switch-row { background: #0f172a; border-color: #23314a; color: #e2e8f0; }
    [data-theme="dark"] .st-head h2, [data-theme="dark"] .st-label, [data-theme="dark"] .st-tab b, [data-theme="dark"] .st-color-txt b, [data-theme="dark"] .st-switch-row b { color: #e2e8f0; }
    [data-theme="dark"] .st-tab:hover, [data-theme="dark"] .st-tab.is-active { background: #1b2a44; }
    [data-theme="dark"] .st-tab-ico { background: #1b2a44; }
</style>
