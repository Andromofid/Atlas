<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Excursion;

class BookingController extends Controller
{
    public function store(StoreBookingRequest $request, Excursion $excursion)
    {
        abort_unless($excursion->is_active, 404);

        $booking = $excursion->bookings()->create(
            $request->safe()->except('website') + ['locale' => app()->getLocale()]
        );

        return redirect()->route('bookings.confirmation', $booking->reference);
    }

    public function confirmation(Booking $booking)
    {
        $booking->load('excursion');

        return view('bookings.confirmation', compact('booking'));
    }
}
