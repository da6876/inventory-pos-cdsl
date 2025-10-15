<?php

namespace App\Models\supplier;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{

    protected $table = 'suppliers';
    public $timestamps = false;

    protected $fillable = [
        'company_name',
        'contact_person',
        'email',
        'phone',
        'address',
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
