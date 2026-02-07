<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    public function __construct(
        private ProductService $productService
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $products = $this->productService->listActiveProducts();
        return ProductResource::collection($products);
    }

    public function show(int $id): ProductResource
    {
        $products = $this->productService->listActiveProducts();
        $product = $products->getCollection()->firstWhere('id', $id);

        if (!$product) {
            abort(404);
        }

        return new ProductResource($product);
    }
}
