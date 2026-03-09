<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProviderController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::apiResource('clients', ClientController::class);
Route::apiResource('providers', ProviderController::class);

Route::post('/clients/{client}/providers', [ClientController::class, 'attachProvider']);
Route::post('/clients/{client}/providers/{provider}', [ClientController::class, 'detachProvider']);
