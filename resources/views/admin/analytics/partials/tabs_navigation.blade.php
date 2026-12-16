<!-- PERFORMANCE NAVIGATION TABS -->
<div class="bg-white rounded-2xl shadow-card border border-slate-100 p-6">
    
    <!-- Tab Buttons -->
    <div class="flex items-center gap-2 border-b border-slate-100 pb-4 mb-6 overflow-x-auto" id="perfTabs">
        <button onclick="switchTab('locationPerfTab')" id="btn-locationPerfTab"
                class="tab-btn px-5 py-2.5 rounded-xl text-sm font-bold transition-all inline-flex items-center gap-2 bg-primary text-white shadow-sm">
            <i class="fas fa-map-marked-alt"></i> State & Location Performance
        </button>
        <button onclick="switchTab('productPerfTab')" id="btn-productPerfTab"
                class="tab-btn px-5 py-2.5 rounded-xl text-sm font-semibold transition-all inline-flex items-center gap-2 text-slate-600 bg-slate-100 hover:bg-slate-200">
            <i class="fas fa-box"></i> Product Performance
        </button>
        <button onclick="switchTab('categoryPerfTab')" id="btn-categoryPerfTab"
                class="tab-btn px-5 py-2.5 rounded-xl text-sm font-semibold transition-all inline-flex items-center gap-2 text-slate-600 bg-slate-100 hover:bg-slate-200">
            <i class="fas fa-folder"></i> Category Performance
        </button>
        <button onclick="switchTab('subCategoryPerfTab')" id="btn-subCategoryPerfTab"
                class="tab-btn px-5 py-2.5 rounded-xl text-sm font-semibold transition-all inline-flex items-center gap-2 text-slate-600 bg-slate-100 hover:bg-slate-200">
            <i class="fas fa-sitemap"></i> Subcategory Performance
        </button>
        <button onclick="switchTab('skuPerfTab')" id="btn-skuPerfTab"
                class="tab-btn px-5 py-2.5 rounded-xl text-sm font-semibold transition-all inline-flex items-center gap-2 text-slate-600 bg-slate-100 hover:bg-slate-200">
            <i class="fas fa-barcode"></i> SKU Performance
        </button>
    </div>

    <!-- TAB 1: STATE & LOCATION PERFORMANCE TABLE -->
    <div id="locationPerfTab" class="tab-content">
        <div class="overflow-x-auto">
            <table class="data-table w-full text-sm text-left text-slate-600" id="statePerfTable">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-slate-700 uppercase text-xs font-semibold tracking-wider">
                        <th class="px-4 py-3.5" width="40">#</th>
                        <th class="px-4 py-3.5">State / Region</th>
                        <th class="px-4 py-3.5">Country</th>
                        <th class="px-4 py-3.5">Registered Users (Traffic)</th>
                        <th class="px-4 py-3.5">Total Orders</th>
                        <th class="px-4 py-3.5">Avg Order Value</th>
                        <th class="px-4 py-3.5">Total Sales Revenue</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($statePerformance as $index => $state)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-4 py-3.5 text-xs text-slate-400 font-semibold">{{ $index + 1 }}</td>
                            <td class="px-4 py-3.5 font-bold text-slate-800 text-sm">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center text-xs font-bold">
                                        <i class="fas fa-map-pin"></i>
                                    </div>
                                    {{ $state->state }}
                                    @if($index == 0)
                                        <span class="px-2 py-0.5 text-[10px] font-extrabold bg-amber-100 text-amber-800 rounded-full border border-amber-200 uppercase">Top State</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3.5 font-medium text-slate-600 text-sm">
                                {{ $state->country }}
                            </td>
                            <td class="px-4 py-3.5 font-bold text-slate-800 text-sm">
                                {{ number_format($state->total_registered_users) }} users
                            </td>
                            <td class="px-4 py-3.5 font-bold text-slate-800 text-sm">
                                {{ number_format($state->total_orders) }} orders
                            </td>
                            <td class="px-4 py-3.5 font-semibold text-slate-700 text-sm">
                                ${{ number_format($state->avg_order_value, 2) }}
                            </td>
                            <td class="px-4 py-3.5 font-bold text-emerald-600 text-sm">
                                ${{ number_format($state->total_revenue, 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 2: PRODUCT PERFORMANCE TABLE -->
    <div id="productPerfTab" class="tab-content hidden">
        <div class="overflow-x-auto">
            <table class="data-table w-full text-sm text-left text-slate-600" id="productPerfTable">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-slate-700 uppercase text-xs font-semibold tracking-wider">
                        <th class="px-4 py-3.5" width="40">#</th>
                        <th class="px-4 py-3.5" width="60">Image</th>
                        <th class="px-4 py-3.5">Product Name</th>
                        <th class="px-4 py-3.5">Category</th>
                        <th class="px-4 py-3.5">SKU</th>
                        <th class="px-4 py-3.5">Units Sold</th>
                        <th class="px-4 py-3.5">Orders</th>
                        <th class="px-4 py-3.5">Stock Status</th>
                        <th class="px-4 py-3.5">Total Revenue</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($productPerformance as $index => $prod)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-4 py-3.5 text-xs text-slate-400 font-semibold">{{ $index + 1 }}</td>
                            <td class="px-4 py-3.5">
                                <img src="{{ $prod->thumbnail ? asset($prod->thumbnail) : asset('images/no-image.png') }}"
                                     alt="{{ $prod->name }}" class="w-10 h-10 object-cover rounded-lg border border-slate-200 shadow-xs">
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-bold text-slate-800 text-sm">{{ $prod->name }}</div>
                                <div class="text-xs text-slate-400">Avg. Price: ${{ number_format($prod->avg_selling_price, 2) }}</div>
                            </td>
                            <td class="px-4 py-3.5 font-medium text-slate-600 text-sm">
                                {{ $prod->category_name ?? 'Uncategorized' }}
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="bg-slate-100 text-slate-700 px-2.5 py-1 rounded-lg text-xs font-mono font-medium border border-slate-200">
                                    {{ $prod->sku }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 font-bold text-slate-800 text-sm">
                                {{ number_format($prod->total_units_sold) }} pcs
                            </td>
                            <td class="px-4 py-3.5 font-medium text-slate-600 text-sm">
                                {{ number_format($prod->total_orders) }} orders
                            </td>
                            <td class="px-4 py-3.5">
                                @if($prod->stock > 10)
                                    <span class="px-2.5 py-1 text-xs font-semibold bg-emerald-50 text-emerald-700 rounded-full border border-emerald-100">
                                        {{ $prod->stock }} in stock
                                    </span>
                                @elseif($prod->stock > 0)
                                    <span class="px-2.5 py-1 text-xs font-semibold bg-amber-50 text-amber-700 rounded-full border border-amber-100">
                                        Low: {{ $prod->stock }} left
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 text-xs font-semibold bg-rose-50 text-rose-700 rounded-full border border-rose-100">
                                        Out of Stock
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 font-bold text-primary text-sm">
                                ${{ number_format($prod->total_revenue, 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 3: CATEGORY PERFORMANCE TABLE -->
    <div id="categoryPerfTab" class="tab-content hidden">
        <div class="overflow-x-auto">
            <table class="data-table w-full text-sm text-left text-slate-600" id="categoryPerfTable">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-slate-700 uppercase text-xs font-semibold tracking-wider">
                        <th class="px-4 py-3.5" width="40">#</th>
                        <th class="px-4 py-3.5">Category Name</th>
                        <th class="px-4 py-3.5">Catalog Products</th>
                        <th class="px-4 py-3.5">Units Sold</th>
                        <th class="px-4 py-3.5">Revenue Share</th>
                        <th class="px-4 py-3.5">Total Revenue</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($categoryPerformance as $index => $cat)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-4 py-3.5 text-xs text-slate-400 font-semibold">{{ $index + 1 }}</td>
                            <td class="px-4 py-3.5 font-bold text-slate-800 text-sm">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center text-xs font-bold">
                                        <i class="fas fa-folder"></i>
                                    </div>
                                    {{ $cat->name }}
                                </div>
                            </td>
                            <td class="px-4 py-3.5 font-medium text-slate-600 text-sm">
                                {{ $cat->product_count }} products
                            </td>
                            <td class="px-4 py-3.5 font-bold text-slate-800 text-sm">
                                {{ number_format($cat->total_units_sold) }} pcs
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-24 bg-slate-100 h-2.5 rounded-full overflow-hidden">
                                        <div class="bg-primary h-full rounded-full" style="width: {{ $cat->share_percentage }}%"></div>
                                    </div>
                                    <span class="text-xs font-bold text-slate-700">{{ $cat->share_percentage }}%</span>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 font-bold text-primary text-sm">
                                ${{ number_format($cat->total_revenue, 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 4: SUBCATEGORY PERFORMANCE TABLE -->
    <div id="subCategoryPerfTab" class="tab-content hidden">
        <div class="overflow-x-auto">
            <table class="data-table w-full text-sm text-left text-slate-600" id="subCategoryPerfTable">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-slate-700 uppercase text-xs font-semibold tracking-wider">
                        <th class="px-4 py-3.5" width="40">#</th>
                        <th class="px-4 py-3.5">Subcategory Name</th>
                        <th class="px-4 py-3.5">Parent Category</th>
                        <th class="px-4 py-3.5">Product Count</th>
                        <th class="px-4 py-3.5">Units Sold</th>
                        <th class="px-4 py-3.5">Total Revenue</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($subcategoryPerformance as $index => $subCat)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-4 py-3.5 text-xs text-slate-400 font-semibold">{{ $index + 1 }}</td>
                            <td class="px-4 py-3.5 font-bold text-slate-800 text-sm">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-xs font-bold">
                                        <i class="fas fa-sitemap"></i>
                                    </div>
                                    {{ $subCat->subcategory_name }}
                                </div>
                            </td>
                            <td class="px-4 py-3.5 font-medium text-slate-600 text-sm">
                                {{ $subCat->category_name }}
                            </td>
                            <td class="px-4 py-3.5 font-medium text-slate-600 text-sm">
                                {{ $subCat->product_count }} products
                            </td>
                            <td class="px-4 py-3.5 font-bold text-slate-800 text-sm">
                                {{ number_format($subCat->total_units_sold) }} pcs
                            </td>
                            <td class="px-4 py-3.5 font-bold text-primary text-sm">
                                ${{ number_format($subCat->total_revenue, 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 5: SKU PERFORMANCE TABLE -->
    <div id="skuPerfTab" class="tab-content hidden">
        <div class="overflow-x-auto">
            <table class="data-table w-full text-sm text-left text-slate-600" id="skuPerfTable">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-slate-700 uppercase text-xs font-semibold tracking-wider">
                        <th class="px-4 py-3.5">SKU Code</th>
                        <th class="px-4 py-3.5">Product Name</th>
                        <th class="px-4 py-3.5">Category</th>
                        <th class="px-4 py-3.5">Unit Price</th>
                        <th class="px-4 py-3.5">Stock Level</th>
                        <th class="px-4 py-3.5">Velocity</th>
                        <th class="px-4 py-3.5">Total Revenue</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($skuPerformance as $skuItem)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-4 py-3.5">
                                <span class="bg-slate-100 text-slate-800 px-3 py-1 rounded-lg text-xs font-mono font-bold border border-slate-200">
                                    {{ $skuItem->sku }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 font-bold text-slate-800 text-sm">
                                {{ $skuItem->product_name }}
                            </td>
                            <td class="px-4 py-3.5 font-medium text-slate-600 text-sm">
                                {{ $skuItem->category_name ?? 'N/A' }}
                            </td>
                            <td class="px-4 py-3.5 font-semibold text-slate-800 text-sm">
                                ${{ number_format($skuItem->price, 2) }}
                            </td>
                            <td class="px-4 py-3.5">
                                @if($skuItem->stock > 10)
                                    <span class="px-2.5 py-1 text-xs font-semibold bg-emerald-50 text-emerald-700 rounded-full border border-emerald-100">
                                        {{ $skuItem->stock }} units
                                    </span>
                                @elseif($skuItem->stock > 0)
                                    <span class="px-2.5 py-1 text-xs font-semibold bg-amber-50 text-amber-700 rounded-full border border-amber-100">
                                        Low: {{ $skuItem->stock }}
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 text-xs font-semibold bg-rose-50 text-rose-700 rounded-full border border-rose-100">
                                        Stockout
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 font-bold text-slate-800 text-sm">
                                {{ number_format($skuItem->units_sold) }} sold
                            </td>
                            <td class="px-4 py-3.5 font-bold text-primary text-sm">
                                ${{ number_format($skuItem->revenue, 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
