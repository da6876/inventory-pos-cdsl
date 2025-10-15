<?php

namespace App\Models\product;

use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model
{
    protected $table = 'subcategories';
    public $timestamps = false;

    protected $fillable = [
        'name',
        'description',
        'category_id',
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
