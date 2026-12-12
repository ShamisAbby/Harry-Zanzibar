@extends('layouts.admin')

@section('title', 'Tours')
@section('page-title', 'Tours')

@section('content')
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by title…"
               class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
        <select name="category" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All statuses</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
        </select>
        <button type="submit" class="rounded-lg bg-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-300">Filter</button>
    </form>
    <a href="{{ route('admin.tours.create') }}" class="rounded-lg bg-[var(--zanzibar-primary)] px-4 py-2 text-sm font-semibold text-white hover:opacity-90">
        <i class="fa-solid fa-plus mr-1"></i> New Tour
    </a>
</div>

<div class="overflow-hidden rounded-xl bg-white shadow-sm">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-slate-100 bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <th class="px-4 py-3">Image</th>
                <th class="px-4 py-3">Title</th>
                <th class="px-4 py-3">Category</th>
                <th class="px-4 py-3">Price</th>
                <th class="px-4 py-3">Bookings</th>
                <th class="px-4 py-3">Highlight</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tours as $tour)
                <tr class="border-b border-slate-50 hover:bg-slate-50">
                    <td class="px-4 py-2">
                        <img src="{{ $tour->featured_image_url }}" alt="{{ $tour->title }}" class="h-12 w-16 rounded-md object-cover">
                    </td>
                    <td class="px-4 py-2 font-medium text-slate-700">{{ $tour->title }}</td>
                    <td class="px-4 py-2 text-slate-500">{{ $tour->category?->name }}</td>
                    <td class="px-4 py-2 text-slate-500">
                        @if ($tour->price_hidden)
                            <span class="text-xs italic text-slate-400">hidden</span>
                        @else
                            {{ $tour->currency }} {{ number_format($tour->price_from, 0) }}
                        @endif
                    </td>
                    <td class="px-4 py-2 text-slate-500">{{ $tour->bookings_count }}</td>
                    <td class="px-4 py-2">
                        <form method="POST" action="{{ route('admin.tours.toggle-featured', $tour) }}">
                            @csrf
                            <button type="submit" title="Highlight umschalten">
                                <i class="fa-solid fa-star {{ $tour->is_featured ? 'text-amber-500' : 'text-slate-300' }}"></i>
                            </button>
                        </form>
                    </td>
                    <td class="px-4 py-2">
                        <form method="POST" action="{{ route('admin.tours.toggle-active', $tour) }}">
                            @csrf
                            <button type="submit" class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $tour->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-500' }}">
                                {{ $tour->is_active ? 'Active' : 'Inactive' }}
                            </button>
                        </form>
                    </td>
                    <td class="px-4 py-2 text-right">
                        <a href="{{ route('admin.tours.edit', $tour) }}" class="mr-2 text-[var(--zanzibar-primary)] hover:underline"><i class="fa-solid fa-pen"></i></a>
                        <form method="POST" action="{{ route('admin.tours.destroy', $tour) }}" class="inline" data-confirm-title="Tour löschen?" data-confirm="Diese Tour wird endgültig gelöscht.">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="px-4 py-8 text-center text-slate-400">No tours found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $tours->links() }}</div>
@endsection
