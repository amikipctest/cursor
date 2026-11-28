<?php

use App\Http\Controllers\RatesController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('laravel-test');
});

Route::get('/rates', RatesController::class)->name('rates');
Route::get('/fx', RatesController::class);
