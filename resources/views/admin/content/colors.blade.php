@extends('layouts.admin')

@section('title', 'Farben')
@section('page-title', 'Website-Inhalte · Farben')

@section('content')
<form method="POST" action="{{ route('admin.content.colors') }}" class="max-w-xl space-y-5 rounded-xl bg-white p-5 shadow-sm">
    @csrf

    @foreach ([
        'color_primary' => 'Primärfarbe (Türkis)',
        'color_secondary' => 'Sekundärfarbe (Sandgold)',
        'color_accent' => 'Akzentfarbe (Tiefblau)',
    ] as $key => $label)
        <div>
            <label class="mb-1 block text-sm font-medium text-slate-700">{{ $label }}</label>
            <div class="flex items-center gap-3">
                <input type="color" value="{{ old($key, $colors[$key]) }}"
                       onchange="document.getElementById('{{ $key }}_text').value = this.value"
                       class="h-10 w-14 cursor-pointer rounded-lg border border-slate-300">
                <input type="text" id="{{ $key }}_text" name="{{ $key }}" value="{{ old($key, $colors[$key]) }}"
                       pattern="^#[0-9A-Fa-f]{6}$" placeholder="#0E7490" required
                       oninput="this.previousElementSibling.value = this.value"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono focus:border-[var(--zanzibar-primary)] focus:outline-none">
            </div>
        </div>
    @endforeach

    <p class="text-xs text-slate-400">Diese Farben steuern die CSS-Variablen der öffentlichen Website (Türkis / Sandgold / Tiefblau Strandthema).</p>

    <div class="flex justify-end gap-3 pt-2">
        <button type="submit" class="rounded-lg bg-[var(--zanzibar-primary)] px-6 py-2.5 text-sm font-semibold text-white hover:opacity-90">Speichern</button>
    </div>
</form>
@endsection
