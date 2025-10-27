<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\VendorPaymentGateway;

class PaymentGatewayController extends Controller
{
    public function index(Request $request)
    {
        $vendor = Auth::user();
        
        if (!$vendor->hasSubscriptionFeature('custom_payment_gateway')) {
            return redirect()->route('vendor.subscription.index')
                ->with('error', 'Custom Payment Gateway feature is not available in your current subscription plan.');
        }

        $query = $vendor->vendorPaymentGateways();

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('display_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('mode')) {
            if ($request->mode === 'test') {
                $query->where('is_test_mode', true);
            } elseif ($request->mode === 'live') {
                $query->where('is_test_mode', false);
            }
        }

        $paymentGateways = $query->latest()->get();
        
        return view('vendor.payment-gateways.index', compact('paymentGateways'));
    }

    public function create()
    {
        $vendor = Auth::user();
        
        if (!$vendor->hasSubscriptionFeature('custom_payment_gateway')) {
            return redirect()->route('vendor.subscription.index')
                ->with('error', 'Custom Payment Gateway feature is not available in your current subscription plan.');
        }

        return view('vendor.payment-gateways.create');
    }

    public function store(Request $request)
    {
        $vendor = Auth::user();
        
        if (!$vendor->hasSubscriptionFeature('custom_payment_gateway')) {
            return redirect()->route('vendor.subscription.index')
                ->with('error', 'Custom Payment Gateway feature is not available in your current subscription plan.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'display_name' => 'required|string|max:255',
            'type' => 'required|in:payment_link,custom_gateway',
            'payment_link' => 'nullable|url|required_if:type,payment_link',
            'transaction_fee' => 'nullable|numeric|min:0|max:100',
            'fixed_fee' => 'nullable|numeric|min:0',
            'description' => 'nullable|string|max:500',
            'is_active' => 'nullable|boolean',
            'is_test_mode' => 'nullable|boolean',
        ]);

        $vendor->vendorPaymentGateways()->create([
            'name' => $request->name,
            'display_name' => $request->display_name,
            'type' => $request->type,
            'payment_link' => $request->payment_link,
            'settings' => $request->type === 'custom_gateway' ? $request->except(['name', 'display_name', 'type', 'payment_link', 'transaction_fee', 'fixed_fee', 'description', 'is_active', 'is_test_mode']) : null,
            'transaction_fee' => $request->transaction_fee ?? 0,
            'fixed_fee' => $request->fixed_fee ?? 0,
            'description' => $request->description,
            'is_active' => $request->has('is_active'),
            'is_test_mode' => $request->has('is_test_mode'),
            'supported_currencies' => ['USD', 'EUR'], // Default currencies, can be made configurable
        ]);

        return redirect()->route('vendor.payment-gateways.index')
            ->with('success', 'Payment gateway created successfully.');
    }

    public function edit(VendorPaymentGateway $paymentGateway)
    {
        $vendor = Auth::user();
        
        if (!$vendor->hasSubscriptionFeature('custom_payment_gateway')) {
            return redirect()->route('vendor.subscription.index')
                ->with('error', 'Custom Payment Gateway feature is not available in your current subscription plan.');
        }

        // Ensure the payment gateway belongs to the current vendor
        if ($paymentGateway->vendor_id !== $vendor->id) {
            abort(403);
        }

        return view('vendor.payment-gateways.edit', compact('paymentGateway'));
    }

    public function update(Request $request, VendorPaymentGateway $paymentGateway)
    {
        $vendor = Auth::user();
        
        if (!$vendor->hasSubscriptionFeature('custom_payment_gateway')) {
            return redirect()->route('vendor.subscription.index')
                ->with('error', 'Custom Payment Gateway feature is not available in your current subscription plan.');
        }

        // Ensure the payment gateway belongs to the current vendor
        if ($paymentGateway->vendor_id !== $vendor->id) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'display_name' => 'required|string|max:255',
            'type' => 'required|in:payment_link,custom_gateway',
            'payment_link' => 'nullable|url|required_if:type,payment_link',
            'transaction_fee' => 'nullable|numeric|min:0|max:100',
            'fixed_fee' => 'nullable|numeric|min:0',
            'description' => 'nullable|string|max:500',
            'is_active' => 'nullable|boolean',
            'is_test_mode' => 'nullable|boolean',
        ]);

        $paymentGateway->update([
            'name' => $request->name,
            'display_name' => $request->display_name,
            'type' => $request->type,
            'payment_link' => $request->payment_link,
            'settings' => $request->type === 'custom_gateway' ? $request->except(['name', 'display_name', 'type', 'payment_link', 'transaction_fee', 'fixed_fee', 'description', 'is_active', 'is_test_mode']) : null,
            'transaction_fee' => $request->transaction_fee ?? 0,
            'fixed_fee' => $request->fixed_fee ?? 0,
            'description' => $request->description,
            'is_active' => $request->has('is_active'),
            'is_test_mode' => $request->has('is_test_mode'),
        ]);

        return redirect()->route('vendor.payment-gateways.index')
            ->with('success', 'Payment gateway updated successfully.');
    }

    public function destroy(VendorPaymentGateway $paymentGateway)
    {
        $vendor = Auth::user();
        
        if (!$vendor->hasSubscriptionFeature('custom_payment_gateway')) {
            return redirect()->route('vendor.subscription.index')
                ->with('error', 'Custom Payment Gateway feature is not available in your current subscription plan.');
        }

        // Ensure the payment gateway belongs to the current vendor
        if ($paymentGateway->vendor_id !== $vendor->id) {
            abort(403);
        }

        $paymentGateway->delete();

        return redirect()->route('vendor.payment-gateways.index')
            ->with('success', 'Payment gateway deleted successfully.');
    }
}
