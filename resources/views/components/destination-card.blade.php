@props(['destination', 'tall' => false])
{{-- Photo card for a destination (home page, /reiseziele, related places). --}}
@once
@push('head')
<style>
    .dst-card { position: relative; display: block; overflow: hidden; aspect-ratio: 1.25; border-radius: 1rem; color: #fff; text-decoration: none; isolation: isolate; }
    @media (min-width: 640px) { .dst-card { aspect-ratio: .9; } }
    @media (min-width: 1024px) { .dst-card { aspect-ratio: .82; } }
    .dst-card img { position: absolute; inset: 0; z-index: -2; width: 100%; height: 100%; object-fit: cover; transition: transform .8s cubic-bezier(.16,1,.3,1); }
    .dst-card:hover img { transform: scale(1.07); }
    .dst-card::after { content: ''; position: absolute; inset: 0; z-index: -1; background: linear-gradient(to top, rgba(var(--lg-teal-rgb),.9) 0%, rgba(var(--lg-teal-rgb),.25) 48%, rgba(var(--lg-teal-rgb),0) 72%); }
    .dst-card-body { position: absolute; left: 0; right: 0; bottom: 0; padding: 1.4rem 1.5rem; }
    .dst-card h3 { font-family: 'Gloock', Georgia, serif; font-size: 1.6rem; line-height: 1.15; }
    .dst-card p { margin-top: .35rem; font-size: .85rem; color: rgba(255,255,255,.85); }
    .dst-card-count { display: inline-flex; margin-top: .7rem; padding: .2rem .6rem; border-radius: 99px; background: rgba(255,255,255,.16); font-size: .72rem; font-weight: 600; backdrop-filter: blur(6px); }
    .dst-card-go { position: absolute; top: 1rem; right: 1rem; display: inline-flex; width: 2.5rem; height: 2.5rem; align-items: center; justify-content: center; border-radius: 6px 6px 16px 6px;
                   background: var(--lg-lime); color: var(--lg-teal); opacity: 0; transform: translateY(-6px); transition: all .3s ease; }
    .dst-card:hover .dst-card-go, .dst-card:focus-visible .dst-card-go { opacity: 1; transform: none; }
</style>
@endpush
@endonce
<a href="{{ route('destinations.show', $destination->slug) }}" {{ $attributes->merge(['class' => 'dst-card']) }}>
    <img src="{{ $destination->image_url }}" alt="{{ $destination->name }} auf Sansibar" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='{{ asset('images/harry-mit-gaesten.jpg') }}';">
    <span class="dst-card-go" aria-hidden="true"><svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17 17 7M9 7h8v8"/></svg></span>
    <div class="dst-card-body">
        <h3>{{ $destination->name }}</h3>
        @if ($destination->tagline)<p>{{ $destination->tagline }}</p>@endif
        @if (isset($destination->tours_count) && $destination->tours_count)
            <span class="dst-card-count">{{ $destination->tours_count }} {{ $destination->tours_count === 1 ? 'Tour' : 'Touren' }}</span>
        @endif
    </div>
</a>
