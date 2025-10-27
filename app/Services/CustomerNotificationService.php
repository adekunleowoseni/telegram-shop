<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;

class CustomerNotificationService
{
    /**
     * Send order confirmation to customer via Telegram
     */
    public function sendOrderConfirmation(Order $order)
    {
        // Only send if customer has a Telegram user ID
        if (!$order->customer_id) {
            \Log::info('No customer_id found for order, skipping notification', [
                'order_id' => $order->id,
                'customer_id' => $order->customer_id
            ]);
            return false;
        }

        try {
            // Get vendor information
            $vendor = $order->user;
            
            // Get product information
            $products = $order->products;
            $productNames = collect($products)->pluck('name')->implode(', ');
            
            // Format the message
            $message = $this->formatOrderConfirmationMessage($order, $vendor, $productNames);
            
            \Log::info('Sending order confirmation to customer', [
                'order_id' => $order->id,
                'customer_id' => $order->customer_id,
                'message_length' => strlen($message)
            ]);
            
            // Send via Telegram bot
            return $this->sendTelegramMessage($order->customer_id, $message);
            
        } catch (\Exception $e) {
            \Log::error('Failed to send order confirmation to customer', [
                'order_id' => $order->id,
                'customer_id' => $order->customer_id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Format the order confirmation message
     */
    private function formatOrderConfirmationMessage(Order $order, $vendor, string $productNames): string
    {
        $message = "🎉 *Payment Confirmed!*\n\n";
        $message .= "Your payment has been successfully processed.\n\n";
        
        $message .= "📋 *Order Details:*\n";
        $message .= "• Order #: `{$order->order_number}`\n";
        $message .= "• Products: {$productNames}\n";
        $message .= "• Amount: $" . number_format($order->total, 2) . "\n";
        $message .= "• Payment Status: ✅ Paid\n\n";
        
        $message .= "📍 *Delivery Information:*\n";
        $message .= "• Name: {$order->customer_name}\n";
        $message .= "• Address: {$order->customer_address}\n";
        $message .= "• Phone: {$order->customer_phone}\n";
        $message .= "• Email: {$order->customer_email}\n\n";
        
        $message .= "🏪 *Vendor Information:*\n";
        $message .= "• Shop: " . ($vendor->company_name ?: $vendor->name) . "\n";
        $message .= "• Contact: " . ($vendor->phone ?: 'Not provided') . "\n\n";
        
        $message .= "📦 *Order Status:* Processing\n";
        $message .= "Your order is being prepared for delivery.\n\n";
        
        $message .= "Thank you for your purchase! 🙏";
        
        return $message;
    }

    /**
     * Send message via Telegram bot
     */
    private function sendTelegramMessage($chatId, string $message): bool
    {
        try {
            // Get the bot token from environment or vendor settings
            $botToken = env('TELEGRAM_BOT_TOKEN');
            
            if (!$botToken) {
                \Log::error('Telegram bot token not configured');
                return false;
            }
            
            $response = Http::post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $message,
                'parse_mode' => 'Markdown'
            ]);
            
            if ($response->successful()) {
                \Log::info('Order confirmation sent to customer', [
                    'customer_id' => $chatId,
                    'response' => $response->json()
                ]);
                return true;
            } else {
                \Log::error('Failed to send Telegram message', [
                    'chat_id' => $chatId,
                    'response' => $response->body()
                ]);
                return false;
            }
            
        } catch (\Exception $e) {
            \Log::error('Exception sending Telegram message', [
                'chat_id' => $chatId,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }
} 