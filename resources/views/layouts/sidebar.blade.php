<nav id="sidebar">
    <div class="custom-menu">
        <button type="button" id="sidebarCollapse" class="btn btn-primary">
        <i class="fa fa-bars"></i>
        <span class="sr-only">Toggle Menu</span>
        </button>
    </div>
    <div class="p-4">
        <h1><a href="index.html" class="logo"><img src="{{asset('assets/img/logo/TCL.png')}}" alt="" width="60px"> <span>Merchandise Distribution Channel</span></a></h1>
        <ul class="list-unstyled components mb-5">
            <!-- User Info -->
        <div class="d-flex align-items-center justify-content-start mb-4  bg-opacity-25 rounded-3 p-2">
            <img src="{{ asset('assets/img/avatar/1.png') }}" 
                 alt="User" 
                 width="45" height="45" 
                 class="rounded-circle border border-light me-3 mr-2 shadow-sm">
            <div>
                <h6 class="mb-0 text-white fw-semibold">Admin</h6>
                <small class="text-white-50">Administrator</small>
            </div>
        </div>

        {{-- Link Dashboard Admin--}}
        @can('warehouse')
        <li class="{{ Route::is('warehouse.dashboard.index') ? 'active' : '' }}">
            <a href="{{route('warehouse.dashboard.index')}}"><img src="https://img.icons8.com/?size=100&id=aVHe2jHuORcA&format=png&color=44bef1" width="25" class="mr-3"/> Dashboard</a>
        </li>

        <li class="{{ Route::is('warehouse.order.index') ? 'active' : '' }}">
            <a href="{{route('warehouse.order.index')}}"><img src="https://img.icons8.com/?size=100&id=391&format=png&color=44bef1" width="25" class="mr-3"/> Sales Order</a>
        </li>

        <li class="{{ Route::is('warehouse.tenant.index') ? 'active' : '' }}">
            <a href="{{route('warehouse.tenant.index')}}"><img src="https://img.icons8.com/?size=100&id=FTRyh6cCM1Sm&format=png&color=44bef1" width="25" class="mr-3"/> Tenant</a>
        </li>

        <li class="{{ Route::is('warehouse.brand.index') ? 'active' : '' }}">
            <a href="{{route('warehouse.brand.index')}}"><img src="https://img.icons8.com/?size=100&id=UL6Gogs1LnZh&format=png&color=44bef1" width="25" class="mr-3"/> Brand</a>
        </li>

        <li class="{{ Route::is('warehouse.container.index') ? 'active' : '' }}">
            <a href="{{route('warehouse.container.index')}}"><img src="https://img.icons8.com/?size=100&id=t58fzIv545DD&format=png&color=44bef1" width="25" class="mr-3"/> Container</a>
        </li>
        @endcan

        {{-- Link Dashboard Finance--}}
        @can('finance')
        <li class="{{ Route::is('finance.dashboard.index') ? 'active' : '' }}">
            <a href="{{route('finance.dashboard.index')}}"><img src="https://img.icons8.com/?size=100&id=aVHe2jHuORcA&format=png&color=44bef1" width="25" class="mr-3"/> Dashboard</a>
        </li>

        <li class="{{ Route::is('finance.saldo.index') ? 'active' : '' }}">
            <a href="{{route('finance.saldo.index')}}"><img src="https://img.icons8.com/?size=100&id=112600&format=png&color=44bef1" width="25" class="mr-3"/> Saldo</a>
        </li>
        @endcan

        @can('tenant')
        {{-- Link Dashboard Tenant--}}
        <li class="{{ Route::is('tenant.dashboard.index') ? 'active' : '' }}">
            <a href="{{route('tenant.dashboard.index')}}"><img src="https://img.icons8.com/?size=100&id=aVHe2jHuORcA&format=png&color=44bef1" width="25" class="mr-3"/> Dashboard</a>
        </li>

        <li class="{{ Route::is('tenant.order.index') ? 'active' : '' }}">
            <a href="{{route('tenant.order.index')}}"><img src="https://img.icons8.com/?size=100&id=391&format=png&color=44bef1" width="25" class="mr-3"/> Sales Order</a>
        </li>

        <li>
            <a href="#"><img src="https://img.icons8.com/?size=100&id=hJecpPVXgZ5Y&format=png&color=44bef1" width="25" class="mr-3"/> Reports</a>
        </li>
        @endcan
        
        <li>
            <a href="#"><img src="https://img.icons8.com/?size=100&id=ckaioC1qqwCu&format=png&color=44bef1" width="25" class="mr-3"/> Profile</a>
        </li>

        <li>
            <a href="#" 
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <img src="https://img.icons8.com/?size=100&id=XWfIX8KKOkup&format=png&color=44bef1" 
                     width="25" class="mr-3"/>
                Logout
            </a>
        </li>
        
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
        </ul>

        <!--<div class="mb-5">
            <h3 class="h6 mb-3"><i class="fa-solid fa-magnifying-glass"></i> Search</h3>
            <form action="#" class="search-form">
                <div class="form-group d-flex">
                    <div class="icon"><span class="icon-paper-plane"></span></div>
                <input type="text" class="form-control" placeholder="Search...">
                </div>
            </form>
        </div>-->

        <div class="footer">
            <p><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                    Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved | This template is made with by <a href="https://tascorp.co.id" class="text-white" target="_blank">PT Trans Aviasi Sinergi</a>
                    <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. --></p>
        </div>

    </div>
</nav>