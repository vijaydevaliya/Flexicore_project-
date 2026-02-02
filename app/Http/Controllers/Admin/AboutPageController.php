<?php

// app/Http/Controllers/Admin/AboutPageController.php

namespace App\Http\Controllers\Admin;

use App\Models\AboutPageSection;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AboutPageController extends Controller
{
    public function index()
    {
        $sections = AboutPageSection::all()->groupBy('style');

        return view('pages.about', compact('sections'));
    }

    public function create()
    {
        return view('admin.about.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'style' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,gif',  // Validation for image
        ]);

        // Handle file upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $ext = $file->getClientOriginalExtension();  // Get the file extension
            $filename = time() . '.' . $ext;  // Generate a unique filename with timestamp
            $file->move(public_path('uploads/about'), $filename);  // Move the file to the desired directory

            $imagePath = 'uploads/about/' . $filename;  // Save the relative file path
        } else {
            $imagePath = null;  // If no image, set as null
        }

        AboutPageSection::create([
            'title' => $request->title,
            'content' => $request->content,
            'image' => $imagePath,  // Store the image path
            'style' => $request->style,
        ]);


        return redirect('admin/about')->with('message','Section Created Successfully');
    }

    public function edit(AboutPageSection $section)
    {
        return view('admin.about.edit', compact('section'));
    }

    public function update(Request $request, AboutPageSection $section)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'style' => 'nullable|string',
            'image' => 'nullable|mimes:jpg,png,jpeg,gif',  // Validation for image
        ]);

        // Handle file upload for update
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $ext = $file->getClientOriginalExtension();  // Get the file extension
            $filename = time() . '.' . $ext;  // Generate a unique filename with timestamp
            $file->move(public_path('uploads/about'), $filename);  // Move the file to the desired directory

            // If the section already has an image, delete the old one
            if ($section->image) {
                $oldImagePath = public_path($section->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);  // Delete the old image file
                }
            }

            $imagePath = 'uploads/about/' . $filename;  // Store the new image path
        } else {
            $imagePath = $section->image;  // Keep the existing image if no new file is uploaded
        }

        $section->update([
            'title' => $request->title,
            'content' => $request->content,
            'image' => $imagePath,  // Store the image path (if updated or not)
            'style' => $request->style,
        ]);


        return redirect('admin/about')->with('message','Section Updated Successfully');
    }

    public function destroy(AboutPageSection $section)
    {
        // Delete image if exists
        if ($section->image) {
            $imagePath = public_path($section->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);  // Delete the image file
            }
        }

        $section->delete();


        return redirect('admin/about')->with('message','Section Deleted Successfully');
    }

}
