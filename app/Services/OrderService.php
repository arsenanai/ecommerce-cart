<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Models\Order;
use App\Repos\OrderRepo;
use App\Repos\CartRepo;
use App\Enums\OrderStatus;
use App\Jobs\LowStockNotificationJob;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(
        private OrderRepo $orderRepo,
        private CartRepo $cartRepo
    ) {}

    public function checkout(User $user): Order
    {
        return DB::transaction(function () use ($user) {
            $cart = $this->cartRepo->getForUser($user);
            $total = $cart->getTotal();

            if ($total <= 0) {
                throw new \Exception('Cart is empty');
            }

            if ($user->balance < $total) {
                throw new \Exception('Insufficient balance');
            }

            // Create Order
            $order = $this->orderRepo->create([
                'user_id' => $user->id,
                'status' => OrderStatus::Completed,
                'total_amount' => $total,
            ]);

            foreach ($cart->items as $item) {
                $product = $item->product;

                if ($product->stock_quantity < $item->quantity) {
                    throw new \Exception("Insufficient stock for {$product->name}");
                }

                // Deduct stock
                $product->decrement('stock_quantity', $item->quantity);

                // Create Order Item
                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $item->quantity,
                    'unit_price' => $product->price,
                ]);

                // Check low stock
                $threshold = (int) Setting::get('low_stock_threshold', 5);
                if ($product->stock_quantity <= $threshold) {
                    LowStockNotificationJob::dispatch($product);
                }
            }

            // Deduct user balance
            $user->decrement('balance', $total);

            // Clear cart
            $this->cartRepo->clear($cart);

            return $order;
        });
    }
}
