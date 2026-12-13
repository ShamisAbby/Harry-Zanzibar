@props([
    'name',                 // form field name, e.g. "featured_image" (gallery: "gallery_images")
    'label' => 'Image',
    'value' => null,        // currently stored path on the public disk (single mode)
    'help' => null,
    'multiple' => false,    // gallery mode: add several images at once
    'url' => null,          // optional preview URL (overrides the storage-path guess)
])

@php
    $currentUrl = $url ?: ($value
        ? (str_starts_with($value, 'http') ? $value : asset('storage/'.ltrim($value, '/')))
        : null);
@endphp

{{--
    Image field with two sources: upload a new file, or pick an existing one
    from the Media Library. A picked image is sent as "{name}_media" (single)
    or "{name}_media[]" (multiple) holding MediaFile ids; the controller
    resolves those through App\Support\MediaLibrary.
--}}
<div class="mf" data-media-field data-name="{{ $name }}" @if ($multiple) data-multiple @endif>
    <label class="mb-1.5 block text-sm font-medium text-slate-700">{{ $label }}</label>

    @if (! $multiple)
        <div class="mf-row">
            <div class="mf-preview {{ $currentUrl ? '' : 'is-empty' }}" data-mf-preview>
                @if ($currentUrl)
                    <img src="{{ $currentUrl }}" alt="">
                @else
                    <span><i class="fa-regular fa-image"></i></span>
                @endif
            </div>
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap gap-2">
                    <button type="button" class="mf-btn mf-btn-primary" data-mf-pick><i class="fa-regular fa-images"></i> Choose from library</button>
                    <label class="mf-btn">
                        <i class="fa-solid fa-upload"></i> Upload new
                        <input type="file" name="{{ $name }}" accept="image/*" class="hidden" data-mf-file>
                    </label>
                    <button type="button" class="mf-btn mf-btn-ghost hidden" data-mf-reset><i class="fa-solid fa-rotate-left"></i> Undo</button>
                </div>
                <p class="mf-status mt-2 text-xs text-slate-400" data-mf-status>{{ $currentUrl ? 'Current image is kept unless you choose a new one.' : 'No image selected yet.' }}</p>
                @if ($help)<p class="mt-1 text-xs text-slate-400">{{ $help }}</p>@endif
            </div>
        </div>
        <input type="hidden" name="{{ $name }}_media" value="" data-mf-value>
        <template data-mf-original>{!! $currentUrl ? '<img src="'.e($currentUrl).'" alt="">' : '<span><i class="fa-regular fa-image"></i></span>' !!}</template>
    @else
        <div class="flex flex-wrap gap-2">
            <button type="button" class="mf-btn mf-btn-primary" data-mf-pick><i class="fa-regular fa-images"></i> Add from library</button>
            <label class="mf-btn">
                <i class="fa-solid fa-upload"></i> Upload new
                <input type="file" name="{{ $name }}[]" accept="image/*" multiple class="hidden" data-mf-file>
            </label>
        </div>
        <div class="mf-list mt-3" data-mf-list></div>
        <p class="mf-status text-xs text-slate-400" data-mf-status>Pick existing photos or upload new ones – they are added when you save.</p>
        @if ($help)<p class="mt-1 text-xs text-slate-400">{{ $help }}</p>@endif
    @endif
</div>
