# 🗺️ Sitemap & Arsitektur Halaman

## Peta Situs Lengkap

```
PT Sumekar Website
│
├── 🌐 PUBLIC (User-Facing)
│   ├── / ............................ Beranda (Hero + Search + Rute Populer)
│   ├── /login ....................... Halaman Login
│   ├── /register ................... Halaman Registrasi
│   ├── /jadwal ..................... Cari & Lihat Jadwal Kapal
│   ├── /jadwal/{id} ................ Detail Jadwal Tertentu
│   ├── /pemesanan/create ........... Form Pemesanan Tiket
│   ├── /pemesanan/{kode}/pembayaran  Halaman Pembayaran
│   ├── /pemesanan/{kode}/sukses .... Konfirmasi Sukses + E-Tiket
│   ├── /riwayat .................... Riwayat Pemesanan User
│   ├── /profil ..................... Profil Pengguna
│   ├── /tentang .................... Tentang PT Sumekar
│   └── /bantuan .................... FAQ & Bantuan
│
├── 🔐 ADMIN PANEL (/admin)
│   ├── /admin/dashboard ............ Dashboard Statistik
│   ├── /admin/kapal ................ Kelola Data Kapal
│   │   ├── /admin/kapal/create
│   │   └── /admin/kapal/{id}/edit
│   ├── /admin/rute ................. Kelola Rute Pelayaran
│   │   ├── /admin/rute/create
│   │   └── /admin/rute/{id}/edit
│   ├── /admin/jadwal ............... Kelola Jadwal Keberangkatan
│   │   ├── /admin/jadwal/create
│   │   └── /admin/jadwal/{id}/edit
│   ├── /admin/pemesanan ............ Kelola Pemesanan
│   │   └── /admin/pemesanan/{id} ... Detail Pemesanan
│   ├── /admin/pembayaran ........... Verifikasi Pembayaran
│   ├── /admin/penumpang ............ Data Manifest Penumpang
│   ├── /admin/pengguna ............. Kelola User & Role
│   ├── /admin/laporan .............. Laporan & Ekspor
│   └── /admin/pengaturan ........... Pengaturan Sistem
│
└── 🔑 AUTH
    ├── /login
    ├── /register
    ├── /forgot-password
    └── /reset-password
```

---

## 📄 Detail Setiap Halaman

### 🏠 Beranda (`/`)

| Section | Deskripsi |
|---------|-----------|
| **Navbar** | Logo + navigasi + tombol Login/Daftar |
| **Hero** | Judul besar + subtitle + glassmorphism search card |
| **Rute Populer** | 4-6 kartu rute terpopuler dengan harga |
| **Fitur Unggulan** | 3 kartu fitur (Cepat, Aman, 24/7 CS) |
| **Cara Pesan** | 4 langkah dengan ilustrasi |
| **Jadwal Terbaru** | Tabel 5 jadwal terdekat |
| **Testimoni** | Slider review pelanggan |
| **FAQ** | Accordion FAQ |
| **Footer** | Info perusahaan, kontak, link cepat |

### 🔐 Login / Register (`/login`, `/register`)

| Section | Deskripsi |
|---------|-----------|
| **Split Layout** | Kiri: gambar kapal + branding, Kanan: form |
| **Login Form** | Email, Password, Remember Me, Lupa Password |
| **Register Form** | Nama, Email, No. HP, Password, Konfirmasi |
| **Tab Switcher** | Toggle antara Login ↔ Register |

### 📅 Jadwal Kapal (`/jadwal`)

| Section | Deskripsi |
|---------|-----------|
| **Filter Bar** | Pelabuhan asal, tujuan, tanggal, kelas |
| **Hasil Pencarian** | List kartu jadwal dengan detail lengkap |
| **Detail Card** | Rute, waktu, kapal, kelas, harga, sisa kursi |
| **Tombol Pesan** | CTA menuju halaman pemesanan |

### 🎫 Pemesanan (`/pemesanan/create`)

| Section | Deskripsi |
|---------|-----------|
| **Stepper** | Pilih Jadwal → Data Penumpang → Pembayaran → E-Tiket |
| **Ringkasan Rute** | Card info rute yang dipilih |
| **Form Penumpang** | Nama, NIK, No HP per penumpang |
| **Pilih Kelas** | Ekonomi / Bisnis / VIP dengan harga |
| **Summary** | Total harga + breakdown biaya |

### 💳 Pembayaran (`/pemesanan/{kode}/pembayaran`)

| Section | Deskripsi |
|---------|-----------|
| **Ringkasan Pesanan** | Detail rute, penumpang, total |
| **Metode Bayar** | Transfer Bank, E-Wallet, QRIS |
| **Upload Bukti** | Form upload bukti pembayaran |
| **Timer** | Countdown batas waktu bayar |

### ✅ Sukses (`/pemesanan/{kode}/sukses`)

| Section | Deskripsi |
|---------|-----------|
| **Konfirmasi** | Animasi checkmark + pesan sukses |
| **E-Tiket** | QR Code + detail tiket |
| **Download** | Tombol unduh PDF |
| **Share** | Kirim via WhatsApp / Email |

---

## 🔐 Admin Panel

### 📊 Dashboard (`/admin/dashboard`)

| Widget | Deskripsi |
|--------|-----------|
| **Stat Cards** | Total Pemesanan, Revenue, Rute Aktif, Penumpang Hari Ini |
| **Grafik Penjualan** | Line chart bulanan |
| **Pie Pemesanan** | Distribusi per kapal |
| **Tabel Recent** | 10 pemesanan terbaru |
| **Alert** | Pembayaran pending yang perlu verifikasi |

### 🚢 Kelola Kapal (`/admin/kapal`)
- CRUD kapal (nama, tipe, kapasitas per kelas, foto)

### 🗺️ Kelola Rute (`/admin/rute`)
- CRUD rute (pelabuhan asal, tujuan, estimasi durasi)

### 📅 Kelola Jadwal (`/admin/jadwal`)
- CRUD jadwal (kapal, rute, tanggal, waktu, harga per kelas, status)

### 📋 Kelola Pemesanan (`/admin/pemesanan`)
- Tabel semua pemesanan + filter status
- Detail per pemesanan + manifest penumpang

### 💰 Verifikasi Pembayaran (`/admin/pembayaran`)
- List pembayaran pending
- Preview bukti bayar + tombol Terima/Tolak
- Auto-generate kode tiket setelah approve

### 👥 Kelola Pengguna (`/admin/pengguna`)
- List user + role (admin, user)
- Ban/Unban user

### 📈 Laporan (`/admin/laporan`)
- Filter per periode, rute, kapal
- Export ke Excel/PDF

---

## 🔄 User Flow Diagram

```mermaid
graph TD
    A[Beranda] --> B{Sudah Login?}
    B -->|Belum| C[Login/Register]
    B -->|Sudah| D[Cari Jadwal]
    C --> D
    D --> E[Pilih Jadwal]
    E --> F[Isi Data Penumpang]
    F --> G[Pilih Kelas]
    G --> H[Review & Bayar]
    H --> I[Upload Bukti Bayar]
    I --> J{Admin Verifikasi}
    J -->|Approved| K[E-Tiket Terbit]
    J -->|Rejected| L[Notifikasi Gagal]
    K --> M[Download / WhatsApp]
    
    style A fill:#2563EB,color:#fff
    style K fill:#10B981,color:#fff
    style L fill:#EF4444,color:#fff
```
