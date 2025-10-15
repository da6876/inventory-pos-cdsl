<?php

namespace App\Models\inventory\purchase;

use App\Models\supplier\Supplier;
use App\Models\warehouse\Warehouse;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseOrder extends Model
{
    protected $table = 'purchase_orders';

    protected $fillable = [
        'po_number',
        'supplier_id',
        'warehouse_id',
        'order_date',
        'received_date',
        'total_amount',
        'status',
        'payment_status',
        'remarks',
        'create_by',
        'update_by',
    ];

    public $timestamps = false;
    protected $casts = [
        'order_date' => 'datetime',
        'received_date' => 'datetime',
    ];
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }
}
