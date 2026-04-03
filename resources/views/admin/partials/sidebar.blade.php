<aside class="h-screen w-64 border-r border-stone-200/20 dark:border-stone-800/20 flex flex-col py-8 bg-[#fcf9f8] dark:bg-stone-950 sticky top-0 shrink-0">
<div class="px-8 mb-12 flex flex-col space-y-1">
<h1 class="text-2xl font-light tracking-tighter text-[#323233] dark:text-stone-100">ATELIER</h1>
<p class="font-['Manrope'] uppercase tracking-[0.1em] text-[11px] text-[#5f5e5e] mt-1">Admin Console</p>
</div>
<nav class="flex-1 space-y-1">
<a class="flex items-center px-8 py-3 font-['Manrope'] uppercase tracking-[0.1em] text-[11px] transition-colors duration-300 {{ request()->routeIs('admin.dashboard') ? 'text-[#323233] dark:text-white font-bold border-l-2 border-[#5f5e5e] bg-[#f6f3f2] dark:bg-stone-900/50' : 'text-[#5f5e5e] dark:text-stone-500 hover:text-[#323233] dark:hover:text-stone-300 hover:bg-[#f6f3f2] dark:hover:bg-stone-900 group' }}" href="{{ route('admin.dashboard') }}">
<span class="material-symbols-outlined mr-4" data-icon="dashboard">dashboard</span>
                Dashboard
            </a>
<a class="flex items-center px-8 py-3 font-['Manrope'] uppercase tracking-[0.1em] text-[11px] transition-colors duration-300 {{ request()->routeIs('admin.products.*') ? 'text-[#323233] dark:text-white font-bold border-l-2 border-[#5f5e5e] bg-[#f6f3f2] dark:bg-stone-900/50' : 'text-[#5f5e5e] dark:text-stone-500 hover:text-[#323233] dark:hover:text-stone-300 hover:bg-[#f6f3f2] dark:hover:bg-stone-900 group' }}" href="{{ route('admin.products.index') }}">
<span class="material-symbols-outlined mr-4" data-icon="inventory_2">inventory_2</span>
                Products
            </a>
<a class="flex items-center px-8 py-3 font-['Manrope'] uppercase tracking-[0.1em] text-[11px] transition-colors duration-300 {{ request()->routeIs('admin.categories.*') ? 'text-[#323233] dark:text-white font-bold border-l-2 border-[#5f5e5e] bg-[#f6f3f2] dark:bg-stone-900/50' : 'text-[#5f5e5e] dark:text-stone-500 hover:text-[#323233] dark:hover:text-stone-300 hover:bg-[#f6f3f2] dark:hover:bg-stone-900 group' }}" href="{{ route('admin.categories.index') }}">
<span class="material-symbols-outlined mr-4" data-icon="category">category</span>
                Categories
            </a>
<a class="flex items-center px-8 py-3 font-['Manrope'] uppercase tracking-[0.1em] text-[11px] transition-colors duration-300 {{ request()->routeIs('admin.orders.*') ? 'text-[#323233] dark:text-white font-bold border-l-2 border-[#5f5e5e] bg-[#f6f3f2] dark:bg-stone-900/50' : 'text-[#5f5e5e] dark:text-stone-500 hover:text-[#323233] dark:hover:text-stone-300 hover:bg-[#f6f3f2] dark:hover:bg-stone-900' }}" href="{{ route('admin.orders.index') }}">
<span class="material-symbols-outlined mr-4" data-icon="shopping_bag">shopping_bag</span>
                Orders
            </a>
<a class="flex items-center px-8 py-3 font-['Manrope'] uppercase tracking-[0.1em] text-[11px] transition-colors duration-300 {{ request()->routeIs('admin.banners.*') ? 'text-[#323233] dark:text-white font-bold border-l-2 border-[#5f5e5e] bg-[#f6f3f2] dark:bg-stone-900/50' : 'text-[#5f5e5e] dark:text-stone-500 hover:text-[#323233] dark:hover:text-stone-300 hover:bg-[#f6f3f2] dark:hover:bg-stone-900' }}" href="{{ route('admin.banners.index') }}">
<span class="material-symbols-outlined mr-4" data-icon="ad_units">ad_units</span>
                Banners
            </a>
<a class="flex items-center px-8 py-3 font-['Manrope'] uppercase tracking-[0.1em] text-[11px] transition-colors duration-300 {{ request()->routeIs('admin.customers.*') ? 'text-[#323233] dark:text-white font-bold border-l-2 border-[#5f5e5e] bg-[#f6f3f2] dark:bg-stone-900/50' : 'text-[#5f5e5e] dark:text-stone-500 hover:text-[#323233] dark:hover:text-stone-300 hover:bg-[#f6f3f2] dark:hover:bg-stone-900' }}" href="{{ route('admin.customers.index') }}">
<span class="material-symbols-outlined mr-4" data-icon="group">group</span>
                Customers
            </a>
</nav>
<div class="px-8 mt-auto pt-8 border-t border-stone-200/10">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-surface-container-highest flex items-center justify-center overflow-hidden">
<img alt="Admin Profile" class="w-full h-full object-cover" data-alt="professional portrait of a creative director in a minimalist studio setting with soft grey background" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDWHo3vOjjmcCX_Ni36BAsBFczLO64TRnYShPDRcbXNTUe2ULKRrEMy9r_RnU3BdTd22_TkEmzTlilcYf1blXRtg5LK8oKqP_kKpQOqxIxgMgWZWzwTwJLdZoeTZgbpsFckR5NMhBX7YnAvG8lpPyYbYIGzMkPLEuMRIzeE28lvEb6HczGKhoXeZqC5bq2Z_WBD9s22X4T-TL347omEkTdBQwPqR9PAbbbzbHkybnw5XSMk__Zlvr_A9UyCJq6piX9mN3nx8KXzW-Ri"/>
</div>
<div class="overflow-hidden">
<p class="text-[11px] font-bold text-on-surface truncate">{{ Auth::user()->name ?? 'ALEXANDRE V.' }}</p>
<form action="{{ route('logout') }}" method="POST" class="inline">
    @csrf
    <button type="submit" class="text-[10px] text-secondary hover:text-on-surface truncate cursor-pointer text-left">Sign Out</button>
</form>
</div>
</div>
</div>
</aside>
