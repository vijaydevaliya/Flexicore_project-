<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\BlogCategory;

class BlogController extends Controller
{
    public function index()
    {
        $postsWithImages = Post::with('category')->whereNotNull('image')->get();
        $postsWithoutImages = Post::with('category')->whereNull('image')->get();
        $categories = BlogCategory::all();

        return view('pages.blog', compact('postsWithImages', 'postsWithoutImages', 'categories'));
    }

    // public function show($slug)
    // {
    //     $post = Post::where('slug', $slug)->firstOrFail();
    //     $categories = BlogCategory::all();
    //     $allPosts = Post::whereNotIn('id', [$post->id])->take(7)->get();
    //     return view('frontend.blog.show', compact('post','categories','allPosts'));
    // }
    public function show($slug)
{
    $post = Post::with('user')->where('slug', $slug)->firstOrFail();
    $categories = BlogCategory::all();
    $allPosts = Post::with('user')->whereNotIn('id', [$post->id])->take(14)->get();

    return view('frontend.blog.show', compact('post', 'categories', 'allPosts'));
}



        public function filter(Request $request)
    {
        $categoryId = $request->input('category_id');

        // Fetch posts based on category and whether they have images or not
         if ($categoryId && $categoryId != 'all') {
            $postsWithImages = Post::where('category_id', $categoryId)->whereNotNull('image')->with('category')->get();
            $postsWithoutImages = Post::where('category_id', $categoryId)->whereNull('image')->with('category')->get();
        } else {
            // Fetch all posts with and without images
            $postsWithImages = Post::whereNotNull('image')->with('category')->get();
            $postsWithoutImages = Post::whereNull('image')->with('category')->get();
        }

        // Return both sets of posts for horizontal and vertical layouts
        return response()->json([
            'horizontalposts' => view('frontend.blog.partials.horizontalposts', compact('postsWithImages', 'postsWithoutImages'))->render(),
            'verticalposts' => view('frontend.blog.partials.verticalposts', compact('postsWithoutImages'))->render()
        ]);
    }

}
