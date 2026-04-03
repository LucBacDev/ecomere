@extends('admin.layout')

@section('content')
<!-- Header Actions -->
<section class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
<div class="space-y-2">
<p class="text-label-sm uppercase tracking-[0.2em] text-secondary font-medium">Order Specification</p>
<h2 class="text-5xl font-extralight tracking-tighter text-on-surface">#AT-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</h2>
<div class="flex items-center gap-3 mt-4">
    @if($order->status == 'pending')
        <span class="px-4 py-1 rounded-full bg-error-container/20 text-error text-[10px] uppercase font-bold tracking-widest">Pending</span>
    @elseif($order->status == 'processing')
        <span class="px-4 py-1 rounded-full bg-tertiary-container/40 text-tertiary text-[10px] uppercase font-bold tracking-widest">Processing</span>
    @elseif($order->status == 'shipping')
        <span class="px-4 py-1 rounded-full bg-secondary-container text-secondary text-[10px] uppercase font-bold tracking-widest">Shipping</span>
    @elseif($order->status == 'in_transit')
        <span class="px-4 py-1 rounded-full bg-primary-container text-primary text-[10px] uppercase font-bold tracking-widest">In Transit</span>
    @else
        <span class="px-4 py-1 rounded-full bg-secondary-container text-secondary text-[10px] uppercase font-bold tracking-widest">{{ ucfirst($order->status) }}</span>
    @endif
<span class="text-secondary body-md">Ordered on {{ $order->created_at->format('F d, Y, h:i A') }}</span>
</div>
</div>
<div class="flex items-center gap-4">
<div class="relative inline-block">
<form action="{{ route('admin.orders.status', $order) }}" method="POST" id="status-update-form">
    @csrf
    @method('PUT')
    <select name="status" onchange="document.getElementById('status-update-form').submit()" class="appearance-none bg-surface-container-lowest border-none px-6 py-3 pr-12 rounded-md text-sm font-medium focus:ring-1 focus:ring-tertiary/20 cursor-pointer shadow-sm">
        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
        <option value="shipping" {{ $order->status == 'shipping' ? 'selected' : '' }}>Shipping</option>
        <option value="in_transit" {{ $order->status == 'in_transit' ? 'selected' : '' }}>In Transit</option>
    </select>
</form>
<span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-outline" data-icon="expand_more">expand_more</span>
</div>
<button class="bg-primary hover:bg-primary-dim text-on-primary px-8 py-3 rounded-md text-sm font-medium transition-all flex items-center gap-2 shadow-sm">
<span class="material-symbols-outlined text-sm" data-icon="print">print</span>
                        Print Invoice
                    </button>
</div>
</section>

<!-- Grid Details: Bento Style -->
<section class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-12">
<!-- Customer Information -->
<div class="lg:col-span-1 bg-surface-container-lowest p-8 rounded-xl space-y-6">
<div class="flex items-center justify-between border-b border-outline-variant/10 pb-4">
<h3 class="text-label-md uppercase tracking-widest font-bold">Customer Details</h3>
<span class="material-symbols-outlined text-outline" data-icon="person">person</span>
</div>
<div class="space-y-4">
<div class="flex items-center gap-4">
<div class="w-12 h-12 rounded-full overflow-hidden bg-surface-container-highest flex items-center justify-center font-bold text-lg uppercase">
    {{ substr($order->user->name ?? $order->email ?? 'G', 0, 2) }}
</div>
<div>
<p class="text-on-surface font-semibold">{{ $order->user->name ?? $order->email ?? 'Guest' }}</p>
<p class="text-secondary text-sm">{{ $order->email ?? ($order->user->email ?? '') }}</p>
</div>
</div>
</div>
</div>
<!-- Shipping Address -->
<div class="lg:col-span-1 bg-surface-container-low p-8 rounded-xl space-y-6">
<div class="flex items-center justify-between border-b border-outline-variant/10 pb-4">
<h3 class="text-label-md uppercase tracking-widest font-bold">Shipping Address</h3>
<span class="material-symbols-outlined text-outline" data-icon="local_shipping">local_shipping</span>
</div>
<div class="space-y-1 text-sm leading-relaxed text-on-surface-variant">
<p class="font-bold text-on-surface">{{ $order->user->name ?? $order->email ?? 'Guest' }}</p>
<p>{{ $order->address ?? 'No address provided' }}</p>
<p class="pt-4 text-on-surface">{{ $order->phone ?? '' }}</p>
</div>
</div>
<!-- Payment Summary -->
<div class="lg:col-span-1 bg-surface-container-highest p-8 rounded-xl space-y-6">
<div class="flex items-center justify-between border-b border-outline-variant/10 pb-4">
<h3 class="text-label-md uppercase tracking-widest font-bold">Financial Summary</h3>
<span class="material-symbols-outlined text-outline" data-icon="payments">payments</span>
</div>
<div class="space-y-4">
<div class="pt-4 flex justify-between items-baseline">
<span class="text-label-sm uppercase font-bold tracking-widest">Total</span>
<span class="text-2xl font-light tracking-tight">${{ number_format($order->total, 2) }}</span>
</div>
</div>
</div>
</section>

<!-- Order Items List -->
<section class="space-y-8 pt-6">
@php
    $items = is_array($order->items) ? $order->items : json_decode($order->items, true) ?? [];
@endphp
<div class="flex items-baseline gap-4">
<h3 class="text-display-sm font-light tracking-tighter">Purchased Items</h3>
<span class="text-secondary text-sm">({{ count($items) }} items)</span>
</div>
<div class="space-y-px overflow-hidden rounded-xl bg-outline-variant/10 shadow-sm border border-outline-variant/10">
@forelse($items as $cartKey => $item)
@php
    $productId = is_string($cartKey) ? explode('_', $cartKey)[0] : $cartKey;
    $product = \App\Models\Product::find($productId);
@endphp
<div class="bg-surface-container-lowest p-6 flex flex-col md:flex-row items-center gap-8 hover:bg-surface-bright transition-colors">
<div class="w-32 h-40 bg-surface-container-high overflow-hidden shrink-0 flex items-center justify-center">
@if($product && $product->image)
    @php $imgUrl = Str::startsWith($product->image, 'http') ? $product->image : asset('storage/' . $product->image); @endphp
    <img alt="{{ $item['name'] ?? 'Product' }}" class="w-full h-full object-cover" src="{{ $imgUrl }}"/>
@else
    <span class="material-symbols-outlined text-outline">image</span>
@endif
</div>
<div class="flex-grow space-y-1">
<h4 class="text-xl font-medium tracking-tight">{{ $item['name'] ?? 'Product' }}</h4>
<p class="text-sm font-label uppercase tracking-widest text-secondary mt-1">Size: {{ $item['size'] ?? 'N/A' }}</p>
</div>
<div class="text-right space-y-1 px-8">
<p class="text-xs text-outline uppercase tracking-widest">Quantity</p>
<p class="text-lg">{{ str_pad($item['quantity'] ?? $item['qty'] ?? 1, 2, '0', STR_PAD_LEFT) }}</p>
</div>
<div class="text-right space-y-1 min-w-[120px]">
<p class="text-xs text-outline uppercase tracking-widest">Price</p>
<p class="text-lg font-semibold">${{ number_format($item['price'] ?? 0, 2) }}</p>
</div>
</div>
@empty
<div class="p-8 text-center text-secondary">No items found for this order.</div>
@endforelse
</div>
</section>
@endsection