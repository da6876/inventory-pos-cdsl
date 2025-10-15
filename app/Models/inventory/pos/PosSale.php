<?php

namespace App\Models\inventory\pos;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class PosSale extends Model
{
    protected $table = 'pos_sales';
    public $timestamps = false;

    protected $fillable = [
        'terminal_id',
        'user_id',
        'sale_datetime',
        'total_amount',
        'payment_method',
    ];

    protected $casts = [
        'create_date' => 'datetime',
        'update_date' => 'datetime',
    ];

    public function terminal() {
        return $this->belongsTo(related: PosTerminal::class);
    }
    
    public function user() {
        return $this->belongsTo(User::class);
    }
    
    public function items() {
        return $this->hasMany(PosSaleItem::class, 'sale_id');
    }
    
}
