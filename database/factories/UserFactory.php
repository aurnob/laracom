<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

/** @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User> */
class UserFactory extends Factory
{
    protected $model = \App\Models\User::class;

    public function definition()
    {
        $roles = ['Admin', 'Vendor', 'Customer'];

        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => Hash::make('password'),
            'role' => $this->faker->randomElement($roles),
        ];
    }

    public function admin()
    {
        return $this->state(fn() => ['role' => 'Admin']);
    }

    public function vendor()
    {
        return $this->state(fn() => ['role' => 'Vendor']);
    }

    public function customer()
    {
        return $this->state(fn() => ['role' => 'Customer']);
    }
}
