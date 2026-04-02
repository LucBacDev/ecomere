<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Product;

class ProductController
{
    public function index()
    {
        // Paginate to avoid loading all products into memory
        $products = Product::paginate(12);
        return view('frontend.products.index', compact('products'));
    }

    public function show(Product $product)
    {
        return view('frontend.products.show', compact('product'));
    }
}

