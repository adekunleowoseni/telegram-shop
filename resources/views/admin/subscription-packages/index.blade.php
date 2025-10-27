@extends('layouts.admin')

@section('content')
<div x-data="{
    openAddModal: false,
    openEditModal: false,
    openDeleteModalId: null,
    editingPackage: null,
    setEdit(pkg) {
        this.editingPackage = JSON.parse(JSON.stringify(pkg));
        this.editingPackage.status = pkg.status ?? 'inactive';
        this.editingPackage.is_active = (pkg.status === 'active');
        this.editingPackage.max_products = pkg.max_products ?? 0;
        this.editingPackage.max_orders = pkg.max_orders ?? 0;
        this.editingPackage.max_staff = pkg.max_staff ?? 0;
        this.editingPackage.telegram_bot = !!pkg.telegram_bot;
        this.editingPackage.digital_products = !!pkg.digital_products;
        this.editingPackage.analytics = !!pkg.analytics;
        this.editingPackage.custom_payment_gateway = !!pkg.custom_payment_gateway;
        this.editingPackage.name = pkg.name ?? '';
        this.editingPackage.price = pkg.price ?? 0;
        this.editingPackage.duration = pkg.duration ?? 'monthly';
        this.editingPackage.description = pkg.description ?? '';
        this.openEditModal = true;
    },
    setDelete(id) { this.openDeleteModalId = id; },
}" class="p-4">

 
    <div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Subscription Packages</h2>
        <button @click="openAddModal = true" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">+ Create Package</button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($packages as $package)
            <div class="bg-white rounded-lg shadow p-6 flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <h3 class="text-xl font-semibold">{{ $package->name }}</h3>
                        @if($package->status === 'active')
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded">Active</span>
                        @else
                            <span class="text-xs bg-red-100 text-red-700 px-2 py-1 rounded">Inactive</span>
                        @endif
                    </div>
                    <div class="text-3xl font-bold text-indigo-600 mb-1">{{ $currencySymbol }}{{ number_format($package->price, 2) }}</div>
                    <div class="text-gray-500 mb-2">
                        @if($package->duration === 'weekly')
                            Weekly
                        @elseif($package->duration === 'monthly')
                            Monthly
                        @elseif($package->duration === 'quarterly')
                            Quarterly
                        @elseif($package->duration === 'annual')
                            Annual
                        @else
                            {{ ucfirst($package->duration) }}
                        @endif
                    </div>
                    <div class="text-gray-700 mb-4">{{ $package->description }}</div>
                    <ul class="mb-4">
                        @foreach($package->features as $feature)
                            <li class="flex items-center text-green-600"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>{{ $feature }}</li>
                        @endforeach
                        @if($package->telegram_bot)
                            <li class="flex items-center text-green-600"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>Telegram bot integration</li>
                        @endif
                        @if($package->digital_products)
                            <li class="flex items-center text-green-600"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>Digital products</li>
                        @endif
                        @if($package->analytics)
                            <li class="flex items-center text-green-600"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>Analytics</li>
                        @endif
                        @if($package->custom_payment_gateway)
                            <li class="flex items-center text-green-600"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>Custom payment gateway</li>
                        @endif
                        @if(isset($package->max_products))
                            <li class="flex items-center text-green-600"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>Maximum products: {{ $package->max_products == -1 ? 'Unlimited' : $package->max_products }}</li>
                        @endif
                        @if(isset($package->max_orders))
                            <li class="flex items-center text-green-600"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>Maximum orders: {{ $package->max_orders == -1 ? 'Unlimited' : $package->max_orders }}</li>
                        @endif
                        @if(isset($package->max_staff))
                            <li class="flex items-center text-green-600"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>Maximum staff: {{ $package->max_staff == -1 ? 'Unlimited' : $package->max_staff }}</li>
                        @endif
                    </ul>
                </div>
                <div class="flex gap-2 mt-2">
                    <button @click="setEdit(@js($package))" class="flex-1 px-3 py-2 bg-blue-50 text-blue-700 rounded hover:bg-blue-100 transition">Edit</button>
                    <button @click="setDelete({{ $package->id }})" class="flex-1 px-3 py-2 bg-red-50 text-red-700 rounded hover:bg-red-100 transition">Delete</button>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Add Package Modal -->
    <div x-show="openAddModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
        <div class="bg-white p-6 rounded shadow-lg w-full max-w-lg">
            <h3 class="text-lg font-bold mb-4">Create Package</h3>
            @include('admin.subscription-packages.partials.form', [
                'action' => route('admin.subscription-packages.store'),
                'method' => 'POST',
                'package' => null
            ])
            <button @click="openAddModal = false" class="mt-4 px-4 py-2 bg-red-600 text-white rounded">Close</button>
        </div>
    </div>

    <!-- Edit Package Modal -->
    <div x-show="openEditModal && editingPackage" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
        <div class="bg-white p-6 rounded shadow-lg w-full max-w-lg">
            <h3 class="text-lg font-bold mb-4">Edit Package</h3>
            <template x-if="editingPackage">
                <form method="POST" :action="`/admin/subscription-packages/${editingPackage.id}`">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Name</label>
                        <input type="text" name="name" x-model="editingPackage.name" class="w-full border rounded px-3 py-2" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Price ({{ $currencyCode }})</label>
                        <input type="number" step="0.01" name="price" x-model="editingPackage.price" class="w-full border rounded px-3 py-2" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Duration</label>
                        <select name="duration" x-model="editingPackage.duration" class="w-full border rounded px-3 py-2" required>
                            <option value="weekly">Weekly</option>
                            <option value="monthly">Monthly</option>
                            <option value="quarterly">Quarterly</option>
                            <option value="annual">Annual</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Description</label>
                        <textarea name="description" x-model="editingPackage.description" class="w-full border rounded px-3 py-2" required></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Max Products</label>
                        <input type="number" name="max_products" x-model="editingPackage.max_products" class="w-full border rounded px-3 py-2" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Max Orders</label>
                        <input type="number" name="max_orders" x-model="editingPackage.max_orders" class="w-full border rounded px-3 py-2" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Max Staff</label>
                        <input type="number" name="max_staff" x-model="editingPackage.max_staff" class="w-full border rounded px-3 py-2" required>
                    </div>
                    <div class="mb-4 flex items-center gap-4">
                        <div>
                            <input type="hidden" name="telegram_bot" value="0">
                            <input type="checkbox" name="telegram_bot" id="edit_telegram_bot" value="1" x-model="editingPackage.telegram_bot">
                            <label for="edit_telegram_bot" class="ml-2 text-sm">Telegram Bot</label>
                        </div>
                        <div>
                            <input type="hidden" name="digital_products" value="0">
                            <input type="checkbox" name="digital_products" id="edit_digital_products" value="1" x-model="editingPackage.digital_products">
                            <label for="edit_digital_products" class="ml-2 text-sm">Digital Products</label>
                        </div>
                        <div>
                            <input type="hidden" name="analytics" value="0">
                            <input type="checkbox" name="analytics" id="edit_analytics" value="1" x-model="editingPackage.analytics">
                            <label for="edit_analytics" class="ml-2 text-sm">Analytics</label>
                        </div>
                        <div>
                            <input type="hidden" name="custom_payment_gateway" value="0">
                            <input type="checkbox" name="custom_payment_gateway" id="edit_custom_payment_gateway" value="1" x-model="editingPackage.custom_payment_gateway">
                            <label for="edit_custom_payment_gateway" class="ml-2 text-sm">Custom Payment Gateway</label>
                        </div>
                    </div>
                    <div class="mb-4 flex items-center">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" id="edit_is_active" value="1" x-model="editingPackage.is_active">
                        <label for="edit_is_active" class="ml-2 text-sm">Active</label>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">Save</button>
                        <button type="button" @click="openEditModal = false; editingPackage = null" class="px-4 py-2 bg-red-600 text-white rounded">Close</button>
                    </div>
                </form>
            </template>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div x-show="openDeleteModalId !== null" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
        <div class="bg-white p-6 rounded shadow-lg w-full max-w-lg">
            <form method="POST" :action="`/admin/subscription-packages/${openDeleteModalId}`">
                @csrf
                @method('DELETE')
                <p>Are you sure you want to delete this package?</p>
                <div class="flex justify-end gap-2 mt-4">
                    <button type="button" @click="openDeleteModalId = null" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection 