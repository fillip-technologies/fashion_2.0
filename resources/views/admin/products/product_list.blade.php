@extends('admin.include.layout')

@section('content')
<div class="product-list-container w-full">

    <!-- Success Message -->
    @if(session('success'))
        <script>
            toastr.success("{{ session('success') }}");
        </script>
    @endif

    @if(session('error'))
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
                    <i class="fas fa-boxes text-primary"></i> Products List
                </h2>
                <p class="text-xs text-slate-400 mt-0.5">Manage catalog inventory, search, and update product details</p>
            </div>

            <div class="flex items-center gap-3">
                <span class="text-xs font-semibold px-3 py-1.5 bg-slate-100 text-slate-600 rounded-xl">
                    Total: {{ count($productList ?? []) }} Products
                </span>
                <a href="{{ route('admin.product.create') }}"
                    class="px-4 py-2 bg-primary hover:bg-primaryDark text-white text-sm font-semibold rounded-xl transition shadow-sm hover:shadow-md inline-flex items-center gap-2">
                    <i class="fas fa-plus"></i> Add New Product
                </a>
            </div>
        </div>

        <!-- DataTable -->
        <div class="overflow-x-auto">
            <table class="data-table w-full text-sm text-left text-slate-600" id="productsDataTable">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-slate-700 uppercase text-xs font-semibold tracking-wider">
                        <th class="px-4 py-3.5" width="40">#</th>
                        <th class="px-4 py-3.5" width="70">Image</th>
                        <th class="px-4 py-3.5">Product Name</th>
                        <th class="px-4 py-3.5">Category</th>
                        <th class="px-4 py-3.5">Price ($)</th>
                        <th class="px-4 py-3.5">Sale Price ($)</th>
                        <th class="px-4 py-3.5">SKU</th>
                        <th class="px-4 py-3.5">Stock</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5 text-center" width="100">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @foreach($productList ?? [] as $key => $product)
                        <tr class="hover:bg-slate-50/70 transition-colors duration-150 group">
                            <td class="px-4 py-3.5 font-medium text-slate-400 text-sm">
                                {{ $key + 1 }}
                            </td>

                            <td class="px-4 py-3.5">
                                <img
                                    src="{{ $product->thumbnail ? asset($product->thumbnail) : asset('images/no-image.png') }}"
                                    alt="{{ $product->name }}"
                                    class="w-12 h-12 object-cover rounded-xl border border-slate-200 shadow-xs">
                            </td>

                            <td class="px-4 py-3.5">
                                <div class="font-semibold text-slate-800 group-hover:text-primary transition-colors text-sm">
                                    {{ $product->name }}
                                </div>
                                <div class="text-xs text-slate-400">
                                    {{ $product->slug }}
                                </div>
                            </td>

                            <td class="px-4 py-3.5 text-sm">
                                <div class="font-medium text-slate-700">
                                    {{ $product->category->name ?? 'N/A' }}
                                </div>
                                @if($product->subCategory)
                                    <div class="text-xs text-slate-400">
                                        {{ $product->subCategory->name }}
                                    </div>
                                @endif
                            </td>

                            <td class="px-4 py-3.5 font-semibold text-slate-800 text-sm">
                                ${{ number_format($product->price, 2) }}
                            </td>

                            <td class="px-4 py-3.5 text-sm">
                                @if($product->sale_price)
                                    <span class="font-semibold text-emerald-600">${{ number_format($product->sale_price, 2) }}</span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>

                            <td class="px-4 py-3.5">
                                <span class="bg-slate-100 text-slate-600 px-2.5 py-1 rounded-lg text-xs font-mono font-medium border border-slate-200">
                                    {{ $product->sku }}
                                </span>
                            </td>

                            <td class="px-4 py-3.5">
                                @if($product->stock > 10)
                                    <span class="px-2.5 py-1 text-xs font-semibold bg-emerald-50 text-emerald-700 rounded-full border border-emerald-100">
                                        {{ $product->stock }} in stock
                                    </span>
                                @elseif($product->stock > 0)
                                    <span class="px-2.5 py-1 text-xs font-semibold bg-amber-50 text-amber-700 rounded-full border border-amber-100">
                                        {{ $product->stock }} left
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 text-xs font-semibold bg-rose-50 text-rose-700 rounded-full border border-rose-100">
                                        Out of Stock
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-3.5">
                                @if($product->status == 1 || $product->status == 'active')
                                    <span class="px-2.5 py-1 text-xs font-semibold bg-emerald-50 text-emerald-700 rounded-full border border-emerald-100 inline-flex items-center gap-1">
                                        <i class="fas fa-circle text-[8px] text-emerald-500"></i> Active
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 text-xs font-semibold bg-slate-100 text-slate-600 rounded-full border border-slate-200 inline-flex items-center gap-1">
                                        <i class="fas fa-circle text-[8px] text-slate-400"></i> Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-3.5 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.edit.product', $product->id) }}"
                                        class="w-8 h-8 flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors border border-blue-100 shadow-xs" title="Edit Product">
                                        <i class="fas fa-edit text-xs"></i>
                                    </a>

                                    <form action="{{ route('admin.delete.product', $product->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this product?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="w-8 h-8 flex items-center justify-center rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 transition-colors border border-rose-100 shadow-xs" title="Delete Product">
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
