# Office Equipment Catalog

Aplikasi web untuk mengelola katalog peralatan kantor. Pengguna **Admin** dapat menambah, mengubah, dan menghapus peralatan, sedangkan **Viewer** hanya dapat melihat daftar. Hak akses diatur dengan RBAC (Spatie Laravel Permission) dan selalu diperiksa di backend.

Dibuat untuk Laravel Programmer Technical Assessment — CV Digital Digdaya Multi Solusi (DDMS). Kebutuhan lengkap ada di [`PRD.md`](PRD.md).

## Technology Stack

| Komponen | Teknologi | Versi yang dipakai |
|---|---|---|
| Backend | Laravel | 13.x |
| Reactive framework | Livewire | 4.x |
| Frontend | Blade + Alpine.js (bundel Livewire) | — |
| CSS | Tailwind CSS (`@tailwindcss/vite`) | 4.x |
| Build tool | Vite | 8.x |
| Database | MySQL 8+ / MariaDB 10.6+ | diuji di MariaDB 11.4 |
| Authentication | Laravel session | — |
| Authorization | spatie/laravel-permission | 8.x |
| Testing | PHPUnit | 12.x |

Versi persis setiap paket terkunci di `composer.lock`.

## Requirements

- PHP 8.3 atau lebih baru, dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `fileinfo`
- Ekstensi `pdo_sqlite` (hanya untuk menjalankan automated test)
- Composer 2
- Node.js 20.19+ dan npm
- MySQL atau MariaDB

## Installation

```bash
git clone <url-repository> office-equipment-catalog
cd office-equipment-catalog

composer install
cp .env.example .env
php artisan key:generate

npm install
npm run build
```

Di Windows (Command Prompt), ganti `cp .env.example .env` dengan `copy .env.example .env`.

## Environment Configuration

Sesuaikan koneksi database di file `.env`:

```dotenv
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=office_equipment_catalog
DB_USERNAME=root
DB_PASSWORD=
```

Session, cache, dan izin (permission cache) disimpan di database, sehingga tidak diperlukan layanan tambahan. File `.env` tidak boleh di-commit.

## Database Setup

Buat database kosong terlebih dahulu:

```sql
CREATE DATABASE office_equipment_catalog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

## Migration and Seeder

```bash
php artisan migrate --seed
```

Seeder membuat:

- Role `admin` dan `viewer`
- Permission `equipment.view`, `equipment.create`, `equipment.update`, `equipment.delete`
- Kategori: Elektronik, Furniture, Peralatan Kantor, Perlengkapan
- Dua akun demo (lihat di bawah)
- 10 contoh peralatan (`EQ-001` s.d. `EQ-010`)

Seeder bersifat idempotent: `php artisan db:seed` aman dijalankan berulang tanpa menggandakan data. Contoh peralatan yang sudah ada tidak ditimpa, sehingga perubahan yang dibuat lewat aplikasi tetap bertahan.

Untuk mengulang dari awal dengan data bersih:

```bash
php artisan migrate:fresh --seed
```

| Permission | Admin | Viewer |
|---|---|---|
| `equipment.view` | Ya | Ya |
| `equipment.create` | Ya | Tidak |
| `equipment.update` | Ya | Tidak |
| `equipment.delete` | Ya | Tidak |

## Demo Credentials

Hanya untuk pengembangan lokal dan penilaian.

| Role | Email | Password |
|---|---|---|
| Admin | `admin@example.com` | `password` |
| Viewer | `viewer@example.com` | `password` |

## Application Startup

```bash
php artisan serve
```

Buka <http://localhost:8000>. Pengguna yang belum login diarahkan ke halaman login, lalu ke katalog setelah berhasil masuk.

Selama pengembangan, jalankan `npm run dev` di terminal kedua agar perubahan tampilan langsung termuat.

## API Documentation

### `GET /api/equipments`

Mengembalikan seluruh peralatan, diurutkan berdasarkan kode.

**Authentication.** Session Laravel (cookie yang sama dengan aplikasi web). Route didaftarkan dengan prefix `/api` di dalam middleware group `web` (lihat `bootstrap/app.php` dan `routes/api.php`), sehingga session browser dikenali. Endpoint ini bukan endpoint publik dan tidak dibuka untuk origin lain (CORS dinonaktifkan).

**Authorization.** Membutuhkan permission `equipment.view` (dimiliki Admin dan Viewer).

**200 OK**

```json
{
  "success": true,
  "message": "Data peralatan berhasil dimuat",
  "data": [
    {
      "id": 1,
      "code": "EQ-001",
      "name": "Laptop",
      "category": "Elektronik",
      "status": "active"
    }
  ]
}
```

**401 Unauthorized** — belum login. Selalu JSON, tidak pernah redirect ke halaman login.

```json
{ "success": false, "message": "Unauthenticated" }
```

**403 Forbidden** — sudah login tetapi tidak memiliki `equipment.view`.

```json
{ "success": false, "message": "Forbidden" }
```

**500 Internal Server Error** — format sama, tanpa detail exception.

```json
{ "success": false, "message": "Terjadi kesalahan pada server" }
```

Halaman katalog memuat datanya dari endpoint ini dengan Fetch API (`credentials: 'same-origin'`), bukan dari query langsung di komponen Livewire.

## Testing

```bash
php artisan test
```

Test berjalan pada SQLite in-memory (diatur di `phpunit.xml`), sehingga tidak menyentuh database aplikasi dan tidak memerlukan `npm run build`.

Tiga test wajib dari dokumen assessment:

| Test | Lokasi |
|---|---|
| 1. Viewer tidak dapat mengubah peralatan (create, update, delete → 403, data tidak berubah) | `tests/Feature/EquipmentAuthorizationTest.php` |
| 2. Kode peralatan duplikat ditolak | `tests/Feature/EquipmentManagementTest.php` → `test_duplicate_equipment_code_is_rejected` |
| 3. Update tanpa mengubah kode berhasil | `tests/Feature/EquipmentManagementTest.php` → `test_equipment_can_be_updated_without_changing_its_code` |

Test tambahan mencakup login berhasil/gagal, logout, CRUD oleh Admin, kategori dan status tidak valid, respons API (200/401/403/500), serta seeder yang idempotent.

Untuk menjalankan test pada MySQL/MariaDB:

```bash
DB_CONNECTION=mysql DB_DATABASE=office_equipment_catalog_test php artisan test
```

## Pemeriksaan Sebelum Push ke GitHub

File `.env` berisi kunci aplikasi dan password database, sedangkan `vendor/` dan `.phpunit.result.cache` adalah file hasil generate. Ketiganya tidak boleh masuk ke repository. Lakukan pemeriksaan berikut setiap kali sebelum `git push`.

**1. Pastikan ketiganya terdaftar di `.gitignore`**

```bash
git check-ignore -v .env vendor .phpunit.result.cache
```

Hasil yang benar menampilkan tiga baris, satu untuk setiap nama:

```text
.gitignore:27:.env	.env
.gitignore:26:/vendor	vendor
.gitignore:28:.phpunit.result.cache	.phpunit.result.cache
```

Nomor barisnya boleh berbeda. Jika ada nama yang tidak muncul, tambahkan baris yang kurang ke file `.gitignore` di root project, lalu ulangi perintahnya:

```gitignore
/vendor
.env
.phpunit.result.cache
```

**2. Pastikan ketiganya belum pernah ter-commit**

```bash
git ls-files .env vendor .phpunit.result.cache
```

Hasil yang benar adalah **kosong**. `.gitignore` tidak berlaku untuk file yang sudah telanjur ter-commit, jadi jika perintah ini menampilkan sesuatu, keluarkan file tersebut dari Git tanpa menghapusnya dari komputer:

```bash
git rm -r --cached .env vendor .phpunit.result.cache --ignore-unmatch
git commit -m "chore: stop tracking local-only files"
```

Jika `.env` sudah pernah ter-push, anggap isinya bocor: jalankan `php artisan key:generate` dan ganti password database.

**3. Periksa isi yang akan dikirim**

```bash
git status --short
git diff --cached --name-only
```

Tidak boleh ada baris yang diawali `.env`, `vendor/`, atau `.phpunit.result.cache`. File `.env.example` memang harus ikut ter-commit karena tidak berisi rahasia.

**4. Periksa commit yang belum ter-push**

```bash
git log origin/main..HEAD --name-only --oneline | grep -E "^(\.env$|vendor/|\.phpunit\.result\.cache$)"
```

Hasil yang benar adalah **kosong**. Ganti `main` dengan nama branch Anda jika berbeda. Setelah keempat pemeriksaan lolos, jalankan `git push`.

## Troubleshooting

| Gejala | Penyebab dan solusi |
|---|---|
| `could not find driver` | Ekstensi `pdo_mysql` belum aktif. Aktifkan di `php.ini`, lalu ulangi perintahnya. |
| `SQLSTATE[HY000] [1045] Access denied` atau `[1049] Unknown database` | Periksa `DB_USERNAME`, `DB_PASSWORD`, dan pastikan database `office_equipment_catalog` sudah dibuat. |
| `Vite manifest not found` | Aset belum dibangun. Jalankan `npm install` lalu `npm run build`. |
| `No application encryption key has been specified` | Jalankan `php artisan key:generate`. |
| Halaman `419 Page Expired` saat login | Buka aplikasi lewat alamat yang sama dengan `APP_URL`, lalu muat ulang halaman login. |
| Akun demo tidak bisa login atau tidak punya akses | Jalankan `php artisan db:seed`, lalu `php artisan permission:cache-reset`. |
| Perubahan `.env` tidak terbaca | Jalankan `php artisan config:clear`. |
| Test gagal dengan `could not find driver` | Aktifkan ekstensi `pdo_sqlite`, yang dipakai khusus untuk test. |

## Keputusan Teknis

- **API session-aware.** `/api/equipments` berada di middleware group `web`, bukan group `api` yang stateless, agar session login dikenali tanpa token.
- **Authorization berlapis.** Middleware `permission:*` pada route, `EquipmentPolicy` yang memetakan ke permission Spatie, dan pemeriksaan ulang di setiap action Livewire (`save`, `delete`). Tidak ada pengecekan nama role di kode.
- **Satu sumber aturan validasi.** `App\Livewire\Forms\EquipmentForm` dipakai oleh halaman tambah dan edit; aturan `unique` mengecualikan ID data yang sedang diedit.
- **Model Role dan Permission** memakai model bawaan Spatie, tidak dibuat ulang di `app/Models`.
- **Alpine.js** hanya dimuat dari bundel Livewire, tidak diinstal terpisah.
- **PHPUnit** dipakai karena merupakan bawaan Laravel dan menjaga syarat minimal tetap PHP 8.3.
- **Tabel `equipments`.** Nama tabel mengikuti PRD dan diatur eksplisit di model, karena Laravel menganggap "equipment" tidak memiliki bentuk jamak.
