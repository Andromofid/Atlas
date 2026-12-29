<?php

use App\Models\Excursion;
use App\Support\ResponsiveCover;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('excursions:prepare-covers', function () {
    foreach (Excursion::whereNotNull('cover_image')->lazyById() as $trip) {
        ResponsiveCover::generate($trip->cover_image);
    }
})->purpose('Prepare responsive WebP images for existing local PNG covers');

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
