<!-- RIGHT COLUMN: PRODUCT DETAILS & OPTIONS -->
<div class="md:col-span-4 bg-background">
    
    <!-- Thumbnail Carousel Controls -->
    <div class="hidden md:grid grid-cols-12 p-5 border-b border-slate-200">
        <div class="col-span-1 flex items-center justify-center">
            <div id="prevBtn" class="py-4 px-1.5 bg-secondary cursor-pointer">
                <i class="fa-solid fa-chevron-left text-xs text-white"></i>
            </div>
        </div>
        <div class="col-span-10">
            <div id="thumbCarousel" class="flex px-2 space-x-3 overflow-x-auto">
                <!-- Dynamic Thumbnails -->
            </div>
        </div>
        <div class="col-span-1 flex items-center justify-center">
            <div id="nextBtn" class="py-4 px-1.5 bg-secondary cursor-pointer">
                <i class="fa-solid fa-chevron-right text-xs text-white"></i>
            </div>
        </div>
    </div>

    <div class="h-0.5 bg-white mt-4"></div>

    <!-- Product Name & Price -->
    <div class="pt-12 pb-5 px-6 md:px-16 bg-background">
        <div class="max-w-6xl mx-auto">
            <div class="space-y-2">
                <h1 class="text-[1rem] font-medium text-black">Product name</h1>
                <p id="previewName" class="text-[0.75rem] text-secondary">
                    Heritage Biker Leather Jacket
                </p>
            </div>

            <div class="flex justify-between items-end mt-6">
                <p id="previewPrice" class="text-[0.75rem] text-black font-semibold">
                    ₹000
                </p>
                <p class="text-[0.75rem] text-secondary">
                    *MRP (inclusive of all taxes)
                </p>
            </div>
        </div>
    </div>

    <div class="h-0.5 bg-white mt-4"></div>

    <!-- Variations -->
    <div class="pt-12 pb-5 px-6 md:px-16 bg-background">
        <div class="max-w-6xl mx-auto">
            <div class="space-y-2">
                <h1 class="text-[0.875rem] font-medium text-black">Variations</h1>
                <p class="text-[0.75rem] text-secondary">(Selected : [Black; in material name])</p>
            </div>

            <div class="flex justify-center items-end mt-6">
                <div class="flex space-x-5" id="colorPicker">
                    <span class="color-item cursor-pointer w-[1.65rem] h-[1.65rem] flex items-center justify-center rounded ring-1 ring-transparent">
                        <span class="block w-[1.45rem] h-[1.43rem]" style="background:#4DBA3F"></span>
                    </span>
                    <span class="color-item cursor-pointer w-[1.65rem] h-[1.65rem] flex items-center justify-center rounded ring-1 ring-transparent">
                        <span class="block w-[1.45rem] h-[1.43rem]" style="background:#000000"></span>
                    </span>
                    <span class="color-item cursor-pointer w-[1.65rem] h-[1.65rem] flex items-center justify-center rounded ring-1 ring-transparent">
                        <span class="block w-[1.45rem] h-[1.43rem]" style="background:#B23A3A"></span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="h-0.5 bg-white mt-4"></div>

    <!-- Size -->
    <div class="pt-12 pb-5 px-6 md:px-16 bg-background relative">
        <div class="max-w-6xl mx-auto">
            <div id="sizeToggle" class="flex justify-between items-center cursor-pointer select-none">
                <h1 class="text-[0.875rem] font-medium text-black">
                    Size <span id="selectedSize" class="ml-2 text-secondary text-[0.75rem]"></span>
                </h1>
                <i id="sizeChevron" class="fa-solid fa-chevron-down text-[0.75rem] transition-transform duration-300"></i>
            </div>

            <div class="flex justify-end mt-10">
                <p class="text-[0.75rem] underline cursor-pointer">Size Guide</p>
            </div>
        </div>
    </div>

    <div class="h-0.5 bg-white mt-4"></div>

    <!-- Add to Bag -->
    <div class="pt-10 pb-5 px-6 md:px-16 bg-background">
        <div class="max-w-6xl mx-auto flex items-center justify-center">
            <button type="button" class="bg-secondary hover:bg-primary text-white px-10 py-3 rounded text-[1rem]">
                Add to Bag
            </button>
        </div>
    </div>

    <div class="h-0.5 bg-white mt-4"></div>

    <!-- Accordion Sections Container -->
    <div class="pb-5 bg-background custom-scroll">
        
        <!-- Product Story -->
        <div class="px-6 md:px-16 pt-12 pb-5">
            <div class="max-w-6xl mx-auto">
                <div class="flex justify-between items-center cursor-pointer" onclick="togglePreviewAccordion('productstory')">
                    <h1 class="text-[0.875rem] font-medium">Product story</h1>
                    <div class="flex items-center gap-0.5">
                        <span class="inline-block w-0.5 border-t border-dotted border-black"></span>
                        <span class="inline-block w-1 border-t border-dashed border-black"></span>
                        <span class="inline-block w-1 border-t border-dotted border-black"></span>
                    </div>
                </div>

                <div class="flex flex-col mt-5 pr-8" id="productstory">
                    <p id="previewProductStory" class="text-[0.75rem] text-justify text-secondary leading-relaxed">
                        Product story details...
                    </p>
                </div>
            </div>
        </div>

        <div class="h-0.5 bg-white mt-4"></div>

        <!-- Material Breakdown -->
        <div class="px-6 md:px-16 pb-5 pt-12">
            <div class="max-w-6xl mx-auto">
                <div class="flex justify-between items-center cursor-pointer" onclick="togglePreviewAccordion('materialbreakdown')">
                    <h1 class="text-[0.875rem] font-medium">Material Breakdown</h1>
                    <div class="flex items-center gap-0.5">
                        <span class="inline-block w-0.5 border-t border-dotted border-black"></span>
                        <span class="inline-block w-1 border-t border-dashed border-black"></span>
                        <span class="inline-block w-1 border-t border-dotted border-black"></span>
                    </div>
                </div>

                <div class="flex flex-col justify-start items-start mt-5" id="materialbreakdown">
                    <div id="previewMaterialBreakdown" class="text-[0.75rem] text-justify text-secondary pr-8">
                        100% Premium Material.
                    </div>
                </div>
            </div>
        </div>

        <div class="h-0.5 bg-white mt-4"></div>

        <!-- Delivery and Payment -->
        <div class="px-6 md:px-16 pb-5 pt-12">
            <div class="max-w-6xl mx-auto">
                <div class="flex justify-between items-center cursor-pointer" onclick="togglePreviewAccordion('deliveryandpayment')">
                    <h1 class="text-[0.875rem] font-medium">Delivery and Payment</h1>
                    <div class="flex items-center gap-0.5">
                        <span class="inline-block w-0.5 border-t border-dotted border-black"></span>
                        <span class="inline-block w-1 border-t border-dashed border-black"></span>
                        <span class="inline-block w-1 border-t border-dotted border-black"></span>
                    </div>
                </div>

                <div class="flex flex-col gap-4 justify-start items-start mt-5" id="deliveryandpayment">
                    <div class="text-[0.75rem] text-justify text-secondary pr-8">
                        <p class="text-black mb-2 font-medium">Payment</p>
                        <p class="mb-2">We accept Visa, MasterCard, American Express, PayPal, Alipay, Apple Pay, Google Pay, Gift Card.</p>
                    </div>
                    <div class="text-[0.75rem] text-justify text-secondary pr-8">
                        <p class="text-black mb-2 font-medium">Delivery</p>
                        <p>Free shipping via DHL Express. Arrives within 3 to 5 business days.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="h-0.5 bg-white mt-4"></div>

        <!-- Packaging -->
        <div class="px-6 md:px-16 pt-12 pb-5">
            <div class="max-w-6xl mx-auto">
                <div class="flex justify-between items-center cursor-pointer" onclick="togglePreviewAccordion('packaging')">
                    <h1 class="text-[0.875rem] font-medium">Packaging</h1>
                    <div class="flex items-center gap-0.5">
                        <span class="inline-block w-0.5 border-t border-dotted border-black"></span>
                        <span class="inline-block w-1 border-t border-dashed border-black"></span>
                        <span class="inline-block w-1 border-t border-dotted border-black"></span>
                    </div>
                </div>

                <div class="flex flex-col justify-start items-start mt-5" id="packaging">
                    <p class="text-[0.75rem] text-justify text-secondary pr-8">
                        All orders are delivered in signature luxury packaging with inserts to ensure perfect condition.
                    </p>
                </div>
            </div>
        </div>

        <div class="h-0.5 bg-white mt-4"></div>

    </div>

</div>
