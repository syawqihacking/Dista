<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-grid">
            <div class="footer-col footer-brand-col">
                <div class="footer-brand">
                    <i data-lucide="ship"></i>
                    <span>PT Sumekar</span>
                </div>
                <p class="footer-desc">Agen perjalanan tiket kapal laut terpercaya. Melayani perjalanan antar pulau dengan aman dan nyaman.</p>
            </div>
            <div class="footer-col">
                <h4>Navigasi</h4>
                <ul>
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('jadwal.index') }}">Jadwal</a></li>
                    <li><a href="{{ route('tentang') }}">Tentang Kami</a></li>
                    <li><a href="{{ route('bantuan') }}">Bantuan</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Kontak</h4>
                <ul>
                    <li><i data-lucide="phone" class="footer-icon"></i> 0811-2233-4455</li>
                    <li><i data-lucide="mail" class="footer-icon"></i> cs@ptsumekar.id</li>
                    <li><i data-lucide="map-pin" class="footer-icon"></i> Jl. Trunojoyo No.137, Sumenep</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} PT Sumekar - Hak Cipta Dilindungi.</p>
        </div>
    </div>
</footer>
