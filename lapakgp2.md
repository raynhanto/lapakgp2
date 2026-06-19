# CLAUDE.md — Pasar GP2
> Forum Jual Beli Warga Golden Park 2, Cisauk
> Handoff doc for AI-assisted development in VSCode

---

## 1. Project Overview

A community marketplace web app for residents of Golden Park 2 (Cisauk). Warga bisa pasang iklan **Preloved**, **Jualan**, dan **Jasa**. Kontak seller via WhatsApp langsung — tidak ada transaksi di dalam app. Ada member area untuk warga dan admin panel untuk moderasi.

**Live target:** subdomain di Rumahweb cPanel (shared hosting)
**Suggested domain:** `pasar.vensalor-kingdom.com`

---

## 2. Tech Stack

| Layer | Choice | Notes |
|---|---|---|
| Backend framework | Laravel 11 | PHP 8.2+, familiar stack |
| Database | MySQL 8 | Available on Rumahweb cPanel |
| Frontend styling | TailwindCSS v3 | Via CDN or compiled |
| Frontend JS | Alpine.js v3 | Reactivity tanpa build step berat |
| File upload UI | FilePond + plugins | Preview, drag-drop, image compress |
| Image storage | `storage/app/public` | Symlinked via `php artisan storage:link` |
| Image processing | Intervention Image v3 | Resize & compress on server side |
| Auth | Laravel Breeze (session) | Email + password, no OAuth needed |
| Admin panel | Custom blade views | Under `/admin` route group |

---

## 3. Database Schema

### `users`
```
id, name (real name, required), email, password,
whatsapp_number (required), role (enum: member, admin),
is_active (bool, default true),
created_at, updated_at
```

### `user_addresses` *(multiple rumah per user)*
```
id, user_id (FK),
blok (char 1, e.g. 'A', 'B'),
nomor_rumah (int),
is_primary (bool),
created_at, updated_at
```

### `listings`
```
id, user_id (FK),
category (enum: preloved, jualan, jasa),
subcategory (varchar, from predefined list),
title (varchar 100),
description (text),
price (bigint, nullable — boleh kosong untuk "nego" atau harga range),
price_label (varchar 50, nullable — e.g. "Rp 15.000/porsi", "Mulai Rp 80.000", "Nego"),
status (enum: active, sold, deleted),
contact_wa (varchar — nomor WA seller, auto-filled dari user profile tapi bisa diubah),
is_approved (bool, default false — admin must approve),
approved_at (timestamp nullable),
approved_by (FK to users nullable),
sold_at (timestamp nullable),
created_at, updated_at
```

### `listing_photos`
```
id, listing_id (FK),
file_path (varchar),
sort_order (int, default 0),
is_cover (bool, default false),
created_at
```
*Max 8 foto per listing. Cover = foto pertama atau yang di-set is_cover.*

### `subcategories` *(seeded, bukan user-generated)*
```
id, category (enum: preloved, jualan, jasa), name, slug, sort_order
```

**Seed data subcategories:**

Preloved: Elektronik, Perabot & Furnitur, Fashion & Aksesoris, Mainan Anak, Buku & Alat Tulis, Olahraga, Kendaraan, Lainnya

Jualan: Makanan & Jajan, Minuman, Sembako, Kerajinan Tangan, Fashion Baru, Skincare & Herbal, Produk Bayi, Lainnya

Jasa: Les & Bimbel, Servis & Perbaikan, Antar Jemput, Titip Beli, Laundry, Catering, Jahit & Obras, Lainnya

---

## 4. Routes Structure

### Public (no auth)
```
GET  /                          → homepage, semua listing active + approved
GET  /preloved                  → listing preloved
GET  /jualan                    → listing jualan
GET  /jasa                      → listing jasa
GET  /listing/{id}-{slug}       → detail listing
GET  /search?q=...              → search by keyword
```

### Auth (member)
```
GET  /register                  → form registrasi
POST /register
GET  /login
POST /login
POST /logout

GET  /dashboard                 → my listings
GET  /listings/create           → form pasang iklan
POST /listings
GET  /listings/{id}/edit        → edit iklan (owner only)
PUT  /listings/{id}
DELETE /listings/{id}           → soft delete
POST /listings/{id}/sold        → mark as sold
GET  /profile                   → edit profil, WA number, addresses
PUT  /profile
POST /profile/addresses         → tambah alamat
DELETE /profile/addresses/{id}  → hapus alamat
```

### Admin (role = admin)
```
GET  /admin                     → dashboard: stats overview
GET  /admin/listings            → semua listing, filter by status/category
GET  /admin/listings/pending    → iklan menunggu approval
POST /admin/listings/{id}/approve
POST /admin/listings/{id}/reject
POST /admin/listings/{id}/sold  → admin bisa mark sold
DELETE /admin/listings/{id}
GET  /admin/users               → list member
GET  /admin/users/{id}          → detail member + listings mereka
POST /admin/users/{id}/deactivate
POST /admin/users/{id}/activate
GET  /admin/subcategories       → manage subcategory list
```

---

## 5. Key Features Detail

### 5.1 Registrasi Member
- Field: Nama Asli (required), Email, Password, Nomor WhatsApp
- Wajib input minimal 1 alamat rumah: Blok (dropdown A–Z) + Nomor Rumah (int)
- Bisa tambah multiple alamat setelah register (di halaman profil)
- Tidak perlu verifikasi email (keep it simple untuk warga)
- Account langsung aktif setelah register

### 5.2 Pasang Iklan (Create Listing)
Form fields:
- Kategori (radio: Preloved / Jualan / Jasa)
- Subkategori (dropdown, filtered by kategori, dari tabel subcategories)
- Judul iklan (max 100 karakter)
- Deskripsi (textarea, max 1000 karakter)
- Harga — dua input:
  - Angka harga (opsional, untuk sorting)
  - Label harga (text, e.g. "Rp 15.000/porsi", "Nego", "Hubungi dulu")
- Nomor WA (auto-fill dari profil, bisa diubah per iklan)
- Foto (FilePond, max 8 foto, accepted: jpg/png/webp, max 5MB each)

Setelah submit → status `is_approved = false` → admin review → approve → listing tampil publik.

**Notifikasi:** Tidak ada email notif (keep simple). Admin cek dashboard manual.

### 5.3 Upload Foto (FilePond)
```html
<!-- Include in blade -->
<link href="https://unpkg.com/filepond/dist/filepond.css" rel="stylesheet">
<link href="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.css" rel="stylesheet">

<script src="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.js"></script>
<script src="https://unpkg.com/filepond-plugin-image-exif-orientation/dist/filepond-plugin-image-exif-orientation.js"></script>
<script src="https://unpkg.com/filepond-plugin-file-validate-type/dist/filepond-plugin-file-validate-type.js"></script>
<script src="https://unpkg.com/filepond-plugin-file-validate-size/dist/filepond-plugin-file-validate-size.js"></script>
<script src="https://unpkg.com/filepond-plugin-image-resize/dist/filepond-plugin-image-resize.js"></script>
<script src="https://unpkg.com/filepond/dist/filepond.js"></script>
```

FilePond config:
```javascript
FilePond.registerPlugin(
  FilePondPluginImagePreview,
  FilePondPluginImageExifOrientation,
  FilePondPluginFileValidateType,
  FilePondPluginFileValidateSize,
  FilePondPluginImageResize
);

const pond = FilePond.create(document.querySelector('input[type="file"]'), {
  allowMultiple: true,
  maxFiles: 8,
  acceptedFileTypes: ['image/jpeg', 'image/png', 'image/webp'],
  maxFileSize: '5MB',
  imageResizeTargetWidth: 1200,
  imageResizeTargetHeight: 1200,
  imageResizeMode: 'contain',
  server: {
    process: '/listings/photos/upload',
    revert: '/listings/photos/revert',
    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
  },
  labelIdle: 'Seret foto ke sini atau <span class="filepond--label-action">Pilih Foto</span>'
});
```

Server-side photo upload controller:
- `POST /listings/photos/upload` → store temp file di `storage/app/temp/`, return temp filename
- `POST /listings/photos/revert` → delete temp file
- Saat listing disimpan → move dari temp ke `storage/app/public/listings/{listing_id}/`
- Server-side resize menggunakan Intervention Image: max 1200x1200, quality 80
- Cover foto = foto pertama di-upload (sort_order = 0, is_cover = true)
- Seller bisa drag reorder foto (gunakan Alpine.js + Sortable.js untuk reorder)

### 5.4 Listing Detail Page
- Foto gallery (swipe/click navigation, Alpine.js)
- Info: judul, kategori badge, subkategori, harga label, deskripsi
- Info seller: nama, blok rumah (primary address), member since
- Tombol WA: `https://wa.me/62XXXXXXXX?text=Halo, saya tertarik dengan iklan [judul] di Pasar GP2`
- Status badge: Active / Terjual
- Jika sold: overlay "Sudah Terjual" di foto
- Share button (copy link)

### 5.5 Homepage & Listing Browse
- Hero section: nama site + CTA "Pasang Iklan"
- Stats bar: total iklan aktif, total seller, total terjual
- 3 tab/section: Preloved | Jualan | Jasa
- Filter per tab: by subcategory (pills)
- Sort: Terbaru (default) | Harga Terendah | Harga Tertinggi
- Search bar (cari by keyword di title + description)
- Pagination: 12 kartu per halaman
- Card komponen: cover foto, badge kategori, judul, harga label, nama seller, blok

### 5.6 Member Dashboard (`/dashboard`)
- List iklan sendiri: tabel atau card grid
- Status iklan: Menunggu Persetujuan / Aktif / Terjual / Dihapus
- Tombol: Edit | Tandai Terjual | Hapus
- Info profil singkat di sidebar

### 5.7 Admin Panel (`/admin`)
**Dashboard:**
- Stats: total listing, pending approval, active, sold, total member
- Quick action: list pending listings

**Listing Management (`/admin/listings`):**
- Tabel: judul, kategori, seller, status, tanggal, actions
- Filter: status (pending/active/sold/deleted), kategori
- Approve / Reject / Mark Sold / Delete
- Bisa lihat detail lengkap sebelum approve

**User Management (`/admin/users`):**
- Tabel: nama, email, WA, alamat, jumlah iklan, tanggal daftar, status
- Activate / Deactivate akun
- Lihat semua listing milik user

---

## 6. Authorization (Gates/Policies)

```php
// ListingPolicy
public function update(User $user, Listing $listing): bool {
    return $user->id === $listing->user_id;
}
public function delete(User $user, Listing $listing): bool {
    return $user->id === $listing->user_id || $user->role === 'admin';
}
public function markSold(User $user, Listing $listing): bool {
    return $user->id === $listing->user_id || $user->role === 'admin';
}
```

Admin middleware:
```php
// app/Http/Middleware/AdminMiddleware.php
if (auth()->user()->role !== 'admin') abort(403);
```

---

## 7. File & Folder Structure

```
app/
  Http/
    Controllers/
      ListingController.php
      ListingPhotoController.php    ← FilePond upload/revert
      ProfileController.php
      Admin/
        DashboardController.php
        ListingController.php
        UserController.php
    Middleware/
      AdminMiddleware.php
  Models/
    User.php
    UserAddress.php
    Listing.php
    ListingPhoto.php
    Subcategory.php
  Policies/
    ListingPolicy.php

resources/views/
  layouts/
    app.blade.php       ← public layout
    admin.blade.php     ← admin layout
    auth.blade.php      ← login/register layout
  listings/
    index.blade.php     ← homepage
    show.blade.php      ← detail
    create.blade.php    ← form buat iklan
    edit.blade.php
  dashboard/
    index.blade.php
  profile/
    edit.blade.php
  admin/
    dashboard.blade.php
    listings/
      index.blade.php
      show.blade.php
    users/
      index.blade.php
      show.blade.php
  auth/
    login.blade.php
    register.blade.php
  components/
    listing-card.blade.php
    photo-gallery.blade.php
    wa-button.blade.php
    badge.blade.php

database/
  migrations/
    create_users_table.php          ← tambah kolom: whatsapp_number, role
    create_user_addresses_table.php
    create_listings_table.php
    create_listing_photos_table.php
    create_subcategories_table.php
  seeders/
    SubcategorySeeder.php
    AdminUserSeeder.php

storage/app/
  public/listings/        ← foto listing (symlinked)
  temp/                   ← FilePond temp uploads
```

---

## 8. Color & Design System

Konsisten dengan mockup desain:

| Kategori | Warna Badge | BG Card Image |
|---|---|---|
| Preloved | Purple `#EEEDFE` text `#3C3489` | `#EEEDFE` |
| Jualan | Teal `#E1F5EE` text `#085041` | `#E1F5EE` |
| Jasa | Amber `#FAEEDA` text `#633806` | `#FAEEDA` |
| Terjual | Gray `#F1EFE8` text `#444441` | — |

Tombol WA: `bg-[#1B7F4F]` white text
CTA utama / Pasang Iklan: `bg-[#3C3489]` white text
Font: sistem default (Tailwind sans), tidak perlu Google Fonts

---

## 9. Environment & Deployment (Rumahweb cPanel)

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

**Deploy steps:**
1. Upload ZIP project ke `public_html/pasar/` atau subdomain folder
2. Set document root ke `public/`
3. Buat database di cPanel MySQL Databases
4. Import `.env`, jalankan `php artisan migrate --seed`
5. Jalankan `php artisan storage:link`
6. Set folder permissions: `storage/` dan `bootstrap/cache/` → 755

**`.htaccess` di root project** (bukan di `public/`) untuk redirect ke `public/`:
```apache
<IfModule mod_rewrite.c>
  RewriteEngine On
  RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

---

## 10. Future / WA Bot Integration (Phase 2)

Seller nantinya bisa kirim pesan WA ke nomor bot untuk update status iklan:
- Bot pattern: `"TERJUAL #[listing_id]"` → update `listings.status = 'sold'`
- Endpoint yang perlu disiapkan: `POST /api/listings/{id}/sold` dengan token auth sederhana (API key di header)
- Column yang perlu ada dari awal: `listings.api_token` (nullable, generated saat listing dibuat)

Ini tidak perlu diimplementasi sekarang, tapi schema sudah siap.

---

## 11. Checklist Build Order

```
[ ] 1. Laravel install, config .env, connect DB
[ ] 2. Migrations + SubcategorySeeder + AdminUserSeeder
[ ] 3. Auth (Breeze) — register form + tambah field WA, nama asli
[ ] 4. UserAddress — form di register + profile
[ ] 5. Listing CRUD (create, edit, delete, mark sold)
[ ] 6. FilePond integration — temp upload, reorder, save to storage
[ ] 7. Public homepage + browse per kategori + filter + search
[ ] 8. Listing detail page + WA button
[ ] 9. Member dashboard
[ ] 10. Admin panel — approval flow + user management
[ ] 11. Listing approval gate (is_approved check di public routes)
[ ] 12. Deploy ke Rumahweb + storage:link + .htaccess
```

---

*Last updated: Juni 2026*
*Project: Pasar GP2 — Golden Park 2, Cisauk*
