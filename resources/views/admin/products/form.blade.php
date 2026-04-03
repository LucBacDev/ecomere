@extends('admin.layout')

@section('content')
<form action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if(isset($product)) @method('PUT') @endif
<!-- Breadcrumbs & Header -->
<div class="mb-12">
<nav class="flex items-center space-x-2 text-[10px] font-label uppercase tracking-widest text-secondary mb-4">
<a class="hover:text-primary" href="{{ route('admin.products.index') }}">Inventory</a>
<span class="material-symbols-outlined !text-[12px]" data-icon="chevron_right">chevron_right</span>
<a class="hover:text-primary" href="{{ route('admin.products.index') }}">Products</a>
<span class="material-symbols-outlined !text-[12px]" data-icon="chevron_right">chevron_right</span>
<span class="text-on-surface">{{ isset($product) ? 'Edit Product' : 'New Product' }}</span>
</nav>
<div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
<div>
<h2 class="text-4xl font-headline font-bold tracking-tight text-on-surface mb-2">{{ isset($product) ? 'Edit Product' : 'Create Product' }}</h2>
<p class="text-secondary max-w-lg leading-relaxed">Refine your collection. Add a new architectural piece to the digital gallery with full detail management.</p>
</div>
<div class="flex items-center space-x-4">
<a href="{{ route('admin.products.index') }}" class="flex items-center justify-center px-10 py-3 text-[11px] uppercase tracking-widest font-label border border-outline-variant/30 text-on-surface hover:bg-surface-container-low transition-colors">Discard</a>
<button type="submit" class="px-10 py-3 text-[11px] uppercase tracking-widest font-label bg-primary text-on-primary shadow-sm hover:bg-primary-dim transition-colors">Publish Product</button>
</div>
</div>
</div>
<!-- Form Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
<!-- Left: Form Fields (2/3) -->
<div class="lg:col-span-2 space-y-12">
<!-- Section: General Information -->
<section class="bg-surface-container-lowest p-10 rounded-lg shadow-[0_4px_24px_rgba(50,50,51,0.02)]">
<h3 class="text-[12px] font-label uppercase tracking-[0.15em] text-tertiary mb-8 border-b border-outline-variant/10 pb-4">General Information</h3>
<div class="space-y-8">
<div class="flex flex-col space-y-2">
<label class="text-[11px] font-label uppercase tracking-wider text-secondary">Product Name</label>
<input name="name" value="{{ old('name', $product->name ?? '') }}" class="w-full bg-surface-container-low border-b-2 border-transparent focus:border-tertiary outline-none py-3 px-1 transition-all font-body text-on-surface placeholder:text-outline-variant/60" placeholder="e.g., Structured Wool Blazer" type="text" required/>
@error('name')<p class="text-error text-xs">{{ $message }}</p>@enderror
</div>
<div class="flex flex-col space-y-2">
<label class="text-[11px] font-label uppercase tracking-wider text-secondary">Description</label>
<textarea name="description" class="w-full bg-surface-container-low border-b-2 border-transparent focus:border-tertiary outline-none py-3 px-1 transition-all font-body text-on-surface resize-none placeholder:text-outline-variant/60" placeholder="Describe the silhouette, fabric composition, and heritage of this piece..." rows="6">{{ old('description', $product->description ?? '') }}</textarea>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
<div class="flex flex-col space-y-2">
<label class="text-[11px] font-label uppercase tracking-wider text-secondary">Category</label>
<select name="category_id" class="w-full bg-surface-container-low border-b-2 border-transparent focus:border-tertiary outline-none py-3 px-1 transition-all font-body text-on-surface appearance-none">
<option value="">None</option>
@foreach(\App\Models\Category::all() as $cat)
    <option value="{{ $cat->id }}" {{ (old('category_id', $product->category_id ?? '') == $cat->id) ? 'selected' : '' }}>{{ $cat->name }}</option>
@endforeach
</select>
</div>
<div class="flex flex-col space-y-2">
<label class="text-[11px] font-label uppercase tracking-wider text-secondary">Available Sizes</label>
<div class="flex flex-wrap gap-4 pt-2">
@php
    $availableSizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
    $selectedSizes = isset($product) && $product->sizes ? (is_array($product->sizes) ? $product->sizes : json_decode($product->sizes, true)) : ['S', 'M', 'L', 'XL'];
@endphp
@foreach($availableSizes as $size)
    <label class="flex items-center space-x-2 cursor-pointer">
        <input type="checkbox" name="sizes[]" value="{{ $size }}" {{ in_array($size, old('sizes', $selectedSizes)) ? 'checked' : '' }} class="rounded border-outline-variant/30 text-primary focus:ring-primary w-4 h-4">
        <span class="text-sm font-body text-on-surface">{{ $size }}</span>
    </label>
@endforeach
</div>
@error('sizes')<p class="text-error text-xs">{{ $message }}</p>@enderror
</div>
</div>
</div>
</section>
<!-- Section: Inventory & Pricing -->
<section class="bg-surface-container-lowest p-10 rounded-lg shadow-[0_4px_24px_rgba(50,50,51,0.02)]">
<h3 class="text-[12px] font-label uppercase tracking-[0.15em] text-tertiary mb-8 border-b border-outline-variant/10 pb-4">Inventory &amp; Pricing</h3>
<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
<div class="flex flex-col space-y-2">
<label class="text-[11px] font-label uppercase tracking-wider text-secondary">Base Price (USD)</label>
<div class="relative">
<span class="absolute left-1 top-3 text-secondary-dim">$</span>
<input name="price" value="{{ old('price', $product->price ?? '') }}" class="w-full bg-surface-container-low border-b-2 border-transparent focus:border-tertiary outline-none py-3 pl-6 pr-1 transition-all font-body text-on-surface" placeholder="0.00" type="number" step="0.01" required/>
</div>
</div>
</div>
</section>
</div>
<!-- Right: Asset Upload (1/3) -->
<div class="space-y-12">
<!-- Image Upload -->
<section class="bg-surface-container-lowest p-10 rounded-lg shadow-[0_4px_24px_rgba(50,50,51,0.02)]">
<h3 class="text-[12px] font-label uppercase tracking-[0.15em] text-tertiary mb-6">Gallery</h3>
<div class="space-y-6">
<!-- Main Image Preview -->
<div class="aspect-[3/4] bg-surface-container-high relative group overflow-hidden border border-outline-variant/10">
<div class="absolute inset-0 flex flex-col items-center justify-center text-outline text-center p-6 space-y-4">
<span class="material-symbols-outlined !text-4xl opacity-30" data-icon="add_photo_alternate">add_photo_alternate</span>
<p class="text-[10px] font-label uppercase tracking-widest leading-relaxed">Drop high-resolution asset here</p>
<input type="file" name="image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
</div>
@if(isset($product) && $product->image)
    <img alt="Product Preview" class="absolute inset-0 w-full h-full object-cover pointer-events-none" src="{{ asset('storage/' . $product->image) }}"/>
@endif
</div>
</div>
</section>
</div>
</div>
</form>
@endsection