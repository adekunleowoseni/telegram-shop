<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class CurrencyController extends Controller
{
    public function switch(Request $request)
    {
        $currencies = json_decode(Setting::where('key', 'currencies')->value('value'), true) ?? [];
        $code = $request->input('currency');
        if ($code && isset($currencies[$code])) {
            session(['currency_code' => $code]);
        }
        return redirect()->back();
    }
} 