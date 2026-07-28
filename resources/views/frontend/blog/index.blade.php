@extends('layouts.frontend')

@php
    $title = 'Blog – Reisetipps für Sansibar';
    $description = 'Reisetipps, Insider-Wissen und praktische Informationen für Ihre Sansibar-Reise – von Harry, Ihrem deutschsprachigen Guide vor Ort.';
@endphp

@section('content')
<div class="pb-24 pt-32">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <span class="text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Blog</span>
            <h1 class="mt-3 font-heading text-4xl font-semibold sm:text-5xl" style="color:var(--zanzibar-accent);">Reisetipps &amp; Insider-Wissen</h1>
            <p class="mt-4 text-[#0F172A]/70">
                Alles, was Sie für Ihre Sansibar-Reise wissen sollten &ndash; von der besten Reisezeit bis
                zu den schönsten Stränden der Insel.
            </p>
        </div>

        @if ($posts->isEmpty())
            <p class="mt-12 text-[#0F172A]/60">Bald finden Sie hier unsere ersten Reiseartikel.</p>
        @else
            <div class="mt-12 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <x-blog-card :post="$post" />
                @endforeach
            </div>

            <div class="mt-12">
                {{ $posts->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
