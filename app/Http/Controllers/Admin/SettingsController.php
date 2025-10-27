<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use DateTimeZone;

class SettingsController extends Controller
{
    public function index()
    {
        $groups = Setting::getGroups();
        $groupedSettings = [];
        
        foreach ($groups as $group) {
            $groupedSettings[$group] = Setting::getByGroup($group);
        }
        
        $timezones = DateTimeZone::listIdentifiers();
        $currentTimezone = Setting::where('key', 'app_timezone')->value('value') ?? config('app.timezone', 'UTC');
        
        return view('admin.settings', compact('groupedSettings', 'groups', 'timezones', 'currentTimezone'));
    }

    public function update(Request $request)
    {
        $settings = $request->except(['_token', '_method']);
        
        foreach ($settings as $key => $value) {
            $setting = Setting::where('key', $key)->first();
            if ($setting) {
                $setting->value = Setting::formatValueForStorage($value, $setting->type);
                $setting->save();
            }
        }

        return back()->with('success', 'Settings updated successfully.');
    }

    public function updateGroup(Request $request, $group)
    {
        $settings = Setting::getByGroup($group);
        $rules = [];
        
        // Build validation rules
        foreach ($settings as $setting) {
            if ($setting->validation) {
                $rules[$setting->key] = $setting->getValidationRules();
            }
        }
        
        if (!empty($rules)) {
            $request->validate($rules);
        }
        
        // Update settings
        foreach ($settings as $setting) {
            if ($request->has($setting->key)) {
                $value = $request->input($setting->key);
                
                // Handle file uploads
                if ($setting->type === 'file' && $request->hasFile($setting->key)) {
                    $file = $request->file($setting->key);
                    $path = $file->store('public/settings');
                    $value = str_replace('public/', 'storage/', $path);
                }
                
                $setting->value = Setting::formatValueForStorage($value, $setting->type);
                $setting->save();
            }
        }

        return back()->with('success', ucfirst($group) . ' settings updated successfully.');
    }

    public function seedDefaults()
    {
        $defaultSettings = [
            // General Settings
            [
                'key' => 'app_name',
                'value' => 'My App',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Application Name',
                'description' => 'The name of your application',
                'validation' => 'required|string|max:255',
                'sort_order' => 1
            ],
            [
                'key' => 'app_logo',
                'value' => null,
                'type' => 'file',
                'group' => 'general',
                'label' => 'Application Logo',
                'description' => 'Upload your application logo',
                'validation' => 'nullable|image|max:2048',
                'sort_order' => 2
            ],
            [
                'key' => 'app_description',
                'value' => 'A powerful SaaS platform',
                'type' => 'textarea',
                'group' => 'general',
                'label' => 'Application Description',
                'description' => 'Brief description of your application',
                'validation' => 'nullable|string|max:500',
                'sort_order' => 3
            ],
            // Bot Setup
            [
                'key' => 'bot_token',
                'value' => '',
                'type' => 'string',
                'group' => 'bot',
                'label' => 'Telegram Bot Token',
                'description' => 'Enter your Telegram bot token here',
                'validation' => 'nullable|string|max:255',
                'sort_order' => 1
            ],
            [
                'key' => 'bot_username',
                'value' => '',
                'type' => 'string',
                'group' => 'bot',
                'label' => 'Telegram Bot Username',
                'description' => 'Enter your Telegram bot username here',
                'validation' => 'nullable|string|max:255',
                'sort_order' => 2
            ],
            [
                'key' => 'bot_webhook_url',
                'value' => '',
                'type' => 'url',
                'group' => 'bot',
                'label' => 'Telegram Bot Webhook URL',
                'description' => 'Enter your Telegram bot webhook URL here',
                'validation' => 'nullable|url|max:255',
                'sort_order' => 3
            ],
            
            // Currency Settings
            [
                'key' => 'app_currency',
                'value' => 'usd',
                'type' => 'select',
                'group' => 'currency',
                'label' => 'Default Currency',
                'description' => 'Select the default currency for your application',
                'options' => [
                    'usd' => 'US Dollar ($)',
                    'eur' => 'Euro (€)',
                    'gbp' => 'British Pound (£)',
                    'ngn' => 'Nigerian Naira (₦)',
                    'jpy' => 'Japanese Yen (¥)'
                ],
                'validation' => 'required|string',
                'sort_order' => 1
            ],
            [
                'key' => 'currencies',
                'value' => json_encode([
                    'usd' => ['name' => 'US Dollar', 'symbol' => '$', 'rate' => 1.00],
                    'eur' => ['name' => 'Euro', 'symbol' => '€', 'rate' => 0.85],
                    'gbp' => ['name' => 'British Pound', 'symbol' => '£', 'rate' => 0.73],
                    'ngn' => ['name' => 'Nigerian Naira', 'symbol' => '₦', 'rate' => 411.50],
                    'jpy' => ['name' => 'Japanese Yen', 'symbol' => '¥', 'rate' => 110.00],
                ]),
                'type' => 'json',
                'group' => 'currency',
                'label' => 'Available Currencies',
                'description' => 'Manage available currencies and their exchange rates',
                'sort_order' => 2
            ],
            
            // Email Settings
            [
                'key' => 'mail_from_name',
                'value' => 'My SaaS App',
                'type' => 'string',
                'group' => 'email',
                'label' => 'From Name',
                'description' => 'Name that appears in outgoing emails',
                'validation' => 'required|string|max:255',
                'sort_order' => 1
            ],
            [
                'key' => 'mail_from_address',
                'value' => 'noreply@example.com',
                'type' => 'email',
                'group' => 'email',
                'label' => 'From Email',
                'description' => 'Email address for outgoing emails',
                'validation' => 'required|email',
                'sort_order' => 2
            ],
            [
                'key' => 'mail_driver',
                'value' => 'smtp',
                'type' => 'select',
                'group' => 'email',
                'label' => 'Mail Driver',
                'description' => 'Email delivery method',
                'options' => [
                    'smtp' => 'SMTP',
                    'mailgun' => 'Mailgun',
                    'ses' => 'Amazon SES',
                    'sendmail' => 'Sendmail'
                ],
                'validation' => 'required|string',
                'sort_order' => 3
            ],
            
            // Social Settings
            [
                'key' => 'social_facebook',
                'value' => '',
                'type' => 'url',
                'group' => 'social',
                'label' => 'Facebook URL',
                'description' => 'Your Facebook page URL',
                'validation' => 'nullable|url',
                'sort_order' => 1
            ],
            [
                'key' => 'social_twitter',
                'value' => '',
                'type' => 'url',
                'group' => 'social',
                'label' => 'Twitter URL',
                'description' => 'Your Twitter profile URL',
                'validation' => 'nullable|url',
                'sort_order' => 2
            ],
            [
                'key' => 'social_linkedin',
                'value' => '',
                'type' => 'url',
                'group' => 'social',
                'label' => 'LinkedIn URL',
                'description' => 'Your LinkedIn profile URL',
                'validation' => 'nullable|url',
                'sort_order' => 3
            ],
            
            // Feature Toggles
            [
                'key' => 'enable_registration',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'features',
                'label' => 'Enable Registration',
                'description' => 'Allow new users to register',
                'sort_order' => 1
            ],
            [
                'key' => 'enable_email_verification',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'features',
                'label' => 'Email Verification',
                'description' => 'Require email verification for new accounts',
                'sort_order' => 2
            ],
            [
                'key' => 'maintenance_mode',
                'value' => '0',
                'type' => 'boolean',
                'group' => 'features',
                'label' => 'Maintenance Mode',
                'description' => 'Put the application in maintenance mode',
                'sort_order' => 3
            ],
            
            // Languages
            [
                'key' => 'languages',
                'value' => json_encode(['en' => 'English']),
                'type' => 'json',
                'group' => 'localization',
                'label' => 'Available Languages',
                'description' => 'Languages available in your application',
                'sort_order' => 1
            ],
            [
                'key' => 'default_language',
                'value' => 'en',
                'type' => 'select',
                'group' => 'localization',
                'label' => 'Default Language',
                'description' => 'Default language for new users',
                'options' => [
                    'en' => 'English',
                    'es' => 'Spanish',
                    'fr' => 'French',
                    'de' => 'German'
                ],
                'validation' => 'required|string',
                'sort_order' => 2
            ],
            [
                'key' => 'timezone',
                'value' => 'UTC',
                'type' => 'select',
                'group' => 'localization',
                'label' => 'Timezone',
                'description' => 'Default timezone for the application',
                'options' => [
                    'UTC' => 'UTC',
                    'America/New_York' => 'Eastern Time',
                    'America/Chicago' => 'Central Time',
                    'America/Denver' => 'Mountain Time',
                    'America/Los_Angeles' => 'Pacific Time',
                    'Europe/London' => 'London',
                    'Europe/Paris' => 'Paris',
                    'Asia/Tokyo' => 'Tokyo'
                ],
                'validation' => 'required|string',
                'sort_order' => 3
            ]
        ];

        foreach ($defaultSettings as $settingData) {
            Setting::updateOrCreate(
                ['key' => $settingData['key']],
                $settingData
            );
        }

        return back()->with('success', 'Default settings seeded successfully.');
    }

    /**
     * Fetch exchange rate from external API
     */
    protected function fetchExchangeRate($currencyCode)
    {
        try {
            $url = "https://api.exchangerate-api.com/v4/latest/USD";
            $response = file_get_contents($url);
            $data = json_decode($response, true);
            
            if ($data && isset($data['rates'][strtoupper($currencyCode)])) {
                return $data['rates'][strtoupper($currencyCode)];
            }
        } catch (\Exception $e) {
            \Log::error('Failed to fetch exchange rate: ' . $e->getMessage());
        }
        
        return 1.00;
    }

    /**
     * Handle currency management (add/update)
     */
    public function currencies(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:5',
            'name' => 'required|string|max:50',
            'symbol' => 'required|string|max:5',
            'rate' => 'required|numeric|min:0',
            'rate_source' => 'required|in:manual,api',
        ]);

        $code = strtolower($request->code);
        $name = $request->name;
        $symbol = $request->symbol;
        $rate = $request->rate;

        // If API rate is selected, fetch from external API
        if ($request->rate_source === 'api' && $code !== 'usd') {
            $rate = $this->fetchExchangeRate($code);
        }

        // Get current currencies
        $currencies = Setting::getValue('currencies', [
            'usd' => ['name' => 'US Dollar', 'symbol' => '$', 'rate' => 1.00],
            'eur' => ['name' => 'Euro', 'symbol' => '€', 'rate' => 0.85],
            'gbp' => ['name' => 'British Pound', 'symbol' => '£', 'rate' => 0.73],
            'ngn' => ['name' => 'Nigerian Naira', 'symbol' => '₦', 'rate' => 411.50],
            'jpy' => ['name' => 'Japanese Yen', 'symbol' => '¥', 'rate' => 110.00],
        ]);

        // Add or update currency
        $currencies[$code] = [
            'name' => $name,
            'symbol' => $symbol,
            'rate' => $rate
        ];

        Setting::setValue('currencies', $currencies, 'json');

        return back()->with('success', 'Currency updated successfully.');
    }

    /**
     * Set default currency
     */
    public function setCurrency(Request $request)
    {
        $request->validate([
            'default_currency' => 'required|string|max:5',
        ]);

        $currencies = Setting::getValue('currencies', []);
        $code = strtolower($request->default_currency);

        if (isset($currencies[$code])) {
            Setting::setValue('app_currency', $code);
            return back()->with('success', 'Default currency updated successfully.');
        }

        return back()->with('error', 'Invalid currency selected.');
    }

    /**
     * Delete currency
     */
    public function deleteCurrency(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:5',
        ]);

        $code = strtolower($request->code);
        
        // Prevent deletion of USD (base currency)
        if ($code === 'usd') {
            return back()->with('error', 'Cannot delete the base currency (USD).');
        }

        $currencies = Setting::getValue('currencies', []);
        
        if (isset($currencies[$code])) {
            unset($currencies[$code]);
            Setting::setValue('currencies', $currencies, 'json');
            
            // If deleted currency was default, set USD as default
            $default = Setting::getValue('app_currency', 'usd');
            if ($default === $code) {
                Setting::setValue('app_currency', 'usd');
            }
            
            return back()->with('success', 'Currency deleted successfully.');
        }

        return back()->with('error', 'Currency not found.');
    }

    /**
     * Handle language management (add/update)
     */
    public function languages(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:5',
            'name' => 'required|string|max:50',
        ]);

        $code = strtolower($request->code);
        $name = $request->name;

        // Get current languages
        $languages = Setting::getValue('languages', ['en' => 'English']);

        // Add or update language
        $languages[$code] = $name;

        Setting::setValue('languages', $languages, 'json');

        return back()->with('success', 'Language updated successfully.');
    }

    /**
     * Set default language
     */
    public function setLanguage(Request $request)
    {
        $request->validate([
            'default_language' => 'required|string|max:5',
        ]);

        $languages = Setting::getValue('languages', ['en' => 'English']);
        $code = strtolower($request->default_language);

        if (isset($languages[$code])) {
            Setting::setValue('default_language', $code);
            return back()->with('success', 'Default language updated successfully.');
        }

        return back()->with('error', 'Invalid language selected.');
    }

    /**
     * Delete language
     */
    public function deleteLanguage(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:5',
        ]);

        $code = strtolower($request->code);
        
        // Prevent deletion of English (default language)
        if ($code === 'en') {
            return back()->with('error', 'Cannot delete the default language (English).');
        }

        $languages = Setting::getValue('languages', ['en' => 'English']);
        
        if (isset($languages[$code])) {
            unset($languages[$code]);
            Setting::setValue('languages', $languages, 'json');
            
            // If deleted language was default, set English as default
            $default = Setting::getValue('default_language', 'en');
            if ($default === $code) {
                Setting::setValue('default_language', 'en');
            }
            
            return back()->with('success', 'Language deleted successfully.');
        }

        return back()->with('error', 'Language not found.');
    }

    public function updateTimezone(Request $request)
    {
        $validated = $request->validate([
            'app_timezone' => 'required|timezone',
        ]);
        Setting::updateOrCreate(['key' => 'app_timezone'], ['value' => $validated['app_timezone']]);
        return redirect()->back()->with('success', 'Time zone updated successfully.');
    }
}
