@extends('layouts.admin')

@section('title', 'Images')
@section('page-title', 'Site Content · Images')

@section('content')
<form method="POST" action="{{ route('admin.content.images') }}" enctype="multipart/form-data" class="max-w-2xl space-y-6 rounded-xl bg-white p-5 shadow-sm">
    @csrf

    @foreach ([
        'hero_image_1' => 'Hero image 1 (Nungwi card)',
        'hero_image_2' => 'Hero image 2 (Mnemba card)',
        'hero_image_3' => 'Hero image 3 (reviews background)',
        'about_image' => 'About image (Stone Town card)',
        'cta_image' => 'Call-to-action image (promo + footer)',
    ] as $key => $label)
        <div class="border-b border-slate-100 pb-5 last:border-0 last:pb-0">
            <x-admin.media-field :name="$key" :label="$label" :value="$images[$key] ?: null" />
        </div>
    @endforeach

    <div class="flex justify-end gap-3 pt-2">
        <button type="submit" class="rounded-lg bg-[var(--zanzibar-primary)] px-6 py-2.5 text-sm font-semibold text-white hover:opacity-90">Save</button>
    </div>
</form>
@endsection
