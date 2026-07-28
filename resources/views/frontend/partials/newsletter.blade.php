<section class="relative py-20 text-white" style="background-color:var(--zanzibar-primary);">
    <div class="mx-auto max-w-3xl px-4 text-center sm:px-6 lg:px-8">
        <svg class="mx-auto size-10 text-white/80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
        <h2 class="mt-4 font-heading text-3xl font-semibold">Sansibar-Tipps direkt ins Postfach</h2>
        <p class="mt-3 text-white/85">Melden Sie sich für unseren Newsletter an und erhalten Sie exklusive Reisetipps, Sonderangebote und Neuigkeiten von der Gewürzinsel.</p>

        @if (session('newsletter_success'))
            <div class="mx-auto mt-8 flex max-w-md items-center justify-center gap-2 rounded-full bg-white/15 px-6 py-3 text-sm font-medium">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 12 2 2 4-4"/><circle cx="12" cy="12" r="10"/></svg>
                {{ session('newsletter_success') }}
            </div>
        @else
            <form action="{{ route('newsletter.store') }}" method="POST" class="mx-auto mt-8 flex max-w-md flex-col gap-3 sm:flex-row">
                @csrf
                <div class="flex-1 text-left">
                    <input type="email" name="email" placeholder="ihre.email@beispiel.de" aria-label="E-Mail-Adresse" required
                           class="h-12 w-full rounded-lg border border-white/30 bg-white/10 px-4 text-white placeholder:text-white/60 focus:outline-none focus:ring-2 focus:ring-white/50">
                    @error('email')
                        <p class="mt-1.5 text-xs" style="color:var(--zanzibar-secondary);">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="h-12 rounded-lg bg-white px-6 text-sm font-semibold transition hover:bg-white/90" style="color:var(--zanzibar-primary);">
                    Anmelden
                </button>
            </form>
        @endif
    </div>
</section>
