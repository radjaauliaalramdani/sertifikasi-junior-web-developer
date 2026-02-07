# SPEC / PROMPT — Web Company Profile

**Client:** PT Solusi Net Nusantara  
**Stack:** Laravel (Blade), Tailwind CSS  
**Style:** Modern, simple, elegant, profesional  
**Theme:** Light mode + **merah** sebagai warna utama  
**UI Flavor:** Glassmorphism + nuansa shadcn (clean cards, subtle borders, soft shadow)  
**Responsive:** Mobile / Tablet / Desktop  
**Animation:** Halus, ringan, tidak memperlambat halaman (prefer CSS/utility, minimal JS)

---

## 1) Tujuan Aplikasi

Membangun aplikasi web Company Profile sebagai media informasi resmi perusahaan:

- Menampilkan profil perusahaan, layanan, galeri, dan informasi kontak
- Menyediakan sarana komunikasi (CTA ke WhatsApp/email + form kontak)
- Menyediakan autentikasi dasar (Login & Register) untuk demo profesionalisme

---

## 2) Ruang Lingkup Halaman (Minimum)

Wajib tersedia halaman/fitur berikut:

### A. Layout Umum

- **Navbar**: logo + menu + CTA (Hubungi Kami)
- **Footer**: ringkasan, alamat, kontak, sosial media, quick links, copyright

### B. Halaman

1. **Homepage**
    - Hero section (headline + subheadline + CTA)
    - About singkat perusahaan
    - Layanan unggulan (cards)
    - Produk/Jenis Layanan highlight
    - Testimoni / angka pencapaian (opsional tapi disarankan)
    - CTA “Konsultasi Gratis” / “Minta Penawaran”
2. **Halaman Profil Perusahaan**
    - Tentang perusahaan (visi, misi, nilai)
    - Timeline / sejarah singkat (opsional)
    - Struktur tim (opsional)
3. **Halaman Produk / Jenis Layanan**
    - Minimal memuat:
        - Internet Broadband
        - Instalasi Jaringan
        - Maintenance & Support
    - Detail per layanan: deskripsi, benefit, SLA/garansi (jika perlu), CTA
4. **Halaman Galeri Perusahaan**
    - Grid galeri + lightbox modal (ringan)
    - Kategori filter (opsional)
5. **Halaman Kontak**
    - Informasi: alamat, email, telepon, jam operasional
    - Form kontak (nama, email, subjek, pesan)
    - Map embed (opsional)
6. **Halaman Login**
7. **Halaman Register**

---

## 3) UX / UI Requirements

### Prinsip Desain

- Visual konsisten, tidak monoton: gunakan variasi layout (grid, split section, card list, feature columns)
- Dominan **light mode** (putih/abu terang), aksen **merah** untuk highlight/CTA
- Glassmorphism: gunakan card dengan `backdrop-blur`, border halus, transparansi rendah
- “Shadcn-like”: radius besar, typography rapi, spacing lega, hover/focus state jelas

### Motion/Animation (Ringan)

- Gunakan animasi halus untuk:
    - Navbar muncul/scroll shadow
    - Hover card (lift + shadow)
    - Section reveal (prefer CSS + intersection observer minimal / atau pure CSS sederhana)
- Hindari library animasi berat; kalau perlu gunakan vanilla JS kecil.
- Wajib menjaga performa: tidak ada animasi yang memblok render.

---

## 4) Teknologi & Best Practices

### Laravel

- Gunakan Blade layout + partial components:
    - `resources/views/layouts/app.blade.php`
    - `resources/views/components/*` atau `partials/*`
- Gunakan routes rapi:
    - `routes/web.php`
- Gunakan controller per modul:
    - `HomeController`, `ProfileController`, `ServiceController`, `GalleryController`, `ContactController`
- Autentikasi:
    - Disarankan pakai **Laravel Breeze** (Blade + Tailwind) untuk login/register
    - Pastikan validasi server-side untuk register & form kontak

### Tailwind

- Gunakan Tailwind utilities + custom token di `tailwind.config.js`
- Gunakan komponen UI reusable: button, card, badge, input, navbar, footer, modal
- Gunakan `@layer base/components/utilities` untuk style global yang konsisten

### Performance

- Optimasi image: gunakan `loading="lazy"` + ukuran wajar
- Hindari JS berlebihan; gunakan Alpine.js hanya jika perlu (opsional)
- Minimalkan DOM & efek blur berlebihan (glassmorphism secukupnya)

---

## 5) Struktur Navigasi

Menu Navbar (minimum):

- Beranda
- Profil
- Layanan
- Galeri
- Kontak
- Login (jika belum auth)
- Dashboard/Account (jika auth) — minimal placeholder

Footer quick links sama dengan navbar + informasi perusahaan.

---

## 6) Konten Minimal yang Harus Ada

### Data Perusahaan (boleh dummy tapi realistis)

- Nama: PT Solusi Net Nusantara
- Tagline: “Koneksi Andal untuk Bisnis yang Tumbuh”
- Deskripsi: perusahaan jasa layanan internet & jaringan
- Layanan:
    1. Internet Broadband (rumah/bisnis)
    2. Instalasi jaringan (LAN, fiber, router, AP)
    3. Maintenance & Support (monitoring, troubleshooting)
- Kontak:
    - Email: info@solusinetnusantara.co.id (dummy)
    - Telp/WA: +62 8xx-xxxx-xxxx (dummy)
    - Alamat: (dummy)
    - Jam operasional: Senin–Jumat 09:00–17:00

---

## 7) Branding Tokens (Wajib)

**Primary (Merah):**

- Gunakan variasi merah untuk button/links: `red-600` / `red-700` untuk hover
  **Neutral:**
- Background: putih / abu terang (`zinc-50`, `white`)
- Text: `zinc-900` dan `zinc-600`
  **Glass Card:**
- Background: putih transparan (`bg-white/60` atau `bg-white/70`)
- Border: `border-white/40` atau `border-zinc-200/60`
- Blur: `backdrop-blur-xl` secukupnya

---

## 8) Komponen UI yang Wajib Dibuat (Reusable)

1. `Button` (variants: primary, outline, ghost)
2. `Card` (glass + normal)
3. `Navbar` (sticky, responsive, mobile menu)
4. `Footer`
5. `SectionHeader` (judul + deskripsi + optional badge)
6. `ServiceCard`
7. `GalleryModal/Lightbox` (ringan)
8. Form components: input, textarea, error state

---

## 9) Routing Minimum (Contoh)

- `/` Beranda
- `/profil` Profil perusahaan
- `/layanan` Produk/Jenis layanan
- `/galeri` Galeri
- `/kontak` Kontak
- `/login` Login
- `/register` Register

Opsional:

- `/layanan/{slug}` detail layanan
- `/dashboard` placeholder untuk user yang login

---

## 10) Output yang Diharapkan (Deliverables)

1. Source code Laravel + Tailwind siap jalan (production ready)
2. Struktur folder rapi + komponen reusable
3. UI responsif di mobile/tablet/desktop
4. Implementasi animasi halus dan ringan
5. Validasi form login/register + form kontak
6. Konsistensi branding light + merah

---

## 11) Acceptance Criteria

Checklist wajib:

- [ ] Navbar + Footer tampil di semua halaman publik
- [ ] Homepage punya hero + about + layanan + CTA
- [ ] Profil, Layanan, Galeri, Kontak terpisah dan informatif
- [ ] Login & Register berfungsi (Breeze atau setara)
- [ ] Desain modern, glassmorphism, tidak monoton, konsisten
- [ ] Responsif (mobile/tablet/desktop)
- [ ] Animasi ada tapi ringan (tidak lag)
- [ ] Kode rapi, reusable components, best practices

---

## 12) Instruksi Untuk AI / Developer (Eksekusi)

Bangun aplikasi sesuai spesifikasi ini:

- Fokus pada UI/UX profesional dan clean
- Implementasi berbasis Blade + Tailwind
- Gunakan komponen reusable untuk menghindari duplikasi
- Gunakan warna merah sebagai accent utama, tema light dominan
- Pastikan performa baik dan aksesibilitas dasar (focus ring, aria label untuk tombol menu)
- Hasil akhir harus terlihat siap dipakai sebagai company profile real

**Catatan:** Hindari penggunaan library UI berat; jika butuh interaksi kecil, gunakan Alpine.js minimal.
