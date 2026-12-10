<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::insert([
            ['name' => 'Makanan', 'description' => 'Produk makanan'],
            ['name' => 'Minuman', 'description' => 'Produk minuman'],
            ['name' => 'Snack', 'description' => 'Makanan ringan'],
            ['name' => 'Sembako', 'description' => 'Kebutuhan pokok'],
            ['name' => 'Perlengkapan', 'description' => 'Barang kebutuhan lainnya'],
        ]);
    }
}