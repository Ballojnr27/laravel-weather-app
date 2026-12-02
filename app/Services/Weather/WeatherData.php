<?php

namespace App\Services\Weather;

final class WeatherData
{
    public function __construct(
        public readonly string $location,
        public readonly string $country,
        public readonly string $description,
        public readonly ?string $icon,
        public readonly int|float|string $tempAvg,
        public readonly int|float|string $tempMin,
        public readonly int|float|string $tempMax,
        public readonly int|float|string $humidity,
        public readonly int|float|string $wind,
        public readonly int|float|string $pressure,
        public readonly int|float|string $clouds,
        public readonly int|float|string $rain,
    ) {
    }

    /**
     * Build a DTO from the raw OpenWeatherMap response.
     */
    public static function fromApiResponse(array $data, string $location): self
    {
        return new self(
            location: $location,
            country: $data['sys']['country'] ?? 'N/A',
            description: $data['weather'][0]['description'] ?? 'N/A',
            icon: $data['weather'][0]['icon'] ?? null,
            tempAvg: $data['main']['temp'] ?? 'N/A',
            tempMin: $data['main']['temp_min'] ?? 'N/A',
            tempMax: $data['main']['temp_max'] ?? 'N/A',
            humidity: $data['main']['humidity'] ?? 'N/A',
            wind: $data['wind']['speed'] ?? 'N/A',
            pressure: $data['main']['pressure'] ?? 'N/A',
            clouds: $data['clouds']['all'] ?? 'N/A',
            rain: $data['rain']['1h'] ?? 'No rain',
        );
    }

    /**
     * Shape used by the Blade views and persisted in search_history.weather_data.
     */
    public function toArray(): array
    {
        return [
            'wind' => $this->wind,
            'humidity' => $this->humidity,
            'clouds' => $this->clouds,
            'country' => $this->country,
            'pressure' => $this->pressure,
            'temp_min' => $this->tempMin,
            'temp_max' => $this->tempMax,
            'temp_avg' => $this->tempAvg,
            'description' => $this->description,
            'icon' => $this->icon,
            'rain' => $this->rain,
        ];
    }
}
