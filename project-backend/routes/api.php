<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\ClientProviderController;
use App\Http\Controllers\ProviderController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::apiResource('clients', ClientController::class);
Route::apiResource('providers', ProviderController::class);

Route::post('/clients/{client}/providers', [ClientProviderController::class, 'attachProvider']);
Route::delete('/clients/{client}/providers/{provider}', [ClientProviderController::class, 'detachProvider']);
Route::patch('/clients/{client}/providers', [ClientProviderController::class, 'updateProvider']);
