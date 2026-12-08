<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class BookingStatusChanged extends Mailable
{
    public function __construct(
        public Booking $booking,
        public string $status,          // 'confirmed' or 'cancelled'
        public ?string $note = null,    // optional message written by the admin
    ) {}

    public function envelope(): Envelope
    {
        $fr = $this->booking->locale === 'fr';

        $subject = $this->status === 'confirmed'
            ? ($fr ? 'Réservation confirmée' : 'Booking confirmed')
            : ($fr ? 'Réservation annulée' : 'Booking cancelled');

        return new Envelope(subject: $subject . ' · ' . $this->booking->reference);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking-status',
        );
    }
}
