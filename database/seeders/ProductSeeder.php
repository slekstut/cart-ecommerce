<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['name' => 'Laptop', 'price' => 999.99, 'stock_quantity' => 15, 'description' => 'High-performance laptop'],
            ['name' => 'Mouse', 'price' => 29.99, 'stock_quantity' => 50, 'description' => 'Wireless mouse'],
            ['name' => 'Keyboard', 'price' => 79.99, 'stock_quantity' => 30, 'description' => 'Mechanical keyboard'],
            ['name' => 'Monitor', 'price' => 299.99, 'stock_quantity' => 20, 'description' => '27-inch 4K monitor'],
            ['name' => 'Headphones', 'price' => 149.99, 'stock_quantity' => 25, 'description' => 'Noise-cancelling headphones'],
            ['name' => 'Webcam', 'price' => 89.99, 'stock_quantity' => 40, 'description' => 'HD webcam'],
            ['name' => 'USB Drive', 'price' => 19.99, 'stock_quantity' => 100, 'description' => '64GB USB drive'],
            ['name' => 'Tablet', 'price' => 399.99, 'stock_quantity' => 12, 'description' => '10-inch tablet'],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
