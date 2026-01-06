<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category; // Pastikan import model ini ada

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Menghapus data lama (opsional) agar tidak double saat di-run ulang
        Category::truncate();

        // Menambah data kategori
        Category::create(['name' => 'Elektronik']);
        Category::create(['name' => 'Alat Lab']);
        Category::create(['name' => 'Furniture']);
    }
}