<!-- SECTION 1: BASIC INFORMATION & CATEGORY -->
<div class="card bg-white rounded-2xl p-6 shadow-sm border border-slate-100 mb-6">
    <div class="flex items-center gap-3 mb-5 pb-3 border-b border-slate-100">
        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-lg">
            <i class="fas fa-info-circle"></i>
        </div>
        <div>
            <h3 class="text-base font-semibold text-slate-800">Basic Information & Category</h3>
            <p class="text-xs text-slate-400">Essential product title, category, and collection line details</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Product Name -->
        <div class="form-group md:col-span-2">
            <label for="name" class="font-semibold text-sm text-slate-700 block mb-1">Product Name <span class="required text-red-500">*</span></label>
            <input type="text" name="name" id="name"
                class="form-control w-full @error('name') is-invalid @enderror" value="{{ old('name', $product->name ?? '') }}"
                placeholder="e.g., Heritage Biker Leather Jacket" required>
            @error('name')
                <span class="error-message text-xs text-red-500 mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Status Toggle -->
        <div class="form-group">
            <label for="status" class="font-semibold text-sm text-slate-700 block mb-1">Store Status <span class="required text-red-500">*</span></label>
            <div class="toggle-switch-wrapper" style="padding-top: 6px; display: flex; align-items: center; gap: 12px;">
                <label class="toggle-switch">
                    <input type="checkbox" name="status" id="status" value="active"
                        {{ old('status', isset($product) ? ($product->status == 1 ? 'active' : '') : 'active') == 'active' ? 'checked' : '' }}>
                    <span class="toggle-slider"></span>
                </label>
                <span class="toggle-label font-medium text-sm ml-2 {{ isset($product) && $product->status != 1 ? 'text-rose-600' : 'text-emerald-600' }}" id="statusLabel" style="font-weight: 500; font-size: 14px; margin-left: 8px;">
                    {{ isset($product) && $product->status != 1 ? 'Inactive' : 'Active' }}
                </span>
            </div>
        </div>

        <!-- Category -->
        <div class="form-group">
            <label for="category_id" class="font-semibold text-sm text-slate-700 block mb-1">Category <span class="required text-red-500">*</span></label>
            <select name="category_id" id="category_id"
                class="form-control w-full @error('category_id') is-invalid @enderror" required>
                <option value="">-- Select Category --</option>
                @foreach ($categories ?? GetCategory() as $items)
                    <option value="{{ $items->id }}" {{ old('category_id', $product->category_id ?? '') == $items->id ? 'selected' : '' }}>
                        {{ $items->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <span class="error-message text-xs text-red-500 mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Sub Category -->
        <div class="form-group">
            <label for="sub_category_id" class="font-semibold text-sm text-slate-700 block mb-1">Sub Category</label>
            <select name="sub_category_id" id="sub_category_id"
                class="form-control w-full @error('sub_category_id') is-invalid @enderror">
                <option value="">-- Select Sub Category --</option>
                @foreach ($subCategories ?? [] as $sub)
                    <option value="{{ $sub->id }}" {{ old('sub_category_id', $product->sub_category_id ?? '') == $sub->id ? 'selected' : '' }}>
                        {{ $sub->name }}
                    </option>
                @endforeach
            </select>
            @error('sub_category_id')
                <span class="error-message text-xs text-red-500 mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- The Line & Reference No. -->
        <div class="form-group">
            <label for="the_line" class="font-semibold text-sm text-slate-700 block mb-1">Collection / The Line <span class="required text-red-500">*</span></label>
            <input type="text" name="the_line" id="the_line"
                class="form-control w-full @error('the_line') is-invalid @enderror" value="{{ old('the_line', $product->the_line ?? '') }}"
                placeholder="e.g., Summer Heritage Collection" required>
            @error('the_line')
                <span class="error-message text-xs text-red-500 mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="ref_no" class="font-semibold text-sm text-slate-700 block mb-1">Reference No.</label>
            <input type="text" name="ref.no" id="ref_no"
                class="form-control w-full @error('ref.no') is-invalid @enderror" value="{{ old('ref.no', $product->{'ref.no'} ?? '') }}"
                placeholder="e.g., REF-2026-X8">
            @error('ref.no')
                <span class="error-message text-xs text-red-500 mt-1 block">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>
