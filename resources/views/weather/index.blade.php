<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather App</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f7fb;
        }
        .weather-card{
            border-radius:15px;
            box-shadow:0 5px 15px rgba(0,0,0,.1);
        }
        .forecast-card{
            border-radius:12px;
            box-shadow:0 3px 10px rgba(0,0,0,.08);
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card weather-card">

                <div class="card-body">

                    <h2 class="text-center mb-4">
                        🌤 Weather App
                    </h2>

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('weather.search') }}" method="POST">
                        @csrf

                        <div class="input-group mb-3">

                            <input
                                type="text"
                                class="form-control"
                                name="city"
                                placeholder="Enter City Name"
                                value="{{ old('city') }}"
                                required>

                            <button class="btn btn-primary">
                                Search
                            </button>

                        </div>
                    </form>

                    @isset($current)

                    <hr>

                    <h3 class="text-center">

                        {{ $current['name'] }},
                        {{ $current['sys']['country'] }}

                    </h3>

                    <div class="text-center">

                        <img
                        src="https://openweathermap.org/img/wn/{{ $current['weather'][0]['icon'] }}@2x.png">

                        <h1>
                            {{ round($current['main']['temp']) }}°C
                        </h1>

                        <h4>
                            {{ $current['weather'][0]['main'] }}
                        </h4>

                    </div>

                    <div class="row mt-4">

                        <div class="col-md-4 text-center">
                            <h5>Humidity</h5>
                            <p>{{ $current['main']['humidity'] }}%</p>
                        </div>

                        <div class="col-md-4 text-center">
                            <h5>Wind Speed</h5>
                            <p>{{ $current['wind']['speed'] }} m/s</p>
                        </div>

                        <div class="col-md-4 text-center">
                            <h5>Feels Like</h5>
                            <p>{{ round($current['main']['feels_like']) }}°C</p>
                        </div>

                    </div>

                    @endisset

                </div>

            </div>

        </div>

    </div>

    @isset($forecast)

    <div class="row mt-5">

        <h3 class="text-center mb-4">
            5 Day Forecast
        </h3>

        @foreach($forecast as $day)

        <div class="col-md-2 mb-3">

            <div class="card forecast-card">

                <div class="card-body text-center">

                    <h6>
                        {{ \Carbon\Carbon::parse($day['date'])->format('D') }}
                    </h6>

                    <img
                    src="https://openweathermap.org/img/wn/{{ $day['icon'] }}.png">

                    <h5>
                        {{ round($day['temp']) }}°C
                    </h5>

                    <small>
                        {{ $day['condition'] }}
                    </small>

                    <hr>

                    <small>
                        💧 {{ $day['humidity'] }}%
                    </small>

                    <br>

                    <small>
                        🌬 {{ $day['wind'] }} m/s
                    </small>

                </div>

            </div>

        </div>

        @endforeach

    </div>

    @endisset

</div>

</body>
</html>