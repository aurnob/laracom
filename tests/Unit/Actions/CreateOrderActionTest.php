<?php

namespace Tests\Unit\Actions;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue;
use App\Actions\CreateOrderAction;
use App\Repositories\ProductRepository;

class CreateOrderActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_execute_creates_order_and_deducts_inventory()
    {
        Event::fake();
        Queue::fake();

        $repo = app(ProductRepository::class);
        $user = \App\Models\User::factory()->customer()->create();

        $product = \App\Models\Product::factory()->create();
        $variant = \App\Models\ProductVariant::factory()->create(['product_id' => $product->id]);
        \App\Models\Inventory::factory()->create(['product_variant_id' => $variant->id, 'quantity' => 10]);

        $action = new CreateOrderAction($repo);

        $order = $action->execute($user->id, [
            ['variant_id' => $variant->id, 'quantity' => 2, 'price' => $variant->price],
        ]);

        $this->assertDatabaseHas('orders', ['id' => $order->id]);
        $this->assertDatabaseHas('inventories', ['product_variant_id' => $variant->id, 'quantity' => 8]);
    }
}
