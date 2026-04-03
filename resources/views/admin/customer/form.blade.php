@extends('admin.layout')

@section('content')
    <div class="max-w-4xl mx-auto">
        <!-- Breadcrumb / Back Button -->
        <div class="mb-12">
            <a class="group inline-flex items-center space-x-2 text-sm uppercase tracking-[0.2em] text-stone-400 hover:text-stone-900 transition-colors" href="{{ route('admin.customers.index') }}">
                <span class="material-symbols-outlined text-sm" data-icon="arrow_back">arrow_back</span>
                <span class="border-b border-transparent group-hover:border-stone-900 transition-all pb-0.5">Back to Accounts</span>
            </a>
        </div>
        <!-- Page Header -->
        <div class="mb-16">
            <h1 class="text-5xl font-headline font-bold text-on-surface tracking-tight leading-none mb-4">{{ isset($customer) ? 'Edit Account' : 'New Account' }}</h1>
            <p class="text-on-surface-variant font-body max-w-lg text-lg">{{ isset($customer) ? 'Update user information, access levels, and account status within the atelier ecosystem.' : 'Create a new user profile with specific access levels.' }}</p>
        </div>

        <!-- Form Section -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-16 items-start">
            <!-- Profile Summary Column (Editorial Layout) -->
            <div class="md:col-span-4 space-y-8">
                <div class="aspect-square bg-surface-container-highest rounded-none overflow-hidden grayscale hover:grayscale-0 transition-all duration-700 flex items-center justify-center">
                    @if(isset($customer))
                        <span class="text-6xl font-bold text-stone-400 uppercase">{{ substr($customer->name, 0, 1) }}</span>
                    @else
                        <span class="material-symbols-outlined text-6xl text-stone-400">person</span>
                    @endif
                </div>
                @if(isset($customer))
                    <div class="space-y-6">
                        <div>
                            <span class="block text-[10px] uppercase tracking-[0.2em] text-stone-400 mb-2 font-bold">Member Since</span>
                            <p class="text-lg font-headline">{{ $customer->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Main Form Column -->
            <div class="md:col-span-8">
                <form action="{{ isset($customer) ? route('admin.customers.update', $customer) : route('admin.customers.store') }}" method="POST" class="space-y-12">
                    @csrf
                    @if(isset($customer))
                        @method('PUT')
                    @endif

                    <!-- Field Group: Information -->
                    <div class="space-y-10">
                        <h2 class="text-[11px] uppercase tracking-[0.4em] text-stone-400 font-bold border-b border-stone-100 pb-4">Personal Details</h2>
                        <!-- Full Name -->
                        <div class="space-y-3 group">
                            <label class="block text-[11px] uppercase tracking-[0.2em] text-stone-500 font-bold" for="name">Full Name</label>
                            <input class="w-full bg-transparent border-0 border-b border-stone-200 focus:border-stone-900 focus:ring-0 px-0 py-3 text-xl font-body transition-all duration-300 placeholder-stone-200" id="name" name="name" type="text" value="{{ old('name', $customer->name ?? '') }}" required/>
                            @error('name')<span class="text-error text-xs">{{ $message }}</span>@enderror
                        </div>

                        <!-- Email -->
                        <div class="space-y-3 group">
                            <label class="block text-[11px] uppercase tracking-[0.2em] text-stone-500 font-bold" for="email">Email Address</label>
                            <input class="w-full bg-transparent border-0 border-b border-stone-200 focus:border-stone-900 focus:ring-0 px-0 py-3 text-xl font-body transition-all duration-300 placeholder-stone-200" id="email" name="email" type="email" value="{{ old('email', $customer->email ?? '') }}" required/>
                            @error('email')<span class="text-error text-xs">{{ $message }}</span>@enderror
                        </div>

                        <!-- Password -->
                        <div class="space-y-3 group">
                            <label class="block text-[11px] uppercase tracking-[0.2em] text-stone-500 font-bold" for="password">Password {{ isset($customer) ? '(Leave blank to keep current)' : '' }}</label>
                            <input class="w-full bg-transparent border-0 border-b border-stone-200 focus:border-stone-900 focus:ring-0 px-0 py-3 text-xl font-body transition-all duration-300 placeholder-stone-200" id="password" name="password" type="password" {{ isset($customer) ? '' : 'required' }}/>
                            @error('password')<span class="text-error text-xs">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <!-- Field Group: Role Selection -->
                    <div class="space-y-10">
                        <h2 class="text-[11px] uppercase tracking-[0.4em] text-stone-400 font-bold border-b border-stone-100 pb-4">Permission Level</h2>
                        <div class="grid grid-cols-1 gap-4">
                            <!-- Admin Option -->
                            <label class="relative cursor-pointer group">
                                <input class="peer sr-only" name="is_admin" type="radio" value="1" {{ old('is_admin', $customer->is_admin ?? 0) == 1 ? 'checked' : '' }}/>
                                <div class="flex items-center justify-between p-6 border border-stone-100 peer-checked:border-stone-900 peer-checked:bg-stone-50 transition-all duration-300">
                                    <div class="space-y-1">
                                        <span class="block text-sm font-bold uppercase tracking-widest text-stone-900">Admin</span>
                                        <p class="text-xs text-stone-500 leading-relaxed">Full system access and user management rights.</p>
                                    </div>
                                    <div class="w-4 h-4 border border-stone-300 rounded-full flex items-center justify-center peer-checked:border-stone-900">
                                        <div class="w-2 h-2 bg-stone-900 rounded-full scale-0 peer-checked:group-[]:scale-100 transition-transform"></div>
                                    </div>
                                </div>
                            </label>

                            <!-- User Option -->
                            <label class="relative cursor-pointer group">
                                <input class="peer sr-only" name="is_admin" type="radio" value="0" {{ old('is_admin', $customer->is_admin ?? 0) == 0 ? 'checked' : '' }}/>
                                <div class="flex items-center justify-between p-6 border border-stone-100 peer-checked:border-stone-900 peer-checked:bg-stone-50 transition-all duration-300">
                                    <div class="space-y-1">
                                        <span class="block text-sm font-bold uppercase tracking-widest text-stone-900">User</span>
                                        <p class="text-xs text-stone-500 leading-relaxed">Standard platform access with personal account management.</p>
                                    </div>
                                    <div class="w-4 h-4 border border-stone-300 rounded-full flex items-center justify-center peer-checked:border-stone-900">
                                        <div class="w-2 h-2 bg-stone-900 rounded-full scale-0 peer-checked:group-[]:scale-100 transition-transform"></div>
                                    </div>
                                </div>
                            </label>
                            @error('is_admin')<span class="text-error text-xs block mt-2">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex items-center justify-between pt-16 border-t border-stone-100">
                        <a href="{{ route('admin.customers.index') }}" class="text-[11px] uppercase tracking-[0.3em] text-stone-400 hover:text-stone-900 transition-colors border-b border-stone-200 hover:border-stone-900 pb-1">
                            Cancel
                        </a>
                        <button class="bg-stone-900 text-stone-50 px-12 py-5 text-[11px] uppercase tracking-[0.3em] font-bold hover:bg-stone-800 transition-all duration-300" type="submit">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection