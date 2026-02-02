<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Slider;
use App\Models\Product;
use App\Models\Brand;
use App\Models\AboutPageSection;
use App\Models\LocationSetting;
class FrontendController extends Controller
{
    public function index()
{
    $sliders = Slider::where('status', '0')->get();
    $trendingProducts = Product::where('trending', '1')->latest()->take(15)->get();
    $newArrivalProducts = Product::with(['productImages', 'Category', 'subcategory'])
        ->latest()
        ->take(20)
        ->get();

    $featuredProducts = Product::where('featured', '1')->latest()->take(14)->get();

    // ✅ Fetch only active categories (status = 0)
    $categories = Category::where('status', '0')->take(10)->get();

    $brands = Brand::all();

    return view('home.index3', compact(
        'sliders',
        'trendingProducts',
        'newArrivalProducts',
        'featuredProducts',
        'categories',
        'brands'
    ));
}

   public function AllProducts()
{
    // Get all active categories
    $categories = Category::where('status','0')->get();

    // Get all active products
    $products = Product::where('status','0')->with('category', 'productImages')->get();

    // Pass both to the view
    // return view("frontend.collection.category.index", compact('categories', 'products'));
    return view("pages.projects", compact('categories', 'products'));

}


    public function products($category_slug)
{
    // Find category by slug
    $category = Category::where('slug', $category_slug)->where('status', '0')->first();

    if (!$category) {
        abort(404);
    }

    // Fetch products only for this category (active ones)
    $products = Product::with(['category', 'subcategory', 'productImages'])
        ->where('category_id', $category->id)
        ->where('status', '0')
        ->get();

    return view('frontend.collection.product.index', compact('products', 'category'));
}




    public function subcategoryProductShow(string $category_slug , string $subcategory_slug){

        $category = Category::where('slug',$category_slug)->first();
        $subcategory = Subcategory::where('slug',$subcategory_slug)->first();
        if($category && $subcategory){
            $products = Product::where('subcategory_id',$subcategory->id)->get();
            return view("frontend.collection.subcategory.index",compact('products','subcategory'));
        }
        else{
            return redirect()->back();
            }
    }

    public function productView(string $category_slug , string $subcategory_slug,string $product_slug){
        $category = Category::where('slug',$category_slug)->first();
        $subcategory = Subcategory::where('slug',$subcategory_slug)->first();
        if($category)
        {
            if($subcategory)
            {
                $product = $category->products()->where('slug',$product_slug)->where('status','0')->first();
                if($product)
                {
                return view("frontend.collection.product.view",compact('product','category'));
                }
                else{
                    return redirect()->back();
                }
            }else{
                return redirect()->back();
            }
        }
        else{
            return redirect()->back();
        }
    }



    public function thankyou()
    {
        return view("frontend.thank-you");
    }

    public function newArrival(){

        $newArrivalProducts = Product::latest()->take(16)->get();
        return view('frontend.pages.new-arrival',compact('newArrivalProducts'));
    }

    public function featuredProducts(){

        $featuredProducts = Product::where('featured','1')->latest()->get();
        return view('frontend.pages.featured-products',compact('featuredProducts'));
    }

        public function searchProducts(Request $request)
        {
            $categories = Category::all();
            $subcategories = Subcategory::all();
            $brands = Brand::all();
            $query = Product::query();

            if ($request->filled('search')) {
                $searchQuery = $request->search;

                // Search categories
                foreach ($categories as $category) {
                    if (stripos($searchQuery, $category->name) !== false) {
                        $query->where('category_id', $category->id);
                    }
                }
                foreach ($subcategories as $subcategory) {
                    if (stripos($searchQuery, $subcategory->name) !== false) {
                        $query->where('subcategory_id', $subcategory->id);
                    }
                }

                // Search brands
                foreach ($brands as $brand) {
                    if (stripos($searchQuery, $brand->name) !== false) {
                        $query->where('brand', 'LIKE', '%' . $brand->name . '%');
                    }
                }

                // Price range search (under, above, exact match)
                if (stripos($searchQuery, 'under') !== false) {
                    preg_match('/under\s+(\d+)/i', $searchQuery, $matches);
                    if (isset($matches[1])) {
                        $query->where('selling_price', '<=', (int)$matches[1]);
                    }
                } elseif (stripos($searchQuery, 'above') !== false) {
                    preg_match('/above\s+(\d+)/i', $searchQuery, $matches);
                    if (isset($matches[1])) {
                        $query->where('selling_price', '>=', (int)$matches[1]);
                    }
                } else {
                    preg_match('/\b(\d+)\b/', $searchQuery, $matches);
                    if (isset($matches[1])) {
                        $query->where('selling_price', (int)$matches[1]);
                    }
                }

                // Search in product name
                $query->orWhere('name', 'LIKE', '%' . $searchQuery . '%');
            } else {
                return redirect('/');
            }

            $searchProducts = $query->latest()->paginate(10);

            return view('frontend.pages.search', compact('searchProducts', 'categories', 'brands'));
        }



    public function getSearchSuggestions(Request $request)
{
    $searchQuery = $request->get('query');

    // Get suggestions for products, categories, brands, and subcategories
    $products = Product::where('name', 'LIKE', '%' . $searchQuery . '%')->take(5)->get();
    $categories = Category::where('name', 'LIKE', '%' . $searchQuery . '%')->take(5)->get();
    $brands = Brand::where('name', 'LIKE', '%' . $searchQuery . '%')->take(5)->get();
    $subcategories = Subcategory::where('name', 'LIKE', '%' . $searchQuery . '%')->take(5)->get();

    return response()->json([
        'products' => $products,
        'categories' => $categories,
        'brands' => $brands,
        'subcategories' => $subcategories
    ]);
}

    public function aboutUs()
    {

        $sections = AboutPageSection::orderBy('style','asc')->get();
        return view("pages.about",compact('sections'));
    
    }

    public function contactUs()
    {
        $location = LocationSetting::first();
        return view("pages.contact",compact('location'));
    }

      public function details()
    {
        return view('pages.Inquiry');
    }
}
