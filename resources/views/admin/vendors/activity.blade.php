@extends('layouts.admin')
@section('content')
<div class="max-w-6xl mx-auto py-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Vendor Activity Log</h1>
        <form method="GET" action="" class="w-full sm:w-auto">
            <div class="relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search vendors..." class="w-full sm:w-64 pl-10 pr-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500 focus:outline-none transition" />
                <span class="absolute left-3 top-2.5 text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z" /></svg>
                </span>
            </div>
        </form>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-4 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead>
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Vendor</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Email</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Joined</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Last Login</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($vendors as $vendor)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    <td class="px-4 py-3 flex items-center gap-3">
                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-indigo-100 dark:bg-indigo-700 text-indigo-700 dark:text-indigo-100 font-bold text-lg">
                            @php $initials = collect(explode(' ', $vendor->name))->map(fn($w) => strtoupper($w[0]))->join(''); @endphp
                            {{ $initials }}
                        </span>
                        <span class="font-medium text-gray-900 dark:text-gray-100">{{ $vendor->name }}</span>
                    </td>
                    <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ $vendor->email }}</td>
                    <td class="px-4 py-3">
                        @php $isActive = $vendor->is_active ?? ($vendor->status === 'active'); @endphp
                        <span class="inline-block px-2 py-1 rounded text-xs font-semibold {{ $isActive ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $isActive ? 'Active' : 'Suspended' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ $vendor->created_at->diffForHumans() }}</td>
                    <td class="px-4 py-3 text-gray-500">
                        @php
                            $lastActivity = $vendor->lastActivity();
                        @endphp
                        @if($lastActivity)
                            {{ \Carbon\Carbon::createFromTimestamp($lastActivity)->diffForHumans() }}
                        @else
                            <span class="text-gray-400">Never</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <a href="{{ route('admin.vendors.show', $vendor->id) }}" class="inline-flex items-center px-3 py-1.5 rounded bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700 transition">View</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">No vendor activity found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-6">{{ $vendors->links() }}</div>
    </div>
</div>
@endsection 