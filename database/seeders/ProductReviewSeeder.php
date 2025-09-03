<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = Product::all();
        $users = User::where('role', 'customer')->get();

        if ($products->isEmpty() || $users->isEmpty()) {
            return;
        }

        $reviewTitles = [
            'Great product!',
            'Love it!',
            'Excellent quality',
            'Highly recommended',
            'Perfect!',
            'Amazing!',
            'Good value',
            'Beautiful design',
            'Fast shipping',
            'Exactly as described',
        ];

        $reviewTexts = [
            'This product exceeded my expectations. The quality is outstanding and it arrived quickly.',
            'I am very satisfied with this purchase. The product is exactly as described.',
            'Great quality and fast delivery. I would definitely buy again.',
            'The product is beautiful and well-made. Highly recommend to others.',
            'Excellent customer service and the product is perfect for my needs.',
            'Love this product! It\'s exactly what I was looking for.',
            'Good value for money. The quality is impressive.',
            'Fast shipping and the product arrived in perfect condition.',
            'This is a great product. I\'m very happy with my purchase.',
            'The product is amazing and the seller is very professional.',
        ];

        foreach ($products as $product) {
            // Create 3-8 reviews per product
            $reviewCount = rand(3, 8);
            
            for ($i = 0; $i < $reviewCount; $i++) {
                $user = $users->random();
                
                // Check if user already reviewed this product
                if ($product->hasUserReviewed($user->id)) {
                    continue;
                }

                ProductReview::create([
                    'product_id' => $product->id,
                    'user_id' => $user->id,
                    'rating' => rand(3, 5), // Mostly positive reviews
                    'title' => $reviewTitles[array_rand($reviewTitles)],
                    'review' => $reviewTexts[array_rand($reviewTexts)],
                    'is_verified_purchase' => rand(0, 1) == 1, // Random verified purchase
                    'is_approved' => true,
                    'helpful_votes' => rand(0, 5) > 0 ? array_rand($users->toArray(), rand(1, min(5, $users->count()))) : null,
                ]);
            }
        }
    }
}
