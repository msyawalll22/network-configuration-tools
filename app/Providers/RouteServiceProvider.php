<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;
use App\Models\NetworkSwitch;

class RouteServiceProvider extends ServiceProvider
{
    public function boot()
    {
        parent::boot();

        // Explicit binding for 'switch' parameter to NetworkSwitch model
        Route::model('switch', NetworkSwitch::class);
    }

    // other existing methods...
}
