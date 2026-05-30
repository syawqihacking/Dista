<aside class="admin-sidebar">
    <div class="sidebar-brand"><i data-lucide="ship" style="width:24px;height:24px;color:var(--ocean-400)"></i> PT Sumekar</div>
    <nav class="sidebar-nav">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i data-lucide="layout-dashboard"></i> Dashboard</a>
        <a href="{{ route('admin.kapal.index') }}" class="sidebar-link {{ request()->routeIs('admin.kapal.*') ? 'active' : '' }}"><i data-lucide="ship"></i> Kapal</a>
        <a href="{{ route('admin.rute.index') }}" class="sidebar-link {{ request()->routeIs('admin.rute.*') ? 'active' : '' }}"><i data-lucide="route"></i> Rute</a>
        <a href="{{ route('admin.jadwal.index') }}" class="sidebar-link {{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}"><i data-lucide="calendar"></i> Jadwal</a>
        <a href="{{ route('admin.pemesanan.index') }}" class="sidebar-link {{ request()->routeIs('admin.pemesanan.*') ? 'active' : '' }}"><i data-lucide="ticket"></i> Pemesanan</a>
        <a href="{{ route('admin.pembayaran.index') }}" class="sidebar-link {{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}"><i data-lucide="credit-card"></i> Pembayaran</a>
        <a href="{{ route('admin.penumpang.index') }}" class="sidebar-link {{ request()->routeIs('admin.penumpang.*') ? 'active' : '' }}"><i data-lucide="users"></i> Penumpang</a>
        <a href="{{ route('admin.pengguna.index') }}" class="sidebar-link {{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}"><i data-lucide="user-cog"></i> Pengguna</a>
        <a href="{{ route('admin.laporan.index') }}" class="sidebar-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}"><i data-lucide="bar-chart-3"></i> Laporan</a>
        <a href="{{ route('admin.pengaturan.index') }}" class="sidebar-link {{ request()->routeIs('admin.pengaturan.*') ? 'active' : '' }}"><i data-lucide="settings"></i> Pengaturan</a>
        <div style="margin-top:auto;padding-top:24px;border-top:1px solid var(--glass-border);margin-top:24px">
            <a href="{{ route('home') }}" class="sidebar-link"><i data-lucide="globe"></i> Website</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-link" style="width:100%;border:none;background:none;cursor:pointer"><i data-lucide="log-out"></i> Keluar</button>
            </form>
        </div>
    </nav>
</aside>
