<!-- RECENT TRAFFIC & RECENT SALES LOCATION FEEDS -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Recent Orders by Location -->
    <div class="bg-white rounded-2xl shadow-card border border-slate-100 p-6">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                    <i class="fas fa-shopping-bag text-primary"></i> Recent Order Locations (Sales Monitor)
                </h3>
                <p class="text-xs text-slate-400">Live order sales stream mapped to customer state & country</p>
            </div>
        </div>

        <div class="divide-y divide-slate-100">
            @foreach($recentOrdersLocation as $rOrder)
                <div class="py-3 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-primary/10 text-primary flex items-center justify-center font-bold text-xs">
                            <i class="fas fa-receipt"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-800">{{ $rOrder->order_number }}</p>
                            <p class="text-xs text-slate-400 flex items-center gap-1">
                                <i class="fas fa-map-pin text-[10px] text-slate-400"></i> {{ $rOrder->state }}, {{ $rOrder->country }}
                            </p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="text-sm font-bold text-slate-800 block">${{ number_format($rOrder->total_amount, 2) }}</span>
                        <span class="text-[10px] font-semibold text-slate-400">{{ \Carbon\Carbon::parse($rOrder->created_at)->diffForHumans() }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Recent Active User Activity Feed (Cart, Wishlist, Orders) -->
    <div class="bg-white rounded-2xl shadow-card border border-slate-100 p-6">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                    <i class="fas fa-bolt text-amber-500"></i> Recent Active User Monitor
                </h3>
                <p class="text-xs text-slate-400">Live customer engagement across Cart, Wishlist, and Checkout</p>
            </div>
        </div>

        <div class="divide-y divide-slate-100">
            @foreach($recentActiveUsers as $rUser)
                <div class="py-3 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 text-white font-bold text-xs flex items-center justify-center shadow-xs">
                            {{ strtoupper(substr($rUser->firstname ?? 'U', 0, 1)) }}
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-bold text-slate-800">{{ $rUser->firstname }} {{ $rUser->lastname }}</span>

                                <!-- Action Badge -->
                                @if($rUser->activity_type == 'Cart Addition')
                                    <span class="px-2 py-0.5 text-[10px] font-extrabold bg-blue-50 text-blue-700 border border-blue-100 rounded-full inline-flex items-center gap-1">
                                        <i class="fas fa-shopping-cart text-[8px]"></i> Added to Cart
                                    </span>
                                @elseif($rUser->activity_type == 'Wishlist Save')
                                    <span class="px-2 py-0.5 text-[10px] font-extrabold bg-rose-50 text-rose-700 border border-rose-100 rounded-full inline-flex items-center gap-1">
                                        <i class="fas fa-heart text-[8px]"></i> Wishlisted
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-100 rounded-full inline-flex items-center gap-1">
                                        <i class="fas fa-check-circle text-[8px]"></i> Placed Order
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-400 mt-0.5">
                                <span class="font-medium text-slate-600 truncate max-w-[180px] inline-block align-bottom">{{ $rUser->item_name }}</span>
                                • {{ $rUser->state ?? 'Domestic' }}, {{ $rUser->country ?? 'Worldwide' }}
                            </p>
                        </div>
                    </div>

                    <div class="text-right">
                        <span class="text-[10px] font-semibold text-slate-400 bg-slate-100 px-2 py-1 rounded-lg">
                            {{ \Carbon\Carbon::parse($rUser->activity_at)->diffForHumans() }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
