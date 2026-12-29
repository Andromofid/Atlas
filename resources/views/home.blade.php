@extends('layouts.app')

@section('title', __('Private Day Trips from Marrakech'))
@section('description', __('Discover Ourika Valley, the Atlas Mountains and Agafay Desert with a private driver. Enjoy hotel pickup and pay on the day.'))

@section('content')

<x-hero :excursions="$excursions" />

{{-- ========== Excursions ========== --}}
<section id="excursions" class="mx-auto max-w-6xl scroll-mt-20 px-4 py-16 sm:py-20">
    <div class="mx-auto max-w-2xl text-center">
        <h2 class="text-3xl font-bold sm:text-4xl">{{ __('Our Excursions from Marrakech') }}</h2>
        <p class="mt-3 text-ink-soft">{{ __('Private day trips from Marrakech to Morocco\'s most beautiful landscapes.') }}</p>
    </div>

    <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($excursions as $excursion)
        <a href="{{ route('excursions.show', $excursion) }}"
            class="group flex flex-col overflow-hidden rounded-2xl border border-sand-dark bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

            {{-- Image --}}
            <div class="aspect-[4/3] overflow-hidden bg-sand-dark">
                @if ($excursion->cover_image)
                <x-cover-image :excursion="$excursion" loading="lazy"
                    sizes="(min-width: 1152px) 357px, (min-width: 1024px) calc((100vw - 80px) / 3), (min-width: 640px) calc((100vw - 56px) / 2), calc(100vw - 32px)"
                    class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
                @else
                <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-sand-dark to-saffron/30 text-terracotta/40">
                    <svg class="h-16 w-16" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 20l6-11 4 7 3-4 5 8H3z" />
                    </svg>
                </div>
                @endif
            </div>

            {{-- Body --}}
            <div class="flex flex-1 flex-col p-5">
                <h3 class="text-xl font-bold transition group-hover:text-terracotta">{{ $excursion->title() }}</h3>

                <p class="mt-2 flex items-center gap-1.5 text-sm text-ink-soft">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" d="M12 7v5l3 2" />
                    </svg>
                    {{ $excursion->duration_hours }} {{ __('hours') }}
                </p>

                <div class="mt-auto flex items-center justify-between pt-4">
                    <p class="font-semibold text-terracotta-dark">
                        @if ($excursion->price_mad > 0)
                        {{ __('From') }} {{ number_format($excursion->price_mad) }} MAD
                        <span class="font-normal text-ink-soft">
                            {{ $excursion->pricing_model === 'per_person' ? __('/ person') : __('/ group') }}
                        </span>
                        @else
                        {{ __('Price on request') }}
                        @endif
                    </p>
                    <svg class="h-5 w-5 text-terracotta transition group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </div>
            </div>
        </a>
        @endforeach
    </div>
</section>

{{-- ========== Why us ========== --}}
<section id="why-us" class="scroll-mt-20 bg-sand-dark/50">
    <div class="mx-auto max-w-6xl px-4 py-16 sm:py-20">
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-3xl font-bold sm:text-4xl">{{ __('Why Book with Nuvora Travel?') }}</h2>
            <p class="mt-3 text-ink-soft">{{ __('A simple, private and reliable way to explore the region around Marrakech.') }}</p>
        </div>

        <div class="mt-10 grid gap-8 sm:grid-cols-3 sm:gap-0 sm:divide-x sm:divide-sand-dark">
            @php
            $reasons = [
            ['title' => __('Private & flexible'), 'text' => __('Your group only, at your pace.'),
            'icon' => 'M17 20h2a1 1 0 001-1v-5l-2-5a2 2 0 00-1.9-1.4H7.9A2 2 0 006 8.9L4 14v5a1 1 0 001 1h2m10 0a2 2 0 11-4 0m4 0H7m0 0a2 2 0 11-4 0'],
            ['title' => __('Clear prices'), 'text' => __('No hidden fees. Pay the driver on the day.'),
            'icon' => 'M7 7h.01M3 12V5a2 2 0 012-2h7l9 9-9 9-9-9z'],
            ['title' => __('Local drivers'), 'text' => __('Experienced, English and French speaking.'),
            'icon' => 'M3 20l6-11 4 7 3-4 5 8H3z'],
            ];
            @endphp

            @foreach ($reasons as $reason)
            <div class="px-4 text-center sm:px-8">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-white text-terracotta shadow-sm">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $reason['icon'] }}" />
                    </svg>
                </div>
                <h3 class="mt-4 text-xl font-bold">{{ $reason['title'] }}</h3>
                <p class="mt-2 text-ink-soft">{{ $reason['text'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ========== How it works ========== --}}
<section id="how-it-works" class="mx-auto max-w-6xl scroll-mt-20 px-4 py-16 sm:py-20">
    <div class="mx-auto max-w-2xl text-center">
        <h2 class="text-3xl font-bold sm:text-4xl">{{ __('How It Works') }}</h2>
        <p class="mt-3 text-ink-soft">{{ __('Three simple steps, no payment needed to request.') }}</p>
    </div>

    <ol class="mt-10 grid gap-8 sm:grid-cols-3">
        @foreach ([
        [__('Choose your trip'), __('Pick an excursion, a date and the number of travelers.')],
        [__('Send your request'), __('Fill in your details. It takes about a minute and it is free.')],
        [__('We confirm and pick you up'), __('We confirm on WhatsApp, and your driver meets you at your hotel or riad.')],
        ] as $i => [$title, $text])
        <li class="relative rounded-2xl border border-sand-dark bg-white p-6 text-center shadow-sm">
            <span class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-terracotta font-display text-lg font-bold text-white">{{ $i + 1 }}</span>
            <h3 class="mt-4 text-lg font-bold">{{ $title }}</h3>
            <p class="mt-2 text-sm text-ink-soft">{{ $text }}</p>
        </li>
        @endforeach
    </ol>
</section>

{{-- ========== Final call to action ========== --}}
<section class="bg-terracotta">
    <div class="mx-auto max-w-4xl px-4 py-14 text-center text-white sm:py-16">
        <h2 class="text-3xl font-bold sm:text-4xl">{{ __('Ready to Explore Beyond Marrakech?') }}</h2>
        <p class="mx-auto mt-3 max-w-xl text-white/90">{{ __('Book your private day trip with Nuvora Travel today.') }}</p>
        <a href="#hero"
            class="mt-7 inline-flex items-center gap-2 rounded-lg bg-white px-6 py-3 font-semibold text-terracotta-dark transition hover:bg-sand">
            {{ __('Book your excursion') }}
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
            </svg>
        </a>
    </div>
</section>

@endsection
