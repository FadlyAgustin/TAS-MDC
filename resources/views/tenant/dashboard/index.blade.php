@extends('layouts.app')

@section('title', 'Tenant Dashboard')

<style>
  .card {
  transition: all 0.3s ease;
}

.card:hover {
  transform: translateY(-3px);
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
}
</style>

@section('content')
<div class="container-fluid py-4">
  <h3 class="fw-bold mb-4">Selamat Datang, Tenant</h3>

  <div class="row g-4 mb-3">
    <div class="col-md-4 mb-2">
      <div class="card shadow-sm border-0 p-3">
        <h6 class="text-secondary">Saldo Saat Ini</h6>
        <h3 class="fw-bold text-success">Rp 750.000</h3>
      </div>
    </div>
    <div class="col-md-4 mb-2">
      <div class="card shadow-sm border-0 p-3">
        <h6 class="text-secondary">Total Order Bulan Ini</h6>
        <h3 class="fw-bold text-primary">{{$totalOrdersThisMonth}}</h3>
      </div>
    </div>
    <div class="col-md-4 mb-2">
      <div class="card shadow-sm border-0 p-3">
        <h6 class="text-secondary">Total Keseluruhan Order</h6>
        <h3 class="fw-bold text-warning" id="totalOrdersCount">{{ $totalOrders }}</h3>
      </div>
    </div>
  </div>

  <div class="row g-4 mb-4">
    <div class="col-lg-3 col-sm-6 mb-3">
      <div class="card border-0 shadow-sm rounded-4 p-3">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <h6 class="text-muted mb-1">Pending Approval</h6>
            <h3 class="fw-bold mb-0" id="pendingApprovalCount">{{$pendingApproval}}</h3>
        </div>
        <div class="bg-primary bg-opacity-10 rounded-3 p-3 d-flex align-items-center justify-content-center">
            <img src="https://img.icons8.com/?size=100&id=H0JqzxqGxPQm&format=png&color=FFFFFF" width="20" alt="icon">
        </div>
        </div>
      </div>
    </div>
    
    <div class="col-lg-3 col-sm-6 mb-3">
      <div class="card border-0 shadow-sm rounded-4 p-3">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <h6 class="text-muted mb-1">Approval</h6>
            <h3 class="fw-bold mb-0" id="ApprovalCount">{{$Approval}}</h3>
          </div>
          <div class="bg-custome bg-opacity-10 rounded-3 p-3 d-flex align-items-center justify-content-center">
            <img src="https://img.icons8.com/?size=100&id=11697&format=png&color=FFFFFF" width="20" alt="icon">
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-3 col-sm-6 mb-3">
      <div class="card border-0 shadow-sm rounded-4 p-3">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <h6 class="text-muted mb-1">In Transit</h6>
            <h3 class="fw-bold mb-0" id="inTransitCount">{{$inTransit}}</h3>
          </div>
          <div class="bg-warning bg-opacity-10 rounded-3 p-3 d-flex align-items-center justify-content-center">
            <img src="https://img.icons8.com/?size=100&id=K1DytTOh2Wv7&format=png&color=FFFFFF" width="20" alt="icon">
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-3 col-sm-6">
      <div class="card border-0 shadow-sm rounded-4 p-3">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <h6 class="text-muted mb-1">Delivered</h6>
            <h3 class="fw-bold mb-0" id="deliveredCount">{{$delivered}}</h3>
          </div>
          <div class="bg-success bg-opacity-10 rounded-3 p-3 d-flex align-items-center justify-content-center">
            <img src="https://img.icons8.com/?size=100&id=3562&format=png&color=FFFFFF" width="20" alt="icon">
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-dark text-white rounded-top-4">
      <h6 class="mb-0 fw-semibold">
        <i class="bi bi-info-circle me-2"></i> System Information
      </h6>
    </div>
  
    <div class="card-body">
      <div class="row g-3">
        <div class="col-12 d-flex justify-content-between">
          <span class="text-secondary fw-semibold">System:</span>
          <span class="fw-bold text-dark">Merchandise Distribution Channel</span>
        </div>
        <div class="col-12 d-flex justify-content-between">
          <span class="text-secondary fw-semibold">Location:</span>
          <span class="fw-bold text-dark">{{ $lokasiTenant }}</span>
        </div>
        <div class="col-12 d-flex justify-content-between">
          <span class="text-secondary fw-semibold">Your Company:</span>
          <span class="fw-bold text-capitalize text-dark">{{ $companyName }}</span>
        </div>
      </div>
    </div>
  </div>
  
  
</div>

@push('scripts')
  <!-- Dashboard Summary Script -->
  <script src="{{ asset('assets/js/dashboard-summary.js') }}"></script>
@endpush

@endsection