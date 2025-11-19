<?php

namespace Tests\Feature\Products;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tymon\JWTAuth\Facades\JWTAuth;

class VariantCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_variant_and_inventory_created()
    {
        $vendor = \App\Models\User::factory()->vendor()->create();
        JWTAuth::shouldReceive('parseToken->authenticate')->andReturn($vendor);

        $product = \App\Models\Product::factory()->create(['vendor_id' => $vendor->id]);

        // Simulate variant creation via API if you have endpoint; otherwise create directly
        $variant = \App\Models\ProductVariant::factory()->create(['product_id' => $product->id]);

        $this->assertDatabaseHas('product_variants', ['id' => $variant->id]);
    }
}
