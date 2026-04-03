<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController
{
    public function index(): View
    {
        $products = Product::latest()->take(3)->get();
        $categories = Category::orderBy('name')->get();
        $banners = Banner::where('status', 'active')->get();

        return view('frontend.home.index', compact('products', 'categories', 'banners'));
    }
}