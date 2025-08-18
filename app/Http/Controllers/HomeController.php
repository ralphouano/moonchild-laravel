<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * Display the homepage.
     */
    public function index()
    {
        $data = $this->productService->getFeaturedProducts();
        
        return view('home', $data);
    }
}
