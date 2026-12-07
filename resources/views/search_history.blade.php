<x-page-layout variant="dusk" title="Search History — {{ config('app.name', 'Weather App') }}">
    <x-slot:header>
        @include('partials.app-header')
    </x-slot:header>

    <div class="mx-auto w-full max-w-4xl px-4 py-10 sm:px-6 lg:py-16">
        <div class="reveal is-visible flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="section-eyebrow">Your trail</span>
                <h1 class="mt-5 text-3xl font-extrabold tracking-tight sm:text-4xl">Search history</h1>
                <p class="mt-3 max-w-xl text-sm leading-relaxed text-blue-100/70">
                    Every city you have looked up, kept private to your account and ready to revisit.
                </p>
            </div>

            <a href="{{ route('home') }}" class="btn btn--ghost shrink-0 !px-5 !py-2.5 text-sm">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M19 12H5m5 5-5-5 5-5" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                Back to dashboard
            </a>
        </div>

        @if ($searchHistory->isEmpty())
            <div class="glass reveal reveal-delay-1 is-visible mt-10 rounded-3xl px-6 py-16 text-center">
                <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-white/10 text-3xl" aria-hidden="true">
                    🌙
                </div>
                <h2 class="mt-5 text-xl font-bold">No searches yet</h2>
                <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-blue-100/65">
                    Search for a city from your dashboard and it will appear here the next time you need it.
                </p>
                <a href="{{ route('home') }}" class="btn btn--primary mt-6 !px-5 !py-2.5 text-sm">Find a city</a>
            </div>
        @else
            <div class="mt-10 grid gap-5">
                @foreach ($searchHistory as $index => $history)
                    <article class="glass reveal is-visible rounded-3xl p-5 sm:p-6" style="transition-delay: {{ min($index, 5) * 0.06 }}s">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div class="flex items-start gap-4">
                                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-sky-400/35 to-indigo-500/35 text-xl"
                                    aria-hidden="true">
                                    🌤️
                                </span>
                                <div>
                                    <h2 class="text-xl font-bold leading-tight">{{ $history->location }}</h2>
                                    <p class="mt-0.5 text-sm text-blue-100/60">{{ $history->country }}</p>
                                </div>
                            </div>

                            <p class="text-xs text-blue-100/55 sm:text-right">
                                <span class="block uppercase tracking-[0.14em]">Searched</span>
                                <span class="mt-1 block text-sm text-blue-100/80">
                                    {{ \Carbon\Carbon::parse($history->searched_at)->format('d M Y, h:i A') }}
                                </span>
                            </p>
                        </div>

                        <div class="mt-5 grid grid-cols-2 gap-2 border-t border-white/10 pt-4 text-sm sm:grid-cols-3 lg:grid-cols-5">
                            <div class="weather-metric">
                                <p class="text-[0.65rem] uppercase tracking-wider text-blue-100/55">Wind</p>
                                <p class="mt-1 font-semibold">{{ $history->weather_data['wind'] }} m/s</p>
                            </div>
                            <div class="weather-metric">
                                <p class="text-[0.65rem] uppercase tracking-wider text-blue-100/55">Humidity</p>
                                <p class="mt-1 font-semibold">{{ $history->weather_data['humidity'] }}%</p>
                            </div>
                            <div class="weather-metric">
                                <p class="text-[0.65rem] uppercase tracking-wider text-blue-100/55">Pressure</p>
                                <p class="mt-1 font-semibold">{{ $history->weather_data['pressure'] }} hPa</p>
                            </div>
                            <div class="weather-metric">
                                <p class="text-[0.65rem] uppercase tracking-wider text-blue-100/55">Clouds</p>
                                <p class="mt-1 font-semibold">{{ $history->weather_data['clouds'] }}%</p>
                            </div>
                            <div class="weather-metric col-span-2 sm:col-span-1">
                                <p class="text-[0.65rem] uppercase tracking-wider text-blue-100/55">Temp</p>
                                <p class="mt-1 font-semibold">{{ $history->weather_data['temp_avg'] }} °C</p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</x-page-layout>
