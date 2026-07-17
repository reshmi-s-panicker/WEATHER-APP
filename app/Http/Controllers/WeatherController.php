<?php

namespace App\Http\Controllers;

use App\Http\Requests\WeatherSearchRequest;
use App\Services\WeatherService;
use Exception;

class WeatherController extends Controller
{
    public function __construct(protected WeatherService $weatherService)
    {
    }

    public function index()
    {
        return view('weather.index');
    }

    public function search(WeatherSearchRequest $request)
    {
        $city = $request->validated('city');

        try {
            $current  = $this->weatherService->getCurrentWeather($city);
            $forecastRaw = $this->weatherService->getForecast($city);
            $forecast = $this->weatherService->getDailyForecast($forecastRaw);

            return view('weather.index', compact('current', 'forecast', 'city'));
        } catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
}