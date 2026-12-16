<!-- VISUAL CHARTS ROW -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <!-- Top States Revenue Bar Chart -->
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-card border border-slate-100 p-6">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                    <i class="fas fa-map-marker-alt text-rose-500"></i> Top Performing States & Regions
                </h3>
                <p class="text-xs text-slate-400">Revenue contribution by state / province</p>
            </div>
        </div>
        <div id="topStatesChart" class="w-full min-h-[280px]"></div>
    </div>

    <!-- Country / Worldwide Share Donut Chart -->
    <div class="bg-white rounded-2xl shadow-card border border-slate-100 p-6">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                    <i class="fas fa-globe text-indigo-500"></i> Worldwide Country Share
                </h3>
                <p class="text-xs text-slate-400">Domestic vs International sales breakdown</p>
            </div>
        </div>
        <div id="countryShareChart" class="w-full min-h-[280px]"></div>
    </div>
</div>
