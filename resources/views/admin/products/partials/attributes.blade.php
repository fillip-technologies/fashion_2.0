<!-- SECTION 4: PRODUCT ATTRIBUTES (COLOR, SIZE, LINE & MATERIAL) -->
@php
    $existingColors = [];
    if (isset($product) && $product->relationLoaded('variants') && $product->variants->isNotEmpty()) {
        foreach ($product->variants as $var) {
            if ($var->color) {
                $existingColors[$var->color->name] = $var->color->code ?: '#000000';
            }
        }
    }
    if (empty($existingColors) && isset($product) && !empty($product->color)) {
        $names = array_filter(array_map('trim', explode(',', $product->color)));
        foreach ($names as $n) {
            $cModel = \App\Models\Color::where('name', $n)->first();
            $existingColors[$n] = $cModel ? ($cModel->code ?: '#000000') : '#000000';
        }
    }
    if (empty($existingColors)) {
        $existingColors = [
            'Black' => '#111111',
            'Navy Blue' => '#1B2A4A',
            'Olive Green' => '#4A5D4E'
        ];
    }
    
    $defaultSize  = isset($product) ? ($product->size  ?: ($product->variants ? $product->variants->pluck('size.name')->filter()->unique()->implode(', ')  : '')) : '';
    $presetSizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL', '3XL', 'ONE SIZE'];
    $selectedSizesArray = array_filter(array_map('trim', explode(',', str_replace(['[', ']', '"'], '', $defaultSize))));
    if (empty($selectedSizesArray)) {
        $selectedSizesArray = ['S', 'M', 'L', 'XL'];
    }
    $allPillSizes = array_unique(array_merge($presetSizes, $selectedSizesArray));

    $allLines = $lines ?? \App\Models\Line::all();
    $allMaterials = $materials ?? \App\Models\Material::all();
    $selectedMaterialIds = isset($product) && $product->relationLoaded('materials') ? $product->materials->pluck('id')->toArray() : [];
@endphp

<div class="card bg-white rounded-2xl p-6 shadow-sm border border-slate-100 mb-6">
    <div class="flex items-center gap-3 mb-5 pb-3 border-b border-slate-100">
        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-lg">
            <i class="fas fa-sliders-h"></i>
        </div>
        <div>
            <h3 class="text-base font-semibold text-slate-800">Product Attributes</h3>
            <p class="text-xs text-slate-400">Manage colors, sizes, line collection, and product materials with options to add new entries</p>
        </div>
    </div>

    <!-- ROW 1: COLORS & SIZES -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <!-- Colors Section with Color Picker Table -->
        <div class="form-group">
            <div class="flex items-center justify-between mb-2">
                <label class="font-semibold text-sm text-slate-700 block">
                    Available Colors & Swatches <span class="required text-red-500">*</span>
                </label>
                <button type="button" onclick="addColorRow()" class="px-3 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold flex items-center gap-1 transition-all border border-slate-200 cursor-pointer">
                    <i class="fas fa-plus text-xs"></i> Add Color
                </button>
            </div>

            <!-- Hidden field for color validation compatibility -->
            <input type="hidden" name="color" id="colorHiddenInput" value="{{ old('color', implode(', ', array_keys($existingColors))) }}">

            <div id="colorRowsContainer" class="space-y-2.5 mb-2 max-h-64 overflow-y-auto pr-1">
                @foreach($existingColors as $cName => $cCode)
                    <div class="color-row flex items-center gap-2 p-2 bg-slate-50 rounded-xl border border-slate-200">
                        <input type="color" class="color-picker-input w-10 h-10 rounded-lg border-0 cursor-pointer bg-transparent p-0 flex-shrink-0" value="{{ $cCode }}" onchange="syncColorCode(this)">
                        <input type="text" class="form-control text-xs font-semibold uppercase font-mono w-24 text-center color-code-input" name="color_codes[]" value="{{ $cCode }}" placeholder="#000000" oninput="syncColorPicker(this)">
                        <input type="text" class="form-control text-sm w-full color-name-input" name="color_names[]" value="{{ $cName }}" placeholder="Color Name (e.g. Navy Blue)" required oninput="updateHiddenColorField()">
                        <button type="button" onclick="removeColorRow(this)" class="w-8 h-8 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center flex-shrink-0 transition-all cursor-pointer">
                            <i class="fas fa-trash-alt text-xs"></i>
                        </button>
                    </div>
                @endforeach
            </div>
            <small class="hint-text text-slate-400 text-xs">Select color codes with color picker or hex code to save directly into the database.</small>
            @error('color')
                <span class="error-message text-xs text-red-500 mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Sizes Section with Interactive Pill Selection -->
        <div class="form-group">
            <div class="flex items-center justify-between mb-2">
                <label class="font-semibold text-sm text-slate-700 block">
                    Available Sizes <span class="required text-red-500">*</span>
                </label>
                <span class="text-xs text-slate-400 font-medium">Click to select/deselect sizes</span>
            </div>

            <input type="hidden" name="size" id="sizeHiddenInput" value="{{ implode(', ', $selectedSizesArray) }}" required>

            <div id="sizePillContainer" class="flex flex-wrap gap-2 mb-3 p-3 bg-slate-50 rounded-xl border border-slate-200 min-h-[58px] items-center">
                @foreach($allPillSizes as $sz)
                    @php $isActive = in_array($sz, $selectedSizesArray); @endphp
                    <button type="button" 
                        data-size="{{ $sz }}" 
                        onclick="toggleSizePill(this)" 
                        class="size-pill-btn px-4 py-2 rounded-xl text-xs font-bold transition-all border cursor-pointer {{ $isActive ? 'bg-slate-900 text-white border-slate-900 shadow-sm' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-100' }}">
                        {{ $sz }}
                    </button>
                @endforeach
            </div>

            <div class="flex gap-2 items-center">
                <input type="text" id="customSizeInput" class="form-control text-xs py-2 w-full" placeholder="Add custom size (e.g. 42 Short, UK 10)">
                <button type="button" onclick="addCustomSizePill()" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-semibold whitespace-nowrap transition-all cursor-pointer flex items-center gap-1">
                    <i class="fas fa-plus text-xs"></i> Add Size
                </button>
            </div>
            <small class="hint-text text-slate-400 text-xs mt-1 block">Click pill options above to select sizes for this product.</small>
            @error('size')
                <span class="error-message text-xs text-red-500 mt-1 block">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <!-- ROW 2: LINE & MATERIALS -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-5 border-t border-slate-100">
        <!-- Line Selection & Creator -->
        <div class="form-group">
            <div class="flex items-center justify-between mb-2">
                <label for="line_id" class="font-semibold text-sm text-slate-700 block">
                    Product Line Collection
                </label>
                <button type="button" onclick="toggleNewLineInput()" class="px-3 py-1 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded-lg text-xs font-semibold flex items-center gap-1 transition-all border border-indigo-200 cursor-pointer">
                    <i class="fas fa-plus text-xs"></i> Add New Line
                </button>
            </div>

            <select name="line_id" id="lineSelect" class="form-control w-full py-2.5 rounded-xl border-slate-200 text-sm">
                <option value="">-- Select Product Line --</option>
                @foreach($allLines as $l)
                    <option value="{{ $l->id }}" {{ (isset($product) && $product->line_id == $l->id) ? 'selected' : '' }}>
                        {{ $l->title }}
                    </option>
                @endforeach
            </select>

            <!-- Inline New Line Creator Form -->
            <div id="newLineContainer" class="mt-3 p-3 bg-indigo-50/50 rounded-xl border border-indigo-100 hidden">
                <div class="text-xs font-semibold text-indigo-900 mb-2">Create New Line Entry:</div>
                <div class="space-y-2">
                    <input type="text" name="new_line_title" id="newLineTitle" class="form-control text-xs py-2 w-full bg-white" placeholder="Line Title (e.g. Royal Heritage Line)">
                    <input type="text" name="new_line_description" id="newLineDescription" class="form-control text-xs py-2 w-full bg-white" placeholder="Line Description (optional)">
                </div>
            </div>
            <small class="hint-text text-slate-400 text-xs mt-1 block">Select an existing line or click 'Add New Line' to create one.</small>
        </div>

        <!-- Material Multi-Select & Creator -->
        <div class="form-group">
            <div class="flex items-center justify-between mb-2">
                <label class="font-semibold text-sm text-slate-700 block">
                    Product Materials
                </label>
                <span class="text-xs text-slate-400 font-medium">Click to select multiple materials</span>
            </div>

            <!-- Material Pills Container -->
            <div id="materialPillContainer" class="flex flex-wrap gap-2 mb-3 p-3 bg-slate-50 rounded-xl border border-slate-200 min-h-[58px] items-center">
                @foreach($allMaterials as $m)
                    @php $isMatSelected = in_array($m->id, $selectedMaterialIds); @endphp
                    <label class="material-pill-label inline-flex items-center px-3 py-1.5 rounded-xl text-xs font-semibold cursor-pointer border transition-all {{ $isMatSelected ? 'bg-indigo-900 text-white border-indigo-900 shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100' }}">
                        <input type="checkbox" name="material_ids[]" value="{{ $m->id }}" class="hidden material-checkbox" {{ $isMatSelected ? 'checked' : '' }} onchange="toggleMaterialPill(this)">
                        <span>{{ $m->name }}</span>
                    </label>
                @endforeach
            </div>

            <!-- Inline New Material Creator Input -->
            <div class="flex gap-2 items-center">
                <input type="text" id="newMaterialInput" class="form-control text-xs py-2 w-full" placeholder="Add custom material (e.g. Mohair, Tweed, Alpaca)">
                <button type="button" onclick="addNewMaterialPill()" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-semibold whitespace-nowrap transition-all cursor-pointer flex items-center gap-1">
                    <i class="fas fa-plus text-xs"></i> Add Material
                </button>
            </div>
            <small class="hint-text text-slate-400 text-xs mt-1 block">Select multiple materials or add a new material entry above.</small>
        </div>
    </div>
</div>

<script>
    function syncColorCode(picker) {
        const row = picker.closest('.color-row');
        if (row) {
            const codeInput = row.querySelector('.color-code-input');
            if (codeInput) {
                codeInput.value = picker.value.toUpperCase();
            }
        }
        updateHiddenColorField();
    }

    function syncColorPicker(codeInput) {
        const row = codeInput.closest('.color-row');
        if (row) {
            const picker = row.querySelector('.color-picker-input');
            let val = codeInput.value.trim();
            if (val && !val.startsWith('#')) {
                val = '#' + val;
            }
            if (/^#[0-9A-F]{6}$/i.test(val)) {
                if (picker) picker.value = val;
            }
        }
        updateHiddenColorField();
    }

    function updateHiddenColorField() {
        const nameInputs = document.querySelectorAll('.color-name-input');
        const names = [];
        nameInputs.forEach(input => {
            if (input.value.trim()) {
                names.push(input.value.trim());
            }
        });
        const hidden = document.getElementById('colorHiddenInput');
        if (hidden) {
            hidden.value = names.join(', ');
        }
    }

    function addColorRow() {
        const container = document.getElementById('colorRowsContainer');
        if (!container) return;

        const div = document.createElement('div');
        div.className = 'color-row flex items-center gap-2 p-2 bg-slate-50 rounded-xl border border-slate-200';
        div.innerHTML = `
            <input type="color" class="color-picker-input w-10 h-10 rounded-lg border-0 cursor-pointer bg-transparent p-0 flex-shrink-0" value="#3B82F6" onchange="syncColorCode(this)">
            <input type="text" class="form-control text-xs font-semibold uppercase font-mono w-24 text-center color-code-input" name="color_codes[]" value="#3B82F6" placeholder="#000000" oninput="syncColorPicker(this)">
            <input type="text" class="form-control text-sm w-full color-name-input" name="color_names[]" value="" placeholder="Color Name (e.g. Royal Blue)" required oninput="updateHiddenColorField()">
            <button type="button" onclick="removeColorRow(this)" class="w-8 h-8 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center flex-shrink-0 transition-all cursor-pointer">
                <i class="fas fa-trash-alt text-xs"></i>
            </button>
        `;
        container.appendChild(div);
        updateHiddenColorField();
    }

    function removeColorRow(btn) {
        const rows = document.querySelectorAll('.color-row');
        if (rows.length <= 1) {
            alert('At least one color attribute is required.');
            return;
        }
        const row = btn.closest('.color-row');
        if (row) {
            row.remove();
            updateHiddenColorField();
        }
    }

    function toggleSizePill(btn) {
        if (btn.classList.contains('bg-slate-900')) {
            const activePills = document.querySelectorAll('.size-pill-btn.bg-slate-900');
            if (activePills.length <= 1) {
                alert('At least one size attribute is required.');
                return;
            }
            btn.classList.remove('bg-slate-900', 'text-white', 'border-slate-900', 'shadow-sm');
            btn.classList.add('bg-white', 'text-slate-600', 'border-slate-200', 'hover:bg-slate-100');
        } else {
            btn.classList.remove('bg-white', 'text-slate-600', 'border-slate-200', 'hover:bg-slate-100');
            btn.classList.add('bg-slate-900', 'text-white', 'border-slate-900', 'shadow-sm');
        }
        updateHiddenSizeField();
    }

    function updateHiddenSizeField() {
        const activeBtns = document.querySelectorAll('.size-pill-btn.bg-slate-900');
        const selected = [];
        activeBtns.forEach(btn => {
            const sz = btn.getAttribute('data-size');
            if (sz) selected.push(sz);
        });
        const hidden = document.getElementById('sizeHiddenInput');
        if (hidden) {
            hidden.value = selected.join(', ');
        }
    }

    function addCustomSizePill() {
        const input = document.getElementById('customSizeInput');
        if (!input) return;
        const val = input.value.trim().toUpperCase();
        if (!val) return;

        const existing = document.querySelector(`.size-pill-btn[data-size="${val}"]`);
        if (existing) {
            if (!existing.classList.contains('bg-slate-900')) {
                toggleSizePill(existing);
            }
            input.value = '';
            return;
        }

        const container = document.getElementById('sizePillContainer');
        if (!container) return;

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.setAttribute('data-size', val);
        btn.onclick = function() { toggleSizePill(this); };
        btn.className = 'size-pill-btn px-4 py-2 rounded-xl text-xs font-bold transition-all border cursor-pointer bg-slate-900 text-white border-slate-900 shadow-sm';
        btn.textContent = val;

        container.appendChild(btn);
        input.value = '';
        updateHiddenSizeField();
    }

    function toggleNewLineInput() {
        const container = document.getElementById('newLineContainer');
        if (container) {
            container.classList.toggle('hidden');
        }
    }

    function toggleMaterialPill(chk) {
        const label = chk.closest('.material-pill-label');
        if (!label) return;
        if (chk.checked) {
            label.classList.remove('bg-white', 'text-slate-700', 'border-slate-200', 'hover:bg-slate-100');
            label.classList.add('bg-indigo-900', 'text-white', 'border-indigo-900', 'shadow-xs');
        } else {
            label.classList.remove('bg-indigo-900', 'text-white', 'border-indigo-900', 'shadow-xs');
            label.classList.add('bg-white', 'text-slate-700', 'border-slate-200', 'hover:bg-slate-100');
        }
    }

    function addNewMaterialPill() {
        const input = document.getElementById('newMaterialInput');
        if (!input) return;
        const val = input.value.trim();
        if (!val) return;

        const container = document.getElementById('materialPillContainer');
        if (!container) return;

        const label = document.createElement('label');
        label.className = 'material-pill-label inline-flex items-center px-3 py-1.5 rounded-xl text-xs font-semibold cursor-pointer border transition-all bg-indigo-900 text-white border-indigo-900 shadow-xs';
        
        const chk = document.createElement('input');
        chk.type = 'checkbox';
        chk.name = 'new_material_names[]';
        chk.value = val;
        chk.checked = true;
        chk.className = 'hidden material-checkbox';
        chk.onchange = function() { toggleMaterialPill(this); };

        const span = document.createElement('span');
        span.textContent = val;

        label.appendChild(chk);
        label.appendChild(span);
        container.appendChild(label);

        input.value = '';
    }

    document.addEventListener('DOMContentLoaded', function() {
        updateHiddenColorField();
        updateHiddenSizeField();
    });
</script>
