<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductReview;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ProductReviewController extends Controller
{
    /**
     * Store a new review for a product.
     */
    public function store(Request $request, Product $product): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:255',
            'review' => 'nullable|string|max:2000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Check if user is authenticated
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'You must be logged in to write a review'
            ], 401);
        }

        $user = Auth::user();

        // Check if user has already reviewed this product
        if ($product->hasUserReviewed($user->id)) {
            return response()->json([
                'success' => false,
                'message' => 'You have already reviewed this product'
            ], 400);
        }

        // Check if user has purchased this product (for verified purchase)
        $hasPurchased = Order::where('customer_id', $user->id)
            ->where('status', 'completed')
            ->whereHas('orderItems', function($query) use ($product) {
                $query->where('product_id', $product->id);
            })
            ->exists();

        $review = ProductReview::create([
            'product_id' => $product->id,
            'user_id' => $user->id,
            'rating' => $request->rating,
            'title' => $request->title,
            'review' => $request->review,
            'is_verified_purchase' => $hasPurchased,
            'is_approved' => true, // Auto-approve for now, can be changed to require admin approval
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Review submitted successfully',
            'review' => $review->load('user')
        ], 201);
    }

    /**
     * Update an existing review.
     */
    public function update(Request $request, ProductReview $review): JsonResponse
    {
        // Check if user owns this review
        if ($review->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'You can only edit your own reviews'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:255',
            'review' => 'nullable|string|max:2000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $review->update([
            'rating' => $request->rating,
            'title' => $request->title,
            'review' => $request->review,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Review updated successfully',
            'review' => $review->load('user')
        ]);
    }

    /**
     * Delete a review.
     */
    public function destroy(ProductReview $review): JsonResponse
    {
        // Check if user owns this review or is admin
        if ($review->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'You can only delete your own reviews'
            ], 403);
        }

        $review->delete();

        return response()->json([
            'success' => true,
            'message' => 'Review deleted successfully'
        ]);
    }

    /**
     * Toggle helpful vote for a review.
     */
    public function toggleHelpful(ProductReview $review): JsonResponse
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'You must be logged in to vote'
            ], 401);
        }

        $review->toggleHelpfulVote(Auth::id());

        return response()->json([
            'success' => true,
            'helpful_votes_count' => $review->helpful_votes_count,
            'is_helpful' => $review->isHelpfulByUser(Auth::id())
        ]);
    }

    /**
     * Get reviews for a product with pagination.
     */
    public function index(Request $request, Product $product): JsonResponse
    {
        $perPage = $request->get('per_page', 10);
        $rating = $request->get('rating');
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');

        $query = $product->approvedReviews()->with('user');

        if ($rating) {
            $query->byRating($rating);
        }

        $reviews = $query->orderBy($sortBy, $sortOrder)->paginate($perPage);

        return response()->json([
            'success' => true,
            'reviews' => $reviews,
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'average_rating' => $product->average_rating,
                'reviews_count' => $product->reviews_count,
                'rating_distribution' => $product->rating_distribution,
            ]
        ]);
    }
}
