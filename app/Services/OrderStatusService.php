<?php

namespace App\Services;

use App\Models\Order;
use App\Repositories\ProductRepository;

class OrderStatusService
{
    protected ProductRepository $products;

    public function __construct(ProductRepository $products)
    {
        $this->products = $products;
    }

    /**
     * Allowed Status Transition Matrix (REALISTIC FOR ASSIGNMENT)
     */
    protected array $rules = [
        'pending' => ['processing', 'cancelled'],
        'processing' => ['shipped', 'cancelled'],
        'shipped' => ['delivered'],
        'delivered' => [],
        'cancelled' => [],
    ];

    /**
     * Validate if transition is allowed
     */
    public function canTransition(string $from, string $to): bool
    {
        return in_array($to, $this->rules[$from] ?? []);
    }

    /**
     * Restore stock when order is cancelled
     */
    public function restoreStock(Order $order): void
    {
        foreach ($order->items as $item) {
            $this->products->incrementInventory(
                $item->product_variant_id,
                $item->quantity
            );
        }
    }
}
