<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of all products
     */
    public function index(Request $request)
    {
        $query = Product::with(['user:id,name,email,company_name', 'category:id,name']);

        // Filter by vendor
        if ($request->has('vendor_id') && $request->vendor_id) {
            $query->where('user_id', $request->vendor_id);
        }

        // Filter by category
        if ($request->has('category_id') && $request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('is_active', $request->status === 'active');
        }

        // Filter by product type
        if ($request->has('product_type') && $request->product_type) {
            $query->where('product_type', $request->product_type);
        }

        // Search by name, description, or SKU
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhere('sku', 'like', '%' . $request->search . '%');
            });
        }

        // Get per_page parameter, default to 50 instead of 15
        $perPage = $request->get('per_page', 50);
        
        // If per_page is 'all', get all products without pagination
        if ($perPage === 'all') {
            $products = $query->orderBy('created_at', 'desc')->get();
            $products = new \Illuminate\Pagination\LengthAwarePaginator(
                $products,
                $products->count(),
                $products->count(),
                1,
                ['path' => request()->url(), 'pageName' => 'page']
            );
        } else {
            $products = $query->orderBy('created_at', 'desc')->paginate($perPage);
        }
        
        $vendors = User::where('role', 'vendor')->select('id', 'name', 'email', 'company_name')->get();
        $categories = Category::select('id', 'name')->get();

        return view('admin.products.index', compact('products', 'vendors', 'categories'));
    }

    /**
     * Display the specified product
     */
    public function show(string $id)
    {
        $product = Product::with([
            'user:id,name,email,company_name,phone',
            'category:id,name,description',
            'deliveryZonePrices' => function($query) {
                $query->with('deliveryZone:id,name');
            }
        ])->findOrFail($id);

        return view('admin.products.show', compact('product'));
    }

    /**
     * Toggle product status
     */
    public function toggleStatus(string $id)
    {
        $product = Product::findOrFail($id);
        $product->update(['is_active' => !$product->is_active]);

        return back()->with('success', 'Product status updated successfully!');
    }

    /**
     * Toggle product featured status
     */
    public function toggleFeatured(string $id)
    {
        $product = Product::findOrFail($id);
        $product->update(['is_featured' => !$product->is_featured]);

        return back()->with('success', 'Product featured status updated successfully!');
    }

    /**
     * Delete product
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        
        try {
            // Delete delivery zone prices for this product
            $product->deliveryZonePrices()->delete();
            // Delete the product
            $product->delete();

            return back()->with('success', 'Product deleted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error deleting product: ' . $e->getMessage());
        }
    }
}
