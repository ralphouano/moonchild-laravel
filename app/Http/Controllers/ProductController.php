<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filters = [
            'category' => $request->get('category'),
            'search' => $request->get('search'),
            'min_price' => $request->get('min_price'),
            'max_price' => $request->get('max_price'),
            'sort' => $request->get('sort', 'newest')
        ];

        $data = $this->productService->getFilteredProducts($filters, 12);
        
        return view('products.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $result = $this->productService->createProduct($request->all(), $request);
        
        if ($result['success']) {
            return redirect()->route('products.index')
                ->with('success', $result['message']);
        }
        
        return redirect()->back()
            ->withErrors($result['errors'] ?? ['error' => $result['message']])
            ->withInput();
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $product = $this->productService->findProductById($id);
        
        if (!$product) {
            abort(404, 'Product not found');
        }
        
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $result = $this->productService->updateProduct($product, $request->all(), $request);
        
        if ($result['success']) {
            return redirect()->route('products.index')
                ->with('success', $result['message']);
        }
        
        return redirect()->back()
            ->withErrors($result['errors'] ?? ['error' => $result['message']])
            ->withInput();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $result = $this->productService->deleteProduct($product);
        
        if ($result['success']) {
            return redirect()->route('products.index')
                ->with('success', $result['message']);
        }
        
        return redirect()->back()
            ->with('error', $result['message']);
    }
}
