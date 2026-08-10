<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductPrice;
use App\Models\ProductVariant;
use App\Models\Size;
use App\Models\SubCategory;
use App\Models\Line;
use App\Models\Material;
use Exception;
use Illuminate\Http\Request;

class EditManagementController extends Controller
{
    public function editproduct($id){
        $singlepro = Product::with(['category', 'subCategory', 'line', 'materials', 'productImg', 'variants.color', 'variants.size'])->findOrFail($id);
        
        // Extract comma-separated colors and sizes from linked variants
        $colorsList = $singlepro->variants->pluck('color.name')->filter()->unique()->implode(', ');
        $sizesList  = $singlepro->variants->pluck('size.name')->filter()->unique()->implode(', ');

        $singlepro->color = $singlepro->color ?: ($colorsList ?: 'Black, Navy, Olive');
        $singlepro->size  = $singlepro->size ?: ($sizesList ?: 'S, M, L, XL');

        $categories = Category::all();
        $subCategories = SubCategory::all();
        $colors = Color::all();
        $sizes = Size::all();
        $lines = Line::all();
        $materials = Material::all();
        return view('admin.products.product_edit', compact('singlepro', 'categories', 'subCategories', 'colors', 'sizes', 'lines', 'materials'));
    }

    public function update_product(Request $request, $id)
{
    try {
        $request->validate([
            'category_id' => 'required',
            'sub_category_id' => 'nullable',
            'name' => 'required|string|max:255',
            'description' => 'required',
            'price' => 'required|numeric',
            'sale_price' => 'required|numeric',
            'stock' => 'required|integer',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'status' => 'nullable',
            'delivery' => 'required',
            'color' => 'required|string',
            'size' => 'required|string',
            'ref.no' => 'nullable',
            'product_story' => 'required',
            'payment' => 'required',
            'packaging' => 'required',
        ]);

        $product = Product::findOrFail($id);

        $uploadFile = $product->thumbnail;
        if ($request->hasFile('thumbnail')) {

            if ($product->thumbnail && file_exists(public_path($product->thumbnail))) {
                @unlink(public_path($product->thumbnail));
            }

            $file = $request->file('thumbnail');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('thumbnails');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $file->move($destinationPath, $filename);
            $uploadFile = 'thumbnails/' . $filename;
        }

        // Handle slug - only update if name changed
        $product_slug = $product->slug;
        if ($product->name != $request->name) {
            $product_slug = \Illuminate\Support\Str::slug($request->name);
            $slugExists = Product::where('slug', $product_slug)
                ->where('id', '!=', $id)
                ->exists();
            if ($slugExists) {
                $product_slug .= '-' . time();
            }
        }

        $subCatId = $request->sub_category_id;
        if (empty($subCatId)) {
            $firstSub = SubCategory::where('category_id', $request->category_id)->first() ?? SubCategory::first();
            $subCatId = $firstSub ? $firstSub->id : 1;
        }

        // Process Line Collection (Select existing or create new)
        $lineId = $request->line_id ?: $product->line_id;
        if ($request->filled('new_line_title')) {
            $newLine = Line::firstOrCreate([
                'title' => trim($request->new_line_title)
            ], [
                'description' => $request->new_line_description ?? ''
            ]);
            $lineId = $newLine->id;
        }

        $data = [
            'category_id' => $request->category_id,
            'sub_category_id' => $subCatId,
            'line_id' => $lineId,
            'name' => $request->name,
            'slug' => $product_slug,
            'description' => $request->description,
            'price' => $request->price,
            'sale_price' => $request->sale_price,
            'sku' => $request->filled('sku') ? $request->sku : $product->sku,
            'stock' => $request->stock,
            'thumbnail' => $uploadFile,
            'status' => ($request->has('status') && ($request->status == 'active' || $request->status == '1')) ? 1 : 0,
            'delivery' => $request->delivery,
            'product_story' => $request->product_story,
            'payment' => $request->payment,
            'packaging' => $request->packaging,
        ];

        $product->update($data);

        // Sync Materials (Selected + New Materials)
        $matIds = $request->input('material_ids', []);
        if ($request->has('new_material_names')) {
            foreach ($request->input('new_material_names') as $newMatName) {
                $newMatName = trim($newMatName);
                if (!empty($newMatName)) {
                    $mModel = Material::firstOrCreate(['name' => $newMatName]);
                    $matIds[] = $mModel->id;
                }
            }
        }
        $product->materials()->sync(array_unique($matIds));

        // Process Color & Size attributes into variants table
        if ($request->filled('color') && $request->filled('size')) {
            $colorNames = array_filter(array_map('trim', explode(',', $request->color)));
            $sizeNames = array_filter(array_map('trim', explode(',', $request->size)));

            $inputNames = $request->input('color_names', []);
            $inputCodes = $request->input('color_codes', []);
            $colorHexMap = [];
            foreach ($inputNames as $k => $cNameInput) {
                $trimmedName = trim($cNameInput);
                if (!empty($trimmedName) && isset($inputCodes[$k])) {
                    $colorHexMap[$trimmedName] = $inputCodes[$k];
                }
            }

            foreach ($colorNames as $cName) {
                $hexCode = $colorHexMap[$cName] ?? '#000000';
                $color = Color::where('name', $cName)->first();
                if ($color) {
                    if ($hexCode !== '#000000' && !empty($hexCode)) {
                        $color->update(['code' => $hexCode]);
                    }
                } else {
                    $color = Color::create(['name' => $cName, 'code' => $hexCode]);
                }

                foreach ($sizeNames as $sName) {
                    $size = Size::firstOrCreate(['name' => $sName]);
                    
                    ProductVariant::firstOrCreate([
                        'product_id' => $product->id,
                        'color_id'   => $color->id,
                        'size_id'    => $size->id,
                    ], [
                        'sku'        => $product->sku . '-' . strtoupper(substr($cName, 0, 2)) . '-' . strtoupper($sName),
                        'price'      => $product->price,
                        'sale_price' => $product->sale_price,
                        'stock'      => $product->stock,
                        'status'     => 1,
                    ]);
                }
            }
        }

        // Upload additional gallery images if selected
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $imageFile) {
                $imgFilename = time().'_'.uniqid().'.'.$imageFile->getClientOriginalExtension();
                $imgDestPath = public_path('images');
                if (! file_exists($imgDestPath)) {
                    mkdir($imgDestPath, 0777, true);
                }
                $imageFile->move($imgDestPath, $imgFilename);
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => 'images/'.$imgFilename
                ]);
            }
        }

        return redirect()->route('admin.product.index')->with('success', 'Product Updated Successfully!');

    } catch (\Illuminate\Validation\ValidationException $e) {
        return ErrorResponse($e->getMessage());
    } catch (\Exception $e) {
        return ErrorResponse($e->getMessage());
    }
}

public function product_delete($id){
    try{
      $getdata = Product::findOrFail($id);
        $existImag = $getdata->thumbnail;
        if(file_exists(public_path($existImag))){
            unlink(public_path($existImag));
        }
        $getdata->delete();
         return SuccessResponse('Product Deleted Successfully');
    }catch(\Exception $e){
          return ErrorResponse($e->getMessage());
    }


}

public function editPrice($id){
    $editdata = ProductPrice::with(['product'])->findOrFail($id);
    return view('admin.products.price.edit',compact('editdata'));
}

public function update_price(Request $request,$id){
    try {
            $validate = $request->validate([
                'product_id' => 'required|numeric',
                'price' => 'required',
                'country' => 'required',
            ]);

            $result = UpdateData(ProductPrice::class, $id, $validate);
            if ($result) {
                return SuccessResponse('Product Price Updated SuccessFul');
            }

            return ErrorResponse('Product Price Updation Failed');
        } catch (\Exception $e) {
            return ErrorResponse($e->getMessage());
        }
}

public function price_delete($id){
    try{
        $data = ProductPrice::find($id);
        $data->delete();
        return SuccessResponse('Price Deleted SuccessFully');
    }catch(\Exception $e){
    return ErrorResponse($e->getMessage());
    }
}

public function editColor($id){
    $data = Color::findOrFail($id);
    return view('admin.products.colors.edit',compact('data'));
}

public function update_color(Request $request,$id){
     try {
            $validate = $request->validate([
                'name' => 'required',
                'code' => 'required',
            ]);
            $result = UpdateData(Color::class, $id, $validate);
            if ($result) {
                return SuccessResponse('Color Updated SuccessFul');
            }

            return ErrorResponse('Color Price Updation Failed');
        } catch (\Exception $e) {
            return ErrorResponse($e->getMessage());
        }

}

public function delete_color($id){
    try{
        $data = Color::find($id);
        $data->delete();
        return SuccessResponse('Delete Color SuccessFully');
    }catch(\Exception $e){
     return ErrorResponse('Color Deletion Failed');
    }
}

public function editsize($id){
    $data = Size::find($id);
    return view('admin.products.sizes.edit_size',compact('data'));
}

public function size_update(Request $request,$id){
     try {
            $validate = $request->validate([
                'name' => 'required',
                'size_magerment' => 'required',
            ]);

            $result = UpdateData(Size::class,$id, $validate);
            if ($result) {
                return SuccessResponse('Update Size SuccessFull');
            }

            return ErrorResponse('Size Updation Failed');

        } catch (\Exception $e) {
            return ErrorResponse($e->getMessage());
        }
}

public function delete_size($id){
    try{
        $data = Size::find($id);
        $data->delete();
        return SuccessResponse('Delete Size SuccessFully');
    }catch(\Exception $e){
    return ErrorResponse($e->getMessage());
    }
}

public function editimage($id){
    $data = ProductImage::find($id);
    return view('admin.products.images.edit_image',compact('data'));
}

public function del_image_index(Request $request){
    try{
        $id = $request->id;
        $index = $request->index;

        $data = ProductImage::find($id);

        $images = $data->image;

        unset($images[$index]);
        unlink(public_path($images[$index]));

        $data->image = array_values($images);

        $data->save();

        return response()->json([
            'message' => 'Product Image here',
            'data' => $data
        ],200);

    }catch(\Exception $e){
        ErrorResponse($e->getMessage());
    }
}

public function image_update(Request $request, $id)
{
    try {

        $request->validate([
            'product_id' => 'required',
            'image' => 'array',
            'image.*' => 'required',
        ]);

        $uploadFile = [];

        if ($request->hasFile('image')) {
            foreach ($request->file('image') as $image) {
                $filename = time().'_'.uniqid().'.'.$image->getClientOriginalExtension();
                $destinationPath = public_path('images');
                $image->move($destinationPath, $filename);
                $uploadFile[] = 'images/'.$filename;
            }
        }

        $productImage = ProductImage::findOrFail($id);

        $oldImages = $productImage->image ?? [];

        $data = [
            'product_id' => $request->product_id,
            'image' => array_merge($oldImages, $uploadFile),
        ];

        $result = UpdateData(ProductImage::class, $id, $data);

        if ($result) {
            return SuccessResponse('Product Images Updated Successfully');
        }

        return ErrorResponse('Product Images Update Failed');

    } catch (\Exception $e) {
        return ErrorResponse($e->getMessage());
    }
}

public function delete_image($id){
    try{
        $data = ProductImage::findOrfail($id);
        $data->delete();
         return SuccessResponse('Product Images Deleted');
    }catch(\Exception $e){
     return ErrorResponse($e->getMessage());
    }
}


public function editproduct_variant($id){
    $data = ProductVariant::find($id);
    return view('admin.products.variants.variant_edit',compact('data'));
}

public function product_variant_update(Request $request, $id)
{
   try {

        $request->validate([
            'product_id' => 'required|integer',
            'color_id'   => 'required|integer',
            'size_id'    => 'required|integer',
            'sku'        => 'nullable',
            'price'      => 'required',
            'sale_price' => 'required',
            'stock'      => 'required',
            'image'      => 'nullable|array',
            'image.*'    => 'image',
            'status'     => 'required',
        ]);

        $variant = ProductVariant::findOrFail($id);

        $uploadFiles = $variant->image;

        if ($request->hasFile('image')) {


            if (!empty($variant->image)) {
                foreach ($variant->image as $oldImage) {
                    $path = public_path($oldImage);

                    if (file_exists($path)) {
                        unlink($path);
                    }
                }
            }

            $uploadFiles = [];

            foreach ($request->file('image') as $image) {

                $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();

                $uploadPath = public_path('product_variant');

                $image->move($uploadPath, $filename);

                $uploadFiles[] = 'product_variant/' . $filename;
            }
        }

        $data = [
            'product_id' => $request->product_id,
            'color_id'   => $request->color_id,
            'size_id'    => $request->size_id,
            'sku'        => $request->sku,
            'price'      => $request->price,
            'sale_price' => $request->sale_price,
            'stock'      => $request->stock,
            'image'      => $uploadFiles,
            'status'     => $request->status,
        ];

        $result = $variant->update($data);

        if ($result) {
            return SuccessResponse('Product Variant Updated Successfully');
        }

        return ErrorResponse('Product Variant Update Failed');

    } catch (\Exception $e) {
        return ErrorResponse($e->getMessage());
    }
}

public function delete_product_variant($id)
{
     try {
        $variant = ProductVariant::find($id);

        if (!$variant) {
            return ErrorResponse('Product Variant not found');
        }

        if ($variant->image) {
            $images = is_array($variant->image) ? $variant->image : [$variant->image];

            foreach ($images as $image) {
                if ($image && file_exists(public_path($image))) {
                    unlink(public_path($image));
                }
            }
        }
        $result = $variant->delete();

        if ($result) {
            return SuccessResponse('Product Variant Deleted Successfully');
        }

        return ErrorResponse('Product Variant Deletion Failed');

    } catch (\Exception $e) {
        return ErrorResponse($e->getMessage());
    }
}


}
