<?php

namespace Tests\Feature\Orders;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Event;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_order_and_inventory_is_deducted()
    {
        Queue::fake();
        Event::fake();

        $customer = \App\Models\User::factory()->customer()->create();
        $token = JWTAuth::fromUser($customer); // generate a real token

        $product = \App\Models\Product::factory()->create();
        $variant = \App\Models\ProductVariant::factory()->create(['product_id' => $product->id]);
        \App\Models\Inventory::factory()->create(['product_variant_id' => $variant->id, 'quantity' => 10]);

        $payload = [
            'items' => [
                ['variant_id' => $variant->id, 'quantity' => 2, 'price' => $variant->price],
            ],
        ];

        $res = $this->withHeaders([
            'Authorization' => "Bearer $token",
        ])->json('POST', '/api/v1/orders', $payload);

        $res->assertStatus(201);
        $orderId = $res->json('id');

        $this->assertDatabaseHas('orders', ['id' => $orderId]);
        $this->assertDatabaseHas('inventories', ['product_variant_id' => $variant->id, 'quantity' => 8]);
    }


    public function test_cancel_order_restores_inventory()
    {
        $customer = \App\Models\User::factory()->customer()->create();
        $token = JWTAuth::fromUser($customer);

        $product = \App\Models\Product::factory()->create();
        $variant = \App\Models\ProductVariant::factory()->create(['product_id' => $product->id]);
        \App\Models\Inventory::factory()->create([
            'product_variant_id' => $variant->id,
            'quantity' => 5
        ]);

        $order = \App\Models\Order::factory()->create([
            'user_id' => $customer->id,
            'status' => 'pending',
            'total_amount' => 0
        ]);

        \App\Models\OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_variant_id' => $variant->id,
            'quantity' => 2,
            'price' => $variant->price,
        ]);

        $res = $this->withHeaders([
            'Authorization' => "Bearer $token",
        ])->json('POST', "/api/v1/orders/{$order->id}/cancel");

        $res->assertStatus(200);

        $this->assertDatabaseHas('inventories', [
            'product_variant_id' => $variant->id,
            'quantity' => 7
        ]);
    }
}
