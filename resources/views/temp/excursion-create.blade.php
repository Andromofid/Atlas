@extends('layouts.app')

@section('title', 'New excursion')

@section('content')
<div class="mx-auto max-w-2xl px-4 py-10">
    <h1 class="text-3xl font-bold">New excursion</h1>
    <p class="mt-1 text-sm text-ink-soft">Temporary form. Remove before launch.</p>

    @if (session('created'))
    <div class="mt-5 rounded-lg bg-saffron/30 p-4 text-sm font-medium" role="status">
        Created. <a href="{{ session('created') }}" class="font-bold text-terracotta-dark underline">View it</a>
    </div>
    @endif

    @if ($errors->any())
    <div class="mt-5 rounded-lg bg-terracotta/10 p-4 text-sm text-terracotta-dark" role="alert">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('temp.excursions.store') }}" enctype="multipart/form-data"
        class="mt-6 space-y-5 rounded-2xl border border-sand-dark bg-white p-5 shadow-sm sm:p-6">
        @csrf

        @php
        $input = 'w-full rounded-lg border border-sand-dark bg-white px-3 py-2.5 text-sm focus:border-terracotta focus:ring-2 focus:ring-terracotta/30 focus:outline-none';
        $label = 'mb-1 block text-xs font-semibold text-ink-soft';
        @endphp

        <div>
            <label for="title_en" class="{{ $label }}">Title (English) *</label>
            <input id="title_en" name="title_en" value="{{ old('title_en') }}" required class="{{ $input }}">
        </div>
        <div>
            <label for="title_fr" class="{{ $label }}">Title (French)</label>
            <input id="title_fr" name="title_fr" value="{{ old('title_fr') }}" class="{{ $input }}">
        </div>

        <div>
            <label for="slug" class="{{ $label }}">Slug (optional, auto from the English title)</label>
            <input id="slug" name="slug" value="{{ old('slug') }}" placeholder="ourika-valley" class="{{ $input }}">
        </div>

        <div>
            <label for="description_en" class="{{ $label }}">Description (English) *</label>
            <textarea id="description_en" name="description_en" rows="6" required class="{{ $input }}">{{ old('description_en') }}</textarea>
        </div>
        <div>
            <label for="description_fr" class="{{ $label }}">Description (French)</label>
            <textarea id="description_fr" name="description_fr" rows="6" class="{{ $input }}">{{ old('description_fr') }}</textarea>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label for="duration_hours" class="{{ $label }}">Duration (hours) *</label>
                <input id="duration_hours" name="duration_hours" type="number" min="1" max="24" value="{{ old('duration_hours', 8) }}" required class="{{ $input }}">
            </div>
            <div>
                <label for="pricing_model" class="{{ $label }}">Pricing *</label>
                <select id="pricing_model" name="pricing_model" class="{{ $input }}">
                    <option value="per_person" @selected(old('pricing_model')==='per_person' )>Per person</option>
                    <option value="per_group" @selected(old('pricing_model')==='per_group' )>Per group</option>
                </select>
            </div>
            <div>
                <label for="price_mad" class="{{ $label }}">Price (MAD) *</label>
                <input id="price_mad" name="price_mad" type="number" min="0" value="{{ old('price_mad') }}" required class="{{ $input }}">
            </div>
        </div>

        <div>
            <label for="image" class="{{ $label }}">Cover image (JPG, PNG or WebP, max 2 MB)</label>
            <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
                class="block w-full text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-sand-dark file:px-4 file:py-2 file:font-semibold">
        </div>

        <label class="flex items-center gap-2 text-sm font-medium">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true)) class="h-4 w-4 rounded border-sand-dark text-terracotta">
            Active (visible on the site)
        </label>

        <button type="submit" class="w-full rounded-lg bg-terracotta px-4 py-3 font-semibold text-white transition hover:bg-terracotta-dark">
            Save excursion
        </button>
    </form>
</div>
@endsection