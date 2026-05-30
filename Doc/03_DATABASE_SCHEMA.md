# 🗄️ Database Schema

## Entity Relationship Diagram

```mermaid
erDiagram
    users ||--o{ bookings : "membuat"
    users ||--o{ passengers : "terdaftar sebagai"
    ships ||--o{ schedules : "memiliki"
    routes ||--o{ schedules : "memiliki"
    schedules ||--o{ bookings : "dipesan di"
    bookings ||--o{ booking_passengers : "berisi"
    passengers ||--o{ booking_passengers : "tercatat di"
    bookings ||--|| payments : "memiliki"
    bookings ||--o{ tickets : "menghasilkan"

    users {
        bigint id PK
        string name
        string email UK
        string phone
        string password
        enum role "admin, user"
        timestamp email_verified_at
        timestamps created_at
    }

    ships {
        bigint id PK
        string name "KM Sabuk Nusantara, dll"
        string type "Ferry, Speedboat, dll"
        integer capacity_economy
        integer capacity_business
        integer capacity_vip
        string image_path
        text description
        boolean is_active
        timestamps created_at
    }

    routes {
        bigint id PK
        string origin_port "Sumenep"
        string destination_port "Kangean"
        string origin_code "SMP"
        string destination_code "KGN"
        integer estimated_duration_minutes
        decimal distance_km
        boolean is_active
        timestamps created_at
    }

    schedules {
        bigint id PK
        bigint ship_id FK
        bigint route_id FK
        date departure_date
        time departure_time
        time arrival_time
        decimal price_economy
        decimal price_business
        decimal price_vip
        integer available_economy
        integer available_business
        integer available_vip
        enum status "aktif, penuh, dibatalkan"
        timestamps created_at
    }

    bookings {
        bigint id PK
        string booking_code UK "ST-XXXXXX"
        bigint user_id FK
        bigint schedule_id FK
        enum ticket_class "ekonomi, bisnis, vip"
        integer passenger_count
        decimal subtotal
        decimal service_fee
        decimal total_amount
        enum status "pending, confirmed, cancelled, completed"
        timestamp expires_at
        timestamps created_at
    }

    passengers {
        bigint id PK
        bigint user_id FK
        string name
        string nik "No KTP 16 digit"
        string phone
        enum type "dewasa, anak, bayi"
        timestamps created_at
    }

    booking_passengers {
        bigint id PK
        bigint booking_id FK
        bigint passenger_id FK
        string seat_number
        timestamps created_at
    }

    payments {
        bigint id PK
        bigint booking_id FK
        enum method "bank_transfer, ewallet, qris"
        string bank_name
        string account_number
        string account_name
        decimal amount
        string proof_image_path
        enum status "pending, verified, rejected"
        text admin_notes
        bigint verified_by FK
        timestamp verified_at
        timestamps created_at
    }

    tickets {
        bigint id PK
        bigint booking_id FK
        bigint passenger_id FK
        string ticket_code UK "TKT-XXXXXX"
        string qr_code_path
        enum status "active, used, expired, cancelled"
        timestamp boarded_at
        timestamps created_at
    }
```

---

## 📋 Detail Tabel

### 1. `users` — Pengguna
```sql
CREATE TABLE users (
    id           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(255) NOT NULL,
    email        VARCHAR(255) NOT NULL UNIQUE,
    phone        VARCHAR(20) NULL,
    password     VARCHAR(255) NOT NULL,
    role         ENUM('admin','user') DEFAULT 'user',
    email_verified_at TIMESTAMP NULL,
    remember_token    VARCHAR(100) NULL,
    created_at   TIMESTAMP NULL,
    updated_at   TIMESTAMP NULL
);
```

### 2. `ships` — Kapal
```sql
CREATE TABLE ships (
    id                 BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name               VARCHAR(255) NOT NULL,
    type               VARCHAR(100) NOT NULL DEFAULT 'Ferry',
    capacity_economy   INT UNSIGNED NOT NULL DEFAULT 0,
    capacity_business  INT UNSIGNED NOT NULL DEFAULT 0,
    capacity_vip       INT UNSIGNED NOT NULL DEFAULT 0,
    image_path         VARCHAR(500) NULL,
    description        TEXT NULL,
    is_active          BOOLEAN DEFAULT TRUE,
    created_at         TIMESTAMP NULL,
    updated_at         TIMESTAMP NULL
);
```

### 3. `routes` — Rute
```sql
CREATE TABLE routes (
    id                         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    origin_port                VARCHAR(255) NOT NULL,
    destination_port           VARCHAR(255) NOT NULL,
    origin_code                VARCHAR(10) NOT NULL,
    destination_code           VARCHAR(10) NOT NULL,
    estimated_duration_minutes INT UNSIGNED NOT NULL DEFAULT 0,
    distance_km                DECIMAL(8,2) NULL,
    is_active                  BOOLEAN DEFAULT TRUE,
    created_at                 TIMESTAMP NULL,
    updated_at                 TIMESTAMP NULL,
    UNIQUE KEY unique_route (origin_code, destination_code)
);
```

### 4. `schedules` — Jadwal
```sql
CREATE TABLE schedules (
    id                 BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ship_id            BIGINT UNSIGNED NOT NULL,
    route_id           BIGINT UNSIGNED NOT NULL,
    departure_date     DATE NOT NULL,
    departure_time     TIME NOT NULL,
    arrival_time       TIME NULL,
    price_economy      DECIMAL(12,2) NOT NULL DEFAULT 0,
    price_business     DECIMAL(12,2) NOT NULL DEFAULT 0,
    price_vip          DECIMAL(12,2) NOT NULL DEFAULT 0,
    available_economy  INT UNSIGNED NOT NULL DEFAULT 0,
    available_business INT UNSIGNED NOT NULL DEFAULT 0,
    available_vip      INT UNSIGNED NOT NULL DEFAULT 0,
    status             ENUM('aktif','penuh','dibatalkan') DEFAULT 'aktif',
    created_at         TIMESTAMP NULL,
    updated_at         TIMESTAMP NULL,
    FOREIGN KEY (ship_id) REFERENCES ships(id) ON DELETE CASCADE,
    FOREIGN KEY (route_id) REFERENCES routes(id) ON DELETE CASCADE,
    INDEX idx_departure (departure_date, status)
);
```

### 5. `bookings` — Pemesanan
```sql
CREATE TABLE bookings (
    id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_code     VARCHAR(20) NOT NULL UNIQUE,
    user_id          BIGINT UNSIGNED NOT NULL,
    schedule_id      BIGINT UNSIGNED NOT NULL,
    ticket_class     ENUM('ekonomi','bisnis','vip') NOT NULL DEFAULT 'ekonomi',
    passenger_count  INT UNSIGNED NOT NULL DEFAULT 1,
    subtotal         DECIMAL(12,2) NOT NULL DEFAULT 0,
    service_fee      DECIMAL(12,2) NOT NULL DEFAULT 0,
    total_amount     DECIMAL(12,2) NOT NULL DEFAULT 0,
    status           ENUM('pending','confirmed','cancelled','completed') DEFAULT 'pending',
    expires_at       TIMESTAMP NULL,
    created_at       TIMESTAMP NULL,
    updated_at       TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (schedule_id) REFERENCES schedules(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_user (user_id)
);
```

### 6. `passengers` — Penumpang
```sql
CREATE TABLE passengers (
    id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id    BIGINT UNSIGNED NOT NULL,
    name       VARCHAR(255) NOT NULL,
    nik        VARCHAR(16) NOT NULL,
    phone      VARCHAR(20) NULL,
    type       ENUM('dewasa','anak','bayi') DEFAULT 'dewasa',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### 7. `booking_passengers` — Pivot Pemesanan-Penumpang
```sql
CREATE TABLE booking_passengers (
    id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id    BIGINT UNSIGNED NOT NULL,
    passenger_id  BIGINT UNSIGNED NOT NULL,
    seat_number   VARCHAR(10) NULL,
    created_at    TIMESTAMP NULL,
    updated_at    TIMESTAMP NULL,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    FOREIGN KEY (passenger_id) REFERENCES passengers(id) ON DELETE CASCADE
);
```

### 8. `payments` — Pembayaran
```sql
CREATE TABLE payments (
    id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id       BIGINT UNSIGNED NOT NULL UNIQUE,
    method           ENUM('bank_transfer','ewallet','qris') NOT NULL,
    bank_name        VARCHAR(100) NULL,
    account_number   VARCHAR(50) NULL,
    account_name     VARCHAR(255) NULL,
    amount           DECIMAL(12,2) NOT NULL,
    proof_image_path VARCHAR(500) NULL,
    status           ENUM('pending','verified','rejected') DEFAULT 'pending',
    admin_notes      TEXT NULL,
    verified_by      BIGINT UNSIGNED NULL,
    verified_at      TIMESTAMP NULL,
    created_at       TIMESTAMP NULL,
    updated_at       TIMESTAMP NULL,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    FOREIGN KEY (verified_by) REFERENCES users(id) ON DELETE SET NULL
);
```

### 9. `tickets` — Tiket
```sql
CREATE TABLE tickets (
    id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id    BIGINT UNSIGNED NOT NULL,
    passenger_id  BIGINT UNSIGNED NOT NULL,
    ticket_code   VARCHAR(20) NOT NULL UNIQUE,
    qr_code_path  VARCHAR(500) NULL,
    status        ENUM('active','used','expired','cancelled') DEFAULT 'active',
    boarded_at    TIMESTAMP NULL,
    created_at    TIMESTAMP NULL,
    updated_at    TIMESTAMP NULL,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    FOREIGN KEY (passenger_id) REFERENCES passengers(id) ON DELETE CASCADE
);
```

---

## 🌱 Seed Data

### Admin Default
```
Email: admin@ptsumekar.id
Password: password
Role: admin
```

### Sample Kapal
| Nama | Tipe | Kapasitas (E/B/V) |
|------|------|-------------------|
| KM Sabuk Nusantara 92 | Ferry | 200 / 50 / 20 |
| KM Sangke Palang | Ferry | 150 / 40 / 15 |
| SB Bahari Express | Speedboat | 80 / 20 / 0 |

### Sample Rute
| Asal | Tujuan | Kode | Durasi |
|------|--------|------|--------|
| Sumenep | Kangean | SMP→KGN | 6 jam |
| Sumenep | Sapeken | SMP→SPK | 8 jam |
| Sumenep | Bali | SMP→DPS | 12 jam |
| Sumenep | Surabaya | SMP→SUB | 4 jam |
| Kangean | Sapeken | KGN→SPK | 3 jam |

### Sample Harga
| Rute | Ekonomi | Bisnis | VIP |
|------|---------|--------|-----|
| SMP→KGN | Rp 90.000 | Rp 150.000 | Rp 250.000 |
| SMP→SPK | Rp 100.000 | Rp 175.000 | Rp 300.000 |
| SMP→DPS | Rp 150.000 | Rp 250.000 | Rp 400.000 |
| SMP→SUB | Rp 110.000 | Rp 200.000 | Rp 350.000 |
