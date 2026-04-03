@extends('admin.layout')
@section('content')
<!-- Header -->
<div class="flex justify-between items-end mb-12">
<div>
<h2 class="text-4xl font-headline font-light tracking-tight text-on-surface">Dashboard</h2>
<p class="text-secondary font-body mt-2 text-sm">Welcome back. Here is what is happening today.</p>
</div>
<div class="flex space-x-3">
<button class="px-6 py-2 bg-surface-container-low text-on-surface font-headline uppercase tracking-widest text-[10px] rounded-md transition-all hover:bg-surface-container-high">Export CSV</button>
<button class="px-6 py-2 bg-primary text-on-primary font-headline uppercase tracking-widest text-[10px] rounded-md transition-all hover:opacity-90">Store Settings</button>
</div>
</div>
<!-- Key Metrics Cards (Bento Style) -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
<div class="bg-surface-container-lowest p-8 rounded-xl flex flex-col justify-between group transition-all">
<div class="flex justify-between items-start">
<span class="text-secondary font-headline uppercase tracking-[0.15em] text-[10px]">Total Products</span>
<span class="material-symbols-outlined text-tertiary text-lg">inventory_2</span>
</div>
<div class="mt-6">
<div class="text-3xl font-headline font-light">{{ \App\Models\Product::count() }}</div>
</div>
</div>
<div class="bg-surface-container-low p-8 rounded-xl flex flex-col justify-between group transition-all">
<div class="flex justify-between items-start">
<span class="text-secondary font-headline uppercase tracking-[0.15em] text-[10px]">Total Categories</span>
<span class="material-symbols-outlined text-secondary text-lg">category</span>
</div>
<div class="mt-6">
<div class="text-3xl font-headline font-light">{{ \App\Models\Category::count() }}</div>
</div>
</div>
<div class="bg-surface-container-highest p-8 rounded-xl flex flex-col justify-between group transition-all">
<div class="flex justify-between items-start">
<span class="text-on-surface-variant font-headline uppercase tracking-[0.15em] text-[10px]">Active Admins</span>
<span class="material-symbols-outlined text-secondary text-lg">person</span>
</div>
<div class="mt-6">
<div class="text-3xl font-headline font-light">{{ \App\Models\User::where('is_admin', true)->count() }}</div>
</div>
</div>
</div>
<!-- Sales Performance Chart (Visual Simulation) -->
<div class="bg-surface-container-low p-8 rounded-xl mb-12">
<div class="flex justify-between items-center mb-10">
<h3 class="font-headline uppercase tracking-[0.15em] text-[11px] text-on-surface font-bold">Activity Dashboard</h3>
</div>
<div class="relative h-[300px] w-full flex items-end justify-between px-2 overflow-hidden">
<div class="absolute inset-0 flex flex-col justify-between py-2 pointer-events-none opacity-20">
<div class="border-t border-secondary"></div>
<div class="border-t border-secondary"></div>
<div class="border-t border-secondary"></div>
<div class="border-t border-secondary"></div>
</div>
<svg class="absolute inset-0 w-full h-full px-2" preserveaspectratio="none" viewbox="0 0 1000 300">
<path d="M0,250 Q100,220 200,240 T400,180 T600,120 T800,150 T1000,80" fill="none" stroke="#5f5e5e" stroke-width="2.5"></path>
<path d="M0,250 Q100,220 200,240 T400,180 T600,120 T800,150 T1000,80 V300 H0 Z" fill="url(#gradient-chart)" opacity="0.1"></path>
<defs>
<lineargradient id="gradient-chart" x1="0%" x2="0%" y1="0%" y2="100%">
<stop offset="0%" style="stop-color:#5f5e5e;stop-opacity:1"></stop>
<stop offset="100%" style="stop-color:#5f5e5e;stop-opacity:0"></stop>
</lineargradient>
</defs>
</svg>
<div class="w-2 h-2 bg-primary rounded-full absolute" style="left: 40%; bottom: 40%;"></div>
<div class="w-2 h-2 bg-primary rounded-full absolute" style="left: 60%; bottom: 60%;"></div>
<div class="w-2 h-2 bg-primary rounded-full absolute" style="left: 100%; bottom: 73.3%;"></div>
<div class="absolute -bottom-6 w-full flex justify-between px-2 text-[9px] uppercase tracking-widest text-secondary font-medium">
<span>01 Oct</span>
<span>10 Oct</span>
<span>20 Oct</span>
<span>30 Oct</span>
</div>
</div>
</div>
<footer class="pt-12 pb-8 border-t border-stone-200/10 flex flex-col md:flex-row justify-between items-center opacity-40">
<span class="text-[10px] uppercase tracking-[0.2em] font-headline">© 2024 Atelier Global Systems</span>
</footer>
@endsection