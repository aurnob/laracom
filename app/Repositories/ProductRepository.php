<?php

namespace App\Repositories;

use App\Models\ProductVariant;
use App\Models\Inventory;
use Illuminate\Support\Facades\DB;
use App\Events\LowStockDetected;

class ProductRepository
{
    public function decrementInventory(int $variantId, int $qty): bool
    {
        return DB::transaction(function () use ($variantId, $qty) {
            $variant = ProductVariant::with('inventory')->lockForUpdate()->findOrFail($variantId);
            $inventory = $variant->inventory;

            if (!$inventory || $inventory->quantity < $qty) {
                throw new \Exception("Insufficient stock for Variant {$variantId}");
            }

            $inventory->quantity -= $qty;
            $inventory->save();

            // Fire low stock event
            if ($inventory->quantity <= $inventory->low_stock_threshold) {
                event(new LowStockDetected($variant, $inventory));
            }

            return true;
        });
    }

    public function incrementInventory(int $variantId, int $qty): bool
    {
        return DB::transaction(function () use ($variantId, $qty) {
            $variant = ProductVariant::with('inventory')->lockForUpdate()->findOrFail($variantId);

            $inventory = $variant->inventory ?? Inventory::create([
                'product_variant_id' => $variantId,
                'quantity' => 0,
                'low_stock_threshold' => 5,
            ]);

            $inventory->quantity += $qty;
            $inventory->save();

            return true;
        });
    }
}
