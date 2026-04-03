@extends('admin.layout')

@section('content')
    <!-- Header Section -->
    <section class="mb-12 flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <p class="text-tertiary text-[10px] tracking-[0.3em] uppercase font-bold mb-2">Internal Administration</p>
            <h2 class="text-4xl font-extrabold tracking-tight text-on-surface font-headline">Account Management</h2>
        </div>
        <a href="{{ route('admin.customers.create') }}"
            class="bg-primary hover:bg-primary-dim text-on-primary px-10 py-3 rounded-md transition-all duration-300 font-manrope text-[11px] tracking-[0.2em] uppercase flex items-center gap-2">
            <span class="material-symbols-outlined text-sm" data-icon="add">add</span>
            Add New User
        </a>
    </section>

    <!-- Stats Overview (Editorial Bento Grid style) -->
    <section class="grid grid-cols-4 gap-6 mb-12">
        <div class="bg-surface-container-low p-6 rounded-xl border-none">
            <p class="text-[10px] tracking-widest text-on-surface-variant uppercase mb-4">Total Accounts</p>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-headline font-bold">{{ $totalCustomers ?? 0 }}</span>
            </div>
        </div>
    </section>

    <!-- Account Table Section -->
    <section class="bg-surface-container-lowest rounded-xl overflow-hidden">
        <div class="p-8 border-b border-surface-container/30 flex justify-between items-center">
            <h3 class="text-sm font-manrope tracking-widest uppercase font-bold text-on-surface">Registered Members</h3>
            <div class="flex gap-4">
                <button
                    class="text-[10px] tracking-widest uppercase font-bold text-on-surface-variant hover:text-primary transition-colors">Export
                    CSV</button>
                <button
                    class="text-[10px] tracking-widest uppercase font-bold text-on-surface-variant hover:text-primary transition-colors">Filters</button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr
                        class="text-[10px] tracking-[0.2em] uppercase text-on-surface-variant/60 border-b border-surface-container-low">
                        <th class="px-8 py-5 font-bold">Name</th>
                        <th class="px-8 py-5 font-bold">Email</th>
                        <th class="px-8 py-5 font-bold">Role</th>
                        <th class="px-8 py-5 font-bold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-container-low">
                    @forelse($customers as $user)
                        <tr class="hover:bg-surface-container-low/30 transition-colors group">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="w-10 h-10 rounded-full bg-surface-container-highest overflow-hidden select-none flex items-center justify-center font-bold text-stone-500 uppercase">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <span class="text-sm font-medium text-on-surface">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-6 text-sm text-secondary">{{ $user->email }}</td>
                            <td class="px-8 py-6">
                                @if ($user->is_admin)
                                    <span
                                        class="px-3 py-1 bg-tertiary-container text-on-tertiary-container text-[9px] font-bold tracking-widest uppercase rounded-full">Admin</span>
                                @else
                                    <span
                                        class="px-3 py-1 bg-surface-container-highest text-on-surface-variant text-[9px] font-bold tracking-widest uppercase rounded-full">User</span>
                                @endif
                            </td>
                            <td class="px-8 py-6 text-right">
                                @if(auth()->id() !== $user->id)
                                    <div
                                        class="flex justify-end gap-2 group-hover:opacity-100 transition-opacity duration-200 opacity-40">
                                        <a href="{{ route('admin.customers.edit', $user) }}"
                                            class="p-2 text-on-surface-variant hover:text-primary transition-colors">
                                            <span class="material-symbols-outlined text-lg" data-icon="edit">edit</span>
                                        </a>
                                        <form action="{{ route('admin.customers.destroy', $user) }}" method="POST"
                                            class="inline"
                                            onsubmit="return confirm('Are you sure you want to delete this user?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-2 text-on-surface-variant hover:text-error transition-colors border-0">
                                                <span class="material-symbols-outlined text-lg" data-icon="delete">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-[10px] uppercase font-bold text-secondary tracking-widest">Current Session</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-8 py-12 text-center text-secondary">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-8">
            {{ $customers->links() }}
        </div>
    </section>
@endsection
