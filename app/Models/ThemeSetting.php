<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ThemeSetting extends Model
{
    use HasFactory;

    // protected $table = "theme_settings";

    protected $fillable = [
            'primary_color',
            'secondary_color',
            'background_color',
            'button_color',
            'text_color',
            'font_style'
    ];
}
