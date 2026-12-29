@extends('layouts.app')

@section('title', $excursion->seoTitle())
@section('description', $excursion->seoDescription())

@section('content')
<div class="mx-auto max-w-6xl px-4 py-8 sm:py-12">

    {{-- Back link --}}
    <a href="{{ route('home') }}#excursions" class="inline-flex items-center gap-1 text-sm font-medium text-ink-soft hover:text-terracotta">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5M11 6l-6 6 6 6" />
        </svg>
        {{ __('All excursions') }}
    </a>

    <div class="mt-6 grid gap-8 lg:grid-cols-3 lg:gap-10">

        {{-- ========== Left: content ========== --}}
        <div class="lg:col-span-2">
            <h1 class="text-3xl font-bold sm:text-4xl">{{ $excursion->title() }}</h1>

            <ul class="mt-4 flex flex-wrap gap-2 text-sm font-medium">
                <li class="flex items-center gap-1.5 rounded-full bg-sand-dark px-3 py-1.5">
                    <svg class="h-4 w-4 text-terracotta" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" d="M12 7v5l3 2" />
                    </svg>
                    {{ $excursion->duration_hours }} {{ __('hours') }}
                </li>
                <li class="rounded-full bg-sand-dark px-3 py-1.5">✓ {{ __('Private groups') }}</li>
                <li class="rounded-full bg-sand-dark px-3 py-1.5">✓ {{ __('Hotel pickup') }}</li>
                <li class="rounded-full bg-sand-dark px-3 py-1.5">✓ {{ __('Pay on the day') }}</li>
            </ul>

            {{-- Cover --}}
            <div class="mt-6 aspect-[16/10] overflow-hidden rounded-2xl bg-sand-dark">
                @if ($excursion->cover_image)
                <x-cover-image :excursion="$excursion"
                    sizes="(min-width: 1152px) 733px, (min-width: 1024px) calc((100vw - 52px) * 2 / 3), calc(100vw - 32px)"
                    class="h-full w-full object-cover" />
                @else
                <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-sand-dark to-saffron/30 text-terracotta/40">
                    <svg class="h-20 w-20" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 20l6-11 4 7 3-4 5 8H3z" />
                    </svg>
                </div>
                @endif
            </div>

            {{-- Mobile: jump to the form --}}
            <a href="#booking" class="mt-5 block rounded-lg bg-terracotta px-4 py-3 text-center font-semibold text-white hover:bg-terracotta-dark lg:hidden">
                {{ __('Book this excursion') }}
            </a>

            {{-- Description --}}
            <section class="mt-8">
                <h2 class="text-2xl font-bold">{{ __('About This Trip') }}</h2>
                <div class="mt-3 space-y-3 leading-relaxed text-ink-soft">
                    {!! nl2br(e($excursion->description())) !!}
                </div>
            </section>

            {{-- How it works --}}
            <section class="mt-8 rounded-2xl border border-sand-dark bg-white p-5 sm:p-6">
                <h2 class="text-xl font-bold">{{ __('How It Works') }}</h2>
                <ol class="mt-4 space-y-4">
                    @foreach ([
                    [__('Send your request'), __('Fill in the form. It is free and takes about a minute.')],
                    [__('We confirm on WhatsApp'), __('We check availability and confirm the details with you.')],
                    [__('Your driver picks you up'), __('Meet your driver at your hotel or riad and pay on the day.')],
                    ] as $i => [$title, $text])
                    <li class="flex gap-3">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-terracotta font-display font-bold text-white">{{ $i + 1 }}</span>
                        <div>
                            <h3 class="font-semibold">{{ $title }}</h3>
                            <p class="text-sm text-ink-soft">{{ $text }}</p>
                        </div>
                    </li>
                    @endforeach
                </ol>
            </section>
        </div>

        {{-- ========== Right: booking card ========== --}}
        <aside id="booking" class="scroll-mt-24 lg:col-span-1">
            <div class="rounded-2xl border border-sand-dark bg-white p-5 shadow-lg lg:sticky lg:top-24"
                x-data="{
                     model: @js($excursion->pricing_model),
                     price: {{ (int) $excursion->price_mad }},
                     passengers: {{ (int) old('passengers', $prefill['passengers']) }},
                     get total() { return this.model === 'per_person' ? this.price * this.passengers : this.price; },
                     fmt(n) { return new Intl.NumberFormat(document.documentElement.lang).format(n); }
                 }">

                {{-- Price --}}
                <div class="border-b border-sand-dark pb-4">
                    @if ($excursion->price_mad > 0)
                    <p class="text-sm text-ink-soft">{{ __('From') }}</p>
                    <p class="text-3xl font-bold text-terracotta-dark">
                        {{ number_format($excursion->price_mad) }} MAD
                        <span class="text-base font-normal text-ink-soft">
                            {{ $excursion->pricing_model === 'per_person' ? __('/ person') : __('/ group') }}
                        </span>
                    </p>
                    @else
                    <p class="text-xl font-bold text-terracotta-dark">{{ __('Price on request') }}</p>
                    @endif
                </div>

                {{-- Errors summary --}}
                @if ($errors->any())
                <div class="mt-4 rounded-lg bg-terracotta/10 p-3 text-sm font-medium text-terracotta-dark" role="alert">
                    {{ __('Please check the highlighted fields.') }}
                </div>
                @endif

                <form method="POST" action="{{ route('bookings.store', $excursion) }}" class="mt-4 space-y-3" novalidate>
                    @csrf

                    {{-- Honeypot --}}
                    <div class="hidden" aria-hidden="true">
                        <label>{{ __('Website') }} <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                    </div>

                    {{-- Date + passengers --}}
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="service_date" class="mb-1 block text-xs font-semibold text-ink-soft">{{ __('Date') }}</label>
                            <input id="service_date" name="service_date" type="date" required
                                min="{{ now()->toDateString() }}"
                                value="{{ old('service_date', $prefill['date']) }}"
                                class="w-full rounded-lg border bg-white px-3 py-2.5 text-sm focus:border-terracotta focus:ring-2 focus:ring-terracotta/30 focus:outline-none {{ $errors->has('service_date') ? 'border-terracotta' : 'border-sand-dark' }}">
                            @error('service_date')<p class="mt-1 text-xs text-terracotta-dark">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <span class="mb-1 block text-xs font-semibold text-ink-soft">{{ __('Passengers') }}</span>
                            <div class="flex items-center justify-between rounded-lg border border-sand-dark bg-white">
                                <button type="button" @click="passengers = Math.max(1, passengers - 1)"
                                    class="px-3 py-2.5 text-lg leading-none text-terracotta" aria-label="{{ __('Fewer passengers') }}">−</button>
                                <span class="text-sm font-semibold" x-text="passengers"></span>
                                <button type="button" @click="passengers = Math.min(15, passengers + 1)"
                                    class="px-3 py-2.5 text-lg leading-none text-terracotta" aria-label="{{ __('More passengers') }}">+</button>
                            </div>
                            <input type="hidden" name="passengers" :value="passengers">
                            @error('passengers')<p class="mt-1 text-xs text-terracotta-dark">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    {{-- Pickup --}}
                    <div>
                        <label for="pickup_location" class="mb-1 block text-xs font-semibold text-ink-soft">{{ __('Hotel or riad name') }}</label>
                        <input id="pickup_location" name="pickup_location" type="text" required maxlength="150"
                            value="{{ old('pickup_location') }}" autocomplete="off"
                            class="w-full rounded-lg border bg-white px-3 py-2.5 text-sm focus:border-terracotta focus:ring-2 focus:ring-terracotta/30 focus:outline-none {{ $errors->has('pickup_location') ? 'border-terracotta' : 'border-sand-dark' }}">
                        @error('pickup_location')<p class="mt-1 text-xs text-terracotta-dark">{{ $message }}</p>@enderror
                    </div>

                    {{-- Name --}}
                    <div>
                        <label for="customer_name" class="mb-1 block text-xs font-semibold text-ink-soft">{{ __('Full name') }}</label>
                        <input id="customer_name" name="customer_name" type="text" required maxlength="100"
                            value="{{ old('customer_name') }}" autocomplete="name"
                            class="w-full rounded-lg border bg-white px-3 py-2.5 text-sm focus:border-terracotta focus:ring-2 focus:ring-terracotta/30 focus:outline-none {{ $errors->has('customer_name') ? 'border-terracotta' : 'border-sand-dark' }}">
                        @error('customer_name')<p class="mt-1 text-xs text-terracotta-dark">{{ $message }}</p>@enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="customer_email" class="mb-1 block text-xs font-semibold text-ink-soft">{{ __('Email') }}</label>
                        <input id="customer_email" name="customer_email" type="email" required maxlength="150"
                            value="{{ old('customer_email') }}" autocomplete="email"
                            class="w-full rounded-lg border bg-white px-3 py-2.5 text-sm focus:border-terracotta focus:ring-2 focus:ring-terracotta/30 focus:outline-none {{ $errors->has('customer_email') ? 'border-terracotta' : 'border-sand-dark' }}">
                        @error('customer_email')<p class="mt-1 text-xs text-terracotta-dark">{{ $message }}</p>@enderror
                    </div>

                    {{-- WhatsApp --}}
                    <div>
                        <label for="customer_phone" class="mb-1 block text-xs font-semibold text-ink-soft">{{ __('WhatsApp number') }}</label>
                        <input id="customer_phone" name="customer_phone" type="tel" required maxlength="30"
                            data-format-hint="{{ __('WhatsApp number (with country code)') }}"
                            inputmode="tel" autocomplete="tel" value="{{ old('customer_phone') }}"
                            class="w-full rounded-lg border bg-white px-3 py-2.5 text-sm focus:border-terracotta focus:ring-2 focus:ring-terracotta/30 focus:outline-none {{ $errors->has('customer_phone') ? 'border-terracotta' : 'border-sand-dark' }}">
                        @error('customer_phone')<p class="mt-1 text-xs text-terracotta-dark">{{ $message }}</p>@enderror
                    </div>

                    {{-- Notes --}}
                    <div>
                        <label for="notes" class="mb-1 block text-xs font-semibold text-ink-soft">{{ __('Notes (optional)') }}</label>
                        <textarea id="notes" name="notes" rows="2" maxlength="1000"
                            class="w-full rounded-lg border border-sand-dark bg-white px-3 py-2.5 text-sm focus:border-terracotta focus:ring-2 focus:ring-terracotta/30 focus:outline-none">{{ old('notes') }}</textarea>
                        @error('notes')<p class="mt-1 text-xs text-terracotta-dark">{{ $message }}</p>@enderror
                    </div>

                    {{-- Live total --}}
                    <div class="rounded-lg bg-sand p-3">
                        @if ($excursion->price_mad > 0)
                        <div class="flex items-baseline justify-between">
                            <span class="text-sm text-ink-soft">{{ __('Estimated total') }}</span>
                            <span class="text-xl font-bold text-terracotta-dark"><span x-text="fmt(total)"></span> MAD</span>
                        </div>
                        <p x-show="model === 'per_person'" class="mt-1 text-xs text-ink-soft">
                            <span x-text="fmt(price)"></span> MAD × <span x-text="passengers"></span> {{ __('passengers') }}
                        </p>
                        @else
                        <p class="text-sm text-ink-soft">{{ __('We will confirm the price with you on WhatsApp.') }}</p>
                        @endif
                    </div>
                    @include('partials.consent')
                    <button type="submit"
                        class="w-full rounded-lg bg-terracotta px-4 py-3 font-semibold text-white transition hover:bg-terracotta-dark">
                        {{ __('Request booking') }}
                    </button>

                    <p class="text-center text-xs text-ink-soft">{{ __('Free to request · Pay the driver on the day') }}</p>
                </form>
            </div>
        </aside>
    </div>
</div>
@endsection
