@extends('layouts.app')
@section('content')
<div class="max-w-7xl mx-auto py-8">
    <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-4">Telegram Bot</h1>
    
    @if(auth()->user()->hasSubscriptionFeature('telegram_bot'))
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <div class="mb-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">Bot Configuration</h2>
                <p class="text-gray-700 dark:text-gray-300 mb-4">Configure your Telegram bot settings here.</p>
            </div>
            
            <!-- Bot Configuration Form -->
            <form method="POST" action="{{ route('vendor.telegram-bot.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="bot_token" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Bot Token</label>
                    <input type="text" name="bot_token" id="bot_token" value="{{ auth()->user()->telegramBot?->bot_token ?? '' }}" 
                           class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" 
                           placeholder="Enter your Telegram bot token">
                    <p class="mt-1 text-sm text-gray-500">Get your bot token from @BotFather on Telegram</p>
                </div>
                
                <div>
                    <label for="bot_username" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Bot Username</label>
                    <input type="text" name="bot_username" id="bot_username" value="{{ auth()->user()->telegramBot?->bot_username ?? '' }}" 
                           class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" 
                           placeholder="Enter your bot username">
                </div>
                
                <div>
                    <label for="webhook_url" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Webhook URL</label>
                    <input type="text" name="webhook_url" id="webhook_url" value="{{ auth()->user()->telegramBot?->webhook_url ?? '' }}" 
                           class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" 
                           placeholder="Webhook URL will be set automatically">
                    <p class="mt-1 text-sm text-gray-500">This will be automatically configured when you save your bot settings</p>
                </div>
                
                <div class="flex items-center">
                    <input type="checkbox" name="is_active" id="is_active" value="1" 
                           {{ auth()->user()->telegramBot?->is_active ? 'checked' : '' }}
                           class="rounded border-gray-300 dark:border-gray-700 text-indigo-600 focus:ring-indigo-500">
                    <label for="is_active" class="ml-2 text-sm text-gray-700 dark:text-gray-200">Activate Bot</label>
                </div>
                
                <div class="flex justify-end">
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Save Configuration
                    </button>
                </div>
            </form>
        </div>
    @else
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
            <div class="flex items-center">
                <svg class="w-8 h-8 text-yellow-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
                <div>
                    <h3 class="text-lg font-medium text-yellow-800">Telegram Bot Feature Not Available</h3>
                    <p class="text-sm text-yellow-700 mt-1">
                        The Telegram Bot feature is not included in your current subscription plan. 
                        <a href="{{ route('vendor.subscription.index') }}" class="font-medium underline hover:text-yellow-900">Upgrade your subscription</a> to access this feature.
                    </p>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection 