@extends('layouts.admin')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <!-- Header -->
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <div class="flex items-center space-x-3">
                            <a href="{{ route('admin.orders.index') }}" class="text-blue-600 hover:text-blue-800">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </a>
                            <h2 class="text-2xl font-bold text-gray-900">Order #{{ $order->order_number }}</h2>
                        </div>
                        <p class="text-gray-600 mt-1">Order Details</p>
                    </div>
                    
                    <div class="flex space-x-3">
                        <a href="{{ route('admin.orders.index') }}" 
                           class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Back to Orders
                        </a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Main Order Information -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Order Status Card -->
                        <div class="bg-white border border-gray-200 rounded-lg p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Order Status</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Order Status</label>
                                    <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="flex space-x-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
                                            <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                                            <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                        </select>
                                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700">
                                            Update
                                        </button>
                                    </form>
                                    <div class="mt-2">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $order->getStatusBadgeClass() }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </div>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Payment Status</label>
                                    <form action="{{ route('admin.orders.update-payment-status', $order) }}" method="POST" class="flex space-x-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="payment_status" class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                            <option value="pending" {{ ($order->payment_status ?? 'pending') === 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="paid" {{ ($order->payment_status ?? 'pending') === 'paid' ? 'selected' : '' }}>Paid</option>
                                            <option value="failed" {{ ($order->payment_status ?? 'pending') === 'failed' ? 'selected' : '' }}>Failed</option>
                                            <option value="refunded" {{ ($order->payment_status ?? 'pending') === 'refunded' ? 'selected' : '' }}>Refunded</option>
                                        </select>
                                        <button type="submit" class="px-4 py-2 bg-green-600 text-white text-sm rounded-md hover:bg-green-700">
                                            Update
                                        </button>
                                    </form>
                                    <div class="mt-2">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                            @if(($order->payment_status ?? 'pending') === 'paid') bg-green-100 text-green-800
                                            @elseif(($order->payment_status ?? 'pending') === 'pending') bg-yellow-100 text-yellow-800
                                            @elseif(($order->payment_status ?? 'pending') === 'failed') bg-red-100 text-red-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ ucfirst($order->payment_status ?? 'pending') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Order Timeline -->
                            <div class="border-t border-gray-200 pt-4">
                                <h4 class="text-sm font-medium text-gray-900 mb-3">Order Timeline</h4>
                                <div class="space-y-3">
                                    <div class="flex items-center">
                                        <div class="w-2 h-2 bg-green-500 rounded-full mr-3"></div>
                                        <div class="flex-1">
                                            <p class="text-sm text-gray-900">Order placed</p>
                                            <p class="text-xs text-gray-500">{{ $order->created_at->format('M d, Y g:i A') }}</p>
                                        </div>
                                    </div>
                                    
                                    @if($order->paid_at)
                                    <div class="flex items-center">
                                        <div class="w-2 h-2 bg-green-500 rounded-full mr-3"></div>
                                        <div class="flex-1">
                                            <p class="text-sm text-gray-900">Payment received</p>
                                            <p class="text-xs text-gray-500">{{ $order->paid_at->format('M d, Y g:i A') }}</p>
                                        </div>
                                    </div>
                                    @endif
                                    
                                    @if($order->shipped_at)
                                    <div class="flex items-center">
                                        <div class="w-2 h-2 bg-green-500 rounded-full mr-3"></div>
                                        <div class="flex-1">
                                            <p class="text-sm text-gray-900">Order shipped</p>
                                            <p class="text-xs text-gray-500">{{ $order->shipped_at->format('M d, Y g:i A') }}</p>
                                        </div>
                                    </div>
                                    @endif
                                    
                                    @if($order->delivered_at)
                                    <div class="flex items-center">
                                        <div class="w-2 h-2 bg-green-500 rounded-full mr-3"></div>
                                        <div class="flex-1">
                                            <p class="text-sm text-gray-900">Order delivered</p>
                                            <p class="text-xs text-gray-500">{{ $order->delivered_at->format('M d, Y g:i A') }}</p>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Products Card -->
                        <div class="bg-white border border-gray-200 rounded-lg p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Order Items</h3>
                            
                            <div class="space-y-4">
                                @foreach($order->products as $product)
                                <div class="flex items-center space-x-4 p-4 border border-gray-200 rounded-lg">
                                    <div class="flex-shrink-0">
                                        @if(isset($product['image']))
                                            <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="w-16 h-16 object-cover rounded-md">
                                        @else
                                            <div class="w-16 h-16 bg-gray-200 rounded-md flex items-center justify-center">
                                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <div class="flex-1">
                                        <h4 class="text-sm font-medium text-gray-900">{{ $product['name'] }}</h4>
                                        <p class="text-sm text-gray-500">Quantity: {{ $product['quantity'] }}</p>
                                        @if(isset($product['options']) && !empty($product['options']))
                                            <p class="text-xs text-gray-500">
                                                Options: {{ implode(', ', $product['options']) }}
                                            </p>
                                        @endif
                                    </div>
                                    
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-900">${{ number_format($product['price'], 2) }}</p>
                                        <p class="text-sm text-gray-500">Total: ${{ number_format($product['price'] * $product['quantity'], 2) }}</p>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Notes Card -->
                        @if($order->notes)
                        <div class="bg-white border border-gray-200 rounded-lg p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Order Notes</h3>
                            <p class="text-gray-700">{{ $order->notes }}</p>
                        </div>
                        @endif
                    </div>

                    <!-- Sidebar -->
                    <div class="space-y-6">
                        <!-- Order Summary -->
                        <div class="bg-white border border-gray-200 rounded-lg p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Order Summary</h3>
                            
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Subtotal:</span>
                                    <span class="text-sm font-medium text-gray-900">${{ number_format($order->subtotal, 2) }}</span>
                                </div>
                                
                                @if($order->tax > 0)
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Tax:</span>
                                    <span class="text-sm font-medium text-gray-900">${{ number_format($order->tax, 2) }}</span>
                                </div>
                                @endif
                                
                                @if($order->shipping > 0)
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Shipping:</span>
                                    <span class="text-sm font-medium text-gray-900">${{ number_format($order->shipping, 2) }}</span>
                                </div>
                                @endif
                                
                                @if($order->delivery_fee > 0)
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Delivery Fee:</span>
                                    <span class="text-sm font-medium text-gray-900">${{ number_format($order->delivery_fee, 2) }}</span>
                                </div>
                                @endif
                                
                                <div class="border-t border-gray-200 pt-3">
                                    <div class="flex justify-between">
                                        <span class="text-base font-medium text-gray-900">Total:</span>
                                        <span class="text-base font-bold text-gray-900">${{ number_format($order->total, 2) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Customer Information -->
                        <div class="bg-white border border-gray-200 rounded-lg p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Customer Information</h3>
                            
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Name</label>
                                    <p class="text-sm text-gray-900">{{ $order->customer_name }}</p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Email</label>
                                    <p class="text-sm text-gray-900">{{ $order->customer_email }}</p>
                                </div>
                                
                                @if($order->customer_phone)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Phone</label>
                                    <p class="text-sm text-gray-900">{{ $order->customer_phone }}</p>
                                </div>
                                @endif
                                
                                @if($order->customer_address)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Address</label>
                                    <p class="text-sm text-gray-900">{{ $order->customer_address }}</p>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Vendor Information -->
                        <div class="bg-white border border-gray-200 rounded-lg p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Vendor Information</h3>
                            
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Name</label>
                                    <p class="text-sm text-gray-900">{{ $order->user->name }}</p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Email</label>
                                    <p class="text-sm text-gray-900">{{ $order->user->email }}</p>
                                </div>
                                
                                @if($order->user->company_name)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Company</label>
                                    <p class="text-sm text-gray-900">{{ $order->user->company_name }}</p>
                                </div>
                                @endif
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Status</label>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $order->user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $order->user->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Information -->
                        <div class="bg-white border border-gray-200 rounded-lg p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Payment Information</h3>
                            
                            <div class="space-y-3">
                                @if($order->payment_method)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Payment Method</label>
                                    <p class="text-sm text-gray-900">{{ ucfirst($order->payment_method) }}</p>
                                </div>
                                @endif
                                
                                @if($order->transaction_id)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Transaction ID</label>
                                    <p class="text-sm text-gray-900">{{ $order->transaction_id }}</p>
                                </div>
                                @endif
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Payment Status</label>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                        @if(($order->payment_status ?? 'pending') === 'paid') bg-green-100 text-green-800
                                        @elseif(($order->payment_status ?? 'pending') === 'pending') bg-yellow-100 text-yellow-800
                                        @elseif(($order->payment_status ?? 'pending') === 'failed') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst($order->payment_status ?? 'pending') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="bg-white border border-gray-200 rounded-lg p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Actions</h3>
                            
                            <div class="space-y-3">
                                <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" 
                                      onsubmit="return confirm('Are you sure you want to delete this order? This action cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white text-sm rounded-md hover:bg-red-700">
                                        Delete Order
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 