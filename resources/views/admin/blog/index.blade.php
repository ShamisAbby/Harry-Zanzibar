@extends('layouts.admin')

@section('title', 'Blog Posts')
@section('page-title', 'Blog Posts')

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
            <option value="published" @selected(request('status') === 'published')>Published</option>
            <option value="draft" @selected(request('status') === 'draft')>Draft</option>
        </select>
        <button type="submit" class="rounded-lg bg-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-300">Filter</button>
    </form>
    <a href="{{ route('admin.blog.create') }}" class="rounded-lg bg-[var(--zanzibar-primary)] px-4 py-2 text-sm font-semibold text-white hover:opacity-90">
        <i class="fa-solid fa-plus mr-1"></i> New Post
    </a>
</div>

<div class="overflow-hidden rounded-xl bg-white shadow-sm">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-slate-100 bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                <th class="px-4 py-3">Image</th>
                <th class="px-4 py-3">Title</th>
                <th class="px-4 py-3">Category</th>
                <th class="px-4 py-3">Published on</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($posts as $post)
                <tr class="border-b border-slate-50 hover:bg-slate-50">
                    <td class="px-4 py-2"><img src="{{ $post->featured_image_url }}" class="h-12 w-16 rounded-md object-cover"></td>
                    <td class="px-4 py-2 font-medium text-slate-700">{{ $post->title }}</td>
                    <td class="px-4 py-2 text-slate-500">{{ $post->category?->name ?? '—' }}</td>
                    <td class="px-4 py-2 text-slate-500">{{ optional($post->published_at)->format('d M Y') ?? '—' }}</td>
                    <td class="px-4 py-2">
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $post->is_published ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-500' }}">
                            {{ $post->is_published ? 'Published' : 'Draft' }}
                        </span>
                    </td>
                    <td class="px-4 py-2 text-right">
                        <a href="{{ route('admin.blog.edit', $post) }}" class="mr-2 text-[var(--zanzibar-primary)] hover:underline"><i class="fa-solid fa-pen"></i></a>
                        <form method="POST" action="{{ route('admin.blog.destroy', $post) }}" class="inline" data-confirm-title="Beitrag löschen?" data-confirm="Dieser Blogbeitrag wird endgültig gelöscht.">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">No blog posts found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $posts->links() }}</div>
@endsection
