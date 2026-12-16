<section class="w-full bg-background pt-28 pb-40 overflow-x-hidden">
    <div class="max-w-4xl mx-auto text-center px-4">

        <!-- COLLECTION NAME -->
        <div class="flex flex-col items-center">
            <h2 class="text-[1.875rem] text-center tracking-widest uppercase text-black" style="font-weight: 400">
                {{ $landingData['collection_title'] ?? 'Collection Name'}}
            </h2>

            <!-- SEASON -->
            <p class="mt-8 text-center text-[1.25rem] text-black" style="font-weight: 400">
                {{  $landingData['season'] ?? 'Fall / Winter - 2026' }}
            </p>

            <!-- DIVIDER WITH TEXT -->
            {{-- <div class="flex items-center justify-center gap-16 mt-16">

                <!-- LEFT -->
                <svg width="2" height="64" viewBox="0 0 2 64" class="block">
                    <line x1="1" y1="0" x2="1" y2="64" stroke="rgba(0,0,0,0.4)"
                        stroke-width="1" stroke-dasharray="8 4 8 4 2 6" />
                </svg>

                <!-- CENTER -->
                <div class="flex flex-col items-center">
                    <p class="text-[18px] mb-1 text-black/70" style="font-weight: 300">
                        Discover this seasons pieces.
                    </p>
                    <span class="h-px w-72 bg-black/50"></span>
                </div>

                <!-- RIGHT -->
                <svg width="2" height="64" viewBox="0 0 2 64" class="block">
                    <line x1="1" y1="0" x2="1" y2="64" stroke="rgba(0,0,0,0.4)"
                        stroke-width="1" stroke-dasharray="8 4 8 4 2 6" />
                </svg>

            </div> --}}

            <div class="flex items-center justify-center
            gap-6 md:gap-24
            pt-20 pb-7 px-4">

                <!-- LEFT -->
                <svg width="4" height="64" viewBox="0 0 4 64" class="shrink-0">
                    <line x1="2" y1="0" x2="2" y2="64" stroke="rgba(0,0,0,0.4)"
                        stroke-width="0.5" stroke-dasharray="8 4 8 4 2 6" />
                </svg>

                <!-- CENTER -->
                <div class="flex flex-col items-center">
                    <p class="text-[18px] mb-1 text-black/70" style="font-weight: 300">
                        Discover this seasons pieces.
                    </p>
                    <span class="h-px w-56 md:w-72 bg-black/50"></span>
                </div>

                <!-- RIGHT -->
                <svg width="4" height="64" viewBox="0 0 4 64" class="shrink-0">
                    <line x1="2" y1="0" x2="2" y2="64" stroke="rgba(0,0,0,0.4)"
                        stroke-width="0.5" stroke-dasharray="8 4 8 4 2 6" />
                </svg>

            </div>



        </div>

        <!-- DESCRIPTION -->
        <p class="mt-10 max-w-xl mx-auto text-[1rem] leading-relaxed text-black" style="font-weight: 200">
            {{ $landingData['description'] ?? 'The Holiday 2025 Collection blends creativity with breathtaking nature
            and timeless elegance in the heart of the Swiss Alps.'}}
        </p>

    </div>
</section>
