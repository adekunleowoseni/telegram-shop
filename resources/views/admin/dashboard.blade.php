@extends('layouts.admin')

@section('content')
    <div class="space-y-4 sm:space-y-6">
        <!-- Page Header -->
        <div class="sm:flex sm:items-center sm:justify-between px-2 sm:px-0">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-gray-100">Dashboard</h1>
                <p class="mt-1 text-xs sm:text-sm text-gray-700 dark:text-gray-300">Welcome back! Here's what's happening with your business today.</p>
            </div>
            <div class="mt-2 sm:mt-0">
                <div class="flex items-center space-x-2 sm:space-x-3">
                    <span class="text-xs text-gray-500">Last updated:</span>
                    <span class="text-xs font-medium text-gray-900 dark:text-gray-200">{{ now()->format('M d, Y g:i A') }}</span>
                </div>
            </div>
        </div>

        <!-- Analytics Cards -->
        <div class="grid grid-cols-1 xs:grid-cols-2 md:grid-cols-4 gap-2 sm:gap-4">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-3 sm:p-5 flex items-center">
                <div class="flex-shrink-0 w-8 h-8 rounded-md bg-green-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-xs sm:text-sm font-medium text-gray-600 dark:text-gray-300">Total Revenue</p>
                    <p class="text-base sm:text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $currencySymbol }}{{ number_format($totalRevenue, 2) }}</p>
                </div>
            </div>
            <a href="{{ route('admin.vendors.index') }}" class="block">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-3 sm:p-5 flex items-center">
                    <div class="flex-shrink-0 w-8 h-8 rounded-md bg-blue-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-xs sm:text-sm font-medium text-gray-600 dark:text-gray-300">Active Vendors</p>
                        <p class="text-base sm:text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $activeVendors }}</p>
                    </div>
                </div>
            </a>
            <a href="{{ route('admin.vendors.index', ['trial' => 1]) }}" class="block">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-3 sm:p-5 flex items-center">
                    <div class="flex-shrink-0 w-8 h-8 rounded-md bg-yellow-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-xs sm:text-sm font-medium text-gray-600 dark:text-gray-300">Trial Users</p>
                        <p class="text-base sm:text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $trialUsers }}</p>
                    </div>
                </div>
            </a>
            <a href="{{ route('admin.subscription-packages.index') }}" class="block">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-3 sm:p-5 flex items-center">
                    <div class="flex-shrink-0 w-8 h-8 rounded-md bg-purple-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-xs sm:text-sm font-medium text-gray-600 dark:text-gray-300">Active Subscribers</p>
                        <p class="text-base sm:text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $activeSubscribers }}</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg px-2 py-4 sm:p-6 overflow-x-auto">
                <h3 class="text-base sm:text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 mb-2 sm:mb-4">Monthly Revenue</h3>
                <div class="h-56 min-w-[320px] sm:h-64">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg px-2 py-4 sm:p-6 overflow-x-auto">
                <h3 class="text-base sm:text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 mb-2 sm:mb-4">Vendor Growth</h3>
                <div class="h-56 min-w-[320px] sm:h-64">
                    <canvas id="vendorGrowthChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Package Distribution Chart -->
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg px-2 py-4 sm:p-6 overflow-x-auto">
            <h3 class="text-base sm:text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 mb-2 sm:mb-4">Subscription Package Distribution</h3>
            <div class="h-56 min-w-[320px] sm:h-64">
                <canvas id="packageDistributionChart"></canvas>
            </div>
        </div>

        <!-- Recent Activity & Top Performers -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg px-2 py-4 sm:p-6">
                <h3 class="text-base sm:text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 mb-2 sm:mb-4 flex items-center justify-between">
                    Recent Activity
                    <a href="{{ route('admin.vendors.activity') }}" class="text-xs text-indigo-600 hover:underline ml-2">View all</a>
                </h3>
                <div class="flow-root">
                    <ul class="-mb-8">
                        @forelse($recentVendors->take(3) as $vendor)
                            <li>
                                <div class="relative pb-8">
                                    @if(!$loop->last)
                                        <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                    @endif
                                    <div class="relative flex space-x-3">
                                        <div>
                                            <span class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center ring-8 ring-white">
                                                <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                </svg>
                                            </span>
                                        </div>
                                        <div class="min-w-0 flex-1 pt-1.5 flex justify-between space-x-4">
                                            <div>
                                                <p class="text-xs sm:text-sm text-gray-500">New vendor <span class="font-medium text-gray-900 dark:text-gray-100">{{ $vendor->name }}</span> joined</p>
                                            </div>
                                            <div class="text-right text-xs sm:text-sm whitespace-nowrap text-gray-500">
                                                <time datetime="{{ $vendor->created_at->format('Y-m-d') }}">{{ $vendor->created_at->diffForHumans() }}</time>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @empty
                            <li class="text-gray-500 text-xs sm:text-sm">No recent activity</li>
                        @endforelse
                    </ul>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg px-2 py-4 sm:p-6">
                <h3 class="text-base sm:text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 mb-2 sm:mb-4">Top Performing Vendors</h3>
                <div class="flow-root">
                    <ul class="-my-5 divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($topVendors as $vendor)
                            <li class="py-3 sm:py-4">
                                <div class="flex items-center space-x-4">
                                    <div class="flex-shrink-0">
                                        <div class="h-8 w-8 sm:h-10 sm:w-10 rounded-full bg-gray-300 flex items-center justify-center">
                                            <span class="text-xs sm:text-sm font-medium text-gray-700">{{ substr($vendor->name, 0, 2) }}</span>
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-xs sm:text-sm font-medium text-gray-900 dark:text-gray-100 truncate">{{ $vendor->name }}</p>
                                        <p class="text-xs sm:text-sm text-gray-500">{{ $vendor->email }}</p>
                                    </div>
                                    <div class="flex-shrink-0 text-xs sm:text-sm text-gray-500">
                                        {{ $vendor->orders_count }} orders
                                    </div>
                                </div>
                            </li>
                        @empty
                            <li class="text-gray-500 text-xs sm:text-sm">No vendors found</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        
    <script>
        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: @json($monthlyRevenue->pluck('month')),
                datasets: [{
                    label: 'Revenue ($)',
                    data: @json($monthlyRevenue->pluck('revenue')),
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '$' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });

        // Vendor Growth Chart
        const vendorCtx = document.getElementById('vendorGrowthChart').getContext('2d');
        new Chart(vendorCtx, {
            type: 'bar',
            data: {
                labels: @json($vendorGrowth->pluck('month')),
                datasets: [{
                    label: 'New Vendors',
                    data: @json($vendorGrowth->pluck('vendors')),
                    backgroundColor: 'rgba(34, 197, 94, 0.8)',
                    borderColor: 'rgb(34, 197, 94)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Package Distribution Chart
        const packageCtx = document.getElementById('packageDistributionChart').getContext('2d');
        new Chart(packageCtx, {
            type: 'doughnut',
            data: {
                labels: @json($packageDistribution->pluck('name')),
                datasets: [{
                    data: @json($packageDistribution->pluck('count')),
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(34, 197, 94, 0.8)',
                        'rgba(168, 85, 247, 0.8)',
                        'rgba(251, 191, 36, 0.8)',
                        'rgba(239, 68, 68, 0.8)'
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>
@endsection 