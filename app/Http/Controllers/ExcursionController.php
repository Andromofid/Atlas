<?php

namespace App\Http\Controllers;

use App\Models\Excursion;
use Illuminate\Http\Request;

class ExcursionController extends Controller
{

    public function show(Excursion $excursion)
    {
        abort_unless($excursion->is_active, 404);
        return view('excursions.show', compact('excursion'));
    }
}
