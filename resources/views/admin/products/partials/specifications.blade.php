<!-- SECTION 5: PRODUCT SPECIFICATIONS & DETAILS -->
<div class="card bg-white rounded-2xl p-6 shadow-sm border border-slate-100 mb-6">
    <div class="flex items-center gap-3 mb-5 pb-3 border-b border-slate-100">
        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-lg">
            <i class="fas fa-file-alt"></i>
        </div>
        <div>
            <h3 class="text-base font-semibold text-slate-800">Product Specifications & Story</h3>
            <p class="text-xs text-slate-400">Detailed overview, craftsmanship story, material breakdown, and logistics</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Description -->
        <div class="form-group">
            <label for="description" class="font-semibold text-sm text-slate-700 block mb-1">Main Description <span class="required text-red-500">*</span></label>
            <textarea name="description" id="description" rows="4"
                class="form-control w-full @error('description') is-invalid @enderror" placeholder="Detailed product description..." required>{{ old('description', $product->description ?? '') }}</textarea>
            @error('description')
                <span class="error-message text-xs text-red-500 mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Product Story -->
        <div class="form-group">
            <label for="product_story" class="font-semibold text-sm text-slate-700 block mb-1">Product Story <span class="required text-red-500">*</span></label>
            <textarea name="product_story" id="product_story" rows="4"
                class="form-control w-full @error('product_story') is-invalid @enderror"
                placeholder="Craftsmanship background & inspiration story..." required>{{ old('product_story', $product->product_story ?? '') }}</textarea>
            @error('product_story')
                <span class="error-message text-xs text-red-500 mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Material Breakdown -->
        <div class="form-group">
            <label for="material_breakdown" class="font-semibold text-sm text-slate-700 block mb-1">Material Breakdown <span class="required text-red-500">*</span></label>
            <textarea name="material_breakdown" id="material_breakdown" rows="3"
                class="form-control w-full @error('material_breakdown') is-invalid @enderror"
                placeholder="e.g., 100% Genuine Lambskin Leather, Satin Lining" required>{{ old('material_breakdown', $product->material_breakdown ?? '') }}</textarea>
            @error('material_breakdown')
                <span class="error-message text-xs text-red-500 mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Delivery Information -->
        <div class="form-group">
            <label for="delivery" class="font-semibold text-sm text-slate-700 block mb-1">Delivery Information <span class="required text-red-500">*</span></label>
            <textarea name="delivery" id="delivery" rows="3" class="form-control w-full @error('delivery') is-invalid @enderror"
                placeholder="e.g., Ships in 3-5 business days across USA & EU" required>{{ old('delivery', $product->delivery ?? '') }}</textarea>
            @error('delivery')
                <span class="error-message text-xs text-red-500 mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Packaging Details -->
        <div class="form-group">
            <label for="packaging" class="font-semibold text-sm text-slate-700 block mb-1">Packaging Details <span class="required text-red-500">*</span></label>
            <textarea name="packaging" id="packaging" rows="3"
                class="form-control w-full @error('packaging') is-invalid @enderror" placeholder="e.g., Premium Gift Packaging Box & Garment Dust Bag" required>{{ old('packaging', $product->packaging ?? '') }}</textarea>
            @error('packaging')
                <span class="error-message text-xs text-red-500 mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Payment Info -->
        <div class="form-group">
            <label for="payment" class="font-semibold text-sm text-slate-700 block mb-1">Accepted Payments <span class="required text-red-500">*</span></label>
            <textarea name="payment" id="payment" rows="3"
                class="form-control w-full @error('payment') is-invalid @enderror" placeholder="e.g., Credit/Debit Cards, Apple Pay, PayPal, COD" required>{{ old('payment', $product->payment ?? '') }}</textarea>
            @error('payment')
                <span class="error-message text-xs text-red-500 mt-1 block">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>
