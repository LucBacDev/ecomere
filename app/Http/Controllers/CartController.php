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
            'size' => 'required|string',
        ]);

        $cart = session('cart', []);
        $quantity = $validated['quantity'];
        $cartKey = $product->id . '_' . $validated['size'];

        if (isset($cart[$cartKey])) {
            $cart[$cartKey] = min($cart[$cartKey] + $quantity, 1000);
        } else {
            $cart[$cartKey] = $quantity;
        }

        session(['cart' => $cart]);
        return redirect()->route('cart.view')->with('success', 'Product added to cart');
    }

    public function remove($cartKey)
    {
        $cart = session('cart', []);
        unset($cart[$cartKey]);
        session(['cart' => $cart]);

        return redirect()->back()->with('success', 'Product removed from cart');
    }

    public function increaseQuantity($cartKey)
    {
        $cart = session('cart', []);
        
        if (isset($cart[$cartKey]) && $cart[$cartKey] < 1000) {
            $cart[$cartKey]++;
        }

        session(['cart' => $cart]);
        return redirect()->back()->with('success', 'Quantity increased');
    }

    public function decreaseQuantity($cartKey)
    {
        $cart = session('cart', []);
        
        if (isset($cart[$cartKey])) {
            if ($cart[$cartKey] > 1) {
                $cart[$cartKey]--;
            } else {
                unset($cart[$cartKey]);
            }
            session(['cart' => $cart]);
        }

        return redirect()->back()->with('success', 'Quantity updated');
    }
}
