<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\Subcategory;


class Brand extends Model
{

    use HasFactory;
    public $table = "brands";

    protected $fillable = [
        'name',
        'slug',
        'status',
        'category_id',
        'subcategory_id'

    ];

    public function category()
    {

        return $this->belongsTo(Category::class, 'category_id', 'id');

    }

    public function subcategory()
    {

        return $this->belongsTo(Subcategory::class, 'subcategory_id', 'id');

    }



}
