<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Destination;

class DestinationPageController extends Controller
{
    /** /reiseziele – all active destinations. */
    public function index()
    {
        abort_unless(Destination::ready(), 404);
        $destinations = Destination::active()->ordered()
            ->withCount(['tours' => fn ($q) => $q->where('is_active', true)])
            ->get();

        return view('frontend.destinations.index', compact('destinations'));
    }

    /** /reiseziele/{slug} – one destination with its tours. */
    public function show(string $slug)
    {
        abort_unless(Destination::ready(), 404);
        $destination = Destination::active()->where('slug', $slug)->firstOrFail();

        $tours = $destination->tours()->active()
            ->with('category')
            ->orderByDesc('is_featured')->orderBy('order')
            ->get();

        $others = Destination::active()->ordered()
            ->where('id', '!=', $destination->id)
            ->withCount(['tours' => fn ($q) => $q->where('is_active', true)])
            ->take(4)->get();

        return view('frontend.destinations.show', compact('destination', 'tours', 'others'));
    }
}
