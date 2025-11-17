<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\SalesOrderItem;
use App\Models\Tenant;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Exports\FinanceReportExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends Controller
{
    public function dashboard(Request $request)
    {
        // Ambil admin yang sedang login
        $admin = Auth::guard('admin')->user();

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

        // Pendapatan harian
        $dailyRevenue = DB::table('sales_order')
            ->selectRaw('DATE(date) as date, SUM(total_harga) as total')
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date'); // ['2025-11-01' => 150000, ...]

        // Produksi container harian: jumlah container per hari
        $dailyProduction = SalesOrderItem::select('sales_order.date', DB::raw('COUNT(*) as total_container'))
            ->join('sales_order', 'sales_order.id', '=', 'sales_order_item.sales_order_id')
            ->whereMonth('sales_order.date', $month)
            ->whereYear('sales_order.date', $year)
            ->groupBy('sales_order.date')
            ->orderBy('sales_order.date')
            ->get();

        // Format array supaya mudah ditampilkan di Blade
        $dailyProduction = $dailyProduction->mapWithKeys(function ($item) {
            return [Carbon::parse($item->date)->format('d F Y') => $item->total_container];
        });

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

        return view('finance.dashboard.index', compact('totalTenants', 'role', 'totalRevenue', 'dailyRevenue', 'month', 'year', 'months', 'dailyProduction'));
    }

    public function exportExcel(Request $request)
    {
        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);

        return Excel::download(new FinanceReportExport($month, $year), "Finance_Report_{$month}_{$year}.xlsx");
    }

    public function exportPDF(Request $request)
    {
        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);

        $salesItems = SalesOrderItem::with('order.tenant')
            ->whereHas('order', function ($q) use ($month, $year) {
                $q->whereMonth('date', $month)
                    ->whereYear('date', $year);
            })->get();

        $totalRevenue = $salesItems->sum(function ($item) {
            return $item->kategori === 'FNB' ? 15000 : 30000;
        });

        $totalTenants = Tenant::count();

        $dailyRevenue = DB::table('sales_order')
            ->selectRaw('DATE(date) as date, SUM(total_harga) as total')
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');

        $dailyProduction = SalesOrderItem::select('sales_order.date', DB::raw('COUNT(*) as total_container'))
            ->join('sales_order', 'sales_order.id', '=', 'sales_order_item.sales_order_id')
            ->whereMonth('sales_order.date', $month)
            ->whereYear('sales_order.date', $year)
            ->groupBy('sales_order.date')
            ->orderBy('sales_order.date')
            ->get()
            ->mapWithKeys(function ($item) {
                return [\Carbon\Carbon::parse($item->date)->format('d F Y') => $item->total_container];
            });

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

        $pdf = Pdf::loadView('finance.report.index', compact(
            'salesItems',
            'totalRevenue',
            'totalTenants',
            'dailyRevenue',
            'dailyProduction',
            'month',
            'year',
            'months'
        ));

        return $pdf->download("Finance_Report_{$month}_{$year}.pdf");
    }
}
