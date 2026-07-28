<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\EnquiryReceivedAdminMail;
use App\Models\Enquiry;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EnquiryController extends Controller
{
    public function create(string $slug)
    {
        $tour = Tour::where('slug', $slug)->where('is_active', true)->first();

        if (! $tour) {
            abort(404);
        }

        // Enquiries (no price shown, lead-capture only) are strictly for
        // price_hidden tours; regular tours use the Booking flow.
        if (! $tour->price_hidden) {
            return redirect()->route('booking.create', $tour->slug);
        }

        return view('frontend.enquiry.create', compact('tour'));
    }

    public function store(Request $request, string $slug)
    {
        $tour = Tour::where('slug', $slug)->where('is_active', true)->first();

        if (! $tour) {
            abort(404);
        }

        if (! $tour->price_hidden) {
            return redirect()->route('booking.create', $tour->slug);
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:150',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'nullable|string|max:30',
            'preferred_date' => 'nullable|date',
            'travelers_count' => 'nullable|integer|min:1|max:50',
            'message' => 'nullable|string|max:2000',
        ]);

        $enquiry = Enquiry::create([
            'tour_id' => $tour->id,
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'] ?? null,
            'preferred_date' => $validated['preferred_date'] ?? null,
            'travelers_count' => $validated['travelers_count'] ?? null,
            'message' => $validated['message'] ?? null,
            'status' => 'pending',
        ]);

        try {
            if ($adminAddress = config('mail.admin_notification_address')) {
                Mail::to($adminAddress)->send(new EnquiryReceivedAdminMail($enquiry));
            }
        } catch (\Throwable $e) {
            Log::warning('Enquiry admin mail failed to send: '.$e->getMessage(), ['enquiry_id' => $enquiry->id]);
        }

        return redirect()->route('enquiry.confirmation', ['ref' => $enquiry->reference]);
    }

    public function confirmation(Request $request)
    {
        $ref = $request->query('ref');

        $enquiry = $ref
            ? Enquiry::where('reference', $ref)->with('tour')->first()
            : null;

        return view('frontend.enquiry.confirmation', compact('enquiry'));
    }
}
