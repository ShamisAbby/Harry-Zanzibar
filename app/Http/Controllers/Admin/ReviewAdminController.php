<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use App\Models\TourReview;
use Illuminate\Http\Request;

class ReviewAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = TourReview::with('tour')->latest();

        if ($request->filled('status')) {
            $query->where('is_approved', $request->status === 'approved');
        }
        if ($request->filled('tour')) {
            $query->where('tour_id', $request->tour);
        }
        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }

        $reviews = $query->paginate(20)->withQueryString();
        $tours = Tour::orderBy('title')->get();

        return view('admin.reviews.index', compact('reviews', 'tours'));
    }

    public function approve(TourReview $review)
    {
        // Saving toggles is_approved; the TourReview::saved() hook automatically
        // refreshes the parent Tour's rating_cache/review_count_cache.
        $review->update(['is_approved' => ! $review->is_approved]);

        $label = $review->is_approved ? 'freigegeben' : 'wieder verborgen';

        return back()->with('success', "Bewertung wurde {$label}.");
    }

    public function destroy(TourReview $review)
    {
        // The TourReview::deleted() hook refreshes the parent Tour's rating cache.
        $review->delete();

        return back()->with('success', 'Bewertung wurde gelöscht.');
    }
}
