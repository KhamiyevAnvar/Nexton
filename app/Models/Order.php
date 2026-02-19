<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'surname',
        'phone',
        'email',
        'address_first',
        'apt',
        'address_second',
        'city',
        'country',
        'state',
        'postal_code',
        'status'
    ];


    public function users()
    {
        return $this->hasOne(User::class,    'id', 'user_id');
    }


    public function orderItem()
    {
        return $this->hasMany(OrderItem::class,  'order_id', 'id');
    }
}
