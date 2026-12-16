@extends('admin.include.layout')

@section('content')
<div class="orders-management-container w-full">

    <!-- Summary Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl shadow-card border border-slate-100 p-5 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Orders</p>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ $orders->count() }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center font-bold text-lg">
                <i class="fas fa-shopping-bag"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-card border border-slate-100 p-5 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Pending Orders</p>
                <p class="text-2xl font-bold text-amber-600 mt-1">{{ $orders->where('status','pending')->count() }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-lg">
                <i class="fas fa-clock"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-card border border-slate-100 p-5 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Processing / Shipped</p>
                <p class="text-2xl font-bold text-indigo-600 mt-1">{{ $orders->whereIn('status', ['processing', 'shipped'])->count() }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-lg">
                <i class="fas fa-truck"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-card border border-slate-100 p-5 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Delivered & Completed</p>
                <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $orders->whereIn('status', ['delivered', 'confirmed', 'completed'])->count() }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-lg">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
    </div>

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

    <!-- Orders DataTable Section -->
    <div class="bg-white rounded-2xl shadow-card border border-slate-100 p-6">
        <div class="flex justify-between items-center mb-6 flex-wrap gap-4 pb-4 border-b border-slate-100">
            <div>
                <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                    <i class="fas fa-receipt text-primary"></i> Order Management
                </h2>
                <p class="text-xs text-slate-400 mt-0.5">Filter, search, and track all customer purchases</p>
            </div>
            <div class="flex items-center gap-3">
                <button onclick="window.print()"
                        class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-sm font-semibold transition-all inline-flex items-center gap-2">
                    <i class="fas fa-print text-slate-500"></i> Print Report
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="data-table w-full text-sm text-left text-slate-600" id="ordersDataTable" data-config='{"order": [[2,"desc"]]}'>
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-slate-700 uppercase text-xs font-semibold tracking-wider">
                        <th class="px-4 py-3.5">Order #</th>
                        <th class="px-4 py-3.5">Customer</th>
                        <th class="px-4 py-3.5">Date</th>
                        <th class="px-4 py-3.5">Total Amount</th>
                        <th class="px-4 py-3.5">Subtotal</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5 text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($orders as $order)
                    <tr class="hover:bg-slate-50/70 transition-colors duration-150 group">
                        <!-- Order Number -->
                        <td class="px-4 py-3.5">
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center text-primary font-bold text-xs">
                                    <i class="fas fa-hashtag"></i>
                                </div>
                                <span class="text-sm font-semibold text-slate-800 group-hover:text-primary transition-colors underline decoration-dotted underline-offset-2">
                                    {{ $order->order_number }}
                                </span>
                            </a>
                        </td>

                        <!-- Customer -->
                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 text-white font-bold text-xs flex items-center justify-center shadow-xs">
                                    {{ strtoupper(substr($order->customer_name ?? 'C', 0, 1)) }}
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-slate-800">{{ $order->customer_name ?? 'Customer' }}</p>
                                    <p class="text-xs text-slate-400">{{ $order->customer_email ?? '' }}</p>
                                </div>
                            </div>
                        </td>

                        <!-- Date -->
                        <td class="px-4 py-3.5" data-order="{{ $order->created_at ? $order->created_at->timestamp : 0 }}">
                            <div>
                                <p class="text-sm font-medium text-slate-700">{{ $order->created_at ? $order->created_at->format('M d, Y') : 'N/A' }}</p>
                                <p class="text-xs text-slate-400">{{ $order->created_at ? $order->created_at->format('h:i A') : '' }}</p>
                            </div>
                        </td>

                        <!-- Total -->
                        <td class="px-4 py-3.5">
                            <span class="text-sm font-bold text-primary">${{ number_format($order->total_amount, 2) }}</span>
                        </td>

                        <!-- Subtotal -->
                        <td class="px-4 py-3.5 text-slate-500 text-sm">
                            ${{ number_format($order->subtotal, 2) }}
                        </td>

                        <!-- Status Badge -->
                        <td class="px-4 py-3.5">
                            @if($order->status == 'pending')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-100">
                                    <i class="fas fa-clock text-[10px]"></i> Pending
                                </span>
                            @elseif($order->status == 'processing')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-100">
                                    <i class="fas fa-spinner fa-spin text-[10px]"></i> Processing
                                </span>
                            @elseif($order->status == 'confirmed')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                    <i class="fas fa-check text-[10px]"></i> Confirmed
                                </span>
                            @elseif($order->status == 'shipped')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-100">
                                    <i class="fas fa-truck text-[10px]"></i> Shipped
                                </span>
                            @elseif($order->status == 'delivered' || $order->status == 'completed')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                    <i class="fas fa-check-circle text-[10px]"></i> Delivered
                                </span>
                            @elseif($order->status == 'cancelled')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-100">
                                    <i class="fas fa-times-circle text-[10px]"></i> Cancelled
                                </span>
                            @elseif($order->status == 'returned')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-orange-50 text-orange-700 border border-orange-100">
                                    <i class="fas fa-undo text-[10px]"></i> Returned
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                    {{ ucfirst($order->status) }}
                                </span>
                            @endif
                        </td>

                        <!-- Action Column -->
                        <td class="px-4 py-3.5 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <form action="{{ route('admin.orders.update.status', $order->id) }}" method="POST" class="inline-flex items-center">
                                    @csrf
                                    <select name="status" onchange="this.form.submit()" class="px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-medium text-slate-700 outline-none focus:border-primary transition-all cursor-pointer hover:bg-slate-100">
                                        @foreach(['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'completed', 'cancelled', 'returned'] as $st)
                                            <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>
                                                {{ ucfirst($st) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>

                                {{-- <a href="{{ route('admin.orders.show', $order->id) }}" title="View Order Details" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-primary hover:text-white text-slate-500 flex items-center justify-center transition-all shadow-xs">
                                    <i class="fas fa-eye text-xs"></i>
                                </a> --}}
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('styles')
    <style>
        /* Modern DataTables Styling */
        .dataTables_wrapper {
            padding-top: 10px;
        }
        .dataTables_length {
            margin-bottom: 14px;
            color: #475569;
            font-size: 14px;
            font-weight: 500;
        }
        .dataTables_length select {
            padding: 6px 12px;
            border-radius: 10px;
            border: 1.5px solid #cbd5e1;
            outline: none;
            margin-right: 8px;
            margin-left: 8px;
            font-size: 14px;
            background-color: #f8fafc;
            transition: all 0.2s;
        }
        .dataTables_length select:focus {
            border-color: theme('colors.primary', #3E3E40);
            background-color: white;
        }
        .dataTables_filter {
            margin-bottom: 14px;
            color: #475569;
            font-size: 14px;
            font-weight: 500;
        }
        .dataTables_filter input {
            padding: 6px 14px;
            border-radius: 10px;
            border: 1.5px solid #cbd5e1;
            outline: none;
            margin-left: 8px;
            font-size: 14px;
            background-color: #f8fafc;
            transition: all 0.2s;
            min-width: 220px;
        }
        .dataTables_filter input:focus {
            border-color: theme('colors.primary', #3E3E40);
            background-color: white;
            box-shadow: 0 0 0 3px rgba(62, 62, 64, 0.12);
        }
        .dataTables_info {
            font-size: 13px;
            color: #64748b;
            font-weight: 500;
            padding-top: 14px !important;
        }
        .dataTables_paginate {
            padding-top: 14px !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 5px 12px !important;
            border-radius: 8px !important;
            border: 1px solid #e2e8f0 !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            color: #475569 !important;
            background: white !important;
            margin-left: 4px !important;
            transition: all 0.2s ease !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #f1f5f9 !important;
            color: #0f172a !important;
            border-color: #cbd5e1 !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: #f1f5f9 !important;
            color: #0f172a !important;
            border-color: #cbd5e1 !important;
            font-weight: 700 !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.06) !important;
        }
    </style>
@endpush
@endsection
