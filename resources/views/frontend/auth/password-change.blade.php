@extends('frontend.layout')

@section('title', 'ATELIER | Change Password')

@section('content')
<main class="min-h-screen flex items-center justify-center px-8 py-32">
    <div class="w-full max-w-md">
        <div class="text-center mb-12">
            <h1 class="font-headline text-4xl font-bold tracking-tighter text-on-surface mb-4">Change Password</h1>
            <p class="text-secondary font-body">Update your password to keep your account secure</p>
        </div>

        <form action="{{ route('password.update') }}" method="POST" class="space-y-8">
            @csrf

            @if(session('success'))
                <div class="bg-primary-container text-on-primary-container p-4 rounded-md text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-error-container text-on-error-container p-4 rounded-md text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="space-y-6">
                <div>
                    <label for="current_password" class="block text-[10px] uppercase tracking-widest text-outline mb-2">Current Password</label>
                    <input type="password" id="current_password" name="current_password" required
                           class="editorial-input" placeholder="Enter your current password">
                    @error('current_password')
                        <p class="text-error text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-[10px] uppercase tracking-widest text-outline mb-2">New Password</label>
                    <input type="password" id="password" name="password" required
                           class="editorial-input" placeholder="Enter your new password">
                    @error('password')
                        <p class="text-error text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-[10px] uppercase tracking-widest text-outline mb-2">Confirm New Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                           class="editorial-input" placeholder="Confirm your new password">
                    @error('password_confirmation')
                        <p class="text-error text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <button type="submit" class="w-full bg-primary text-on-primary font-label text-xs uppercase tracking-widest py-4 hover:bg-primary-dim transition-colors">
                Update Password
            </button>
        </form>

        <div class="mt-12 text-center">
            <a href="{{ route('frontend.products.index') }}" class="inline-flex items-center gap-2 text-secondary hover:text-on-surface transition-colors text-sm">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                Back to Shopping
            </a>
        </div>
    </div>
</main>
@endsection