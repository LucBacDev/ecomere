@extends('frontend.layout')

@section('title', 'ATELIER | Order Confirmation')

@section('content')
<main class="flex-grow flex flex-col items-center justify-center pt-24 pb-16 px-6">
<div class="w-full max-w-4xl grid md:grid-cols-2 gap-12 items-center">
<!-- Left Column: Visual & Brand Content -->
<div class="order-2 md:order-1 flex flex-col gap-8">
<div class="space-y-4">
<p class="font-headline uppercase tracking-[0.2em] text-[10px] font-semibold text-tertiary">ORDER SUCCESSFUL</p>
<h1 class="font-headline text-6xl md:text-8xl font-extrabold tracking-tighter leading-none text-on-surface">
                        THANK YOU
                    </h1>
<div class="h-1 w-12 bg-primary"></div>
</div>
<div class="space-y-6 max-w-md">
<p class="text-lg text-secondary leading-relaxed font-light">
                        Your order has been placed successfully. We are now preparing your pieces for their journey to you.
                    </p>
<div class="bg-surface-container-low p-6 rounded-lg flex flex-col gap-2">
<span class="font-label text-[10px] tracking-widest text-outline uppercase">Order Reference</span>
<span class="font-headline text-xl font-bold text-on-surface">#AT-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
</div>
<p class="text-sm text-outline font-light">
                        You will receive an email confirmation shortly with your tracking details and invoice to <strong>{{ $order->email }}</strong>.
                    </p>
</div>
<div class="flex flex-col sm:flex-row gap-4 pt-4">
<a href="{{ route('frontend.products.index') }}" class="bg-primary text-on-primary px-10 py-4 text-xs font-headline font-bold tracking-widest uppercase text-center transition-all hover:bg-primary-dim active:opacity-70">
                        Continue Shopping
                    </a>
<a href="{{ route('orders.index') }}" class="border border-outline-variant/20 px-10 py-4 text-xs font-headline font-bold tracking-widest uppercase text-on-surface text-center hover:bg-surface-container-low transition-colors">
                        View Order History
                    </a>
</div>
</div>
<!-- Right Column: Atmospheric Image & Subtle Iconography -->
<div class="order-1 md:order-2 flex flex-col gap-6">
<div class="relative aspect-[3/4] bg-surface-container-highest overflow-hidden">
<img alt="Minimalist fashion editorial" class="w-full h-full object-cover" data-alt="high-end minimalist fashion editorial featuring a clean architectural space with soft natural shadows and neutral tone clothing" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAsldWFHH2JajAeQqq32s5BPgqTGELBRFhK1yVS0Hfx5Xkzu3VEPkf6U5k_QSkI7IjQZyanj_a1HoTaTWqOOyBXAvMYMRwR7SfaKEO-09-OvxIxEN00oVZtN3HHiXFFiPsEJbewPIHlqFzwIvbAkUqMi_sdnflrwdmyeBzB3ZfiyoTXXFySEMGvj6q7eX9iRTJHmzNsPRYaS5Pd-WijYdxs5d5-boYttAFfW7sXK_PM9COj72dfNRqdQin2O8khDJpNAzQdytmYPHCe"/>
<div class="absolute inset-0 bg-gradient-to-t from-surface/40 to-transparent"></div>
<!-- Floating Minimalist Success Indicator -->
<div class="absolute bottom-8 right-8 bg-surface-container-lowest p-8 flex flex-col items-center gap-4 shadow-xl">
<span class="material-symbols-outlined text-4xl text-primary" data-icon="check_circle">check_circle</span>
<div class="text-center">
<p class="font-label text-[10px] tracking-widest text-outline uppercase mb-1">Status</p>
<p class="font-headline text-xs font-bold text-on-surface">CONFIRMED</p>
</div>
</div>
</div>
<!-- Secondary Asymmetric Detail -->
<div class="flex justify-end pr-12 md:pr-0">
<div class="max-w-[200px] text-right">
<p class="font-label text-[9px] tracking-widest text-outline uppercase mb-2">Estimated Arrival</p>
<p class="text-sm font-headline text-on-surface italic">3 - 5 Business Days</p>
</div>
</div>
</div>
</div>
<!-- Order Snapshot (Tonal Layering instead of borders) -->
<div class="w-full max-w-4xl mt-24 p-12 bg-surface-container-low">
<div class="flex flex-col md:flex-row justify-between items-start gap-12">
<div class="flex flex-col gap-4">
<h3 class="font-headline text-xs font-bold tracking-[0.2em] uppercase text-on-surface">Shipping Address</h3>
<p class="text-sm text-secondary font-light leading-relaxed">
                        {{ $order->user->name ?? explode('@', $order->email)[0] }}<br/>
                        {{ $order->address }}<br/>
                        {{ $order->phone }}
                    </p>
</div>
<div class="flex flex-col gap-4">
<h3 class="font-headline text-xs font-bold tracking-[0.2em] uppercase text-on-surface">Contact</h3>
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-outline" data-icon="mail">mail</span>
<p class="text-sm text-secondary font-light tracking-tight">{{ $order->email }}</p>
</div>
</div>
<div class="flex flex-col gap-4 w-full md:w-auto">
<h3 class="font-headline text-xs font-bold tracking-[0.2em] uppercase text-on-surface">Summary</h3>
@php
    $items = is_array($order->items) ? $order->items : json_decode($order->items, true) ?? [];
    $subtotal = collect($items)->sum('subtotal');
@endphp
<div class="flex justify-between md:gap-12">
<span class="text-sm text-outline font-light">Subtotal</span>
<span class="text-sm text-on-surface font-medium">${{ number_format($subtotal, 2) }}</span>
</div>
<div class="flex justify-between md:gap-12">
<span class="text-sm text-outline font-light">Shipping</span>
<span class="text-sm text-on-surface font-medium">Calculated</span>
</div>
<div class="h-px bg-outline-variant/10 w-full my-1"></div>
<div class="flex justify-between md:gap-12">
<span class="text-sm font-bold text-on-surface">Total</span>
<span class="text-sm font-bold text-on-surface">${{ number_format($order->total, 2) }}</span>
</div>
</div>
</div>
</div>
</main>
@endsection