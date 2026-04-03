@extends('admin.layout')

@section('content')
<form action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST">
    @csrf
    @if(isset($category)) @method('PUT') @endif
<!-- Header Section -->
<div class="mb-16 flex flex-col md:flex-row justify-between items-end gap-6">
<div>
<span class="font-label text-[10px] uppercase tracking-[0.2em] text-tertiary mb-3 block">Inventory Management</span>
<h3 class="text-4xl font-light tracking-tight text-on-surface leading-none">{{ isset($category) ? 'Edit Category' : 'Create Category' }}</h3>
</div>
<div class="flex gap-4">
<a href="{{ route('admin.categories.index') }}" class="px-10 py-3 bg-transparent flex items-center justify-center text-on-surface-variant font-label text-[10px] uppercase tracking-widest border border-outline-variant/20 hover:bg-surface-container-low transition-all">
                        Cancel
                    </a>
<button type="submit" class="px-10 py-3 bg-primary text-on-primary font-label text-[10px] uppercase tracking-widest hover:bg-primary-dim transition-all shadow-sm">
                        Save Category
                    </button>
</div>
</div>
<!-- Bento Layout Content -->
<div class="grid grid-cols-12 gap-8">
<!-- Primary Form Section -->
<div class="col-span-12 lg:col-span-7 space-y-12">
    <div class="bg-surface-container-lowest p-10 space-y-8">
        <div>
        <label class="block font-label text-[10px] uppercase tracking-[0.1em] text-secondary mb-4">Category Name</label>
        <input name="name" class="w-full bg-surface-container-high border-b border-outline-variant/20 py-4 px-0 text-xl font-light text-on-surface placeholder:text-outline focus:border-tertiary focus:ring-0 outline-none transition-colors" placeholder="e.g. Autumn Essentials" type="text" value="{{ old('name', $category->name ?? '') }}"/>
        @error('name') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mt-8">
        <label class="block font-label text-[10px] uppercase tracking-[0.1em] text-secondary mb-4">Department Type</label>
        <select name="type" class="w-full bg-surface-container-high border-b border-outline-variant/20 py-4 px-0 text-xl font-light text-on-surface focus:border-tertiary focus:ring-0 outline-none transition-colors">
            <option value="men" {{ old('type', $category->type ?? 'men') == 'men' ? 'selected' : '' }}>Men</option>
            <option value="women" {{ old('type', $category->type ?? '') == 'women' ? 'selected' : '' }}>Women</option>
        </select>
        @error('type') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
        </div>
    </div>
</div>
</div>
</form>
@endsection