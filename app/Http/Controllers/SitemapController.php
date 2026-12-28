<?php

namespace App\Http\Controllers;

use App\Models\Excursion;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $origin = rtrim(config('app.url'), '/');
        $locales = ['en', 'fr'];
        $entries = [];

        foreach (['home', 'contact'] as $name) {
            foreach ($locales as $locale) {
                $entries[] = ['loc' => $origin.route($name, ['locale' => $locale], absolute: false)];
            }
        }

        $excursions = Excursion::where('is_active', true)->orderBy('slug')
            ->get(['slug', 'title', 'description', 'updated_at']);

        foreach ($excursions as $excursion) {
            foreach ($locales as $locale) {
                if ($excursion->hasTranslation($locale)) {
                    $path = route('excursions.show', ['locale' => $locale, 'excursion' => $excursion->slug], absolute: false);
                    $entries[] = ['loc' => $origin.$path, 'lastmod' => $excursion->updated_at?->toDateString()];
                }
            }
        }

        return response()->view('sitemap', compact('entries'), 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
