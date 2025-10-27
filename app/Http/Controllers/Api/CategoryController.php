<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Get all active categories
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $categories = Category::active()
            ->root()
            ->with(['children' => function($query) {
                $query->active();
            }])
            ->select('id', 'name', 'description', 'slug', 'image')
            ->orderBy('sort_order', 'asc')
            ->orderBy('name', 'asc')
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'description' => $category->description,
                    'slug' => $category->slug,
                    'image' => $category->image,
                    'product_count' => $category->products()->where('is_active', true)->count(),
                    'children' => $category->children->map(function ($child) {
                        return [
                            'id' => $child->id,
                            'name' => $child->name,
                            'description' => $child->description,
                            'slug' => $child->slug,
                            'image' => $child->image,
                            'product_count' => $child->products()->where('is_active', true)->count(),
                        ];
                    })
                ];
            });

        return response()->json($categories);
    }

    /**
     * Get products by category
     *
     * @param Request $request
     * @param int $categoryId
     * @return \Illuminate\Http\JsonResponse
     */
    public function products(Request $request, $categoryId)
    {
        $category = Category::active()->findOrFail($categoryId);
        
        // Get all category IDs (including children)
        $categoryIds = $this->getCategoryIds($category);
        
        $products = Product::where('is_active', true)
            ->whereIn('category_id', $categoryIds)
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
                    'slug' => $product->slug,
                    'formatted_price' => $product->getFormattedPrice(),
                ];
            });

        return response()->json([
            'category' => [
                'id' => $category->id,
                'name' => $category->name,
                'description' => $category->description,
                'slug' => $category->slug,
            ],
            'products' => $products
        ]);
    }

    /**
     * Get all category IDs including children recursively
     *
     * @param Category $category
     * @return array
     */
    private function getCategoryIds($category)
    {
        $ids = [$category->id];
        
        foreach ($category->children as $child) {
            $ids = array_merge($ids, $this->getCategoryIds($child));
        }
        
        return $ids;
    }
} 