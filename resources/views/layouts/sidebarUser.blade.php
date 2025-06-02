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

    @if (Auth::user()->role == 'user')

        @if (Route::is('user.index'))
            <li class="nav-item active">
            @else
            <li class="nav-item">
        @endif
        <a class="nav-link" href="{{ route('user.index') }}">
            <i class="fas fa-fw fa-home"></i>
            <span>Home</span>
        </a>
        </li>

        @if (Route::is('wishlist.list'))
            <li class="nav-item active">
            @else
            <li class="nav-item">
        @endif
        <a class="nav-link" href="{{ route('wishlist.list') }}">
            <i class="fas fa-fw fa-list"></i>
            <span>Wishlist</span>
        </a>
        </li>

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

        @if (Route::is('claims.index'))
            <li class="nav-item active">
            @else
            <li class="nav-item">
        @endif
        <a class="nav-link" href="{{ route('claims.index') }}">
            <i class="fas fa-fw fa-hand-holding-heart"></i>
            <span>Lihat Claim</span>
        </a>
        </li>

        @if (Route::is('app_rating.index'))
            <li class="nav-item active">
            @else
            <li class="nav-item">
        @endif
        <a class="nav-link" href="{{ route('app_rating.index') }}">
            <i class="fas fa-fw fa-star"></i>
            <span>Rating</span>
        </a>
        </li>


    @endif

    @if (Auth::user()->role == 'sr')

        @if (Route::is('sr.dashboard'))
            <li class="nav-item active">
            @else
            <li class="nav-item">
        @endif
        <a class="nav-link" href="{{ route('sr.dashboard') }}">
            <i class="fas fa-fw fa-hand-holding-heart"></i>
            <span>Donasi</span>
        </a>
        </li>

        @if (Route::is('app_rating.index'))
            <li class="nav-item active">
            @else
            <li class="nav-item">
        @endif
        <a class="nav-link" href="{{ route('app_rating.index') }}">
            <i class="fas fa-fw fa-star"></i>
            <span>Rating</span>
        </a>
        </li>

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


    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
