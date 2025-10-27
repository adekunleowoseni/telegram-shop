<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubscriptionPackage;
use Illuminate\Support\Str;

class SubscriptionPackageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $packages = SubscriptionPackage::latest()->paginate(10);
        return view('admin.subscription-packages.index', compact('packages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.subscription-packages.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|in:weekly,monthly,quarterly,annual',
            'max_products' => 'required|integer|min:0',
            'max_orders' => 'required|integer|min:0',
            'max_staff' => 'required|integer|min:0',
            'telegram_bot' => 'nullable|boolean',
            'digital_products' => 'nullable|boolean',
            'analytics' => 'nullable|boolean',
            'custom_payment_gateway' => 'nullable|boolean',
        ]);

        SubscriptionPackage::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'duration' => $request->duration,
            'status' => $request->has('is_active') ? 'active' : 'inactive',
            'max_products' => $request->max_products,
            'max_orders' => $request->max_orders,
            'max_staff' => $request->max_staff,
            'telegram_bot' => $request->has('telegram_bot'),
            'digital_products' => $request->has('digital_products'),
            'analytics' => $request->has('analytics'),
            'custom_payment_gateway' => $request->has('custom_payment_gateway'),
        ]);

        return redirect()->route('admin.subscription-packages.index')
            ->with('success', 'Subscription package created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $package = SubscriptionPackage::findOrFail($id);
        return view('admin.subscription-packages.show', compact('package'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $package = SubscriptionPackage::findOrFail($id);
        return view('admin.subscription-packages.edit', compact('package'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $package = SubscriptionPackage::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|in:weekly,monthly,quarterly,annual',
            'max_products' => 'required|integer|min:0',
            'max_orders' => 'required|integer|min:0',
            'max_staff' => 'required|integer|min:0',
            'telegram_bot' => 'boolean',
            'digital_products' => 'boolean',
            'analytics' => 'boolean',
            'custom_payment_gateway' => 'nullable|boolean',
        ]);

        $package->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'duration' => $request->duration,
            'status' => $request->has('is_active') ? 'active' : 'inactive',
            'max_products' => $request->max_products,
            'max_orders' => $request->max_orders,
            'max_staff' => $request->max_staff,
            'telegram_bot' => $request->boolean('telegram_bot'),
            'digital_products' => $request->boolean('digital_products'),
            'analytics' => $request->boolean('analytics'),
            'custom_payment_gateway' => $request->boolean('custom_payment_gateway'),
        ]);

        return redirect()->route('admin.subscription-packages.index')
            ->with('success', 'Subscription package updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $package = SubscriptionPackage::findOrFail($id);
        
        // Check if package has active subscriptions
        if ($package->vendorSubscriptions()->where('status', 'active')->exists()) {
            return redirect()->route('admin.subscription-packages.index')
                ->with('error', 'Cannot delete package with active subscriptions.');
        }

        $package->delete();

        return redirect()->route('admin.subscription-packages.index')
            ->with('success', 'Subscription package deleted successfully.');
    }
}
