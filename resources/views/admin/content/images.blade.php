@extends('layouts.admin')

@section('title', 'Images')
@section('page-title', 'Site Content · Images')

@section('content')
<form method="POST" action="{{ route('admin.content.images') }}" enctype="multipart/form-data" class="max-w-2xl space-y-6 rounded-xl bg-white p-5 shadow-sm">
    @csrf

    @foreach ([
        'hero_image_1' => 'Hero-Image 1',
        'hero_image_2' => 'Hero-Image 2',
        'hero_image_3' => 'Hero-Image 3',
        'about_image' => 'About page image',
        'cta_image' => 'CTA-Image',
    ] as $key => $label)
        <div class="border-b border-slate-100 pb-5 last:border-0 last:pb-0">
            <label class="mb-2 block text-sm font-medium text-slate-700">{{ $label }}</label>
            @if ($images[$key])
                <img src="{{ asset('storage/'.$images[$key]) }}" class="mb-2 h-28 w-48 rounded-lg object-cover">
            @endif
            <input type="file" name="{{ $key }}" accept="image/*"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
    @endforeach

    <div class="flex justify-end gap-3 pt-2">
        <button type="submit" class="rounded-lg bg-[var(--zanzibar-primary)] px-6 py-2.5 text-sm font-semibold text-white hover:opacity-90">Save</button>
    </div>
</form>
@endsection
