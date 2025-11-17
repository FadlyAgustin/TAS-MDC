<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tenant extends Authenticatable
{
    use HasFactory, SoftDeletes;

    protected $table = 'tenant';

    protected $fillable = [
        'company_name',
        'email',
        'password',
        'phone',
        'brand_id',
        'role',
    ];

    protected $hidden = ['password'];

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function orders()
    {
        return $this->hasMany(SalesOrder::class);
    }

    public function isTenant()
    {
        return $this->role === 'tenant';
    }
}
