<?php

namespace App\Actions;

use App\Models\Order;
use App\Repositories\ProductRepository;
use Illuminate\Support\Facades\DB;

class CancelOrderAction
{
    protected $products;

    public function __construct(ProductRepository $products)
    {
        $this->products = $products;
    }

    public function execute(Order $order): Order
    {
        return DB::transaction(function () use ($order) {

            if ($order->status === 'cancelled') {
                return $order;
            }

            foreach ($order->items as $item) {
                $this->products->incrementInventory(
                    $item->product_variant_id,
                    $item->quantity
                );
            }

            $order->update(['status' => 'cancelled']);

            return $order;
        });
    }
}
