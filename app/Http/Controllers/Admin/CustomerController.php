<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = User::paginate(10);
        $totalCustomers = User::count();
        return view('admin.customer.index', compact('customers', 'totalCustomers'));
    }

    public function create()
    {
        return view('admin.customer.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'is_admin' => 'required|boolean',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('admin.customers.index')->with('success', 'User created successfully.');
    }

    public function edit(User $customer)
    {
        if ($customer->id === auth()->id()) {
            return redirect()->route('admin.customers.index')->with('error', 'You cannot edit your own account from this panel. Please use your profile settings.');
        }
        return view('admin.customer.form', compact('customer'));
    }

    public function update(Request $request, User $customer)
    {
        if ($customer->id === auth()->id()) {
            return redirect()->route('admin.customers.index')->with('error', 'You cannot update your own account from this panel.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($customer->id)],
            'password' => 'nullable|string|min:8',
            'is_admin' => 'required|boolean',
        ]);

        // Logic check: cannot downgrade the last admin
        if ($customer->is_admin && $validated['is_admin'] == 0) {
            if (User::where('is_admin', 1)->count() <= 1) {
                return redirect()->back()->withErrors(['is_admin' => 'Không thể đổi quyền User cho tài khoản Admin duy nhất.'])->withInput();
            }
        }

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $customer->update($validated);

        return redirect()->route('admin.customers.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $customer)
    {
        if ($customer->id === auth()->id()) {
            return redirect()->route('admin.customers.index')->with('error', 'You cannot delete your own account.');
        }

        // Logic check: cannot delete the last admin
        if ($customer->is_admin) {
            if (User::where('is_admin', 1)->count() <= 1) {
                return redirect()->route('admin.customers.index')->with('error', 'Không thể xóa tài khoản Admin duy nhất của hệ thống.');
            }
        }

        $customer->delete();
        return redirect()->route('admin.customers.index')->with('success', 'User deleted successfully.');
    }
}
