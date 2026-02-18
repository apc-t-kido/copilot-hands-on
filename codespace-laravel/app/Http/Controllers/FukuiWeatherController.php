<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FukuiWeatherController extends Controller
{
    public function index(Request $request)
    {
        $city = $request->input('city', 'fukui');
        $cities = [
            'fukui' => ['name' => '福井', 'lat' => 36.0652, 'lon' => 136.2216],
            'tokyo' => ['name' => '東京', 'lat' => 35.6895, 'lon' => 139.6917],
            'osaka' => ['name' => '大阪', 'lat' => 34.6937, 'lon' => 135.5023],
            'sapporo' => ['name' => '札幌', 'lat' => 43.0667, 'lon' => 141.3500],
        ];
        if (!isset($cities[$city])) {
            $city = 'fukui';
        }
        $latitude = $cities[$city]['lat'];
        $longitude = $cities[$city]['lon'];
        $cityName = $cities[$city]['name'];
        $url = "https://api.open-meteo.com/v1/forecast?latitude={$latitude}&longitude={$longitude}&daily=weathercode,temperature_2m_max,temperature_2m_min,precipitation_sum&timezone=Asia%2FTokyo";
        $response = @file_get_contents($url);
        if ($response === false) {
            return view('weather', ['error' => '天気予報の取得に失敗しました。', 'city' => $cityName]);
        }
        $data = json_decode($response, true);
        if (!$data || !isset($data['daily'])) {
            return view('weather', ['error' => '天気データの解析に失敗しました。', 'city' => $cityName]);
        }
        $daily = $data['daily'];
        $weather_map = [
            0 => '快晴', 1 => '主に晴れ', 2 => '一部曇り', 3 => '曇り', 45 => '霧', 48 => '霧氷',
            51 => '霧雨', 53 => '霧雨', 55 => '霧雨', 56 => '霧雨(凍結)', 57 => '霧雨(凍結)',
            61 => '小雨', 63 => '雨', 65 => '大雨', 66 => '凍雨', 67 => '凍雨',
            71 => '小雪', 73 => '雪', 75 => '大雪', 77 => '雪あられ',
            80 => 'にわか雨', 81 => 'にわか雨', 82 => 'にわか大雨',
            85 => 'にわか雪', 86 => 'にわか大雪', 95 => '雷雨', 96 => '雷雨(雹)', 99 => '雷雨(大雹)'
        ];
        $forecasts = [];
        foreach ($daily['time'] as $i => $date) {
            $code = $daily['weathercode'][$i];
            $forecasts[] = [
                'date' => $date,
                'desc' => $weather_map[$code] ?? '不明',
                'max' => $daily['temperature_2m_max'][$i],
                'min' => $daily['temperature_2m_min'][$i],
                'rain' => $daily['precipitation_sum'][$i],
            ];
        }
        return view('weather', ['forecasts' => $forecasts, 'city' => $cityName]);
    }
}
