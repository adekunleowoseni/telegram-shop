<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\VendorSubscription;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class VendorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vendors = \App\Models\User::where('role', 'vendor')
            ->with(['vendorSubscription.subscriptionPackage'])
            ->paginate(20);
        $packages = \App\Models\SubscriptionPackage::all();
        return view('admin.vendors.index', compact('vendors', 'packages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.vendors.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'subscription_package_id' => 'required|exists:subscription_packages,id',
        ]);

        $vendor = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'vendor',
            'status' => 'active',
        ]);

        // Assign subscription package
        $package = \App\Models\SubscriptionPackage::find($request->subscription_package_id);
        \App\Models\VendorSubscription::create([
            'user_id' => $vendor->id,
            'subscription_package_id' => $request->subscription_package_id,
            'status' => 'active',
            'start_date' => now(),
            'end_date' => now()->addMonth(),
            'amount_paid' => $package ? $package->price : 0,
        ]);

        return redirect()->route('admin.vendors.index')->with('success', 'Vendor created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $vendor = User::where('role', 'vendor')
            ->with(['vendorSubscription.subscriptionPackage', 'products', 'orders'])
            ->findOrFail($id);
        $sessions = $vendor->sessionHistory(20); // last 20 sessions
        return view('admin.vendors.show', compact('vendor', 'sessions'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $vendor = User::where('role', 'vendor')->findOrFail($id);
        return view('admin.vendors.edit', compact('vendor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $vendor = \App\Models\User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $vendor->id,
            'password' => 'nullable|string|min:8',
            'subscription_package_id' => 'required|exists:subscription_packages,id',
        ]);

        $vendor->name = $request->name;
        $vendor->email = $request->email;
        if ($request->filled('password')) {
            $vendor->password = bcrypt($request->password);
        }
        $vendor->save();

        // Update subscription
        $activeSubscription = $vendor->activeSubscription;
        if ($activeSubscription) {
            $activeSubscription->subscription_package_id = $request->subscription_package_id;
            $activeSubscription->save();
        } else {
            $package = \App\Models\SubscriptionPackage::find($request->subscription_package_id);
            \App\Models\VendorSubscription::create([
                'user_id' => $vendor->id,
                'subscription_package_id' => $request->subscription_package_id,
                'status' => 'active',
                'start_date' => now(),
                'end_date' => now()->addMonth(),
                'amount_paid' => $package ? $package->price : 0,
            ]);
        }

        return redirect()->route('admin.vendors.index')->with('success', 'Vendor updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $vendor = \App\Models\User::findOrFail($id);
        $vendor->delete();
        return redirect()->route('admin.vendors.index')->with('success', 'Vendor deleted successfully.');
    }

    /**
     * Toggle vendor active status
     */
    public function toggleStatus(string $id)
    {
        $vendor = User::where('role', 'vendor')->findOrFail($id);
        $vendor->update(['is_active' => !$vendor->is_active]);

        $status = $vendor->is_active ? 'activated' : 'suspended';
        
        return redirect()->route('admin.vendors.index')
            ->with('success', "Vendor {$status} successfully.");
    }

    /**
     * Login as vendor
     */
    public function loginAsVendor(string $id)
    {
        $vendor = User::where('role', 'vendor')->findOrFail($id);
        
        // Store admin session
        session(['admin_id' => Auth::id()]);
        
        // Login as vendor
        Auth::login($vendor);
        
        return redirect()->route('vendor.dashboard')
            ->with('info', 'You are now logged in as ' . $vendor->name);
    }

    /**
     * Return to admin from vendor session
     */
    public function returnToAdmin()
    {
        \Log::info('Return to admin called', [
            'admin_id' => session('admin_id'),
            'current_user' => Auth::user() ? Auth::user()->id : null,
        ]);
        if (session('admin_id')) {
            $admin = User::find(session('admin_id'));
            \Log::info('Admin found', ['admin' => $admin]);
            if ($admin && $admin->isAdmin()) {
                Auth::login($admin);
                session()->forget('admin_id');
                \Log::info('Logged in as admin', ['admin_id' => $admin->id]);
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Returned to admin dashboard.');
            }
        }
        \Log::warning('Admin session missing or invalid');
        return redirect()->route('login');
    }

    public function activity()
    {
        $vendors = \App\Models\User::where('role', 'vendor')->orderByDesc('created_at')->paginate(20);
        return view('admin.vendors.activity', compact('vendors'));
    }
}
