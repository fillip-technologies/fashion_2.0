@extends('admin.include.layout')
@section('title', 'Dashboard')
@section('content')

    <!-- Welcome Section -->
    <div class="mb-8">
        <div class="bg-gradient-to-r from-primary/10 via-primary/5 to-transparent rounded-2xl p-6 border border-primary/20">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-dark">Welcome back, Admin! 👋</h1>
                    <p class="text-gray-500 mt-1">Here's what's happening with your store performance today.</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('admin.product.index') }}"
                        class="px-4 py-2 bg-white border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 hover:border-primary/30 transition-all duration-200">
                        <i class="fas fa-download mr-2 text-gray-400"></i>Export Report
                    </a>
                    <a href="{{ route('admin.product.create') }}"
                        class="px-4 py-2 bg-primary text-white rounded-xl text-sm font-medium hover:bg-primaryDark shadow-sm hover:shadow-md transition-all duration-200 inline-flex items-center">
                        <i class="fas fa-plus mr-2"></i>Add New Product
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Revenue Card -->
        <div
            class="group stat-card bg-white rounded-2xl shadow-card p-6 border border-gray-100 hover:shadow-hover transition-all duration-300">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Lifetime Revenue</p>
                    <h3 class="text-3xl font-bold text-dark mt-2">${{ number_format($totalRevenue ?? 0, 2) }}</h3>
                </div>
                <div
                    class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500/15 to-emerald-500/5 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-dollar-sign text-emerald-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2">
                <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full">
                    <i class="fas fa-arrow-up text-xs mr-1"></i> Gross Revenue
                </span>
            </div>
        </div>

        <!-- Active Orders Card -->
        <div
            class="group stat-card bg-white rounded-2xl shadow-card p-6 border border-gray-100 hover:shadow-hover transition-all duration-300">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Active Orders</p>
                    <h3 class="text-3xl font-bold text-dark mt-2">{{ $activeOrdersCount ?? App\Models\Order::where('status', '!=', 'cancelled')->count() }}</h3>
                </div>
                <div
                    class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-500/15 to-blue-500/5 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-shopping-bag text-blue-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2">
                <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-2 py-1 rounded-full">
                    <i class="fas fa-clock text-xs mr-1"></i> Processing & Delivered
                </span>
            </div>
        </div>

        <!-- Total Products Card -->
        <div
            class="group stat-card bg-white rounded-2xl shadow-card p-6 border border-gray-100 hover:shadow-hover transition-all duration-300">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Products</p>
                    <h3 class="text-3xl font-bold text-dark mt-2">{{ $totalProductsCount ?? App\Models\Product::count() }}</h3>
                </div>
                <div
                    class="w-12 h-12 rounded-xl bg-gradient-to-br from-purple-500/15 to-purple-500/5 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-box text-purple-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2">
                <span class="text-xs font-semibold text-purple-600 bg-purple-50 px-2 py-1 rounded-full">
                    <i class="fas fa-store text-xs mr-1"></i> Catalog Items
                </span>
            </div>
        </div>

        <!-- Total Orders Card -->
        <div
            class="group stat-card bg-white rounded-2xl shadow-card p-6 border border-gray-100 hover:shadow-hover transition-all duration-300">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Orders</p>
                    <h3 class="text-3xl font-bold text-dark mt-2">{{ $totalOrdersCount ?? App\Models\Order::count() }}</h3>
                </div>
                <div
                    class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-500/15 to-amber-500/5 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-shopping-cart text-amber-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center gap-2">
                <span class="text-xs font-semibold text-amber-600 bg-amber-50 px-2 py-1 rounded-full">
                    <i class="fas fa-chart-line text-xs mr-1"></i> Lifetime Volume
                </span>
            </div>
        </div>
    </div>

    <!-- Live Revenue Overview Chart -->
    <div class="mb-8">
        <div class="bg-white rounded-2xl shadow-card border border-gray-100 p-6 hover:shadow-hover transition-all duration-300">
            <div class="flex justify-between items-center mb-6 flex-wrap gap-4">
                <div>
                    <h2 class="text-lg font-semibold text-dark flex items-center gap-2">
                        <i class="fas fa-chart-area text-primary"></i> Revenue Overview
                    </h2>
                    <p class="text-xs text-gray-400 mt-0.5">Monthly earnings & sales performance for {{ now()->year }}</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-right">
                        <span class="text-xs text-gray-400 block">Total Revenue</span>
                        <span class="text-base font-bold text-emerald-600">${{ number_format($totalRevenue ?? 0, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- ApexCharts Area Container -->
            <div id="revenueChart" class="w-full h-80"></div>
        </div>
    </div>

    <!-- ApexCharts CDN & Initialization Script -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const monthlyRevenueData = {!! $monthlyRevenueJson ?? '[0,0,0,0,0,0,0,0,0,0,0,0]' !!};
            const monthLabels = {!! $monthNamesJson ?? '["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"]' !!};

            const options = {
                chart: {
                    type: 'area',
                    height: 320,
                    toolbar: { show: false },
                    fontFamily: 'Inter, sans-serif'
                },
                series: [{
                    name: 'Monthly Revenue ($)',
                    data: monthlyRevenueData
                }],
                xaxis: {
                    categories: monthLabels,
                    labels: {
                        style: { colors: '#64748b', fontSize: '12px', fontWeight: 500 }
                    }
                },
                yaxis: {
                    labels: {
                        formatter: function (val) {
                            return "$" + Number(val).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                        },
                        style: { colors: '#64748b', fontSize: '12px', fontWeight: 500 }
                    }
                },
                colors: ['#e73c7e'],
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.45,
                        opacityTo: 0.05,
                        stops: [0, 90, 100]
                    }
                },
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', width: 3 },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return "$" + Number(val).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                        }
                    }
                },
                grid: {
                    borderColor: '#f1f5f9',
                    strokeDashArray: 4
                }
            };

            const chart = new ApexCharts(document.querySelector("#revenueChart"), options);
            chart.render();
        });
    </script>
@endsection

@push('styles')
    <style>
        .stat-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .stat-card:hover {
            transform: translateY(-2px);
        }

        .gradient-text {
            background: linear-gradient(135deg, #e73c7e 0%, #f59e0b 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        tbody tr {
            transition: background-color 0.2s ease;
        }
    </style>
@endpush
