<?php

require_once dirname(__DIR__, 1) . '/vendor/autoload.php';

use App\Api\WeatherApiClient;
use App\Config\Config;
use App\Core\Request;
use App\Core\Response;
use App\Transformer\WeatherDataTransformer;

new Config();

$request = new Request();
$latitude = (float)$request->get('latitude', 50.45); // Київ за замовчуванням
$longitude = (float)$request->get('longitude', 30.52);
$days = (int)$request->get('days', 3);
$unit = $request->get('unit', 'celsius');

if (!$latitude || !$longitude || $days < 1 || $days > 16) {
    Response::json(['error' => 'Invalid parameters provided.'], 400);
}
if (!in_array($unit, ['celsius', 'fahrenheit'])) {
    Response::json(['error' => 'Invalid temperature unit. Use "celsius" or "fahrenheit".'], 400);
}

try {
    $apiClient = new WeatherApiClient(Config::get('OPEN_METEO_API_URL'));
    $weatherData = $apiClient->getForecast($latitude, $longitude, $days, $unit);

    if (!$weatherData) {
        Response::json(['error' => 'Could not retrieve data from weather service.'], 503);
    }

    $transformedData = WeatherDataTransformer::transform($weatherData, $unit);

    Response::json($transformedData);

} catch (Exception $e) {
    Response::json(['error' => 'An unexpected error occurred.'], 500);
}