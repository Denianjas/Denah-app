<?php

use App\Http\Controllers\MapController;
use Illuminate\Support\Facades\Route;

// Route Halaman Utama & Multi-Floor
Route::get('/{id?}', [MapController::class, 'index']); // Tanda ? artinya ID boleh kosong

// Route Khusus Floor
Route::post('/add-floor', [MapController::class, 'storeFloor']);
Route::post('/update-floor/{id}', [MapController::class, 'updateFloor']);
Route::delete('/delete-floor/{id}', [MapController::class, 'deleteFloor']);

// Route Khusus Objek
Route::post('/add-object', [MapController::class, 'storeObject']);
Route::post('/update-position/{id}', [MapController::class, 'updatePosition']);
Route::post('/update-name/{id}', [MapController::class, 'updateName']);
Route::delete('/delete-object/{id}', [MapController::class, 'destroyObject']);
Route::post('/add-connection', [MapController::class, 'storeConnection']);
Route::delete('/delete-connection/{id}', [App\Http\Controllers\MapController::class, 'destroyConnection']);