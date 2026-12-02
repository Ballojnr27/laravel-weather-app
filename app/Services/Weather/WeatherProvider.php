<?php

namespace App\Services\Weather;

use App\Services\Weather\Exceptions\CityNotFoundException;
use App\Services\Weather\Exceptions\WeatherProviderException;

interface WeatherProvider
{
    /**
     * Fetch the current weather for a location.
     *
     * @throws CityNotFoundException
     * @throws WeatherProviderException
     */
    public function current(string $location): WeatherData;
}
