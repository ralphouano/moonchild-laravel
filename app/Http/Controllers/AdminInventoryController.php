<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminInventoryController extends Controller
{
    public function index()
    {
        $products = Product::select('id', 'name', 'category', 'price', 'stock', 'status')
                          ->orderBy('name', 'asc')
                          ->get();
        
        return view('admin.inventory.index', compact('products'));
    }
    
    public function batchUpdate(Request $request)
    {
        $request->validate([
            'action' => 'required|in:stock_in,update_price',
            'product_ids' => 'required|array',
            'product_ids.*' => 'exists:products,id',
            'quantity' => 'required_if:action,stock_in|integer|min:1',
            'price' => 'required_if:action,update_price|numeric|min:0'
        ]);
        
        try {
            DB::beginTransaction();
            
            $productIds = $request->product_ids;
            $action = $request->action;
            
            if ($action === 'stock_in') {
                $quantity = $request->quantity;
                Product::whereIn('id', $productIds)->increment('stock', $quantity);
                $message = "Stock added to " . count($productIds) . " products";
            } else {
                $price = $request->price;
                Product::whereIn('id', $productIds)->update(['price' => $price]);
                $message = "Price updated for " . count($productIds) . " products";
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => $message
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update inventory: ' . $e->getMessage()
            ], 500);
        }
    }
}
