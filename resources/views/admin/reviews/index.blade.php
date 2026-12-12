@extends('layouts.admin')

@section('title', 'Reviews')
@section('page-title', 'Reviews')

@section('content')
<form method="GET" class="mb-4 flex flex-wrap gap-2">
    <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <option value="">All statuses</option>
        <option value="approved" @selected(request('status') === 'approved')>Approved</option>
        <option value="pending" @selected(request('status') === 'pending')>Pending</option>
    </select>
    <select name="tour" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <option value="">All tours</option>
        @foreach ($tours as $tour)
            <option value="{{ $tour->id }}" @selected(request('tour') == $tour->id)>{{ $tour->title }}</option>
        @endforeach
    </select>
    <select name="source" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <option value="">All sources</option>
        @foreach (['website' => 'Website', 'google' => 'Google', 'tripadvisor' => 'TripAdvisor'] as $value => $label)
            <option value="{{ $value }}" @selected(request('source') === $value)>{{ $label }}</option>
        @endforeach
    </select>
    <button type="submit" class="rounded-lg bg-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-300">Filter</button>
</form>

<div class="overflow-hidden rounded-xl bg-white shadow-sm">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-slate-100 bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <th class="px-4 py-3">Author</th>
                <th class="px-4 py-3">Tour</th>
                <th class="px-4 py-3">Rating</th>
                <th class="px-4 py-3">Comment</th>
                <th class="px-4 py-3">Source</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reviews as $review)
                <tr class="border-b border-slate-50 hover:bg-slate-50">
                    <td class="px-4 py-2 font-medium text-slate-700">{{ $review->author_name }}<div class="text-xs text-slate-400">{{ $review->author_origin }}</div></td>
                    <td class="px-4 py-2 text-slate-500">{{ $review->tour?->title ?? '—' }}</td>
                    <td class="px-4 py-2 text-amber-500">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</td>
                    <td class="max-w-xs truncate px-4 py-2 text-slate-500">{{ $review->comment }}</td>
                    <td class="px-4 py-2 text-slate-500">{{ ucfirst($review->source) }}</td>
                    <td class="px-4 py-2">
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $review->is_approved ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ $review->is_approved ? 'Approved' : 'Pending' }}
                        </span>
                    </td>
                    <td class="px-4 py-2 text-right">
                        <form method="POST" action="{{ route('admin.reviews.approve', $review) }}" class="mb-1 inline">
                            @csrf
                            <button type="submit" class="mr-2 text-[var(--zanzibar-primary)] hover:underline">
                                {{ $review->is_approved ? 'Verbergen' : 'Freigeben' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" class="inline" data-confirm-title="Bewertung löschen?" data-confirm="Diese Bewertung wird endgültig gelöscht.">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">No reviews found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $reviews->links() }}</div>
@endsection
