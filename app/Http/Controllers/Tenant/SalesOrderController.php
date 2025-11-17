<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Container;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\SoCounter;
use Barryvdh\DomPDF\Facade\Pdf as FacadePdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class SalesOrderController extends Controller
{
    public function order()
    {
        $tenant = auth('tenant')->user();
        $brand = $tenant->brand;

        $query = Container::where('status', 'Active');
        $containers = $query->orderBy('id', 'asc')->get();
        $orders = SalesOrder::select('id', 'so_number', 'date', 'total_harga', 'status', 'updated_at')
            ->where('tenant_id', auth('tenant')->id())
            ->orderBy('id', 'asc')
            ->paginate(5)
            ->withQueryString();
        return view('tenant.order.index', compact('orders', 'containers', 'brand'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'pic_name' => 'required|string',
            'phone' => 'nullable|string',
            'delivery_time' => 'nullable',
            'total_container' => 'required|integer',
            'total_harga' => 'required|numeric',
            'items' => 'required|array|min:1',
            'items.*.container_id' => 'required',
            'items.*.kategori' => 'required|in:FNB,Non-FNB',
        ]);

        $tenant = auth('tenant')->user();
        if (!$tenant) {
            return response()->json([
                'success' => false,
                'message' => 'User tenant tidak ditemukan.',
            ], 400);
        }

        /**
         * ===============================
         * 1. VALIDASI TANGGAL & WAKTU
         * ===============================
         */
        $inputDate = $request->date;
        $inputTime = $request->delivery_time;

        $now = now();
        $today = $now->toDateString();

        // Jika tanggal hari ini → wajib +1 jam dari sekarang
        if ($inputDate == $today) {

            $deliveryDateTime = Carbon::parse("$inputDate $inputTime");
            $minTime = $now->copy()->addHour();

            if ($deliveryDateTime->lessThan($minTime)) {
                return response()->json([
                    'success' => false,
                    'errors' => [
                        'delivery_time' => ['Waktu pengiriman minimal 1 jam dari waktu sekarang.']
                    ]
                ], 422);
            }
        }

        /** 
         * ----------------------------------------------
         * 2. RETRY LOGIC untuk generate nomor SO
         * ----------------------------------------------
         */
        $maxRetry = 5;
        $retryCount = 0;
        $brand = $tenant->brand;

        do {
            try {
                DB::beginTransaction();

                /** 
                 * ===============================
                 * 3. Generate Nomor SO Unik
                 * ===============================
                 */

                $so_number = $this->generateSoNumber($request->date);

                /**
                 * ===============================
                 * 4. Simpan Sales Order
                 * ===============================
                 */
                $order = SalesOrder::create([
                    'tenant_id' => $tenant->id,
                    'so_number' => $so_number,
                    'date' => $request->date,
                    'lokasi' => $brand->lokasi ?? null,
                    'brand' => $brand->brand_name,
                    'pic_name' => $request->pic_name,
                    'phone' => $request->phone,
                    'delivery_time' => $request->delivery_time,
                    'total_container' => $request->total_container,
                    'total_harga' => $request->total_harga,
                ]);

                /** 
                 * ===============================
                 * 5. Proses Item Container
                 * ===============================
                 */
                foreach ($request->items as $item) {

                    $container = Container::where('container_id', $item['container_id'])
                        ->lockForUpdate()
                        ->first();

                    if (!$container) {
                        DB::rollBack();
                        return response()->json([
                            'success' => false,
                            'message' => 'Container tidak ditemukan: ' . $item['container_id'],
                        ], 200);
                    }

                    if ($container->status !== 'Active') {
                        DB::rollBack();
                        return response()->json([
                            'success' => false,
                            'message' => 'Mohon order ulang, karena container ' . $item['container_id'] . ' sudah digunakan.',
                        ], 200);
                    }

                    // Simpan item
                    SalesOrderItem::create([
                        'sales_order_id' => $order->id,
                        'container_id' => $container->id,
                        'kategori' => $item['kategori'],
                        'satuan' => $item['satuan'] ?? null,
                        'keterangan' => $item['keterangan'] ?? null,
                    ]);

                    // Update status container jadi digunakan
                    $container->update(['status' => 'Used']);
                }


                DB::commit();
                break; // sukses, stop retry

            } catch (\Illuminate\Database\QueryException $qe) {

                DB::rollBack();

                // Jika duplicate so_number (1062) → generate ulang
                if ($qe->errorInfo[1] == 1062) {
                    $retryCount++;
                    if ($retryCount >= $maxRetry) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Gagal membuat nomor SO unik setelah beberapa percobaan.',
                        ], 500);
                    }

                    // lanjut retry
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Database error: ' . $qe->getMessage(),
                    ], 500);
                }
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                ], 400);
            }
        } while ($retryCount < $maxRetry);

        /** 
         * ===============================
         * 6. Return success
         * ===============================
         */
        return response()->json([
            'success' => true,
            'message' => 'Sales order berhasil disimpan',
            'so_number' => $order->so_number,
            'redirect_url' => route('tenant.order.detail', $order->id)
        ]);
    }

    private function generateSoNumber($date)
    {
        return DB::transaction(function () use ($date) {

            // Ambil bulan dan tahun dari tanggal input
            $year = date('Y', strtotime($date));
            $monthNumber = date('m', strtotime($date)); // 01–12
            $monthRoman = $this->convertToRoman($monthNumber);

            $prefix = "MDC/SO";

            // Ambil counter berdasarkan bulan & tahun input (RESET per BULAN)
            $counter = SoCounter::where('year', $year)
                ->where('month', $monthNumber)
                ->lockForUpdate()
                ->first();

            if (!$counter) {
                $counter = SoCounter::create([
                    'prefix' => $prefix,
                    'year'   => $year,
                    'month'  => $monthNumber,
                    'last_number' => 0,
                ]);
            }

            // Nomor urut baru
            $next = $counter->last_number + 1;

            // Update counter
            $counter->update(['last_number' => $next]);

            // Format angka 4 digit
            $num = str_pad($next, 4, '0', STR_PAD_LEFT);

            // Format final: 0001/MDC/SO/XII/2025
            return "{$num}/{$prefix}/{$monthRoman}/{$year}";
        });
    }

    private function convertToRoman($month)
    {
        $roman = [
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
            12 => 'XII',
        ];

        return $roman[(int)$month];
    }

    public function show($id)
    {
        $order = SalesOrder::with('items.container')
            ->where('tenant_id', auth()->guard('tenant')->id()) // filter tenant
            ->findOrFail($id);

        return view('tenant.order.detail', compact('order'));
    }

    public function submit($id)
    {
        $order = SalesOrder::where('tenant_id', auth('tenant')->id())
            ->findOrFail($id);

        if ($order->status === 'Submitted') {
            return back()->with('info', 'Order sudah disubmit sebelumnya.');
        }

        $order->status = 'Submitted';
        $order->save();

        return back()->with('success', 'Order berhasil disubmit.');
    }

    public function report($id)
    {
        $order = SalesOrder::with('items.container', 'brand')->where('tenant_id', auth()->guard('tenant')->id()) // filter tenant
            ->findOrFail($id);

        $brands = $order->brand;

        $fileName = 'SalesOrder-' . str_replace(['/', '\\'], '-', $order->so_number) . '.pdf';

        $pdf = FacadePdf::loadView('tenant.order.report', compact('order', 'brands'))
            ->setPaper('A4', 'portrait');

        return $pdf->stream($fileName);
    }
}
