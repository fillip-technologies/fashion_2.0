<!-- SECTION 2: PRICING & INVENTORY -->
<div class="card bg-white rounded-2xl p-6 shadow-sm border border-slate-100 mb-6">
    <div class="flex items-center gap-3 mb-5 pb-3 border-b border-slate-100">
        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-lg">
            <i class="fas fa-tag"></i>
        </div>
        <div>
            <h3 class="text-base font-semibold text-slate-800">Pricing & Inventory</h3>
            <p class="text-xs text-slate-400">Regular price, sale price, SKU code, and available stock units</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <!-- Product SKU -->
        <div class="form-group">
            <label for="sku" class="font-semibold text-sm text-slate-700 block mb-1">Product SKU</label>
            <input type="text" name="sku" id="sku"
                class="form-control w-full @error('sku') is-invalid @enderror font-mono text-xs"
                value="{{ old('sku', $product->sku ?? '') }}" placeholder="Auto-generated if left blank">
            <small class="hint-text text-slate-400 text-xs">Unique stock keeping unit code</small>
            @error('sku')
                <span class="error-message text-xs text-red-500 mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Regular Price -->
        <div class="form-group">
            <label for="price" class="font-semibold text-sm text-slate-700 block mb-1">Regular Price ($) <span class="required text-red-500">*</span></label>
            <div class="input-prefix relative flex items-center">
                <span class="prefix absolute left-3 font-bold text-slate-400 z-10 pointer-events-none">$</span>
                <input type="number" step="0.01" name="price" id="price"
                    class="form-control w-full pl-10 @error('price') is-invalid @enderror" style="padding-left: 36px !important;"
                    value="{{ old('price', $product->price ?? '') }}" placeholder="0.00" required>
            </div>
            @error('price')
                <span class="error-message text-xs text-red-500 mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Sale Price -->
        <div class="form-group">
            <label for="sale_price" class="font-semibold text-sm text-slate-700 block mb-1">Sale Price ($) <span class="required text-red-500">*</span></label>
            <div class="input-prefix relative flex items-center">
                <span class="prefix absolute left-3 font-bold text-slate-400 z-10 pointer-events-none">$</span>
                <input type="number" step="0.01" name="sale_price" id="sale_price"
                    class="form-control w-full pl-10 @error('sale_price') is-invalid @enderror" style="padding-left: 36px !important;"
                    value="{{ old('sale_price', $product->sale_price ?? '') }}" placeholder="0.00" required>
            </div>
            @error('sale_price')
                <span class="error-message text-xs text-red-500 mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Stock Quantity -->
        <div class="form-group">
            <label for="stock" class="font-semibold text-sm text-slate-700 block mb-1">Stock Quantity <span class="required text-red-500">*</span></label>
            <input type="number" name="stock" id="stock"
                class="form-control w-full @error('stock') is-invalid @enderror"
                value="{{ old('stock', $product->stock ?? 10) }}" placeholder="0" min="0" required>
            @error('stock')
                <span class="error-message text-xs text-red-500 mt-1 block">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>
