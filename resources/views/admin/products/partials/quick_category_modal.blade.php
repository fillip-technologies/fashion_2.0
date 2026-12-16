<!-- QUICK CATEGORY & SUBCATEGORY MODAL -->
<div id="quickCategoryModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4 overflow-y-auto" style="display: none;">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-100 max-w-md w-full overflow-hidden transform transition-all my-8">
        
        <!-- Modal Header -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 bg-slate-50/50">
            <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                <i class="fas fa-folder-plus text-emerald-600"></i> New Category / Subcategory
            </h3>
            <button type="button" onclick="closeCategoryModal()" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition-colors">
                <i class="fas fa-times text-xs"></i>
            </button>
        </div>

        <!-- Type Selector Tabs -->
        <div class="px-6 pt-4 pb-2 flex gap-2 border-b border-slate-100 bg-white">
            <button type="button" onclick="switchModalType('category')" id="modalTabCat"
                    class="flex-1 py-2 px-3 rounded-xl text-xs font-bold transition-all text-center border border-emerald-500 bg-emerald-50 text-emerald-700">
                <i class="fas fa-folder mr-1"></i> Main Category
            </button>
            <button type="button" onclick="switchModalType('subcategory')" id="modalTabSub"
                    class="flex-1 py-2 px-3 rounded-xl text-xs font-semibold transition-all text-center border border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100">
                <i class="fas fa-sitemap mr-1"></i> Subcategory
            </button>
        </div>

        <!-- FORM 1: MAIN CATEGORY -->
        <form id="ajaxCategoryForm" onsubmit="submitAjaxCategory(event)" class="p-6">
            @csrf
            <div class="form-group mb-4">
                <label for="modalCatName" class="font-semibold text-xs text-slate-700 block mb-1">Category Name <span class="text-red-500">*</span></label>
                <input type="text" id="modalCatName" name="name" class="form-control w-full text-sm" placeholder="e.g., Activewear, Footwear" required>
            </div>

            <div class="form-group mb-6">
                <label for="modalCatSlug" class="font-semibold text-xs text-slate-700 block mb-1">Slug (Optional)</label>
                <input type="text" id="modalCatSlug" name="slug" class="form-control w-full text-sm font-mono text-xs" placeholder="e.g., activewear">
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="closeCategoryModal()" class="px-4 py-2 bg-slate-100 text-slate-600 text-xs font-semibold rounded-xl hover:bg-slate-200 transition">
                    Cancel
                </button>
                <button type="submit" id="btnSubmitCat" class="px-5 py-2 bg-emerald-600 text-white text-xs font-bold rounded-xl hover:bg-emerald-700 transition shadow-sm inline-flex items-center gap-1.5">
                    <i class="fas fa-check"></i> Save Category
                </button>
            </div>
        </form>

        <!-- FORM 2: SUBCATEGORY -->
        <form id="ajaxSubCategoryForm" onsubmit="submitAjaxSubCategory(event)" class="p-6 hidden">
            @csrf
            <div class="form-group mb-4">
                <label for="modalSubParent" class="font-semibold text-xs text-slate-700 block mb-1">Parent Category <span class="text-red-500">*</span></label>
                <select id="modalSubParent" name="category_id" class="form-control w-full text-sm" required>
                    <option value="">-- Select Parent Category --</option>
                    @foreach ($categories ?? GetCategory() as $catItem)
                        <option value="{{ $catItem->id }}">{{ $catItem->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group mb-4">
                <label for="modalSubName" class="font-semibold text-xs text-slate-700 block mb-1">Subcategory Name <span class="text-red-500">*</span></label>
                <input type="text" id="modalSubName" name="name" class="form-control w-full text-sm" placeholder="e.g., Running Shoes, Leather Belts" required>
            </div>

            <div class="form-group mb-6">
                <label for="modalSubSlug" class="font-semibold text-xs text-slate-700 block mb-1">Slug (Optional)</label>
                <input type="text" id="modalSubSlug" name="slug" class="form-control w-full text-sm font-mono text-xs" placeholder="e.g., running-shoes">
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="closeCategoryModal()" class="px-4 py-2 bg-slate-100 text-slate-600 text-xs font-semibold rounded-xl hover:bg-slate-200 transition">
                    Cancel
                </button>
                <button type="submit" id="btnSubmitSub" class="px-5 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl hover:bg-indigo-700 transition shadow-sm inline-flex items-center gap-1.5">
                    <i class="fas fa-check"></i> Save Subcategory
                </button>
            </div>
        </form>

    </div>
</div>

<script>
    window.openCategoryModal = function() {
        const modal = document.getElementById('quickCategoryModal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.style.display = 'flex';
        }
    };

    window.closeCategoryModal = function() {
        const modal = document.getElementById('quickCategoryModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.style.display = 'none';
        }
    };

    window.switchModalType = function(type) {
        const catForm = document.getElementById('ajaxCategoryForm');
        const subForm = document.getElementById('ajaxSubCategoryForm');
        const catTab = document.getElementById('modalTabCat');
        const subTab = document.getElementById('modalTabSub');

        if (type === 'category') {
            catForm.classList.remove('hidden');
            subForm.classList.add('hidden');
            catTab.className = "flex-1 py-2 px-3 rounded-xl text-xs font-bold transition-all text-center border border-emerald-500 bg-emerald-50 text-emerald-700";
            subTab.className = "flex-1 py-2 px-3 rounded-xl text-xs font-semibold transition-all text-center border border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100";
        } else {
            catForm.classList.add('hidden');
            subForm.classList.remove('hidden');
            subTab.className = "flex-1 py-2 px-3 rounded-xl text-xs font-bold transition-all text-center border border-indigo-500 bg-indigo-50 text-indigo-700";
            catTab.className = "flex-1 py-2 px-3 rounded-xl text-xs font-semibold transition-all text-center border border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100";
        }
    };

    // Submit Main Category via AJAX
    window.submitAjaxCategory = function(e) {
        e.preventDefault();
        const btn = document.getElementById('btnSubmitCat');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';

        const name = document.getElementById('modalCatName').value;
        const slug = document.getElementById('modalCatSlug').value;

        $.ajax({
            url: '{{ route("admin.ajax.category.store") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                name: name,
                slug: slug
            },
            success: function (res) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-check"></i> Save Category';

                if (res.success) {
                    const catSelect = document.getElementById('category_id');
                    const modalParentSelect = document.getElementById('modalSubParent');
                    
                    if (catSelect) {
                        const newOption = new Option(res.category.name, res.category.id, true, true);
                        catSelect.add(newOption);
                        catSelect.dispatchEvent(new Event('change'));
                    }

                    if (modalParentSelect) {
                        const newOptionModal = new Option(res.category.name, res.category.id, false, false);
                        modalParentSelect.add(newOptionModal);
                    }

                    if (typeof toastr !== 'undefined') toastr.success('Category created & selected successfully!');
                    closeCategoryModal();
                    document.getElementById('ajaxCategoryForm').reset();
                }
            },
            error: function (err) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-check"></i> Save Category';
                const msg = err.responseJSON && err.responseJSON.message ? err.responseJSON.message : 'Category creation failed';
                if (typeof toastr !== 'undefined') toastr.error(msg);
            }
        });
    };

    // Submit Subcategory via AJAX
    window.submitAjaxSubCategory = function(e) {
        e.preventDefault();
        const btn = document.getElementById('btnSubmitSub');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';

        const category_id = document.getElementById('modalSubParent').value;
        const name = document.getElementById('modalSubName').value;
        const slug = document.getElementById('modalSubSlug').value;

        $.ajax({
            url: '{{ route("admin.ajax.subcategory.store") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                category_id: category_id,
                name: name,
                slug: slug
            },
            success: function (res) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-check"></i> Save Subcategory';

                if (res.success) {
                    const subSelect = document.getElementById('sub_category_id');
                    const catSelect = document.getElementById('category_id');

                    if (subSelect) {
                        const opt = document.createElement('option');
                        opt.value = res.subCategory.id;
                        opt.text = res.subCategory.name;
                        opt.setAttribute('data-category-id', res.subCategory.category_id);
                        opt.selected = true;
                        subSelect.add(opt);

                        if (catSelect && (!catSelect.value || catSelect.value == res.subCategory.category_id)) {
                            catSelect.value = res.subCategory.category_id;
                            catSelect.dispatchEvent(new Event('change'));
                        }
                    }

                    if (typeof toastr !== 'undefined') toastr.success('Subcategory created & selected successfully!');
                    closeCategoryModal();
                    document.getElementById('ajaxSubCategoryForm').reset();
                }
            },
            error: function (err) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-check"></i> Save Subcategory';
                const msg = err.responseJSON && err.responseJSON.message ? err.responseJSON.message : 'Subcategory creation failed';
                if (typeof toastr !== 'undefined') toastr.error(msg);
            }
        });
    };
</script>
