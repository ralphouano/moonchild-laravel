<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /**
     * Display the user's wishlist.
     */
    public function index()
    {
        $user = Auth::user();
        $wishlistItems = $user->wishlistProducts()
            ->with(['reviews' => function($query) {
                $query->approved();
            }])
            ->paginate(12);

        return view('wishlist.index', compact('wishlistItems'));
    }

    /**
     * Add a product to the wishlist.
     */
    public function store(Request $request, Product $product): JsonResponse
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'You must be logged in to add items to your wishlist'
            ], 401);
        }

        $user = Auth::user();

        // Check if product is already in wishlist
        if ($product->isWishlistedBy($user->id)) {
            return response()->json([
                'success' => false,
                'message' => 'Product is already in your wishlist'
            ], 400);
        }

        Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Product added to wishlist successfully',
            'wishlist_count' => $user->wishlistItems()->count()
        ], 201);
    }

    /**
     * Remove a product from the wishlist.
     */
    public function destroy(Product $product): JsonResponse
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'You must be logged in to remove items from your wishlist'
            ], 401);
        }

        $user = Auth::user();
        $wishlistItem = Wishlist::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->first();

        if (!$wishlistItem) {
            return response()->json([
                'success' => false,
                'message' => 'Product is not in your wishlist'
            ], 404);
        }

        $wishlistItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product removed from wishlist successfully',
            'wishlist_count' => $user->wishlistItems()->count()
        ]);
    }

    /**
     * Toggle product in wishlist (add if not present, remove if present).
     */
    public function toggle(Request $request, Product $product): JsonResponse
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'You must be logged in to manage your wishlist'
            ], 401);
        }

        $user = Auth::user();
        $isInWishlist = $product->isWishlistedBy($user->id);

        if ($isInWishlist) {
            // Remove from wishlist
            Wishlist::where('user_id', $user->id)
                ->where('product_id', $product->id)
                ->delete();
            
            $message = 'Product removed from wishlist';
            $action = 'removed';
        } else {
            // Add to wishlist
            Wishlist::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
            ]);
            
            $message = 'Product added to wishlist';
            $action = 'added';
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'action' => $action,
            'is_in_wishlist' => !$isInWishlist,
            'wishlist_count' => $user->wishlistItems()->count()
        ]);
    }

    /**
     * Get wishlist count for the authenticated user.
     */
    public function count(): JsonResponse
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => true,
                'count' => 0
            ]);
        }

        $count = Auth::user()->wishlistItems()->count();

        return response()->json([
            'success' => true,
            'count' => $count
        ]);
    }

    /**
     * Check if a product is in the user's wishlist.
     */
    public function check(Product $product): JsonResponse
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => true,
                'is_in_wishlist' => false
            ]);
        }

        $isInWishlist = $product->isWishlistedBy(Auth::id());

        return response()->json([
            'success' => true,
            'is_in_wishlist' => $isInWishlist
        ]);
    }
}
