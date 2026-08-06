@extends('admin.include.layout')

@section('content')
<div class="queries-list-container w-full">

    <!-- Flash Notifications -->
    @if (session('success'))
        <script>
            toastr.success("{{ session('success') }}");
        </script>
    @endif

    @if (session('error'))
        <script>
            toastr.error("{{ session('error') }}");
        </script>
    @endif

    <!-- Card Wrapper -->
    <div class="bg-white rounded-2xl shadow-card border border-slate-100 p-6">

        <!-- Header Bar -->
        <div class="flex items-center justify-between flex-wrap gap-4 mb-6 pb-4 border-b border-slate-100">
            <div>
                <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                    <i class="fas fa-envelope text-primary"></i> Customer Queries & Support Requests
                </h2>
                <p class="text-xs text-slate-400 mt-0.5">Filter, search, and manage customer inquiries</p>
            </div>

            <div class="flex items-center gap-3 flex-wrap">
                <!-- Query Type Filter Dropdown -->
                <div class="flex items-center gap-2 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-200">
                    <label for="queryTypeFilter" class="text-xs font-semibold text-slate-600 flex items-center gap-1.5">
                        <i class="fas fa-filter text-indigo-500"></i> Query Type:
                    </label>
                    <select id="queryTypeFilter" class="bg-white text-slate-800 text-xs font-bold rounded-lg px-2.5 py-1 border border-slate-200 outline-none focus:border-indigo-500 cursor-pointer shadow-xs">
                        <option value="">All Query Types</option>
                    </select>
                </div>

                <span class="text-xs font-semibold px-3 py-2 bg-slate-100 text-slate-600 rounded-xl">
                    Total: {{ count($users ?? []) }} Queries
                </span>

                <button onclick="window.print()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition inline-flex items-center gap-2">
                    <i class="fas fa-print text-slate-500"></i> Print List
                </button>
            </div>
        </div>

        <!-- DataTable -->
        <div class="overflow-x-auto">
            <table class="data-table w-full text-sm text-left text-slate-600" id="queriesDataTable">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-slate-700 uppercase text-xs font-semibold tracking-wider">
                        <th class="px-4 py-3.5" width="40">#</th>
                        <th class="px-4 py-3.5">Customer Name</th>
                        <th class="px-4 py-3.5">Email & Phone</th>
                        <th class="px-4 py-3.5">Query Type</th>
                        <th class="px-4 py-3.5">Message / Inquiry</th>
                        <th class="px-4 py-3.5">Submitted Date</th>
                        <th class="px-4 py-3.5 text-center" width="80">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @foreach ($users ?? [] as $key => $user)
                        <tr class="hover:bg-slate-50/70 transition-colors duration-150 group">
                            <td class="px-4 py-3.5 font-medium text-slate-400 text-sm">
                                {{ $key + 1 }}
                            </td>

                            <!-- Customer Name -->
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-purple-500 to-indigo-600 text-white font-bold text-xs flex items-center justify-center shadow-xs">
                                        {{ strtoupper(substr($user->firstname ?? ($user->lastname ?? 'C'), 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-800 text-sm group-hover:text-primary transition-colors">
                                            {{ $user->title ? $user->title . ' ' : '' }}{{ $user->firstname ?? '' }} {{ $user->lastname ?? '' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Email & Phone -->
                            <td class="px-4 py-3.5">
                                <div class="text-sm font-semibold text-slate-800">{{ $user->email ?? 'N/A' }}</div>
                                <div class="text-xs text-slate-400 flex items-center gap-1 mt-0.5">
                                    <i class="fas fa-phone-alt text-[10px] text-slate-400"></i> {{ $user->phone ?? 'N/A' }}
                                </div>
                            </td>

                            <!-- Query Type -->
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-1 text-xs font-semibold bg-indigo-50 text-indigo-700 rounded-full border border-indigo-100 inline-flex items-center gap-1">
                                    <i class="fas fa-tag text-[9px] text-indigo-500"></i> {{ ucfirst($user->query_type ?? 'General') }}
                                </span>
                            </td>

                            <!-- Message -->
                            <td class="px-4 py-3.5 max-w-xs">
                                <p class="text-xs text-slate-700 line-clamp-2 leading-relaxed" title="{{ $user->message }}">
                                    {{ $user->message ?? '-' }}
                                </p>
                            </td>

                            <!-- Date -->
                            <td class="px-4 py-3.5 text-xs text-slate-500 font-medium">
                                {{ $user->created_at ? $user->created_at->format('M d, Y • h:i A') : 'N/A' }}
                            </td>

                            <!-- Actions -->
                            <td class="px-4 py-3.5 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <form action="{{ url('admin/users/delete/' . $user->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this query request?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="w-8 h-8 flex items-center justify-center rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 transition-colors border border-rose-100 shadow-xs" title="Delete Query">
                                            <i class="fas fa-trash-alt text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

    <!-- Order Queries Section -->
    <div class="bg-white rounded-2xl shadow-card border border-slate-100 p-6 mt-8">

        <!-- Order Queries Header Bar -->
        <div class="flex items-center justify-between flex-wrap gap-4 mb-6 pb-4 border-b border-slate-100">
            <div>
                <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                    <i class="fas fa-shopping-bag text-primary"></i> Order Specific Customer Queries
                </h2>
                <p class="text-xs text-slate-400 mt-0.5">Queries submitted by customers directly for specific order numbers</p>
            </div>

            <span class="text-xs font-semibold px-3 py-2 bg-slate-100 text-slate-600 rounded-xl">
                Total: {{ count($orderQueries ?? []) }} Order Queries
            </span>
        </div>

        <!-- Order Queries DataTable -->
        <div class="overflow-x-auto">
            <table class="data-table w-full text-sm text-left text-slate-600" id="orderQueriesDataTable">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-slate-700 uppercase text-xs font-semibold tracking-wider">
                        <th class="px-4 py-3.5" width="40">#</th>
                        <th class="px-4 py-3.5">Order Number</th>
                        <th class="px-4 py-3.5">Customer Name</th>
                        <th class="px-4 py-3.5">Query Message</th>
                        <th class="px-4 py-3.5">Submitted Date</th>
                        <th class="px-4 py-3.5 text-center" width="100">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @foreach ($orderQueries ?? [] as $key => $oq)
                        <tr class="hover:bg-slate-50/70 transition-colors duration-150 group">
                            <td class="px-4 py-3.5 font-medium text-slate-400 text-sm">
                                {{ $key + 1 }}
                            </td>

                            <!-- Order Number -->
                            <td class="px-4 py-3.5">
                                @if($oq->order)
                                    <a href="{{ route('admin.orders.show', $oq->order->id) }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-primary hover:underline">
                                        <i class="fas fa-hashtag text-xs"></i> {{ $oq->order->order_number }}
                                    </a>
                                @else
                                    <span class="text-xs font-medium text-slate-400">Order #{{ $oq->order_id }}</span>
                                @endif
                            </td>

                            <!-- Customer Name -->
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 text-white font-bold text-xs flex items-center justify-center shadow-xs">
                                        {{ strtoupper(substr($oq->user->firstname ?? ($oq->order->customer_name ?? 'C'), 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">{{ $oq->user->firstname ?? ($oq->order->customer_name ?? 'Customer') }}</p>
                                        <p class="text-xs text-slate-400">{{ $oq->user->email ?? ($oq->order->customer_email ?? '') }}</p>
                                    </div>
                                </div>
                            </td>

                            <!-- Query Message -->
                            <td class="px-4 py-3.5 max-w-sm">
                                <p class="text-xs text-slate-700 leading-relaxed font-medium bg-slate-50 border border-slate-100 rounded-lg p-2.5">
                                    {{ $oq->message }}
                                </p>
                            </td>

                            <!-- Submitted Date -->
                            <td class="px-4 py-3.5 text-xs text-slate-500 font-medium">
                                {{ $oq->created_at ? $oq->created_at->format('M d, Y • h:i A') : 'N/A' }}
                            </td>

                            <!-- Action Column -->
                            <td class="px-4 py-3.5 text-center">
                                @if($oq->order)
                                    <a href="{{ route('admin.orders.show', $oq->order->id) }}" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-900 text-white rounded-lg text-xs font-semibold transition inline-flex items-center gap-1 shadow-xs">
                                        <i class="fas fa-eye text-[10px]"></i> View Order
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Wait for DataTables initialization or initialize if needed
        setTimeout(function () {
            var table = $('#queriesDataTable').DataTable();
            if (table) {
                var filterSelect = $('#queryTypeFilter');
                var types = [];

                // Extract unique query types from Column 3
                table.column(3).data().each(function (d) {
                    var text = $('<div>').html(d).text().trim();
                    if (text && types.indexOf(text) === -1) {
                        types.push(text);
                    }
                });

                types.sort();

                // Populate filter options dynamically
                types.forEach(function (typeText) {
                    filterSelect.append('<option value="' + typeText + '">' + typeText + '</option>');
                });

                // Filter table on selection change
                filterSelect.on('change', function () {
                    var selectedVal = $(this).val();
                    if (!selectedVal) {
                        table.column(3).search('').draw();
                    } else {
                        // Regex exact match for query type
                        table.column(3).search($.fn.dataTable.util.escapeRegex(selectedVal), true, false).draw();
                    }
                });
            }
        }, 300);
    });
</script>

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
            border-color: #e73c7e;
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
            border-color: #e73c7e;
            background-color: white;
            box-shadow: 0 0 0 3px rgba(231, 60, 126, 0.12);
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
