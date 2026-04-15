<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Shoes', 'description' => 'Footwear including sneakers, boots, sandals, and more'],
            ['name' => 'Dress', 'description' => 'Dresses for various occasions and styles'],
            ['name' => 'T-Shirt', 'description' => 'Casual t-shirts and tops'],
            ['name' => 'Shirt', 'description' => 'Formal and casual shirts'],
            ['name' => 'Pants', 'description' => 'Trousers, jeans, and pants of all types'],
            ['name' => 'Bags', 'description' => 'Handbags, backpacks, wallets, and accessories'],
            ['name' => 'Makeup', 'description' => 'Cosmetics and beauty products'],
            ['name' => 'Appliances', 'description' => 'Home and kitchen appliances'],
            ['name' => 'Toys', 'description' => 'Children\'s toys and games'],
            ['name' => 'Electronics', 'description' => 'Electronic devices and gadgets'],
            ['name' => 'Books', 'description' => 'Books and reading materials'],
            ['name' => 'Jewelry', 'description' => 'Necklaces, rings, earrings, and accessories'],
            ['name' => 'Sports', 'description' => 'Sports equipment and accessories'],
            ['name' => 'Home & Garden', 'description' => 'Home improvement and garden supplies'],
            ['name' => 'Health & Beauty', 'description' => 'Health products and beauty items'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
