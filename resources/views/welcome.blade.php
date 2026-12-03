<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Weather App') }} — Live forecasts, beautifully simple</title>
    <meta name="description"
        content="Search live weather for cities around the world, save a private search history, and get forecasts in a fast, clean interface.">

    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito:400,500,600,700,800" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/css/landing.css', 'resources/js/landing.js'])
</head>

<body class="landing-body antialiased">
    <div class="scroll-progress" data-scroll-progress aria-hidden="true"></div>

    {{-- Animated sky backdrop --}}
    <div class="sky" aria-hidden="true">
        <div class="sky__gradient"></div>
        <div class="sky__aurora"></div>
        <div class="stars"></div>
        <div class="sun"></div>
        <div class="cloud cloud--1"></div>
        <div class="cloud cloud--2"></div>
        <div class="cloud cloud--3"></div>
        <div class="cloud cloud--4"></div>
        <div class="rain"></div>
    </div>

    <div class="landing-content">
        {{-- Header --}}
        <header class="site-header" data-header>
            <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8">
                <a href="{{ url('/') }}" class="flex items-center gap-3">
                    <span class="brand-mark">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="9" cy="9" r="3.2" fill="#fde68a" />
                            <path d="M6.5 18a3.5 3.5 0 0 1-.2-7 5 5 0 0 1 9.6-.8A3.9 3.9 0 0 1 18 18H6.5Z"
                                fill="#fff" />
                        </svg>
                    </span>
                    <span class="text-lg font-extrabold tracking-tight">{{ config('app.name', 'Weather App') }}</span>
                </a>

                <nav class="hidden items-center gap-8 lg:flex" aria-label="Primary">
                    <a class="nav-link" href="#forecast">Forecast</a>
                    <a class="nav-link" href="#features">Features</a>
                    <a class="nav-link" href="#how-it-works">How it works</a>
                    <a class="nav-link" href="#faq">FAQ</a>
                </nav>

                <div class="hidden items-center gap-3 lg:flex">
                    @auth
                        <a href="{{ url('/home') }}" class="btn btn--primary !px-5 !py-2.5 text-sm">Open dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn--ghost !px-5 !py-2.5 text-sm">Sign in</a>
                        <a href="{{ route('register') }}" class="btn btn--primary !px-5 !py-2.5 text-sm">
                            Get started
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M5 12h14m-5-5 5 5-5 5" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                    @endauth
                </div>

                <button type="button" data-menu-toggle aria-expanded="false" aria-controls="mobile-menu"
                    class="grid h-11 w-11 place-items-center rounded-xl border border-white/20 bg-white/10 text-white lg:hidden">
                    <span class="sr-only">Toggle navigation</span>
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" />
                    </svg>
                </button>
            </div>

            <div id="mobile-menu" class="mobile-menu lg:hidden" data-mobile-menu>
                <div class="mx-4 mb-4 rounded-2xl border border-white/15 bg-slate-900/70 p-4 backdrop-blur-xl">
                    <nav class="flex flex-col gap-1" aria-label="Mobile">
                        <a class="rounded-lg px-3 py-2.5 text-sm text-blue-100 hover:bg-white/10" href="#forecast">Forecast</a>
                        <a class="rounded-lg px-3 py-2.5 text-sm text-blue-100 hover:bg-white/10" href="#features">Features</a>
                        <a class="rounded-lg px-3 py-2.5 text-sm text-blue-100 hover:bg-white/10" href="#how-it-works">How it works</a>
                        <a class="rounded-lg px-3 py-2.5 text-sm text-blue-100 hover:bg-white/10" href="#faq">FAQ</a>
                    </nav>
                    <div class="mt-3 grid gap-2 border-t border-white/10 pt-3">
                        @auth
                            <a href="{{ url('/home') }}" class="btn btn--primary w-full">Open dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn--ghost w-full">Sign in</a>
                            <a href="{{ route('register') }}" class="btn btn--primary w-full">Create free account</a>
                        @endauth
                    </div>
                </div>
            </div>
        </header>

        <main>
            {{-- Hero --}}
            <section id="forecast" class="relative mx-auto max-w-7xl px-5 pb-16 pt-10 sm:px-8 lg:pb-24 lg:pt-16">
                <div class="grid items-center gap-14 lg:grid-cols-[1.05fr_0.95fr] lg:gap-10">
                    <div class="relative">
                        <div class="reveal">
                            <span class="hero-badge">
                                <span class="pulse-dot"></span>
                                Live weather from 200,000+ cities
                            </span>
                        </div>

                        <h1 class="hero-title reveal reveal-delay-1 mt-6">
                            Weather that feels
                            <span class="text-gradient block">like your city.</span>
                        </h1>

                        <p class="hero-copy reveal reveal-delay-2 mt-6 max-w-xl">
                            Search any city on earth and get a clear, current forecast in seconds.
                            Save the places you care about, keep a private search history, and
                            never be caught off guard by the sky again.
                        </p>

                        <div class="reveal reveal-delay-3 mt-8 flex flex-wrap items-center gap-3">
                            @auth
                                <a href="{{ url('/home') }}" class="btn btn--primary">
                                    Open your dashboard
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M5 12h14m-5-5 5 5-5 5" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="btn btn--primary">
                                    Create free account
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M5 12h14m-5-5 5 5-5 5" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </a>
                                <a href="{{ route('login') }}" class="btn btn--ghost">Sign in</a>
                            @endauth
                        </div>

                        <div class="reveal reveal-delay-4 mt-8 flex flex-wrap items-center gap-x-6 gap-y-3 text-sm text-blue-100/80">
                            <span class="flex items-center gap-2">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="m5 13 4 4L19 7" stroke="#4ade80" stroke-width="2.4"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                No credit card required
                            </span>
                            <span class="flex items-center gap-2">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="m5 13 4 4L19 7" stroke="#4ade80" stroke-width="2.4"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                Private by default
                            </span>
                            <span class="flex items-center gap-2">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="m5 13 4 4L19 7" stroke="#4ade80" stroke-width="2.4"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                Works on every device
                            </span>
                        </div>
                    </div>

                    <div class="relative reveal reveal-delay-2">
                        <div class="float-chip float-chip--a">
                            <span aria-hidden="true">💨</span>
                            <span>Wind 14 km/h</span>
                        </div>
                        <div class="float-chip float-chip--b">
                            <span aria-hidden="true">🌧️</span>
                            <span>Rain in 40 min</span>
                        </div>
                        <div class="float-chip float-chip--c">
                            <span aria-hidden="true">☀️</span>
                            <span>UV index 8</span>
                        </div>

                        <div class="weather-card glass-strong" data-weather-card data-tilt>
                            <div class="weather-card__glow" aria-hidden="true"></div>

                            <div data-weather-inner>
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <p class="text-[0.7rem] font-semibold uppercase tracking-[0.18em] text-blue-100/70">
                                            Right now
                                        </p>
                                        <p class="mt-1 text-lg font-bold" data-field="city">Lagos, Nigeria</p>
                                    </div>
                                    <span class="rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-medium text-blue-50"
                                        data-field="time">14:20</span>
                                </div>

                                <div class="mt-6 flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-4">
                                        <div class="weather-icon" aria-hidden="true">
                                            <div class="weather-icon__sun"></div>
                                            <div class="weather-icon__cloud"></div>
                                        </div>
                                        <div>
                                            <p class="weather-temp" data-field="temp">31°</p>
                                            <p class="text-sm text-blue-100/80" data-field="condition">Sunny intervals</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xs uppercase tracking-wider text-blue-100/60">Feels like</p>
                                        <p class="text-xl font-bold" data-field="feels">34°</p>
                                    </div>
                                </div>

                                <div class="mt-6 grid grid-cols-3 gap-2">
                                    <div class="weather-metric">
                                        <p class="text-[0.65rem] uppercase tracking-wider text-blue-100/60">Humidity</p>
                                        <p class="mt-1 text-sm font-bold" data-field="humidity">72%</p>
                                    </div>
                                    <div class="weather-metric">
                                        <p class="text-[0.65rem] uppercase tracking-wider text-blue-100/60">Wind</p>
                                        <p class="mt-1 text-sm font-bold" data-field="wind">14 km/h</p>
                                    </div>
                                    <div class="weather-metric">
                                        <p class="text-[0.65rem] uppercase tracking-wider text-blue-100/60">UV index</p>
                                        <p class="mt-1 text-sm font-bold" data-field="uv">8</p>
                                    </div>
                                </div>

                                <div class="mt-5">
                                    <div class="flex items-center justify-between text-xs text-blue-100/70">
                                        <span>Sunrise <strong class="text-white" data-field="sunrise">06:42</strong></span>
                                        <span>Sunset <strong class="text-white" data-field="sunset">18:55</strong></span>
                                    </div>
                                    <div class="weather-bar mt-2">
                                        <span style="width: 68%"></span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-5 flex flex-wrap items-center gap-2 border-t border-white/10 pt-4">
                                <span class="mr-auto text-[0.65rem] font-semibold uppercase tracking-[0.16em] text-blue-100/55">
                                    Try a city
                                </span>
                                <button type="button" class="city-tab is-active" data-city="lagos"
                                    aria-selected="true">Lagos</button>
                                <button type="button" class="city-tab" data-city="london"
                                    aria-selected="false">London</button>
                                <button type="button" class="city-tab" data-city="tokyo"
                                    aria-selected="false">Tokyo</button>
                            </div>
                        </div>

                        <p class="mt-4 text-center text-xs text-blue-100/55">
                            Demo data for the landing page. Sign in for live forecasts.
                        </p>
                    </div>
                </div>
            </section>

            {{-- Stats strip --}}
            <section class="mx-auto max-w-7xl px-5 sm:px-8" aria-label="Weather app at a glance">
                <div class="glass reveal grid grid-cols-2 gap-6 rounded-3xl px-6 py-8 sm:px-10 lg:grid-cols-4">
                    <div class="text-center lg:text-left">
                        <p class="stat-number"><span data-count="200" data-suffix="k+">0</span></p>
                        <p class="mt-1 text-sm text-blue-100/70">Cities covered worldwide</p>
                    </div>
                    <div class="text-center lg:text-left">
                        <p class="stat-number"><span data-count="10" data-suffix=" min">0</span></p>
                        <p class="mt-1 text-sm text-blue-100/70">Forecast cache freshness</p>
                    </div>
                    <div class="text-center lg:text-left">
                        <p class="stat-number"><span data-count="100" data-suffix="%">0</span></p>
                        <p class="mt-1 text-sm text-blue-100/70">Private search history</p>
                    </div>
                    <div class="text-center lg:text-left">
                        <p class="stat-number"><span data-count="24" data-suffix="/7">0</span></p>
                        <p class="mt-1 text-sm text-blue-100/70">Health checks on the API</p>
                    </div>
                </div>
            </section>

            {{-- Features --}}
            <section id="features" class="mx-auto max-w-7xl px-5 py-20 sm:px-8 lg:py-28">
                <div class="mx-auto max-w-2xl text-center">
                    <span class="section-eyebrow reveal">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M12 3v2m0 14v2M3 12h2m14 0h2M5.6 5.6l1.4 1.4m10 10 1.4 1.4m0-12.8-1.4 1.4m-10 10L5.6 18.4"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="2" />
                        </svg>
                        Built for everyday weather
                    </span>
                    <h2 class="reveal reveal-delay-1 mt-5 text-3xl font-extrabold tracking-tight sm:text-4xl">
                        Everything you need, nothing you don't
                    </h2>
                    <p class="reveal reveal-delay-2 mt-4 text-blue-100/75">
                        A focused set of tools that make checking the weather fast, private, and genuinely pleasant.
                    </p>
                </div>

                <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <article class="feature-card reveal" data-feature>
                        <div class="feature-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8" />
                                <path d="M3 12h18M12 3c2.5 2.6 3.8 5.7 3.8 9S14.5 18.4 12 21c-2.5-2.6-3.8-5.7-3.8-9S9.5 5.6 12 3Z"
                                    stroke="currentColor" stroke-width="1.8" />
                            </svg>
                        </div>
                        <h3 class="mt-5 text-lg font-bold">Global city search</h3>
                        <p class="mt-2 text-sm leading-relaxed text-blue-100/70">
                            From Lagos to London to Tokyo. Find current conditions for hundreds of thousands of cities
                            with a single search.
                        </p>
                    </article>

                    <article class="feature-card reveal reveal-delay-1" data-feature>
                        <div class="feature-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M14 14.8V5a2 2 0 1 0-4 0v9.8a4 4 0 1 0 4 0Z" stroke="currentColor"
                                    stroke-width="1.8" stroke-linejoin="round" />
                                <path d="M12 9v6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                            </svg>
                        </div>
                        <h3 class="mt-5 text-lg font-bold">Live conditions</h3>
                        <p class="mt-2 text-sm leading-relaxed text-blue-100/70">
                            Temperature, humidity, wind, UV and feels-like values, presented the moment you need them.
                        </p>
                    </article>

                    <article class="feature-card reveal reveal-delay-2" data-feature>
                        <div class="feature-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <rect x="4" y="10" width="16" height="10" rx="2.5" stroke="currentColor"
                                    stroke-width="1.8" />
                                <path d="M8 10V7a4 4 0 1 1 8 0v3" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" />
                                <circle cx="12" cy="15" r="1.6" fill="currentColor" />
                            </svg>
                        </div>
                        <h3 class="mt-5 text-lg font-bold">Private history</h3>
                        <p class="mt-2 text-sm leading-relaxed text-blue-100/70">
                            Your searches are tied to your account and visible only to you. Revisit a city without
                            retyping it.
                        </p>
                    </article>

                    <article class="feature-card reveal" data-feature>
                        <div class="feature-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M13 2 4.5 13.5H11l-1 8.5L19.5 10H13l1-8Z" stroke="currentColor"
                                    stroke-width="1.8" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <h3 class="mt-5 text-lg font-bold">Fast by design</h3>
                        <p class="mt-2 text-sm leading-relaxed text-blue-100/70">
                            Forecasts are cached for ten minutes, so repeat lookups feel instant while staying current.
                        </p>
                    </article>

                    <article class="feature-card reveal reveal-delay-1" data-feature>
                        <div class="feature-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <rect x="3" y="4" width="13" height="10" rx="1.8" stroke="currentColor"
                                    stroke-width="1.8" />
                                <rect x="16" y="9" width="5" height="11" rx="1.6" stroke="currentColor"
                                    stroke-width="1.8" />
                                <path d="M6 18h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                            </svg>
                        </div>
                        <h3 class="mt-5 text-lg font-bold">Every screen</h3>
                        <p class="mt-2 text-sm leading-relaxed text-blue-100/70">
                            A responsive layout that is just as readable on a phone in the sun as on a desktop at night.
                        </p>
                    </article>

                    <article class="feature-card reveal reveal-delay-2" data-feature>
                        <div class="feature-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M3 12h3l2-5 3 10 2.5-7 2 4H21" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <h3 class="mt-5 text-lg font-bold">Reliable API</h3>
                        <p class="mt-2 text-sm leading-relaxed text-blue-100/70">
                            A health endpoint and graceful error handling keep the experience steady when the weather
                            service hiccups.
                        </p>
                    </article>
                </div>
            </section>

            {{-- How it works --}}
            <section id="how-it-works" class="relative mx-auto max-w-7xl px-5 pb-20 sm:px-8 lg:pb-28">
                <div class="mx-auto max-w-2xl text-center">
                    <span class="section-eyebrow reveal">How it works</span>
                    <h2 class="reveal reveal-delay-1 mt-5 text-3xl font-extrabold tracking-tight sm:text-4xl">
                        Three steps to a better forecast
                    </h2>
                </div>

                <div class="relative mt-14 grid gap-8 md:grid-cols-3">
                    <div class="step-line hidden md:block" aria-hidden="true"></div>

                    <div class="reveal text-center">
                        <div class="step-number mx-auto">1</div>
                        <h3 class="mt-5 text-lg font-bold">Create your account</h3>
                        <p class="mx-auto mt-2 max-w-xs text-sm leading-relaxed text-blue-100/70">
                            Sign up in under a minute. No credit card, no clutter, no noise.
                        </p>
                    </div>

                    <div class="reveal reveal-delay-1 text-center">
                        <div class="step-number mx-auto">2</div>
                        <h3 class="mt-5 text-lg font-bold">Search any city</h3>
                        <p class="mx-auto mt-2 max-w-xs text-sm leading-relaxed text-blue-100/70">
                            Type a name and get current conditions backed by a live weather API.
                        </p>
                    </div>

                    <div class="reveal reveal-delay-2 text-center">
                        <div class="step-number mx-auto">3</div>
                        <h3 class="mt-5 text-lg font-bold">Revisit in one tap</h3>
                        <p class="mx-auto mt-2 max-w-xs text-sm leading-relaxed text-blue-100/70">
                            Your private history keeps recent cities close, so tomorrow's check takes seconds.
                        </p>
                    </div>
                </div>
            </section>

            {{-- FAQ --}}
            <section id="faq" class="mx-auto max-w-4xl px-5 pb-20 sm:px-8 lg:pb-28">
                <div class="text-center">
                    <span class="section-eyebrow reveal">Good to know</span>
                    <h2 class="reveal reveal-delay-1 mt-5 text-3xl font-extrabold tracking-tight sm:text-4xl">
                        Frequently asked questions
                    </h2>
                </div>

                <div class="mt-10 space-y-3">
                    <details class="glass reveal group rounded-2xl px-5 py-4" open>
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold">
                            Is the weather data live?
                            <span class="text-sky-300 transition-transform duration-300 group-open:rotate-45" aria-hidden="true">+</span>
                        </summary>
                        <p class="mt-3 text-sm leading-relaxed text-blue-100/70">
                            Yes. Forecasts are fetched from a live weather service and cached for ten minutes to keep
                            the app fast. Sign in and search a city to see current conditions.
                        </p>
                    </details>

                    <details class="glass reveal reveal-delay-1 group rounded-2xl px-5 py-4">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold">
                            Who can see my search history?
                            <span class="text-sky-300 transition-transform duration-300 group-open:rotate-45" aria-hidden="true">+</span>
                        </summary>
                        <p class="mt-3 text-sm leading-relaxed text-blue-100/70">
                            Only you. History is stored against your account and is never shown to other users.
                        </p>
                    </details>

                    <details class="glass reveal reveal-delay-2 group rounded-2xl px-5 py-4">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold">
                            Do I need an account to look around?
                            <span class="text-sky-300 transition-transform duration-300 group-open:rotate-45" aria-hidden="true">+</span>
                        </summary>
                        <p class="mt-3 text-sm leading-relaxed text-blue-100/70">
                            You can browse this page freely. Creating a free account unlocks city search and your
                            private history.
                        </p>
                    </details>

                    <details class="glass reveal reveal-delay-3 group rounded-2xl px-5 py-4">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold">
                            Which cities are supported?
                            <span class="text-sky-300 transition-transform duration-300 group-open:rotate-45" aria-hidden="true">+</span>
                        </summary>
                        <p class="mt-3 text-sm leading-relaxed text-blue-100/70">
                            Search covers hundreds of thousands of cities worldwide, from major capitals to smaller
                            towns.
                        </p>
                    </details>
                </div>
            </section>

            {{-- CTA --}}
            <section class="mx-auto max-w-7xl px-5 pb-20 sm:px-8 lg:pb-28">
                <div class="cta-panel reveal px-6 py-14 text-center sm:px-12 lg:py-20">
                    <div class="relative z-10 mx-auto max-w-2xl">
                        <h2 class="text-3xl font-extrabold tracking-tight sm:text-4xl">
                            Step outside prepared.
                        </h2>
                        <p class="mx-auto mt-4 max-w-xl text-blue-100/80">
                            Join and get a clean, private weather dashboard that works the moment you open it.
                        </p>
                        <div class="mt-8 flex flex-wrap justify-center gap-3">
                            @auth
                                <a href="{{ url('/home') }}" class="btn btn--primary">Open your dashboard</a>
                            @else
                                <a href="{{ route('register') }}" class="btn btn--primary">
                                    Create free account
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M5 12h14m-5-5 5 5-5 5" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </a>
                                <a href="{{ route('login') }}" class="btn btn--ghost">I already have an account</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </section>
        </main>

        {{-- Footer --}}
        <footer class="border-t border-white/10">
            <div class="mx-auto flex max-w-7xl flex-col gap-8 px-5 py-10 sm:px-8 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <a href="{{ url('/') }}" class="flex items-center gap-3">
                        <span class="brand-mark !h-9 !w-9 !rounded-lg">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle cx="9" cy="9" r="3.2" fill="#fde68a" />
                                <path d="M6.5 18a3.5 3.5 0 0 1-.2-7 5 5 0 0 1 9.6-.8A3.9 3.9 0 0 1 18 18H6.5Z"
                                    fill="#fff" />
                            </svg>
                        </span>
                        <span class="font-extrabold tracking-tight">{{ config('app.name', 'Weather App') }}</span>
                    </a>
                    <p class="mt-3 max-w-sm text-sm text-blue-100/60">
                        A focused weather app with Live forecasts, private history and zero
                        clutter.
                    </p>
                </div>

                <div class="flex flex-wrap gap-x-10 gap-y-6 text-sm">
                    <div class="space-y-2">
                        <p class="text-xs font-semibold uppercase tracking-wider text-blue-100/50">Product</p>
                        <a class="footer-link block" href="#forecast">Forecast</a>
                        <a class="footer-link block" href="#features">Features</a>
                        <a class="footer-link block" href="#how-it-works">How it works</a>
                    </div>
                    <div class="space-y-2">
                        <p class="text-xs font-semibold uppercase tracking-wider text-blue-100/50">Account</p>
                        @auth
                            <a class="footer-link block" href="{{ url('/home') }}">Dashboard</a>
                        @else
                            <a class="footer-link block" href="{{ route('login') }}">Sign in</a>
                            <a class="footer-link block" href="{{ route('register') }}">Create account</a>
                        @endauth
                    </div>
                    <div class="space-y-2">
                        <p class="text-xs font-semibold uppercase tracking-wider text-blue-100/50">Status</p>
                        <a class="footer-link block" href="{{ url('/health') }}">API health</a>
                        <span class="flex items-center gap-2 text-blue-100/60">
                            <span class="pulse-dot"></span> All systems normal
                        </span>
                    </div>
                </div>
            </div>

            <div class="border-t border-white/10">
                <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-5 py-5 text-xs text-blue-100/50 sm:flex-row sm:px-8">
                    <p><center>&copy; <span data-year>{{ date('Y') }}</span> {{ config('app.name', 'Weather App') }}. All rights reserved.</center></p>
                </div>
            </div>
        </footer>
    </div>
</body>

</html>
