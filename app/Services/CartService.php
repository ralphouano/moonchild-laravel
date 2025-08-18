<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Product;
use App\Repositories\ProductRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CartService
{
    protected $productRepository;
    protected $userRepository;

    public function __construct(ProductRepository $productRepository, UserRepository $userRepository)
    {
        $this->productRepository = $productRepository;
        $this->userRepository = $userRepository;
    }

    /**
     * Get cart items for authenticated user
     */
    public function getCartItems(int $userId): array
    {
        try {
            $cartItems = CartItem::with('product')
                ->where('user_id', $userId)
                ->get();

            $subtotal = $cartItems->sum(function ($item) {
                return $item->product->price * $item->quantity;
            });

            $tax = $subtotal * 0.1;
            $shipping_fee = 150;
            $total = $subtotal + $tax + $shipping_fee;

            return [
                'success' => true,
                'cartItems' => $cartItems,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'shipping_fee' => $shipping_fee,
                'total' => $total
            ];
        } catch (\Exception $e) {
            Log::error('Failed to get cart items:', [
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Failed to retrieve cart items'
            ];
        }
    }

    /**
     * Add item to cart
     */
    public function addToCart(int $userId, int $productId, int $quantity): array
    {
        try {
            $product = $this->productRepository->findById($productId);
            
            if (!$product) {
                return [
                    'success' => false,
                    'message' => 'Product not found'
                ];
            }

            // Check available stock (excluding items in pending orders)
            $pendingOrderQuantity = $product->orderItems()
                ->whereHas('order', function($query) {
                    $query->where('status', 'pending');
                })
                ->sum('quantity');
            
            $availableStock = $product->stock - $pendingOrderQuantity;
            
            if ($availableStock < $quantity) {
                return [
                    'success' => false,
                    'message' => 'Not enough stock available. Only ' . $availableStock . ' units left.'
                ];
            }

            // Check if item already exists in cart
            $cartItem = CartItem::where('user_id', $userId)
                ->where('product_id', $productId)
                ->first();

            if ($cartItem) {
                // Update existing item quantity
                $cartItem->quantity += $quantity;
                $cartItem->save();
            } else {
                // Create new cart item
                CartItem::create([
                    'user_id' => $userId,
                    'product_id' => $productId,
                    'quantity' => $quantity
                ]);
            }

            $cartCount = CartItem::where('user_id', $userId)->sum('quantity');

            return [
                'success' => true,
                'message' => 'Item added to cart successfully.',
                'cart_count' => $cartCount
            ];
        } catch (\Exception $e) {
            Log::error('Failed to add item to cart:', [
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => $quantity,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Failed to add item to cart'
            ];
        }
    }

    /**
     * Update cart item quantity
     */
    public function updateCartItem(int $userId, int $itemId, int $quantity): array
    {
        try {
            $cartItem = CartItem::where('id', $itemId)
                ->where('user_id', $userId)
                ->first();

            if (!$cartItem) {
                return [
                    'success' => false,
                    'message' => 'Cart item not found'
                ];
            }

            $product = $cartItem->product;
            
            // Check available stock
            $pendingOrderQuantity = $product->orderItems()
                ->whereHas('order', function($query) {
                    $query->where('status', 'pending');
                })
                ->sum('quantity');
            
            $availableStock = $product->stock - $pendingOrderQuantity;
            
            if ($availableStock < $quantity) {
                return [
                    'success' => false,
                    'message' => 'Not enough stock available. Only ' . $availableStock . ' units left.'
                ];
            }

            $cartItem->update(['quantity' => $quantity]);

            // Get updated cart data
            $cartData = $this->getCartItems($userId);

            return [
                'success' => true,
                'message' => 'Cart updated successfully.',
                'subtotal' => $cartData['subtotal'],
                'tax' => $cartData['tax'],
                'shipping_fee' => $cartData['shipping_fee'],
                'total' => $cartData['total'],
                'item_count' => $cartData['cartItems']->count(),
                'cart_count' => $cartData['cartItems']->sum('quantity')
            ];
        } catch (\Exception $e) {
            Log::error('Failed to update cart item:', [
                'user_id' => $userId,
                'item_id' => $itemId,
                'quantity' => $quantity,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Failed to update cart item'
            ];
        }
    }

    /**
     * Remove item from cart
     */
    public function removeCartItem(int $userId, int $itemId): array
    {
        try {
            $cartItem = CartItem::where('id', $itemId)
                ->where('user_id', $userId)
                ->first();

            if (!$cartItem) {
                return [
                    'success' => false,
                    'message' => 'Cart item not found'
                ];
            }

            $cartItem->delete();

            // Get updated cart data
            $cartData = $this->getCartItems($userId);

            return [
                'success' => true,
                'message' => 'Item removed from cart.',
                'subtotal' => $cartData['subtotal'],
                'tax' => $cartData['tax'],
                'shipping_fee' => $cartData['shipping_fee'],
                'total' => $cartData['total'],
                'item_count' => $cartData['cartItems']->count(),
                'cart_count' => $cartData['cartItems']->sum('quantity')
            ];
        } catch (\Exception $e) {
            Log::error('Failed to remove cart item:', [
                'user_id' => $userId,
                'item_id' => $itemId,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Failed to remove cart item'
            ];
        }
    }

    /**
     * Clear all items from cart
     */
    public function clearCart(int $userId): array
    {
        try {
            CartItem::where('user_id', $userId)->delete();

            return [
                'success' => true,
                'message' => 'Cart cleared successfully.',
                'cart_count' => 0
            ];
        } catch (\Exception $e) {
            Log::error('Failed to clear cart:', [
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Failed to clear cart'
            ];
        }
    }

    /**
     * Get cart count for user
     */
    public function getCartCount(int $userId): int
    {
        return CartItem::where('user_id', $userId)->sum('quantity');
    }
}
