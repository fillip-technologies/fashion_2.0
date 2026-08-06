<!-- LEFT COLUMN: PRODUCT BIG CAROUSEL & THE LINE -->
<div class="md:col-span-8">
    <!-- Big Carousel Images Grid -->
    <div id="bigCarousel" class="grid grid-cols-2 bg-background pb-7 p-4 gap-4 min-h-[420px]">
        <div class="flex items-center justify-center bg-white p-2">
            <img id="previewBigImg1" src="{{ asset('assets/images/order.jpg') }}" alt="Product Image" class="max-h-[450px] w-full object-contain" />
        </div>
        <div class="flex items-center justify-center bg-white p-2">
            <img id="previewBigImg2" src="{{ asset('assets/images/order.jpg') }}" alt="Product Image" class="max-h-[450px] w-full object-contain" />
        </div>
    </div>

    <!-- Divider -->
    <div class="hidden md:block w-full h-px bg-dash-dot"></div>

    <!-- The Line Section -->
    <div class="hidden md:block my-8 border-x-[1.5rem] border-primary">
        <div class="w-full h-px bg-dash-dot"></div>

        <div class="max-w-xl px-6 py-20 mx-auto text-[0.875rem] leading-relaxed flex flex-col items-center justify-center space-y-10 text-center" style="font-weight: 200">
            <p class="text-[1.25rem] uppercase font-medium">The Line</p>
            <div id="previewTheLineText">
                Honouring Loro Piana’s centenary, Loro Piana’s book Master of Fibres recounts the Maison’s unique story from a wool-trading company to the ultimate destination for sophistication, excellence, and textile artisanship.
            </div>
        </div>

        <div class="w-full h-px bg-dash-dot"></div>
    </div>
</div>
