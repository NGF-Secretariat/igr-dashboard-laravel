<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

// Public Routes
Route::get('/', function () {
    return view('welcome');
});

// Guest Routes
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    Route::get('/group-explorer', [DashboardController::class, 'groupExplorer']);
    Route::get('/state-explorer', [DashboardController::class, 'stateExplorer']);
    Route::get('/states-igr', [DashboardController::class, 'stateIgr']);
    Route::get('/faac', [DashboardController::class, 'faac']);
    Route::get('/trr', [DashboardController::class, 'trr']);
    Route::get('/trr-analysis', [DashboardController::class, 'trrAnalysis']);
    
    Route::get('/admin', function () {
        return view('admin');
    });
});


