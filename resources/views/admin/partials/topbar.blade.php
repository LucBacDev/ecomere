<header class="w-full h-16 sticky top-0 z-40 bg-[#fcf9f8]/80 dark:bg-stone-950/80 backdrop-blur-xl flex items-center justify-between px-8 border-b border-outline-variant/10">
<div class="flex items-center flex-1 max-w-xl">
<form action="{{ request()->url() }}" method="GET" class="relative w-full group">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-secondary text-lg" data-icon="search">search</span>
<input name="search" value="{{ request('search') }}" class="w-full bg-surface-container-low border-none focus:ring-0 text-sm font-['Manrope'] tracking-tight py-2 pl-10 pr-4 rounded-lg placeholder:text-outline-variant transition-all focus:bg-surface-container" placeholder="Search..." type="text"/>
</form>
</div>
<div class="flex items-center gap-6 ml-8">
<button class="text-[#5f5e5e] dark:text-stone-300 hover:opacity-70 transition-opacity">
<span class="material-symbols-outlined" data-icon="notifications">notifications</span>
</button>
<button class="text-[#5f5e5e] dark:text-stone-300 hover:opacity-70 transition-opacity">
<span class="material-symbols-outlined" data-icon="apps">apps</span>
</button>
</div>
</header>
