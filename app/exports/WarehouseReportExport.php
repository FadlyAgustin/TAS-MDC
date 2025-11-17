<?php

namespace App\Exports;

use App\Models\SalesOrder;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class WarehouseReportExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return SalesOrder::select('id', 'so_number', 'status', 'date', 'brand', 'pic_name', 'lokasi', 'total_container', 'total_harga')
            ->orderBy('id', 'asc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'SO Number',
            'Status',
            'Date',
            'Brand',
            'PIC Name',
            'Area',
            'Total Container',
            'Total Harga'
        ];
    }
}
