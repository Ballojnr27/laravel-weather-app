<?php

namespace App\Services\Weather;

use App\Services\Weather\Exceptions\CityNotFoundException;
use App\Services\Weather\Exceptions\WeatherProviderException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

final class OpenWeatherMapProvider implements WeatherProvider
{
    public function current(string $location): WeatherData
    {
        try {
            $response = Http::timeout(10)
                ->acceptJson()
                ->get(config('services.openweathermap.url'), [
                    'q' => $location,
                    'appid' => config('services.openweathermap.key'),
                    'units' => 'metric',
                ]);
        } catch (ConnectionException $e) {
            throw new WeatherProviderException('Could not reach the weather service.', 0, $e);
        }

        if ($response->status() === 404) {
            throw CityNotFoundException::forLocation($location);
        }

        if ($response->failed()) {
            throw new WeatherProviderException('The weather service returned an error.');
        }

        return WeatherData::fromApiResponse($response->json(), $location);
    }
}
