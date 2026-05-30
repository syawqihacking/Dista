<nav class="navbar" id="mainNavbar">
    <div class="navbar-inner">
        <a href="{{ route('home') }}" class="navbar-brand">
            <i data-lucide="ship" class="brand-icon"></i>
            <span>PT Sumekar</span>
        </a>
        <div class="navbar-links" id="navLinks">
            <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('jadwal.index') }}" class="nav-link {{ request()->routeIs('jadwal.*') ? 'active' : '' }}">Jadwal</a>
            <a href="{{ route('tentang') }}" class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}">Tentang</a>
            <a href="{{ route('bantuan') }}" class="nav-link {{ request()->routeIs('bantuan') ? 'active' : '' }}">Bantuan</a>
            @auth
                <a href="{{ route('riwayat') }}" class="nav-link {{ request()->routeIs('riwayat') ? 'active' : '' }}">Riwayat</a>
            @endauth
        </div>
        <div class="navbar-actions">
            @guest
                <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
            @else
                <div class="user-dropdown">
                    <button class="user-btn" data-dropdown-toggle>
                        <i data-lucide="user" class="user-icon"></i>
                        <span>{{ auth()->user()->name }}</span>
                        <i data-lucide="chevron-down" class="chevron"></i>
                    </button>
                    <div class="dropdown-menu">
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="dropdown-item"><i data-lucide="layout-dashboard"></i> Admin Panel</a>
                        @endif
                        <a href="{{ route('profil') }}" class="dropdown-item"><i data-lucide="user"></i> Profil</a>
                        <a href="{{ route('riwayat') }}" class="dropdown-item"><i data-lucide="history"></i> Riwayat</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item logout-item"><i data-lucide="log-out"></i> Keluar</button>
                        </form>
                    </div>
                </div>
            @endguest
            <button class="mobile-toggle" data-mobile-toggle>
                <i data-lucide="menu"></i>
            </button>
        </div>
    </div>
</nav>
