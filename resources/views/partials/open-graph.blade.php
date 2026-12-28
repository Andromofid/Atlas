@php
    $locales = ['en' => 'en_GB', 'fr' => 'fr_FR'];
    $coverUrl = \App\Support\SocialImage::url($trip?->cover_image);
@endphp
<meta property="og:title" content="@yield('title')">
<meta property="og:description" content="@yield('description')">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ $localizedUrls[app()->getLocale()] }}">
<meta property="og:site_name" content="{{ config('atlas.name') }}">
<meta property="og:image" content="{{ $coverUrl ?? $origin.'/images/social/hero.jpg' }}">
<meta property="og:image:alt" content="{{ $coverUrl ? $trip->title() : __('A van on a winding road facing snow-covered mountains') }}">
<meta property="og:image:width" content="{{ \App\Support\SocialImage::WIDTH }}">
<meta property="og:image:height" content="{{ \App\Support\SocialImage::HEIGHT }}">
<meta property="og:image:type" content="image/jpeg">
<meta property="og:locale" content="{{ $locales[app()->getLocale()] }}">
@if ($complete)
    @foreach ($locales as $code => $ogLocale)
        @if ($code !== app()->getLocale())
            <meta property="og:locale:alternate" content="{{ $ogLocale }}">
        @endif
    @endforeach
@endif
