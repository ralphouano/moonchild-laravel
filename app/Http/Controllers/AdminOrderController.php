<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminOrderController extends Controller
{
    public function index()
    {
        // Get orders that are not completed or delivered
        $orders = Order::with(['customer', 'orderItems.product'])
            ->whereNotIn('status', ['completed', 'delivered'])
            ->orderBy('created_at', 'asc')
            ->get();
        
        // Calculate stats
        $totalOrders = $orders->count();
        $totalRevenue = $orders->sum('total_amount');
        $pendingOrders = $orders->where('status', 'pending')->count();
        
        return view('admin.orders.index', compact('orders', 'totalOrders', 'totalRevenue', 'pendingOrders'));
    }
    
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipping,completed,cancelled',
            'tracking_number' => 'nullable|string|max:255'
        ]);
        
        try {
            DB::beginTransaction();
            
            $oldStatus = $order->status;
            $order->status = $request->status;
            
            if ($request->filled('tracking_number')) {
                $order->tracking_number = $request->tracking_number;
            }
            
            // If order is being cancelled, restore product stock
            if ($request->status === 'cancelled' && $oldStatus !== 'cancelled') {
                foreach ($order->orderItems as $item) {
                    $product = $item->product;
                    $product->stock += $item->quantity;
                    $product->save();
                }
            }
            
            // If order is being processed from pending, reduce stock
            if ($request->status === 'processing' && $oldStatus === 'pending') {
                foreach ($order->orderItems as $item) {
                    $product = $item->product;
                    if ($product->stock < $item->quantity) {
                        throw new \Exception("Insufficient stock for product: {$product->name}");
                    }
                    $product->stock -= $item->quantity;
                    $product->save();
                }
            }
            
            $order->save();
            DB::commit();
            
            return response()->json([
                'status' => 'success',
                'message' => 'Order status updated successfully'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update order status: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function show(Order $order)
    {
        $order->load(['customer', 'orderItems.product']);
        
        return response()->json([
            'status' => 'success',
            'order' => $order,
            'html' => view('admin.orders.partials.order_details', compact('order'))->render()
        ]);
    }
    
    public function getStats()
    {
        $orders = Order::whereNotIn('status', ['completed', 'delivered'])->get();
        
        $stats = [
            'totalOrders' => $orders->count(),
            'pendingOrders' => $orders->where('status', 'pending')->count(),
            'totalRevenue' => $orders->sum('total_amount')
        ];
        
        return response()->json([
            'status' => 'success',
            'stats' => $stats
        ]);
    }
    
    public function getAllOrders()
    {
        $orders = Order::with(['customer', 'orderItems.product'])
            ->whereNotIn('status', ['completed', 'delivered'])
            ->orderBy('created_at', 'asc')
            ->get();
        
        return response()->json([
            'status' => 'success',
            'orders' => $orders
        ]);
    }
}
