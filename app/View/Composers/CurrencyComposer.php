<?php

namespace App\View\Composers;

use Illuminate\View\View;
use App\Models\Setting;

class CurrencyComposer
{
    public function compose(View $view)
    {
        $sessionCurrency = session('currency_code');
        $defaultCurrencyCode = $sessionCurrency ?? Setting::where('key', 'default_currency')->value('value') ?? 'USD';
        $currencies = json_decode(Setting::where('key', 'currencies')->value('value'), true) ?? [];
        $currencySymbol = $currencies[$defaultCurrencyCode]['symbol'] ?? '$';
        $view->with('currencySymbol', $currencySymbol);
        $view->with('currencyCode', $defaultCurrencyCode);
        $view->with('currencies', $currencies);
    }
} 