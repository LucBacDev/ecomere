@extends('admin.layout')

@section('content')
<!-- Breadcrumbs & Actions -->
<div class="flex items-end justify-between mb-8">
<div>
<span class="font-label uppercase tracking-[0.2em] text-[10px] text-tertiary font-semibold">Fulfillment Overview</span>
<h2 class="text-4xl font-headline font-extrabold tracking-tight mt-1 text-on-surface uppercase">Orders</h2>
</div>
<div class="flex gap-4">
<button class="bg-transparent border border-outline-variant/20 px-6 py-2 text-[11px] font-label uppercase tracking-widest hover:bg-surface-container-low transition-colors">
                        Export CSV
                    </button>
<button class="bg-primary text-on-primary px-8 py-2 text-[11px] font-label uppercase tracking-widest hover:bg-primary-dim transition-all shadow-sm">
                        Create Order
                    </button>
</div>
</div>
<!-- Stats Bar - Tonal Layering -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
<div class="bg-surface-container-low p-6 rounded-none">
<p class="text-[10px] font-label uppercase tracking-[0.1em] text-secondary">Total Orders</p>
<p class="text-2xl font-headline font-light mt-1">{{ \App\Models\Order::count() }}</p>
</div>
<div class="bg-surface-container-low p-6 rounded-none">
<p class="text-[10px] font-label uppercase tracking-[0.1em] text-secondary">Pending</p>
<p class="text-2xl font-headline font-light mt-1 text-tertiary">{{ \App\Models\Order::where('status', 'pending')->count() }}</p>
</div>
<div class="bg-surface-container-low p-6 rounded-none border-l-2 border-tertiary/20">
<p class="text-[10px] font-label uppercase tracking-[0.1em] text-secondary">Completed</p>
<p class="text-2xl font-headline font-light mt-1">{{ \App\Models\Order::where('status', 'completed')->count() }}</p>
</div>
<div class="bg-surface-container-low p-6 rounded-none">
<p class="text-[10px] font-label uppercase tracking-[0.1em] text-secondary">Total Revenue</p>
<p class="text-2xl font-headline font-light mt-1">${{ number_format(\App\Models\Order::sum('total'), 2) }}</p>
</div>
</div>
<!-- Filters - Chips -->
<div class="flex items-center gap-3 py-2 overflow-x-auto no-scrollbar mb-6">
<button class="bg-primary text-on-primary px-5 py-1.5 rounded-full text-[11px] font-label tracking-wide">All Orders</button>
<button class="bg-surface-container-highest text-on-surface-variant px-5 py-1.5 rounded-full text-[11px] font-label tracking-wide hover:bg-surface-container-high transition-colors">Unfulfilled</button>
<button class="bg-surface-container-highest text-on-surface-variant px-5 py-1.5 rounded-full text-[11px] font-label tracking-wide hover:bg-surface-container-high transition-colors">Processing</button>
<button class="bg-surface-container-highest text-on-surface-variant px-5 py-1.5 rounded-full text-[11px] font-label tracking-wide hover:bg-surface-container-high transition-colors">Fulfilled</button>
<button class="bg-surface-container-highest text-on-surface-variant px-5 py-1.5 rounded-full text-[11px] font-label tracking-wide hover:bg-surface-container-high transition-colors">Returns</button>
<div class="h-4 w-px bg-outline-variant/30 mx-2"></div>
<button class="text-secondary flex items-center text-[11px] font-label uppercase tracking-widest gap-2">
<span class="material-symbols-outlined text-sm" data-icon="filter_list">filter_list</span>
                    More Filters
                </button>
</div>
<!-- Orders Table Container -->
<div class="bg-surface-container-lowest overflow-hidden">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low border-b border-outline-variant/10">
<th class="px-8 py-5 text-[10px] font-label uppercase tracking-[0.2em] text-secondary font-semibold">Order ID</th>
<th class="px-8 py-5 text-[10px] font-label uppercase tracking-[0.2em] text-secondary font-semibold">Customer</th>
<th class="px-8 py-5 text-[10px] font-label uppercase tracking-[0.2em] text-secondary font-semibold">Items</th>
<th class="px-8 py-5 text-[10px] font-label uppercase tracking-[0.2em] text-secondary font-semibold">Date</th>
<th class="px-8 py-5 text-[10px] font-label uppercase tracking-[0.2em] text-secondary font-semibold">Status</th>
<th class="px-8 py-5 text-[10px] font-label uppercase tracking-[0.2em] text-secondary font-semibold text-right">Total</th>
</tr>
</thead>
<tbody class="divide-y divide-outline-variant/10">
@forelse($orders as $order)
<tr class="hover:bg-surface-container-low/50 transition-colors cursor-pointer group" onclick="window.location='{{ route('admin.orders.show', $order) }}'">
<td class="px-8 py-6 font-headline text-sm tracking-tight font-medium text-on-surface">#AT-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
<td class="px-8 py-6">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-surface-container-high flex items-center justify-center text-[10px] font-bold uppercase">{{ substr($order->user->name ?? $order->email ?? 'G', 0, 2) }}</div>
<span class="text-sm font-medium">{{ $order->user->name ?? $order->email ?? 'Guest' }}</span>
</div>
</td>
<td class="px-8 py-6 text-sm text-secondary">
    {{ is_array($order->items) ? count($order->items) : 0 }} items
</td>
<td class="px-8 py-6 text-sm text-secondary">{{ $order->created_at->format('M d, Y') }}</td>
<td class="px-8 py-6">
    @if($order->status == 'pending')
        <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest bg-error-container/20 text-error">Pending</span>
    @elseif($order->status == 'processing')
        <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest bg-tertiary-container/40 text-tertiary">Processing</span>
    @elseif($order->status == 'shipping')
        <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest bg-secondary-container text-secondary">Shipping</span>
    @elseif($order->status == 'in_transit')
        <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest bg-primary-container text-primary">In Transit</span>
    @else
        <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest bg-secondary-container text-secondary">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span>
    @endif
</td>
<td class="px-8 py-6 text-sm font-headline font-bold text-right">${{ number_format($order->total, 2) }}</td>
</tr>
@empty
<tr><td colspan="6" class="px-8 py-6 text-center text-sm text-secondary">No orders found.</td></tr>
@endforelse
</tbody>
</table>
</div>
<div class="mt-8 flex justify-center">
    {{ $orders->links() }}
</div>
@endsection