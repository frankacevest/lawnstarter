<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SwapiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// SWAPI endpoints
Route::prefix('swapi')->group(function () {
    Route::get('/{resource}/{id}', [SwapiController::class, 'getResource'])
        ->where(['resource' => 'people|planets|starships|vehicles|species|films', 'id' => '[0-9]+']);
    Route::get('/{resource}', [SwapiController::class, 'searchResource'])
        ->where(['resource' => 'people|planets|starships|vehicles|species|films']);
});

// Stats endpoint
Route::get('/stats', [\App\Http\Controllers\StatsController::class, 'getStats']);