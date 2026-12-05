@extends('layouts.admin')

@section('title', $booking->reference)

@section('content')
@php
$name = $booking->customer_name;
$title = $booking->excursion->title($booking->locale);
$date = $booking->service_date->format('d/m/Y');

$message = $booking->locale === 'fr'
? "Bonjour {$name}, ici Atlas au sujet de votre réservation {$booking->reference} : {$title} le {$date}."
: "Hello {$name}, this is Atlas about your booking {$booking->reference}: {$title} on {$date}.";

$wa = 'https://wa.me/' . preg_replace('/\D+/', '', $booking->customer_phone) . '?text=' . rawurlencode($message);

// [label, status to set, style, confirm text]
$primary = 'bg-terracotta text-white hover:bg-terracotta-dark';
$outline = 'border border-sand-dark bg-white hover:bg-sand-dark';
$danger = 'border border-terracotta/40 bg-white text-terracotta-dark hover:bg-terracotta/10';

$actions = match ($booking->status) {
'pending' => [['Confirm booking', 'confirmed', $primary, null], ['Cancel', 'cancelled', $danger, 'Cancel this booking?']],
'confirmed' => [['Mark as completed', 'completed', $primary, null], ['Back to pending', 'pending', $outline, null], ['Cancel', 'cancelled', $danger, 'Cancel this booking?']],
'completed' => [['Reopen as confirmed', 'confirmed', $outline, null]],
'cancelled' => [['Reopen as pending', 'pending', $outline, null]],
default => [],
};

$details = [
['Excursion', $booking->excursion->title('en')],
['Trip date', $date],
['Passengers', $booking->passengers],
['Pickup', $booking->pickup_location],
];
$customer = [
['Name', $booking->customer_name],
['WhatsApp', $booking->customer_phone],
['Email', $booking->customer_email],
['Language', strtoupper($booking->locale)],
];
@endphp

<a href="{{ route('admin.bookings.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-ink-soft hover:text-terracotta">
    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5M11 6l-6 6 6 6" />
    </svg>
    All bookings
</a>

<div class="mt-4 flex flex-wrap items-center justify-between gap-3">
    <div>
        <h1 class="font-display text-3xl font-bold sm:text-4xl">{{ $booking->reference }}</h1>
        <p class="mt-1 text-sm text-ink-soft">Received {{ $booking->created_at->format('d/m/Y H:i') }} · {{ $booking->created_at->diffForHumans() }}</p>
    </div>
    <x-admin.status-badge :status="$booking->status" class="!px-4 !py-1.5 !text-xs" />
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-3">

    {{-- ========== Left column ========== --}}
    <div class="space-y-6 lg:col-span-2">

        {{-- Trip --}}
        <section class="rounded-2xl border border-sand-dark bg-white p-5 shadow-sm sm:p-6">
            <h2 class="text-xs font-semibold uppercase tracking-widest text-terracotta">Trip</h2>
            <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                @foreach ($details as [$label, $value])
                <div>
                    <dt class="text-xs text-ink-soft">{{ $label }}</dt>
                    <dd class="mt-0.5 break-words text-lg font-semibold">{{ $value }}</dd>
                </div>
                @endforeach
            </dl>

            <div class="mt-5 flex items-center justify-between rounded-xl bg-sand p-4">
                <span class="text-sm text-ink-soft">Total, paid to the driver</span>
                <span class="font-display text-2xl font-bold text-terracotta-dark">{{ number_format($booking->total_mad) }} MAD</span>
            </div>

            @if (filled($booking->notes))
            <h3 class="mt-5 text-xs font-semibold uppercase tracking-widest text-terracotta">Customer notes</h3>
            <p class="mt-2 rounded-xl border-l-4 border-saffron bg-sand p-4">{!! nl2br(e($booking->notes)) !!}</p>
            @endif
        </section>

        {{-- Customer --}}
        <section class="rounded-2xl border border-sand-dark bg-white p-5 shadow-sm sm:p-6">
            <h2 class="text-xs font-semibold uppercase tracking-widest text-terracotta">Customer</h2>
            <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                @foreach ($customer as [$label, $value])
                <div>
                    <dt class="text-xs text-ink-soft">{{ $label }}</dt>
                    <dd class="mt-0.5 break-words text-lg font-semibold">{{ $value }}</dd>
                </div>
                @endforeach
            </dl>

            <div class="mt-5 flex flex-col gap-2 sm:flex-row">
                <a href="{{ $wa }}" target="_blank" rel="noopener"
                    class="rounded-xl bg-terracotta px-5 py-3 text-center font-semibold text-white transition hover:bg-terracotta-dark">
                    Message on WhatsApp
                </a>
                <a href="mailto:{{ $booking->customer_email }}?subject={{ rawurlencode('Your Atlas booking ' . $booking->reference) }}"
                    class="rounded-xl border border-sand-dark bg-white px-5 py-3 text-center font-semibold transition hover:bg-sand-dark">
                    Send email
                </a>
            </div>
        </section>
    </div>

    {{-- ========== Right column ========== --}}
    <div class="space-y-6">

        {{-- Status --}}
        <section class="rounded-2xl border border-sand-dark bg-white p-5 shadow-sm sm:p-6">
            <h2 class="text-xs font-semibold uppercase tracking-widest text-terracotta">Status</h2>
            <p class="mt-2 text-sm text-ink-soft">Currently <strong class="text-ink">{{ $booking->status }}</strong>.</p>

            <div class="mt-4 space-y-2">
                @foreach ($actions as [$label, $to, $style, $confirm])
                <form method="POST" action="{{ route('admin.bookings.update', $booking) }}"
                    @if ($confirm) onsubmit="return confirm('{{ $confirm }}')" @endif>
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ $to }}">
                    <button type="submit" class="{{ $style }} w-full rounded-xl px-4 py-3 text-sm font-semibold transition">{{ $label }}</button>
                </form>
                @endforeach
            </div>
        </section>

        {{-- Private notes --}}
        <section class="rounded-2xl border border-sand-dark bg-white p-5 shadow-sm sm:p-6">
            <h2 class="text-xs font-semibold uppercase tracking-widest text-terracotta">Private notes</h2>
            <p class="mt-1 text-xs text-ink-soft">Only you can see these. Driver name, phone, anything useful.</p>

            <form method="POST" action="{{ route('admin.bookings.update', $booking) }}" class="mt-3">
                @csrf
                @method('PATCH')
                <textarea name="admin_notes" rows="5" maxlength="2000" aria-label="Private notes"
                    class="w-full rounded-xl border border-sand-dark bg-white px-3 py-2.5 text-sm focus:border-terracotta focus:ring-4 focus:ring-terracotta/15 focus:outline-none">{{ old('admin_notes', $booking->admin_notes) }}</textarea>
                @error('admin_notes')<p class="mt-1 text-xs text-terracotta-dark">{{ $message }}</p>@enderror

                <button type="submit" class="mt-3 w-full rounded-xl bg-ink px-4 py-3 text-sm font-semibold text-white transition hover:bg-ink/90">Save notes</button>
            </form>
        </section>
    </div>
</div>
@endsection