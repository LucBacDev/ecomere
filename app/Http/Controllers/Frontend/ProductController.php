<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class ProductController
{
    public function index(?Category $category = null): View
    {
        $query = $category ? $category->products() : Product::query();

        if (request()->filled('search')) {
            $query->where('name', 'like', '%' . request('search') . '%');
        }

        if (request()->filled('min_price')) {
            $query->where('price', '>=', request('min_price'));
        }
        if (request()->filled('max_price')) {
            $query->where('price', '<=', request('max_price'));
        }

        if (request()->filled('sort')) {
            if (request('sort') === 'price_asc') {
                $query->orderBy('price', 'asc');
            } elseif (request('sort') === 'price_desc') {
                $query->orderBy('price', 'desc');
            }
        } else {
            $query->orderBy('created_at', 'desc'); // Default fallback
        }

        $products = $query->paginate(12)->withQueryString();

        return view('frontend.products.index', compact('products', 'category'));
    }

    public function show(Product $product): View
    {
        return view('frontend.products.show', compact('product'));
    }
}

