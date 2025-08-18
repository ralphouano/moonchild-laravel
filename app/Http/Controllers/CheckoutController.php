<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    protected $cartService;
    protected $orderService;

    public function __construct(CartService $cartService, OrderService $orderService)
    {
        $this->cartService = $cartService;
        $this->orderService = $orderService;
    }
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $cartData = $this->cartService->getCartItems(Auth::id());
        
        if (!$cartData['success']) {
            return redirect()->route('cart.index')->with('error', $cartData['message']);
        }

        if ($cartData['cartItems']->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        return view('checkout.index', [
            'cartItems' => $cartData['cartItems'],
            'subtotal' => $cartData['subtotal'],
            'tax' => $cartData['tax'],
            'shipping_fee' => $cartData['shipping_fee'],
            'total' => $cartData['total']
        ]);
    }

    public function store(Request $request)
    {
        $result = $this->orderService->createOrderFromCart(Auth::id(), $request->all());
        
        return response()->json([
            'status' => $result['success'] ? 'success' : 'error',
            'message' => $result['message'],
            'order_id' => $result['order_id'] ?? null
        ], $result['status'] ?? 200);
    }
}
