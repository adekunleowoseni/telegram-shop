<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PaymentGateway;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymentVerificationService
{
    /**
     * Verify payment with the payment gateway
     */
    public function verifyPayment(Order $order, PaymentGateway $gateway, bool $allowReVerification = false): array
    {
        try {
            // Check if payment was already verified (unless re-verification is allowed)
            if ($order->payment_status === 'paid' && $order->paid_at && !$allowReVerification) {
                return [
                    'success' => true,
                    'status' => 'already_paid',
                    'message' => 'Payment already verified'
                ];
            }

            // Get transaction ID
            $transactionId = $order->transaction_id;
            if (!$transactionId) {
                return [
                    'success' => false,
                    'status' => 'error',
                    'message' => 'No transaction ID found'
                ];
            }

            // Verify based on gateway
            switch ($gateway->name) {
                case 'paystack':
                    return $this->verifyPaystackPayment($order, $gateway, $transactionId);
                case 'paypal':
                    return $this->verifyPayPalPayment($order, $gateway, $transactionId);
                case 'monnify':
                case 'monify':
                    return $this->verifyMonnifyPayment($order, $gateway, $transactionId);
                default:
                    return [
                        'success' => false,
                        'status' => 'error',
                        'message' => 'Unsupported payment gateway'
                    ];
            }
        } catch (\Exception $e) {
            Log::error('Payment verification failed', [
                'order_id' => $order->id,
                'gateway' => $gateway->name,
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'status' => 'error',
                'message' => 'Payment verification failed'
            ];
        }
    }

    /**
     * Verify Paystack payment
     */
    private function verifyPaystackPayment(Order $order, PaymentGateway $gateway, string $reference): array
    {
        $settings = $gateway->is_test_mode ? $gateway->test_settings : $gateway->settings;
        $secretKey = $settings['secret_key'] ?? '';

        if (!$secretKey) {
            return [
                'success' => false,
                'status' => 'error',
                'message' => 'Paystack secret key not configured'
            ];
        }

        $response = Http::withToken($secretKey)
            ->withOptions(['verify' => false])
            ->get("https://api.paystack.co/transaction/verify/{$reference}");

        if (!$response->ok()) {
            Log::error('Paystack verification failed', [
                'order_id' => $order->id,
                'reference' => $reference,
                'response' => $response->body()
            ]);
            
            return [
                'success' => false,
                'status' => 'error',
                'message' => 'Failed to verify payment with Paystack'
            ];
        }

        $data = $response->json();
        $transaction = $data['data'] ?? null;

        if (!$transaction) {
            return [
                'success' => false,
                'status' => 'error',
                'message' => 'Invalid response from Paystack'
            ];
        }

        // Verify payment details
        $verificationResult = $this->verifyPaymentDetails($order, $transaction, 'paystack');
        
        if ($verificationResult['success'] && $transaction['status'] === 'success') {
            return [
                'success' => true,
                'status' => 'paid',
                'message' => 'Payment verified successfully',
                'gateway_data' => $transaction
            ];
        }

        return [
            'success' => true,
            'status' => $transaction['status'] ?? 'pending',
            'message' => 'Payment not completed',
            'gateway_data' => $transaction
        ];
    }

    /**
     * Verify PayPal payment
     */
    private function verifyPayPalPayment(Order $order, PaymentGateway $gateway, string $paypalOrderId): array
    {
        $settings = $gateway->is_test_mode ? $gateway->test_settings : $gateway->settings;
        $clientId = $settings['client_id'] ?? '';
        $clientSecret = $settings['client_secret'] ?? '';

        if (!$clientId || !$clientSecret) {
            return [
                'success' => false,
                'status' => 'error',
                'message' => 'PayPal credentials not configured'
            ];
        }

        // Get access token
        $authResponse = Http::asForm()->withBasicAuth($clientId, $clientSecret)
            ->post('https://api-m.sandbox.paypal.com/v1/oauth2/token', [
                'grant_type' => 'client_credentials'
            ]);

        if (!$authResponse->ok()) {
            Log::error('PayPal auth failed', [
                'order_id' => $order->id,
                'response' => $authResponse->body()
            ]);
            
            return [
                'success' => false,
                'status' => 'error',
                'message' => 'PayPal authentication failed'
            ];
        }

        $accessToken = $authResponse->json()['access_token'];

        // Get order details
        $detailsResponse = Http::withToken($accessToken)
            ->get("https://api-m.sandbox.paypal.com/v2/checkout/orders/{$paypalOrderId}");

        if (!$detailsResponse->ok()) {
            Log::error('PayPal order verification failed', [
                'order_id' => $order->id,
                'paypal_order_id' => $paypalOrderId,
                'response' => $detailsResponse->body()
            ]);
            
            return [
                'success' => false,
                'status' => 'error',
                'message' => 'Failed to verify PayPal order'
            ];
        }

        $orderData = $detailsResponse->json();
        $status = $orderData['status'] ?? null;

        // Verify payment details
        $verificationResult = $this->verifyPaymentDetails($order, $orderData, 'paypal');
        
        if ($verificationResult['success'] && $status === 'COMPLETED') {
            return [
                'success' => true,
                'status' => 'paid',
                'message' => 'Payment verified successfully',
                'gateway_data' => $orderData
            ];
        }

        return [
            'success' => true,
            'status' => $status ?? 'pending',
            'message' => 'Payment not completed',
            'gateway_data' => $orderData
        ];
    }

    /**
     * Verify Monnify payment
     */
    private function verifyMonnifyPayment(Order $order, PaymentGateway $gateway, string $paymentReference): array
    {
        $settings = $gateway->is_test_mode ? $gateway->test_settings : $gateway->settings;
        $apiKey = $settings['api_key'] ?? '';
        $secretKey = $settings['secret_key'] ?? '';

        if (!$apiKey || !$secretKey) {
            return [
                'success' => false,
                'status' => 'error',
                'message' => 'Monnify credentials not configured'
            ];
        }

        $baseUrl = 'https://sandbox.monnify.com/api/v1';

        // Authenticate
        $authResponse = Http::withBasicAuth($apiKey, $secretKey)
            ->withOptions(['verify' => false]) // Disable SSL verification for local testing
            ->post("$baseUrl/auth/login");

        if (!$authResponse->ok()) {
            Log::error('Monnify auth failed', [
                'order_id' => $order->id,
                'response' => $authResponse->body()
            ]);
            
            return [
                'success' => false,
                'status' => 'error',
                'message' => 'Monnify authentication failed'
            ];
        }

        $accessToken = $authResponse->json()['responseBody']['accessToken'];

        // Check transaction status
        $statusResponse = Http::withToken($accessToken)
            ->withOptions(['verify' => false]) // Disable SSL verification for local testing
            ->get("$baseUrl/merchant/transactions/query", [
                'paymentReference' => $paymentReference
            ]);

        if (!$statusResponse->ok()) {
            Log::error('Monnify transaction verification failed', [
                'order_id' => $order->id,
                'payment_reference' => $paymentReference,
                'response' => $statusResponse->body()
            ]);
            
            return [
                'success' => false,
                'status' => 'error',
                'message' => 'Failed to verify Monnify transaction'
            ];
        }

        $transactionData = $statusResponse->json();
        $status = $transactionData['responseBody']['paymentStatus'] ?? null;

        // Verify payment details
        $verificationResult = $this->verifyPaymentDetails($order, $transactionData, 'monnify');
        
        if ($verificationResult['success'] && $status === 'PAID') {
            return [
                'success' => true,
                'status' => 'paid',
                'message' => 'Payment verified successfully',
                'gateway_data' => $transactionData
            ];
        }

        return [
            'success' => true,
            'status' => $status ?? 'pending',
            'message' => 'Payment not completed',
            'gateway_data' => $transactionData
        ];
    }

    /**
     * Verify payment details match order
     */
    private function verifyPaymentDetails(Order $order, array $gatewayData, string $gateway): array
    {
        $orderAmount = $order->total;
        $orderEmail = $order->customer_email;

        switch ($gateway) {
            case 'paystack':
                $gatewayAmount = ($gatewayData['amount'] ?? 0) / 100; // Convert from kobo
                $gatewayEmail = $gatewayData['customer']['email'] ?? '';
                break;
                
            case 'paypal':
                $gatewayAmount = $gatewayData['purchase_units'][0]['amount']['value'] ?? 0;
                $gatewayEmail = $gatewayData['payer']['email_address'] ?? '';
                break;
                
            case 'monnify':
                $gatewayAmount = $gatewayData['responseBody']['amount'] ?? 0;
                $gatewayEmail = $gatewayData['responseBody']['customer']['email'] ?? '';
                break;
                
            default:
                return [
                    'success' => false,
                    'message' => 'Unsupported gateway for verification'
                ];
        }

        // Verify amount
        if (abs($gatewayAmount - $orderAmount) > 0.01) {
            Log::warning('Payment amount mismatch', [
                'order_id' => $order->id,
                'order_amount' => $orderAmount,
                'gateway_amount' => $gatewayAmount,
                'gateway' => $gateway
            ]);
            
            return [
                'success' => false,
                'message' => 'Payment amount does not match order'
            ];
        }

        // Verify email (optional check)
        if ($gatewayEmail && $gatewayEmail !== $orderEmail) {
            Log::warning('Payment email mismatch', [
                'order_id' => $order->id,
                'order_email' => $orderEmail,
                'gateway_email' => $gatewayEmail,
                'gateway' => $gateway
            ]);
        }

        return [
            'success' => true,
            'message' => 'Payment details verified'
        ];
    }

    /**
     * Verify webhook signature for security
     */
    public function verifyWebhookSignature(string $gateway, string $payload, string $signature, array $settings): bool
    {
        switch ($gateway) {
            case 'paystack':
                return $this->verifyPaystackWebhook($payload, $signature, $settings);
            case 'paypal':
                return $this->verifyPayPalWebhook($payload, $signature, $settings);
            case 'monnify':
                return $this->verifyMonnifyWebhook($payload, $signature, $settings);
            default:
                return false;
        }
    }

    /**
     * Verify Paystack webhook signature
     */
    private function verifyPaystackWebhook(string $payload, string $signature, array $settings): bool
    {
        $secretKey = $settings['secret_key'] ?? '';
        $expectedSignature = hash_hmac('sha512', $payload, $secretKey);
        
        return hash_equals($expectedSignature, $signature);
    }

    /**
     * Verify PayPal webhook signature
     */
    private function verifyPayPalWebhook(string $payload, string $signature, array $settings): bool
    {
        // PayPal webhook verification is more complex
        // For now, we'll implement basic verification
        $webhookSecret = $settings['webhook_secret'] ?? '';
        
        if (!$webhookSecret) {
            return false;
        }

        $expectedSignature = hash_hmac('sha256', $payload, $webhookSecret);
        return hash_equals($expectedSignature, $signature);
    }

    /**
     * Verify Monnify webhook signature
     */
    private function verifyMonnifyWebhook(string $payload, string $signature, array $settings): bool
    {
        $secretKey = $settings['secret_key'] ?? '';
        $expectedSignature = hash_hmac('sha512', $payload, $secretKey);
        
        return hash_equals($expectedSignature, $signature);
    }
} 