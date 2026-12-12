@extends('layouts.admin')

@section('title', 'Hero Slider')
@section('page-title', 'Hero Slider')

@section('content')
<div class="mb-4 flex items-center justify-between">
    <p class="text-sm text-slate-500">No dragging needed — control the sequence via the "Order" field in the form.</p>
    <a href="{{ route('admin.hero-slides.create') }}" class="rounded-lg bg-[var(--zanzibar-primary)] px-4 py-2 text-sm font-semibold text-white hover:opacity-90">
        <i class="fa-solid fa-plus mr-1"></i> New Slide
    </a>
</div>

<div class="overflow-hidden rounded-xl bg-white shadow-sm">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-slate-100 bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <th class="px-4 py-3">Image</th>
                <th class="px-4 py-3">Title</th>
                <th class="px-4 py-3">CTA</th>
                <th class="px-4 py-3">Order</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($slides as $slide)
                <tr class="border-b border-slate-50 hover:bg-slate-50">
                    <td class="px-4 py-2">
                        @if ($slide->image_url)
                            <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}" class="h-12 w-20 rounded-md object-cover">
                        @else
                            <div class="flex h-12 w-20 items-center justify-center rounded-md bg-slate-100 text-slate-300"><i class="fa-solid fa-image"></i></div>
                        @endif
                    </td>
                    <td class="px-4 py-2 font-medium text-slate-700">
                        {{ $slide->title ?: '—' }}
                        <div class="text-xs font-normal text-slate-400">{{ $slide->subtitle }}</div>
                    </td>
                    <td class="px-4 py-2 text-slate-500">{{ $slide->cta_label ?: '—' }}</td>
                    <td class="px-4 py-2 text-slate-500">{{ $slide->order }}</td>
                    <td class="px-4 py-2">
                        <form method="POST" action="{{ route('admin.hero-slides.toggle-active', $slide) }}">
                            @csrf
                            <button type="submit" class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $slide->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-500' }}">
                                {{ $slide->is_active ? 'Active' : 'Inactive' }}
                            </button>
                        </form>
                    </td>
                    <td class="px-4 py-2 text-right">
                        <a href="{{ route('admin.hero-slides.edit', $slide) }}" class="mr-2 text-[var(--zanzibar-primary)] hover:underline"><i class="fa-solid fa-pen"></i></a>
                        <form method="POST" action="{{ route('admin.hero-slides.destroy', $slide) }}" class="inline" data-confirm-title="Slide löschen?" data-confirm="Dieses Slide wird aus dem Hero-Slider entfernt.">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">No hero slides found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
