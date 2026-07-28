@extends('layouts.frontend')

@php
    $title = 'Blog – Reisetipps für Sansibar';
    $description = 'Reisetipps, Insider-Wissen und praktische Informationen für Ihre Sansibar-Reise – von Harry, Ihrem deutschsprachigen Guide vor Ort.';
@endphp

@section('content')
<div class="relative overflow-hidden pb-28 pt-40" style="background:linear-gradient(180deg, color-mix(in srgb, var(--zanzibar-primary) 7%, white) 0%, white 55%);">
    <div class="pointer-events-none absolute -right-32 -top-32 size-96 rounded-full opacity-[.08] blur-3xl" style="background:var(--zanzibar-primary);" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div data-reveal class="max-w-2xl">
            <span class="zw-eyebrow text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Blog</span>
            <h1 class="mt-4 text-balance font-heading text-4xl font-semibold sm:text-5xl" style="color:var(--zanzibar-accent);">Reisetipps &amp; Insider-Wissen</h1>
            <p class="mt-5 text-lg leading-relaxed text-[#0F172A]/70">
                Alles, was Sie für Ihre Sansibar-Reise wissen sollten &ndash; von der besten Reisezeit bis
                zu den schönsten Stränden der Insel.
            </p>
        </div>

        @if ($posts->isEmpty())
            <p class="mt-12 text-[#0F172A]/60">Bald finden Sie hier unsere ersten Reiseartikel.</p>
        @else
            <div class="mt-14 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $i => $post)
                    <div data-reveal style="transition-delay:{{ min($i % 6, 5) * 0.06 }}s;"><x-blog-card :post="$post" /></div>
                @endforeach
            </div>

            <div class="mt-14">
                {{ $posts->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
