# 🖥️ Implementasi Frontend (Public)

## Halaman User / Pengunjung

Setiap halaman menggunakan Design System dari `01_DESIGN_SYSTEM.md`.

---

## 1. 🏠 Beranda (`/`)

### Layout Utama
```
┌──────────────────────────────────────────────────┐
│  NAVBAR (sticky, glass blur)                     │
│  Logo | Beranda | Jadwal | Rute | Bantuan | Auth │
├──────────────────────────────────────────────────┤
│                                                  │
│  HERO SECTION                                    │
│  ┌────────────────────────────────────────────┐  │
│  │  "Pesan Tiket Kapal                       │  │
│  │   Tanpa Ribet"                             │  │
│  │                                            │  │
│  │  Subtitle: Nikmati perjalanan laut...      │  │
│  │                                            │  │
│  │  ┌── GLASS SEARCH CARD ──────────────┐    │  │
│  │  │ [Dari]  [Tujuan]  [Tanggal] [🔍]  │    │  │
│  │  └────────────────────────────────────┘    │  │
│  └────────────────────────────────────────────┘  │
│  ~~~~ WAVE SVG DECORATION ~~~~                   │
│                                                  │
│  STATISTIK SECTION                               │
│  [🚢 12+ Kapal] [🗺️ 15+ Rute] [👥 50K+ User]   │
│                                                  │
│  RUTE POPULER                                    │
│  ┌─────────┐ ┌─────────┐ ┌─────────┐            │
│  │ SMP→KGN │ │ SMP→SPK │ │ SMP→DPS │            │
│  │ Rp90rb  │ │ Rp100rb │ │ Rp150rb │            │
│  │ [Pesan] │ │ [Pesan] │ │ [Pesan] │            │
│  └─────────┘ └─────────┘ └─────────┘            │
│                                                  │
│  MENGAPA MEMILIH PT SUMEKAR                      │
│  [🚀 Cepat]  [🔒 Aman]  [📞 CS 24/7]            │
│                                                  │
│  CARA PESAN (4 Steps)                            │
│  1→ 2→ 3→ 4 (animated stepper)                  │
│                                                  │
│  TESTIMONI (Slider/Carousel)                     │
│                                                  │
│  FAQ (Accordion)                                 │
│                                                  │
│  FOOTER                                          │
└──────────────────────────────────────────────────┘
```

### Blade Component Structure
```
resources/views/
├── layouts/
│   ├── app.blade.php            # Layout utama user
│   └── admin.blade.php          # Layout admin
├── components/
│   ├── navbar.blade.php         # Navigasi atas
│   ├── footer.blade.php         # Footer
│   ├── hero-search.blade.php    # Search card hero
│   ├── route-card.blade.php     # Card rute populer
│   ├── feature-card.blade.php   # Card fitur
│   ├── step-item.blade.php      # Item langkah pemesanan
│   ├── faq-item.blade.php       # Accordion FAQ
│   ├── schedule-card.blade.php  # Card jadwal
│   ├── toast.blade.php          # Toast notification
│   └── stat-counter.blade.php   # Counter statistik
├── pages/
│   ├── home.blade.php
│   ├── jadwal/
│   │   ├── index.blade.php      # List jadwal + filter
│   │   └── show.blade.php       # Detail jadwal
│   ├── pemesanan/
│   │   ├── create.blade.php     # Form pemesanan
│   │   ├── pembayaran.blade.php # Halaman bayar
│   │   └── sukses.blade.php     # Konfirmasi + e-tiket
│   ├── riwayat.blade.php        # Riwayat pemesanan
│   ├── profil.blade.php         # Profil user
│   ├── tentang.blade.php        # Tentang perusahaan
│   └── bantuan.blade.php        # FAQ & bantuan
├── auth/
│   ├── login.blade.php
│   ├── register.blade.php
│   └── forgot-password.blade.php
└── admin/
    └── (lihat 05_IMPLEMENTASI_ADMIN.md)
```

---

## 2. 🔐 Login / Register

### Desain Split Layout
```
┌─────────────────────┬──────────────────────┐
│                     │                      │
│   BRANDING SIDE     │   FORM SIDE          │
│                     │                      │
│   ┌──────────────┐  │  ┌──────────────┐    │
│   │  🚢 PT       │  │  │ Login│Register│    │
│   │  SUMEKAR     │  │  │  ━━━━━   ────── │    │
│   │              │  │  │              │    │
│   │  "Set Sail   │  │  │ Email        │    │
│   │   to Great   │  │  │ [________]   │    │
│   │   Adventures"│  │  │              │    │
│   │              │  │  │ Password     │    │
│   │  🌅 Sunset   │  │  │ [________]   │    │
│   │  Ocean BG    │  │  │              │    │
│   │              │  │  │ [Masuk]      │    │
│   │              │  │  │              │    │
│   └──────────────┘  │  │ ── atau ──   │    │
│                     │  │ [G] [F] [🍎] │    │
│                     │  └──────────────┘    │
└─────────────────────┴──────────────────────┘
```

### Fitur
- Tab switcher animasi antara Login ↔ Register
- Validasi real-time (email format, password strength)
- Show/hide password toggle
- Remember me checkbox
- Redirect ke halaman sebelumnya setelah login

---

## 3. 📅 Jadwal Kapal (`/jadwal`)

### Filter Section
```
┌──────────────────────────────────────────────┐
│  FILTER JADWAL                               │
│  ┌──────────┐ ┌──────────┐ ┌──────────┐     │
│  │ Dari:    │ │ Tujuan:  │ │ Tanggal: │     │
│  │ Sumenep▼ │ │ Kangean▼ │ │ 📅 01/06 │     │
│  └──────────┘ └──────────┘ └──────────┘     │
│  Kelas: [Semua] [Ekonomi] [Bisnis] [VIP]     │
│                                  [🔍 Cari]   │
└──────────────────────────────────────────────┘
```

### Result Card
```
┌──────────────────────────────────────────────┐
│  ┌────┐                                     │
│  │ 🚢 │  Sumenep → Kangean                  │
│  │ship│  KM Sabuk Nusantara 92              │
│  └────┘                                     │
│                                              │
│  🕐 10:00 WIB ────── 6j ──────→ 16:00 WIB   │
│     Sumenep Port              Kangean Port   │
│                                              │
│  Ekonomi: Rp 90.000  │  Bisnis: Rp 150.000  │
│  VIP: Rp 250.000     │  Sisa: 45 kursi      │
│                                              │
│                          [Pesan Sekarang →]  │
└──────────────────────────────────────────────┘
```

---

## 4. 🎫 Pemesanan

### Stepper Progress
```
   ① Pilih Jadwal  ──→  ② Data Penumpang  ──→  ③ Pembayaran  ──→  ④ E-Tiket
   ━━━━━━━━━━━━━━━       ================       ────────────       ────────
   (completed)           (current)               (upcoming)        (upcoming)
```

### Form Penumpang
```
┌──────────────────────────────────────────────┐
│  PENUMPANG 1                                 │
│  Nama Lengkap*: [Sesuai KTP____________]     │
│  NIK (KTP)*:    [________________]           │
│  No. Telepon:   [________________]           │
│  Tipe:          (●) Dewasa (○) Anak (○) Bayi │
│                                              │
│  [+ Tambah Penumpang]                        │
├──────────────────────────────────────────────┤
│  PILIH KELAS                                 │
│  ┌──────────┐ ┌──────────┐ ┌──────────┐     │
│  │ EKONOMI  │ │ BISNIS   │ │   VIP    │     │
│  │ Rp90.000 │ │ Rp150.000│ │ Rp250.000│     │
│  │ AC,Kursi │ │ +Makan   │ │ +Kabin   │     │
│  │   (●)    │ │   (○)    │ │   (○)    │     │
│  └──────────┘ └──────────┘ └──────────┘     │
├──────────────────────────────────────────────┤
│  RINGKASAN                                   │
│  2x Ekonomi Rp 90.000 ........... Rp 180.000 │
│  Biaya Layanan .................. Rp  15.000 │
│  ─────────────────────────────────────────── │
│  TOTAL .......................... Rp 195.000 │
│                                              │
│              [← Kembali]  [Bayar Sekarang →] │
└──────────────────────────────────────────────┘
```

---

## 5. 💳 Pembayaran

### Layout Pembayaran
```
┌──────────────────────────────────────────────┐
│  ⏰ Batas Waktu Pembayaran: 23:59:45         │
│                                              │
│  PILIH METODE PEMBAYARAN                     │
│  ┌───────────────────────────────────┐       │
│  │ (●) Transfer Bank                │       │
│  │     ┌─────┐ ┌─────┐ ┌─────┐     │       │
│  │     │ BCA │ │ BRI │ │ BNI │     │       │
│  │     └─────┘ └─────┘ └─────┘     │       │
│  │ (○) E-Wallet                     │       │
│  │ (○) QRIS                         │       │
│  └───────────────────────────────────┘       │
│                                              │
│  INFORMASI REKENING                          │
│  Bank BCA: 1234567890                        │
│  a/n PT Sumekar                              │
│  Jumlah: Rp 195.000 [📋 Copy]               │
│                                              │
│  UPLOAD BUKTI PEMBAYARAN                     │
│  ┌───────────────────────────────┐           │
│  │      📤 Klik untuk upload    │           │
│  │      atau drag & drop        │           │
│  │      JPG, PNG (max 5MB)      │           │
│  └───────────────────────────────┘           │
│                                              │
│              [Konfirmasi Pembayaran →]        │
└──────────────────────────────────────────────┘
```

---

## 6. ✅ Halaman Sukses + E-Tiket

```
┌──────────────────────────────────────────────┐
│                                              │
│              ✅ (animated)                    │
│         Pembayaran Berhasil!                 │
│                                              │
│  Tiket Anda sedang diproses oleh admin.      │
│  Anda akan menerima e-tiket via email.       │
│                                              │
│  ┌─────────── E-TIKET ────────────┐          │
│  │  ┌────┐                        │          │
│  │  │ QR │  Kode: TKT-A8F32K     │          │
│  │  │CODE│                        │          │
│  │  └────┘                        │          │
│  │                                │          │
│  │  Rute: Sumenep → Kangean      │          │
│  │  Tanggal: 1 Juni 2026         │          │
│  │  Waktu: 10:00 WIB             │          │
│  │  Kapal: KM Sabuk Nusantara    │          │
│  │  Kelas: Ekonomi               │          │
│  │  Penumpang: Ahmad Fauzi       │          │
│  └────────────────────────────────┘          │
│                                              │
│  [📥 Download PDF]  [📱 Kirim WhatsApp]      │
│                                              │
│           [← Kembali ke Beranda]             │
└──────────────────────────────────────────────┘
```

---

## 🎨 CSS Global (resources/css/app.css)

Berikut struktur CSS yang harus dibuat:

```css
/* === BASE === */
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap');

:root {
    /* Semua variabel dari 01_DESIGN_SYSTEM.md */
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: var(--font-body);
    background: var(--navy-900);
    color: var(--slate-100);
    overflow-x: hidden;
}

/* === LAYOUT === */
.container { /* ... */ }
.section   { /* ... */ }

/* === COMPONENTS === */
.navbar { /* sticky, glass blur */ }
.hero   { /* gradient bg, wave decoration */ }
.glass-card { /* glassmorphism */ }
.btn-primary { /* gradient CTA */ }
.btn-ghost { /* transparent outline */ }
.form-input { /* dark input */ }
.schedule-card { /* jadwal card */ }
.stepper { /* booking progress */ }

/* === ANIMATIONS === */
@keyframes fadeInUp { /* ... */ }
@keyframes slideInLeft { /* ... */ }
@keyframes wave { /* ... */ }
@keyframes pulse { /* ... */ }

/* === RESPONSIVE === */
@media (max-width: 768px) { /* ... */ }
@media (max-width: 480px) { /* ... */ }
```

---

## 📦 JavaScript (resources/js/app.js)

Fitur JavaScript yang perlu diimplementasi:

```javascript
// 1. Scroll animations (IntersectionObserver)
// 2. FAQ Accordion toggle
// 3. Search form autocomplete
// 4. Stepper navigation
// 5. File upload preview
// 6. Toast notifications
// 7. Countdown timer (pembayaran)
// 8. Form validation (real-time)
// 9. Smooth scroll navigation
// 10. Mobile menu toggle
```
