<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;

class SalesOrder extends Model
{
    use HasFactory;

    protected $table = 'sales_order';

    protected $fillable = [
        'tenant_id',
        'so_number',
        'date',
        'lokasi',
        'brand',
        'pic_name',
        'phone',
        'delivery_time',
        'total_container',
        'total_harga',
        'status',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {

            // Ambil tanggal dari field "date", bukan created_at
            $orderDate = Carbon::parse($model->date);
            $month = $orderDate->format('n');
            $year = $orderDate->format('Y');

            // Angka romawi
            $romawi = [
                1 => 'I',
                2 => 'II',
                3 => 'III',
                4 => 'IV',
                5 => 'V',
                6 => 'VI',
                7 => 'VII',
                8 => 'VIII',
                9 => 'IX',
                10 => 'X',
                11 => 'XI',
                12 => 'XII'
            ];

            // Hitung jumlah SO pada bulan & tahun yang sama
            $countMonth = DB::table('sales_order')
                ->whereMonth('date', $month)
                ->whereYear('date', $year)
                ->count();

            // Increment
            $noUrut = str_pad($countMonth + 1, 4, '0', STR_PAD_LEFT);

            $model->so_number = "{$noUrut}/MDC/SO/{$romawi[$month]}/{$year}";
        });
    }


    public function items()
    {
        return $this->hasMany(SalesOrderItem::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand', 'brand_name');
    }
}
