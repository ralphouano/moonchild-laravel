<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\ProductStoreRequest;
use App\Http\Resources\ProductResource;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();
        
        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }
        
        // Filter by category
        if ($request->filled('category') && $request->category !== 'All Categories') {
            $query->where('category', $request->category);
        }
        
        // Filter by status
        if ($request->filled('status') && $request->status !== 'All Status') {
            $query->where('status', strtolower($request->status));
        }
        
        $products = $query->orderBy('status', 'desc')
                         ->orderBy('created_at', 'desc')
                         ->paginate(10);
        
        // Calculate stats
        $stats = [
            'total_products' => Product::where('status', 'active')->count(),
            'low_stock' => Product::where('status', 'active')->where('stock', '<=', 10)->count(),
            'categories' => Product::where('status', 'active')->distinct('category')->count(),
            'new_products' => Product::where('status', 'active')
                                   ->where('created_at', '>=', now()->subDays(7))
                                   ->count()
        ];
        
        return view('admin.products.index', compact('products', 'stats'));
    }
    
    public function store(ProductStoreRequest $request)
    {        
        try {
            
            $product = new Product();
            $product->name = $request->name;
            $product->category = $request->category;
            $product->price = $request->price;
            $product->stock = $request->stock;
            $product->description = $request->description;
            $product->status = 'active';
            
            // Handle secure image upload
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                
                // Security: Use hash name to prevent path traversal
                $hashedName = $image->hashName();
                
                // Use Storage facade to store the file in public disk
                $imagePath = Storage::disk('public')->putFileAs('products', $image, $hashedName);
                $product->image_path = 'storage/products/' . $hashedName;
            } else {
                $product->image_path = 'assets/images/placeholder.jpg';
            }
            
            $product->save();
            
            return response()->json([
                'status' => 'success',
                'message' => 'Product added successfully',
                'product' => new ProductResource($product)
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Product creation failed:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to add product: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function update(Request $request, Product $product)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            $product->name = $request->name;
            $product->category = $request->category;
            $product->price = $request->price;
            $product->stock = $request->stock;
            $product->description = $request->description;
            
            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($product->image_path && $product->image_path !== 'assets/images/placeholder.jpg') {
                    Storage::delete(str_replace('storage/', 'public/', $product->image_path));
                }
                
                $image = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $imagePath = $image->storeAs('public/products', $imageName);
                $product->image_path = 'storage/products/' . $imageName;
            }
            
            $product->save();
            
            return response()->json([
                'status' => 'success',
                'message' => 'Product updated successfully',
                'product' => $product
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update product: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function toggleStatus(Product $product)
    {
        try {
            $product->status = $product->status === 'active' ? 'inactive' : 'active';
            $product->save();
            
            return response()->json([
                'status' => 'success',
                'message' => 'Product status updated successfully',
                'new_status' => $product->status
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update product status: ' . $e->getMessage()
            ], 500);
        }
    }
}
