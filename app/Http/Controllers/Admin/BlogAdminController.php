<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Support\MediaLibrary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogPost::with('category')->latest();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%'.$request->search.'%');
        }
        if ($request->filled('category')) {
            $query->where('blog_category_id', $request->category);
        }
        if ($request->filled('status')) {
            $query->where('is_published', $request->status === 'published');
        }

        $posts = $query->paginate(15)->withQueryString();
        $categories = BlogCategory::orderBy('name')->get();

        return view('admin.blog.index', compact('posts', 'categories'));
    }

    public function create()
    {
        $categories = BlogCategory::orderBy('name')->get();
        $post = new BlogPost();

        return view('admin.blog.create', compact('categories', 'post'));
    }

    public function store(Request $request)
    {
        $validated = $this->validatePost($request);
        $validated['slug'] = $this->uniqueSlug($validated['title']);
        $validated['faqs'] = $this->faqsFromRequest($request);

        if ($validated['is_published'] ?? false) {
            $validated['published_at'] = $request->filled('published_at')
                ? $request->date('published_at')
                : now();
        } else {
            $validated['published_at'] = $request->filled('published_at') ? $request->date('published_at') : null;
        }

        unset($validated['faq_questions'], $validated['faq_answers']);

        unset($validated['featured_image'], $validated['featured_image_media']);
        if ($image = MediaLibrary::fromRequest($request, 'featured_image', 'blog')) {
            $validated['featured_image'] = $image;
        }

        $post = BlogPost::create($validated);

        return redirect()->route('admin.blog.edit', $post)->with('success', "Post \"{$post->title}\" created.");
    }

    public function show(BlogPost $blog)
    {
        return redirect()->route('admin.blog.edit', $blog);
    }

    public function edit(BlogPost $blog)
    {
        $categories = BlogCategory::orderBy('name')->get();

        return view('admin.blog.edit', ['post' => $blog, 'categories' => $categories]);
    }

    public function update(Request $request, BlogPost $blog)
    {
        $validated = $this->validatePost($request);

        if ($validated['title'] !== $blog->title) {
            $validated['slug'] = $this->uniqueSlug($validated['title'], $blog->id);
        }

        $validated['faqs'] = $this->faqsFromRequest($request);

        if (($validated['is_published'] ?? false) && ! $blog->published_at) {
            $validated['published_at'] = $request->filled('published_at') ? $request->date('published_at') : now();
        } elseif ($request->filled('published_at')) {
            // The form only has a date: keep the original time when the day is unchanged
            $picked = $request->date('published_at');
            $validated['published_at'] = $blog->published_at && $blog->published_at->isSameDay($picked) ? $blog->published_at : $picked;
        }

        unset($validated['faq_questions'], $validated['faq_answers']);

        unset($validated['featured_image'], $validated['featured_image_media']);
        if ($image = MediaLibrary::fromRequest($request, 'featured_image', 'blog')) {
            $validated['featured_image'] = $image;   // old file stays in the Media Library
        }

        $blog->update($validated);

        return redirect()->route('admin.blog.edit', $blog)->with('success', "Post \"{$blog->title}\" updated.");
    }

    public function destroy(BlogPost $blog)
    {
        $title = $blog->title;
        $blog->delete();

        return redirect()->route('admin.blog.index')->with('success', "Post \"{$title}\" deleted.");
    }

    private function validatePost(Request $request): array
    {
        return $request->validate([
            'blog_category_id' => 'nullable|exists:blog_categories,id',
            'title' => 'required|string|max:255',
            'excerpt' => 'required|string|max:500',
            'content' => 'required|string',
            'reading_minutes' => 'nullable|integer|min:1',
            'is_published' => 'boolean',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'featured_image' => 'nullable|image|max:8192',
            'featured_image_media' => 'nullable|integer|exists:media_files,id',
            'faq_questions' => 'nullable|string',
            'faq_answers' => 'nullable|string',
            'faqs' => 'nullable|array',
            'faqs.*.question' => 'nullable|string|max:500',
            'faqs.*.answer' => 'nullable|string|max:5000',
        ]);
    }

    /** New form: question/answer pairs. Old two-textarea form still understood. */
    private function faqsFromRequest(Request $request): array
    {
        if (! $request->has('faqs_present')) {
            return $this->pairLines($request->input('faq_questions'), $request->input('faq_answers'));
        }

        return collect((array) $request->input('faqs', []))
            ->map(fn ($f) => ['question' => trim((string) ($f['question'] ?? '')), 'answer' => trim((string) ($f['answer'] ?? ''))])
            ->filter(fn ($f) => $f['question'] !== '')
            ->values()->all();
    }

    private function pairLines(?string $questions, ?string $answers): array
    {
        $q = $questions ? array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $questions)))) : [];
        $a = $answers ? array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $answers)))) : [];

        $faqs = [];
        foreach ($q as $i => $question) {
            $faqs[] = [
                'question' => $question,
                'answer' => $a[$i] ?? '',
            ];
        }

        return $faqs;
    }

    private function uniqueSlug(string $title, ?int $excludeId = null): string
    {
        $slug = Str::slug($title);
        $original = $slug;
        $counter = 2;

        $query = fn ($s) => BlogPost::withTrashed()->where('slug', $s)
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->exists();

        while ($query($slug)) {
            $slug = $original.'-'.$counter++;
        }

        return $slug;
    }
}
