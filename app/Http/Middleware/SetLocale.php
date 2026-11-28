<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $locale = $request->route('locale');

        if ($locale) {
            abort_unless(in_array($locale, ['en', 'fr']), 404);
            app()->setLocale($locale);
            URL::defaults(['locale' => $locale]);   // route('home') works without passing locale
            $request->route()->forgetParameter('locale'); // keeps controller arguments clean
        }

        return $next($request);
    }
}
