<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\ContactMessageReceivedMail;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('frontend.contact.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:200',
            'message' => 'required|string|max:3000',
        ]);

        $contactMessage = ContactMessage::create($validated);

        try {
            if ($adminAddress = config('mail.admin_notification_address')) {
                Mail::to($adminAddress)->send(new ContactMessageReceivedMail($contactMessage));
            }
        } catch (\Throwable $e) {
            Log::warning('Contact message admin mail failed to send: '.$e->getMessage(), ['contact_message_id' => $contactMessage->id]);
        }

        return back()->with('success', 'Vielen Dank für Ihre Nachricht! Wir melden uns so schnell wie möglich bei Ihnen.');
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
