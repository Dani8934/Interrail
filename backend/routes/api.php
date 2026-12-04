<?php

use App\Http\Controllers\DestinationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::apiResource('destinations', DestinationController::class)
    ->names('destination')
    ->whereNumber('destination');

Route::apiResource('passes', DestinationController::class)
    ->names('pass')
    ->whereNumber('pass');

Route::apiResource('prices', DestinationController::class)
    ->names('price')
    ->whereNumber('price');
