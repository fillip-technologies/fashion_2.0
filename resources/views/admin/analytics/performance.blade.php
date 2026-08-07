@extends('admin.include.layout')

@section('content')
<div class="performance-monitor-container w-full">

    <!-- 1. Page Header Partial -->
    @include('admin.analytics.partials.header')

    <!-- 2. Top Performing State Banner Partial -->
    @include('admin.analytics.partials.top_state_banner')

    <!-- 3. Summary Metric Cards Partial -->
    @include('admin.analytics.partials.summary_cards')

    <!-- 4. Visual ApexCharts Row Partial -->
    @include('admin.analytics.partials.visual_charts')

    <!-- 4.5 Page Views & Bounce Rate Analytics Row Partial -->
    @include('admin.analytics.partials.page_analytics')

    <!-- 5. Recent Traffic & Sales Locations Partial -->
    @include('admin.analytics.partials.recent_feeds')

    <!-- 6. Interactive DataTables Tabs Partial -->
    @include('admin.analytics.partials.tabs_navigation')

</div>

<!-- ApexCharts JS -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
    // Tab Switcher Function
    function switchTab(tabId) {
        document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('bg-primary', 'text-white', 'shadow-sm');
            btn.classList.add('text-slate-600', 'bg-slate-100', 'hover:bg-slate-200');
        });

        document.getElementById(tabId).classList.remove('hidden');
        const activeBtn = document.getElementById('btn-' + tabId);
        if (activeBtn) {
            activeBtn.classList.remove('text-slate-600', 'bg-slate-100', 'hover:bg-slate-200');
            activeBtn.classList.add('bg-primary', 'text-white', 'shadow-sm');
        }
    }

    // ApexCharts Rendering
    document.addEventListener("DOMContentLoaded", function () {
        // 1. Top Performing States Bar Chart
        const topStateNames = {!! json_encode($statePerformance->take(6)->pluck('state')) !!};
        const topStateRevenues = {!! json_encode($statePerformance->take(6)->pluck('total_revenue')) !!};

        const stateChartOptions = {
            series: [{
                name: 'State Sales ($)',
                data: topStateRevenues
            }],
            chart: {
                type: 'bar',
                height: 280,
                toolbar: { show: false }
            },
            plotOptions: {
                bar: {
                    horizontal: true,
                    borderRadius: 8,
                    barHeight: '55%'
                }
            },
            colors: ['#3b82f6'],
            dataLabels: {
                enabled: true,
                formatter: function (val) {
                    return "$" + Number(val).toLocaleString();
                },
                style: { fontSize: '11px', colors: ['#ffffff'] }
            },
            xaxis: {
                categories: topStateNames,
                labels: {
                    formatter: function (val) {
                        return "$" + (val / 1000).toFixed(0) + "k";
                    }
                }
            },
            grid: { borderColor: '#f1f5f9' }
        };

        const stateChart = new ApexCharts(document.querySelector("#topStatesChart"), stateChartOptions);
        stateChart.render();

        // 2. Country / Worldwide Share Donut Chart
        const countryNames = {!! json_encode($countryPerformance->pluck('country')) !!};
        const countryRevenues = {!! json_encode($countryPerformance->pluck('total_revenue')) !!};

        const countryChartOptions = {
            series: countryRevenues.map(r => Number(r)),
            labels: countryNames,
            chart: {
                type: 'donut',
                height: 280
            },
            colors: ['#4f46e5', '#10b981', '#f59e0b', '#8b5cf6', '#e73c7e', '#06b6d4'],
            legend: {
                position: 'bottom',
                fontSize: '12px'
            },
            dataLabels: { enabled: true }
        };

        const countryChart = new ApexCharts(document.querySelector("#countryShareChart"), countryChartOptions);
        countryChart.render();
    });
</script>

@push('styles')
    <style>
        .dataTables_wrapper { padding-top: 10px; }
        .dataTables_length { margin-bottom: 14px; color: #475569; font-size: 14px; font-weight: 500; }
        .dataTables_length select { padding: 6px 12px; border-radius: 10px; border: 1.5px solid #cbd5e1; outline: none; margin: 0 8px; font-size: 14px; background-color: #f8fafc; }
        .dataTables_filter { margin-bottom: 14px; color: #475569; font-size: 14px; font-weight: 500; }
        .dataTables_filter input { padding: 6px 14px; border-radius: 10px; border: 1.5px solid #cbd5e1; outline: none; margin-left: 8px; font-size: 14px; background-color: #f8fafc; min-width: 220px; }
        .dataTables_filter input:focus { border-color: theme('colors.primary', #3E3E40); background-color: white; box-shadow: 0 0 0 3px rgba(62, 62, 64, 0.12); }
        .dataTables_info { font-size: 13px; color: #64748b; font-weight: 500; padding-top: 14px !important; }
        .dataTables_paginate { padding-top: 14px !important; }
        .dataTables_wrapper .dataTables_paginate .paginate_button { padding: 5px 12px !important; border-radius: 8px !important; border: 1px solid #e2e8f0 !important; font-size: 13px !important; font-weight: 600 !important; color: #475569 !important; background: white !important; margin-left: 4px !important; transition: all 0.2s ease !important; }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover { background: #f1f5f9 !important; color: #0f172a !important; border-color: #cbd5e1 !important; }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current, .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover { background: #f1f5f9 !important; color: #0f172a !important; border-color: #cbd5e1 !important; font-weight: 700 !important; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.06) !important; }
    </style>
@endpush
@endsection
