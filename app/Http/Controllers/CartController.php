<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\AddToCartRequest;
use App\Models\CartItem;
use Illuminate\Http\JsonResponse;

class CartController extends Controller
{
    public function store(AddToCartRequest $request): JsonResponse
    {
        $user = $request->user();
        $product = Product::findOrFail($request->validated('product_id'));

        $cart = $user->cart()->firstOrCreate([]);
        
        $cart->items()->updateOrCreate(
            ['product_id' => $product->id],
            ['quantity' => \DB::raw("quantity + {$request->quantity}")]
        );

        if ($product->stock_quantity <= 5) {
            \App\Events\LowStockDetected::dispatch($product);
        }

        return response()->json(['message' => 'Item added']);
    }
}
