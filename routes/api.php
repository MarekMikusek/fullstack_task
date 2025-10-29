<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdvertisementController;

Route::post('/ads', [AdvertisementController::class, 'store']);
