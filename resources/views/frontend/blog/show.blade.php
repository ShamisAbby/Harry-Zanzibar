@extends('layouts.frontend')

@php
    $title = $post->meta_title ?: $post->title;
    $description = $post->meta_description ?: $post->excerpt;
    $ogImage = $post->featured_image_url;
    $ogType = 'article';
@endphp

@push('schema')
<script type="application/ld+json">
{!! json_encode(array_filter([
    '@context' => 'https://schema.org',
    '@type' => 'BlogPosting',
    '@id' => \App\Support\Seo::canonical(route('blog.show', $post->slug)).'#article',
    'mainEntityOfPage' => \App\Support\Seo::canonical(route('blog.show', $post->slug)),
    'headline' => \Illuminate\Support\Str::limit($post->title, 110, ''),
    'description' => $post->meta_description ?: $post->excerpt,
    'inLanguage' => 'de-DE',
    'datePublished' => optional($post->published_at)->toAtomString(),
    'dateModified' => optional($post->updated_at ?? $post->published_at)->toAtomString(),
    'wordCount' => str_word_count(strip_tags((string) $post->content), 0, 'äöüÄÖÜß'),
    'articleSection' => $post->category->name ?? null,
    'image' => str_contains($post->featured_image_url, 'placeholder-') ? null : [\App\Support\Seo::absolute($post->featured_image_url)],
    'author' => [
        '@type' => 'Person',
        'name' => 'Harry',
        'jobTitle' => 'Deutschsprachiger Reiseleiter auf Sansibar',
        'url' => \App\Support\Seo::canonical(route('about')),
    ],
    'publisher' => ['@id' => \App\Support\Seo::base().'/#organization'],
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => route('blog.index')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $post->title, 'item' => route('blog.show', $post->slug)],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@if (!empty($post->faqs))
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => collect($post->faqs)->map(fn ($faq) => [
        '@type' => 'Question',
        'name' => $faq['question'] ?? '',
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['answer'] ?? ''],
    ])->all(),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endif
@endpush

@section('content')
<article class="pb-24 pt-24">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <nav class="py-4 text-sm text-[#0F172A]/60">
            <a href="{{ route('blog.index') }}" class="hover:text-[color:var(--zanzibar-primary)]">Blog</a>
            <span class="mx-2">/</span>
            <span class="text-[#0F172A]">{{ $post->title }}</span>
        </nav>

        @if ($post->category)
            <span class="text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">{{ $post->category->name }}</span>
        @endif
        <h1 data-reveal class="mt-3 text-balance font-heading text-3xl font-semibold sm:text-4xl" style="color:var(--zanzibar-accent);">{{ $post->title }}</h1>
        <div class="mt-4 flex items-center gap-2 text-sm text-[#0F172A]/60">
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
            {{ $post->reading_minutes }} Min. Lesezeit
            <span>&middot;</span>
            {{ optional($post->published_at)->translatedFormat('d. F Y') }}
        </div>

        <div data-reveal="zoom" style="transition-delay:.08s;" class="zw-media-zoom relative mt-8 aspect-[16/9] overflow-hidden rounded-3xl shadow-xl shadow-black/5">
            <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" class="size-full object-cover">
        </div>

        <div class="prose mt-10 max-w-none text-base leading-relaxed">
            {!! $post->content !!}
        </div>

        @if (!empty($post->faqs))
            <div class="mt-12">
                <h2 class="font-heading text-xl font-semibold" style="color:var(--zanzibar-accent);">Häufige Fragen</h2>
                <x-faq-accordion :faqs="$post->faqs" />
            </div>
        @endif

        <div data-reveal class="mt-12 rounded-3xl p-8 text-center shadow-lg" style="background: linear-gradient(135deg, color-mix(in srgb, var(--zanzibar-primary) 12%, white), color-mix(in srgb, var(--zanzibar-secondary) 10%, white));">
            <h2 class="font-heading text-xl font-semibold" style="color:var(--zanzibar-accent);">Bereit für Ihre eigene Sansibar-Reise?</h2>
            <p class="mt-2 text-sm text-[#0F172A]/70">Lassen Sie sich von Harry persönlich beraten und finden Sie die perfekte Tour.</p>
            <a href="{{ route('tours.index') }}" class="zw-btn mt-5 inline-flex items-center justify-center rounded-full px-8 py-3 text-sm font-semibold text-white" style="background-color:var(--zanzibar-primary);">Touren entdecken</a>
        </div>
    </div>

    @if ($relatedPosts->isNotEmpty())
        <div class="mx-auto mt-16 max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 data-reveal class="font-heading text-2xl font-semibold" style="color:var(--zanzibar-accent);">Weitere Artikel</h2>
            <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-3">
                @foreach ($relatedPosts as $i => $related)
                    <div data-reveal style="transition-delay:{{ $i * 0.08 }}s;"><x-blog-card :post="$related" /></div>
                @endforeach
            </div>
        </div>
    @endif
</article>
@endsection
