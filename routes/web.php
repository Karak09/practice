<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MapController;
use App\Http\Controllers\LocationController;


// Route::get('/', function () {
//     return view('welcome');
// });


// routes/web.php


Route::get('/', [MapController::class, 'index']);
Route::get('/locations', [MapController::class, 'locations']);
Route::post('/location/store', [MapController::class, 'store']);
Route::post('/location/update/{id}', [MapController::class, 'update']);


Route::get('/nearby-wards', [MapController::class, 'nearbyWards']);
Route::post('/location/update/{id}', [MapController::class, 'update']);



Route::get('/locations/create', [LocationController::class, 'create']);
Route::post('/locations/store', [LocationController::class, 'store']);
