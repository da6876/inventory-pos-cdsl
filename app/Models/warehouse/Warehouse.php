<?php

namespace App\Models\warehouse;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{

    protected $table = 'warehouses';
    public $timestamps = false;

    protected $fillable = [
        'name',
        'location',
        'contact_person',
        'phone',
        'status',
        'create_by',
        'update_by',
    ];

    protected $casts = [
        'create_date' => 'datetime',
        'update_date' => 'datetime',
    ];

}
