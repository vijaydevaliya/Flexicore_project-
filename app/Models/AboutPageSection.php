<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AboutPageSection extends Model
{
    use HasFactory;

    protected $table = 'about_page_sections';

    protected $fillable = [
        'title',
        'content',
        'images',
        'style',


    ];

}
