<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductVariant> */
class ProductVariantFactory extends Factory
{
    protected $model = \App\Models\ProductVariant::class;

    public function definition()
    {
        return [
            'product_id' => function () {
                return \App\Models\Product::factory()->create()->id;
            },
            'sku' => strtoupper($this->faker->bothify('SKU-####')),
            'price' => $this->faker->randomFloat(2, 5, 500),
            'attributes' => ['color' => $this->faker->safeColorName(), 'size' => $this->faker->randomElement(['S', 'M', 'L'])],
        ];
    }
}
