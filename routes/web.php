<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\SubscriptionPackageController;
use App\Http\Controllers\Admin\VendorController;
use App\Http\Controllers\Admin\PaymentGatewayController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Vendor\DashboardController as VendorDashboardController;
use App\Http\Controllers\Vendor\ProductController;
use App\Http\Controllers\Vendor\OrderController;
use App\Http\Controllers\Vendor\TelegramBotController;
use App\Http\Controllers\Vendor\SubscriptionController;
use App\Http\Controllers\Vendor\PaymentGatewayController as VendorPaymentGatewayController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\FrontendController;
use App\Http\Controllers\Admin\FrontendSettingsController;
use App\Http\Controllers\CurrencyController;

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/about', [\App\Http\Controllers\AboutController::class, 'index'])->name('about');
Route::get('/blog', [\App\Http\Controllers\BlogController::class, 'index'])->name('blog');
Route::get('/contact', [\App\Http\Controllers\ContactController::class, 'index'])->name('contact');
Route::get('/pricing', [\App\Http\Controllers\PricingController::class, 'index'])->name('pricing');

// Admin Routes
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Subscription Packages
    Route::resource('subscription-packages', SubscriptionPackageController::class);
    Route::get('vendors/activity', [\App\Http\Controllers\Admin\VendorController::class, 'activity'])->name('vendors.activity');
    // Vendor Management
    Route::resource('vendors', VendorController::class);
    Route::post('vendors/{vendor}/toggle-status', [VendorController::class, 'toggleStatus'])->name('vendors.toggle-status');
    Route::post('vendors/{vendor}/login-as', [VendorController::class, 'loginAsVendor'])->name('vendors.login-as');
    Route::post('return-to-admin', [VendorController::class, 'returnToAdmin'])->name('return-to-admin');
   
    
    // Payment Gateways
    Route::resource('payment-gateways', PaymentGatewayController::class)->except(['update']);
    Route::post('payment-gateways/{gateway}/toggle-status', [\App\Http\Controllers\Admin\PaymentGatewayController::class, 'toggleStatus'])->name('payment-gateways.toggle-status');
    Route::post('payment-gateways/{gateway}/toggle-test-mode', [\App\Http\Controllers\Admin\PaymentGatewayController::class, 'toggleTestMode'])->name('payment-gateways.toggle-test-mode');
    Route::patch('payment-gateways/{gateway}', [\App\Http\Controllers\Admin\PaymentGatewayController::class, 'update'])->name('payment-gateways.update');
    Route::get('payment-gateways/webhooks', [\App\Http\Controllers\Admin\PaymentGatewayController::class, 'webhookDashboard'])->name('payment-gateways.webhooks');
    
    // Module Management
    Route::resource('modules', ModuleController::class);
    Route::post('modules/upload', [\App\Http\Controllers\Admin\ModuleController::class, 'upload'])->name('modules.upload');
    Route::post('modules/{module}/activate', [\App\Http\Controllers\Admin\ModuleController::class, 'activate'])->name('modules.activate');
    Route::post('modules/{module}/deactivate', [\App\Http\Controllers\Admin\ModuleController::class, 'deactivate'])->name('modules.deactivate');
    
    // Settings and Frontend
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::patch('/settings/{group}', [SettingsController::class, 'updateGroup'])->name('settings.update-group');
    Route::post('/settings/seed', [SettingsController::class, 'seedDefaults'])->name('settings.seed');
    
    // Currency Management
    Route::post('/settings/currencies', [SettingsController::class, 'currencies'])->name('settings.currencies');
    Route::post('/settings/set-currency', [SettingsController::class, 'setCurrency'])->name('settings.set-currency');
    Route::post('/settings/delete-currency', [SettingsController::class, 'deleteCurrency'])->name('settings.delete-currency');
    
    // Language Management
    Route::post('/settings/languages', [SettingsController::class, 'languages'])->name('settings.languages');
    Route::post('/settings/set-language', [SettingsController::class, 'setLanguage'])->name('settings.set-language');
    Route::post('/settings/delete-language', [SettingsController::class, 'deleteLanguage'])->name('settings.delete-language');
    
    Route::get('/frontend', [\App\Http\Controllers\Admin\FrontendSettingsController::class, 'index'])->name('frontend.index');
    Route::post('/frontend', [\App\Http\Controllers\Admin\FrontendSettingsController::class, 'update'])->name('frontend.update');
    Route::post('/frontend/hero', [\App\Http\Controllers\Admin\FrontendSettingsController::class, 'updateHero'])->name('frontend.hero');
    Route::post('/frontend/features', [\App\Http\Controllers\Admin\FrontendSettingsController::class, 'updateFeatures'])->name('frontend.features');
    Route::post('/frontend/footer', [\App\Http\Controllers\Admin\FrontendSettingsController::class, 'updateFooter'])->name('frontend.footer');
    
    Route::post('/settings/timezone', [\App\Http\Controllers\Admin\SettingsController::class, 'updateTimezone'])->name('settings.timezone');
    
    // Delivery Zones Management
    Route::resource('delivery-zones', \App\Http\Controllers\Admin\DeliveryZoneController::class)->except(['create', 'store', 'edit', 'update']);
    Route::post('delivery-zones/{deliveryZone}/toggle-status', [\App\Http\Controllers\Admin\DeliveryZoneController::class, 'toggleStatus'])->name('delivery-zones.toggle-status');
    
    // Products Management
    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class)->except(['create', 'store', 'edit', 'update']);
    Route::post('products/{product}/toggle-status', [\App\Http\Controllers\Admin\ProductController::class, 'toggleStatus'])->name('products.toggle-status');
    Route::post('products/{product}/toggle-featured', [\App\Http\Controllers\Admin\ProductController::class, 'toggleFeatured'])->name('products.toggle-featured');
    
    // Customers Management
    Route::resource('customers', \App\Http\Controllers\Admin\CustomerController::class)->except(['create', 'store', 'edit', 'update']);
    Route::post('customers/{customer}/toggle-status', [\App\Http\Controllers\Admin\CustomerController::class, 'toggleStatus'])->name('customers.toggle-status');
    Route::get('customers/{customer}/orders', [\App\Http\Controllers\Admin\CustomerController::class, 'orders'])->name('customers.orders');
    
    // Orders Management
    Route::resource('orders', \App\Http\Controllers\Admin\OrderController::class)->except(['create', 'store', 'edit', 'update']);
    Route::post('orders/bulk-update-status', [\App\Http\Controllers\Admin\OrderController::class, 'bulkUpdateStatus'])->name('orders.bulk-update-status');
    Route::post('orders/bulk-delete', [\App\Http\Controllers\Admin\OrderController::class, 'bulkDelete'])->name('orders.bulk-delete');
    Route::patch('orders/{id}/status', [\App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::patch('orders/{id}/payment-status', [\App\Http\Controllers\Admin\OrderController::class, 'updatePaymentStatus'])->name('orders.update-payment-status');
});

// Vendor Routes
Route::middleware(['auth', 'verified', 'role:vendor', 'maintenance'])->prefix('vendor')->name('vendor.')->group(function () {
    Route::get('/dashboard', [VendorDashboardController::class, 'index'])->name('dashboard');
    // Custom vendor pages
    Route::get('products', [\App\Http\Controllers\Vendor\ProductController::class, 'index'])->name('products.index');
    Route::resource('orders', \App\Http\Controllers\Vendor\OrderController::class)->names('orders');
Route::post('orders/bulk-update-status', [\App\Http\Controllers\Vendor\OrderController::class, 'bulkUpdateStatus'])->name('orders.bulk-update-status');
Route::post('orders/bulk-delete', [\App\Http\Controllers\Vendor\OrderController::class, 'bulkDelete'])->name('orders.bulk-delete');
Route::patch('orders/{id}/payment-status', [\App\Http\Controllers\Vendor\OrderController::class, 'updatePaymentStatus'])->name('orders.update-payment-status');
    Route::view('telegram-bot', 'vendor.telegram-bot.telegram-bot')->name('telegram-bot.index');
    Route::view('subscription', 'vendor.subscription.index')->name('subscription.index');
    
    // Products
    Route::resource('products', ProductController::class);
    Route::post('products/{product}/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggle-status');
    
    // Orders
    Route::get('orders', [\App\Http\Controllers\Vendor\OrderController::class, 'index'])->name('orders.index');
    Route::match(['post', 'patch'], 'orders/{order}/update-status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
    
    // Telegram Bot
    Route::resource('telegram-bot', TelegramBotController::class)->except(['destroy']);
    Route::view('telegram-bot', 'vendor.telegram-bot.telegram-bot')->name('telegram-bot.index');
    Route::post('telegram-bot/test-message', [TelegramBotController::class, 'testMessage'])->name('telegram-bot.test-message');
    Route::post('telegram-bot/setup-webhook', [TelegramBotController::class, 'setupWebhook'])->name('telegram-bot.setup-webhook');

    // Subscription Management
    Route::get('subscription', [SubscriptionController::class, 'index'])->name('subscription.index');
    Route::get('subscription/upgrade', [SubscriptionController::class, 'upgrade'])->name('subscription.upgrade');
    Route::get('subscription/trial', [SubscriptionController::class, 'trial'])->name('subscription.trial');
    Route::post('subscription/cancel', [SubscriptionController::class, 'cancel'])->name('subscription.cancel');
    Route::post('subscription/reactivate', [SubscriptionController::class, 'reactivate'])->name('subscription.reactivate');

    // Payment Gateways
    Route::resource('payment-gateways', VendorPaymentGatewayController::class)->names([
        'index' => 'payment-gateways.index',
        'create' => 'payment-gateways.create',
        'store' => 'payment-gateways.store',
        'edit' => 'payment-gateways.edit',
        'update' => 'payment-gateways.update',
        'destroy' => 'payment-gateways.destroy',
    ]);

    // Delivery Zones
    Route::resource('delivery-zones', \App\Http\Controllers\Vendor\DeliveryZoneController::class);
    Route::post('delivery-zones/{deliveryZone}/pricing', [\App\Http\Controllers\Vendor\DeliveryZoneController::class, 'storePricing'])->name('delivery-zones.store-pricing');
    Route::delete('delivery-zones/{deliveryZone}/pricing/{price}', [\App\Http\Controllers\Vendor\DeliveryZoneController::class, 'deletePricing'])->name('delivery-zones.delete-pricing');

    // Shop Settings
    Route::get('shop-settings', [\App\Http\Controllers\Vendor\ShopSettingsController::class, 'index'])->name('shop-settings.index');
    Route::patch('shop-settings', [\App\Http\Controllers\Vendor\ShopSettingsController::class, 'update'])->name('shop-settings.update');
    
    // Business Profile
    Route::get('business-profile', [\App\Http\Controllers\Vendor\BusinessProfileController::class, 'index'])->name('business-profile.index');
    Route::patch('business-profile', [\App\Http\Controllers\Vendor\BusinessProfileController::class, 'update'])->name('business-profile.update');
});

// Default dashboard route (redirects based on role)
Route::get('/dashboard', function () {
    $user = auth()->user();
    
    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    } elseif ($user->isVendor()) {
        return redirect()->route('vendor.dashboard');
    }
    
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/test-modal', function () {
    return view('test-modal');
});

Route::post('/currency/switch', [\App\Http\Controllers\CurrencyController::class, 'switch'])->name('currency.switch');

// Payment callback routes
Route::get('/payment/paystack/callback', [\App\Http\Controllers\Api\OrderController::class, 'paystackCallback']);
Route::get('/payment/paypal/success', [\App\Http\Controllers\Api\OrderController::class, 'paypalSuccess']);
Route::get('/payment/paypal/cancel', [\App\Http\Controllers\Api\OrderController::class, 'paypalCancel']);
Route::get('/payment/monnify/callback', [\App\Http\Controllers\Api\OrderController::class, 'monnifyCallback']);

// Vendor products routes
Route::resource('vendor/products', \App\Http\Controllers\Vendor\ProductController::class)->names('vendor.products');

// Delete product image
Route::delete('vendor/products/{product}/images/{index}', [\App\Http\Controllers\Vendor\ProductController::class, 'deleteImage'])->name('vendor.products.delete-image');
