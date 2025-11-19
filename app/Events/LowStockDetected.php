<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\ProductVariant;
use App\Models\Inventory;

class LowStockDetected
{
    use Dispatchable, SerializesModels;

    public ProductVariant $variant;
    public Inventory $inventory;

    public function __construct(ProductVariant $variant, Inventory $inventory)
    {
        $this->variant = $variant;
        $this->inventory = $inventory;
    }
}
