<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BrandController extends Controller
{
    public function brand(Request $request)
    {
        $search = $request->search;

        $brands = Brand::when($search, function ($query) use ($search) {
            $query->where('brand_name', 'like', '%' . $search . '%');
        })
            ->orderBy('created_at', 'desc')
            ->paginate(6) // jumlah per halaman
            ->withQueryString();

        return view('warehouse.brand.index', compact('brands', 'search'));
    }

    // Simpan brand baru
    public function store(Request $request)
    {
        $request->validate([
            'brand_name' => 'required|unique:brand,brand_name',
            'lokasi' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:2048',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('brand', 'public');
        }

        Brand::create([
            'brand_name' => $request->brand_name,
            'lokasi' => $request->lokasi,
            'logo' => $logoPath,
        ]);

        return redirect()->back()->with('success', 'Brand baru berhasil ditambahkan!');
    }

    // Update brand
    public function update(Request $request, $id)
    {
        $brand = Brand::findOrFail($id);

        $request->validate([
            'brand_name' => 'required|unique:brand,brand_name,' . $brand->id,
            'lokasi' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:2048',
        ]);

        // Hapus logo lama jika upload baru
        if ($request->hasFile('logo')) {
            if ($brand->logo && Storage::disk('public')->exists($brand->logo)) {
                Storage::disk('public')->delete($brand->logo);
            }

            $logoPath = $request->file('logo')->store('brand', 'public');
            $brand->logo = $logoPath;
        }

        $brand->brand_name = $request->brand_name;
        $brand->lokasi = $request->lokasi;
        $brand->save();

        return redirect()->back()->with('success', 'Brand berhasil diperbarui!');
    }

    // Hapus brand
    public function destroy($id)
    {
        $brand = Brand::findOrFail($id);

        // Hapus file logo jika ada
        if ($brand->logo && Storage::disk('public')->exists($brand->logo)) {
            Storage::disk('public')->delete($brand->logo);
        }

        $brand->delete();

        return redirect()->back()->with('success', 'Brand berhasil dihapus!');
    }
}
