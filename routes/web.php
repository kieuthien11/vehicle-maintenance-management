<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleAuthController;

Route::middleware(['web'])->group(function () {
    Route::get('/', function () {
        return view('index');
    });

    Route::get('/login', function () {
        return view('auth.login');
    });
    
    Route::get('/user', function () {
        return view('user.index');
    });

     Route::get('/vehicle-type', function () {
        return view('vehicle-type.index');
    });

    Route::get('/vehicle', function () {
        return view('vehicle.index');
    });

    Route::get('/maintenance-schedule', function () {
        return view('maintenance-schedule.index');
    });
});
