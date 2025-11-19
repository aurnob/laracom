<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class StockAdded
{
    use Dispatchable, SerializesModels;

    public int $variantId;
    public int $quantity;
    public ?int $performedBy;
    public string $reason;

    /**
     * Create a new event instance.
     *
     * @param int $variantId
     * @param int $quantity
     * @param int|null $performedBy
     * @param string $reason
     */
    public function __construct(int $variantId, int $quantity, ?int $performedBy, string $reason)
    {
        $this->variantId = $variantId;
        $this->quantity = $quantity;
        $this->performedBy = $performedBy;
        $this->reason = $reason;
    }
}
