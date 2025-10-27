@extends('layouts.admin')

@section('content')
    <div class="max-w-5xl mx-auto py-8">
        <h1 class="text-2xl font-bold mb-8 text-gray-900 dark:text-gray-100">Vendor Details</h1>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Account Details -->
            <div class="bg-white rounded-xl shadow-sm border p-6 flex flex-col gap-4">
                <h2 class="text-lg font-semibold mb-2">Account Details</h2>
                <dl class="divide-y divide-gray-100">
                    <div class="py-2 flex justify-between">
                        <dt class="text-gray-500">Name</dt>
                        <dd class="font-medium text-gray-900">{{ $vendor->name }}</dd>
                    </div>
                    <div class="py-2 flex justify-between">
                        <dt class="text-gray-500">Email</dt>
                        <dd class="font-medium text-gray-900">{{ $vendor->email }}</dd>
                    </div>
                    <div class="py-2 flex justify-between">
                        <dt class="text-gray-500">Status</dt>
                        <dd>
                        <span class="inline-block px-2 py-1 rounded text-xs font-semibold {{ $vendor->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
    {{ $vendor->is_active ? 'Active' : 'Suspended' }}
</span>
                        </dd>
                    </div>
                    <div class="py-2 flex justify-between">
                        <dt class="text-gray-500">Created At</dt>
                        <dd class="font-medium text-gray-900">{{ $vendor->created_at->format('Y-m-d') }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Business Details -->
            <div class="bg-white rounded-xl shadow-sm border p-6 flex flex-col gap-4">
                <h2 class="text-lg font-semibold mb-2">Business Details</h2>
                <dl class="divide-y divide-gray-100">
                    <div class="py-2 flex justify-between">
                        <dt class="text-gray-500">Business Name</dt>
                        <dd class="font-medium text-gray-900">{{ $vendor->business->name ?? 'N/A' }}</dd>
                    </div>
                    <div class="py-2 flex justify-between">
                        <dt class="text-gray-500">Business Email</dt>
                        <dd class="font-medium text-gray-900">{{ $vendor->business->email ?? 'N/A' }}</dd>
                    </div>
                    <div class="py-2 flex justify-between">
                        <dt class="text-gray-500">Business Phone</dt>
                        <dd class="font-medium text-gray-900">{{ $vendor->business->phone ?? 'N/A' }}</dd>
                    </div>
                    <div class="py-2 flex justify-between">
                        <dt class="text-gray-500">Business Address</dt>
                        <dd class="font-medium text-gray-900">{{ $vendor->business->address ?? 'N/A' }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Subscription Details -->
            <div class="bg-white rounded-xl shadow-sm border p-6 flex flex-col gap-4">
                <h2 class="text-lg font-semibold mb-2">Subscription Details</h2>
                @if($vendor->activeSubscription && $vendor->activeSubscription->subscriptionPackage)
                    <dl class="divide-y divide-gray-100">
                        <div class="py-2 flex justify-between">
                            <dt class="text-gray-500">Package</dt>
                            <dd class="font-medium text-gray-900">{{ $vendor->activeSubscription->subscriptionPackage->name ?? 'N/A' }}</dd>
                        </div>
                        <div class="py-2 flex justify-between">
                            <dt class="text-gray-500">Status</dt>
                            <dd>
                                <span class="inline-block px-2 py-1 rounded text-xs font-semibold {{ $vendor->activeSubscription->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ ucfirst($vendor->activeSubscription->status) }}
                                </span>
                            </dd>
                        </div>
                        <div class="py-2 flex justify-between">
                            <dt class="text-gray-500">Started At</dt>
                            <dd class="font-medium text-gray-900">{{ $vendor->activeSubscription->started_at ? $vendor->activeSubscription->started_at->format('Y-m-d') : 'N/A' }}</dd>
                        </div>
                        <div class="py-2 flex justify-between">
                            <dt class="text-gray-500">Ends At</dt>
                            <dd class="font-medium text-gray-900">{{ $vendor->activeSubscription->ends_at ? $vendor->activeSubscription->ends_at->format('Y-m-d') : 'N/A' }}</dd>
                        </div>
                    </dl>
                    @php $features = $vendor->activeSubscription->subscriptionPackage->features ?? []; @endphp
                    @if(!empty($features))
                        <div class="mt-4">
                            <h3 class="text-base font-semibold mb-2 text-gray-700 dark:text-gray-200">Features</h3>
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach($features as $feature)
                                    <li class="text-gray-800 dark:text-gray-100">{{ $feature }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @else
                    <p class="text-gray-500">No active subscription.</p>
                @endif
            </div>
        </div>

        <!-- Login History -->
        <div class="max-w-5xl mx-auto mt-8">
            <div class="bg-white rounded-xl shadow-sm border p-6">
                <h2 class="text-lg font-semibold mb-4">Login History</h2>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">IP Address</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Device</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Last Activity</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sessions as $session)
                            <tr>
                                <td class="px-4 py-2">{{ $session->ip_address ?? 'N/A' }}</td>
                                <td class="px-4 py-2 text-xs text-gray-500 truncate max-w-xs">{{ $session->user_agent ?? 'N/A' }}</td>
                                <td class="px-4 py-2">{{ $session->last_activity ? \Carbon\Carbon::createFromTimestamp($session->last_activity)->diffForHumans() : 'N/A' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-2 text-center text-gray-400">No login history found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection 