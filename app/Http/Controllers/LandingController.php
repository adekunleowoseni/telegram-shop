<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\SubscriptionPackage;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        // Fetch settings from database
        $settings = [
            'app_name' => Setting::getValue('app_name', config('app.name', 'Nexven')),
            'app_description' => Setting::getValue('app_description', 'A powerful SaaS platform for managing your business'),
            'app_currency' => Setting::getValue('app_currency', 'usd'),
            'currencies' => Setting::getValue('currencies', ['usd' => ['name' => 'US Dollar', 'symbol' => '$', 'rate' => 1]]),
            'social_facebook' => Setting::getValue('social_facebook', ''),
            'social_twitter' => Setting::getValue('social_twitter', ''),
            'social_linkedin' => Setting::getValue('social_linkedin', ''),
            'frontend_app_name' => Setting::getValue('frontend_app_name', 'Nexven'),
            'frontend_color_scheme' => Setting::getValue('frontend_color_scheme', '#3B82F6'),
        ];

        // Get currency symbol for pricing
        $currencySymbol = '$';
        if (isset($settings['currencies'][$settings['app_currency']])) {
            $currencySymbol = $settings['currencies'][$settings['app_currency']]['symbol'];
        }

        // Fetch subscription packages from database
        $packages = SubscriptionPackage::where('status', 'active')
            ->orderBy('price', 'asc')
            ->get();

        return view('landing', compact('settings', 'currencySymbol', 'packages'));
    }
}
