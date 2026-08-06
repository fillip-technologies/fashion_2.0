<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function store_category(Request $request)
    {

        $validate = $request->validate([
            'name' => 'required|string',
            'slug' => 'required',
        ]);
        $result = CreateData(Category::class, $validate);
        if ($result) {
            return SuccessResponse('Category Created SuccessFully');
        }

        return ErrorResponse('Category creation failed');
    }

    public function edit_category($id)
    {

        $dataedit = SingleData(Category::class, $id) ?? [];

        return view('admin.products.categorys.category', compact('dataedit'));

    }

    public function update_category(Request $request, $id)
    {
        try {

            $validate = $request->validate([
                'name' => 'nullable|string',
                'slug' => 'nullable|string',
            ]);

            $result = UpdateData(Category::class, $id, $validate);
            if (! $result) {
                return ErrorResponse('Category Update Failed');
            }

            return SuccessResponse('Category Updated Successfully');

        } catch (\Exception $e) {

            return ErrorResponse($e->getMessage());
        }
    }

    public function delete_category($id)
    {
        try {
            $result = DeleteData(Category::class, $id) ?? [];
            if (! $result) {
                return ErrorResponse('Category Deletion Failed');
            }

            return SuccessResponse('Category Deleted Successfully');
        } catch (\Exception $e) {
            return ErrorResponse($e->getMessage());
        }

    }

    public function ajax_store_category(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
            ]);

            $slug = $request->filled('slug') ? \Illuminate\Support\Str::slug($request->slug) : \Illuminate\Support\Str::slug($request->name);
            if (Category::where('slug', $slug)->exists()) {
                $slug .= '-' . time();
            }

            $category = Category::create([
                'name' => $request->name,
                'slug' => $slug,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Category created successfully!',
                'category' => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function ajax_store_subcategory(Request $request)
    {
        try {
            $request->validate([
                'category_id' => 'required|integer',
                'name' => 'required|string|max:255',
            ]);

            $slug = $request->filled('slug') ? \Illuminate\Support\Str::slug($request->slug) : \Illuminate\Support\Str::slug($request->name);
            if (\App\Models\SubCategory::where('slug', $slug)->exists()) {
                $slug .= '-' . time();
            }

            $subCategory = \App\Models\SubCategory::create([
                'category_id' => $request->category_id,
                'name' => $request->name,
                'slug' => $slug,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Subcategory created successfully!',
                'subCategory' => [
                    'id' => $subCategory->id,
                    'category_id' => $subCategory->category_id,
                    'name' => $subCategory->name,
                    'slug' => $subCategory->slug
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }
}
