<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#2B1D14">
    <title>Admin login | Atlas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

@php
$bg = "background-image: linear-gradient(160deg, rgba(43,29,20,.55) 0%, rgba(43,29,20,.92) 100%), url('" . asset('images/hero.png') . "'); background-size: cover; background-position: center;";
$hasError = $errors->has('email');
$inputBase = 'w-full rounded-xl border bg-white py-3 pl-11 text-base shadow-sm transition focus:border-terracotta focus:ring-4 focus:ring-terracotta/15 focus:outline-none';
@endphp

<body class="bg-ink lg:bg-sand">
    <div class="flex min-h-screen flex-col lg:grid lg:grid-cols-2">

        {{-- ========== Mobile banner ========== --}}
        <div class="relative h-44 shrink-0 overflow-hidden bg-ink lg:hidden" style="{{ $bg }}">
            <svg class="absolute inset-0 h-full w-full opacity-[.14]" aria-hidden="true">
                <defs>
                    <pattern id="zellige-m" width="60" height="60" patternUnits="userSpaceOnUse">
                        <g fill="none" stroke="#E3A84A" stroke-width="1">
                            <rect x="15" y="15" width="30" height="30" />
                            <rect x="15" y="15" width="30" height="30" transform="rotate(45 30 30)" />
                        </g>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#zellige-m)" />
            </svg>
            <div class="relative flex h-full items-end px-6 pb-10">
                <span class="font-display text-3xl font-bold text-white">
                    <a href="{{ url('/') }}" class="inline-block">
                        <img
                            src="{{ asset('images/logoadminlogin.svg') }}"
                            alt="Nuvora Travel - Marrakech Day Trips & Airport Transfers"
                            width="592"
                            height="157"
                            class="h-10 w-auto md:h-12">
                    </a>
                    <span class="font-sans text-sm font-medium text-saffron">Admin</span>
                </span>
            </div>
        </div>

        {{-- ========== Desktop visual panel ========== --}}
        <div class="relative hidden overflow-hidden bg-ink lg:block" style="{{ $bg }}">
            <svg class="absolute inset-0 h-full w-full opacity-[.12]" aria-hidden="true">
                <defs>
                    <pattern id="zellige-d" width="60" height="60" patternUnits="userSpaceOnUse">
                        <g fill="none" stroke="#E3A84A" stroke-width="1">
                            <rect x="15" y="15" width="30" height="30" />
                            <rect x="15" y="15" width="30" height="30" transform="rotate(45 30 30)" />
                        </g>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#zellige-d)" />
            </svg>

            <div class="relative flex h-full flex-col justify-between p-12 text-white xl:p-16">
                <span class="font-display text-3xl font-bold">
                    <a href="{{ url('/') }}" class="inline-block">
                        <img
                            src="{{ asset('images/logoadminlogin.svg') }}"
                            alt="Nuvora Travel - Marrakech Day Trips & Airport Transfers"
                            width="592"
                            height="157"
                            class="h-10 w-auto md:h-12">
                    </a>
                    <span class="font-sans text-sm font-medium text-saffron">Admin</span>
                </span>

                <div>
                    <span class="block h-1 w-14 rounded-full bg-saffron"></span>
                    <h2 class="mt-6 max-w-md font-display text-4xl font-bold leading-tight xl:text-5xl">
                        Run your Marrakech excursions with ease.
                    </h2>
                    <p class="mt-4 max-w-sm text-lg text-white/80">
                        Bookings, trips and prices, all in one place.
                    </p>
                </div>

                <p class="text-sm text-white/50">© {{ date('Y') }} Atlas</p>
            </div>
        </div>

        {{-- ========== Form panel ========== --}}
        <main class="relative -mt-6 flex flex-1 flex-col justify-center rounded-t-3xl bg-sand px-6 pb-10 pt-8 sm:px-12 lg:mt-0 lg:rounded-none lg:px-16"
            x-data="{ show: false, caps: false, loading: false }"
            @pageshow.window="loading = false"
            x-init="if (window.innerWidth >= 1024) $refs.email.focus()">

            <div class="mx-auto w-full max-w-sm">
                <h1 class="font-display text-3xl font-bold sm:text-4xl">Welcome back</h1>
                <p class="mt-2 text-ink-soft">Sign in to manage bookings and excursions.</p>

                {{-- Error --}}
                @if ($hasError)
                <div class="mt-6 flex items-start gap-3 rounded-xl border border-terracotta/30 bg-terracotta/10 p-3.5 text-sm font-medium text-terracotta-dark" role="alert">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" d="M12 8v5m0 3h.01" />
                    </svg>
                    {{ $errors->first('email') }}
                </div>
                @endif

                <form method="POST" action="{{ route('admin.login.store') }}" class="mt-6 space-y-5"
                    @submit="loading = true">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-semibold">Email</label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-ink-soft" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z" />
                            </svg>
                            <input id="email" name="email" type="email" required x-ref="email"
                                autocomplete="username" inputmode="email" autocapitalize="none" spellcheck="false"
                                value="{{ old('email') }}" placeholder="you@example.com"
                                class="{{ $inputBase }} pr-4 {{ $hasError ? 'border-terracotta' : 'border-sand-dark' }}">
                        </div>
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-semibold">Password</label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-ink-soft" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 11V8a5 5 0 0110 0v3M6 11h12a1 1 0 011 1v7a1 1 0 01-1 1H6a1 1 0 01-1-1v-7a1 1 0 011-1z" />
                            </svg>
                            <input id="password" name="password" required
                                :type="show ? 'text' : 'password'"
                                autocomplete="current-password" placeholder="••••••••••••"
                                @keyup="caps = $event.getModifierState && $event.getModifierState('CapsLock')"
                                @blur="caps = false"
                                class="{{ $inputBase }} pr-12 {{ $hasError ? 'border-terracotta' : 'border-sand-dark' }}">
                            <button type="button" @click="show = !show"
                                :aria-label="show ? 'Hide password' : 'Show password'" :aria-pressed="show"
                                class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-ink-soft hover:text-ink">
                                <svg x-show="!show" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg x-show="show" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.6 6.2A9.8 9.8 0 0112 6c6 0 9.5 6 9.5 6a17 17 0 01-3.2 3.9M6.6 6.7C3.9 8.4 2.5 12 2.5 12s3.5 7 9.5 7c1.7 0 3.2-.4 4.5-1.1" />
                                </svg>
                            </button>
                        </div>
                        <p x-show="caps" x-cloak class="mt-1.5 text-xs font-medium text-terracotta-dark">Caps Lock is on</p>
                    </div>

                    {{-- Remember --}}
                    <label class="flex cursor-pointer items-center gap-2.5 text-sm">
                        <input type="checkbox" name="remember" class="h-4 w-4 rounded border-sand-dark text-terracotta focus:ring-terracotta/30">
                        Keep me signed in on this device
                    </label>

                    {{-- Submit --}}
                    <button type="submit" :disabled="loading"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-terracotta px-4 py-3.5 text-base font-semibold text-white shadow-lg shadow-terracotta/25 transition hover:bg-terracotta-dark focus:outline-none focus:ring-4 focus:ring-terracotta/30 disabled:cursor-wait disabled:opacity-80">
                        <svg x-show="loading" x-cloak class="h-5 w-5 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" />
                        </svg>
                        <span x-text="loading ? 'Signing in…' : 'Sign in'">Sign in</span>
                    </button>
                </form>

                <a href="{{ url('/') }}" class="mt-8 inline-flex items-center gap-1.5 text-sm font-medium text-ink-soft hover:text-terracotta">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5M11 6l-6 6 6 6" />
                    </svg>
                    Back to website
                </a>
            </div>
        </main>
    </div>
</body>

</html>