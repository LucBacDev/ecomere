<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController
{
    public function view()
    {
        $cart = session('cart', []);
        $result = CartService::getCartWithTotals($cart);

        return view('frontend.cart.index', [
            'cartItems' => $result['items'],
            'total' => $result['total']
        ]);
    }

    public function add(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:1000',
        ]);

        $cart = session('cart', []);
        $quantity = $validated['quantity'];

        if (isset($cart[$product->id])) {
            // Enforce max quantity ceiling even when adding to existing item
            $cart[$product->id] = min($cart[$product->id] + $quantity, 1000);
        } else {
            $cart[$product->id] = $quantity;
        }

        session(['cart' => $cart]);
        return redirect()->back()->with('success', 'Product added to cart');
    }

    public function remove(Product $product)
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return redirect()->back()->with('success', 'Product removed from cart');
    }

    public function increaseQuantity(Product $product)
    {
        $cart = session('cart', []);
        
        if (isset($cart[$product->id]) && $cart[$product->id] < 1000) {
            $cart[$product->id]++;
        } elseif (!isset($cart[$product->id])) {
            $cart[$product->id] = 1;
        }

        session(['cart' => $cart]);
        return redirect()->back()->with('success', 'Quantity increased');
    }

    public function decreaseQuantity(Product $product)
    {
        $cart = session('cart', []);
        
        if (isset($cart[$product->id])) {
            if ($cart[$product->id] > 1) {
                $cart[$product->id]--;
            } else {
                unset($cart[$product->id]);
            }
            session(['cart' => $cart]);
        }

        return redirect()->back()->with('success', 'Quantity updated');
    }
}
