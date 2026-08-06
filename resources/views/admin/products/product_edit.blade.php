@extends('admin.include.layout')

@section('content')
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: "{{ session('success') }}",
                timer: 3000,
                showConfirmButton: false
            });
        </script>
    @endif

    {{-- Error Message --}}
    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: "{{ session('error') }}"
            });
        </script>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                html: `
        <ul style="text-align:left;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    `
            });
        </script>
    @endif

    <div class="product-form-container max-w-7xl mx-auto px-6 py-6">
        @include('admin.productpreview.preview_modal')
        <!-- Page Header -->
        <div class="page-header flex justify-between items-center mb-6">
            <div>
                <h1 class="page-title text-2xl font-bold text-slate-800 flex items-center gap-2">
                    <i class="fas fa-edit text-primary"></i> Edit Product: {{ $singlepro->name }}
                </h1>
                <p class="text-sm text-slate-500 mt-1">Update product information, pricing, gallery photos, attributes, and specifications.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.product.index') }}" class="btn btn-secondary px-4 py-2 bg-slate-200 text-slate-700 rounded-xl text-sm font-medium hover:bg-slate-300 transition-all inline-flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i> Back to Products
                </a>
                <button type="button" onclick="openCategoryModal()" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-semibold transition-all inline-flex items-center gap-2 shadow-sm">
                    <i class="fas fa-folder-plus"></i> New Category / Subcategory
                </button>
            </div>
        </div>

        <form action="{{ route('admin.product.update', $singlepro->id) }}" method="POST" enctype="multipart/form-data" id="productForm">
            @csrf

            <!-- Reusable Component Cards -->
            @include('admin.products.partials.basic_info', ['product' => $singlepro, 'categories' => $categories ?? [], 'subCategories' => $subCategories ?? []])
            @include('admin.products.partials.pricing_inventory', ['product' => $singlepro])
            @include('admin.products.partials.media_gallery', ['product' => $singlepro])
            @include('admin.products.partials.attributes', ['product' => $singlepro])
            @include('admin.products.partials.specifications', ['product' => $singlepro])

            <!-- FORM ACTIONS BAR -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex justify-between items-center flex-wrap gap-4 mt-6">
                <div class="text-xs text-slate-400">
                    Fields marked with <span class="required text-red-500 font-bold">*</span> are required.
                </div>
                <div class="flex gap-4">
                    <a href="{{ route('admin.product.index') }}" class="btn btn-outline px-5 py-2.5 bg-white border border-slate-300 text-slate-600 rounded-xl text-sm font-medium hover:bg-slate-50 transition-all">
                        Cancel
                    </a>
                    <button type="button" onclick="openProductPreviewModal()" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-semibold transition-all shadow-md flex items-center gap-2 cursor-pointer">
                        <i class="fas fa-eye"></i> Preview Product
                    </button>
                    <button type="submit" class="btn btn-primary px-8 py-3 bg-blue-600 text-white rounded-xl font-semibold shadow-md hover:bg-blue-700 transition-all">
                        <i class="fas fa-save mr-2"></i> Update Product
                    </button>
                </div>
            </div>

        </form>
    </div>

    <style>
        .required {
            color: #ef4444;
        }

        .form-control {
            padding: 12px 16px;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s;
            background: white;
        }

        .form-control:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-control.is-invalid {
            border-color: #ef4444;
            background-color: #fef2f2;
        }

        .error-message {
            font-size: 12px;
            color: #ef4444;
            margin-top: 4px;
        }

        /* Input Prefix ($ symbol) */
        .input-prefix {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-prefix .prefix {
            position: absolute;
            left: 14px;
            font-weight: 600;
            color: #64748b;
            z-index: 10;
            pointer-events: none;
        }

        .input-prefix .form-control {
            padding-left: 36px !important;
        }

        /* Toggle Switch Styling */
        .toggle-switch-wrapper {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 52px;
            height: 26px;
            flex-shrink: 0;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #cbd5e1;
            transition: 0.3s;
            border-radius: 34px;
        }

        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 20px;
            width: 20px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: 0.3s;
            border-radius: 50%;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        input:checked + .toggle-slider {
            background-color: #10b981;
        }

        input:checked + .toggle-slider:before {
            transform: translateX(26px);
        }

        .toggle-label {
            font-weight: 500;
            font-size: 14px;
        }
    </style>

    <script>
        // Main Thumbnail preview
        const thumbnailInput = document.getElementById('thumbnail');
        const previewDiv = document.getElementById('thumbnailPreview');
        const uploadPreviewDiv = document.getElementById('uploadPreview');

        if (thumbnailInput) {
            thumbnailInput.addEventListener('change', function(event) {
                const file = event.target.files[0];
                if (file && (file.type.startsWith('image/'))) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        if (uploadPreviewDiv) uploadPreviewDiv.style.display = 'none';
                        previewDiv.classList.remove('hidden');
                        previewDiv.innerHTML = `<img src="${e.target.result}" class="max-h-32 mx-auto rounded-lg shadow" alt="New Thumbnail Preview">`;
                    }
                    reader.readAsDataURL(file);
                }
            });
        }

        // Gallery Images Preview
        const galleryInput = document.getElementById('galleryImages');
        const galleryPreviewList = document.getElementById('galleryPreviewList');

        if (galleryInput) {
            galleryInput.addEventListener('change', function(event) {
                const files = Array.from(event.target.files);
                files.forEach(file => {
                    if (file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const imgThumb = document.createElement('img');
                            imgThumb.src = e.target.result;
                            imgThumb.className = 'w-16 h-16 object-cover rounded-lg shadow-sm border border-slate-200';
                            galleryPreviewList.appendChild(imgThumb);
                        }
                        reader.readAsDataURL(file);
                    }
                });
            });
        }

        // Status toggle label dynamic
        const statusCheckbox = document.getElementById('status');
        const statusLabel = document.getElementById('statusLabel');

        function updateStatusLabel() {
            if (statusCheckbox && statusLabel) {
                if (statusCheckbox.checked) {
                    statusLabel.textContent = 'Active';
                    statusLabel.className = 'toggle-label font-medium text-sm ml-2 text-emerald-600';
                } else {
                    statusLabel.textContent = 'Inactive';
                    statusLabel.className = 'toggle-label font-medium text-sm ml-2 text-rose-600';
                }
            }
        }
        if (statusCheckbox) {
            statusCheckbox.addEventListener('change', updateStatusLabel);
            updateStatusLabel();
        }
    </script>
    @include('admin.products.partials.quick_category_modal')
    @include('admin.productpreview.preview_modal')
@endsection
