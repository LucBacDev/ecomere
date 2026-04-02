<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController
{
    public function checkout()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('frontend.products.index')->with('error', 'Your cart is empty');
        }

        // Validate products exist
        $products = Product::whereIn('id', array_keys($cart))->count();
        if ($products !== count($cart)) {
            return redirect()->route('frontend.products.index')->with('error', 'Some products are no longer available');
        }

        // Use 'order' format for checkout view (includes name and price)
        $result = CartService::getCartWithTotals($cart, 'order');
        $cartItems = $result['items'];
        $total = $result['total'];

        return view('frontend.orders.checkout', compact('cartItems', 'total'));
    }

    public function store(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('frontend.products.index')->with('error', 'Your cart is empty');
        }

        $validated = $request->validate([
            'email' => 'required|email',
            'address' => 'required|string',
            'phone' => 'required|string',
        ]);

        // Fetch products once, reuse for validation + order items (optimization)
        $products = Product::whereIn('id', array_keys($cart))->get();
        if ($products->count() !== count($cart)) {
            return redirect()->route('cart.view')->with('error', 'Some products are no longer available');
        }

        // Get order data - delegates to service which handles format transformation
        $result = CartService::getCartWithTotals($cart, 'order');
        $cartItems = $result['items'];
        $total = $result['total'];

        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'You must be logged in to complete purchase');
        }

        $order = Order::create([
            'user_id' => $user->id,
            'status' => 'pending',
            'total' => $total,
            'email' => $validated['email'],
            'address' => $validated['address'],
            'phone' => $validated['phone'],
            'items' => $cartItems,
        ]);

        session()->forget('cart');

        return redirect()->route('orders.confirm', $order->id);
    }

    public function confirm(Order $order)
    {
        return view('frontend.orders.confirm', compact('order'));
    }
}
