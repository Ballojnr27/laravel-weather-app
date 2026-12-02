<?php

namespace App\Services\Weather\Exceptions;

use RuntimeException;

class CityNotFoundException extends RuntimeException
{
    public static function forLocation(string $location): self
    {
        return new self("No weather data found for [{$location}].");
    }
}
