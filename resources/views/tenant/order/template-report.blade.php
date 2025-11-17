<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Sales Order Merchandise Distribution Channel</title>
  <style>
    @page {
      size: A4;
      margin: 20mm;
    }

    body {
      font-family: "Arial", sans-serif;
      font-size: 12px;
      color: #000;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 2px solid #000;
      padding-bottom: 5px;
      margin-bottom: 10px;
    }

    .header img {
      height: 60px;
    }

    .header .title {
      text-align: center;
      flex-grow: 1;
    }

    .header .title h2 {
      margin: 0;
      font-size: 16px;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .info {
      display: flex;
      justify-content: space-between;
      margin-bottom: 10px;
    }

    .info table {
      width: 48%;
      border-collapse: collapse;
    }

    .info td {
      padding: 2px 4px;
      vertical-align: top;
    }

    .info td:first-child {
      width: 35%;
    }

    table.main {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
      font-size: 12px;
    }

    table.main th,
    table.main td {
      border: 1px solid #000;
      text-align: center;
      padding: 4px;
    }

    table.main th {
      background: #f0f0f0;
    }

    .footer {
      margin-top: 25px;
      font-size: 11px;
    }

    .footer p {
      margin: 4px 0;
    }

    .signature {
      margin-top: 30px;
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
    }

    .signature div {
      text-align: center;
      width: 30%;
    }

    .signature img {
      height: 40px;
      opacity: 0.8;
    }

    .notes {
      font-size: 11px;
      margin-top: 20px;
    }

  </style>
</head>
<body>
  <div class="header">
    <img src="https://upload.wikimedia.org/wikipedia/commons/4/4f/Tas_logo.png" alt="Logo TAS">
    <div class="title">
      <h2>Sales Order Merchandise Distribution Channel</h2>
    </div>
    <img src="https://upload.wikimedia.org/wikipedia/commons/9/97/Tcl_logo.png" alt="Logo TCL">
  </div>

  <div class="info">
    <table>
      <tr><td>Hari / Tanggal</td><td>: {{ date }}</td></tr>
      <tr><td>Area</td><td>: PT TAS</td></tr>
      <tr><td>Nama Brand</td><td>: {{ brand }}</td></tr>
      <tr><td>Perusahaan</td><td>: {{ company }}</td></tr>
      <tr><td>PIC</td><td>: {{ pic_name }}</td></tr>
      <tr><td>No. HP</td><td>: {{ phone }}</td></tr>
      <tr><td>Delivery Time</td><td>: {{ delivery_time }}</td></tr>
    </table>
    <table>
      <tr><td>SO Nomor</td><td>: {{ so_number }}</td></tr>
      <tr><td>Nomor Container</td><td>: {{ container_number }}</td></tr>
      <tr><td>Tenant / Brand</td><td>: {{ tenant }}</td></tr>
      <tr><td>No. Telp/HP</td><td>: {{ tenant_phone }}</td></tr>
    </table>
  </div>

  <table class="main">
    <thead>
      <tr>
        <th>No</th>
        <th>Nama Barang</th>
        <th>PLAN</th>
        <th>Satuan</th>
        <th>ACTUAL</th>
        <th>No Container</th>
        <th>Keterangan</th>
      </tr>
    </thead>
    <tbody>
      @for($i = 1; $i <= 25; $i++)
      <tr>
        <td>{{ $i }}</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
      </tr>
      @endfor
      <tr>
        <td colspan="6" style="text-align:right; font-weight:bold;">Jumlah Container yang dikirimkan</td>
        <td>{{ $total_container }}</td>
      </tr>
    </tbody>
  </table>

  <div class="notes">
    <p><strong>Catatan :</strong></p>
    <ol>
      <li>Sales order merupakan permohonan layanan Merchandise Distribution Channel.</li>
      <li>Menyatakan bahwa barang/kebutuhan gerai, dikirimkan adanya dan mengakui telah menggunakan layanan MDC.</li>
      <li>Barang/kebutuhan gerai masuk dalam kategori prohibited item kami tarik kembali.</li>
    </ol>
  </div>

  <div class="signature">
    <div>
      <p>Menyerahkan,</p><br><br><br>
      <p><strong>PT. Trans Aviasi Sinergi</strong></p>
    </div>
    <div>
      <img src="https://cdn-icons-png.flaticon.com/512/61/61112.png" alt="icon verification">
      <p>Verifikasi,</p>
    </div>
    <div>
      <p>Yang Menerima,</p><br><br><br>
      <p><strong>Tenant / Brand / Gerai</strong></p>
    </div>
  </div>
</body>
</html>
