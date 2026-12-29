@props(['excursions' => null])
@php
$wa = 'https://wa.me/' . config('atlas.whatsapp');
@endphp

<footer class="mt-16 bg-ink text-sand">
    <div class="mx-auto grid max-w-6xl gap-10 px-4 py-12 sm:grid-cols-2 lg:grid-cols-4">

        {{-- Brand --}}
        <div>
            <a href="{{ route('home') }}" class="font-display text-3xl font-bold text-white">
                <img
                    src="{{ asset('images/logoadminlogin.svg') }}"
                    alt="{{ __('Nuvora Travel - Marrakech Day Trips & Airport Transfers') }}"
                    width="592"
                    height="157"
                    class="h-10 w-auto md:h-12">
            </a>
            <p class="mt-3 max-w-xs text-sm text-sand/70">
                {{ __('Private excursions from Marrakech to the Atlas Mountains, the Ourika Valley and the Agafay Desert.') }}
            </p>
        </div>

        {{-- Excursions (from the database) --}}
        <div>
            <h2 class="font-sans text-sm font-semibold uppercase tracking-wide text-saffron">{{ __('Excursions') }}</h2>
            <ul class="mt-4 space-y-2 text-sm text-sand/80">
                @foreach ($footerExcursions as $excursion)
                <li><a href="{{ route('excursions.show', $excursion) }}" class="hover:text-white">{{ $excursion->title() }}</a></li>
                @endforeach
            </ul>
        </div>

        {{-- Company --}}
        <div>
            <h2 class="font-sans text-sm font-semibold uppercase tracking-wide text-saffron">{{ __('Company') }}</h2>
            <ul class="mt-4 space-y-2 text-sm text-sand/80">
                <li><a href="{{ route('home') }}#why-us" class="hover:text-white">{{ __('Why us') }}</a></li>
                <li><a href="{{ $wa }}" target="_blank" rel="noopener" class="hover:text-white">{{ __('Contact') }}</a></li>
            </ul>
        </div>

        {{-- Contact --}}
        <div>
            <h2 class="font-sans text-sm font-semibold uppercase tracking-wide text-saffron">{{ __('Get in touch') }}</h2>
            <ul class="mt-4 space-y-2 text-sm text-sand/80">
                <li><a href="{{ $wa }}" target="_blank" rel="noopener" class="hover:text-white">WhatsApp: {{ config('atlas.phone_display') }}</a></li>
                <li><a href="mailto:{{ config('atlas.email') }}" class="hover:text-white">{{ config('atlas.email') }}</a></li>
                <li>{{ __('Marrakech, Morocco') }}</li>
            </ul>
        </div>
    </div>

    {{-- Bottom bar --}}
    <div class="border-t border-white/10">
        <div class="mx-auto flex max-w-6xl flex-col gap-2 px-4 py-5 text-xs text-sand/60 sm:flex-row sm:items-center sm:justify-between">
            <p>© {{ date('Y') }} Nuvora Travel. {{ __('All rights reserved.') }}</p>
            <ul class="flex gap-5">
                @if (Route::has('terms'))<li><a href="{{ route('terms') }}" class="hover:text-white">{{ __('Terms') }}</a></li>@endif
                @if (Route::has('privacy'))<li><a href="{{ route('privacy') }}" class="hover:text-white">{{ __('Privacy') }}</a></li>@endif
            </ul>
        </div>
    </div>
</footer>
