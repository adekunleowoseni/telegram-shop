<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);

        // Load all settings from DB and share with views
        $settings = [];
        foreach (Setting::all() as $setting) {
            if ($setting->type === 'json') {
                $settings[$setting->key] = json_decode($setting->value, true);
            } else {
                $settings[$setting->key] = $setting->value;
            }
        }
        config(['settings' => $settings]);
        view()->share('settings', $settings);

        // Register CurrencyComposer globally
        View::composer('*', \App\View\Composers\CurrencyComposer::class);

        // Register custom Blade directive for asset loading
        Blade::directive('viteAsset', function ($expression) {
            return "<?php echo asset(\\App\\Helpers\\AppHelper::getViteAsset($expression)); ?>";
        });
    }
}
