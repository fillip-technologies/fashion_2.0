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

    $getColorNames = function($item) {
        $names = [];
        if (isset($item->variants)) {
            foreach ($item->variants as $var) {
                if ($var->color && !empty($var->color->name)) {
                    $names[] = strtolower(trim($var->color->name));
                }
            }
        }
        return array_values(array_unique($names));
    };

    $getMaterialNames = function($item) {
        $mNames = [];
        if (isset($item->materials)) {
            foreach ($item->materials as $mat) {
                if (!empty($mat->name)) {
                    $mNames[] = strtolower(trim($mat->name));
                }
            }
        }
        return array_values(array_unique($mNames));
    };

    $getLineName = function($item) {
        return isset($item->line) && !empty($item->line->title) ? strtolower(trim($item->line->title)) : '';
    };

    $getSubSlug = function($item) {
        return isset($item->subCategory) && !empty($item->subCategory->slug) ? strtolower(trim($item->subCategory->slug)) : '';
    };

    $productCollection = collect($product);
    $initialVisibleCount = min(14, $productCollection->count());
@endphp

<div class="pb-10 bg-background">
    <div class="w-full h-px bg-dash-dot"></div>

    {{-- Sticky Header --}}
    <div class="sticky top-0 z-10 bg-background">
        <div class="flex justify-between items-center px-6 md:px-14 py-5 ">
            <div class="text-[0.875rem]" id="headerProductCount" data-base-title="{{ $subName }}" data-base-count="{{ $totalCount }}">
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

    {{-- Dynamic Repeating 14-Product Grid Pattern --}}
    <div id="productGridContainer">
        @foreach($productCollection->chunk(14) as $chunkIndex => $chunkProduct)
            <div class="product-chunk-block {{ $chunkIndex > 0 ? 'hidden' : '' }}" data-chunk-index="{{ $chunkIndex }}">
                {{-- Block 1 (Tiles 1, 2, 3 of chunk) --}}
                @if($chunkProduct->slice(0, 3)->count() > 0)
                    <div class="product-grid-row grid grid-cols-2 md:grid-cols-3 gap-5 pt-12 px-6 md:px-8">
                        @foreach($chunkProduct->slice(0, 3) as $items)
                            <div class="product-item-card w-full" data-colors='@json($getColorNames($items))' data-materials='@json($getMaterialNames($items))' data-line="{{ $getLineName($items) }}" data-sub-slug="{{ $getSubSlug($items) }}" data-created="{{ $items->created_at ? $items->created_at->timestamp : 0 }}" data-updated="{{ $items->updated_at ? $items->updated_at->timestamp : 0 }}" data-stock="{{ $items->stock ?? 0 }}" data-price="{{ $items->sale_price ?? $items->price ?? 45600 }}">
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
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Block 2 (Tiles 4, 5 of chunk) --}}
                @if($chunkProduct->count() > 3 && $chunkProduct->slice(3, 2)->count() > 0)
                    <div class="product-grid-row grid grid-cols-1 md:grid-cols-2 gap-5 pt-12 px-6 md:px-8 max-w-6xl mx-auto">
                        @foreach($chunkProduct->slice(3, 2) as $items)
                            <div class="product-item-card w-full" data-colors='@json($getColorNames($items))' data-materials='@json($getMaterialNames($items))' data-line="{{ $getLineName($items) }}" data-sub-slug="{{ $getSubSlug($items) }}" data-created="{{ $items->created_at ? $items->created_at->timestamp : 0 }}" data-updated="{{ $items->updated_at ? $items->updated_at->timestamp : 0 }}" data-stock="{{ $items->stock ?? 0 }}" data-price="{{ $items->sale_price ?? $items->price ?? 45600 }}">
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
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Block 3 (Tile 6 + Banner) --}}
                @if($chunkProduct->count() > 5)
                    @php $item5 = $chunkProduct->values()->get(5); @endphp
                    @if($item5)
                        <div class="product-grid-row grid grid-cols-1 md:grid-cols-2 py-12 px-6 md:px-8 items-center justify-items-center">
                            <div class="w-full max-w-md mx-auto">
                                <div class="product-item-card w-full" data-colors='@json($getColorNames($item5))' data-materials='@json($getMaterialNames($item5))' data-line="{{ $getLineName($item5) }}" data-sub-slug="{{ $getSubSlug($item5) }}" data-created="{{ $item5->created_at ? $item5->created_at->timestamp : 0 }}" data-updated="{{ $item5->updated_at ? $item5->updated_at->timestamp : 0 }}" data-stock="{{ $item5->stock ?? 0 }}" data-price="{{ $item5->sale_price ?? $item5->price ?? 45600 }}">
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
                                </div>
                            </div>
                            <img src="{{ asset('assets/images/category/three.png') }}" alt="Back" />
                        </div>
                    @endif
                @endif

                {{-- Block 4 (Tiles 7, 8, 9 of chunk) --}}
                @if($chunkProduct->count() > 6 && $chunkProduct->slice(6, 3)->count() > 0)
                    <div class="product-grid-row grid grid-cols-2 md:grid-cols-3 gap-5 pt-12 px-6 md:px-8">
                        @foreach($chunkProduct->slice(6, 3) as $items)
                            <div class="product-item-card w-full" data-colors='@json($getColorNames($items))' data-materials='@json($getMaterialNames($items))' data-line="{{ $getLineName($items) }}" data-sub-slug="{{ $getSubSlug($items) }}" data-created="{{ $items->created_at ? $items->created_at->timestamp : 0 }}" data-updated="{{ $items->updated_at ? $items->updated_at->timestamp : 0 }}" data-stock="{{ $items->stock ?? 0 }}" data-price="{{ $items->sale_price ?? $items->price ?? 45600 }}">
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
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Block 5 (Tiles 10, 11 of chunk) --}}
                @if($chunkProduct->count() > 9 && $chunkProduct->slice(9, 2)->count() > 0)
                    <div class="product-grid-row grid grid-cols-1 md:grid-cols-2 gap-5 pt-12 px-6 md:px-8 max-w-6xl mx-auto">
                        @foreach($chunkProduct->slice(9, 2) as $items)
                            <div class="product-item-card w-full" data-colors='@json($getColorNames($items))' data-materials='@json($getMaterialNames($items))' data-line="{{ $getLineName($items) }}" data-sub-slug="{{ $getSubSlug($items) }}" data-created="{{ $items->created_at ? $items->created_at->timestamp : 0 }}" data-updated="{{ $items->updated_at ? $items->updated_at->timestamp : 0 }}" data-stock="{{ $items->stock ?? 0 }}" data-price="{{ $items->sale_price ?? $items->price ?? 45600 }}">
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
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Block 6 (Tile 12 + Banner) --}}
                @if($chunkProduct->count() > 11)
                    @php $item11 = $chunkProduct->values()->get(11); @endphp
                    @if($item11)
                        <div class="product-grid-row grid grid-cols-1 md:grid-cols-2 py-12 px-6 md:px-8 items-center justify-items-center">
                            <div class="w-full max-w-md mx-auto order-2">
                                <div class="product-item-card w-full" data-colors='@json($getColorNames($item11))' data-materials='@json($getMaterialNames($item11))' data-line="{{ $getLineName($item11) }}" data-sub-slug="{{ $getSubSlug($item11) }}" data-created="{{ $item11->created_at ? $item11->created_at->timestamp : 0 }}" data-updated="{{ $item11->updated_at ? $item11->updated_at->timestamp : 0 }}" data-stock="{{ $item11->stock ?? 0 }}" data-price="{{ $item11->sale_price ?? $item11->price ?? 45600 }}">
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
                                </div>
                            </div>
                            <img src="{{ asset('assets/images/category/three.png') }}" alt="Back" />
                        </div>
                    @endif
                @endif

                {{-- Block 7 (Tiles 13, 14 of chunk) --}}
                @if($chunkProduct->count() > 12 && $chunkProduct->slice(12, 2)->count() > 0)
                    <div class="product-grid-row grid grid-cols-1 md:grid-cols-2 gap-5 pt-12 px-6 md:px-8 max-w-6xl mx-auto">
                        @foreach($chunkProduct->slice(12, 2) as $items)
                            <div class="product-item-card w-full" data-colors='@json($getColorNames($items))' data-materials='@json($getMaterialNames($items))' data-line="{{ $getLineName($items) }}" data-sub-slug="{{ $getSubSlug($items) }}" data-created="{{ $items->created_at ? $items->created_at->timestamp : 0 }}" data-updated="{{ $items->updated_at ? $items->updated_at->timestamp : 0 }}" data-stock="{{ $items->stock ?? 0 }}" data-price="{{ $items->sale_price ?? $items->price ?? 45600 }}">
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
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    <div class="max-w-md mx-auto px-6 md:px-14 text-black text-center font-medium space-y-4 pt-20 pb-10">
        <p class="text-[0.75rem]"><span id="visibleProductCount">{{ $initialVisibleCount }}</span> / {{ $totalCount }}</p>
        <button type="button" id="loadMoreBtn" onclick="loadNextChunk()" class="text-[0.875rem] font-medium text-black hover:underline cursor-pointer border-0 bg-transparent p-0 {{ $productCollection->count() <= 14 ? 'hidden' : '' }}">
            Load more products
        </button>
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
    function loadNextChunk() {
        const hiddenChunk = document.querySelector('.product-chunk-block.hidden');
        if (hiddenChunk) {
            hiddenChunk.classList.remove('hidden');
        }

        updateVisibleProductCount();

        const remainingHidden = document.querySelectorAll('.product-chunk-block.hidden');
        const loadBtn = document.getElementById('loadMoreBtn');
        if (remainingHidden.length === 0 && loadBtn) {
            loadBtn.classList.add('hidden');
        }
    }

    function updateVisibleProductCount() {
        const visibleCards = document.querySelectorAll('.product-chunk-block:not(.hidden) .product-item-card:not([style*="display: none"])');
        const countSpan = document.getElementById('visibleProductCount');
        if (countSpan) {
            countSpan.textContent = visibleCards.length;
        }
    }
</script>

<script>
    function renderSelectedFilters() {
        const container = document.getElementById("selectedFilters");
        if (!container) return;
        container.innerHTML = "";

        if (!window.appliedFilters) {
            window.appliedFilters = {};
        }

        const entries = Object.entries(window.appliedFilters);
        const hasFilters = entries.some(([sec, vals]) => Array.isArray(vals) && vals.length > 0);

        if (!hasFilters) {
            container.classList.add("hidden");
            return;
        }

        container.classList.remove("hidden");

        entries.forEach(([section, values]) => {
            if (Array.isArray(values)) {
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
            }
        });
    }
</script>

<script>
    function removeFilter(section, value) {
        if (window.appliedFilters && window.appliedFilters[section]) {
            window.appliedFilters[section] = window.appliedFilters[section].filter(v => v !== value);
            if (window.appliedFilters[section].length === 0) {
                delete window.appliedFilters[section];
            }
        }

        document.querySelectorAll(
            `input[data-section="${section}"][data-label="${value}"]`
        ).forEach(cb => cb.checked = false);

        if (typeof updateAllSectionCounts === 'function') {
            updateAllSectionCounts();
        } else if (typeof updateSectionCount === 'function') {
            updateSectionCount(section);
            if (typeof updateTotalFilterCount === 'function') updateTotalFilterCount();
        }

        renderSelectedFilters();
        if (typeof applyFilters === 'function') {
            applyFilters();
        }
    }
</script>
