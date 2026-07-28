@props(['color' => 'var(--zanzibar-accent)'])

{{-- Full-width underwater reef silhouette for the footer top edge: coral,
     sea plants, a fish school, a ray, turtle, dolphin, whale, starfish and
     rising bubbles, all in one flat colour above a rolling reef-floor
     skyline that blends straight into the footer background below it.
     All decorative shapes sit within y 40-150 of the 0-240 viewBox so they
     stay clear of the reef-floor fill beneath them. --}}
<div {{ $attributes->merge(['class' => 'pointer-events-none w-full overflow-hidden leading-none']) }} aria-hidden="true">
    <svg viewBox="0 0 1400 240" preserveAspectRatio="none" class="h-28 w-full sm:h-40 lg:h-52" xmlns="http://www.w3.org/2000/svg" fill="{{ $color }}">

        {{-- left edge coral fans --}}
        <g transform="translate(35,150)">
            <path d="M0 0V-70c0 9 6 13 6 22s-6 9-6 18 8 15 8 15Z"/>
            <path d="M0-2c0-30 6-45 6-60s-6-15-6-30c8 16 4 24 8 45s-2 30 2 45Z"/>
            <path d="M22 0c0-22 5-33 5-44s-5-11-5-22c6 12 3 18 6 33s-1 22 2 33Z"/>
        </g>

        {{-- starfish --}}
        <g transform="translate(150,105) rotate(-8)">
            <path d="M0-16 4-3l14 1-11 8 4 13-11-8-11 8 4-13-11-8 14-1Z"/>
        </g>

        {{-- dolphin (leaping crescent, facing right) --}}
        <g transform="translate(250,60) scale(1.1)">
            <path d="M-40 20Q-50-10-20-25Q10-38 35-20Q50-10 40 0Q30 6 15 2Q-5-2-20 8Q-30 18-40 20Z"/>
            <path d="M-8-24 0-42 8-22Z"/>
            <path d="M-40 20-58 10-50 24-64 32Z"/>
        </g>

        {{-- fish school --}}
        <g opacity=".95">
            <g transform="translate(390,50) scale(1.1)"><ellipse cx="0" cy="0" rx="14" ry="8"/><path d="M12 0 26 -9 26 9Z"/></g>
            <g transform="translate(422,70) scale(0.85)"><ellipse cx="0" cy="0" rx="14" ry="8"/><path d="M12 0 26 -9 26 9Z"/></g>
            <g transform="translate(368,78) scale(0.6)"><ellipse cx="0" cy="0" rx="14" ry="8"/><path d="M12 0 26 -9 26 9Z"/></g>
        </g>

        {{-- rising bubbles --}}
        <g opacity=".55">
            <circle cx="490" cy="95" r="3.5"/>
            <circle cx="480" cy="80" r="2.5"/>
            <circle cx="498" cy="66" r="2"/>
            <circle cx="486" cy="52" r="1.5"/>
        </g>

        {{-- seaweed frond --}}
        <path d="M545,140c-4-16-14-22-10-38s14-18 10-34c9 14 4 22 7 36s-2 24 7 36" fill="none" stroke="{{ $color }}" stroke-width="6" stroke-linecap="round"/>

        {{-- stingray (rounded diamond body + tail) --}}
        <g transform="translate(690,58) scale(1.15)">
            <path d="M0-38Q42-18 58 0Q28 12 0 20Q-28 12-58 0Q-42-18 0-38Z"/>
            <path d="M0 20Q4 42 12 62" fill="none" stroke="{{ $color }}" stroke-width="4" stroke-linecap="round"/>
        </g>

        {{-- coral rocks --}}
        <g transform="translate(790,110)">
            <ellipse cx="0" cy="0" rx="22" ry="10"/>
            <ellipse cx="30" cy="4" rx="16" ry="7"/>
        </g>

        {{-- small fish group --}}
        <g transform="translate(880,80) scale(1.05)"><ellipse cx="0" cy="0" rx="15" ry="8.5"/><path d="M13 0 28 -9 28 9Z"/></g>
        <g transform="translate(925,58) scale(0.75)"><ellipse cx="0" cy="0" rx="14" ry="8"/><path d="M12 0 26 -9 26 9Z"/></g>
        <g transform="translate(950,76) scale(0.55)"><ellipse cx="0" cy="0" rx="14" ry="8"/><path d="M12 0 26 -9 26 9Z"/></g>

        {{-- seaweed --}}
        <path d="M1000,145c-4-16-14-22-10-38s14-18 10-34c9 14 4 22 7 36s-2 24 7 36" fill="none" stroke="{{ $color }}" stroke-width="5" stroke-linecap="round"/>

        {{-- turtle --}}
        <g transform="translate(1090,85) scale(1.2)">
            <ellipse cx="0" cy="0" rx="30" ry="20"/>
            <circle cx="34" cy="-2" r="9"/>
            <path d="M-26 -14c-10-6-20-2-22 6 8-2 16 0 22 6Z"/>
            <path d="M-26 14c-10 6-20 2-22-6 8 2 16 0 22-6Z"/>
            <path d="M18 -22c4-8 14-10 20-6-6 4-10 10-12 16Z"/>
            <path d="M18 22c4 8 14 10 20 6-6-4-10-10-12-16Z"/>
        </g>

        {{-- coral fan --}}
        <g transform="translate(1185,120)">
            <path d="M0 15V0c0-6 5-8 5-14s-5-5-5-11 6-8 6-8 1 5-2 8 4 5 4 11-5 8-5 14v5Z"/>
            <path d="M16 15V2c0-5 4-6 4-11s-4-4-4-9 5-6 5-6 1 4-2 6 3 4 3 9-4 6-4 11v3Z"/>
        </g>

        {{-- small fish school (right) --}}
        <g opacity=".95">
            <g transform="translate(1255,48) scale(0.95)"><ellipse cx="0" cy="0" rx="13" ry="7.5"/><path d="M11 0 24 -8 24 8Z"/></g>
            <g transform="translate(1282,68) scale(0.65)"><ellipse cx="0" cy="0" rx="13" ry="7.5"/><path d="M11 0 24 -8 24 8Z"/></g>
        </g>

        {{-- whale --}}
        <g transform="translate(1300,55) scale(1.25)">
            <path d="M-64 0Q-64-26-20-28Q34-30 60-8Q64 0 60 6Q40 16-4 14Q-48 12-64 0Z"/>
            <path d="M-64 0-86-16-74 0-88 16Z"/>
            <path d="M-16-28-6-44 4-27Z"/>
            <g opacity=".6"><circle cx="20" cy="-34" r="2"/><circle cx="26" cy="-42" r="1.6"/><circle cx="16" cy="-42" r="1.4"/></g>
        </g>

        {{-- reef floor skyline --}}
        <path d="M0,140 C60,110 100,150 160,132 C230,110 260,165 340,150
            C410,138 440,100 520,118 C600,136 630,95 700,112
            C780,130 820,90 900,110 C980,130 1010,150 1080,140
            C1160,128 1200,90 1280,108 C1340,122 1370,100 1400,112
            L1400,240 L0,240 Z"/>
    </svg>
</div>
