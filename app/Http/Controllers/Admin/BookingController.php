<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\BookingStatusChanged;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    private const STATUSES = ['pending', 'confirmed', 'completed', 'cancelled'];
    private const PERIODS  = ['today', 'upcoming', 'past'];

    public function index(Request $request)
    {
        // Sanitize filters quietly (a bad value just means "no filter")
        $status = in_array($request->query('status'), self::STATUSES, true) ? $request->query('status') : null;
        $period = in_array($request->query('period'), self::PERIODS, true) ? $request->query('period') : null;
        $q = trim(mb_substr((string) $request->query('q', ''), 0, 100));

        $query = Booking::with('excursion');

        if ($status) {
            $query->where('status', $status);
        }

        if ($q !== '') {
            $like = '%' . $q . '%';
            $query->where(fn($w) => $w
                ->where('reference', 'like', $like)
                ->orWhere('customer_name', 'like', $like)
                ->orWhere('customer_email', 'like', $like)
                ->orWhere('customer_phone', 'like', $like));
        }

        if ($period === 'today') {
            $query->whereDate('service_date', today());
        } elseif ($period === 'upcoming') {
            $query->whereDate('service_date', '>=', today())->orderBy('service_date');
        } elseif ($period === 'past') {
            $query->whereDate('service_date', '<', today());
        }

        $bookings = $query->latest()->paginate(10)->withQueryString();

        $counts = Booking::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $counts['all'] = $counts->sum();

        return view('admin.bookings.index', compact('bookings', 'counts', 'status', 'period', 'q'));
    }

    public function show(Booking $booking)
    {
        $booking->load('excursion');

        return view('admin.bookings.show', compact('booking'));
    }

    public function update(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'status'           => ['sometimes', Rule::in(self::STATUSES)],
            'admin_notes'      => ['sometimes', 'nullable', 'string', 'max:2000'],
            'customer_message' => ['nullable', 'string', 'max:1000'],
        ]);

        $previous = $booking->status;

        $booking->update(collect($data)->only(['status', 'admin_notes'])->all());

        $message = 'Booking ' . $booking->reference . ' updated.';

        // Email the customer only when the status really changed to confirmed/cancelled
        if (
            isset($data['status'])
            && $data['status'] !== $previous
            && in_array($data['status'], ['confirmed', 'cancelled'], true)
        ) {

            if ($this->notifyCustomer($booking, $data['status'], $data['customer_message'] ?? null)) {
                return back()->with('status', $message . ' Email sent to the customer.');
            }

            return back()->with('error', $message . ' But the email to the customer could not be sent. Please contact them on WhatsApp.');
        }

        return back()->with('status', $message);
    }

    private function notifyCustomer(Booking $booking, string $status, ?string $note): bool
    {
        try {
            Mail::to($booking->customer_email)
                ->send(new BookingStatusChanged($booking->load('excursion'), $status, $note));

            return true;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }
}
