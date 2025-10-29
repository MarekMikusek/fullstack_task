<?php

use App\Http\Controllers\AdvertisementController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [AdvertisementController::class, 'dashboard'])->name('dashboard');
Route::get('/ads/{id}', [AdvertisementController::class, 'index'])->name('ads.index');

Route::get('/', function () {
    return view('welcome');
});
