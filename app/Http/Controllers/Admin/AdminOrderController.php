<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminOrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with('user')->latest()->paginate(20);
        return view('admin.cart.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load('user');
        return view('admin.cart.detail', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:processing,shipping,in_transit',
        ]);
        
        $order->update(['status' => $validated['status']]);
        
        return back()->with('success', 'Order status updated successfully');
    }
}
