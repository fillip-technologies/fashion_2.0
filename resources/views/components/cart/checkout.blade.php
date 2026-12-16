<header class="bg-background py-5">
    <div class="grid grid-cols-3 px-4 sm:px-14 h-40 items-center text-black">

        <div class="flex items-center space-x-2 text-[1.25rem] cursor-pointer" onclick="window.history.back()">
            {{-- <i class="fa-solid fa-chevron-left fa-sm text-[0.625rem]"></i> --}}
            <img src="{{ asset('assets/SVG/Back black icon.svg') }}" alt="Back" class="w-[6px] h-[10px]" />
            <span style="font-weight: 400">My Cart</span>
        </div>
        <div class="mx-auto">
            <div class="w-16 h-16 sm:w-36 sm:h-40 bg-purple-600 flex items-center justify-center">
                <span class="text-white text-xs sm:text-sm font-semibold">LOGO 1</span>
            </div>
        </div>
        <div>
            <p class="hidden">hidden</p>
        </div>

    </div>
</header>
<div class="h-px w-full bg-dash-dot"></div>

<div class="w-full bg-background sticky top-0 z-[999] border-b-8 border-secondary ">
    <div class="w-10/12 mx-auto py-10 bg-background">
        <div class="flex items-center md:grid md:grid-cols-12 md:items-center">
            <div class="flex items-center justify-center gap-3 md:col-span-3 md:flex-none">
                <span
                    class="w-6 h-6 flex items-center justify-center
                           border border-secondary rounded-full
                           text-[0.625rem]">
                    1
                </span>
                <p class="hidden md:block text-[0.875rem]">
                    Account &amp; shipping information
                </p>
                <i class="block md:hidden fa-solid fa-user text-[0.875rem]"></i>
            </div>
            <div class="flex-1 md:flex-none md:col-span-3">
                <div class="h-px bg-secondary w-full"></div>
            </div>
            <div class="flex items-center gap-3 md:col-span-2 md:flex-none justify-center">
                <span
                    class="w-6 h-6 flex items-center justify-center
                           border border-secondary rounded-full
                           text-[0.625rem] text-black/50">
                    2
                </span>
                <p class="hidden md:block text-[0.875rem] text-black/50">
                    Secure payment
                </p>
                <i class="block md:hidden fa-solid fa-lock text-[0.875rem] text-black/50"></i>
            </div>
            <div class="flex-1 md:flex-none md:col-span-2">
                <div class="h-px bg-secondary w-full"></div>
            </div>
            <div class="flex items-center gap-3 md:col-span-2 md:flex-none justify-end">
                <span
                    class="w-6 h-6 flex items-center justify-center
                           border border-secondary rounded-full
                           text-[0.625rem] text-black/50">
                    3
                </span>
                <p class="hidden md:block text-[0.875rem] text-black/50">
                    Order confirmation
                </p>
                <i class="block md:hidden fa-solid fa-check text-[0.875rem] text-black/50"></i>
            </div>
        </div>
    </div>
</div>


<div class="border-b-8 border-secondary bg-background">
    <div class="px-4 md:px-14 py-6 md:py-24 grid grid-cols-1 md:grid-cols-12 bg-background gap-4 md:gap-0">

        <div class="md:col-span-4 bg-white relative self-start">

            <div class="absolute top-0 left-0 h-full w-px bg-dash-dot-v"></div>

            <div class="absolute top-0 right-0 h-full w-px bg-dash-dot-v"></div>

            <div class="relative">
                <div class="w-full h-px bg-dash-dot"></div>
            </div>

            <div class="bg-white text-black">

                <div class="mx-auto ">


                    <div class="text-[0.875rem] uppercase px-5 py-6" style="font-weight: 600">
                        My Items - ({{ $myItems->count() }})
                    </div>

                    <div class="relative">
                        <div class="w-full h-px bg-dash-dot"></div>
                    </div>


                    <!-- ITEM 1 -->
                    @forelse ($myItems as $items)
                        <div class="flex gap-4 border-b  px-5 py-6">

                            <div class="w-20 h-20">
                                <img src="{{ asset($items->product->thumbnail ?? '') }}" class="w-full h-full" />
                            </div>

                            <div class="flex-1 text-right">
                                <p class="text-[0.75rem] font-medium">{{ $items->product->name }}</p>
                                <p class="text-[0.75rem]" style="font-weight: 300">
                                    ({{ $items->product->color }}, {{ $items->product->material_breakdown }})
                                </p>

                                <p class="text-[0.75rem] mt-2" style="font-weight: 300">Qty : {{ $items->quantity }}</p>

                                <p class="text-[0.75rem] mt-2" style="font-weight: 300">
                                    ₹{{ $items->price }}
                                </p>
                            </div>
                        </div>
                    @empty
                    @endforelse


                    {{-- <!-- ITEM 2 -->
                    <div class="flex gap-4 border-b  px-5 py-6">

                        <div class="w-20 h-20">
                            <img src="assets/images/products/one.png" class="w-full h-full" />
                        </div>

                        <div class="flex-1 text-right">
                            <p class="text-[0.75rem] font-medium">Product name</p>
                            <p class="text-[0.75rem]" style="font-weight: 300">
                                (Colour, in material name)
                            </p>

                            <p class="text-[0.75rem] mt-2" style="font-weight: 300">Qty : 1</p>

                            <p class="text-[0.75rem] mt-2" style="font-weight: 300">
                                ₹10,000.00
                            </p>
                        </div>
                    </div> --}}

                    <!-- PRICE SUMMARY -->
                    <div class="py-6 px-5 space-y-3 text-[0.875rem]" style="font-weight: 500">

                        <div class="flex justify-between">
                            <span>Subtotal</span>
                            <span>₹{{ number_format($totalPrice, 2) }}</span>
                        </div>

                        <div class="flex justify-between">
                            <span>Shipping (India)</span>
                            <span>₹{{ number_format($shipPrice, 2) }}</span>
                        </div>

                        <div class="flex justify-between font-medium">
                            <span>Total</span>
                            <span>₹{{ number_format($currentPrice, 2) }}</span>
                        </div>

                    </div>

                    <div class="relative">
                        <div class="w-full h-px bg-dash-dot"></div>
                    </div>

                    <p class="text-[0.875rem] px-5 py-6" style="font-weight: 400">
                        The packaging you receive.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 px-5 pb-6 pt-1">

                        <div class="flex gap-3">
                            <div class="w-20 h-20">
                                <img src="assets/images/category/first-photo.png" class="w-full h-full" />
                            </div>
                            <div style="font-weight: 400" class="space-y-2">
                                <p class="text-[0.75rem]" style="font-weight: 500">The Box</p>
                                <p class="text-[0.625rem] leading-tight">
                                    The contemporary<br />
                                    and ecological<br />
                                    packaging.
                                </p>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <div class="w-20 h-20">
                                <img src="assets/images/category/first-photo.png" class="w-full h-full" />
                            </div>
                            <div style="font-weight: 400" class="space-y-2">
                                <p class="text-[0.75rem]" style="font-weight: 500">The Dustbag</p>
                                <p class="text-[0.625rem] leading-tight">
                                    The contemporary<br />
                                    and ecological<br />
                                    packaging.
                                </p>
                            </div>
                        </div>

                    </div>

                    <div class="relative">
                        <div class="w-full h-px bg-dash-dot"></div>
                    </div>

                    <p class="text-[0.875rem] mb-3 underline underline-offset-1 decoration-secondary px-5 pt-6">
                        Your choices :</p>

                    <ul class="space-y-3 text-[0.625rem] px-5 pb-6 pt-1" style="font-weight: 400">
                        <li class="flex items-center gap-2">
                            <div class="w-1.5 h-1.5 bg-secondary"></div>
                            <span>We are sending you a shopping bag.</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <div class="w-1.5 h-1.5 bg-secondary"></div>
                            <span>We are sending you an empty envelop.</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <div class="w-1.5 h-1.5 bg-secondary"></div>
                            <span>The price on the bill will be hidden.</span>
                        </li>
                    </ul>

                    <div class="relative">
                        <div class="w-full h-px bg-dash-dot"></div>
                    </div>

                    <div class="py-10 bg-white"></div>


                </div>

            </div>

            <div class="relative">
                <div class="w-full h-px bg-dash-dot"></div>
            </div>

        </div>

        <div class="md:col-span-8 py-6 bg-white">
            <div class="w-10/12 mx-auto pt-12 pb-14">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-[1rem]" style="font-weight: 600">Account id :</p>
                    <p class="text-[0.875rem] text-green-600" style="font-weight: 600">Authenticated</p>
                </div>

                <div class="border border-gray-300 rounded-md px-6 md:px-14 py-5 mt-5">
                    <p class="text-[0.875rem] text-black py-7" style="font-weight: 400">
                        Your email -
                        <span class="ml-2"
                            style="font-weight: 300">{{ UserLogin() ? UserLogin()->email : 'Youremail' }}</span>
                    </p>
                </div>
            </div>

            <div class="bg-background h-10"></div>

            <div class="w-10/12 mx-auto pt-12 pb-14">

                <!-- Header -->
                <div class="flex items-center justify-between mb-2">
                    <p class="text-[1rem]" style="font-weight: 600">Delivery information :</p>
                    <p class="text-[0.875rem] text-secondary" style="font-weight: 600">Confirmed</p>
                </div>

                <div class="text-[0.75rem] mt-5 md:mt-14" style="font-weight: 500">
                    Please confirm your shipping and billing addresses -
                </div>

                <div class="border border-secondary grid grid-cols-1 md:grid-cols-2 mt-5 text-[0.875rem]"
                    style="font-weight: 300">


                    <div class=" pt-8 border-r border-secondary">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 px-10 pb-8">
                            <div>
                                <p class="underline mb-1" style="font-weight: 400">Shipping address -</p>
                                <p class="text-[0.625rem] text-secondary">(Default)</p>
                            </div>

                            <div class="space-y-3">
                                <p class="text-[1rem] font-medium">{{ UserLogin() ? UserLogin()->firstname . ' ' . UserLogin()->lastname : 'Name Surname' }}</p>
                                <div class="flex flex-col">
                                    <p>{{ UserLogin()->address ?? 'Address line 1' }}</p>
                                    @if(!empty(UserLogin()->addres_two))
                                        <p>{{ UserLogin()->addres_two }}</p>
                                    @endif
                                </div>
                                <div class="flex flex-col">
                                    <p>{{ UserLogin()->pincode ?? 'Postal code' }}</p>
                                    <p>{{ UserLogin()->city ?? 'City' }}</p>
                                    <p>{{ UserLogin()->state ?? '' }}, {{ UserLogin()->location ?? 'Country' }}</p>
                                </div>

                                @if(!empty(UserLogin()->company))
                                <div class="flex flex-col">
                                    <p>({{ UserLogin()->company }})</p>
                                </div>
                                @endif

                                <div class="flex flex-col">
                                    <p class="mt-4">Phone: {{ UserLogin()->phone ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-between py-7 text-[0.75rem] underline border-b md:border-b-0 md:border-t border-secondary px-10"
                            style="font-weight: 400">
                            <button onclick="toggleMasterDrawer('changeshippingaddress')">Change address</button>
                            <button onclick="toggleMasterDrawer('editshippingaddress')">Edit address</button>
                            {{-- <button onclick="toggleMasterDrawer('changeaddress')">Edit address</button> --}}

                        </div>
                    </div>

                    <!-- Billing -->
                    <div class=" pt-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 px-10 pb-8">
                            <div>
                                <p class="underline mb-1" style="font-weight: 400">Billing address -</p>
                                <p class="text-[0.625rem] text-secondary">(Default)</p>
                            </div>

                            <div class="space-y-3">
                                <p class="text-[1rem]">Name Surname</p>
                                <div class="flex flex-col">
                                    <p>Address line 1</p>
                                    <p>Address line 2</p>
                                </div>
                                <div class="flex flex-col">
                                    <p>Postal code</p>
                                    <p>City</p>
                                    <p>State, Location</p>
                                </div>

                                <div class="flex flex-col">
                                    <p>(Company name)</p>
                                </div>

                                <div class="flex flex-col">
                                    <p class="mt-4">Phone no.</p>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-between py-7 text-[0.75rem] underline md:border-t border-secondary px-10"
                            style="font-weight: 400">
                            <button onclick="toggleMasterDrawer('changebillingaddress')">Change address</button>
                            <button onclick="toggleMasterDrawer('editbillingaddress')">Edit address</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-secondary"></div>

            <div class="w-10/12 mx-auto pt-12 pb-24">

                <p class="text-[0.75rem]" style="font-weight: 500">
                    Please enter you Postal code so we can give you the estimated delivery dates -
                </p>

                <p class="text-[0.625rem] mt-1" style="font-weight: 200">
                    (Make sure this postal code matches the one in your shipping address of choice.)
                </p>


                <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mt-10">
                    <div class="flex flex-col gap-2 w-full md:w-96">
                        <label class="text-[0.875rem]" style="font-weight: 400">
                            * Postal code
                        </label>
                        <input type="text"
                            class="border border-secondary h-11 px-4 text-[0.75rem] focus:outline-none" />
                    </div>
                    <button id="checkoutBtn"
                        class="h-11 w-full md:w-auto px-14
                        bg-secondary hover:bg-primary rounded text-white
                        text-[0.875rem] flex items-center justify-center"
                        style="font-weight: 500">
                        Check
                    </button>
                </div>

                <div id="deliverySection"
                    class="mx-auto pt-12 overflow-hidden transition-all duration-500 ease-in-out"
                    style="max-height: 0; opacity: 0;">
                    <div class="flex flex-col md:flex-row items-start md:items-center gap-3 mb-4">
                        <p class="text-[0.875rem]">
                            *DELIVERY OPTIONS
                        </p>
                        <p class="text-[0.75rem] text-secondary">
                            (Please select you choice of dates for delivery)
                        </p>
                    </div>

                    <div class="border border-secondary rounded-md grid grid-cols-1 md:grid-cols-2 text-[0.875rem] relative"
                        style="font-weight: 300">

                        <div class="px-10 py-8">

                            <div class="flex items-start gap-4">
                                <input type="checkbox" class="mt-1 accent-black cursor-pointer orderType"
                                    data-userid="{{ UserLogin() ? UserLogin()->id : 0 }}" data-type="express" />
                                <div>
                                    <p class="text-[0.875rem]" style="font-weight: 500">Express Delivery</p>
                                    <p class="text-[0.6875rem] mt-1">
                                        ( Additional Charges - <span style="font-weight: 400">₹200.00</span> )
                                    </p>

                                    <p class="mt-6 text-[0.75rem]">Between</p>

                                    <p class="mt-3 text-[0.75rem]" style="font-weight: 500">
                                        5/07/2026 - 23/07/2026
                                    </p>

                                    <p class="mt-4 text-[0.75rem] text-secondary">
                                        (Some locations might take an extra 5 - 10 days.)
                                    </p>
                                </div>
                            </div>

                        </div>

                        <div class="h-px w-full bg-dash-dot md:hidden"></div>

                        <div class="absolute inset-y-0 left-1/2 -translate-x-1/2 w-px bg-dash-dot-v hidden md:block">
                        </div>

                        <div class="px-10 py-8">

                            <div class="flex items-start gap-4">
                                <input type="checkbox" class="mt-1 accent-black cursor-pointer orderType"
                                    data-userid="{{ UserLogin() ? UserLogin()->id : 0 }}" data-type="standard" />
                                <div>
                                    <p class="text-[0.875rem]" style="font-weight: 500">Standard Delivery</p>
                                    <p class="text-[0.6875rem] mt-1">
                                        ( Free )
                                    </p>

                                    <p class="mt-6 text-[0.75rem]">Between</p>

                                    <p class="mt-3 text-[0.75rem]" style="font-weight: 500">
                                        17/07/2026 - 23/08/2026
                                    </p>

                                    <p class="mt-4 text-[0.75rem] text-secondary">
                                        (Some locations might take an extra 5 - 10 days.)
                                    </p>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

            </div>

            <div class="bg-background h-10"></div>

            <div class="w-10/12 mx-auto pt-16 pb-16">

                <div class="grid grid-cols-12 items-center mb-8">
                    <div class="col-span-8 flex items-center gap-4">
                        <span class="w-5 h-5 border border-secondary rounded-full"></span>
                        <p class="text-[1rem] text-black/50" style="font-weight: 600">
                            Payment details
                        </p>
                    </div>

                    <div class="col-span-4 text-right">
                        <p class="text-[0.875rem] text-secondary" style="font-weight: 500">
                            Confirmed
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-12 gap-4">
                    <div class="col-span-12 flex justify-end pt-1 space-x-5">
                        <div
                            class="w-10 h-4 flex items-center justify-center
                            border border-secondary rounded-full
                            text-[0.625rem] leading-none font-medium
                            px-1">
                            i
                        </div>
                        <p class="text-[0.75rem] text-secondary leading-relaxed" style="font-weight: 300">
                            You will receive an activation code by email to confirm the creation of your account.
                            Your personal data is processed by Louis Vuitton Malletier in order to manage and
                            optimize the customer experience, provide information about Louis Vuitton products,
                            services and events, as well as for surveys and statistical purposes. Our communications
                            can be customized based on the customer’s profile and areas of interest, unless you
                            object to such personalization. You also have the right to access, rectify, delete,
                            limit or oppose the processing of data. You can request a copy of your data to exercise
                            the right to portability. All these rights can be exercised at any time by sending the
                            request to our data protection officer at: personaldata@louisvuitton.com.
                        </p>
                    </div>
                </div>

            </div>

            <div class="bg-background h-10"></div>

            <div class="w-10/12 mx-auto pt-16 pb-16">


                <div class="grid grid-cols-12 gap-4">
                    <div class="col-span-12 flex justify-end pt-1 space-x-5">
                        <div
                            class="w-10 h-4 flex items-center justify-center
                            border border-secondary rounded-full
                            text-[0.625rem] leading-none font-medium
                            px-1">
                            i
                        </div>
                        <div class="space-y-1">
                            <p class="text-[0.75rem] text-secondary leading-relaxed" style="font-weight: 300">
                                You will receive an activation code by email to confirm the creation of your account
                                Your
                                personal data is processed by Louis Vuitton Malletier in order to manage and optimize
                                the
                                customer experience, provide information about Louis Vuitton products, services and
                                events,
                                as well as for surveys and statistical purposes. Our communications can be customized
                                based
                                on the customer's profile and areas of interest, unless you object to such
                                personalization.
                                You also have the right to access, rectify, delete, limit or oppose the processing of
                                data.
                                You can request a copy of your data to exercise the right to portability. All these
                                rights
                                can be exercised at any time by sending the request to our data protection officer at:
                                personaldata@louisvuitton.com.
                            </p>
                            <p class="text-[0.75rem] text-secondary leading-relaxed" style="font-weight: 300">
                                You will receive an activation code by email to confirm the creation of your account
                                Your
                                personal data is processed by Louis Vuitton Malletier in order to manage and optimize
                                the
                                customer experience, provide information about Louis Vuitton products, services and
                                events,
                                as well as for surveys and statistical purposes. Our communications can be customized
                                based
                                on the customer's profile and areas of interest, unless you object to such
                                personalization.
                                You also have the right to access, rectify, delete, limit or oppose the processing of
                                data.
                                You can request a copy of your data to exercise the right to portability. All these
                                rights
                                can be exercised at any time by sending the request to our data protection officer at:
                                personaldata@louisvuitton.com.
                            </p>
                        </div>


                    </div>
                </div>

            </div>



        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $(".orderType").on('click', function() {
            var userId = $(this).data('userid');
            var type = $(this).data('type');
            $.ajax({
                url: "{{ route('payment.done') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    userId: userId,
                    dtype: type
                },
                success: function(response) {
                    if (response.status === true) {
                        window.location.href = "{{ url('user/order/completed') }}";
                    } else {
                        alert(response.message || 'Payment failed.');
                    }
                },
                error: function(error) {
                    console.log(error);
                    const msg = error.responseJSON && error.responseJSON.message ? error.responseJSON.message : 'Error processing order.';
                    alert(msg);
                }
            })





        })
    });
</script>










<script>
    const checkoutBtn = document.getElementById("checkoutBtn");
    const deliverySection = document.getElementById("deliverySection");

    checkoutBtn.addEventListener("click", () => {

        // First scroll slightly above where section will appear
        window.scrollTo({
            top: deliverySection.offsetTop - 120, // adjust if header height differs
            behavior: "smooth"
        });

        // After scroll completes, expand smoothly
        setTimeout(() => {
            deliverySection.style.maxHeight = deliverySection.scrollHeight + "px";
            deliverySection.style.opacity = "1";
        }, 400);
    });
</script>
