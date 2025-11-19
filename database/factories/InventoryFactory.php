<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Inventory> */
class InventoryFactory extends Factory
{
    protected $model = \App\Models\Inventory::class;

    public function definition()
    {
        return [
            'product_variant_id' => function () {
                return \App\Models\ProductVariant::factory()->create()->id;
            },
            'quantity' => $this->faker->numberBetween(0, 100),
            'low_stock_threshold' => 5,
        ];
    }
}
