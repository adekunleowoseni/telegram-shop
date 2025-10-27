<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PaymentGateway;
use Illuminate\Support\Facades\Log;

class PaymentGatewayController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = PaymentGateway::query();

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('display_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'enabled') {
                $query->where('is_active', true);
            } elseif ($request->status === 'disabled') {
                $query->where('is_active', false);
            }
        }

        if ($request->filled('mode')) {
            if ($request->mode === 'test') {
                $query->where('is_test_mode', true);
            } elseif ($request->mode === 'live') {
                $query->where('is_test_mode', false);
            }
        }

        $gateways = $query->get();
        return view('admin.payment-gateways.index', compact('gateways'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $gateway = PaymentGateway::findOrFail($id);

        // Save live credentials
        $settings = $gateway->settings ?? [];
        $settings['public_key'] = $request->input('public_key');
        $settings['secret_key'] = $request->input('secret_key');
        $settings['payment_url'] = $request->input('payment_url');
        // Add other live fields as needed (e.g., api_key, contract_code, etc.)
        if ($gateway->name === 'monnify' || $gateway->name === 'monify') {
            $settings['api_key'] = $request->input('api_key');
            $settings['contract_code'] = $request->input('contract_code');
        }
        if ($gateway->name === 'paypal') {
            $settings['client_id'] = $request->input('client_id');
            $settings['client_secret'] = $request->input('client_secret');
        }

        // Save test credentials
        $testSettings = $gateway->test_settings ?? [];
        $testSettings['public_key'] = $request->input('test_public_key');
        $testSettings['secret_key'] = $request->input('test_secret_key');
        $testSettings['payment_url'] = $request->input('test_payment_url');
        if ($gateway->name === 'monnify' || $gateway->name === 'monify') {
            $testSettings['api_key'] = $request->input('test_api_key');
            $testSettings['contract_code'] = $request->input('test_contract_code');
        }
        if ($gateway->name === 'paypal') {
            $testSettings['client_id'] = $request->input('test_client_id');
            $testSettings['client_secret'] = $request->input('test_client_secret');
        }

        $gateway->settings = $settings;
        $gateway->test_settings = $testSettings;
        $gateway->payment_url = $request->input('payment_url');
        $gateway->test_payment_url = $request->input('test_payment_url');
        $gateway->confirmation_method = $request->input('confirmation_method', 'polling');
        $gateway->webhook_url = $request->input('webhook_url');
        $gateway->webhook_secret = $request->input('webhook_secret');
        $gateway->save();

        return back()->with('success', 'Gateway settings updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Enable/disable a gateway
     */
    public function toggleStatus($id)
    {
        $gateway = PaymentGateway::findOrFail($id);
        $gateway->is_active = !$gateway->is_active;
        $gateway->save();
        return back()->with('success', 'Gateway status updated.');
    }

    /**
     * Toggle test mode for a gateway
     */
    public function toggleTestMode($id)
    {
        $gateway = PaymentGateway::findOrFail($id);
        $gateway->is_test_mode = !$gateway->is_test_mode;
        $gateway->save();
        return back()->with('success', 'Gateway mode updated.');
    }

    /**
     * Webhook verification dashboard
     */
    public function webhookDashboard()
    {
        // For demo: fetch recent webhook logs from storage/logs or DB if implemented
        $webhookLogs = [];
        $logFile = storage_path('logs/webhooks.log');
        if (file_exists($logFile)) {
            $lines = array_slice(file(storage_path('logs/webhooks.log')), -50);
            $webhookLogs = array_reverse($lines);
        }
        return view('admin.payment-gateways.webhooks', compact('webhookLogs'));
    }
}
