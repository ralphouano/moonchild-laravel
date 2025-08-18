<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Repositories\OrderRepository;
use App\Repositories\ProductRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class OrderService
{
    protected $orderRepository;
    protected $productRepository;

    public function __construct(OrderRepository $orderRepository, ProductRepository $productRepository)
    {
        $this->orderRepository = $orderRepository;
        $this->productRepository = $productRepository;
    }

    /**
     * Create order from cart
     */
    public function createOrderFromCart(int $userId, array $data): array
    {
        try {
            // Validate order data
            $validator = Validator::make($data, [
                'email' => 'required|email',
                'phone' => 'required|string',
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'address' => 'required|string',
                'city' => 'required|string|max:255',
                'postal_code' => 'required|string|max:20',
                'country' => 'required|string|max:3',
                'payment_method' => 'required|in:bank,gcash',
                'reference_number' => 'required|string|max:255',
            ]);

            if ($validator->fails()) {
                return [
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors(),
                    'status' => 422
                ];
            }

            $cartItems = CartItem::with('product')
                ->where('user_id', $userId)
                ->get();

            if ($cartItems->isEmpty()) {
                return [
                    'success' => false,
                    'message' => 'Your cart is empty.',
                    'status' => 400
                ];
            }

            // Calculate totals
            $subtotal = $cartItems->sum(function ($item) {
                return $item->product->price * $item->quantity;
            });
            $tax = $subtotal * 0.1;
            $shipping_fee = 150;
            $total = $subtotal + $tax + $shipping_fee;

            DB::beginTransaction();

            // Create order
            $order = Order::create([
                'customer_id' => $userId,
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'total_amount' => $total,
                'tax_amount' => $tax,
                'shipping_fee' => $shipping_fee,
                'status' => 'pending',
                'payment_method' => $data['payment_method'],
                'reference_number' => $data['reference_number'],
                'shipping_address' => json_encode([
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'address' => $data['address'],
                    'city' => $data['city'],
                    'postal_code' => $data['postal_code'],
                    'country' => $data['country'],
                    'phone' => $data['phone'],
                    'email' => $data['email'],
                ]),
            ]);

            // Create order items
            foreach ($cartItems as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->product->price,
                ]);
            }

            // Clear cart
            CartItem::where('user_id', $userId)->delete();

            DB::commit();

            Log::info('Order created successfully:', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'user_id' => $userId
            ]);

            return [
                'success' => true,
                'message' => 'Order placed successfully! Your order number is ' . $order->order_number,
                'order_id' => $order->id,
                'order_number' => $order->order_number
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Order creation failed:', [
                'user_id' => $userId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return [
                'success' => false,
                'message' => 'Failed to place order. Please try again.',
                'status' => 500
            ];
        }
    }

    /**
     * Get user orders
     */
    public function getUserOrders(int $userId, int $perPage = 10): array
    {
        try {
            $orders = Order::with(['orderItems.product'])
                ->where('customer_id', $userId)
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);

            return [
                'success' => true,
                'orders' => $orders
            ];
        } catch (\Exception $e) {
            Log::error('Failed to get user orders:', [
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Failed to retrieve orders'
            ];
        }
    }

    /**
     * Get order by ID
     */
    public function getOrderById(int $orderId, int $userId = null): array
    {
        try {
            $query = Order::with(['orderItems.product', 'customer']);
            
            if ($userId) {
                $query->where('customer_id', $userId);
            }
            
            $order = $query->find($orderId);

            if (!$order) {
                return [
                    'success' => false,
                    'message' => 'Order not found',
                    'status' => 404
                ];
            }

            return [
                'success' => true,
                'order' => $order
            ];
        } catch (\Exception $e) {
            Log::error('Failed to get order:', [
                'order_id' => $orderId,
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Failed to retrieve order'
            ];
        }
    }

    /**
     * Cancel order
     */
    public function cancelOrder(int $orderId, int $userId): array
    {
        try {
            $order = Order::where('id', $orderId)
                ->where('customer_id', $userId)
                ->first();

            if (!$order) {
                return [
                    'success' => false,
                    'message' => 'Order not found',
                    'status' => 404
                ];
            }

            if ($order->status !== 'pending') {
                return [
                    'success' => false,
                    'message' => 'Only pending orders can be cancelled.',
                    'status' => 400
                ];
            }

            $order->update(['status' => 'cancelled']);

            // Only restore stock if it was already reduced (order was confirmed)
            if (in_array($order->status, ['processing', 'shipping', 'completed'])) {
                foreach ($order->orderItems as $item) {
                    $item->product->increment('stock', $item->quantity);
                }
            }

            Log::info('Order cancelled successfully:', [
                'order_id' => $orderId,
                'user_id' => $userId
            ]);

            return [
                'success' => true,
                'message' => 'Order cancelled successfully.'
            ];
        } catch (\Exception $e) {
            Log::error('Failed to cancel order:', [
                'order_id' => $orderId,
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Failed to cancel order'
            ];
        }
    }

    /**
     * Update order status (admin only)
     */
    public function updateOrderStatus(int $orderId, string $status): array
    {
        try {
            $order = Order::find($orderId);

            if (!$order) {
                return [
                    'success' => false,
                    'message' => 'Order not found',
                    'status' => 404
                ];
            }

            $validStatuses = ['pending', 'confirmed', 'processing', 'shipping', 'completed', 'cancelled'];
            
            if (!in_array($status, $validStatuses)) {
                return [
                    'success' => false,
                    'message' => 'Invalid status',
                    'status' => 400
                ];
            }

            $order->update(['status' => $status]);

            Log::info('Order status updated:', [
                'order_id' => $orderId,
                'new_status' => $status
            ]);

            return [
                'success' => true,
                'message' => 'Order status updated successfully',
                'order' => $order
            ];
        } catch (\Exception $e) {
            Log::error('Failed to update order status:', [
                'order_id' => $orderId,
                'status' => $status,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Failed to update order status'
            ];
        }
    }
}
