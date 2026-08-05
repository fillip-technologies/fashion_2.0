<!-- Description -->
<div class="form-group">
    <label for="description">Description <span class="required">*</span></label>
    <textarea name="description" id="description" rows="5"
        class="form-control @error('description') is-invalid @enderror" placeholder="Detailed product description..." required>{{ old('description', $product->description ?? '') }}</textarea>
    @error('description')
        <span class="error-message">{{ $message }}</span>
    @enderror
</div>

<!-- Product Story -->
<div class="form-group">
    <label for="product_story">Product Story <span class="required">*</span></label>
    <textarea name="product_story" id="product_story" rows="5"
        class="form-control @error('product_story') is-invalid @enderror"
        placeholder="Detailed product story description..." required>{{ old('product_story', $product->product_story ?? '') }}</textarea>
    @error('product_story')
        <span class="error-message">{{ $message }}</span>
    @enderror
</div>

<!-- Delivery -->
<div class="form-group">
    <label for="delivery">Delivery <span class="required">*</span></label>
    <textarea name="delivery" id="delivery" rows="5" class="form-control @error('delivery') is-invalid @enderror"
        placeholder="Detailed delivery description..." required>{{ old('delivery', $product->delivery ?? '') }}</textarea>
    @error('delivery')
        <span class="error-message">{{ $message }}</span>
    @enderror
</div>
