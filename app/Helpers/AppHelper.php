<?php

namespace App\Helpers;

use App\Models\Setting;

class AppHelper
{
    /**
     * Get the application logo path
     */
    public static function getLogo(): string
    {
        return Setting::getValue('app_logo', 'nexven.png');
    }

    /**
     * Get the application name
     */
    public static function getName(): string
    {
        return config('app.name', 'Nexven');
    }

    /**
     * Get the application description
     */
    public static function getDescription(): string
    {
        return Setting::getValue('app_description', 'Next generation e-commerce platform');
    }

    /**
     * Get the application currency
     */
    public static function getCurrency(): string
    {
        return Setting::getValue('app_currency', 'usd');
    }

    /**
     * Get the correct asset path for Vite assets
     */
    public static function getViteAsset(string $asset): string
    {
        if (app()->environment('local')) {
            return $asset;
        }

        $manifestPath = public_path('build/manifest.json');
        
        if (!file_exists($manifestPath)) {
            // Fallback to default asset names if manifest doesn't exist
            return match($asset) {
                'resources/css/app.css' => 'build/assets/app-DI35A_VK.css',
                'resources/js/app.js' => 'build/assets/app-C__Y6zdJ.js',
                default => $asset
            };
        }

        $manifest = json_decode(file_get_contents($manifestPath), true);
        $file = $manifest[$asset]['file'] ?? null;
        
        if (!$file) {
            return $asset;
        }

        return 'build/assets/' . $file;
    }
}
