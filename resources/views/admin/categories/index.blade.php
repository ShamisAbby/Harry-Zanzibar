@extends('layouts.admin')

@section('title', 'Categories')
@section('page-title', 'Tour-Categories')

@section('content')
<div class="mb-4 flex justify-end">
    <a href="{{ route('admin.categories.create') }}" class="rounded-lg bg-[var(--zanzibar-primary)] px-4 py-2 text-sm font-semibold text-white hover:opacity-90">
        <i class="fa-solid fa-plus mr-1"></i> New Category
    </a>
</div>

<div class="overflow-hidden rounded-xl bg-white shadow-sm">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-slate-100 bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Type</th>
                <th class="px-4 py-3">Tours</th>
                <th class="px-4 py-3">Order</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
                <tr class="border-b border-slate-50 hover:bg-slate-50">
                    <td class="px-4 py-2 font-medium text-slate-700">{{ $category->name }}</td>
                    <td class="px-4 py-2 text-slate-500">{{ $category->type === 'day-trip' ? 'Day trip' : 'Multi-day' }}</td>
                    <td class="px-4 py-2 text-slate-500">{{ $category->tours_count }}</td>
                    <td class="px-4 py-2 text-slate-500">{{ $category->order }}</td>
                    <td class="px-4 py-2 text-right">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="mr-2 text-[var(--zanzibar-primary)] hover:underline"><i class="fa-solid fa-pen"></i></a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline" data-confirm-title="Kategorie löschen?" data-confirm="Diese Kategorie wird endgültig gelöscht.">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">No categories yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $categories->links() }}</div>
@endsection
