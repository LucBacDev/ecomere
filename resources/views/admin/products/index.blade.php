@extends('admin.layout')

@section('content')
<!-- Header Section -->
<section class="flex flex-col md:flex-row md:items-end justify-between gap-6">
<div class="space-y-1">
<span class="font-['Inter'] uppercase tracking-[0.2em] text-[10px] text-tertiary font-semibold">Inventory Control</span>
<h2 class="text-4xl font-extrabold tracking-tight text-on-surface">Product Library</h2>
<p class="text-secondary text-sm max-w-md">Manage your seasonal collections and stock availability through our curated administrative interface.</p>
</div>
<div class="flex items-center gap-4">
<button class="px-6 py-2.5 bg-surface-container-highest text-on-surface font-['Inter'] text-xs uppercase tracking-widest font-semibold flex items-center gap-2 hover:bg-surface-dim transition-colors">
<span class="material-symbols-outlined text-sm" data-icon="file_download">file_download</span>
                        Export CSV
                    </button>
<a href="{{ route('admin.products.create') }}" class="px-10 py-2.5 bg-primary text-on-primary font-['Inter'] text-xs uppercase tracking-widest font-semibold flex items-center gap-2 hover:bg-primary-dim transition-all shadow-sm">
<span class="material-symbols-outlined text-sm" data-icon="add">add</span>
                        Add Product
                    </a>
</div>
</section>
<!-- Filters Section (Tonal Layering instead of borders) -->
<section class="bg-surface-container-low p-6 rounded-xl flex flex-wrap items-center gap-4">
<div class="flex items-center gap-2 mr-4">
<span class="material-symbols-outlined text-secondary" data-icon="filter_list">filter_list</span>
<span class="text-xs font-semibold uppercase tracking-wider text-secondary">Filter By:</span>
</div>
<div class="flex flex-wrap gap-2">
<button class="px-4 py-2 bg-primary text-on-primary rounded-full text-xs font-medium">All Collection</button>
</div>
<div class="ml-auto flex items-center gap-4">
<div class="h-6 w-[1px] bg-outline-variant/30"></div>
<select class="bg-transparent border-none text-xs font-semibold text-secondary focus:ring-0 cursor-pointer uppercase tracking-wider">
<option>Sort: Newest First</option>
<option>Price: Low to High</option>
<option>Stock: Low to High</option>
</select>
</div>
</section>
<!-- Products Table (Editorial Style) -->
<section class="bg-surface-container-lowest rounded-2xl overflow-hidden">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low/50">
<th class="px-8 py-5 text-[10px] font-bold uppercase tracking-[0.15em] text-outline">Product Details</th>
<th class="px-6 py-5 text-[10px] font-bold uppercase tracking-[0.15em] text-outline">Category</th>
<th class="px-6 py-5 text-[10px] font-bold uppercase tracking-[0.15em] text-outline">Status</th>
<th class="px-6 py-5 text-[10px] font-bold uppercase tracking-[0.15em] text-outline">Stock</th>
<th class="px-6 py-5 text-[10px] font-bold uppercase tracking-[0.15em] text-outline text-right">Price</th>
<th class="px-8 py-5 text-[10px] font-bold uppercase tracking-[0.15em] text-outline text-right">Actions</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container-low">
@foreach($products as $product)
<tr class="group hover:bg-surface-container-low/30 transition-colors">
<td class="px-8 py-6">
<div class="flex items-center gap-4">
<div class="w-16 h-20 bg-surface-container-highest overflow-hidden">
@if($product->image)
<img alt="{{ $product->name }}" class="w-full h-full object-cover" src="{{ asset('storage/' . $product->image) }}"/>
@else
<span class="material-symbols-outlined absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-outline">image</span>
@endif
</div>
<div>
<p class="font-['Manrope'] font-bold text-sm text-on-surface">{{ $product->name }}</p>
<p class="text-xs text-secondary mt-0.5">ID: {{ $product->id }}</p>
</div>
</div>
</td>
<td class="px-6 py-6">
<span class="text-xs font-medium text-secondary">{{ $product->category?->name ?? 'None' }}</span>
</td>
<td class="px-6 py-6">
<div class="flex items-center gap-2">
<span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
<span class="text-xs font-semibold text-emerald-700 uppercase tracking-tight">Active</span>
</div>
</td>
<td class="px-6 py-6">
<p class="text-sm font-medium text-on-surface">Unlimited</p>
</td>
<td class="px-6 py-6 text-right">
<p class="font-['Manrope'] font-bold text-sm text-on-surface">${{ number_format($product->price, 2) }}</p>
</td>
<td class="px-8 py-6 text-right">
<div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
<a href="{{ route('admin.products.edit', $product) }}" class="p-2 hover:bg-surface-container-high rounded-full transition-colors"><span class="material-symbols-outlined text-xl" data-icon="edit">edit</span></a>
<form action="{{ route('admin.products.destroy', $product) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="p-2 hover:bg-error/10 hover:text-error rounded-full transition-colors"><span class="material-symbols-outlined text-xl" data-icon="delete">delete</span></button>
</form>
</div>
</td>
</tr>
@endforeach
</tbody>
</table>
</section>
<!-- Pagination (Editorial Minimal) -->
<footer class="flex items-center justify-center pb-12 mt-8">
    {{ $products->links() }}
</footer>
@endsection