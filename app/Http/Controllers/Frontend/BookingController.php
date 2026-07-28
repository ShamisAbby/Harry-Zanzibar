<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\BookingReceivedAdminMail;
use App\Mail\BookingReceivedMail;
use App\Models\Booking;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    public function create(string $slug)
    {
        $tour = Tour::where('slug', $slug)->where('is_active', true)->first();

        if (! $tour) {
            abort(404);
        }

        // Price-hidden tours are lead-capture only and use the Enquiry flow instead.
        if ($tour->price_hidden) {
            return redirect()->route('enquiry.create', $tour->slug);
        }

        return view('frontend.booking.create', compact('tour'));
    }

    public function store(Request $request, string $slug)
    {
        $tour = Tour::where('slug', $slug)->where('is_active', true)->first();

        if (! $tour) {
            abort(404);
        }

        if ($tour->price_hidden) {
            return redirect()->route('enquiry.create', $tour->slug);
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:150',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'nullable|string|max:30',
            'preferred_date' => 'nullable|date',
            'travelers_count' => 'nullable|integer|min:1|max:50',
            'message' => 'nullable|string|max:2000',
        ]);

        $travelersCount = (int) ($validated['travelers_count'] ?? 1);

        // Total price formula: price_from (per person, "ab" price) * travelers_count.
        // The old Next.js booking form never computed a total client-side - it only
        // collected the lead and let Harry confirm the real price personally - so
        // there's no richer formula to port. price_from * travelers_count is the
        // simplest honest estimate for an admin to review/adjust before confirming.
        $totalPrice = (float) $tour->price_from * $travelersCount;

        $booking = Booking::create([
            'tour_id' => $tour->id,
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'] ?? null,
            'preferred_date' => $validated['preferred_date'] ?? null,
            'travelers_count' => $travelersCount,
            'message' => $validated['message'] ?? null,
            'status' => 'pending',
            'source' => 'website',
            'total_price' => $totalPrice,
        ]);

        try {
            Mail::to($booking->customer_email)->send(new BookingReceivedMail($booking));

            if ($adminAddress = config('mail.admin_notification_address')) {
                Mail::to($adminAddress)->send(new BookingReceivedAdminMail($booking));
            }
        } catch (\Throwable $e) {
            Log::warning('Booking confirmation mail failed to send: '.$e->getMessage(), ['booking_id' => $booking->id]);
        }

        return redirect()->route('booking.confirmation', ['ref' => $booking->reference]);
    }

    public function confirmation(Request $request)
    {
        $ref = $request->query('ref');

        $booking = $ref
            ? Booking::where('reference', $ref)->with('tour')->first()
            : null;

        return view('frontend.booking.confirmation', compact('booking'));
    }
}
