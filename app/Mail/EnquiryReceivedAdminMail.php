<?php

namespace App\Mail;

use App\Models\Enquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Admin-facing notification for a new price-hidden-tour enquiry. Not
 * triggered by any admin controller in this codebase - the frontend
 * engineer's EnquiryController is expected to send this on Enquiry::create().
 */
class EnquiryReceivedAdminMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Enquiry $enquiry)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Neue Anfrage {$this->enquiry->reference} eingegangen",
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.enquiries.received-admin',
            with: ['enquiry' => $this->enquiry],
        );
    }
}
