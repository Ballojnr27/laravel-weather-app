<?php

namespace App\Http\Controllers;

use App\Models\SearchHistory;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class WeatherController extends Controller
{
    /**
     * The weather search lives on the home screen, so redirect there.
     */
    public function index()
    {
        return redirect()->route('home');
    }

    public function getWeatherData(Request $request)
    {
        $validated = $request->validate([
            'location' => ['required', 'string', 'max:100'],
        ]);

        $location = $validated['location'];

        try {
            $response = Http::timeout(10)
                ->acceptJson()
                ->get('https://api.openweathermap.org/data/2.5/weather', [
                    'q' => $location,
                    'appid' => config('services.openweathermap.key'),
                    'units' => 'metric',
                ]);
        } catch (ConnectionException $e) {
            return view('results', [
                'error' => 'Could not reach the weather service. Please try again later.',
                'location' => $location,
            ]);
        }

        if ($response->status() === 404) {
            return view('results', [
                'error' => 'Location not found. Please enter a valid city name.',
                'location' => $location,
            ]);
        }

        if ($response->failed()) {
            return view('results', [
                'error' => 'An error occurred while fetching the weather data. Please try again later.',
                'location' => $location,
            ]);
        }

        $data = $response->json();

        // Extract weather data
        $weatherData = [
            'wind' => $data['wind']['speed'] ?? 'N/A',
            'humidity' => $data['main']['humidity'] ?? 'N/A',
            'clouds' => $data['clouds']['all'] ?? 'N/A',
            'country' => $data['sys']['country'] ?? 'N/A',
            'pressure' => $data['main']['pressure'] ?? 'N/A',
            'temp_min' => $data['main']['temp_min'] ?? 'N/A',
            'temp_max' => $data['main']['temp_max'] ?? 'N/A',
            'temp_avg' => $data['main']['temp'] ?? 'N/A',
            'description' => $data['weather'][0]['description'] ?? 'N/A',
            'icon' => $data['weather'][0]['icon'] ?? null,
            'rain' => $data['rain']['1h'] ?? 'No rain',
        ];

        // Save the search data to the database
        SearchHistory::create([
            'user_id' => Auth::id(),
            'location' => $location,
            'country' => $weatherData['country'],
            'weather_data' => $weatherData,
            'searched_at' => now(),
        ]);

        return view('results', [
            'weatherData' => $weatherData,
            'location' => $location,
        ]);
    }

    public function viewSearchHistory()
    {
        // Fetch all search history data for the current user
        $searchHistory = SearchHistory::where('user_id', Auth::id())
            ->orderBy('searched_at', 'desc')
            ->get();

        return view('search_history', ['searchHistory' => $searchHistory]);
    }
}
