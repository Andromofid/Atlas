<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Atlas') | Marrakech Excursions</title>
    <meta name="description" content="@yield('description', 'Private day trips from Marrakech: Ourika Valley, Imlil and the Agafay Desert.')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex flex-col">
    <x-header />

    <main class="flex-1">@yield('content')</main>

    <x-footer />

    {{-- Alpine.js for interactivity --}}

    {{-- floating WhatsApp button: replace the number --}}
    <a href="https://wa.me/212600000000" target="_blank" rel="noopener"
        class="fixed bottom-4 right-4 z-50 rounded-full bg-terracotta px-5 py-3 font-semibold text-white shadow-lg hover:bg-terracotta-dark">
        WhatsApp
    </a>
</body>

</html>