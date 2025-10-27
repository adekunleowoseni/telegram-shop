<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    /**
     * Get app settings
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAppSettings()
    {
        return response()->json([
            'app_name' => Setting::getValue('app_name', 'Nexven Shop'),
            'app_description' => Setting::getValue('app_description', 'Your trusted online marketplace'),
            'company_name' => Setting::getValue('company_name', 'Nexven'),
            'contact_email' => Setting::getValue('contact_email'),
            'contact_phone' => Setting::getValue('contact_phone'),
            'bot_token' => Setting::getValue('bot_token'),
            'help_message' => Setting::getValue('help_message'),
        ]);
    }
} 