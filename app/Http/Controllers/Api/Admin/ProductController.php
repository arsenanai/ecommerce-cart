<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    public function __construct(
        private ProductService $productService
    ) {}

    public function index(): AnonymousResourceCollection
    {
        $products = Product::latest()->paginate(20);
        return ProductResource::collection($products);
    }

    public function store(Request $request): ProductResource
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stockQuantity' => 'required|integer|min:0',
            'isActive' => 'boolean',
        ]);

        // Map camelCase to snake_case
        $mappedData = [
            'name' => $data['name'],
            'description' => $data['description'],
            'price' => $data['price'],
            'stock_quantity' => $data['stockQuantity'],
            'is_active' => $data['isActive'] ?? true,
        ];

        $product = $this->productService->createProduct($mappedData);
        return new ProductResource($product);
    }

    public function update(Request $request, Product $product): ProductResource
    {
        $data = $request->validate([
            'name' => 'string|max:255',
            'description' => 'nullable|string',
            'price' => 'numeric|min:0',
            'stockQuantity' => 'integer|min:0',
            'isActive' => 'boolean',
        ]);

        $mappedData = [];
        if (isset($data['name'])) $mappedData['name'] = $data['name'];
        if (isset($data['description'])) $mappedData['description'] = $data['description'];
        if (isset($data['price'])) $mappedData['price'] = $data['price'];
        if (isset($data['stockQuantity'])) $mappedData['stock_quantity'] = $data['stockQuantity'];
        if (isset($data['isActive'])) $mappedData['is_active'] = $data['isActive'];

        $this->productService->updateProduct($product, $mappedData);
        return new ProductResource($product->fresh());
    }

    public function destroy(Product $product): JsonResponse
    {
        $this->productService->deleteProduct($product);
        return response()->json(['message' => 'Product deleted']);
    }
}
