<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product> */
class ProductFactory extends Factory
{
    protected $model = \App\Models\Product::class;

    public function definition()
    {
        return [
            'vendor_id' => null,
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->sentence(),
        ];
    }

    public function withVendor($vendorId)
    {
        return $this->state(fn() => ['vendor_id' => $vendorId]);
    }
}
