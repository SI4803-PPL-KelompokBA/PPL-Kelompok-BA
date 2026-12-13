<?php

use App\Http\Controllers\Auditor\TrendController;
use Illuminate\Support\Facades\Route;

Route::get('/trends', [TrendController::class, 'index'])
    ->name('trends.index');
