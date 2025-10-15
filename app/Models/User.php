<?php

namespace App\Models;

use App\Models\supplier\Supplier;
use App\Models\warehouse\Warehouse;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    use HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'status',
    ];
    protected $hidden = [
        'password',
        'remember_token',
    ];
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function supplierProfile()
    {
        return $this->hasOne(Supplier::class);
    }

    public function warehouseProfile()
    {
        return $this->hasOne(Warehouse::class);
    }
    public function role()
    {
        return $this->belongsTo(Role::class); // if using a role_id foreign key
    }
}
