<!-- SUMMARY METRICS CARDS -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl shadow-card border border-slate-100 p-5 flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Gross Sales Revenue</p>
            <p class="text-2xl font-bold text-slate-800 mt-1">${{ number_format($totalRevenue, 2) }}</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-lg">
            <i class="fas fa-dollar-sign"></i>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-card border border-slate-100 p-5 flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Units Sold</p>
            <p class="text-2xl font-bold text-indigo-600 mt-1">{{ number_format($totalUnitsSold) }}</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-lg">
            <i class="fas fa-shopping-cart"></i>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-card border border-slate-100 p-5 flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Active Products</p>
            <p class="text-2xl font-bold text-blue-600 mt-1">{{ number_format($totalActiveProducts) }}</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-lg">
            <i class="fas fa-boxes"></i>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-card border border-slate-100 p-5 flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Active Categories</p>
            <p class="text-2xl font-bold text-purple-600 mt-1">{{ number_format($totalCategories) }}</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold text-lg">
            <i class="fas fa-tags"></i>
        </div>
    </div>
</div>
