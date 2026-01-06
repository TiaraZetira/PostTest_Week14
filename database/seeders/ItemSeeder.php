<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
        public function run(): void
    {
        \App\Models\Item::create([
            'name' => 'Mikroskop Digital',
            'description' => 'Mikroskop resolusi tinggi untuk lab biologi',
            'stock_total' => 5,
        ]);

        \App\Models\Item::create([
            'name' => 'Solder Listrik',
            'description' => 'Solder 40W untuk rakitan elektronik',
            'stock_total' => 10,
        ]);
    }
}
