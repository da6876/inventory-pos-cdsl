<?php

namespace App\Models\inventory\purchase;

use App\Models\product\Product;
use Illuminate\Database\Eloquent\Model;

class ProductInventory extends Model
{
    protected $table = 'product_inventory';
    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'warehouse_id',
        'quantity',
        'price1',
        'price2',
        'price3',
        'price4',
        'price5',
        'price6',
        'start_date',
        'end_date',
    ];
    protected $casts = [
        'create_date' => 'datetime',
        'update_date' => 'datetime',
    ];
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Product::class);
    }
}
