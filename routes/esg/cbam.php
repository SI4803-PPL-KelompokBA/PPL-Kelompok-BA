<?php

use App\Http\Controllers\Esg\CbamReportController;
use Illuminate\Support\Facades\Route;


Route::get('cbam', [CbamReportController::class, 'index'])->name('cbam.index');
Route::get('cbam/export', [CbamReportController::class, 'export'])->name('cbam.export');