<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::where('user_id', auth()->id())->latest()->paginate(10);
        $categories = Category::active()->get();
        
        // Get low stock products
        $lowStockProducts = Product::where('user_id', auth()->id())
            ->where('inventory', '<=', 5)
            ->where('inventory', '>', 0)
            ->take(5)
            ->get();

        return view('vendor.products.index', compact('products', 'categories', 'lowStockProducts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Check if user has subscription feature for products
        if (!auth()->user()->hasSubscriptionFeature('products')) {
            return back()->with('error', 'You need a subscription with product features to add products.');
        }

        // Check product limit
        $currentCount = Product::where('user_id', auth()->id())->count();
        $limit = auth()->user()->getSubscriptionFeatureLimit('products');
        if ($currentCount >= $limit) {
            return back()->with('error', "You've reached your product limit ({$limit}). Please upgrade your subscription.");
        }

        // Validate request
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'compare_price' => 'nullable|numeric|min:0',
            'inventory' => 'required|integer|min:0',
            'sku' => 'nullable|string|max:100|unique:products,sku',
            'product_type' => 'required|in:physical,digital',
            'weight' => 'nullable|numeric|min:0',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'digital_file' => 'nullable|file|mimes:zip,pdf|max:10240',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ]);

        try {
            // Create product
            $product = new Product();
            $product->user_id = auth()->id();
            $product->name = $request->name;
            $product->slug = Str::slug($request->name) . '-' . Str::random(6);
            $product->category_id = $request->category_id;
            $product->description = $request->description;
            $product->price = $request->price;
            $product->compare_price = $request->compare_price;
            $product->inventory = $request->inventory;
            $product->sku = $request->sku ?: 'SKU-' . Str::random(8);
            $product->product_type = $request->product_type;
            $product->weight = $request->weight;
            $product->is_active = $request->is_active;
            $product->is_featured = $request->is_featured;
            $product->save();

            // Handle images
            if ($request->hasFile('images')) {
                $images = [];
                foreach ($request->file('images') as $image) {
                    $path = $image->store('products', 'public');
                    $images[] = $path;
                }
                $product->images = $images;
                $product->save();
            }

            // Handle digital file
            if ($request->hasFile('digital_file') && $request->product_type === 'digital') {
                $digitalPath = $request->file('digital_file')->store('digital-products', 'public');
                $product->digital_file = $digitalPath;
                $product->save();
            }

            return back()->with('success', 'Product created successfully!');

        } catch (\Exception $e) {
            return back()->with('error', 'Error creating product: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::where('user_id', auth()->id())->findOrFail($id);
        
        // Load relationships
        $product->load(['category', 'deliveryZonePrices.deliveryZone']);
        
        return view('vendor.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Find the product and ensure it belongs to the current user
        $product = Product::where('user_id', auth()->id())->findOrFail($id);

        // Validate request
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'compare_price' => 'nullable|numeric|min:0',
            'inventory' => 'required|integer|min:0',
            'sku' => 'nullable|string|max:100|unique:products,sku,' . $id,
            'product_type' => 'required|in:physical,digital',
            'weight' => 'nullable|numeric|min:0',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'digital_file' => 'nullable|file|mimes:zip,pdf|max:10240',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ]);

        try {
            // Update product
            $product->name = $request->name;
            $product->category_id = $request->category_id;
            $product->description = $request->description;
            $product->price = $request->price;
            $product->compare_price = $request->compare_price;
            $product->inventory = $request->inventory;
            $product->sku = $request->sku ?: $product->sku;
            $product->product_type = $request->product_type;
            $product->weight = $request->weight;
            $product->is_active = $request->is_active;
            $product->is_featured = $request->is_featured;

            // Handle new images
            if ($request->hasFile('images')) {
                $newImages = [];
                foreach ($request->file('images') as $image) {
                    $path = $image->store('products', 'public');
                    $newImages[] = $path;
                }
                
                // Merge with existing images
                $existingImages = $product->images ?? [];
                $product->images = array_merge($existingImages, $newImages);
            }

            // Handle digital file replacement
            if ($request->hasFile('digital_file') && $request->product_type === 'digital') {
                // Delete old digital file if exists
                if ($product->digital_file) {
                    Storage::disk('public')->delete($product->digital_file);
                }
                
                $digitalPath = $request->file('digital_file')->store('digital-products', 'public');
                $product->digital_file = $digitalPath;
            }

            $product->save();

            return back()->with('success', 'Product updated successfully!');

        } catch (\Exception $e) {
            return back()->with('error', 'Error updating product: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            if ($id == '0') {
                // Bulk delete
                $ids = request('ids');
                if (!$ids) {
                    return back()->with('error', 'No products selected for deletion.');
                }

                $productIds = explode(',', $ids);
                $products = Product::where('user_id', auth()->id())
                    ->whereIn('id', $productIds)
                    ->get();

                foreach ($products as $product) {
                    // Delete images
                    if ($product->images) {
                        foreach ($product->images as $image) {
                            Storage::disk('public')->delete($image);
                        }
                    }

                    // Delete digital file
                    if ($product->digital_file) {
                        Storage::disk('public')->delete($product->digital_file);
                    }

                    $product->delete();
                }

                return back()->with('success', count($products) . ' products deleted successfully!');
            } else {
                // Single delete
                $product = Product::where('user_id', auth()->id())->findOrFail($id);

                // Delete images
                if ($product->images) {
                    foreach ($product->images as $image) {
                        Storage::disk('public')->delete($image);
                    }
                }

                // Delete digital file
                if ($product->digital_file) {
                    Storage::disk('public')->delete($product->digital_file);
                }

                $product->delete();

                return back()->with('success', 'Product deleted successfully!');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Error deleting product: ' . $e->getMessage());
        }
    }

    /**
     * Delete a product image
     */
    public function deleteImage(Request $request, Product $product, $index)
    {
        // Ensure the product belongs to the current user
        if ($product->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        try {
            $images = $product->images ?? [];
            
            if (isset($images[$index])) {
                // Delete the image file
                Storage::disk('public')->delete($images[$index]);
                
                // Remove from array
                unset($images[$index]);
                $images = array_values($images); // Re-index array
                
                // Update product
                $product->images = $images;
                $product->save();
                
                return response()->json(['success' => true, 'message' => 'Image deleted successfully']);
            }
            
            return response()->json(['error' => 'Image not found'], 404);
            
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error deleting image: ' . $e->getMessage()], 500);
        }
    }
}
