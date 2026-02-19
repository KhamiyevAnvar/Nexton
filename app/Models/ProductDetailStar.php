<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductDetailStar extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_detail_id',
        'user_id',
        'star',
        'comment'
    ];
}
