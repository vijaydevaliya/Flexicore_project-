<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Category;
use Illuminate\Support\Facades\File;
use App\Models\Subcategory;
use App\Http\Requests\SubcategoryFormRequest;

class SubcategoryController extends Controller
{
    public function index()
    {
        return view('admin.subcategory.index');
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.subcategory.create',compact('categories'));
    }

    public function store(SubcategoryFormRequest $request)
    {

        $validatedData  = $request->validated();
        $subcategory = new Subcategory;
        $subcategory->name = $validatedData['name'];
        $subcategory->slug = Str::slug($validatedData['slug']);
        $subcategory->description = $validatedData['description'];
        $subcategory->category_id = $validatedData['category_id'];
        $upload_path = "uploads/subcategory/";
        if($request->hasFile('image')){
            $file = $request->file('image');
            $ext = $file->getClientOriginalExtension();
            $filename = time().'.'.$ext;
            $file->move('uploads/subcategory/',$filename);


        $subcategory->image = $upload_path.$filename;
        }
        $upload_path2 = "uploads/subcategory/banner/";
        if ($request->hasFile('banner')) {
            $file = $request->file('banner');
            $ext = $file->getClientOriginalExtension();
            $filename = time() . '.' . $ext;
            $file->move($upload_path2, $filename);

            $subcategory->banner = $upload_path2 . $filename; // Save banner path in database
        }

        $subcategory->meta_keyword = $validatedData['meta_keyword'];
        $subcategory->meta_title = $validatedData['meta_title'];
        $subcategory->meta_description = $validatedData['meta_description'];

        $subcategory->status = $request->status == true ? '1' : '0';


        $subcategory->save();

        return redirect('admin/subCategory/Index')->with('message','Subcategory Added Successfully');

    }

    public function edit(Subcategory $subcategory){
        $categories = Category::all();
        return view('admin.subcategory.edit',compact('subcategory','categories'));
    }


    public function update(SubcategoryFormRequest $request, $subcategory) {

        $validatedData  = $request->validated();
        $subcategory = Subcategory::findOrFail($subcategory);
        $subcategory->name = $validatedData['name'];
        $subcategory->slug = Str::slug($validatedData['slug']);
        $subcategory->description = $validatedData['description'];
        $subcategory->category_id = $validatedData['category_id'];

        if($request->hasFile('image')){

            if(File::exists($subcategory->image))
            {
                File::delete($subcategory->image);
            }
            $file = $request->file('image');
            $ext = $file->getClientOriginalExtension();
            $filename = time().'.'.$ext;
            $file->move('uploads/subcategory/',$filename);

        $upload_path = "uploads/subcategory/";

        $subcategory->image = $upload_path.$filename;
        }
        if($request->hasFile('banner')){

            if(File::exists($subcategory->banner))
            {
                File::delete($subcategory->banner);
            }
            $file = $request->file('banner');
            $ext = $file->getClientOriginalExtension();
            $filename = time().'.'.$ext;
            $file->move('uploads/subcategory/banner/',$filename);

        $upload_path2 = "uploads/subcategory/banner/";

        $subcategory->banner = $upload_path2.$filename;
        }

        $subcategory->meta_keyword = $validatedData['meta_keyword'];
        $subcategory->meta_title = $validatedData['meta_title'];
        $subcategory->meta_description = $validatedData['meta_description'];

        $subcategory->status = $request->status == true ? '1' : '0';


        $subcategory->update();

        return redirect('admin/subCategory/Index')->with('message','SubCategory Updated Successfully');

    }
}
