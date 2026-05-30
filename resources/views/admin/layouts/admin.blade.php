<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - PT Sumekar</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js" defer></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="admin-wrapper">
    {{-- SIDEBAR --}}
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
            <a href="{{ route('admin.pengguna.index') }}" class="sidebar-link {{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}"><i data-lucide="users"></i> Pengguna</a>
            <a href="{{ route('admin.laporan.index') }}" class="sidebar-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}"><i data-lucide="bar-chart-3"></i> Laporan</a>
            <a href="{{ route('admin.pengaturan.index') }}" class="sidebar-link {{ request()->routeIs('admin.pengaturan.*') ? 'active' : '' }}"><i data-lucide="settings"></i> Pengaturan</a>
            <div style="margin-top:auto;padding-top:24px;border-top:1px solid var(--glass-border);margin-top:24px">
                <a href="{{ route('home') }}" class="sidebar-link"><i data-lucide="globe"></i> Website</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="sidebar-link" style="width:100%;border:none;background:none;cursor:pointer"><i data-lucide="log-out"></i> Keluar</button></form>
            </div>
        </nav>
    </aside>

    <div class="admin-main">
        {{-- TOPBAR --}}
        <header class="admin-topbar">
            <h1>@yield('page-title', 'Dashboard')</h1>
            <div style="display:flex;align-items:center;gap:12px">
                <span style="font-size:.85rem;color:var(--slate-500)">{{ auth()->user()->name }}</span>
            </div>
        </header>

        {{-- FLASH --}}
        @if(session('success'))
            <div class="toast toast-success" id="toastNotif" style="right:20px"><i data-lucide="check-circle"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="toast toast-error" id="toastNotif" style="right:20px"><i data-lucide="alert-circle"></i> {{ session('error') }}</div>
        @endif

        {{-- CONTENT --}}
        <div class="admin-content">
            @yield('content')
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded',()=>{
    if(typeof lucide!=='undefined'){lucide.createIcons()}
    const t=document.getElementById('toastNotif');
    if(t){setTimeout(()=>t.classList.add('show'),100);setTimeout(()=>t.classList.remove('show'),4000)}
});
</script>
@stack('scripts')
</body>
</html>
