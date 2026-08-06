<!-- SECTION 4: PRODUCT ATTRIBUTES (COLOR & SIZE) -->
@php
    $defaultColor = isset($product) ? ($product->color ?: ($product->variants ? $product->variants->pluck('color.name')->filter()->unique()->implode(', ') : '')) : '';
    $defaultSize  = isset($product) ? ($product->size  ?: ($product->variants ? $product->variants->pluck('size.name')->filter()->unique()->implode(', ')  : '')) : '';
@endphp

<div class="card bg-white rounded-2xl p-6 shadow-sm border border-slate-100 mb-6">
    <div class="flex items-center gap-3 mb-5 pb-3 border-b border-slate-100">
        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-lg">
            <i class="fas fa-palette"></i>
        </div>
        <div>
            <h3 class="text-base font-semibold text-slate-800">Product Attributes</h3>
            <p class="text-xs text-slate-400">Available product colors and sizes</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Colors -->
        <div class="form-group">
            <label for="color" class="font-semibold text-sm text-slate-700 block mb-1">Available Colors <span class="required text-red-500">*</span></label>
            <input type="text" name="color" id="color"
                class="form-control w-full @error('color') is-invalid @enderror" value="{{ old('color', $defaultColor) }}"
                placeholder="e.g., Black, Navy Blue, Red" required>
            <small class="hint-text text-slate-400 text-xs">Enter comma-separated colors (e.g., Black, Navy, Red).</small>
            @error('color')
                <span class="error-message text-xs text-red-500 mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Sizes -->
        <div class="form-group">
            <label for="size" class="font-semibold text-sm text-slate-700 block mb-1">Available Sizes <span class="required text-red-500">*</span></label>
            <input type="text" name="size" id="size"
                class="form-control w-full @error('size') is-invalid @enderror" value="{{ old('size', $defaultSize) }}"
                placeholder="e.g., S, M, L, XL, XXL" required>
            <small class="hint-text text-slate-400 text-xs">Enter comma-separated sizes (e.g., S, M, L, XL).</small>
            @error('size')
                <span class="error-message text-xs text-red-500 mt-1 block">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>
