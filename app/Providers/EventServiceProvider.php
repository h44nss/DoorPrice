<?php
// app/Providers/EventServiceProvider.php

namespace App\Providers;

use App\Models\Winner;
use App\Observers\WinnerObserver;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Winner::observe(WinnerObserver::class);
    }
}
