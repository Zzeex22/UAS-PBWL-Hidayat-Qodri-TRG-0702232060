<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'index']);

/*
|--------------------------------------------------------------------------
| EVENTS (CRUD)
|--------------------------------------------------------------------------
*/
Route::get('/events', [EventController::class, 'index']);
Route::post('/events', [EventController::class, 'store']);

Route::get('/events/{id}/edit', [EventController::class, 'edit']);
Route::post('/events/{id}/update', [EventController::class, 'update']);