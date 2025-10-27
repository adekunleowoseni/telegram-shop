<div class="mb-8">
    <h2 class="text-xl font-bold mb-4">Language Management</h2>
    
    <!-- Add/Edit Language Form -->
    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 mb-6">
        <h3 class="text-lg font-medium mb-3">Add New Language</h3>
        <form action="{{ route('admin.settings.languages') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
            @csrf
            <input type="text" name="code" placeholder="Code (e.g. en)" 
                class="rounded border-gray-300 dark:bg-gray-600 dark:border-gray-500 dark:text-gray-100 focus:ring-indigo-500 focus:border-indigo-500" 
                value="{{ old('code') }}" required>
            <input type="text" name="name" placeholder="Name (e.g. English)" 
                class="rounded border-gray-300 dark:bg-gray-600 dark:border-gray-500 dark:text-gray-100 focus:ring-indigo-500 focus:border-indigo-500" 
                value="{{ old('name') }}" required>
            <button type="submit" class="px-4 py-2 rounded bg-indigo-600 text-white hover:bg-indigo-700 font-semibold">
                Add Language
            </button>
        </form>
    </div>

    <!-- Languages Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Default</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Code</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Name</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @php 
                    $languages = $groupedSettings['localization']->where('key', 'languages')->first()->getFormattedValue();
                    $default = $groupedSettings['localization']->where('key', 'default_language')->first()->getFormattedValue();
                @endphp
                @foreach($languages as $code => $name)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                    <td class="px-4 py-3 text-center">
                        <form action="{{ route('admin.settings.set-language') }}" method="POST" class="inline">
                            @csrf
                            <input type="radio" name="default_language" value="{{ $code }}" 
                                onchange="this.form.submit()" 
                                {{ $default == $code ? 'checked' : '' }}
                                class="text-indigo-600 focus:ring-indigo-500">
                        </form>
                    </td>
                    <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">
                        {{ strtoupper($code) }}
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                        {{ $name }}
                    </td>
                    <td class="px-4 py-3 text-sm">
                        @if($code !== 'en')
                        <form action="{{ route('admin.settings.delete-language') }}" method="POST" class="inline" 
                            onsubmit="return confirm('Are you sure you want to delete {{ $name }}?')">
                            @csrf
                            <input type="hidden" name="code" value="{{ $code }}">
                            <button type="submit" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                                Delete
                            </button>
                        </form>
                        @else
                        <span class="text-gray-400 text-xs">Default Language</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div> 