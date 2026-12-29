<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>@yield('title', 'Atlas') | Nuvora Travel</title>
    <meta name="description" content="@yield('description', 'Private day trips from Marrakech: Ourika Valley, Imlil and the Agafay Desert.')">
    @if (request()->routeIs('home', 'contact', 'excursions.show'))
        @php
            $route = request()->route();
            $trip = $route->parameter('excursion');
            $parameters = $trip ? ['excursion' => $trip->slug] : [];
            $origin = rtrim(config('app.url'), '/');
            $localizedUrls = [];
            $complete = true;

            foreach (['en', 'fr'] as $locale) {
                $path = route($route->getName(), ['locale' => $locale] + $parameters, absolute: false);
                $localizedUrls[$locale] = $origin . $path;
                if ($trip && ! $trip->hasTranslation($locale)) {
                    $complete = false;
                }
            }
        @endphp
        @php
            $indexable = ! $trip || $trip->hasTranslation(app()->getLocale());
            $coverUrl = \App\Support\SocialImage::url($trip?->cover_image);
        @endphp
        <meta name="robots" content="{{ $indexable ? 'index, follow, max-image-preview:large' : 'noindex, follow' }}">
        @include('partials.open-graph')
        @if ($indexable)
            @include('partials.structured-data')
        @endif
        <link rel="canonical" href="{{ $localizedUrls[app()->getLocale()] }}">
        @if ($complete)
            @foreach ($localizedUrls as $language => $url)
                <link rel="alternate" hreflang="{{ $language }}" href="{{ $url }}">
            @endforeach
            <link rel="alternate" hreflang="x-default" href="{{ $localizedUrls['en'] }}">
        @endif
    @elseif (request()->routeIs('bookings.confirmation'))
        <meta name="robots" content="noindex, nofollow">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex flex-col">
    <x-header />

    <main class="flex-1">@yield('content')</main>

    <x-footer :excursions="$excursions ?? null" />

    {{-- Alpine.js for interactivity --}}

    {{-- floating WhatsApp button: replace the number --}}
    <div x-data="{ show: true }"
        x-init="
        const hero = document.getElementById('hero');
        if (hero) {
            show = false;
            new IntersectionObserver(([entry]) => show = !entry.isIntersecting).observe(hero);
        }
     ">
        <a x-show="show" x-cloak
            x-transition.opacity.duration.300ms
            href="https://wa.me/{{ config('atlas.whatsapp') }}" target="_blank" rel="noopener"
            id="sticky_whatsapp"
            aria-label="WhatsApp"
            class="fixed bottom-4 right-4 z-50 rounded-full bg-terracotta px-5 py-3 font-semibold text-white shadow-lg hover:bg-terracotta-dark">
            WhatsApp
        </a>
    </div>

</body>

</html>
