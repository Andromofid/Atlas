<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class BookingReceived extends Mailable
{
    public function __construct(public Booking $booking) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            // Pressing "Reply" in Gmail answers the customer directly
            replyTo: [new Address($this->booking->customer_email, $this->booking->customer_name)],
            subject: 'New booking ' . $this->booking->reference . ': ' . $this->booking->excursion->title('en'),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.booking-received');
    }
}
