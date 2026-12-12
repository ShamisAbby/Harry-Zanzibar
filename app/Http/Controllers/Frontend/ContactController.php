<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\ContactMessageReceivedMail;
use App\Models\ContactMessage;
use App\Models\Tour;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        // Populates the "Gewünschte Tour" dropdown so the enquiry arrives with
        // the tour already named, instead of Harry having to ask.
        $tours = Tour::where('is_active', true)->orderBy('order')->orderBy('title')->get(['id', 'title']);

        return view('frontend.contact.index', compact('tours'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:40',
            'pickup_location' => 'nullable|string|max:200',
            'travel_date' => 'nullable|date|after_or_equal:today',
            'adults' => 'nullable|integer|min:1|max:50',
            'children' => 'nullable|integer|min:0|max:50',
            'desired_tour' => 'nullable|string|max:200',
            'subject' => 'nullable|string|max:200',
            'message' => 'required|string|max:3000',
            // Honeypot: a real visitor never fills a hidden field. Catching
            // bots here keeps Harry's inbox usable without a CAPTCHA.
            'website' => 'prohibited',
        ]);

        // Same sender + same text within 24 hours: a resend, keep only one.
        $duplicate = ContactMessage::where('email', $validated['email'])
            ->where('message', $validated['message'])
            ->where('created_at', '>=', now()->subDay())
            ->exists();
        if ($duplicate) {
            return redirect()->route('thank-you')->with('enquiry_type', 'kontaktformular');
        }

        $contactMessage = ContactMessage::create($validated);

        try {
            if ($adminAddress = config('mail.admin_notification_address')) {
                Mail::to($adminAddress)->send(new ContactMessageReceivedMail($contactMessage));
            }
        } catch (\Throwable $e) {
            Log::warning('Contact message admin mail failed to send: '.$e->getMessage(), ['contact_message_id' => $contactMessage->id]);
        }

        // Redirect to a dedicated thank-you URL rather than back() with a flash
        // message: Google Ads and GA4 need a distinct destination to count the
        // conversion, which an in-place flash message cannot provide.
        return redirect()->route('thank-you')->with('enquiry_type', 'kontaktformular');
    }

    public function newsletter(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255',
        ]);

        NewsletterSubscriber::updateOrCreate(
            ['email' => $validated['email']],
            [
                'locale' => 'de',
                'subscribed_at' => now(),
                'unsubscribed_at' => null,
            ]
        );

        return back()->with('newsletter_success', 'Vielen Dank für Ihre Anmeldung!');
    }
}
