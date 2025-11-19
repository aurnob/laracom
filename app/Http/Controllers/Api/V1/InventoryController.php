<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use App\Repositories\ProductRepository;
use Tymon\JWTAuth\Facades\JWTAuth;
use OpenApi\Annotations as OA;

/**
 * @OA\Tag(name="Inventory", description="Inventory management")
 */
class InventoryController extends Controller
{
    protected ProductRepository $products;

    public function __construct(ProductRepository $products)
    {
        $this->products = $products;
    }

    /**
     * Add stock to a product variant
     *
     * @OA\Post(
     *     path="/api/v1/variants/{variant}/stock",
     *     tags={"Inventory"},
     *     summary="Add stock to a product variant",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="variant",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"quantity"},
     *             @OA\Property(property="quantity", type="integer", example=10),
     *             @OA\Property(property="reason", type="string", example="Purchase received")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Stock added",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="inventory", type="object")
     *         )
     *     ),
     *     @OA\Response(response=422, description="Validation error"),
     *     @OA\Response(response=404, description="Variant not found")
     * )
     */
    public function addStock(Request $request, ProductVariant $variant)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'reason' => 'nullable|string|max:255',
        ]);

        $user = null;
        try {
            $user = JWTAuth::parseToken()->authenticate();
        } catch (\Throwable $e) {
            // allow null user (system)
        }

        // call repository to increment inventory; pass performedBy (user id) optionally
        $performedBy = $user?->id ?? null;
        $this->products->incrementInventory($variant->id, (int)$request->quantity, $performedBy);

        $variant->load('inventory');

        return response()->json([
            'message' => 'Stock added successfully',
            'inventory' => $variant->inventory
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/inventory/{variant}",
     *     tags={"Inventory"},
     *     summary="Get inventory details for a product variant",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="variant",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Success",
     *         @OA\JsonContent(
     *             @OA\Property(property="variant_id", type="integer"),
     *             @OA\Property(property="product_id", type="integer"),
     *             @OA\Property(property="quantity", type="integer"),
     *             @OA\Property(property="low_stock_threshold", type="integer")
     *         )
     *     ),
     *     @OA\Response(response=404, description="Variant not found")
     * )
     */
    public function show(ProductVariant $variant)
    {
        return response()->json([
            'variant_id' => $variant->id,
            'product_id' => $variant->product_id,
            'quantity' => $variant->inventory?->quantity ?? 0,
            'low_stock_threshold' => $variant->inventory?->low_stock_threshold ?? 5,
        ]);
    }
}
