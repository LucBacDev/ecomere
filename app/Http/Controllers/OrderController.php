<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\DB;

class OrderController
{
    public function checkout(): \Illuminate\View\View|\Illuminate\Http\RedirectResponse
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('frontend.products.index')->with('error', 'Your cart is empty');
        }

        // Validate products exist
        if (!CartService::validateCart($cart)) {
            return redirect()->route('frontend.products.index')->with('error', 'Some products are no longer available');
        }

        // Use 'display' format for checkout view (includes product objects)
        $result = CartService::getCartWithTotals($cart, 'display');
        $cartItems = $result['items'];
        $total = $result['total'];

        return view('frontend.orders.checkout', compact('cartItems', 'total'));
    }

    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('frontend.products.index')->with('error', 'Your cart is empty');
        }

        $validated = $request->validate([
            'email'   => 'required|email|max:255',
            'address' => 'required|string|max:500',
            'phone'   => ['required', 'string', 'regex:/^([0-9\s\-\+\(\)]*)$/', 'min:10', 'max:20'],
        ]);

        // Validate products exist
        if (!CartService::validateCart($cart)) {
            return redirect()->route('cart.view')->with('error', 'Some products are no longer available');
        }

        // Get order data
        $result = CartService::getCartWithTotals($cart, 'order');
        $cartItems = $result['items'];
        $total = $result['total'];

        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'You must be logged in to complete purchase');
        }

        try {
            return DB::transaction(function () use ($user, $validated, $total, $cartItems) {
                $order = Order::create([
                    'user_id' => $user->id,
                    'status'  => 'processing',
                    'total'   => $total,
                    'email'   => $validated['email'],
                    'address' => $validated['address'],
                    'phone'   => $validated['phone'],
                    'items'   => $cartItems,
                ]);

                session()->forget('cart');

                return redirect()->route('orders.confirm', $order->id);
            });
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'An error occurred while placing your order. Please try again.');
        }
    }

    public function confirm(Order $order): \Illuminate\View\View
    {
        return view('frontend.orders.order-success', compact('order'));
    }

    public function index(Request $request): \Illuminate\View\View|\Illuminate\Http\RedirectResponse
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        // 1. Initial Query Builder (Database level)
        $query = Order::where('user_id', $user->id);

        // 2. Counts (Optimization: using count() on query before get())
        $totalCount      = (clone $query)->count();
        $processingCount = (clone $query)->whereIn('status', ['pending', 'processing'])->count();
        $shippingCount   = (clone $query)->where('status', 'shipping')->count();
        $inTransitCount  = (clone $query)->where('status', 'in_transit')->count();
        $deliveredCount  = (clone $query)->where('status', 'delivered')->count();

        // 3. Selective status filtering at database level
        if ($request->filled('status') && $request->status !== 'all') {
            if ($request->status === 'processing') {
                $query->whereIn('status', ['pending', 'processing']);
            } elseif ($request->status === 'shipping') {
                $query->where('status', 'shipping');
            } elseif ($request->status === 'in_transit') {
                $query->where('status', 'in_transit');
            } else {
                $query->where('status', $request->status);
            }
        }

        // 4. Searching at database level
        if ($request->filled('search')) {
            $search = '%' . $request->search . '%';
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', $search)
                  ->orWhere('items', 'like', $search); // Searching inside JSON string
            });
        }

        // 5. Final Retrieval with Pagination
        $orders = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        // 6. Optimization: Batch fetch first product images to avoid N+1 in view
        $firstProductIds = [];
        foreach ($orders as $order) {
            $items = is_array($order->items) ? $order->items : json_decode($order->items, true) ?? [];
            if (!empty($items)) {
                $firstCartKey = array_key_first($items);
                $firstProductIds[] = explode('_', (string)$firstCartKey)[0];
            }
        }
        $products = Product::whereIn('id', array_unique($firstProductIds))->get()->keyBy('id');

        $activeOrders = $orders;
        $archiveOrders = collect([]);

        return view('frontend.user.manage-order.index', compact(
            'orders', 'totalCount', 'processingCount', 'shippingCount', 'inTransitCount', 'deliveredCount', 'activeOrders', 'archiveOrders', 'products'
        ));
    }

    public function cancel(Order $order): \Illuminate\Http\RedirectResponse
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if (in_array($order->status, ['pending', 'processing', 'shipping'])) {
            $order->update(['status' => 'cancelled']);
            return back()->with('success', 'Order cancelled successfully.');
        }

        return back()->with('error', 'Order cannot be cancelled at this stage.');
    }
}
