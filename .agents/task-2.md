# SPEC / PROMPT — Web Company Profile (Fullstack)

## Informasi Umum

Perusahaan: PT Solusi Net Nusantara  
Jenis Aplikasi: Web Company Profile  
Tujuan: Media informasi resmi, profesional, dan interaktif

Stack Teknologi:

- Backend: Laravel (MVC)
- Frontend: Blade + Tailwind CSS
- Auth: Laravel Breeze
- Database: MySQL / MariaDB
- Alert: SweetAlert2

UI Concept:

- Light mode
- Warna utama: Merah
- Style: Modern, simple, elegant, profesional
- Glassmorphism + nuansa shadcn
- Responsive (mobile, tablet, desktop)
- Animasi ringan (tidak memperlambat halaman)

---

## Role & Hak Akses

### ADMIN

- Login ke dashboard admin
- CRUD layanan / produk
- CRUD galeri perusahaan
- Melihat dan mengelola pengajuan langganan user

### USER

- Register & login
- Melihat daftar layanan
- Memilih layanan
- Mengajukan langganan layanan

---

## Halaman Website

### Publik / User

- Homepage (hero, about, layanan, CTA)
- Profil Perusahaan
- Layanan / Produk
- Galeri Perusahaan
- Kontak
- Login
- Register

### Admin

- Dashboard Admin
- Manajemen Layanan (CRUD)
- Manajemen Galeri (CRUD)
- Data Langganan User

---

## Database Schema

### users

```sql
CREATE TABLE users (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255),
  email VARCHAR(255) UNIQUE,
  password VARCHAR(255),
  role ENUM('admin','user'),
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);
```

### services

```sql
CREATE TABLE services (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255),
  slug VARCHAR(255),
  description TEXT,
  icon VARCHAR(255),
  image VARCHAR(255),
  price DECIMAL(12,2) NULL,
  is_active BOOLEAN DEFAULT 1,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);
```

### galleries

```sql
CREATE TABLE galleries (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255),
  image VARCHAR(255),
  description TEXT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);
```

### subscriptions

```sql
CREATE TABLE subscriptions (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT,
  service_id BIGINT,
  notes TEXT NULL,
  status ENUM('pending','approved','rejected') DEFAULT 'pending',
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);
```

---

## Model Laravel

- User
- Service
- Gallery
- Subscription

Relasi:

- User hasMany Subscription
- Service hasMany Subscription
- Subscription belongsTo User
- Subscription belongsTo Service

---

## Controller Structure

Admin:

- Admin/DashboardController
- Admin/ServiceController
- Admin/GalleryController
- Admin/SubscriptionController

User:

- User/DashboardController
- User/SubscriptionController

---

## CRUD Requirements

### Layanan (Admin)

- Tambah, edit, hapus layanan
- Upload image & icon
- Validasi server-side
- Slug otomatis
- SweetAlert konfirmasi delete

### Galeri (Admin)

- Upload & preview gambar
- Delete dengan SweetAlert
- File storage terhapus saat delete

### Langganan (User)

Flow:

1. User login
2. Pilih layanan
3. Ajukan langganan
4. Status default: pending

---

## Routing

Public:

- /
- /profil
- /layanan
- /galeri
- /kontak

Auth:

- /login
- /register

Admin (auth + role:admin):

- /admin/dashboard
- /admin/services
- /admin/galleries
- /admin/subscriptions

User (auth + role:user):

- /user/dashboard
- /user/subscribe/{service}

---

## JavaScript & Library

- SweetAlert2 (alert & konfirmasi)
- Alpine.js (opsional, ringan)
- Icon: Heroicons / Lucide

---

## Acceptance Criteria

- CRUD admin stabil tanpa error
- User bisa login & ajukan langganan
- Dashboard konsisten & responsif
- SweetAlert muncul pada aksi penting
- UI modern, profesional, dan ringan
- Kode production-ready dan best practices
