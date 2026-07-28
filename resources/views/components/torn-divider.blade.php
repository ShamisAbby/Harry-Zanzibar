@props(['color' => '#FFFFFF', 'flip' => false])

{{-- Decorative torn-paper / brush-stroke edge used to transition between
     sections (hero -> content, content -> dark About/CTA sections). Purely
     visual, so it's aria-hidden. $color is the fill of the section that
     comes AFTER this divider (it reads as "that section's edge torn up
     and overlapping the one above"). --}}
<div {{ $attributes->merge(['class' => 'pointer-events-none w-full overflow-hidden leading-none']) }} aria-hidden="true" style="{{ $flip ? 'transform: scaleY(-1);' : '' }}">
    <svg viewBox="0 0 1200 60" preserveAspectRatio="none" class="block h-10 w-full sm:h-14" style="fill:{{ $color }};" xmlns="http://www.w3.org/2000/svg">
        <path d="M0,32 C15,10 35,42 55,28 C75,14 95,44 115,30 C135,16 155,46 175,26 C195,10 215,40 235,24
            C255,12 275,44 295,30 C315,18 335,46 355,28 C375,12 395,42 415,26 C435,14 455,44 475,30
            C495,16 515,46 535,28 C555,10 575,40 595,24 C615,14 635,44 655,30 C675,18 695,46 715,28
            C735,12 755,42 775,26 C795,14 815,44 835,30 C855,16 875,46 895,28 C915,10 935,40 955,24
            C975,14 995,44 1015,30 C1035,18 1055,46 1075,28 C1095,12 1115,42 1135,26 C1150,18 1165,34 1200,26
            L1200,60 L0,60 Z"/>
    </svg>
</div>
