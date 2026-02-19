<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductDetailPhoto extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_detail_id',
        'photo'
    ];
}
