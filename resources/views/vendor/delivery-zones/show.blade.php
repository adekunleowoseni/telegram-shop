<x-app-layout>

<x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('Delivery Zone Details') }}
        </h2>
    </x-slot>

        <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ $deliveryZone->name }}</h2>
                        @if($deliveryZone->description)
                            <p class="text-gray-600 mt-1">{{ $deliveryZone->description }}</p>
                        @endif
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('vendor.delivery-zones.edit', $deliveryZone) }}" 
                           class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Edit Zone
                        </a>
                        <a href="{{ route('vendor.delivery-zones.index') }}" 
                           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Back to Zones
                        </a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- Zone Information -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-3">Zone Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <span class="text-sm font-medium text-gray-700">Status:</span>
                            <span class="px-2 py-1 text-xs rounded-full {{ $deliveryZone->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $deliveryZone->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                        <div>
                            <span class="text-sm font-medium text-gray-700">Sort Order:</span>
                            <span class="text-sm text-gray-600">{{ $deliveryZone->sort_order }}</span>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <span class="text-sm font-medium text-gray-700">Coverage:</span>
                        <div class="text-sm text-gray-600 mt-1">
                            @if($deliveryZone->countries)
                                <div><strong>Countries:</strong> {{ implode(', ', $deliveryZone->countries) }}</div>
                            @endif
                            @if($deliveryZone->states)
                                <div><strong>States:</strong> {{ implode(', ', $deliveryZone->states) }}</div>
                            @endif
                            @if($deliveryZone->cities)
                                <div><strong>Cities:</strong> {{ implode(', ', $deliveryZone->cities) }}</div>
                            @endif
                            @if($deliveryZone->postal_codes)
                                <div><strong>Postal Codes:</strong> {{ implode(', ', $deliveryZone->postal_codes) }}</div>
                            @endif
                            @if(!$deliveryZone->countries && !$deliveryZone->states && !$deliveryZone->cities && !$deliveryZone->postal_codes)
                                <div class="text-gray-500 italic">No specific coverage set (covers all areas)</div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Add New Pricing -->
                <div class="bg-white border border-gray-200 rounded-lg p-6 mb-6" x-data="pricingForm()">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Add Product Pricing</h3>
                    
                    <form action="{{ route('vendor.delivery-zones.store-pricing', $deliveryZone) }}" method="POST">
                        @csrf
                        
                        <!-- Product Selection -->
                        <div class="mb-4">
                            <label for="product_id" class="block text-sm font-medium text-gray-700 mb-2">Product *</label>
                            <select id="product_id" name="product_id" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Select Product</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" 
                                            data-price="{{ $product->price }}">
                                        {{ $product->name }} (${{ number_format($product->price, 2) }})
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-500 mt-1">Select the product to set delivery pricing for this zone</p>
                        </div>
                        
                        <!-- Pricing Details -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-4">
                            <div>
                                <label for="price" class="block text-sm font-medium text-gray-700 mb-2">Delivery Price *</label>
                                <input type="number" id="price" name="price" step="0.01" min="0" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="0.00">
                                <p class="text-xs text-gray-500 mt-1">Cost to deliver this product to this zone</p>
                            </div>
                            
                            <div>
                                <label for="free_shipping_threshold" class="block text-sm font-medium text-gray-700 mb-2">Free Shipping Threshold</label>
                                <input type="number" id="free_shipping_threshold" name="free_shipping_threshold" step="0.01" min="0"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="0.00">
                                <p class="text-xs text-gray-500 mt-1">Order amount for free shipping (leave empty for no free shipping)</p>
                            </div>
                            
                            <div>
                                <label for="estimated_days" class="block text-sm font-medium text-gray-700 mb-2">Estimated Days</label>
                                <div class="flex items-center space-x-1">
                                    <input type="number" id="estimated_days_min" name="estimated_days_min" min="1"
                                           class="w-16 px-2 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-center"
                                           placeholder="Min">
                                    <span class="text-gray-500 text-sm">to</span>
                                    <input type="number" id="estimated_days_max" name="estimated_days_max" min="1"
                                           class="w-16 px-2 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-center"
                                           placeholder="Max">
                                    <span class="text-gray-500 text-sm ml-1">days</span>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Estimated delivery time range in days</p>
                            </div>
                        </div>
                        
                        <!-- Status and Submit -->
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div>
                                <label class="flex items-center">
                                    <input type="checkbox" name="is_active" value="1" checked
                                           class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                    <span class="ml-2 text-sm text-gray-700">Active</span>
                                </label>
                            </div>
                            
                            <button type="submit" 
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded transition duration-150 ease-in-out">
                                Add Pricing
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Existing Pricing -->
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Product Pricing</h3>
                    
                    @if($deliveryZone->prices->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Delivery Price</th>
                                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Free Shipping</th>
                                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Est. Days</th>
                                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($deliveryZone->prices as $price)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-3 py-4">
                                                <div class="text-sm font-medium text-gray-900">{{ $price->product->name }}</div>
                                                <div class="text-sm text-gray-500">${{ number_format($price->product->price, 2) }}</div>
                                            </td>
                                            <td class="px-3 py-4">
                                                <div class="text-sm text-gray-900">${{ number_format($price->price, 2) }}</div>
                                            </td>
                                            <td class="px-3 py-4">
                                                @if($price->free_shipping_threshold)
                                                    <div class="text-sm text-gray-900">${{ number_format($price->free_shipping_threshold, 2) }}</div>
                                                @else
                                                    <div class="text-sm text-gray-500">-</div>
                                                @endif
                                            </td>
                                            <td class="px-3 py-4">
                                                @if($price->estimated_days_min || $price->estimated_days_max)
                                                    <div class="text-sm text-gray-900">
                                                        @if($price->estimated_days_min && $price->estimated_days_max)
                                                            {{ $price->estimated_days_min }}-{{ $price->estimated_days_max }}
                                                        @elseif($price->estimated_days_min)
                                                            {{ $price->estimated_days_min }}+
                                                        @elseif($price->estimated_days_max)
                                                            Up to {{ $price->estimated_days_max }}
                                                        @endif
                                                        days
                                                    </div>
                                                @else
                                                    <div class="text-sm text-gray-500">-</div>
                                                @endif
                                            </td>
                                            <td class="px-3 py-4">
                                                <span class="px-2 py-1 text-xs rounded-full {{ $price->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                    {{ $price->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td class="px-3 py-4 text-sm font-medium">
                                                <form action="{{ route('vendor.delivery-zones.delete-pricing', [$deliveryZone, $price]) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="text-red-600 hover:text-red-900 transition duration-150 ease-in-out"
                                                            onclick="return confirm('Are you sure you want to delete this pricing?')">
                                                        Delete
                                                    </button>
                                                </form>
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
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No pricing configured</h3>
                            <p class="text-gray-500">Add pricing for your products to start offering delivery in this zone.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function pricingForm() {
    return {
        init() {
            // Auto-populate delivery price based on product selection
            const productSelect = document.getElementById('product_id');
            const priceInput = document.getElementById('price');
            
            if (productSelect && priceInput) {
                productSelect.addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];
                    const productPrice = selectedOption.getAttribute('data-price');
                    if (productPrice) {
                        // Set delivery price to 10% of product price as default
                        const deliveryPrice = (parseFloat(productPrice) * 0.1).toFixed(2);
                        priceInput.value = deliveryPrice;
                    }
                });
            }
        }
    }
}
</script>
</x-app-layout> 