<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VehicleTypeController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\MaintenanceScheduleController;

Route::post('login', [AuthController::class, 'login']);

Route::middleware(['check.session'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::get('/me', [AuthController::class, 'me']);
    
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/users', [UserController::class, 'index']);
    Route::get('/vehicle-types', [VehicleTypeController::class, 'index']);

    Route::get('/vehicles', [VehicleController::class, 'index']);
    Route::post('/vehicles', [VehicleController::class, 'store']);
    Route::put('/vehicles/{id}', [VehicleController::class, 'update']);
    Route::delete('/vehicles/{id}', [VehicleController::class, 'destroy']);

    Route::get('/maintenance-schedules', [MaintenanceScheduleController::class, 'index']);
    Route::post('/maintenance-schedules', [MaintenanceScheduleController::class, 'store']);
    Route::put('/maintenance-schedules/{id}', [MaintenanceScheduleController::class, 'update']);
    Route::delete('/maintenance-schedules/{id}', [MaintenanceScheduleController::class, 'destroy']);

    Route::middleware(['role:admin'])->group(function () {
        Route::post('/users', [UserController::class, 'store']);
        Route::put('/users/{id}', [UserController::class, 'update']);
        Route::delete('/users/{id}', [UserController::class, 'destroy']);

        Route::post('/vehicle-types', [VehicleTypeController::class, 'store']);
        Route::put('/vehicle-types/{id}', [VehicleTypeController::class, 'update']);
        Route::delete('/vehicle-types/{id}', [VehicleTypeController::class, 'destroy']);
        
    });

});


