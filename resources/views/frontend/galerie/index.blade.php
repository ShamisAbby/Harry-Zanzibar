@extends('layouts.frontend')

@php
    $title = 'Galerie';
    $description = 'Impressionen von Sansibar: Strände, Dhau-Boote, Korallenriffe und die Farben der Gewürzinsel.';
@endphp

@section('content')
<div class="relative overflow-hidden pb-28 pt-40" style="background:linear-gradient(180deg, color-mix(in srgb, var(--zanzibar-primary) 7%, white) 0%, white 55%);">
    <div class="pointer-events-none absolute -right-32 -top-32 size-96 rounded-full opacity-[.08] blur-3xl" style="background:var(--zanzibar-primary);" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div data-reveal class="max-w-2xl">
            <span class="zw-eyebrow text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Galerie</span>
            <h1 class="mt-4 text-balance font-heading text-4xl font-semibold sm:text-5xl" style="color:var(--zanzibar-accent);">Sansibar in Bildern</h1>
            <p class="mt-5 text-lg leading-relaxed text-[#0F172A]/70">
                Ein Vorgeschmack auf die Farben, Strände und Momente, die Sie auf Ihrer Sansibar-Reise erwarten
                &ndash; direkt aus unseren Touren.
            </p>
        </div>

        @if ($images->isEmpty())
            <p class="mt-12 text-[#0F172A]/60">Bald finden Sie hier weitere Impressionen unserer Touren.</p>
        @else
            <div class="mt-14 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                @foreach ($images as $i => $image)
                    <div data-reveal="zoom" style="transition-delay:{{ min($i % 8, 7) * 0.05 }}s;" class="group overflow-hidden rounded-2xl shadow-sm shadow-black/5 transition-shadow duration-300 hover:shadow-xl">
                        <div class="relative aspect-square w-full overflow-hidden">
                            <img src="{{ $image->image_url }}" alt="{{ $image->tour->title ?? 'Sansibar' }}" loading="lazy" class="size-full object-cover transition-transform duration-700 group-hover:scale-110">
                            @if ($image->tour)
                                <a href="{{ route('tours.show', $image->tour->slug) }}" class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 to-transparent p-3 opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                                    <span class="text-xs font-medium text-white">{{ $image->tour->title }}</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
