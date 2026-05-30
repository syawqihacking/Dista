# 🎨 Design System - PT Sumekar

## Konsep Redesain

Template asli menggunakan tema **merah tua flat** yang terlihat basic. Redesain ini menerapkan:

- **Ocean Dark Premium** — gradien navy-to-blue yang elegan
- **Glassmorphism** — efek kaca transparan pada card dan form
- **Micro-animations** — transisi halus di setiap interaksi
- **Modern Typography** — Inter/Poppins dengan hierarki yang jelas

---

## 🎨 Color Palette

### Primary Colors
```css
:root {
    /* === OCEAN DARK PREMIUM === */
    --navy-900:     #0A1628;     /* Background utama, sidebar admin */
    --navy-800:     #111D35;     /* Card dark, hover states */
    --navy-700:     #1B3A5C;     /* Hero gradient end */
    
    /* === ACCENT BLUES === */
    --ocean-500:    #2563EB;     /* Primary action, CTA buttons */
    --ocean-400:    #3B82F6;     /* Links, hover state */
    --ocean-300:    #60A5FA;     /* Highlights, badges */
    --ocean-100:    #DBEAFE;     /* Light backgrounds */
    --ocean-50:     #EFF6FF;     /* Subtle backgrounds */
    
    /* === ACCENT WARM (dari identitas Sumekar) === */
    --coral-500:    #EF4444;     /* Danger, cancel */
    --amber-500:    #F59E0B;     /* Warning, pending */
    --emerald-500:  #10B981;     /* Success, confirmed */
    --purple-500:   #8B5CF6;     /* VIP, premium features */
    
    /* === NEUTRALS === */
    --slate-900:    #0F172A;
    --slate-700:    #334155;
    --slate-500:    #64748B;
    --slate-300:    #CBD5E1;
    --slate-100:    #F1F5F9;
    --white:        #FFFFFF;
    
    /* === GRADIENTS === */
    --gradient-hero:     linear-gradient(135deg, #0A1628 0%, #1B3A5C 50%, #0F2847 100%);
    --gradient-card:     linear-gradient(135deg, #1E3A5F 0%, #2563EB 100%);
    --gradient-cta:      linear-gradient(135deg, #2563EB 0%, #3B82F6 100%);
    --gradient-success:  linear-gradient(135deg, #059669 0%, #10B981 100%);
    --gradient-sidebar:  linear-gradient(180deg, #0A1628 0%, #111D35 100%);
    
    /* === GLASSMORPHISM === */
    --glass-bg:     rgba(255, 255, 255, 0.08);
    --glass-border: rgba(255, 255, 255, 0.15);
    --glass-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
}
```

### Perbandingan Warna Lama vs Baru

| Elemen | Lama (Template) | Baru (Redesain) |
|--------|-----------------|------------------|
| Primary | `#8B0000` (Merah Tua) | `#2563EB` (Ocean Blue) |
| Background | `#FFFFFF` (Putih flat) | `#0A1628` (Navy Deep) |
| Accent | `#5C0000` (Merah Gelap) | `#3B82F6` (Blue Bright) |
| Card BG | `#FCEAEA` (Pink Muda) | `rgba(255,255,255,0.08)` (Glass) |
| Text | `#333333` (Hitam) | `#F1F5F9` (Light Slate) |

---

## 📝 Typography

```css
/* Google Fonts Import */
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap');

/* Heading - Outfit (bold, impactful) */
--font-heading: 'Outfit', sans-serif;

/* Body - Inter (clean, readable) */
--font-body: 'Inter', sans-serif;

/* Type Scale */
--text-xs:   0.75rem;    /* 12px - labels, captions */
--text-sm:   0.875rem;   /* 14px - secondary text */
--text-base: 1rem;       /* 16px - body text */
--text-lg:   1.125rem;   /* 18px - subheadings */
--text-xl:   1.25rem;    /* 20px - card titles */
--text-2xl:  1.5rem;     /* 24px - section titles */
--text-3xl:  1.875rem;   /* 30px - page titles */
--text-4xl:  2.25rem;    /* 36px - hero subtitle */
--text-5xl:  3rem;       /* 48px - hero title */
--text-6xl:  3.75rem;    /* 60px - hero title desktop */
```

---

## 🧩 Komponen UI

### Buttons
```css
/* Primary CTA */
.btn-primary {
    background: var(--gradient-cta);
    color: white;
    padding: 14px 32px;
    border-radius: 12px;
    font-weight: 600;
    box-shadow: 0 4px 20px rgba(37, 99, 235, 0.4);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(37, 99, 235, 0.6);
}

/* Secondary / Ghost */
.btn-ghost {
    background: transparent;
    color: white;
    border: 1.5px solid rgba(255,255,255,0.3);
    border-radius: 12px;
    backdrop-filter: blur(10px);
}
.btn-ghost:hover {
    background: rgba(255,255,255,0.1);
    border-color: rgba(255,255,255,0.5);
}
```

### Glassmorphism Card
```css
.glass-card {
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    border-radius: 20px;
    padding: 32px;
    backdrop-filter: blur(20px);
    box-shadow: var(--glass-shadow);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.glass-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.4);
}
```

### Input Fields
```css
.form-input {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 12px;
    padding: 14px 18px;
    color: white;
    font-size: var(--text-base);
    transition: all 0.3s ease;
}
.form-input:focus {
    border-color: var(--ocean-500);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
    outline: none;
}
```

---

## 🌊 Animasi & Micro-interactions

```css
/* Fade-in saat scroll */
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* Wave background animation */
@keyframes wave {
    0%   { d: path('M0,200 Q400,100 800,200 T1600,200 V400 H0 Z'); }
    50%  { d: path('M0,200 Q400,250 800,150 T1600,200 V400 H0 Z'); }
    100% { d: path('M0,200 Q400,100 800,200 T1600,200 V400 H0 Z'); }
}

/* Shimmer loading */
@keyframes shimmer {
    0%   { background-position: -200% 0; }
    100% { background-position: 200% 0; }
}

/* Pulse for notifications */
@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50%      { transform: scale(1.05); }
}

/* Hover: semua kartu & tombol */
.transition-smooth {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
```

---

## 📐 Spacing & Layout

```css
/* Spacing Scale */
--space-1:  0.25rem;   /* 4px */
--space-2:  0.5rem;    /* 8px */
--space-3:  0.75rem;   /* 12px */
--space-4:  1rem;      /* 16px */
--space-5:  1.25rem;   /* 20px */
--space-6:  1.5rem;    /* 24px */
--space-8:  2rem;      /* 32px */
--space-10: 2.5rem;    /* 40px */
--space-12: 3rem;      /* 48px */
--space-16: 4rem;      /* 64px */
--space-20: 5rem;      /* 80px */

/* Container */
--container-sm: 640px;
--container-md: 768px;
--container-lg: 1024px;
--container-xl: 1280px;

/* Border Radius */
--radius-sm:   8px;
--radius-md:   12px;
--radius-lg:   16px;
--radius-xl:   20px;
--radius-2xl:  24px;
--radius-full: 9999px;
```

---

## 🖼️ Iconography

Gunakan **Lucide Icons** (bundle ringan, konsisten):

```html
<!-- CDN -->
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

<!-- Contoh penggunaan -->
<i data-lucide="ship"></i>      <!-- Kapal -->
<i data-lucide="anchor"></i>    <!-- Pelabuhan -->
<i data-lucide="ticket"></i>    <!-- Tiket -->
<i data-lucide="calendar"></i>  <!-- Jadwal -->
<i data-lucide="users"></i>     <!-- Penumpang -->
<i data-lucide="credit-card"></i> <!-- Pembayaran -->
```

---

## 📱 Breakpoints

```css
/* Mobile First Approach */
/* Default: Mobile (< 640px) */
@media (min-width: 640px)  { /* sm: Tablet portrait */ }
@media (min-width: 768px)  { /* md: Tablet landscape */ }
@media (min-width: 1024px) { /* lg: Desktop */ }
@media (min-width: 1280px) { /* xl: Large desktop */ }
```
