<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::where('featured', true)
            ->where('active', true)
            ->with('category')
            ->limit(8)
            ->get();
        
        $categories = Category::withCount('products')
            ->where('active', true)
            ->limit(6)
            ->get();
        
        return view('welcome', compact('featuredProducts', 'categories'));
    }
}