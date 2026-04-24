<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    
    public function run()
    {
        $products = [
            ['name' => 'Soya Original', 'price' => 15000, 'stock' => 100],
            ['name' => 'Soya Coklat', 'price' => 18000, 'stock' => 100],
            ['name' => 'Soya Red Velvet', 'price' => 20000, 'stock' => 100],
            ['name' => 'Soya Strawberry', 'price' => 18000, 'stock' => 100],
        ];

        foreach ($products as $p) {
            \App\Models\Product::create($p);
        }
    }
}
