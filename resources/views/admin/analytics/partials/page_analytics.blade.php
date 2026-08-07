<!-- PAGE ANALYTICS & SEO PERFORMANCE ROW -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

    <!-- 1. Pages Where Users Spend Most Time -->
    <div class="bg-white rounded-2xl shadow-card border border-slate-100 p-5 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i class="fas fa-stopwatch text-indigo-500"></i> Most Engagement (Time Spent)
                </h3>
                <span class="text-[11px] font-semibold px-2.5 py-0.5 bg-indigo-50 text-indigo-700 rounded-full">AVG. Duration</span>
            </div>

            <div class="space-y-3">
                @forelse($mostTimeSpentPages ?? [] as $page)
                    <div class="flex items-center justify-between text-xs p-2.5 rounded-xl bg-slate-50 border border-slate-100 hover:bg-slate-100/80 transition">
                        <div class="truncate max-w-[200px]">
                            <span class="font-mono font-bold text-slate-800 block truncate" title="{{ $page->url_path }}">{{ $page->url_path }}</span>
                        </div>
                        <span class="font-bold text-indigo-600 bg-white px-2 py-1 rounded-lg border border-slate-200 text-[11px]">
                            <i class="far fa-clock text-[9px] mr-1"></i>
                            @if($page->avg_duration_seconds >= 60)
                                {{ floor($page->avg_duration_seconds / 60) }}m {{ $page->avg_duration_seconds % 60 }}s
                            @else
                                {{ $page->avg_duration_seconds }}s
                            @endif
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-4">No time tracking data recorded yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- 2. Most Visited Pages -->
    <div class="bg-white rounded-2xl shadow-card border border-slate-100 p-5 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i class="fas fa-eye text-blue-500"></i> Most Visited Store Pages
                </h3>
                <span class="text-[11px] font-semibold px-2.5 py-0.5 bg-blue-50 text-blue-700 rounded-full">Total Views</span>
            </div>

            <div class="space-y-3">
                @forelse($topVisitedPages ?? [] as $page)
                    <div class="flex items-center justify-between text-xs p-2.5 rounded-xl bg-slate-50 border border-slate-100 hover:bg-slate-100/80 transition">
                        <div class="truncate max-w-[200px]">
                            <span class="font-mono font-bold text-slate-800 block truncate" title="{{ $page->url_path }}">{{ $page->url_path }}</span>
                        </div>
                        <span class="font-bold text-blue-600 bg-white px-2.5 py-1 rounded-lg border border-slate-200 text-[11px]">
                            {{ number_format($page->total_views) }} views
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-4">No page visits logged yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- 3. Pages With Highest Bounce Rate -->
    <div class="bg-white rounded-2xl shadow-card border border-slate-100 p-5 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                    <i class="fas fa-sign-out-alt text-rose-500"></i> Highest Bounce Rate Pages
                </h3>
                <span class="text-[11px] font-semibold px-2.5 py-0.5 bg-rose-50 text-rose-700 rounded-full">Bounce Rate %</span>
            </div>

            <div class="space-y-3">
                @forelse($highestBouncePages ?? [] as $page)
                    <div class="flex items-center justify-between text-xs p-2.5 rounded-xl bg-slate-50 border border-slate-100 hover:bg-slate-100/80 transition">
                        <div class="truncate max-w-[200px]">
                            <span class="font-mono font-bold text-slate-800 block truncate" title="{{ $page->url_path }}">{{ $page->url_path }}</span>
                        </div>
                        <span class="font-bold {{ $page->bounce_rate > 50 ? 'text-rose-600 bg-rose-50 border-rose-200' : 'text-emerald-600 bg-emerald-50 border-emerald-200' }} px-2.5 py-1 rounded-lg border text-[11px]">
                            {{ $page->bounce_rate }}%
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-4">No bounce rate data recorded yet.</p>
                @endforelse
            </div>
        </div>
    </div>

</div>
