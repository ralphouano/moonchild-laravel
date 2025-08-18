<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }
    public function index()
    {
        if (!Auth::check()) {
            return view('cart.index')->with('auth_required', true);
        }

        $cartData = $this->cartService->getCartItems(Auth::id());
        
        if (!$cartData['success']) {
            return view('cart.index')->with('error', $cartData['message']);
        }

        return view('cart.index', [
            'cartItems' => $cartData['cartItems'],
            'subtotal' => $cartData['subtotal'],
            'tax' => $cartData['tax'],
            'shipping_fee' => $cartData['shipping_fee'],
            'total' => $cartData['total']
        ]);
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $result = $this->cartService->addToCart(
            Auth::id(),
            $request->product_id,
            $request->quantity
        );

        return response()->json([
            'status' => $result['success'] ? 'success' : 'error',
            'message' => $result['message'],
            'cart_count' => $result['cart_count'] ?? 0
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:cart_items,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $result = $this->cartService->updateCartItem(
            Auth::id(),
            $request->item_id,
            $request->quantity
        );

        return response()->json([
            'status' => $result['success'] ? 'success' : 'error',
            'message' => $result['message'],
            'subtotal' => $result['subtotal'] ?? 0,
            'tax' => $result['tax'] ?? 0,
            'shipping_fee' => $result['shipping_fee'] ?? 0,
            'total' => $result['total'] ?? 0,
            'item_count' => $result['item_count'] ?? 0,
            'cart_count' => $result['cart_count'] ?? 0
        ]);
    }

    public function remove(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:cart_items,id'
        ]);

        $result = $this->cartService->removeCartItem(
            Auth::id(),
            $request->item_id
        );

        return response()->json([
            'status' => $result['success'] ? 'success' : 'error',
            'message' => $result['message'],
            'subtotal' => $result['subtotal'] ?? 0,
            'tax' => $result['tax'] ?? 0,
            'shipping_fee' => $result['shipping_fee'] ?? 0,
            'total' => $result['total'] ?? 0,
            'item_count' => $result['item_count'] ?? 0,
            'cart_count' => $result['cart_count'] ?? 0
        ]);
    }

    public function clear()
    {
        $result = $this->cartService->clearCart(Auth::id());

        return response()->json([
            'status' => $result['success'] ? 'success' : 'error',
            'message' => $result['message'],
            'cart_count' => $result['cart_count'] ?? 0
        ]);
    }

    public function count()
    {
        $count = $this->cartService->getCartCount(Auth::id());
        return response()->json(['count' => $count]);
    }
}
