<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\VendorSubscription;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Get analytics data
        $totalRevenue = VendorSubscription::where('status', 'active')
            ->sum('amount_paid');
        
        $activeVendors = User::where('role', 'vendor')
            ->where('is_active', true)
            ->count();
        
        $totalSubscriptions = VendorSubscription::where('status', 'active')->count();
        
        $pendingSubscriptions = VendorSubscription::where('status', 'pending')->count();
        
        $totalOrders = Order::count();
        
        $totalProducts = Product::count();
        
        // Trial users
        $trialUsers = User::where('is_trial', true)
            ->where('trial_ends_at', '>', now())
            ->count();
        
        // Monthly revenue for chart (last 12 months)
        $monthlyRevenue = collect();
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $revenue = VendorSubscription::where('status', 'active')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('amount_paid');
            
            $monthlyRevenue->push([
                'month' => $date->format('M Y'),
                'revenue' => $revenue
            ]);
        }
        
        // Vendor growth chart (last 6 months)
        $vendorGrowth = collect();
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $vendors = User::where('role', 'vendor')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            
            $vendorGrowth->push([
                'month' => $date->format('M Y'),
                'vendors' => $vendors
            ]);
        }
        
        // Subscription package distribution
        $packageDistribution = VendorSubscription::where('status', 'active')
            ->with('subscriptionPackage')
            ->get()
            ->groupBy('subscription_package_id')
            ->map(function ($subscriptions, $packageId) {
                $package = $subscriptions->first()->subscriptionPackage;
                return [
                    'name' => $package->name,
                    'count' => $subscriptions->count(),
                    'revenue' => $subscriptions->sum('amount_paid')
                ];
            })
            ->values();
        
        // Recent activity
        $recentVendors = User::where('role', 'vendor')
            ->latest()
            ->take(5)
            ->get();
        
        $recentSubscriptions = VendorSubscription::with(['user', 'subscriptionPackage'])
            ->latest()
            ->take(5)
            ->get();
        
        $recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();
        
        // Top performing vendors
        $topVendors = User::where('role', 'vendor')
            ->withCount(['orders', 'products'])
            ->orderBy('orders_count', 'desc')
            ->take(5)
            ->get();
        
        // Active subscribers (unique users with active subscription)
        $activeSubscribers = VendorSubscription::where('status', 'active')->distinct('user_id')->count('user_id');

        return view('admin.dashboard', compact(
            'totalRevenue',
            'activeVendors',
            'totalSubscriptions',
            'pendingSubscriptions',
            'totalOrders',
            'totalProducts',
            'trialUsers',
            'monthlyRevenue',
            'vendorGrowth',
            'packageDistribution',
            'recentVendors',
            'recentSubscriptions',
            'recentOrders',
            'topVendors',
            'activeSubscribers'
        ));
    }
}
