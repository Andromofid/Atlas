@php
// Same page in the other language (keeps the path and query string)
$path = preg_replace('#^(en|fr)(/|$)#', '', request()->path());
$query = request()->getQueryString();
$switch = fn (string $code) => url('/' . $code . ($path ? '/' . $path : '')) . ($query ? '?' . $query : '');
@endphp

<header x-data="{ open: false }"
    class="sticky top-0 z-40 border-b border-sand-dark bg-sand/90 backdrop-blur">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">

        <a href="{{ route('home') }}" class="inline-block">
            <img
                src="{{ asset('images/logo.svg') }}"
                alt="{{ __('Nuvora Travel - Marrakech Day Trips & Airport Transfers') }}"
                width="592"
                height="157"
                class="h-10 w-auto md:h-12">
        </a>

        {{-- Desktop nav --}}
        <nav class="hidden items-center gap-8 text-sm font-medium md:flex" aria-label="{{ __('Main') }}">
            <a href="{{ route('home') }}#excursions" class="hover:text-terracotta">{{ __('Excursions') }}</a>
            <a href="{{ route('home') }}#why-us" class="hover:text-terracotta">{{ __('Why us') }}</a>
            <a href="{{ route('contact') }}" class="hover:text-terracotta">{{ __('Contact') }}</a>
        </nav>

        <div class="flex items-center gap-4">
            {{-- Language switch --}}
            <div class="flex items-center gap-2 text-sm text-ink-soft">
                @foreach (['en' => 'EN', 'fr' => 'FR'] as $code => $label)
                <a href="{{ $switch($code) }}" hreflang="{{ $code }}"
                    class="{{ app()->getLocale() === $code ? 'font-bold text-terracotta' : 'hover:text-ink' }}">{{ $label }}</a>
                @if (! $loop->last)<span class="text-sand-dark">|</span>@endif
                @endforeach
            </div>

            <a href="{{ route('home') }}#book"
                class="hidden rounded-lg bg-terracotta px-4 py-2 text-sm font-semibold text-white transition hover:bg-terracotta-dark sm:inline-block">
                {{ __('Book now') }}
            </a>

            {{-- Mobile menu button --}}
            <button type="button" @click="open = !open" :aria-expanded="open"
                class="rounded-lg p-2 text-ink md:hidden"
                aria-label="{{ __('Menu') }}" aria-controls="mobile-menu">
                <svg x-show="!open" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
                <svg x-show="open" x-cloak class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div id="mobile-menu" x-show="open" x-cloak x-transition @click.outside="open = false"
        class="border-t border-sand-dark bg-sand md:hidden">
        <nav class="mx-auto flex max-w-6xl flex-col gap-1 px-4 py-3 text-base font-medium">
            <a href="{{ route('home') }}#excursions" @click="open = false" class="rounded-lg px-2 py-2.5 hover:bg-sand-dark">{{ __('Excursions') }}</a>
            <a href="{{ route('home') }}#why-us" @click="open = false" class="rounded-lg px-2 py-2.5 hover:bg-sand-dark">{{ __('Why us') }}</a>
            <a href="{{ route('contact') }}" @click="open = false" class="rounded-lg px-2 py-2.5 hover:bg-sand-dark">{{ __('Contact') }}</a>
            <a href="{{ route('home') }}#book" @click="open = false"
                class="mt-2 rounded-lg bg-terracotta px-4 py-3 text-center font-semibold text-white">{{ __('Book now') }}</a>
        </nav>
    </div>
</header>