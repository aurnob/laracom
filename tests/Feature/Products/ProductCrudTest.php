<?php

namespace Tests\Feature\Products;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\User;
use App\Models\Product;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_vendor_can_create_update_show_and_delete_own_product()
    {
        $vendor = User::factory()->create(['role' => 'vendor']);
        $token = JWTAuth::fromUser($vendor);
        $headers = ['Authorization' => "Bearer $token"];

        // CREATE product as the vendor
        $res = $this->withHeaders($headers)->json('POST', '/api/v1/products', [
            'name' => 'Test Product',
            'description' => 'Desc',
        ]);
        $res->assertStatus(201)->assertJsonPath('name', 'Test Product');
        $productId = $res->json('id');

        // Assign ownership explicitly (if your controller doesn't do it automatically)
        $product = Product::find($productId);
        $product->vendor_id = $vendor->id;
        $product->save();

        // SHOW
        $res2 = $this->withHeaders($headers)->json('GET', "/api/v1/products/{$productId}");
        $res2->assertStatus(200)->assertJsonPath('id', $productId);

        // UPDATE own product
        $res3 = $this->withHeaders($headers)->json('PUT', "/api/v1/products/{$productId}", [
            'name' => 'Updated Name',
        ]);
        $res3->assertStatus(200)->assertJsonPath('name', 'Updated Name');

        // DELETE own product
        $res4 = $this->withHeaders($headers)->json('DELETE', "/api/v1/products/{$productId}");
        $res4->assertStatus(204);

        $this->assertDatabaseMissing('products', ['id' => $productId]);
    }
}
