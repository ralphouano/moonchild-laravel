<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $orders = Order::with(['orderItems.product'])
            ->where('customer_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if (!Auth::check() || $order->customer_id !== Auth::id()) {
            abort(403);
        }

        $order->load(['orderItems.product', 'customer']);

        return view('orders.show', compact('order'));
    }

    public function cancel(Order $order)
    {
        if (!Auth::check() || $order->customer_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status !== 'pending') {
            return response()->json([
                'status' => 'error',
                'message' => 'Only pending orders can be cancelled.'
            ]);
        }

        $order->update(['status' => 'cancelled']);

        // Restore product stock
        foreach ($order->orderItems as $item) {
            $item->product->increment('stock', $item->quantity);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Order cancelled successfully.'
        ]);
    }
}
