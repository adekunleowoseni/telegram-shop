<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPackage;
use App\Models\VendorSubscription;
use App\Models\PaymentGateway;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    /**
     * Display subscription management page
     */
    public function index(): View
    {
        $user = auth()->user();
        $subscription = $user->vendorSubscription;
        $packages = SubscriptionPackage::where('status', 'active')
            ->where('name', '!=', 'Free Trial')
            ->get();
        $paymentGateways = PaymentGateway::where('is_active', true)->get();

        return view('vendor.subscription.index', compact('subscription', 'packages', 'paymentGateways', 'user'));
    }

    /**
     * Show subscription upgrade page
     */
    public function upgrade(): View
    {
        $user = auth()->user();
        $packages = SubscriptionPackage::where('status', 'active')
            ->where('name', '!=', 'Free Trial')
            ->get();
        $paymentGateways = PaymentGateway::where('is_active', true)->get();

        return view('vendor.subscription.upgrade', compact('packages', 'paymentGateways', 'user'));
    }

    /**
     * Show trial information
     */
    public function trial(): View
    {
        $user = auth()->user();
        
        return view('vendor.subscription.trial', compact('user'));
    }

    /**
     * Cancel subscription
     */
    public function cancel(Request $request)
    {
        $user = auth()->user();
        $subscription = $user->vendorSubscription;

        if (!$subscription) {
            return redirect()->back()->with('error', 'No active subscription found.');
        }

        // Update subscription to cancel at end of current period
        $subscription->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        return redirect()->route('vendor.subscription.index')
            ->with('success', 'Subscription cancelled successfully. You can continue using the service until the end of your current billing period.');
    }

    /**
     * Reactivate subscription
     */
    public function reactivate(Request $request)
    {
        $user = auth()->user();
        $subscription = $user->vendorSubscription;

        if (!$subscription || $subscription->status !== 'cancelled') {
            return redirect()->back()->with('error', 'No cancelled subscription found.');
        }

        // Reactivate subscription
        $subscription->update([
            'status' => 'active',
            'cancelled_at' => null,
        ]);

        return redirect()->route('vendor.subscription.index')
            ->with('success', 'Subscription reactivated successfully.');
    }
}
