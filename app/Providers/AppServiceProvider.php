<?php

namespace App\Providers;

use App\Models\Emission;
use App\Observers\EmissionObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Emission::observe(EmissionObserver::class);
    }
}
