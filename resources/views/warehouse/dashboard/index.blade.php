@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1 text-primary">Dashboard Admin</h3>
            <p class="text-muted mb-0">Sistem <strong>Merchandise Distribution Channel</strong> — Ringkasan data dan performa terkini.</p>
        </div>

        <div class="dropdown">
          <button class="btn btn-primary dropdown-toggle shadow-sm" type="button" id="dashboardActions" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa-solid fa-file-arrow-down me-2"></i> Report Data
          </button>
          <ul class="dropdown-menu" aria-labelledby="dashboardActions">
            <li>
              <form method="GET" action="{{ route('warehouse.dashboard.export.excel') }}" class="d-inline m-0 p-0">
                <input type="hidden" name="month" value="{{ $month }}">
                <input type="hidden" name="year" value="{{ $year }}">
                <button class="dropdown-item" type="submit">Export Excel</button>
              </form>
            </li>
            <li>
              <form method="GET" action="{{ route('warehouse.dashboard.export.pdf') }}" class="d-inline m-0 p-0">
                <input type="hidden" name="month" value="{{ $month }}">
                <input type="hidden" name="year" value="{{ $year }}">
                <button class="dropdown-item" type="submit">Export PDF</button>
              </form>
            </li>
          </ul>
        </div>
        
    </div>

    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
      <div class="col-lg-3 col-sm-6 mb-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h6 class="text-muted mb-1">Total Orders</h6>
              <h3 class="fw-bold mb-0">{{ $totalOrders }}</h3>
            </div>
            <div class="bg-primary bg-opacity-10 rounded-3 p-3 d-flex align-items-center justify-content-center">
              <img src="https://img.icons8.com/?size=100&id=ckaioC1qqwCu&format=png&color=FFFFFF" width="20" alt="icon">
            </div>
          </div>
        </div>
      </div>
      
      <div class="col-lg-3 col-sm-6 mb-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h6 class="text-muted mb-1">Pending Approval</h6>
              <h3 class="fw-bold mb-0">{{ $pendingApproval }}</h3>
            </div>
            <div class="bg-custome bg-opacity-10 rounded-3 p-3 d-flex align-items-center justify-content-center">
              <img src="https://img.icons8.com/?size=100&id=H0JqzxqGxPQm&format=png&color=FFFFFF" width="20" alt="icon">
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-sm-6 mb-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h6 class="text-muted mb-1">In Transit</h6>
              <h3 class="fw-bold mb-0">{{ $inTransit }}</h3>
            </div>
            <div class="bg-warning bg-opacity-10 rounded-3 p-3 d-flex align-items-center justify-content-center">
              <img src="https://img.icons8.com/?size=100&id=3562&format=png&color=FFFFFF" width="20" alt="icon">
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-sm-6">
        <div class="card border-0 shadow-sm rounded-4 p-3">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h6 class="text-muted mb-1">Delivered</h6>
              <h3 class="fw-bold mb-0">{{ $delivered }}</h3>
            </div>
            <div class="bg-success bg-opacity-10 rounded-3 p-3 d-flex align-items-center justify-content-center">
              <img src="https://img.icons8.com/?size=100&id=102698&format=png&color=FFFFFF" width="20" alt="icon">
            </div>
          </div>
        </div>
      </div>
    </div>

  <div class="row py-4">
    <div class="col-lg-6 col-sm-6">
      <div class="card border-0 shadow-sm rounded-4 hover-shadow h-100">
        <div class="card-header bg-white d-flex justify-content-center pb-4">
              <h6 class="text-muted mb-1">Total Tenant</h6>
        </div>
          <div class="card-body text-center">
            <div class="text-info mb-2"><i class="fa-solid fa-users fa-2x"></i></div>
              <h3 class="fw-bold mb-0">{{ $totalTenants }}</h3>
          </div>
      </div>
    </div>

    <div class="col-lg-6 col-sm-6">
      <div class="card border-0 shadow-sm rounded-4 hover-shadow h-100">
          <div class="card-header bg-white d-flex justify-content-center pb-0">
              <form method="GET" action="{{ route('warehouse.dashboard.index') }}" class="mb-3 d-flex gap-2">
                  <select name="month" class="form-select form-select-sm w-auto">
                      @foreach($months as $num => $name)
                          <option value="{{ $num }}" {{ $num == $month ? 'selected' : '' }}>{{ $name }}</option>
                      @endforeach
                  </select>
                  <select name="year" class="form-select form-select-sm w-auto">
                      @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                          <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
                      @endfor
                  </select>
                  <button type="submit" class="btn btn-primary btn-sm">Filter</button>
              </form>
          </div>
          <div class="card-body text-center">
              <div class="text-secondary mb-2"><i class="fa-solid fa-coins fa-2x"></i></div>
              <h6 class="text-muted mb-1">Total Pendapatan</h6>
              <h3 class="fw-bold mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
              <small class="text-muted">({{ $months[$month] }} {{ $year }})</small>
          </div>
      </div>
  </div>
  
</div>

    <div class="row g-4">
      <!-- System Information -->
      <div class="col-lg-12 mt-4">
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
                <span class="fw-bold text-dark">Bandara Halim Perdanakusuma</span>
              </div>
              <div class="col-12 d-flex justify-content-between">
                <span class="text-secondary fw-semibold">Your Permission:</span>
                <span class="fw-bold text-capitalize text-dark">{{ $role }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>  
</div>
@endsection
