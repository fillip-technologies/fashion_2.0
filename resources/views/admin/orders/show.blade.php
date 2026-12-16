@extends('admin.include.layout')

@section('page-title', 'Order Details')

@section('content')
<div class="max-w-6xl mx-auto">

    @if(session('success'))
    <div class="mb-6 px-4 py-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm font-medium flex items-center justify-between">
        <span class="flex items-center gap-2">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </span>
        <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
            <i class="fas fa-times"></i>
        </button>
    </div>
    @endif

    <!-- Back Button & Header -->
    <div class="flex items-center justify-between mb-6 flex-wrap gap-4">
        <div class="flex items-center gap-4">

            <div>
                <h1 class="text-2xl font-bold text-slate-800">Order #{{ $order->order_number }}</h1>
                <p class="text-xs text-slate-400 mt-0.5">Placed on {{ $order->created_at ? $order->created_at->format('M d, Y \a\t h:i A') : 'N/A' }}</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            @php
                $statusColors = [
                    'pending' => 'bg-amber-100 text-amber-800 border-amber-300',
                    'confirmed' => 'bg-blue-100 text-blue-800 border-blue-300',
                    'processing' => 'bg-indigo-100 text-indigo-800 border-indigo-300',
                    'shipped' => 'bg-purple-100 text-purple-800 border-purple-300',
                    'delivered' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                    'completed' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                    'cancelled' => 'bg-red-100 text-red-800 border-red-300',
                    'returned' => 'bg-orange-100 text-orange-800 border-orange-300',
                ];
                $badgeClass = $statusColors[$order->status] ?? 'bg-slate-100 text-slate-700 border-slate-300';
            @endphp

            <!-- Status Badge Dropdown Form -->
            <form action="{{ route('admin.orders.update.status', $order->id) }}" method="POST" class="inline-flex items-center no-print">
                @csrf
                <div class="relative inline-flex items-center">
                    <select name="status" onchange="this.form.submit()"
                        class="appearance-none px-3.5 py-2 rounded-xl text-xs font-bold border cursor-pointer outline-none transition-all pr-8 shadow-xs {{ $badgeClass }}">
                        @foreach(['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'completed', 'cancelled', 'returned'] as $st)
                            <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }} class="bg-white text-slate-800 font-medium">
                                {{ ucfirst($st) }}
                            </option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute right-2.5 flex items-center opacity-70">
                        <i class="fas fa-chevron-down text-[10px]"></i>
                    </div>
                </div>
            </form>

            <button onclick="window.print()" class="px-3.5 py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-semibold transition-all inline-flex items-center gap-1.5 shadow-sm no-print cursor-pointer">
                <i class="fas fa-print text-xs"></i> Print Invoice
            </button>
        </div>
    </div>

    <!-- 1. Customer Details -->
    <div class="bg-white rounded-2xl shadow-card border border-slate-100 overflow-hidden mb-6">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fas fa-user text-primary"></i>
                Customer Details
            </h2>
        </div>
        <div class="px-6 py-5">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <!-- Avatar + Name -->
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 text-white font-bold text-sm flex items-center justify-center shadow-sm">
                        {{ strtoupper(substr($order->customer_name ?? 'C', 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-800">{{ $order->customer_name ?? 'N/A' }}</p>
                        @if($order->user)
                            <p class="text-xs text-slate-400">Customer ID: #{{ $order->user->id }}</p>
                        @endif
                    </div>
                </div>

                <!-- Email -->
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-400 flex-shrink-0">
                        <i class="fas fa-envelope text-xs"></i>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Email</p>
                        <p class="text-sm font-medium text-slate-700 break-all">{{ $order->customer_email ?? ($order->user->email ?? 'N/A') }}</p>
                    </div>
                </div>

                <!-- Phone -->
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-400 flex-shrink-0">
                        <i class="fas fa-phone text-xs"></i>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Phone</p>
                        <p class="text-sm font-medium text-slate-700">{{ $order->customer_phone ?? ($order->user->phone ?? 'N/A') }}</p>
                    </div>
                </div>

                <!-- Address -->
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-400 flex-shrink-0">
                        <i class="fas fa-map-marker-alt text-xs"></i>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Shipping Address</p>
                        <p class="text-sm font-medium text-slate-700 leading-relaxed">{{ $order->shipping_address ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Product Items -->
    <div class="bg-white rounded-2xl shadow-card border border-slate-100 overflow-hidden mb-6">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fas fa-box text-primary"></i>
                Product Items
                <span class="text-xs font-medium text-slate-400 ml-1">({{ $order->items->count() }} {{ $order->items->count() === 1 ? 'item' : 'items' }})</span>
            </h2>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($order->items as $item)
            <div class="px-6 py-4 flex items-center gap-4 hover:bg-slate-50/50 transition-colors">
                <!-- Product Thumbnail -->
                <div class="w-16 h-16 rounded-xl bg-slate-100 border border-slate-200 overflow-hidden flex-shrink-0">
                    @if($item->product && $item->product->thumbnail)
                        <img src="{{ asset($item->product->thumbnail) }}" alt="{{ $item->product->name ?? '' }}"
                            class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-300">
                            <i class="fas fa-image text-xl"></i>
                        </div>
                    @endif
                </div>

                <!-- Product Info -->
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-slate-800 truncate">
                        {{ $item->product->name ?? 'Deleted Product' }}
                    </p>
                    @if($item->product)
                        <p class="text-xs text-slate-400 mt-0.5">SKU: {{ $item->product->sku ?? 'N/A' }}</p>
                        @if($item->product->the_line)
                            <span class="inline-block mt-1 text-[10px] font-medium px-2 py-0.5 rounded-full bg-primary/10 text-primary">
                                {{ $item->product->the_line }}
                            </span>
                        @endif
                    @endif
                </div>

                <!-- Qty -->
                <div class="text-center px-3">
                    <p class="text-xs text-slate-400">Qty</p>
                    <p class="text-sm font-bold text-slate-700">{{ $item->quantity }}</p>
                </div>

                <!-- Price -->
                <div class="text-center px-3">
                    <p class="text-xs text-slate-400">Price</p>
                    <p class="text-sm font-medium text-slate-600">${{ number_format($item->price, 2) }}</p>
                </div>

                <!-- Total -->
                <div class="text-right px-3">
                    <p class="text-xs text-slate-400">Total</p>
                    <p class="text-sm font-bold text-primary">${{ number_format($item->total, 2) }}</p>
                </div>
            </div>
            @empty
            <div class="px-6 py-10 text-center">
                <i class="fas fa-box-open text-3xl text-slate-200 mb-2"></i>
                <p class="text-sm text-slate-400">No items found for this order</p>
            </div>
            @endforelse
        </div>

        <!-- Order Totals -->
        <div class="px-6 py-4 bg-slate-50/70 border-t border-slate-100">
            <div class="max-w-xs ml-auto space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-slate-500">Subtotal</span>
                    <span class="font-medium text-slate-700">${{ number_format($order->subtotal, 2) }}</span>
                </div>
                @if($order->shipping_charge > 0)
                <div class="flex justify-between text-sm">
                    <span class="text-slate-500">Shipping</span>
                    <span class="font-medium text-slate-700">${{ number_format($order->shipping_charge, 2) }}</span>
                </div>
                @endif
                @if($order->discount > 0)
                <div class="flex justify-between text-sm">
                    <span class="text-slate-500">Discount</span>
                    <span class="font-medium text-emerald-600">-${{ number_format($order->discount, 2) }}</span>
                </div>
                @endif
                @if($order->tax > 0)
                <div class="flex justify-between text-sm">
                    <span class="text-slate-500">Tax</span>
                    <span class="font-medium text-slate-700">${{ number_format($order->tax, 2) }}</span>
                </div>
                @endif
                <div class="flex justify-between text-base pt-2 border-t border-slate-200">
                    <span class="font-bold text-slate-800">Total</span>
                    <span class="font-bold text-primary text-lg">${{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Order Info -->
    <div class="bg-white rounded-2xl shadow-card border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fas fa-clock text-primary"></i>
                Order Info
            </h2>
        </div>
        <div class="px-6 py-5">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div>
                    <p class="text-xs text-slate-400">Order ID</p>
                    <p class="text-sm font-semibold text-slate-700 mt-0.5">#{{ $order->id }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">Order Number</p>
                    <p class="text-sm font-semibold text-slate-700 mt-0.5">{{ $order->order_number }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">Created</p>
                    <p class="text-sm font-semibold text-slate-700 mt-0.5">{{ $order->created_at ? $order->created_at->format('M d, Y h:i A') : 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400">Last Updated</p>
                    <p class="text-sm font-semibold text-slate-700 mt-0.5">{{ $order->updated_at ? $order->updated_at->format('M d, Y h:i A') : 'N/A' }}</p>
                </div>
            </div>
        </div>
    <!-- 4. Customer Queries (Hidden in print) -->
    <div class="bg-white rounded-2xl shadow-card border border-slate-100 overflow-hidden mt-6 no-print">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fas fa-question-circle text-primary"></i>
                Customer Queries
                <span class="text-xs font-medium text-slate-400 ml-1">({{ $order->queries->count() }} {{ $order->queries->count() === 1 ? 'query' : 'queries' }})</span>
            </h2>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($order->queries as $q)
                <div class="px-6 py-4 space-y-2 hover:bg-slate-50/50 transition-colors">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-full bg-slate-200 text-slate-700 font-bold text-xs flex items-center justify-center">
                                {{ strtoupper(substr($q->user->firstname ?? ($order->customer_name ?? 'C'), 0, 1)) }}
                            </div>
                            <span class="text-xs font-bold text-slate-800">{{ $q->user->firstname ?? ($order->customer_name ?? 'Customer') }}</span>
                            <span class="text-[11px] text-slate-400">({{ $q->user->email ?? $order->customer_email }})</span>
                        </div>
                        <span class="text-xs text-slate-400 font-medium">
                            <i class="far fa-clock text-[10px] mr-1"></i>{{ $q->created_at ? $q->created_at->format('M d, Y h:i A') : 'N/A' }}
                        </span>
                    </div>
                    <p class="text-sm text-slate-700 bg-slate-50 border border-slate-100 rounded-xl p-3.5 leading-relaxed font-medium">
                        {{ $q->message }}
                    </p>
                </div>
            @empty
                <div class="px-6 py-8 text-center">
                    <i class="fas fa-comments text-2xl text-slate-200 mb-2"></i>
                    <p class="text-xs text-slate-400 font-medium">No customer queries submitted for this order yet.</p>
                </div>
            @endforelse
        </div>
    </div>

</div>

@push('styles')
<style>
@page {
    margin: 10mm 15mm; /* Removes browser default headers & footers (URL, date, title) */
    size: auto;
}

@media print {
    /* Eliminate left margin shift caused by sidebar space (.ml-72) */
    .ml-72 {
        margin-left: 0 !important;
    }

    /* Full width print container reset */
    body, #admin-panel, main, .flex-1 {
        background: #ffffff !important;
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
    }

    /* Hide non-printable elements */
    aside, header, nav, .no-print, button, form, a[href*="orders"], .fas.fa-arrow-left {
        display: none !important;
    }

    /* Card styling reset for print paper */
    .shadow-card, .shadow-sm, .shadow-xs {
        box-shadow: none !important;
    }
    .border {
        border-color: #cbd5e1 !important;
    }
    .max-w-6xl {
        max-width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }
}
</style>
@endpush
@endsection
