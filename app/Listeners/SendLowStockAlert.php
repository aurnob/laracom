<?php

namespace App\Listeners;

use App\Events\LowStockDetected;
use App\Jobs\SendLowStockEmailJob;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendLowStockAlert implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(LowStockDetected $event)
    {
        // Log event for debugging
        \Log::warning("Low stock detected: Variant {$event->variant->id}, Qty {$event->inventory->quantity}");

        // Dispatch async email job
        SendLowStockEmailJob::dispatch(
            $event->variant->id,
            $event->inventory->quantity
        );
    }
}
