<!DOCTYPE html>
<html>
<head>
    <title>Orders Report</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background: #f2f2f2; }
        h3 { margin-bottom: 0; }
    </style>
</head>
<body>

<h3>Orders Report - Merchandise Distribution Channel</h3>
<p>Bandara Halim Perdanakusuma</p>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>SO Number</th>
            <th>Status</th>
            <th>Date</th>
            <th>Brand</th>
            <th>PIC Name</th>
            <th>Area</th>
            <th>Total Container</th>
            <th>Total Harga</th>
        </tr>
    </thead>
    <tbody>
        @foreach($orders as $o)
        <tr>
            <td>{{ $o->id }}</td>
            <td>{{ $o->so_number }}</td>
            <td>{{ $o->status }}</td>
            <td>{{ $o->date }}</td>
            <td>{{ $o->brand }}</td>
            <td>{{ $o->pic_name }}</td>
            <td>{{ $o->lokasi }}</td>
            <td>{{ $o->total_container }}</td>
            <td>Rp {{ number_format($o->total_harga, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
