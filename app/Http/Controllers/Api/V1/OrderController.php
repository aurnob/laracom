<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Actions\CreateOrderAction;
use App\Actions\CancelOrderAction;
use App\Models\Order;
use Tymon\JWTAuth\Facades\JWTAuth;
use OpenApi\Annotations as OA;

/**
 * @OA\Tag(
 *     name="Orders",
 *     description="Order management endpoints"
 * )
 */
class OrderController extends Controller
{
    protected CreateOrderAction $createOrder;
    protected CancelOrderAction $cancelOrder;

    public function __construct(CreateOrderAction $createOrder, CancelOrderAction $cancelOrder)
    {
        $this->createOrder = $createOrder;
        $this->cancelOrder = $cancelOrder;
    }

    /**
     * @OA\Get(
     *     path="/api/v1/orders",
     *     tags={"Orders"},
     *     summary="List orders (Admin: all, Others: own only)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(response=200, description="Success")
     * )
     */
    public function index(Request $request)
    {
        $user = JWTAuth::parseToken()->authenticate();

        if ($user->role === 'Admin') {
            $orders = Order::with('items.variant.product')->paginate(20);
        } else {
            $orders = $user->orders()
                ->with('items.variant.product')
                ->paginate(20);
        }

        return response()->json($orders);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/orders",
     *     tags={"Orders"},
     *     summary="Create new order",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"items"},
     *             @OA\Property(
     *                 property="items",
     *                 type="array",
     *                 @OA\Items(
     *                     @OA\Property(property="variant_id", type="integer", example=3),
     *                     @OA\Property(property="quantity", type="integer", example=2),
     *                     @OA\Property(property="price", type="number", format="float", example=499.99)
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(response=201, description="Order created"),
     *     @OA\Response(response=403, description="Admins cannot create orders")
     * )
     */
    public function store(Request $request)
    {
        $user = JWTAuth::parseToken()->authenticate();

        if ($user->role === 'Admin') {
            return response()->json(['error' => 'Admins cannot place orders'], 403);
        }

        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.variant_id' => 'required|integer|exists:product_variants,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        $order = $this->createOrder->execute($user->id, $request->items);

        return response()->json(
            $order->load('items.variant.product'),
            201
        );
    }

    /**
     * @OA\Get(
     *     path="/api/v1/orders/{id}",
     *     tags={"Orders"},
     *     summary="View order details (Admin any, others only own)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Success"),
     *     @OA\Response(response=403, description="Unauthorized"),
     *     @OA\Response(response=404, description="Order not found")
     * )
     */
    public function show($id)
    {
        $user = JWTAuth::parseToken()->authenticate();

        $order = Order::with('items.variant.product')->findOrFail($id);

        if ($user->role !== 'Admin' && $order->user_id !== $user->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return response()->json($order);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/orders/{id}/cancel",
     *     tags={"Orders"},
     *     summary="Cancel an order",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Order cancelled successfully"),
     *     @OA\Response(response=403, description="Unauthorized"),
     *     @OA\Response(response=404, description="Order not found")
     * )
     */
    public function cancel($id)
    {
        $user = JWTAuth::parseToken()->authenticate();

        $order = Order::with('items')->findOrFail($id);

        if ($user->role !== 'Admin' && $order->user_id !== $user->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $order = $this->cancelOrder->execute($order);

        return response()->json([
            'message' => 'Order cancelled successfully',
            'order' => $order->load('items.variant.product')
        ]);
    }
}
