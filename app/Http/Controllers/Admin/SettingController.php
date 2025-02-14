<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    public function index()
    {
        // Retrieve the first setting record from the database
        $setting = Setting::first();
        // Return the settings view and pass the settings data
        return view('admin.setting.index', compact('setting'));
    }

    public function store(Request $request)
    {
        // Retrieve the first setting record from the database
        $setting = Setting::first();

        // Validate incoming request data
        $validatedData = $request->validate([
            'website_name' => 'required|string',
            'website_url' => 'required|url',
            'page_title' => 'nullable|string',
            'meta_keyword' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'address' => 'nullable|string',
            'phone1' => 'required|string',
            'phone2' => 'nullable|string',
            'email1' => 'required|email',
            'email2' => 'nullable|email',
            'facebook' => 'nullable|string',
            'twitter' => 'nullable|string',
            'instagram' => 'nullable|string',
            'youtube' => 'nullable|string',
            'logo' => 'nullable|mimes:jpg,jpeg,png,gif|max:2048', // Add validation for logo file type and size
        ]);

        // Handle logo upload if file is present
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($setting && $setting->logo) {
                if (file_exists($setting->logo)) {
                    unlink($setting->logo); // Delete the old file
                }
            }

            // Handle file upload
            $file = $request->file('logo');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '.' . $extension;

            // Store the uploaded file in public directory
            $file->move(public_path('uploads/logo/'), $filename);

            // Save the file path to the database
            $logoPath = 'uploads/logo/' . $filename;
        }

        // If settings exist, update them; otherwise, create a new one
        if ($setting) {
            $setting->update([
                'website_name' => $request->website_name,
                'website_url' => $request->website_url,
                'page_title' => $request->page_title,
                'meta_keyword' => $request->meta_keyword,
                'meta_description' => $request->meta_description,
                'address' => $request->address,
                'phone1' => $request->phone1,
                'phone2' => $request->phone2,
                'email1' => $request->email1,
                'email2' => $request->email2,
                'facebook' => $request->facebook,
                'twitter' => $request->twitter,
                'instagram' => $request->instagram,
                'youtube' => $request->youtube,
                'logo' => $logoPath ?? $setting->logo, // Only update the logo if it's uploaded
            ]);

            return redirect()->back()->with('message', 'Setting Updated');
        } else {
            // If no settings exist, create a new one
            Setting::create([
                'website_name' => $request->website_name,
                'website_url' => $request->website_url,
                'page_title' => $request->page_title,
                'meta_keyword' => $request->meta_keyword,
                'meta_description' => $request->meta_description,
                'address' => $request->address,
                'phone1' => $request->phone1,
                'phone2' => $request->phone2,
                'email1' => $request->email1,
                'email2' => $request->email2,
                'facebook' => $request->facebook,
                'twitter' => $request->twitter,
                'instagram' => $request->instagram,
                'youtube' => $request->youtube,
                'logo' => $logoPath ?? null, // If logo is uploaded, save path
            ]);

            return redirect()->back()->with('message', 'Setting Created');
        }
    }
}
