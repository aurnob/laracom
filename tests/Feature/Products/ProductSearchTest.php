<?php

namespace Tests\Feature\Products;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\User;
use App\Models\Product;

class ProductSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_returns_matching_products()
    {
        $user = User::factory()->create();
        $token = JWTAuth::fromUser($user);
        $headers = ['Authorization' => "Bearer $token"];

        Product::factory()->create(['name' => 'UniqueGadget', 'description' => 'cool stuff']);
        Product::factory()->create(['name' => 'OtherProduct', 'description' => 'something else']);

        $res = $this->withHeaders($headers)->json('GET', '/api/v1/products/search', ['q' => 'UniqueGadget']);

        $res->assertStatus(200);
        $this->assertNotEmpty($res->json());
    }
}
