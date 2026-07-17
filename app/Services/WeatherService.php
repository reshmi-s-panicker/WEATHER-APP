<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WeatherService
{
    protected $apiKey;
    protected $baseUrl;

    public function __construct()
    {
        $this->apiKey = env('WEATHER_API_KEY');
        $this->baseUrl = 'https://api.openweathermap.org/data/2.5';
    }

    public function getCurrentWeather($city)
    {
        $response = Http::get($this->baseUrl . '/weather', [
            'q' => $city,
            'appid' => $this->apiKey,
            'units' => 'metric',
        ]);

        if ($response->failed()) {
            throw new \Exception('Unable to fetch weather data.');
        }

        return $response->json();
    }

    public function getForecast($city)
    {
        $response = Http::get($this->baseUrl . '/forecast', [
            'q' => $city,
            'appid' => $this->apiKey,
            'units' => 'metric',
        ]);

        if ($response->failed()) {
            throw new \Exception('Unable to fetch forecast.');
        }

        return $response->json();
    }

    public function getDailyForecast($forecastData)
    {
        $dailyForecast = [];

        if (!isset($forecastData['list'])) {
            return [];
        }

        foreach ($forecastData['list'] as $item) {
            if (strpos($item['dt_txt'], '12:00:00') !== false) {
                $dailyForecast[] = [
                    'date' => substr($item['dt_txt'], 0, 10),
                    'temp' => $item['main']['temp'],
                    'condition' => $item['weather'][0]['main'],
                    'icon' => $item['weather'][0]['icon'],
                    'humidity' => $item['main']['humidity'],
                    'wind' => $item['wind']['speed'],
                ];
            }
        }

        return array_slice($dailyForecast, 0, 5);
    }
}