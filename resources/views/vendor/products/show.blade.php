<x-app-layout>
    <div class="max-w-7xl mx-auto py-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $product->name }}</h1>
                <p class="text-gray-600 dark:text-gray-400 mt-1">Product Details</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('vendor.products.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Products
                </a>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-green-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <p class="text-sm text-green-800">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-red-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                    <p class="text-sm text-red-800">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Product Images -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Product Images</h3>
                    
                    @if($product->images && count($product->images) > 0)
                        <div class="space-y-4">
                            <!-- Main Image -->
                            <div class="relative">
                                <img src="{{ Storage::url($product->images[0]) }}" 
                                     alt="{{ $product->name }}" 
                                     class="w-full h-64 object-cover rounded-lg shadow-sm">
                                @if($product->is_featured)
                                    <div class="absolute top-2 left-2">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            Featured
                                        </span>
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Thumbnail Gallery -->
                            @if(count($product->images) > 1)
                                <div class="grid grid-cols-4 gap-2">
                                    @foreach($product->images as $index => $image)
                                        <img src="{{ Storage::url($image) }}" 
                                             alt="{{ $product->name }} - Image {{ $index + 1 }}" 
                                             class="w-full h-16 object-cover rounded cursor-pointer hover:opacity-75 transition-opacity">
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="flex items-center justify-center h-64 bg-gray-100 dark:bg-gray-700 rounded-lg">
                            <div class="text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <p class="mt-2 text-sm text-gray-500">No images uploaded</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Product Details -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Basic Information -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Basic Information</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Product Name</label>
                            <p class="text-sm text-gray-900 dark:text-gray-100">{{ $product->name }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">SKU</label>
                            <p class="text-sm text-gray-900 dark:text-gray-100">{{ $product->sku }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Category</label>
                            <p class="text-sm text-gray-900 dark:text-gray-100">{{ $product->category->name ?? 'Uncategorized' }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Product Type</label>
                            <p class="text-sm text-gray-900 dark:text-gray-100 capitalize">{{ $product->product_type }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $product->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Featured</label>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $product->is_featured ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $product->is_featured ? 'Yes' : 'No' }}
                            </span>
                        </div>
                    </div>
                    
                    @if($product->description)
                        <div class="mt-6">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description</label>
                            <p class="text-sm text-gray-900 dark:text-gray-100 whitespace-pre-wrap">{{ $product->description }}</p>
                        </div>
                    @endif
                </div>

                <!-- Pricing Information -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Pricing & Inventory</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Price</label>
                            <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">${{ number_format($product->price, 2) }}</p>
                        </div>
                        
                        @if($product->compare_price)
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Compare Price</label>
                                <p class="text-lg text-gray-500 line-through">${{ number_format($product->compare_price, 2) }}</p>
                                @php
                                    $discount = (($product->compare_price - $product->price) / $product->compare_price) * 100;
                                @endphp
                                <p class="text-sm text-green-600 font-medium">{{ number_format($discount, 0) }}% off</p>
                            </div>
                        @endif
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Inventory</label>
                            <p class="text-2xl font-bold {{ $product->inventory <= 5 && $product->inventory > 0 ? 'text-orange-600' : 'text-gray-900 dark:text-gray-100' }}">
                                {{ $product->inventory }}
                            </p>
                            @if($product->inventory <= 5 && $product->inventory > 0)
                                <p class="text-sm text-orange-600 font-medium">Low stock</p>
                            @elseif($product->inventory == 0)
                                <p class="text-sm text-red-600 font-medium">Out of stock</p>
                            @else
                                <p class="text-sm text-green-600 font-medium">In stock</p>
                            @endif
                        </div>
                    </div>
                    
                    @if($product->weight)
                        <div class="mt-6">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Weight</label>
                            <p class="text-sm text-gray-900 dark:text-gray-100">{{ $product->weight }} kg</p>
                        </div>
                    @endif
                </div>

                <!-- Digital File Information -->
                @if($product->product_type === 'digital' && $product->digital_file)
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Digital File</h3>
                        
                        <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <div class="flex items-center">
                                <svg class="w-8 h-8 text-blue-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <div>
                                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ basename($product->digital_file) }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        Digital product file uploaded
                                    </p>
                                </div>
                            </div>
                            <a href="{{ Storage::url($product->digital_file) }}" 
                               target="_blank"
                               class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-blue-700 bg-blue-100 hover:bg-blue-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Download
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Third Column: Delivery Zones & Statistics -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Delivery Zones -->
                @if($product->deliveryZonePrices && $product->deliveryZonePrices->count() > 0)
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Delivery Zones</h3>
                        
                        <div class="space-y-3">
                            @foreach($product->deliveryZonePrices as $price)
                                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $price->deliveryZone->name }}</p>
                                        <p class="text-xs text-gray-500">
                                            @if($price->deliveryZone->countries)
                                                Countries: {{ implode(', ', array_slice($price->deliveryZone->countries, 0, 3)) }}{{ count($price->deliveryZone->countries) > 3 ? '...' : '' }}
                                            @endif
                                            @if($price->deliveryZone->states)
                                                States: {{ implode(', ', array_slice($price->deliveryZone->states, 0, 3)) }}{{ count($price->deliveryZone->states) > 3 ? '...' : '' }}
                                            @endif
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">${{ number_format($price->price, 2) }}</p>
                                        <p class="text-xs text-gray-500">
                                            @if($price->estimated_days_min && $price->estimated_days_max)
                                                {{ $price->estimated_days_min }}-{{ $price->estimated_days_max }} days
                                            @elseif($price->estimated_days_min)
                                                {{ $price->estimated_days_min }}+ days
                                            @elseif($price->estimated_days_max)
                                                Up to {{ $price->estimated_days_max }} days
                                            @else
                                                Standard delivery
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Product Statistics -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Product Statistics</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="text-center">
                            <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">0</p>
                            <p class="text-sm text-gray-500">Total Orders</p>
                        </div>
                        <div class="text-center">
                            <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">0</p>
                            <p class="text-sm text-gray-500">Total Revenue</p>
                        </div>
                        <div class="text-center">
                            <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $product->created_at->format('M d, Y') }}</p>
                            <p class="text-sm text-gray-500">Created Date</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 