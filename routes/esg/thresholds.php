<?php

use App\Http\Controllers\Esg\ThresholdController;
use Illuminate\Support\Facades\Route;

Route::get('/thresholds', [ThresholdController::class, 'index'])
    ->name('thresholds.index');

Route::patch('/thresholds/{land}', [ThresholdController::class, 'update'])
    ->name('thresholds.update');
