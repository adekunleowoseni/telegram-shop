<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Setting;
use App\Models\TelegramBot;

class TelegramBotController extends Controller
{
    /**
     * Get the Telegram bot info for a vendor by vendor ID.
     *
     * @param int $vendorId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getVendorBotInfo($vendorId)
    {
        $vendor = User::where('role', 'vendor')->with(['vendorSubscription.subscriptionPackage', 'telegramBot'])->find($vendorId);
        if (!$vendor) {
            return response()->json(['error' => 'Vendor not found'], 404);
        }

        $subscription = $vendor->vendorSubscription;
        $package = $subscription ? $subscription->subscriptionPackage : null;
        $hasTelegramBot = $package && ($package->telegram_bot ?? false);

        if ($hasTelegramBot && $vendor->telegramBot && $vendor->telegramBot->isConfigured()) {
            // Vendor can use their own bot
            return response()->json([
                'bot_token' => $vendor->telegramBot->bot_token,
                'bot_username' => $vendor->telegramBot->bot_username,
                'webhook_url' => $vendor->telegramBot->webhook_url,
                'source' => 'vendor',
            ]);
        } else {
            // Use admin bot from settings
            return response()->json([
                'bot_token' => Setting::getValue('bot_token'),
                'bot_username' => Setting::getValue('bot_username'),
                'webhook_url' => Setting::getValue('bot_webhook_url'),
                'source' => 'admin',
            ]);
        }
    }
} 