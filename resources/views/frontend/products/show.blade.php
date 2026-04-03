@extends('frontend.layout')

@section('title', 'ATELIER | ' . $product->name)

@section('content')
<main class="pt-32 pb-20 max-w-7xl mx-auto px-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
        <!-- Left: Multi-image Gallery (Asymmetric Layout) -->
        <div class="lg:col-span-7">
            <div class="grid grid-cols-1 gap-8">
                <div class="relative aspect-[3/4] overflow-hidden bg-surface-container-highest group cursor-zoom-in">
                    @if($product->image)
                        <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                             src="{{ asset('storage/' . $product->image) }}"
                             alt="{{ $product->name }}">
                    @else
                        <div class="w-full h-full bg-surface-container-high flex items-center justify-center">
                            <span class="material-symbols-outlined text-outline">image</span>
                        </div>
                    @endif
                    <div class="absolute bottom-6 right-6 flex gap-2">
                        <button class="w-10 h-10 bg-surface/80 backdrop-blur-md flex items-center justify-center rounded-full hover:bg-surface">
                            <span class="material-symbols-outlined text-sm">fullscreen</span>
                        </button>
                    </div>
                </div>
                <!-- Additional product images could be added here if available -->
                <div class="grid grid-cols-2 gap-8">
                    <div class="aspect-[3/4] bg-surface-container-highest mt-10">
                        @if($product->image)
                            <img class="w-full h-full object-cover" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                        @else
                            <div class="w-full h-full bg-surface-container-high flex items-center justify-center">
                                <span class="material-symbols-outlined text-outline">image</span>
                            </div>
                        @endif
                    </div>
                    <div class="aspect-[3/4] bg-surface-container-highest">
                        @if($product->image)
                            <img class="w-full h-full object-cover" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                        @else
                            <div class="w-full h-full bg-surface-container-high flex items-center justify-center">
                                <span class="material-symbols-outlined text-outline">image</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Product Details Column -->
        <div class="lg:col-span-5 sticky top-32 h-fit">
            <div class="space-y-8">
                <div>
                    <span class="text-[10px] font-label uppercase tracking-[0.2em] text-secondary">FW24 Editorial</span>
                    <h1 class="text-4xl font-headline font-bold tracking-tighter text-on-surface mt-2 uppercase">{{ $product->name }}</h1>
                    @if($product->category)
                        <p class="text-sm text-tertiary mt-2">Category: <a href="{{ route('frontend.products.byCategory', $product->category) }}" class="underline hover:text-on-surface">{{ $product->category->name }}</a></p>
                    @endif
                    <p class="text-xl font-body text-secondary mt-2">${{ number_format($product->price, 2) }}</p>
                </div>

                <div class="space-y-6 pt-4">
                    <p class="text-sm leading-relaxed text-on-surface-variant font-body">
                        {{ $product->description ?? 'An exploration of volume and structure. This piece is crafted with attention to detail and architectural design.' }}
                    </p>

                    <!-- Add to Cart Form -->
                    <form action="{{ route('cart.add', $product) }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Size Selector -->
                        <div class="space-y-3">
                            <div class="flex justify-between items-end">
                                <span class="text-[10px] font-label uppercase tracking-widest text-secondary">Size Guide</span>
                            </div>
                            <div class="grid grid-cols-4 gap-2">
                                @php
                                    $sizes = is_array($product->sizes) ? $product->sizes : (json_decode($product->sizes, true) ?? ['S', 'M', 'L', 'XL']);
                                    if (empty($sizes)) $sizes = ['S', 'M', 'L', 'XL']; // Fallback
                                @endphp
                                @foreach($sizes as $index => $size)
                                    <button type="button" class="size-btn py-3 text-xs font-label uppercase {{ $index === 0 ? 'border border-on-surface bg-on-surface text-on-primary selected' : 'border border-outline-variant/20 hover:border-on-surface transition-colors' }}" data-size="{{ $size }}">{{ $size }}</button>
                                @endforeach
                            </div>
                            <input type="hidden" name="size" id="selected-size" value="{{ $sizes[0] ?? 'S' }}">
                        </div>

                        <!-- Quantity Selector -->
                        <div class="space-y-3">
                            <span class="text-[10px] font-label uppercase tracking-widest text-secondary">Quantity</span>
                            <div class="flex items-center gap-4">
                                <div class="flex items-center border border-outline-variant/20">
                                    <button type="button" class="quantity-btn px-3 py-2 hover:bg-surface-container-high transition-colors" data-action="decrease">
                                        <span class="material-symbols-outlined text-sm">remove</span>
                                    </button>
                                    <input type="number" name="quantity" value="1" min="1" max="10"
                                           class="w-12 text-center border-0 bg-transparent text-sm font-body focus:outline-none">
                                    <button type="button" class="quantity-btn px-3 py-2 hover:bg-surface-container-high transition-colors" data-action="increase">
                                        <span class="material-symbols-outlined text-sm">add</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Add to Cart Button -->
                        <button type="submit" class="w-full bg-primary py-5 text-on-primary font-label uppercase tracking-widest text-xs rounded-md shadow-sm hover:bg-primary-dim transition-all active:scale-[0.98]">
                            Add to Shopping Bag
                        </button>
                    </form>

                    <div class="pt-6 border-t border-outline-variant/10 space-y-4">
                        <details class="group">
                            <summary class="flex justify-between items-center cursor-pointer list-none py-2 text-[10px] font-label uppercase tracking-widest text-on-surface">
                                Product Details
                                <span class="material-symbols-outlined text-lg group-open:rotate-180 transition-transform">expand_more</span>
                            </summary>
                            <div class="py-4 text-xs text-on-surface-variant font-body leading-relaxed">
                                • Premium quality materials<br/>
                                • Carefully crafted design<br/>
                                • Sustainably sourced<br/>
                                • Made to last
                            </div>
                        </details>
                        <details class="group border-t border-outline-variant/10">
                            <summary class="flex justify-between items-center cursor-pointer list-none py-2 text-[10px] font-label uppercase tracking-widest text-on-surface">
                                Shipping & Returns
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
            <a class="text-[10px] font-label uppercase tracking-widest border-b border-on-surface pb-1 mb-2" href="{{ route('frontend.products.index') }}">View All</a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            @php
                $relatedProducts = \App\Models\Product::where('id', '!=', $product->id)->limit(4)->get();
            @endphp
            @foreach($relatedProducts as $related)
                <div class="group">
                    <div class="aspect-[3/4] bg-surface-container-high overflow-hidden">
                        @if($related->image)
                            <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                 src="{{ asset('storage/' . $related->image) }}"
                                 alt="{{ $related->name }}">
                        @else
                            <div class="w-full h-full bg-surface-container-high flex items-center justify-center">
                                <span class="material-symbols-outlined text-outline">image</span>
                            </div>
                        @endif
                    </div>
                    <div class="mt-4 flex justify-between items-start">
                        <div>
                            <h3 class="text-[11px] font-label uppercase tracking-wider text-on-surface">{{ $related->name }}</h3>
                            <p class="text-[11px] font-body text-secondary mt-1">${{ number_format($related->price, 2) }}</p>
                        </div>
                        <a href="{{ route('frontend.products.show', $related) }}"
                           class="material-symbols-outlined text-base opacity-0 group-hover:opacity-100 transition-opacity">add</a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Size selector functionality
    const sizeButtons = document.querySelectorAll('.size-btn');
    const selectedSizeInput = document.getElementById('selected-size');

    sizeButtons.forEach(button => {
        button.addEventListener('click', function() {
            sizeButtons.forEach(btn => {
                btn.classList.remove('border-on-surface', 'bg-on-surface', 'text-on-primary', 'selected');
                btn.classList.add('border-outline-variant/20');
            });
            this.classList.add('border-on-surface', 'bg-on-surface', 'text-on-primary', 'selected');
            this.classList.remove('border-outline-variant/20');
            selectedSizeInput.value = this.dataset.size;
        });
    });

    // Quantity selector functionality
    const quantityInput = document.querySelector('input[name="quantity"]');
    const quantityButtons = document.querySelectorAll('.quantity-btn');

    quantityButtons.forEach(button => {
        button.addEventListener('click', function() {
            const action = this.dataset.action;
            let currentValue = parseInt(quantityInput.value);

            if (action === 'increase' && currentValue < 10) {
                quantityInput.value = currentValue + 1;
            } else if (action === 'decrease' && currentValue > 1) {
                quantityInput.value = currentValue - 1;
            }
        });
    });
});
</script>
@endsection