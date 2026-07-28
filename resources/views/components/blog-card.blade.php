@props(['post'])

<a href="{{ route('blog.show', $post->slug) }}" class="group flex h-full flex-col overflow-hidden rounded-2xl border border-black/10 bg-white transition-shadow hover:shadow-xl hover:shadow-black/10">
    <div class="relative aspect-[16/10] overflow-hidden bg-[#0E7C86]/10">
        <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" loading="lazy" class="size-full object-cover transition-transform duration-500 group-hover:scale-105">
        @if ($post->category)
            <span class="absolute left-3 top-3 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold" style="color:var(--zanzibar-accent);">{{ $post->category->name }}</span>
        @endif
    </div>
    <div class="flex flex-1 flex-col p-5">
        <h3 class="font-heading text-lg font-semibold transition-colors group-hover:opacity-80">{{ $post->title }}</h3>
        <p class="mt-2 line-clamp-2 flex-1 text-sm text-[#0B3D4C]/70">{{ $post->excerpt }}</p>
        <p class="mt-4 text-xs text-[#0B3D4C]/50">{{ $post->reading_minutes }} Min. Lesezeit</p>
    </div>
</a>
