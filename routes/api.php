<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ContributesController;
use App\Http\Controllers\Api\LocationsController;


Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
	Route::get('/me', [AuthController::class, 'me']);
	Route::post('/logout', [AuthController::class, 'logout']);
});



Route::middleware('auth:api')->post('/contributes', [ContributesController::class, 'store']);
Route::get('/contributes/ranking', [ContributesController::class, 'ranking']);

Route::apiResource('locations', LocationsController::class);


