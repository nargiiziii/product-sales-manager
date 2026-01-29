<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        Product::create([
            'name' => 'Laptop',
            'price' => 1200,
            'quantity' => 10,
            'is_active' => true
        ]);

        Product::create([
            'name' => 'Phone',
            'price' => 800,
            'quantity' => 20,
            'is_active' => true
        ]);
    }
}
