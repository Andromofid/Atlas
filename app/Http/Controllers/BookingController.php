<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Mail\BookingReceived;
use App\Models\Booking;
use App\Models\Excursion;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    public function store(StoreBookingRequest $request, Excursion $excursion)
    {
        abort_unless($excursion->is_active, 404);

        $booking = $excursion->bookings()->create(
            $request->safe()->except(['website', 'consent'])+ ['locale' => app()->getLocale()]
        );
        $recipients = config('atlas.contact_emails');

        if (! empty($recipients)) {
            try {
                Mail::to($recipients)->send(new BookingReceived($booking->load('excursion')));
            } catch (\Throwable $e) {
                report($e);
            }
        } else {
            report(new \RuntimeException('No contact email is configured.'));
        }
        return redirect()->route('bookings.confirmation', $booking->reference);
    }

    public function confirmation(Booking $booking)
    {
        $booking->load('excursion');

        return view('bookings.confirmation', compact('booking'));
    }
}
