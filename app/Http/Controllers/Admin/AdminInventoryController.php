<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminInventoryController extends Controller
{
    public function index()
    {
        $products = Product::select('id', 'name', 'category', 'price', 'stock', 'status')
                          ->orderBy('name', 'asc')
                          ->get();
        
        $movements = StockMovement::with('product')
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();
        
        return view('admin.inventory.index', compact('products', 'movements'));
    }
    
    public function updateStock(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'action' => 'required|in:add,subtract,set',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string|max:255'
        ]);
        
        try {
            DB::beginTransaction();
            
            $product = Product::findOrFail($request->product_id);
            $before = $product->stock;
            
            switch ($request->action) {
                case 'add':
                    $product->stock += $request->quantity;
                    $type = 'stock_in';
                    break;
                case 'subtract':
                    if ($product->stock < $request->quantity) {
                        throw new \Exception("Cannot subtract more than available stock");
                    }
                    $product->stock -= $request->quantity;
                    $type = 'stock_out';
                    break;
                case 'set':
                    $product->stock = $request->quantity;
                    $type = 'stock_adjustment';
                    break;
            }
            
            $product->save();
            
            // Record stock movement
            StockMovement::create([
                'product_id'   => $product->id,
                'change'       => $request->action === 'subtract' ? -$request->quantity : $request->quantity,
                'before_stock' => $before,
                'after_stock'  => $product->stock,
                'type'         => $type,
                'performed_by' => auth()->check() ? (auth()->user()->email ?? auth()->id()) : 'system',
                'note'         => $request->note ?? ucfirst($request->action) . ' stock',
            ]);
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Stock updated successfully',
                'new_stock' => $product->stock
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update stock: ' . $e->getMessage()
            ], 500);
        }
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
                $productsToUpdate = Product::whereIn('id', $productIds)->get();
                foreach ($productsToUpdate as $product) {
                    $before = $product->stock;
                    $product->increment('stock', $quantity);
                    $product->refresh();
                    StockMovement::create([
                        'product_id'   => $product->id,
                        'change'       => $quantity,
                        'before_stock' => $before,
                        'after_stock'  => $product->stock,
                        'type'         => 'stock_in',
                        'performed_by' => auth()->check() ? (auth()->user()->email ?? auth()->id()) : 'system',
                        'note'         => 'Batch stock in',
                    ]);
                }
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

    public function exportCsv()
    {
        $fileName = 'inventory_' . now()->format('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        $callback = function () {
            $handle = fopen('php://output', 'w');
            // Header row
            fputcsv($handle, ['ID', 'Name', 'Category', 'Price', 'Stock', 'Status']);

            Product::select('id', 'name', 'category', 'price', 'stock', 'status')
                ->orderBy('name')
                ->chunk(500, function ($rows) use ($handle) {
                    foreach ($rows as $row) {
                        fputcsv($handle, [
                            $row->id,
                            $row->name,
                            $row->category,
                            number_format($row->price, 2, '.', ''),
                            $row->stock,
                            $row->status,
                        ]);
                    }
                });

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
