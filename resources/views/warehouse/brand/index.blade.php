@extends('layouts.app')

@section('title', 'Brands Management')

@section('content')
<main class="container-fluid py-4">
  <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
    <div>
      <h3 class="fw-bold mb-0 text-dark">Brands Management</h3>
      <small class="text-muted">Manage merchandise brands</small>
    </div>
    <button class="btn btn-primary d-flex align-items-center gap-2 mt-3 mt-md-0" data-bs-toggle="modal" data-bs-target="#createBrandModal">
      <i class="fa-solid fa-plus"></i> Tambah Brand
    </button>
  </div>

  @if(session('success'))
    <div id="swal-success" data-message="{{ session('success') }}"></div>
  @endif

  <div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0">
      <h6 class="fw-semibold mb-0">All Brands</h6>
    </div>

    <div class="card-body">
      <form method="GET" action="{{ route('warehouse.brand.index') }}" class="mb-4">
        <div class="input-group">
          <input type="text" name="search" value="{{ $search }}" 
                 class="form-control" placeholder="Cari brand..." />
          <button class="btn btn-dark" type="submit">
            <i class="fa-solid fa-search"></i>
          </button>
        </div>
      </form>
      <div class="row g-3">
        @forelse ($brands as $brand)
        <div class="col-12 col-md-6 col-lg-4">
          <div class="border rounded-4 p-3 d-flex align-items-center justify-content-between shadow-sm bg-white h-100">
            <div class="d-flex align-items-center gap-3">
              <!-- Logo -->
              @if($brand->logo)
                <img src="{{ asset('storage/' . $brand->logo) }}" alt="{{ $brand->brand_name }}" 
                     class="border mr-2" 
                     style="width: 60px; height: 60px; object-fit: cover;">
              @else
                <div class="d-flex align-items-center justify-content-center bg-light border mr-2"
                     style="width: 60px; height: 60px;">
                  <i class="fa-solid fa-image text-muted"></i>
                </div>
              @endif

              <!-- Info -->
              <div>
                <p class="fw-semibold mb-1 text-dark">{{ $brand->brand_name }}</p>
                <small class="text-muted">
                  Created: {{ $brand->created_at->format('d M Y') }}
                </small>
              </div>
            </div>

            <!-- Actions -->
            <div class="btn-group">
              <button class="btn btn-light btn-sm text-warning" 
                      data-bs-toggle="modal" 
                      data-bs-target="#editBrandModal{{ $brand->id }}">
                <i class="fa-solid fa-pen-to-square"></i>
              </button>

              <form action="{{ route('warehouse.brand.delete', $brand->id) }}" method="POST" class="d-inline delete-form">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-light btn-sm text-danger btn-delete" data-entity="Brand">
                  <i class="fa-solid fa-trash"></i>
                </button>
              </form>
            </div>
          </div>
        </div>

        <!-- Modal Edit Brand -->
        <div class="modal fade" id="editBrandModal{{ $brand->id }}" tabindex="-1">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
              <div class="modal-header bg-custome">
                <h5 class="modal-title text-white"><i class="fa-solid fa-pen-to-square me-2"></i>Edit Brand</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
              </div>
              <form action="{{ route('warehouse.brand.update', $brand->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                  <div class="mb-3">
                    <label class="form-label fw-semibold">Brand Name</label>
                    <input type="text" class="form-control" name="brand_name" value="{{ $brand->brand_name }}" required>
                  </div>

                  <div class="mb-3">
                    <label class="form-label fw-semibold">Lokasi</label>
                    <input type="text" class="form-control" name="lokasi" value="{{ $brand->lokasi }}" required>
                  </div>

                  <div class="mb-3">
                    <label class="form-label fw-semibold">Logo (optional)</label>
                    <input type="file" class="form-control" name="logo" accept="image/*">
                    @if($brand->logo)
                      <small class="text-muted d-block mt-2">Current: <br/>
                        <div class="container d-flex justify-content-center">
                          <img src="{{ asset('storage/' . $brand->logo) }}" alt="{{ $brand->brand_name }}" 
                          class="border mr-2" 
                          style="width: auto; height: 60px; object-fit: cover;"></small>
                        </div>
                    @endif
                  </div>
                </div>
                <div class="modal-footer border-0">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                  <button type="submit" class="btn btn-primary">Update Brand</button>
                </div>
              </form>
            </div>
          </div>
        </div>
        @empty
        <div class="container">
          <div class="alert bg-custome text-center text-white rounded-4 px-5">
            No brands found.
          </div>
        </div>
        @endforelse
      </div>

      <div class="mt-4">
        {{ $brands->links('pagination::bootstrap-5') }}
    </div>
    </div>
  </div>
</main>

<!-- Modal Add Brand -->
<div class="modal fade" id="createBrandModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header bg-custome">
        <h5 class="modal-title text-white"><i class="fa-solid fa-plus me-2"></i>Tambah Brand</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ route('warehouse.brand.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-semibold">Brand Name</label>
            <input type="text" class="form-control" name="brand_name" placeholder="Nama Brand" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Lokasi</label>
            <input type="text" class="form-control" name="lokasi" placeholder="Lokasi Brand" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Logo (optional)</label>
            <input type="file" class="form-control" name="logo" accept="image/*">
          </div>
        </div>
        <div class="modal-footer border-0">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Brand</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
