<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of all customers
     */
    public function index(Request $request)
    {
        // Get unique customers from orders table based on customer_id
        $query = Order::query()
            ->selectRaw('
                customer_id,
                customer_name as name,
                customer_email as email,
                customer_phone as phone,
                MIN(created_at) as created_at,
                COUNT(*) as total_orders,
                SUM(CASE WHEN status = "completed" THEN total_amount ELSE 0 END) as total_spent
            ')
            ->whereNotNull('customer_id')
            ->groupBy('customer_id', 'customer_name', 'customer_email', 'customer_phone');

        // Search by name, email, or phone
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('customer_name', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_email', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_phone', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by registration date
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $customers = $query->orderBy('created_at', 'desc')->paginate($request->get('per_page', 15));

        // Add dummy fields for compatibility with the view
        foreach ($customers as $customer) {
            $customer->id = $customer->customer_id; // Use customer_id as the ID
            $customer->customer_orders_count = $customer->total_orders;
            $customer->is_active = true;
            $customer->role = 'customer';
        }

        return view('admin.customers.index', compact('customers'));
    }

    /**
     * Display the specified customer
     */
    public function show(string $id)
    {
        // Get customer details from orders table using customer_id
        $customer = Order::where('customer_id', $id)
            ->selectRaw('
                customer_id as id,
                customer_name as name,
                customer_email as email,
                customer_phone as phone,
                MIN(created_at) as created_at,
                COUNT(*) as total_orders,
                SUM(CASE WHEN status = "completed" THEN total_amount ELSE 0 END) as total_spent
            ')
            ->groupBy('customer_id', 'customer_name', 'customer_email', 'customer_phone')
            ->first();

        if (!$customer) {
            abort(404, 'Customer not found');
        }

        // Get all orders for this customer
        $customerOrders = Order::where('customer_id', $id)
            ->with(['items.product.user:id,name,company_name'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculate customer statistics
        $totalOrders = $customer->total_orders;
        $totalSpent = $customer->total_spent;
        $averageOrderValue = $totalOrders > 0 ? $totalSpent / $totalOrders : 0;

        // Add compatibility fields
        $customer->customerOrders = $customerOrders;
        $customer->role = 'customer';
        $customer->is_active = true;

        return view('admin.customers.show', compact('customer', 'totalOrders', 'totalSpent', 'averageOrderValue'));
    }

    /**
     * Display customer orders
     */
    public function orders(string $id, Request $request)
    {
        // Verify customer exists
        $customer = Order::where('customer_id', $id)
            ->selectRaw('customer_id as id, customer_name as name, customer_email as email')
            ->groupBy('customer_id', 'customer_name', 'customer_email')
            ->first();
        
        if (!$customer) {
            abort(404, 'Customer not found');
        }
        
        $orders = Order::where('customer_id', $id)
            ->with(['items.product.user:id,name,company_name'])
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 15));

        return view('admin.customers.orders', compact('customer', 'orders'));
    }

    /**
     * Toggle customer status
     */
    public function toggleStatus(string $id)
    {
        $customer = User::where('role', 'customer')->findOrFail($id);
        $customer->update(['is_active' => !$customer->is_active]);

        return back()->with('success', 'Customer status updated successfully!');
    }

    /**
     * Delete customer
     */
    public function destroy(string $id)
    {
        $customer = User::where('role', 'customer')->findOrFail($id);
        
        try {
            // Delete customer orders and related data
            $customer->customerOrders()->delete();
            $customer->delete();

            return back()->with('success', 'Customer deleted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error deleting customer: ' . $e->getMessage());
        }
    }
}
