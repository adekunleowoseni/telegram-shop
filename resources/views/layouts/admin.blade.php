<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Admin</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Alpine.js for dropdowns and dark mode -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Flowbite -->
    <link rel="stylesheet" href="https://unpkg.com/flowbite@2.3.0/dist/flowbite.min.css" />
    <script src="https://unpkg.com/flowbite@2.3.0/dist/flowbite.min.js"></script>
    <!-- Persist dark mode across pages -->
    <script>
        if (localStorage.getItem('darkMode') === 'true') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body
    class="font-sans antialiased bg-gray-50 dark:bg-gray-900"
    x-data="{
        sidebarOpen: window.matchMedia('(min-width: 1024px)').matches,
        handleResize() {
            this.sidebarOpen = window.matchMedia('(min-width: 1024px)').matches;
        }
    }"
    x-init="window.addEventListener('resize', () => handleResize()); handleResize();"
>
    <!-- Top Navbar -->
    <nav class="fixed top-0 left-0 right-0 z-30 bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700 h-16 flex items-center px-2 sm:px-4 lg:px-6">
        <div class="flex items-center justify-between w-full">
            <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                <!-- Hamburger for mobile -->
                <button @click="if(!window.matchMedia('(min-width: 1024px)').matches) sidebarOpen = true" class="inline-flex items-center p-2 text-sm text-gray-500 rounded-lg lg:hidden hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-700">
                    <svg class="w-6 h-6" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <!-- Logo -->
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                    <span class="bg-indigo-100 p-2 rounded-full"><svg class="w-7 h-7 text-indigo-600" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" /><path d="M8 12l2 2 4-4" stroke="#6366f1" stroke-width="2" fill="none"/></svg></span>
                    <span class="self-center text-2xl font-bold whitespace-nowrap text-indigo-700 dark:text-indigo-300">Admin Panel</span>
                </a>
            </div>
            <div class="flex items-center gap-2 sm:gap-4 flex-nowrap overflow-x-auto max-w-full">
                <!-- New Package Button -->
                <a href="{{ route('admin.subscription-packages.index') }}" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-indigo-100 hover:bg-indigo-200 text-indigo-700 dark:bg-indigo-800 dark:text-indigo-200 dark:hover:bg-indigo-700 transition" title="New Package">
                    <!-- Gift/Box Icon -->
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="7" width="18" height="13" rx="2" stroke-width="2"/><path d="M16 3v4M8 3v4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <!-- Add Vendor Button -->
                <a href="{{ route('admin.vendors.index') }}" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-green-100 hover:bg-green-200 text-green-700 dark:bg-green-800 dark:text-green-200 dark:hover:bg-green-700 transition" title="Add Vendor">
                    <!-- User Plus Icon -->
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 10-8 0v4M12 17v.01M6 21h12a2 2 0 002-2v-5a2 2 0 00-2-2H6a2 2 0 00-2 2v5a2 2 0 002 2z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 8v6m3-3h-6" /></svg>
                </a>
                <!-- Upload Module Button -->
                <a href="{{ route('admin.modules.index') }}" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-yellow-100 hover:bg-yellow-200 text-yellow-700 dark:bg-yellow-800 dark:text-yellow-200 dark:hover:bg-yellow-700 transition" title="Upload Module">
                    <!-- Upload/Cloud Icon -->
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5-5m0 0l5 5m-5-5v12" /></svg>
                </a>
                <!-- Homepage Button -->
                <a href="{{ route('home') }}" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-blue-100 hover:bg-blue-200 text-blue-700 dark:bg-blue-800 dark:text-blue-200 dark:hover:bg-blue-700 transition" title="Go to Homepage">
                    <!-- Home Icon -->
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l9-9 9 9M4 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10" /></svg>
                </a>
                <!-- Dark Mode Toggle -->
                <button @click="document.documentElement.classList.toggle('dark'); localStorage.setItem('darkMode', document.documentElement.classList.contains('dark'))" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600 transition" :aria-pressed="document.documentElement.classList.contains('dark')">
                    <svg x-show="!document.documentElement.classList.contains('dark')" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m8.66-13.66l-.71.71M4.05 19.95l-.71.71M21 12h-1M4 12H3m16.66 6.66l-.71-.71M4.05 4.05l-.71-.71M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    <svg x-show="document.documentElement.classList.contains('dark')" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12.79A9 9 0 1111.21 3a7 7 0 109.79 9.79z" /></svg>
                </button>
                <!-- Currency Switcher -->
                <div class="relative">
                <form action="{{ route('currency.switch') }}" method="POST" class="ml-4">
    @csrf
    <select name="currency" onchange="this.form.submit()" class="rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
        @foreach($currencies as $code => $currency)
            <option value="{{ $code }}" @if($currencyCode == $code) selected @endif>
                {{ $currency['symbol'] }} ({{ $code }})
            </option>
        @endforeach
    </select>
</form>
                </div>
                <!-- Profile Dropdown -->
                @auth
                <button id="user-menu-button" data-dropdown-toggle="user-dropdown" data-dropdown-placement="bottom-end" class="flex text-sm bg-gray-200 rounded-full focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700" type="button">
                    <span class="sr-only">Open user menu</span>
                    <img class="w-8 h-8 rounded-full object-cover" src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'User') }}&background=6366f1&color=fff" alt="user photo">
                </button>
                <!-- Dropdown menu -->
                <div id="user-dropdown" class="z-50 hidden my-4 text-base list-none bg-white divide-y divide-gray-100 rounded shadow dark:bg-gray-800 dark:divide-gray-600 min-w-[180px]">
                    <div class="px-4 py-3">
                        <span class="block text-sm font-semibold text-gray-900 dark:text-white">{{ auth()->user()->name ?? 'User' }}</span>
                        <span class="block text-sm text-gray-500 truncate dark:text-gray-400">{{ auth()->user()->email ?? 'user@example.com' }}</span>
                    </div>
                    <ul class="py-1" aria-labelledby="user-menu-button">
                        <li><a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700">Dashboard</a></li>
                        <li><a href="{{ route('admin.settings') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700">Settings</a></li>
                        <li><a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700">Earnings</a></li>
                        <li><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700">Sign out</button></form></li>
                    </ul>
                </div>
                @else
                <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-200 dark:border-gray-600 dark:hover:bg-gray-700">
                    Login
                </a>
                @endauth
            </div>
        </div>
    </nav>
    <!-- Overlay for mobile -->
    <div
        x-show="sidebarOpen && !window.matchMedia('(min-width: 1024px)').matches"
        class="fixed inset-0 z-30 bg-black bg-opacity-40 transition-opacity lg:hidden"
        @click="sidebarOpen = false"
        x-cloak
    ></div>
    <div class="flex">
        <!-- Sidebar -->
        <aside
            @click.away="if(!window.matchMedia('(min-width: 1024px)').matches) sidebarOpen = false"
            :class="[
                'fixed top-0 left-0 z-40 w-64 h-screen pt-16 transition-transform bg-white border-r border-gray-200 dark:bg-gray-800 dark:border-gray-700',
                sidebarOpen ? 'translate-x-0' : '-translate-x-full',
                'lg:translate-x-0 lg:static lg:inset-0'
            ]"
            x-cloak
        >
            <!-- App Logo at top -->
            <div class="flex items-start gap-2 px-4 h-16 border-b border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800">
                @php
                    $appLogo = \App\Models\Setting::getValue('app_logo');
                @endphp
                @if(!empty($appLogo))
                    <img src="{{ $appLogo }}" alt="App Logo" class="h-10 w-10 object-contain rounded-full bg-white shadow" />
                @else
                    <span class="bg-indigo-100 p-2 rounded-full"><svg class="w-7 h-7 text-indigo-600" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" /><path d="M8 12l2 2 4-4" stroke="#6366f1" stroke-width="2" fill="none"/></svg></span>
                @endif
                <span class="self-start mt-1 text-2xl font-bold whitespace-nowrap text-indigo-700 dark:text-indigo-300">Admin Panel</span>
            </div>
            <div class="h-full px-4 pb-4 overflow-y-auto bg-white dark:bg-gray-800 flex flex-col justify-between">
                <ul class="space-y-2 font-medium mt-2">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
                            <svg class="w-6 h-6 text-gray-500 transition group-hover:text-indigo-600 dark:group-hover:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="6" width="18" height="13" rx="2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M16 3v4M8 3v4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <span class="ml-3">Dashboard</span>
                        </a>
                    </li>
                    
                    <!-- System Management Dropdown -->
                    <li x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center w-full p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
                            <svg class="w-6 h-6 text-gray-500 transition group-hover:text-indigo-600 dark:group-hover:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            <span class="ml-3 flex-1 text-left">System Management</span>
                            <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <ul x-show="open" x-transition class="ml-6 space-y-1 mt-1">
                            <li>
                                <a href="{{ route('admin.subscription-packages.index') }}" class="flex items-center p-2 text-gray-600 rounded-lg dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 group">
                                    <svg class="w-4 h-4 text-gray-500 transition group-hover:text-indigo-600 dark:group-hover:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke-width="2" /><path d="M8 12l2 2 4-4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    <span class="ml-3">Subscription Packages</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.payment-gateways.index') }}" class="flex items-center p-2 text-gray-600 rounded-lg dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 group">
                                    <svg class="w-4 h-4 text-gray-500 transition group-hover:text-indigo-600 dark:group-hover:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="7" width="18" height="13" rx="2" stroke-width="2" /><path d="M16 3v4M8 3v4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    <span class="ml-3">Payment Gateways</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.modules.index') }}" class="flex items-center p-2 text-gray-600 rounded-lg dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 group">
                                    <svg class="w-4 h-4 text-gray-500 transition group-hover:text-indigo-600 dark:group-hover:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="16" rx="2" stroke-width="2" /><path d="M8 12h8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    <span class="ml-3">Modules</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.settings') }}" class="flex items-center p-2 text-gray-600 rounded-lg dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 group">
                                    <svg class="w-4 h-4 text-gray-500 transition group-hover:text-indigo-600 dark:group-hover:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4zm0 0V4m0 16v-4m8-4h-4m-8 0H4" /></svg>
                                    <span class="ml-3">App Settings</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.frontend.index') }}" class="flex items-center p-2 text-gray-600 rounded-lg dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 group">
                                    <svg class="w-4 h-4 text-gray-500 transition group-hover:text-indigo-600 dark:group-hover:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="14" rx="2" stroke-width="2" /><path d="M8 20h8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    <span class="ml-3">Frontend Setup</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- User Management Dropdown -->
                    <li x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center w-full p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
                            <svg class="w-6 h-6 text-gray-500 transition group-hover:text-indigo-600 dark:group-hover:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <span class="ml-3 flex-1 text-left">User Management</span>
                            <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <ul x-show="open" x-transition class="ml-6 space-y-1 mt-1">
                            <li>
                                <a href="{{ route('admin.vendors.index') }}" class="flex items-center p-2 text-gray-600 rounded-lg dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 group">
                                    <svg class="w-4 h-4 text-gray-500 transition group-hover:text-indigo-600 dark:group-hover:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    <span class="ml-3">Vendors</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.customers.index') }}" class="flex items-center p-2 text-gray-600 rounded-lg dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 group">
                                    <svg class="w-4 h-4 text-gray-500 transition group-hover:text-indigo-600 dark:group-hover:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" /></svg>
                                    <span class="ml-3">Customers</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.vendors.activity') }}" class="flex items-center p-2 text-gray-600 rounded-lg dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 group">
                                    <svg class="w-4 h-4 text-gray-500 transition group-hover:text-indigo-600 dark:group-hover:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="14" rx="2" stroke-width="2" /><path d="M8 20h8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    <span class="ml-3">User Activity Log</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Business Operations Dropdown -->
                    <li x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center w-full p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group">
                            <svg class="w-6 h-6 text-gray-500 transition group-hover:text-indigo-600 dark:group-hover:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                            <span class="ml-3 flex-1 text-left">Business Operations</span>
                            <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <ul x-show="open" x-transition class="ml-6 space-y-1 mt-1">
                            <li>
                                <a href="{{ route('admin.products.index') }}" class="flex items-center p-2 text-gray-600 rounded-lg dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 group">
                                    <svg class="w-4 h-4 text-gray-500 transition group-hover:text-indigo-600 dark:group-hover:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                                    <span class="ml-3">Products</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.orders.index') }}" class="flex items-center p-2 text-gray-600 rounded-lg dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 group">
                                    <svg class="w-4 h-4 text-gray-500 transition group-hover:text-indigo-600 dark:group-hover:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                    <span class="ml-3">Orders</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.delivery-zones.index') }}" class="flex items-center p-2 text-gray-600 rounded-lg dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 group">
                                    <svg class="w-4 h-4 text-gray-500 transition group-hover:text-indigo-600 dark:group-hover:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                    <span class="ml-3">Delivery Zones</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
                <!-- Admin Info at bottom -->
                @auth
                <div class="mt-auto pt-6">
                    <div class="flex items-center space-x-3 px-4 pb-4">
                        <div class="w-10 h-10 rounded-full bg-indigo-200 flex items-center justify-center text-lg font-bold text-indigo-700">
                            @php $initials = collect(explode(' ', auth()->user()->name ?? 'User'))->map(fn($w) => strtoupper($w[0]))->join(''); @endphp
                            {{ $initials }}
                        </div>
                        <div>
                            <div class="text-base font-semibold text-gray-900 dark:text-gray-100">{{ auth()->user()->name ?? 'User' }}</div>
                            <div class="text-xs text-gray-500">Administrator</div>
                        </div>
                    </div>
                </div>
                @endauth
            </div>
            <!-- Mobile close button -->
            <button @click="sidebarOpen = false" class="absolute top-4 right-4 z-50 p-2 rounded-full text-gray-500 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600 lg:hidden">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </aside>
        <!-- Main Content -->
        <main class="flex-1 w-full pt-16 px-2 sm:px-4 md:px-6 lg:px-8 min-h-screen lg:pl-64 transition-all duration-300">
            @yield('content')
        </main>
    </div>
</body>
</html> 