<section class="scroll-glass bg-black sticky top-14 md:top-[6.9375rem] z-20 transition-all duration-300">
    <div class="w-full">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <nav class="flex items-center justify-start sm:justify-center gap-6 sm:gap-20 text-[0.8125rem] sm:text-[0.875rem] text-white overflow-x-auto sm:overflow-visible whitespace-nowrap pb-6 pt-6 sm:pt-8 scrollbar-hide">

                <!-- Account overview -->
                <a href="{{ route('user.account') }}" class="relative flex-shrink-0 {{ request()->routeIs('user.account') || request()->is('user/aacount*') ? 'text-white font-medium' : 'opacity-70 hover:opacity-100' }}">
                    Account in perspective
                    @if(request()->routeIs('user.account') || request()->is('user/aacount*'))
                        <span class="absolute left-0 -bottom-6 w-full h-1 bg-tertiary rounded"></span>
                    @endif
                </a>

                <!-- Profile -->
                <a href="{{ route('user.profile') }}" class="relative flex-shrink-0 {{ request()->routeIs('user.profile') || request()->is('user/profile*') ? 'text-white font-medium' : 'opacity-70 hover:opacity-100' }}">
                    My Profile
                    @if(request()->routeIs('user.profile') || request()->is('user/profile*'))
                        <span class="absolute left-0 -bottom-6 w-full h-1 bg-tertiary rounded"></span>
                    @endif
                </a>

                <!-- Wishlist -->
                <a href="{{ route('user.wishlist') }}" class="relative flex-shrink-0 {{ request()->routeIs('user.wishlist') || request()->is('user/wishlist*') ? 'text-white font-medium' : 'opacity-70 hover:opacity-100' }}">
                    My Wishlist
                    @if(request()->routeIs('user.wishlist') || request()->is('user/wishlist*'))
                        <span class="absolute left-0 -bottom-6 w-full h-1 bg-tertiary rounded"></span>
                    @endif
                </a>

                <!-- Orders -->
                <a href="{{ route('user.orders') }}" class="relative flex-shrink-0 {{ request()->routeIs('user.orders') || request()->is('user/oreder*') || request()->is('orderhistory*') || request()->is('viewdetails*') ? 'text-white font-medium' : 'opacity-70 hover:opacity-100' }}">
                    My Orders
                    @if(request()->routeIs('user.orders') || request()->is('user/oreder*') || request()->is('orderhistory*') || request()->is('viewdetails*'))
                        <span class="absolute left-0 -bottom-6 w-full h-1 bg-tertiary rounded"></span>
                    @endif
                </a>

                <!-- Addressbook -->
                <a href="{{ route('user.addressbook') }}" class="relative flex-shrink-0 {{ request()->routeIs('user.addressbook') || request()->is('user/addressbook*') || request()->is('shippingaddress*') || request()->is('billingaddress*') ? 'text-white font-medium' : 'opacity-70 hover:opacity-100' }}">
                    My Addressbook
                    @if(request()->routeIs('user.addressbook') || request()->is('user/addressbook*') || request()->is('shippingaddress*') || request()->is('billingaddress*'))
                        <span class="absolute left-0 -bottom-6 w-full h-1 bg-tertiary rounded"></span>
                    @endif
                </a>

            </nav>
        </div>
    </div>
</section>
