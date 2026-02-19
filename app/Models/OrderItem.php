<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'order_id',
        'product_detail_id',
        'quantity',
    ];


    public function productDetails()
    {
        return $this->belongsTo(ProductDetail::class,  'product_detail_id', 'id');
    }
}
