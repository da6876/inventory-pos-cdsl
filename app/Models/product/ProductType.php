<?php

namespace App\Models\product;

use Illuminate\Database\Eloquent\Model;

class ProductType extends Model
{
    protected $table = 'product_types';
    public $timestamps = false;

    protected $fillable = [
        'name',
        'description',
        'status',
        'create_by',
        'update_by',
    ];

    // Casts
    protected $casts = [
        'create_date' => 'datetime',
        'update_date' => 'datetime',
    ];
}
