<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoCounter extends Model
{
    protected $table = 'so_counters';

    protected $fillable = [
        'prefix',
        'year',
        'month',
        'last_number',
    ];
}
