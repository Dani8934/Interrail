<?php

use App\Http\Controllers\DestinationController;
use App\Http\Controllers\PassController;
use App\Http\Controllers\PriceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::apiResource('destinations', DestinationController::class)
    ->names('destination')
    ->whereNumber('destination');

Route::apiResource('passes', PassController::class)
    ->names('pass')
    ->whereNumber('pass');

Route::apiResource('prices', PriceController::class)
    ->names('price')
    ->whereNumber('price');
