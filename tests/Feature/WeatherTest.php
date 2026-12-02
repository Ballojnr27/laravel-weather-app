<?php

namespace Tests\Feature;

use App\Models\SearchHistory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WeatherTest extends TestCase
{
    use RefreshDatabase;

    private function fakeWeatherResponse(): array
    {
        return [
            'weather' => [['description' => 'clear sky', 'icon' => '01d']],
            'main' => [
                'temp' => 20.5,
                'temp_min' => 18,
                'temp_max' => 22,
                'humidity' => 60,
                'pressure' => 1012,
            ],
            'wind' => ['speed' => 3.4],
            'clouds' => ['all' => 5],
            'sys' => ['country' => 'GB'],
            'rain' => ['1h' => 0.2],
        ];
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/show?location=London')->assertRedirect('/login');
    }

    public function test_authenticated_user_can_search_weather_and_it_is_saved(): void
    {
        Http::fake([
            'api.openweathermap.org/*' => Http::response($this->fakeWeatherResponse(), 200),
        ]);

        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/show?location=London');

        $response->assertOk();
        $response->assertSee('London');
        $response->assertSee('clear sky');
        $response->assertSee('60');

        $this->assertDatabaseHas('search_history', [
            'user_id' => $user->id,
            'location' => 'London',
            'country' => 'GB',
        ]);
    }

    public function test_unknown_city_shows_an_error_and_is_not_saved(): void
    {
        Http::fake([
            'api.openweathermap.org/*' => Http::response([], 404),
        ]);

        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/show?location=Nowhere');

        $response->assertOk();
        $response->assertSee('Location not found');
        $this->assertDatabaseCount('search_history', 0);
    }

    public function test_provider_failure_shows_a_friendly_error(): void
    {
        Http::fake([
            'api.openweathermap.org/*' => Http::response([], 500),
        ]);

        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/show?location=London');

        $response->assertOk();
        $response->assertSee('An error occurred while fetching the weather data');
        $this->assertDatabaseCount('search_history', 0);
    }

    public function test_weather_search_is_rate_limited(): void
    {
        Http::fake([
            'api.openweathermap.org/*' => Http::response($this->fakeWeatherResponse(), 200),
        ]);

        $user = User::factory()->create();

        for ($i = 0; $i < 10; $i++) {
            $this->actingAs($user)->get('/show?location=London')->assertOk();
        }

        $this->actingAs($user)->get('/show?location=London')->assertStatus(429);
    }

    public function test_a_location_is_required(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from('/home')
            ->get('/show')
            ->assertRedirect('/home')
            ->assertSessionHasErrors('location');
    }

    public function test_search_history_only_lists_the_authenticated_users_searches(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $weatherData = [
            'wind' => 3.4,
            'humidity' => 60,
            'clouds' => 5,
            'country' => 'GB',
            'pressure' => 1012,
            'temp_min' => 18,
            'temp_max' => 22,
            'temp_avg' => 20.5,
            'description' => 'clear sky',
            'icon' => '01d',
            'rain' => 'No rain',
        ];

        SearchHistory::create([
            'user_id' => $user->id,
            'location' => 'London',
            'country' => 'GB',
            'weather_data' => $weatherData,
            'searched_at' => now(),
        ]);

        SearchHistory::create([
            'user_id' => $other->id,
            'location' => 'Paris',
            'country' => 'FR',
            'weather_data' => $weatherData,
            'searched_at' => now(),
        ]);

        $response = $this->actingAs($user)->get('/search-history');

        $response->assertOk();
        $response->assertSee('London');
        $response->assertDontSee('Paris');
    }

    public function test_weather_index_redirects_to_home(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/weather')->assertRedirect('/home');
    }
}
