@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
@php
$hour = now()->hour;
$greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening' );
    $firstName=explode(' ', trim(auth()->user()->name))[0];

    $wa = fn ($phone) => ' https://wa.me/' . preg_replace('/\D+/', '' , $phone);
    $initials=fn ($name)=> collect(preg_split('/\s+/', trim($name)))
    ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->join('');
    $dayLabel = fn ($d) => $d->isToday() ? 'Today' : ($d->isTomorrow() ? 'Tomorrow' : $d->format('D'));

    $cards = [
    ['Pending requests', $stats['pending'], 'M12 7v5l3 2M21 12a9 9 0 11-18 0 9 9 0 0118 0z', true],
    ['Upcoming trips', $stats['upcoming'], 'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z', false],
    ['New this week', $stats['week'], 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6', false],
    ['Active excursions', $stats['excursions'], 'M3 20l6-11 4 7 3-4 5 8H3z', false],
    ];

    $badges = [
    'pending' => 'bg-saffron/30 text-ink',
    'confirmed' => 'bg-terracotta/15 text-terracotta-dark',
    'completed' => 'bg-sand-dark text-ink-soft',
    'cancelled' => 'bg-ink/10 text-ink-soft',
    ];

    $bookingsUrl = Route::has('admin.bookings.index') ? route('admin.bookings.index') : null;
    $newExcursionUrl = Route::has('admin.excursions.create') ? route('admin.excursions.create') : null;
    @endphp

    {{-- ========== Header ========== --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold sm:text-4xl">{{ $greeting }}, {{ $firstName }}</h1>
            <p class="mt-1 text-ink-soft">
                @if ($stats['pending'] > 0)
                You have <strong class="text-terracotta-dark">{{ $stats['pending'] }}</strong>
                pending {{ \Illuminate\Support\Str::plural('request', $stats['pending']) }} to answer.
                @else
                You are all caught up. No pending requests.
                @endif
            </p>
        </div>

        <div class="flex w-full gap-2 sm:w-auto">
            @if ($bookingsUrl)
            <a href="{{ $bookingsUrl }}" class="flex-1 rounded-xl bg-terracotta px-4 py-2.5 text-center text-sm font-semibold text-white shadow-sm transition hover:bg-terracotta-dark sm:flex-none">All bookings</a>
            @endif
            @if ($newExcursionUrl)
            <a href="{{ $newExcursionUrl }}" class="flex-1 rounded-xl border border-sand-dark bg-white px-4 py-2.5 text-center text-sm font-semibold transition hover:bg-sand-dark sm:flex-none">+ Excursion</a>
            @endif
        </div>
    </div>

    {{-- ========== Stats ========== --}}
    <div class="mt-6 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        @foreach ($cards as [$label, $value, $icon, $highlight])
        @php $hot = $highlight && $value > 0; @endphp
        <div class="{{ $hot ? 'border-saffron bg-saffron/15' : 'border-sand-dark bg-white' }} rounded-2xl border p-4 shadow-sm sm:p-5">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold text-ink-soft sm:text-sm">{{ $label }}</p>
                <span class="{{ $hot ? 'bg-terracotta text-white' : 'bg-sand text-terracotta' }} flex h-9 w-9 items-center justify-center rounded-full">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 font-display text-4xl font-bold text-terracotta-dark">{{ $value }}</p>
        </div>
        @endforeach
    </div>

    {{-- ========== Needs attention + Next trips ========== --}}
    <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-3">

        {{-- Pending requests --}}
        <section class="lg:col-span-2">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold">Needs your answer</h2>
                @if ($bookingsUrl)
                <a href="{{ $bookingsUrl }}" class="text-sm font-medium text-terracotta-dark hover:underline">View all →</a>
                @endif
            </div>

            <div class="mt-3 divide-y divide-sand-dark overflow-hidden rounded-2xl border border-sand-dark bg-white shadow-sm">
                @forelse ($pendingList as $booking)
                <div class="p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="truncate font-semibold">{{ $booking->customer_name }}</p>
                            <p class="text-sm text-ink-soft">
                                {{ $booking->excursion->title('en') }} · {{ $booking->passengers }} pax
                            </p>
                        </div>
                        <div class="shrink-0 text-right">
                            <p class="text-sm font-bold">{{ $booking->service_date->format('d/m/Y') }}</p>
                            <p class="text-xs text-ink-soft">{{ $dayLabel($booking->service_date) }}</p>
                        </div>
                    </div>

                    <div class="mt-3 flex items-center justify-between gap-3">
                        <p class="text-sm text-ink-soft">
                            <span class="font-semibold text-terracotta-dark">{{ number_format($booking->total_mad) }} MAD</span>
                            · {{ $booking->reference }}
                        </p>

                        <div class="flex gap-2">
                            <a href="{{ $wa($booking->customer_phone) }}" target="_blank" rel="noopener"
                                class="rounded-lg bg-terracotta px-3 py-2 text-xs font-semibold text-white transition hover:bg-terracotta-dark">
                                WhatsApp
                            </a>
                            @if (Route::has('admin.bookings.show'))
                            <a href="{{ route('admin.bookings.show', $booking) }}"
                                class="rounded-lg border border-sand-dark px-3 py-2 text-xs font-semibold transition hover:bg-sand-dark">
                                Open
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="px-6 py-10 text-center">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-sand text-terracotta">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </span>
                    <p class="mt-3 font-semibold">Nothing waiting</p>
                    <p class="text-sm text-ink-soft">New requests will show up here.</p>
                </div>
                @endforelse
            </div>
        </section>

        {{-- Next trips --}}
        <section>
            <h2 class="text-xl font-bold">Next trips</h2>

            <div class="mt-3 divide-y divide-sand-dark overflow-hidden rounded-2xl border border-sand-dark bg-white shadow-sm">
                @forelse ($nextTrips as $trip)
                <div class="flex items-center gap-3 p-4">
                    <div class="flex h-14 w-14 shrink-0 flex-col items-center justify-center rounded-xl bg-ink text-white">
                        <span class="font-display text-xl font-bold leading-none">{{ $trip->service_date->format('d') }}</span>
                        <span class="mt-0.5 text-[10px] font-semibold uppercase tracking-wide text-saffron">{{ $trip->service_date->format('M') }}</span>
                    </div>
                    <div class="min-w-0">
                        <p class="line-clamp-2 font-semibold">{{ $trip->excursion->title('en') }}</p>
                        <p class="truncate text-sm text-ink-soft">{{ $trip->customer_name }} · {{ $trip->passengers }} pax</p>
                        <p class="text-xs font-semibold text-terracotta-dark">{{ $dayLabel($trip->service_date) }}</p>
                    </div>
                </div>
                @empty
                <p class="px-6 py-10 text-center text-sm text-ink-soft">No confirmed trips coming up.</p>
                @endforelse
            </div>
        </section>
    </div>

    {{-- ========== Latest bookings ========== --}}
    <section class="mt-8">
        <h2 class="text-xl font-bold">Latest bookings</h2>

        <div class="mt-3 divide-y divide-sand-dark overflow-hidden rounded-2xl border border-sand-dark bg-white shadow-sm">
            @forelse ($latest as $booking)
            @php $url = Route::has('admin.bookings.show') ? route('admin.bookings.show', $booking) : null; @endphp

            <{{ $url ? 'a href=' . $url : 'div' }} class="flex items-center gap-3 p-4 {{ $url ? 'transition hover:bg-sand/60' : '' }}">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-sand text-sm font-bold text-terracotta-dark">
                    {{ $initials($booking->customer_name) }}
                </span>

                <div class="min-w-0 flex-1">
                    <p class="truncate font-semibold">
                        {{ $booking->customer_name }}
                        <span class="hidden font-normal text-ink-soft sm:inline">· {{ $booking->reference }}</span>
                    </p>
                    <p class="truncate text-sm text-ink-soft">
                        {{ $booking->excursion->title('en') }} · {{ $booking->service_date->format('d/m/Y') }} · {{ $booking->passengers }} pax
                    </p>
                </div>

                <div class="shrink-0 text-right">
                    <span class="{{ $badges[$booking->status] ?? '' }} inline-block rounded-full px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide">
                        {{ $booking->status }}
                    </span>
                    <p class="mt-1 hidden text-xs text-ink-soft sm:block">{{ $booking->created_at->diffForHumans() }}</p>
                </div>
            </{{ $url ? 'a' : 'div' }}>
            @empty
            <p class="px-6 py-10 text-center text-sm text-ink-soft">No bookings yet.</p>
            @endforelse
        </div>
    </section>
    @endsection