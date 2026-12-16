# Panduan Proyek — Website Corporate BPR Kerta Raharja

Sistem web **Corporate Banking** untuk **PT. BPR Kerta Raharja (Perseroda)** — BPR milik Pemerintah Daerah Kabupaten Bandung. Dibangun dengan **Laravel 12**, **Filament v3**, **Tailwind CSS 3**, dan **Alpine.js**.

---

## 1. Perintah Penting

| Perintah | Keterangan |
|---|---|
| `php artisan serve` | Jalankan server backend (port 8000) |
| `npm run dev` | Jalankan Vite dev server (hot-reload frontend) |
| `npm run build` | Build production assets |
| `php artisan test` | Jalankan semua test |
| `php artisan migrate` | Jalankan migrasi database |
| `php artisan cache:clear` | Bersihkan cache aplikasi |
| `composer run dev` | Jalankan server + queue + logs + Vite bersamaan |
| Akses Laragon | `http://pbr-company-web.test` (jika Apache aktif) |

---

## 2. Arsitektur Aplikasi

```
CLI Request (Artisan)
     │
     ▼
Controller (Web) ──► Service ──► Model ──► Database
     │                                 ▲
     ▼                                 │
  Blade View ←── ViewServiceProvider───┘
     │                      │
     ▼                      ▼
  Layout (app.blade.php)   SettingService
  Header + Footer          (settings DB + config/bank.php fallback)
```

### Service-Model-Controller Pattern

- **`app/Models/`** — Definisi database, relasi, scope (mis. `scopeActive`), casting.
- **`app/Services/`** — Business logic & query database dengan `Cache::remember`. Controller **tidak boleh** mengandung logika bisnis.
- **`app/Http/Controllers/Web/`** — Controller publik yang memanggil Service dan mengembalikan view Blade.
- **`app/Filament/Resources/`** — Admin panel CMS (CRUD), digenerate otomatis.
- **`app/Enums/`** — Referensi status data statis (PHP 8.4 backed enums).
- **`app/Support/`** — Helper class untuk formatting (rupiah, tanggal, telepon, menu).
- **`app/Traits/`** — Trait yang digunakan bersama antarmodel (`HasImage`, `HasSeo`, `HasStatus`).
- **`app/Observers/`** — Observer untuk cache invalidation & cleanup file saat create/update/delete.

### ViewServiceProvider

Mengirim data `$company` (legal_name, short_name, phone, email, address, social, navigation) ke header & footer. Sumber: `SettingService` (DB `settings` table) dengan fallback ke `config/bank.php`.

---

## 3. Stack & Dependencies

### Backend (Composer)
| Package | Versi | Kegunaan |
|---|---|---|
| `laravel/framework` | ^12.0 | Core framework |
| `filament/filament` | ^3.2 | Admin panel CMS |
| `spatie/laravel-permission` | ^8.3 | Role & permission admin |
| `spatie/laravel-activitylog` | ^4.12 | Audit trail aktivitas |
| `spatie/laravel-sluggable` | ^4.0 | URL slug otomatis |
| `intervention/image` | ^4.2 | Image manipulation |
| `blade-ui-kit/blade-heroicons` | ^2.7 | Heroicons SVG components |
| `laravel/breeze` | ^2.4 | Scaffolding auth (dev) |

### Frontend (npm)
| Package | Kegunaan |
|---|---|
| `tailwindcss` ^3.1 | Utility CSS framework |
| `@tailwindcss/forms` | Form styling plugin |
| `alpinejs` ^3.4 | Interaktivitas client-side |
| `vite` ^7.0 | Build tool & hot-reload |
| `axios` ^1.11 | HTTP client |
| `laravel-vite-plugin` | Integrasi Vite + Laravel |

---

## 4. Model & Relasi Database

### `User` — `users`
- `name`, `email`, `password`
- Auth standar Laravel, tanpa relasi ke model bisnis (kecuali `News.author`)

### `News` — `news`
- `title`, `slug`, `excerpt`, `content`, `image_path`, `published_at`, `is_active`, `user_id`
- **Relasi:** `belongsTo(User, 'user_id')` — author
- **Traits:** `HasImage`, `HasSeo`, `HasSlug`, `HasStatus`
- **Observer:** `NewsObserver` — cache invalidation `news.latest`

### `Product` — `products`
- `type` (enum: `loan`/`saving`), `name`, `slug`, `description`, `features`, `requirements`, `terms`, `image_path`, `is_active`
- **Traits:** `HasImage`, `HasSeo`, `HasSlug`, `HasStatus`
- **Observer:** `ProductObserver` — cache invalidation `products.loans` & `products.savings`

### `Promotion` — `promotions`
- `title`, `slug`, `description`, `image_path`, `start_date`, `end_date`, `is_active`
- **Traits:** `HasImage`, `HasSeo`, `HasSlug`, `HasStatus`
- **Observer:** `PromotionObserver` — cache invalidation `promotions.active`

### `Banner` — `banners`
- `title`, `subtitle`, `image_path`, `link_url`, `position` (enum: hero/sidebar/footer), `sort_order`, `is_active`
- **Traits:** `HasImage`, `HasStatus`
- **Observer:** `BannerObserver` — cache invalidation `banners.hero`

### `Branch` — `branches`
- `name`, `type`, `address`, `phone`, `email`, `map_url`
- **Observer:** `BranchObserver` — cache invalidation `branches.all`

### `ContactMessage` — `contact_messages`
- `name`, `email`, `phone`, `subject`, `message`, `is_read`

### `EForm` — `e_forms`
- `type` (enum: loan/saving), `product_id`, `branch_id`, `full_name`, `nik`, `phone`, `email`, `address`, `occupation`, `status` (enum: pending/approved/rejected), `terms_accepted`
- Field tambahan data pribadi: `kewarganegaraan`, `jenis_identitas`, `tanggal_lahir`, `tempat_lahir`, `nama_ibu_kandung`, `jenis_kelamin`, `pendidikan_terakhir`, `agama`, `status_perkawinan`
- Field tambahan kontak: `provinsi`, `kota`, `kecamatan`, `kelurahan`, `kode_pos`, `status_tempat_tinggal`
- Field tambahan pekerjaan: `bidang_pekerjaan`, `jabatan`, `penghasilan_per_bulan`, `sumber_penghasilan`, `tahun_mulai_kerja`, `nama_perusahaan`, `alamat_perusahaan`, `provinsi_perusahaan`, `kota_perusahaan`, `kecamatan_perusahaan`, `kelurahan_perusahaan`, `kode_pos_perusahaan`
- **Relasi:** `belongsTo(Product)`, `belongsTo(Branch)`, `morphMany(Media, 'mediable')`

### `PublicationReport` — `publication_reports`
- `title`, `year`, `period`, `pdf_path`, `published_at`
- **Observer:** `PublicationReportObserver` — cache invalidation `reports.grouped`, file cleanup

### `Setting` — `settings`
- `key`, `value` (key-value store untuk konfigurasi dinamis)
- **Observer:** `SettingObserver` — cache invalidation `company_settings`

---

## 5. Enums (PHP 8.4 Backed Enums)

| Enum | Values | Method |
|---|---|---|
| `ProductType` | `loan`, `saving` | `label()` — return "Kredit / Pinjaman" / "Simpanan / Tabungan" |
| `PromotionStatus` | `active`, `expired` | `label()` |
| `BannerPosition` | `hero`, `sidebar`, `footer` | `label()` |
| `EFormStatus` | `pending`, `approved`, `rejected` | `label()` — "Menunggu Diproses" / "Disetujui" / "Ditolak" |
| `Agama` | `islam`, `kristen`, `katolik`, `hindu`, `buddha`, `konghucu`, `lainnya` | `label()` |
| `JenisIdentitas` | `ktp`, `passport`, `kitas` | `label()` |
| `JenisKelamin` | `pria`, `wanita` | `label()` |
| `Kewarganegaraan` | `wni`, `wna` | `label()` |
| `PendidikanTerakhir` | `sd`, `smp`, `sma`, `d3`, `s1`, `s2`, `s3` | `label()` |
| `PenghasilanRange` | `under_1jt`, `1_3jt`, `3_5jt`, `5_10jt`, `above_10jt` | `label()` |
| `StatusPerkawinan` | `belum_kawin`, `kawin`, `cerai_hidup`, `cerai_mati` | `label()` |
| `StatusTempatTinggal` | `milik_sendiri`, `sewa`, `keluarga`, `dinas` | `label()` |
| `BoardMemberType` | `komisaris`, `direksi` | `label()` |
| `MediaType` | `ktp`, `selfie`, `supporting_document` | `label()` |
| `UserStatus` | `active`, `inactive` | `label()` |

---

## 6. Routing — Halaman Publik (`routes/web.php`)

| URL | Controller@Method | Nama Route |
|---|---|---|
| `/` | `HomeController@index` | `home` |
| `/produk/{type}` (loan/saving) | `ProductController@index` | `products.index` |
| `/produk/{type}/{slug}` | `ProductController@show` | `products.show` |
| `/promo` | `PromotionController@index` | `promotions.index` |
| `/promo/{slug}` | `PromotionController@show` | `promotions.show` |
| `/berita` | `NewsController@index` | `news.index` |
| `/berita/{slug}` | `NewsController@show` | `news.show` |
| `/kantor-cabang` | `BranchController@index` | `branches.index` |
| `/laporan-publikasi` | `ReportController@index` | `reports.index` |
| `/hubungi-kami` (GET) | `ContactController@index` | `contact.index` |
| `/hubungi-kami` (POST) | `ContactController@store` | `contact.store` |
| `/buka-rekening` (GET) | `EFormController@create` | `eform.create` |
| `/buka-rekening` (POST) | `EFormController@store` | `eform.store` |
| `/tentang-kami` | View-only | `tentang-kami.index` |
| `/tentang-kami/pengurus` | View-only | `tentang-kami.pengurus` |
| `/layanan` | View-only | `layanan.index` |
| `/informasi` | View-only | `informasi.index` |
| `/admin` | Filament Panel | (Auth required) |

### Rate Limiting
- Contact form: `throttle:6,1` — maks 6 request per menit per IP
- E-Form: `throttle:6,1` — maks 6 request per menit per IP

---

## 7. Services Layer (`app/Services/`)

| Service | Method Utama | Cache Key | TTL |
|---|---|---|---|
| `NewsService` | `getLatest(3)`, `getPaginated(9)` | `news.latest` | 3600s |
| `ProductService` | `getLoans()`, `getSavings()` | `products.loans`, `products.savings` | 3600s |
| `PromotionService` | `getActivePromotions()` | `promotions.active` | 3600s |
| `BannerService` | `getHeroBanners()` | `banners.hero` | 3600s |
| `BoardMemberService` | `getKomisaris()`, `getDireksi()` | `board-members.komisaris`, `board-members.direksi` | 3600s |
| `BranchService` | `getAll()` | `branches.all` | 3600s |
| `CategoryService` | `getAll()` | `categories.all` | 3600s |
| `CompanyProfileService` | `getActive()` | `company-profile.active` | 3600s |
| `LayananService` | `getActive()` | `services.active` | 3600s |
| `ReportService` | `getGroupedByYear()` | `reports.grouped` | 3600s |
| `ContactService` | `submitMessage(array)` | — | — |
| `EFormService` | `submitForm(array)` | — | — |
| `SearchService` | `search(string)` | — | — |
| `SettingService` | `get(key, default)`, `getAll()` | `company_settings` | forever |
| `FileUploadService` | `upload(file, dir)`, `delete(path)` | — | — |

**Cache Strategy:** Setiap Observer meng-invalidate cache key terkait saat model di-save/deleted. `NewsService` menggunakan **pool caching** — semua pemanggil berbagi satu cache entry `news.latest` (12 item terbaru) dan melakukan slicing in-memory.

---

## 8. Blade Views Structure

```
resources/views/
├── auth/                    # Auth scaffolding (Breeze)
├── components/
│   ├── layout/
│   │   ├── app.blade.php    # Layout utama: header + main slot + footer
│   │   ├── header.blade.php # Top bar + nav + mobile menu
│   │   └── footer.blade.php # 4-column footer dengan kontak & links
│   └── page-header.blade.php# Reusable page hero header
├── layouts/                 # Breeze layout scaffolding
├── profile/                 # User profile edit (Breeze)
└── web/                     # Halaman publik
    ├── home/
    │   └── partials/
    │       ├── hero.blade.php       # Hero section
    │       ├── promo.blade.php      # Promo cards
    │       ├── about.blade.php      # Tentang Perusahaan
    │       ├── products.blade.php   # Produk unggulan (3 item)
    │       ├── services.blade.php   # 4 layanan (Cardless, Jemput Dana, CS, Cabang)
    │       └── management.blade.php # Komisaris & Direksi
    ├── products/ (index, show)
    ├── news/ (index, show)
    ├── promotions/ (index, show)
    ├── branches/index
    ├── contact/index
    ├── eform/create
    ├── reports/index
    ├── tentang-kami/ (index, pengurus)
    ├── layanan/index
    └── informasi/index
```

### Layout Components

**Header** — `x-layout.header` (components/layout/header.blade.php)
- Top bar: email, phone, social media icons (Facebook, Instagram, WhatsApp, YouTube, TikTok)
- Main nav: dropdown menu dengan Alpine.js (`x-data`, `@mouseenter`, `@mouseleave`)
- CTA button "Pembukaan Rekening"
- Mobile menu dengan Alpine.js toggle

**Footer** — `x-layout.footer` (components/layout/footer.blade.php)
- Logo + deskripsi perusahaan
- Produk links (Simpanan, Pinjaman, Promo)
- Quick links (Berita, Laporan Publikasi, Kantor Cabang, Hubungi Kami)
- Kontak (telepon, email)
- Badge regulator: OJK, BI, LPS
- Copyright & privacy links

**Page Header** — `x-page-header`
- `$title` (required) dan `$subtitle` (optional)
- Background `bg-primary-700`, padding `py-14 md:py-20`

---

## 9. Trait & Support

### `HasImage`
- Menyediakan `getImageUrlAttribute()` — mengembalikan URL gambar dari `Storage::disk('public')` atau fallback ke `/images/placeholder.webp`

### `HasSeo`
- `getSeoTitleAttribute()` — fallback: `meta_title` > `title`/`name` > `config('seo.default_title')`
- `getSeoDescriptionAttribute()` — fallback: `meta_description` > `excerpt` > `description` > `config('seo.default_description')`

### `HasStatus`
- `scopeActive(Builder)` — `where('is_active', true)`
- `scopeInactive(Builder)` — `where('is_active', false)`

### Support Classes (`app/Support/`)
| Class | Method | Fungsi |
|---|---|---|
| `MoneyFormatter` | `formatRupiah(int\|float)` | `Rp 1.000.000` |
| `DateFormatter` | `formatIndonesian(string\|Carbon)` | `17 Juli 2026` (locale `id`) |
| `FormatHelper` | `excerpt(string, 150)` | Potong teks dengan strip_tags |
| `FormatHelper` | `initials(string)` | Inisial (max 2 huruf pertama) |
| `MenuHelper` | `isActive(routeName)` | Cek route aktif |
| `MenuHelper` | `activeClass(routeName)` | Return CSS class untuk active state |
| `PhoneFormatter` | `format(string)` | Convert `08xx` → `628xx` |

---

## 10. Observers & Cache Invalidation

Setiap observer menggunakan `ClearsOldImage` concern untuk menghapus file lama dari disk saat `image_path` diperbarui.

| Observer | Cache Keys Di-invalidate |
|---|---|
| `NewsObserver` | `news.latest` |
| `ProductObserver` | `products.loans`, `products.savings` |
| `PromotionObserver` | `promotions.active` |
| `BannerObserver` | `banners.hero` |
| `BranchObserver` | `branches.all` |
| `BoardMemberObserver` | `board-members.komisaris`, `board-members.direksi` |
| `CategoryObserver` | `categories.all` |
| `CompanyProfileObserver` | `company-profile.active` |
| `ServiceObserver` | `services.active` |
| `PublicationReportObserver` | `reports.grouped` |
| `SettingObserver` | `company_settings` |

---

## 11. Admin Panel (Filament v3)

Path: `/admin` — panel ID `admin`

**Discovery:** Auto-discover resources dari `app/Filament/Resources/`.

### Resources yang tersedia:
| Resource | Model | Catatan |
|---|---|---|
| `BannerResource` | Banner | FileUpload image → `banners/` |
| `BoardMemberResource` | BoardMember | FileUpload image → `board-members/` |
| `BranchResource` | Branch | — |
| `CategoryResource` | Category | — |
| `CompanyProfileResource` | CompanyProfile | FileUpload image → `company-profiles/` |
| `ContactMessageResource` | ContactMessage | — |
| `EFormResource` | EForm | RelationManager untuk lampiran (Media) |
| `NewsResource` | News | FileUpload image → `news/` |
| `ProductResource` | Product | FileUpload image → `products/` |
| `PromotionResource` | Promotion | FileUpload image → `promotions/` |
| `PublicationReportResource` | PublicationReport | FileUpload PDF → `reports/` |
| `ServiceResource` | Service | — |
| `SettingResource` | Setting | Key-value store |
| `UserResource` | User | — |

**Auth:** Spatie Permission untuk role admin. Middleware `Authenticate` untuk akses panel.

---

## 12. Security Middleware

**`app/Http/Middleware/SecurityHeaders.php`** — Terdaftar di `bootstrap/app.php` via `$middleware->append()`.

Headers yang diset:
- `X-Content-Type-Options: nosniff`
- `X-Frame-Options: DENY`
- `Referrer-Policy: strict-origin-when-cross-origin`
- `Permissions-Policy: camera=(), microphone=(), geolocation=()`
- `Strict-Transport-Security` (hanya saat HTTPS)

**Catatan:** Content-Security-Policy belum diset karena rawan memblokir Filament/Vite — perlu diuji di browser dulu.

---

## 13. Konfigurasi Utama

### `config/bank.php`
Profil perusahaan & navigasi statis. Environment variable:
- `BANK_LEGAL_NAME`, `BANK_SHORT_NAME`
- `BANK_PHONE`, `BANK_EMAIL`, `BANK_ADDRESS`
- `BANK_SOCIAL_FACEBOOK`, `BANK_SOCIAL_INSTAGRAM`, `BANK_SOCIAL_WHATSAPP`, `BANK_SOCIAL_YOUTUBE`, `BANK_SOCIAL_TIKTOK`

### `config/theme.php`
Brand tokens: warna (`primary: oklch(0.326 0.055 195)` — teal, `secondary: oklch(0.479 0.097 231)` — blue), logo mark (`BPR`), font (`Inter`).

### `config/seo.php`
SEO meta defaults: `site_name`, `default_title`, `default_description`, `default_image`.

### `tailwind.config.js`
Palette warna: primary-teal scale (`primary: #003d3d`, `primary-600: oklch(0.326 0.055 195)`), secondary-blue scale (`secondary: #006689`, `secondary-500: oklch(0.479 0.097 231)`). Font: Inter.

---

## 14. Struktur File Upload

```
storage/app/public/
├── banners/             # Banner images (via Filament)
├── board-members/       # Board member photos (via Filament)
├── company-profiles/    # Company profile images (via Filament)
├── eform-attachments/   # E-Form file uploads (KTP, selfie, dokumen)
├── news/                # News images (via Filament)
├── products/            # Product images (via Filament)
├── promotions/          # Promotion images (via Filament)
└── reports/             # Publication PDFs (via Filament)
```

Symbolic link: `public/storage` → `storage/app/public`

---

## 15. Standar Penulisan Kode

- **PHP 8.4 Features:** Constructor Property Promotion, Readonly properties, Backed Enums, Attribute (`#[ObservedBy]`)
- **Dependency Injection:** Semua service di-inject via constructor (autowiring Laravel)
- **Strict Types:** `declare(strict_types=1)` di semua file baru
- **Type Hints:** Return types, param types, typed properties
- **Caching:** Semua query publik via `Cache::remember` dengan TTL 3600s
- **File Storage:** `Storage::disk('public')` untuk gambar & PDF
- **Blade:** Gunakan `<x-layout.app>` sebagai layout utama
- **Controllers:** Minimal dan tipis — delegasikan ke Service layer
- **Models:** `#[ObservedBy(ModelObserver::class)]` untuk hook events
