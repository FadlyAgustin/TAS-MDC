<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SalesOrderItem extends Model
{
    use HasFactory;

    protected $table = 'sales_order_item';

    protected $fillable = [
        'sales_order_id',
        'container_id',
        'kategori',
        'satuan',
        'keterangan'
    ];

    public function order()
    {
        return $this->belongsTo(SalesOrder::class, 'sales_order_id');
    }

    public function container()
    {
        return $this->belongsTo(Container::class);
    }
}
