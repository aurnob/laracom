<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        Order::query()->delete();
        OrderItem::query()->delete();

        $customer1 = \App\Models\User::where('role', 'Customer')->first();
        $customer2 = \App\Models\User::where('role', 'Customer')->skip(1)->first();

        $variants = ProductVariant::take(5)->get();

        // Create 3 orders for Customer 1
        foreach (range(1, 3) as $i) {
            $order = Order::create([
                'user_id' => $customer1->id,
                'status' => 'delivered',
                'total_amount' => 0,
            ]);

            foreach ($variants->random(1) as $variant) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_variant_id' => $variant->id,
                    'quantity' => 1,
                    'price' => $variant->price,
                ]);

                $order->total_amount += $variant->price;
            }

            $order->save();
        }

        // Create 2 orders for Customer 2
        foreach (range(1, 2) as $i) {
            $order = Order::create([
                'user_id' => $customer2->id,
                'status' => 'pending',
                'total_amount' => 0,
            ]);

            foreach ($variants->random(1) as $variant) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_variant_id' => $variant->id,
                    'quantity' => 1,
                    'price' => $variant->price,
                ]);

                $order->total_amount += $variant->price;
            }

            $order->save();
        }
    }
}
