<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\ExcursionController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\TempExcursionController;
use App\Http\Controllers\ContactController;

Route::redirect('/', '/en');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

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
});

//  admin routes
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ExcursionController as AdminExcursionController;

Route::prefix('admin')->name('admin.')->group(function () {

    Route::middleware('guest')->group(function () {
        Route::get('login', [AdminAuthController::class, 'create'])->name('login');
        Route::post('login', [AdminAuthController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('logout', [AdminAuthController::class, 'destroy'])->name('logout');
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('bookings', AdminBookingController::class)->only(['index', 'show', 'update']);

        Route::resource('excursions', AdminExcursionController::class)->except('show');
        Route::patch('excursions/{excursion}/toggle', [AdminExcursionController::class, 'toggle'])->name('excursions.toggle');
        // Next steps: bookings and excursions resources go here
    });
});
