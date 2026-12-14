<?php

use App\Http\Controllers\Esg\PeriodController;
use Illuminate\Support\Facades\Route;

Route::resource('periods', PeriodController::class)
    ->except('show');

Route::patch('periods/{period}/toggle', [PeriodController::class, 'toggle'])
    ->name('periods.toggle');
