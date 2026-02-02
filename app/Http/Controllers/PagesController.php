<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function about(){
        return view('pages.about');
    }

    public function blog(){
        return view('pages.blog');
    }

    public function contact(){
        return view('pages.contact');
    }
    public function category($type)
    {
        $title = ucfirst($type);

        // It looks for a file in: resources/views/categories/[type].blade.php
        return view("categories.{$type}", compact('title'));

    }

    
    public function details()
    {
        return view('pages.Inquiry');
    }
    
     
}