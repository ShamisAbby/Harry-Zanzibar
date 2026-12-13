@props(['post'])

{{-- Reference-style story card: photo with a white text panel that overlaps it. --}}
<a href="{{ route('blog.show', $post->slug) }}" class="group relative block h-full overflow-hidden rounded-2xl" style="background:var(--lg-sky);">
    <div class="relative aspect-[4/3.4] overflow-hidden">
        <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" loading="lazy" class="size-full object-cover transition-transform duration-700 group-hover:scale-105">
        @if ($post->category)
            <span class="absolute left-4 top-4 px-3 py-1 text-xs font-semibold" style="background:var(--lg-lime); color:var(--lg-teal); border-radius:5px 5px 14px 5px;">{{ $post->category->name }}</span>
        @endif
    </div>
    <div class="relative z-10 mx-4 -mt-24 mb-4 rounded-xl bg-white p-5 shadow-[0_12px_30px_-18px_rgba(var(--lg-teal-rgb),.45)] transition-transform duration-500 group-hover:-translate-y-1">
        <p class="text-xs font-medium" style="color:#3f7d8f;">{{ optional($post->published_at)->locale('de')->isoFormat('D. MMMM YYYY') }} &middot; {{ $post->reading_minutes }} Min. Lesezeit</p>
        <h3 class="mt-2 text-[1.2rem] leading-snug" style="font-family:'Gloock',Georgia,serif; color:var(--lg-teal);">{{ $post->title }}</h3>
        <p class="mt-2 line-clamp-2 text-sm" style="color:var(--lg-text);">{{ $post->excerpt }}</p>
        <span class="mt-3 inline-block text-sm font-semibold underline underline-offset-4" style="color:var(--lg-teal);">Weiterlesen</span>
    </div>
</a>
