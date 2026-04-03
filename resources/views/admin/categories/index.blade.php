@extends('admin.layout')

@section('content')
<!-- Header Section -->
<section class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
<div class="space-y-1">
<span class="font-['Inter'] uppercase tracking-[0.2em] text-[10px] text-tertiary font-semibold">Taxonomy</span>
<h2 class="text-4xl font-extrabold tracking-tight text-on-surface">Categories</h2>
<p class="text-secondary text-sm max-w-md">Manage your product grouping and collection structures.</p>
</div>
<div class="flex items-center gap-4">
<a href="{{ route('admin.categories.create') }}" class="px-10 py-2.5 bg-primary text-on-primary font-['Inter'] text-xs uppercase tracking-widest font-semibold flex items-center gap-2 hover:bg-primary-dim transition-all shadow-sm">
<span class="material-symbols-outlined text-sm" data-icon="add">add</span>
                        New Category
                    </a>
</div>
</section>

<!-- Categories Table -->
<section class="bg-surface-container-lowest rounded-2xl overflow-hidden">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-surface-container-low/50">
<th class="px-8 py-5 text-[10px] font-bold uppercase tracking-[0.15em] text-outline">Category Name</th>
<th class="px-6 py-5 text-[10px] font-bold uppercase tracking-[0.15em] text-outline">Type</th>
<th class="px-6 py-5 text-[10px] font-bold uppercase tracking-[0.15em] text-outline">Slug</th>
<th class="px-6 py-5 text-[10px] font-bold uppercase tracking-[0.15em] text-outline text-center">Products</th>
<th class="px-8 py-5 text-[10px] font-bold uppercase tracking-[0.15em] text-outline text-right">Actions</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container-low">
@forelse($categories as $category)
<tr class="group hover:bg-surface-container-low/30 transition-colors">
<td class="px-8 py-6">
<p class="font-['Manrope'] font-bold text-sm text-on-surface">{{ $category->name }}</p>
</td>
<td class="px-6 py-6">
<span class="inline-block px-2 py-1 text-[10px] font-bold uppercase tracking-widest bg-surface-container text-on-surface rounded">{{ $category->type }}</span>
</td>
<td class="px-6 py-6">
<span class="text-xs font-medium text-secondary">{{ $category->slug }}</span>
</td>
<td class="px-6 py-6 text-center">
<span class="px-3 py-1 bg-surface-container-high rounded-full text-xs font-semibold">{{ $category->products()->count() }}</span>
</td>
<td class="px-8 py-6 text-right">
<div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
<a href="{{ route('admin.categories.edit', $category) }}" class="p-2 hover:bg-surface-container-high rounded-full transition-colors"><span class="material-symbols-outlined text-xl" data-icon="edit">edit</span></a>
<form action="{{ route('admin.categories.destroy', $category) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="p-2 hover:bg-error/10 hover:text-error rounded-full transition-colors"><span class="material-symbols-outlined text-xl" data-icon="delete">delete</span></button>
</form>
</div>
</td>
</tr>
@empty
<tr>
<td colspan="4" class="px-8 py-12 text-center text-secondary">
    No categories found.
</td>
</tr>
@endforelse
</tbody>
</table>
</section>
<footer class="mt-8 flex justify-center">
    {{ $categories->links() }}
</footer>
@endsection