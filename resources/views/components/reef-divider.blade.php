@props(['color' => 'var(--zanzibar-accent)'])

{{-- Decorative coral-reef skyline divider for the footer top edge: a wavy
     reef silhouette with simple fish/turtle/coral/ray shapes, all in a
     single flat color so it reads as a silhouette against the page above. --}}
<div {{ $attributes->merge(['class' => 'pointer-events-none w-full overflow-hidden leading-none']) }} aria-hidden="true">
    <svg viewBox="0 0 1400 220" preserveAspectRatio="none" class="h-32 w-full sm:h-44 lg:h-56" xmlns="http://www.w3.org/2000/svg" fill="{{ $color }}">
        {{-- small fish school --}}
        <g opacity=".9">
            <ellipse cx="90" cy="60" rx="9" ry="5"/><path d="M99 60 108 55 108 65Z"/>
            <ellipse cx="115" cy="70" rx="9" ry="5"/><path d="M124 70 133 65 133 75Z"/>
            <ellipse cx="70" cy="78" rx="7" ry="4"/><path d="M77 78 84 74 84 82Z"/>
        </g>

        {{-- coral fronds --}}
        <path d="M40 220V150c0-10 6-16 6-26s-6-10-6-20 8-14 8-14 2 10-2 18 6 8 6 20-8 16-8 26v66Z" opacity=".85"/>
        <path d="M1320 220v-60c0-8 5-12 5-20s-5-8-5-16 6-11 6-11 2 8-1 14 5 6 5 16-6 12-6 20v57Z" opacity=".85"/>

        {{-- turtle --}}
        <g transform="translate(760,120)" opacity=".95">
            <ellipse cx="0" cy="0" rx="26" ry="18"/>
            <circle cx="30" cy="-4" r="8"/>
            <ellipse cx="-22" cy="-16" rx="8" ry="5" transform="rotate(-30 -22 -16)"/>
            <ellipse cx="-22" cy="16" rx="8" ry="5" transform="rotate(30 -22 16)"/>
            <ellipse cx="14" cy="-20" rx="7" ry="4" transform="rotate(-20 14 -20)"/>
            <ellipse cx="14" cy="20" rx="7" ry="4" transform="rotate(20 14 20)"/>
        </g>

        {{-- manta ray --}}
        <g transform="translate(430,55)" opacity=".9">
            <path d="M0 0c-30-22-60-14-70-2 18-4 34 2 44 10-24 2-40 14-46 28 20-10 40-12 54-6-8 10-10 22-6 34 6-14 16-22 24-24 8 2 18 10 24 24 4-12 2-24-6-34 14-6 34-4 54 6-6-14-22-26-46-28 10-8 26-14 44-10-10-12-40-20-70 2Z"/>
        </g>

        {{-- more small fish + a hammerhead-ish silhouette --}}
        <g opacity=".9">
            <ellipse cx="990" cy="70" rx="8" ry="4.5"/><path d="M998 70 1006 65 1006 75Z"/>
            <ellipse cx="1010" cy="82" rx="8" ry="4.5"/><path d="M1018 82 1026 77 1026 87Z"/>
            <ellipse cx="1030" cy="60" rx="7" ry="4"/><path d="M1037 60 1044 56 1044 64Z"/>
        </g>
        <g transform="translate(1080,95)" opacity=".9">
            <path d="M0 0h-30c-3-6-10-6-10 0 0 6 7 6 10 0h30l14 10-14 6 20 4-8-10 8-10-20 4Z"/>
        </g>

        {{-- whale --}}
        <g transform="translate(1230,50)" opacity=".95">
            <path d="M0 20c10-24 40-30 62-22 8-8 20-10 24-6-2 6-8 8-8 8 10 0 18 6 18 10s-10 8-20 6c2 6-2 12-8 12-2-8-8-12-8-12-22 10-50 6-60-14Z"/>
        </g>

        {{-- reef skyline / seabed base --}}
        <path d="M0,120 C60,90 120,140 180,110 C260,72 320,150 400,120 C470,96 520,160 600,130
            C680,100 740,150 820,130 C900,112 950,160 1030,140 C1110,120 1160,80 1240,110
            C1300,132 1350,100 1400,118 L1400,220 L0,220 Z"/>
    </svg>
</div>
