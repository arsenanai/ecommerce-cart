<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Product;
use App\Repos\ProductRepo;

class ProductService
{
    public function __construct(
        private ProductRepo $productRepo
    ) {}

    public function listActiveProducts(int $perPage = 10)
    {
        return $this->productRepo->getAllActive($perPage);
    }

    public function createProduct(array $data): Product
    {
        return Product::create($data);
    }

    public function updateProduct(Product $product, array $data): bool
    {
        return $product->update($data);
    }

    public function deleteProduct(Product $product): bool
    {
        return $product->delete();
    }
}
