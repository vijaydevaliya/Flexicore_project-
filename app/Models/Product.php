<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ProductImage;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\productColor;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'category_id',
        'subcategory_id',
        'name',
        'slug',
        'brand',
        'small_description',
        'description',
        'original_price',
        'selling_price',
        'quantity',
        'trending',
        'featured',
        'status',
        'meta_title',
        'meta_keyword',
        'meta_description',

    ];

    public function Category(){
        return $this->belongsTo(Category::class, 'category_id','id');
    }

    public function recommendedProducts()
    {
        return $this->belongsToMany(Product::class, 'product_recommendations', 'product_id', 'recommended_product_id');
    }

    public function subcategory(){
        return $this->belongsTo(Subcategory::class, 'subcategory_id','id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function productImages()
    {
        return $this->hasMany(ProductImage::class,'product_id','id');
    }

    public function productColors()
    {
        return $this->hasMany(ProductColor::class,'product_id','id');
    }

}
