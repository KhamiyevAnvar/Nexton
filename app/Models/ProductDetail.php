<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'color_id',
        'category_id',
        'size_id',
        'material_id',
        'tag_id',
        'other_label',
        'other_value',
        'quantity',
        'price',
        'barcode_number',
        'status',
        'publishing_at'
    ];

    public function products()
    {
        return $this->belongsTo(Product::class,   'product_id', 'id');
    }

    public function productColor()
    {
        return $this->belongsTo(Color::class, 'color_id', 'id');
    }

    public function productCategory()
    {
        return $this->belongsTo(Category::class,  'category_id', 'id');
    }

    public function productSize()
    {
        return $this->belongsTo(Size::class,  'size_id', 'id');
    }

    public function productMaterial()
    {
        return $this->belongsTo(Material::class, 'material_id', 'id');
    }

    public function productTag()
    {
        return $this->belongsTo(Tag::class, 'tag_id', 'id');
    }

    public function productImages()
    {
        return $this->hasMany(ProductDetailPhoto::class,  'product_detail_id', 'id',);
    }

    public function productStar()
    {
        return $this->hasMany(ProductDetailStar::class, 'product_detail_id', 'id');
    }
}