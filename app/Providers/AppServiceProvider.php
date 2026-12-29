<?php

namespace App\Providers;

use App\Models\Excursion;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('components.footer', function ($view) {
            $excursions = $view->getData()['excursions'] ?? Excursion::where('is_active', true)->get(['id', 'slug', 'title']);
            $view->with('footerExcursions', $excursions);
        });
    }
}
