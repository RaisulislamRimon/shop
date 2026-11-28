<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            'Electronics' => [
                ['name' => 'Wireless Headphones', 'price' => 59.90, 'stock' => 25, 'description' => 'Over-ear wireless headphones with noise isolation and up to 30 hours of battery life.'],
                ['name' => 'Smart Watch', 'price' => 129.00, 'stock' => 15, 'description' => 'Track your steps, heart rate and sleep with a bright AMOLED display and 7-day battery.'],
                ['name' => 'Bluetooth Speaker', 'price' => 39.50, 'stock' => 40, 'description' => 'Compact waterproof speaker with rich bass, perfect for trips and outdoor evenings.'],
            ],
            'Fashion' => [
                ['name' => 'Cotton T-Shirt', 'price' => 19.99, 'stock' => 60, 'description' => 'Soft 100% cotton t-shirt with a relaxed fit. Available in classic colours.'],
                ['name' => 'Denim Jacket', 'price' => 79.00, 'stock' => 20, 'description' => 'Timeless denim jacket with a comfortable stretch fit and button front.'],
                ['name' => 'Running Sneakers', 'price' => 89.95, 'stock' => 18, 'description' => 'Lightweight running shoes with a breathable mesh upper and cushioned sole.'],
            ],
            'Home & Living' => [
                ['name' => 'Ceramic Mug Set', 'price' => 24.00, 'stock' => 30, 'description' => 'Set of four hand-finished ceramic mugs, dishwasher and microwave safe.'],
                ['name' => 'Table Lamp', 'price' => 45.00, 'stock' => 12, 'description' => 'Warm bedside table lamp with a linen shade and a simple wooden base.'],
            ],
            'Books' => [
                ['name' => 'Laravel for Beginners', 'price' => 29.00, 'stock' => 50, 'description' => 'A practical introduction to building web applications with PHP and Laravel.'],
                ['name' => 'The Art of Clean Code', 'price' => 25.50, 'stock' => 35, 'description' => 'Simple habits and techniques for writing code that other people can read.'],
            ],
        ];

        foreach ($catalog as $categoryName => $products) {
            $category = Category::where('name', $categoryName)->first();

            foreach ($products as $product) {
                Product::firstOrCreate(
                    ['slug' => Str::slug($product['name'])],
                    [
                        'category_id' => $category?->id,
                        'name' => $product['name'],
                        'description' => $product['description'],
                        'price' => $product['price'],
                        'stock' => $product['stock'],
                        'is_active' => true,
                    ],
                );
            }
        }
    }
}
