<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Enums\UserRole;
use Tymon\JWTAuth\Facades\JWTAuth;
use OpenApi\Annotations as OA;

/**
 * @OA\Tag(
 *     name="Products",
 *     description="Products management APIs"
 * )
 */
class ProductController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/v1/products",
     *     tags={"Products"},
     *     summary="Get product list with variants & inventory",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(response=200, description="Success")
     * )
     */
    public function index(Request $request)
    {
        $products = Product::with('variants.inventory')->paginate(15);
        return response()->json($products);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/products",
     *     tags={"Products"},
     *     summary="Create a new product (admin/Vendor)",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name"},
     *             @OA\Property(property="name", type="string", example="Samsung Galaxy S24"),
     *             @OA\Property(property="description", type="string", example="Latest Samsung flagship phone")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Product Created"),
     *     @OA\Response(response=403, description="Forbidden")
     * )
     */
    public function store(Request $request)
    {
        $user = JWTAuth::parseToken()->authenticate();

        if (!in_array($user->role, [UserRole::admin->value, UserRole::vendor->value])) {
            return response()->json(['error' => 'Only admin or Vendor can create products'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // If vendor, assign vendor_id
        $validated['vendor_id'] = $user->role === UserRole::vendor->value ? $user->id : null;

        $product = Product::create($validated);

        return response()->json($product, 201);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/products/{id}",
     *     tags={"Products"},
     *     summary="Get a single product with variants & inventory",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Success"),
     *     @OA\Response(response=404, description="Not Found")
     * )
     */
    public function show(Product $product)
    {
        return response()->json(
            $product->load('variants.inventory')
        );
    }

    /**
     * @OA\Put(
     *     path="/api/v1/products/{id}",
     *     tags={"Products"},
     *     summary="Update product details",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string"),
     *             @OA\Property(property="description", type="string")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Updated"),
     *     @OA\Response(response=403, description="Forbidden")
     * )
     */
    public function update(Request $request, Product $product)
    {
        $user = JWTAuth::parseToken()->authenticate();

        // Vendor must own the product
        if ($user->role === UserRole::vendor->value && $product->vendor_id !== $user->id) {
            return response()->json(['error' => 'You can update only your own products'], 403);
        }

        if ($user->role === UserRole::customer->value) {
            return response()->json(['error' => 'customer cannot update products'], 403);
        }

        $product->update(
            $request->only(['name', 'description'])
        );

        return response()->json($product);
    }

    /**
     * @OA\Delete(
     *     path="/api/v1/products/{id}",
     *     tags={"Products"},
     *     summary="Delete a product",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=204, description="Deleted"),
     *     @OA\Response(response=403, description="Forbidden")
     * )
     */
    public function destroy(Product $product)
    {
        $user = JWTAuth::parseToken()->authenticate();

        if ($user->role === UserRole::vendor->value && $product->vendor_id !== $user->id) {
            return response()->json(['error' => 'You can delete only your own products'], 403);
        }

        if ($user->role === UserRole::customer->value) {
            return response()->json(['error' => 'customer cannot delete products'], 403);
        }

        $product->delete();

        return response()->json(null, 204);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/products/search",
     *     tags={"Products"},
     *     summary="Search products",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="q",
     *         in="query",
     *         required=true,
     *         @OA\Schema(type="string", example="iPhone 15")
     *     ),
     *     @OA\Response(response=200, description="Success")
     * )
     */
    public function search(Request $request)
    {
        $q = $request->input('q');

        $products = Product::query()
            ->where('name', 'like', "%{$q}%")
            ->orWhere('description', 'like', "%{$q}%")
            ->with('variants.inventory')
            ->get();

        return response()->json($products);
    }
}
