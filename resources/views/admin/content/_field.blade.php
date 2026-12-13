{{--
    One editable field of a Site Content editor (Home Page, Header & Footer).
    In: $field (schema), $name (form name), $value, $default, $imageInput (for images), $id
--}}
@php $isHalf = $field['half'] ?? false; @endphp

@if ($field['type'] === 'image')
    <div class="{{ $isHalf ? '' : 'st-span-2' }} hc-image {{ isset($field['preview']) ? 'hc-preview-'.$field['preview'] : '' }}">
        <x-admin.media-field :name="$imageInput" :label="$field['label']" :value="$value"
                             :url="$store::url($value)" :help="$field['help'] ?? null" />
        @if (($value ?? '') !== ($default ?? ''))
            <label class="mt-2 inline-flex items-center gap-2 text-xs text-slate-500">
                <input type="checkbox" name="reset_img[{{ $imageInput }}]" value="1" class="rounded border-slate-300">
                Go back to the original image
            </label>
        @endif
        @error($imageInput)<p class="st-error">{{ $message }}</p>@enderror
    </div>
@else
    <div class="{{ $isHalf ? '' : 'st-span-2' }}">
        <label class="st-label" for="{{ $id }}">{{ $field['label'] }}</label>
        @if ($field['type'] === 'textarea')
            <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $field['rows'] ?? 4 }}" placeholder="{{ $default }}"
                      class="st-input hc-textarea">{{ $value }}</textarea>
        @else
            <input id="{{ $id }}" type="text" name="{{ $name }}" value="{{ $value }}" placeholder="{{ $default }}" class="st-input">
        @endif
        @if (! empty($field['help']))<p class="st-help">{{ $field['help'] }}</p>@endif
    </div>
@endif
