<?php

namespace App\Models\product;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    public $timestamps = false;

    protected $fillable = [
        'name',
        'description',
        'sku',
        'supplier_id',
        'brand_id',
        'product_type_id',
        'category_id',
        'subcategory_id',
        'price',
        'cost',
        'image',
        'stock_quantity',
        'status',
        'create_by',
        'update_by',
    ];

    // Casts
    protected $casts = [
        'create_date' => 'datetime',
        'update_date' => 'datetime',
    ];

    /*public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }*/
}
