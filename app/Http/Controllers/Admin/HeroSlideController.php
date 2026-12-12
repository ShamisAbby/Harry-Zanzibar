<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use App\Support\MediaLibrary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroSlideController extends Controller
{
    public function index()
    {
        $slides = HeroSlide::orderBy('order')->orderBy('id')->get();

        return view('admin.hero-slides.index', compact('slides'));
    }

    public function create()
    {
        $heroSlide = new HeroSlide();

        return view('admin.hero-slides.create', compact('heroSlide'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateSlide($request);

        unset($validated['image_path'], $validated['image_path_media']);
        if ($image = MediaLibrary::fromRequest($request, 'image_path', 'hero-slides')) {
            $validated['image_path'] = $image;
        }

        if (empty($validated['image_path']) && empty($validated['external_url'])) {
            return back()->withErrors(['image_path' => 'Please upload an image or enter an external image URL.'])->withInput();
        }

        $validated['order'] = $validated['order'] ?? ((int) HeroSlide::max('order') + 1);

        HeroSlide::create($validated);

        return redirect()->route('admin.hero-slides.index')->with('success', 'Hero slide created.');
    }

    public function show(HeroSlide $heroSlide)
    {
        return redirect()->route('admin.hero-slides.edit', $heroSlide);
    }

    public function edit(HeroSlide $heroSlide)
    {
        return view('admin.hero-slides.edit', compact('heroSlide'));
    }

    public function update(Request $request, HeroSlide $heroSlide)
    {
        $validated = $this->validateSlide($request);

        unset($validated['image_path'], $validated['image_path_media']);
        if ($image = MediaLibrary::fromRequest($request, 'image_path', 'hero-slides')) {
            $validated['image_path'] = $image;   // old file stays in the Media Library
        }

        $heroSlide->update($validated);

        return redirect()->route('admin.hero-slides.index')->with('success', 'Hero slide updated.');
    }

    public function destroy(HeroSlide $heroSlide)
    {
        $heroSlide->delete();

        return back()->with('success', 'Hero slide deleted.');
    }

    public function toggleActive(HeroSlide $heroSlide)
    {
        $heroSlide->update(['is_active' => ! $heroSlide->is_active]);

        return back()->with('success', 'Visibility updated.');
    }

    public function reorder(Request $request)
    {
        $validated = $request->validate([
            'order' => 'required|array',
            'order.*' => 'integer|exists:hero_slides,id',
        ]);

        foreach ($validated['order'] as $position => $id) {
            HeroSlide::where('id', $id)->update(['order' => $position + 1]);
        }

        return response()->json(['ok' => true]);
    }

    private function validateSlide(Request $request): array
    {
        return $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image_path' => 'nullable|image|max:8192',
            'image_path_media' => 'nullable|integer|exists:media_files,id',
            'external_url' => 'nullable|url|max:500',
            'cta_label' => 'nullable|string|max:100',
            'cta_url' => 'nullable|string|max:500',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);
    }
}
