{{--
    Styled confirmation dialog for the whole admin panel (replaces the browser's confirm()).

    On any form:  <form ... data-confirm="Diese Nachricht wird endgültig gelöscht."
                            data-confirm-title="Nachricht löschen?"      (optional)
                            data-confirm-button="Löschen"                (optional)
                            data-confirm-tone="danger|primary">          (optional, default danger)
    "{count}" in any of these is replaced with the form's data-count.
    From JS:      const ok = await zwConfirm({ title, message, confirmText, tone });
--}}
<div id="zw-confirm" class="zwc" role="dialog" aria-modal="true" aria-labelledby="zwc-title" aria-describedby="zwc-msg" hidden>
    <div class="zwc-backdrop" data-zwc-cancel></div>
    <div class="zwc-panel" role="document">
        <div class="zwc-icon"><i class="fa-solid fa-trash-can"></i></div>
        <h3 class="zwc-title" id="zwc-title">Wirklich löschen?</h3>
        <p class="zwc-msg" id="zwc-msg"></p>
        <p class="zwc-note"><i class="fa-solid fa-circle-exclamation"></i> Dieser Schritt kann nicht rückgängig gemacht werden.</p>
        <div class="zwc-actions">
            <button type="button" class="zwc-btn zwc-cancel" data-zwc-cancel>Abbrechen</button>
            <button type="button" class="zwc-btn zwc-ok" data-zwc-ok><i class="fa-solid fa-trash-can"></i> <span>Löschen</span></button>
        </div>
    </div>
</div>

<style>
    .zwc { position:fixed; inset:0; z-index:10000; display:grid; place-items:center; padding:20px; }
    .zwc[hidden] { display:none; }
    .zwc-backdrop { position:absolute; inset:0; background:rgba(15,23,42,.45); backdrop-filter:blur(4px); -webkit-backdrop-filter:blur(4px);
        animation:zwc-fade .18s ease-out; }
    .zwc-panel { position:relative; width:100%; max-width:420px; background:#fff; border-radius:20px; padding:28px 26px 22px; text-align:center;
        box-shadow:0 24px 60px -12px rgba(15,23,42,.35), 0 0 0 1px rgba(15,23,42,.04); animation:zwc-pop .22s cubic-bezier(.2,.9,.3,1.2); }
    .zwc-icon { width:58px; height:58px; margin:0 auto 16px; border-radius:50%; display:grid; place-items:center; font-size:22px;
        background:#fef2f2; color:#ef4444; box-shadow:0 0 0 8px #fff5f5; }
    .zwc-title { font-size:19px; font-weight:700; color:#0f172a; margin:0 0 8px; letter-spacing:-.2px; }
    .zwc-msg { font-size:14px; line-height:1.55; color:#475569; margin:0; word-break:break-word; }
    .zwc-msg b { color:#0f172a; font-weight:600; }
    .zwc-note { margin:14px 0 0; padding:9px 12px; border-radius:10px; background:#f8fafc; font-size:12.5px; color:#64748b;
        display:flex; align-items:center; justify-content:center; gap:7px; }
    .zwc-actions { display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-top:22px; }
    .zwc-btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:11px 16px; border-radius:12px;
        font-size:14px; font-weight:600; cursor:pointer; border:1px solid transparent; transition:background .15s, transform .1s, box-shadow .15s; }
    .zwc-btn:active { transform:scale(.98); }
    .zwc-btn:focus-visible { outline:3px solid rgba(59,157,243,.45); outline-offset:2px; }
    .zwc-cancel { background:#fff; color:#334155; border-color:#e2e8f0; }
    .zwc-cancel:hover { background:#f8fafc; }
    .zwc-ok { background:#ef4444; color:#fff; box-shadow:0 8px 18px -8px rgba(239,68,68,.7); }
    .zwc-ok:hover { background:#dc2626; }
    .zwc.is-primary .zwc-icon { background:#eff6ff; color:var(--zanzibar-primary, #3b9df3); box-shadow:0 0 0 8px #f5f9ff; }
    .zwc.is-primary .zwc-ok { background:var(--zanzibar-primary, #3b9df3); box-shadow:0 8px 18px -8px rgba(59,157,243,.7); }
    .zwc.is-primary .zwc-note { display:none; }
    .zwc.is-leaving .zwc-panel { animation:zwc-out .14s ease-in forwards; }
    .zwc.is-leaving .zwc-backdrop { animation:zwc-fade .14s ease-in reverse forwards; }

    [data-theme="dark"] .zwc-panel { background:#131c2e; box-shadow:0 24px 60px -12px rgba(0,0,0,.6), 0 0 0 1px rgba(255,255,255,.06); }
    [data-theme="dark"] .zwc-title, [data-theme="dark"] .zwc-msg b { color:#f1f5f9; }
    [data-theme="dark"] .zwc-msg { color:#94a3b8; }
    [data-theme="dark"] .zwc-note { background:#182236; color:#94a3b8; }
    [data-theme="dark"] .zwc-icon { background:rgba(239,68,68,.15); box-shadow:0 0 0 8px rgba(239,68,68,.06); }
    [data-theme="dark"] .zwc-cancel { background:#182236; color:#e2e8f0; border-color:#26324a; }

    @keyframes zwc-fade { from { opacity:0; } to { opacity:1; } }
    @keyframes zwc-pop  { from { opacity:0; transform:translateY(10px) scale(.96); } to { opacity:1; transform:none; } }
    @keyframes zwc-out  { to { opacity:0; transform:translateY(6px) scale(.97); } }
    @media (max-width:480px) { .zwc { align-items:end; padding:12px; } .zwc-panel { border-radius:20px; } }
</style>

<script>
(function () {
    const root = document.getElementById('zw-confirm');
    if (!root) return;
    const titleEl = root.querySelector('#zwc-title');
    const msgEl   = root.querySelector('#zwc-msg');
    const okBtn   = root.querySelector('[data-zwc-ok]');
    const okLabel = okBtn.querySelector('span');
    let resolver = null, lastFocus = null;

    function close(result) {
        if (!resolver) return;
        const done = resolver; resolver = null;
        root.classList.add('is-leaving');
        setTimeout(() => { root.hidden = true; root.classList.remove('is-leaving'); lastFocus?.focus?.(); }, 140);
        done(result);
    }

    window.zwConfirm = function ({ title = 'Wirklich löschen?', message = '', confirmText = 'Löschen', tone = 'danger' } = {}) {
        if (resolver) close(false);
        lastFocus = document.activeElement;
        titleEl.textContent = title;
        msgEl.textContent = message;
        okLabel.textContent = confirmText;
        root.classList.toggle('is-primary', tone === 'primary');
        root.hidden = false;
        requestAnimationFrame(() => root.querySelector('.zwc-cancel').focus());
        return new Promise(res => { resolver = res; });
    };

    root.querySelectorAll('[data-zwc-cancel]').forEach(el => el.addEventListener('click', () => close(false)));
    okBtn.addEventListener('click', () => close(true));
    document.addEventListener('keydown', e => {
        if (root.hidden) return;
        if (e.key === 'Escape') { e.preventDefault(); close(false); }
        if (e.key === 'Tab') {   // keep focus inside the dialog
            const f = [root.querySelector('.zwc-cancel'), okBtn];
            const i = f.indexOf(document.activeElement);
            e.preventDefault(); f[(i + (e.shiftKey ? -1 : 1) + f.length) % f.length].focus();
        }
    });

    // Any form with data-confirm asks first.
    document.addEventListener('submit', async e => {
        const form = e.target;
        if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm') || form.dataset.confirmed === '1') return;
        e.preventDefault();
        const fill = s => (s || '').replace(/\{count\}/g, form.dataset.count || '');
        const ok = await zwConfirm({
            title: fill(form.dataset.confirmTitle) || 'Wirklich löschen?',
            message: fill(form.dataset.confirm),
            confirmText: fill(form.dataset.confirmButton) || 'Löschen',
            tone: form.dataset.confirmTone || 'danger',
        });
        if (ok) { form.dataset.confirmed = '1'; form.submit(); }
    }, true);
})();
</script>
