<?php

namespace App\Http\Controllers;

use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $result = $this->orderService->getUserOrders(Auth::id());
        
        if (!$result['success']) {
            return view('orders.index')->with('error', $result['message']);
        }

        return view('orders.index', ['orders' => $result['orders']]);
    }

    public function show($orderId)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $result = $this->orderService->getOrderById($orderId, Auth::id());
        
        if (!$result['success']) {
            if ($result['status'] ?? 500 === 404) {
                abort(404);
            }
            abort(403);
        }

        return view('orders.show', ['order' => $result['order']]);
    }

    public function cancel($orderId)
    {
        if (!Auth::check()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Authentication required'
            ], 401);
        }

        $result = $this->orderService->cancelOrder($orderId, Auth::id());
        
        return response()->json([
            'status' => $result['success'] ? 'success' : 'error',
            'message' => $result['message']
        ], $result['status'] ?? 200);
    }
}
