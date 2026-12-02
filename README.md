# Weather App (Laravel)

A small Laravel web application that lets authenticated users search for the
current weather in any city and keeps a per-user history of their searches.
Weather data comes from the [OpenWeatherMap](https://openweathermap.org/api)
Current Weather API.

## Features

- Register / login with the Laravel UI authentication scaffolding
- Search current weather by city name
- Displays temperature (avg / min / max), condition and icon, humidity, wind,
  pressure, cloud cover, rain and country
- Every successful search is stored in a `search_history` table (JSON snapshot)
- Per-user search history page, newest first
- Friendly error messages for unknown cities and service failures

## Tech stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.0+, Laravel 9 |
| Auth | `laravel/ui` (Blade scaffolding), Laravel Sanctum |
| HTTP client | Laravel HTTP client (Guzzle under the hood) |
| Database | MySQL (Eloquent) |
| Views | Blade + Tailwind CSS |
| Build tool | Vite 4 (Tailwind, Sass, Vue 3 scaffold) |
| Testing | PHPUnit |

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

The weather tests fake the OpenWeatherMap HTTP responses, so they do not call
the real API.

## Docker

A `Dockerfile` is included (`php:8.2-apache` with `pdo_mysql` and Apache
`mod_rewrite`, serving `public/` as the document root). Build and run it with
the database and `OPENWEATHERMAP_API_KEY` environment variables configured.
