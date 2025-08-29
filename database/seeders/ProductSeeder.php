<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'category_id' => 1, // Smartphone
                'nama' => 'iPhone 14 Pro',
                'description' => 'Smartphone flagship dengan layar Super Retina XDR dan kamera 48MP.',
                'harga' => 19000000,
                'stok' => 20,
                'cover' => 'images/download.webp',
            ],
            [
                'category_id' => 1,
                'nama' => 'Samsung Galaxy S23',
                'description' => 'Android flagship dengan Snapdragon 8 Gen 2 dan kamera 200MP.',
                'harga' => 17000000,
                'stok' => 15,
                'cover' => 'images/download.webp',
            ],
            [
                'category_id' => 2, // Laptop
                'nama' => 'ASUS ROG Strix G15',
                'description' => 'Laptop gaming dengan Ryzen 7 dan RTX 3060.',
                'harga' => 25000000,
                'stok' => 10,
                'cover' => 'images/download.webp',
            ],
            [
                'category_id' => 2,
                'nama' => 'MacBook Air M2',
                'description' => 'Laptop tipis dengan performa Apple Silicon M2.',
                'harga' => 18000000,
                'stok' => 12,
                'cover' => 'images/download.webp',
            ],
            [
                'category_id' => 6, // Audio & Headphone
                'nama' => 'Sony WH-1000XM5',
                'description' => 'Headphone noise cancelling terbaik dengan kualitas audio premium.',
                'harga' => 6000000,
                'stok' => 30,
                'cover' => 'images/download.webp',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
