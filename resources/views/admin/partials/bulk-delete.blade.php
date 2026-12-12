{{--
    Select-and-delete bar for admin lists.
    Usage: @include('admin.partials.bulk-delete', ['action' => route('...bulk-destroy'), 'noun' => 'Nachrichten'])
    Row checkboxes:   <input type="checkbox" class="bd-check" data-bulk-item name="ids[]" value="ID" form="bulk-delete-form">
    Header checkbox:  <input type="checkbox" class="bd-check" data-bulk-all>
--}}
<form id="bulk-delete-form" method="POST" action="{{ $action }}"
      data-confirm-title="{count} {{ $noun }} löschen?"
      data-confirm="Die ausgewählten {{ $noun }} werden endgültig aus dem System entfernt."
      data-confirm-button="{count} löschen">
    @csrf
    @method('DELETE')
</form>

<div class="bd-bar" id="bulk-delete-bar" hidden>
    <span class="bd-count"><span data-bulk-count>0</span> ausgewählt</span>
    <button type="submit" form="bulk-delete-form" class="bd-btn bd-btn-danger">
        <i class="fa-solid fa-trash"></i> Auswahl löschen
    </button>
    <button type="button" class="bd-btn bd-btn-ghost" data-bulk-clear>Auswahl aufheben</button>
</div>

@once
<style>
    .bd-bar { display:flex; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:14px; padding:10px 14px; border-radius:12px;
              background:#fff; border:1px solid #fecaca; box-shadow:0 4px 14px rgba(239,68,68,.08); }
    .bd-bar[hidden] { display:none; }
    .bd-count { font-size:14px; font-weight:600; color:#334155; }
    .bd-btn { display:inline-flex; align-items:center; gap:6px; padding:7px 14px; border-radius:9px; font-size:13px; font-weight:600; cursor:pointer; border:1px solid transparent; }
    .bd-btn-danger { background:#ef4444; color:#fff; } .bd-btn-danger:hover { background:#dc2626; }
    .bd-btn-ghost { background:#fff; color:#334155; border-color:#e2e8f0; } .bd-btn-ghost:hover { background:#f8fafc; }
    .bd-check { width:16px; height:16px; cursor:pointer; accent-color:#ef4444; vertical-align:middle; }
    .bd-row-del { display:inline; margin-left:10px; }
    .bd-row-del button { background:none; border:0; padding:4px; color:#ef4444; cursor:pointer; border-radius:6px; }
    .bd-row-del button:hover { background:#fef2f2; color:#b91c1c; }
    tr.bd-selected { background:#fef2f2 !important; }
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
