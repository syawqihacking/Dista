# 🔐 Implementasi Admin Panel

## Konsep Admin

Admin panel menggunakan **sidebar layout** dengan tema dark navy, terpisah dari public layout.

---

## 🖼️ Layout Admin

```
┌──────┬──────────────────────────────────────────┐
│      │  TOPBAR                                  │
│  S   │  🔍 Search...        🔔 Admin ▼         │
│  I   ├──────────────────────────────────────────┤
│  D   │                                          │
│  E   │  CONTENT AREA                            │
│  B   │                                          │
│  A   │                                          │
│  R   │                                          │
│      │                                          │
│  📊  │                                          │
│  🚢  │                                          │
│  🗺️  │                                          │
│  📅  │                                          │
│  📋  │                                          │
│  💰  │                                          │
│  👥  │                                          │
│  📈  │                                          │
│  ⚙️  │                                          │
└──────┴──────────────────────────────────────────┘
```

### Sidebar Menu Items
| Icon | Menu | Route | Deskripsi |
|------|------|-------|-----------|
| 📊 | Dashboard | `/admin/dashboard` | Statistik & overview |
| 🚢 | Kapal | `/admin/kapal` | CRUD data kapal |
| 🗺️ | Rute | `/admin/rute` | CRUD rute pelayaran |
| 📅 | Jadwal | `/admin/jadwal` | CRUD jadwal keberangkatan |
| 📋 | Pemesanan | `/admin/pemesanan` | List & detail pemesanan |
| 💰 | Pembayaran | `/admin/pembayaran` | Verifikasi pembayaran |
| 👥 | Pengguna | `/admin/pengguna` | Kelola user |
| 📈 | Laporan | `/admin/laporan` | Report & export |
| ⚙️ | Pengaturan | `/admin/pengaturan` | Settings sistem |

---

## 1. 📊 Dashboard

### Stat Cards (4 kolom)
```
┌──────────────┐ ┌──────────────┐ ┌──────────────┐ ┌──────────────┐
│ 📦           │ │ 💰           │ │ 🗺️           │ │ 👥           │
│ Total        │ │ Total        │ │ Rute         │ │ Penumpang    │
│ Pemesanan    │ │ Revenue      │ │ Aktif        │ │ Hari Ini     │
│              │ │              │ │              │ │              │
│ 8,452        │ │ Rp 1.2M     │ │ 15           │ │ 1,988        │
│ ▲ +12.5%     │ │ ▲ +15.8%    │ │ ▲ +3.2%     │ │ ▲ +8.1%     │
│ ━━━━━━━━━━━  │ │ ━━━━━━━━━━━ │ │ ━━━━━━━━━━━ │ │ ━━━━━━━━━━━ │
│ (blue grad)  │ │ (green grad)│ │ (purple grad)│ │ (amber grad) │
└──────────────┘ └──────────────┘ └──────────────┘ └──────────────┘
```

### Grafik
```
┌──────────────────────────────┐ ┌────────────────────┐
│  📈 Ringkasan Penjualan      │ │ 🥧 Per Kapal       │
│                              │ │                    │
│  Monthly line chart          │ │  Donut/Pie chart   │
│  (Bookings & Revenue)       │ │  per ship          │
│                              │ │                    │
│  ■ Bookings  ■ Revenue      │ │  ■ KM Sabuk        │
│                              │ │  ■ KM Sangke       │
│  [Chart.js / ApexCharts]    │ │  ■ SB Bahari       │
└──────────────────────────────┘ └────────────────────┘
```

### Tabel Recent Orders
```
┌──────────────────────────────────────────────────────────┐
│  📋 Pemesanan Terbaru                      [Lihat Semua] │
├──────┬──────────┬──────────┬──────────┬────────┬────────┤
│ ID   │ Customer │ Rute     │ Tanggal  │ Status │ Aksi   │
├──────┼──────────┼──────────┼──────────┼────────┼────────┤
│ ST-01│ Ahmad F. │ SMP→KGN  │ 01/06/26 │ 🟢     │ 👁️     │
│ ST-02│ Siti N.  │ SMP→SPK  │ 01/06/26 │ 🟡     │ 👁️     │
│ ST-03│ Budi S.  │ SMP→DPS  │ 02/06/26 │ 🔴     │ 👁️     │
└──────┴──────────┴──────────┴──────────┴────────┴────────┘
```

---

## 2. 🚢 CRUD Kapal (`/admin/kapal`)

### Index (Tabel)
```
┌──────────────────────────────────────────────────────────┐
│  🚢 Data Kapal                          [+ Tambah Kapal] │
├──────┬───────────────────┬────────┬──────────────┬───────┤
│ No   │ Nama Kapal        │ Tipe   │ Kapasitas    │ Aksi  │
├──────┼───────────────────┼────────┼──────────────┼───────┤
│ 1    │ KM Sabuk Nus. 92  │ Ferry  │ 200/50/20    │ ✏️ 🗑️ │
│ 2    │ KM Sangke Palang  │ Ferry  │ 150/40/15    │ ✏️ 🗑️ │
│ 3    │ SB Bahari Express │ Speed  │ 80/20/0      │ ✏️ 🗑️ │
└──────┴───────────────────┴────────┴──────────────┴───────┘
```

### Form Create/Edit
```
┌──────────────────────────────────────────────┐
│  Nama Kapal*:     [KM Sabuk Nusantara 92___] │
│  Tipe*:           [Ferry ▼]                  │
│  Kapasitas Ekonomi*:  [200]                  │
│  Kapasitas Bisnis*:   [50]                   │
│  Kapasitas VIP*:      [20]                   │
│  Foto Kapal:      [📤 Upload]               │
│  Deskripsi:       [textarea____________]     │
│  Status:          [✅ Aktif]                 │
│                                              │
│              [Batal]  [💾 Simpan]            │
└──────────────────────────────────────────────┘
```

---

## 3. 🗺️ CRUD Rute (`/admin/rute`)

### Form Fields
- Pelabuhan Asal (text)
- Kode Asal (text, 3 huruf)
- Pelabuhan Tujuan (text)
- Kode Tujuan (text, 3 huruf)
- Estimasi Durasi (menit → ditampilkan sebagai jam)
- Jarak (km)
- Status Aktif (toggle)

---

## 4. 📅 CRUD Jadwal (`/admin/jadwal`)

### Form Fields
- Kapal (select dari tabel ships)
- Rute (select dari tabel routes)
- Tanggal Keberangkatan (date)
- Waktu Berangkat (time)
- Waktu Tiba (time)
- Harga Ekonomi (number)
- Harga Bisnis (number)
- Harga VIP (number)
- Kuota Ekonomi (number, auto dari kapasitas kapal)
- Kuota Bisnis (number)
- Kuota VIP (number)
- Status (select: aktif/penuh/dibatalkan)

---

## 5. 📋 Pemesanan (`/admin/pemesanan`)

### Index dengan Filter
```
Filter: [Status ▼] [Tanggal: __ s/d __] [Rute ▼] [🔍]

┌──────┬──────────┬────────┬──────────┬────────────┬────────┬───────┐
│ Kode │ Customer │ Rute   │ Tanggal  │ Total      │ Status │ Aksi  │
├──────┼──────────┼────────┼──────────┼────────────┼────────┼───────┤
│ST-001│ Ahmad F. │SMP→KGN │ 01/06/26 │ Rp 195.000 │ 🟢 OK  │ 👁️    │
│ST-002│ Siti N.  │SMP→SPK │ 01/06/26 │ Rp 300.000 │ 🟡 Pnd │ 👁️    │
└──────┴──────────┴────────┴──────────┴────────────┴────────┴───────┘
```

### Detail Pemesanan
- Info pemesanan lengkap
- Manifest penumpang
- Status pembayaran
- Histori tiket

---

## 6. 💰 Verifikasi Pembayaran (`/admin/pembayaran`)

### Fitur Utama
```
┌──────────────────────────────────────────────────┐
│  💰 Pembayaran Menunggu Verifikasi    (5 items)  │
├──────────────────────────────────────────────────┤
│                                                  │
│  ┌─────────────────────────────────────────────┐ │
│  │ ST-002 | Siti Nurhaliza | Rp 300.000        │ │
│  │ Via: Transfer BCA                           │ │
│  │ Waktu: 29 Mei 2026, 14:30                   │ │
│  │                                             │ │
│  │ ┌────────────────┐  Catatan Admin:          │ │
│  │ │                │  [__________________]    │ │
│  │ │  BUKTI BAYAR   │                          │ │
│  │ │  (preview)     │  [✅ Terima] [❌ Tolak]  │ │
│  │ │                │                          │ │
│  │ └────────────────┘                          │ │
│  └─────────────────────────────────────────────┘ │
└──────────────────────────────────────────────────┘
```

### Workflow Verifikasi
1. Admin buka halaman pembayaran pending
2. Lihat preview bukti bayar
3. Cocokkan jumlah & detail
4. Klik **Terima** → Auto-generate tiket + kirim notifikasi
5. Atau klik **Tolak** → Input alasan → kirim notifikasi

---

## 7. 📈 Laporan (`/admin/laporan`)

### Filter
- Periode: Harian / Mingguan / Bulanan / Custom
- Rute: Semua / Pilih rute
- Kapal: Semua / Pilih kapal

### Data yang Ditampilkan
- Total pemesanan & revenue per periode
- Grafik tren penjualan
- Top rute terlaris
- Rata-rata penumpang per trip
- Export ke **Excel** dan **PDF**

---

## 📁 Blade Structure (Admin)

```
resources/views/admin/
├── layouts/
│   └── admin.blade.php          # Layout utama admin
├── components/
│   ├── sidebar.blade.php        # Sidebar navigasi
│   ├── topbar.blade.php         # Top bar + profile
│   ├── stat-card.blade.php      # Kartu statistik
│   ├── data-table.blade.php     # Tabel data reusable
│   └── modal-confirm.blade.php  # Modal konfirmasi
├── dashboard.blade.php
├── kapal/
│   ├── index.blade.php
│   ├── create.blade.php
│   └── edit.blade.php
├── rute/
│   ├── index.blade.php
│   ├── create.blade.php
│   └── edit.blade.php
├── jadwal/
│   ├── index.blade.php
│   ├── create.blade.php
│   └── edit.blade.php
├── pemesanan/
│   ├── index.blade.php
│   └── show.blade.php
├── pembayaran/
│   ├── index.blade.php
│   └── show.blade.php
├── pengguna/
│   └── index.blade.php
├── laporan/
│   └── index.blade.php
└── pengaturan/
    └── index.blade.php
```

---

## 🔒 Middleware & Authorization

```php
// Admin middleware check
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    // ... semua route admin
});

// AdminMiddleware.php
public function handle($request, Closure $next): Response
{
    if (auth()->user()?->role !== 'admin') {
        abort(403, 'Akses ditolak.');
    }
    return $next($request);
}
```
