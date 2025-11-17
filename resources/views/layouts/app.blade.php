<!doctype html>
<html lang="en">
  <head>
  	<title>Merchandise Distribution Channel</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('assets/favicon.ico') }}">
    <link rel="shortcut icon" href="{{ asset('assets/favicon.ico') }}">

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">

		{{-- Bootstrap 5 --}}
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" />

		{{-- Font Awesome --}}
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">

  </head>
  <body>
    <div class="wrapper d-flex align-items-stretch">
        
        {{-- Sidebar --}}
        @include('layouts.sidebar')

        <div id="content" class="p-4 p-md-5 pt-5">
            {{-- Main Content --}}
            <main>
                @yield('content')
            </main>
        </div>
    </div>

    {{-- JS Scripts --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{asset('assets/js/popper.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{asset('assets/js/main.js')}}"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{asset('assets/js/sweetalert.js')}}"></script>

    @stack('scripts')
  
  </body>
</html>