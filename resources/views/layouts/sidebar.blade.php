<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-laugh-wink"></i>
        </div>
        <div class="sidebar-brand-text mx-3">FoodShare</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    @if (Auth::user()->role == 'admin')
    <!-- Nav Items -->
    @if (Route::is('dashboard.admin'))
    <li class="nav-item active">
        @else
    <li class="nav-item">
        @endif
        <a class="nav-link" href="{{ route('dashboard.admin') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>
    @endif

    @if (Auth::user()->role == 'donatur')
    <!-- Nav Items -->
    @if (Route::is('dashboard.donatur'))
    <li class="nav-item active">
        @else
    <li class="nav-item">
        @endif
        <a class="nav-link" href="{{ route('dashboard.donatur') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>
    @endif

    @if (Auth::user()->role == 'admin')
    @if (Route::is('user.listUser'))
    <li class="nav-item active">
        @else
    <li class="nav-item">
        @endif
        <a class="nav-link" href="{{ route('user.listUser') }}">
            <i class="fas fa-fw fa-users"></i>
            <span>User</span>
        </a>
    </li>
    @endif

    @if (Auth::user()->role == 'admin')
    @if (Route::is('kategori.index'))
    <li class="nav-item active">
        @else
    <li class="nav-item">
        @endif
        <a class="nav-link" href="{{ route('kategori.index') }}">
            <i class="fas fa-fw fa-list"></i>
            <span>Kategori</span>
        </a>
    </li>
    @endif

    @if (Route::is('donasi.index'))
    <li class="nav-item active">
        @else
    <li class="nav-item">
        @endif
        <a class="nav-link" href="{{ route('donasi.index') }}">
            <i class="fas fa-fw fa-hand-holding-heart"></i>
            <span>Donasi</span>
        </a>
    </li>

    @if (Route::is('claims.index'))
    <li class="nav-item active">
        @else
    <li class="nav-item">
        @endif
        <a class="nav-link" href="{{ route('claims.index') }}">
            <i class="fas fa-fw fa-file-invoice"></i>
            <span>Klaim</span>
        </a>
    </li>

@if (Auth::user()->role == 'admin')
    @if (Route::is('app_rating.index'))
    <li class="nav-item active">
        @else
    <li class="nav-item">
        @endif
       <a class="nav-link" href="{{ route('app_rating.index') }}">
            <i class="fas fa-star"></i>
            Rating
        </a>
    </li>
    @endif

    @if (Auth::user()->role == 'admin')
    @if (Route::is('article.verification'))
    <li class="nav-item active">
        @else
    <li class="nav-item">
        @endif
        <a class="nav-link" href="{{ route('article.verification') }}">
            <i class="fas fa-fw fa-newspaper"></i>
            <span>Artikel</span>
        </a>
    </li>
    @elseif (Auth::user()->role == 'donatur')
    @if (Route::is('article.index'))
    <li class="nav-item active">
        @else
    <li class="nav-item">
        @endif
        <a class="nav-link" href="{{ route('article.index') }}">
            <i class="fas fa-fw fa-newspaper"></i>
            <span>Artikel</span>
        </a>
    </li>

    @endif

    {{-- @if (Route::is('wishlist.list'))
        <li class="nav-item active">
    @else
        <li class="nav-item">
    @endif
        <a class="nav-link" href="{{ route('wishlist.list') }}">
    <i class="fas fa-fw fa-heart"></i>
    <span>Wishlist</span>
    </a>
    </li> --}}

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>