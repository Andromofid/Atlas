 @extends('layouts.app')

 @section('content')

 {{-- Hero --}}

 <x-hero :excursions="$excursions" />

 {{-- Excursions --}}
 <section id="excursions" class="mx-auto max-w-6xl px-4 py-16">
     <h2 class="text-3xl font-bold">{{ __('Our excursions') }}</h2>

     <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
         @foreach ($excursions as $excursion)
         <a href="{{ route('excursions.show', $excursion) }}"
             class="group overflow-hidden rounded-xl border border-sand-dark bg-white shadow-sm hover:shadow-md">
             <div class="aspect-[4/3] bg-sand-dark">
                 @if ($excursion->cover_image)
                 <img src="{{ asset('storage/' . $excursion->cover_image) }}"
                     alt="{{ $excursion->title() }}" class="h-full w-full object-cover" loading="lazy">
                 @endif
             </div>
             <div class="p-5">
                 <h3 class="text-xl font-bold group-hover:text-terracotta">{{ $excursion->title() }}</h3>
                 <p class="mt-1 text-sm text-ink-soft">{{ $excursion->duration_hours }} {{ __('hours') }}</p>
                 <p class="mt-3 font-semibold text-terracotta-dark">
                     {{ __('From') }} {{ number_format($excursion->price_mad) }} MAD
                     <span class="font-normal text-ink-soft">
                         {{ $excursion->pricing_model === 'per_person' ? __('/ person') : __('/ group') }}
                     </span>
                 </p>
             </div>
         </a>
         @endforeach
     </div>
 </section>

 {{-- Why us --}}
 <section id="why-us" class="bg-sand-dark/50">
     <div class="mx-auto max-w-6xl px-4 py-16">
         <h2 class="text-3xl font-bold">{{ __('Why book with us') }}</h2>
         <div class="mt-8 grid gap-6 sm:grid-cols-3">
             <div>
                 <h3 class="text-lg font-bold">{{ __('Private & flexible') }}</h3>
                 <p class="mt-1 text-ink-soft">{{ __('Your group only, at your pace.') }}</p>
             </div>
             <div>
                 <h3 class="text-lg font-bold">{{ __('Clear prices') }}</h3>
                 <p class="mt-1 text-ink-soft">{{ __('No hidden fees. Pay the driver on the day.') }}</p>
             </div>
             <div>
                 <h3 class="text-lg font-bold">{{ __('Local drivers') }}</h3>
                 <p class="mt-1 text-ink-soft">{{ __('Experienced, English and French speaking.') }}</p>
             </div>
         </div>
     </div>
 </section>
 @endsection