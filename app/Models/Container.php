<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Container extends Model
{
    use SoftDeletes;
    protected $table = 'container';

    // Kolom yang dapat diisi secara massal
    protected $fillable = [
        'container_id',
        'status',
    ];

    public function items()
    {
        return $this->hasMany(SalesOrder::class);
    }
}
