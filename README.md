# Pasar GP2

Forum Jual Beli Warga Golden Park 2, Cisauk — community marketplace untuk iklan **Preloved**, **Jualan**, dan **Jasa**. Kontak seller langsung via WhatsApp, tanpa transaksi di dalam app.

**Live URL:** `https://pasar.vensalor-kingdom.com`

---

## Tech Stack

| Layer | Pilihan | Keterangan |
|---|---|---|
| Backend | Laravel 12 | PHP 8.2+ |
| Database | MySQL 8 | Rumahweb cPanel |
| Styling | TailwindCSS v3 | Compiled via Vite |
| Frontend JS | Alpine.js v3 | Reactivity ringan |
| File Upload | FilePond + plugins | Preview, drag-drop, compress |
| Image Storage | `storage/app/public` | Symlinked |
| Image Processing | Intervention Image v3 | Resize & compress server-side |
| Auth | Laravel Breeze | Session-based, email + password |
| Admin Panel | Custom Blade views | Route group `/admin` |

---

## Database Schema

### `users`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| name | varchar | Nama asli, required |
| email | varchar unique | |
| password | varchar | |
| whatsapp_number | varchar | Required |
| role | enum | `member`, `admin` |
| is_active | boolean | Default `true` |
| created_at / updated_at | timestamp | |

### `user_addresses`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| user_id | FK → users | |
| blok | char(1) | e.g. `A`, `B` |
| nomor_rumah | int | |
| is_primary | boolean | |
| created_at / updated_at | timestamp | |

### `listings`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| user_id | FK → users | |
| category | enum | `preloved`, `jualan`, `jasa` |
| subcategory | varchar | Dari tabel subcategories |
| title | varchar(100) | |
| description | text | Max 1000 karakter |
| price | bigint nullable | Untuk sorting |
| price_label | varchar(50) nullable | e.g. "Rp 15.000/porsi", "Nego" |
| status | enum | `active`, `sold`, `deleted` |
| contact_wa | varchar | Auto-fill dari profil, bisa diubah |
| is_approved | boolean | Default `false`, perlu admin approve |
| approved_at | timestamp nullable | |
| approved_by | FK → users nullable | |
| sold_at | timestamp nullable | |
| created_at / updated_at | timestamp | |

### `listing_photos`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| listing_id | FK → listings | |
| file_path | varchar | |
| sort_order | int | Default 0 |
| is_cover | boolean | Default `false` |
| created_at | timestamp | |

Max 8 foto per listing. Cover = foto pertama atau yang di-set `is_cover = true`.

### `subcategories`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| category | enum | `preloved`, `jualan`, `jasa` |
| name | varchar | |
| slug | varchar | |
| sort_order | int | |

**Preloved:** Elektronik, Perabot & Furnitur, Fashion & Aksesoris, Mainan Anak, Buku & Alat Tulis, Olahraga, Kendaraan, Lainnya

**Jualan:** Makanan & Jajan, Minuman, Sembako, Kerajinan Tangan, Fashion Baru, Skincare & Herbal, Produk Bayi, Lainnya

**Jasa:** Les & Bimbel, Servis & Perbaikan, Antar Jemput, Titip Beli, Laundry, Catering, Jahit & Obras, Lainnya

---

## Routes

### Public
| Method | URL | Keterangan |
|---|---|---|
| GET | `/` | Homepage, semua listing aktif |
| GET | `/preloved` | Listing preloved |
| GET | `/jualan` | Listing jualan |
| GET | `/jasa` | Listing jasa |
| GET | `/listing/{id}-{slug}` | Detail listing |
| GET | `/search?q=...` | Cari by keyword |

### Member (auth)
| Method | URL | Keterangan |
|---|---|---|
| GET/POST | `/register` | Registrasi |
| GET/POST | `/login` | Login |
| POST | `/logout` | Logout |
| GET | `/dashboard` | Daftar iklan sendiri |
| GET/POST | `/listings/create` | Pasang iklan baru |
| GET/PUT | `/listings/{id}/edit` | Edit iklan |
| DELETE | `/listings/{id}` | Hapus iklan (soft delete) |
| POST | `/listings/{id}/sold` | Tandai terjual |
| GET/PUT | `/profile` | Edit profil & nomor WA |
| POST | `/profile/addresses` | Tambah alamat rumah |
| DELETE | `/profile/addresses/{id}` | Hapus alamat |

### Admin
| Method | URL | Keterangan |
|---|---|---|
| GET | `/admin` | Dashboard stats |
| GET | `/admin/listings` | Semua listing |
| GET | `/admin/listings/pending` | Menunggu approval |
| POST | `/admin/listings/{id}/approve` | Approve iklan |
| POST | `/admin/listings/{id}/reject` | Reject iklan |
| DELETE | `/admin/listings/{id}` | Hapus iklan |
| GET | `/admin/users` | List member |
| GET | `/admin/users/{id}` | Detail member |
| POST | `/admin/users/{id}/deactivate` | Nonaktifkan akun |
| POST | `/admin/users/{id}/activate` | Aktifkan akun |
| GET | `/admin/subcategories` | Kelola subkategori |

---

## Instalasi Lokal

```bash
# Clone repo
git clone git@github.com:raynhanto/lapakgp2.git
cd lapakgp2

# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Isi konfigurasi DB di .env, lalu:
php artisan migrate --seed

# Link storage
php artisan storage:link

# Build assets
npm run dev
```

---

## Deployment (Rumahweb cPanel)

1. Upload ZIP project ke folder subdomain
2. Set document root ke `public/`
3. Buat database di cPanel MySQL Databases
4. Isi `.env` dengan kredensial server:

```env
APP_NAME="Pasar GP2"
APP_URL=https://pasar.vensalor-kingdom.com
DB_CONNECTION=mysql
DB_HOST=localhost
DB_DATABASE=vens5525_pasargp2
DB_USERNAME=vens5525_pasargp2
DB_PASSWORD=...
FILESYSTEM_DISK=public
```

5. Jalankan `php artisan migrate --seed`
6. Jalankan `php artisan storage:link`
7. Set permission `storage/` dan `bootstrap/cache/` → `755`

Buat `.htaccess` di root project untuk redirect ke `public/`:

```apache
<IfModule mod_rewrite.c>
  RewriteEngine On
  RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

---

## Desain & Warna

| Kategori | Badge BG | Badge Text |
|---|---|---|
| Preloved | `#EEEDFE` | `#3C3489` |
| Jualan | `#E1F5EE` | `#085041` |
| Jasa | `#FAEEDA` | `#633806` |
| Terjual | `#F1EFE8` | `#444441` |

- Tombol WA: `bg-[#1B7F4F]` white text
- CTA / Pasang Iklan: `bg-[#3C3489]` white text

---

## Fase 2 — WA Bot (Planned)

Seller bisa kirim pesan WA ke nomor bot untuk update status iklan:
- Pattern: `"TERJUAL #[listing_id]"` → update `status = 'sold'`
- Endpoint: `POST /api/listings/{id}/sold` dengan API key auth
- Kolom `listings.api_token` sudah disiapkan di schema

---

*Project: Pasar GP2 — Golden Park 2, Cisauk | Last updated: Juni 2026*
