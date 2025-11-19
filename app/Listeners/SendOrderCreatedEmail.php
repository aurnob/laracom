<?php
namespace App\Listeners;

use App\Events\OrderCreated;
use App\Jobs\GenerateInvoicePdfJob;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendOrderCreatedEmail implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(OrderCreated $event)
    {
        // dispatch PDF job
        GenerateInvoicePdfJob::dispatch($event->order->id);
        // send email to customer (not implemented fully here)
    }
}
