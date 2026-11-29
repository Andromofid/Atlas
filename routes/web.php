<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ExcursionController;

Route::redirect('/', '/en');

Route::prefix('{locale}')->where(['locale' => 'en|fr'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/excursions/{excursion:slug}', [ExcursionController::class, 'show'])->name('excursions.show');
});
