@extends('layouts.admin')

@section('title', 'Media Library')
@section('page-title', 'Media Library')

@section('content')
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search files…"
               class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
        <button type="submit" class="rounded-lg bg-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-300">Search</button>
    </form>

    <button type="button" onclick="document.getElementById('upload-modal').classList.remove('hidden')"
            class="rounded-lg bg-[var(--zanzibar-primary)] px-4 py-2 text-sm font-semibold text-white hover:opacity-90">
        <i class="fa-solid fa-upload mr-1"></i> Upload files
    </button>
</div>

<div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6">
    @forelse ($files as $file)
        <div class="group relative overflow-hidden rounded-xl bg-white shadow-sm">
            <div class="flex aspect-square items-center justify-center bg-slate-50">
                @if (str_starts_with($file->mime_type ?? '', 'image/'))
                    <img src="{{ $file->url }}" alt="{{ $file->name }}" class="h-full w-full object-cover">
                @else
                    <i class="fa-solid fa-file-lines text-3xl text-slate-300"></i>
                @endif
            </div>
            <div class="p-2">
                <p class="truncate text-xs font-medium text-slate-700" title="{{ $file->name }}">{{ $file->name }}</p>
                <p class="text-[11px] text-slate-400">{{ $file->formatted_size }}</p>
            </div>
            <div class="absolute inset-x-0 top-0 flex justify-end gap-1 bg-gradient-to-b from-black/50 to-transparent p-1.5 opacity-0 transition group-hover:opacity-100">
                <a href="{{ $file->url }}" target="_blank" class="flex h-7 w-7 items-center justify-center rounded-full bg-white/90 text-slate-700 hover:bg-white">
                    <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                </a>
                <form method="POST" action="{{ route('admin.media.destroy', $file) }}" data-confirm-title="Datei löschen?" data-confirm="Diese Datei wird aus der Mediathek gelöscht. Seiten, die sie verwenden, zeigen sie danach nicht mehr an.">
                    @csrf @method('DELETE')
                    <button type="submit" class="flex h-7 w-7 items-center justify-center rounded-full bg-white/90 text-red-500 hover:bg-white">
                        <i class="fa-solid fa-trash text-xs"></i>
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="col-span-full rounded-xl bg-white p-8 text-center text-slate-400 shadow-sm">No files found.</div>
    @endforelse
</div>

<div class="mt-4">{{ $files->links() }}</div>

{{-- Upload modal --}}
<div id="upload-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
    <div class="w-full max-w-md rounded-xl bg-white p-5 shadow-xl">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-700">Upload files</h2>
            <button type="button" onclick="document.getElementById('upload-modal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form method="POST" action="{{ route('admin.media.upload') }}" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <input type="file" name="files[]" multiple required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <p class="text-xs text-slate-400">Images (jpg, png, webp, gif, svg) or PDF, max 10 MB per file.</p>
            <button type="submit" class="w-full rounded-lg bg-[var(--zanzibar-primary)] px-4 py-2.5 text-sm font-semibold text-white hover:opacity-90">Upload</button>
        </form>
    </div>
</div>
@endsection
