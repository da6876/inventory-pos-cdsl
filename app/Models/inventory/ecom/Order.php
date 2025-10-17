<?php

namespace App\Models\inventory\ecom;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'order_date',
        'total_amount',
        'discount_amount',
        'status',
        'payment_status',
        'shipping_address',
    ];

    protected $casts = [
        'create_date' => 'datetime',
        'update_date' => 'datetime',
    ];
}
