<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\PaymentGateway;
use App\Models\PaymentTransaction;
use App\Services\CustomerNotificationService;
use App\Services\PaymentVerificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    protected $notificationService;
    protected $verificationService;

    public function __construct(
        CustomerNotificationService $notificationService,
        PaymentVerificationService $verificationService
    ) {
        $this->notificationService = $notificationService;
        $this->verificationService = $verificationService;
    }

    /**
     * Create a new order
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'vendor_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string',
        ]);

        // Debug logging
        \Log::info('🔍 DEBUG: Order creation request received', [
            'all_data' => $request->all(),
            'telegram_user_id' => $request->input('telegram_user_id'),
            'has_telegram_user_id' => $request->has('telegram_user_id')
        ]);

        $product = Product::find($request->product_id);
        
        if (!$product || $product->user_id != $request->vendor_id) {
            return response()->json(['error' => 'Product not found'], 404);
        }

        // Calculate total (quantity is always 1 for Telegram orders)
        $total = $product->price;
        $subtotal = $product->price; // Same as total for single item orders

        // Create order
        $orderData = [
            'user_id' => $request->vendor_id,
            'order_number' => 'ORD-' . strtoupper(Str::random(8)),
            'customer_id' => $request->telegram_user_id ?? null, // Save Telegram user ID if present
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'customer_address' => $request->customer_address,
            'subtotal' => $subtotal,
            'total' => $total,
            'status' => 'pending',
            'payment_status' => 'pending',
            'products' => [
                [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => 1,
                    'image' => $product->images[0] ?? null,
                ]
            ],
        ];

        // Debug logging before order creation
        \Log::info('🔍 DEBUG: Creating order with data', [
            'order_data' => $orderData,
            'customer_id' => $orderData['customer_id']
        ]);

        $order = Order::create($orderData);

        // Debug logging after order creation
        \Log::info('🔍 DEBUG: Order created successfully', [
            'order_id' => $order->id,
            'customer_id' => $order->customer_id,
            'telegram_user_id_saved' => $order->customer_id
        ]);

        // Update inventory
        $product->decrement('inventory', 1); // Decrement by 1 for Telegram orders

        return response()->json([
            'success' => true,
            'order' => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'total' => $order->total,
                'status' => $order->status,
                'payment_status' => $order->payment_status,
            ]
        ]);
    }

    /**
     * Process payment for an order
     *
     * @param int $orderId
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function processPayment($orderId, Request $request)
    {
        $order = Order::find($orderId);
        
        if (!$order) {
            return response()->json(['error' => 'Order not found'], 404);
        }

        $request->validate([
            'payment_method' => 'required|string',
            'payment_data' => 'required|array',
        ]);

        // For now, just mark as paid
        // In a real implementation, you would:
        // - Process payment through gateway
        // - Verify payment success
        // - Handle payment failures
        
        $order->update([
            'payment_status' => 'paid',
            'status' => 'processing',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Payment processed successfully',
            'order' => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'payment_status' => $order->payment_status,
                'status' => $order->status,
            ]
        ]);
    }

    /**
     * Generate payment link for an order (supports Monnify)
     */
    public function pay($orderId, Request $request)
    {
        $order = Order::findOrFail($orderId);
        $gatewayId = $request->input('gateway_id');
        $gateway = PaymentGateway::findOrFail($gatewayId);

        // Use correct credentials based on is_test_mode
        $settings = $gateway->is_test_mode ? ($gateway->test_settings ?? []) : ($gateway->settings ?? []);
        $gateway->active_settings = $settings; // Attach for use in helpers

        \Log::info('PAYMENT REQUEST', [
            'order_id' => $order->id,
            'gateway_id' => $gateway->id,
            'gateway_name' => $gateway->name,
            'is_test_mode' => $gateway->is_test_mode,
            'payment_url' => $gateway->payment_url,
            'test_payment_url' => $gateway->test_payment_url,
            'has_secret_key' => !empty($settings['secret_key']),
            'has_test_secret_key' => !empty($settings['secret_key']),
        ]);

        // Use static payment_url if set, otherwise generate dynamically
        $paymentUrl = null;
        if ($gateway->is_test_mode && !empty($gateway->test_payment_url)) {
            $paymentUrl = $gateway->test_payment_url;
            \Log::info('Using static test payment URL', ['url' => $paymentUrl]);
        } elseif (!$gateway->is_test_mode && !empty($gateway->payment_url)) {
            $paymentUrl = $gateway->payment_url;
            \Log::info('Using static live payment URL', ['url' => $paymentUrl]);
        }

        if (!$paymentUrl) {
            \Log::info('Generating dynamic payment URL', [
                'gateway' => $gateway->name,
                'mode' => $gateway->is_test_mode ? 'test' : 'live'
            ]);
            try {
                switch ($gateway->name) {
                    case 'monnify':
                    case 'monify':
                        $paymentUrl = $this->createMonnifySession($order, $gateway, $settings);
                        break;
                    case 'paypal':
                        $paymentUrl = $this->createPayPalSession($order, $gateway, $settings);
                        break;
                    case 'paystack':
                        $paymentUrl = $this->createPaystackSession($order, $gateway, $settings);
                        break;
                    // Add other gateways here as needed
                    default:
                        \Log::error('PAYMENT DEBUG: Unsupported gateway', ['gateway' => $gateway->name]);
                        return response()->json(['error' => 'Unsupported gateway'], 400);
                }
            } catch (\Throwable $e) {
                \Log::error('PAYMENT DEBUG: Exception during payment link generation', [
                    'gateway' => $gateway->name,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
                return response()->json(['error' => 'Could not generate payment link'], 500);
            }
        }

        if (!$paymentUrl) {
            \Log::error('PAYMENT DEBUG: Could not generate payment link', [
                'gateway' => $gateway->name,
                'mode' => $gateway->is_test_mode ? 'test' : 'live',
                'settings' => $settings,
            ]);
            return response()->json(['error' => 'Could not generate payment link'], 500);
        }

        // Store the payment gateway ID in the order
        $order->update(['payment_gateway_id' => $gateway->id]);

        \Log::info('PAYMENT URL GENERATED', [
            'order_id' => $order->id,
            'gateway' => $gateway->name,
            'payment_url' => $paymentUrl,
            'confirmation_method' => $gateway->confirmation_method ?? 'polling'
        ]);

        return response()->json([
            'payment_url' => $paymentUrl,
            'confirmation_method' => $gateway->confirmation_method ?? 'polling',
        ]);
    }

    /**
     * Create a Monnify payment session and return the checkout URL
     */
    protected function createMonnifySession($order, $gateway, $settings)
    {
        $baseUrl = 'https://sandbox.monnify.com/api/v1';
        $apiKey = $settings['api_key'] ?? '';
        $secretKey = $settings['secret_key'] ?? '';
        $contractCode = $settings['contract_code'] ?? '';

        // 1. Authenticate to get access token
        $authResponse = Http::withBasicAuth($apiKey, $secretKey)
            ->post("$baseUrl/auth/login");
        if (!$authResponse->ok() || empty($authResponse['responseBody']['accessToken'])) {
            return null;
        }
        $accessToken = $authResponse['responseBody']['accessToken'];

        // 2. Create a payment session
        $amount = $order->total;
        $customerName = $order->customer_name;
        $customerEmail = $order->customer_email;
        $paymentReference = 'ORD-' . $order->id . '-' . time();

        $paymentResponse = Http::withToken($accessToken)
            ->post("$baseUrl/merchant/transactions/init-transaction", [
                'amount' => $amount,
                'customerName' => $customerName,
                'customerEmail' => $customerEmail,
                'paymentReference' => $paymentReference,
                'paymentDescription' => 'Order #' . $order->order_number,
                'currencyCode' => 'NGN',
                'contractCode' => $contractCode,
                'redirectUrl' => url('/payment/monnify/callback?order=' . $order->id),
            ]);

        if (!$paymentResponse->ok() || empty($paymentResponse['responseBody']['checkoutUrl'])) {
            return null;
        }

        // Optionally, save paymentReference to the order for later verification
        $order->update(['transaction_id' => $paymentReference]);

        return $paymentResponse['responseBody']['checkoutUrl'];
    }

    /**
     * Create a PayPal payment session and return the approval URL (REST API version)
     */
    protected function createPayPalSession($order, $gateway, $settings)
    {
        $clientId = $settings['client_id'] ?? '';
        $clientSecret = $settings['client_secret'] ?? '';

        // 1. Get access token
        $authResponse = \Http::asForm()->withBasicAuth($clientId, $clientSecret)
            ->post('https://api-m.sandbox.paypal.com/v1/oauth2/token', [
                'grant_type' => 'client_credentials'
            ]);
        if (!$authResponse->ok() || empty($authResponse['access_token'])) {
            \Log::error('PayPal auth failed: ' . $authResponse->body());
            return null;
        }
        $accessToken = $authResponse['access_token'];

        // 2. Create order
        $orderResponse = \Http::withToken($accessToken)
            ->post('https://api-m.sandbox.paypal.com/v2/checkout/orders', [
                "intent" => "CAPTURE",
                "purchase_units" => [[
                    "amount" => [
                        "currency_code" => "USD",
                        "value" => $order->total
                    ],
                    "description" => "Order #" . $order->order_number
                ]],
                "application_context" => [
                    "cancel_url" => url('/payment/paypal/cancel?order=' . $order->id),
                    "return_url" => url('/payment/paypal/success?order=' . $order->id),
                ]
            ]);
        if (!$orderResponse->ok() || empty($orderResponse['links'])) {
            \Log::error('PayPal order create failed: ' . $orderResponse->body());
            return null;
        }

        // Find approval link
        foreach ($orderResponse['links'] as $link) {
            if ($link['rel'] === 'approve') {
                $order->update(['transaction_id' => $orderResponse['id']]);
                return $link['href'];
            }
        }
        return null;
    }

    /**
     * Create a Paystack payment session and return the authorization URL
     */
    protected function createPaystackSession($order, $gateway, $settings)
    {
        $secretKey = $settings['secret_key'] ?? '';
        
        if (empty($secretKey)) {
            \Log::error('Paystack secret key not configured', [
                'order_id' => $order->id,
                'gateway_id' => $gateway->id,
                'is_test_mode' => $gateway->is_test_mode
            ]);
            return null;
        }

        $callbackUrl = url('/payment/paystack/callback?order=' . $order->id);
        $reference = 'ORD-' . $order->id . '-' . time();
        $amount = intval($order->total * 100); // Paystack expects amount in kobo

        \Log::info('Creating Paystack payment session', [
            'order_id' => $order->id,
            'amount' => $amount,
            'reference' => $reference,
            'email' => $order->customer_email,
            'callback_url' => $callbackUrl
        ]);

        try {
            $response = \Http::withToken($secretKey)
                ->withOptions(['verify' => false]) // Disable SSL verification for local testing
                ->post('https://api.paystack.co/transaction/initialize', [
                    'email' => $order->customer_email,
                    'amount' => $amount,
                    'reference' => $reference,
                    'callback_url' => $callbackUrl,
                    'metadata' => [
                        'order_id' => $order->id,
                        'customer_name' => $order->customer_name,
                    ],
                ]);

            \Log::info('Paystack API response', [
                'order_id' => $order->id,
                'status_code' => $response->status(),
                'response_body' => $response->json()
            ]);

            if (!$response->ok()) {
                \Log::error('Paystack API error', [
                    'order_id' => $order->id,
                    'status_code' => $response->status(),
                    'response_body' => $response->body()
                ]);
                return null;
            }

            $data = $response->json();
            
            if (empty($data['data']['authorization_url'])) {
                \Log::error('Paystack response missing authorization_url', [
                    'order_id' => $order->id,
                    'response_data' => $data
                ]);
                return null;
            }

            // Save Paystack reference to the order for later verification
            $order->update(['transaction_id' => $data['data']['reference']]);

            \Log::info('Paystack payment session created successfully', [
                'order_id' => $order->id,
                'reference' => $data['data']['reference'],
                'authorization_url' => $data['data']['authorization_url']
            ]);

            return $data['data']['authorization_url'];

        } catch (\Exception $e) {
            \Log::error('Exception creating Paystack payment session', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return null;
        }
    }

    /**
     * Check Monnify payment status for an order
     */
    public function checkMonnifyPaymentStatus($orderId)
    {
        $order = Order::findOrFail($orderId);
        $gateway = PaymentGateway::where('name', 'monnify')->orWhere('name', 'monify')->firstOrFail();

        // Log verification attempt
        $this->logVerificationAttempt($order, $gateway, 'polling');

        // Use verification service
        $result = $this->verificationService->verifyPayment($order, $gateway, true);

        if ($result['success'] && $result['status'] === 'paid') {
            // Update order status
            $order->update([
                'payment_status' => 'paid',
                'status' => 'processing',
                'paid_at' => now(),
            ]);

            // Log successful payment
            $this->logSuccessfulPayment($order, $gateway, $result['gateway_data']);

            // Send notification to customer
            $this->notificationService->sendOrderConfirmation($order);

            return response()->json(['success' => true, 'status' => 'paid']);
        }

        // Log failed verification
        $this->logFailedVerification($order, $gateway, $result['message']);

        return response()->json([
            'success' => $result['success'],
            'status' => $result['status'],
            'message' => $result['message']
        ]);
    }

    /**
     * Check PayPal payment status for an order
     */
    public function checkPayPalPaymentStatus($orderId)
    {
        $order = Order::findOrFail($orderId);
        $gateway = PaymentGateway::where('name', 'paypal')->firstOrFail();

        // Log verification attempt
        $this->logVerificationAttempt($order, $gateway, 'polling');

        // Use verification service
        $result = $this->verificationService->verifyPayment($order, $gateway, true);

        if ($result['success'] && $result['status'] === 'paid') {
            // Update order status
            $order->update([
                'payment_status' => 'paid',
                'status' => 'processing',
                'paid_at' => now(),
            ]);

            // Log successful payment
            $this->logSuccessfulPayment($order, $gateway, $result['gateway_data']);

            // Send notification to customer
            $this->notificationService->sendOrderConfirmation($order);

            return response()->json(['success' => true, 'status' => 'paid']);
        }

        // Log failed verification
        $this->logFailedVerification($order, $gateway, $result['message']);

        return response()->json([
            'success' => $result['success'],
            'status' => $result['status'],
            'message' => $result['message']
        ]);
    }

    /**
     * Check Paystack payment status for an order
     */
    public function checkPaystackPaymentStatus($orderId)
    {
        $order = Order::findOrFail($orderId);
        $gateway = PaymentGateway::where('name', 'paystack')->firstOrFail();

        // Log verification attempt
        $this->logVerificationAttempt($order, $gateway, 'polling');

        // Use verification service
        $result = $this->verificationService->verifyPayment($order, $gateway, true);

        if ($result['success'] && $result['status'] === 'paid') {
            // Update order status
            $order->update([
                'payment_status' => 'paid',
                'status' => 'processing',
                'paid_at' => now(),
            ]);

            // Log successful payment
            $this->logSuccessfulPayment($order, $gateway, $result['gateway_data']);

            // Send notification to customer
            $this->notificationService->sendOrderConfirmation($order);

            return response()->json(['success' => true, 'status' => 'paid']);
        }

        // Log failed verification
        $this->logFailedVerification($order, $gateway, $result['message']);

        return response()->json([
            'success' => $result['success'],
            'status' => $result['status'],
            'message' => $result['message']
        ]);
    }

    /**
     * Paystack webhook handler
     */
    public function paystackWebhook(Request $request)
    {
        $data = $request->all();
        $event = $data['event'] ?? null;
        $reference = $data['data']['reference'] ?? null;
        
        if ($event === 'charge.success' && $reference) {
            $order = Order::where('transaction_id', $reference)->first();
            if ($order) {
                $gateway = PaymentGateway::where('name', 'paystack')->first();
                if ($gateway && ($gateway->confirmation_method ?? 'polling') === 'webhook') {
                    
                    // Verify webhook signature
                    $signature = $request->header('X-Paystack-Signature');
                    $settings = $gateway->is_test_mode ? $gateway->test_settings : $gateway->settings;
                    
                    if (!$this->verificationService->verifyWebhookSignature('paystack', $request->getContent(), $signature, $settings)) {
                        Log::error('Paystack webhook signature verification failed', [
                            'order_id' => $order->id,
                            'reference' => $reference
                        ]);
                        return response()->json(['error' => 'Invalid signature'], 400);
                    }

                    // Log webhook received
                    $this->logWebhookReceived($order, $gateway, $data);

                    // Verify payment with gateway
                    $result = $this->verificationService->verifyPayment($order, $gateway, true);
                    
                    if ($result['success'] && $result['status'] === 'paid') {
                        // Update order status
                        $order->update([
                            'payment_status' => 'paid',
                            'status' => 'processing',
                            'paid_at' => now(),
                        ]);

                        // Log successful payment
                        $this->logSuccessfulPayment($order, $gateway, $result['gateway_data']);

                        // Send notification to customer
                        $this->notificationService->sendOrderConfirmation($order);
                    }
                }
            }
        }
        return response()->json(['success' => true]);
    }
    
    /**
     * PayPal webhook handler
     */
    public function paypalWebhook(Request $request)
    {
        $data = $request->all();
        $paypalOrderId = $data['resource']['id'] ?? null;
        $status = $data['resource']['status'] ?? null;
        
        if ($paypalOrderId && $status === 'COMPLETED') {
            $order = Order::where('transaction_id', $paypalOrderId)->first();
            if ($order) {
                $gateway = PaymentGateway::where('name', 'paypal')->first();
                if ($gateway && ($gateway->confirmation_method ?? 'polling') === 'webhook') {
                    
                    // Verify webhook signature
                    $signature = $request->header('X-PayPal-Signature');
                    $settings = $gateway->is_test_mode ? $gateway->test_settings : $gateway->settings;
                    
                    if (!$this->verificationService->verifyWebhookSignature('paypal', $request->getContent(), $signature, $settings)) {
                        Log::error('PayPal webhook signature verification failed', [
                            'order_id' => $order->id,
                            'paypal_order_id' => $paypalOrderId
                        ]);
                        return response()->json(['error' => 'Invalid signature'], 400);
                    }

                    // Log webhook received
                    $this->logWebhookReceived($order, $gateway, $data);

                    // Verify payment with gateway
                    $result = $this->verificationService->verifyPayment($order, $gateway, true);
                    
                    if ($result['success'] && $result['status'] === 'paid') {
                        // Update order status
                        $order->update([
                            'payment_status' => 'paid',
                            'status' => 'processing',
                            'paid_at' => now(),
                        ]);

                        // Log successful payment
                        $this->logSuccessfulPayment($order, $gateway, $result['gateway_data']);

                        // Send notification to customer
                        $this->notificationService->sendOrderConfirmation($order);
                    }
                }
            }
        }
        return response()->json(['success' => true]);
    }
    
    /**
     * Monnify webhook handler
     */
    public function monnifyWebhook(Request $request)
    {
        $data = $request->all();
        $paymentReference = $data['eventData']['paymentReference'] ?? null;
        $paymentStatus = $data['eventData']['paymentStatus'] ?? null;
        
        if ($paymentReference && $paymentStatus === 'PAID') {
            $order = Order::where('transaction_id', $paymentReference)->first();
            if ($order) {
                $gateway = PaymentGateway::where('name', 'monnify')->orWhere('name', 'monify')->first();
                if ($gateway && ($gateway->confirmation_method ?? 'polling') === 'webhook') {
                    
                    // Verify webhook signature
                    $signature = $request->header('X-Monnify-Signature');
                    $settings = $gateway->is_test_mode ? $gateway->test_settings : $gateway->settings;
                    
                    if (!$this->verificationService->verifyWebhookSignature('monnify', $request->getContent(), $signature, $settings)) {
                        Log::error('Monnify webhook signature verification failed', [
                            'order_id' => $order->id,
                            'payment_reference' => $paymentReference
                        ]);
                        return response()->json(['error' => 'Invalid signature'], 400);
                    }

                    // Log webhook received
                    $this->logWebhookReceived($order, $gateway, $data);

                    // Verify payment with gateway
                    $result = $this->verificationService->verifyPayment($order, $gateway, true);
                    
                    if ($result['success'] && $result['status'] === 'paid') {
                        // Update order status
                        $order->update([
                            'payment_status' => 'paid',
                            'status' => 'processing',
                            'paid_at' => now(),
                        ]);

                        // Log successful payment
                        $this->logSuccessfulPayment($order, $gateway, $result['gateway_data']);

                        // Send notification to customer
                        $this->notificationService->sendOrderConfirmation($order);
                    }
                }
            }
        }
        return response()->json(['success' => true]);
    }

    /**
     * Paystack callback handler
     */
    public function paystackCallback(Request $request)
    {
        $orderId = $request->query('order');
        $reference = $request->query('reference');
        $trxref = $request->query('trxref');

        \Log::info('Paystack callback received', [
            'order_id' => $orderId,
            'reference' => $reference,
            'trxref' => $trxref,
            'all_params' => $request->all()
        ]);

        if (!$orderId || !$reference) {
            return response()->json(['error' => 'Missing required parameters'], 400);
        }

        $order = Order::find($orderId);
        if (!$order) {
            return response()->json(['error' => 'Order not found'], 404);
        }

        // Update order with transaction reference if not already set
        if (!$order->transaction_id) {
            $order->update(['transaction_id' => $reference]);
        }

        // Check payment status
        $gateway = PaymentGateway::where('name', 'paystack')->first();
        if (!$gateway) {
            return response()->json(['error' => 'Paystack gateway not found'], 404);
        }

        // Log verification attempt
        $this->logVerificationAttempt($order, $gateway, 'callback');

        // Use verification service
        $result = $this->verificationService->verifyPayment($order, $gateway, true);

        if ($result['success'] && $result['status'] === 'paid') {
            // Update order status
            $order->update([
                'payment_status' => 'paid',
                'status' => 'processing',
                'paid_at' => now(),
            ]);

            // Log successful payment
            $this->logSuccessfulPayment($order, $gateway, $result['gateway_data']);

            // Send notification to customer
            $this->notificationService->sendOrderConfirmation($order);

            return response()->json([
                'success' => true,
                'message' => 'Payment successful',
                'order_id' => $order->id,
                'status' => 'paid'
            ]);
        }

        // Log failed verification
        $this->logFailedVerification($order, $gateway, $result['message']);

        return response()->json([
            'success' => false,
            'message' => 'Payment verification failed',
            'order_id' => $order->id,
            'status' => $result['status']
        ]);
    }

    /**
     * PayPal success callback handler
     */
    public function paypalSuccess(Request $request)
    {
        $orderId = $request->query('order');
        $token = $request->query('token');
        $PayerID = $request->query('PayerID');

        \Log::info('PayPal success callback received', [
            'order_id' => $orderId,
            'token' => $token,
            'PayerID' => $PayerID,
            'all_params' => $request->all()
        ]);

        if (!$orderId) {
            return response()->json(['error' => 'Missing order parameter'], 400);
        }

        $order = Order::find($orderId);
        if (!$order) {
            return response()->json(['error' => 'Order not found'], 404);
        }

        // Check payment status
        $gateway = PaymentGateway::where('name', 'paypal')->first();
        if (!$gateway) {
            return response()->json(['error' => 'PayPal gateway not found'], 404);
        }

        // Log verification attempt
        $this->logVerificationAttempt($order, $gateway, 'callback');

        // Use verification service
        $result = $this->verificationService->verifyPayment($order, $gateway, true);

        if ($result['success'] && $result['status'] === 'paid') {
            // Update order status
            $order->update([
                'payment_status' => 'paid',
                'status' => 'processing',
                'paid_at' => now(),
            ]);

            // Log successful payment
            $this->logSuccessfulPayment($order, $gateway, $result['gateway_data']);

            // Send notification to customer
            $this->notificationService->sendOrderConfirmation($order);

            return response()->json([
                'success' => true,
                'message' => 'Payment successful',
                'order_id' => $order->id,
                'status' => 'paid'
            ]);
        }

        // Log failed verification
        $this->logFailedVerification($order, $gateway, $result['message']);

        return response()->json([
            'success' => false,
            'message' => 'Payment verification failed',
            'order_id' => $order->id,
            'status' => $result['status']
        ]);
    }

    /**
     * PayPal cancel callback handler
     */
    public function paypalCancel(Request $request)
    {
        $orderId = $request->query('order');

        \Log::info('PayPal cancel callback received', [
            'order_id' => $orderId,
            'all_params' => $request->all()
        ]);

        if (!$orderId) {
            return response()->json(['error' => 'Missing order parameter'], 400);
        }

        $order = Order::find($orderId);
        if (!$order) {
            return response()->json(['error' => 'Order not found'], 404);
        }

        // Log cancellation
        \Log::info('PayPal payment cancelled by user', [
            'order_id' => $order->id,
            'customer_email' => $order->customer_email
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Payment cancelled by user',
            'order_id' => $order->id,
            'status' => 'cancelled'
        ]);
    }

    /**
     * Monnify callback handler
     */
    public function monnifyCallback(Request $request)
    {
        $orderId = $request->query('order');
        $paymentReference = $request->query('paymentReference');
        $transactionReference = $request->query('transactionReference');

        \Log::info('Monnify callback received', [
            'order_id' => $orderId,
            'paymentReference' => $paymentReference,
            'transactionReference' => $transactionReference,
            'all_params' => $request->all()
        ]);

        if (!$orderId || !$paymentReference) {
            return response()->json(['error' => 'Missing required parameters'], 400);
        }

        $order = Order::find($orderId);
        if (!$order) {
            return response()->json(['error' => 'Order not found'], 404);
        }

        // Update order with transaction reference if not already set
        if (!$order->transaction_id) {
            $order->update(['transaction_id' => $paymentReference]);
        }

        // Check payment status
        $gateway = PaymentGateway::where('name', 'monnify')->orWhere('name', 'monify')->first();
        if (!$gateway) {
            return response()->json(['error' => 'Monnify gateway not found'], 404);
        }

        // Log verification attempt
        $this->logVerificationAttempt($order, $gateway, 'callback');

        // Use verification service
        $result = $this->verificationService->verifyPayment($order, $gateway, true);

        if ($result['success'] && $result['status'] === 'paid') {
            // Update order status
            $order->update([
                'payment_status' => 'paid',
                'status' => 'processing',
                'paid_at' => now(),
            ]);

            // Log successful payment
            $this->logSuccessfulPayment($order, $gateway, $result['gateway_data']);

            // Send notification to customer
            $this->notificationService->sendOrderConfirmation($order);

            return response()->json([
                'success' => true,
                'message' => 'Payment successful',
                'order_id' => $order->id,
                'status' => 'paid'
            ]);
        }

        // Log failed verification
        $this->logFailedVerification($order, $gateway, $result['message']);

        return response()->json([
            'success' => false,
            'message' => 'Payment verification failed',
            'order_id' => $order->id,
            'status' => $result['status']
        ]);
    }

    /**
     * Show order details
     */
    public function show($orderId)
    {
        $order = Order::with('paymentGateway')->findOrFail($orderId);
        
        return response()->json([
            'id' => $order->id,
            'order_number' => $order->order_number,
            'total' => $order->total,
            'status' => $order->status,
            'payment_status' => $order->payment_status,
            'payment_gateway_id' => $order->payment_gateway_id,
            'transaction_id' => $order->transaction_id,
            'user_id' => $order->user_id, // Add vendor ID
            'customer_name' => $order->customer_name,
            'customer_email' => $order->customer_email,
            'customer_phone' => $order->customer_phone,
            'customer_address' => $order->customer_address,
            'created_at' => $order->created_at,
            'payment_gateway' => $order->paymentGateway ? [
                'id' => $order->paymentGateway->id,
                'name' => $order->paymentGateway->name,
                'display_name' => $order->paymentGateway->display_name,
            ] : null,
        ]);
    }

    /**
     * Mark order as received by customer
     */
    public function markAsReceived($orderId)
    {
        $order = Order::findOrFail($orderId);
        
        // Update order status to delivered
        $order->update([
            'status' => 'delivered',
            'delivered_at' => now(),
        ]);
        
        // Log the action
        Log::info('Order marked as received by customer', [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'customer_name' => $order->customer_name,
            'customer_email' => $order->customer_email,
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Order marked as received successfully',
            'order' => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'status' => $order->status,
            ]
        ]);
    }

    /**
     * Log payment verification attempt
     */
    private function logVerificationAttempt(Order $order, PaymentGateway $gateway, string $method): void
    {
        PaymentTransaction::updateOrCreate(
            [
                'order_id' => $order->id,
                'transaction_id' => $order->transaction_id,
            ],
            [
                'gateway_name' => $gateway->name,
                'amount' => $order->total,
                'currency' => 'USD',
                'customer_email' => $order->customer_email,
                'verification_attempts' => \DB::raw('verification_attempts + 1'),
                'last_verified_at' => now(),
                'metadata' => [
                    'verification_method' => $method,
                    'gateway_mode' => $gateway->is_test_mode ? 'test' : 'live'
                ]
            ]
        );
    }

    /**
     * Log successful payment
     */
    private function logSuccessfulPayment(Order $order, PaymentGateway $gateway, array $gatewayData): void
    {
        PaymentTransaction::updateOrCreate(
            [
                'order_id' => $order->id,
                'transaction_id' => $order->transaction_id,
            ],
            [
                'gateway_name' => $gateway->name,
                'amount' => $order->total,
                'currency' => 'USD',
                'status' => 'success',
                'gateway_response' => $gatewayData,
                'customer_email' => $order->customer_email,
                'webhook_verified' => true,
                'last_verified_at' => now(),
                'metadata' => [
                    'payment_verified_at' => now()->toISOString(),
                    'gateway_mode' => $gateway->is_test_mode ? 'test' : 'live'
                ]
            ]
        );

        Log::info('Payment verified successfully', [
            'order_id' => $order->id,
            'gateway' => $gateway->name,
            'amount' => $order->total,
            'transaction_id' => $order->transaction_id
        ]);
    }

    /**
     * Log failed verification
     */
    private function logFailedVerification(Order $order, PaymentGateway $gateway, string $errorMessage): void
    {
        PaymentTransaction::updateOrCreate(
            [
                'order_id' => $order->id,
                'transaction_id' => $order->transaction_id,
            ],
            [
                'gateway_name' => $gateway->name,
                'amount' => $order->total,
                'currency' => 'USD',
                'status' => 'pending',
                'error_message' => $errorMessage,
                'customer_email' => $order->customer_email,
                'last_verified_at' => now(),
                'metadata' => [
                    'last_error' => $errorMessage,
                    'gateway_mode' => $gateway->is_test_mode ? 'test' : 'live'
                ]
            ]
        );

        Log::warning('Payment verification failed', [
            'order_id' => $order->id,
            'gateway' => $gateway->name,
            'error' => $errorMessage
        ]);
    }

    /**
     * Log webhook received
     */
    private function logWebhookReceived(Order $order, PaymentGateway $gateway, array $webhookData): void
    {
        PaymentTransaction::updateOrCreate(
            [
                'order_id' => $order->id,
                'transaction_id' => $order->transaction_id,
            ],
            [
                'gateway_name' => $gateway->name,
                'amount' => $order->total,
                'currency' => 'USD',
                'customer_email' => $order->customer_email,
                'webhook_received' => true,
                'gateway_response' => $webhookData,
                'metadata' => [
                    'webhook_received_at' => now()->toISOString(),
                    'gateway_mode' => $gateway->is_test_mode ? 'test' : 'live'
                ]
            ]
        );

        Log::info('Webhook received', [
            'order_id' => $order->id,
            'gateway' => $gateway->name,
            'webhook_data' => $webhookData
        ]);
    }
} 