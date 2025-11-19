<?php

namespace Tests\Unit\Repositories;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use App\Repositories\ProductRepository;

class ProductRepositoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_increment_and_decrement_inventory()
    {
        Event::fake();

        $repo = app(ProductRepository::class);
        $variant = \App\Models\ProductVariant::factory()->create();
        \App\Models\Inventory::factory()->create(['product_variant_id' => $variant->id, 'quantity' => 5]);

        $repo->incrementInventory($variant->id, 10, null, 'unit-test');
        $this->assertDatabaseHas('inventories', ['product_variant_id' => $variant->id, 'quantity' => 15]);

        $repo->decrementInventory($variant->id, 3);
        $this->assertDatabaseHas('inventories', ['product_variant_id' => $variant->id, 'quantity' => 12]);
    }
}
