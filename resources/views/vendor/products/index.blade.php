<x-app-layout>
    <div class="max-w-7xl mx-auto py-8" x-data="productManager()">
        <!-- Success Message -->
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

        <!-- Error Message -->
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

        <div class="mt-8">
            <div class="flex flex-wrap md:flex-nowrap items-center gap-2 md:gap-4 mb-6 px-2 md:px-0 w-full">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mr-0 md:mr-4 mb-2 md:mb-0">Products</h1>
                <form method="GET" action="" class="flex items-center w-full xs:w-40 sm:w-56 md:max-w-xs flex-shrink mb-2 md:mb-0 mr-0 md:mr-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products..." class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 focus:outline-none transition" />
                </form>
                <form method="GET" action="" class="flex items-center flex-shrink mb-2 md:mb-0 mr-0 md:mr-2">
                    <select name="status" onchange="this.form.submit()" class="rounded border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 px-3 py-2">
                        <option value="">All Statuses</option>
                        <option value="active" @if(request('status')==='active') selected @endif>Active</option>
                        <option value="inactive" @if(request('status')==='inactive') selected @endif>Inactive</option>
                    </select>
                </form>
                <button type="button" @click="openAddProduct = true" 
                    @if(!auth()->user()->hasSubscriptionFeature('products')) disabled @endif
                    class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg shadow hover:bg-indigo-700 transition flex-shrink-0 min-w-[120px] text-center mb-2 md:mb-0 mr-0 md:mr-2 disabled:opacity-50 disabled:cursor-not-allowed">
                    + Add Product
                    @if(auth()->user()->hasActiveSubscription())
                        <span class="ml-1 text-xs opacity-75">
                            ({{ auth()->user()->getSubscriptionFeatureUsage('products') }}/{{ auth()->user()->getSubscriptionFeatureLimit('products') }})
                        </span>
                    @endif
                </button>
                <button type="button" @click="confirmBulkDelete()" :disabled="selected.length === 0" class="inline-flex items-center justify-center px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-lg shadow hover:bg-red-700 transition disabled:opacity-50 disabled:cursor-not-allowed flex-shrink-0 min-w-[120px] text-center mb-2 md:mb-0">
                    Delete Selected
                </button>
            </div>
        </div>
        
        <!-- Product Limit Warning -->
        @if(auth()->user()->hasActiveSubscription() && !auth()->user()->hasSubscriptionFeature('products'))
            <div class="mb-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-yellow-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                    <div class="flex-1">
                        <p class="text-sm text-yellow-800">
                            You've reached your product limit ({{ auth()->user()->getSubscriptionFeatureLimit('products') }}). 
                            <a href="{{ route('vendor.subscription.index') }}" class="font-medium underline hover:text-yellow-900">Upgrade your subscription</a> to add more products.
                        </p>
                    </div>
                </div>
            </div>
        @endif
        
        <!-- Low Stock Alert -->
        @if($lowStockProducts->count() > 0)
            <div class="mb-6 bg-gradient-to-r from-orange-50 to-red-50 dark:from-orange-900/20 dark:to-red-900/20 border border-orange-200 dark:border-orange-800 rounded-lg overflow-hidden shadow-sm">
                <div class="p-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-6 w-6 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-orange-900 dark:text-orange-100">Low Stock Alert</h3>
                                <p class="text-xs text-orange-700 dark:text-orange-300">
                                    {{ $lowStockProducts->count() }} product{{ $lowStockProducts->count() > 1 ? 's' : '' }} with low inventory (5 or fewer items)
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="text-xs text-orange-600 dark:text-orange-400 font-medium">
                                {{ $lowStockProducts->pluck('inventory')->sum() }} total items left
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        
        <!-- Desktop Table -->
        <div class="relative overflow-x-auto shadow-md sm:rounded-lg bg-white dark:bg-gray-800 hidden md:block">
            <form method="POST" id="bulk-delete-form" action="{{ route('vendor.products.destroy', 0) }}">
                @csrf
                @method('DELETE')
                <input type="hidden" name="ids" :value="selected.join(',')">
            </form>
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs uppercase bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                    <tr>
                        <th scope="col" class="px-6 py-3">
                            <input type="checkbox" x-model="selectAll" @change="toggleAll(@js($products->items()))" class="form-checkbox rounded text-indigo-600 dark:bg-gray-800 dark:border-gray-700">
                        </th>
                        <th scope="col" class="px-6 py-3">Image</th>
                        <th scope="col" class="px-6 py-3">Name</th>
                        <th scope="col" class="px-6 py-3">Category</th>
                        <th scope="col" class="px-6 py-3">Price</th>
                        <th scope="col" class="px-6 py-3">Inventory</th>
                        <th scope="col" class="px-6 py-3">Type</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                        <th scope="col" class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                            <td class="px-6 py-4">
                                <input type="checkbox" :value="{{ $product->id }}" x-model="selected" class="form-checkbox rounded text-indigo-600 dark:bg-gray-800 dark:border-gray-700">
                            </td>
                            <td class="px-6 py-4">
                                @if($product->getMainImage())
                                    <img src="{{ $product->getMainImage() }}" alt="{{ $product->name }}" class="h-12 w-12 object-cover rounded" />
                                @else
                                    <span class="inline-block h-12 w-12 bg-gray-200 dark:bg-gray-700 rounded"></span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-gray-100">{{ $product->name }}</td>
                            <td class="px-6 py-4 text-gray-700 dark:text-gray-300">{{ $product->category->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-gray-700 dark:text-gray-300">{{ $product->getFormattedPrice() }}</td>
                            <td class="px-6 py-4">
                                <span class="text-gray-700 dark:text-gray-300 {{ $product->inventory <= 5 && $product->inventory > 0 ? 'text-orange-600 dark:text-orange-400 font-medium' : '' }}">
                                    {{ $product->inventory }}
                                    @if($product->inventory <= 5 && $product->inventory > 0)
                                        <span class="ml-1 text-xs">⚠️</span>
                                    @endif
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-700 dark:text-gray-300 capitalize">{{ $product->product_type }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-block px-2 py-1 rounded text-xs font-semibold {{ $product->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $product->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right flex gap-2 justify-end">
                                <a href="{{ route('vendor.products.show', $product) }}" class="font-medium text-blue-600 dark:text-blue-400 hover:underline">View</a>
                                <button type="button" @click="openEditModal(@js($product))" class="font-medium text-indigo-600 dark:text-indigo-400 hover:underline">Edit</button>
                                <button type="button" @click="confirmDelete({{ $product->id }})" class="font-medium text-red-600 dark:text-red-400 hover:underline">Delete</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-8 text-center text-gray-500">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-4 px-6">{{ $products->links() }}</div>
        </div>
        <!-- Mobile Card List -->
        <div class="md:hidden space-y-4">
            @forelse($products as $product)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 flex flex-col gap-2">
                    <div class="flex items-center gap-3">
                        <input type="checkbox" :value="{{ $product->id }}" x-model="selected" class="form-checkbox rounded text-indigo-600 dark:bg-gray-800 dark:border-gray-700">
                        @if($product->getMainImage())
                            <img src="{{ $product->getMainImage() }}" alt="{{ $product->name }}" class="h-12 w-12 object-cover rounded" />
                        @else
                            <span class="inline-block h-12 w-12 bg-gray-200 dark:bg-gray-700 rounded"></span>
                        @endif
                        <div class="flex-1">
                            <div class="font-semibold text-gray-900 dark:text-gray-100">{{ $product->name }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-300">{{ $product->category->name ?? 'N/A' }}</div>
                        </div>
                        <span class="inline-block px-2 py-1 rounded text-xs font-semibold {{ $product->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $product->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                    <div class="flex flex-wrap gap-2 text-sm text-gray-700 dark:text-gray-300">
                        <div><span class="font-medium">Price:</span> {{ $product->getFormattedPrice() }}</div>
                        <div><span class="font-medium">Inventory:</span> 
                            <span class="{{ $product->inventory <= 5 && $product->inventory > 0 ? 'text-orange-600 dark:text-orange-400 font-medium' : '' }}">
                                {{ $product->inventory }}
                                @if($product->inventory <= 5 && $product->inventory > 0)
                                    <span class="ml-1">⚠️</span>
                                @endif
                            </span>
                        </div>
                        <div><span class="font-medium">Type:</span> <span class="capitalize">{{ $product->product_type }}</span></div>
                    </div>
                    <div class="flex gap-3 justify-end mt-2">
                        <a href="{{ route('vendor.products.show', $product) }}" class="font-medium text-blue-600 dark:text-blue-400 hover:underline">View</a>
                        <button type="button" @click="openEditModal(@js($product))" class="font-medium text-indigo-600 dark:text-indigo-400 hover:underline">Edit</button>
                        <button type="button" @click="confirmDelete({{ $product->id }})" class="font-medium text-red-600 dark:text-red-400 hover:underline">Delete</button>
                    </div>
                </div>
            @empty
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 text-center text-gray-500">No products found.</div>
            @endforelse
            <div class="mt-4 px-2">{{ $products->links() }}</div>
        </div>

        <!-- Single Delete Modal -->
        <div x-show="openDelete" x-cloak tabindex="-1" class="fixed top-0 left-0 right-0 z-50 flex items-center justify-center w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-modal md:h-full bg-black bg-opacity-40">
            <div class="relative w-full max-w-md h-full md:h-auto">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-800">
                    <button @click="closeModals()" type="button" class="absolute top-3 end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-700 dark:hover:text-white" data-modal-hide="deleteModal">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                    </button>
                    <div class="p-6 text-center">
                        <svg class="mx-auto mb-4 text-gray-400 w-12 h-12 dark:text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        <h3 class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400">Are you sure you want to delete this product?</h3>
                        <form :action="`{{ url('vendor/products') }}/${deleteId}`" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center mr-2">Yes, delete</button>
                            <button type="button" @click="closeModals()" class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600">Cancel</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bulk Delete Modal -->
        <div x-show="openBulkDelete" x-cloak tabindex="-1" class="fixed top-0 left-0 right-0 z-50 flex items-center justify-center w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-modal md:h-full bg-black bg-opacity-40">
            <div class="relative w-full max-w-md h-full md:h-auto">
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-800">
                    <button @click="closeModals()" type="button" class="absolute top-3 end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-700 dark:hover:text-white" data-modal-hide="bulkDeleteModal">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                    </button>
                    <div class="p-6 text-center">
                        <svg class="mx-auto mb-4 text-gray-400 w-12 h-12 dark:text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        <h3 class="mb-5 text-lg font-normal text-gray-500 dark:text-gray-400">Are you sure you want to delete the selected products?</h3>
                        <form method="POST" action="{{ route('vendor.products.destroy', 0) }}" @submit.prevent="document.getElementById('bulk-delete-form').submit();">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="ids" :value="selected.join(',')">
                            <button type="submit" class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center mr-2">Yes, delete</button>
                            <button type="button" @click="closeModals()" class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600">Cancel</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Product Modal -->
        <div x-show="openAddProduct" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40">
            <div class="relative w-full max-w-2xl mx-auto bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                <button @click="closeModals()" type="button" class="absolute top-3 right-3 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-700 dark:hover:text-white">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                </button>
                <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-gray-100">Add Product</h2>
                <form method="POST" action="{{ route('vendor.products.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Name</label>
                            <input type="text" name="name" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('name') border-red-500 @enderror" />
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Category</label>
                            <select name="category_id" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('category_id') border-red-500 @enderror">
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Description</label>
                            <textarea name="description" rows="2" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Price</label>
                            <input type="number" name="price" step="0.01" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('price') border-red-500 @enderror" />
                            @error('price')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Compare Price</label>
                            <input type="number" name="compare_price" step="0.01" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('compare_price') border-red-500 @enderror" />
                            @error('compare_price')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Inventory</label>
                            <input type="number" name="inventory" min="0" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('inventory') border-red-500 @enderror" />
                            @error('inventory')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">SKU</label>
                            <input type="text" name="sku" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Product Type</label>
                            <select name="product_type" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Select Type</option>
                                <option value="physical">Physical</option>
                                <option value="digital">Digital</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Weight (kg)</label>
                            <input type="number" name="weight" step="0.01" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" />
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Images</label>
                            <input type="file" name="images[]" multiple accept="image/*" class="mt-1 block w-full text-gray-900 dark:text-gray-100" />
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Digital File</label>
                            <input type="file" name="digital_file" accept="application/zip,application/pdf,application/octet-stream" class="mt-1 block w-full text-gray-900 dark:text-gray-100" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Status</label>
                            <select name="is_active" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Featured</label>
                            <select name="is_featured" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="0">No</option>
                                <option value="1">Yes</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 mt-4">
                        <button type="button" @click="closeModals()" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Save Product</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Edit Product Modal -->
        <div x-show="openEditProduct" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40">
            <div class="relative w-full max-w-2xl mx-auto bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                <button @click="closeModals()" type="button" class="absolute top-3 right-3 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-700 dark:hover:text-white">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                </button>
                <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-gray-100">Edit Product</h2>
                <form method="POST" :action="`{{ url('vendor/products') }}/${editProduct?.id}`" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Name</label>
                            <input type="text" name="name" :value="editProduct?.name" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('name') border-red-500 @enderror" />
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Category</label>
                            <select name="category_id" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('category_id') border-red-500 @enderror">
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option :value="{{ $category->id }}" :selected="editProduct?.category_id == {{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Description</label>
                            <textarea name="description" rows="2" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" x-text="editProduct?.description"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Price</label>
                            <input type="number" name="price" step="0.01" :value="editProduct?.price" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('price') border-red-500 @enderror" />
                            @error('price')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Compare Price</label>
                            <input type="number" name="compare_price" step="0.01" :value="editProduct?.compare_price" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('compare_price') border-red-500 @enderror" />
                            @error('compare_price')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Inventory</label>
                            <input type="number" name="inventory" min="0" :value="editProduct?.inventory" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('inventory') border-red-500 @enderror" />
                            @error('inventory')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">SKU</label>
                            <input type="text" name="sku" :value="editProduct?.sku" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Product Type</label>
                            <select name="product_type" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Select Type</option>
                                <option value="physical" :selected="editProduct?.product_type === 'physical'">Physical</option>
                                <option value="digital" :selected="editProduct?.product_type === 'digital'">Digital</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Weight (kg)</label>
                            <input type="number" name="weight" step="0.01" :value="editProduct?.weight" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" />
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Current Images</label>
                            <div class="mt-2 flex flex-wrap gap-2" x-show="editProduct?.images && editProduct.images.length > 0">
                                <template x-for="(image, index) in editProduct.images" :key="index">
                                    <div class="relative">
                                        <img :src="`/storage/${image}`" class="h-16 w-16 object-cover rounded" />
                                        <button type="button" @click="deleteImage(editProduct.id, index)" class="absolute -top-1 -right-1 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs">×</button>
                                    </div>
                                </template>
                            </div>
                            <p class="text-sm text-gray-500 mt-1" x-show="!editProduct?.images || editProduct.images.length === 0">No images uploaded</p>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Add New Images</label>
                            <input type="file" name="images[]" multiple accept="image/*" class="mt-1 block w-full text-gray-900 dark:text-gray-100" />
                        </div>
                        <div class="md:col-span-2" x-show="editProduct?.product_type === 'digital'">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Current Digital File</label>
                            <div class="mt-2" x-show="editProduct?.digital_file">
                                <p class="text-sm text-gray-600" x-text="editProduct.digital_file.split('/').pop()"></p>
                            </div>
                            <p class="text-sm text-gray-500 mt-1" x-show="!editProduct?.digital_file">No digital file uploaded</p>
                        </div>
                        <div class="md:col-span-2" x-show="editProduct?.product_type === 'digital'">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Replace Digital File</label>
                            <input type="file" name="digital_file" accept="application/zip,application/pdf,application/octet-stream" class="mt-1 block w-full text-gray-900 dark:text-gray-100" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Status</label>
                            <select name="is_active" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="1" :selected="editProduct?.is_active">Active</option>
                                <option value="0" :selected="!editProduct?.is_active">Inactive</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Featured</label>
                            <select name="is_featured" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="0" :selected="!editProduct?.is_featured">No</option>
                                <option value="1" :selected="editProduct?.is_featured">Yes</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 mt-4">
                        <button type="button" @click="closeModals()" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Update Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout> 