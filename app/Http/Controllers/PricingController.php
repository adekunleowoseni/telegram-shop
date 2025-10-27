<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPackage;
use Illuminate\Http\Request;

class PricingController extends Controller
{
    public function index()
    {
        $packages = SubscriptionPackage::active()->orderBy('price')->get();
        
        return view('pricing', compact('packages'));
    }
}
