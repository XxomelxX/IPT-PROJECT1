<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all();

        $products = [
            // Shoes
            ['name' => 'Nike Air Max 270', 'description' => 'Comfortable running shoes with Air Max technology', 'price' => 150.00, 'stock' => 25, 'category_id' => $categories->where('name', 'Shoes')->first()->id],
            ['name' => 'Adidas Ultraboost 22', 'description' => 'High-performance running shoes', 'price' => 180.00, 'stock' => 20, 'category_id' => $categories->where('name', 'Shoes')->first()->id],

            // Dress
            ['name' => 'Summer Floral Dress', 'description' => 'Light and breezy summer dress with floral patterns', 'price' => 45.99, 'stock' => 15, 'category_id' => $categories->where('name', 'Dress')->first()->id],
            ['name' => 'Evening Cocktail Dress', 'description' => 'Elegant black cocktail dress for special occasions', 'price' => 89.99, 'stock' => 8, 'category_id' => $categories->where('name', 'Dress')->first()->id],

            // T-Shirt
            ['name' => 'Cotton Crew Neck T-Shirt', 'description' => 'Classic white cotton t-shirt', 'price' => 12.99, 'stock' => 50, 'category_id' => $categories->where('name', 'T-Shirt')->first()->id],
            ['name' => 'Graphic Print T-Shirt', 'description' => 'Cool graphic print t-shirt for casual wear', 'price' => 18.99, 'stock' => 30, 'category_id' => $categories->where('name', 'T-Shirt')->first()->id],

            // Shirt
            ['name' => 'Button-Down Oxford Shirt', 'description' => 'Classic button-down shirt in blue', 'price' => 29.99, 'stock' => 25, 'category_id' => $categories->where('name', 'Shirt')->first()->id],
            ['name' => 'Polo Shirt', 'description' => 'Comfortable polo shirt for casual occasions', 'price' => 24.99, 'stock' => 35, 'category_id' => $categories->where('name', 'Shirt')->first()->id],

            // Pants
            ['name' => 'Blue Jeans', 'description' => 'Classic blue denim jeans', 'price' => 49.99, 'stock' => 40, 'category_id' => $categories->where('name', 'Pants')->first()->id],
            ['name' => 'Chinos', 'description' => 'Comfortable khaki chinos', 'price' => 39.99, 'stock' => 28, 'category_id' => $categories->where('name', 'Pants')->first()->id],

            // Bags
            ['name' => 'Leather Handbag', 'description' => 'Elegant brown leather handbag', 'price' => 89.99, 'stock' => 12, 'category_id' => $categories->where('name', 'Bags')->first()->id],
            ['name' => 'Backpack', 'description' => 'Durable backpack for daily use', 'price' => 34.99, 'stock' => 22, 'category_id' => $categories->where('name', 'Bags')->first()->id],

            // Makeup
            ['name' => 'Foundation', 'description' => 'Liquid foundation for flawless skin', 'price' => 29.99, 'stock' => 18, 'category_id' => $categories->where('name', 'Makeup')->first()->id],
            ['name' => 'Lipstick Set', 'description' => 'Set of 5 different lipstick shades', 'price' => 19.99, 'stock' => 25, 'category_id' => $categories->where('name', 'Makeup')->first()->id],

            // Appliances
            ['name' => 'Blender', 'description' => 'High-speed kitchen blender', 'price' => 79.99, 'stock' => 10, 'category_id' => $categories->where('name', 'Appliances')->first()->id],
            ['name' => 'Coffee Maker', 'description' => 'Automatic drip coffee maker', 'price' => 59.99, 'stock' => 15, 'category_id' => $categories->where('name', 'Appliances')->first()->id],

            // Toys
            ['name' => 'Building Blocks Set', 'description' => 'Creative building blocks for children', 'price' => 24.99, 'stock' => 30, 'category_id' => $categories->where('name', 'Toys')->first()->id],
            ['name' => 'Stuffed Teddy Bear', 'description' => 'Soft and cuddly teddy bear', 'price' => 14.99, 'stock' => 20, 'category_id' => $categories->where('name', 'Toys')->first()->id],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
