@extends('layouts.app')

@section('title', 'Tenant Dashboard')

@section('content')
<div class="container-fluid py-4">
  <!-- Header -->
  <div class="row align-items-center mb-4">
    <div class="col-md-8">
      <h4 class="fw-bold mb-0">Sales Orders</h4>
      <small class="text-muted">Manage merchandise distribution orders</small>
    </div>
    <!--<div class="col-md-4 d-flex justify-content-end">
        <button class="btn btn-dark px-4" data-bs-toggle="modal" data-bs-target="#createOrderModal">
            <i class="fa-solid fa-plus"></i> Create Order
        </button>
    </div>-->
  </div>

  <!-- Search & Filter -->
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-body d-flex flex-wrap gap-2 align-items-center">
        <div class="flex-grow-1">
            <div class="input-group shadow-sm rounded">
              <span class="input-group-text bg-white border-end-0">
                <i class="fa-solid fa-magnifying-glass"></i>
              </span>
              <input type="text" class="form-control border-start-0 bg-white text-dark" placeholder="Search by order number, company, or brand..." id="searchOrder">
            </div>
          </div>
      <select class="form-select w-auto p-2" id="filterStatus">
        <option value="">All Status</option>
        <option value="draft">Draft</option>
        <option value="submitted">submitted</option>
        <option value="approved">approved</option>
        <option value="in transit">in transit</option>
        <option value="delivered">delivered</option>
      </select>
    </div>
  </div>

  <!-- Table -->
  <div class="card border-0 shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>No SO</th>
            <th>Delivery Date</th>
            <th>Company</th>
            <th>Total</th>
            <th>Created At</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="orderTableBody">
          @foreach ($orders as $order)
          <tr>
            <td>{{ $order->so_number }}</td>
            <td>{{ $order->tenant->company_name ?? '-' }}</td>
            <td>{{ $order->date }}</td>
            <td>{{ number_format($order->total_harga) }}</td>
            <td>@if ($order->status == 'Draft')
                <span class="badge text-white bg-secondary">Draft</span>

                @elseif ($order->status == 'Submitted')
                    <span class="badge text-white bg-info">Submitted</span>

                @elseif ($order->status == 'Approved')
                    <span class="badge text-white bg-success">Approved</span>

                @elseif ($order->status == 'In Transit')
                    <span class="badge text-white bg-primary">In Transit</span>

                @elseif ($order->status == 'Delivered')
                    <span class="badge text-white bg-success">Delivered</span>

                @elseif ($order->status == 'Rejected')
                    <span class="badge text-white bg-danger">Rejected</span>

                @else
                    <span class="badge text-white bg-secondary">{{ ucfirst($order->status) }}</span>
                @endif
            </td>
            <td>{{ $order->updated_at->format('d M Y H:i') }}</td>
            <td><a href="{{ route('warehouse.order.detail', $order->id) }}"> <img src="https://img.icons8.com/?size=100&id=RzBtKwnyPvYk&format=png&color=000000" width="16" alt="View Icon"> View</a></td>
          </tr>
          @endforeach
        </tbody>
      </table>
      <!-- Pagination (letakkan di bawah table) -->
      <div class="mt-3 d-flex justify-content-center">
        {{ $orders->links('pagination::bootstrap-4') }}
      </div>
    </div>

    <!-- Empty State -->
    <div class="p-4 text-center text-muted d-none" id="noDataMessage">
      <i class="bi bi-clipboard-x fs-1 d-block mb-2"></i>
      No orders found
    </div>
  </div>
</div>


<!-- ============================= -->
<!-- 🔹 Create Order Modal -->
<!-- ============================= -->
<!-- Modal: Create Order -->
<!-- Modal -->
<div class="modal fade" id="createOrderModal" tabindex="-1" aria-labelledby="createOrderLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
      <div class="modal-content border-0 shadow-lg rounded-4">
  
        <!-- Header -->
        <div class="modal-header bg-custome border-0 pb-0">
          <div>
            <h4 class="fw-bold mb-0 text-white">Buat Sales Order</h4>
            <small class="text-white">Isi detail order barang merchandise</small>
          </div>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
  
        <!-- Body -->
        <div class="modal-body">
          <!-- Informasi Order -->
          <div class="card bg-custome text-white border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <h6 class="fw-semibold mb-3">Informasi Order</h6>
                    <button class="btn btn-dark px-4" data-bs-toggle="modal" data-bs-target="#createOrderModal">
                        <i class="fa-solid fa-download"></i> File Kosong
                    </button>
                </div>
              
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label fw-semibold mt-2">Tanggal</label>
                  <input type="date" name="date" class="form-control" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold mt-2">Area</label>
                  <input type="text" class="form-control" placeholder="Bandara Halim Perdanakusuma">
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold mt-2">Brand</label>
                  <select class="form-control" name="brand" required>
                    <option value="">Pilih Brand</option>
                    <option>Starbucks</option>
                    <option>BreadTalk</option>
                    <option>J.Co</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold mt-2">Nama PIC</label>
                  <input type="text" name="pic_name" class="form-control" placeholder="Nama PIC" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold mt-2">No. Telepon</label>
                  <input type="text" name="phone" class="form-control" placeholder="08xxxxxxxxxx">
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold mt-2">Waktu Pengiriman</label>
                  <input type="text" name="delivery_time" class="form-control" placeholder="contoh: 10:00 WIB">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold mt-2">No Container</label>
                  <select class="form-control" name="brand" required>
                    <option value="">Pilih No Container</option>
                    <option>1</option> <!-- Untuk kontainer nanti dibikin seeder aja, dan kalau sudah penuh nanti admin memegang kontrol penuh -->
                    <option>2</option>
                    <option>3</option>
                  </select>
                </div>

                <div class="col-md-6">
                  <label class="form-label fw-semibold mt-2">Nama Perusahaan</label>
                <select class="form-control" name="brand" required>
                  <option value="">Pilih Perusahaan</option>
                  <option>Perusahaan 1</option>
                  <option>Perusahaan 2</option>
                  <option>Perusahaan 3</option>
                </select>
              </div>
              </div>
            </div>
          </div>
  
          <!-- Daftar Barang -->
          <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-semibold mb-0">Daftar Barang</h6>
                <button type="button" class="btn btn-dark btn-sm rounded-pill px-3" id="addItem">
                  <i class="bi bi-plus-lg me-1"></i> Tambah Item
                </button>
              </div>
  
              <div class="table-responsive">
                <table class="table table-borderless align-middle" id="itemTable">
                  <thead class="bg-light">
                    <tr class="text-secondary">
                      <th style="width:5%">No</th>
                      <th style="width:20%">Nama Barang</th>
                      <th style="width:15%">Kategori</th>
                      <th style="width:10%">Plan Qty</th>
                      <th style="width:10%">Satuan</th>
                      <th style="width:10%">Actual Qty</th>
                      <th style="width:20%">Keterangan</th>
                      <th style="width:10%">Aksi</th>
                    </tr>
                  </thead>
                  <tbody class="bg-custome">
                    <tr class="d-none">
                      <td class="text-white">1</td>
                      <td><input type="text" class="form-control form-control-sm" placeholder="Nama barang"></td>
                      <td>
                        <select class="form-control form-select-sm">
                          <option>FNB</option>
                          <option>Non-FNB</option>
                        </select>
                      </td>
                      <td><input type="number" class="form-control form-control-sm" value="0"></td>
                      <td><input type="text" class="form-control form-control-sm" value="pcs"></td>
                      <td><input type="number" class="form-control form-control-sm" value="0"></td>
                      <td><input type="text" class="form-control form-control-sm" placeholder="Catatan"></td>
                      <td class="text-center">
                        <button type="button" class="btn btn-outline-danger btn-sm rounded-pill deleteRow">
                          <i class="fa-solid fa-trash"></i>
                        </button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
  
            </div>
          </div>
        </div>
  
        <!-- Footer -->
        <div class="modal-footer bg-light border-0 rounded-bottom-4">
          <button type="button" class="btn btn-outline-secondary rounded-3 px-4" data-bs-dismiss="modal">
            Batal
          </button>
          <button type="submit" class="btn btn-dark rounded-3 px-4">
            <i class="bi bi-save me-1"></i> Simpan Order
          </button>
        </div>
      </div>
    </div>
  </div>
  
  <!-- ============================= -->
  <!-- 🔹 Simple Script -->
  <!-- ============================= -->
<script>
document.addEventListener('DOMContentLoaded', () => {
  const searchInput = document.getElementById('searchOrder');
  const filterStatus = document.getElementById('filterStatus');
  const tableBody = document.getElementById('orderTableBody');
  const rows = tableBody.querySelectorAll('tr');
  const noDataMessage = document.getElementById('noDataMessage');

  function filterTable() {
    const query = searchInput.value.toLowerCase();
    const status = filterStatus.value;
    let visibleCount = 0;

    rows.forEach(row => {
      const text = row.textContent.toLowerCase();
      const matchesSearch = text.includes(query);
      const matchesStatus = !status || row.textContent.toLowerCase().includes(status);

      if (matchesSearch && matchesStatus) {
        row.style.display = '';
        visibleCount++;
      } else {
        row.style.display = 'none';
      }
    });

    noDataMessage.classList.toggle('d-none', visibleCount > 0);
  }

  searchInput.addEventListener('input', filterTable);
  filterStatus.addEventListener('change', filterTable);

  // Submit form (demo)
  const form = document.getElementById('createOrderForm');
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(form).entries());
    console.log('New Order:', data);
    alert('✅ Order saved (demo only)');
    form.reset();
    const modal = bootstrap.Modal.getInstance(document.getElementById('createOrderModal'));
    modal.hide();
  });
});
</script>

@endsection
