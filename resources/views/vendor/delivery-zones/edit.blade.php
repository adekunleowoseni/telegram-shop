<x-app-layout>

<x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('Edit Delivery Zone') }}
        </h2>
    </x-slot>

        <div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">Edit Delivery Zone</h2>
                    <a href="{{ route('vendor.delivery-zones.index') }}" 
                       class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        Back to Zones
                    </a>
                </div>

                @if($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('vendor.delivery-zones.update', $deliveryZone) }}" method="POST" x-data="deliveryZoneForm()">
                    @csrf
                    @method('PUT')
                    
                    <!-- Basic Information -->
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Basic Information</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Zone Name *</label>
                                <input type="text" id="name" name="name" value="{{ old('name', $deliveryZone->name) }}" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="e.g., Local, Regional, National">
                            </div>
                            
                            <div>
                                <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">Sort Order</label>
                                <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $deliveryZone->sort_order) }}" min="0"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                       placeholder="0">
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                            <textarea id="description" name="description" rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                      placeholder="Optional description for this delivery zone">{{ old('description', $deliveryZone->description) }}</textarea>
                        </div>
                        
                        <div class="mt-4">
                            <label class="flex items-center">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $deliveryZone->is_active) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-700">Active</span>
                            </label>
                        </div>
                    </div>

                    <!-- Coverage Settings -->
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Coverage Settings</h3>
                        <p class="text-sm text-gray-600 mb-4">Define which areas this delivery zone covers. Leave empty to cover all areas.</p>
                        
                        <!-- Countries -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Countries</label>
                            <div class="space-y-2">
                                <template x-for="(country, index) in countries" :key="index">
                                    <div class="flex space-x-2">
                                        <input type="text" x-model="country" 
                                               class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                               placeholder="e.g., US, CA, UK">
                                        <button type="button" @click="removeCountry(index)"
                                                class="px-3 py-2 bg-red-500 text-white rounded-md hover:bg-red-600">
                                            Remove
                                        </button>
                                    </div>
                                </template>
                                <button type="button" @click="addCountry()"
                                        class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600">
                                    Add Country
                                </button>
                            </div>
                        </div>

                        <!-- States -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">States/Provinces</label>
                            <div class="space-y-2">
                                <template x-for="(state, index) in states" :key="index">
                                    <div class="flex space-x-2">
                                        <input type="text" x-model="state" 
                                               class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                               placeholder="e.g., CA, NY, ON">
                                        <button type="button" @click="removeState(index)"
                                                class="px-3 py-2 bg-red-500 text-white rounded-md hover:bg-red-600">
                                            Remove
                                        </button>
                                    </div>
                                </template>
                                <button type="button" @click="addState()"
                                        class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600">
                                    Add State
                                </button>
                            </div>
                        </div>

                        <!-- Cities -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Cities</label>
                            <div class="space-y-2">
                                <template x-for="(city, index) in cities" :key="index">
                                    <div class="flex space-x-2">
                                        <input type="text" x-model="city" 
                                               class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                               placeholder="e.g., New York, Los Angeles">
                                        <button type="button" @click="removeCity(index)"
                                                class="px-3 py-2 bg-red-500 text-white rounded-md hover:bg-red-600">
                                            Remove
                                        </button>
                                    </div>
                                </template>
                                <button type="button" @click="addCity()"
                                        class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600">
                                    Add City
                                </button>
                            </div>
                        </div>

                        <!-- Postal Codes -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Postal Codes</label>
                            <p class="text-xs text-gray-500 mb-2">Use * as wildcard (e.g., 100* for all codes starting with 100)</p>
                            <div class="space-y-2">
                                <template x-for="(code, index) in postalCodes" :key="index">
                                    <div class="flex space-x-2">
                                        <input type="text" x-model="code" 
                                               class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                               placeholder="e.g., 10001, 9021*">
                                        <button type="button" @click="removePostalCode(index)"
                                                class="px-3 py-2 bg-red-500 text-white rounded-md hover:bg-red-600">
                                            Remove
                                        </button>
                                    </div>
                                </template>
                                <button type="button" @click="addPostalCode()"
                                        class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600">
                                    Add Postal Code
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Hidden inputs for form submission -->
                    <input type="hidden" name="countries" x-model="countriesJson">
                    <input type="hidden" name="states" x-model="statesJson">
                    <input type="hidden" name="cities" x-model="citiesJson">
                    <input type="hidden" name="postal_codes" x-model="postalCodesJson">

                    <!-- Submit Button -->
                    <div class="flex justify-end space-x-4">
                        <a href="{{ route('vendor.delivery-zones.index') }}" 
                           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Update Delivery Zone
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function deliveryZoneForm() {
    return {
        countries: @json($deliveryZone->countries ?: ['']),
        states: @json($deliveryZone->states ?: ['']),
        cities: @json($deliveryZone->cities ?: ['']),
        postalCodes: @json($deliveryZone->postal_codes ?: ['']),
        countriesJson: '[]',
        statesJson: '[]',
        citiesJson: '[]',
        postalCodesJson: '[]',
        
        init() {
            this.updateJsonFields();
            
            // Watch for changes in arrays and update JSON fields
            this.$watch('countries', () => this.updateJsonFields());
            this.$watch('states', () => this.updateJsonFields());
            this.$watch('cities', () => this.updateJsonFields());
            this.$watch('postalCodes', () => this.updateJsonFields());
        },
        
        updateJsonFields() {
            this.countriesJson = JSON.stringify(this.countries.filter(c => c.trim()));
            this.statesJson = JSON.stringify(this.states.filter(s => s.trim()));
            this.citiesJson = JSON.stringify(this.cities.filter(c => c.trim()));
            this.postalCodesJson = JSON.stringify(this.postalCodes.filter(p => p.trim()));
        },
        
        addCountry() {
            this.countries.push('');
            this.updateJsonFields();
        },
        removeCountry(index) {
            this.countries.splice(index, 1);
            this.updateJsonFields();
        },
        
        addState() {
            this.states.push('');
            this.updateJsonFields();
        },
        removeState(index) {
            this.states.splice(index, 1);
            this.updateJsonFields();
        },
        
        addCity() {
            this.cities.push('');
            this.updateJsonFields();
        },
        removeCity(index) {
            this.cities.splice(index, 1);
            this.updateJsonFields();
        },
        
        addPostalCode() {
            this.postalCodes.push('');
            this.updateJsonFields();
        },
        removePostalCode(index) {
            this.postalCodes.splice(index, 1);
            this.updateJsonFields();
        }
    }
}
</script>
</x-app-layout> 