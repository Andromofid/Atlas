<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Excursion;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        return view('admin.dashboard', [
            'stats' => [
                'pending'    => Booking::where('status', 'pending')->count(),
                'upcoming'   => Booking::whereIn('status', ['pending', 'confirmed'])
                    ->whereDate('service_date', '>=', $today)->count(),
                'week'       => Booking::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
                'excursions' => Excursion::where('is_active', true)->count(),
            ],

            // Needs action: oldest trip date first
            'pendingList' => Booking::with('excursion')
                ->where('status', 'pending')
                ->orderBy('service_date')
                ->limit(5)->get(),

            // Coming up: confirmed trips from today
            'nextTrips' => Booking::with('excursion')
                ->where('status', 'confirmed')
                ->whereDate('service_date', '>=', $today)
                ->orderBy('service_date')
                ->limit(5)->get(),

            'latest' => Booking::with('excursion')->latest()->limit(8)->get(),
        ]);
    }
}
