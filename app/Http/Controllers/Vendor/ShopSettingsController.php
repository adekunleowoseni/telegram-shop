<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\Setting;

class ShopSettingsController extends Controller
{
    /**
     * Display the shop settings form.
     */
    public function index(): View
    {
        $vendor = auth()->user();
        
        // Get current shop settings
        $shopSettings = [
            'shop_name' => $vendor->shop_name ?? '',
            'shop_description' => $vendor->shop_description ?? '',
            'shop_address' => $vendor->shop_address ?? '',
            'shop_phone' => $vendor->shop_phone ?? '',
            'shop_email' => $vendor->shop_email ?? '',
            'shop_website' => $vendor->shop_website ?? '',
            'business_hours' => $vendor->business_hours ?? '',
            'minimum_order_amount' => $vendor->minimum_order_amount ?? 0,
            'free_shipping_threshold' => $vendor->free_shipping_threshold ?? 0,
            'auto_accept_orders' => $vendor->auto_accept_orders ?? false,
            'require_order_confirmation' => $vendor->require_order_confirmation ?? true,
            'send_order_notifications' => $vendor->send_order_notifications ?? true,
            'tax_rate' => $vendor->tax_rate ?? 0,
            'currency' => $vendor->currency ?? 'USD',
            // Account details for Business Details section
            'account_name' => $vendor->name ?? '',
            'account_email' => $vendor->email ?? '',
            'account_phone' => $vendor->phone ?? '',
            'account_address' => $vendor->address ?? '',
            'account_status' => $vendor->is_active,
            'subscription_status' => $vendor->hasActiveSubscription(),
            'member_since' => $vendor->created_at,
        ];

        return view('vendor.shop-settings.index', compact('shopSettings'));
    }

    /**
     * Update the shop settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $vendor = auth()->user();
        
        $validated = $request->validate([
            'shop_name' => 'required|string|max:255',
            'shop_description' => 'nullable|string|max:1000',
            'shop_address' => 'nullable|string|max:500',
            'shop_phone' => 'nullable|string|max:20',
            'shop_email' => 'nullable|email|max:255',
            'shop_website' => 'nullable|url|max:255',
            'business_hours' => 'nullable|string|max:500',
            'minimum_order_amount' => 'nullable|numeric|min:0',
            'free_shipping_threshold' => 'nullable|numeric|min:0',
            'auto_accept_orders' => 'boolean',
            'require_order_confirmation' => 'boolean',
            'send_order_notifications' => 'boolean',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'currency' => 'required|string|max:3',
        ]);

        // Update vendor shop settings
        $vendor->update($validated);

        return redirect()->route('vendor.shop-settings.index')
            ->with('status', 'shop-settings-updated');
    }
} 