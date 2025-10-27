<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryZone;
use App\Models\User;
use Illuminate\Http\Request;

class DeliveryZoneController extends Controller
{
    /**
     * Display a listing of all delivery zones
     */
    public function index(Request $request)
    {
        $query = DeliveryZone::with(['vendor:id,name,email,company_name', 'prices' => function($query) {
            $query->with('product:id,name,price');
        }]);

        // Filter by vendor
        if ($request->has('vendor_id') && $request->vendor_id) {
            $query->where('user_id', $request->vendor_id);
        }

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('is_active', $request->status === 'active');
        }

        // Search by name
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $deliveryZones = $query->orderBy('created_at', 'desc')->paginate($request->get('per_page', 15));
        $vendors = User::where('role', 'vendor')->select('id', 'name', 'email', 'company_name')->get();

        return view('admin.delivery-zones.index', compact('deliveryZones', 'vendors'));
    }

    /**
     * Display the specified delivery zone
     */
    public function show(string $id)
    {
        $deliveryZone = DeliveryZone::with([
            'vendor:id,name,email,company_name,phone',
            'prices' => function($query) {
                $query->with('product:id,name,price,sku,inventory');
            }
        ])->findOrFail($id);

        return view('admin.delivery-zones.show', compact('deliveryZone'));
    }

    /**
     * Toggle delivery zone status
     */
    public function toggleStatus(string $id)
    {
        $deliveryZone = DeliveryZone::findOrFail($id);
        $deliveryZone->update(['is_active' => !$deliveryZone->is_active]);

        return back()->with('success', 'Delivery zone status updated successfully!');
    }

    /**
     * Delete delivery zone
     */
    public function destroy(string $id)
    {
        $deliveryZone = DeliveryZone::findOrFail($id);
        
        try {
            // Delete all prices for this zone
            $deliveryZone->prices()->delete();
            // Delete the zone
            $deliveryZone->delete();

            return back()->with('success', 'Delivery zone deleted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error deleting delivery zone: ' . $e->getMessage());
        }
    }
}
