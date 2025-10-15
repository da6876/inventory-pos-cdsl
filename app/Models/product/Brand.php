<?php

namespace App\Models\product;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Brand extends Model
{
    protected $table = 'brands';
    public $timestamps = false;

    protected $fillable = [
        'name',
        'description',
        'logo_url',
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
