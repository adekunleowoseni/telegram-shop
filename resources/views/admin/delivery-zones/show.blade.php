@extends('layouts.admin')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <!-- Header -->
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ $deliveryZone->name }}</h2>
                        <p class="text-gray-600">Delivery Zone Details</p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.delivery-zones.index') }}" 
                           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Back to List
                        </a>
                        <form action="{{ route('admin.delivery-zones.toggle-status', $deliveryZone) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" 
                                    class="bg-{{ $deliveryZone->is_active ? 'yellow' : 'green' }}-500 hover:bg-{{ $deliveryZone->is_active ? 'yellow' : 'green' }}-700 text-white font-bold py-2 px-4 rounded">
                                {{ $deliveryZone->is_active ? 'Deactivate' : 'Activate' }}
                            </button>
                        </form>
                    </div>
                </div>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Zone Information -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <!-- Basic Information -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Zone Information</h3>
                        
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Name</label>
                                <p class="text-sm text-gray-900">{{ $deliveryZone->name }}</p>
                            </div>
                            
                            @if($deliveryZone->description)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Description</label>
                                    <p class="text-sm text-gray-900">{{ $deliveryZone->description }}</p>
                                </div>
                            @endif
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Status</label>
                                <span class="px-2 py-1 text-xs rounded-full {{ $deliveryZone->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $deliveryZone->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Created</label>
                                <p class="text-sm text-gray-900">{{ $deliveryZone->created_at->format('F d, Y \a\t g:i A') }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Last Updated</label>
                                <p class="text-sm text-gray-900">{{ $deliveryZone->updated_at->format('F d, Y \a\t g:i A') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Vendor Information -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Vendor Information</h3>
                        
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Vendor Name</label>
                                <p class="text-sm text-gray-900">{{ $deliveryZone->vendor->name }}</p>
                            </div>
                            
                            @if($deliveryZone->vendor->company_name)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Company</label>
                                    <p class="text-sm text-gray-900">{{ $deliveryZone->vendor->company_name }}</p>
                                </div>
                            @endif
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Email</label>
                                <p class="text-sm text-gray-900">{{ $deliveryZone->vendor->email }}</p>
                            </div>
                            
                            @if($deliveryZone->vendor->phone)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Phone</label>
                                    <p class="text-sm text-gray-900">{{ $deliveryZone->vendor->phone }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Coverage Areas -->
                <div class="bg-gray-50 rounded-lg p-6 mb-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Coverage Areas</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @if($deliveryZone->countries)
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Countries</label>
                                <div class="bg-white rounded border p-3">
                                    @foreach($deliveryZone->countries as $country)
                                        <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded mr-2 mb-2">{{ $country }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        
                        @if($deliveryZone->states)
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">States/Provinces</label>
                                <div class="bg-white rounded border p-3">
                                    @foreach($deliveryZone->states as $state)
                                        <span class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded mr-2 mb-2">{{ $state }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        
                        @if($deliveryZone->cities)
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Cities</label>
                                <div class="bg-white rounded border p-3">
                                    @foreach($deliveryZone->cities as $city)
                                        <span class="inline-block bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded mr-2 mb-2">{{ $city }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    @if(!$deliveryZone->countries && !$deliveryZone->states && !$deliveryZone->cities)
                        <div class="text-center py-4">
                            <p class="text-gray-500 italic">This zone covers all areas</p>
                        </div>
                    @endif
                </div>

                <!-- Product Pricing -->
                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Product Pricing ({{ $deliveryZone->prices->count() }} products)</h3>
                    
                    @if($deliveryZone->prices->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Base Price</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Delivery Price</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Price</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Est. Days</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($deliveryZone->prices as $price)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4">
                                                <div class="text-sm font-medium text-gray-900">{{ $price->product->name }}</div>
                                                <div class="text-sm text-gray-500">SKU: {{ $price->product->sku }}</div>
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-900">
                                                ${{ number_format($price->product->price, 2) }}
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-900">
                                                ${{ number_format($price->price, 2) }}
                                            </td>
                                            <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                                ${{ number_format($price->product->price + $price->price, 2) }}
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-900">
                                                @if($price->estimated_days_min && $price->estimated_days_max)
                                                    {{ $price->estimated_days_min }}-{{ $price->estimated_days_max }} days
                                                @elseif($price->estimated_days_min)
                                                    {{ $price->estimated_days_min }} days
                                                @else
                                                    <span class="text-gray-400">Not set</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="text-gray-500 mb-4">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No products configured</h3>
                            <p class="text-gray-500">This delivery zone doesn't have any products configured yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 