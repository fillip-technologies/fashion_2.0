<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Product;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function landing(){

        $jsonPath = storage_path('app/landing_settings.json');
        $landingData = [];
        if(file_exists($jsonPath)){
            $landingData = json_decode(file_get_contents($jsonPath), true) ?? [];
        }
        view()->share('landingData', $landingData);
        return view('pages.landing' , compact('landingData'));

    }

    public function about()
    {
        return view('pages.about');
    }

    public function yarnStory()
    {
        return view('pages.yarnstory');
    }

    public function journey()
    {
        return view('pages.journey');
    }

    public function lookbook()
    {
        return view('pages.lookbook');
    }

    public function yarn()
    {
        return view('pages.yarn');
    }

    public function newCollection()
    {

        return view('pages.newcollection');
    }

    public function seeAll()
    {
        return view('pages.seeall');
    }

    public function specific(Request $request)
    {
        $subSlug = $request->query('sub');
        $search = $request->query('search');
        $subCategory = null;
        $subName = 'Shawls';

        if ($search) {
            $searchTerm = trim($search);
            $subName = 'Search results for "' . e($searchTerm) . '"';

            $dbProducts = Product::with(['productImg', 'category', 'subCategory', 'variants.color', 'materials', 'line'])
                ->where(function($query) use ($searchTerm) {
                    $query->where('name', 'like', '%' . $searchTerm . '%')
                          ->orWhere('description', 'like', '%' . $searchTerm . '%')
                          ->orWhere('sku', 'like', '%' . $searchTerm . '%')
                          ->orWhereHas('category', function($q) use ($searchTerm) {
                              $q->where('name', 'like', '%' . $searchTerm . '%');
                          })
                          ->orWhereHas('subCategory', function($q) use ($searchTerm) {
                              $q->where('name', 'like', '%' . $searchTerm . '%');
                          })
                          ->orWhereHas('line', function($q) use ($searchTerm) {
                              $q->where('title', 'like', '%' . $searchTerm . '%');
                          })
                          ->orWhereHas('materials', function($q) use ($searchTerm) {
                              $q->where('name', 'like', '%' . $searchTerm . '%');
                          });
                })
                ->get();
        } else {
            if ($subSlug) {
                $subCategory = \App\Models\SubCategory::where('slug', $subSlug)->first();
            }

            if (!$subCategory) {
                $subCategory = \App\Models\SubCategory::first();
            }

            if ($subCategory) {
                $subName = $subCategory->name;
                $dbProducts = Product::with(['productImg', 'category', 'subCategory', 'variants.color', 'materials', 'line'])
                    ->where('sub_category_id', $subCategory->id)
                    ->get();
            } else {
                $dbProducts = Product::with(['productImg', 'category', 'subCategory', 'variants.color', 'materials', 'line'])->get();
            }
        }

        if ($dbProducts->isEmpty() && !$search) {
            $dbProducts = Product::with(['productImg', 'category', 'subCategory', 'variants.color', 'materials', 'line'])->get();
        }

        $products = $dbProducts;
        $totalCount = $products->count();

        return view('pages.specific', compact('products', 'subName', 'totalCount'));
    }

    public function filteredProduct(Request $request)
    {
        $data = $request->query('serach');
        return view('pages.filteredprodcuts');
    }

    public function productDetails($id,$slug)
    {
        $details_product = Product::with(['line', 'materials', 'productImg', 'variants.color', 'variants.size', 'relatedProducts'])->where('id',$id)->orWhere('slug',$slug)->first();
        return view('pages.productdetails',compact('details_product'));
    }

    public function createAccount()
    {
        return view('pages.createaccount');
    }

    public function accountConfirmed()
    {
        return view('pages.accountconfirmed');
    }

    public function bag()
    {
        return view('pages.bag');
    }

    public function test()
    {
        return view('test');
    }





    public function contact()
    {

        return view('pages.contact');
    }

    public function location()
    {
        return view('pages.location');
    }

    public function orderHistory()
    {
        return view('pages.orderhistory');
    }

    public function viewDetails()
    {
        return view('pages.viewdetails');
    }

    public function addressBook()
    {
        return view('pages.addressbook');
    }

    public function shippingAddress()
    {
        return view('pages.shippingaddress');
    }

    public function billingAddress()
    {
        return view('pages.billingaddress');
    }

    public function sitemap()
    {
        return view('pages.sitemap');
    }

    public function fashionLanding()
    {
        return view('pages.fashionlanding');
    }

    public function searchProducts(Request $request)
    {
        $query = trim($request->get('q', ''));

        if (empty($query)) {
            return response()->json(['success' => true, 'products' => []]);
        }

        $products = Product::with('category')
            ->where('status', 1)
            ->where('stock', '>', 0)
            ->where(function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('description', 'LIKE', "%{$query}%")
                  ->orWhere('sku', 'LIKE', "%{$query}%")
                  ->orWhere('the_line', 'LIKE', "%{$query}%");
            })
            ->take(8)
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'name' => $p->name,
                    'slug' => $p->slug,
                    'sku' => $p->sku,
                    'price' => number_format($p->price, 2),
                    'sale_price' => $p->sale_price ? number_format($p->sale_price, 2) : null,
                    'thumbnail' => $p->thumbnail ? asset($p->thumbnail) : asset('images/no-image.png'),
                    'category' => $p->category ? $p->category->name : 'General',
                    'url' => route('product.details', ['pid' => $p->id, 'slug' => $p->slug])
                ];
            });

        return response()->json([
            'success' => true,
            'query' => $query,
            'products' => $products
        ]);
    }
}
