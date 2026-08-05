@extends('admin.include.layout')
@section('content')
<div class="container-fluid px-4 py-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between mb-6 flex-wrap gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-3">
                <i class="fas fa-shopping-bag text-primary"></i>
                Order Management
                <span class="text-sm font-medium text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                    Total: {{ $orders->count() }}
                </span>
            </h2>
            <p class="text-sm text-gray-500 mt-1">Manage and track all customer orders</p>
        </div>
        <div class="flex items-center gap-3">
            <button onclick="window.location.reload()"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-all duration-200 text-sm font-medium">
                <i class="fas fa-sync-alt"></i>
                Refresh
            </button>
            <button onclick="window.print()"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-primary hover:bg-primary/90 text-white rounded-lg transition-all duration-200 text-sm font-medium shadow-sm shadow-primary/20">
                <i class="fas fa-print"></i>
                Print
            </button>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
        <form action="{{ route('admin.search.order') }}" method="GET" class="flex flex-wrap items-center gap-4">
            <!-- Search -->
            <div class="flex-1 min-w-[200px]">
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Search by order #, customer, email..."
                           class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all duration-200 text-sm">
                </div>
            </div>

            <!-- Status Filter -->
            <div class="min-w-[150px]">
                <select name="status"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all duration-200 text-sm appearance-none bg-white">
                    <option value="">All Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                    <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <!-- Date Range -->
            <div class="min-w-[150px]">
                <input type="date"
                       name="date_from"
                       value="{{ request('date_from') }}"
                       placeholder="From Date"
                       class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all duration-200 text-sm">
            </div>
            <div class="min-w-[150px]">
                <input type="date"
                       name="date_to"
                       value="{{ request('date_to') }}"
                       placeholder="To Date"
                       class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all duration-200 text-sm">
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-2">
                <button type="submit"
                        class="px-6 py-2.5 bg-primary hover:bg-primary/90 text-white rounded-lg transition-all duration-200 text-sm font-medium shadow-sm shadow-primary/20">
                    <i class="fas fa-filter mr-2"></i>Apply Filters
                </button>
                <a href="{{ route('admin.orders.index') }}"
                   class="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-all duration-200 text-sm font-medium">
                    <i class="fas fa-undo mr-2"></i>Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Summary Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Orders</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $orders->count() }}</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center">
                    <i class="fas fa-shopping-bag text-primary text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Pending</p>
                    <p class="text-2xl font-bold text-yellow-600 mt-1">{{ $orders->where('status','pending')->count() }}</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-yellow-50 flex items-center justify-center">
                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Processing & Shipped</p>
                    <p class="text-2xl font-bold text-blue-600 mt-1">{{ $orders->whereIn('status', ['processing', 'shipped'])->count() }}</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center">
                    <i class="fas fa-truck text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Delivered & Confirmed</p>
                    <p class="text-2xl font-bold text-green-600 mt-1">{{ $orders->whereIn('status', ['delivered', 'confirmed', 'completed'])->count() }}</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-green-50 flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50/80 border-b border-gray-100">
                        <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-6 py-4">Order #</th>
                        <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-6 py-4">Customer</th>
                        <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-6 py-4">Date</th>
                        <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-6 py-4">Total</th>
                        <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-6 py-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($orders as $order)
                    <tr class="hover:bg-gray-50/50 transition-colors duration-150 group">
                        <!-- Order Number -->
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center">
                                    <i class="fas fa-hashtag text-primary text-xs"></i>
                                </div>
                                <span class="text-sm font-semibold text-gray-800 group-hover:text-primary transition-colors">
                                    {{ $order->order_number }}
                                </span>
                            </div>
                        </td>

                        <!-- Customer -->
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center font-bold text-xs text-gray-600">
                                    {{ strtoupper(substr($order->customer_name ?? 'C', 0, 1)) }}
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-800">{{ $order->customer_name ?? 'Customer' }}</p>
                                    <p class="text-xs text-gray-400">{{ $order->customer_email ?? '' }}</p>
                                </div>
                            </div>
                        </td>

                        <!-- Date -->
                        <td class="px-6 py-4">
                            <div>
                                <p class="text-sm text-gray-700">{{ $order->created_at ? $order->created_at->format('M d, Y') : 'N/A' }}</p>
                                <p class="text-xs text-gray-400">{{ $order->created_at ? $order->created_at->format('h:i A') : '' }}</p>
                            </div>
                        </td>

                        <!-- Total -->
                        <td class="px-6 py-4">
                            <div>
                                <p class="text-sm font-bold text-primary">${{ number_format($order->total_amount, 2) }}</p>
                                <p class="text-xs text-gray-400">Subtotal: ${{ number_format($order->subtotal, 2) }}</p>
                            </div>
                        </td>

                        <!-- Status Badge -->
                        <td class="px-6 py-4">
                            @if($order->status == 'pending')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <i class="fas fa-clock text-[10px]"></i>
                                    Pending
                                </span>
                            @elseif($order->status == 'processing')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    <i class="fas fa-spinner text-[10px]"></i>
                                    Processing
                                </span>
                            @elseif($order->status == 'confirmed')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                    <i class="fas fa-check text-[10px]"></i>
                                    Confirmed
                                </span>
                            @elseif($order->status == 'shipped')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                    <i class="fas fa-truck text-[10px]"></i>
                                    Shipped
                                </span>
                            @elseif($order->status == 'delivered' || $order->status == 'completed')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle text-[10px]"></i>
                                    Delivered
                                </span>
                            @elseif($order->status == 'cancelled')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-times-circle text-[10px]"></i>
                                    Cancelled
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    {{ ucfirst($order->status) }}
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                            <i class="fas fa-inbox text-4xl mb-3 block opacity-40"></i>
                            No orders found matching the criteria.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
