<?php

namespace App\Models\stock;

use App\Models\product\Product;
use App\Models\warehouse\Warehouse;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $table = 'stock_movements';

    protected $fillable = [
        'product_id',
        'warehouse_id',
        'movement_type',
        'quantity',
        'reason',
        'reference_type',
        'reference_id',
        'moved_at',
    ];
    public $timestamps = false;

    protected $casts = [
        'moved_at' => 'datetime',
    ];
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }
    public function reference()
    {
        return $this->morphTo();
    }
    public function getDirectionAttribute()
    {
        return match ($this->movement_type) {
            'in' => 'Stock In',
            'out' => 'Stock Out',
            'return' => 'Return',
            default => 'Unknown',
        };
    }
}
