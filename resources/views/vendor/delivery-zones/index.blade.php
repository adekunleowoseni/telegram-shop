<x-app-layout>

<x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('Delivery Zones') }}
        </h2>
    </x-slot>

        <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">Delivery Zones</h2>
                    <a href="{{ route('vendor.delivery-zones.create') }}" 
                       class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Add New Zone
                    </a>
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

                @if($deliveryZones->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($deliveryZones as $zone)
                            <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                                <div class="p-6">
                                    <div class="flex justify-between items-start mb-4">
                                        <div>
                                            <h3 class="text-lg font-semibold text-gray-900">{{ $zone->name }}</h3>
                                            @if($zone->description)
                                                <p class="text-sm text-gray-600 mt-1">{{ $zone->description }}</p>
                                            @endif
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <span class="px-2 py-1 text-xs rounded-full {{ $zone->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $zone->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Zone Coverage -->
                                    <div class="mb-4">
                                        <h4 class="text-sm font-medium text-gray-700 mb-2">Coverage:</h4>
                                        <div class="text-sm text-gray-600 space-y-1">
                                            @if($zone->countries)
                                                <div><strong>Countries:</strong> {{ implode(', ', $zone->countries) }}</div>
                                            @endif
                                            @if($zone->states)
                                                <div><strong>States:</strong> {{ implode(', ', $zone->states) }}</div>
                                            @endif
                                            @if($zone->cities)
                                                <div><strong>Cities:</strong> {{ implode(', ', $zone->cities) }}</div>
                                            @endif
                                            @if($zone->postal_codes)
                                                <div><strong>Postal Codes:</strong> {{ implode(', ', $zone->postal_codes) }}</div>
                                            @endif
                                            @if(!$zone->countries && !$zone->states && !$zone->cities && !$zone->postal_codes)
                                                <div class="text-gray-500 italic">No specific coverage set</div>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Pricing Summary -->
                                    <div class="mb-4">
                                        <h4 class="text-sm font-medium text-gray-700 mb-2">Pricing:</h4>
                                        @if($zone->prices->count() > 0)
                                            <div class="text-sm text-gray-600">
                                                <div>{{ $zone->prices->count() }} product(s) configured</div>
                                                <div class="text-xs text-gray-500 mt-1">
                                                    From ${{ number_format($zone->prices->min('price'), 2) }} 
                                                    to ${{ number_format($zone->prices->max('price'), 2) }}
                                                </div>
                                            </div>
                                        @else
                                            <div class="text-sm text-gray-500 italic">No pricing configured</div>
                                        @endif
                                    </div>

                                    <!-- Actions -->
                                    <div class="flex space-x-2">
                                        <a href="{{ route('vendor.delivery-zones.show', $zone) }}" 
                                           class="flex-1 bg-gray-500 hover:bg-gray-700 text-white text-center text-sm font-medium py-2 px-3 rounded">
                                            Manage Pricing
                                        </a>
                                        <a href="{{ route('vendor.delivery-zones.edit', $zone) }}" 
                                           class="bg-blue-500 hover:bg-blue-700 text-white text-sm font-medium py-2 px-3 rounded">
                                            Edit
                                        </a>
                                        <form action="{{ route('vendor.delivery-zones.destroy', $zone) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="bg-red-500 hover:bg-red-700 text-white text-sm font-medium py-2 px-3 rounded"
                                                    onclick="return confirm('Are you sure you want to delete this delivery zone? This will also delete all associated pricing.')">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="text-gray-500 mb-4">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No delivery zones yet</h3>
                        <p class="text-gray-500 mb-6">Create your first delivery zone to start managing shipping costs for different areas.</p>
                        <a href="{{ route('vendor.delivery-zones.create') }}" 
                           class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Create First Zone
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
</x-app-layout> 