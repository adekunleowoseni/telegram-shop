@extends('layouts.admin')

@section('content')
<div x-data="{
    openCreateModal: false,
    openEditModal: false,
    openDeleteModal: false,
    editingVendor: null,
    setEdit(vendor) {
        // Ensure vendor subscription data is properly structured
        this.editingVendor = {
            ...vendor,
            vendor_subscription: vendor.vendor_subscription || null,
            subscription_package_id: vendor.vendor_subscription ? vendor.vendor_subscription.subscription_package_id : ''
        };
        this.openEditModal = true;
    },
    setDelete(vendor) {
        this.editingVendor = vendor;
        this.openDeleteModal = true;
    }
}" class="p-4">
    <div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Vendors</h1>
            <button @click="openCreateModal = true" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">+ Create Vendor</button>
    </div>

    <!-- Filter Bar -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 pb-2 bg-white dark:bg-gray-800 rounded-lg shadow-sm px-4 py-4">
        <form method="GET" class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto items-center" id="filter-form">
            <!-- Status Dropdown -->
            <div class="relative w-full sm:w-auto">
                <button id="statusDropdownButton" data-dropdown-toggle="statusDropdown" class="inline-flex items-center w-full sm:w-auto justify-center text-gray-700 dark:text-gray-200 bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:outline-none hover:bg-gray-200 dark:hover:bg-gray-600 focus:ring-2 focus:ring-indigo-400 font-medium rounded-lg text-sm px-4 py-2 transition" type="button">
                    <svg class="w-4 h-4 mr-2 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7"/></svg>
                    <span id="statusDropdownLabel">All Statuses</span>
                    <svg class="w-3 h-3 ml-2" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 10 6"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/></svg>
                </button>
                <div id="statusDropdown" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-44 dark:bg-gray-700 dark:divide-gray-600">
                    <ul class="py-2 text-sm text-gray-700 dark:text-gray-200" aria-labelledby="statusDropdownButton">
                        <li><a href="#" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600" onclick="setStatusFilter('All Statuses')">All Statuses</a></li>
                        <li><a href="#" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600" onclick="setStatusFilter('Active')">Active</a></li>
                        <li><a href="#" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600" onclick="setStatusFilter('Suspended')">Suspended</a></li>
                    </ul>
                </div>
            </div>
            <!-- Search Input -->
            <div class="relative w-full sm:w-80">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path></svg>
                </div>
                <input type="text" id="vendor-search" class="block w-full p-2 pl-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-indigo-500 dark:focus:border-indigo-500" placeholder="Search by name or email">
            </div>
            <!-- Rows Per Page Dropdown -->
            <div class="relative w-full sm:w-auto">
                <select name="perPage" onchange="document.getElementById('filter-form').submit();" class="block w-full sm:w-auto px-4 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="10" @if(request('perPage', $vendors->perPage()) == 10) selected @endif>10 rows</option>
                    <option value="15" @if(request('perPage', $vendors->perPage()) == 15) selected @endif>15 rows</option>
                    <option value="25" @if(request('perPage', $vendors->perPage()) == 25) selected @endif>25 rows</option>
                    <option value="50" @if(request('perPage', $vendors->perPage()) == 50) selected @endif>50 rows</option>
                    <option value="100" @if(request('perPage', $vendors->perPage()) == 100) selected @endif>100 rows</option>
                </select>
            </div>
        </form>
    </div>
    <!-- Desktop Table -->
    <div class="hidden md:block bg-white dark:bg-gray-800 shadow rounded-lg overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700" id="vendor-table">
            <thead class="bg-gray-50 dark:bg-gray-900">
                <tr>
                    <th class="px-8 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Name</th>
                    <th class="px-8 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Email</th>
                    <th class="px-8 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Company</th>
                    <th class="px-8 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                    <th class="px-8 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Subscription</th>
                    <th class="px-8 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Start Date</th>
                    <th class="px-8 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Expires</th>
                    <th class="px-8 py-4 text-right text-xs font-bold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                    <th class="px-4 py-2">Account Status</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-100 dark:divide-gray-700">
                @forelse($vendors as $vendor)
                <tr data-status="{{ $vendor->is_active ? 'Active' : 'Suspended' }}" data-name="{{ strtolower($vendor->name) }}" data-email="{{ strtolower($vendor->email) }}">
                    <td class="px-8 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $vendor->name }}</td>
                    <td class="px-8 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">{{ $vendor->email }}</td>
                    <td class="px-8 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">{{ $vendor->company_name ?? '-' }}</td>
                    <td class="px-8 py-4 whitespace-nowrap text-sm">
                        @if($vendor->is_active)
                            <span class="inline-flex items-center px-3 py-1 rounded text-xs font-semibold bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">Active</span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded text-xs font-semibold bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">Suspended</span>
                        @endif
                    </td>
                    <td class="px-8 py-4 whitespace-nowrap text-sm">
                        @if($vendor->vendorSubscription)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $vendor->vendorSubscription->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst($vendor->vendorSubscription->status) }}
                            </span>
                            <div class="text-xs text-gray-500 mt-1">{{ $vendor->vendorSubscription->subscriptionPackage->name ?? '' }}</div>
                        @elseif($vendor->isOnTrial())
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Trial</span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-500">-</span>
                        @endif
                    </td>
                    <td class="px-8 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                        @if($vendor->vendorSubscription && $vendor->vendorSubscription->start_date)
                            {{ $vendor->vendorSubscription->start_date->format('M d, Y') }}
                        @elseif($vendor->isOnTrial() && $vendor->created_at)
                            {{ $vendor->created_at->format('M d, Y') }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="px-8 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                        @if($vendor->vendorSubscription && $vendor->vendorSubscription->end_date)
                            {{ $vendor->vendorSubscription->end_date->format('M d, Y') }}
                        @elseif($vendor->isOnTrial() && $vendor->trial_ends_at)
                            {{ $vendor->trial_ends_at->format('M d, Y') }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="px-6 py-3 text-right">
                        <div class="flex justify-end">
                            <div class="relative inline-block text-left">
                                <button id="dropdownMenuButton-{{ $vendor->id }}" data-dropdown-toggle="dropdownMenu-{{ $vendor->id }}" class="inline-flex justify-center w-10 h-10 rounded-full bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600 focus:outline-none" type="button" aria-expanded="true" aria-haspopup="true">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="6" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="12" cy="18" r="1.5"/></svg>
                                </button>
                                <div id="dropdownMenu-{{ $vendor->id }}" class="z-20 hidden absolute right-0 mt-2 w-44 origin-top-right bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 divide-y divide-gray-100 dark:divide-gray-700 rounded-lg shadow-lg focus:outline-none">
                                    <div class="py-1">
                                        <a href="{{ route('admin.vendors.show', $vendor->id) }}" class="block px-4 py-2 text-sm text-indigo-700 dark:text-indigo-200 hover:bg-indigo-50 dark:hover:bg-indigo-900 rounded transition">View</a>
                                        <a href="#" @click="setEdit(@js($vendor))" class="block px-4 py-2 text-sm text-yellow-700 dark:text-yellow-200 hover:bg-yellow-50 dark:hover:bg-yellow-900 rounded transition">Edit</a>
                                        <a href="#" @click="setDelete(@js($vendor))" class="block px-4 py-2 text-sm text-red-700 dark:text-red-200 hover:bg-red-50 dark:hover:bg-red-900 rounded transition">Delete</a>
                                        @if(auth()->user()->isAdmin())
                                        <form action="{{ route('admin.vendors.login-as', $vendor->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-blue-700 dark:text-blue-200 hover:bg-blue-50 dark:hover:bg-blue-900 rounded transition">Login as Vendor</button>
                                        </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-2 text-center">
                        <form method="POST" action="{{ route('admin.vendors.toggle-status', $vendor->id) }}">
                            @csrf
                            <button type="submit"
                                class="px-3 py-1 rounded text-xs font-semibold
                                    {{ $vendor->is_active ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-red-100 text-red-700 hover:bg-red-200' }}">
                                {{ $vendor->is_active ? 'Deactivate' : 'Activate' }}
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-8 py-8 text-center text-gray-500 dark:text-gray-400 text-sm">No vendors found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $vendors->links() }}</div>
    </div>
    <!-- Mobile Cards -->
    <div class="md:hidden space-y-4">
        @forelse($vendors as $vendor)
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-4 flex flex-col space-y-2">
            <div class="flex items-center justify-between">
                <div class="font-bold text-gray-900 dark:text-gray-100 text-base">{{ $vendor->name }}</div>
                @if($vendor->is_active)
                    <span class="inline-flex items-center px-2 py-1 rounded text-xs font-semibold bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">Active</span>
                @else
                    <span class="inline-flex items-center px-2 py-1 rounded text-xs font-semibold bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">Suspended</span>
                @endif
            </div>
            <div class="text-sm text-gray-700 dark:text-gray-300 break-all">{{ $vendor->email }}</div>
            <div class="text-sm text-gray-700 dark:text-gray-300">{{ $vendor->company_name ?? '-' }}</div>
            <div class="flex flex-wrap gap-2 pt-2">
                @if($vendor->vendorSubscription)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $vendor->vendorSubscription->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ ucfirst($vendor->vendorSubscription->status) }}
                    </span>
                    <span class="text-xs text-gray-500">{{ $vendor->vendorSubscription->subscriptionPackage->name ?? '' }}</span>
                @elseif($vendor->isOnTrial())
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Trial</span>
                @else
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-500">-</span>
                @endif
            </div>
            <div class="flex flex-wrap gap-2 text-xs text-gray-500">
                <span>Start:
                    @if($vendor->vendorSubscription && $vendor->vendorSubscription->start_date)
                        {{ $vendor->vendorSubscription->start_date->format('M d, Y') }}
                    @elseif($vendor->isOnTrial() && $vendor->created_at)
                        {{ $vendor->created_at->format('M d, Y') }}
                    @else
                        -
                    @endif
                </span>
                <span>Expires:
                    @if($vendor->vendorSubscription && $vendor->vendorSubscription->end_date)
                        {{ $vendor->vendorSubscription->end_date->format('M d, Y') }}
                    @elseif($vendor->isOnTrial() && $vendor->trial_ends_at)
                        {{ $vendor->trial_ends_at->format('M d, Y') }}
                    @else
                        -
                    @endif
                </span>
            </div>
            <div class="flex space-x-2 pt-2">
                <a href="{{ route('admin.vendors.show', $vendor->id) }}" class="flex-1 text-center px-3 py-1 rounded bg-indigo-50 text-indigo-700 hover:bg-indigo-100 dark:bg-indigo-900 dark:text-indigo-200 dark:hover:bg-indigo-800 transition text-sm">View</a>
                <a href="#" @click="setEdit(@js($vendor))" class="flex-1 text-center px-3 py-1 rounded bg-yellow-50 text-yellow-700 hover:bg-yellow-100 dark:bg-yellow-900 dark:text-yellow-200 dark:hover:bg-yellow-800 transition text-sm">Edit</a>
                <a href="#" @click="setDelete(@js($vendor))" class="flex-1 text-center px-3 py-1 rounded bg-red-50 text-red-700 hover:bg-red-100 dark:bg-red-900 dark:text-red-200 dark:hover:bg-red-800 transition text-sm">Delete</a>
            </div>
        </div>
        @empty
        <div class="p-2 text-center text-gray-500 dark:text-gray-400 text-sm">No vendors found.</div>
        @endforelse
        <div class="p-2">{{ $vendors->links() }}</div>
    </div>

    <!-- Create Vendor Modal -->
    <div x-show="openCreateModal" x-cloak class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
        <div class="bg-white p-6 rounded shadow-lg w-full max-w-lg">
            <h3 class="text-lg font-bold mb-4">Create Vendor</h3>
            <form method="POST" action="{{ route('admin.vendors.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-1">Name</label>
                    <input type="text" name="name" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" name="email" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Password</label>
                    <input type="password" name="password" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Subscription Package</label>
                    <select name="subscription_package_id" class="w-full border rounded px-3 py-2" required>
                        <option value="" disabled selected>Select a package</option>
                        @foreach($packages as $package)
                            <option value="{{ $package->id }}">{{ $package->name }} ({{ number_format($package->price, 2) }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="openCreateModal = false" class="px-4 py-2 bg-gray-200 text-gray-700 rounded">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">Create Vendor</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Vendor Modal -->
    <div x-show="openEditModal && editingVendor" x-cloak class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
        <div class="bg-white p-6 rounded shadow-lg w-full max-w-lg">
            <h3 class="text-lg font-bold mb-4">Edit Vendor</h3>
            <form method="POST" :action="`/admin/vendors/${editingVendor.id}`" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium mb-1">Name</label>
                    <input type="text" name="name" x-model="editingVendor.name" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" name="email" x-model="editingVendor.email" class="w-full border rounded px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Password <span class="text-xs text-gray-400">(leave blank to keep current)</span></label>
                    <input type="password" name="password" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Subscription Package</label>
                    <select name="subscription_package_id" x-model="editingVendor.subscription_package_id" class="w-full border rounded px-3 py-2" required>
                        <option value="" disabled>Select a package</option>
                        @foreach($packages as $package)
                            <option value="{{ $package->id }}">{{ $package->name }} ({{ number_format($package->price, 2) }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="openEditModal = false; editingVendor = null" class="px-4 py-2 bg-gray-200 text-gray-700 rounded">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">Update Vendor</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Vendor Modal -->
    <div x-show="openDeleteModal && editingVendor" x-cloak class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
        <div class="bg-white p-6 rounded shadow-lg w-full max-w-lg">
            <h3 class="text-lg font-bold mb-4">Delete Vendor</h3>
            <form method="POST" :action="`/admin/vendors/${editingVendor.id}`">
                @csrf
                @method('DELETE')
                <p>Are you sure you want to delete this vendor?</p>
                <div class="flex justify-end gap-2 mt-4">
                    <button type="button" @click="openDeleteModal = false; editingVendor = null" class="px-4 py-2 bg-gray-200 text-gray-700 rounded">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Flowbite JS for dropdowns -->
<script src="https://unpkg.com/flowbite@2.3.0/dist/flowbite.min.js"></script>
<script>
// Filter bar logic (frontend only)
function setStatusFilter(label) {
    document.getElementById('statusDropdownLabel').innerText = label;
    filterTable();
}
function filterTable() {
    const status = document.getElementById('statusDropdownLabel').innerText;
    const search = document.getElementById('vendor-search').value.toLowerCase();
    document.querySelectorAll('#vendor-table tbody tr').forEach(row => {
        const rowStatus = row.getAttribute('data-status');
        const name = row.getAttribute('data-name');
        const email = row.getAttribute('data-email');
        let show = true;
        if (status !== 'All Statuses' && rowStatus !== status) show = false;
        if (search && !(name.includes(search) || email.includes(search))) show = false;
        row.style.display = show ? '' : 'none';
    });
}
document.getElementById('vendor-search').addEventListener('input', filterTable);
</script>
<style>[x-cloak] { display: none !important; }</style>
@endsection 