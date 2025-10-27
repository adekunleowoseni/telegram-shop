<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $vendor = Auth::user();
        
        // Get vendor's analytics
        $totalOrders = $vendor->orders()->count();
        $pendingOrders = $vendor->orders()->where('status', 'pending')->count();
        $totalRevenue = $vendor->orders()->where('payment_status', 'paid')->sum('total');
        $totalProducts = $vendor->products()->count();
        
        // Monthly revenue for chart
        $monthlyRevenue = $vendor->orders()
            ->where('payment_status', 'paid')
            ->whereYear('created_at', Carbon::now()->year)
            ->selectRaw('MONTH(created_at) as month, SUM(total) as revenue')
            ->groupBy('month')
            ->get()
            ->pluck('revenue', 'month')
            ->toArray();
        
        // Order status distribution for chart
        $orderStatusDistribution = [
            'pending' => $vendor->orders()->where('status', 'pending')->count(),
            'processing' => $vendor->orders()->where('status', 'processing')->count(),
            'shipped' => $vendor->orders()->where('status', 'shipped')->count(),
            'completed' => $vendor->orders()->where('status', 'completed')->count(),
            'cancelled' => $vendor->orders()->where('status', 'cancelled')->count(),
        ];
        
        // Calculate product revenue from orders
        $productRevenue = [];
        $vendor->orders()
            ->where('payment_status', 'paid')
            ->get()
            ->each(function($order) use (&$productRevenue) {
                if (is_array($order->products)) {
                    foreach ($order->products as $product) {
                        if (isset($product['id']) && isset($product['price'])) {
                            $productId = $product['id'];
                            if (!isset($productRevenue[$productId])) {
                                $productRevenue[$productId] = [
                                    'id' => $productId,
                                    'name' => $product['name'] ?? 'Unknown Product',
                                    'revenue' => 0,
                                    'orders' => 0
                                ];
                            }
                            $productRevenue[$productId]['revenue'] += $product['price'] * ($product['quantity'] ?? 1);
                            $productRevenue[$productId]['orders']++;
                        }
                    }
                }
            });
        
        // Sort by revenue and get top 5
        usort($productRevenue, function($a, $b) {
            return $b['revenue'] <=> $a['revenue'];
        });
        
        $topProducts = collect(array_slice($productRevenue, 0, 5));
        
        // Recent orders
        $recentOrders = $vendor->orders()
            ->latest()
            ->take(5)
            ->get();
        
        // Recent products
        $recentProducts = $vendor->products()
            ->latest()
            ->take(5)
            ->get();
        
        // Subscription status
        $subscription = $vendor->vendorSubscription;
        
        // Low stock products
        $lowStockProducts = $vendor->products()
            ->where('inventory', '<=', 5)
            ->where('inventory', '>', 0)
            ->take(5)
            ->get();
        
        // Get currency symbol
        $currencySymbol = \App\Models\Setting::getValue('currency_symbol', '$');
        
        return view('vendor.dashboard', compact(
            'vendor',
            'totalOrders',
            'pendingOrders',
            'totalRevenue',
            'totalProducts',
            'monthlyRevenue',
            'orderStatusDistribution',
            'topProducts',
            'recentOrders',
            'recentProducts',
            'subscription',
            'lowStockProducts',
            'currencySymbol'
        ));
    }
}
