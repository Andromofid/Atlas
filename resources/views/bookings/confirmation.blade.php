@extends('layouts.app')

@section('title', __('Request received'))

@section('content')
<div class="mx-auto max-w-xl px-4 py-14 text-center sm:py-20">
    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-terracotta text-white">
        <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
        </svg>
    </div>

    <h1 class="mt-6 text-3xl font-bold sm:text-4xl">{{ __('Request received') }}</h1>
    <p class="mt-3 text-ink-soft">{{ __('Thank you! We will confirm your trip on WhatsApp shortly.') }}</p>

    <div class="mt-8 rounded-2xl border border-sand-dark bg-white p-6 text-left shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wide text-ink-soft">{{ __('Your reference') }}</p>
        <p class="font-display text-2xl font-bold text-terracotta-dark">{{ $booking->reference }}</p>

        <dl class="mt-5 space-y-3 text-sm">
            <div class="flex justify-between gap-4">
                <dt class="text-ink-soft">{{ __('Excursion') }}</dt>
                <dd class="text-right font-semibold">{{ $booking->excursion->title() }}</dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-ink-soft">{{ __('Date') }}</dt>
                <dd class="font-semibold">{{ $booking->service_date->format('d/m/Y') }}</dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-ink-soft">{{ __('Passengers') }}</dt>
                <dd class="font-semibold">{{ $booking->passengers }}</dd>
            </div>
            @if ($booking->total_mad > 0)
            <div class="flex justify-between gap-4 border-t border-sand-dark pt-3">
                <dt class="text-ink-soft">{{ __('Estimated total') }}</dt>
                <dd class="font-bold text-terracotta-dark">{{ number_format($booking->total_mad) }} MAD</dd>
            </div>
            @endif
        </dl>
    </div>

    <p class="mt-6 text-sm text-ink-soft">{{ __('Payment is made to the driver on the day. This request is not confirmed until we reply.') }}</p>

    <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:justify-center">
        <a href="https://wa.me/{{ config('atlas.whatsapp') }}?text={{ rawurlencode(__('Hello, my booking reference is :reference.', ['reference' => $booking->reference])) }}"
            target="_blank" rel="noopener"
            class="rounded-lg bg-terracotta px-6 py-3 font-semibold text-white hover:bg-terracotta-dark">{{ __('Message us on WhatsApp') }}</a>
        <a href="{{ route('home') }}" class="rounded-lg border border-sand-dark bg-white px-6 py-3 font-semibold hover:bg-sand-dark">{{ __('Back to home') }}</a>
    </div>
</div>
@endsection