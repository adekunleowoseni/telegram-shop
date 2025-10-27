<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\VendorPaymentGateway;
use App\Models\PaymentGateway;

class VendorController extends Controller
{
    /**
     * Get all vendors
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $vendors = User::where('role', 'vendor')
            ->select('id', 'name', 'email', 'company_name', 'phone', 'address')
            ->get();
        
        return response()->json($vendors);
    }

    /**
     * Get all active vendors with bot tokens
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getActiveVendors()
    {
        $vendors = User::where('role', 'vendor')
            ->where('is_active', true)
            ->whereHas('telegramBot', function ($query) {
                $query->where('is_active', true)
                      ->whereNotNull('bot_token')
                      ->where('bot_token', '!=', '');
            })
            ->with(['telegramBot' => function ($query) {
                $query->select('user_id', 'bot_token', 'welcome_message', 'is_active');
            }])
            ->select('id', 'name', 'email', 'company_name', 'phone', 'address')
            ->get()
            ->map(function ($vendor) {
                return [
                    'id' => $vendor->id,
                    'name' => $vendor->name,
                    'email' => $vendor->email,
                    'company_name' => $vendor->company_name,
                    'phone' => $vendor->phone,
                    'address' => $vendor->address,
                    'bot_token' => $vendor->telegramBot->bot_token,
                    'welcome_message' => $vendor->telegramBot->welcome_message,
                ];
            });
        
        return response()->json($vendors);
    }

    /**
     * Get vendor information by ID
     *
     * @param int $vendorId
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($vendorId)
    {
        $vendor = User::where('role', 'vendor')->find($vendorId);
        
        if (!$vendor) {
            return response()->json(['error' => 'Vendor not found'], 404);
        }

        return response()->json([
            'id' => $vendor->id,
            'name' => $vendor->name,
            'email' => $vendor->email,
            'company_name' => $vendor->company_name,
            'phone' => $vendor->phone,
            'address' => $vendor->address,
            'welcome_message' => $vendor->welcome_message ?? null,
        ]);
    }

    /**
     * Get products for a specific vendor
     *
     * @param int $vendorId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getProducts($vendorId)
    {
        $vendor = User::where('role', 'vendor')->find($vendorId);
        
        if (!$vendor) {
            return response()->json(['error' => 'Vendor not found'], 404);
        }

        $products = Product::where('user_id', $vendorId)
            ->where('is_active', true)
            ->with('category')
            ->select('id', 'name', 'description', 'price', 'compare_price', 'inventory', 'product_type', 'images', 'slug')
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'description' => $product->description,
                    'price' => $product->price,
                    'compare_price' => $product->compare_price,
                    'inventory' => $product->inventory,
                    'product_type' => $product->product_type,
                    'category' => $product->category ? $product->category->name : null,
                    'main_image' => $product->getMainImage(),
                    'slug' => $product->slug,
                    'formatted_price' => $product->getFormattedPrice(),
                ];
            });

        return response()->json($products);
    }

    /**
     * Get a specific product for a vendor
     *
     * @param int $vendorId
     * @param int $productId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getProduct($vendorId, $productId)
    {
        $vendor = User::where('role', 'vendor')->find($vendorId);
        
        if (!$vendor) {
            return response()->json(['error' => 'Vendor not found'], 404);
        }

        $product = Product::where('user_id', $vendorId)
            ->where('id', $productId)
            ->where('is_active', true)
            ->with('category')
            ->first();

        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }

        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'description' => $product->description,
            'price' => $product->price,
            'compare_price' => $product->compare_price,
            'inventory' => $product->inventory,
            'product_type' => $product->product_type,
            'category' => $product->category ? $product->category->name : null,
            'main_image' => $product->getMainImage(),
            'images' => $product->images,
            'slug' => $product->slug,
            'formatted_price' => $product->getFormattedPrice(),
        ]);
    }

    /**
     * Send notification to vendor
     *
     * @param int $vendorId
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function notify($vendorId, Request $request)
    {
        $vendor = User::where('role', 'vendor')->find($vendorId);
        
        if (!$vendor) {
            return response()->json(['error' => 'Vendor not found'], 404);
        }

        $message = $request->input('message');
        
        // For now, just return success. In a real implementation, you might:
        // - Send email notification
        // - Send SMS
        // - Store in database
        // - Send to Telegram bot
        
        return response()->json(['success' => true, 'message' => 'Notification sent']);
    }

    /**
     * Get payment gateways for a vendor
     *
     * @param int $vendorId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getGateways($vendorId)
    {
        $vendor = User::where('role', 'vendor')->find($vendorId);
        if (!$vendor) {
            return response()->json(['error' => 'Vendor not found'], 404);
        }

        // Check if vendor's subscription allows custom payment gateways
        $hasCustom = $vendor->hasSubscriptionFeature('custom_payment_gateway');

        $usingAdminGateways = false;
        if (!$hasCustom) {
            // Use admin's gateways from payment_gateways table
            $gateways = \App\Models\PaymentGateway::where('is_active', true)->get();
            $usingAdminGateways = true;
        } else {
            // Use vendor's gateways if allowed
            $gateways = VendorPaymentGateway::where('vendor_id', $vendorId)->active()->get();
            // If vendor has none, fallback to admin's (platform) gateways
            if ($gateways->isEmpty()) {
                $gateways = \App\Models\PaymentGateway::where('is_active', true)->get();
                $usingAdminGateways = true;
            }
        }

        // Format gateways for API response
        $formatted = $gateways->map(function ($gw) use ($usingAdminGateways) {
            return [
                'id' => $gw->id,
                'name' => $gw->name,
                'display_name' => $gw->display_name,
                'type' => $gw->type,
                'payment_link' => $usingAdminGateways ? null : ($gw->payment_link ?? null),
                'settings' => $gw->settings,
                'is_active' => $gw->is_active,
                'is_test_mode' => $gw->is_test_mode,
                'transaction_fee' => $gw->transaction_fee,
                'fixed_fee' => $gw->fixed_fee,
                'supported_currencies' => $gw->supported_currencies,
                'description' => $gw->description ?? null,
            ];
        })->values();

        return response()->json([
            'using_admin_gateways' => $usingAdminGateways,
            'gateways' => $formatted
        ]);
    }
} 