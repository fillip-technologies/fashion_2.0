@props([
    'product' => [],
    'subName' => 'Shawls',
    'totalCount' => 14
])

@php
    $getColorHex = function($item) {
        $cols = [];
        if (isset($item->variants)) {
            foreach ($item->variants as $var) {
                if ($var->color && !empty($var->color->code)) {
                    $cols[] = $var->color->code;
                }
            }
        }
        return count($cols) ? array_unique($cols) : ['#4DBA3F', '#000000', '#B23A3A'];
    };
@endphp

<div class="pb-10 bg-background">
    <div class="w-full h-px bg-dash-dot"></div>

    {{-- Sticky Header --}}
    <div class="sticky top-0 z-10 bg-background">
        <div class="flex justify-between items-center px-6 md:px-14 py-5 ">
            <div class="text-[0.875rem]">
                {{ $subName }} ({{ $totalCount }})
            </div>
            <div class="flex items-center space-x-8">
                <div class="flex items-center space-x-4">
                    <img src="{{ asset('assets/icons/Arrow-up.svg') }}" alt="arrow-up" class="cursor-pointer h-5"
                        id="scrollUp" />
                    <img src="{{ asset('assets/icons/Arrow-down.svg') }}" alt="arrow-down" class="cursor-pointer h-5"
                        id="scrollDown" />
                </div>
                <button onclick="toggleDrawer()">
                    <img src="{{ asset('assets/images/category/filter.png') }}" alt="Back" />
                </button>
            </div>
        </div>
        <div class="h-1.5 bg-secondary"></div>
        <div id="selectedFilters" class="w-full px-6 md:px-14 bg-white py-5 flex flex-wrap gap-2 hidden">
        </div>
    </div>

    <!-- Section 1 (Tiles 1, 2, 3) -->
    <div class="grid grid-cols-2 md:grid-cols-3 gap-5 pt-12 px-6 md:px-8">
        @foreach($product->slice(0, 3) as $items)
            <x-category.product-card
                :pid="$items->id"
                :slug="$items->slug"
                :image="asset($items->thumbnail ?? 'assets/images/category/first-photo.png')"
                :hoverImage="asset(optional($items->productImg->first())->image ?? 'assets/images/category/second-photo.png')"
                :title="$items->name"
                :subtitle="$items->subCategory->name ?? $subName"
                :price="$items->sale_price ?? $items->price ?? 45600"
                :colors="$getColorHex($items)"
            />
        @endforeach
    </div>

    <!-- Section 2 (Tiles 4, 5) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-12 px-6 md:px-8 max-w-6xl mx-auto">
        @foreach($product->slice(3, 2) as $items)
            <x-category.product-card
                :pid="$items->id"
                :slug="$items->slug"
                :image="asset($items->thumbnail ?? 'assets/images/category/first-photo.png')"
                :hoverImage="asset(optional($items->productImg->first())->image ?? 'assets/images/category/second-photo.png')"
                :title="$items->name"
                :subtitle="$items->subCategory->name ?? $subName"
                :price="$items->sale_price ?? $items->price ?? 45600"
                :colors="$getColorHex($items)"
            />
        @endforeach
    </div>

    <!-- Section 3 (Tile 6 + Banner) -->
    @php $item5 = $product->get(5); @endphp
    <div class="grid grid-cols-1 md:grid-cols-2 py-12 px-6 md:px-8 items-center justify-items-center">
        <div class="w-full max-w-md mx-auto">
            @if($item5)
                <x-category.product-card
                    :pid="$item5->id"
                    :slug="$item5->slug"
                    :image="asset($item5->thumbnail ?? 'assets/images/category/first-photo.png')"
                    :hoverImage="asset(optional($item5->productImg->first())->image ?? 'assets/images/category/second-photo.png')"
                    :title="$item5->name"
                    :subtitle="$item5->subCategory->name ?? $subName"
                    :price="$item5->sale_price ?? $item5->price ?? 45600"
                    :colors="$getColorHex($item5)"
                />
            @endif
        </div>
        <img src="{{ asset('assets/images/category/three.png') }}" alt="Back" />
    </div>

    <!-- Section 4 (Tiles 7, 8, 9) -->
    <div class="grid grid-cols-2 md:grid-cols-3 gap-5 pt-12 px-6 md:px-8">
        @foreach($product->slice(6, 3) as $items)
            <x-category.product-card
                :pid="$items->id"
                :slug="$items->slug"
                :image="asset($items->thumbnail ?? 'assets/images/category/first-photo.png')"
                :hoverImage="asset(optional($items->productImg->first())->image ?? 'assets/images/category/second-photo.png')"
                :title="$items->name"
                :subtitle="$items->subCategory->name ?? $subName"
                :price="$items->sale_price ?? $items->price ?? 45600"
                :colors="$getColorHex($items)"
            />
        @endforeach
    </div>

    <!-- Section 5 (Tiles 10, 11) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-12 px-6 md:px-8 max-w-6xl mx-auto">
        @foreach($product->slice(9, 2) as $items)
            <x-category.product-card
                :pid="$items->id"
                :slug="$items->slug"
                :image="asset($items->thumbnail ?? 'assets/images/category/first-photo.png')"
                :hoverImage="asset(optional($items->productImg->first())->image ?? 'assets/images/category/second-photo.png')"
                :title="$items->name"
                :subtitle="$items->subCategory->name ?? $subName"
                :price="$items->sale_price ?? $items->price ?? 45600"
                :colors="$getColorHex($items)"
            />
        @endforeach
    </div>

    <!-- Section 6 (Tile 12 + Banner) -->
    @php $item11 = $product->get(11); @endphp
    <div class="grid grid-cols-1 md:grid-cols-2 py-12 px-6 md:px-8 items-center justify-items-center">
        <div class="w-full max-w-md mx-auto order-2">
            @if($item11)
                <x-category.product-card
                    :pid="$item11->id"
                    :slug="$item11->slug"
                    :image="asset($item11->thumbnail ?? 'assets/images/category/first-photo.png')"
                    :hoverImage="asset(optional($item11->productImg->first())->image ?? 'assets/images/category/second-photo.png')"
                    :title="$item11->name"
                    :subtitle="$item11->subCategory->name ?? $subName"
                    :price="$item11->sale_price ?? $item11->price ?? 45600"
                    :colors="$getColorHex($item11)"
                />
            @endif
        </div>
        <img src="{{ asset('assets/images/category/three.png') }}" alt="Back" />
    </div>

    <!-- Section 7 (Tiles 13, 14) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-12 px-6 md:px-8 max-w-6xl mx-auto">
        @foreach($product->slice(12, 2) as $items)
            <x-category.product-card
                :pid="$items->id"
                :slug="$items->slug"
                :image="asset($items->thumbnail ?? 'assets/images/category/first-photo.png')"
                :hoverImage="asset(optional($items->productImg->first())->image ?? 'assets/images/category/second-photo.png')"
                :title="$items->name"
                :subtitle="$items->subCategory->name ?? $subName"
                :price="$items->sale_price ?? $items->price ?? 45600"
                :colors="$getColorHex($items)"
            />
        @endforeach
    </div>

    <div class="max-w-md mx-auto px-6 md:px-14 text-black text-center font-medium space-y-4 pt-20 pb-10">
        <p class="text-[0.75rem]">{{ count($product) }} / {{ $totalCount }}</p>
        <p class="text-[0.875rem]">Load more products</p>
    </div>

</div>

<script>
    document.getElementById("scrollUp").addEventListener("click", function() {
        window.scrollBy({
            top: -500,
            behavior: "smooth"
        });
    });

    document.getElementById("scrollDown").addEventListener("click", function() {
        window.scrollBy({
            top: 500,
            behavior: "smooth"
        });
    });
</script>

<script>
    function renderSelectedFilters() {
        const container = document.getElementById("selectedFilters");
        container.innerHTML = "";

        const entries = Object.entries(window.appliedFilters);

        if (entries.length === 0) {
            container.classList.add("hidden");
            return;
        }

        container.classList.remove("hidden");

        entries.forEach(([section, values]) => {
            values.forEach(value => {
                const chip = document.createElement("span");
                chip.className =
                    "flex items-center gap-2 px-8 py-2 border border-black rounded text-[14px]";

                chip.innerHTML = `
            ${value}
            <button
                onclick="removeFilter('${section}', '${value}')"
                class="text-gray-500 hover:text-black ml-3 flex items-center"
                aria-label="Remove filter"
            >
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
            `;

                container.appendChild(chip);
            });
        });
    }
</script>

<script>
    function removeFilter(section, value) {
        window.appliedFilters[section] =
            window.appliedFilters[section].filter(v => v !== value);

        if (window.appliedFilters[section].length === 0) {
            delete window.appliedFilters[section];
        }

        document.querySelectorAll(
            `input[data-section="${section}"][data-label="${value}"]`
        ).forEach(cb => cb.checked = false);

        renderSelectedFilters();

        document
            .querySelectorAll(`[data-count-for]`)
            .forEach(el => {
                const secId = el.dataset.countFor;
                updateSectionCount(secId);
            });
    }
</script>
