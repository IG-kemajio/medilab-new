<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Rendezvous;
use App\Observers\RendezvousObserver;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Rendezvous::observe(RendezvousObserver::class);
    }
}
