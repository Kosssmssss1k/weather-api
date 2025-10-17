<?php

namespace App\Transformer;

class WeatherDataTransformer
{
    public static function transform(array $apiData, string $unit): array
    {
        $dailyData = $apiData['daily'];
        $transformed = [];
        
        $unitDisplay = $unit === 'celsius' ? '°C' : '°F';

        for ($i = 0; $i < count($dailyData['time']); $i++) {
            $code = $dailyData['weathercode'][$i]; // Отримуємо код WMO
            $transformed[] = [
                'date' => $dailyData['time'][$i],
                'temperature' => [
                    'max' => $dailyData['temperature_2m_max'][$i],
                    'min' => $dailyData['temperature_2m_min'][$i],
                    'unit' => $unitDisplay,
                ],
                'weather_code' => $code, // Код погоди
                'weather_description' => self::translateWeatherCode($code), // Перекладаємо самі
            ];
        }

        return [
            'location' => [
                'latitude' => $apiData['latitude'],
                'longitude' => $apiData['longitude'],
                'timezone' => $apiData['timezone'],
            ],
            'forecast' => $transformed,
        ];
    }

    private static function translateWeatherCode(int $code): string
    {
        return match ($code) {
            0 => 'Ясно',
            1 => 'Переважно ясно',
            2 => 'Мінлива хмарність',
            3 => 'Хмарно',
            45, 48 => 'Туман',
            51, 53, 55 => 'Мряка',
            56, 57 => 'Крижана мряка',
            61, 63, 65 => 'Дощ',
            66, 67 => 'Крижаний дощ',
            71, 73, 75 => 'Сніг',
            77 => 'Снігова крупа',
            80, 81, 82 => 'Злива',
            85, 86 => 'Снігова злива',
            95 => 'Гроза',
            96, 99 => 'Гроза з градом',
            default => 'Невідомо',
        };
    }
}