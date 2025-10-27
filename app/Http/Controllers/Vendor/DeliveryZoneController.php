<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\DeliveryZone;
use App\Models\DeliveryZonePrice;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DeliveryZoneController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $deliveryZones = DeliveryZone::where('user_id', auth()->id())
            ->with(['prices' => function($query) {
                $query->with('product:id,name');
            }])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $products = Product::where('user_id', auth()->id())
            ->where('is_active', true)
            ->select('id', 'name', 'price')
            ->get();

        return view('vendor.delivery-zones.index', compact('deliveryZones', 'products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('vendor.delivery-zones.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'countries' => 'nullable|string',
            'states' => 'nullable|string',
            'cities' => 'nullable|string',
            'postal_codes' => 'nullable|string',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        try {
            // Decode JSON strings to arrays
            $countries = $request->countries ? json_decode($request->countries, true) : null;
            $states = $request->states ? json_decode($request->states, true) : null;
            $cities = $request->cities ? json_decode($request->cities, true) : null;
            $postalCodes = $request->postal_codes ? json_decode($request->postal_codes, true) : null;

            // Filter out empty values
            $countries = $countries ? array_filter($countries) : null;
            $states = $states ? array_filter($states) : null;
            $cities = $cities ? array_filter($cities) : null;
            $postalCodes = $postalCodes ? array_filter($postalCodes) : null;

            $deliveryZone = DeliveryZone::create([
                'user_id' => auth()->id(),
                'name' => $request->name,
                'description' => $request->description,
                'countries' => $countries,
                'states' => $states,
                'cities' => $cities,
                'postal_codes' => $postalCodes,
                'is_active' => $request->boolean('is_active', true),
                'sort_order' => $request->sort_order ?? 0,
            ]);

            return redirect()->route('vendor.delivery-zones.index')
                ->with('success', 'Delivery zone created successfully!');

        } catch (\Exception $e) {
            return back()->with('error', 'Error creating delivery zone: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $deliveryZone = DeliveryZone::where('user_id', auth()->id())
            ->with(['prices' => function($query) {
                $query->with('product:id,name,price');
            }])
            ->findOrFail($id);

        $products = Product::where('user_id', auth()->id())
            ->where('is_active', true)
            ->select('id', 'name', 'price')
            ->get();

        return view('vendor.delivery-zones.show', compact('deliveryZone', 'products'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $deliveryZone = DeliveryZone::where('user_id', auth()->id())->findOrFail($id);
        return view('vendor.delivery-zones.edit', compact('deliveryZone'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $deliveryZone = DeliveryZone::where('user_id', auth()->id())->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'countries' => 'nullable|string',
            'states' => 'nullable|string',
            'cities' => 'nullable|string',
            'postal_codes' => 'nullable|string',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        try {
            // Decode JSON strings to arrays
            $countries = $request->countries ? json_decode($request->countries, true) : null;
            $states = $request->states ? json_decode($request->states, true) : null;
            $cities = $request->cities ? json_decode($request->cities, true) : null;
            $postalCodes = $request->postal_codes ? json_decode($request->postal_codes, true) : null;

            // Filter out empty values
            $countries = $countries ? array_filter($countries) : null;
            $states = $states ? array_filter($states) : null;
            $cities = $cities ? array_filter($cities) : null;
            $postalCodes = $postalCodes ? array_filter($postalCodes) : null;

            $deliveryZone->update([
                'name' => $request->name,
                'description' => $request->description,
                'countries' => $countries,
                'states' => $states,
                'cities' => $cities,
                'postal_codes' => $postalCodes,
                'is_active' => $request->boolean('is_active', true),
                'sort_order' => $request->sort_order ?? 0,
            ]);

            return redirect()->route('vendor.delivery-zones.index')
                ->with('success', 'Delivery zone updated successfully!');

        } catch (\Exception $e) {
            return back()->with('error', 'Error updating delivery zone: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $deliveryZone = DeliveryZone::where('user_id', auth()->id())->findOrFail($id);

        try {
            DB::transaction(function() use ($deliveryZone) {
                // Delete all prices for this zone
                $deliveryZone->prices()->delete();
                // Delete the zone
                $deliveryZone->delete();
            });

            return back()->with('success', 'Delivery zone deleted successfully!');

        } catch (\Exception $e) {
            return back()->with('error', 'Error deleting delivery zone: ' . $e->getMessage());
        }
    }

    /**
     * Store delivery zone pricing
     */
    public function storePricing(Request $request, $zoneId)
    {
        $deliveryZone = DeliveryZone::where('user_id', auth()->id())->findOrFail($zoneId);

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'price' => 'required|numeric|min:0',
            'free_shipping_threshold' => 'nullable|numeric|min:0',
            'estimated_days_min' => 'nullable|integer|min:1',
            'estimated_days_max' => 'nullable|integer|min:1|gte:estimated_days_min',
            'is_active' => 'boolean',
        ]);

        try {
            // Check if product belongs to the vendor
            $product = Product::where('user_id', auth()->id())
                ->where('id', $request->product_id)
                ->firstOrFail();

            DeliveryZonePrice::updateOrCreate(
                [
                    'delivery_zone_id' => $zoneId,
                    'product_id' => $request->product_id,
                ],
                [
                    'price' => $request->price,
                    'free_shipping_threshold' => $request->free_shipping_threshold,
                    'estimated_days_min' => $request->estimated_days_min,
                    'estimated_days_max' => $request->estimated_days_max,
                    'is_active' => $request->boolean('is_active', true),
                ]
            );

            return back()->with('success', 'Delivery pricing updated successfully!');

        } catch (\Exception $e) {
            return back()->with('error', 'Error updating delivery pricing: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Delete delivery zone pricing
     */
    public function deletePricing($zoneId, $priceId)
    {
        $deliveryZone = DeliveryZone::where('user_id', auth()->id())->findOrFail($zoneId);
        $price = DeliveryZonePrice::where('delivery_zone_id', $zoneId)->findOrFail($priceId);

        try {
            $price->delete();
            return back()->with('success', 'Delivery pricing deleted successfully!');

        } catch (\Exception $e) {
            return back()->with('error', 'Error deleting delivery pricing: ' . $e->getMessage());
        }
    }
}
