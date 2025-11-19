<?php

namespace Tests\Feature\Import;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\ProductVariant;
use App\Models\Inventory;

class ProductImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_import_creates_products_variants_and_inventory()
    {
        Storage::fake('local');

        $admin = User::factory()->create(['role' => 'admin']);
        $token = JWTAuth::fromUser($admin);
        $headers = ['Authorization' => "Bearer $token"];

        $filePath = base_path('tests/files/products_import.csv');
        $file = new UploadedFile($filePath, 'products_import.csv', null, null, true);

        $res = $this->withHeaders($headers)->json('POST', '/api/v1/products/import', [
            'file' => $file,
        ]);

        $res->assertStatus(200);

        $this->assertTrue(ProductVariant::count() >= 5);

        $this->assertTrue(Inventory::count() > 0);
    }
}
