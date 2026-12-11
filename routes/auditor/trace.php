<?php

use App\Http\Controllers\Auditor\TraceController;
use Illuminate\Support\Facades\Route;

Route::get('/trace', [TraceController::class, 'index'])
    ->name('trace.index');

Route::get('/trace/land/{land}', [TraceController::class, 'showLand'])
    ->name('trace.land');

Route::get(
    '/trace/land/{land}/category/{kategori}/{scope}',
    [TraceController::class, 'showCategory']
)->name('trace.category');

Route::get(
    '/trace/land/{land}/category/{kategori}/{scope}/emission/{emission}',
    [TraceController::class, 'showEmission']
)->name('trace.emission');