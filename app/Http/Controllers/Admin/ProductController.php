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
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $subCategories = SubCategory::all();
        $colors = Color::all();
        $sizes = Size::all();
        $lines = Line::all();
        $materials = Material::all();
        return view('admin.products.creat', compact('categories', 'subCategories', 'colors', 'sizes', 'lines', 'materials'));
    }

    public function sizes()
    {
        $sizes = Size::paginate(5);
        return view('admin.products.sizes.size_create',compact('sizes'));
    }

    public function produtList()
    {
    $productList = Product::with([
    'category:id,name',
    'productImg:id,product_id,image'])->select(
    'id',
    'category_id',
    'name',
    'thumbnail',
    'price',
    'sale_price',
    'sku',
    'stock',
    'status'
)
->get() ?? [];
        return view('admin.products.product_list',compact('productList'));
    }
    public function product_image()
    {
        $productImage = ProductImage::with('product')->paginate(5) ?? [];
        return view('admin.products.images.Image',compact('productImage'));
    }

    public function product_price()
    {
        $productPrice = ProductPrice::with(['product:id,name'])->select('id','price','country','product_id')->paginate(5);
        return view('admin.products.price.product_price',compact('productPrice'));
    }

    public function product_color()
    {
        $colors = Color::paginate(5);

        return view('admin.products.colors.color',compact('colors'));
    }

    public function create_product()
    {
        $categories = Category::all();
        $subCategories = SubCategory::all();
        $colors = Color::all();
        $sizes = Size::all();
        $lines = Line::all();
        $materials = Material::all();
        return view('admin.products.creat', compact('categories', 'subCategories', 'colors', 'sizes', 'lines', 'materials'));
    }

    public function product_category()
    {
        $categories = GetAll(Category::class) ?? [];
        return view('admin.products.categorys.category', compact('categories'));
    }

    public function product_variants()
    {
        $productVarialt = ProductVariant::with(['color:id,code,name','size:id,name','product:id,name'])->paginate(5) ?? [];
        return view('admin.products.variants.create_variant',compact('productVarialt'));
    }

    public function store_product(Request $request)
    {
        try {
            $request->validate([
                'category_id' => 'required',
                'sub_category_id' => 'nullable',
                'name' => 'required|string|max:255',
                'description' => 'required',
                'price' => 'required|numeric',
                'sale_price' => 'required|numeric',
                'sku' => 'nullable|string|max:255',
                'stock' => 'required|integer',
                'thumbnail' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
                'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
                'status' => 'nullable',
                'returnable_days' => 'required|integer|min:0',
                'delivery' => 'required',
                'color' => 'required|string',
                'size' => 'required|string',
                'ref.no' => 'nullable',
                'product_story' => 'required',
                'payment' => 'required',
                'packaging' => 'required',
            ]);

            $uploadFile = null;
            if ($request->hasFile('thumbnail')) {
                $file = $request->file('thumbnail');
                $filename = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
                $destinationPath = public_path('thumbnails');
                if (! file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }
                $file->move($destinationPath, $filename);
                $uploadFile = 'thumbnails/'.$filename;
            }

            $product_slug = Str::slug($request->name);
            $slugExists = Product::where('slug', $product_slug)->exists();
            if ($slugExists) {
                $product_slug .= '-'.time();
            }

            $subCatId = $request->sub_category_id;
            if (empty($subCatId)) {
                $firstSub = SubCategory::where('category_id', $request->category_id)->first() ?? SubCategory::first();
                $subCatId = $firstSub ? $firstSub->id : 1;
            }

            // Process Line Collection (Select existing or create new)
            $lineId = $request->line_id;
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
                'sku' => $request->filled('sku') ? $request->sku : 'PRD-'.strtoupper(uniqid()),
                'stock' => $request->stock,
                'thumbnail' => $uploadFile,
                'status' => ($request->has('status') && ($request->status == 'active' || $request->status == '1')) ? 1 : 0,
                'returnable_days' => $request->returnable_days,
                'delivery' => $request->delivery,
                'product_story' => $request->product_story,
                'payment' => $request->payment,
                'packaging' => $request->packaging,
            ];

            $product = Product::create($data);

            if ($product) {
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
                if (!empty($matIds)) {
                    $product->materials()->sync(array_unique($matIds));
                }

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

                return redirect()->route('admin.product.index')->with('success', 'Product Created Successfully!');
            }

            return ErrorResponse('Product Creation Failed');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return ErrorResponse($e->getMessage());
        } catch (\Exception $e) {
            return ErrorResponse($e->getMessage());
        }
    }

    public function store_price(Request $request)
    {
        try {
            $validate = $request->validate([
                'product_id' => 'required|numeric',
                'price' => 'required',
                'country' => 'required',
            ]);

            $result = CreateData(ProductPrice::class, $validate);
            if ($result) {
                return SuccessResponse('Product Price Added SuccessFul');
            }

            return ErrorResponse('Product Price Creation Failed');
        } catch (\Exception $e) {
            return ErrorResponse($e->getMessage());
        }

    }

    public function store_color(Request $request)
    {
        try {
            $validate = $request->validate([
                'name' => 'required',
                'code' => 'required',
            ]);

            $result = CreateData(Color::class, $validate);
            if ($result) {
                return SuccessResponse('Color Added SuccessFul');
            }

            return ErrorResponse('Color Price Creation Failed');
        } catch (\Exception $e) {
            return ErrorResponse($e->getMessage());
        }

    }

    public function store_image(Request $request)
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

            $data = [
                'product_id' => $request->product_id,
                'image' => $uploadFile,
            ];

            $result = CreateData(ProductImage::class, $data);
            if ($result) {
                return SuccessResponse('Product Images Added SuccessFul');
            }

            return ErrorResponse('Product Images Creation Failed');
        } catch (\Exception $e) {
            return ErrorResponse($e->getMessage());
        }

    }

    public function store_size(Request $request)
    {
        try {
            $validate = $request->validate([
                'name' => 'required',
                'size_magerment' => 'required',
            ]);

            $result = CreateData(Size::class, $validate);
            if ($result) {
                return SuccessResponse('Create Size SuccessFull');
            }

            return ErrorResponse('Size Creation Failed');

        } catch (\Exception $e) {
            return ErrorResponse($e->getMessage());
        }
    }

    public function store_product_variant(Request $request)
    {
        try {
            $request->validate([
                'product_id' => 'required|integer',
                'color_id' => 'required|integer',
                'size_id' => 'required|integer',
                'sku' => 'nullable',
                'price' => 'required',
                'sale_price' => 'required',
                'stock' => 'required',
                'image' => 'array|nullable',
                'image.*' => 'required',
                'status' => 'required',
            ]);

            $uploadFiles = [];
            if ($request->hasFile('image')) {

                foreach ($request->file('image') as $image) {

                    $filename = time().'_'.uniqid().'.'.$image->getClientOriginalExtension();

                    $uploadPath = public_path('product_variant');

                    $image->move($uploadPath, $filename);

                    $uploadFiles[] = 'product_variant/'.$filename;
                }
            }

            $data = [
                'product_id' => $request->product_id,
                'color_id' => $request->color_id,
                'size_id' => $request->size_id,
                'sku' => $request->sku,
                'price' => $request->price,
                'sale_price' => $request->sale_price,
                'stock' => $request->stock,
                'image' => $uploadFiles,
                'status' => $request->status,
            ];

            $result = CreateData(ProductVariant::class, $data);
            if ($result) {
                return SuccessResponse('Product Variant Created SuccessFul');
            }

            return ErrorResponse('Product Variant Creation Failed');
        } catch (\Exception $e) {
            return ErrorResponse($e->getMessage());
        }

    }


    public function orderCompleted()
    {
        return view('pages.confirmorder');
    }
}
