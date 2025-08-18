<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;
use App\Http\Resources\ProductResource;

class AdminProductController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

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
        
        // Get stats from service
        $stats = $this->productService->getProductStats();
        
        return view('admin.products.index', compact('products', 'stats'));
    }
    
    public function store(Request $request)
    {        
        $result = $this->productService->createProduct($request->all(), $request);
        
        if ($result['success']) {
            return response()->json([
                'status' => 'success',
                'message' => $result['message'],
                'product' => new ProductResource($result['product'])
            ]);
        }
        
        return response()->json([
            'status' => 'error',
            'message' => $result['message'],
            'errors' => $result['errors'] ?? null
        ], $result['status'] ?? 500);
    }
    
    public function update(Request $request, Product $product)
    {
        $result = $this->productService->updateProduct($product, $request->all(), $request);
        
        if ($result['success']) {
            return response()->json([
                'status' => 'success',
                'message' => $result['message'],
                'product' => $result['product']
            ]);
        }
        
        return response()->json([
            'status' => 'error',
            'message' => $result['message'],
            'errors' => $result['errors'] ?? null
        ], $result['status'] ?? 500);
    }

    public function show(Product $product)
    {
        return response()->json([
            'status' => 'success',
            'product' => $product,
        ]);
    }
    
    public function toggleStatus(Product $product)
    {
        $result = $this->productService->toggleProductStatus($product);
        
        if ($result['success']) {
            return response()->json([
                'status' => 'success',
                'message' => $result['message'],
                'product' => $result['product']
            ]);
        }
        
        return response()->json([
            'status' => 'error',
            'message' => $result['message']
        ], $result['status'] ?? 500);
    }
    
    public function destroy(Product $product)
    {
        $result = $this->productService->deleteProduct($product);
        
        if ($result['success']) {
            return response()->json([
                'status' => 'success',
                'message' => $result['message']
            ]);
        }
        
        return response()->json([
            'status' => 'error',
            'message' => $result['message']
        ], $result['status'] ?? 500);
    }
}
