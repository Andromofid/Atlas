@php
$input = 'w-full rounded-xl border bg-white px-3 py-2.5 text-sm focus:border-terracotta focus:ring-4 focus:ring-terracotta/15 focus:outline-none';
$label = 'mb-1 block text-xs font-semibold text-ink-soft';
$border = fn ($f) => $errors->has($f) ? 'border-terracotta' : 'border-sand-dark';
$card = 'rounded-2xl border border-sand-dark bg-white p-5 shadow-sm sm:p-6';
$heading = 'text-xs font-semibold uppercase tracking-widest text-terracotta';
@endphp

@if ($errors->any())
<div class="mb-6 rounded-xl border border-terracotta/30 bg-terracotta/10 p-4 text-sm text-terracotta-dark" role="alert">
    <p class="font-semibold">Please fix the following:</p>
    <ul class="mt-1 list-disc pl-5">
        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" novalidate
    class="grid gap-6 lg:grid-cols-3"
    x-data="{ preview: @js($excursion->cover_url), removed: false }">
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    {{-- ========== Left: content ========== --}}
    <div class="space-y-6 lg:col-span-2">

        <section class="{{ $card }}">
            <h2 class="{{ $heading }}">English <span class="text-ink-soft normal-case tracking-normal">(required)</span></h2>
            <div class="mt-4 space-y-4">
                <div>
                    <label for="title_en" class="{{ $label }}">Title</label>
                    <input id="title_en" name="title_en" type="text" required maxlength="150"
                        value="{{ old('title_en', $excursion->title['en'] ?? '') }}"
                        class="{{ $input }} {{ $border('title_en') }}">
                </div>
                <div>
                    <label for="description_en" class="{{ $label }}">Description <span class="font-normal">(a blank line starts a new paragraph)</span></label>
                    <textarea id="description_en" name="description_en" rows="8" required maxlength="5000"
                        class="{{ $input }} {{ $border('description_en') }}">{{ old('description_en', $excursion->description['en'] ?? '') }}</textarea>
                </div>
            </div>
        </section>

        <section class="{{ $card }}">
            <h2 class="{{ $heading }}">Français <span class="text-ink-soft normal-case tracking-normal">(optional, English is used if empty)</span></h2>
            <div class="mt-4 space-y-4">
                <div>
                    <label for="title_fr" class="{{ $label }}">Titre</label>
                    <input id="title_fr" name="title_fr" type="text" maxlength="150"
                        value="{{ old('title_fr', $excursion->title['fr'] ?? '') }}"
                        class="{{ $input }} {{ $border('title_fr') }}">
                </div>
                <div>
                    <label for="description_fr" class="{{ $label }}">Description</label>
                    <textarea id="description_fr" name="description_fr" rows="8" maxlength="5000"
                        class="{{ $input }} {{ $border('description_fr') }}">{{ old('description_fr', $excursion->description['fr'] ?? '') }}</textarea>
                </div>
            </div>
        </section>
    </div>

    {{-- ========== Right: settings ========== --}}
    <div class="space-y-6">

        {{-- Photo --}}
        <section class="{{ $card }}">
            <h2 class="{{ $heading }}">Cover photo</h2>

            <div class="mt-4 aspect-[4/3] overflow-hidden rounded-xl bg-sand-dark">
                <img x-show="preview && !removed" :src="preview" alt="" class="h-full w-full object-cover">
                <div x-show="!preview || removed" class="flex h-full w-full items-center justify-center text-sm text-ink-soft">No photo</div>
            </div>

            <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
                @change="const f = $event.target.files[0]; if (f) { preview = URL.createObjectURL(f); removed = false; }"
                class="mt-3 block w-full text-sm file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-sand-dark file:px-4 file:py-2 file:font-semibold">
            <p class="mt-1 text-xs text-ink-soft">JPG, PNG or WebP, up to 2 MB. Landscape, about 1600×1000.</p>

            @if ($excursion->cover_image)
            <label class="mt-3 flex cursor-pointer items-center gap-2 text-sm">
                <input type="checkbox" name="remove_image" value="1" x-model="removed"
                    class="h-4 w-4 rounded border-sand-dark text-terracotta">
                Remove current photo
            </label>
            @endif
        </section>

        {{-- Price --}}
        <section class="{{ $card }}">
            <h2 class="{{ $heading }}">Duration &amp; price</h2>
            <div class="mt-4 space-y-4">
                <div>
                    <label for="duration_hours" class="{{ $label }}">Duration (hours)</label>
                    <input id="duration_hours" name="duration_hours" type="number" min="1" max="24" required
                        value="{{ old('duration_hours', $excursion->duration_hours) }}"
                        class="{{ $input }} {{ $border('duration_hours') }}">
                </div>
                <div>
                    <label for="pricing_model" class="{{ $label }}">Pricing</label>
                    <select id="pricing_model" name="pricing_model" class="{{ $input }} {{ $border('pricing_model') }}">
                        <option value="per_person" @selected(old('pricing_model', $excursion->pricing_model) === 'per_person')>Per person</option>
                        <option value="per_group" @selected(old('pricing_model', $excursion->pricing_model) === 'per_group')>Per group (fixed price)</option>
                    </select>
                </div>
                <div>
                    <label for="price_mad" class="{{ $label }}">Price (MAD)</label>
                    <input id="price_mad" name="price_mad" type="number" min="0" max="100000" required
                        value="{{ old('price_mad', $excursion->price_mad) }}"
                        class="{{ $input }} {{ $border('price_mad') }}">
                    <p class="mt-1 text-xs text-ink-soft">0 shows "Price on request" on the site.</p>
                </div>
            </div>
        </section>

        {{-- Visibility + slug --}}
        <section class="{{ $card }}">
            <h2 class="{{ $heading }}">Visibility</h2>
            <label class="mt-4 flex cursor-pointer items-center gap-2.5 text-sm font-medium">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $excursion->is_active))
                class="h-4 w-4 rounded border-sand-dark text-terracotta">
                Visible on the website
            </label>

            <div class="mt-4">
                <label for="slug" class="{{ $label }}">Web address (slug)</label>
                <input id="slug" name="slug" type="text" maxlength="100" placeholder="ourika-valley"
                    value="{{ old('slug', $excursion->slug) }}"
                    class="{{ $input }} {{ $border('slug') }}">
                <p class="mt-1 text-xs text-ink-soft">
                    {{ $excursion->exists ? 'Changing this breaks existing links to this page.' : 'Leave empty to create it from the English title.' }}
                </p>
            </div>
        </section>

        <button type="submit"
            class="w-full rounded-xl bg-terracotta px-4 py-3.5 text-base font-semibold text-white shadow-lg shadow-terracotta/25 transition hover:bg-terracotta-dark focus:outline-none focus:ring-4 focus:ring-terracotta/30">
            {{ $submit }}
        </button>
    </div>
</form>