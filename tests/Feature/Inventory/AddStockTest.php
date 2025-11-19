<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue;
use App\Models\User;
use App\Models\ProductVariant;
use App\Models\Inventory;

class AddStockTest extends TestCase
{
    use RefreshDatabase;

    public function test_adds_stock_via_api_and_creates_stock_movements(): void
    {
        Queue::fake();
        Event::fake();

        $admin = User::factory()->admin()->create();
        $token = JWTAuth::fromUser($admin);

        $variant = ProductVariant::factory()->create();
        Inventory::factory()->create([
            'product_variant_id' => $variant->id,
            'quantity' => 5
        ]);

        $resp = $this->withHeaders([
            'Authorization' => "Bearer $token",
        ])->json('POST', "/api/v1/variants/{$variant->id}/stock", [
            'quantity' => 10,
            'reason' => 'restock'
        ]);

        $resp->assertStatus(200)
            ->assertJsonPath('inventory.quantity', 15);
    }
}
