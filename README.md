# Weather App (Laravel)

[![CI](https://github.com/Ballojnr27/laravel-weather-app/actions/workflows/ci.yml/badge.svg)](https://github.com/Ballojnr27/laravel-weather-app/actions/workflows/ci.yml)

A Laravel web application that lets authenticated users search for the current
weather in any city and keeps a per-user history of their searches. Weather data
comes from the [OpenWeatherMap](https://openweathermap.org/api) Current Weather
API.

## Features

- Register / login with the Laravel UI authentication scaffolding
- Search current weather by city name
- Displays temperature (avg / min / max), condition and icon, humidity, wind,
  pressure, cloud cover, rain and country
- Every successful search is stored in a `search_history` table (JSON snapshot)
- Per-user search history page, newest first
- Friendly error messages for unknown cities and service failures
- Upstream responses are **cached** to respect the provider's free-tier limits
- Weather searches are **rate limited** per user/IP
- `GET /health` endpoint for deployment health checks

## Architecture

```
WeatherController
  ├─ WeatherSearchRequest        validation
  ├─ WeatherService              caching + orchestration
  │    └─ WeatherProvider (interface)
  │         └─ OpenWeatherMapProvider   HTTP + response mapping
  │              └─ WeatherData (DTO)   typed result
  └─ SearchHistory (Eloquent)    persistence
```

The provider is bound to its interface in `AppServiceProvider`, so another
weather provider can be swapped in without touching the controller.

## Tech stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.0+, Laravel 9 |
| Auth | `laravel/ui` (Blade scaffolding), Laravel Sanctum |
| HTTP client | Laravel HTTP client (Guzzle under the hood) |
| Database | MySQL (Eloquent) |
| Views | Blade + Tailwind CSS |
| Build tool | Vite 4 (Tailwind, Sass, Vue 3 scaffold) |
| Testing | PHPUnit (feature + unit) |
| CI/CD | GitHub Actions |
| Deployment | Docker / Docker Compose |

## Requirements

- PHP 8.0.2 or newer with `pdo_mysql`
- Composer
- Node.js 16+ and npm
- MySQL
- An OpenWeatherMap API key

## Setup

```bash
# 1. Install PHP and JavaScript dependencies
composer install
npm install

# 2. Create the environment file and application key
cp .env.example .env
php artisan key:generate

# 3. Configure the database in .env (DB_* values) and add your API key
#    OPENWEATHERMAP_API_KEY=your-key-here

# 4. Create the database, then run the migrations
php artisan migrate

# 5. Build the frontend assets (or run `npm run dev` while developing)
npm run build
```

## Usage

1. Open the app and register a new account.
2. On the home screen, enter a city name and submit.
3. The results page shows the current conditions.
4. Open **Search History** to see your previous lookups.

### Caching and rate limiting

- Weather responses are cached for `OPENWEATHERMAP_CACHE_TTL` minutes
  (default `10`).
- The `/show` endpoint allows 10 searches per minute per user/IP
  (`throttle:weather-search`).

## Testing

The test suite uses a separate MySQL database named `weatherapp_testing`
(configured in `phpunit.xml`). Create it once:

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS weatherapp_testing"
```

Then run:

```bash
php artisan test
```

Weather tests fake the OpenWeatherMap HTTP responses, so they never call the
real API. Unit tests cover the caching layer.

## Deployment

### Docker Compose

`docker-compose.yml` runs the app (Apache + PHP 8.2) and MySQL. The container
entrypoint caches config/views, waits for the database and runs migrations.

```bash
# .env must contain APP_KEY and OPENWEATHERMAP_API_KEY
docker compose up -d --build
```

The app is then available at <http://localhost:8000> and the health check at
<http://localhost:8000/health>.

### CI

`.github/workflows/ci.yml` runs on every push and pull request:

1. Installs Composer and npm dependencies
2. Builds the frontend assets
3. Checks code style with Laravel Pint
4. Runs the full test suite against a MySQL service

## Project layout

```
app/
  Http/Controllers/WeatherController.php
  Http/Requests/WeatherSearchRequest.php
  Services/Weather/
    WeatherProvider.php          interface
    OpenWeatherMapProvider.php   implementation
    WeatherService.php           caching + orchestration
    WeatherData.php              DTO
    Exceptions/
  Models/SearchHistory.php
docker/
  entrypoint.sh
routes/web.php
tests/Feature/WeatherTest.php
tests/Unit/WeatherServiceTest.php
```
