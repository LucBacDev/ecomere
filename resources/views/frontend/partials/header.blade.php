<nav class="bg-[#fcf9f8]/80 backdrop-blur-xl fixed top-0 w-full z-50 transition-opacity duration-300">
    <div class="flex justify-between items-center px-8 py-6 max-w-[1440px] mx-auto">
        <a href="{{ route('home') }}" class="text-2xl font-bold tracking-tighter text-[#323233] font-headline hover:opacity-80 transition-opacity">ATELIER</a>
        <div class="hidden md:flex gap-12 items-center">
            <!-- MEN -->
            <div class="relative group tracking-widest">
                @php $firstMenCat = $categories->where('type', 'men')->first(); @endphp
                <a class="font-headline tracking-tight text-[#5f5e5e] hover:text-[#323233] transition-opacity duration-300 hover:opacity-70" href="{{ $firstMenCat ? route('frontend.products.byCategory', $firstMenCat) : route('frontend.products.index') }}">MEN</a>
                <div class="absolute left-0 mt-2 w-48 bg-white border border-outline-variant/20 shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                    @foreach($categories->where('type', 'men') as $cat)
                        <a class="block px-4 py-2 text-xs text-slate-700 hover:bg-surface-container-high uppercase" href="{{ route('frontend.products.byCategory', $cat) }}">{{ $cat->name }}</a>
                    @endforeach
                </div>
            </div>
            <!-- WOMEN -->
            <div class="relative group tracking-widest">
                @php $firstWomenCat = $categories->where('type', 'women')->first(); @endphp
                <a class="font-headline tracking-tight text-[#5f5e5e] hover:text-[#323233] transition-opacity duration-300 hover:opacity-70" href="{{ $firstWomenCat ? route('frontend.products.byCategory', $firstWomenCat) : route('frontend.products.index') }}">WOMEN</a>
                <div class="absolute left-0 mt-2 w-48 bg-white border border-outline-variant/20 shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                    @foreach($categories->where('type', 'women') as $cat)
                        <a class="block px-4 py-2 text-xs text-slate-700 hover:bg-surface-container-high uppercase" href="{{ route('frontend.products.byCategory', $cat) }}">{{ $cat->name }}</a>
                    @endforeach
                </div>
            </div>
            <a class="font-headline tracking-tight text-[#5f5e5e] hover:text-[#323233] transition-opacity duration-300 hover:opacity-70 tracking-widest" href="#">ARCHIVE</a>
        </div>
        <div class="flex items-center gap-6 text-[#5f5e5e]">
            <form action="{{ route('frontend.products.index') }}" method="GET" class="relative group flex items-center">
                <input type="text" name="search" placeholder="Search..." value="{{ request('search') }}" class="w-0 opacity-0 group-hover:w-48 group-hover:opacity-100 focus:w-48 focus:opacity-100 transition-all duration-500 bg-transparent border-0 border-b border-transparent focus:border-outline-variant/30 px-0 focus:px-2 py-1 text-sm outline-none placeholder:text-outline-variant/50 mr-2" required>
                <button type="submit" class="material-symbols-outlined cursor-pointer hover:opacity-70 focus:outline-none">search</button>
            </form>

            @auth
                <div class="relative group">
                    <button class="flex items-center gap-2 hover:opacity-70 transition-opacity">
                        <span class="material-symbols-outlined">person</span>
                    </button>
                    <div class="absolute right-0 top-full mt-2 w-48 bg-surface border border-outline-variant/20 shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
                        <div class="py-2">
                            <a href="{{ route('orders.index') }}" class="block px-4 py-2 text-sm text-on-surface hover:bg-surface-container-high">My Orders</a>
                            <a href="{{ route('password.change') }}" class="block px-4 py-2 text-sm text-on-surface hover:bg-surface-container-high">Change Password</a>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-on-surface hover:bg-surface-container-high">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="flex items-center gap-2 hover:opacity-70 transition-opacity">
                    <span class="material-symbols-outlined">person</span>
                </a>
            @endauth

            <a href="{{ route('cart.view') }}" class="relative">
                <span class="material-symbols-outlined cursor-pointer hover:opacity-70">shopping_bag</span>
                @php
                    $cartCount = count(session('cart', []));
                @endphp
                @if($cartCount > 0)
                    <span class="absolute -top-1 -right-1 text-[8px] bg-primary text-on-primary w-3 h-3 rounded-full flex items-center justify-center">{{ $cartCount }}</span>
                @endif
            </a>
        </div>
    </div>
</nav>
