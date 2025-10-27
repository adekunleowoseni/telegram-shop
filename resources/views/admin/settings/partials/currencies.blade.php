<div class="mb-8">
    <h2 class="text-xl font-bold mb-4">Currency Management</h2>
    
    <!-- Add/Edit Currency Form -->
    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 mb-6">
        <h3 class="text-lg font-medium mb-3">Add New Currency</h3>
        <form action="{{ route('admin.settings.currencies') }}" method="POST" class="grid grid-cols-1 md:grid-cols-6 gap-3 items-end">
            @csrf
            <input type="text" name="code" placeholder="Code (e.g. USD)" 
                class="rounded border-gray-300 dark:bg-gray-600 dark:border-gray-500 dark:text-gray-100 focus:ring-indigo-500 focus:border-indigo-500" 
                value="{{ old('code') }}" required>
            <input type="text" name="name" placeholder="Name (e.g. US Dollar)" 
                class="rounded border-gray-300 dark:bg-gray-600 dark:border-gray-500 dark:text-gray-100 focus:ring-indigo-500 focus:border-indigo-500" 
                value="{{ old('name') }}" required>
            <input type="text" name="symbol" placeholder="Symbol (e.g. $)" 
                class="rounded border-gray-300 dark:bg-gray-600 dark:border-gray-500 dark:text-gray-100 focus:ring-indigo-500 focus:border-indigo-500" 
                value="{{ old('symbol') }}" required>
            <input type="number" name="rate" placeholder="Rate" step="0.0001" min="0" 
                class="rounded border-gray-300 dark:bg-gray-600 dark:border-gray-500 dark:text-gray-100 focus:ring-indigo-500 focus:border-indigo-500" 
                value="{{ old('rate', '1.00') }}" required>
            <select name="rate_source" 
                class="rounded border-gray-300 dark:bg-gray-600 dark:border-gray-500 dark:text-gray-100 focus:ring-indigo-500 focus:border-indigo-500">
                <option value="manual">Manual Rate</option>
                <option value="api">API Rate</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded bg-indigo-600 text-white hover:bg-indigo-700 font-semibold">
                Add Currency
            </button>
        </form>
    </div>

    <!-- Currencies Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Default</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Code</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Symbol</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Rate</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @php 
                    $currencies = $groupedSettings['currency']->where('key', 'currencies')->first()->getFormattedValue();
                    $default = $groupedSettings['currency']->where('key', 'app_currency')->first()->getFormattedValue();
                @endphp
                @foreach($currencies as $code => $currency)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                    <td class="px-4 py-3 text-center">
                        <form action="{{ route('admin.settings.set-currency') }}" method="POST" class="inline">
                            @csrf
                            <input type="radio" name="default_currency" value="{{ $code }}" 
                                onchange="this.form.submit()" 
                                {{ $default == $code ? 'checked' : '' }}
                                class="text-indigo-600 focus:ring-indigo-500">
                        </form>
                    </td>
                    <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">
                        {{ strtoupper($code) }}
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                        {{ $currency['name'] }}
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                        {{ $currency['symbol'] }}
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                        {{ $currency['rate'] ?? '1.00' }}
                    </td>
                    <td class="px-4 py-3 text-sm">
                        @if($code !== 'usd')
                        <form action="{{ route('admin.settings.delete-currency') }}" method="POST" class="inline" 
                            onsubmit="return confirm('Are you sure you want to delete {{ $currency['name'] }}?')">
                            @csrf
                            <input type="hidden" name="code" value="{{ $code }}">
                            <button type="submit" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                                Delete
                            </button>
                        </form>
                        @else
                        <span class="text-gray-400 text-xs">Base Currency</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div> 