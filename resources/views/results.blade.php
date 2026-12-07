@php
    // The results page wears the sky that matches the forecast it is showing.
    // OpenWeatherMap icon codes: 01 clear, 02-04 clouds, 09-10 rain,
    // 11 storm, 13 snow, 50 mist. The trailing letter (d/n) is day or night.
    $variant = 'storm';

    if (isset($weatherData)) {
        $icon = $weatherData['icon'] ?? '';
        $code = substr($icon, 0, 2);
        $isNight = str_ends_with($icon, 'n');
        $description = strtolower($weatherData['description'] ?? '');

        $variant = match ($code) {
            '01' => $isNight ? 'night' : 'clear',
            '02', '03', '04' => $isNight ? 'night' : 'cloudy',
            '09', '10' => 'rain',
            '11' => 'storm',
            '13' => 'snow',
            '50' => 'mist',
            default => match (true) {
                str_contains($description, 'clear') || str_contains($description, 'sun') => 'clear',
                str_contains($description, 'snow') => 'snow',
                str_contains($description, 'rain') || str_contains($description, 'drizzle') => 'rain',
                str_contains($description, 'cloud') => 'cloudy',
                str_contains($description, 'mist') || str_contains($description, 'fog') => 'mist',
                default => 'storm',
            },
        };
    }
@endphp

<x-page-layout :variant="$variant" mainClass="flex flex-1 items-center" title="Weather Results — {{ config('app.name', 'Weather App') }}">
    <x-slot:header>
        @include('partials.app-header')
    </x-slot:header>

    <div class="mx-auto flex w-full max-w-2xl flex-col items-center px-4 py-10 sm:px-6 lg:py-16">
        <div class="glass-strong reveal is-visible w-full rounded-[1.75rem] p-6 sm:p-8">
            @if (isset($error))
                <div class="text-center">
                    <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-rose-500/20 text-3xl"
                        aria-hidden="true">
                        ⛈️
                    </div>
                    <h1 class="mt-5 text-2xl font-extrabold tracking-tight">Forecast unavailable</h1>
                    <p class="mx-auto mt-3 max-w-sm text-sm leading-relaxed text-blue-100/75">{{ $error }}</p>
                    <a href="{{ route('home') }}" class="btn btn--primary mt-7">Try another city</a>
                </div>
            @elseif (isset($weatherData))
                <div class="text-center">
                    <span class="section-eyebrow">
                        <span class="pulse-dot"></span>
                        Current conditions
                    </span>
                    <h1 class="mt-4 text-2xl font-extrabold tracking-tight sm:text-3xl">
                        {{ $location }}, {{ $weatherData['country'] }}
                    </h1>
                    <p class="mt-1 text-sm text-blue-100/60">{{ \Carbon\Carbon::now()->format('l, F jS, Y') }}</p>
                </div>

                <div class="mt-7 flex flex-col items-center justify-between gap-5 sm:flex-row">
                    <div class="text-center sm:text-left">
                        <p class="weather-temp">{{ $weatherData['temp_avg'] }}°C</p>
                        <p class="mt-1 text-lg capitalize text-blue-100/80">{{ $weatherData['description'] }}</p>
                    </div>

                    @if (!empty($weatherData['icon']))
                        <img src="https://openweathermap.org/img/wn/{{ $weatherData['icon'] }}@4x.png"
                            alt="{{ $weatherData['description'] }}"
                            class="h-24 w-24 drop-shadow-[0_18px_30px_rgba(2,6,23,0.55)]">
                    @endif
                </div>

                <div class="mt-7 grid grid-cols-2 gap-3">
                    <div class="weather-metric">
                        <p class="text-[0.65rem] uppercase tracking-wider text-blue-100/55">Humidity</p>
                        <p class="mt-1 text-lg font-bold">{{ $weatherData['humidity'] }}%</p>
                    </div>
                    <div class="weather-metric">
                        <p class="text-[0.65rem] uppercase tracking-wider text-blue-100/55">Wind</p>
                        <p class="mt-1 text-lg font-bold">{{ $weatherData['wind'] }} km/h</p>
                    </div>
                </div>

                <div class="mt-5 space-y-2 border-t border-white/10 pt-5 text-sm">
                    <p class="flex items-center justify-between gap-4">
                        <span class="text-blue-100/60">Min / Max</span>
                        <span class="font-semibold">{{ $weatherData['temp_min'] }}°C / {{ $weatherData['temp_max'] }}°C</span>
                    </p>
                    <p class="flex items-center justify-between gap-4">
                        <span class="text-blue-100/60">Pressure</span>
                        <span class="font-semibold">{{ $weatherData['pressure'] }} hPa</span>
                    </p>
                    <p class="flex items-center justify-between gap-4">
                        <span class="text-blue-100/60">Cloud coverage</span>
                        <span class="font-semibold">{{ $weatherData['clouds'] }}%</span>
                    </p>
                    <p class="flex items-center justify-between gap-4">
                        <span class="text-blue-100/60">Rain (last 1h)</span>
                        <span class="font-semibold">{{ $weatherData['rain'] }}</span>
                    </p>
                </div>
            @else
                <p class="text-center text-sm text-blue-100/75">
                    Weather data is unavailable. Please try again.
                </p>
            @endif
        </div>

        <div class="mt-5 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('home') }}" class="btn btn--ghost !px-5 !py-2.5 text-sm">Search another city</a>
            <a href="{{ route('history') }}" class="btn btn--ghost !px-5 !py-2.5 text-sm">View history</a>
        </div>
    </div>
</x-page-layout>
