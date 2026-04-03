@extends('frontend.layout')

@section('title', 'ATELIER | Architectural Calm')

@section('content')
<main class="pt-20">
    <!-- Hero Section -->
    <section class="relative h-[921px] flex items-center overflow-hidden bg-surface">
        <div class="absolute inset-0 z-0">
            <img alt="High-end fashion editorial" class="w-full h-full object-cover object-center brightness-95"
                 src="https://lh3.googleusercontent.com/aida-public/AB6AXuCsgOo_36AGO6FL5HoERxpmXnbpD0_laEyB0pMVQzwz4_NXc--97PlLX8N96i603q8N-2qGFhIek8DAuhzN_uSOM7-lCKlfH4lS6qloh1674vp2jDIKHNYhgjA3LsZSmkB5SQqFE-0J55h_H4w8ApUMeav0gLsaZn5vxKKMeGnFHptB7vnwi6F_F5PxJm-bPxZWBmDani3w_lzNYm-Nd1SnQy7wsjAp277j-MP__6xcH-n7-WsMRJw9oA4yIeySOv-3cYOAq-R6uZXx"/>
        </div>
        <div class="relative z-10 max-w-7xl mx-auto px-8 w-full">
            <div class="max-w-2xl">
                <span class="font-label text-xs uppercase tracking-[0.2em] text-on-surface/60 mb-4 block">New Season Arrival</span>
                <h1 class="font-headline text-7xl md:text-9xl font-extrabold tracking-tighter text-on-surface leading-[0.9] mb-8">
                    SILENT<br/>LINES.
                </h1>
                <div class="flex gap-4">
                    <a href="{{ route('frontend.products.index') }}" class="bg-primary text-on-primary px-10 py-4 rounded-md font-label uppercase text-xs tracking-widest hover:bg-primary-dim transition-colors">
                        Explore Collection
                    </a>
                    <button class="bg-transparent border border-outline-variant/20 text-on-surface px-10 py-4 rounded-md font-label uppercase text-xs tracking-widest hover:bg-surface-container-low transition-colors">
                        Journal
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- New Arrivals: Staggered Bento-style Grid -->
    <section class="py-32 bg-surface">
        <div class="max-w-7xl mx-auto px-8">
            <div class="flex justify-between items-end mb-16">
                <div>
                    <h2 class="font-headline text-4xl font-bold tracking-tight text-on-surface">New Arrivals</h2>
                    <p class="text-secondary mt-2">Curated essentials for the modern silhouette.</p>
                </div>
                <a class="font-label text-xs uppercase tracking-widest border-b border-on-surface pb-1" href="{{ route('frontend.products.index') }}">View All</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                <!-- Large Feature Card -->
                <div class="md:col-span-7 group">
                    <div class="aspect-[4/5] bg-surface-container-highest overflow-hidden mb-4">
                        <img alt="Textured knitwear" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                             src="https://lh3.googleusercontent.com/aida-public/AB6AXuAmVm1OpXJioncHboAmSdVIgZ7NHqVK7QatODQX58osv1kVhoxmwxCccug_mNIxvGMCQ1ZTtcvL-kZWyH-dYr6zkOB483oRpMJVCy2T8LMxv8hIK4qMsm5l8KlRA-Z0tWUGR2pTTawaRRV_50MPdjQzKGmpEWIUEdnNCOjVEbkFGomqy63J0cXIJ4dF3TgnV0vkYXTjHwvL2uSd5xPOjPswI2eZan_Uuuq5Ys5YbntdYrt1k4NgGsjaXyP_wj4mAvhZXU-d2Cwenq-c"/>
                    </div>
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-headline text-lg font-bold text-on-surface uppercase tracking-tight">Structured Wool Blazer</h3>
                            <p class="font-label text-sm text-secondary">FW24 Architecture Series</p>
                        </div>
                        <span class="text-on-surface font-medium">$420</span>
                    </div>
                </div>

                <!-- Side Cards Column -->
                <div class="md:col-span-5 flex flex-col gap-12 mt-12 md:mt-24">
                    <div class="group">
                        <div class="aspect-square bg-surface-container-highest overflow-hidden mb-4">
                            <img alt="Leather accessory" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                                 src="https://lh3.googleusercontent.com/aida-public/AB6AXuBUQLuFxW-Zb9amHBQfuvB49tqxOfcOD5L5BkHJUcog6yZf78sPce7hVUoVluuEOxiV5ktzg5OfLBoV5I1a-qZYEvM1z7Ef7kiWv-g_blFuh9CH4fGV4gozRDYLRcZL3zmRKCsCzDPPIVJI8LfT9vo1TSyLc5_EMLjnhfS31sg7ayBQUiRYgSX7kotSABaLS_yY9s2QANiWMWUkK6Oqc-jdGp68Yc3Lbga2UaDUU5RBtZ3Yt7vUcHXWoefPCKhswRm6C_NLL3XM9xU1"/>
                        </div>
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="font-headline text-lg font-bold text-on-surface uppercase tracking-tight">Studio Tote Large</h3>
                                <p class="font-label text-sm text-secondary">Vegetable Tanned Leather</p>
                            </div>
                            <span class="text-on-surface font-medium">$280</span>
                        </div>
                    </div>
                    <div class="group">
                        <div class="aspect-[3/4] bg-surface-container-highest overflow-hidden mb-4">
                            <img alt="Summer silk dress" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                                 src="https://lh3.googleusercontent.com/aida-public/AB6AXuCovOv0M_ARvLqPZxKmhWB6fgsogvXft3_MJ1nRkxYcWeFvdmHG2IzR2AatYIzg570WhWN7PGNbGiBaqOmxAyS4n8BmpuHuiQczj2Ov9njIGgW3IfG3UOf7bfWSjyTigi6me3uQRl4MVim2956bJ4OPyEMlkEeqjWXBVsfLxIGGLetmpVElxDFHkWBA3Rsegf0dT61MDUZWtSm-g5uKvGKtZKRkc0rAVhW9SlNh1ZX1rW-8O77tPrv8-g62GEPvo_VJZBj4BU7HMdp-"/>
                        </div>
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="font-headline text-lg font-bold text-on-surface uppercase tracking-tight">Raw Silk Slip</h3>
                                <p class="font-label text-sm text-secondary">Summer Archives</p>
                            </div>
                            <span class="text-on-surface font-medium">$310</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Shop by Collection Banners -->
    <section class="bg-surface-container-low py-32">
        <div class="max-w-7xl mx-auto px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Women -->
                <div class="relative h-[600px] group overflow-hidden">
                    <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000"
                         src="https://lh3.googleusercontent.com/aida-public/AB6AXuCpRGB_pw9f4N_-_gado9zQvyX7slZ4VnNS7VUudGCtUztw8K0pXrfITG6EG7qa1cGyst5CJEVk2SK6dAeY6Cx1SbGUKN4mgv6rYCTdZULMa2ujHj6QTn_R-p7huvD0_yQAdLpMqKyGTaOrsf83pDQv3OY4ua4gr6FO8ov00yVQAK4KViKlPAXwYN1H5K8YCcWDcsH6xFLiODHMPdu1sdF8RPRVpNs9TOrsFYw2V1qPEk2kYjdXOVh-REsGRLBsq4i7Z_RqZxiu_9MI"/>
                    <div class="absolute inset-0 bg-on-surface/10 group-hover:bg-on-surface/20 transition-colors"></div>
                    <div class="absolute bottom-10 left-10 text-on-primary">
                        <h3 class="font-headline text-4xl font-bold uppercase tracking-tighter">Women</h3>
                        <p class="font-label text-xs tracking-widest mt-2 uppercase opacity-80">Refined Essentials</p>
                    </div>
                </div>

                <!-- Men -->
                <div class="relative h-[600px] group overflow-hidden md:translate-y-12">
                    <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000"
                         src="https://lh3.googleusercontent.com/aida-public/AB6AXuBUvb-bUTMmW3mrUhxrJVUxrSvBmjYXxhRaMK5kpqkqr0i4GrTs16dezfH24nV_mXiYCSsMgQEU7JFBI7TxsXQQi0kZV-R40DwYs6-zv9JpGjTrssNaVezz9_rl0tMS2slUrv6EF3vdc4CcKZiaSM8xI2vG4jgGIwbVW80ffldSzFyz2mtkLRzejE0w-GrAsOKyHv5SJkqc87Np1_VPk4959DnBIwTO_zHlP4xuyasXx2g5vS45j3D77lEWw23qvRXdeteYNuoeB4ev"/>
                    <div class="absolute inset-0 bg-on-surface/10 group-hover:bg-on-surface/20 transition-colors"></div>
                    <div class="absolute bottom-10 left-10 text-on-primary">
                        <h3 class="font-headline text-4xl font-bold uppercase tracking-tighter">Men</h3>
                        <p class="font-label text-xs tracking-widest mt-2 uppercase opacity-80">Tailored Modernity</p>
                    </div>
                </div>

                <!-- Accessories -->
                <div class="relative h-[600px] group overflow-hidden">
                    <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000"
                         src="https://lh3.googleusercontent.com/aida-public/AB6AXuDHU5iZ3zC4ADRcXQROGwWM7nDcBHX-Lt5C8XVOGFuYd4kKguUXUh-sXnvAJAtTWWDRBeVSqEB9RJsekQ4_6UT0EWGUZ8goQXfAJK0QVUnfdwOQa4NXZbx5smBB_WT5ndhtO4l-A6TNpkj7vN5I-NFexdKaAWrTmjJ5E7V4JW3K-wiTU-W0HxB3ICwseKuO2BrhdVQYfKugW2LsBw7hrRSvS9ViQQRc0yJBW7EGHqwuW3fAn3g3HIGaJJ7oitBsVhbjDew8SylP-bOs"/>
                    <div class="absolute inset-0 bg-on-surface/10 group-hover:bg-on-surface/20 transition-colors"></div>
                    <div class="absolute bottom-10 left-10 text-on-primary">
                        <h3 class="font-headline text-4xl font-bold uppercase tracking-tighter">Accessories</h3>
                        <p class="font-label text-xs tracking-widest mt-2 uppercase opacity-80">Final Details</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Brand Storytelling Section -->
    <section class="py-40 bg-surface">
        <div class="max-w-4xl mx-auto px-8 text-center">
            <span class="text-tertiary font-label text-xs uppercase tracking-[0.3em] mb-8 block">Our Philosophy</span>
            <h2 class="font-headline text-5xl md:text-7xl font-light tracking-tight text-on-surface leading-tight mb-12">
                Architectural calm for the modern wardrobe.
            </h2>
            <p class="font-body text-lg text-secondary leading-relaxed max-w-2xl mx-auto mb-16">
                ATELIER was founded on the principle that clothing should be a sanctuary. We blend traditional tailoring with avant-garde proportions to create pieces that feel as good as they look. Each garment is an exploration of form, fabric, and the space in between.
            </p>
            <div class="h-[1px] w-24 bg-outline-variant/30 mx-auto"></div>
        </div>
    </section>

    <!-- Editorial Carousel Preview -->
    <section class="grid grid-cols-1 md:grid-cols-2">
        <div class="aspect-square relative overflow-hidden">
            <img class="w-full h-full object-cover"
                 src="https://lh3.googleusercontent.com/aida-public/AB6AXuCp4qpnSCu2Fe2dWzP3S_Q3hyD7DNGb85ltN-kDeFjq2RisrKuAuiv_Jgeop0T19ok8DZhrIiFjB1_dfqu4abL-DlEPsmr3TrMP707UAttlv9IAeeosfN6ZB2xnv_7HvcXs0F_ewKZ3LTcoUCmKy8mItOLPwh2FZAKW1DM72IevVFSg_zYgMOUjcxIIjCW7xrAtZsRaSzRv5nKHydnOUGs1wfxnRcZl4yhJMnb3mqdayzCzzCiP6v3HQk6xjPNamnG3EZQj4pYI_Q_W"/>
        </div>
        <div class="bg-surface-container-highest flex flex-col justify-center p-20">
            <span class="text-secondary font-label text-xs uppercase tracking-widest mb-4">The Journal</span>
            <h3 class="font-headline text-4xl font-bold text-on-surface mb-6">Matter & Form: The Winter Edit</h3>
            <p class="text-on-surface-variant mb-10 leading-loose">Go behind the seams of our latest collection. We talk to our head designer about the inspiration drawn from Brutalist architecture and the quest for the perfect drape.</p>
            <a class="inline-flex items-center gap-4 text-on-surface font-label uppercase text-xs tracking-widest group" href="#">
                Read the Story
                <span class="material-symbols-outlined group-hover:translate-x-2 transition-transform">arrow_forward</span>
            </a>
        </div>
    </section>
</main>
@endsection