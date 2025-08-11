<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return view('cart.index')->with('auth_required', true);
        }

        $cartItems = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get();

        $subtotal = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        $tax = $subtotal * 0.1;
        $shipping_fee = 150;
        $total = $subtotal + $tax + $shipping_fee;

        return view('cart.index', compact('cartItems', 'subtotal', 'tax', 'shipping_fee', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);
        
        if ($product->stock < $request->quantity) {
            return response()->json([
                'status' => 'error',
                'message' => 'Not enough stock available.'
            ]);
        }

        // Check if item already exists in cart
        $cartItem = CartItem::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->first();

        if ($cartItem) {
            // Update existing item quantity
            $cartItem->quantity += $request->quantity;
            $cartItem->save();
        } else {
            // Create new cart item
            $cartItem = CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'quantity' => $request->quantity
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Item added to cart successfully.',
            'cart_count' => CartItem::where('user_id', Auth::id())->sum('quantity')
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:cart_items,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $cartItem = CartItem::where('id', $request->item_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $product = $cartItem->product;
        
        if ($product->stock < $request->quantity) {
            return response()->json([
                'status' => 'error',
                'message' => 'Not enough stock available.'
            ]);
        }

        $cartItem->update(['quantity' => $request->quantity]);

        $cartItems = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get();

        $subtotal = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        $tax = $subtotal * 0.1;
        $shipping_fee = 150;
        $total = $subtotal + $tax + $shipping_fee;

        return response()->json([
            'status' => 'success',
            'message' => 'Cart updated successfully.',
            'subtotal' => $subtotal,
            'tax' => $tax,
            'shipping_fee' => $shipping_fee,
            'total' => $total,
            'item_count' => $cartItems->count(),
            'cart_count' => $cartItems->sum('quantity')
        ]);
    }

    public function remove(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:cart_items,id'
        ]);

        $cartItem = CartItem::where('id', $request->item_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $cartItem->delete();

        $cartItems = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get();

        $subtotal = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        $tax = $subtotal * 0.1;
        $shipping_fee = 150;
        $total = $subtotal + $tax + $shipping_fee;

        return response()->json([
            'status' => 'success',
            'message' => 'Item removed from cart.',
            'subtotal' => $subtotal,
            'tax' => $tax,
            'shipping_fee' => $shipping_fee,
            'total' => $total,
            'item_count' => $cartItems->count(),
            'cart_count' => $cartItems->sum('quantity')
        ]);
    }

    public function clear()
    {
        CartItem::where('user_id', Auth::id())->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Cart cleared successfully.',
            'cart_count' => 0
        ]);
    }

    public function count()
    {
        $count = CartItem::where('user_id', Auth::id())->sum('quantity');
        return response()->json(['count' => $count]);
    }
}
