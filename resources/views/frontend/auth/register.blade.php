@extends('frontend.layout')

@section('title', 'ATELIER | Register')

@section('content')
<main class="min-h-screen flex items-center justify-center px-8 py-32">
    <div class="w-full max-w-md">
        <div class="text-center mb-12">
            <h1 class="font-headline text-4xl font-bold tracking-tighter text-on-surface mb-4">Create Account</h1>
            <p class="text-secondary font-body">Join us to enjoy exclusive access and personalized shopping</p>
        </div>

        <form action="{{ route('register.store') }}" method="POST" class="space-y-8">
            @csrf

            @if(session('error'))
                <div class="bg-error-container text-on-error-container p-4 rounded-md text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="space-y-6">
                <div>
                    <label for="name" class="block text-[10px] uppercase tracking-widest text-outline mb-2">Full Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                           class="editorial-input" placeholder="Enter your full name">
                    @error('name')
                        <p class="text-error text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-[10px] uppercase tracking-widest text-outline mb-2">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                           class="editorial-input" placeholder="Enter your email">
                    @error('email')
                        <p class="text-error text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-[10px] uppercase tracking-widest text-outline mb-2">Password</label>
                    <input type="password" id="password" name="password" required
                           class="editorial-input" placeholder="Create a password">
                    @error('password')
                        <p class="text-error text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-[10px] uppercase tracking-widest text-outline mb-2">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                           class="editorial-input" placeholder="Confirm your password">
                    @error('password_confirmation')
                        <p class="text-error text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <button type="submit" class="w-full bg-primary text-on-primary font-label text-xs uppercase tracking-widest py-4 hover:bg-primary-dim transition-colors">
                Create Account
            </button>
        </form>

        <div class="mt-12 text-center space-y-4">
            <p class="text-secondary text-sm">
                Already have an account?
                <a href="{{ route('login') }}" class="text-primary hover:text-primary-dim transition-colors font-medium">
                    Sign in here
                </a>
            </p>

            <div class="relative">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-outline-variant"></div>
                </div>
                <div class="relative flex justify-center text-xs uppercase tracking-widest text-outline">
                    <span class="bg-surface px-4">Or</span>
                </div>
            </div>

            <a href="{{ route('frontend.products.index') }}" class="inline-flex items-center gap-2 text-secondary hover:text-on-surface transition-colors text-sm">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                Continue Shopping
            </a>
        </div>
    </div>
</main>
@endsection