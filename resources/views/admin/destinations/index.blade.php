@extends('layouts.admin')

@section('title', 'Destinations')
@section('page-title', 'Destinations')

@section('content')
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <p class="text-sm text-slate-500">Places with their own page on the website. Those marked <b>On home page</b> appear in the home page's destinations section, in this order.</p>
    <div class="flex gap-2">
        <a href="{{ route('destinations.index') }}" target="_blank" rel="noopener" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50"><i class="fa-solid fa-arrow-up-right-from-square mr-1"></i> View on website</a>
        <a href="{{ route('admin.destinations.create') }}" class="rounded-lg bg-[var(--zanzibar-primary)] px-4 py-2 text-sm font-semibold text-white hover:opacity-90"><i class="fa-solid fa-plus mr-1"></i> New Destination</a>
    </div>
</div>

<div class="overflow-hidden rounded-xl bg-white shadow-sm">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-slate-100 bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <th class="px-4 py-3">Photo</th>
                <th class="px-4 py-3">Destination</th>
                <th class="px-4 py-3">Tours</th>
                <th class="px-4 py-3">On home page</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Order</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($destinations as $d)
                <tr class="border-b border-slate-50 hover:bg-slate-50" data-row-href="{{ route('admin.destinations.edit', $d) }}">
                    <td class="px-4 py-2"><img src="{{ $d->image_url }}" alt="" class="h-12 w-20 rounded-md object-cover"></td>
                    <td class="px-4 py-2">
                        <div class="font-semibold text-slate-700">{{ $d->name }}</div>
                        <div class="text-xs text-slate-400">{{ $d->tagline ?: '/reiseziele/'.$d->slug }}</div>
                    </td>
                    <td class="px-4 py-2 text-slate-500">{{ $d->tours_count }}</td>
                    <td class="px-4 py-2">
                        <form method="POST" action="{{ route('admin.destinations.toggle', [$d, 'show_on_home']) }}">@csrf
                            <button type="submit" class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $d->show_on_home ? 'bg-sky-50 text-sky-700' : 'bg-slate-100 text-slate-500' }}">
                                <i class="fa-solid {{ $d->show_on_home ? 'fa-house' : 'fa-eye-slash' }} mr-1"></i>{{ $d->show_on_home ? 'Shown' : 'Hidden' }}
                            </button>
                        </form>
                    </td>
                    <td class="px-4 py-2">
                        <form method="POST" action="{{ route('admin.destinations.toggle', [$d, 'is_active']) }}">@csrf
                            <button type="submit" class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $d->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $d->is_active ? 'Active' : 'Draft' }}</button>
                        </form>
                    </td>
                    <td class="px-4 py-2">
                        <div class="flex items-center gap-1">
                            <form method="POST" action="{{ route('admin.destinations.move', [$d, 'up']) }}">@csrf<button type="submit" class="grid h-7 w-7 place-items-center rounded-md text-slate-400 hover:bg-slate-100 hover:text-slate-700 disabled:opacity-30" title="Move up" @disabled($loop->first)><i class="fa-solid fa-arrow-up text-xs"></i></button></form>
                            <form method="POST" action="{{ route('admin.destinations.move', [$d, 'down']) }}">@csrf<button type="submit" class="grid h-7 w-7 place-items-center rounded-md text-slate-400 hover:bg-slate-100 hover:text-slate-700 disabled:opacity-30" title="Move down" @disabled($loop->last)><i class="fa-solid fa-arrow-down text-xs"></i></button></form>
                        </div>
                    </td>
                    <td class="px-4 py-2 text-right whitespace-nowrap">
                        <a href="{{ route('destinations.show', $d->slug) }}" target="_blank" rel="noopener" class="mr-2 text-slate-400 hover:text-slate-700" title="View on website"><i class="fa-solid fa-eye"></i></a>
                        <a href="{{ route('admin.destinations.edit', $d) }}" class="mr-2 text-[var(--zanzibar-primary)]" title="Edit"><i class="fa-solid fa-pen"></i></a>
                        <form method="POST" action="{{ route('admin.destinations.destroy', $d) }}" class="inline" data-confirm-title="Delete destination?" data-confirm="“{{ $d->name }}” and its page will be removed. The tours themselves stay.">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500" title="Delete"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-10 text-center text-slate-400">No destinations yet. <a href="{{ route('admin.destinations.create') }}" class="font-semibold text-[var(--zanzibar-primary)]">Create the first one</a>.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
