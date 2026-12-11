# AltaraPix

**Spotting Real & Virtual Aviation.** — Platform galeri & database foto pesawat (real & virtual) berbasis Laravel. Dark-mode, padat informasi, berfokus pada fotografi (referensi: JetPhotos.com).

---

## Stack

| Komponen | Versi |
|---|---|
| Framework | Laravel 13 (Blade) |
| PHP | 8.3+ (diuji pada 8.5) |
| Database | MySQL / MariaDB |
| CSS | Tailwind CSS 3 |
| Interaktivitas | Alpine.js |
| Peta | Leaflet.js |
| Auth | Laravel Breeze (Blade) |
| Image | intervention/image v4 (driver GD) |
| Storage S3 (opsional) | league/flysystem-aws-s3-v3 |

> **Catatan versi:** spesifikasi awal menyebut "Laravel 11". Proyek ini dibangun di atas scaffold Laravel **13** (versi terbaru saat ini) yang sudah terinstal di mesin — seluruh fitur spesifikasi berjalan identik, hanya nomor versi framework yang lebih baru.

---

## Persyaratan

- PHP 8.3+ dengan ekstensi: `pdo_mysql`, `fileinfo`, `mbstring`, **`gd`** (untuk watermark/thumbnail)
- Composer 2
- Node.js 20+ & npm
- MySQL/MariaDB

---

## Instalasi

```bash
cd /home/vennn/Documents/code/altarapix

# 1. Dependensi backend
composer install

# 2. Dependensi frontend + build
npm install
npm run build

# 3. Konfigurasi lingkungan
cp .env.example .env
php artisan key:generate

# 4. Siapkan database
#    Buat DB 'altarapix_db' + user (sesuaikan DB_* di .env)
php artisan migrate:fresh --seed

# 5. Symlink storage (agar foto tampil di /storage)
php artisan storage:link

# 6. Jalankan server
php artisan serve
```

Buka `http://localhost:8000`.

### ⚠️ Catatan khusus mesin ini (ekstensi GD)

Ekstensi PHP `gd` **tidak terpasang sebagai paket** di mesin ini (tidak ada sudo). `gd.so` sudah diekstrak dari paket Arch `php-gd-8.5.13-1` ke `~/.local/lib/php/modules/gd.so`, bersama pengaturan upload limit di `~/.local/lib/php/conf.d/00-gd.ini`.

Jalankan server dengan:

```bash
PHP_INI_SCAN_DIR=/home/vennn/.local/lib/php/conf.d php artisan serve
```

**Atau, untuk instalasi permanen (disarankan, butuh password sudo):**

```bash
sudo pacman -S php-gd
```

lalu pastikan `upload_max_filesize = 8M` dan `post_max_size = 10M` di `/etc/php/conf.d/` (agar batas 5MB milik Laravel yang menegakkan, bukan PHP).

---

## Akun default (hasil seeder)

| Role | Email | Password |
|---|---|---|
| Admin | `admin@altarapix.com` | `password` |
| User | `spotter.alpha@altarapix.com` | `password` |
| User | `spotter.bravo@altarapix.com` | `password` |

Panel admin: **`/altara-control-tower`** (hanya role `admin`, non-admin → 403).

---

## Fitur

- **Auth & Role** — register/login/logout (Breeze), **tanpa verifikasi email** (user langsung login setelah register). Teks privasi di form register. Middleware `IsAdmin` (403).
- **Upload foto** — langsung tayang (`visible`), validasi max 5MB (`.jpg/.jpeg/.png`), registrasi bebas (besar/kecil, dengan/tanpa strip → dinormalisasi UPPERCASE). **Nama maskapai, tipe pesawat, dan bandara diisi bebas (teks)** → otomatis find-or-create. Original + thumbnail 600px + watermark `© [Nama] - AltaraPix` kanan-bawah (JPEG 80%). Rate limit **5 upload/jam/user**.
- **Halaman publik (Home)** — eager-loading `with('user','airline','aircraft','airport')`, section "Top Photo of the Week" (likes+komentar 7 hari), **search terpadu** (registrasi / maskapai / tipe pesawat / bandara), pagination 12/halaman, grid responsif (2 kolom HP → 4 kolom desktop).
- **Detail foto** — foto besar, metadata monospace, peta Leaflet (lokasi bandara), **dynamic OG tag**, increment `views_count`, like (toggle), komentar (1 level reply), report (**3 laporan → auto-hide**), rate limit komentar 10/menit.
- **Profil** — statistik (foto, likes diterima, komentar, total views), edit nama/avatar/password.
- **Navbar/Footer** — logo, search, upload, profil, link Discord Developer. Panel admin (control tower) **tidak ditampilkan di navbar** — diakses langsung via URL `/altara-control-tower`.
- **Halaman About** (`/about`) — profil komunitas + section Support AltaraPix dengan QRIS.
- **404 kustom** — "Pesawat Nyasar" (dark).

---

## Struktur file utama

```
app/
├── Models/            User, Airline, Aircraft, Airport, Photo, Like, Comment, Report
├── Http/
│   ├── Controllers/   HomeController, PhotoController, AdminController, ProfileController
│   ├── Middleware/    IsAdmin
│   └── Requests/      StorePhotoRequest, StoreCommentRequest, ProfileUpdateRequest
├── Services/          PhotoImageService (upload + thumbnail + watermark)
└── helpers.php        photo_disk(), photo_url()
database/
├── migrations/        8 tabel (users + 7 tabel domain)
└── seeders/           DatabaseSeeder (admin, maskapai, pesawat, bandara, 12 foto dummy)
resources/views/       layouts, home, photos/{show,create}, admin, profile, auth, errors/404
public/images/qris.png QRIS placeholder
```

---

## Cara tes manual

1. `php artisan migrate:fresh --seed` → sukses tanpa error.
2. **Upload** — login → Upload → pilih gambar, isi maskapai/tipe/bandara (teks bebas). Cek: original + thumbnail + watermark `© ... - AltaraPix` (kanan-bawah, 600px). File > 5MB → ditolak "Ukuran maksimal 5MB."
3. **Rate limit** — upload 6× berturut → upload ke-6 ditolak (HTTP 429).
4. **Like / Komentar / Report** — like (toggle), komentar (termasuk balasan 1 level), report dari 3 user berbeda → foto otomatis `hidden`.
5. **OG tag** — buka halaman detail, lihat `<meta property="og:*">` di `<head>`.
6. **QRIS & Discord** — Discord Developer di navbar + footer, QRIS + support di halaman `/about`.
7. **Admin** — login `admin@altarapix.com` → buka URL langsung `/altara-control-tower` (tidak ada link di UI) → moderasi (unhide/hapus). User biasa → 403.

---

## Catatan teknis

- Foto disimpan di disk `PHOTO_DISK` (default `public`, ter-serve via `/storage`). Untuk S3: set `PHOTO_DISK=s3` + kredensial `AWS_*` di `.env` (paket `league/flysystem-aws-s3-v3` sudah terpasang).
- Timezone `Asia/Jakarta`, locale `id` (di `config/app.php`).
- Tabel `aircrafts` memakai nama jamak eksplisit (Laravel memperlakukan "aircraft" sebagai uncountable) — lihat `#[Table('aircrafts')]` pada model `Aircraft`.
