@extends('layouts.admin')

@section('title', 'Startseite')
@section('page-title', 'Website-Inhalte · Startseite')

@section('content')
<form method="POST" action="{{ route('admin.content.home') }}" class="max-w-2xl space-y-4 rounded-xl bg-white p-5 shadow-sm">
    @csrf

    <div>
        <label class="mb-1 block text-sm font-medium text-slate-700">Startseiten-Einleitungstext</label>
        <textarea name="home_intro_text" rows="8"
                  class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[var(--zanzibar-primary)] focus:outline-none">{{ old('home_intro_text', $homeIntroText) }}</textarea>
        <p class="mt-1 text-xs text-slate-400">Wird auf der öffentlichen Startseite unterhalb des Hero-Sliders angezeigt.</p>
    </div>

    <div class="flex justify-end gap-3 pt-2">
        <button type="submit" class="rounded-lg bg-[var(--zanzibar-primary)] px-6 py-2.5 text-sm font-semibold text-white hover:opacity-90">Speichern</button>
    </div>
</form>
@endsection
