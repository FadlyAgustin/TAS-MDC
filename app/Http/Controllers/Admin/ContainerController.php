<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Container;
use Illuminate\Http\Request;

class ContainerController extends Controller
{
    public function container(Request $request)
    {
        $query = Container::query();

        // Search handling
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('container_id', 'like', "%{$search}%")
                ->orWhere('status', 'like', "%{$search}%");
        }

        // Urutkan berdasarkan data pertama ditambahkan
        $containers = $query->orderBy('id', 'asc')->paginate(10);

        return view('warehouse.container.index', compact('containers'));
    }

    public function store(Request $request)
    {
        // Ambil kode terakhir dari tabel
        $lastContainer = Container::orderBy('id', 'desc')->first();

        if ($lastContainer) {
            // Ambil nomor dari kode terakhir, misalnya CNT-005 → 5
            $lastNumber = intval(substr($lastContainer->container_id, 4));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        // Format ulang jadi CNT-001, CNT-002, dst
        $newContainerId = 'CNT-' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

        // Validasi status (tidak perlu validasi container_id manual karena auto)
        $request->validate([
            'status' => 'required',
        ]);

        // Simpan data baru
        Container::create([
            'container_id' => $newContainerId,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Container baru berhasil ditambahkan dengan kode ' . $newContainerId . '.');
    }

    public function update(Request $request, $id)
    {
        $container = Container::findOrFail($id);
        $request->validate([
            'status' => 'required',
        ]);

        $container->update([
            'status' => $request->status,
            'location' => $request->location,
            'container_name' => $request->container_name,
        ]);

        return redirect()->back()->with('success', 'Container berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $container = Container::findOrFail($id);
        $container->delete();

        return redirect()->back()->with('success', 'Container berhasil dihapus.');
    }
}
