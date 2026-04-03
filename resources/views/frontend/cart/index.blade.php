@extends('frontend.layout')

@section('title', 'ATELIER | Shopping Bag')

@section('content')
<main class="pt-32 pb-24 px-8 max-w-7xl mx-auto">
    <header class="mb-16">
        <p class="font-label text-[10px] uppercase tracking-[0.2em] text-secondary mb-4">Your Selection</p>
        <h1 class="font-headline text-5xl md:text-7xl font-bold tracking-tighter text-on-surface uppercase">Shopping Bag</h1>
    </header>

    @if(empty($cartItems))
        <div class="text-center py-32">
            <div class="mb-8">
                <span class="material-symbols-outlined text-6xl text-outline-variant">shopping_bag</span>
            </div>
            <h2 class="font-headline text-3xl font-bold text-on-surface uppercase mb-4">Your bag is empty</h2>
            <p class="text-secondary mb-8">Discover our collection and add items to your bag.</p>
            <a href="{{ route('frontend.products.index') }}" class="inline-flex items-center gap-3 px-8 py-4 bg-primary text-on-primary font-label text-xs uppercase tracking-widest hover:bg-primary-dim transition-colors">
                Continue Shopping
                <span class="material-symbols-outlined text-sm">arrow_forward</span>
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-start">
            <section class="lg:col-span-8">
                <div class="space-y-12">
                    @foreach($cartItems as $item)
                        <article class="flex flex-col md:flex-row gap-8 items-start group">
                            <div class="w-full md:w-48 aspect-[3/4] bg-surface-container-highest overflow-hidden">
                                @if($item['product']->image)
                                    <img alt="{{ $item['product']->name }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                                         src="{{ asset('storage/' . $item['product']->image) }}">
                                @else
                                    <div class="w-full h-full bg-surface-container-high flex items-center justify-center">
                                        <span class="material-symbols-outlined text-outline">image</span>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1 flex flex-col h-full py-2">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <h3 class="font-headline text-2xl font-bold text-on-surface uppercase">{{ $item['product']->name }}</h3>
                                        <p class="text-secondary font-label text-sm uppercase tracking-wide mt-1">Ref. {{ $item['product']->id }} • Size: {{ $item['size'] }}</p>
                                    </div>
                                    <span class="font-headline text-xl text-on-surface">${{ number_format($item['subtotal'], 2) }}</span>
                                </div>
                                <div class="mt-auto pt-8 flex items-center justify-between">
                                    <div class="flex items-center border-b border-outline-variant/30 pb-1">
                                        <form action="{{ route('cart.decrease', ltrim($item['cartKey'], '_')) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="p-1 hover:text-tertiary transition-colors">
                                                <span class="material-symbols-outlined text-sm">remove</span>
                                            </button>
                                        </form>
                                        <span class="px-6 font-label text-sm font-medium">{{ str_pad($item['quantity'], 2, '0', STR_PAD_LEFT) }}</span>
                                        <form action="{{ route('cart.increase', ltrim($item['cartKey'], '_')) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="p-1 hover:text-tertiary transition-colors">
                                                <span class="material-symbols-outlined text-sm">add</span>
                                            </button>
                                        </form>
                                    </div>
                                    <form action="{{ route('cart.remove', ltrim($item['cartKey'], '_')) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-secondary hover:text-on-surface transition-colors flex items-center gap-2 font-label text-[10px] uppercase tracking-widest">
                                            <span class="material-symbols-outlined text-sm">close</span>
                                            Remove
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                        @if(!$loop->last)
                            <div class="h-px bg-surface-container-high w-full"></div>
                        @endif
                    @endforeach
                </div>

                <!-- Promo Code Section -->
                <div class="mt-20 bg-surface-container-low p-8 rounded-lg">
                    <h4 class="font-headline font-bold text-lg uppercase mb-6 tracking-tight">Promo Code</h4>
                    <form class="flex gap-4">
                        <input class="flex-1 bg-surface-container-lowest border-none border-b border-outline-variant/20 focus:ring-0 focus:border-tertiary font-label text-sm uppercase px-4 py-3 placeholder:text-outline-variant"
                               placeholder="Enter code" type="text" name="promo_code"/>
                        <button type="submit" class="px-8 py-3 bg-primary text-on-primary font-label text-[10px] uppercase tracking-widest hover:bg-primary-dim transition-colors">
                            Apply
                        </button>
                    </form>
                </div>
            </section>

            <!-- Order Summary Sidebar -->
            <aside class="lg:col-span-4 sticky top-32">
                <div class="bg-surface-container-lowest p-10 shadow-[20px_40px_40px_0px_rgba(50,50,51,0.04)]">
                    <h3 class="font-headline text-2xl font-bold uppercase mb-10 tracking-tighter">Order Summary</h3>
                    <div class="space-y-6 mb-10">
                        <div class="flex justify-between font-label text-sm">
                            <span class="text-secondary uppercase tracking-wider">Subtotal</span>
                            <span class="text-on-surface">${{ number_format($total, 2) }}</span>
                        </div>
                        <div class="flex justify-between font-label text-sm">
                            <span class="text-secondary uppercase tracking-wider">Estimated Shipping</span>
                            <span class="text-on-surface uppercase tracking-wider">
                                @if($total >= 500)
                                    Complimentary
                                @else
                                    Calculated at checkout
                                @endif
                            </span>
                        </div>
                        <div class="flex justify-between font-label text-sm">
                            <span class="text-secondary uppercase tracking-wider">Tax</span>
                            <span class="text-on-surface">${{ number_format($total * 0.08, 2) }}</span>
                        </div>
                    </div>
                    <div class="h-px bg-surface-container-high w-full mb-8"></div>
                    <div class="flex justify-between items-baseline mb-12">
                        <span class="font-headline text-sm font-bold uppercase tracking-widest">Total</span>
                        <span class="font-headline text-4xl font-bold">${{ number_format($total * 1.08, 2) }}</span>
                    </div>

                    @auth
                        <a href="{{ route('checkout') }}" class="w-full py-6 bg-primary text-on-primary font-label text-xs uppercase tracking-[0.2em] font-bold hover:bg-primary-dim transition-all active:scale-[0.98] flex items-center justify-center gap-3">
                            Proceed to Checkout
                            <span class="material-symbols-outlined text-sm">arrow_forward_ios</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="w-full py-6 bg-primary text-on-primary font-label text-xs uppercase tracking-[0.2em] font-bold hover:bg-primary-dim transition-all active:scale-[0.98] flex items-center justify-center gap-3">
                            Login to Checkout
                            <span class="material-symbols-outlined text-sm">arrow_forward_ios</span>
                        </a>
                    @endauth

                    <div class="mt-10 space-y-6">
                        <div class="flex items-start gap-4">
                            <span class="material-symbols-outlined text-secondary text-xl">verified_user</span>
                            <div>
                                <p class="font-label text-[10px] uppercase font-bold tracking-wider mb-1">Secure Transaction</p>
                                <p class="text-[10px] text-secondary leading-relaxed uppercase tracking-tight">SSL encrypted payment processing ensuring your data remains private and secure.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <span class="material-symbols-outlined text-secondary text-xl">local_shipping</span>
                            <div>
                                <p class="font-label text-[10px] uppercase font-bold tracking-wider mb-1">Sustainable Delivery</p>
                                <p class="text-[10px] text-secondary leading-relaxed uppercase tracking-tight">Shipped in 100% recyclable architectural packaging within 3-5 business days.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    @endif
</main>
@endsection