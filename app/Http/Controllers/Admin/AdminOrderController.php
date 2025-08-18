<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminOrderController extends Controller
{
    public function index()
    {
        // Get all orders for management
        $orders = Order::with(['customer', 'orderItems.product'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Calculate stats
        $totalOrders = Order::count();
        $totalRevenue = Order::sum('total_amount');
        $pendingOrders = Order::where('status', 'pending')->count();
        

        
        return view('admin.orders.index', compact('orders', 'totalOrders', 'totalRevenue', 'pendingOrders'));
    }
    
    public function show(Order $order)
    {
        $order->load(['customer', 'orderItems.product']);
        
        // Generate HTML for the modal
        $html = view('admin.orders.partials.order_details', compact('order'))->render();
        
        return response()->json([
            'status' => 'success',
            'order' => $order,
            'html' => $html
        ]);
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
            
            // If order is being cancelled, restore product stock (if it was already reduced)
            if ($request->status === 'cancelled' && in_array($oldStatus, ['processing', 'shipping', 'completed'])) {
                foreach ($order->orderItems as $item) {
                    $product = $item->product;
                    $before = $product->stock;
                    $product->stock += $item->quantity;
                    $product->save();
                    StockMovement::create([
                        'product_id'   => $product->id,
                        'order_id'     => $order->id,
                        'change'       => $item->quantity,
                        'before_stock' => $before,
                        'after_stock'  => $product->stock,
                        'type'         => 'order_cancel_restore',
                        'performed_by' => auth()->check() ? (auth()->user()->email ?? auth()->id()) : 'system',
                        'note'         => 'Restore stock from cancelled order',
                    ]);
                }
            }
            
            // If order is being confirmed (changed to processing), reduce stock for the first time
            if ($request->status === 'processing' && $oldStatus === 'pending') {
                foreach ($order->orderItems as $item) {
                    $product = $item->product;
                    if ($product->stock < $item->quantity) {
                        throw new \Exception("Insufficient stock for product: {$product->name}. Available: {$product->stock}, Required: {$item->quantity}");
                    }
                    $before = $product->stock;
                    $product->stock -= $item->quantity;
                    $product->save();
                    StockMovement::create([
                        'product_id'   => $product->id,
                        'order_id'     => $order->id,
                        'change'       => -$item->quantity,
                        'before_stock' => $before,
                        'after_stock'  => $product->stock,
                        'type'         => 'order_confirm',
                        'performed_by' => auth()->check() ? (auth()->user()->email ?? auth()->id()) : 'system',
                        'note'         => 'Reduce stock on order confirmation',
                    ]);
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
}
