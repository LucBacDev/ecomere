<!DOCTYPE html>
<html class="light" lang="en">
<head>
    @include('frontend.partials.styles')
    <title>ATELIER | Shopping Bag</title>
</head>
<body class="bg-background text-on-background font-body selection:bg-tertiary-fixed">
    @include('frontend.partials.header')

    <main class="pt-32 pb-24 px-8 max-w-7xl mx-auto">
        <!-- Content remains the same -->
        <header class="mb-16">
            <p class="font-label text-[10px] uppercase tracking-[0.2em] text-secondary mb-4">Your Selection</p>
            <h1 class="font-headline text-5xl md:text-7xl font-bold tracking-tighter text-on-surface uppercase">Shopping Bag</h1>
        </header>
        <!-- (Rest of the shopping cart content) -->

<div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-start">
<section class="lg:col-span-8">
<div class="space-y-12">
<article class="flex flex-col md:flex-row gap-8 items-start group">
<div class="w-full md:w-48 aspect-[3/4] bg-surface-container-highest overflow-hidden">
<img alt="Premium wool coat" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" data-alt="Studio portrait of a premium charcoal wool coat hanging on a minimal wooden hanger against a clean beige background, architectural lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDQAKb1NvXf_sieYciGqHj-bhboOxl4lvFeLXtxBuYVVN20vqVICav7_2VvgJVUuo7RqeOp8HmoVd6pvgEvrlhRE0L2qmGLQy3M4OaUbcS4JzSH4C9tCGLTZYMnmf9_DderMOArG_7lNCf51gqqqkUm9y1JwUMvywWZ6g7loOwlANNuGj5cQk63hMg2IIxQLRad-oXKh31fYYsAItJGJlT3Axpu00CYifs2Pff-Sgg_Ue0zT5mY7hwC9PdpqCwvjvwGOMsB8KUCVkmz"/>
</div>
<div class="flex-1 flex flex-col h-full py-2">
<div class="flex justify-between items-start mb-2">
<div>
<h3 class="font-headline text-2xl font-bold text-on-surface uppercase">Double-Faced Wool Coat</h3>
<p class="text-secondary font-label text-sm uppercase tracking-wide mt-1">Ref. 4029/102 • Charcoal</p>
</div>
<span class="font-headline text-xl text-on-surface">$890.00</span>
</div>
<div class="mt-auto pt-8 flex items-center justify-between">
<div class="flex items-center border-b border-outline-variant/30 pb-1">
<button class="p-1 hover:text-tertiary transition-colors"><span class="material-symbols-outlined text-sm">remove</span></button>
<span class="px-6 font-label text-sm font-medium">01</span>
<button class="p-1 hover:text-tertiary transition-colors"><span class="material-symbols-outlined text-sm">add</span></button>
</div>
<button class="text-secondary hover:text-on-surface transition-colors flex items-center gap-2 font-label text-[10px] uppercase tracking-widest">
<span class="material-symbols-outlined text-sm">close</span>
                                    Remove
                                </button>
</div>
</div>
</article>
<div class="h-px bg-surface-container-high w-full"></div>
<article class="flex flex-col md:flex-row gap-8 items-start group">
<div class="w-full md:w-48 aspect-[3/4] bg-surface-container-highest overflow-hidden">
<img alt="Silk midi skirt" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" data-alt="High-fashion close-up of a flowing sand-colored silk midi skirt being worn, soft editorial movement, warm natural daylight" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBrP0qH9DYJaNPP1MzYEjg-MfEcQiKQwJSCnk5BmmoBPyTMs2_gfhWISwHNGp-fIMj_xDOZJ-cgU5CArRpyYuOlJvmVIpC7w1BLleeK_EHfcpBc95APqCboGPlZWUDV69KPI2eaDSQUIy7ZXdmfmwowI5BwxYk7StZiNmsGHBV8DgSCpmChrlEeUXcACG4AsiYR2LY2QSwa3HqjDrRnOOmmtda1kNQwxIR9lVVkC8xa_CH2Sa-UIhSsBtq1GeHNWgDRtAK3qGBtMFnH"/>
</div>
<div class="flex-1 flex flex-col h-full py-2">
<div class="flex justify-between items-start mb-2">
<div>
<h3 class="font-headline text-2xl font-bold text-on-surface uppercase">Bias-Cut Silk Skirt</h3>
<p class="text-secondary font-label text-sm uppercase tracking-wide mt-1">Ref. 2190/041 • Sand</p>
</div>
<span class="font-headline text-xl text-on-surface">$420.00</span>
</div>
<div class="mt-auto pt-8 flex items-center justify-between">
<div class="flex items-center border-b border-outline-variant/30 pb-1">
<button class="p-1 hover:text-tertiary transition-colors"><span class="material-symbols-outlined text-sm">remove</span></button>
<span class="px-6 font-label text-sm font-medium">01</span>
<button class="p-1 hover:text-tertiary transition-colors"><span class="material-symbols-outlined text-sm">add</span></button>
</div>
<button class="text-secondary hover:text-on-surface transition-colors flex items-center gap-2 font-label text-[10px] uppercase tracking-widest">
<span class="material-symbols-outlined text-sm">close</span>
                                    Remove
                                </button>
</div>
</div>
</article>
</div>
<div class="mt-20 bg-surface-container-low p-8 rounded-lg">
<h4 class="font-headline font-bold text-lg uppercase mb-6 tracking-tight">Promo Code</h4>
<div class="flex gap-4">
<input class="flex-1 bg-surface-container-lowest border-none border-b border-outline-variant/20 focus:ring-0 focus:border-tertiary font-label text-sm uppercase px-4 py-3 placeholder:text-outline-variant" placeholder="Enter code" type="text"/>
<button class="px-8 py-3 bg-primary text-on-primary font-label text-[10px] uppercase tracking-widest hover:bg-primary-dim transition-colors">Apply</button>
</div>
</div>
</section>
<aside class="lg:col-span-4 sticky top-32">
<div class="bg-surface-container-lowest p-10 shadow-[20px_40px_40px_0px_rgba(50,50,51,0.04)]">
<h3 class="font-headline text-2xl font-bold uppercase mb-10 tracking-tighter">Order Summary</h3>
<div class="space-y-6 mb-10">
<div class="flex justify-between font-label text-sm">
<span class="text-secondary uppercase tracking-wider">Subtotal</span>
<span class="text-on-surface">$1,310.00</span>
</div>
<div class="flex justify-between font-label text-sm">
<span class="text-secondary uppercase tracking-wider">Estimated Shipping</span>
<span class="text-on-surface uppercase tracking-wider">Complimentary</span>
</div>
<div class="flex justify-between font-label text-sm">
<span class="text-secondary uppercase tracking-wider">Tax</span>
<span class="text-on-surface">$104.80</span>
</div>
</div>
<div class="h-px bg-surface-container-high w-full mb-8"></div>
<div class="flex justify-between items-baseline mb-12">
<span class="font-headline text-sm font-bold uppercase tracking-widest">Total</span>
<span class="font-headline text-4xl font-bold">$1,414.80</span>
</div>
<button class="w-full py-6 bg-primary text-on-primary font-label text-xs uppercase tracking-[0.2em] font-bold hover:bg-primary-dim transition-all active:scale-[0.98] flex items-center justify-center gap-3">
                        Proceed to Checkout
                        <span class="material-symbols-outlined text-sm">arrow_forward_ios</span>
</button>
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
</main>
    @include('frontend.partials.footer')
</body>
</html>