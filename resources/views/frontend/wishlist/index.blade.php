@extends('layouts.frontend')

@php
    $title = 'Meine Wunschliste';
    $description = 'Ihre gemerkten Sansibar Touren im Überblick.';
    $robots = 'noindex, follow';
@endphp

@section('content')
<div class="pb-24 pt-32">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <span class="text-sm font-semibold uppercase tracking-widest" style="color:var(--zanzibar-primary);">Wunschliste</span>
            <h1 class="mt-3 font-heading text-4xl font-semibold sm:text-5xl" style="color:var(--zanzibar-accent);">Ihre gemerkten Touren</h1>
            <p class="mt-4 text-[#0F172A]/70">
                Alle Touren, die Sie sich gemerkt haben, auf einen Blick. Ihre Auswahl wird lokal in
                Ihrer Sitzung gespeichert.
            </p>
        </div>

        @if ($tours->isEmpty())
            <div class="mt-16 rounded-2xl border border-dashed border-black/15 py-16 text-center">
                <svg class="mx-auto size-10 text-[#0F172A]/30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 1 0-7.8 7.8l1 1L12 21l7.8-7.8 1-1a5.5 5.5 0 0 0 0-7.6Z"/></svg>
                <p class="mt-4 text-[#0F172A]/60">Ihre Wunschliste ist noch leer.</p>
                <a href="{{ route('tours.index') }}" class="mt-6 inline-flex items-center justify-center rounded-full px-8 py-3 text-sm font-semibold text-white" style="background-color:var(--zanzibar-primary);">Touren entdecken</a>
            </div>
        @else
            <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($tours as $tour)
                    <div class="relative">
                        <x-tour-card :tour="$tour" />
                        <form method="POST" action="{{ route('wishlist.toggle', $tour->id) }}" class="absolute right-3 top-3">
                            @csrf
                            <button type="submit" aria-label="Von Wunschliste entfernen" class="flex size-9 items-center justify-center rounded-full bg-white/90 shadow" style="color:var(--zanzibar-primary);">
                                <svg class="size-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 1 0-7.8 7.8l1 1L12 21l7.8-7.8 1-1a5.5 5.5 0 0 0 0-7.6Z"/></svg>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
