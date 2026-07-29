@php
    $isEdit = $post->exists;
    $faqQuestions = old('faq_questions', collect($post->faqs ?? [])->pluck('question')->implode("\n"));
    $faqAnswers = old('faq_answers', collect($post->faqs ?? [])->pluck('answer')->implode("\n"));
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.blog.update', $post) : route('admin.blog.store') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-sm font-bold text-slate-700">Basic details</h2>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="md:col-span-2">
                <label class="mb-1 block text-sm font-medium text-slate-700">Title *</label>
                <input type="text" name="title" value="{{ old('title', $post->title) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Category</label>
                <select name="blog_category_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">– None –</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('blog_category_id', $post->blog_category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Reading time (minutes)</label>
                <input type="number" name="reading_minutes" value="{{ old('reading_minutes', $post->reading_minutes ?? 5) }}" min="1"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="mb-1 block text-sm font-medium text-slate-700">Short description (excerpt) *</label>
                <textarea name="excerpt" rows="2" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('excerpt', $post->excerpt) }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="mb-1 block text-sm font-medium text-slate-700">Content (HTML) *</label>
                <textarea name="content" rows="12" class="w-full rounded-lg border border-slate-300 px-3 py-2 font-mono text-xs">{{ old('content', $post->content) }}</textarea>
                <p class="mt-1 text-xs text-slate-400">Einfaches HTML ist erlaubt (z. B. &lt;p&gt;, &lt;h2&gt;, &lt;ul&gt;). Kein WYSIWYG-Editor verbaut.</p>
            </div>
        </div>
    </div>

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-sm font-bold text-slate-700">FAQs</h2>
        <p class="mb-3 text-xs text-slate-400">Questions and answers live in two fields, matched line by line.</p>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Questions (one per line)</label>
                <textarea name="faq_questions" rows="5" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ $faqQuestions }}</textarea>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Answers (one per line)</label>
                <textarea name="faq_answers" rows="5" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ $faqAnswers }}</textarea>
            </div>
        </div>
    </div>

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-sm font-bold text-slate-700">Featured image</h2>
        @if ($isEdit && $post->featured_image)
            <img src="{{ $post->featured_image_url }}" class="mb-2 h-24 w-36 rounded-lg object-cover">
        @endif
        <input type="file" name="featured_image" accept="image/*" class="w-full text-sm">
    </div>

    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-sm font-bold text-slate-700">Publishing & SEO</h2>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Publish date</label>
                <input type="date" name="published_at" value="{{ old('published_at', optional($post->published_at)->format('Y-m-d')) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <p class="mt-1 text-xs text-slate-400">Leave empty to publish immediately.</p>
            </div>
            <div class="flex items-end">
                <label class="flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->is_published)) class="rounded border-slate-300">
                    Published
                </label>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Meta title</label>
                <input type="text" name="meta_title" value="{{ old('meta_title', $post->meta_title) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Meta description</label>
                <input type="text" name="meta_description" value="{{ old('meta_description', $post->meta_description) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>
    </div>

    <div class="flex justify-end gap-3">
        <a href="{{ route('admin.blog.index') }}" class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">Cancel</a>
        <button type="submit" class="rounded-lg bg-[var(--zanzibar-primary)] px-6 py-2.5 text-sm font-semibold text-white hover:opacity-90">
            {{ $isEdit ? 'Save changes' : 'Post erstellen' }}
        </button>
    </div>
</form>
