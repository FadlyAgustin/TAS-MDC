<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard | MDC System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.2/css/all.min.css" />
</head>
<body>

  <div class="d-flex justify-content-center align-items-center" style="height: 100vh; background-color: #f8faff;">
    <div class="form-container bg-white p-4 rounded shadow-sm" style="max-width: 400px; width: 100%; position: relative;">
        
        {{-- Logo dan Identitas Sistem --}}
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center mb-3" 
                 style="width: 60px; height: 60px; background-color: #0d2741; border-radius: 16px;">
                <img src={{ asset('assets/img/logo/TCL.png') }} width="60"></i>
            </div>
            <h4 class="fw-bold text-dark mb-1">PT TRANS AVIASI SINERGI</h4>
            <p class="text-muted mb-0">Sistem Merchandise Distribusi Channel</p>
            <p class="text-secondary small">Trans Cargo Logistic (TCL)</p>
        </div>

        {{-- Flash messages --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        {{-- Form Login --}}
        <form id="loginForm" method="POST" action="{{ route('login.submit') }}">
            @csrf

            <div class="mb-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" name="email" class="form-control" placeholder="Email" required>
                </div>
            </div>

            <div class="mb-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100" id="loginBtn">
                <span id="btnText">Login</span>
                <span id="btnSpinner" class="spinner-border spinner-border-sm d-none ms-2" role="status" aria-hidden="true"></span>
            </button>
        </form>

        {{-- Info Box --}}
        <div class="alert alert-info d-flex align-items-center mt-4" role="alert">
            <div class="small">
                <strong>Info:</strong> Belum punya akses?
                Hubungi administrator untuk pendaftaran tenant.
            </div>
        </div>
    </div>
</div>

{{-- Loader Overlay --}}
<div id="loaderOverlay" style="
    display: none;
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background-color: rgba(255, 255, 255, 1);
    z-index: 9999;
    justify-content: center;
    align-items: center;
">
    <div class="text-center">
        <div class="spinner-border text-dark" role="status" style="width: 3rem; height: 3rem;"></div>
        <p class="mt-3 text-dark fw-semibold">Authenticating...</p>
    </div>
</div>

{{-- Script --}}
<script>
document.getElementById('loginForm').addEventListener('submit', function() {
    // tampilkan loader
    document.getElementById('loaderOverlay').style.display = 'flex';
    // ubah tombol login
    document.getElementById('btnText').innerText = 'Sedang Login...';
    document.getElementById('btnSpinner').classList.remove('d-none');
    document.getElementById('loginBtn').disabled = true;
});
</script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

