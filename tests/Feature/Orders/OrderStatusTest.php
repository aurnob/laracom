<?php

namespace Tests\Feature\Orders;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\User;
use App\Models\Order;

class OrderStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_status_with_allowed_transitions()
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $token = JWTAuth::fromUser($admin);

        $order = Order::factory()->create([
            'status' => 'pending',
        ]);

        $res = $this->withHeaders([
            'Authorization' => "Bearer $token",
        ])->json('PUT', "/api/v1/orders/{$order->id}/status", [
            'status' => 'processing',
        ]);

        $res->assertStatus(200)
            ->assertJsonPath('order.status', 'processing');
    }
}
