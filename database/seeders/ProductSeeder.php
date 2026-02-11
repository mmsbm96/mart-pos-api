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
            // Coffee
            [
                'name' => 'Espresso',
                'price' => 2.50,
                'category' => 'Coffee',
                'image' => '☕',
                'stock' => 100,
                'description' => 'Rich and bold espresso shot'
            ],
            [
                'name' => 'Cappuccino',
                'price' => 3.50,
                'category' => 'Coffee',
                'image' => '☕',
                'stock' => 100,
                'description' => 'Creamy cappuccino with foam'
            ],
            [
                'name' => 'Latte',
                'price' => 4.00,
                'category' => 'Coffee',
                'image' => '☕',
                'stock' => 100,
                'description' => 'Smooth and creamy latte'
            ],
            [
                'name' => 'Americano',
                'price' => 2.75,
                'category' => 'Coffee',
                'image' => '☕',
                'stock' => 80,
                'description' => 'Strong americano'
            ],
            // Pastry
            [
                'name' => 'Croissant',
                'price' => 3.00,
                'category' => 'Pastry',
                'image' => '🥐',
                'stock' => 50,
                'description' => 'Buttery croissant'
            ],
            [
                'name' => 'Blueberry Muffin',
                'price' => 4.50,
                'category' => 'Pastry',
                'image' => '🧁',
                'stock' => 40,
                'description' => 'Fresh blueberry muffin'
            ],
            [
                'name' => 'Baguette',
                'price' => 2.50,
                'category' => 'Pastry',
                'image' => '🥖',
                'stock' => 30,
                'description' => 'Fresh baguette'
            ],
            // Sandwich
            [
                'name' => 'Cheese Sandwich',
                'price' => 6.00,
                'category' => 'Sandwich',
                'image' => '🥪',
                'stock' => 25,
                'description' => 'Grilled cheese sandwich'
            ],
            [
                'name' => 'Ham & Swiss',
                'price' => 7.50,
                'category' => 'Sandwich',
                'image' => '🥪',
                'stock' => 20,
                'description' => 'Ham and swiss cheese sandwich'
            ],
            // Beverage
            [
                'name' => 'Orange Juice',
                'price' => 3.50,
                'category' => 'Beverage',
                'image' => '🧃',
                'stock' => 60,
                'description' => 'Fresh orange juice'
            ],
            [
                'name' => 'Iced Tea',
                'price' => 2.50,
                'category' => 'Beverage',
                'image' => '🧋',
                'stock' => 70,
                'description' => 'Refreshing iced tea'
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
