<?php

use App\Http\Controllers\Esg\ReportController;
use Illuminate\Support\Facades\Route;

Route::resource('reports', ReportController::class)
    ->only(['index', 'create', 'store', 'show', 'destroy']);

Route::post('reports/{report}/regenerate', [ReportController::class, 'regenerate'])->name('reports.regenerate');
Route::post('reports/{report}/submit', [ReportController::class, 'submit'])->name('reports.submit');
Route::get('reports/{report}/print', [ReportController::class, 'print'])->name('reports.print');