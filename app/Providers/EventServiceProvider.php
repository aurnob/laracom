<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        \App\Events\OrderCreated::class => [
            \App\Listeners\SendOrderCreatedEmail::class,
        ],

        \App\Events\LowStockDetected::class => [
            \App\Listeners\SendLowStockAlert::class,
        ],
    ];

    public function boot()
    {
        parent::boot();
    }
}
