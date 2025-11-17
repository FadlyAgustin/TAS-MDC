<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\SalesOrder;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function dashboard()
    {
        // Ambil tenant yang sedang login
        $tenant = Auth::guard('tenant')->user();

        // Ambil lokasi dari brand tenant
        $lokasiTenant = $tenant->brand->lokasi ?? '-';

        // Hitung total order tenant ini
        $totalOrders = SalesOrder::where('tenant_id', $tenant->id)->count();

        // Total order bulan ini
        $totalOrdersThisMonth = SalesOrder::where('tenant_id', $tenant->id)
            ->whereYear('date', Carbon::now()->year)
            ->whereMonth('date', Carbon::now()->month)
            ->count();

        $pendingApproval = SalesOrder::where('tenant_id', $tenant->id)
            ->where('status', 'Submitted')
            ->count();

        $Approval = SalesOrder::where('tenant_id', $tenant->id)
            ->where('status', 'Approved')
            ->count();

        $inTransit = SalesOrder::where('tenant_id', $tenant->id)
            ->where('status', 'In Transit')
            ->count();

        $delivered = SalesOrder::where('tenant_id', $tenant->id)
            ->where('status', 'Delivered')
            ->count();


        // Ambil company name
        $companyName = $tenant->company_name ?? '-';

        return view('tenant.dashboard.index', compact('totalOrders', 'companyName', 'lokasiTenant', 'totalOrdersThisMonth', 'pendingApproval', 'Approval', 'inTransit', 'delivered'));
    }

    public function orderSummary()
    {
        $tenant = Auth::guard('tenant')->user();

        return response()->json([

            'totalOrders' => SalesOrder::where('tenant_id', $tenant->id)->count(),

            'pendingApproval' => SalesOrder::where('tenant_id', $tenant->id)
                ->where('status', 'Submitted')
                ->count(),

            'Approval' => SalesOrder::where('tenant_id', $tenant->id)
                ->where('status', 'Approved')
                ->count(),

            'inTransit' => SalesOrder::where('tenant_id', $tenant->id)
                ->where('status', 'In Transit')
                ->count(),

            'delivered' => SalesOrder::where('tenant_id', $tenant->id)
                ->where('status', 'Delivered')
                ->count(),
        ]);
    }
}
