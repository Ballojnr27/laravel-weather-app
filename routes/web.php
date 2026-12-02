<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\WeatherController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/run-migrations', function () {
    if (! App::isLocal()) {
        abort(403);
    }
    Artisan::call('migrate', ['--force' => true]);

    return '✅ Migrations ran successfully!';
});

Route::get('/', function () {
    return view('welcome');
});

Route::get('/health', function () {
    try {
        DB::select('select 1');

        return response()->json(['status' => 'ok', 'database' => 'up']);
    } catch (\Throwable $e) {
        return response()->json(['status' => 'error', 'database' => 'down'], 503);
    }
});

Route::get('/search-history', [WeatherController::class, 'viewSearchHistory'])->name('history')->middleware('auth');

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home')->middleware('auth');
Route::get('/weather', [WeatherController::class, 'index'])->middleware('auth');
Route::get('/show', [WeatherController::class, 'getWeatherData'])->name('show')->middleware(['auth', 'throttle:weather-search']);
