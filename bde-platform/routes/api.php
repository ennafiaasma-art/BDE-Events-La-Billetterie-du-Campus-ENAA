<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EvenementController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\TicketController;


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
    Route::delete('/evenements/{evenement}', [EvenementController::class, 'destroy']);});

//reservation controller
    Route::middleware('auth:sanctum')->group(function () {
    Route::post('/evenements/{evenement}/reserver', [ReservationController::class, 'store']);
    Route::get('/mes-reservations', [ReservationController::class, 'myReservations']);
    Route::patch('/reservations/{reservation}/annuler', [ReservationController::class, 'cancel']);
});
// la partie ticket 

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/reservations/{reservation}/ticket', [TicketController::class, 'showByReservation']);
});

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/tickets/{code}/verify', [TicketController::class, 'verify']);
});