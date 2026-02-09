<?php

declare(strict_types=1);

namespace App\Repos;

use App\Models\Order;
use App\Models\User;
use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Collection;

class OrderRepo
{
    public function create(array $data): Order
    {
        return Order::create($data);
    }

    public function getForUser(User $user): Collection
    {
        return $user->orders()->latest()->get();
    }

    public function findById(int $id): ?Order
    {
        return Order::with('items.product')->find($id);
    }

    public function getDailySales(\DateTimeInterface $date): Collection
    {
        return Order::whereDate('created_at', $date)
            ->where('status', OrderStatus::Completed)
            ->with('items.product')
            ->get();
    }
}
