@extends('layouts.frontend')

@php
    $title = 'Reiseziele auf Sansibar';
    $description = 'Die schönsten Orte Sansibars mit Harry entdecken: Strände im Norden, die Altstadt Stone Town, Schnorchelriffe und Regenwald – mit passenden Touren auf Deutsch.';
@endphp

@section('content')
<x-page-hero eyebrow="Reiseziele" title="Sansibars schönste Orte"
             subtitle="Wählen Sie ein Reiseziel und sehen Sie, welche Touren Sie dorthin bringen – persönlich begleitet auf Deutsch."
             :image="$destinations->first()?->image_url ?? 'images/harry-mit-gaesten.jpg'" />

<section class="lg-sec">
    <div class="lg-wrap">
        @if ($destinations->isNotEmpty())
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($destinations as $destination)
                    <div data-reveal style="transition-delay:{{ min($loop->index, 7) * .06 }}s;"><x-destination-card :destination="$destination" /></div>
                @endforeach
            </div>
        @else
            <p class="py-12 text-center" style="color:var(--lg-text);">Bald finden Sie hier unsere Reiseziele.</p>
        @endif

        <div class="zw-cta-row mt-14">
            <a href="{{ route('tours.index') }}" class="lg-btn lg-btn-teal">Alle Touren ansehen</a>
            <a href="{{ route('contact') }}" class="lg-btn lg-btn-line" data-zw-track="enquiry_click" data-zw-label="destinations-index">Individuelle Tour anfragen</a>
        </div>
    </div>
</section>
@endsection

@push('schema')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'ItemList',
    'name' => 'Reiseziele auf Sansibar',
    'itemListElement' => $destinations->values()->map(fn ($d, $i) => [
        '@type' => 'ListItem', 'position' => $i + 1, 'name' => $d->name, 'url' => route('destinations.show', $d->slug),
    ])->all(),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>
@endpush
