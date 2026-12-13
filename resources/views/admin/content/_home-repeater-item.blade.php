{{-- One item of a repeater (testimonial, FAQ). $index may be "__I__" in the template. --}}
@php $firstKey = array_key_first($field['fields']); @endphp
<div class="hc-item" data-rep-item>
    <div class="hc-item-head">
        <b>{{ $field['item'] }} <span data-rep-no>{{ is_numeric($index) ? $index + 1 : '' }}</span> <span data-rep-title>{{ ! empty($item[$firstKey]) ? '· '.\Illuminate\Support\Str::limit($item[$firstKey], 50) : '' }}</span></b>
        <button type="button" class="hc-mini" data-rep-up title="Move up"><i class="fa-solid fa-arrow-up"></i></button>
        <button type="button" class="hc-mini" data-rep-down title="Move down"><i class="fa-solid fa-arrow-down"></i></button>
        <button type="button" class="hc-mini is-danger" data-rep-del title="Remove"><i class="fa-regular fa-trash-can"></i></button>
    </div>
    <div class="hc-item-body st-grid st-grid-2">
        @foreach ($field['fields'] as $k => $sub)
            @include('admin.content._home-field', [
                'field' => $sub,
                'name' => "c[$sKey][$fKey][$index][$k]",
                'id' => "f-$sKey-$fKey-$index-$k",
                'value' => $item[$k] ?? '',
                'default' => '',
                'imageInput' => '',
            ])
        @endforeach
    </div>
</div>
