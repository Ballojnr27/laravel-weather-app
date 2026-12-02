<?php

namespace App\Http\Controllers;

use App\Http\Requests\WeatherSearchRequest;
use App\Models\SearchHistory;
use App\Services\Weather\Exceptions\CityNotFoundException;
use App\Services\Weather\Exceptions\WeatherProviderException;
use App\Services\Weather\WeatherService;
use Illuminate\Support\Facades\Auth;

class WeatherController extends Controller
{
    public function __construct(private readonly WeatherService $weather)
    {
    }

    /**
     * The weather search lives on the home screen, so redirect there.
     */
    public function index()
    {
        return redirect()->route('home');
    }

    public function getWeatherData(WeatherSearchRequest $request)
    {
        $location = $request->validated()['location'];

        try {
            $weather = $this->weather->current($location);
        } catch (CityNotFoundException) {
            return view('results', [
                'error' => 'Location not found. Please enter a valid city name.',
                'location' => $location,
            ]);
        } catch (WeatherProviderException) {
            return view('results', [
                'error' => 'An error occurred while fetching the weather data. Please try again later.',
                'location' => $location,
            ]);
        }

        // Save the search data to the database
        SearchHistory::create([
            'user_id' => Auth::id(),
            'location' => $location,
            'country' => $weather->country,
            'weather_data' => $weather->toArray(),
            'searched_at' => now(),
        ]);

        return view('results', [
            'weatherData' => $weather->toArray(),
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
