<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Ibu\MonitoringController as IbuMonitoringController;
use App\Http\Controllers\Kader\ChildController as KaderChildController;
use Illuminate\Support\Facades\Route;

// Auth handled by Laravel Breeze in routes/auth.php

// API routes that rely on session authentication
Route::middleware('auth:web')->group(function () {
    
    // Admin API Routes
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index']);
        Route::get('/map', [AdminDashboardController::class, 'mapData']);
        Route::get('/models', [AdminDashboardController::class, 'predictionModels']);
        Route::get('/ml-status', [AdminDashboardController::class, 'mlStatus']);
        Route::post('/python-start', [AdminDashboardController::class, 'startPythonService']);
        Route::post('/python-stop', [AdminDashboardController::class, 'stopPythonService']);
        
        // User Management
        Route::get('/users', [AdminUserController::class, 'index']);
        Route::post('/users', [AdminUserController::class, 'store']);
        Route::put('/users/{id}', [AdminUserController::class, 'update']);
        Route::patch('/users/{id}/toggle', [AdminUserController::class, 'toggleActive']);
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

});
