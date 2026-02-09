<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Cart;
use App\Models\User;
use App\Models\Product;
use App\Repos\CartRepo;
use App\Repos\ProductRepo;

class CartService
{
    public function __construct(
        private CartRepo $cartRepo,
        private ProductRepo $productRepo
    ) {}

    public function getUserCart(User $user): Cart
    {
        return $this->cartRepo->getForUser($user);
    }

    public function addToCart(User $user, int $productId, int $quantity): void
    {
        $product = $this->productRepo->findById($productId);

        if (!$product) {
            throw new \Exception('Product not found');
        }

        $cart = $this->getUserCart($user);
        $item = $cart->items()->where('product_id', $productId)->first();
        $currentQuantity = $item ? $item->quantity : 0;

        if ($product->stock_quantity < ($currentQuantity + $quantity)) {
            throw new \Exception('Insufficient stock');
        }

        $this->cartRepo->addItem($cart, $productId, $quantity);
    }

    public function updateQuantity(User $user, int $itemId, int $quantity): void
    {
        $cart = $this->getUserCart($user);
        $item = $cart->items()->find($itemId);

        if (!$item) {
            throw new \Exception('Cart item not found');
        }

        if ($item->product->stock_quantity < $quantity) {
            throw new \Exception('Insufficient stock');
        }

        $this->cartRepo->updateItem($cart, $itemId, $quantity);
    }

    public function removeFromCart(User $user, int $itemId): void
    {
        $cart = $this->getUserCart($user);
        $this->cartRepo->removeItem($cart, $itemId);
    }
}
