@extends('layouts.admin')

@section('title', 'Enquiries')
@section('page-title', 'Enquiries (hiddener Price)')

@section('content')
<div class="mb-4 grid grid-cols-2 gap-4 sm:grid-cols-4">
    <div class="rounded-xl bg-white p-4 shadow-sm"><div class="text-xs text-slate-500">Total</div><div class="text-xl font-bold">{{ $stats['total'] }}</div></div>
    <div class="rounded-xl bg-white p-4 shadow-sm"><div class="text-xs text-slate-500">Pending</div><div class="text-xl font-bold text-amber-600">{{ $stats['pending'] }}</div></div>
    <div class="rounded-xl bg-white p-4 shadow-sm"><div class="text-xs text-slate-500">Contacted</div><div class="text-xl font-bold text-blue-600">{{ $stats['contacted'] }}</div></div>
    <div class="rounded-xl bg-white p-4 shadow-sm"><div class="text-xs text-slate-500">Converted</div><div class="text-xl font-bold text-emerald-600">{{ $stats['converted'] }}</div></div>
</div>

<form method="GET" class="mb-4 flex flex-wrap gap-2">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Reference, Name oder E-Mail…"
           class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
    <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <option value="">All statuses</option>
        @foreach (['pending' => 'Pending', 'contacted' => 'Contacted', 'converted' => 'Converted', 'closed' => 'Closed'] as $value => $label)
            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
        @endforeach
    </select>
    <button type="submit" class="rounded-lg bg-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-300">Filter</button>
</form>

@include('admin.partials.bulk-delete', ['action' => route('admin.enquiries.bulk-destroy'), 'noun' => 'Anfragen'])

<div class="overflow-hidden rounded-xl bg-white shadow-sm">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-slate-100 bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <th class="px-4 py-3" style="width:36px;"><input type="checkbox" class="bd-check" data-bulk-all title="Alle auswählen"></th>
                <th class="px-4 py-3">Reference</th>
                <th class="px-4 py-3">Customer</th>
                <th class="px-4 py-3">Tour</th>
                <th class="px-4 py-3">Date</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($enquiries as $enquiry)
                <tr class="border-b border-slate-50 hover:bg-slate-50">
                    <td class="px-4 py-2"><input type="checkbox" class="bd-check" data-bulk-item name="ids[]" value="{{ $enquiry->id }}" form="bulk-delete-form"></td>
                    <td class="px-4 py-2 font-medium text-slate-700">{{ $enquiry->reference }}</td>
                    <td class="px-4 py-2">{{ $enquiry->customer_name }}<div class="text-xs text-slate-400">{{ $enquiry->customer_email }}</div></td>
                    <td class="px-4 py-2 text-slate-500">{{ $enquiry->tour?->title ?? '—' }}</td>
                    <td class="px-4 py-2 text-slate-500">{{ optional($enquiry->preferred_date)->format('d M Y') ?? '—' }}</td>
                    <td class="px-4 py-2">@include('admin.partials.status-badge', ['status' => $enquiry->status])</td>
                    <td class="px-4 py-2 text-right">
                        <a href="{{ route('admin.enquiries.show', $enquiry) }}" class="text-[var(--zanzibar-primary)] hover:underline"><i class="fa-solid fa-eye"></i></a>
                        <form action="{{ route('admin.enquiries.destroy', $enquiry) }}" method="POST" class="bd-row-del" data-confirm-title="Anfrage löschen?" data-confirm="Anfrage {{ $enquiry->reference }} von {{ $enquiry->customer_name }} wird endgültig gelöscht.">@csrf @method('DELETE')<button type="submit" title="Löschen"><i class="fa-solid fa-trash"></i></button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">No enquiries found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $enquiries->links() }}</div>
@endsection
