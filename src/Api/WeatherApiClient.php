<?php

namespace App\Api;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class WeatherApiClient
{
    private Client $client;
    private string $apiUrl;

    public function __construct(string $apiUrl)
    {
        $this->client = new Client();
        $this->apiUrl = $apiUrl;
    }

    public function getForecast(float $latitude, float $longitude, int $days, string $temperatureUnit): ?array
    {
        $params = [
            'query' => [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'daily' => 'weathercode,temperature_2m_max,temperature_2m_min',
                'forecast_days' => $days,
                'temperature_unit' => $temperatureUnit,
                'timezone' => 'auto', 
            ],
        ];

        try {
            $response = $this->client->request('GET', $this->apiUrl, $params);
            return json_decode($response->getBody()->getContents(), true);
        } catch (GuzzleException $e) {
            // В реальному додатку тут варто логувати помилку
            return null;
        }
    }
}