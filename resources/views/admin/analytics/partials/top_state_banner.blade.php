<!-- HIGHEST PERFORMING STATE BANNER -->
@if(isset($topPerformingState) && $topPerformingState)
<div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 text-white rounded-2xl p-6 shadow-card mb-6 border border-slate-800 relative overflow-hidden">
    <div class="absolute -right-10 -bottom-10 opacity-10 text-white pointer-events-none text-9xl">
        <i class="fas fa-map-marked-alt"></i>
    </div>
    <div class="flex items-center justify-between flex-wrap gap-6 relative z-10">
        <div class="flex items-center gap-5">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-amber-400 to-amber-600 text-slate-950 flex items-center justify-center font-black text-2xl shadow-lg">
                <i class="fas fa-crown"></i>
            </div>
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-amber-400/20 border border-amber-400/40 text-amber-300 rounded-full text-xs font-bold uppercase tracking-wider mb-1">
                    <i class="fas fa-star text-[10px]"></i> #1 Highest Performing State
                </div>
                <h2 class="text-2xl font-black text-white flex items-center gap-3">
                    {{ $topPerformingState->state }}
                    <span class="text-sm font-semibold text-slate-300 font-mono">({{ $topPerformingState->country }})</span>
                </h2>
                <p class="text-xs text-slate-400 mt-1">Leading region driving sales revenue and active user engagement</p>
            </div>
        </div>

        <div class="flex items-center gap-8 bg-slate-800/60 backdrop-blur-md px-6 py-3.5 rounded-xl border border-slate-700/50">
            <div>
                <span class="text-xs font-semibold text-slate-400 block uppercase tracking-wider">State Sales Revenue</span>
                <span class="text-xl font-bold text-emerald-400">${{ number_format($topPerformingState->total_revenue, 2) }}</span>
            </div>
            <div class="w-px h-8 bg-slate-700"></div>
            <div>
                <span class="text-xs font-semibold text-slate-400 block uppercase tracking-wider">Total Orders</span>
                <span class="text-xl font-bold text-amber-300">{{ number_format($topPerformingState->total_orders) }} orders</span>
            </div>
            <div class="w-px h-8 bg-slate-700"></div>
            <div>
                <span class="text-xs font-semibold text-slate-400 block uppercase tracking-wider">Registered Traffic</span>
                <span class="text-xl font-bold text-indigo-300">{{ number_format($topPerformingState->total_registered_users) }} users</span>
            </div>
        </div>
    </div>
</div>
@endif
