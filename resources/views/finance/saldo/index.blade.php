@extends('layouts.app')
@section('title', 'Admin Finance Dashboard')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row align-items-center mb-4">
      <div class="col-md-8">
        <h4 class="fw-bold mb-0">Saldo Tenant</h4>
        <small class="text-muted">Manage merchandise distribution saldo tenant</small>
      </div>
      <div class="col-md-4 d-flex justify-content-end">
          <button class="btn btn-dark px-4" data-bs-toggle="modal" data-bs-target="#createOrderModal">
            <i class="fa-solid fa-circle-info"></i> Record Transaksi
          </button>
      </div>
    </div>

    <!-- Search Bar -->
    <form method="GET" class="mb-4">
        <div class="input-group">
            <input 
                type="text" 
                name="search" 
                class="form-control" 
                placeholder="Cari tenant berdasarkan nama perusahaan..."
                value=""
            >
            <button class="btn btn-primary">
                <i class="fa-solid fa-search"></i> Cari
            </button>
        </div>
    </form>

    <div class="container my-4">
        <div class="row g-4">
    
        <!-- Total Saldo Keseluruhan -->
        <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden position-relative"
                style="background: linear-gradient(135deg, #0d6efd, #0a58ca); color:white;">
            
            <!-- Decorative Icon -->
            <div class="position-absolute" style="right: -20px; top: -20px; opacity: 0.15;">
                <i class="fa-solid fa-sack-dollar fa-7x"></i>
            </div>
    
            <div class="card-body p-4">
                <h5 class="fw-semibold mb-1">Tenant Terdaftar</h5>
                <small class="opacity-75">Tenant A</small>
    
                <h2 class="fw-bold text-white mt-4">Rp 10.500.000</h2>
    
                <div class="mt-4 d-flex justify-content-between">
                    <!-- Tombol -->
                    <span class="badge bg-light text-primary fw-bold px-3 py-2 shadow-sm"
                    data-bs-toggle="modal" data-bs-target="#tambahSaldoModal"
                    style="cursor:pointer;">
                    Tambah Saldo
                    </span>

                    <span class="badge bg-light text-primary fw-bold px-3 py-2 shadow-sm"
                    data-bs-toggle="modal" data-bs-target="#kurangiSaldoModal"
                    style="cursor:pointer;">
                    Kurangi Saldo
                    </span>
                <i class="fa-solid fa-chart-line fa-xl opacity-75"></i>
                </div>
                
                <!-- ========================= -->
                <!-- Modal Tambah Saldo -->
                <!-- ========================= -->
                <div class="modal fade" id="tambahSaldoModal" tabindex="-1">
                    <div class="modal-dialog">
                        <form action="#" method="POST" class="modal-content bg-custome">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title text-white">Tambah Saldo Tenant</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Nama Tenant</label>
                                    <input name="tenant_id" class="form-control" placeholder="deteksi otomatis nama tenant" required readonly>
                                    </input>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Jumlah Saldo</label>
                                    <input type="number" name="amount" class="form-control" placeholder="Masukkan jumlah"
                                        required min="1">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Catatan (opsional)</label>
                                    <textarea name="note" class="form-control" rows="2"></textarea>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-dark">Tambah Saldo</button>
                            </div>
                        </form>
                    </div>
                </div>


                <!-- ========================= -->
                <!-- Modal Kurangi Saldo -->
                <!-- ========================= -->
                <div class="modal fade" id="kurangiSaldoModal" tabindex="-1">
                    <div class="modal-dialog">
                        <form action="#" method="POST" class="modal-content bg-custome">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title text-white">Kurangi Saldo Tenant</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Nama Tenant</label>
                                    <input name="tenant_id" class="form-control" placeholder="deteksi otomatis nama tenant" required readonly>
                                    </input>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Jumlah yang Dikurangi</label>
                                    <input type="number" name="amount" class="form-control" placeholder="Masukkan jumlah"
                                        required min="1">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Catatan (opsional)</label>
                                    <textarea name="note" class="form-control" rows="2"></textarea>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-danger">Kurangi Saldo</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            </div>
        </div>
    
        </div>
        
    </div>
</div>

@endsection