@props(['color' => '#FFFFFF', 'flip' => false])

{{-- Hand-painted brush-stroke / grunge-torn section divider. Rougher and
     less periodic than x-torn-divider: an irregular arc with a jagged top
     edge, a few bristle-streak marks trailing up into the section above,
     and small paint-fleck specks near the ends. $color is the fill of the
     section that comes AFTER the divider. --}}
<div {{ $attributes->merge(['class' => 'pointer-events-none w-full overflow-hidden leading-none']) }} aria-hidden="true" style="{{ $flip ? 'transform: scaleY(-1);' : '' }}">
    <svg viewBox="0 0 1200 100" preserveAspectRatio="none" class="block h-14 w-full sm:h-20" style="fill:{{ $color }};" xmlns="http://www.w3.org/2000/svg">
        {{-- bristle streaks trailing up from the stroke --}}
        <path d="M126,52 C122,38 130,24 124,10 C132,22 138,34 132,50 Z"/>
        <path d="M392,46 C387,30 396,18 389,6 C398,16 404,30 398,44 Z"/>
        <path d="M604,50 C599,34 609,20 601,8 C611,18 618,32 611,48 Z"/>
        <path d="M812,44 C807,28 817,16 809,4 C819,14 826,26 818,42 Z"/>
        <path d="M1012,50 C1007,36 1016,22 1009,10 C1018,20 1024,34 1017,48 Z"/>

        {{-- paint-fleck specks --}}
        <circle cx="60" cy="20" r="3"/>
        <circle cx="80" cy="34" r="2"/>
        <circle cx="1140" cy="18" r="3"/>
        <circle cx="1120" cy="32" r="2"/>

        {{-- main irregular brush-stroke body --}}
        <path d="M0,58 C25,44 45,64 70,50 C90,40 75,66 100,56 L128,44
            C148,32 165,60 195,50 C220,42 210,66 245,54 L268,40
            C288,30 305,58 340,48 C365,40 355,64 390,50 L412,38
            C432,28 452,58 490,48 C518,40 505,64 540,50 L565,36
            C588,26 605,56 640,46 C665,38 655,62 692,50 L715,38
            C735,28 755,56 790,46 C815,38 805,62 840,50 L862,38
            C882,28 902,56 938,46 C963,38 953,62 988,50 L1010,36
            C1032,26 1050,54 1085,44 C1110,36 1098,60 1135,48 L1160,36
            C1175,30 1188,42 1200,36
            L1200,100 L0,100 Z"/>
    </svg>
</div>
