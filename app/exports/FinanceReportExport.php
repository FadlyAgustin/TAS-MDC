<?php

namespace App\Exports;

use App\Models\SalesOrderItem;
use App\Models\SalesOrder;
use App\Models\Tenant;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class FinanceReportExport implements FromCollection, WithHeadings
{
    protected $month;
    protected $year;

    public function __construct($month, $year)
    {
        $this->month = $month;
        $this->year = $year;
    }

    public function collection()
    {
        $salesItems = SalesOrderItem::with('order.tenant')
            ->whereHas('order', function ($q) {
                $q->whereMonth('date', $this->month)
                    ->whereYear('date', $this->year);
            })
            ->get();

        return $salesItems->map(function ($item) {
            return [
                'Tanggal' => Carbon::parse($item->order->date)->format('d-m-Y'),
                'Tenant' => $item->order->tenant->company_name ?? '-',
                'Brand' => $item->order->brand,
                'Container' => $item->container_id,
                'Kategori' => $item->kategori,
                'Harga' => $item->kategori === 'FNB' ? 15000 : 30000,
            ];
        });
    }

    public function headings(): array
    {
        return ['Tanggal', 'Tenant', 'Brand', 'Container', 'Kategori', 'Harga'];
    }
}
