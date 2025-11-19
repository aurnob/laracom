<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\OrderItem> */
class OrderItemFactory extends Factory
{
    protected $model = \App\Models\OrderItem::class;

    public function definition()
    {
        return [
            'order_id' => function () {
                return \App\Models\Order::factory()->create()->id;
            },
            'product_variant_id' => function () {
                return \App\Models\ProductVariant::factory()->create()->id;
            },
            'quantity' => 1,
            'price' => 10.00,
        ];
    }
}
