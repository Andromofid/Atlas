<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ExcursionController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\TempExcursionController;
use App\Http\Controllers\ContactController;

Route::redirect('/', '/en');

Route::prefix('{locale}')->where(['locale' => 'en|fr'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/contact', [ContactController::class, 'show'])->name('contact');
    Route::post('/contact', [ContactController::class, 'send'])->middleware('throttle:5,1')->name('contact.send');
    Route::get('/excursions/{excursion:slug}', [ExcursionController::class, 'show'])->name('excursions.show');

    Route::get('/excursions/{excursion:slug}', [ExcursionController::class, 'show'])->name('excursions.show');
    Route::post('/excursions/{excursion:slug}/book', [BookingController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('bookings.store');
    Route::get('/booking/{booking:reference}', [BookingController::class, 'confirmation'])->name('bookings.confirmation');

    Route::prefix('/admin')->name('temp.')->group(function () {
        Route::get('/excursions/create', [TempExcursionController::class, 'create'])->name('excursions.create');
        Route::post('/excursions', [TempExcursionController::class, 'store'])->name('excursions.store');
    });
});
