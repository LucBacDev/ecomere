<!DOCTYPE html>
<html class="light" lang="en">
<head>
    @include('frontend.partials.styles')
    <title>ATELIER | Product Details</title>
</head>
<body class="bg-surface text-on-surface font-body selection:bg-tertiary-fixed selection:text-on-tertiary-fixed">
    @include('frontend.partials.header')

    <main class="pt-32 pb-20 max-w-7xl mx-auto px-8">
        <!-- Content remains the same -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
            <!-- (Content of the product detail) -->
            <!-- ... I'll keep the middle part intact ... -->

<!-- Left: Multi-image Gallery (Asymmetric Layout) -->
<div class="lg:col-span-7">
<div class="grid grid-cols-1 gap-8">
<div class="relative aspect-[3/4] overflow-hidden bg-surface-container-highest group cursor-zoom-in">
<img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" data-alt="studio editorial shot of a high-end beige wool coat with architectural collar design on a minimal warm grey background" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC3dD46I_3c_PiSGnA3cv7EHlFCuTMXY-gJSCP9klq4W6c1pcBEgUffkDY_kOWmrfc77QKRna8mn6OBVPBU5ajvjaKUQDvrPKVwwUp_bfoY6I5oKxOaSOfLPpeV52bpzWoiwEfgoubHpXGkkbo7i2_kqIkkgE4XagK8IrIYcURHwNvUjqrA52O4QqRDh-bbCTf_VkIs-PL_-TBCE2m3zOLILcmwKifrCIjLUnt1umAFHIWv0cZ6q_wQafuKBty9Jy3nLAx7IKiZ0qnV"/>
<div class="absolute bottom-6 right-6 flex gap-2">
<button class="w-10 h-10 bg-surface/80 backdrop-blur-md flex items-center justify-center rounded-full hover:bg-surface">
<span class="material-symbols-outlined text-sm">fullscreen</span>
</button>
</div>
</div>
<div class="grid grid-cols-2 gap-8">
<div class="aspect-[3/4] bg-surface-container-highest mt-10">
<img class="w-full h-full object-cover" data-alt="detailed close-up of wool fabric texture and artisanal stitching on a luxury garment, warm neutral tones" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDBfUH7-oGgIOv7So8kn1j0kU0hSIdabPTOaPS_E14zhvmqvFO4ZIEE52_yIFZTtHxG_1gkrF9Vmsyrb7NkmMATt_AmfBfApjQhIV9DQ9TrUk7cEjNtBitx1hLAkoiF4NDhu42CChvcSvAKq1IM-NimuzBSI6c0F2awo7Xs_h8PcSfzCrC_Scm0joe0cxQa-jz0cUA1ZwZL19lRzVVWDF-UBKdKSpTMN84KY1NUXmjWVTEY6a9HxQMzf1nJGtP3Jj41lltSiG2Xf32o"/>
</div>
<div class="aspect-[3/4] bg-surface-container-highest">
<img class="w-full h-full object-cover" data-alt="lifestyle shot of a model wearing a minimalist trench coat walking through a brutalist concrete building with dramatic shadows" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBp-IEZ3XHpt01chIria_yJrpp4JQ5UN84cg3JVczVHV9Ag6_LTcFFIUzbqD_ZFaMuxIifReUQLD0xGOM_v3PiSNCTTQ6y8euVHDs8QxicQyFwm9j0WDKJYTuSm5ES3hUUJHrUNn_LHqxGimexhUYsMbe4QE9yElUjVOd1dGExZ2hLypBAURMJTk2RZgaAX2wOYQakAMPp0XmK7_0CofH66_k5NueviePGPaASjoweW8R7WuqtKez62UIYDElwkt9E1rJTbQT7_hEZ8"/>
</div>
</div>
</div>
</div>
<!-- Right: Product Details Column -->
<div class="lg:col-span-5 sticky top-32 h-fit">
<div class="space-y-8">
<div>
<span class="text-[10px] font-label uppercase tracking-[0.2em] text-secondary">FW24 Editorial</span>
<h1 class="text-4xl font-headline font-bold tracking-tighter text-on-surface mt-2 uppercase">Sculpted Wool Overcoat</h1>
<p class="text-xl font-body text-secondary mt-2">$895.00</p>
</div>
<div class="space-y-6 pt-4">
<p class="text-sm leading-relaxed text-on-surface-variant font-body">
                            An exploration of volume and structure. This overcoat is crafted from double-faced Australian merino wool, featuring an architectural collar and a concealed placket for a seamless, minimalist silhouette.
                        </p>
<!-- Color Chips -->
<div class="space-y-3">
<span class="text-[10px] font-label uppercase tracking-widest text-secondary">Selected Color: Bone</span>
<div class="flex gap-3">
<button class="w-8 h-8 rounded-full bg-[#E5E2DF] ring-1 ring-offset-2 ring-on-surface"></button>
<button class="w-8 h-8 rounded-full bg-[#323233] hover:ring-1 hover:ring-offset-2 hover:ring-outline-variant transition-all"></button>
<button class="w-8 h-8 rounded-full bg-[#5E605C] hover:ring-1 hover:ring-offset-2 hover:ring-outline-variant transition-all"></button>
</div>
</div>
<!-- Size Selector -->
<div class="space-y-3">
<div class="flex justify-between items-end">
<span class="text-[10px] font-label uppercase tracking-widest text-secondary">Size Guide</span>
</div>
<div class="grid grid-cols-4 gap-2">
<button class="py-3 text-xs font-label uppercase border border-outline-variant/20 hover:border-on-surface transition-colors">XS</button>
<button class="py-3 text-xs font-label uppercase border border-on-surface bg-on-surface text-on-primary">S</button>
<button class="py-3 text-xs font-label uppercase border border-outline-variant/20 hover:border-on-surface transition-colors">M</button>
<button class="py-3 text-xs font-label uppercase border border-outline-variant/20 hover:border-on-surface transition-colors">L</button>
</div>
</div>
<!-- Add to Cart -->
<button class="w-full bg-primary py-5 text-on-primary font-label uppercase tracking-widest text-xs rounded-md shadow-sm hover:bg-primary-dim transition-all active:scale-[0.98] mt-4">
                            Add to Shopping Bag
                        </button>
<div class="pt-6 border-t border-outline-variant/10 space-y-4">
<details class="group">
<summary class="flex justify-between items-center cursor-pointer list-none py-2 text-[10px] font-label uppercase tracking-widest text-on-surface">
                                    Product Details
                                    <span class="material-symbols-outlined text-lg group-open:rotate-180 transition-transform">expand_more</span>
</summary>
<div class="py-4 text-xs text-on-surface-variant font-body leading-relaxed">
                                    • 100% Virgin Merino Wool<br/>
                                    • Relaxed, oversized fit<br/>
                                    • Dry clean only<br/>
                                    • Sustainably sourced materials
                                </div>
</details>
<details class="group border-t border-outline-variant/10">
<summary class="flex justify-between items-center cursor-pointer list-none py-2 text-[10px] font-label uppercase tracking-widest text-on-surface">
                                    Shipping &amp; Returns
                                    <span class="material-symbols-outlined text-lg group-open:rotate-180 transition-transform">expand_more</span>
</summary>
<div class="py-4 text-xs text-on-surface-variant font-body leading-relaxed">
                                    Complimentary express shipping on orders over $500. 14-day global return policy.
                                </div>
</details>
</div>
</div>
</div>
</div>
</div>
<!-- Related Products: Style With -->
<section class="mt-40">
<div class="flex justify-between items-end mb-12">
<div>
<span class="text-[10px] font-label uppercase tracking-[0.2em] text-secondary">Curated Selection</span>
<h2 class="text-3xl font-headline font-bold tracking-tighter text-on-surface mt-1 uppercase">Style With</h2>
</div>
<a class="text-[10px] font-label uppercase tracking-widest border-b border-on-surface pb-1 mb-2" href="#">View Archive</a>
</div>
<div class="grid grid-cols-2 md:grid-cols-4 gap-8">
<!-- Related 1 -->
<div class="group">
<div class="aspect-[3/4] bg-surface-container-high overflow-hidden">
<img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" data-alt="minimalist white silk trousers hanging against a neutral wall, soft architectural lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCLDd9uQc9r9MWSn7w2r_2ZPfw7p3Mrb_ClesmcjkzkaPihfs2H5M4PlWeFo0OxrJxaPcP454a6q8jMkxP8VPTER1JAQV-p_IEWq0Jy5G8t3uZkEvN8WD8jbWjHgkGAJ462WzRQ12slRACFFCzWdmjXN37l_LiweC0226nZ5n4RdWq2j2rn1lJ8gDerZPl1qt3DD7UrekD5Fn_KAy24tE5CBfCKU2NDDa4FfJoe3nqQwYLk-BZexGZ8lo9ouEKa8Ljfi3T6qJqjLokm"/>
</div>
<div class="mt-4 flex justify-between items-start">
<div>
<h3 class="text-[11px] font-label uppercase tracking-wider text-on-surface">Pleated Silk Trousers</h3>
<p class="text-[11px] font-body text-secondary mt-1">$420.00</p>
</div>
<span class="material-symbols-outlined text-base opacity-0 group-hover:opacity-100 transition-opacity">add</span>
</div>
</div>
<!-- Related 2 -->
<div class="group pt-8 md:pt-16">
<div class="aspect-[3/4] bg-surface-container-high overflow-hidden">
<img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" data-alt="luxury leather Chelsea boots in dark chocolate brown on a minimal pedestal" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC-rUC7_OXzn6HbNlYuyDWhCFCmmVNi_hN241uirEXKMiDBwuu2AL4IFztwl8LcD4o05GCWrA1d91VqxhtYWzB7AkwDIuDuNZNmEfCDDb2zylxJ_tnr7avZqrbLSjielDQ-P4bpr5MAdoUGNWQYW4a8NSENmPImzrqj2uKbP3u4hMvMEnoc__l1s3cFYYn_dL6mB9DYR0scWgCWzvh_jJb0mOCBY8fLcyJEXCRP-7CldXzdn_nb0LuvWiCyydc6gEDa0m1ad4hpGT0k"/>
</div>
<div class="mt-4 flex justify-between items-start">
<div>
<h3 class="text-[11px] font-label uppercase tracking-wider text-on-surface">Ankle Leather Boot</h3>
<p class="text-[11px] font-body text-secondary mt-1">$650.00</p>
</div>
<span class="material-symbols-outlined text-base opacity-0 group-hover:opacity-100 transition-opacity">add</span>
</div>
</div>
<!-- Related 3 -->
<div class="group">
<div class="aspect-[3/4] bg-surface-container-high overflow-hidden">
<img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" data-alt="close up of a cashmere turtleneck sweater in oatmeal color, soft studio lighting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDIYmRg6h_en_3Z3TXZN8X7n_hzM48a7UhbzSu4CaHk7WlaYhnM4GR3xWZ_smmKSMLcK0iJbP26VwTAak3wiJyseBAD6NbWWzYDTU3Bi7Hn5TR92CdExf1k_u6M22MbpDcNyW38eSNVchfNu0mVsy9VvvLqIzOvcEHo52izFnfivRKH-_ZFKj3I2ima_zHv2CJ9g7u6uSGdYtwLxMhnEc_droHMGpKZH0WTmQDeXMAA1uUadQpyJvidQFotUdb1H886tGzAI1KNFwzU"/>
</div>
<div class="mt-4 flex justify-between items-start">
<div>
<h3 class="text-[11px] font-label uppercase tracking-wider text-on-surface">Cashmere Mock Neck</h3>
<p class="text-[11px] font-body text-secondary mt-1">$350.00</p>
</div>
<span class="material-symbols-outlined text-base opacity-0 group-hover:opacity-100 transition-opacity">add</span>
</div>
</div>
<!-- Related 4 -->
<div class="group pt-8 md:pt-16">
<div class="aspect-[3/4] bg-surface-container-high overflow-hidden">
<img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" data-alt="minimalist architectural handbag in black leather on a stone surface" src="https://lh3.googleusercontent.com/aida-public/AB6AXuA3P1WmowLE6d1qvxgx_gut0HefAm5wZEENE8DqDweIorJITEm6yDpLxP6bPj9eolhPCgTpkF_6Jp6KHSAIHC0f3dsxGu7jmSdp7htdwUwUyUxsWxgvbGwPC7DuLu52XO3KvCbnoVoDoTC7kn233ga6PGqoa1pWzlrZFzGoCcQi9vM07L-NWftmnZU90nVVPfeKIhqLI4Mi-sFnHi1Tifwr-L-gbF43Vonmd1lTtrFXgYzCW_qMJoJpLLENI3MwvP6VTnmAydVFaglP"/>
</div>
<div class="mt-4 flex justify-between items-start">
<div>
<h3 class="text-[11px] font-label uppercase tracking-wider text-on-surface">Structured Tote</h3>
<p class="text-[11px] font-body text-secondary mt-1">$1,100.00</p>
</div>
<span class="material-symbols-outlined text-base opacity-0 group-hover:opacity-100 transition-opacity">add</span>
</div>
</div>
</div>
</section>
<!-- Customer Reviews -->
<section class="mt-40 border-t border-outline-variant/10 pt-20">
<div class="grid grid-cols-1 md:grid-cols-12 gap-16">
<div class="md:col-span-4">
<h2 class="text-4xl font-headline font-bold tracking-tighter text-on-surface uppercase mb-6">Voices</h2>
<div class="flex items-center gap-2 mb-2">
<span class="text-4xl font-headline font-bold">4.9</span>
<div class="flex gap-0.5 text-tertiary">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
</div>
<p class="text-xs text-secondary font-label uppercase tracking-widest">Based on 42 Reviews</p>
<button class="mt-10 px-8 py-4 border border-outline-variant/30 text-[10px] font-label uppercase tracking-widest hover:border-on-surface transition-colors">Write a Review</button>
</div>
<div class="md:col-span-8 space-y-12">
<!-- Review 1 -->
<div class="space-y-4">
<div class="flex justify-between items-center">
<span class="text-[10px] font-label uppercase tracking-widest text-on-surface">Elena V. — Verified Buyer</span>
<span class="text-[10px] font-label text-secondary uppercase">22 Oct 2024</span>
</div>
<h4 class="text-sm font-headline font-bold uppercase tracking-tight">Exceptional Craftsmanship</h4>
<p class="text-sm text-on-surface-variant leading-relaxed font-body">The weight of the wool is perfect for deep winter. It hangs beautifully and the architectural collar is even more striking in person. Truly an investment piece.</p>
</div>
<!-- Review 2 -->
<div class="space-y-4 pt-12 border-t border-outline-variant/5">
<div class="flex justify-between items-center">
<span class="text-[10px] font-label uppercase tracking-widest text-on-surface">Marcus L. — Verified Buyer</span>
<span class="text-[10px] font-label text-secondary uppercase">15 Oct 2024</span>
</div>
<h4 class="text-sm font-headline font-bold uppercase tracking-tight">A Modern Masterpiece</h4>
<p class="text-sm text-on-surface-variant leading-relaxed font-body">I was looking for a coat that felt architectural but wearable. This is it. The bone color is sophisticated and works with everything in my wardrobe.</p>
</div>
</div>
</div>
</section>
</main>
    @include('frontend.partials.footer')
</body>
</html>