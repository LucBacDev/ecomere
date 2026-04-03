@extends('frontend.layout')

@section('title', 'ATELIER | Collections')

@section('content')
<header class="mb-16 flex flex-col md:flex-row md:items-end justify-between gap-8">
    <div class="max-w-2xl">
        <p class="text-xs font-label uppercase tracking-[0.2em] text-tertiary mb-4">FW24 Editorial</p>
        <h1 class="text-6xl md:text-8xl font-headline font-extrabold tracking-tighter leading-none text-on-surface">
            {{ $category ? $category->name : "MEN'S COLLECTION" }}
        </h1>
    </div>
    <div class="flex items-center gap-4 text-xs font-label uppercase tracking-widest text-secondary">
        <span class="text-on-surface font-bold">{{ $products->total() }} Products</span>
        <span class="w-8 h-[1px] bg-outline-variant/30"></span>
        <div class="relative group">
            <button class="flex items-center gap-2 hover:text-on-surface transition-colors cursor-pointer focus:outline-none">
                Sort By: 
                @if(request('sort') == 'price_asc') Price: Low to High
                @elseif(request('sort') == 'price_desc') Price: High to Low
                @else New Arrivals @endif
                <span class="material-symbols-outlined text-sm">expand_more</span>
            </button>
            <div class="absolute right-0 top-[100%] pt-2 w-48 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                <div class="bg-surface-container-lowest border border-outline-variant/20 shadow-lg">
                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'new']) }}" class="block px-4 py-3 text-xs hover:bg-surface-container-low transition-colors {{ !request('sort') || request('sort') == 'new' ? 'font-bold' : '' }}">New Arrivals</a>
                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'price_asc']) }}" class="block px-4 py-3 text-xs hover:bg-surface-container-low transition-colors {{ request('sort') == 'price_asc' ? 'font-bold' : '' }}">Price: Low to High</a>
                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'price_desc']) }}" class="block px-4 py-3 text-xs hover:bg-surface-container-low transition-colors {{ request('sort') == 'price_desc' ? 'font-bold' : '' }}">Price: High to Low</a>
                </div>
            </div>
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
                <ul class="space-y-4 mb-8">
                    <li>
                        <a class="text-sm {{ is_null($category) ? 'text-on-surface' : 'text-secondary' }} hover:text-tertiary transition-colors" href="{{ route('frontend.products.index') }}">All Products</a>
                    </li>
                </ul>

                <h4 class="text-[10px] font-label uppercase tracking-[0.2em] text-on-surface/70 font-bold mb-4">Men</h4>
                <ul class="space-y-4 mb-6 relative left-2 border-l border-outline-variant/20 pl-4">
                    @foreach($categories->where('type', 'men') as $cat)
                        <li>
                            <a class="text-sm {{ ($category && $category->id === $cat->id) ? 'text-on-surface font-bold' : 'text-secondary' }} hover:text-tertiary transition-colors" href="{{ route('frontend.products.byCategory', $cat) }}">{{ $cat->name }}</a>
                        </li>
                    @endforeach
                </ul>

                <h4 class="text-[10px] font-label uppercase tracking-[0.2em] text-on-surface/70 font-bold mb-4">Women</h4>
                <ul class="space-y-4 mb-6 relative left-2 border-l border-outline-variant/20 pl-4">
                    @foreach($categories->where('type', 'women') as $cat)
                        <li>
                            <a class="text-sm {{ ($category && $category->id === $cat->id) ? 'text-on-surface font-bold' : 'text-secondary' }} hover:text-tertiary transition-colors" href="{{ route('frontend.products.byCategory', $cat) }}">{{ $cat->name }}</a>
                        </li>
                    @endforeach
                </ul>
            </section>



            <!-- Price Range -->
            <section>
                <h3 class="text-[10px] font-label uppercase tracking-[0.2em] text-on-surface font-bold mb-6">Price Range</h3>
                <form action="{{ $category ? route('frontend.products.byCategory', $category) : route('frontend.products.index') }}" method="GET" class="space-y-4">
                    <div class="flex gap-2 text-[10px] font-label tracking-tighter text-secondary">
                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="w-full bg-transparent border-b border-outline-variant/30 py-1 focus:outline-none focus:border-primary">
                        <span>-</span>
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="w-full bg-transparent border-b border-outline-variant/30 py-1 focus:outline-none focus:border-primary">
                    </div>
                    <button type="submit" class="w-full mt-2 bg-surface-container-high hover:bg-surface-container-highest transition-colors py-2 text-[10px] font-label uppercase tracking-widest rounded-sm text-on-surface">Apply Filter</button>
                </form>
            </section>
        </div>
    </aside>

    <!-- Product Grid -->
    <div class="flex-grow">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-16">
            @foreach($products as $product)
                <div class="group cursor-pointer block relative">
                    <a href="{{ route('frontend.products.show', $product) }}" class="absolute inset-0 z-10"></a>
                    <div class="relative aspect-[3/4] overflow-hidden bg-surface-container-highest mb-6">
                        @if($product->image)
                            <img class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                                 src="{{ asset('storage/' . $product->image) }}"
                                 alt="{{ $product->name }}">
                        @else
                            <div class="absolute inset-0 w-full h-full bg-surface-container-high flex items-center justify-center">
                                <span class="material-symbols-outlined text-outline">image</span>
                            </div>
                        @endif
                        <div class="absolute bottom-4 left-4 right-4 translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300 z-20">
                            <a href="{{ route('frontend.products.show', $product) }}" class="block w-full bg-surface-container-lowest/80 backdrop-blur-md text-on-surface py-3 text-[10px] font-label uppercase tracking-widest hover:bg-on-surface hover:text-on-primary transition-colors cursor-pointer text-center relative z-30">
                                Select Size
                            </a>
                        </div>
                    </div>
                    <div class="space-y-1 relative z-0">
                        <p class="text-[10px] font-label uppercase tracking-widest text-tertiary">New Season</p>
                        <h4 class="font-headline font-bold text-lg text-on-surface hover:text-primary transition-colors">{{ $product->name }}</h4>
                        <p class="text-sm text-secondary">${{ number_format($product->price, 2) }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($products->hasPages())
            <div class="mt-32 flex flex-col items-center">
                <div class="w-full max-w-md h-[1px] bg-outline-variant/20 mb-8">
                    <div class="w-1/3 h-full bg-primary"></div>
                </div>
                <p class="text-[10px] font-label uppercase tracking-widest text-secondary mb-8">
                    Showing {{ $products->firstItem() }}-{{ $products->lastItem() }} of {{ $products->total() }} items
                </p>
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>
@endsection