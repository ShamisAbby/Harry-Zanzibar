@props([
    'eyebrow' => null,
    'title'   => '',
    'subtitle' => null,
    'image'   => null,          // storage-relative path, public path, or absolute URL
    'setting' => null,          // optional settings key that overrides $image
])

@php
    /*
     * Banner for pages that have no dark hero of their own.
     *
     * The site header is transparent with white text until the visitor
     * scrolls, so on a page that opens on a light background the logo and
     * navigation are effectively invisible. A dark image band behind the
     * header solves that and gives these pages a proper opening.
     *
     * Resolution order: settings key -> passed image -> site fallback. The
     * path may be storage-relative, public-relative or an absolute URL.
     */
    $heroPath = $setting ? trim((string) \App\Models\Setting::get($setting, '')) : '';
    $heroPath = $heroPath !== '' ? $heroPath : (string) $image;

    if ($heroPath === '') {
        $heroSrc = asset('images/harry-mit-gaesten.jpg');
    } elseif (str_starts_with($heroPath, 'http')) {
        $heroSrc = $heroPath;
    } elseif (is_file(public_path('storage/'.ltrim($heroPath, '/')))) {
        $heroSrc = asset('storage/'.ltrim($heroPath, '/'));
    } else {
        $heroSrc = asset(ltrim($heroPath, '/'));
    }
@endphp

<section class="zw-page-hero">
    <img src="{{ $heroSrc }}" alt="" aria-hidden="true" class="zw-page-hero-img"
         fetchpriority="high" decoding="async"
         onerror="this.onerror=null;this.src='{{ asset('images/harry-mit-gaesten.jpg') }}';">

    {{-- Two overlays: a vertical scrim that keeps the header area dark enough
         for white nav text, and a brand tint for consistency with the site. --}}
    <span class="zw-page-hero-scrim" aria-hidden="true"></span>
    <span class="zw-page-hero-tint" aria-hidden="true"></span>

    <div class="zw-page-hero-inner mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if ($eyebrow)
            <span class="zw-page-hero-eyebrow">{{ $eyebrow }}</span>
        @endif

        <h1 class="zw-page-hero-title font-heading">{{ $title }}</h1>

        @if ($subtitle)
            <p class="zw-page-hero-sub">{{ $subtitle }}</p>
        @endif

        {{ $slot }}
    </div>
</section>
