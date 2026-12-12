@extends('layouts.admin')

@section('title', 'Enquiry '.$enquiry->reference)
@section('page-title', 'Enquiry '.$enquiry->reference)

@section('content')
<div class="mb-4" style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
    <a href="{{ route('admin.enquiries.index') }}" class="inline-block text-sm text-slate-500 hover:underline"><i class="fa-solid fa-arrow-left mr-1"></i> Back to list</a>
    <form action="{{ route('admin.enquiries.destroy', $enquiry) }}" method="POST" style="display:inline;" data-confirm-title="Delete enquiry?" data-confirm="Enquiry {{ $enquiry->reference }} from {{ $enquiry->customer_name }} will be permanently deleted.">
        @csrf @method('DELETE')
        <button type="submit" style="display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:9px;font-size:13px;font-weight:600;background:#fef2f2;color:#b91c1c;border:1px solid #fecaca;cursor:pointer;"><i class="fa-solid fa-trash"></i> Löschen</button>
    </form>
</div>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <div class="lg:col-span-2 space-y-6">
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <h2 class="mb-3 text-sm font-bold text-slate-700">Customer details</h2>
            <dl class="grid grid-cols-2 gap-3 text-sm">
                <div><dt class="text-slate-400">Name</dt><dd class="font-medium">{{ $enquiry->customer_name }}</dd></div>
                <div><dt class="text-slate-400">E-Mail</dt><dd class="font-medium">{{ $enquiry->customer_email }}</dd></div>
                <div><dt class="text-slate-400">Phone</dt><dd class="font-medium">{{ $enquiry->customer_phone ?? '—' }}</dd></div>
                <div><dt class="text-slate-400">Travellers</dt><dd class="font-medium">{{ $enquiry->travelers_count ?? '—' }}</dd></div>
                <div><dt class="text-slate-400">Preferred date</dt><dd class="font-medium">{{ optional($enquiry->preferred_date)->format('d M Y') ?? '—' }}</dd></div>
                <div><dt class="text-slate-400">Tour</dt><dd class="font-medium">{{ $enquiry->tour?->title ?? '—' }}</dd></div>
            </dl>
            @if ($enquiry->message)
                <div class="mt-4 border-t border-slate-100 pt-4">
                    <dt class="text-slate-400">Message</dt>
                    <dd class="mt-1 text-sm">{{ $enquiry->message }}</dd>
                </div>
            @endif
        </div>
    </div>

    <div class="space-y-6">
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <h2 class="mb-3 text-sm font-bold text-slate-700">Update status</h2>
            <form method="POST" action="{{ route('admin.enquiries.status', $enquiry) }}" class="space-y-3">
                @csrf @method('PATCH')
                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-600">Status</label>
                    <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @foreach (['pending' => 'Pending', 'contacted' => 'Contacted', 'converted' => 'Converted', 'closed' => 'Closed'] as $value => $label)
                            <option value="{{ $value }}" @selected($enquiry->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-medium text-slate-600">Internal notes</label>
                    <textarea name="admin_notes" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ $enquiry->admin_notes }}</textarea>
                </div>
                <button type="submit" class="w-full rounded-lg bg-[var(--zanzibar-primary)] px-4 py-2.5 text-sm font-semibold text-white hover:opacity-90">Save</button>
            </form>
        </div>
    </div>
</div>
@endsection
