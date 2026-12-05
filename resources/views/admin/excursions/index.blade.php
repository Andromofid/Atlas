@extends('layouts.admin')

@section('title', 'Excursions')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-3">
    <div>
        <h1 class="text-3xl font-bold sm:text-4xl">Excursions</h1>
        <p class="mt-1 text-ink-soft">{{ $excursions->where('is_active', true)->count() }} visible on the site</p>
    </div>
    <a href="{{ route('admin.excursions.create') }}"
        class="w-full rounded-xl bg-terracotta px-5 py-2.5 text-center text-sm font-semibold text-white shadow-sm transition hover:bg-terracotta-dark sm:w-auto">
        + New excursion
    </a>
</div>

<div class="mt-6 divide-y divide-sand-dark overflow-hidden rounded-2xl border border-sand-dark bg-white shadow-sm">
    @forelse ($excursions as $excursion)
    <div class="flex flex-col gap-4 p-4 sm:flex-row sm:items-center">

        <div class="flex min-w-0 flex-1 items-center gap-4">
            <div class="h-16 w-20 shrink-0 overflow-hidden rounded-xl bg-sand-dark">
                @if ($excursion->cover_url)
                <img src="{{ $excursion->cover_url }}" alt="" class="h-full w-full object-cover" loading="lazy">
                @else
                <div class="flex h-full w-full items-center justify-center text-terracotta/40">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 20l6-11 4 7 3-4 5 8H3z" />
                    </svg>
                </div>
                @endif
            </div>

            <div class="min-w-0">
                <a href="{{ route('admin.excursions.edit', $excursion) }}" class="block truncate font-semibold hover:text-terracotta">
                    {{ $excursion->title('en') }}
                </a>
                <p class="text-sm text-ink-soft">
                    {{ $excursion->duration_hours }} h ·
                    @if ($excursion->price_mad > 0)
                    {{ number_format($excursion->price_mad) }} MAD {{ $excursion->pricing_model === 'per_person' ? '/ person' : '/ group' }}
                    @else
                    <span class="font-semibold text-terracotta-dark">No price set</span>
                    @endif
                </p>
                <p class="text-xs text-ink-soft">{{ $excursion->bookings_count }} {{ \Illuminate\Support\Str::plural('booking', $excursion->bookings_count) }}</p>
            </div>
        </div>

        <div class="flex items-center gap-2 sm:shrink-0">
            <form method="POST" action="{{ route('admin.excursions.toggle', $excursion) }}" class="flex-1 sm:flex-none">
                @csrf @method('PATCH')
                <button type="submit" title="{{ $excursion->is_active ? 'Click to hide' : 'Click to show' }}"
                    class="{{ $excursion->is_active ? 'bg-terracotta/15 text-terracotta-dark hover:bg-terracotta/25' : 'bg-ink/10 text-ink-soft hover:bg-ink/15' }} w-full rounded-full px-4 py-2 text-xs font-bold uppercase tracking-wide transition sm:w-auto">
                    {{ $excursion->is_active ? 'Visible' : 'Hidden' }}
                </button>
            </form>

            <a href="{{ route('admin.excursions.edit', $excursion) }}"
                class="flex-1 rounded-lg border border-sand-dark px-4 py-2 text-center text-sm font-semibold transition hover:bg-sand-dark sm:flex-none">Edit</a>
        </div>
    </div>
    @empty
    <div class="px-6 py-14 text-center">
        <p class="font-semibold">No excursions yet</p>
        <p class="text-sm text-ink-soft">Create your first one to show it on the site.</p>
    </div>
    @endforelse
</div>
@endsection