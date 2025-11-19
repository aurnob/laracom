<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderStatusService;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use OpenApi\Annotations as OA;

/**
 * @OA\Tag(
 *     name="Order Status",
 *     description="Order workflow update endpoints"
 * )
 */
class OrderStatusController extends Controller
{
    protected OrderStatusService $service;

    public function __construct(OrderStatusService $service)
    {
        $this->service = $service;
    }

    /**
     * @OA\Put(
     *     path="/api/v1/orders/{id}/status",
     *     tags={"Orders"},
     *     summary="Update order status (Admin only)",
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id", in="path", required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"status"},
     *             @OA\Property(property="status", type="string", example="processing")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Status updated"),
     *     @OA\Response(response=422, description="Invalid transition")
     * )
     */
    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $user = JWTAuth::parseToken()->authenticate();

        if ($user->role !== 'admin') {
            return response()->json(['error' => 'Only admin can update order status'], 403);
        }

        $newStatus = $request->status;
        $oldStatus = $order->status;

        // Validate allowed transitions
        if (!$this->service->canTransition($oldStatus, $newStatus)) {
            return response()->json([
                'error' => "Invalid transition: $oldStatus → $newStatus"
            ], 422);
        }

        // Auto-restore stock when cancelling an order
        if ($newStatus === 'cancelled') {
            $this->service->restoreStock($order);
        }

        $order->update(['status' => $newStatus]);

        return response()->json([
            'message' => 'Order status updated',
            'order' => $order
        ]);
    }
}
