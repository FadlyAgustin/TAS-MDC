<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Container;
use App\Models\SalesOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SalesOrderController extends Controller
{
    public function order()
    {
        $admin = Auth::guard('admin')->user();

        $brand = $admin->brand ?? null;

        $containers = Container::where('status', 'Active')
            ->orderBy('id', 'asc')
            ->get();

        // Ambil SEMUA SALES ORDER dari SEMUA TENANT
        $orders = SalesOrder::with('tenant')
            ->orderBy('id', 'asc')
            ->paginate(5);

        return view('warehouse.order.index', compact('orders', 'containers', 'brand'));
    }

    public function show($id)
    {
        $order = SalesOrder::with([
            'items.container',
            'tenant.brand'
        ])->findOrFail($id);

        return view('warehouse.order.detail', compact('order'));
    }

    public function submit(Request $request, $id)
    {
        $order = SalesOrder::findOrFail($id);

        $order->status = $request->status;
        $order->save();

        return response()->json([
            'success' => true,
            'message' => 'Status berhasil diperbarui.'
        ]);
    }
}
