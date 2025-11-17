@extends('layouts.app')

@section('title', 'Management Container')

@section('content')
<div class="container-fluid py-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
      <h4 class="fw-bold mb-1 text-dark">Management Container</h4>
      <p class="text-muted mb-0">Kelola data dan aktivitas container MDC</p>
    </div>
    <button class="btn btn-dark d-flex align-items-center gap-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#createContainerModal">
      <i class="fa-solid fa-plus"></i> Tambah Container
    </button>
  </div>

    @if(session('success'))
        <div id="swal-success" data-message="{{ session('success') }}"></div>
    @endif

  {{-- Table --}}
  <div class="card border-0 shadow-lg rounded-4">
    <div class="card-body p-0">
      <div class="table-responsive">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center border-0">
            <h6 class="fw-semibold mb-0">Daftar Container</h6>
          
            <form method="GET" action="{{ route('warehouse.container.index') }}" class="d-flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control form-control-sm border-0 bg-light rounded-pill"
                       placeholder="Cari container...">
                <button type="submit" class="btn btn-sm btn-dark rounded-pill px-3">
                  <i class="bi bi-search"></i> Cari
                </button>
              </form>
            </div>
          </div>
          
        <table class="table table-hover align-middle text-center mb-0">
          <thead class="bg-light text-dark">
            <tr>
              <th>Kode Container</th>
              <th>Status</th>
              <th>Update Terakhir</th>
              <th class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($containers as $index => $container)
            <tr>
              <td>{{ $container->container_id }}</td>
              <td>
                @if($container->status === 'Active')
                  <span class="badge bg-success text-white">Active</span>
                @elseif($container->status === 'Maintenance')
                  <span class="badge bg-warning text-white">Maintenance</span>
                @elseif($container->status === 'Full')
                  <span class="badge bg-danger text-white">Full</span>
                @else
                  <span class="badge bg-secondary text-white">Nonaktif</span>
                @endif
              </td>
              <td>{{ $container->updated_at->format('d M Y H:i') }}</td>
              <td class="text-center">
                <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editContainerModal{{ $container->id }}">
                    <i class="fa-solid fa-pen-to-square"></i>
                </button>
                <form action="{{ route('warehouse.container.delete', $container->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger btn-delete" data-entity="Container">
                      <i class="fa-solid fa-trash"></i>
                    </button>
                  </form>
                  
              </td>
            </tr>

            {{-- Edit Modal --}}
            <div class="modal fade" id="editContainerModal{{ $container->id }}" tabindex="-1" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow-lg rounded-4">
                  <div class="modal-header bg-custome text-white">
                    <h5 class="modal-title text-white">Edit Container</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                  </div>
                  <form action="{{ route('warehouse.container.update', $container->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                      <div class="row g-3">
                        <div class="col-md-6">
                          <label class="form-label fw-semibold">Container ID</label>
                          <input type="text" class="form-control" name="container_id" value="{{ $container->container_id }}" readonly>
                        </div>
                        <div class="col-md-6">
                          <label class="form-label fw-semibold">Status</label>
                          <select class="form-control" name="status">
                            <option value="Active" {{ $container->status == 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="Maintenance" {{ $container->status == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                            <option value="Full" {{ $container->status == 'Full' ? 'selected' : '' }}>Full</option>
                            <option value="Nonaktif" {{ $container->status == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                          </select>
                        </div>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                      <button type="submit" class="btn btn-dark">Simpan Perubahan</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
            @empty
            <tr>
              <td colspan="5" class="text-center text-muted py-4">Belum ada data container.</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="card-footer bg-white">
        {{ $containers->links() }}
      </div>
    </div>
  </div>
</div>

{{-- Modal Tambah --}}
<div class="modal fade" id="createContainerModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header bg-custome text-white">
        <h5 class="modal-title text-white">Tambah Container</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ route('warehouse.container.store') }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold">Container ID</label>
              <input type="text" class="form-control" name="container_id" placeholder="Contoh: CNT-001" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold">Status</label>
              <select class="form-control" name="status" required>
                <option value="Active">Active</option>
                <option value="Maintenance">Maintenance</option>
                <option value="Full">Full</option>
                <option value="Nonaktif">Nonaktif</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-dark">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
