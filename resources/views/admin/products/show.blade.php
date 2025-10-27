@extends('layouts.admin')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <!-- Header -->
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ $product->name }}</h2>
                        <p class="text-gray-600">Product Details</p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.products.index') }}" 
                           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Back to List
                        </a>
                        <form action="{{ route('admin.products.toggle-status', $product) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" 
                                    class="bg-{{ $product->is_active ? 'yellow' : 'green' }}-500 hover:bg-{{ $product->is_active ? 'yellow' : 'green' }}-700 text-white font-bold py-2 px-4 rounded">
                                {{ $product->is_active ? 'Deactivate' : 'Activate' }}
                            </button>
                        </form>
                        <form action="{{ route('admin.products.toggle-featured', $product) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" 
                                    class="bg-{{ $product->is_featured ? 'gray' : 'yellow' }}-500 hover:bg-{{ $product->is_featured ? 'gray' : 'yellow' }}-700 text-white font-bold py-2 px-4 rounded">
                                {{ $product->is_featured ? 'Unfeature' : 'Feature' }}
                            </button>
                        </form>
                    </div>
                </div>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Product Information -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <!-- Product Images -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Product Images</h3>
                        
                        @if($product->images && count($product->images) > 0)
                            <div class="grid grid-cols-2 gap-4">
                                @foreach($product->images as $index => $image)
                                    <div class="relative">
                                        <img src="{{ $image }}" alt="{{ $product->name }} - Image {{ $index + 1 }}" 
                                             class="w-full h-48 object-cover rounded-lg">
                                        <div class="absolute top-2 left-2 bg-black bg-opacity-50 text-white text-xs px-2 py-1 rounded">
                                            {{ $index + 1 }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <div class="text-gray-500 mb-4">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <p class="text-gray-500">No images available</p>
                            </div>
                        @endif
                    </div>

                    <!-- Basic Information -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Product Information</h3>
                        
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Product Name</label>
                                <p class="text-sm text-gray-900">{{ $product->name }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">SKU</label>
                                <p class="text-sm text-gray-900">{{ $product->sku }}</p>
                            </div>
                            
                            @if($product->description)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Description</label>
                                    <p class="text-sm text-gray-900">{{ $product->description }}</p>
                                </div>
                            @endif
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Category</label>
                                <p class="text-sm text-gray-900">{{ $product->category->name ?? 'Uncategorized' }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Product Type</label>
                                <p class="text-sm text-gray-900">{{ ucfirst($product->product_type ?? 'physical') }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Status</label>
                                <span class="px-2 py-1 text-xs rounded-full {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $product->is_active ? 'Active' : 'Inactive' }}
                                </span>
                                @if($product->is_featured)
                                    <span class="ml-2 px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">
                                        Featured
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pricing and Inventory -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <!-- Pricing -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Pricing</h3>
                        
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Base Price</label>
                                <p class="text-lg font-bold text-gray-900">${{ number_format($product->price, 2) }}</p>
                            </div>
                            
                            @if($product->compare_price && $product->compare_price > $product->price)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Compare Price</label>
                                    <p class="text-sm text-gray-500 line-through">${{ number_format($product->compare_price, 2) }}</p>
                                    @php
                                        $discount = (($product->compare_price - $product->price) / $product->compare_price) * 100;
                                    @endphp
                                    <span class="text-xs text-green-600">Save {{ number_format($discount, 1) }}%</span>
                                </div>
                            @endif
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Created</label>
                                <p class="text-sm text-gray-900">{{ $product->created_at->format('F d, Y \a\t g:i A') }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Last Updated</label>
                                <p class="text-sm text-gray-900">{{ $product->updated_at->format('F d, Y \a\t g:i A') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Inventory -->
                    <div class="bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Inventory</h3>
                        
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Stock Level</label>
                                <p class="text-lg font-bold text-gray-900">{{ $product->inventory ?? 'N/A' }}</p>
                                @if($product->inventory !== null)
                                    <div class="text-sm">
                                        @if($product->inventory <= 0)
                                            <span class="text-red-600 font-medium">Out of Stock</span>
                                        @elseif($product->inventory <= 10)
                                            <span class="text-yellow-600 font-medium">Low Stock</span>
                                        @else
                                            <span class="text-green-600 font-medium">In Stock</span>
                                        @endif
                                    </div>
                                @endif
                            </div>
                            
                            @if($product->weight)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Weight</label>
                                    <p class="text-sm text-gray-900">{{ $product->weight }} kg</p>
                                </div>
                            @endif
                            
                            @if($product->dimensions)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Dimensions</label>
                                    <p class="text-sm text-gray-900">{{ $product->dimensions }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Vendor Information -->
                <div class="bg-gray-50 rounded-lg p-6 mb-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Vendor Information</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Vendor Name</label>
                            <p class="text-sm text-gray-900">{{ $product->user->name }}</p>
                        </div>
                        
                        @if($product->user->company_name)
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Company</label>
                                <p class="text-sm text-gray-900">{{ $product->user->company_name }}</p>
                            </div>
                        @endif
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <p class="text-sm text-gray-900">{{ $product->user->email }}</p>
                        </div>
                        
                        @if($product->user->phone)
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Phone</label>
                                <p class="text-sm text-gray-900">{{ $product->user->phone }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Delivery Zone Pricing -->
                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Delivery Zone Pricing ({{ $product->deliveryZonePrices->count() }} zones)</h3>
                    
                    @if($product->deliveryZonePrices->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Zone</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Delivery Price</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Price</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Est. Days</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Zone Status</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($product->deliveryZonePrices as $price)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4">
                                                <div class="text-sm font-medium text-gray-900">{{ $price->deliveryZone->name }}</div>
                                                <div class="text-sm text-gray-500">{{ $price->deliveryZone->vendor->name }}</div>
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-900">
                                                ${{ number_format($price->price, 2) }}
                                            </td>
                                            <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                                ${{ number_format($product->price + $price->price, 2) }}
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
                                            <td class="px-6 py-4">
                                                <span class="px-2 py-1 text-xs rounded-full {{ $price->deliveryZone->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                    {{ $price->deliveryZone->is_active ? 'Active' : 'Inactive' }}
                                                </span>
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
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No delivery zones configured</h3>
                            <p class="text-gray-500">This product doesn't have any delivery zone pricing configured yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 