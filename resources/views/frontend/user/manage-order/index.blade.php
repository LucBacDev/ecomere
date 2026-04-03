@extends('frontend.layout')

@section('title', 'ATELIER | My Orders')

@section('content')
<main class="flex-grow pt-32 pb-24 px-8 md:px-16 lg:px-24">
    <!-- Editorial Header -->
    <header class="mb-20">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div class="max-w-2xl">
                <p class="font-label text-[10px] uppercase tracking-[0.2em] text-secondary mb-4">ACCOUNT ARCHIVE</p>
                <h1 class="font-headline text-6xl md:text-8xl font-bold tracking-tighter text-on-surface leading-none">My Orders</h1>
            </div>
            <div class="flex gap-4">
                <div class="bg-surface-container-low px-6 py-3 rounded-full flex items-center gap-3">
                    <span class="w-2 h-2 rounded-full @if($activeOrders->count() > 0) bg-tertiary @else bg-secondary @endif"></span>
                    <span class="font-label text-xs uppercase tracking-wider text-on-surface-variant">{{ $activeOrders->count() }} Orders</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Order Sections -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
        <!-- Sidebar / Filtering -->
        <aside class="lg:col-span-3">
            <div class="sticky top-40 space-y-12">
                <div>
                    <h3 class="font-headline text-xs font-bold uppercase tracking-[0.1em] text-on-surface-variant mb-6">Status Summary</h3>
                    <ul class="space-y-4 font-label text-sm">
                        <li class="flex items-center justify-between {{ !request('status') || request('status') == 'all' ? 'text-on-surface border-outline-variant/20' : 'text-on-surface-variant hover:text-on-surface border-transparent' }} border-b pb-2 cursor-pointer transition-colors" onclick="window.location='{{ route('orders.index', ['status' => 'all']) }}'">
                            <span>All Orders</span>
                            <span class="text-[10px] opacity-60">{{ $totalCount }}</span>
                        </li>
                        <li class="flex items-center justify-between {{ request('status') == 'processing' ? 'text-on-surface border-outline-variant/20' : 'text-on-surface-variant hover:text-on-surface border-transparent' }} border-b pb-2 cursor-pointer transition-colors" onclick="window.location='{{ route('orders.index', ['status' => 'processing']) }}'">
                            <span>Processing</span>
                            <span class="text-[10px] opacity-60">{{ $processingCount }}</span>
                        </li>
                        <li class="flex items-center justify-between {{ request('status') == 'shipping' ? 'text-on-surface border-outline-variant/20' : 'text-on-surface-variant hover:text-on-surface border-transparent' }} border-b pb-2 cursor-pointer transition-colors" onclick="window.location='{{ route('orders.index', ['status' => 'shipping']) }}'">
                            <span>Shipping</span>
                            <span class="text-[10px] opacity-60">{{ $shippingCount }}</span>
                        </li>
                        <li class="flex items-center justify-between {{ request('status') == 'in_transit' ? 'text-on-surface border-outline-variant/20' : 'text-on-surface-variant hover:text-on-surface border-transparent' }} border-b pb-2 cursor-pointer transition-colors" onclick="window.location='{{ route('orders.index', ['status' => 'in_transit']) }}'">
                            <span>In Transit</span>
                            <span class="text-[10px] opacity-60">{{ $inTransitCount }}</span>
                        </li>
                    </ul>
                </div>
                
                <div class="p-8 bg-surface-container-low rounded-lg">
                    <h4 class="font-headline text-xs font-bold uppercase tracking-[0.1em] mb-4">Concierge</h4>
                    <p class="text-sm text-on-surface-variant leading-relaxed mb-6">Need assistance with a return or exchange? Our atelier specialists are available.</p>
                    <a class="inline-block font-label text-[10px] uppercase tracking-[0.1em] border-b border-on-surface pb-1 hover:opacity-70 transition-opacity" href="#">Contact Service</a>
                </div>
            </div>
        </aside>

        <!-- Order List -->
        <div class="lg:col-span-9 space-y-12">
            <!-- Search Bar -->
            <form action="{{ route('orders.index') }}" method="GET" class="flex gap-4">
                @if(request()->has('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <div class="relative flex-grow max-w-md">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline-variant">search</span>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Search by Order ID or Product Name..." 
                           class="w-full bg-surface-container-low border border-outline-variant/30 rounded-full pl-12 pr-4 py-3 text-sm focus:bg-surface focus:border-outline-variant transition-colors outline-none placeholder:text-outline-variant/70">
                </div>
                <button type="submit" class="bg-primary text-on-primary px-8 py-3 rounded-full font-label text-xs uppercase tracking-widest hover:bg-primary-dim transition-colors">
                    Search
                </button>
            </form>

            <!-- Section: Orders -->
            <section>
                <div class="flex items-center gap-4 mb-8">
                    <h2 class="font-headline text-xl font-bold tracking-tight">Orders</h2>
                    <div class="h-px flex-grow bg-outline-variant/20"></div>
                </div>

                @if($activeOrders->count() == 0)
                    <div class="p-12 text-center bg-surface-container-low rounded-xl">
                        <p class="text-secondary tracking-widest uppercase text-xs">No orders found.</p>
                    </div>
                @else
                    <div class="space-y-6">
                        @foreach($activeOrders as $order)
                            @php
                                $items = is_array($order->items) ? $order->items : json_decode($order->items, true) ?? [];
                                $firstCartKey = is_array($items) && count($items) > 0 ? array_key_first($items) : null;
                                $firstProductId = $firstCartKey ? explode('_', (string)$firstCartKey)[0] : null;
                                $firstProduct = $firstProductId ? ($products[$firstProductId] ?? null) : null;
                            @endphp
                            <!-- Order Card -->
                            <div class="group bg-surface-container-lowest overflow-hidden transition-all duration-500 hover:shadow-lg border border-outline-variant/10 rounded-xl">
                                <div class="p-8 md:p-10 flex flex-col md:flex-row gap-10 items-start md:items-center">
                                    <div class="w-32 h-40 flex-shrink-0 bg-surface-container-highest flex items-center justify-center overflow-hidden">
                                        @if($firstProduct && $firstProduct->image)
                                            @php $imgUrl = Str::startsWith($firstProduct->image, 'http') ? $firstProduct->image : asset('storage/' . $firstProduct->image); @endphp
                                            <img alt="Thumbnail" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700" src="{{ $imgUrl }}"/>
                                        @else
                                            <span class="material-symbols-outlined text-outline">image</span>
                                        @endif
                                    </div>

                                    <div class="flex-grow space-y-4">
                                        <div class="flex flex-wrap justify-between items-start gap-4">
                                            <div>
                                                <p class="font-label text-[10px] uppercase tracking-[0.2em] text-secondary">ORDER ID: #AT-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</p>
                                                <h3 class="font-headline text-2xl font-bold text-on-surface">
                                                    @if($order->status == 'processing' || $order->status == 'pending')
                                                        Order Received & Processing
                                                    @elseif($order->status == 'shipping')
                                                        Package Shipped
                                                    @elseif($order->status == 'in_transit')
                                                        Out for Delivery
                                                    @elseif($order->status == 'delivered')
                                                        Delivered successfully
                                                    @elseif($order->status == 'cancelled')
                                                        Cancelled
                                                    @else
                                                        {{ ucfirst($order->status) }}
                                                    @endif
                                                </h3>
                                                <p class="text-xs text-outline mt-2">{{ count($items) }} items included</p>
                                            </div>
                                            <!-- Restored the Status badge but kept minimal if the user doesn't like the old one, it helps identify delivered/cancelled ones since they are in the same list now -->
                                            <div class="text-right">
                                                <p class="font-label text-[10px] uppercase tracking-[0.2em] text-secondary">STATUS</p>
                                                <p class="font-headline text-sm font-semibold @if($order->status == 'shipping' || $order->status == 'in_transit' || $order->status == 'delivered') text-tertiary @elseif($order->status == 'cancelled') text-error @else text-primary @endif uppercase">
                                                    {{ str_replace('_', ' ', $order->status) }}
                                                </p>
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-2 md:grid-cols-3 gap-8 pt-4 border-t border-outline-variant/10">
                                            <div>
                                                <p class="text-[10px] uppercase tracking-widest text-on-surface-variant">Date</p>
                                                <p class="text-sm font-medium">{{ $order->created_at->format('M d, Y') }}</p>
                                            </div>
                                            <div>
                                                <p class="text-[10px] uppercase tracking-widest text-on-surface-variant">Total</p>
                                                <p class="text-sm font-medium">${{ number_format($order->total, 2) }}</p>
                                            </div>
                                            <div class="col-span-2 md:col-span-1 pt-4 md:pt-0 text-right">
                                                @if(in_array($order->status, ['pending', 'processing', 'shipping']))
                                                    <form action="{{ route('orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                                                        @csrf
                                                        <button type="submit" class="w-full md:w-auto px-8 py-3 border border-error/50 text-error font-label text-[10px] uppercase tracking-[0.1em] hover:bg-error/10 transition-colors rounded-sm">
                                                            Cancel Order
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
</main>
@endsection