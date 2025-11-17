<?php

namespace App\Http\Controllers\Admin;

use App\Exports\WarehouseReportExport;
use App\Http\Controllers\Controller;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\Tenant;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends Controller
{
    public function dashboard(Request $request)
    {
        // Ambil admin yang sedang login
        $admin = Auth::guard('admin')->user();

        // Total order dari semua tenant
        $totalOrders = SalesOrder::count();

        // Jumlah container total dari semua order
        $totalTenants = Tenant::count();

        // Ambil bulan & tahun dari query string, default bulan sekarang
        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);

        // Hitung total pendapatan semua tenant untuk bulan/tahun tertentu
        $totalRevenue = SalesOrderItem::whereHas('order', function ($q) use ($month, $year) {
            $q->whereMonth('date', $month)
                ->whereYear('date', $year);
        })->get()->sum(function ($item) {
            return $item->kategori === 'FNB' ? 15000 : 30000;
        });

        // =============================
        // 🔥 Tambahkan Hitungan Status
        // =============================

        $pendingApproval = SalesOrder::where('status', 'Submitted')->count();
        $inTransit = SalesOrder::where('status', 'In Transit')->count();
        $delivered = SalesOrder::where('status', 'Delivered')->count();

        $months = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];


        // Ambil role admin
        $role = $admin->role;

        // Bisa ditambah data lain sesuai kebutuhan
        return view('warehouse.dashboard.index', compact('totalOrders', 'totalTenants', 'role', 'totalRevenue', 'month', 'year', 'months', 'pendingApproval', 'inTransit', 'delivered'));
    }

    public function exportExcel()
    {
        return Excel::download(new WarehouseReportExport, 'data-order.xlsx');
    }

    public function exportPdf()
    {
        $orders = SalesOrder::orderBy('id', 'asc')->get();

        $pdf = Pdf::loadView('warehouse.dashboard.data-order-pdf', compact('orders'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('data-order.pdf');
    }
}
