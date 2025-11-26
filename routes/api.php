<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\NewsController;
use App\Http\Controllers\Api\ProfileController;

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);

    Route::get('/user-news', [NewsController::class, 'userIndex']);
    Route::post('/user-news', [NewsController::class, 'store']);
    Route::get('/user-news/{news}', [NewsController::class, 'userShow']);
    Route::put('/user-news/{news}', [NewsController::class, 'update']);
    Route::delete('/user-news/{news}', [NewsController::class, 'destroy']);
});

Route::get('/news', [NewsController::class, 'index']);
Route::get('/news/{news}', [NewsController::class, 'show']);
