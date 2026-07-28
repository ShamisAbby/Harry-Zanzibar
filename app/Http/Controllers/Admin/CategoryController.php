<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TourCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = TourCategory::withCount('tours')->orderBy('order')->orderBy('name')->paginate(20);

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $category = new TourCategory();

        return view('admin.categories.create', compact('category'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateCategory($request);
        $validated['slug'] = $this->uniqueSlug($validated['name']);

        TourCategory::create($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Kategorie wurde erstellt.');
    }

    public function show(TourCategory $category)
    {
        return redirect()->route('admin.categories.edit', $category);
    }

    public function edit(TourCategory $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, TourCategory $category)
    {
        $validated = $this->validateCategory($request);

        if ($validated['name'] !== $category->name) {
            $validated['slug'] = $this->uniqueSlug($validated['name'], $category->id);
        }

        $category->update($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Kategorie wurde aktualisiert.');
    }

    public function destroy(TourCategory $category)
    {
        if ($category->tours()->exists()) {
            return back()->with('error', 'Diese Kategorie enthält noch Touren und kann nicht gelöscht werden.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Kategorie wurde gelöscht.');
    }

    private function validateCategory(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:150',
            'type' => 'required|in:day-trip,multi-day',
            'description' => 'nullable|string',
            'order' => 'nullable|integer|min:0',
        ]);
    }

    private function uniqueSlug(string $name, ?int $excludeId = null): string
    {
        $slug = Str::slug($name);
        $original = $slug;
        $counter = 2;

        $query = fn ($s) => TourCategory::where('slug', $s)
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->exists();

        while ($query($slug)) {
            $slug = $original.'-'.$counter++;
        }

        return $slug;
    }
}
