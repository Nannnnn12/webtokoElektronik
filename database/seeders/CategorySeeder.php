<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
                $categories = [
            ['nama' => 'Smartphone'],
            ['nama' => 'Laptop'],
            ['nama' => 'Tablet'],
            ['nama' => 'Aksesoris HP'],
            ['nama' => 'Komputer & Komponen'],
            ['nama' => 'Audio & Headphone'],
            ['nama' => 'Televisi'],
            ['nama' => 'Kamera'],
            ['nama' => 'Smartwatch'],
            ['nama' => 'Peralatan Gaming'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

    }
}
