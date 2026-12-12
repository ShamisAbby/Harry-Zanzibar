<section class="relative overflow-hidden text-white" style="background-color:var(--zanzibar-primary); padding-top:clamp(3rem,7vw,5rem); padding-bottom:clamp(3rem,7vw,5rem);">
    {{-- Decorative blobs, hidden from AT --}}
    <div class="pointer-events-none absolute -right-20 -top-20 size-72 rounded-full" style="background:rgba(212,160,23,.07);" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -bottom-16 -left-16 size-56 rounded-full" style="background:rgba(255,255,255,.04);" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-2xl px-5 text-center sm:px-6 lg:px-8">
        <span class="text-[10px] font-bold uppercase tracking-[0.3em] text-white/55 sm:text-[11px]">Newsletter</span>
        <h2 class="mt-4 font-heading font-semibold" style="font-size:clamp(1.6rem,4vw,2.75rem); line-height:1.15;">
            Bleiben Sie auf dem <em class="not-italic" style="font-style:italic; color:var(--zanzibar-secondary);">Laufenden</em>
        </h2>
        <p class="mx-auto mt-3 max-w-lg text-sm leading-relaxed text-white/65 sm:text-[15px]">
            Exklusive Sansibar-Angebote, Reisetipps und Neuigkeiten von der Gewürzinsel &mdash; direkt in Ihr Postfach, kostenlos und jederzeit kündbar.
        </p>

        @if (session('newsletter_success'))
            <div class="mx-auto mt-8 inline-flex items-center gap-3 rounded-2xl border border-white/25 bg-white/12 px-6 py-4 text-sm font-medium">
                <svg class="size-5 shrink-0" style="color:var(--zanzibar-secondary);" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 12 2 2 4-4"/><circle cx="12" cy="12" r="10"/></svg>
                {{ session('newsletter_success') }}
            </div>
        @else
            <form action="{{ route('newsletter.store') }}" method="POST" class="mx-auto mt-8 max-w-lg">
                @csrf
                @include('partials.antispam')
                {{-- Stacked on phones, single connected pill from sm up --}}
                <div class="flex flex-col gap-3 sm:flex-row sm:items-stretch sm:gap-0 sm:overflow-hidden sm:rounded-full sm:bg-white sm:p-1.5 sm:shadow-xl">
                    <div class="flex flex-1 items-center gap-2.5 rounded-full bg-white px-5 py-1 text-left">
                        <svg class="size-4 shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="Ihre E-Mail-Adresse" aria-label="E-Mail-Adresse" required
                               class="h-11 w-full min-w-0 bg-transparent text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none">
                    </div>
                    <button type="submit" class="zw-btn h-12 shrink-0 rounded-full px-7 text-xs font-bold uppercase tracking-widest transition-opacity hover:opacity-90" style="background-color:var(--zanzibar-secondary); color:var(--zanzibar-accent);">
                        Anmelden
                    </button>
                </div>
                @error('email')
                    <p class="mt-2.5 text-xs" style="color:var(--zanzibar-secondary);">{{ $message }}</p>
                @enderror
                <p class="mt-3 text-[11px] text-white/40">Kein Spam. Jederzeit abmeldbar.</p>
            </form>
        @endif
    </div>
</section>
