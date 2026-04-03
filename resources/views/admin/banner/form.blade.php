@extends('admin.layout')

@section('content')
<!-- Editorial Header -->
<div class="max-w-5xl mx-auto mb-16">
<span class="font-manrope uppercase tracking-[0.2em] text-[10px] text-tertiary font-bold mb-4 block">Action / Asset</span>
<h1 class="text-5xl font-headline font-extrabold tracking-tighter text-on-surface mb-2">{{ isset($banner) ? 'Edit Banner' : 'Create Banner' }}</h1>
<p class="text-secondary max-w-xl text-lg font-light leading-relaxed">Define a visual anchor for the storefront. Use high-resolution editorial imagery that aligns with the current season's palette.</p>
</div>

<form action="{{ isset($banner) ? route('admin.banners.update', $banner) : route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
@csrf
@if(isset($banner)) @method('PUT') @endif
<!-- Layout: Simplified Form -->
<div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
<!-- Left Side: Banner Name -->
<div class="lg:col-span-5 flex flex-col gap-12">
<section class="space-y-6">
<label class="block">
<span class="font-manrope uppercase tracking-[0.1em] text-[11px] text-secondary font-semibold mb-3 block">Banner Name</span>
<input name="name" value="{{ old('name', $banner->name ?? '') }}" class="w-full bg-surface-container-low border-b border-outline-variant/30 focus:border-tertiary transition-colors focus:ring-0 py-4 px-0 text-xl font-headline font-medium placeholder:text-outline-variant/50" placeholder="e.g. FW24 Collection Launch" type="text" required/>
</label>

<label class="block">
<span class="font-manrope uppercase tracking-[0.1em] text-[11px] text-secondary font-semibold mb-3 block">Status</span>
<select name="status" class="w-full bg-surface-container-low border-b border-outline-variant/30 focus:border-tertiary transition-colors focus:ring-0 py-4 px-0 text-xl font-headline font-medium">
    <option value="active" {{ old('status', $banner->status ?? '') == 'active' ? 'selected' : '' }}>Active</option>
    <option value="inactive" {{ old('status', $banner->status ?? 'inactive') == 'inactive' ? 'selected' : '' }}>Inactive</option>
</select>
</label>
</section>

<!-- Action Buttons -->
<div class="pt-8 flex items-center gap-6">
<button type="submit" class="bg-primary hover:bg-primary-dim text-on-primary font-manrope font-bold py-4 px-10 rounded-md transition-all active:scale-95 shadow-sm">
                        Save Banner
                    </button>
<a href="{{ route('admin.banners.index') }}" class="text-secondary hover:text-on-surface font-manrope font-semibold text-sm uppercase tracking-widest border-b border-transparent hover:border-on-surface transition-all">
                        Cancel
                    </a>
</div>
</div>
<!-- Right Side: Banner Image -->
<div class="lg:col-span-7">
<div class="group relative aspect-[16/9] w-full bg-surface-container-highest rounded-xl overflow-hidden cursor-pointer border border-transparent hover:border-tertiary/20 transition-all duration-500" onclick="document.getElementById('image-upload').click()">
<!-- Default State -->
<div class="absolute inset-0 flex flex-col items-center justify-center p-12 text-center {{ isset($banner) && $banner->image ? 'opacity-0 hover:opacity-100 bg-surface/80' : '' }} transition-opacity z-10">
<div class="w-16 h-16 rounded-full bg-surface-container-low flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-secondary text-3xl" data-icon="add_a_photo">add_a_photo</span>
</div>
<h3 class="font-headline font-bold text-xl mb-2 text-on-surface">Banner Image</h3>
<p class="text-secondary text-sm max-w-xs leading-relaxed">Recommended size: 2400x1350px. JPG, PNG or WebP up to 10MB.</p>
</div>
@if(isset($banner) && $banner->image)
    <img src="{{ asset('storage/' . $banner->image) }}" class="absolute inset-0 w-full h-full object-cover" id="image-preview" />
@else
    <img src="" class="absolute inset-0 w-full h-full object-cover hidden" id="image-preview" />
@endif
<input type="file" name="image" id="image-upload" class="hidden" accept="image/*" onchange="document.getElementById('image-preview').src = window.URL.createObjectURL(this.files[0]); document.getElementById('image-preview').classList.remove('hidden');" {{ !isset($banner) ? 'required' : '' }} />
</div>
</div>
</div>
</form>
@endsection