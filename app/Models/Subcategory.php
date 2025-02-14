<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subcategory extends Model
{
    use HasFactory;
    protected $table = 'subcategories';
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'image',
        'banner',
        'meta_title',
        'meta_keyword',
        'meta_description',
        'status',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id','id');
    }

    public function brands()
    {
        return $this->hasMany(Brand::class);
    }
}
