<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use Illuminate\Routing\Controller;
use App\Http\Resources\OrderResource;
use App\Services\OrderService;
use App\Repos\OrderRepo;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class OrderController extends Controller
{
    public function __construct(
        private OrderService $orderService,
        private OrderRepo $orderRepo
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $orders = $this->orderRepo->getForUser($request->user());
        return OrderResource::collection($orders);
    }

    public function show(int $id): OrderResource
    {
        $order = $this->orderRepo->findById($id);

        if (!$order || $order->user_id !== auth()->id()) {
            abort(404);
        }

        return new OrderResource($order);
    }

    public function checkout(Request $request): JsonResponse
    {
        try {
            $order = $this->orderService->checkout($request->user());
            return response()->json([
                'message' => 'Order placed successfully',
                'order' => new OrderResource($order->load('items.product')),
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Checkout failed', ['error' => $e->getMessage(), 'user_id' => $request->user()->id]);
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
}
