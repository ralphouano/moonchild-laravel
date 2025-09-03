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
            'rating' => $request->get('rating'),
            'in_stock' => $request->get('in_stock'),
            'sort' => $request->get('sort', 'newest'),
            'per_page' => $request->get('per_page', 12)
        ];

        $data = $this->productService->getAdvancedFilteredProducts($filters);

        // Normalize categories for the blade (expects a flat list of names)
        $data['categories'] = collect($data['available_filters']['categories'] ?? [])->pluck('label');
        
        return view('products.index', $data);
    }

    /**
     * Advanced search API endpoint.
     */
    public function search(Request $request)
    {
        $filters = [
            'search' => $request->get('q'),
            'category' => $request->get('category'),
            'min_price' => $request->get('min_price'),
            'max_price' => $request->get('max_price'),
            'rating' => $request->get('rating'),
            'in_stock' => $request->get('in_stock'),
            'sort' => $request->get('sort', 'relevance'),
            'per_page' => $request->get('per_page', 20)
        ];

        $data = $this->productService->getAdvancedFilteredProducts($filters);
        
        return response()->json([
            'success' => true,
            'products' => $data['products'],
            'filters' => $data['available_filters'],
            'total' => $data['products']->total(),
            'current_page' => $data['products']->currentPage(),
            'last_page' => $data['products']->lastPage(),
        ]);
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
        
        $relatedProducts = $this->productService->getRelatedProducts($product, 8);
        
        // Reviews data for the product page
        $reviews = $product->approvedReviews()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(5);
        $averageRating = $product->average_rating;
        $reviewsCount = $product->reviews_count;
        $ratingDistribution = $product->rating_distribution;
        $userReview = auth()->check() ? $product->getUserReview(auth()->id()) : null;
        $canReview = auth()->check() ? ! $product->hasUserReviewed(auth()->id()) : false;
        
        return view('products.show', compact(
            'product',
            'relatedProducts',
            'reviews',
            'averageRating',
            'reviewsCount',
            'ratingDistribution',
            'userReview',
            'canReview'
        ));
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
