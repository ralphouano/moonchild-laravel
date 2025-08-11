<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the homepage.
     */
    public function index()
    {
        $featuredProducts = Product::active()
            ->orderBy('created_at', 'desc')
            ->take(8)
            ->get();

        $categories = [
            'Earrings' => Product::active()->byCategory('Earrings')->count(),
            'Bracelets' => Product::active()->byCategory('Bracelets')->count(),
            'Necklaces' => Product::active()->byCategory('Necklaces')->count(),
            'Rings' => Product::active()->byCategory('Rings')->count(),
            'Others' => Product::active()->byCategory('Others')->count(),
        ];

        return view('home', compact('featuredProducts', 'categories'));
    }
}
