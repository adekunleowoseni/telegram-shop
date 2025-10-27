@if(session('success'))
    <div class="mb-4 text-green-600">
        {{ session('success') }}
    </div>
@endif
@if($errors->any())
    <div class="mb-4 text-red-600">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<form method="POST" action="{{ $action }}">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Name</label>
        <input type="text" name="name" value="{{ old('name', $package->name ?? '') }}" class="w-full border rounded px-3 py-2" required>
    </div>
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Price ({{ $currencyCode }})</label>
        <input type="number" step="0.01" name="price" value="{{ old('price', $package->price ?? '') }}" class="w-full border rounded px-3 py-2" required>
    </div>
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Description</label>
        <textarea name="description" class="w-full border rounded px-3 py-2" required>{{ old('description', $package->description ?? '') }}</textarea>
    </div>
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Duration</label>
        <select name="duration" class="w-full border rounded px-3 py-2" required>
            <option value="weekly" {{ old('duration', $package->duration ?? '') == 'weekly' ? 'selected' : '' }}>Weekly</option>
            <option value="monthly" {{ old('duration', $package->duration ?? '') == 'monthly' ? 'selected' : '' }}>Monthly</option>
            <option value="quarterly" {{ old('duration', $package->duration ?? '') == 'quarterly' ? 'selected' : '' }}>Quarterly</option>
            <option value="annual" {{ old('duration', $package->duration ?? '') == 'annual' ? 'selected' : '' }}>Annual</option>
        </select>
    </div>
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Max Products</label>
        <input type="number" name="max_products" value="{{ old('max_products', $package->max_products ?? 0) }}" class="w-full border rounded px-3 py-2" required>
    </div>
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Max Orders</label>
        <input type="number" name="max_orders" value="{{ old('max_orders', $package->max_orders ?? 0) }}" class="w-full border rounded px-3 py-2" required>
    </div>
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Max Staff</label>
        <input type="number" name="max_staff" value="{{ old('max_staff', $package->max_staff ?? 0) }}" class="w-full border rounded px-3 py-2" required>
    </div>
    <div class="mb-4 flex items-center gap-4">
        <div>
            <input type="hidden" name="telegram_bot" value="0">
            <input type="checkbox" name="telegram_bot" id="telegram_bot" value="1" {{ old('telegram_bot', $package->telegram_bot ?? false) ? 'checked' : '' }}>
            <label for="telegram_bot" class="ml-2 text-sm">Telegram Bot</label>
        </div>
        <div>
            <input type="hidden" name="digital_products" value="0">
            <input type="checkbox" name="digital_products" id="digital_products" value="1" {{ old('digital_products', $package->digital_products ?? false) ? 'checked' : '' }}>
            <label for="digital_products" class="ml-2 text-sm">Digital Products</label>
        </div>
        <div>
            <input type="hidden" name="analytics" value="0">
            <input type="checkbox" name="analytics" id="analytics" value="1" {{ old('analytics', $package->analytics ?? false) ? 'checked' : '' }}>
            <label for="analytics" class="ml-2 text-sm">Analytics</label>
        </div>
        <div>
            <input type="hidden" name="custom_payment_gateway" value="0">
            <input type="checkbox" name="custom_payment_gateway" id="custom_payment_gateway" value="1" {{ old('custom_payment_gateway', $package->custom_payment_gateway ?? false) ? 'checked' : '' }}>
            <label for="custom_payment_gateway" class="ml-2 text-sm">Custom Payment Gateway</label>
        </div>
    </div>
    <div class="flex justify-end gap-2">
        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">Save</button>
    </div>
</form> 