<?php

declare(strict_types=1);

use App\Http\Controllers\CityController;
use Illuminate\Support\Facades\Route;

Route::apiResource('cities', CityController::class);
