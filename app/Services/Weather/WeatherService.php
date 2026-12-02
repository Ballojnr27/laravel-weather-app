<?php

namespace App\Services\Weather;

use Illuminate\Support\Facades\Cache;

final class WeatherService
{
    public function __construct(private readonly WeatherProvider $provider)
    {
    }

    /**
     * Fetch the current weather, using the cache to avoid hammering the
     * upstream provider (and its free-tier rate limit).
     */
    public function current(string $location): WeatherData
    {
        $location = trim($location);
        $cacheKey = 'weather:'.mb_strtolower($location);
        $ttl = (int) config('services.openweathermap.cache_ttl', 10);

        return Cache::remember($cacheKey, now()->addMinutes($ttl), function () use ($location) {
            return $this->provider->current($location);
        });
    }
}
