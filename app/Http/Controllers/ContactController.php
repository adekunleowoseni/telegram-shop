<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        // Fetch settings from database
        $settings = [
            'app_name' => Setting::getValue('app_name', config('app.name', 'Nexven')),
            'app_description' => Setting::getValue('app_description', 'A powerful SaaS platform for managing your business'),
            'social_facebook' => Setting::getValue('social_facebook', ''),
            'social_twitter' => Setting::getValue('social_twitter', ''),
            'social_linkedin' => Setting::getValue('social_linkedin', ''),
        ];

        return view('contact', compact('settings'));
    }
}
