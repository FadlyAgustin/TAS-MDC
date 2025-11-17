<!DOCTYPE html>
<html>
<head>
    <title>Laporan Finance - {{ $months[$month] }} {{ $year }}</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background: #eee; }
        h4 { margin-bottom: 10px; }
    </style>
</head>
<body>
    <h3>Laporan Finance - {{ $months[$month] }} {{ $year }}</h3>
    <h4>Total Tenant: {{ $totalTenants }}</h4>
    <h4>Total Pendapatan: Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>

    <h4>Pendapatan Harian</h4>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dailyRevenue as $date => $total)
            <tr>
                <td>{{ \Carbon\Carbon::parse($date)->format('d-m-Y') }}</td>
                <td>Rp {{ number_format($total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h4>Produksi Harian (Container)</h4>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Total Container</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dailyProduction as $date => $total)
            <tr>
                <td>{{ $date }}</td>
                <td>{{ $total }} container</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h4>Detail Sales Order</h4>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Tenant</th>
                <th>Brand</th>
                <th>Container</th>
                <th>Kategori</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach($salesItems as $item)
            <tr>
                <td>{{ \Carbon\Carbon::parse($item->order->date)->format('d-m-Y') }}</td>
                <td>{{ $item->order->tenant->company_name ?? '-' }}</td>
                <td>{{ $item->order->brand }}</td>
                <td>{{ $item->container_id }}</td>
                <td>{{ $item->kategori }}</td>
                <td>{{ $item->kategori === 'FNB' ? 15000 : 30000 }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
