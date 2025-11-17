<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sales Order Report</title>  

    <style>

        body { font-family: Arial, sans-serif; font-size: 12px;  font-size: 12px;
        margin-bottom: 60px;}

        .title {
            text-align: center;
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 10px;
        }

        table { width: 100%; border-collapse: collapse; }

        .info-table td {
            padding: 2px 4px;
            font-size: 12px;
        }

        .box-right {
            border: 1px solid #000;
            padding: 10px;
            width: 180px;
            font-size: 13px;
        }

        .items-table th, .items-table td {
            border: 1px solid #000;
            padding: 4px;
            font-size: 11px;
        }

        .items-table th {
            text-align: center;
            font-weight: bold;
        }

        .signature {
            margin-top: 40px;
            font-size: 12px;
            width: 100%;
        }

        .signature td {
            padding-top: 40px;
            text-align: center;
        }

        .notes {
            font-size: 11px;
            margin-top: 15px;
        }

        .section-title { font-weight: bold; margin-top: 20px; margin-bottom: 5px; font-size: 14px; }

        .info-tenant { border: 1px solid #444; padding: 6px; }

        th { background: #eee; }
        
        .footer {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        text-align: center;
        font-size: 10px;
        border-top: 1px solid #ccc;
        padding-top: 5px;
    }
    </style>
</head>
<body>

<!-- LOGO HEADER -->
<div style="width: 100%; display: flex; justify-content: space-between; align-items: center;">
    <div style="width: 100%; text-align: right;">
        <img src="{{ public_path('assets/img/logo/TAS.webp') }}" alt="TAS Logo" style="height: 80px;">
    </div>
</div>

<div class="title">SALES ORDER MERCHANDISE DISTRIBUTION CHANNEL</div>

<table style="width: 100%;">
    <tr>
        <td class="info-tenant" style="vertical-align: top; width: 70%;">
            <table class="info-table">
                <tr><td class="info-tenant">Hari / Tanggal</td><td class="info-tenant"> {{ \Carbon\Carbon::parse($order->date)->translatedFormat('d F Y') }}</td></tr>
                <tr><td class="info-tenant">Area</td><td class="info-tenant"> {{ $order->lokasi }}</td></tr>
                <tr><td class="info-tenant">Nama Brand</td><td class="info-tenant"> {{ $order->brand }}</td></tr>
                <tr><td class="info-tenant">Perusahaan</td><td class="info-tenant"> {{ $order->tenant->company_name }}</td></tr>
                <tr><td class="info-tenant">PIC</td><td class="info-tenant"> {{ $order->pic_name }}</td></tr>
                <tr><td class="info-tenant">No. HP</td><td class="info-tenant"> {{ $order->phone }}</td></tr>
                <tr><td class="info-tenant">Delivery Time</td><td class="info-tenant"> {{ $order->delivery_time }} WIB</td></tr>
            </table>
        </td>

        <td class="info-tenant" style="vertical-align: top; width: 30%;">
            <div class="box-right" style="text-align: center;">
                <div style="margin-bottom: 10px;">
                    <strong>SO NOMOR:</strong><br>
                    {{ $order->so_number }}
                </div>
                <div style="margin-bottom: 10px;">
                <strong>No. Perusahaan</strong><br>
                {{ $order->tenant->phone }}
                </div>
                <div style="margin-bottom: 10px;">
                <strong>Status:</strong><br>
                {{ ucfirst($order->status) }}
                </div>
            </div>
        </td>
    </tr>
</table>

<br>
<div class="section-title">Order Information</div>
<table class="items-table">
    <thead>
        <tr>
            <th>No</th>
            <th>Container</th>
            <th>Kategori</th>
            <th>Satuan</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody style="text-align: center;">
        @foreach ($order->items as $i => $item)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $item->container->container_id ?? '-' }}</td>
                <td>{{ $item->kategori }}</td>
                <td>{{ $item->satuan }}</td>
                <td>{{ $item->keterangan ?? '-' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<br>
<strong>Jumlah Container yang dikirimkan :</strong> {{ $order->total_container }}

<div class="notes">
    <strong>Catatan :</strong><br>
    1. Sales order merupakan <strong><i>permohonan layanan Merchandise Distribution Channel.</i></strong><br>
    2. Menyatakan bahwa barang/kebutuhan gerai, dikirimkan adanya dan mengakui telah menggunakan layanan MDC.<br>
    3. Barang/kebutuhan gerai masuk dalam kategori prohibited item kami tarik kembali.
</div>

<table class="signature">
    <tr>
        <td>Menyerahkan,<br><br><br><br>_____________________<br><br>PT. Trans Aviasi Sinergi</td>
        <td>Verifikasi,<br><br><br><br>_____________________<br><br><br></td>
        <td>Yang Menerima,<br>
        <div style="margin-top: 10px;">
        @php
            $brand = \App\Models\Brand::where('brand_name', $order->brand)->first();
        @endphp
        
        @if($brand && $brand->logo)
            <img src="{{ public_path('storage/' . $brand->logo) }}" 
                 alt="{{ $brand->brand_name }}" 
                 style="height: 30px; display: block; margin: 0 auto;">
        @else
            <span>No Logo</span>
        @endif
        </div>
        <div style="font-size: 18px;">
            _____________________
        </div>
        <div style="margin-top: 10px;">Tenant/Brand/Gerai</div></td>
    </tr>
</table>

<div class="footer">
    Generated by MDC System – {{ now()->setTimezone('Asia/Jakarta')->format('d M Y (H:i:s)') }} WIB
</div>
</body>
</html>
