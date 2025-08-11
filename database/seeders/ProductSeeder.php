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
            [
                'name' => 'Elegant Pearl Earrings',
                'category' => 'Earrings',
                'price' => 299.99,
                'stock' => 50,
                'description' => 'Beautiful pearl earrings perfect for any occasion. Handcrafted with genuine freshwater pearls.',
                'status' => 'active',
            ],
            [
                'name' => 'Silver Chain Necklace',
                'category' => 'Necklaces',
                'price' => 199.99,
                'stock' => 30,
                'description' => 'Elegant silver chain necklace with a delicate design. Perfect for everyday wear.',
                'status' => 'active',
            ],
            [
                'name' => 'Rose Gold Bracelet',
                'category' => 'Bracelets',
                'price' => 399.99,
                'stock' => 25,
                'description' => 'Stunning rose gold bracelet with intricate detailing. A perfect gift for any special occasion.',
                'status' => 'active',
            ],
            [
                'name' => 'Diamond Ring',
                'category' => 'Rings',
                'price' => 899.99,
                'stock' => 10,
                'description' => 'Exquisite diamond ring with brilliant cut stones. A timeless piece of jewelry.',
                'status' => 'active',
            ],
            [
                'name' => 'Crystal Hair Accessory',
                'category' => 'Others',
                'price' => 149.99,
                'stock' => 40,
                'description' => 'Beautiful crystal hair accessory that adds sparkle to any hairstyle.',
                'status' => 'active',
            ],
            [
                'name' => 'Gold Hoop Earrings',
                'category' => 'Earrings',
                'price' => 249.99,
                'stock' => 35,
                'description' => 'Classic gold hoop earrings with a modern twist. Suitable for both casual and formal wear.',
                'status' => 'active',
            ],
            [
                'name' => 'Layered Necklace Set',
                'category' => 'Necklaces',
                'price' => 349.99,
                'stock' => 20,
                'description' => 'Trendy layered necklace set with multiple chains of varying lengths.',
                'status' => 'active',
            ],
            [
                'name' => 'Charm Bracelet',
                'category' => 'Bracelets',
                'price' => 179.99,
                'stock' => 45,
                'description' => 'Personalizable charm bracelet with beautiful engravings and meaningful symbols.',
                'status' => 'active',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
