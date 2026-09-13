# Personal Developer Portfolio & Digital Projects Showcase
### M. Rakha Mughits Wijaya — Full-Stack Web Developer & Digital Technology Professional

Website portofolio dan Content Management System (CMS) profesional yang dibangun menggunakan **Laravel 11**, **Tailwind CSS**, **Alpine.js**, dan **Blade Components** sesuai dengan spesifikasi blueprint resmi.

---

## 🚀 Tech Stack

| Layer | Teknologi | Fungsi |
|---|---|---|
| **Backend** | Laravel 11 / PHP 8.3+ | Arsitektur MVC, routing, Eloquent ORM, form validation, policies |
| **Frontend** | Blade + Tailwind CSS + Alpine.js | UI Dark Premium, komponen modular, interaksi reaktif |
| **Database** | SQLite (Dev) / MySQL (Prod) | Data proyek, kategori, teknologi, pesan masuk, dll. |
| **Auth** | Laravel Breeze | Keamanan otentikasi login admin & middleware protektif |
| **Build Tool** | Vite + PostCSS | Kompilasi aset CSS/JS super cepat |
| **Version Control** | Git | Kontrol versi & deployment tracking |

---

## 🎨 Konsep Visual (Dark Premium)
- **Background Utama**: `#0A0A0A`
- **Surface & Cards**: `#111111` & `#161618`
- **Text**: Primary `#FFFFFF`, Secondary `#A0A0A0` / `#94A3B8`
- **Accent**: `#7E3FA2` / `#9333EA` / `#A855F7`
- **Gaya Desain**: Tipografi bersih (*Plus Jakarta Sans*), whitespace seimbang, glassmorphism halus, ambient glow neon, transisi halus tanpa efek berlebihan.

---

## 📁 9 Showcase Proyek Digital (Pre-seeded & Database Managed)

Semua proyek dikelola melalui basis data dan dapat diedit/ditambah melalui Admin CMS:
1. **BeritaBandungRaya.com** — Portal berita digital regional Bandung Raya.
2. **Ekbisindo.com** — Media informasi ekonomi dan pasar bisnis nasional.
3. **JurnalIndonesiaUpdate.com** — Saluran update isu kebijakan publik & regulasi.
4. **LiputanBandung.com** — Portal gaya hidup kota, seni budaya, dan galeri visual.
5. **DestinasiBandung.co.id** — Direktori pariwisata, kuliner, dan perhotelan Jawa Barat.
6. **Inspira.tv** — Ekosistem penyiaran televisi interaktif & streaming video online.
7. **Sentragaruda.id** — Portal korporat resmi Sentra Garuda & profil layanan.
8. **Petikhasil.id** — Platform agritech rantai pasok komoditas pertanian lokal.
9. **System-Sentragaruda.id** — Dashboard enterprise internal & alur operasional terintegrasi.

---

## 🔑 Kredensial Administrator Awal (CMS)

Setelah menjalankan database seeder:
- **URL Login Admin**: `http://localhost:8000/login`
- **Dashboard CMS**: `http://localhost:8000/admin`
- **Email**: `admin@rakhawijaya.dev`
- **Password**: `Password123!`

*(Catatan: Segera perbarui password admin setelah login pertama melalui halaman Profile).*

---

## 💻 Panduan Menjalankan di Lokal

### Prasyarat:
- PHP 8.3+ (ekstensi `pdo_sqlite` / `pdo_mysql`, `mbstring`, `openssl`, `curl`, `gd` aktif)
- Composer 2.x
- Node.js v20+ & NPM

### Langkah Instalasi:

1. **Clone / Buka Direktori Project**:
   ```bash
   cd rakha-portfolio
   ```

2. **Setup Dependencies**:
   ```bash
   composer install
   npm install
   ```

3. **Setup Environment**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Jalankan Migrasi & Database Seeder**:
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Hubungkan Storage Symlink**:
   ```bash
   php artisan storage:link
   ```

6. **Build Aset Frontend**:
   ```bash
   npm run build
   # atau untuk mode live reload saat development:
   npm run dev
   ```

7. **Jalankan Server Lokal**:
   ```bash
   php artisan serve
   ```
   Buka di browser: [http://localhost:8000](http://localhost:8000)

---

## 🧪 Pengujian Otomatis (Automated Tests)

Jalankan test suite lengkap untuk memverifikasi seluruh fungsionalitas rute, otentikasi, form kontak, dan CMS:
```bash
php artisan test
```

---

## 🌐 Checklist Deployment Produksi (Hosting / VPS)

- [x] Konfigurasi `.env` production:
  - Ubah `APP_ENV=production`
  - Ubah `APP_DEBUG=false`
  - Set `APP_URL=https://nama-domain-anda.com`
  - Konfigurasi kredensial MySQL (`DB_CONNECTION=mysql`, `DB_HOST`, `DB_DATABASE`, dll.)
- [x] Jalankan `php artisan migrate --force` di server.
- [x] Jalankan `php artisan storage:link` untuk symlink upload gambar.
- [x] Jalankan `npm run build` sebelum rilis ke server.
- [x] Jalankan cache optimasi Laravel:
  ```bash
  php artisan config:cache
  php artisan route:cache
  php artisan view:cache
  ```
- [x] SEO telah siap: Title dinamis, OpenGraph, `robots.txt`, dan `sitemap.xml` dinamis di `/sitemap.xml`.
