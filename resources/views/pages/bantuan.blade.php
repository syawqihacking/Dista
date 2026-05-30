@extends('layouts.app')
@section('title', 'Pusat Bantuan & FAQ - PT Sumekar')

@section('content')
<section class="page-header header-bantuan">
    <div class="section-inner">
        <h1 style="font-size: 2.5rem; color: var(--navy-900); margin-bottom: 12px;">Pusat Bantuan</h1>
        <p style="color: var(--slate-500); max-width: 600px; margin: 0 auto;">Cari solusi cepat atau pelajari panduan pemesanan tiket kapal di PT Sumekar.</p>
    </div>
</section>

<section class="section">
    <div class="section-inner" style="max-width: 800px;">
        <h2 style="font-size: 1.5rem; color: var(--navy-900); margin-bottom: 24px; text-align: center;">Panduan & Pertanyaan Populer</h2>
        
        <div class="faq-list" style="margin-bottom: 48px;">
            @foreach([
                ['Bagaimana cara memesan tiket?', 'Cari jadwal keberangkatan di halaman Beranda atau Jadwal. Pilih kelas kapal, isi data diri lengkap sesuai KTP, selesaikan pembayaran ke rekening resmi kami, lalu unggah bukti transfer. E-tiket akan segera diterbitkan setelah admin memverifikasi pembayaran.'],
                ['Berapa lama batas waktu pembayaran?', 'Anda memiliki waktu 24 jam sejak tiket dipesan untuk melakukan transfer dan mengunggah bukti pembayaran. Jika melewati batas waktu tersebut, pemesanan Anda akan otomatis dibatalkan oleh sistem.'],
                ['Apakah saya bisa melakukan refund/pengembalian dana?', 'Refund tiket dapat dilakukan maksimal 24 jam sebelum jadwal keberangkatan kapal dengan mendatangi kantor cabang PT Sumekar terdekat atau menghubungi customer service via email dengan melampirkan kode tiket dan identitas.'],
                ['Bagaimana cara melakukan boarding di pelabuhan?', 'Tunjukkan e-tiket yang berisi kode QR di handphone Anda (atau tiket yang dicetak) kepada petugas di gerbang boarding pelabuhan beserta KTP/kartu identitas asli Anda untuk dilakukan scanning.'],
                ['Apakah ada batas muatan barang bawaan?', 'Setiap penumpang diperbolehkan membawa bagasi pribadi dengan berat maksimal 20 kg secara gratis. Muatan barang ekstra atau kendaraan akan dikenakan tarif khusus kargo di pelabuhan.'],
            ] as [$question, $answer])
            <div class="faq-item" onclick="this.classList.toggle('open')">
                <button class="faq-question">{{ $question }} <i data-lucide="chevron-down" style="width:18px;height:18px;"></i></button>
                <div class="faq-answer" style="line-height: 1.6; color: var(--slate-700);">{{ $answer }}</div>
            </div>
            @endforeach
        </div>

        <div class="glass-card" style="padding: 32px; text-align: center;">
            <h3 style="color: var(--navy-900); margin-bottom: 12px; font-size: 1.3rem;">Butuh Bantuan Lebih Lanjut?</h3>
            <p style="color: var(--slate-600); font-size: 0.9rem; margin-bottom: 24px; line-height: 1.5;">Tim layanan pelanggan kami siap melayani Anda selama hari kerja.</p>
            <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
                <a href="https://wa.me/6281122334455" target="_blank" class="btn btn-success btn-sm" style="background: #25D366; color: white; border-radius: var(--radius-full);">
                    <i data-lucide="message-square" style="width: 16px; height: 16px;"></i> WhatsApp CS
                </a>
                <a href="mailto:support@ptsumekar.id" class="btn btn-ghost btn-sm" style="border-radius: var(--radius-full);">
                    <i data-lucide="mail" style="width: 16px; height: 16px;"></i> Hubungi Email
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
