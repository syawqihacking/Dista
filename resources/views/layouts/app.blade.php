<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="PT Sumekar - Platform pemesanan tiket kapal laut terpercaya. Pesan tiket cepat, aman, dan mudah untuk perjalanan antar pulau.">
    <title>@yield('title', 'PT Sumekar - Pesan Tiket Kapal')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js" defer></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    {{-- TOP INFO BAR --}}
    <div class="topbar">
        <div class="topbar-inner">
            <div class="topbar-info">
                <div class="topbar-item">
                    <i data-lucide="phone"></i>
                    <span>Hotline: 0811-2233-4455</span>
                </div>
                <div class="topbar-item">
                    <i data-lucide="mail"></i>
                    <span>Email: cs@ptsumekar.id</span>
                </div>
            </div>
            <div class="topbar-info">
                <div class="topbar-item">
                    <i data-lucide="clock"></i>
                    <span>Pelayanan: 08:00 - 17:00 WIB</span>
                </div>
            </div>
        </div>
    </div>

    {{-- NAVBAR --}}
    <nav class="navbar" id="mainNavbar">
        <div class="navbar-inner">
            <a href="{{ route('home') }}" class="navbar-brand">
                <i data-lucide="ship" class="brand-icon"></i>
                <span>PT Sumekar</span>
            </a>
            
            <div class="navbar-links" id="navLinks">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('jadwal.index') }}" class="nav-link {{ request()->routeIs('jadwal.*') ? 'active' : '' }}">Jadwal Kapal</a>
                <a href="{{ route('tentang') }}" class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}">Tentang Kami</a>
                <a href="{{ route('bantuan') }}" class="nav-link {{ request()->routeIs('bantuan') ? 'active' : '' }}">Pusat Bantuan</a>
                @auth
                    <a href="{{ route('riwayat') }}" class="nav-link {{ request()->routeIs('riwayat') ? 'active' : '' }}">Riwayat Tiket</a>
                @endauth
            </div>

            <div class="navbar-actions">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-ghost btn-sm" style="border-radius: var(--radius-full);">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm" style="border-radius: var(--radius-full);">Daftar</a>
                @else
                    <div class="user-dropdown">
                        <button class="user-btn" onclick="toggleDropdown()">
                            <div class="user-avatar">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <span>{{ auth()->user()->name }}</span>
                            <i data-lucide="chevron-down" style="width: 14px; height: 14px;"></i>
                        </button>
                        <div class="dropdown-menu" id="userDropdown">
                            <div class="dropdown-header">
                                <div class="user-name">{{ auth()->user()->name }}</div>
                                <div class="user-email">{{ auth()->user()->email }}</div>
                            </div>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="dropdown-item"><i data-lucide="layout-dashboard"></i> Admin Panel</a>
                            @endif
                            <a href="{{ route('profil') }}" class="dropdown-item"><i data-lucide="user"></i> Profil Saya</a>
                            <a href="{{ route('riwayat') }}" class="dropdown-item"><i data-lucide="history"></i> Riwayat Transaksi</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item logout-item"><i data-lucide="log-out"></i> Keluar</button>
                            </form>
                        </div>
                    </div>
                @endguest
                <button class="mobile-toggle" onclick="toggleMobileNav()">
                    <i data-lucide="menu" style="width: 24px; height: 24px;"></i>
                </button>
            </div>
        </div>
    </nav>

    {{-- FLASH MESSAGES --}}
    @if(session('success'))
        <div class="toast toast-success" id="toastNotif">
            <i data-lucide="check-circle" style="width: 24px; height: 24px;"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="toast toast-error" id="toastNotif">
            <i data-lucide="alert-circle" style="width: 24px; height: 24px;"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- MAIN CONTENT --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="site-footer">
        <div class="footer-inner">
            <div class="footer-grid">
                <div class="footer-col footer-brand-col">
                    <div class="footer-brand">
                        <i data-lucide="ship"></i>
                        <span>PT Sumekar</span>
                    </div>
                    <p class="footer-desc" style="margin-bottom: 24px;">
                        Pelayaran resmi Kabupaten Sumenep Madura. Menghubungkan kepulauan terluar di wilayah Sumenep (Kangean, Sapeken, Masalembu) dengan armada kapal cepat dan kapal feri yang nyaman, bersertifikasi keselamatan penuh, dan beroperasi rutin.
                    </p>
                    <div style="display: flex; gap: 12px;">
                        <a href="#" class="btn btn-navy btn-circle" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1);"><i data-lucide="facebook" style="width: 18px; height: 18px; color: var(--white);"></i></a>
                        <a href="#" class="btn btn-navy btn-circle" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1);"><i data-lucide="instagram" style="width: 18px; height: 18px; color: var(--white);"></i></a>
                        <a href="#" class="btn btn-navy btn-circle" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1);"><i data-lucide="youtube" style="width: 18px; height: 18px; color: var(--white);"></i></a>
                    </div>
                </div>
                
                <div class="footer-col">
                    <h4>Navigasi Layanan</h4>
                    <ul>
                        <li><a href="{{ route('home') }}"><i data-lucide="chevron-right" style="width: 14px; height: 14px;"></i> Beranda Utama</a></li>
                        <li><a href="{{ route('jadwal.index') }}"><i data-lucide="chevron-right" style="width: 14px; height: 14px;"></i> Cari Jadwal Kapal</a></li>
                        <li><a href="{{ route('tentang') }}"><i data-lucide="chevron-right" style="width: 14px; height: 14px;"></i> Profil & Tentang Kami</a></li>
                        <li><a href="{{ route('bantuan') }}"><i data-lucide="chevron-right" style="width: 14px; height: 14px;"></i> Bantuan & FAQ</a></li>
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h4>Kontak Hubung</h4>
                    <ul>
                        <li><i data-lucide="phone" class="footer-icon"></i> <span>0811-2233-4455 (WhatsApp)</span></li>
                        <li><i data-lucide="mail" class="footer-icon"></i> <span>cs@ptsumekar.id</span></li>
                        <li><i data-lucide="map-pin" class="footer-icon"></i> <span style="line-height: 1.5;">Pelabuhan Kalianget, Kantor PT Sumekar, Kalianget, Sumenep, Madura</span></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} PT Sumekar. Seluruh Hak Cipta Dilindungi Undang-Undang.</p>
                <div style="display: flex; gap: 24px; align-items: center;">
                    <span style="font-size: 0.8rem; color: var(--slate-600);">Metode Pembayaran Resmi:</span>
                    <strong style="color: var(--white); font-family: monospace; font-size: 0.95rem; letter-spacing: 1px;">MANDIRI | BCA | BRI</strong>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof lucide !== 'undefined') { lucide.createIcons(); }

            // Toast animation trigger
            const toast = document.getElementById('toastNotif');
            if (toast) {
                setTimeout(() => { toast.classList.add('show'); }, 100);
                setTimeout(() => { toast.classList.remove('show'); }, 4000);
            }

            // Navbar shadow scroll trigger
            window.addEventListener('scroll', () => {
                const nav = document.getElementById('mainNavbar');
                if (window.scrollY > 40) {
                    nav.classList.add('scrolled');
                } else {
                    nav.classList.remove('scrolled');
                }
            });
        });

        function toggleDropdown() {
            document.getElementById('userDropdown')?.classList.toggle('show');
        }

        function toggleMobileNav() {
            document.getElementById('navLinks')?.classList.toggle('mobile-open');
        }

        // Close dropdown on click outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.user-dropdown')) {
                document.getElementById('userDropdown')?.classList.remove('show');
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
