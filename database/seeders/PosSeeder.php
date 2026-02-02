<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class PosSeeder extends Seeder
{
    public function run(): void
    {
        $drinks = Category::create(['name' => 'Drinks']);
        $snacks = Category::create(['name' => 'Snacks']);
        $food = Category::create(['name' => 'Food']);

        Product::create([
            'name' => 'Coca Cola',
            'price' => 1.50,
            'stock' => 50,
            'category_id' => $drinks->id
        ]);

        Product::create([
            'name' => 'Pepsi',
            'price' => 1.25,
            'stock' => 40,
            'category_id' => $drinks->id
        ]);

        Product::create([
            'name' => 'Lays Chips',
            'price' => 2.00,
            'stock' => 30,
            'category_id' => $snacks->id
        ]);

        Product::create([
            'name' => 'Sandwich',
            'price' => 3.50,
            'stock' => 20,
            'category_id' => $food->id
        ]);
    }
}
