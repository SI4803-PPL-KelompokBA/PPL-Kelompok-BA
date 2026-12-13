<?php

use App\Http\Controllers\Auditor\ReviewController;
use Illuminate\Support\Facades\Route;

Route::post('reports/{report}/approve', [ReviewController::class, 'approve'])
    ->name('reports.approve');

Route::post('reports/{report}/revise', [ReviewController::class, 'revise'])
    ->name('reports.revise');
