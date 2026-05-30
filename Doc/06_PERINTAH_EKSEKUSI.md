# 🚀 Perintah Eksekusi - Step by Step

## Panduan Lengkap Membangun Website PT Sumekar

Jalankan perintah di bawah ini **secara berurutan** dari root project `/home/albert/Desktop/joki/PT_Sumekar/`.

---

## 📌 FASE 1: Setup Database & Models

### 1.1 Buat Migration

```bash
# Tabel Kapal
php artisan make:migration create_ships_table --no-interaction

# Tabel Rute
php artisan make:migration create_routes_table --no-interaction

# Tabel Jadwal
php artisan make:migration create_schedules_table --no-interaction

# Tabel Penumpang
php artisan make:migration create_passengers_table --no-interaction

# Tabel Pemesanan
php artisan make:migration create_bookings_table --no-interaction

# Tabel Pivot Pemesanan-Penumpang
php artisan make:migration create_booking_passengers_table --no-interaction

# Tabel Pembayaran
php artisan make:migration create_payments_table --no-interaction

# Tabel Tiket
php artisan make:migration create_tickets_table --no-interaction

# Tambahkan kolom role & phone ke users
php artisan make:migration add_role_and_phone_to_users_table --no-interaction
```

> ✏️ Isi setiap migration sesuai skema di `03_DATABASE_SCHEMA.md`

### 1.2 Buat Models + Factory + Seeder

```bash
# Model + Factory + Seeder sekaligus
php artisan make:model Ship --factory --seed --no-interaction
php artisan make:model Route --factory --seed --no-interaction
php artisan make:model Schedule --factory --seed --no-interaction
php artisan make:model Passenger --factory --seed --no-interaction
php artisan make:model Booking --factory --seed --no-interaction
php artisan make:model BookingPassenger --no-interaction
php artisan make:model Payment --factory --seed --no-interaction
php artisan make:model Ticket --factory --seed --no-interaction
```

### 1.3 Jalankan Migration & Seeder

```bash
php artisan migrate:fresh --seed
```

---

## 📌 FASE 2: Authentication

### 2.1 Buat Auth Controllers & Views Manual

```bash
# Controller Auth
php artisan make:controller Auth/LoginController --no-interaction
php artisan make:controller Auth/RegisterController --no-interaction
php artisan make:controller Auth/LogoutController --no-interaction

# Form Request Validation
php artisan make:request Auth/LoginRequest --no-interaction
php artisan make:request Auth/RegisterRequest --no-interaction
```

### 2.2 Buat Admin Middleware

```bash
php artisan make:middleware EnsureUserIsAdmin --no-interaction
```

> ✏️ Daftarkan middleware di `bootstrap/app.php`:
> ```php
> ->withMiddleware(function (Middleware $middleware) {
>     $middleware->alias([
>         'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
>     ]);
> })
> ```

---

## 📌 FASE 3: Routes

### 3.1 Edit `routes/web.php`

```php
<?php

use Illuminate\Support\Facades\Route;

// === PUBLIC ROUTES ===
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/jadwal', [ScheduleController::class, 'index'])->name('jadwal.index');
Route::get('/jadwal/{schedule}', [ScheduleController::class, 'show'])->name('jadwal.show');
Route::get('/tentang', fn() => view('pages.tentang'))->name('tentang');
Route::get('/bantuan', fn() => view('pages.bantuan'))->name('bantuan');

// === AUTH ROUTES ===
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});
Route::post('/logout', [LogoutController::class, 'logout'])->middleware('auth')->name('logout');

// === USER AUTHENTICATED ROUTES ===
Route::middleware('auth')->group(function () {
    Route::get('/pemesanan/create', [BookingController::class, 'create'])->name('pemesanan.create');
    Route::post('/pemesanan', [BookingController::class, 'store'])->name('pemesanan.store');
    Route::get('/pemesanan/{booking:booking_code}/pembayaran', [PaymentController::class, 'show'])->name('pemesanan.pembayaran');
    Route::post('/pemesanan/{booking:booking_code}/pembayaran', [PaymentController::class, 'store'])->name('pemesanan.pembayaran.store');
    Route::get('/pemesanan/{booking:booking_code}/sukses', [BookingController::class, 'success'])->name('pemesanan.sukses');
    Route::get('/riwayat', [BookingController::class, 'history'])->name('riwayat');
    Route::get('/profil', [ProfileController::class, 'show'])->name('profil');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
});

// === ADMIN ROUTES ===
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('kapal', Admin\ShipController::class);
    Route::resource('rute', Admin\RouteController::class);
    Route::resource('jadwal', Admin\ScheduleController::class);

    Route::get('/pemesanan', [Admin\BookingController::class, 'index'])->name('pemesanan.index');
    Route::get('/pemesanan/{booking}', [Admin\BookingController::class, 'show'])->name('pemesanan.show');

    Route::get('/pembayaran', [Admin\PaymentController::class, 'index'])->name('pembayaran.index');
    Route::get('/pembayaran/{payment}', [Admin\PaymentController::class, 'show'])->name('pembayaran.show');
    Route::post('/pembayaran/{payment}/verify', [Admin\PaymentController::class, 'verify'])->name('pembayaran.verify');
    Route::post('/pembayaran/{payment}/reject', [Admin\PaymentController::class, 'reject'])->name('pembayaran.reject');

    Route::get('/pengguna', [Admin\UserController::class, 'index'])->name('pengguna.index');
    Route::get('/laporan', [Admin\ReportController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export', [Admin\ReportController::class, 'export'])->name('laporan.export');
    Route::get('/pengaturan', [Admin\SettingController::class, 'index'])->name('pengaturan.index');
});
```

---

## 📌 FASE 4: Controllers

### 4.1 Buat Public Controllers

```bash
php artisan make:controller HomeController --no-interaction
php artisan make:controller ScheduleController --no-interaction
php artisan make:controller BookingController --no-interaction
php artisan make:controller PaymentController --no-interaction
php artisan make:controller ProfileController --no-interaction
```

### 4.2 Buat Admin Controllers

```bash
php artisan make:controller Admin/DashboardController --no-interaction
php artisan make:controller Admin/ShipController --resource --no-interaction
php artisan make:controller Admin/RouteController --resource --no-interaction
php artisan make:controller Admin/ScheduleController --resource --no-interaction
php artisan make:controller Admin/BookingController --no-interaction
php artisan make:controller Admin/PaymentController --no-interaction
php artisan make:controller Admin/UserController --no-interaction
php artisan make:controller Admin/ReportController --no-interaction
php artisan make:controller Admin/SettingController --no-interaction
```

### 4.3 Buat Form Requests

```bash
php artisan make:request StoreShipRequest --no-interaction
php artisan make:request UpdateShipRequest --no-interaction
php artisan make:request StoreRouteRequest --no-interaction
php artisan make:request StoreScheduleRequest --no-interaction
php artisan make:request StoreBookingRequest --no-interaction
php artisan make:request StorePaymentRequest --no-interaction
```

---

## 📌 FASE 5: Views (Blade Templates)

### 5.1 Buat Struktur Folder Views

```bash
# Layout
mkdir -p resources/views/layouts
mkdir -p resources/views/components

# Public Pages
mkdir -p resources/views/pages/jadwal
mkdir -p resources/views/pages/pemesanan
mkdir -p resources/views/auth

# Admin Pages
mkdir -p resources/views/admin/layouts
mkdir -p resources/views/admin/components
mkdir -p resources/views/admin/kapal
mkdir -p resources/views/admin/rute
mkdir -p resources/views/admin/jadwal
mkdir -p resources/views/admin/pemesanan
mkdir -p resources/views/admin/pembayaran
mkdir -p resources/views/admin/pengguna
mkdir -p resources/views/admin/laporan
mkdir -p resources/views/admin/pengaturan
```

### 5.2 Buat File Blade (User)

```bash
# Layouts
touch resources/views/layouts/app.blade.php

# Components
touch resources/views/components/navbar.blade.php
touch resources/views/components/footer.blade.php
touch resources/views/components/hero-search.blade.php
touch resources/views/components/route-card.blade.php
touch resources/views/components/feature-card.blade.php
touch resources/views/components/schedule-card.blade.php
touch resources/views/components/step-item.blade.php
touch resources/views/components/faq-item.blade.php
touch resources/views/components/toast.blade.php

# Public Pages
touch resources/views/pages/home.blade.php
touch resources/views/pages/jadwal/index.blade.php
touch resources/views/pages/jadwal/show.blade.php
touch resources/views/pages/pemesanan/create.blade.php
touch resources/views/pages/pemesanan/pembayaran.blade.php
touch resources/views/pages/pemesanan/sukses.blade.php
touch resources/views/pages/riwayat.blade.php
touch resources/views/pages/profil.blade.php
touch resources/views/pages/tentang.blade.php
touch resources/views/pages/bantuan.blade.php

# Auth
touch resources/views/auth/login.blade.php
touch resources/views/auth/register.blade.php
```

### 5.3 Buat File Blade (Admin)

```bash
# Admin Layout
touch resources/views/admin/layouts/admin.blade.php

# Admin Components
touch resources/views/admin/components/sidebar.blade.php
touch resources/views/admin/components/topbar.blade.php
touch resources/views/admin/components/stat-card.blade.php

# Admin Pages
touch resources/views/admin/dashboard.blade.php

touch resources/views/admin/kapal/index.blade.php
touch resources/views/admin/kapal/create.blade.php
touch resources/views/admin/kapal/edit.blade.php

touch resources/views/admin/rute/index.blade.php
touch resources/views/admin/rute/create.blade.php
touch resources/views/admin/rute/edit.blade.php

touch resources/views/admin/jadwal/index.blade.php
touch resources/views/admin/jadwal/create.blade.php
touch resources/views/admin/jadwal/edit.blade.php

touch resources/views/admin/pemesanan/index.blade.php
touch resources/views/admin/pemesanan/show.blade.php

touch resources/views/admin/pembayaran/index.blade.php
touch resources/views/admin/pembayaran/show.blade.php

touch resources/views/admin/pengguna/index.blade.php
touch resources/views/admin/laporan/index.blade.php
touch resources/views/admin/pengaturan/index.blade.php
```

---

## 📌 FASE 6: Frontend Assets (CSS & JS)

### 6.1 Setup CSS

```bash
# Buat file CSS utama
touch resources/css/app.css
```

> ✏️ Isi `resources/css/app.css` dengan design system dari `01_DESIGN_SYSTEM.md`

### 6.2 Setup JavaScript

```bash
# File JS utama sudah ada di resources/js/app.js
# Tambahkan interaksi sesuai 04_IMPLEMENTASI_FRONTEND.md
```

### 6.3 Konfigurasi Vite

> ✏️ Pastikan `vite.config.js` sudah benar:
```javascript
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
    ],
});
```

### 6.4 Build Assets

```bash
npm install
npm run build
```

---

## 📌 FASE 7: Foto & Assets

### 7.1 Salin Foto dari Template

```bash
# Buat folder untuk assets publik
mkdir -p public/images

# Salin foto dari Template
cp Template/foto/pt-sumekar-sumenep_169.jpeg public/images/
cp Template/foto/1001192793.png public/images/

# Buat storage link untuk upload
php artisan storage:link
```

---

## 📌 FASE 8: Testing

### 8.1 Buat Tests

```bash
# Feature Tests
php artisan make:test --phpunit HomePageTest
php artisan make:test --phpunit AuthenticationTest
php artisan make:test --phpunit ScheduleTest
php artisan make:test --phpunit BookingTest
php artisan make:test --phpunit PaymentTest
php artisan make:test --phpunit AdminDashboardTest
php artisan make:test --phpunit AdminShipTest
php artisan make:test --phpunit AdminRouteTest
php artisan make:test --phpunit AdminScheduleTest
php artisan make:test --phpunit AdminPaymentVerificationTest
```

### 8.2 Jalankan Tests

```bash
php artisan test --compact
```

---

## 📌 FASE 9: Final Polish

### 9.1 Format Kode

```bash
vendor/bin/pint --format agent
```

### 9.2 Jalankan Development Server

```bash
composer run dev
```

### 9.3 Akses Website

| URL | Halaman |
|-----|---------|
| `http://localhost:8000` | Beranda |
| `http://localhost:8000/login` | Login |
| `http://localhost:8000/register` | Register |
| `http://localhost:8000/jadwal` | Jadwal Kapal |
| `http://localhost:8000/admin/dashboard` | Admin Dashboard |

### 9.4 Login Admin Default

```
Email: admin@ptsumekar.id
Password: password
```

---

## 📋 Checklist Implementasi

### Fase 1: Database ✅
- [ ] Semua migration dibuat & diisi
- [ ] Semua model dibuat dengan relationship
- [ ] Factory & Seeder diisi dengan sample data
- [ ] `php artisan migrate:fresh --seed` berhasil

### Fase 2: Auth ✅
- [ ] Login controller & view
- [ ] Register controller & view
- [ ] Logout
- [ ] Admin middleware
- [ ] Redirect sesuai role

### Fase 3: Routes ✅
- [ ] Semua public routes terdaftar
- [ ] Semua admin routes dengan middleware
- [ ] Named routes untuk semua halaman

### Fase 4: Controllers ✅
- [ ] HomeController (menampilkan beranda)
- [ ] ScheduleController (cari & detail jadwal)
- [ ] BookingController (form pesan, simpan, riwayat)
- [ ] PaymentController (upload bukti, konfirmasi)
- [ ] Semua Admin Controllers

### Fase 5: Views ✅
- [ ] Layout app.blade.php (navbar, footer, slot)
- [ ] Layout admin.blade.php (sidebar, topbar, slot)
- [ ] Semua public pages
- [ ] Semua admin pages
- [ ] Responsive design

### Fase 6: Frontend ✅
- [ ] CSS design system
- [ ] JavaScript interaksi
- [ ] Vite build berhasil

### Fase 7: Assets ✅
- [ ] Foto tersalin ke public
- [ ] Storage link aktif

### Fase 8: Testing ✅
- [ ] Semua test pass
- [ ] Test coverage mencakup happy & error path

### Fase 9: Polish ✅
- [ ] Pint formatting clean
- [ ] Server dev berjalan
- [ ] Semua halaman accessible

---

## 🏁 Urutan Pengerjaan yang Direkomendasikan

```
1. FASE 1 (Database)
   └─→ Migration → Model → Factory → Seeder → migrate:fresh --seed

2. FASE 2 (Auth)
   └─→ Middleware → Controller → Request → View login/register

3. FASE 5.1 (Layouts dulu)
   └─→ app.blade.php → admin.blade.php → navbar → sidebar → footer

4. FASE 6 (CSS)
   └─→ Design system CSS → Vite build

5. FASE 3 + 4 (Routes + Controllers, per fitur)
   └─→ Home → Jadwal → Pemesanan → Pembayaran → Admin Dashboard
   └─→ Admin CRUD Kapal → Rute → Jadwal → Pemesanan → Pembayaran

6. FASE 5 (Views, per fitur seiring controller)
   └─→ Buat view setiap kali controller selesai

7. FASE 7 (Assets)
   └─→ Copy foto, storage link

8. FASE 8 (Testing)
   └─→ Test per fitur yang sudah selesai

9. FASE 9 (Polish)
   └─→ Pint, final review, deploy
```
