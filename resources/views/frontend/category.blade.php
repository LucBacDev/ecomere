<!DOCTYPE html>
<html class="light" lang="en">

<head>
    @include('frontend.partials.styles')
    <title>ATELIER | Collections</title>
</head>

<body class="bg-background text-on-background font-body selection:bg-tertiary/20">
    @include('frontend.partials.header')

    <main class="pt-32 pb-20 px-8 max-w-[1600px] mx-auto">
        <!-- Header Section -->
        <header class="mb-16 flex flex-col md:flex-row md:items-end justify-between gap-8">
            <div class="max-w-2xl">
                <p class="text-xs font-label uppercase tracking-[0.2em] text-tertiary mb-4">FW24 Editorial</p>
                <h1 class="text-6xl md:text-8xl font-headline font-extrabold tracking-tighter leading-none text-on-surface">MEN'S <br />COLLECTION</h1>
            </div>
            <div class="flex items-center gap-4 text-xs font-label uppercase tracking-widest text-secondary">
                <span class="text-on-surface font-bold">128 Products</span>
                <span class="w-8 h-[1px] bg-outline-variant/30"></span>
                <div class="relative group">
                    <button class="flex items-center gap-2 hover:text-on-surface transition-colors focus:outline-none">
                        Sort By: New Arrivals
                        <span class="material-symbols-outlined text-sm">expand_more</span>
                    </button>
                </div>
            </div>
        </header>

        <div class="flex flex-col md:flex-row gap-12">
            <!-- Sidebar Filters -->
            <aside class="w-full md:w-64 flex-shrink-0">
                <div class="sticky top-32 space-y-12">
                    <!-- Categories -->
                    <section>
                        <h3 class="text-[10px] font-label uppercase tracking-[0.2em] text-on-surface font-bold mb-6">Categories</h3>
                        <ul class="space-y-4">
                            <li><a class="text-sm text-on-surface hover:text-tertiary transition-colors" href="#">All Clothing</a></li>
                            <li><a class="text-sm text-secondary hover:text-on-surface transition-colors" href="#">Outerwear</a></li>
                            <li><a class="text-sm text-secondary hover:text-on-surface transition-colors" href="#">Knitwear</a></li>
                            <li><a class="text-sm text-secondary hover:text-on-surface transition-colors" href="#">Tailoring</a></li>
                            <li><a class="text-sm text-secondary hover:text-on-surface transition-colors" href="#">Trousers</a></li>
                        </ul>
                    </section>
                    <!-- Sizes -->
                    <section>
                        <h3 class="text-[10px] font-label uppercase tracking-[0.2em] text-on-surface font-bold mb-6">Size</h3>
                        <div class="flex flex-wrap gap-2">
                            <button class="w-10 h-10 flex items-center justify-center text-xs border border-outline-variant/20 hover:border-on-surface transition-colors rounded-sm">XS</button>
                            <button class="w-10 h-10 flex items-center justify-center text-xs bg-primary text-on-primary rounded-sm">S</button>
                            <button class="w-10 h-10 flex items-center justify-center text-xs border border-outline-variant/20 hover:border-on-surface transition-colors rounded-sm">M</button>
                            <button class="w-10 h-10 flex items-center justify-center text-xs border border-outline-variant/20 hover:border-on-surface transition-colors rounded-sm">L</button>
                            <button class="w-10 h-10 flex items-center justify-center text-xs border border-outline-variant/20 hover:border-on-surface transition-colors rounded-sm">XL</button>
                        </div>
                    </section>
                    <!-- Colors -->
                    <section>
                        <h3 class="text-[10px] font-label uppercase tracking-[0.2em] text-on-surface font-bold mb-6">Palette</h3>
                        <div class="flex gap-3">
                            <button class="w-6 h-6 rounded-full bg-[#323233] ring-offset-2 ring-1 ring-on-surface" title="Onyx"></button>
                            <button class="w-6 h-6 rounded-full bg-[#5f5e5e] hover:scale-110 transition-transform" title="Slate"></button>
                            <button class="w-6 h-6 rounded-full bg-[#b2b2b1] hover:scale-110 transition-transform" title="Mist"></button>
                            <button class="w-6 h-6 rounded-full bg-[#6b5e42] hover:scale-110 transition-transform" title="Sand"></button>
                        </div>
                    </section>
                    <!-- Price Range -->
                    <section>
                        <h3 class="text-[10px] font-label uppercase tracking-[0.2em] text-on-surface font-bold mb-6">Price Range</h3>
                        <div class="space-y-4">
                            <div class="h-[2px] bg-surface-container-high relative">
                                <div class="absolute left-1/4 right-1/4 h-full bg-primary"></div>
                                <div class="absolute left-1/4 top-1/2 -translate-y-1/2 w-3 h-3 bg-on-surface rounded-full"></div>
                                <div class="absolute right-1/4 top-1/2 -translate-y-1/2 w-3 h-3 bg-on-surface rounded-full"></div>
                            </div>
                            <div class="flex justify-between text-[10px] font-label tracking-tighter text-secondary">
                                <span>$120.00</span>
                                <span>$850.00</span>
                            </div>
                        </div>
                    </section>
                </div>
            </aside>

            <!-- Product Grid -->
            <div class="flex-grow">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-16">
                    <!-- Product Card 1 -->
                    <div class="group cursor-pointer">
                        <div class="relative aspect-[3/4] overflow-hidden bg-surface-container-highest mb-6">
                            <img class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBOuo4CGO80uO9JhqqLjgWwtPGeCy6jlkOjSW-tlOxYoxkFLILmBRn_YcpfEJySMLCh0aflPBHDO9CaHNYEsYenJSBErR7bsIxxveuqt67DZAy-Wn8y_h-jkqrSUmuv9lzkBuuZ5EK9pZhf_QpgcfMM1jZabzLjyNMG8SgIT7uKopAH3Ez8n8_AeETr93qZ2LJHl9yoY0gPiLHFSRixslheKycgT2p8wgzTYP6alaOErr0UK_3UqFT0n-kCMTZD7ORrAj-kLNEJYNRV" />
                            <img class="absolute inset-0 w-full h-full object-cover opacity-0 group-hover:opacity-100 transition-opacity duration-500" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC26mqRO_THRnlzHVtP4SrI47RmmYU41R1TclVRPXaPlLp9o3CszVx_m7yfoQIj-IAMFNQsNT4-VWb9aTYkYCRfPQP18a-g3Yuu--3bBbD2-zYdgLYZDprBUqYV71T29_xSbsrIFbj8j4lwEnFqSe-LEcuhdxMc3yoLOkHt5wSjqnzIR-zkPcKcWpvWcdxzJkIsiL7cZw8QQPRUCRTtYGHEM1ou0pjQnEC9WDBSXeFO1VpHmPq5YhmLX5Fap4FyW-8M3oNilgmoW96s" />
                            <div class="absolute bottom-4 left-4 right-4 translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
                                <button class="w-full bg-surface-container-lowest/80 backdrop-blur-md text-on-surface py-3 text-[10px] font-label uppercase tracking-widest hover:bg-on-surface hover:text-on-primary transition-colors">Quick Add</button>
                            </div>
                        </div>
                        <div class="space-y-1">
                            <p class="text-[10px] font-label uppercase tracking-widest text-tertiary">Limited Edition</p>
                            <h4 class="font-headline font-bold text-lg text-on-surface">Sculpted Wool Overcoat</h4>
                            <p class="text-sm text-secondary">$640.00</p>
                        </div>
                    </div>
                    <!-- Product Card 2 -->
                    <div class="group cursor-pointer pt-12 md:pt-24"> <!-- Asymmetric Offset -->
                        <div class="relative aspect-[3/4] overflow-hidden bg-surface-container-highest mb-6">
                            <img class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDQ0kctarWAr1a3N6uZgNv6rredZ6GxbfaYl6a9ovkCWEZ3SkoVPGiPELGNe2F3Wnqb1P-MVJ8qb_2rV8ZRlRIeXIZCa_0Az-TlK22BDXzj7668pTPQdnoP2Hi7xExokMGBMrSZi7s1xHVI9TeOR2wEekMqDWYrmWoghkz1ny7w8JEur4Q9S4SsGf1f8o8kmouuRCRfjk5ZyfoErsubT0CVRiSRNKL3wYu0Fe1-DlN9eFQBJCl-lYgyRYrgFCMf1UW8XQ9aPDHZBZsT" />
                            <img class="absolute inset-0 w-full h-full object-cover opacity-0 group-hover:opacity-100 transition-opacity duration-500" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBP1ssZY_ahpgajI-zTAuMSnD2yoPbbm_Ney_X-p5iG_Dmvzh_M-YZERfNRCQK9n_B1Y2o1-gYJeIedo-iM1Zc7JMTdIpN66PE07Fk8e1WaqG_EEC46unuz62c7zSTvBDahGBpoQ7nvTSmG-hInB6SmF_DJb2PeL0jesEvncEFBuLCcpuLFzyxqHMorl1T3730GSxx7zDZ1EniLhLjbL-DmN_WEu2hx-HyTCJeQ3Phd18t8y7ZgMXdSTJts1QFAc0JOb-FNzM5BKF2K" />
                            <div class="absolute bottom-4 left-4 right-4 translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
                                <button class="w-full bg-surface-container-lowest/80 backdrop-blur-md text-on-surface py-3 text-[10px] font-label uppercase tracking-widest hover:bg-on-surface hover:text-on-primary transition-colors">Quick Add</button>
                            </div>
                        </div>
                        <div class="space-y-1">
                            <p class="text-[10px] font-label uppercase tracking-widest text-secondary">New Season</p>
                            <h4 class="font-headline font-bold text-lg text-on-surface">Architectural Knit</h4>
                            <p class="text-sm text-secondary">$320.00</p>
                        </div>
                    </div>
                    <!-- Product Card 3 -->
                    <div class="group cursor-pointer">
                        <div class="relative aspect-[3/4] overflow-hidden bg-surface-container-highest mb-6">
                            <img class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuByD-WutZnyDMR9fVSkyWhKmV3jFOU4lXMGYjJ4nhFQogPASqdP7nR7tCC_utEVEU_xFAwtlIUOCNgfmP3YPxiRP-7_zPwtVymsZEGG-y_Cf52Z0TKX5ppVF8hP_2PVniMcnLb8BhXPuS9mbRoH17JL7caQXxPCjU2ATshliD-tJ_BffI4OAUYBc2TXAQamohZtAdBGj-FegfWIe4H6SiDFRLG5I-fjTD1lvIP8Ss--_LQ4b0-twEY6vw95eAYagFi2ydnNE0vOvwRZ" />
                            <img class="absolute inset-0 w-full h-full object-cover opacity-0 group-hover:opacity-100 transition-opacity duration-500" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAEZ1y7JZxiDrWXh5q_ocdttUnAqZ0TN5FmugIg6UtIUBkP3W9qJe-seranPF1WUEu1Su3uiXpxCqi1pzfLLY_X47SfGliObonk6GCZoqGhOUAyd9nskOYCV-SOAxkQNGTOWS6uBdwRAJdNsoVCWghepTCw11pu0mEm4yeJN5ubJHPJxmeGbGekSht_TDdXoHOgtE0t8UTayX_luXSnNVQ89s-z6OwHokPDoujd3WtqF5IBjZ4EDtwxsBU6fOONJylE8RfQs-d70Zt1" />
                            <div class="absolute bottom-4 left-4 right-4 translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
                                <button class="w-full bg-surface-container-lowest/80 backdrop-blur-md text-on-surface py-3 text-[10px] font-label uppercase tracking-widest hover:bg-on-surface hover:text-on-primary transition-colors">Quick Add</button>
                            </div>
                        </div>
                        <div class="space-y-1">
                            <p class="text-[10px] font-label uppercase tracking-widest text-secondary">Tailoring</p>
                            <h4 class="font-headline font-bold text-lg text-on-surface">Pleated Linen Trouser</h4>
                            <p class="text-sm text-secondary">$280.00</p>
                        </div>
                    </div>
                </div>

                <!-- Pagination/Load More -->
                <div class="mt-32 flex flex-col items-center">
                    <div class="w-full max-w-md h-[1px] bg-outline-variant/20 mb-8">
                        <div class="w-1/3 h-full bg-primary"></div>
                    </div>
                    <p class="text-[10px] font-label uppercase tracking-widest text-secondary mb-8">Showing 3 of 128 items</p>
                    <button class="px-12 py-4 border border-outline-variant/30 text-[10px] font-label uppercase tracking-[0.2em] hover:bg-on-surface hover:text-on-primary transition-colors active:scale-95 duration-300">Load More</button>
                </div>
            </div>
        </div>
    </main>

    @include('frontend.partials.footer')
</body>

</html>>>