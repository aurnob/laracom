<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order> */
class OrderFactory extends Factory
{
    protected $model = \App\Models\Order::class;

    public function definition()
    {
        return [
            'user_id' => function () {
                return \App\Models\User::factory()->customer()->create()->id;
            },
            'status' => 'pending',
            'total_amount' => 0,
        ];
    }
}
