<?php

namespace Tests\Unit;

use App\Services\Weather\WeatherData;
use App\Services\Weather\WeatherProvider;
use App\Services\Weather\WeatherService;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class WeatherServiceTest extends TestCase
{
    public function test_it_caches_provider_responses(): void
    {
        Cache::flush();

        $provider = new class implements WeatherProvider
        {
            public int $calls = 0;

            public function current(string $location): WeatherData
            {
                $this->calls++;

                return new WeatherData(
                    location: $location,
                    country: 'GB',
                    description: 'clear sky',
                    icon: '01d',
                    tempAvg: 20.5,
                    tempMin: 18,
                    tempMax: 22,
                    humidity: 60,
                    wind: 3.4,
                    pressure: 1012,
                    clouds: 5,
                    rain: 'No rain',
                );
            }
        };

        $service = new WeatherService($provider);

        $first = $service->current('London');
        $second = $service->current('london');

        $this->assertSame(1, $provider->calls);
        $this->assertEquals($first, $second);
    }
}
