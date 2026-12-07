<x-page-layout variant="clear" mainClass="flex flex-1 items-center" title="Dashboard — {{ config('app.name', 'Weather App') }}">
    <x-slot:header>
        @include('partials.app-header')
    </x-slot:header>

    <div class="mx-auto flex w-full max-w-3xl flex-col items-center px-4 py-12 sm:px-6 lg:py-20">
        <div class="glass-strong reveal is-visible w-full rounded-[1.75rem] p-6 sm:p-10">
            <div class="text-center">
                <span class="section-eyebrow">
                    <span class="pulse-dot"></span>
                    Live forecast
                </span>

                <h1 class="mt-5 text-3xl font-extrabold tracking-tight sm:text-4xl">
                    Welcome back, <span class="text-gradient">{{ Auth::user()->name }}</span>
                </h1>
                <p class="mx-auto mt-3 max-w-md text-sm leading-relaxed text-blue-100/75">
                    Search any city on earth for current conditions, then revisit it any time from your private history.
                </p>
            </div>

            <form action="{{ route('show') }}" method="GET" class="mt-8">
                <label for="location" class="sr-only">City name</label>
                <div class="flex items-center gap-2 rounded-full border border-white/25 bg-slate-950/35 p-2 pl-5 transition focus-within:border-sky-300/70 focus-within:shadow-[0_0_0_3px_rgba(56,189,248,0.2)]">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true" class="shrink-0 text-blue-100/60">
                        <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2" />
                        <path d="m16.5 16.5 4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                    </svg>
                    <input
                        id="location"
                        type="text"
                        name="location"
                        placeholder="Enter a city, e.g. Lagos"
                        required
                        autocomplete="off"
                        class="min-w-0 flex-1 bg-transparent py-2 text-white placeholder-blue-100/50 focus:outline-none"
                    >
                    <button type="submit" class="btn btn--primary shrink-0 !px-5 !py-2.5 text-sm">
                        Search
                    </button>
                </div>
            </form>

            <div class="mt-8 grid gap-3 border-t border-white/10 pt-6 sm:grid-cols-3">
                <a href="{{ route('history') }}" class="feature-card group !rounded-2xl !p-4 transition hover:!translate-y-0">
                    <p class="text-[0.65rem] font-semibold uppercase tracking-[0.16em] text-blue-100/55">Private history</p>
                    <p class="mt-2 flex items-center justify-between text-sm font-semibold">
                        Past searches
                        <span class="text-sky-300 transition group-hover:translate-x-1" aria-hidden="true">→</span>
                    </p>
                </a>

                <div class="feature-card !rounded-2xl !p-4">
                    <p class="text-[0.65rem] font-semibold uppercase tracking-[0.16em] text-blue-100/55">Cached for</p>
                    <p class="mt-2 text-sm font-semibold">10 minutes</p>
                </div>

                <div class="feature-card !rounded-2xl !p-4">
                    <p class="text-[0.65rem] font-semibold uppercase tracking-[0.16em] text-blue-100/55">Coverage</p>
                    <p class="mt-2 text-sm font-semibold">200,000+ cities</p>
                </div>
            </div>
        </div>

        <p class="mt-5 text-center text-xs text-blue-100/50">
            Forecasts are pulled live and cached briefly so repeat searches stay instant.
        </p>
    </div>
</x-page-layout>
