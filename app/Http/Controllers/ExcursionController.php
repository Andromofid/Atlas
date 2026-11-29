<?php

namespace App\Http\Controllers;

use App\Models\Excursion;
use Illuminate\Http\Request;

class ExcursionController extends Controller
{

    public function show(Request $request, Excursion $excursion)
    {
        abort_unless($excursion->is_active, 404);

        // Prefill from the hero form, but never trust the query string
        $date = $request->query('date');
        $validDate = is_string($date) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) && $date >= now()->toDateString();

        $prefill = [
            'date' => $validDate ? $date : '',
            'passengers' => max(1, min(15, (int) $request->query('passengers', 2))),
        ];

        return view('excursions.show', compact('excursion', 'prefill'));
    }
}
