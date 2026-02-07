<?php

declare(strict_types=1);

namespace App\Repos;

use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductRepo
{
    public function getAllActive(int $perPage = 10): LengthAwarePaginator
    {
        return Product::active()->paginate($perPage);
    }

    public function findById(int $id): ?Product
    {
        return Product::find($id);
    }

    public function getLowStock(int $threshold): \Illuminate\Database\Eloquent\Collection
    {
        return Product::where('stock_quantity', '<=', $threshold)->get();
    }
}
