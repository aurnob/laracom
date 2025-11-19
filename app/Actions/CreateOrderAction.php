<?php

namespace App\Actions;

use App\Models\Order;
use App\Repositories\ProductRepository;
use Illuminate\Support\Facades\DB;
use App\Events\OrderCreated;

class CreateOrderAction
{
    protected $products;

    public function __construct(ProductRepository $products)
    {
        $this->products = $products;
    }

    public function execute(int $userId, array $items): Order
    {
        return DB::transaction(function () use ($userId, $items) {
            $order = Order::create([
                'user_id' => $userId,
                'status' => 'pending',
                'total_amount' => 0
            ]);

            $total = 0;

            foreach ($items as $item) {

                // Real-time stock lock + deduction
                $this->products->decrementInventory(
                    $item['variant_id'],
                    $item['quantity']
                );

                $order->items()->create([
                    'product_variant_id' => $item['variant_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);

                $total += $item['quantity'] * $item['price'];
            }

            $order->update(['total_amount' => $total]);

            event(new OrderCreated($order));

            return $order;
        });
    }
}
