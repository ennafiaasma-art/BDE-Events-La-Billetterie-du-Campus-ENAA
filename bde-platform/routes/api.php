<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EvenementController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

//evenement controller 
Route::get('/evenements',[EvenementController::class,'index']);
Route::get('/evenements/{evenement}',[EvenementController::class,'show']);
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::post('/evenements', [EvenementController::class, 'store']);
    Route::put('/evenements/{evenement}', [EvenementController::class, 'update']);
    Route::patch('/evenements/{evenement}', [EvenementController::class, 'update']);
    Route::delete('/evenements/{evenement}', [EvenementController::class, 'destroy']);
});