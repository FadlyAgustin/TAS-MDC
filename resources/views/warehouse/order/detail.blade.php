@extends('layouts.app')

@section('title', 'Tenant Dashboard')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
      <div>
        <h4 class="fw-bold mb-0">{{ $order->so_number }}</h4>
        <small class="text-muted">Order Details</small>
      </div>
      <div class="btn-group">
        @if ($order->status === 'Submitted')
        <button class="btn btn-primary status-btn" 
                data-status="Approved" 
                data-id="{{ $order->id }}"
                data-url="{{ route('warehouse.order.submit', $order->id) }}">
            Approve Order
        </button>

    @elseif ($order->status === 'Approved')
        <button class="btn btn-warning text-white status-btn" 
                data-status="In Transit" 
                data-id="{{ $order->id }}"
                data-url="{{ route('warehouse.order.submit', $order->id) }}">
            Set In Transit
        </button>

    @elseif ($order->status === 'In Transit')
        <button class="btn btn-success status-btn" 
                data-status="Delivered" 
                data-id="{{ $order->id }}"
                data-url="{{ route('warehouse.order.submit', $order->id) }}">
            Mark as Delivered
        </button>

    @elseif ($order->status === 'Delivered')
        <button class="btn btn-secondary" disabled>
            Delivered
        </button>
    @endif
      
        <!-- Tombol Print Report -->
        <a href="{{ route('tenant.order.report', $order->id) }}" 
            class="btn btn-outline-primary me-2" target="_blank">
                <i class="bi bi-printer me-1"></i> Print Report
        </a>
      </div>
    </div>
  
    <!-- Order Information -->
    <div class="card shadow-sm border-0 mb-4">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <h6 class="fw-bold text-uppercase text-secondary mb-3">Order Information</h6>

          <!-- Status Badge -->
          @php
              $statusClass = match($order->status) {
                  'Draft' => 'bg-secondary text-white',
                  'Submitted' => 'bg-info text-white',
                  'Approved' => 'bg-custome text-white',
                  'In Transit' => 'bg-primary text-white',
                  'Delivered' => 'bg-success text-white',
                  'Rejected' => 'bg-danger text-white',
                  default => 'bg-secondary text-white'
              };
          @endphp

<span id="order-status-badge-{{ $order->id }}" 
    class="badge {{ $statusClass }} border rounded-pill px-3 py-2">
  {{ ucfirst($order->status ?? 'Draft') }}
</span>
        </div>
  
        <div class="row">
          <div class="col-md-6 mb-3">
            <p class="mb-1 text-muted small">Date</p>
            <p class="fw-semibold mb-0">{{ $order->date }}</p>
          </div>
          <div class="col-md-6 mb-3">
            <p class="mb-1 text-muted small">Area</p>
            <p class="fw-semibold mb-0">{{ $order->lokasi }}</p>
          </div>
          <div class="col-md-6 mb-3">
            <p class="mb-1 text-muted small">Brand</p>
            <p class="fw-semibold mb-0">{{ $order->brand }}</p>
          </div>
          <div class="col-md-6 mb-3">
            <p class="mb-1 text-muted small">PIC Name</p>
            <p class="fw-semibold mb-0">{{ $order->pic_name }}</p>
          </div>
          <div class="col-md-6 mb-3">
            <p class="mb-1 text-muted small">Phone</p>
            <p class="fw-semibold mb-0">{{ $order->phone }}</p>
          </div>
          <div class="col-md-6 mb-3">
            <p class="mb-1 text-muted small">Delivery Time</p>
            <p class="fw-semibold mb-0">{{ $order->delivery_time }} WIB</p>
          </div>
          <div class="col-md-6 mb-3">
            <p class="mb-1 text-muted small">Total Container</p>
            <p class="fw-semibold mb-0">{{ $order->total_container }}</p>
          </div>
          <div class="col-md-6">
            <p class="mb-1 text-muted small">Total Harga</p>
            <p class="fw-semibold mb-0">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</p>
          </div>
        </div>
      </div>
    </div>
  
    <!-- Order Items -->
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <h6 class="fw-bold text-uppercase text-secondary mb-3">Order Items</h6>
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>No</th>
                <th>Container</th>
                <th>Kategori</th>
                <th>Satuan</th>
                <th>Keterangan</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($order->items as $index => $item)
                <tr>
                  <td>{{ $index + 1 }}</td>
                  <td>{{ $item->container->container_id ?? '-' }}</td>
                  <td>
                    <span class="badge {{ $item->kategori == 'FNB' ? 'bg-success' : 'bg-warning text-dark' }}">
                      {{ $item->kategori }}
                    </span>
                  </td>
                  <td>{{ $item->satuan }}</td>
                  <td>{{ $item->keterangan ?? '-' }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
@push('scripts')
<script>const token = "{{ csrf_token() }}";</script>

  <script src="{{asset('assets/js/status-update.js')}}"></script>
@endpush
@endsection   