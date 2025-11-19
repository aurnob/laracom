<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\ProductVariant;

class SendLowStockEmailJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    protected int $variantId;
    protected int $quantity;

    public function __construct(int $variantId, int $quantity)
    {
        $this->variantId = $variantId;
        $this->quantity = $quantity;
    }

    public function handle()
    {
        $variant = ProductVariant::with('product')->find($this->variantId);
        if (!$variant) {
            return;
        }

        // Here we just log; you can swap for actual Mailable
        \Log::info("Sending low-stock email for Variant {$this->variantId}, Qty {$this->quantity}");

        // Example for real use:
        // Mail::to('admin@example.com')->send(new LowStockMailable($variant, $this->quantity));
    }
}
