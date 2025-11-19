<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Inventory;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::query()->delete();
        ProductVariant::query()->delete();
        Inventory::query()->delete();

        $vendor1 = \App\Models\User::where('role', 'Vendor')->first();
        $vendor2 = \App\Models\User::where('role', 'Vendor')->skip(1)->first();

        // Product 1
        $p1 = Product::create([
            'vendor_id' => $vendor1->id,
            'name' => 'Leather Boots',
            'description' => 'Premium quality leather boots for men.',
        ]);

        $v1 = ProductVariant::create([
            'product_id' => $p1->id,
            'sku' => 'BOOT-42-RED',
            'price' => 140,
            'attributes' => ['size' => '42', 'color' => 'Red'],
        ]);

        Inventory::create(['product_variant_id' => $v1->id, 'quantity' => 20]);

        // Product 2
        $p2 = Product::create([
            'vendor_id' => $vendor1->id,
            'name' => 'Cotton Hat',
            'description' => 'Unisex cotton hat for daily use.',
        ]);

        $v2 = ProductVariant::create([
            'product_id' => $p2->id,
            'sku' => 'HAT-M-BLUE',
            'price' => 25,
            'attributes' => ['size' => 'M', 'color' => 'Blue'],
        ]);

        Inventory::create(['product_variant_id' => $v2->id, 'quantity' => 15]);

        // Product 3
        $p3 = Product::create([
            'vendor_id' => $vendor2->id,
            'name' => 'Running Sneakers',
            'description' => 'Lightweight running shoes.',
        ]);

        $v3 = ProductVariant::create([
            'product_id' => $p3->id,
            'sku' => 'RUN-40-WHITE',
            'price' => 55,
            'attributes' => ['size' => '40', 'color' => 'White'],
        ]);

        Inventory::create(['product_variant_id' => $v3->id, 'quantity' => 12]);

        // Product 4
        $p4 = Product::create([
            'vendor_id' => $vendor2->id,
            'name' => 'Travel Backpack',
            'description' => 'Durable backpack with 30L capacity.',
        ]);

        $v4 = ProductVariant::create([
            'product_id' => $p4->id,
            'sku' => 'BAG-30L-GREEN',
            'price' => 45,
            'attributes' => ['capacity' => '30L', 'color' => 'Green'],
        ]);

        Inventory::create(['product_variant_id' => $v4->id, 'quantity' => 10]);

        // Product 5
        $p5 = Product::create([
            'vendor_id' => $vendor1->id,
            'name' => 'Printed T-Shirt',
            'description' => '100% cotton premium T-shirt.',
        ]);

        $v5 = ProductVariant::create([
            'product_id' => $p5->id,
            'sku' => 'TS-L-BLACK',
            'price' => 15,
            'attributes' => ['size' => 'L', 'color' => 'Black'],
        ]);

        Inventory::create(['product_variant_id' => $v5->id, 'quantity' => 18]);
    }
}
