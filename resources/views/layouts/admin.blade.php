<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#2B1D14">
    <title>@yield('title', 'Dashboard') | Atlas Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

@php
$user = auth()->user();
$initials = collect(preg_split('/\s+/', trim($user->name)))
->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->take(2)->join('');

// Pending requests badge on the Bookings link
$pending = \Illuminate\Support\Facades\Schema::hasTable('bookings')
? \App\Models\Booking::where('status', 'pending')->count()
: 0;

$nav = [
['Dashboard', 'admin.dashboard', 'admin.dashboard', 'M4 5h6v6H4zM14 5h6v6h-6zM4 15h6v4H4zM14 15h6v4h-6z', null],
['Bookings', 'admin.bookings.index', 'admin.bookings.*', 'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z', $pending],
['Excursions', 'admin.excursions.index', 'admin.excursions.*', 'M3 20l6-11 4 7 3-4 5 8H3z', null],
];
@endphp

<body class="bg-sand text-ink selection:bg-saffron/40"
    x-data="{ open: false }"
    x-effect="document.body.classList.toggle('overflow-hidden', open)"
    @keydown.escape.window="open = false">

    {{-- ========== Mobile top bar ========== --}}
    <header class="sticky top-0 z-30 flex items-center justify-between bg-ink px-4 py-3 text-white shadow-md lg:hidden">
        <a href="{{ route('admin.dashboard') }}" class="font-display text-2xl font-bold">
            <img
                src="{{ asset('images/logoadminlogin.svg') }}"
                alt="Nuvora Travel - Marrakech Day Trips & Airport Transfers"
                width="592"
                height="157"
                class="h-10 w-auto md:h-12">
            <span class="font-sans text-xs font-medium text-saffron">Admin</span>
        </a>

        <div class="flex items-center gap-1">
            @if ($pending > 0 && Route::has('admin.bookings.index'))
            <a href="{{ route('admin.bookings.index') }}"
                class="rounded-full bg-saffron px-2.5 py-1 text-xs font-bold text-ink" aria-label="{{ $pending }} pending bookings">
                {{ $pending }}
            </a>
            @endif
            <button type="button" @click="open = true" :aria-expanded="open" aria-controls="sidebar"
                class="rounded-lg p-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-saffron" aria-label="Open menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>
        </div>
    </header>

    {{-- ========== Overlay (mobile) ========== --}}
    <div x-show="open" x-cloak
        x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        @click="open = false"
        class="fixed inset-0 z-40 bg-ink/70 backdrop-blur-sm lg:hidden"></div>

    {{-- ========== Sidebar ========== --}}
    <aside id="sidebar" aria-label="Admin navigation"
        :class="open ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-50 w-72 max-w-[85vw] overflow-hidden bg-ink text-sand shadow-2xl transition-transform duration-300 ease-out lg:w-64 lg:translate-x-0 lg:shadow-none"
        style="background-image:
                linear-gradient(90deg, rgba(43,29,20,.78) 0%, rgba(43,29,20,.40) 60%, rgba(43,29,20,.25) 100%),
                url('{{ asset('images/hero.png') }}');
              background-size: cover; background-position: center;">
        <div class="relative z-10 flex h-full flex-col">

            {{-- Brand --}}
            <div class="flex items-center justify-between px-5 pb-5 pt-6">
                <a href="{{ route('admin.dashboard') }}" class="font-display text-3xl font-bold text-white">
                    <img
                        src="{{ asset('images/logo.svg') }}"
                        alt="Nuvora Travel - Marrakech Day Trips & Airport Transfers"
                        width="592"
                        height="157"
                        class="h-10 w-auto md:h-12"> <span class="font-sans text-xs font-medium text-saffron">Admin</span>
                </a>
                <button type="button" @click="open = false"
                    class="rounded-lg p-1.5 text-sand/70 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-saffron lg:hidden" aria-label="Close menu">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </div>
            <span class="mx-5 block h-px bg-gradient-to-r from-saffron/60 to-transparent"></span>

            {{-- Navigation --}}
            <nav class="flex-1 overflow-y-auto px-3 py-5">
                <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-widest text-sand/40">Manage</p>

                <div class="space-y-1">
                    @foreach ($nav as [$label, $route, $pattern, $icon, $count])
                    @php $active = request()->routeIs($pattern); @endphp

                    @if (Route::has($route))
                    <a href="{{ route($route) }}" @click="open = false" @if ($active) aria-current="page" @endif
                        class="{{ $active ? 'bg-terracotta text-white shadow-md shadow-black/30' : 'text-sand/75 hover:bg-white/10 hover:text-white' }} group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-saffron">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}" />
                        </svg>
                        {{ $label }}
                        @if ($count)
                        <span class="ml-auto rounded-full bg-saffron px-2 py-0.5 text-[11px] font-bold text-ink">{{ $count }}</span>
                        @endif
                    </a>
                    @else
                    <span class="flex cursor-not-allowed items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-sand/35">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}" />
                        </svg>
                        {{ $label }}
                        <span class="ml-auto rounded-full bg-white/10 px-2 py-0.5 text-[10px] uppercase tracking-wide">Soon</span>
                    </span>
                    @endif
                    @endforeach
                </div>
            </nav>

            {{-- Bottom: site link + user --}}
            <div class="border-t border-white/10 p-4">
                <a href="{{ url('/') }}" target="_blank" rel="noopener"
                    class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-sand/75 transition hover:bg-white/10 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-saffron">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 4h6v6m0-6L10 14M18 14v5a1 1 0 01-1 1H5a1 1 0 01-1-1V7a1 1 0 011-1h5" />
                    </svg>
                    View website
                </a>

                <div class="mt-3 flex items-center gap-3 rounded-xl bg-white/5 p-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-terracotta text-sm font-bold text-white">{{ $initials }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-white">{{ $user->name }}</p>
                        <p class="truncate text-xs text-sand/55">{{ $user->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" title="Log out" aria-label="Log out"
                            class="rounded-lg p-2 text-sand/70 transition hover:bg-white/10 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-saffron">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 8V5a1 1 0 00-1-1H6a1 1 0 00-1 1v14a1 1 0 001 1h8a1 1 0 001-1v-3M10 12h11m0 0l-3-3m3 3l-3 3" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    {{-- ========== Content ========== --}}
    <div class="lg:pl-64">

        {{-- Desktop top bar --}}
        <div class="sticky top-0 z-20 hidden items-center justify-between border-b border-sand-dark bg-sand/90 px-8 py-3 backdrop-blur lg:flex">
            <p class="text-sm text-ink-soft">{{ now()->format('l, j F Y') }}</p>
            <a href="{{ url('/') }}" target="_blank" rel="noopener"
                class="text-sm font-medium text-ink-soft transition hover:text-terracotta">View website ↗</a>
        </div>

        <main class="mx-auto max-w-6xl p-4 sm:p-6 lg:p-8">

            {{-- Flash messages --}}
            @if (session('status'))
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 6000)" x-show="show" x-transition.opacity
                class="mb-6 flex items-start gap-3 rounded-xl border border-saffron/50 bg-saffron/20 p-4 text-sm font-medium" role="status">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-terracotta-dark" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span class="flex-1">{{ session('status') }}</span>
                <button type="button" @click="show = false" class="text-ink-soft hover:text-ink" aria-label="Dismiss">✕</button>
            </div>
            @endif

            @if (session('error'))
            <div x-data="{ show: true }" x-show="show" x-transition.opacity
                class="mb-6 flex items-start gap-3 rounded-xl border border-terracotta/30 bg-terracotta/10 p-4 text-sm font-medium text-terracotta-dark" role="alert">
                <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" />
                    <path stroke-linecap="round" d="M12 8v5m0 3h.01" />
                </svg>
                <span class="flex-1">{{ session('error') }}</span>
                <button type="button" @click="show = false" aria-label="Dismiss">✕</button>
            </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>

</html>