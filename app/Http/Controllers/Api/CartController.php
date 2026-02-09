<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use Illuminate\Routing\Controller;
use App\Http\Resources\CartResource;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CartController extends Controller
{
    public function __construct(
        private CartService $cartService
    ) {}

    public function index(Request $request): CartResource
    {
        $cart = $this->cartService->getUserCart($request->user());
        return new CartResource($cart);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'productId' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        try {
            $this->cartService->addToCart(
                $request->user(),
                (int) $request->productId,
                (int) $request->quantity
            );
            return response()->json(['message' => 'Item added to cart']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Cart update error', ['error' => $e->getMessage(), 'user_id' => $request->user()->id]);
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function update(Request $request, int $itemId): JsonResponse
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        try {
            $this->cartService->updateQuantity($request->user(), $itemId, (int) $request->quantity);
            return response()->json(['message' => 'Cart updated']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Cart update error', ['error' => $e->getMessage(), 'user_id' => $request->user()->id]);
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function destroy(Request $request, int $itemId): JsonResponse
    {
        $this->cartService->removeFromCart($request->user(), $itemId);
        return response()->json(['message' => 'Item removed from cart']);
    }
}
