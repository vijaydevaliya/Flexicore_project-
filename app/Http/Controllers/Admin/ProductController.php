<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Color;
use App\Http\Requests\ProductFormRequest;
use Illuminate\Support\Str;
use App\Models\ProductImage;
use App\Models\ProductColor;
use App\Models\Subcategory;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{

    public function index(){
        $products = Product::all();
        return view("admin.products.index",compact('products'));
    }
    public function create(){

        $categories = Category::all();
        // $brands = Brand::all();
        $colors = Color::where('status','0')->get();
        return view("admin.products.create",compact('categories','colors'));
    }

    public function getSubcategoriesByCategory(Request $request)
    {
    if ($request->ajax()) {
        $subcategories = Subcategory::where('category_id', $request->category_id)->get();
        return response()->json($subcategories);
    }
    }

    public function getBrands(Request $request)
    {
    $brands = Brand::where('subcategory_id', $request->subcategory_id)->get();
    return response()->json($brands);
    }

    public function store(ProductFormRequest $request)
    {
        $validatedData = $request->validated();
        $category = Category::findOrFail($validatedData['category_id']);
        $product = $category->products()->create([
            'category_id' =>$validatedData['category_id'],
            'subcategory_id' =>$validatedData['subcategory_id'],
            'name' =>$validatedData['name'],
            'slug' => Str::slug($validatedData['slug']),
            'brand' =>$validatedData['brand'],
            'small_description' =>$validatedData['small_description'],
            'description' =>$validatedData['description'],
            'original_price' =>$validatedData['original_price'],
            'selling_price' =>$validatedData['selling_price'],
            'quantity' =>$validatedData['quantity'],
            'trending' =>$request->trending == true ? '1' : '0',
            'featured' =>$request->featured == true ? '1' : '0',
            'status' =>$request->status == true ? '1' : '0',
            'meta_title' =>$validatedData['meta_title'],
            'meta_keyword' =>$validatedData['meta_keyword'],
            'meta_description' =>$validatedData['meta_description']

        ]);


        // return $product->id;

        if($request->hasFile('image'))
        {
            // dd($request->file('image'));
            $uploadPath = 'uploads/products/';
            $i = 1;
            foreach($request->file('image') as $imageFile){

                $extension = $imageFile->getClientOriginalExtension();
                $filename = time().$i++.'.'.$extension;
                $imageFile->move($uploadPath,$filename);
                $finalImagePathName = $uploadPath.$filename;

                $product->productImages()->create([
                    'product_id' => $product->id,
                    'image' => $finalImagePathName
                ]);

            }
        }

        if($request->colors)
        {
            foreach($request->colors as $key => $color)
            {
                $product->productColors()->create(
                    [
                        'product_id' => $product->id,
                        'color_id' => $color,
                        'quantity' => $request->colorquantity[$key] ?? 0
                    ]
                );
            }
        }


        return redirect("/admin/products/show")->with("message","Product Added Successfully");

    }


    public function edit(int $product_id)
    {
        $product = Product::findOrFail($product_id);
        $categories = Category::all();
        $brands = Brand::where('subcategory_id', $product->subcategory_id)->get();
        $subcategories = Subcategory::where('category_id', $product->category_id)->get();
        $product_color = $product->productColors->pluck('color_id')->toArray();
        $colors = Color::whereNotIn('id',$product_color)->get();
        return view('admin.products.edit',compact('categories','brands','product','colors','subcategories'));
    }

    public function fetchBrands($subcategory_id)
    {
        $brands = Brand::where('subcategory_id', $subcategory_id)->get();

        return response()->json(['brands' => $brands]);
    }

    public function update(ProductFormRequest $request,int $product_id){
        $validatedData = $request->validated();

        $product = Product::findOrFail($product_id);
        // dd($product);
        if($product)
        {
            $product->update([
            'category_id' =>$validatedData['category_id'],
            'subcategory_id' =>$validatedData['subcategory_id'],
            'name' =>$validatedData['name'],
            'slug' => Str::slug($validatedData['slug']),
            'brand' =>$validatedData['brand'],
            'small_description' =>$validatedData['small_description'],
            'description' =>$validatedData['description'],
            'original_price' =>$validatedData['original_price'],
            'selling_price' =>$validatedData['selling_price'],
            'quantity' =>$validatedData['quantity'],
            'trending' =>$request->trending == true ? '1' : '0',
            'featured' =>$request->featured == true ? '1' : '0',
            'status' =>$request->status == true ? '1' : '0',
            'meta_title' =>$validatedData['meta_title'],
            'meta_keyword' =>$validatedData['meta_keyword'],
            'meta_description' =>$validatedData['meta_description']
            ]);


            if($request->hasFile('image'))
            {
                // dd($request->file('image'));
                $uploadPath = 'uploads/products/';
                $i = 1;
                foreach($request->file('image') as $imageFile){

                    $extension = $imageFile->getClientOriginalExtension();
                    $filename = time().$i++.'.'.$extension;
                    $imageFile->move($uploadPath,$filename);
                    $finalImagePathName = $uploadPath.$filename;

                    $product->productImages()->create([
                        'product_id' => $product->id,
                        'image' => $finalImagePathName
                    ]);

                }
            }
            if($request->colors)
            {
            foreach($request->colors as $key => $color)
            {
                $product->productColors()->create(
                    [
                        'product_id' => $product->id,
                        'color_id' => $color,
                        'quantity' => $request->colorquantity[$key] ?? 0
                    ]
                );
            }
            }

            return redirect("/admin/products/show")->with("message","Product Updated Successfully");


        }
        else{
            return redirect("admin/products/show")->with("message","No Such Product Id Found");
        }



    }

    public function fetchSubcategories($category_id)
    {
        $subcategories = SubCategory::where('category_id', $category_id)->get();

        return response()->json([
            'subcategories' => $subcategories,
            'selectedSubcategory' => request()->get('subcategory_id') // To preselect the subcategory
        ]);
    }

    public function destroyImage(int $product_image_id)
    {
        $productImage = ProductImage::findOrFail($product_image_id);
        if(File::exists($productImage->image))
        {
            File::delete($productImage->image);
        }
        $productImage->delete();

        return redirect()->back()->with("message","Product Image Deleted");
    }


    public function destroy(int $product_id){
        $product = Product::findOrFail($product_id);
        if($product->productImages)
        {
            foreach($product->productImages as $image)
            {
                if(File::exists($image->image))
                {
                    File::delete($image->image);
                }
            }
        }
        $product->delete();
        return redirect()->back()->with("message","Product Deleted with all its Images");

    }

    public function updateProductColorQty(Request $request,$prod_color_id){
        $productColorData = Product::findOrFail($request->product_id)->productColors()->where('id',$prod_color_id)->first();

        $productColorData->update([
            'quantity' => $request->qty
        ]);

        return response()->json(["message" => "Product Color Quantity Updated"]);
    }

    public function deleteProductColor($prod_color_id)
    {
        $prodColor = ProductColor::findOrFail($prod_color_id);
        $prodColor->delete();
        return response()->json(["message" => "Product Color Deleted"]);

    }
}
