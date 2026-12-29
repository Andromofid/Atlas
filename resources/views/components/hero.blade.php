@props(['excursions'])

<section id="hero" class="relative isolate overflow-hidden bg-ink">
    <picture>
        <source type="image/webp" srcset="{{ asset('images/hero.webp') }}">
        <img src="{{ asset('images/hero.jpg') }}" alt="" width="1200" height="630"
            class="absolute inset-0 -z-20 h-full w-full object-cover">
    </picture>
    <div aria-hidden="true" class="absolute inset-0 -z-10"
        style="background: linear-gradient(90deg, rgba(43,29,20,.78) 0%, rgba(43,29,20,.40) 60%, rgba(43,29,20,.25) 100%)"></div>

    <div class="mx-auto grid max-w-6xl items-center gap-5 px-4 py-6 sm:gap-10 sm:py-20 lg:grid-cols-2 lg:py-28">

        {{-- Left: text --}}
        <div class="text-white">
            <h1 class="text-3xl font-bold leading-tight sm:text-5xl">
                {{ __('Private Day Trips from Marrakech') }}
            </h1>
            <p class="mt-2 max-w-lg text-base text-white/90 sm:mt-4 sm:text-lg">
                {{ __('Explore the Ourika Valley, the Atlas Mountains and the Agafay Desert with a private driver. Pickup from your hotel or riad.') }}
            </p>

            {{-- Badges: hidden on phones to keep the form above the fold --}}
            <ul class="mt-6 hidden flex-wrap gap-2 text-sm font-medium  flex">
                @foreach ([__('Private groups'), __('Hotel pickup'), __('Pay on the day')] as $badge)
                <li class="rounded-full bg-black/35 px-3 py-1.5 backdrop-blur">✓ {{ $badge }}</li>
                @endforeach
            </ul>
        </div>

        {{-- Right: booking card --}}
        <div id="book"
            class="w-full max-w-md scroll-mt-24 justify-self-center rounded-2xl bg-sand p-3 shadow-xl sm:p-4 lg:justify-self-end"
            x-data="{
                tab: 'excursions',
                excursion: '',
                date: '',
                passengers: 2,
                error: '',
                go() {
                    if (!this.excursion || !this.date) {
                        this.error = @js(__('Please choose a trip and a date.'));
                        return;
                    }
                    const params = new URLSearchParams({ date: this.date, passengers: this.passengers });
                    window.location.href = this.excursion + '?' + params.toString();
                }
            }">

            {{-- Toggle --}}
            <div class="grid grid-cols-2 gap-1 rounded-xl bg-sand-dark p-1" role="tablist">
                <button type="button" role="tab" :aria-selected="tab === 'excursions'"
                    @click="tab = 'excursions'"
                    :class="tab === 'excursions' ? 'bg-terracotta text-white shadow' : 'text-ink-soft hover:text-ink'"
                    class="rounded-lg px-3 py-2.5 text-sm font-semibold transition">
                    {{ __('Excursions') }}
                </button>

                <button type="button" role="tab" :aria-selected="tab === 'transfer'"
                    @click="tab = 'transfer'"
                    :class="tab === 'transfer' ? 'bg-terracotta text-white shadow' : 'text-ink-soft hover:text-ink'"
                    class="rounded-lg px-3 py-2 text-sm font-semibold transition">
                    {{ __('Airport transfer') }}
                    <span class="mx-auto mt-0.5 block w-fit rounded-full bg-saffron px-2 text-[10px] font-bold uppercase tracking-wide text-ink">
                        {{ __('Coming soon') }}
                    </span>
                </button>
            </div>

            {{-- Excursions form --}}
            <form x-show="tab === 'excursions'" @submit.prevent="go()"
                class="mt-3 space-y-2.5 sm:mt-4 sm:space-y-3" novalidate>
                <div>
                    <label for="hero-excursion" class="mb-1 block text-xs font-semibold text-ink-soft">{{ __('Excursion') }}</label>
                    <select id="hero-excursion" x-model="excursion"
                        class="w-full rounded-lg border border-sand-dark bg-white px-3 py-2.5 text-sm focus:border-terracotta focus:ring-2 focus:ring-terracotta/30 focus:outline-none">
                        <option value="">{{ __('Choose your trip') }}</option>
                        @foreach ($excursions as $excursion)
                        <option value="{{ route('excursions.show', $excursion) }}">{{ $excursion->title() }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="hero-date" class="mb-1 block text-xs font-semibold text-ink-soft">{{ __('Date') }}</label>
                        <input id="hero-date" type="date" x-model="date" min="{{ now()->toDateString() }}"
                            class="w-full rounded-lg border border-sand-dark bg-white px-3 py-2.5 text-sm focus:border-terracotta focus:ring-2 focus:ring-terracotta/30 focus:outline-none">
                    </div>

                    <div>
                        <span class="mb-1 block text-xs font-semibold text-ink-soft">{{ __('Passengers') }}</span>
                        <div class="flex items-center justify-between rounded-lg border border-sand-dark bg-white">
                            <button type="button" @click="passengers = Math.max(1, passengers - 1)"
                                class="px-3 py-2.5 text-lg leading-none text-terracotta"
                                aria-label="{{ __('Fewer passengers') }}">−</button>
                            <span class="text-sm font-semibold" x-text="passengers"></span>
                            <button type="button" @click="passengers = Math.min(15, passengers + 1)"
                                class="px-3 py-2.5 text-lg leading-none text-terracotta"
                                aria-label="{{ __('More passengers') }}">+</button>
                        </div>
                    </div>
                </div>

                <p x-show="error" x-text="error" x-cloak class="text-sm font-medium text-terracotta-dark"></p>

                <button type="submit"
                    class="w-full rounded-lg bg-terracotta px-4 py-3 font-semibold text-white transition hover:bg-terracotta-dark">
                    {{ __('Check price & book') }}
                </button>

                <p class="text-center text-xs text-ink-soft">{{ __('Free to request · Pay the driver on the day') }}</p>
            </form>

            {{-- Transfer: coming soon --}}
            <div x-show="tab === 'transfer'" x-cloak class="mt-4 py-6 text-center">
                <p class="text-xl font-bold">{{ __('Airport transfers are coming soon') }}</p>
                <p class="mx-auto mt-2 max-w-xs text-sm text-ink-soft">
                    {{ __('Need a pickup from Marrakech airport now? Message us and we will arrange it.') }}
                </p>
                <a href="https://wa.me/{{ config('atlas.whatsapp') }}" target="_blank" rel="noopener"
                    class="mt-5 inline-block rounded-lg bg-terracotta px-5 py-3 font-semibold text-white hover:bg-terracotta-dark">
                    {{ __('Ask on WhatsApp') }}
                </a>
            </div>
        </div>
    </div>
</section>
