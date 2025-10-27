<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Search products
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        $productsQuery = Product::where('is_active', true);
        
        // If query is provided, add search conditions
        if ($query) {
            $productsQuery->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%")
                  ->orWhere('sku', 'like', "%{$query}%");
            });
        }

        $products = $productsQuery
            ->with('user:id,name,company_name')
            ->select('id', 'name', 'description', 'price', 'inventory', 'sku', 'user_id', 'product_type', 'images', 'slug')
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'description' => $product->description,
                    'price' => $product->price,
                    'inventory' => $product->inventory,
                    'sku' => $product->sku,
                    'vendor_id' => $product->user_id,
                    'vendor_name' => $product->user ? $product->user->name : 'Unknown Vendor',
                    'vendor_company' => $product->user ? $product->user->company_name : null,
                    'product_type' => $product->product_type,
                    'main_image' => $product->getMainImage(),
                    'all_images' => $product->getAllImages(),
                    'slug' => $product->slug,
                    'formatted_price' => $product->getFormattedPrice(),
                ];
            });

        return response()->json($products);
    }

    /**
     * Get product details by ID
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $product = Product::where('is_active', true)
            ->with('user:id,name,company_name')
            ->findOrFail($id);

        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'description' => $product->description,
            'price' => $product->price,
            'inventory' => $product->inventory,
            'sku' => $product->sku,
            'vendor_id' => $product->user_id,
            'vendor_name' => $product->user ? $product->user->name : 'Unknown Vendor',
            'vendor_company' => $product->user ? $product->user->company_name : null,
            'product_type' => $product->product_type,
            'main_image' => $product->getMainImage(),
            'all_images' => $product->getAllImages(),
            'slug' => $product->slug,
            'formatted_price' => $product->getFormattedPrice(),
        ]);
    }
} 