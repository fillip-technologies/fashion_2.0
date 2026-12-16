<!-- LIVE WEBSITE PRODUCT PREVIEW MODAL -->
<div id="productPreviewModal" class="fixed inset-0 z-[9999] bg-black/80 backdrop-blur-md hidden flex items-center justify-center p-2 sm:p-4 overflow-y-auto">
    <div class="bg-white rounded-none shadow-2xl w-full max-w-7xl max-h-[96vh] flex flex-col border border-slate-700 overflow-hidden relative my-auto">
        
        <!-- Modal Control Header -->
        @include('admin.productpreview.header')

        <!-- Storefront Content Area -->
        <div class="overflow-y-auto flex-1 bg-white text-black">
            <div class="pt-0 bg-white">
                <div class="grid grid-cols-1 md:grid-cols-12">
                    <!-- Left Column (Big Carousel & The Line) -->
                    @include('admin.productpreview.left_gallery')

                    <!-- Right Column (Product Details & Options) -->
                    @include('admin.productpreview.right_details')
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    function togglePreviewAccordion(id) {
        const el = document.getElementById(id);
        if (el) {
            el.classList.toggle('hidden');
        }
    }

    window.openProductPreviewModal = function() {
        console.log('openProductPreviewModal triggered');
        const modal = document.getElementById('productPreviewModal');
        if (!modal) {
            console.error('Modal #productPreviewModal not found');
            return;
        }

        try {
            const nameVal = (document.getElementById('name') || document.querySelector('input[name="name"]'))?.value || 'Sample Product Title';
            const salePriceVal = (document.getElementById('sale_price') || document.querySelector('input[name="sale_price"]') || document.getElementById('price') || document.querySelector('input[name="price"]'))?.value || '0.00';
            const theLineVal = (document.getElementById('the_line') || document.querySelector('input[name="the_line"]'))?.value || 'Honouring craftsmanship and timeless sophistication.';
            const descVal = (document.getElementById('description') || document.querySelector('textarea[name="description"]'))?.value || 'Detailed product story...';

            const previewNameEl = document.getElementById('previewName');
            if (previewNameEl) previewNameEl.textContent = nameVal;

            const previewPriceEl = document.getElementById('previewPrice');
            if (previewPriceEl) previewPriceEl.textContent = '₹' + parseFloat(salePriceVal || 0).toLocaleString('en-IN', {minimumFractionDigits: 2});

            const previewTheLineEl = document.getElementById('previewTheLineText');
            if (previewTheLineEl) previewTheLineEl.textContent = theLineVal;

            const previewStoryEl = document.getElementById('previewProductStory');
            if (previewStoryEl) previewStoryEl.textContent = descVal;

            // Images
            const bigImg1 = document.getElementById('previewBigImg1');
            const bigImg2 = document.getElementById('previewBigImg2');
            const thumbCarousel = document.getElementById('thumbCarousel');
            if (thumbCarousel) thumbCarousel.innerHTML = '';

            const thumbnailInput = document.getElementById('thumbnail') || document.querySelector('input[name="thumbnail"]');
            const existingThumb = document.querySelector('#thumbnailPreview img') || document.querySelector('#uploadPreview img');

            if (thumbnailInput && thumbnailInput.files && thumbnailInput.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    if (bigImg1) bigImg1.src = e.target.result;
                };
                reader.readAsDataURL(thumbnailInput.files[0]);
            } else if (existingThumb && existingThumb.src && bigImg1) {
                bigImg1.src = existingThumb.src;
            }

            // Gallery Images
            const galleryInput = document.getElementById('galleryImages') || document.querySelector('input[name="images[]"]');
            const existingGallery = document.querySelectorAll('#galleryPreviewList img');

            if (galleryInput && galleryInput.files && galleryInput.files.length > 0) {
                Array.from(galleryInput.files).forEach((file, index) => {
                    if (file.type.startsWith('image/')) {
                        const r = new FileReader();
                        r.onload = function(e) {
                            if (index === 0 && bigImg2) bigImg2.src = e.target.result;
                            if (thumbCarousel) {
                                const img = document.createElement('img');
                                img.src = e.target.result;
                                img.className = 'w-10 h-12 object-contain border border-slate-300 cursor-pointer flex-shrink-0';
                                img.onclick = () => { if (bigImg1) bigImg1.src = e.target.result; };
                                thumbCarousel.appendChild(img);
                            }
                        };
                        r.readAsDataURL(file);
                    }
                });
            } else if (existingGallery && existingGallery.length > 0) {
                existingGallery.forEach((existingImg, index) => {
                    if (index === 0 && bigImg2) bigImg2.src = existingImg.src;
                    if (thumbCarousel) {
                        const img = document.createElement('img');
                        img.src = existingImg.src;
                        img.className = 'w-10 h-12 object-contain border border-slate-300 cursor-pointer flex-shrink-0';
                        img.onclick = () => { if (bigImg1) bigImg1.src = existingImg.src; };
                        thumbCarousel.appendChild(img);
                    }
                });
            }

        } catch(err) {
            console.error('Preview modal error:', err);
        }

        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    };

    window.closeProductPreviewModal = function() {
        const modal = document.getElementById('productPreviewModal');
        if (modal) {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }
    };
</script>
