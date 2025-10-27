<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // General Settings
            [
                'key' => 'app_name',
                'value' => 'My SaaS App',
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
                'value' => 'A powerful SaaS platform for managing your business',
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
            
            // Localization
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

        foreach ($settings as $settingData) {
            Setting::updateOrCreate(
                ['key' => $settingData['key']],
                $settingData
            );
        }
    }
}
