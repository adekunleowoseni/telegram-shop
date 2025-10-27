<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use App\Services\CustomerNotificationService;
use Illuminate\Support\Facades\DB;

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
        // Build query with filters
        $query = Order::with(['user', 'customer']);
        
        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }
        
        // Vendor filter
        if ($request->filled('vendor_id')) {
            $query->where('user_id', $request->vendor_id);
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
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $processingOrders = Order::where('status', 'processing')->count();
        $shippedOrders = Order::where('status', 'shipped')->count();
        $completedOrders = Order::where('status', 'completed')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();
        
        // Get revenue statistics
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total');
        $todayRevenue = Order::where('payment_status', 'paid')
            ->whereDate('created_at', Carbon::today())
            ->sum('total');
        
        // Get all vendors for filter
        $vendors = User::where('role', 'vendor')->get();
        
        // Get currency symbol
        $currencySymbol = \App\Models\Setting::getValue('currency_symbol', '$');
        
        return view('admin.orders.index', compact(
            'orders',
            'vendors',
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
        $order = Order::with(['user', 'customer'])->findOrFail($id);
        
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update order status
     */
    public function updateStatus(Request $request, string $id)
    {
        $order = Order::findOrFail($id);
        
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
        $order = Order::findOrFail($id);
        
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
        $order = Order::findOrFail($id);
        
        $order->delete();
        
        return redirect()->route('admin.orders.index')->with('success', 'Order deleted successfully!');
    }

    /**
     * Bulk update order status
     */
    public function bulkUpdateStatus(Request $request)
    {
        $request->validate([
            'order_ids' => 'required|string',
            'status' => 'required|in:pending,processing,shipped,completed,cancelled'
        ]);
        
        // Convert comma-separated string to array
        $orderIds = array_filter(explode(',', $request->order_ids));
        
        if (empty($orderIds)) {
            return back()->with('error', 'No orders selected!');
        }
        
        $orders = Order::whereIn('id', $orderIds)->get();
        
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
        $request->validate([
            'order_ids' => 'required|string'
        ]);
        
        // Convert comma-separated string to array
        $orderIds = array_filter(explode(',', $request->order_ids));
        
        if (empty($orderIds)) {
            return back()->with('error', 'No orders selected!');
        }
        
        $orders = Order::whereIn('id', $orderIds)->get();
        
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