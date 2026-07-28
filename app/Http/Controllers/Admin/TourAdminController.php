<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Tour;
use App\Models\TourCategory;
use App\Models\TourGallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TourAdminController extends Controller
{
    private const WEEKDAYS = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];

    public function index(Request $request)
    {
        $query = Tour::with('category')->withCount('bookings')->orderBy('order')->latest();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%'.$request->search.'%');
        }
        if ($request->filled('category')) {
            $query->where('tour_category_id', $request->category);
        }
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $tours = $query->paginate(15)->withQueryString();
        $categories = TourCategory::orderBy('name')->get();

        return view('admin.tours.index', compact('tours', 'categories'));
    }

    public function create()
    {
        $categories = TourCategory::orderBy('name')->get();
        $tour = new Tour();

        return view('admin.tours.create', compact('categories', 'tour'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateTour($request);
        $validated['slug'] = $this->uniqueSlug($validated['title']);
        $validated = $this->mergeJsonFields($request, $validated);

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('tours', 'public');
        }

        $tour = Tour::create($validated);

        $this->handleGalleryUploads($request, $tour);

        return redirect()->route('admin.tours.edit', $tour)->with('success', "Tour \"{$tour->title}\" wurde erstellt.");
    }

    public function show(Tour $tour)
    {
        return redirect()->route('admin.tours.edit', $tour);
    }

    public function edit(Tour $tour)
    {
        $categories = TourCategory::orderBy('name')->get();
        $tour->load('gallery');

        return view('admin.tours.edit', compact('tour', 'categories'));
    }

    public function update(Request $request, Tour $tour)
    {
        $validated = $this->validateTour($request, $tour->id);

        if ($validated['title'] !== $tour->title) {
            $validated['slug'] = $this->uniqueSlug($validated['title'], $tour->id);
        }

        $validated = $this->mergeJsonFields($request, $validated);

        if ($request->hasFile('featured_image')) {
            if ($tour->featured_image) {
                Storage::disk('public')->delete($tour->featured_image);
            }
            $validated['featured_image'] = $request->file('featured_image')->store('tours', 'public');
        }

        $tour->update($validated);

        $this->handleGalleryUploads($request, $tour);

        return redirect()->route('admin.tours.edit', $tour)->with('success', "Tour \"{$tour->title}\" wurde aktualisiert.");
    }

    public function destroy(Tour $tour)
    {
        foreach ($tour->gallery as $image) {
            Storage::disk('public')->delete($image->image_path);
        }
        $tour->gallery()->delete();

        Enquiry::where('tour_id', $tour->id)->delete();

        if ($tour->featured_image) {
            Storage::disk('public')->delete($tour->featured_image);
        }

        $title = $tour->title;
        $tour->delete();

        return redirect()->route('admin.tours.index')->with('success', "Tour \"{$title}\" wurde gelöscht.");
    }

    public function toggleFeatured(Tour $tour)
    {
        $tour->update(['is_featured' => ! $tour->is_featured]);

        $label = $tour->is_featured ? 'als Highlight markiert' : 'nicht mehr als Highlight markiert';

        return back()->with('success', "\"{$tour->title}\" wurde {$label}.");
    }

    public function toggleActive(Tour $tour)
    {
        $tour->update(['is_active' => ! $tour->is_active]);

        $label = $tour->is_active ? 'aktiviert' : 'deaktiviert';

        return back()->with('success', "\"{$tour->title}\" wurde {$label}.");
    }

    public function uploadGallery(Request $request, Tour $tour)
    {
        $request->validate([
            'images' => 'required|array',
            'images.*' => 'image|max:8192',
        ]);

        $this->handleGalleryUploads($request, $tour);

        return back()->with('success', 'Galeriebilder wurden hochgeladen.');
    }

    public function destroyGalleryImage(Tour $tour, TourGallery $gallery)
    {
        abort_unless($gallery->tour_id === $tour->id, 404);

        Storage::disk('public')->delete($gallery->image_path);
        $gallery->delete();

        return back()->with('success', 'Bild wurde aus der Galerie entfernt.');
    }

    private function handleGalleryUploads(Request $request, Tour $tour): void
    {
        if (! $request->hasFile('gallery_images')) {
            return;
        }

        $nextOrder = (int) $tour->gallery()->max('order');

        foreach ($request->file('gallery_images') as $index => $image) {
            $path = $image->store('tours/gallery', 'public');

            TourGallery::create([
                'tour_id' => $tour->id,
                'image_path' => $path,
                'order' => $nextOrder + $index + 1,
            ]);
        }
    }

    private function validateTour(Request $request, ?int $excludeId = null): array
    {
        return $request->validate([
            'tour_category_id' => 'required|exists:tour_categories,id',
            'title' => 'required|string|max:255',
            'excerpt' => 'required|string|max:500',
            'description' => 'required|string',
            'duration_label' => 'required|string|max:255',
            'duration_days' => 'nullable|integer|min:1',
            'price_from' => 'required|numeric|min:0',
            'currency' => 'required|string|max:3',
            'availability_note' => 'nullable|string|max:255',
            'location_name' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'price_hidden' => 'boolean',
            'order' => 'nullable|integer|min:0',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'featured_image' => 'nullable|image|max:8192',
            'gallery_images' => 'nullable|array',
            'gallery_images.*' => 'image|max:8192',
            'highlights_input' => 'nullable|string',
            'included_input' => 'nullable|string',
            'excluded_input' => 'nullable|string',
            'faq_questions' => 'nullable|string',
            'faq_answers' => 'nullable|string',
            'available_days' => 'nullable|array',
            'available_days.*' => 'in:'.implode(',', self::WEEKDAYS),
        ]);
    }

    /**
     * Converts the textarea-based inputs (highlights/included/excluded,
     * faq question/answer pairs, available_days checkboxes) into the JSON
     * array shapes the Tour model casts expect, and strips the raw helper
     * input keys before mass assignment.
     *
     * Decision: highlights/included/excluded accept one item per line OR
     * comma-separated - both are split via a combined newline/comma regex.
     * FAQs use two parallel textareas ("Fragen" / "Antworten"), one
     * question/answer per matching line index - simpler to hand-roll in
     * plain Blade than a JS repeater, and avoids adding any JS dependency.
     */
    private function mergeJsonFields(Request $request, array $validated): array
    {
        $validated['highlights'] = $this->splitList($request->input('highlights_input'));
        $validated['included'] = $this->splitList($request->input('included_input'));
        $validated['excluded'] = $this->splitList($request->input('excluded_input'));
        $validated['faqs'] = $this->pairLines($request->input('faq_questions'), $request->input('faq_answers'));
        $validated['available_days'] = array_values(array_intersect(self::WEEKDAYS, $request->input('available_days', [])));

        unset(
            $validated['highlights_input'],
            $validated['included_input'],
            $validated['excluded_input'],
            $validated['faq_questions'],
            $validated['faq_answers']
        );

        return $validated;
    }

    private function splitList(?string $text): array
    {
        if (! $text) {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $text))));
    }

    private function pairLines(?string $questions, ?string $answers): array
    {
        $q = $questions ? array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $questions)))) : [];
        $a = $answers ? array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $answers)))) : [];

        $faqs = [];
        foreach ($q as $i => $question) {
            $faqs[] = [
                'question' => $question,
                'answer' => $a[$i] ?? '',
            ];
        }

        return $faqs;
    }

    private function uniqueSlug(string $title, ?int $excludeId = null): string
    {
        $slug = Str::slug($title);
        $original = $slug;
        $counter = 2;

        $query = fn ($s) => Tour::withTrashed()->where('slug', $s)
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->exists();

        while ($query($slug)) {
            $slug = $original.'-'.$counter++;
        }

        return $slug;
    }
}
