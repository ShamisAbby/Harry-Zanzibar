<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use App\Models\TourReview;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = TourReview::where('is_approved', true)
            ->with('tour:id,slug,title')
            ->latest()
            ->paginate(30);

        $average = $reviews->getCollection()->avg('rating');

        return view('frontend.bewertungen.index', compact('reviews', 'average'));
    }

    public function store(Request $request, int $tour)
    {
        $tourModel = Tour::where('id', $tour)->where('is_active', true)->first();

        if (! $tourModel) {
            abort(404);
        }

        $validated = $request->validate([
            'author_name' => 'required|string|max:150',
            'author_origin' => 'nullable|string|max:150',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:2000',
        ]);

        TourReview::create([
            'tour_id' => $tourModel->id,
            'author_name' => $validated['author_name'],
            'author_origin' => $validated['author_origin'] ?? null,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
            'source' => 'website',
            'is_approved' => false,
        ]);

        return back()->with('review_success', 'Vielen Dank für Ihre Bewertung! Sie wird nach kurzer Prüfung veröffentlicht.');
    }
}
