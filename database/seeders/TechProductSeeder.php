<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TechProduct;

class TechProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Laptop', 'category' => 'Computers', 'brand' => 'Dell', 'price' => 45000, 'stock' => 10],
            ['name' => 'Smartphone', 'category' => 'Mobile', 'brand' => 'Samsung', 'price' => 25000, 'stock' => 20],
            ['name' => 'Tablet', 'category' => 'Mobile', 'brand' => 'Apple', 'price' => 30000, 'stock' => 15],
            ['name' => 'Monitor', 'category' => 'Display', 'brand' => 'LG', 'price' => 12000, 'stock' => 8],
            ['name' => 'Keyboard', 'category' => 'Accessories', 'brand' => 'Logitech', 'price' => 1500, 'stock' => 50],
            ['name' => 'Mouse', 'category' => 'Accessories', 'brand' => 'Razer', 'price' => 2000, 'stock' => 40],
            ['name' => 'Printer', 'category' => 'Office', 'brand' => 'HP', 'price' => 8000, 'stock' => 5],
            ['name' => 'Router', 'category' => 'Networking', 'brand' => 'TP-Link', 'price' => 2500, 'stock' => 12],
            ['name' => 'Headphones', 'category' => 'Audio', 'brand' => 'Sony', 'price' => 3500, 'stock' => 25],
            ['name' => 'Camera', 'category' => 'Photography', 'brand' => 'Canon', 'price' => 40000, 'stock' => 7],
        ];

        foreach ($products as $product) {
            TechProduct::create($product);
        }
    }
}
