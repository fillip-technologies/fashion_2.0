<section class="scroll-glass bg-black sticky top-14 md:top-[6.9375rem] z-20 transition-all duration-300">

    <div class="w-full">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <nav
                class="flex items-center justify-start sm:justify-center
             gap-6 sm:gap-20
             text-[0.8125rem] sm:text-[0.875rem]
             text-white
             overflow-x-auto sm:overflow-visible
             whitespace-nowrap
             pb-6 pt-6 sm:pt-8
             scrollbar-hide">

                <a href="{{ route('user.account') }}" class="relative text-white flex-shrink-0">
                    Account in perspective
                    <span class="absolute left-0 -bottom-6 w-full h-1 bg-tertiary rounded"></span>
                </a>

                <a href="{{ route('user.profile') }}" class="opacity-70 hover:opacity-100 flex-shrink-0">
                    My Profile
                </a>

                <a href="{{ route('user.wishlist') }}" class="opacity-70 hover:opacity-100 flex-shrink-0">
                    My Wishlist
                </a>

                <a href="{{ route('user.orders') }}" class="opacity-70 hover:opacity-100 flex-shrink-0">
                    My Orders
                </a>

                <a href="{{ route('user.addressbook') }}" class="opacity-70 hover:opacity-100 flex-shrink-0">
                    My Addressbook
                </a>

            </nav>
        </div>
    </div>
</section>

<div class="w-full relative ">
    <img src="assets/images/Leaf.png" alt="background" class="w-full h-full" />

    <img src="assets/SVG/Profile page.svg"
        class="w-4/12 hidden md:block h-auto absolute top-1/2 mt-10 left-1/2 transform -translate-x-1/2 -translate-y-1/2" />
</div>

<div class="bg-white border-x-[1rem] border-secondary text-black">

    <section class="bg-white text-black pt-5 md:pt-20">
        <div class="flex flex-col items-center py-16 md:py-24">
            <h1 class="text-[0.9375rem] text-black uppercase" style="font-weight: 600">
                Ongoing Orders
            </h1>
            <div class="w-full max-w-7xl mt-16 md:mt-24 px-6">
                <div class="bg-background rounded h-40 flex items-center">
                    <p class="text-[0.875rem] pl-10" style="font-weight: 400">
                        There are no current orders.
                    </p>
                </div>
            </div>
        </div>
    </section>


    <section class="w-full pt-5 md:pt-14 pb-48 bg-white hidden md:block">

        <div class="flex justify-center items-center gap-6 text-[0.9375rem] mb-32">
            <span class="uppercase font-semibold">My Last Order</span>
            <span class="h-7 w-0.5 bg-secondary"></span>
            <a href="/orderhistory" class="italic font-light cursor-pointer">My order history</a>
        </div>

        <div class="max-w-7xl mx-auto px-6">

            <div
                class="grid grid-cols-[160px_160px_160px_120px_1fr_120px_120px]
             items-center text-[1.125rem] text-black border-b-2 border-border">
                <div class="border-r-2 border-border text-white py-1.5">Dummy</div>
                <div class="text-center border-r-2 border-border py-1.5">Order number</div>
                <div class="text-center border-r-2 border-border py-1.5">Order date</div>
                <div class="text-center border-r-2 border-border py-1.5">QTY.</div>
                <div class="text-center border-r-2 border-border py-1.5">Product name</div>
                <div class="text-center border-r-2 border-border py-1.5">Code</div>
                <div class="text-center border-r-2 border-border py-1.5">Total</div>
            </div>

            @foreach($orders as $ord)
                @php
                    $firstItem = $ord->orderItems->first();
                    $product = $firstItem ? $firstItem->product : null;
                @endphp
                <div class="grid grid-cols-[160px_160px_160px_120px_1fr_120px_120px]
                 items-center pt-12 text-[0.875rem] text-black"
                    style="font-weight: 300">

                    <div class="relative flex justify-center px-7 py-5 bg-background">
                        <span class="absolute left-0 top-1/2 h-10 w-0.5 -translate-y-1/2 bg-border"></span>
                        <span class="absolute right-0 top-1/2 h-10 w-px -translate-y-1/2 bg-border"></span>

                        <img src="{{ $product && $product->thumbnail ? asset($product->thumbnail) : asset('assets/images/order.jpg') }}" alt="Product" class="object-contain" />
                    </div>

                    <div class="text-center border-r-2 border-border py-2">{{ $ord->order_number }}</div>
                    <div class="text-center border-r-2 border-border py-2">{{ $ord->created_at ? $ord->created_at->format('d/m/Y') : 'N/A' }}</div>
                    <div class="text-center border-r-2 border-border py-2">{{ $ord->orderItems->sum('quantity') }}</div>
                    <div class="text-center border-r-2 border-border py-2">{{ $product ? $product->name : 'Purchased Items' }}</div>
                    <div class="text-center border-r-2 border-border py-2">{{ $product ? ($product->sku ?? 'N/A') : 'N/A' }}</div>
                    <div class="text-center border-r-2 border-border py-2">${{ number_format($ord->total_amount, 2) }}</div>
                </div>

                <div class="flex justify-end space-x-5 text-[0.75rem] -mt-8" style="font-weight: 200">
                    <a href="#" class="underline">Download invoice</a>
                    <a href="#" class="underline">View details</a>
                </div>
            @endforeach

        </div>
    </section>


    <!-- MOBILE ONLY -->
    <section class="md:hidden w-full px-4 pt-10 pb-24 bg-white">

        <!-- Tabs -->
        <div class="flex justify-center items-center gap-4 text-sm mb-10">
            <span class="uppercase font-semibold">My Last Order</span>
            <span class="h-5 w-px bg-secondary"></span>
            <a href="/orderhistory" class="italic font-light text-gray-500 cursor-pointer">My order history</a>
        </div>

        @foreach($orders as $ord)
            @php
                $firstItem = $ord->orderItems->first();
                $product = $firstItem ? $firstItem->product : null;
            @endphp
            <!-- Order Card -->
            <div class="rounded-2xl border border-border p-4 space-y-4">

                <!-- Top -->
                <div class="flex gap-4">
                    <img src="{{ $product && $product->thumbnail ? asset($product->thumbnail) : asset('assets/images/order.jpg') }}" alt="Product"
                        class="w-20 h-24 object-contain bg-gray-50 rounded-lg" />

                    <div class="flex-1">
                        <p class="text-sm font-medium">{{ $product ? $product->name : 'Order Item' }}</p>
                        <p class="text-xs text-gray-500 mt-1">Code: {{ $product ? ($product->sku ?? 'N/A') : 'N/A' }}</p>
                        <p class="text-xs text-gray-500">Order No: {{ $ord->order_number }}</p>
                    </div>
                </div>

                <!-- Divider -->
                <div class="h-px bg-border"></div>

                <!-- Meta Info -->
                <div class="grid grid-cols-3 text-center text-xs">
                    <div>
                        <p class="text-gray-500">Date</p>
                        <p class="font-medium">{{ $ord->created_at ? $ord->created_at->format('d/m/Y') : 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Qty</p>
                        <p class="font-medium">{{ $ord->orderItems->sum('quantity') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Total</p>
                        <p class="font-semibold">${{ number_format($ord->total_amount, 2) }}</p>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex justify-between pt-2 text-xs">
                    <a href="#" class="underline">Download invoice</a>
                    <a href="#" class="underline">View details</a>
                </div>

            </div>
        @endforeach

    </section>

</div>