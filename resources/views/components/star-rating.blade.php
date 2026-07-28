@props(['rating' => 0, 'count' => null, 'size' => 'size-4'])

@php $rating = (float) $rating; @endphp

<div class="flex items-center gap-1" style="color:var(--zanzibar-secondary);">
    @for ($i = 1; $i <= 5; $i++)
        <svg class="{{ $size }}" viewBox="0 0 24 24" fill="{{ $i <= round($rating) ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="{{ $i <= round($rating) ? 0 : 1.5 }}">
            <path d="m12 2 3.09 6.26L22 9.27l-5 4.87L18.18 21 12 17.77 5.82 21 7 14.14l-5-4.87 6.91-1.01L12 2Z"/>
        </svg>
    @endfor
    @if (!is_null($count))
        <span class="ml-1 text-xs text-[#0F172A]/60">{{ number_format($rating, 1) }} ({{ $count }})</span>
    @endif
</div>
