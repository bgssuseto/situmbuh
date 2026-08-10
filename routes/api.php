<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Ibu\MonitoringController as IbuMonitoringController;
use App\Http\Controllers\Kader\ChildController as KaderChildController;
use Illuminate\Support\Facades\Route;

// Auth Routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/user', [AuthController::class, 'user']);

// Admin API Routes
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index']);
    Route::get('/map', [AdminDashboardController::class, 'mapData']);
    Route::get('/models', [AdminDashboardController::class, 'predictionModels']);
});

// Kader API Routes
Route::prefix('kader')->group(function () {
    Route::get('/children', [KaderChildController::class, 'index']);
    Route::get('/children/{id}', [KaderChildController::class, 'show']);
    Route::post('/children', [KaderChildController::class, 'store']);
    Route::post('/children/{id}/measurement', [KaderChildController::class, 'storeMeasurement']);
    Route::post('/children/{id}/monitoring', [KaderChildController::class, 'storeMonitoringNote']);
});

// Ibu API Routes
Route::prefix('ibu')->group(function () {
    Route::get('/monitoring', [IbuMonitoringController::class, 'index']);
});
