<!-- SECTION 3: MEDIA & PRODUCT GALLERY -->
<div class="card bg-white rounded-2xl p-6 shadow-sm border border-slate-100 mb-6">
    <div class="flex items-center gap-3 mb-5 pb-3 border-b border-slate-100">
        <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold text-lg">
            <i class="fas fa-images"></i>
        </div>
        <div>
            <h3 class="text-base font-semibold text-slate-800">Media & Product Gallery</h3>
            <p class="text-xs text-slate-400">Upload primary thumbnail and additional gallery photos</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Main Product Thumbnail -->
        <div class="form-group">
            <label for="thumbnail" class="font-semibold text-sm text-slate-700 block mb-1">Main Product Thumbnail</label>
            <div class="file-upload-area relative border-2 border-dashed border-slate-200 rounded-2xl p-6 text-center hover:bg-slate-50 transition-all cursor-pointer min-h-[160px] flex flex-col justify-center items-center" id="fileUploadArea">
                <input type="file" name="thumbnail" id="thumbnail" class="file-input opacity-0 absolute inset-0 w-full h-full cursor-pointer z-10"
                    accept="image/jpeg,image/png,image/webp,image/jpg">
                <div class="upload-preview pointer-events-none" id="uploadPreview" style="{{ isset($product) && $product->thumbnail ? 'display:none;' : '' }}">
                    <i class="fas fa-cloud-upload-alt text-4xl text-slate-400 mb-2"></i>
                    <p class="text-sm font-medium text-slate-600">Click or drag main thumbnail</p>
                    <small class="text-xs text-slate-400">Supported: JPG, PNG, WEBP (Max 4MB)</small>
                </div>
                <div id="thumbnailPreview" class="thumbnail-preview {{ isset($product) && $product->thumbnail ? '' : 'hidden' }} mt-2">
                    @if (isset($product) && $product->thumbnail)
                        <img src="{{ asset($product->thumbnail) }}" class="max-h-32 mx-auto rounded-lg shadow border border-slate-200" alt="Current Thumbnail">
                        <p class="text-xs text-slate-400 mt-2 font-medium">Current Thumbnail (click to change)</p>
                    @endif
                </div>
            </div>
            @error('thumbnail')
                <span class="error-message text-xs text-red-500 mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Gallery Images Upload -->
        <div class="form-group">
            <label for="galleryImages" class="font-semibold text-sm text-slate-700 block mb-1">Product Gallery Images (Multiple)</label>
            <div class="file-upload-area relative border-2 border-dashed border-slate-200 rounded-2xl p-6 text-center hover:bg-slate-50 transition-all cursor-pointer min-h-[160px] flex flex-col justify-center items-center" id="galleryUploadArea">
                <input type="file" name="images[]" id="galleryImages" multiple class="file-input opacity-0 absolute inset-0 w-full h-full cursor-pointer z-10"
                    accept="image/jpeg,image/png,image/webp,image/jpg">
                <div class="gallery-upload-preview pointer-events-none">
                    <i class="fas fa-images text-4xl text-slate-400 mb-2"></i>
                    <p class="text-sm font-medium text-slate-600">Upload additional gallery photos</p>
                    <small class="text-xs text-slate-400">Select multiple images to show in product gallery slider</small>
                </div>
            </div>

            <!-- Existing & New Gallery Photos Display -->
            <div id="galleryPreviewList" class="flex flex-wrap gap-3 mt-4">
                @if (isset($product) && isset($product->productImg))
                    @foreach ($product->productImg as $gImg)
                        @if(!empty($gImg->image))
                            <div class="relative group w-20 h-20 rounded-xl overflow-hidden shadow-xs border border-slate-200" id="gImg-{{ $gImg->id }}">
                                <img src="{{ asset($gImg->image) }}" class="w-full h-full object-cover" title="Existing Gallery Photo">
                                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity z-20">
                                    <button type="button" onclick="deleteGalleryPhoto({{ $gImg->id }})" class="w-7 h-7 bg-red-600 text-white rounded-full flex items-center justify-center text-xs shadow hover:bg-red-700 transition-colors" title="Delete Photo">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </div>
                        @endif
                    @endforeach
                @endif
            </div>

            @error('images')
                <span class="error-message text-xs text-red-500 mt-1 block">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>

<script>
function deleteGalleryPhoto(imageId) {
    if (!confirm('Are you sure you want to delete this gallery photo?')) return;
    
    $.ajax({
        url: '/admin/image/' + imageId + '/delete',
        type: 'DELETE',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            $('#gImg-' + imageId).fadeOut(300, function() { $(this).remove(); });
            if (typeof toastr !== 'undefined') {
                toastr.success('Gallery photo deleted successfully');
            }
        },
        error: function(err) {
            alert('Failed to delete image');
        }
    });
}
</script>
