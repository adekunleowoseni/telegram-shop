<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class FrontendSettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::whereIn('key', ['frontend_app_name', 'frontend_logo', 'frontend_color_scheme'])->pluck('value', 'key');
        return view('admin.frontend', [
            'brandingSettings' => $settings,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'frontend_app_name' => 'required|string|max:255',
            'frontend_color_scheme' => 'nullable|string|max:255',
            'frontend_logo' => 'nullable|image|max:2048',
        ]);

        // Save app name and color scheme
        Setting::updateOrCreate(['key' => 'frontend_app_name'], ['value' => $validated['frontend_app_name']]);
        Setting::updateOrCreate(['key' => 'frontend_color_scheme'], ['value' => $validated['frontend_color_scheme'] ?? '']);

        // Handle logo upload
        if ($request->hasFile('frontend_logo')) {
            $logo = $request->file('frontend_logo');
            $path = $logo->store('public/settings');
            $url = Storage::url($path);
            Setting::updateOrCreate(['key' => 'frontend_logo'], ['value' => $url]);
        }

        return redirect()->back()->with('success', 'Branding settings updated successfully.');
    }

    public function updateHero(Request $request)
    {
        $validated = $request->validate([
            'frontend_hero_headline' => 'required|string|max:255',
            'frontend_hero_subtext' => 'nullable|string|max:500',
            'frontend_hero_cta_text' => 'nullable|string|max:100',
            'frontend_hero_cta_link' => 'nullable|url|max:255',
        ]);
        Setting::updateOrCreate(['key' => 'frontend_hero_headline'], ['value' => $validated['frontend_hero_headline']]);
        Setting::updateOrCreate(['key' => 'frontend_hero_subtext'], ['value' => $validated['frontend_hero_subtext'] ?? '']);
        Setting::updateOrCreate(['key' => 'frontend_hero_cta_text'], ['value' => $validated['frontend_hero_cta_text'] ?? '']);
        Setting::updateOrCreate(['key' => 'frontend_hero_cta_link'], ['value' => $validated['frontend_hero_cta_link'] ?? '']);
        return redirect()->back()->with('success', 'Hero section updated successfully.');
    }

    public function updateFeatures(Request $request)
    {
        $validated = $request->validate([
            'features' => 'required|array',
            'features.*.icon' => 'nullable|string|max:100',
            'features.*.title' => 'required|string|max:100',
            'features.*.description' => 'nullable|string|max:255',
        ]);
        Setting::updateOrCreate(['key' => 'frontend_features'], ['value' => json_encode($validated['features'])]);
        return redirect()->back()->with('success', 'Features updated successfully.');
    }

    public function updateFooter(Request $request)
    {
        $validated = $request->validate([
            'frontend_footer_copyright' => 'nullable|string|max:255',
            'footer_links' => 'nullable|array',
            'footer_links.*.label' => 'required_with:footer_links|string|max:50',
            'footer_links.*.url' => 'required_with:footer_links|url|max:255',
        ]);
        Setting::updateOrCreate(['key' => 'frontend_footer_copyright'], ['value' => $validated['frontend_footer_copyright'] ?? '']);
        Setting::updateOrCreate(['key' => 'frontend_footer_links'], ['value' => json_encode($validated['footer_links'] ?? [])]);
        return redirect()->back()->with('success', 'Footer updated successfully.');
    }
} 