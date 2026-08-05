<!-- Material Breakdown -->
<div class="form-group">
    <label for="material_breakdown">Material Breakdown <span class="required">*</span></label>
    <textarea name="material_breakdown" id="material_breakdown" rows="5"
        class="form-control @error('material_breakdown') is-invalid @enderror"
        placeholder="Detailed Material Breakdown description..." required>{{ old('material_breakdown', $product->material_breakdown ?? '') }}</textarea>
    @error('material_breakdown')
        <span class="error-message">{{ $message }}</span>
    @enderror
</div>

<!-- Packaging -->
<div class="form-group">
    <label for="packaging">Packaging <span class="required">*</span></label>
    <textarea name="packaging" id="packaging" rows="5"
        class="form-control @error('packaging') is-invalid @enderror" placeholder="Detailed Packaging description..." required>{{ old('packaging', $product->packaging ?? '') }}</textarea>
    @error('packaging')
        <span class="error-message">{{ $message }}</span>
    @enderror
</div>

<!-- Payment -->
<div class="form-group">
    <label for="payment">Payment <span class="required">*</span></label>
    <textarea name="payment" id="payment" rows="5"
        class="form-control @error('payment') is-invalid @enderror" placeholder="Detailed Payment description..." required>{{ old('payment', $product->payment ?? '') }}</textarea>
    @error('payment')
        <span class="error-message">{{ $message }}</span>
    @enderror
</div>
