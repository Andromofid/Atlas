@extends('layouts.admin')

@section('title', 'Bookings')

@section('content')
@php
$tabs = ['all' => 'All', 'pending' => 'Pending', 'confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled'];
$current = $status ?? 'all';
$hasFilters = $status || $period || $q !== '';
$inputClass = 'rounded-xl border border-sand-dark bg-white px-3 py-2.5 text-sm focus:border-terracotta focus:ring-4 focus:ring-terracotta/15 focus:outline-none';
@endphp

<div class="flex flex-wrap items-end justify-between gap-2">
    <div>
        <h1 class="text-3xl font-bold sm:text-4xl">Bookings</h1>
        <p class="mt-1 text-ink-soft">{{ $counts['all'] }} in total</p>
    </div>
</div>

{{-- ========== Status tabs ========== --}}
<div class="-mx-4 mt-6 overflow-x-auto px-4 sm:mx-0 sm:px-0">
    <div class="flex w-max gap-2 sm:w-auto sm:flex-wrap">
        @foreach ($tabs as $key => $label)
        @php
        $active = $current === $key;
        $url = route('admin.bookings.index', array_merge(request()->except(['page', 'status']), $key === 'all' ? [] : ['status' => $key]));
        @endphp
        <a href="{{ $url }}" @if ($active) aria-current="page" @endif
            class="{{ $active ? 'bg-ink text-white shadow-sm' : 'border border-sand-dark bg-white hover:bg-sand-dark' }} flex items-center gap-2 whitespace-nowrap rounded-full px-4 py-2 text-sm font-semibold transition">
            {{ $label }}
            <span class="{{ $active ? 'bg-white/20 text-white' : 'bg-sand text-ink-soft' }} rounded-full px-2 py-0.5 text-xs">{{ $counts[$key] ?? 0 }}</span>
        </a>
        @endforeach
    </div>
</div>

{{-- ========== Filters ========== --}}
<form method="GET" action="{{ route('admin.bookings.index') }}" class="mt-4 flex flex-col gap-2 sm:flex-row">
    @if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif

    <div class="relative flex-1">
        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-ink-soft" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="11" cy="11" r="7" />
            <path stroke-linecap="round" d="M20 20l-3.5-3.5" />
        </svg>
        <input type="search" name="q" value="{{ $q }}" placeholder="Search name, reference, phone, hotel…" maxlength="100"
            class="{{ $inputClass }} w-full pl-11" aria-label="Search bookings">
    </div>

    <select name="period" class="{{ $inputClass }}" aria-label="Trip date">
        <option value="">All dates</option>
        <option value="today" @selected($period==='today' )>Today</option>
        <option value="upcoming" @selected($period==='upcoming' )>Upcoming</option>
        <option value="past" @selected($period==='past' )>Past</option>
    </select>

    <button type="submit" class="rounded-xl bg-terracotta px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-terracotta-dark">Filter</button>

    @if ($hasFilters)
    <a href="{{ route('admin.bookings.index') }}" class="rounded-xl border border-sand-dark bg-white px-5 py-2.5 text-center text-sm font-semibold transition hover:bg-sand-dark">Reset</a>
    @endif
</form>

{{-- ========== Results ========== --}}
@if ($bookings->isEmpty())
<div class="mt-6 rounded-2xl border border-sand-dark bg-white px-6 py-14 text-center shadow-sm">
    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-sand text-terracotta">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z" />
        </svg>
    </span>
    <p class="mt-3 font-semibold">{{ $hasFilters ? 'No bookings match your filters' : 'No bookings yet' }}</p>
    <p class="text-sm text-ink-soft">{{ $hasFilters ? 'Try a different search or reset the filters.' : 'New requests from the website will appear here.' }}</p>
</div>
@else
{{-- Mobile: cards --}}
<div class="mt-6 space-y-3 md:hidden">
    @foreach ($bookings as $booking)
    <a href="{{ route('admin.bookings.show', $booking) }}"
        class="block rounded-2xl border border-sand-dark bg-white p-4 shadow-sm transition active:bg-sand/60">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <p class="truncate font-semibold">{{ $booking->customer_name }}</p>
                <p class="text-xs text-ink-soft">{{ $booking->reference }}</p>
            </div>
            <x-admin.status-badge :status="$booking->status" />
        </div>
        <p class="mt-2 text-sm text-ink-soft">{{ $booking->excursion->title('en') }}</p>
        <div class="mt-2 flex items-center justify-between text-sm">
            <span class="font-semibold">{{ $booking->service_date->format('d/m/Y') }} · {{ $booking->passengers }} pax</span>
            <span class="font-bold text-terracotta-dark">{{ number_format($booking->total_mad) }} MAD</span>
        </div>
    </a>
    @endforeach
</div>

{{-- Desktop: table --}}
<div class="mt-6 hidden overflow-hidden rounded-2xl border border-sand-dark bg-white shadow-sm md:block">
    <table class="w-full text-left text-sm">
        <thead class="bg-sand text-xs uppercase tracking-wide text-ink-soft">
            <tr>
                <th class="px-4 py-3 font-semibold">Customer</th>
                <th class="px-4 py-3 font-semibold">Excursion</th>
                <th class="px-4 py-3 font-semibold">Trip date</th>
                <th class="px-4 py-3 text-right font-semibold">Pax</th>
                <th class="px-4 py-3 text-right font-semibold">Total</th>
                <th class="px-4 py-3 font-semibold">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-sand-dark">
            @foreach ($bookings as $booking)
            <tr class="cursor-pointer transition hover:bg-sand/60"
                x-data @click="window.location = '{{ route('admin.bookings.show', $booking) }}'">
                <td class="px-4 py-3">
                    <a href="{{ route('admin.bookings.show', $booking) }}" class="font-semibold hover:text-terracotta">{{ $booking->customer_name }}</a>
                    <p class="text-xs text-ink-soft">{{ $booking->reference }} · {{ $booking->created_at->diffForHumans() }}</p>
                </td>
                <td class="px-4 py-3">{{ $booking->excursion->title('en') }}</td>
                <td class="px-4 py-3 font-medium">{{ $booking->service_date->format('d/m/Y') }}</td>
                <td class="px-4 py-3 text-right">{{ $booking->passengers }}</td>
                <td class="px-4 py-3 text-right font-bold text-terracotta-dark">{{ number_format($booking->total_mad) }} MAD</td>
                <td class="px-4 py-3"><x-admin.status-badge :status="$booking->status" /></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $bookings->links('vendor.pagination.admin') }}
@endif
@endsection