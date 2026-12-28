@extends('layouts.app')

@section('title', __('Contact'))
@section('description', __('Questions about an excursion from Marrakech? Send us a message or write on WhatsApp.'))

@section('content')
@php
$input = 'w-full rounded-lg border bg-white px-3 py-2.5 text-sm focus:border-terracotta focus:ring-2 focus:ring-terracotta/30 focus:outline-none';
$label = 'mb-1 block text-xs font-semibold text-ink-soft';
$wa = 'https://wa.me/' . config('atlas.whatsapp');
@endphp

<div class="mx-auto max-w-6xl px-4 py-10 sm:py-16">
    <div class="mx-auto max-w-2xl text-center">
        <h1 class="text-3xl font-bold sm:text-4xl">{{ __('Contact Nuvora Travel') }}</h1>
        <p class="mt-3 text-ink-soft">{{ __('Questions about an excursion? Send us a message and we will reply as soon as possible.') }}</p>
    </div>

    <div class="mt-10 grid gap-8 lg:grid-cols-3">

        {{-- Info --}}
        <aside class="space-y-4 lg:col-span-1">
            <a href="{{ $wa }}" target="_blank" rel="noopener"
                class="block rounded-2xl border border-sand-dark bg-white p-5 shadow-sm transition hover:shadow-md">
                <p class="text-xs font-semibold uppercase tracking-wide text-terracotta">WhatsApp</p>
                <p class="mt-1 text-lg font-bold">{{ config('atlas.phone_display') }}</p>
                <p class="mt-1 text-sm text-ink-soft">{{ __('The fastest way to reach us.') }}</p>
            </a>

            <div class="rounded-2xl border border-sand-dark bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-terracotta">{{ __('Email') }}</p>
                <a href="mailto:{{ config('atlas.email') }}" class="mt-1 block break-all text-lg font-bold hover:text-terracotta">{{ config('atlas.email') }}</a>
            </div>

            <div class="rounded-2xl border border-sand-dark bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wide text-terracotta">{{ __('Location') }}</p>
                <p class="mt-1 text-lg font-bold">{{ __('Marrakech, Morocco') }}</p>
            </div>
        </aside>

        {{-- Form --}}
        <div class="lg:col-span-2">
            <div class="rounded-2xl border border-sand-dark bg-white p-5 shadow-sm sm:p-6">

                @if (session('contact_sent'))
                <div class="mb-5 rounded-lg bg-saffron/30 p-4 text-sm font-medium" role="status">
                    {{ __('Thank you! Your message has been sent. We will reply soon.') }}
                </div>
                @endif

                @if (session('contact_error'))
                <div class="mb-5 rounded-lg bg-terracotta/10 p-4 text-sm font-medium text-terracotta-dark" role="alert">
                    {{ __('Sorry, your message could not be sent. Please try again or write to us on WhatsApp.') }}
                </div>
                @endif

                <form method="POST" action="{{ route('contact.send') }}" class="space-y-4" novalidate>
                    @csrf

                    {{-- Honeypot --}}
                    <div class="hidden" aria-hidden="true">
                        <label>{{ __('Website') }} <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="name" class="{{ $label }}">{{ __('Full name') }}</label>
                            <input id="name" name="name" type="text" required maxlength="100" autocomplete="name"
                                value="{{ old('name') }}"
                                class="{{ $input }} {{ $errors->has('name') ? 'border-terracotta' : 'border-sand-dark' }}">
                            @error('name')<p class="mt-1 text-xs text-terracotta-dark">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="email" class="{{ $label }}">{{ __('Email') }}</label>
                            <input id="email" name="email" type="email" required maxlength="150" autocomplete="email"
                                value="{{ old('email') }}"
                                class="{{ $input }} {{ $errors->has('email') ? 'border-terracotta' : 'border-sand-dark' }}">
                            @error('email')<p class="mt-1 text-xs text-terracotta-dark">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label for="phone" class="{{ $label }}">{{ __('WhatsApp number (optional)') }}</label>
                        <input id="phone" name="phone" type="tel" maxlength="30" autocomplete="tel" placeholder="+44 7700 900000"
                            value="{{ old('phone') }}"
                            class="{{ $input }} {{ $errors->has('phone') ? 'border-terracotta' : 'border-sand-dark' }}">
                        @error('phone')<p class="mt-1 text-xs text-terracotta-dark">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="message" class="{{ $label }}">{{ __('Your message') }}</label>
                        <textarea id="message" name="message" rows="6" required maxlength="3000"
                            class="{{ $input }} {{ $errors->has('message') ? 'border-terracotta' : 'border-sand-dark' }}">{{ old('message') }}</textarea>
                        @error('message')<p class="mt-1 text-xs text-terracotta-dark">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit"
                        class="w-full rounded-lg bg-terracotta px-4 py-3 font-semibold text-white transition hover:bg-terracotta-dark sm:w-auto sm:px-8">
                        {{ __('Send message') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 