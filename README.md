# 🏦 BPR Kerta Raharja — Website Corporate

Website resmi **PT. BPR Kerta Raharja (Perseroda)** — BPR milik Pemerintah Daerah Kabupaten Bandung.

Dibangun dengan **Laravel 12**, **Filament v3 (Admin Panel)**, **Tailwind CSS 3**, dan **Alpine.js**.

---

## 🚀 Cara Setup untuk Developer Baru

Ikuti langkah-langkah berikut setelah clone repositori:

### 1. Install Dependencies

```bash
composer install
npm install
```

### 2. Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Setup Database (SQLite — Tanpa MySQL!)

```bash
# Buat file database SQLite kosong (jika belum ada)
touch database/database.sqlite

# Jalankan migrasi
php artisan migrate

# (Opsional) Isi data awal
php artisan db:seed
```

> **💡 Kenapa SQLite?**  
> Biar temen kamu bisa langsung develop tanpa perlu install MySQL. File database ada di `database/database.sqlite`.  
> Kalau mau pake MySQL, tinggal ubah `DB_CONNECTION=mysql` di `.env` dan isi `DB_HOST`, `DB_PORT`, `DB_DATABASE`, dll.

### 4. Build Frontend Assets

```bash
npm run build
# atau untuk hot-reload saat development:
npm run dev
```

### 5. Jalankan Server

```bash
php artisan serve
# Akses: http://localhost:8000
# Admin Panel: http://localhost:8000/admin
```

Atau pakai **Laragon** → akses `http://pbr-company-web.test`

---

## 📁 Struktur Database

Semua struktur tabel sudah diatur via **migration files** di `database/migrations/`. Cukup jalankan `php artisan migrate` dan semua tabel akan terbuat otomatis.

### Tabel yang tersedia:
| Tabel | Keterangan |
|---|---|
| `news` | Berita & artikel |
| `products` | Produk (Pinjaman & Simpanan) |
| `promotions` | Promo produk |
| `banners` | Banner halaman utama |
| `branches` | Kantor cabang |
| `publication_reports` | Laporan publikasi |
| `e_forms` | Form pengajuan rekening online |
| `media` | Lampiran file (KTP, selfie, dll) |
| `board_members` | Pengurus (Komisaris & Direksi) |
| `categories` | Kategori berita |
| `services` | Layanan |
| `company_profiles` | Profil perusahaan |
| `contact_messages` | Pesan kontak |
| `settings` | Pengaturan dinamis |
| `users`, `permissions`, `roles` | Auth & Role management |

---

## 🛠️ Perintah Penting

| Perintah | Fungsi |
|---|---|
| `php artisan serve` | Jalankan server (port 8000) |
| `npm run dev` | Hot-reload frontend (Vite) |
| `npm run build` | Build production assets |
| `php artisan migrate` | Jalankan migrasi database |
| `php artisan migrate:fresh` | Reset database + migrasi ulang |
| `php artisan db:seed` | Isi data awal (seeder) |
| `php artisan cache:clear` | Bersihkan cache |
| `php artisan key:generate` | Generate APP_KEY |

---

## 👥 Cara Kolaborasi

1. **Push perubahan kamu** ke GitHub
2. **Temen clone repositori**: `git clone <url-repo>`
3. **Ikuti langkah 1-5** di atas
4. **Mulai ngoding** bersama!

> Pastikan file `.env` **tidak ikut ter-push** (sudah di `.gitignore`).  
> File `.env.example` yang jadi template untuk semua orang.

---

## 🔐 Environment Variables

Semua konfigurasi ada di file `.env`. Template lengkap ada di `.env.example`.

Variabel penting:
| Variable | Default | Keterangan |
|---|---|---|
| `APP_NAME` | BPR Kerta Raharja | Nama aplikasi |
| `APP_ENV` | local | Environment |
| `APP_DEBUG` | true | Debug mode |
| `APP_URL` | http://localhost:8000 | URL aplikasi |
| `DB_CONNECTION` | sqlite | Database driver |
| `CACHE_STORE` | file | Cache driver |
| `SESSION_DRIVER` | file | Session driver |
