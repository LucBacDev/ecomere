@extends('frontend.layout')

@section('title', 'ATELIER | Checkout')

@section('content')
    <header class="mb-16">
        <h1 class="font-headline text-5xl font-bold tracking-tighter text-on-surface mb-4">Checkout</h1>
        <nav class="flex items-center gap-4 text-[10px] tracking-[0.15em] uppercase font-label text-outline">
            <span class="text-on-surface font-semibold">01 Shipping</span>
            <span class="w-8 h-px bg-outline-variant/30"></span>
            <span>02 Payment</span>
            <span class="w-8 h-px bg-outline-variant/30"></span>
            <span>03 Review</span>
        </nav>
    </header>

    @if(empty($cartItems))
        <div class="text-center py-32">
            <div class="mb-8">
                <span class="material-symbols-outlined text-6xl text-outline-variant">shopping_cart</span>
            </div>
            <h2 class="font-headline text-3xl font-bold text-on-surface uppercase mb-4">Your cart is empty</h2>
            <p class="text-secondary mb-8">Add some items to your cart before checking out.</p>
            <a href="{{ route('frontend.products.index') }}"
                class="inline-flex items-center gap-3 px-8 py-4 bg-primary text-on-primary font-label text-xs uppercase tracking-widest hover:bg-primary-dim transition-colors">
                Continue Shopping
                <span class="material-symbols-outlined text-sm">arrow_forward</span>
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-20">
            <section class="lg:col-span-7">
                <form id="checkout-form" action="{{ route('orders.store') }}" method="POST" class="space-y-12">
                    @csrf
                    <div>
                        <h2 class="font-headline text-xl font-bold tracking-tight mb-8">Shipping Address</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-10">
                            <div class="md:col-span-2">
                                <label class="block text-[10px] uppercase tracking-widest text-outline mb-1">Email Address</label>
                                <input class="editorial-input" placeholder="Enter your email" type="email" name="email" value="{{ auth()->user()?->email }}" required />
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-[10px] uppercase tracking-widest text-outline mb-1">Full Name</label>
                                <input class="editorial-input" placeholder="Enter your full name" type="text" name="name" value="{{ auth()->user()?->name }}" required />
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-[10px] uppercase tracking-widest text-outline mb-1">Address</label>
                                <input class="editorial-input" placeholder="Street address, apartment, suite" type="text"
                                    name="address" required />
                            </div>
                            <div>
                                <label class="block text-[10px] uppercase tracking-widest text-outline mb-1">City</label>
                                <input class="editorial-input" placeholder="City" type="text" name="city" required />
                            </div>
                            <div>
                                <label class="block text-[10px] uppercase tracking-widest text-outline mb-1">ZIP / Postal
                                    Code</label>
                                <input class="editorial-input" placeholder="Postcode" type="text" name="postal_code" required />
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-[10px] uppercase tracking-widest text-outline mb-1">Phone</label>
                                <input class="editorial-input" placeholder="+1 (555) 000-0000" type="tel" name="phone"
                                    required />
                            </div>
                        </div>
                    </div>

                    <!-- Payment Section Removed -->
                </form>
            </section>

            <aside class="lg:col-span-5">
                <div class="bg-surface-container-low p-8 lg:p-12 sticky top-32 rounded-xl">
                    <h2 class="font-headline text-xl font-bold tracking-tight mb-8">Order Summary</h2>
                    <div class="space-y-8 mb-12">
                        @foreach($cartItems as $item)
                            <div class="flex gap-6">
                                <div class="w-24 h-32 bg-surface-container-highest flex-shrink-0">
                                    @if($item['product']->image)
                                        <img alt="{{ $item['product']->name }}" class="w-full h-full object-cover"
                                            src="{{ asset('storage/' . $item['product']->image) }}">
                                    @else
                                        <div class="w-full h-full bg-surface-container-high flex items-center justify-center">
                                            <span class="material-symbols-outlined text-outline">image</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex flex-col justify-between py-1">
                                    <div>
                                        <h3 class="font-headline text-sm font-bold tracking-tight uppercase">
                                            {{ $item['product']->name }}</h3>
                                        <p class="text-[10px] text-on-surface-variant tracking-wider uppercase mt-1">Size: {{ $item['size'] }} • Qty:
                                            {{ $item['quantity'] }}</p>
                                    </div>
                                    <p class="font-body text-sm">${{ number_format($item['subtotal'], 2) }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="space-y-4 border-t border-outline-variant/20 pt-8">
                        <div class="flex justify-between text-xs tracking-wider uppercase text-on-surface-variant font-label">
                            <span>Subtotal</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-xs tracking-wider uppercase text-on-surface-variant font-label">
                            <span>Shipping</span>
                            <span>{{ $total >= 500 ? 'Free' : 'Calculated at delivery' }}</span>
                        </div>
                        <div class="flex justify-between text-xs tracking-wider uppercase text-on-surface-variant font-label">
                            <span>Estimated Tax</span>
                            <span>${{ number_format($total * 0.08, 2) }}</span>
                        </div>
                        <div class="flex justify-between items-end pt-4">
                            <span class="font-headline font-bold text-lg tracking-tight">Total</span>
                            <span
                                class="font-headline font-bold text-2xl tracking-tighter">${{ number_format($total * 1.08, 2) }}</span>
                        </div>
                    </div>

                    <button type="submit" form="checkout-form"
                        class="w-full mt-12 py-5 bg-primary text-on-primary font-headline font-bold text-sm tracking-widest uppercase hover:opacity-90 transition-all active:scale-[0.98]">
                        Place Order
                    </button>

                    <p class="mt-6 text-center text-[10px] text-outline tracking-wider uppercase">
                        By placing your order, you agree to our terms & conditions.
                    </p>
                </div>
            </aside>
        </div>
    @endif
@endsection
</main>
<footer class="bg-[#f6f3f2] dark:bg-[#121212] w-full py-12 px-8">
    <div class="flex flex-col md:flex-row justify-between items-center gap-8 w-full max-w-[1440px] mx-auto">
        <div class="text-sm font-bold text-[#323233] font-headline tracking-tighter">ATELIER</div>
        <div class="flex gap-10 font-inter text-[10px] tracking-[0.1em] uppercase">
            <a class="text-[#5f5e5e] hover:text-[#323233] transition-colors" href="#">PRIVACY</a>
            <a class="text-[#5f5e5e] hover:text-[#323233] transition-colors" href="#">TERMS</a>
            <a class="text-[#5f5e5e] hover:text-[#323233] transition-colors" href="#">SHIPPING</a>
        </div>
        <div class="font-inter text-[10px] tracking-[0.1em] text-[#5f5e5e] uppercase">
            © 2024 ATELIER. ALL RIGHTS RESERVED.
        </div>
    </div>
</footer>
</body>

</html>