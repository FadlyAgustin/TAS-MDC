@extends('layouts.app')

@section('title', 'Manajemen Tenant')

@section('content')
<main class="container-fluid py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="fw-bold mb-0">Manajemen Tenant</h4>
      <small class="text-muted">Kelola akun tenant/user sistem</small>
    </div>
    <button type="button" class="btn btn-dark px-4 d-flex align-items-center gap-2"
        data-bs-toggle="modal" data-bs-target="#createTenantModal">
    <i class="fa-solid fa-plus"></i> Tambah Tenant
    </button>
  </div>
    @if(session('success'))
      <div id="swal-success" data-message="{{ session('success') }}"></div>
    @endif

    <div class="container">
     <!-- Add Tenant Modal -->
     <div class="modal fade" id="createTenantModal" tabindex="-1" aria-labelledby="TenantModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg"> <!-- Centered & large size -->
      <div class="modal-content bg-custome border-0 shadow-lg rounded-4">
  
        <!-- Header -->
        <div class="modal-header border-0">
          <h5 class="modal-title text-white fw-semibold" id="TenantModalLabel">Tambah Tenant</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
  
        <!-- Body -->
        <div class="modal-body py-3">
          <form id="tenantCreateForm" action="{{ route('warehouse.tenant.store') }}" method="POST">
            @csrf
            <div class="mb-3">
              <label for="tenantCompanyCreate" class="form-label text-white fw-semibold">Nama Perusahaan</label>
              <input type="text" name="company_name" class="form-control" id="tenantCompanyCreate" placeholder="Masukkan nama perusahaan">
            </div>
  
            <div class="mb-3">
              <label for="tenantEmailCreate" class="form-label text-white fw-semibold">Email</label>
              <input type="email" name="email" class="form-control" id="tenantEmailCreate" placeholder="Masukkan email tenant">
            </div>

            <div class="mb-3">
                <label for="tenantPhoneCreate" class="form-label text-white fw-semibold">No. Telepon (Company)</label>
                <input type="text" name="phone" class="form-control" id="tenantPhoneCreate" placeholder="08xxxxxxxxxx">
            </div>

            <div class="mb-3">
              <label class="form-label text-white fw-semibold">Brand</label>
              <select name="brand_id" class="form-control">
                <option value="">Pilih Brand</option>
                @foreach($brands as $brand)
                  <option value="{{ $brand->id }}">{{ $brand->brand_name }}</option>
                @endforeach
              </select>
            </div>

            <div class="mb-3">
                <label for="tenantPasswordCreate" class="form-label text-white fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" id="tenantPasswordCreate" placeholder="Masukkan password">
            </div>
          </form>
        </div>
  
        <!-- Footer -->
        <div class="modal-footer border-0">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" form="tenantCreateForm" class="btn btn-dark">Simpan</button>
        </div>
      </div>
    </div>
  </div>
  
  </div>

  <div class="card shadow border-0 rounded-4">
    <div class="card-header bg-white border-0 pb-0">
      <h6 class="fw-semibold mb-0">Daftar Tenant</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table align-middle">
          <thead class="table-light">
            <tr>
              <th>Nama Perusahaan</th>
              <th>Email</th>
              <th>Telepon</th>
              <th>Terdaftar</th>
              <th class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($tenants as $tenant)
              <tr>
                <td class="fw-semibold">{{ $tenant->company_name }}</td>
                <td>{{ $tenant->email }}</td>
                <td>{{ $tenant->phone ?? '-' }}</td>
                <td>{{ $tenant->brand->brand_name ?? '-' }}</td>
                <td>{{ $tenant->created_at->format('d M Y (H:i)') }}</td>
                <td class="text-center">
                  <div class="d-flex justify-content-center gap-2">
                    <!-- Tombol Edit -->
                    <a href="#" class="btn btn-sm btn-primary d-flex align-items-center mr-2" data-bs-toggle="modal" data-bs-target="#editTenantModal{{ $tenant->id }}">
                      <i class="fa-solid fa-pen-to-square"></i> Edit
                    </a>

                    <!-- Tombol Hapus -->
                    <form action="{{ route('warehouse.tenant.delete', $tenant->id) }}" method="POST" class="d-inline form-delete">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-danger btn-delete d-flex align-items-center gap-1" data-entity="Tenant">
                        <i class="fa-solid fa-trash"></i> Hapus
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
           
              <!-- Edit Tenant Modal -->
              <div class="modal fade" id="editTenantModal{{ $tenant->id }}" tabindex="-1" aria-labelledby="TenantModalLabel{{ $tenant->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg"> <!-- Centered & large size -->
                <div class="modal-content bg-custome border-0 shadow-lg rounded-4">
            
                    <!-- Header -->
                    <div class="modal-header border-0">
                    <h5 class="modal-title text-white fw-semibold" id="TenantModalLabel{{ $tenant->id }}"><i class="fa-solid fa-pen-to-square"></i> Edit Tenant</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
            
                    <!-- Body -->
                    <div class="modal-body py-3">
                      <form action="{{ route('warehouse.tenant.update', $tenant->id) }}" method="POST" id="tenantForm">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                        <label for="tenantCompany{{ $tenant->id }}" class="form-label text-white fw-semibold">Nama Perusahaan</label>
                        <input type="text" class="form-control" id="tenantCompany{{ $tenant->id }}" name="company_name" value="{{ $tenant->company_name }}" placeholder="Masukkan nama tenant">
                        </div>
            
                        <div class="mb-3">
                        <label for="tenantEmail{{ $tenant->id }}" class="form-label text-white fw-semibold">Email</label>
                        <input type="email" class="form-control" id="tenantEmail{{ $tenant->id }}" name="email" value="{{ $tenant->email }}" placeholder="Masukkan email tenant">
                        </div>

                        <div class="mb-3">
                          <label for="tenantPhone{{ $tenant->id }}" class="form-label text-white fw-semibold">No. Telepon</label>
                          <input type="text" name="phone" id="tenantPhone{{ $tenant->id }}" class="form-control" value="{{ $tenant->phone }}">
                        </div>
            
                        <div class="mb-3">
                          <label for="tenantBrand{{ $tenant->id }}" class="form-label text-white fw-semibold">Brand</label>
                          <select id="tenantBrand{{ $tenant->id }}" name="brand_id" class="form-control">
                            @foreach($brands as $brand)
                              <option value="{{ $brand->id }}" {{ $brand->id == $tenant->brand_id ? 'selected' : '' }}>
                                {{ $brand->brand_name }}
                              </option>
                            @endforeach
                          </select>
                        </div>

                        <div class="mb-3">
                          <label for="tenantPassword{{ $tenant->id }}" class="form-label text-white fw-semibold">Password (Opsional)</label>
                          <input type="password" id="tenantPassword{{ $tenant->id }}" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin ubah">
                        </div>
                    </form>
                    </div>
            
                    <!-- Footer -->
                    <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" form="tenantForm" class="btn btn-dark">Simpan Perubahan</button>
                    </div>
                </div>
                </div>
            </div>
            @empty
            <tr>
              <td colspan="7" class="text-center text-muted">Belum ada tenant terdaftar</td>
            </tr>
          @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>
@endsection
