<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\FukuiWeatherController;
Route::get('/weather', [FukuiWeatherController::class, 'index']);
