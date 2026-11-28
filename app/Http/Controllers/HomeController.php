<?php

namespace App\Http\Controllers;

use App\Models\Excursion;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'excursions' => Excursion::where('is_active', true)->get(),
        ]);
    }

}
