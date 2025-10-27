@extends('layouts.admin')
@section('content')
<div class="max-w-7xl mx-auto py-12">
    <div class="flex justify-between items-center mb-8">
        <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Application Settings</h1>
            <p class="text-gray-500">Manage all application settings and configurations</p>
        </div>
        <form action="{{ route('admin.settings.seed') }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                Seed Defaults
            </button>
        </form>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 rounded-lg bg-green-100 text-green-800 border border-green-200">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 p-4 rounded-lg bg-red-100 text-red-800 border border-red-200">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Settings Tabs -->
    <div x-data="{ activeTab: '{{ $groups->first() }}' }" class="bg-white dark:bg-gray-800 rounded-lg shadow">
        <!-- Tab Navigation -->
        <div class="border-b border-gray-200 dark:border-gray-700">
            <nav class="flex space-x-8 px-6" aria-label="Tabs">
                @foreach($groups as $group)
                <button @click="activeTab = '{{ $group }}'" 
                        :class="activeTab === '{{ $group }}' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm capitalize">
                    {{ ucfirst($group) }}
                </button>
                @endforeach
            </nav>
        </div>

        <!-- Tab Content -->
        @foreach($groups as $group)
        <div x-show="activeTab === '{{ $group }}'" class="p-6">
            @if($group === 'bot')
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-2 mt-4">Bot Setup</h2>
                <hr class="mb-4 border-gray-300 dark:border-gray-700">
            @endif
            @if($group === 'currency')
                @include('admin.settings.partials.currencies')
            @elseif($group === 'localization')
                <form action="{{ route('admin.settings.timezone') }}" method="POST" class="mb-6">
                    @csrf
                    <div class="mb-4">
                        <label for="app_timezone" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Time Zone</label>
                        <select name="app_timezone" id="app_timezone" class="block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100 focus:ring-indigo-500 focus:border-indigo-500">
                            @foreach($timezones as $tz)
                                <option value="{{ $tz }}" @if($currentTimezone == $tz) selected @endif>{{ $tz }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Save Time Zone</button>
                </form>
                @include('admin.settings.partials.languages')
            @else
                <form action="{{ route('admin.settings.update-group', $group) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PATCH')
                    @foreach($groupedSettings[$group] as $setting)
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">
                                    {{ $setting->label ?? ucfirst(str_replace('_', ' ', $setting->key)) }}
                                </label>
                                @if($setting->description)
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">{{ $setting->description }}</p>
                                @endif
                                
                                <!-- Input Fields based on type -->
                                @switch($setting->type)
                                    @case('textarea')
                                        <textarea name="{{ $setting->key }}" rows="3" 
                                            class="block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100 focus:ring-indigo-500 focus:border-indigo-500"
                                            placeholder="Enter {{ strtolower($setting->label) }}">{{ old($setting->key, $setting->getFormattedValue()) }}</textarea>
                                        @break
                                        
                                    @case('select')
                                        <select name="{{ $setting->key }}" 
                                            class="block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100 focus:ring-indigo-500 focus:border-indigo-500">
                                            @foreach($setting->options ?? [] as $value => $label)
                                                <option value="{{ $value }}" @if(old($setting->key, $setting->getFormattedValue()) == $value) selected @endif>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @break
                                        
                                    @case('boolean')
                                        <div class="flex items-center">
                                            <input type="hidden" name="{{ $setting->key }}" value="0">
                                            <input type="checkbox" name="{{ $setting->key }}" value="1" 
                                                @if(old($setting->key, $setting->getFormattedValue())) checked @endif
                                                class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                            <label class="ml-2 text-sm text-gray-700 dark:text-gray-200">
                                                Enable {{ strtolower($setting->label) }}
                                            </label>
                                        </div>
                                        @break
                                        
                                    @case('file')
                                        <div class="flex items-center space-x-4">
                                            <input type="file" name="{{ $setting->key }}" 
                                                class="block w-full text-sm text-gray-700 dark:text-gray-200 border border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                            @if($setting->getFormattedValue())
                                                <img src="{{ asset($setting->getFormattedValue()) }}" alt="Current {{ $setting->label }}" class="h-12 w-12 rounded object-cover bg-gray-100 dark:bg-gray-700">
                                            @endif
                                        </div>
                                        @break
                                        
                                    @case('email')
                                        <input type="email" name="{{ $setting->key }}" 
                                            value="{{ old($setting->key, $setting->getFormattedValue()) }}"
                                            class="block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100 focus:ring-indigo-500 focus:border-indigo-500"
                                            placeholder="Enter email address">
                                        @break
                                        
                                    @case('url')
                                        <input type="url" name="{{ $setting->key }}" 
                                            value="{{ old($setting->key, $setting->getFormattedValue()) }}"
                                            class="block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100 focus:ring-indigo-500 focus:border-indigo-500"
                                            placeholder="Enter URL">
                                        @break
                                        
                                    @case('json')
                                        @if($setting->key === 'currencies')
                                            <!-- Special handling for currencies -->
                                            <div class="space-y-4">
                                                <div class="overflow-x-auto">
                                                    <table class="min-w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg">
                                                        <thead class="bg-gray-50 dark:bg-gray-700">
                                                            <tr>
                                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Code</th>
                                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Name</th>
                                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Symbol</th>
                                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Rate</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                                            @foreach($setting->getFormattedValue() as $code => $currency)
                                                            <tr>
                                                                <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ strtoupper($code) }}</td>
                                                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ $currency['name'] }}</td>
                                                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ $currency['symbol'] }}</td>
                                                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ $currency['rate'] ?? '1.00' }}</td>
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="text-sm text-gray-500">Currency management is handled separately in the Currency tab.</div>
                                            </div>
                                        @elseif($setting->key === 'languages')
                                            <!-- Special handling for languages -->
                                            <div class="space-y-4">
                                                <div class="flex flex-wrap gap-2">
                                                    @foreach($setting->getFormattedValue() as $code => $lang)
                                                        <span class="inline-flex items-center px-3 py-1 rounded bg-indigo-100 text-indigo-700 dark:bg-indigo-900 dark:text-indigo-200 text-xs font-semibold">
                                                            {{ $lang }} ({{ strtoupper($code) }})
                                                        </span>
                                                    @endforeach
                                                </div>
                                                <div class="text-sm text-gray-500">Language management is handled separately in the Localization tab.</div>
                                            </div>
                                        @else
                                            <textarea name="{{ $setting->key }}" rows="4" 
                                                class="block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100 focus:ring-indigo-500 focus:border-indigo-500"
                                                placeholder="Enter JSON data">{{ old($setting->key, $setting->value) }}</textarea>
                                        @endif
                                        @break
                                        
                                    @default
                                        <input type="text" name="{{ $setting->key }}" 
                                            value="{{ old($setting->key, $setting->getFormattedValue()) }}"
                                            class="block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100 focus:ring-indigo-500 focus:border-indigo-500"
                                            placeholder="Enter {{ strtolower($setting->label) }}">
                                @endswitch
                            </div>
                            
                            <div class="ml-4 flex-shrink-0">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200">
                                    {{ ucfirst($setting->type) }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    <div class="flex justify-end">
                        <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium">
                            Save {{ ucfirst($group) }} Settings
                        </button>
                    </div>
                </form>
            @endif
        </div>
        @endforeach
    </div>
</div>

<script>
function seedDefaults() {
    if (confirm('This will reset all settings to their default values. Are you sure?')) {
        window.location.href = '{{ route("admin.settings.seed") }}';
    }
}
</script>
@endsection 