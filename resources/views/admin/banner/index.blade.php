@extends('admin.layout')

@section('content')
<!-- Header Section -->
<section class="flex justify-between items-center mb-10">
<h2 class="text-3xl font-extrabold tracking-tighter text-on-surface">Banner Management</h2>
<a href="{{ route('admin.banners.create') }}" class="bg-primary text-on-primary font-label text-[11px] uppercase tracking-[0.2em] px-8 py-3.5 rounded-md flex items-center transition-all hover:bg-primary-dim active:scale-[0.98] shadow-sm">
<span class="material-symbols-outlined text-sm mr-2" data-icon="add">add</span>
                Add New Banner
            </a>
</section>
<!-- Existing Banners List -->
<section>
<div class="flex items-center justify-between mb-6">
<span class="text-[10px] uppercase tracking-widest text-outline font-bold">Current Assets ({{ $banners->total() }})</span>
</div>
<div class="bg-surface-container-low border border-outline-variant/10 rounded-xl overflow-hidden">
<table class="w-full text-left border-collapse">
<thead>
<tr class="border-b border-outline-variant/10 bg-surface-container-low/50">
<th class="px-10 py-6 text-[10px] uppercase tracking-[0.2em] text-outline-variant font-bold">Preview Image</th>
<th class="px-10 py-6 text-[10px] uppercase tracking-[0.2em] text-outline-variant font-bold">Banner Name</th>
<th class="px-10 py-6 text-[10px] uppercase tracking-[0.2em] text-outline-variant font-bold text-right">Actions</th>
</tr>
</thead>
<tbody class="divide-y divide-outline-variant/5">
@foreach($banners as $banner)
<tr class="group hover:bg-surface-container transition-colors">
<td class="px-10 py-6">
<div class="w-32 h-20 bg-surface-container-highest rounded overflow-hidden">
<img alt="{{ $banner->name }}" class="w-full h-full object-cover" src="{{ asset('storage/' . $banner->image) }}"/>
</div>
</td>
<td class="px-10 py-6">
<p class="font-bold text-on-surface text-base tracking-tight">{{ $banner->name }}</p>
@if($banner->status === 'active')
<span class="inline-flex items-center px-2 py-0.5 mt-1 rounded-full text-[9px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800">Active</span>
@else
<span class="inline-flex items-center px-2 py-0.5 mt-1 rounded-full text-[9px] font-bold uppercase tracking-wider bg-surface-container-highest text-secondary">Inactive</span>
@endif
</td>
<td class="px-10 py-6 text-right">
<div class="flex justify-end space-x-2">
<a href="{{ route('admin.banners.edit', $banner) }}" class="p-2.5 text-outline-variant hover:text-primary transition-colors border border-transparent hover:border-outline-variant/20 rounded inline-block">
<span class="material-symbols-outlined text-[20px]">edit</span>
</a>
<form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="p-2.5 text-outline-variant hover:text-error transition-colors border border-transparent hover:border-outline-variant/20 rounded">
        <span class="material-symbols-outlined text-[20px]">delete</span>
    </button>
</form>
</div>
</td>
</tr>
@endforeach
</tbody>
</table>
<!-- Pagination -->
<div class="px-10 py-8 flex justify-center bg-surface-container-low/30 border-t border-outline-variant/10">
{{ $banners->links() }}
</div>
</div>
</section>
@endsection