@php
    $allDbColors = \App\Models\Color::all()->map(function($col) {
        $productCount = \App\Models\ProductVariant::where('color_id', $col->id)->distinct('product_id')->count('product_id');
        return [
            'id' => $col->id,
            'name' => $col->name,
            'color' => $col->code ?: '#000000',
            'count' => $productCount
        ];
    })->filter(function($col) {
        return $col['count'] > 0;
    })->values()->toArray();

    $allDbMaterials = \App\Models\Material::all()->map(function($mat) {
        $productCount = \DB::table('product_materials')->where('material_id', $mat->id)->distinct('product_id')->count('product_id');
        return [
            'id' => $mat->id,
            'name' => $mat->name,
            'count' => $productCount
        ];
    })->filter(function($mat) {
        return $mat['count'] > 0;
    })->values()->toArray();

    $allDbLines = \App\Models\Line::all()->map(function($line) {
        $productCount = \App\Models\Product::where('line_id', $line->id)->count();
        return [
            'id' => $line->id,
            'title' => $line->title,
            'count' => $productCount
        ];
    })->filter(function($line) {
        return $line['count'] > 0;
    })->values()->toArray();

    $currentSubSlug = request()->query('sub');
    $currentSearchParam = request()->query('search');

    $allDbSubCategories = \App\Models\SubCategory::all()->map(function($subCat) use ($currentSubSlug, $currentSearchParam) {
        $productCount = \App\Models\Product::where('sub_category_id', $subCat->id)->count();
        $isSelected = (!$currentSearchParam && $currentSubSlug && strtolower(trim($currentSubSlug)) === strtolower(trim($subCat->slug)));
        return [
            'id' => $subCat->id,
            'name' => $subCat->name,
            'slug' => $subCat->slug,
            'count' => $productCount,
            'is_selected' => $isSelected
        ];
    })->values()->toArray();
@endphp

<nav id="drawer"
    class="fixed top-0 right-0 w-full text-black z-[1200]
         translate-x-full
         h-screen flex flex-col cookie-reset overflow-hidden"
    style="visibility:hidden; pointer-events:none;">

    <div class="relative h-screen w-full">
        
        <div class="filter-backdrop hidden md:block absolute inset-0 h-screen bg-black/70 overflow-hidden overscroll-none"
            onclick="toggleDrawer()"></div>

        <div class="filter-panel absolute top-0 right-0 bg-background h-screen w-full md:w-1/2 flex flex-col overflow-hidden overscroll-none">
            
            <button onclick="toggleDrawer()"
                class="absolute top-6 right-8 text-3xl font-light text-black/60 hover:text-black z-50">
                &times;
            </button>

            <div class="pt-20 px-16 shrink-0">
                <h2 class="text-[1rem] uppercase tracking-wider font-bold">
                    Filters <span id="totalFilterCount" class="ml-3 hidden">(0)</span>
                </h2>
            </div>

            <div class="flex-1 px-16 mt-14 space-y-8 text-[14px] font-light overflow-y-auto custom-scroll pb-10">

                <div>
                    <div class="flex justify-between items-center cursor-pointer" onclick="toggleSection('categorySection')">
                        <span class="font-medium">By Category</span>
                        <span class="relative inline-block text-black/90">
                            <span class="absolute -top-1.5 left-1 text-black font-semibold hidden"
                                data-count-for="categorySection"></span>
                            <span class="gradient-border-new"></span>
                        </span>
                    </div>
                    <div id="categorySection" class="px-6 md:px-16 mt-1 hidden">
                        <div class="flex items-center gap-6 mb-7"><div class="flex-1 h-[1.5px] bg-dash-dot opacity-90"></div></div>
                        <div id="categoryGrid" class="grid grid-cols-1 sm:grid-cols-3 gap-y-10 gap-x-24"></div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between items-center cursor-pointer" onclick="toggleSection('colourSection')">
                        <span class="font-medium">By Colour</span>
                        <span class="relative inline-block text-black/90">
                            <span class="absolute -top-1.5 left-1 text-black font-semibold hidden"
                                data-count-for="colourSection"></span>
                            <span class="gradient-border"></span>
                        </span>
                    </div>
                    <div id="colourSection" class="px-6 md:px-16 mt-1 hidden">
                        <div class="flex items-center gap-6 mb-7"><div class="flex-1 h-[1.5px] bg-dash-dot opacity-90"></div></div>
                        <div id="colourGrid" class="grid grid-cols-1 sm:grid-cols-3 gap-y-10 gap-x-12"></div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between items-center cursor-pointer" onclick="toggleSection('materialSection')">
                        <span class="font-medium">By Material</span>
                        <span class="relative inline-block text-black/90">
                            <span class="absolute -top-1.5 left-1 text-black font-semibold hidden"
                                data-count-for="materialSection"></span>
                            <span class="gradient-border"></span>
                        </span>
                    </div>
                    <div id="materialSection" class="px-6 md:px-16 mt-1 hidden">
                        <div class="flex items-center gap-6 mb-7"><div class="flex-1 h-[1.5px] bg-dash-dot opacity-90"></div></div>
                        <div id="materialGrid" class="grid grid-cols-1 sm:grid-cols-3 gap-y-10 gap-x-24"></div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between items-center cursor-pointer" onclick="toggleSection('lineSection')">
                        <span class="font-medium">By Line</span>
                        <span class="relative inline-block text-black/90">
                            <span class="absolute -top-1.5 left-1 text-black font-semibold hidden"
                                data-count-for="lineSection"></span>
                            <span class="gradient-border"></span>
                        </span>
                    </div>
                    <div id="lineSection" class="px-6 md:px-16 mt-1 hidden">
                        <div class="flex items-center gap-6 mb-7"><div class="flex-1 h-[1.5px] bg-dash-dot opacity-90"></div></div>
                        <div id="lineGrid" class="grid grid-cols-1 sm:grid-cols-3 gap-y-10 gap-x-24"></div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between items-center cursor-pointer" onclick="toggleSection('sortSection')">
                        <span class="font-medium">Sort By</span>
                        <span class="relative inline-block text-black/90">
                            <span class="absolute -top-1.5 left-1 text-black font-semibold hidden"
                                data-count-for="sortSection"></span>
                            <span class="gradient-border-new"></span>
                        </span>
                    </div>
                    <div id="sortSection" class="px-6 md:px-16 mt-1 hidden">
                        <div class="flex items-center gap-6 mb-7"><div class="flex-1 h-[1.5px] bg-dash-dot opacity-90"></div></div>
                        <div id="sortGrid" class="grid grid-cols-1 sm:grid-cols-1 gap-y-10 gap-x-24"></div>
                    </div>
                </div>
            </div>

            <div class="shrink-0 pb-16 flex flex-col md:flex-row items-center justify-center gap-5 md:gap-16 pt-5 bg-background border-t border-gray-100">
                <button onclick="applyFilters()"
                    class="border border-primary hover:border-secondary/90 px-8 py-3 text-[1rem]
                     hover:bg-secondary/90 hover:text-white transition rounded">
                    Apply filter
                </button>
                <button onclick="clearFilters()"
                    class="border border-primary hover:border-secondary/90 px-8 py-3 text-[1rem]
                     hover:bg-secondary/90 hover:text-white transition rounded">
                    Clear filter
                </button>
            </div>

            <div class="absolute left-8 top-20 bottom-0 w-[1.5px] bg-dash-dot-v opacity-60 pointer-events-none"></div>
            <div class="absolute top-28 right-0 left-0 h-[1.5px] bg-dash-dot-h opacity-60 pointer-events-none"></div>
        </div>
    </div>
</nav>
<script>
    function updateTotalFilterCount() {
        const totalChecked =
            document.querySelectorAll('input[type="checkbox"]:checked').length;

        const totalEl = document.getElementById("totalFilterCount");

        if (!totalEl) return;

        if (totalChecked > 0) {
            totalEl.textContent = `(${totalChecked})`;
            totalEl.classList.remove("hidden");
        } else {
            totalEl.classList.add("hidden");
        }
    }
</script>


<script>
    function updateSectionCount(sectionId) {
        const section = document.getElementById(sectionId);
        if (!section) return;

        const checkedCount = section.querySelectorAll(
            'input[type="checkbox"]:checked'
        ).length;

        const counter = document.querySelector(
            `[data-count-for="${sectionId}"]`
        );

        if (!counter) return;

        if (checkedCount > 0) {
            counter.textContent = `(${checkedCount})`;
            counter.classList.remove("hidden");
        } else {
            counter.textContent = "";
            counter.classList.add("hidden");
        }
    }

    function updateAllSectionCounts() {
        const sections = ['categorySection', 'colourSection', 'materialSection', 'lineSection', 'sortSection'];
        sections.forEach(secId => {
            updateSectionCount(secId);
        });
        updateTotalFilterCount();
    }

    document.addEventListener("change", (e) => {
        if (e.target.type !== "checkbox") return;

        const section = e.target.closest("[id$='Section']");
        if (!section) return;

        updateSectionCount(section.id);
        updateTotalFilterCount();
    });
</script>


<script>
    document.addEventListener("DOMContentLoaded", () => {

        function checkboxTemplate(item, grid) {
            return `
        <label class="flex items-center gap-4 cursor-pointer select-none">
          <input
            type="checkbox"
            class="peer hidden"
            data-section="${grid}"
            data-label="${item.name}"
            >
          <span
            class="relative w-4 h-4 border border-black rounded-md
                   peer-checked:bg-background peer-checked:border-black
                   after:absolute after:opacity-0
                   after:left-[5px] after:top-[1.5px]
                   after:w-[4px] after:h-[9px]
                   after:border-r-2 after:border-b-2
                   after:border-gray-500
                   after:rotate-45
                   peer-checked:after:opacity-100">
          </span>     
            <span>
                ${item.name}
                ${item.count ? `<span class="text-gray-500">(${item.count})</span>` : ""}
            </span>

        </label>
      `;
        }

        function renderGrid(data, gridId, columnsCount = 3) {
            const grid = document.getElementById(gridId);
            if (!grid) return;

            const perColumn = Math.ceil(data.length / columnsCount);
            const columns = Array.from({
                    length: columnsCount
                }, (_, i) =>
                data.slice(i * perColumn, (i + 1) * perColumn)
            );

            columns.forEach(col => {
                const colDiv = document.createElement("div");
                colDiv.className = "space-y-10";

                col.forEach(item => {
                    colDiv.innerHTML += checkboxTemplate(item, grid);
                });

                grid.appendChild(colDiv);
            });
        }
        const categories = Array(3).fill([{
                name: "Stalls",
                count: 2
            },
            {
                name: "Mufflers",
                count: 2
            },
            {
                name: "Capes",
                count: 2
            },
            {
                name: "Covers",
                count: 2
            }
        ]).flat();

        const material = Array(3).fill([{
                name: "Cotton",
                count: 2
            },
            {
                name: "Linen",
                count: 2
            },
            {
                name: "Wool",
                count: 2
            },
            {
                name: "Silk",
                count: 2
            }
        ]).flat();

        const line = Array(3).fill([{
                name: "Ivy L",
                count: 2
            },
            {
                name: "Ruby",
                count: 2
            },
            {
                name: "Mono",
                count: 2
            },
            {
                name: "Clove",
                count: 2
            }
        ]).flat();

        const sortOptions = [
            { name: "New Arrivals", value: "new-arrivals" },
            { name: "Ascendent", value: "ascendent" },
            { name: "Descendent", value: "descendent" },
            { name: "Remove \"SOLD OUT\"", value: "remove-sold-out" }
        ];

        const sortGrid = document.getElementById("sortGrid");
        if (sortGrid) {
            sortGrid.innerHTML = '';
            sortOptions.forEach(opt => {
                sortGrid.innerHTML += `
                    <label class="flex items-center gap-4 cursor-pointer select-none">
                        <input
                            type="checkbox"
                            class="peer hidden sort-filter-checkbox"
                            data-section="sortSection"
                            data-sort-value="${opt.value}"
                            data-label="${opt.name}"
                            onchange="updateSectionCount('sortSection', 'sortCount')"
                        >
                        <span class="relative w-4 h-4 border border-black rounded-md
                            peer-checked:bg-background peer-checked:border-black
                            after:absolute after:opacity-0
                            after:left-[5px] after:top-[1.5px]
                            after:w-[4px] after:h-[9px]
                            after:border-r-2 after:border-b-2
                            after:border-gray-500 after:rotate-45
                            peer-checked:after:opacity-100">
                        </span>
                        <span class="text-sm font-medium text-slate-800">${opt.name}</span>
                    </label>
                `;
            });
        }

        const currentSubParam = @json($currentSubSlug);
        const currentSearchParam = @json($currentSearchParam);
        const subCategories = @json($allDbSubCategories);
        const catGrid = document.getElementById("categoryGrid");
        
        if (catGrid && subCategories && subCategories.length) {
            catGrid.innerHTML = '';
            subCategories.forEach(item => {
                const isChecked = currentSearchParam ? false : item.is_selected;
                const isDisabled = (!currentSearchParam && currentSubParam && !isChecked) ? 'disabled' : '';
                const disabledClass = isDisabled ? 'opacity-40 cursor-not-allowed' : 'cursor-pointer';

                catGrid.innerHTML += `
                    <label class="flex items-center gap-4 ${disabledClass} select-none">
                        <input
                            type="checkbox"
                            class="peer hidden category-filter-checkbox"
                            data-section="categorySection"
                            data-sub-slug="${item.slug}"
                            data-label="${item.name}"
                            ${isChecked ? 'checked' : ''}
                            ${isDisabled}
                            onchange="updateSectionCount('categorySection', 'categoryCount')"
                        >
                        <span class="relative w-4 h-4 border border-black rounded-md
                            peer-checked:bg-background peer-checked:border-black
                            after:absolute after:opacity-0
                            after:left-[5px] after:top-[1.5px]
                            after:w-[4px] after:h-[9px]
                            after:border-r-2 after:border-b-2
                            after:border-gray-500 after:rotate-45
                            peer-checked:after:opacity-100">
                        </span>
                        <span class="flex items-center gap-1">
                            <span class="text-sm font-medium text-slate-800">${item.name}</span>
                            <span class="text-gray-500 text-xs">(${item.count})</span>
                        </span>
                    </label>
                `;
            });

            if (!currentSearchParam && currentSubParam) {
                updateSectionCount('categorySection', 'categoryCount');
            }
        }

        const materials = @json($allDbMaterials);
        const matGrid = document.getElementById("materialGrid");
        if (matGrid && materials && materials.length) {
            matGrid.innerHTML = '';
            materials.forEach(item => {
                matGrid.innerHTML += `
                    <label class="flex items-center gap-4 cursor-pointer select-none">
                        <input
                            type="checkbox"
                            class="peer hidden material-filter-checkbox"
                            data-section="materialSection"
                            data-material-name="${item.name.toLowerCase()}"
                            data-label="${item.name}"
                            onchange="updateSectionCount('materialSection', 'materialCount')"
                        >
                        <span class="relative w-4 h-4 border border-black rounded-md
                            peer-checked:bg-background peer-checked:border-black
                            after:absolute after:opacity-0
                            after:left-[5px] after:top-[1.5px]
                            after:w-[4px] after:h-[9px]
                            after:border-r-2 after:border-b-2
                            after:border-gray-500 after:rotate-45
                            peer-checked:after:opacity-100">
                        </span>
                        <span class="flex items-center gap-1">
                            <span class="text-sm font-medium text-slate-800">${item.name}</span>
                            <span class="text-gray-500 text-xs">(${item.count})</span>
                        </span>
                    </label>
                `;
            });
        }

        const linesData = @json($allDbLines);
        const lGrid = document.getElementById("lineGrid");
        if (lGrid && linesData && linesData.length) {
            lGrid.innerHTML = '';
            linesData.forEach(item => {
                lGrid.innerHTML += `
                    <label class="flex items-center gap-4 cursor-pointer select-none">
                        <input
                            type="checkbox"
                            class="peer hidden line-filter-checkbox"
                            data-section="lineSection"
                            data-line-name="${item.title.toLowerCase()}"
                            data-label="${item.title}"
                            onchange="updateSectionCount('lineSection', 'lineCount')"
                        >
                        <span class="relative w-4 h-4 border border-black rounded-md
                            peer-checked:bg-background peer-checked:border-black
                            after:absolute after:opacity-0
                            after:left-[5px] after:top-[1.5px]
                            after:w-[4px] after:h-[9px]
                            after:border-r-2 after:border-b-2
                            after:border-gray-500 after:rotate-45
                            peer-checked:after:opacity-100">
                        </span>
                        <span class="flex items-center gap-1">
                            <span class="text-sm font-medium text-slate-800">${item.title}</span>
                            <span class="text-gray-500 text-xs">(${item.count})</span>
                        </span>
                    </label>
                `;
            });
        }

        // Calculate live counts based on current page product list
        updateFilterCounts();
    });

    function updateFilterCounts() {
        const cards = window.allProductCardNodes || Array.from(document.querySelectorAll('.product-item-card'));
        if (!cards || cards.length === 0) return;

        // 1. Color Counts
        const colorCounts = {};
        cards.forEach(card => {
            let colors = [];
            try { colors = JSON.parse(card.getAttribute('data-colors') || '[]'); } catch(e) {}
            colors.forEach(c => {
                const name = (c || '').toLowerCase().trim();
                if (name) colorCounts[name] = (colorCounts[name] || 0) + 1;
            });
        });

        document.querySelectorAll('#colourGrid .color-filter-checkbox').forEach(cb => {
            const colorName = (cb.getAttribute('data-color-name') || '').toLowerCase().trim();
            const countSpan = cb.closest('label').querySelector('.text-gray-500');
            const count = colorCounts[colorName] || 0;
            if (countSpan) countSpan.textContent = `(${count})`;
        });

        // 2. Material Counts
        const materialCounts = {};
        cards.forEach(card => {
            let materials = [];
            try { materials = JSON.parse(card.getAttribute('data-materials') || '[]'); } catch(e) {}
            materials.forEach(m => {
                const name = (m || '').toLowerCase().trim();
                if (name) materialCounts[name] = (materialCounts[name] || 0) + 1;
            });
        });

        document.querySelectorAll('#materialGrid .material-filter-checkbox').forEach(cb => {
            const matName = (cb.getAttribute('data-material-name') || '').toLowerCase().trim();
            const countSpan = cb.closest('label').querySelector('.text-gray-500');
            const count = materialCounts[matName] || 0;
            if (countSpan) countSpan.textContent = `(${count})`;
        });

        // 3. Line Counts
        const lineCounts = {};
        cards.forEach(card => {
            const lineName = (card.getAttribute('data-line') || '').toLowerCase().trim();
            if (lineName) lineCounts[lineName] = (lineCounts[lineName] || 0) + 1;
        });

        document.querySelectorAll('#lineGrid .line-filter-checkbox').forEach(cb => {
            const lineName = (cb.getAttribute('data-line-name') || '').toLowerCase().trim();
            const countSpan = cb.closest('label').querySelector('.text-gray-500');
            const count = lineCounts[lineName] || 0;
            if (countSpan) countSpan.textContent = `(${count})`;
        });

        // 4. Category / Subcategory Counts
        const catCounts = {};
        cards.forEach(card => {
            const subSlug = (card.getAttribute('data-sub-slug') || '').toLowerCase().trim();
            if (subSlug) catCounts[subSlug] = (catCounts[subSlug] || 0) + 1;
        });

        document.querySelectorAll('#categoryGrid .category-filter-checkbox').forEach(cb => {
            const subSlug = (cb.getAttribute('data-sub-slug') || '').toLowerCase().trim();
            const countSpan = cb.closest('label').querySelector('.text-gray-500');
            const count = catCounts[subSlug] !== undefined ? catCounts[subSlug] : (cb.checked ? cards.length : 0);
            if (countSpan) countSpan.textContent = `(${count})`;
        });
    }
</script>


<script>
    document.addEventListener("DOMContentLoaded", () => {
        const colours = @json($allDbColors);
        const grid = document.getElementById("colourGrid");
        if (grid && colours && colours.length) {
            grid.innerHTML = '';
            colours.forEach(item => {
                grid.innerHTML += `
      <label class="flex items-center gap-4 cursor-pointer select-none">
        <input
            type="checkbox"
            class="peer hidden color-filter-checkbox"
            data-section="colourSection"
            data-color-name="${item.name.toLowerCase()}"
            data-label="${item.name}"
            onchange="updateSectionCount('colourSection', 'colourCount')"
        >
        <span class="relative w-4 h-4 border border-black rounded-md
            peer-checked:bg-background peer-checked:border-black
            after:absolute after:opacity-0
            after:left-[5px] after:top-[1.5px]
            after:w-[4px] after:h-[9px]
            after:border-r-2 after:border-b-2
            after:border-gray-500 after:rotate-45
            peer-checked:after:opacity-100">
        </span>      
        <span 
          class="w-10 h-10 rounded-md shadow-md border"
          style="background-color:${item.color}">
        </span>
        <span class="flex flex-col -mt-2 -ml-2">
            <span>${item.name}</span>
            <span class="text-gray-500 text-sm">(${item.count})</span>
        </span>
      </label>
    `;
            });
        }
    });
</script>


<script>
    function toggleSection(activeId) {
        const sections = [
            "categorySection",
            "colourSection",
            "materialSection",
            "lineSection",
            "sortSection"
        ];

        sections.forEach(id => {
            const el = document.getElementById(id);
            if (!el) return;
            if (id === activeId) {
                el.classList.toggle("hidden");
            } else {
                el.classList.add("hidden");
            }
        });
    }
</script>


<style>
    #drawer {
        translate: none !important;
        transform: none !important;
        pointer-events: none;
        visibility: hidden;
        transition: visibility 0s linear 500ms;
    }

    #drawer.translate-x-0 {
        pointer-events: auto !important;
        visibility: visible !important;
        transition-delay: 0s;
    }

    #drawer .filter-backdrop {
        /* opacity: 0;
        transition: opacity 220ms ease; */
    }

    #drawer .filter-panel {
        transform: translateX(100%);
        transition: transform 500ms cubic-bezier(0.86, 0, 0.07, 1);
        /* will-change: transform;
        pointer-events: auto;
        box-shadow: -24px 0 60px rgba(0, 0, 0, 0.18); */
    }

    #drawer.translate-x-0 .filter-backdrop {
        /* opacity: 1; */
    }

    #drawer.translate-x-0 .filter-panel {
        transform: translateX(0);
    }

    .custom-scroll::-webkit-scrollbar {
        width: 4px;
    }

    .custom-scroll::-webkit-scrollbar-track {
        background: transparent;
    }

    .custom-scroll::-webkit-scrollbar-thumb {
        background-color: rgba(0, 0, 0, 0.4);
        border-radius: 10px;
    }

    .custom-scroll {
        scrollbar-width: thin;
        scrollbar-color: rgba(0, 0, 0, 0.4) transparent;
    }
</style>

<style>
    .gradient-border {
        display: inline-block;
        width: 2rem;
        height: 0.09375rem;
        background: linear-gradient(to right,
                #696e83 0% 12%,
                transparent 12% 20%,

                #696e83 20% 48%,
                transparent 48% 58%,

                #696e83 58% 64%,
                transparent 64% 72%,

                #696e83 72% 78%,
                transparent 78% 100%);
    }
</style>

<style>
    .gradient-border-new {
        display: inline-block;
        width: 2rem;
        height: 0.1rem;
        background: linear-gradient(to right,
                #696e83 0% 12%,
                transparent 12% 20%,

                #696e83 20% 48%,
                transparent 48% 58%,

                #696e83 58% 64%,
                transparent 64% 72%,

                #696e83 72% 78%,
                transparent 78% 100%);
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        if (!window.allProductCardNodes) {
            const initialCards = document.querySelectorAll('.product-item-card');
            window.allProductCardNodes = Array.from(initialCards).map(card => card.cloneNode(true));
        }
    });

    function relayoutFilteredProducts(matchingCards) {
        const container = document.getElementById('productGridContainer');
        if (!container) return;

        container.innerHTML = '';

        const bannerImageSrc = "{{ asset('assets/images/category/three.png') }}";

        const chunks = [];
        for (let i = 0; i < matchingCards.length; i += 14) {
            chunks.push(matchingCards.slice(i, i + 14));
        }

        chunks.forEach((chunk, chunkIndex) => {
            const chunkDiv = document.createElement('div');
            chunkDiv.className = `product-chunk-block ${chunkIndex > 0 ? 'hidden' : ''}`;
            chunkDiv.setAttribute('data-chunk-index', chunkIndex);

            // Block 1 (Tiles 1, 2, 3 -> slice 0..3)
            const slice1 = chunk.slice(0, 3);
            if (slice1.length > 0) {
                const row1 = document.createElement('div');
                row1.className = 'product-grid-row grid grid-cols-2 md:grid-cols-3 gap-5 pt-12 px-6 md:px-8';
                slice1.forEach(card => row1.appendChild(card.cloneNode(true)));
                chunkDiv.appendChild(row1);
            }

            // Block 2 (Tiles 4, 5 -> slice 3..5)
            const slice2 = chunk.slice(3, 5);
            if (slice2.length > 0) {
                const row2 = document.createElement('div');
                row2.className = 'product-grid-row grid grid-cols-1 md:grid-cols-2 gap-5 pt-12 px-6 md:px-8 max-w-6xl mx-auto';
                slice2.forEach(card => row2.appendChild(card.cloneNode(true)));
                chunkDiv.appendChild(row2);
            }

            // Block 3 (Tile 6 + Banner -> item index 5)
            if (chunk.length > 5 && chunk[5]) {
                const row3 = document.createElement('div');
                row3.className = 'product-grid-row grid grid-cols-1 md:grid-cols-2 py-12 px-6 md:px-8 items-center justify-items-center';
                
                const cardWrapper = document.createElement('div');
                cardWrapper.className = 'w-full max-w-md mx-auto';
                cardWrapper.appendChild(chunk[5].cloneNode(true));
                
                const bannerImg = document.createElement('img');
                bannerImg.src = bannerImageSrc;
                bannerImg.alt = 'Back';

                row3.appendChild(cardWrapper);
                row3.appendChild(bannerImg);
                chunkDiv.appendChild(row3);
            }

            // Block 4 (Tiles 7, 8, 9 -> slice 6..9)
            const slice4 = chunk.slice(6, 9);
            if (slice4.length > 0) {
                const row4 = document.createElement('div');
                row4.className = 'product-grid-row grid grid-cols-2 md:grid-cols-3 gap-5 pt-12 px-6 md:px-8';
                slice4.forEach(card => row4.appendChild(card.cloneNode(true)));
                chunkDiv.appendChild(row4);
            }

            // Block 5 (Tiles 10, 11 -> slice 9..11)
            const slice5 = chunk.slice(9, 11);
            if (slice5.length > 0) {
                const row5 = document.createElement('div');
                row5.className = 'product-grid-row grid grid-cols-1 md:grid-cols-2 gap-5 pt-12 px-6 md:px-8 max-w-6xl mx-auto';
                slice5.forEach(card => row5.appendChild(card.cloneNode(true)));
                chunkDiv.appendChild(row5);
            }

            // Block 6 (Tile 12 + Banner -> item index 11)
            if (chunk.length > 11 && chunk[11]) {
                const row6 = document.createElement('div');
                row6.className = 'product-grid-row grid grid-cols-1 md:grid-cols-2 py-12 px-6 md:px-8 items-center justify-items-center';
                
                const cardWrapper = document.createElement('div');
                cardWrapper.className = 'w-full max-w-md mx-auto order-2';
                cardWrapper.appendChild(chunk[11].cloneNode(true));
                
                const bannerImg = document.createElement('img');
                bannerImg.src = bannerImageSrc;
                bannerImg.alt = 'Back';

                row6.appendChild(cardWrapper);
                row6.appendChild(bannerImg);
                chunkDiv.appendChild(row6);
            }

            // Block 7 (Tiles 13, 14 -> slice 12..14)
            const slice7 = chunk.slice(12, 14);
            if (slice7.length > 0) {
                const row7 = document.createElement('div');
                row7.className = 'product-grid-row grid grid-cols-1 md:grid-cols-2 gap-5 pt-12 px-6 md:px-8 max-w-6xl mx-auto';
                slice7.forEach(card => row7.appendChild(card.cloneNode(true)));
                chunkDiv.appendChild(row7);
            }

            container.appendChild(chunkDiv);
        });

        // Ensure all cards inside new layout are displayed
        container.querySelectorAll('.product-item-card').forEach(c => c.style.display = '');

        const totalMatching = matchingCards.length;
        const initialVisible = Math.min(14, totalMatching);

        const countSpan = document.getElementById('visibleProductCount');
        if (countSpan) {
            countSpan.textContent = initialVisible;
        }

        const loadBtn = document.getElementById('loadMoreBtn');
        if (loadBtn) {
            if (totalMatching <= 14) {
                loadBtn.classList.add('hidden');
            } else {
                loadBtn.classList.remove('hidden');
            }
        }
    }

    function applyFilters() {
        window.appliedFilters = {};

        if (!window.allProductCardNodes || window.allProductCardNodes.length === 0) {
            const initialCards = document.querySelectorAll('.product-item-card');
            window.allProductCardNodes = Array.from(initialCards).map(card => card.cloneNode(true));
        }

        const checkedColorInputs = document.querySelectorAll('#colourGrid input[type="checkbox"]:checked');
        const selectedColorNames = Array.from(checkedColorInputs).map(cb => (cb.getAttribute('data-color-name') || '').toLowerCase().trim()).filter(Boolean);

        const checkedMaterialInputs = document.querySelectorAll('#materialGrid input[type="checkbox"]:checked');
        const selectedMaterialNames = Array.from(checkedMaterialInputs).map(cb => (cb.getAttribute('data-material-name') || '').toLowerCase().trim()).filter(Boolean);

        const checkedLineInputs = document.querySelectorAll('#lineGrid input[type="checkbox"]:checked');
        const selectedLineNames = Array.from(checkedLineInputs).map(cb => (cb.getAttribute('data-line-name') || '').toLowerCase().trim()).filter(Boolean);

        const checkedCategoryInputs = document.querySelectorAll('#categoryGrid input[type="checkbox"]:checked');
        const selectedCategorySlugs = Array.from(checkedCategoryInputs).map(cb => (cb.getAttribute('data-sub-slug') || '').toLowerCase().trim()).filter(Boolean);

        const checkedSortInputs = document.querySelectorAll('#sortGrid input[type="checkbox"]:checked');
        const selectedSortValues = Array.from(checkedSortInputs).map(cb => cb.getAttribute('data-sort-value')).filter(Boolean);

        if (selectedColorNames.length > 0) {
            window.appliedFilters['colourSection'] = Array.from(checkedColorInputs).map(cb => cb.getAttribute('data-label'));
        }
        if (selectedMaterialNames.length > 0) {
            window.appliedFilters['materialSection'] = Array.from(checkedMaterialInputs).map(cb => cb.getAttribute('data-label'));
        }
        if (selectedLineNames.length > 0) {
            window.appliedFilters['lineSection'] = Array.from(checkedLineInputs).map(cb => cb.getAttribute('data-label'));
        }
        if (selectedCategorySlugs.length > 0) {
            window.appliedFilters['categorySection'] = Array.from(checkedCategoryInputs).map(cb => cb.getAttribute('data-label'));
        }
        if (selectedSortValues.length > 0) {
            window.appliedFilters['sortSection'] = Array.from(checkedSortInputs).map(cb => cb.getAttribute('data-label'));
        }

        let matchingCards = window.allProductCardNodes.filter(card => {
            let productColors = [];
            let productMaterials = [];
            let productLine = (card.getAttribute('data-line') || '').toLowerCase().trim();
            let productSubSlug = (card.getAttribute('data-sub-slug') || '').toLowerCase().trim();
            let productStock = parseInt(card.getAttribute('data-stock') || '0', 10);

            try {
                productColors = JSON.parse(card.getAttribute('data-colors') || '[]');
            } catch(e) { productColors = []; }
            try {
                productMaterials = JSON.parse(card.getAttribute('data-materials') || '[]');
            } catch(e) { productMaterials = []; }

            productColors = productColors.map(c => (c || '').toLowerCase().trim());
            productMaterials = productMaterials.map(m => (m || '').toLowerCase().trim());

            const matchesColor = selectedColorNames.length === 0 || selectedColorNames.some(c => productColors.includes(c));
            const matchesMaterial = selectedMaterialNames.length === 0 || selectedMaterialNames.some(m => productMaterials.includes(m));
            const matchesLine = selectedLineNames.length === 0 || selectedLineNames.includes(productLine);
            const matchesCategory = selectedCategorySlugs.length === 0 || selectedCategorySlugs.includes(productSubSlug);

            if (selectedSortValues.includes('remove-sold-out') && productStock <= 0) {
                return false;
            }

            return matchesColor && matchesMaterial && matchesLine && matchesCategory;
        });

        if (selectedSortValues.includes('new-arrivals')) {
            matchingCards.sort((a, b) => {
                const tA = parseInt(a.getAttribute('data-created') || '0', 10);
                const tB = parseInt(b.getAttribute('data-created') || '0', 10);
                return tB - tA;
            });
        } else if (selectedSortValues.includes('ascendent')) {
            matchingCards.sort((a, b) => {
                const pA = parseFloat(a.getAttribute('data-price') || '0');
                const pB = parseFloat(b.getAttribute('data-price') || '0');
                return pA - pB;
            });
        } else if (selectedSortValues.includes('descendent')) {
            matchingCards.sort((a, b) => {
                const pA = parseFloat(a.getAttribute('data-price') || '0');
                const pB = parseFloat(b.getAttribute('data-price') || '0');
                return pB - pA;
            });
        }

        // Rearrange matching products in series cleanly
        relayoutFilteredProducts(matchingCards);

        // Update selected filters chips bar via renderSelectedFilters
        if (typeof renderSelectedFilters === 'function') {
            renderSelectedFilters();
        }

        // Update total count header text
        const headerCountEl = document.getElementById('headerProductCount');
        if (headerCountEl) {
            const baseTitle = headerCountEl.getAttribute('data-base-title') || 'Products';
            headerCountEl.textContent = `${baseTitle} (${matchingCards.length})`;
        }

        if (typeof updateAllSectionCounts === 'function') {
            updateAllSectionCounts();
        } else {
            updateTotalFilterCount();
        }
        toggleDrawer();
    }

    function clearFilters() {
        window.appliedFilters = {};

        document.querySelectorAll('input[type="checkbox"]').forEach(cb => {
            if (!cb.disabled) {
                cb.checked = false;
            }
        });

        if (typeof updateAllSectionCounts === 'function') {
            updateAllSectionCounts();
        } else {
            updateTotalFilterCount();
        }

        if (typeof renderSelectedFilters === 'function') {
            renderSelectedFilters();
        } else {
            const chipsContainer = document.getElementById('selectedFilters');
            if (chipsContainer) {
                chipsContainer.innerHTML = '';
                chipsContainer.classList.add('hidden');
            }
        }

        if (window.allProductCardNodes && window.allProductCardNodes.length > 0) {
            relayoutFilteredProducts(window.allProductCardNodes);
        }

        const headerCountEl = document.getElementById('headerProductCount');
        if (headerCountEl) {
            const baseTitle = headerCountEl.getAttribute('data-base-title') || 'Products';
            const baseCount = headerCountEl.getAttribute('data-base-count') || (window.allProductCardNodes ? window.allProductCardNodes.length : 14);
            headerCountEl.textContent = `${baseTitle} (${baseCount})`;
        }

        toggleDrawer();
    }
</script>
