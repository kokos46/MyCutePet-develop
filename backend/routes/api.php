<?php

use App\Http\Controllers\FoodController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('users')->group(function () {
    Route::get('/{id}', [UserController::class, 'show']);
    Route::get('/tg/{id}', [UserController::class, 'showByTgId']);
    Route::post('/', [UserController::class, 'store']);
});

Route::prefix('food')->group(function () {
    Route::get('/{id}', [FoodController::class, 'getUserFood']);
    Route::post('/', [FoodController::class, 'buyFood']);
});

Route::prefix('pets')->group(function () {
    Route::post('/feed', [PetController::class, 'feed']);
    Route::get('/sleep/{userId}/{petId}', [PetController::class, 'sleep']);
    Route::get('/wakeup/{userId}/{petId}', [PetController::class, 'wakeUp']);
});
