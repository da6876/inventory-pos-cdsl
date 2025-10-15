<?php

namespace App\Models\inventory\pos;

use App\Models\product\Product;
use Illuminate\Database\Eloquent\Model;

class PosSaleItem extends Model
{
    protected $table = 'pos_sale_items';
    public $timestamps = false;

    protected $fillable = [
        'sale_id',
        'product_id',
        'quantity',
        'unit_price',
    ];

    protected $casts = [
        'create_date' => 'datetime',
        'update_date' => 'datetime',
    ];
    public function product() {
        return $this->belongsTo(Product::class);
    }
    
}
