<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnalysisController;

// Route to show the form
Route::get('/', [AnalysisController::class, 'show'])->name('analysis.show');

// Route to handle the form submission and call the API
Route::post('/', [AnalysisController::class, 'analyze'])->name('analysis.analyze');
