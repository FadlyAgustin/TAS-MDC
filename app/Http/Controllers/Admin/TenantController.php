<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TenantController extends Controller
{
    public function managementTenant()
    {
        $brands = \App\Models\Brand::orderBy('brand_name')->get();
        $tenants = Tenant::with('brand')->latest()->get();
        return view('warehouse.tenant.index', compact('brands', 'tenants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:150',
            'email' => 'required|email|unique:tenant,email',
            'password' => 'required|min:6',
            'phone' => 'nullable|string|max:15',
            'brand_id' => 'required|exists:brand,id',
        ]);

        Tenant::create([
            'company_name' => $request->company_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'brand_id' => $request->brand_id,
        ]);

        return redirect()->back()->with('success', 'Tenant baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $tenant = Tenant::findOrFail($id);

        $request->validate([
            'company_name' => 'required|string|max:150',
            'email' => 'required|email|unique:tenant,email,' . $tenant->id,
            'phone' => 'nullable|string|max:15',
            'brand_id' => 'required|exists:brand,id',
            'password' => 'nullable|min:6',
        ]);

        $data = $request->only(['company_name', 'email', 'phone', 'brand_id']);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $tenant->update($data);

        return redirect()->back()->with('success', 'Tenant berhasil diperbarui!');
    }

    public function delete($id)
    {
        $tenant = Tenant::findOrFail($id);
        $tenant->delete();

        return redirect()->back()->with('success', 'Tenant berhasil dihapus!');
    }
}
