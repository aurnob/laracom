<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use League\Csv\Reader;
use League\Csv\Statement;
use OpenApi\Annotations as OA;

/**
 * @OA\Tag(
 *     name="Product Import",
 *     description="Bulk import products and variants via CSV"
 * )
 */
class ProductImportController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/v1/products/import",
     *     tags={"Product Import"},
     *     summary="Import products & variants from CSV file",
     *     security={{"bearerAuth":{}}},
     *
     *     @OA\RequestBody(
     *         required=true,
     *         description="CSV file with product and variant data",
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 type="object",
     *                 required={"file"},
     *                 @OA\Property(
     *                     property="file",
     *                     type="string",
     *                     format="binary",
     *                     description="CSV file containing product and variant data"
     *                 ),
     *                 example={
     *                     "file": "products.csv"
     *                 }
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Products imported successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Products imported successfully"),
     *             @OA\Property(property="imported_count", type="integer", example=15)
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Invalid file format",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string", example="The file must be a valid CSV.")
     *         )
     *     )
     * )
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt'
        ]);

        $csv = Reader::createFromPath($request->file('file')->getRealPath(), 'r');
        $csv->setHeaderOffset(0);

        $records = (new Statement())->process($csv);

        $importedCount = 0;

        foreach ($records as $record) {

            // Create product
            $product = Product::create([
                'name'        => $record['name'],
                'description' => $record['description'] ?? null,
                'vendor_id'   => $record['vendor_id'] ?? null,
            ]);

            // Handle Product Variants (if exists)
            if (!empty($record['variants'])) {
                /**
                 * Expecting JSON like:
                 * [
                 *   {"sku":"SKU123", "price":1500, "attributes":{"color":"Red","size":"L"}},
                 *   {"sku":"SKU124", "price":1600, "attributes":{"color":"Blue","size":"M"}}
                 * ]
                 */
                $variants = json_decode($record['variants'], true);

                if (is_array($variants)) {
                    foreach ($variants as $variant) {
                        $repo = app(\App\Repositories\ProductRepository::class);

                        $variantModel = ProductVariant::create([
                            'product_id' => $product->id,
                            'sku'        => $variant['sku'] ?? null,
                            'attributes' => $variant['attributes'] ?? [],
                            'price'      => $variant['price'] ?? 0,
                        ]);

                        $repo->incrementInventory($variantModel->id, $variant['quantity'] ?? 0);
                    }
                }
            }

            $importedCount++;
        }

        return response()->json([
            'message' => 'Products imported successfully',
            'imported_count' => $importedCount
        ]);
    }
}
