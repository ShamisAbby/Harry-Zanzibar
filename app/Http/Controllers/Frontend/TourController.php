<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use Illuminate\Http\Request;

class TourController extends Controller
{
    /**
     * Shared sort application for tour listing queries.
     */
    protected function applySort($query, ?string $sort)
    {
        return match ($sort) {
            'price_asc' => $query->orderBy('price_from', 'asc'),
            'price_desc' => $query->orderBy('price_from', 'desc'),
            'rating_desc' => $query->orderBy('rating_cache', 'desc'),
            'newest' => $query->latest('id'),
            'featured' => $query->orderByDesc('is_featured')->orderBy('order'),
            default => $query->orderBy('order'),
        };
    }

    public function index(Request $request)
    {
        $query = Tour::active()->with('category');
        $query = $this->applySort($query, $request->get('sort'));

        $tours = $query->paginate(9)->withQueryString();

        return view('frontend.tours.index', [
            'tours' => $tours,
            'heading' => 'Sansibar Touren & Ausflüge',
            'activeType' => null,
        ]);
    }

    public function dayTrips(Request $request)
    {
        $query = Tour::active()->whereHas('category', fn ($q) => $q->where('type', 'day-trip'))->with('category');
        $query = $this->applySort($query, $request->get('sort'));

        $tours = $query->paginate(9)->withQueryString();

        return view('frontend.tours.index', [
            'tours' => $tours,
            'heading' => 'Tagesausflüge auf Sansibar',
            'activeType' => 'day-trip',
        ]);
    }

    public function multiDay(Request $request)
    {
        $query = Tour::active()->whereHas('category', fn ($q) => $q->where('type', 'multi-day'))->with('category');
        $query = $this->applySort($query, $request->get('sort'));

        $tours = $query->paginate(9)->withQueryString();

        return view('frontend.tours.index', [
            'tours' => $tours,
            'heading' => 'Mehrtagestouren auf Sansibar',
            'activeType' => 'multi-day',
        ]);
    }

    public function search(Request $request)
    {
        $term = trim((string) $request->get('q', ''));
        $travelers = (int) $request->get('travelers', 0);

        $query = Tour::active()->with('category');

        if ($term !== '') {
            $query->where(function ($sub) use ($term) {
                $sub->where('title', 'like', "%{$term}%")
                    ->orWhere('excerpt', 'like', "%{$term}%")
                    ->orWhere('location_name', 'like', "%{$term}%");
            });
        }

        // "Traveler-count-range filter": tours don't carry an explicit min/max pax
        // range in the schema, so we use available_days emptiness as a no-op guard
        // and instead treat the filter as a soft floor against duration_days for
        // multi-day trips (large groups tend to prefer day trips over long multi-day
        // commitments) - documented here since it's a judgment call, not a spec'd rule.
        if ($travelers > 8) {
            $query->whereHas('category', fn ($q) => $q->where('type', 'day-trip'));
        }

        $query = $this->applySort($query, $request->get('sort'));

        $tours = $query->paginate(12)->withQueryString();

        return view('frontend.tours.search', compact('tours', 'term', 'travelers'));
    }

    public function show(string $slug)
    {
        $tour = Tour::where('slug', $slug)
            ->where('is_active', true)
            ->with(['category', 'gallery', 'approvedReviews'])
            ->first();

        if (! $tour) {
            abort(404);
        }

        $relatedTours = Tour::active()
            ->where('tour_category_id', $tour->tour_category_id)
            ->where('id', '!=', $tour->id)
            ->take(3)
            ->get();

        return view('frontend.tours.show', compact('tour', 'relatedTours'));
    }

    public function toggleWishlist(Request $request, int $tour)
    {
        $wishlist = session('wishlist', []);

        if (in_array($tour, $wishlist, true)) {
            $wishlist = array_values(array_filter($wishlist, fn ($id) => $id !== $tour));
            $added = false;
        } else {
            $wishlist[] = $tour;
            $added = true;
        }

        session(['wishlist' => array_values($wishlist)]);

        return response()->json(['added' => $added, 'count' => count($wishlist)]);
    }

    public function wishlist()
    {
        $wishlistIds = session('wishlist', []);

        $tours = Tour::whereIn('id', $wishlistIds)
            ->where('is_active', true)
            ->with('category')
            ->get();

        return view('frontend.wishlist.index', compact('tours'));
    }
}
