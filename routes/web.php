<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\SurveyController;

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
    
    // Survey routes
    Route::get('/admin/survey', [SurveyController::class, 'showSurvey'])->name('admin.survey');
    Route::post('/admin/survey', [SurveyController::class, 'saveSurvey'])->name('admin.survey.save');
    
    // Annex routes
    Route::get('/admin/annex', [SurveyController::class, 'showAnnex'])->name('admin.annex');
    Route::post('/admin/annex', [SurveyController::class, 'saveAnnex'])->name('admin.annex.save');

    Route::get('/admin', [SurveyController::class, 'adminDashboard'])->name('admin');
});



