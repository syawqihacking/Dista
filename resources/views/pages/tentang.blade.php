@extends('layouts.app')
@section('title', 'Tentang Kami - PT Sumekar')

@section('content')
<section class="page-header header-tentang" style="padding: 80px 5% 60px !important;">
    <div class="section-inner">
        <h1 style="font-size: 2.8rem; color: var(--navy-900); margin-bottom: 16px;">Tentang PT Sumekar</h1>
        <p style="color: var(--slate-500); max-width: 700px; margin: 0 auto; line-height: 1.7; font-size: 1.1rem;">
            Menghubungkan pulau-pulau di Sumenep dengan kenyamanan, keselamatan, dan keandalan pelayaran kelas utama.
        </p>
    </div>
</section>

<section class="section">
    <div class="section-inner" style="max-width: 900px;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: center; margin-bottom: 60px;">
            <div>
                <h2 style="font-size: 1.8rem; color: var(--navy-900); margin-bottom: 20px;">Visi Kami</h2>
                <p style="color: var(--slate-700); line-height: 1.7; font-size: 0.95rem; margin-bottom: 16px;">
                    Menjadi perusahaan pelayaran terkemuka di Madura dan seluruh Indonesia yang mengutamakan kepuasan pelanggan, keselamatan berlayar, serta memberikan kontribusi nyata bagi pertumbuhan ekonomi masyarakat kepulauan.
                </p>
                <h2 style="font-size: 1.8rem; color: var(--navy-900); margin-bottom: 20px;">Misi Kami</h2>
                <ul style="color: var(--slate-700); line-height: 1.7; font-size: 0.95rem; padding-left: 20px; display: flex; flex-direction: column; gap: 8px;">
                    <li>Menyediakan armada kapal laut yang modern, aman, dan dirawat secara rutin dengan standar keselamatan internasional.</li>
                    <li>Memberikan pelayanan terbaik dengan keramahan dan kenyamanan fasilitas selama perjalanan laut.</li>
                    <li>Mengembangkan pemanfaatan teknologi informasi untuk mempermudah akses pemesanan tiket bagi masyarakat secara real-time.</li>
                </ul>
            </div>
            <div class="glass-card" style="padding: 24px; text-align: center; border-radius: var(--radius-xl);">
                <i data-lucide="shield-check" style="width: 80px; height: 80px; color: var(--ocean-500); margin-bottom: 20px; display: inline-block;"></i>
                <h3 style="color: var(--navy-900); font-size: 1.25rem; margin-bottom: 12px;">Keamanan Utama</h3>
                <p style="color: var(--slate-600); font-size: 0.9rem; line-height: 1.6;">
                    Seluruh armada PT Sumekar dilengkapi dengan sertifikat keselamatan lengkap dan diasuransikan penuh oleh PT Jasa Raharja.
                </p>
            </div>
        </div>

        <div class="glass-card" style="padding: 32px; text-align: center; border-radius: var(--radius-xl);">
            <h2 style="color: var(--navy-900); margin-bottom: 16px;">Hubungi Kami</h2>
            <p style="color: var(--slate-600); font-size: 0.95rem; margin-bottom: 24px;">Punya pertanyaan atau masukan untuk layanan pelayaran kami?</p>
            <div style="display: flex; justify-content: center; gap: 40px; flex-wrap: wrap;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <i data-lucide="map-pin" style="color: var(--ocean-500); width: 24px; height: 24px;"></i>
                    <span style="color: var(--slate-800); font-size: 0.9rem; font-weight: 500;">Kalianget, Sumenep, Madura</span>
                </div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <i data-lucide="phone" style="color: var(--ocean-500); width: 24px; height: 24px;"></i>
                    <span style="color: var(--slate-800); font-size: 0.9rem; font-weight: 500;">(0328) 667788</span>
                </div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <i data-lucide="mail" style="color: var(--ocean-500); width: 24px; height: 24px;"></i>
                    <span style="color: var(--slate-800); font-size: 0.9rem; font-weight: 500;">info@ptsumekar.id</span>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
