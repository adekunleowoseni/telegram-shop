<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class BusinessProfileController extends Controller
{
    /**
     * Display the business profile form.
     */
    public function index(): View
    {
        $vendor = auth()->user();
        
        // Get current business profile data
        $businessProfile = [
            'business_name' => $vendor->business_name ?? '',
            'business_email' => $vendor->business_email ?? $vendor->email ?? '',
            'business_phone' => $vendor->business_phone ?? $vendor->phone ?? '',
            'business_address' => $vendor->business_address ?? $vendor->address ?? '',
            'business_website' => $vendor->business_website ?? '',
            'business_description' => $vendor->business_description ?? '',
            'business_hours' => $vendor->business_hours ?? '',
            'company_name' => $vendor->company_name ?? '',
            'tax_id' => $vendor->tax_id ?? '',
            'business_license' => $vendor->business_license ?? '',
            'contact_person' => $vendor->contact_person ?? '',
            'contact_phone' => $vendor->contact_phone ?? '',
            'contact_email' => $vendor->contact_email ?? '',
            // Bank account fields
            'bank_name' => $vendor->bank_name ?? '',
            'bank_account_name' => $vendor->bank_account_name ?? '',
            'bank_account_number' => $vendor->bank_account_number ?? '',
            'bank_routing_number' => $vendor->bank_routing_number ?? '',
            'bank_swift_code' => $vendor->bank_swift_code ?? '',
            'bank_iban' => $vendor->bank_iban ?? '',
            'bank_branch_code' => $vendor->bank_branch_code ?? '',
            'bank_address' => $vendor->bank_address ?? '',
        ];

        return view('vendor.business-profile.index', compact('businessProfile'));
    }

    /**
     * Update the business profile.
     */
    public function update(Request $request): RedirectResponse
    {
        $vendor = auth()->user();
        
        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'business_email' => 'required|email|max:255',
            'business_phone' => 'nullable|string|max:20',
            'business_address' => 'nullable|string|max:500',
            'business_website' => 'nullable|url|max:255',
            'business_description' => 'nullable|string|max:1000',
            'business_hours' => 'nullable|string|max:500',
            'company_name' => 'nullable|string|max:255',
            'tax_id' => 'nullable|string|max:50',
            'business_license' => 'nullable|string|max:100',
            'contact_person' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'contact_email' => 'nullable|email|max:255',
            // Bank account validation
            'bank_name' => 'nullable|string|max:255',
            'bank_account_name' => 'nullable|string|max:255',
            'bank_account_number' => 'nullable|string|max:50',
            'bank_routing_number' => 'nullable|string|max:20',
            'bank_swift_code' => 'nullable|string|max:20',
            'bank_iban' => 'nullable|string|max:50',
            'bank_branch_code' => 'nullable|string|max:20',
            'bank_address' => 'nullable|string|max:500',
        ]);

        // Update vendor business profile
        $vendor->update($validated);

        return redirect()->route('vendor.business-profile.index')
            ->with('status', 'business-profile-updated');
    }
} 