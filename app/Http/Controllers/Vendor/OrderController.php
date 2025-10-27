<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use Carbon\Carbon;
use App\Services\CustomerNotificationService;

class OrderController extends Controller
{
    protected $notificationService;

    public function __construct(CustomerNotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $vendor = Auth::user();
        
        // Build query with filters
        $query = $vendor->orders();
        
        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }
        
        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Payment status filter
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }
        
        // Date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        // Get orders with pagination
        $orders = $query->orderBy('created_at', 'desc')
                       ->paginate($request->get('per_page', 15));
        
        // Get order statistics
        $totalOrders = $vendor->orders()->count();
        $pendingOrders = $vendor->orders()->where('status', 'pending')->count();
        $processingOrders = $vendor->orders()->where('status', 'processing')->count();
        $shippedOrders = $vendor->orders()->where('status', 'shipped')->count();
        $completedOrders = $vendor->orders()->where('status', 'completed')->count();
        $cancelledOrders = $vendor->orders()->where('status', 'cancelled')->count();
        
        // Get revenue statistics
        $totalRevenue = $vendor->orders()->where('payment_status', 'paid')->sum('total');
        $todayRevenue = $vendor->orders()
            ->where('payment_status', 'paid')
            ->whereDate('created_at', Carbon::today())
            ->sum('total');
        
        // Get currency symbol
        $currencySymbol = \App\Models\Setting::getValue('currency_symbol', '$');
        
        return view('vendor.orders.index', compact(
            'orders',
            'totalOrders',
            'pendingOrders',
            'processingOrders',
            'shippedOrders',
            'completedOrders',
            'cancelledOrders',
            'totalRevenue',
            'todayRevenue',
            'currencySymbol'
        ));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $vendor = Auth::user();
        $order = $vendor->orders()->findOrFail($id);
        
        return view('vendor.orders.show', compact('order'));
    }

    /**
     * Update order status
     */
    public function updateStatus(Request $request, string $id)
    {
        $vendor = Auth::user();
        $order = $vendor->orders()->findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,completed,cancelled'
        ]);
        
        $order->status = $request->status;
        
        // Update timestamps based on status
        if ($request->status === 'shipped') {
            $order->shipped_at = now();
        } elseif ($request->status === 'completed') {
            $order->delivered_at = now();
        }
        
        $order->save();
        
        return back()->with('success', 'Order status updated successfully!');
    }

    /**
     * Update payment status
     */
    public function updatePaymentStatus(Request $request, string $id)
    {
        $vendor = Auth::user();
        $order = $vendor->orders()->findOrFail($id);
        
        $request->validate([
            'payment_status' => 'required|in:pending,paid,failed,refunded'
        ]);
        
        $oldPaymentStatus = $order->payment_status;
        $order->payment_status = $request->payment_status;
        
        if ($request->payment_status === 'paid') {
            $order->paid_at = now();
        }
        
        $order->save();
        
        // Send notification if payment status changed to paid
        if ($request->payment_status === 'paid' && $oldPaymentStatus !== 'paid') {
            $this->notificationService->sendOrderConfirmation($order);
        }
        
        return back()->with('success', 'Payment status updated successfully!');
    }

    /**
     * Delete the specified resource.
     */
    public function destroy(string $id)
    {
        $vendor = Auth::user();
        $order = $vendor->orders()->findOrFail($id);
        
        $order->delete();
        
        return redirect()->route('vendor.orders.index')->with('success', 'Order deleted successfully!');
    }

    /**
     * Bulk update order status
     */
    public function bulkUpdateStatus(Request $request)
    {
        $vendor = Auth::user();
        
        $request->validate([
            'order_ids' => 'required|string',
            'status' => 'required|in:pending,processing,shipped,completed,cancelled'
        ]);
        
        // Convert comma-separated string to array
        $orderIds = array_filter(explode(',', $request->order_ids));
        
        if (empty($orderIds)) {
            return back()->with('error', 'No orders selected!');
        }
        
        $orders = $vendor->orders()->whereIn('id', $orderIds)->get();
        
        foreach ($orders as $order) {
            $order->status = $request->status;
            
            if ($request->status === 'shipped') {
                $order->shipped_at = now();
            } elseif ($request->status === 'completed') {
                $order->delivered_at = now();
            }
            
            $order->save();
        }
        
        return back()->with('success', count($orders) . ' orders updated successfully!');
    }

    /**
     * Bulk delete orders
     */
    public function bulkDelete(Request $request)
    {
        $vendor = Auth::user();
        
        $request->validate([
            'order_ids' => 'required|string'
        ]);
        
        // Convert comma-separated string to array
        $orderIds = array_filter(explode(',', $request->order_ids));
        
        if (empty($orderIds)) {
            return back()->with('error', 'No orders selected!');
        }
        
        // Get orders that belong to this vendor
        $orders = $vendor->orders()->whereIn('id', $orderIds)->get();
        
        if ($orders->isEmpty()) {
            return back()->with('error', 'No valid orders found to delete!');
        }
        
        $deletedCount = 0;
        foreach ($orders as $order) {
            $order->delete();
            $deletedCount++;
        }
        
        return back()->with('success', $deletedCount . ' orders deleted successfully!');
    }
}
