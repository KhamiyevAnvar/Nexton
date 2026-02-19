<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Basket extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_detail_id',
        'user_id',
        'quantity'
    ];


    public function productDetail()
    {
        return $this->belongsTo(ProductDetail::class,   'product_detail_id', 'id');
    }
}
