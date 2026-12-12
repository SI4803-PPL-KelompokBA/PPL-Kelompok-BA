<?php

use App\Http\Controllers\Esg\CbamComplianceController;
use Illuminate\Support\Facades\Route;

Route::get('compliance', [CbamComplianceController::class, 'index'])
    ->name('compliance.index');

Route::put('compliance/settings', [CbamComplianceController::class, 'update'])
    ->name('compliance.settings');
