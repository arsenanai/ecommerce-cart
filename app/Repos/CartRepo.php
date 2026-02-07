<?php

declare(strict_types=1);

namespace App\Repos;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\User;

class CartRepo
{
    public function getForUser(User $user): Cart
    {
        return $user->cart ?: $user->cart()->create();
    }

    public function addItem(Cart $cart, int $productId, int $quantity): CartItem
    {
        $item = $cart->items()->where('product_id', $productId)->first();

        if ($item) {
            $item->increment('quantity', $quantity);
            return $item;
        }

        return $cart->items()->create([
            'product_id' => $productId,
            'quantity' => $quantity,
        ]);
    }

    public function updateItem(Cart $cart, int $itemId, int $quantity): bool
    {
        return (bool) $cart->items()->where('id', $itemId)->update(['quantity' => $quantity]);
    }

    public function removeItem(Cart $cart, int $itemId): bool
    {
        return (bool) $cart->items()->where('id', $itemId)->delete();
    }

    public function clear(Cart $cart): void
    {
        $cart->items()->delete();
    }
}
