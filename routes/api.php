<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// API root endpoint
Route::get('/', function () {
    return response()->json([
        'message' => 'Nexven API',
        'version' => '1.0.0',
        'status' => 'active',
        'endpoints' => [
            'GET /api/user' => 'Get authenticated user',
            'GET /api/settings/app' => 'Get app settings',
            'GET /api/vendors' => 'Get all vendors',
            'GET /api/vendors/active' => 'Get active vendors',
            'GET /api/vendors/{id}' => 'Get vendor by ID',
            'GET /api/products/search' => 'Search products',
            'GET /api/products/{id}' => 'Get product by ID',
            'GET /api/categories' => 'Get all categories',
            'POST /api/orders' => 'Create new order',
            'GET /api/orders/{id}' => 'Get order by ID',
        ]
    ]);
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Telegram bot info by vendor ID
Route::get('/telegram-bot/vendor/{vendorId}', [\App\Http\Controllers\Api\TelegramBotController::class, 'getVendorBotInfo']);

// App settings API endpoint
Route::get('/settings/app', [\App\Http\Controllers\Api\SettingsController::class, 'getAppSettings']);

// Vendors API endpoint
Route::get('/vendors', [\App\Http\Controllers\Api\VendorController::class, 'index']);
Route::get('/vendors/active', [\App\Http\Controllers\Api\VendorController::class, 'getActiveVendors']);

// Vendor API endpoint (must come after /vendors/active)
Route::get('/vendors/{vendorId}', [\App\Http\Controllers\Api\VendorController::class, 'show']);

// Products search API endpoint
Route::get('/products/search', [\App\Http\Controllers\Api\ProductController::class, 'search']);
Route::get('/products/{id}', [\App\Http\Controllers\Api\ProductController::class, 'show']);

// Categories API endpoints
Route::get('/categories', [\App\Http\Controllers\Api\CategoryController::class, 'index']);
Route::get('/categories/{categoryId}/products', [\App\Http\Controllers\Api\CategoryController::class, 'products']);

// Vendor products API endpoint
Route::get('/vendors/{vendorId}/products', [\App\Http\Controllers\Api\VendorController::class, 'getProducts']);
Route::get('/vendors/{vendorId}/products/{productId}', [\App\Http\Controllers\Api\VendorController::class, 'getProduct']);

// Orders API endpoints
Route::post('/orders', [\App\Http\Controllers\Api\OrderController::class, 'store']);
Route::get('/orders/{order}', [\App\Http\Controllers\Api\OrderController::class, 'show']);
Route::post('/orders/{order}/pay', [\App\Http\Controllers\Api\OrderController::class, 'pay']);
Route::post('/orders/{order}/mark-received', [\App\Http\Controllers\Api\OrderController::class, 'markAsReceived']);
Route::get('/orders/{order}/check-monnify', [\App\Http\Controllers\Api\OrderController::class, 'checkMonnifyPaymentStatus']);
Route::get('/orders/{order}/check-paypal', [\App\Http\Controllers\Api\OrderController::class, 'checkPayPalPaymentStatus']);
Route::get('/orders/{order}/check-paystack', [\App\Http\Controllers\Api\OrderController::class, 'checkPaystackPaymentStatus']);

// Vendor notification API endpoint
Route::post('/vendors/{vendorId}/notify', [\App\Http\Controllers\Api\VendorController::class, 'notify']);

// Payment gateways API endpoint
Route::get('/vendors/{vendorId}/gateways', [\App\Http\Controllers\Api\VendorController::class, 'getGateways']);

// Payment callback routes
Route::get('/payment/paystack/callback', [\App\Http\Controllers\Api\OrderController::class, 'paystackCallback']);
Route::get('/payment/paypal/success', [\App\Http\Controllers\Api\OrderController::class, 'paypalSuccess']);
Route::get('/payment/paypal/cancel', [\App\Http\Controllers\Api\OrderController::class, 'paypalCancel']);
Route::get('/payment/monnify/callback', [\App\Http\Controllers\Api\OrderController::class, 'monnifyCallback']);

// Webhook routes
Route::post('/webhook/paystack', [\App\Http\Controllers\Api\OrderController::class, 'paystackWebhook']);
Route::post('/webhook/paypal', [\App\Http\Controllers\Api\OrderController::class, 'paypalWebhook']);
Route::post('/webhook/monnify', [\App\Http\Controllers\Api\OrderController::class, 'monnifyWebhook']); 