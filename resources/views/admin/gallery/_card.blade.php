{{-- One gallery photo in Admin → Gallery. $i may be "__I__" in the template. --}}
<div class="ga-card" data-ga-card draggable="true">
    <div class="ga-thumb">
        <img src="{{ $item['url'] }}" alt="" loading="lazy">
        @if ($item['missing'])<span class="ga-missing">File missing – will be removed</span>@endif
        <span class="ga-no">{{ is_numeric($i) ? $i + 1 : '' }}</span>
        <div class="ga-tools">
            <button type="button" class="ga-tool" data-up title="Move earlier"><i class="fa-solid fa-arrow-left"></i></button>
            <button type="button" class="ga-tool" data-down title="Move later"><i class="fa-solid fa-arrow-right"></i></button>
            <button type="button" class="ga-tool is-danger" data-del title="Remove from gallery"><i class="fa-regular fa-trash-can"></i></button>
        </div>
    </div>
    <div class="ga-body">
        <input type="hidden" name="items[{{ $i }}][path]" value="{{ $item['path'] }}">
        <input type="text" name="items[{{ $i }}][caption]" value="{{ $item['caption'] }}" maxlength="200" placeholder="Caption (optional)" aria-label="Caption">
        <select name="items[{{ $i }}][tour_id]" aria-label="Linked tour">
            <option value="">No tour</option>
            @foreach ($tours as $tour)
                <option value="{{ $tour->id }}" @selected((int) ($item['tour_id'] ?? 0) === $tour->id)>{{ $tour->title }}{{ $tour->is_active ? '' : ' (inactive)' }}</option>
            @endforeach
        </select>
    </div>
</div>
