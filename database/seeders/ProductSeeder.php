<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Wireless Mouse',
                'description' => 'A comfortable wireless mouse for daily use.',
                'price' => 19.99,
                'stock_quantity' => 50,
            ],
            [
                'name' => 'Mechanical Keyboard',
                'description' => 'RGB backlit mechanical keyboard with blue switches.',
                'price' => 59.99,
                'stock_quantity' => 20,
            ],
            [
                'name' => 'Gaming Monitor',
                'description' => '24-inch 144Hz gaming monitor.',
                'price' => 149.99,
                'stock_quantity' => 10,
            ],
            [
                'name' => 'USB-C Cable',
                'description' => '2-meter durable USB-C to USB-C cable.',
                'price' => 9.99,
                'stock_quantity' => 100,
            ],
            [
                'name' => 'Laptop Stand',
                'description' => 'Adjustable aluminum laptop stand.',
                'price' => 29.99,
                'stock_quantity' => 30,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
