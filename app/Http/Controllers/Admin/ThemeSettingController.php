<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ThemeSetting;

class ThemeSettingController extends Controller
{
    public function index()
    {
        $theme = ThemeSetting::first();
        if (!$theme) {
            $theme = ThemeSetting::create([
                'primary_color' => '#f39c12',
                'secondary_color' => '#2c3e50',
                'background_color' => '#ffffff',
                'button_color' => '#3498db',
                'text_color' => '#000000',
            ]);
        }
        return view('admin.theme.theme-settings', compact('theme'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'primary_color' => 'required|string',
            'secondary_color' => 'required|string',
            'background_color' => 'required|string',
            'button_color' => 'required|string',
            'text_color' => 'required|string',
        ]);

        $theme = ThemeSetting::first();
        $theme->primary_color = $request->primary_color;
        $theme->secondary_color = $request->secondary_color;
        $theme->background_color = $request->background_color;
        $theme->button_color = $request->button_color;
        $theme->text_color = $request->text_color;
        $theme->save();

        return redirect()->back()->with('success', 'Theme updated successfully!');
    }
}
