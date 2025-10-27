<nav x-data="{ open: false }" class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Logo -->
            @php
                $appLogo = \App\Models\Setting::getValue('app_logo');
            @endphp
            <div class="shrink-0 flex items-center">
                <a href="{{ route('dashboard') }}">
                    @if(!empty($appLogo))
                        <img src="{{ $appLogo }}" alt="App Logo" class="block h-9 w-auto object-contain" />
                    @else
                        <span class="text-xl font-bold text-indigo-700 dark:text-indigo-300">{{ config('app.name', 'App') }}</span>
                    @endif
                </a>
            </div>

            <!-- Centered Navigation Links -->
            <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @if(auth()->user()->isVendor())
                        <x-nav-link :href="route('vendor.dashboard')" :active="request()->routeIs('vendor.dashboard')">
                            Dashboard
                        </x-nav-link>
                        
                        <!-- Shop Manager Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" @click.away="open = false" class="inline-flex items-center px-3 py-2 text-sm leading-4 font-medium text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                                <span>Shop Manager</span>
                                <svg class="ml-2 -mr-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            
                            <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="absolute right-0 z-50 mt-2 w-48 origin-top-right rounded-md bg-white dark:bg-gray-800 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="shop-manager-menu">
                                <div class="py-1" role="none">
                                    <a href="{{ route('vendor.products.index') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 {{ request()->routeIs('vendor.products.*') ? 'bg-gray-100 dark:bg-gray-700' : '' }}" role="menuitem">
                                        <div class="flex items-center justify-between">
                                            <span>Products</span>
                                            @if(!auth()->user()->hasSubscriptionFeature('products'))
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">
                                                    Limit
                                                </span>
                                            @endif
                                        </div>
                                    </a>
                                    <a href="{{ route('vendor.orders.index') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 {{ request()->routeIs('vendor.orders.*') ? 'bg-gray-100 dark:bg-gray-700' : '' }}" role="menuitem">
                                        <div class="flex items-center justify-between">
                                            <span>Orders</span>
                                            @if(!auth()->user()->hasSubscriptionFeature('orders'))
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">
                                                    Limit
                                                </span>
                                            @endif
                                        </div>
                                    </a>
                                    <a href="{{ route('vendor.delivery-zones.index') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 {{ request()->routeIs('vendor.delivery-zones.*') ? 'bg-gray-100 dark:bg-gray-700' : '' }}" role="menuitem">
                                        Delivery Zones
                                    </a>
                                    <a href="{{ route('vendor.shop-settings.index') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 {{ request()->routeIs('vendor.shop-settings.*') ? 'bg-gray-100 dark:bg-gray-700' : '' }}" role="menuitem">
                                        Shop Settings
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        @if(auth()->user()->hasSubscriptionFeature('telegram_bot'))
                            <x-nav-link :href="route('vendor.telegram-bot.index')" :active="request()->routeIs('vendor.telegram-bot.*')">
                                Telegram Bot
                            </x-nav-link>
                        @endif
                        @if(auth()->user()->hasSubscriptionFeature('custom_payment_gateway'))
                            <x-nav-link :href="route('vendor.payment-gateways.index')" :active="request()->routeIs('vendor.payment-gateways.*')">
                                Payment Gateways
                            </x-nav-link>
                        @endif
                        <x-nav-link :href="route('vendor.subscription.index')" :active="request()->routeIs('vendor.subscription.*')">
                            Subscription
                        </x-nav-link>
                    @else
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                    @endif
                </div>

            <!-- Right: User Dropdown & Currency Switcher -->
            <div class="flex items-center space-x-4">
                <!-- Dark Mode Toggle (Alpine) -->
                <div x-data="{ dark: document.documentElement.classList.contains('dark') }" class="inline-block">
                    <button
                        @click="
                            dark = !dark;
                            if (dark) {
                                document.documentElement.classList.add('dark');
                                localStorage.setItem('theme', 'dark');
                            } else {
                                document.documentElement.classList.remove('dark');
                                localStorage.setItem('theme', 'light');
                            }
                        "
                        class="p-2 rounded-full bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600 focus:outline-none transition"
                        :aria-pressed="dark"
                    >
                        <svg x-show="!dark" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m8.66-13.66l-.71.71M4.05 19.95l-.71.71M21 12h-1M4 12H3m16.66 6.66l-.71-.71M4.05 4.05l-.71-.71M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <svg x-show="dark" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12.79A9 9 0 1111.21 3a7 7 0 109.79 9.79z" />
                        </svg>
                    </button>
                </div>
                <!-- Currency Dropdown -->
                <div class="hidden md:flex items-center">
                    <form action="{{ route('currency.switch') }}" method="POST" class="ml-2">
                        @csrf
                        <select name="currency" onchange="this.form.submit()" class="rounded border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:border-indigo-500 focus:ring-indigo-500">
                            @foreach($currencies as $code => $currency)
                                <option value="{{ $code }}" @if($currencyCode == $code) selected @endif>
                                    {{ $currency['symbol'] }} ({{ $code }})
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
                <!-- Settings Dropdown -->
                <div class="hidden md:flex items-center">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>
                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
                <!-- Hamburger -->
                <div class="flex md:hidden items-center">
                    <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-900 focus:text-gray-500 dark:focus:text-gray-400 transition duration-150 ease-in-out">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden md:hidden">
        <div class="pt-2 pb-3 space-y-1">
            @if(auth()->user()->isVendor())
                <x-responsive-nav-link :href="route('vendor.dashboard')" :active="request()->routeIs('vendor.dashboard')">
                    Dashboard
                </x-responsive-nav-link>
                
                <!-- Shop Manager Mobile Section -->
                <div class="px-4 py-2">
                    <div class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Shop Manager
                    </div>
                    <div class="mt-2 space-y-1">
                        <a href="{{ route('vendor.products.index') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-md {{ request()->routeIs('vendor.products.*') ? 'bg-gray-100 dark:bg-gray-700' : '' }}">
                            <div class="flex items-center justify-between">
                                <span>Products</span>
                                @if(!auth()->user()->hasSubscriptionFeature('products'))
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">
                                        Limit
                                    </span>
                                @endif
                            </div>
                        </a>
                        <a href="{{ route('vendor.orders.index') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-md {{ request()->routeIs('vendor.orders.*') ? 'bg-gray-100 dark:bg-gray-700' : '' }}">
                            <div class="flex items-center justify-between">
                                <span>Orders</span>
                                @if(!auth()->user()->hasSubscriptionFeature('orders'))
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">
                                        Limit
                                    </span>
                                @endif
                            </div>
                        </a>
                        <a href="{{ route('vendor.delivery-zones.index') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-md {{ request()->routeIs('vendor.delivery-zones.*') ? 'bg-gray-100 dark:bg-gray-700' : '' }}">
                            Delivery Zones
                        </a>
                        <a href="{{ route('vendor.shop-settings.index') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-md {{ request()->routeIs('vendor.shop-settings.*') ? 'bg-gray-100 dark:bg-gray-700' : '' }}">
                            Shop Settings
                        </a>
                    </div>
                </div>
                
                @if(auth()->user()->hasSubscriptionFeature('telegram_bot'))
                    <x-responsive-nav-link :href="route('vendor.telegram-bot.index')" :active="request()->routeIs('vendor.telegram-bot.*')">
                        Telegram Bot
                    </x-responsive-nav-link>
                @endif
                @if(auth()->user()->hasSubscriptionFeature('custom_payment_gateway'))
                    <x-responsive-nav-link :href="route('vendor.payment-gateways.index')" :active="request()->routeIs('vendor.payment-gateways.*')">
                        Payment Gateways
                    </x-responsive-nav-link>
                @endif
                <x-responsive-nav-link :href="route('vendor.subscription.index')" :active="request()->routeIs('vendor.subscription.*')">
                    Subscription
                </x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
            @endif
        </div>
        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800 dark:text-gray-200">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>
                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
