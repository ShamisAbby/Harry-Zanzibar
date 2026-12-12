{{--
    Select-and-delete bar for admin lists.
    Usage: @include('admin.partials.bulk-delete', ['action' => route('...bulk-destroy'), 'noun' => 'messages'])
    Row checkboxes:   <input type="checkbox" class="bd-check" data-bulk-item name="ids[]" value="ID" form="bulk-delete-form">
    Header checkbox:  <input type="checkbox" class="bd-check" data-bulk-all>
--}}
<form id="bulk-delete-form" method="POST" action="{{ $action }}"
      data-confirm-title="Delete {count} {{ $noun }}?"
      data-confirm="The selected {{ $noun }} will be permanently deleted."
      data-confirm-button="Delete {count}">
    @csrf
    @method('DELETE')
</form>

<div class="bd-bar" id="bulk-delete-bar" hidden>
    <span class="bd-count"><span data-bulk-count>0</span> selected</span>
    <button type="submit" form="bulk-delete-form" class="bd-btn bd-btn-danger">
        <i class="fa-solid fa-trash"></i> Delete selected
    </button>
    <button type="button" class="bd-btn bd-btn-ghost" data-bulk-clear>Clear selection</button>
</div>

@once
<style>
    .bd-bar { display:flex; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:14px; padding:.6rem .75rem .6rem 1rem; border-radius:1rem;
              background:#fff; border:1px solid var(--zw-line, #e6eef7); box-shadow:0 8px 20px -14px rgba(15,23,42,.35); }
    .bd-bar[hidden] { display:none; }
    .bd-count { font-size:14px; font-weight:600; color:#334155; }
    .bd-btn { display:inline-flex; align-items:center; gap:6px; padding:0 14px; height:2.4rem; border-radius:.7rem; font-size:13px; font-weight:600; cursor:pointer; border:1px solid transparent; }
    .bd-btn-danger { background:#ef4444; color:#fff; } .bd-btn-danger:hover { background:#dc2626; }
    .bd-btn-ghost { background:var(--zw-blue-soft, #eaf4fe); color:var(--zw-blue-dark, #1f7fd6); } .bd-btn-ghost:hover { background:var(--zw-blue-mid, #bfe0fd); }
    .bd-check { width:16px; height:16px; cursor:pointer; accent-color:var(--zw-blue, #3b9df3); vertical-align:middle; }
    .bd-row-del { display:inline; margin-left:10px; }
    .bd-row-del button { background:none; border:0; padding:4px; color:#ef4444; cursor:pointer; border-radius:6px; }
    .bd-row-del button:hover { background:#fef2f2; color:#b91c1c; }
    tr.bd-selected { background:#f0f7ff !important; }
    [data-theme="dark"] .bd-bar { background:#131c2e; border-color:#1f2c43; }
    [data-theme="dark"] .bd-count { color:#e2e8f0; }
    [data-theme="dark"] .bd-btn-ghost { background:#14263f; color:#9fd2ff; }
    [data-theme="dark"] tr.bd-selected { background:#14263f !important; }
</style>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form  = document.getElementById('bulk-delete-form');
    const bar   = document.getElementById('bulk-delete-bar');
    if (!form || !bar) return;
    const all   = document.querySelector('[data-bulk-all]');
    const items = () => Array.from(document.querySelectorAll('[data-bulk-item]'));

    function refresh() {
        const checked = items().filter(i => i.checked);
        items().forEach(i => i.closest('tr')?.classList.toggle('bd-selected', i.checked));
        bar.hidden = checked.length === 0;
        bar.querySelector('[data-bulk-count]').textContent = checked.length;
        form.dataset.count = checked.length;
        if (all) { all.checked = checked.length > 0 && checked.length === items().length; all.indeterminate = checked.length > 0 && !all.checked; }
    }

    all?.addEventListener('change', () => { items().forEach(i => i.checked = all.checked); refresh(); });
    items().forEach(i => i.addEventListener('change', refresh));
    bar.querySelector('[data-bulk-clear]').addEventListener('click', () => { items().forEach(i => i.checked = false); refresh(); });
    refresh();
});
</script>
@endonce
