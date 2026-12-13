<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Tour;
use App\Support\MediaLibrary;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DestinationController extends Controller
{
    public function index(Request $request)
    {
        if (! Destination::ready()) {
            return view('admin.destinations.setup');
        }

        $destinations = Destination::withCount('tours')
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%'.$request->search.'%'))
            ->ordered()
            ->get();

        return view('admin.destinations.index', compact('destinations'));
    }

    public function create()
    {
        if (! Destination::ready()) {
            return redirect()->route('admin.destinations.index');
        }
        $destination = new Destination(['is_active' => true, 'show_on_home' => true, 'order' => (Destination::max('order') ?? 0) + 1]);

        return view('admin.destinations.create', $this->formData($destination));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['name']);
        $data['image'] = MediaLibrary::fromRequest($request, 'image', 'destinations');

        $destination = Destination::create($data);
        $destination->tours()->sync($request->input('tours', []));

        return redirect()->route('admin.destinations.index')->with('success', 'Destination created.');
    }

    public function show(Destination $destination)
    {
        return redirect()->route('admin.destinations.edit', $destination);
    }

    public function edit(Destination $destination)
    {
        return view('admin.destinations.edit', $this->formData($destination));
    }

    public function update(Request $request, Destination $destination)
    {
        $data = $this->validated($request, $destination);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['name'], $destination->id);
        $data['image'] = MediaLibrary::fromRequest($request, 'image', 'destinations') ?? $destination->image;

        $destination->update($data);
        $destination->tours()->sync($request->input('tours', []));

        return redirect()->route('admin.destinations.index')->with('success', 'Destination saved.');
    }

    public function destroy(Destination $destination)
    {
        $destination->delete();   // tour links are removed with it; the tours stay

        return redirect()->route('admin.destinations.index')->with('success', 'Destination deleted.');
    }

    /** Quick toggles from the list: active / on home page. */
    public function toggle(Destination $destination, string $field)
    {
        abort_unless(in_array($field, ['is_active', 'show_on_home'], true), 404);
        $destination->update([$field => ! $destination->{$field}]);

        return back()->with('success', 'Destination updated.');
    }

    /** Move up / down in the order. */
    public function move(Destination $destination, string $direction)
    {
        $list = Destination::ordered()->get()->values();
        $i = $list->search(fn ($d) => $d->id === $destination->id);
        $j = $direction === 'up' ? $i - 1 : $i + 1;
        if ($i !== false && isset($list[$j])) {
            $list = $list->all();
            [$list[$i], $list[$j]] = [$list[$j], $list[$i]];
            foreach ($list as $pos => $d) {
                $d->updateQuietly(['order' => $pos + 1]);
            }
        }

        return back();
    }

    private function formData(Destination $destination): array
    {
        $tours = Tour::with('category')->orderBy('title')->get(['id', 'title', 'tour_category_id', 'location_name', 'is_active']);
        $selected = old('tours', $destination->exists ? $destination->tours()->pluck('tours.id')->all() : []);

        return compact('destination', 'tours', 'selected');
    }

    private function validated(Request $request, ?Destination $destination = null): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'slug' => 'nullable|string|max:150',
            'tagline' => 'nullable|string|max:200',
            'intro' => 'nullable|string|max:600',
            'description' => 'nullable|string|max:20000',
            'image' => 'nullable|image|max:8192',
            'image_media' => 'nullable|integer',
            'order' => 'nullable|integer|min:0',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'tours' => 'array',
            'tours.*' => 'integer|exists:tours,id',
        ]);

        unset($data['image'], $data['image_media'], $data['tours']);
        $data['is_active'] = $request->boolean('is_active');
        $data['show_on_home'] = $request->boolean('show_on_home');
        $data['order'] = (int) ($data['order'] ?? 0);

        return $data;
    }

    private function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'reiseziel';
        $slug = $base;
        $n = 2;
        while (Destination::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$n++;
        }

        return $slug;
    }
}
