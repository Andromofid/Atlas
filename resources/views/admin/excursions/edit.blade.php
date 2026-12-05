@extends('layouts.admin')

@section('title', $excursion->title('en'))

@section('content')
<a href="{{ route('admin.excursions.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-ink-soft hover:text-terracotta">
    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5M11 6l-6 6 6 6" />
    </svg>
    All excursions
</a>

<div class="mb-6 mt-4 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-3xl font-bold sm:text-4xl">{{ $excursion->title('en') }}</h1>

    @if ($excursion->is_active)
    <a href="{{ route('excursions.show', ['locale' => 'en', 'excursion' => $excursion]) }}" target="_blank" rel="noopener"
        class="rounded-xl border border-sand-dark bg-white px-4 py-2 text-sm font-semibold transition hover:bg-sand-dark">View on site ↗</a>
    @endif
</div>

@include('admin.excursions._form', [
'action' => route('admin.excursions.update', $excursion),
'method' => 'PATCH',
'submit' => 'Save changes',
])

{{-- Danger zone --}}
<section class="mt-8 rounded-2xl border border-terracotta/30 bg-white p-5 sm:p-6">
    <h2 class="text-xs font-semibold uppercase tracking-widest text-terracotta-dark">Delete</h2>

    @if ($excursion->bookings_count > 0)
    <p class="mt-2 text-sm text-ink-soft">
        This excursion has {{ $excursion->bookings_count }} {{ \Illuminate\Support\Str::plural('booking', $excursion->bookings_count) }},
        so it cannot be deleted. Untick "Visible on the website" to hide it.
    </p>
    @else
    <p class="mt-2 text-sm text-ink-soft">This permanently removes the excursion and its photo.</p>
    <form method="POST" action="{{ route('admin.excursions.destroy', $excursion) }}" class="mt-4"
        onsubmit="return confirm('Delete this excursion permanently?')">
        @csrf @method('DELETE')
        <button type="submit" class="rounded-xl border border-terracotta/40 px-5 py-2.5 text-sm font-semibold text-terracotta-dark transition hover:bg-terracotta/10">
            Delete excursion
        </button>
    </form>
    @endif
</section>
@endsection