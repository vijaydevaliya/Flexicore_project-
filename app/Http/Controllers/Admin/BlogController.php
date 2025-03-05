<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\BlogCategory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class BlogController extends Controller
{
    public function manageCategory()
    {
        $categories = BlogCategory::all();
        return view('admin.blog.category.index', compact('categories'));
    }

    public function createCategory()
    {
        return view('admin.blog.category.createCategory');
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:blog_categories',
        ]);

        BlogCategory::create([
            'name' => $request->name,
        ]);

        return redirect('admin/blogcategories')->with('success', 'Category created successfully!');
    }


    public function editCategory($id)
    {
        $category = BlogCategory::findOrFail($id);
        return view('admin.blog.category.editCategory', compact('category'));
    }

    public function updateCategory(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category = BlogCategory::findOrFail($id);
        $category->update([
            'name' => $request->name,
        ]);

        return redirect('admin/blogcategories')->with('success', 'Category updated successfully!');
    }
    public function deleteCategory($id)
    {
        $category = BlogCategory::findOrFail($id);
        $category->delete();

        return redirect('admin/blogcategories')->with('success', 'Category deleted successfully!');
    }

    public function index()
    {
        $posts = Post::with('category')->get();
        return view('admin.blog.posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = BlogCategory::all();
        return view('admin.blog.posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'category_id' => 'required|exists:blog_categories,id',
            'medium_description' => 'required|string|max:500',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif',
        ]);

        $upload_path = "uploads/blogs/";
        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $ext = $file->getClientOriginalExtension();
            $filename = time().'.'.$ext;
            $file->move('uploads/blogs/',$filename);
            $imagePath = $upload_path.$filename;
        }

        $slug = Str::slug($request->title);

        Post::create([
            'title' => $request->title,
            'content' => $request->content,
            'slug' => $slug,
            'category_id' => $request->category_id,
            'medium_description' => $request->medium_description,
            'image' => $imagePath,
        ]);

        return redirect('admin/blog/posts')->with('message', 'Blog Post Created Successfully!');
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);
        $categories = BlogCategory::all();
        return view('admin.blog.posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'category_id' => 'required|exists:blog_categories,id',
            'medium_description' => 'required|string|max:500',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif',
        ]);

        $post = Post::findOrFail($id);
        $imagePath = $post->image;


        if($request->hasFile('image')){

            if(File::exists($post->image))
            {
                File::delete($post->image);
            }
            $file = $request->file('image');
            $ext = $file->getClientOriginalExtension();
            $filename = time().'.'.$ext;
            $file->move('uploads/blogs/',$filename);

            $upload_path = "uploads/blogs/";

            $imagePath = $upload_path.$filename;
        }

        $slug = Str::slug($request->title);

        $post->update([
            'title' => $request->title,
            'content' => $request->content,
            'slug' => $slug,
            'category_id' => $request->category_id,
            'medium_description' => $request->medium_description,
            'image' => $imagePath,
        ]);

        return redirect('admin/blog/posts')->with('message', 'Blog Post Updated Successfully!');
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        if ($post->image && file_exists($post->image)) {
            unlink(public_path($post->image));
        }
        $post->delete();

        return redirect('admin/blog/posts')->with('message', 'Blog Post Deleted Successfully!');
    }

}
