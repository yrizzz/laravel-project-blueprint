# PRODUCT REQUIREMENTS DOCUMENT (PRD)
# OFFICE EQUIPMENT CATALOG

**Versi:** 2.0 FINAL  
**Tanggal:** 16 Desember 2026  
**Project Type:** Laravel Programmer Technical Assessment  
**Client / Assessment:** CV Digital Digdaya Multi Solusi (DDMS)  
**Status:** Ready for Development

---

# 1. PROJECT OVERVIEW

## 1.1 Description

Office Equipment Catalog merupakan aplikasi berbasis web untuk mengelola katalog peralatan kantor.

Aplikasi memungkinkan pengguna dengan role Admin melakukan pengelolaan data peralatan melalui fitur CRUD, sedangkan pengguna dengan role Viewer hanya dapat melihat daftar peralatan.

Aplikasi dibangun menggunakan Laravel, Livewire 4, Tailwind CSS 4, dan MySQL/MariaDB.

Sistem menggunakan RBAC (Role-Based Access Control) untuk mengelola hak akses pengguna secara terpusat.

## 1.2 Objectives

1. Mengimplementasikan CRUD menggunakan Laravel dan Livewire.
2. Menerapkan autentikasi pengguna.
3. Menerapkan RBAC menggunakan Spatie Permission.
4. Mengimplementasikan REST API dengan autentikasi.
5. Menerapkan validasi backend.
6. Menerapkan automated testing.
7. Menghasilkan UI/UX modern, minimalis, dan responsif.
8. Menghasilkan source code yang rapi dan mudah dikembangkan.

## 1.3 Scope

Aplikasi hanya mencakup:
- Authentication.
- Role and permission management secara internal.
- Equipment management.
- Category management melalui seeder.
- REST API equipment listing.
- Automated testing.
- Documentation.

Tidak ada modul tambahan di luar kebutuhan tes.

# 2. TECHNOLOGY STACK

| Component | Technology |
|---|---|
| Backend | Laravel 13 |
| Reactive Framework | Livewire 4 |
| Frontend | Blade |
| CSS Framework | Tailwind CSS 4 |
| JavaScript | Alpine.js |
| Build Tool | Vite |
| Database | MySQL / MariaDB |
| Authentication | Laravel Session |
| Authorization | Spatie Laravel Permission |
| API | REST JSON |
| Testing | Pest / PHPUnit |
| Version Control | Git & GitHub |

## 2.1 Technology Rules

- Gunakan Livewire 4 versi stabil.
- Gunakan Tailwind CSS 4.
- Gunakan Spatie Laravel Permission.
- Gunakan Laravel Eloquent ORM.
- Gunakan Laravel Form Validation.
- Gunakan Laravel Policies bila diperlukan.
- Jangan menggunakan Bootstrap.
- Jangan menggunakan jQuery.
- Jangan menggunakan library frontend yang tidak diperlukan.
- Jangan memuat Alpine.js dua kali.
- Hindari overengineering.

Jika versi Laravel yang digunakan tidak kompatibel dengan versi dependency tertentu, pilih kombinasi versi stabil yang kompatibel dan dokumentasikan versinya.

# 3. SYSTEM ARCHITECTURE

Gunakan Laravel MVC dengan pendekatan Livewire Component Architecture.

## 3.1 Architecture Layers

### Presentation Layer
- Livewire Components.
- Blade Views.
- Tailwind CSS.
- Alpine.js.

### Application Layer
- Livewire Actions.
- Controllers.
- Form Requests.
- Middleware.

### Authorization Layer
- Spatie Permission.
- Laravel Gate.
- Laravel Policy.

### Data Layer
- Eloquent Models.
- MySQL Database.
- Database Migrations.
- Database Seeders.

### API Layer
- REST API Controller.
- JSON Response.
- Session Authentication.

## 3.2 Architecture Principles

1. Pisahkan tanggung jawab setiap komponen.
2. Hindari business logic yang berulang.
3. Gunakan Eloquent relationship.
4. Terapkan authorization di backend.
5. Gunakan validasi sebelum penyimpanan.
6. Gunakan database transaction jika diperlukan.
7. Jangan membuat service layer hanya untuk membungkus operasi CRUD sederhana.
8. Prioritaskan kode yang mudah dibaca dan diuji.

# 4. DATABASE DESIGN

Gunakan tabel utama berikut.

## 4.1 Users

| Field | Type | Description |
|---|---|---|
| id | BIGINT | Primary Key |
| name | VARCHAR | Nama pengguna |
| email | VARCHAR | Email unik |
| password | VARCHAR | Password hash |
| timestamps | TIMESTAMP | Waktu data |

Role tidak perlu disimpan sebagai kolom users.role karena menggunakan Spatie Permission.

## 4.2 Roles

Menggunakan tabel bawaan Spatie:
- roles.

Role awal:
- admin.
- viewer.

## 4.3 Permissions

Menggunakan tabel bawaan Spatie:
- permissions.
- model_has_roles.
- model_has_permissions.
- role_has_permissions.

Daftar permission:

| Permission | Description |
|---|---|
| equipment.view | Melihat peralatan |
| equipment.create | Menambah peralatan |
| equipment.update | Mengubah peralatan |
| equipment.delete | Menghapus peralatan |

## 4.4 Categories

| Field | Type | Description |
|---|---|---|
| id | BIGINT | Primary Key |
| name | VARCHAR | Nama kategori |
| timestamps | TIMESTAMP | Waktu data |

Kategori dibuat melalui database seeder.

## 4.5 Equipments

| Field | Type | Description |
|---|---|---|
| id | BIGINT | Primary Key |
| code | VARCHAR | Kode unik |
| name | VARCHAR | Nama peralatan |
| category_id | BIGINT | Foreign Key |
| status | VARCHAR | active / inactive |
| timestamps | TIMESTAMP | Waktu data |

Database constraints:
- code harus unique.
- category_id merupakan foreign key.
- category_id harus merujuk kategori yang valid.
- Gunakan timestamps.

## 4.6 Entity Relationships

- User memiliki satu atau beberapa role melalui Spatie.
- Role memiliki banyak permission.
- Category memiliki banyak Equipment.
- Equipment memiliki satu Category.

# 5. RBAC — ROLE BASED ACCESS CONTROL

## 5.1 Authorization System

Gunakan Spatie Laravel Permission sebagai sistem RBAC.

Seluruh role dan permission dikelola melalui database dan database seeder.

Tidak diperbolehkan mengandalkan hardcoded role checking sebagai satu-satunya mekanisme authorization.

## 5.2 Initial Roles

### Admin

Memiliki seluruh permission:
- equipment.view
- equipment.create
- equipment.update
- equipment.delete

### Viewer

Memiliki permission:
- equipment.view

## 5.3 Permission Matrix

| Module | Admin | Viewer |
|---|---|---|
| Equipment View | Yes | Yes |
| Equipment Create | Yes | No |
| Equipment Update | Yes | No |
| Equipment Delete | Yes | No |
| Equipment API View | Yes | Yes |

## 5.4 Authorization Implementation

Gunakan:
- Spatie Permission middleware.
- Laravel Gate.
- `$user->can()`.
- Authorization pada Livewire actions.
- Authorization pada API controller.

Setiap operasi mutasi wajib memeriksa permission di backend.

Contoh konsep:

```php
abort_unless(
    auth()->user()->can('equipment.create'),
    403
);
```

Pengecekan permission wajib dilakukan pada setiap action yang sensitif, bukan hanya saat halaman dirender.

## 5.5 RBAC Scope Limitation

Untuk assessment ini:
- Role dan permission dibuat melalui seeder.
- Tidak perlu halaman manajemen role.
- Tidak perlu halaman manajemen permission.
- Tidak perlu dynamic permission editor.
- Tidak perlu multi-role management UI.

RBAC harus tetap dapat dikembangkan tanpa mengubah keseluruhan arsitektur.

# 6. AUTHENTICATION

Gunakan Laravel Session Authentication.

## 6.1 Features

- Login menggunakan email dan password.
- Logout.
- Password hashing.
- Session regeneration.
- Authentication middleware.
- Redirect setelah login.
- Proteksi halaman internal.

## 6.2 Restrictions

Tidak perlu:
- Registrasi pengguna.
- Forgot password.
- Social login.
- OAuth.
- Multi-factor authentication.

## 6.3 Login Flow

1. Pengguna membuka halaman login.
2. Mengisi email dan password.
3. Sistem melakukan autentikasi.
4. Jika berhasil, session dibuat.
5. Pengguna diarahkan ke halaman katalog.
6. Jika gagal, tampilkan pesan kesalahan.

# 7. EQUIPMENT MANAGEMENT

## 7.1 Equipment Listing

Buat halaman katalog peralatan menggunakan Livewire.

Data harus diambil melalui HTTP request ke REST API.

Persyaratan:
- Menggunakan Fetch API atau Alpine.js.
- Endpoint harus mengembalikan JSON.
- Data tidak boleh digantikan oleh query langsung dari komponen listing.
- Mendukung session authentication.

Kolom yang ditampilkan:

| Field | Description |
|---|---|
| Code | Kode peralatan |
| Name | Nama peralatan |
| Category | Kategori |
| Status | Status aktif/nonaktif |
| Action | Aksi Admin |

Hak akses:
- Admin melihat tombol tambah, edit, dan hapus.
- Viewer hanya melihat data.

Application states:
- Loading.
- Empty.
- Success.
- Error.

Tidak diperlukan halaman detail terpisah.

## 7.2 Create Equipment

Gunakan Livewire Form atau Livewire Component.

Fields:
- Code.
- Name.
- Category.
- Status.

Validation:

| Field | Rules |
|---|---|
| code | required, string, unique |
| name | required, string |
| category_id | required, exists |
| status | required, in:active,inactive |

Permission:
- equipment.create.

Setelah berhasil:
- Simpan data.
- Tampilkan notifikasi.
- Perbarui daftar.

## 7.3 Update Equipment

Gunakan Livewire untuk proses edit.

Validation:
- Code wajib.
- Name wajib.
- Category wajib.
- Status wajib.
- Code tidak boleh digunakan equipment lain.

Gunakan unique validation dengan pengecualian ID data yang sedang diedit.

Contoh:

Equipment:
- Code: EQ-001.
- Name: Laptop.

Ketika nama diubah menjadi Laptop Dell tanpa mengubah kode EQ-001, penyimpanan harus berhasil.

Permission:
- equipment.update.

## 7.4 Delete Equipment

Ketentuan:
- Hanya Admin yang dapat menghapus.
- Gunakan confirmation modal.
- Periksa permission pada backend.
- Hapus data.
- Tampilkan notifikasi.
- Refresh data listing.

Permission:
- equipment.delete.

# 8. REST API SPECIFICATION

## 8.1 Endpoint

GET /api/equipments

Purpose:
Mengembalikan seluruh daftar peralatan dalam format JSON.

Authentication:
- Session authentication.
- Hanya pengguna yang telah login.
- Tidak menggunakan public endpoint.
- Mengembalikan JSON.

Untuk implementasi session authentication yang sederhana dan same-origin, endpoint dapat didaftarkan dengan prefix `/api` pada route group yang menggunakan middleware `web` dan `auth`, atau menggunakan konfigurasi stateful API yang sesuai.

Jangan mengasumsikan route API stateless otomatis memiliki session pengguna.

## 8.2 Response Success

HTTP 200 OK.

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

## 8.3 Unauthorized Response

HTTP 401 Unauthorized.

```json
{
  "success": false,
  "message": "Unauthenticated"
}
```

## 8.4 Server Error

HTTP 500 Internal Server Error.

Gunakan format JSON yang konsisten tanpa membocorkan detail exception.

## 8.5 API Authorization

- Admin dapat mengakses API.
- Viewer dapat mengakses API.
- Pengguna belum login ditolak.
- API listing hanya membutuhkan permission equipment.view.

## 8.6 Frontend Integration

Halaman listing wajib menggunakan HTTP request ke endpoint tersebut.

Gunakan:
- Fetch API.
- Same-origin credentials.
- Session cookie.
- CSRF protection jika menggunakan request mutasi.

Pastikan respons API diproses dan ditampilkan dengan benar.

# 9. UI/UX DESIGN SYSTEM

## 9.1 Design Direction

Gunakan konsep modern SaaS dashboard.

Karakteristik:
- Clean.
- Minimalis.
- Profesional.
- Responsive.
- Konsisten.
- Mudah digunakan.

## 9.2 Color Palette

| Element | Color |
|---|---|
| Primary | Indigo |
| Background | Slate 50 |
| Surface | White |
| Main Text | Slate 900 |
| Secondary Text | Slate 500 |
| Success | Emerald |
| Danger | Rose |
| Border | Slate 200 |

## 9.3 Application Layout

Buat layout dengan:
- Sidebar.
- Topbar.
- Main content.
- User profile.
- Responsive navigation.

Jangan membuat dashboard dengan widget statistik yang tidak dibutuhkan.

## 9.4 Pages

1. Login.
2. Equipment Listing.
3. Create Equipment.
4. Edit Equipment.

## 9.5 UI Components

- Reusable buttons.
- Form inputs.
- Select dropdown.
- Status badges.
- Data table.
- Confirmation modal.
- Toast notifications.
- Loading skeleton.
- Empty state.
- Error state.

## 9.6 Responsive Design

Pastikan:
- Desktop memiliki layout sidebar.
- Mobile menggunakan responsive navigation.
- Tabel tetap mudah digunakan.
- Form tidak terpotong.
- Modal dapat digunakan di layar kecil.

# 10. LIVEWIRE DEVELOPMENT RULES

1. Gunakan Livewire 4.
2. Gunakan component-based architecture.
3. Pisahkan komponen yang memiliki tanggung jawab berbeda.
4. Gunakan Livewire validation.
5. Gunakan authorization pada setiap action.
6. Jangan percaya input dari frontend.
7. Jangan melakukan operasi mutasi tanpa authorization.
8. Gunakan loading states.
9. Hindari request yang tidak diperlukan.
10. Hindari membuat komponen terlalu besar.
11. Gunakan computed properties jika memang diperlukan.
12. Jangan menduplikasi state frontend dan backend tanpa alasan.

# 11. PROJECT DIRECTORY STRUCTURE

Gunakan struktur yang mengikuti konvensi Laravel dan Livewire.

```text
app/
├── Models/
│   ├── User.php
│   ├── Role.php
│   ├── Permission.php
│   ├── Category.php
│   └── Equipment.php
│
├── Livewire/
│   ├── Auth/
│   │   └── Login.php
│   └── Equipment/
│       ├── Index.php
│       ├── Create.php
│       └── Edit.php
│
├── Http/
│   ├── Controllers/
│   │   └── EquipmentApiController.php
│   ├── Middleware/
│   └── Requests/
│
├── Policies/
│   └── EquipmentPolicy.php
│
resources/
├── views/
│   ├── layouts/
│   ├── livewire/
│   │   ├── auth/
│   │   └── equipment/
│   └── components/
│
├── css/
│   └── app.css
│
routes/
├── web.php
└── api.php
│
database/
├── migrations/
├── seeders/
└── factories/
│
tests/
├── Feature/
└── Unit/
```

Struktur di atas merupakan panduan logis. Ikuti struktur resmi Livewire 4 apabila terdapat perbedaan konvensi pada versi yang dipakai.

# 12. DATABASE SEEDER

## 12.1 Roles

Buat:
- admin.
- viewer.

## 12.2 Permissions

Buat:
- equipment.view.
- equipment.create.
- equipment.update.
- equipment.delete.

## 12.3 Role Assignment

Admin:
- Semua permission.

Viewer:
- equipment.view.

## 12.4 Categories

Contoh:
- Elektronik.
- Furniture.
- Peralatan Kantor.
- Perlengkapan.

## 12.5 Demo Accounts

Admin:
- Email: admin@example.com
- Password: password

Viewer:
- Email: viewer@example.com
- Password: password

Gunakan password hashing.

Akun tersebut hanya untuk local development dan pengujian.

Seeder harus idempotent agar dapat dijalankan ulang tanpa menggandakan role, permission, atau kategori.

# 13. AUTOMATED TESTING

Wajib membuat dan menjalankan tiga automated test dari dokumen assessment.

## Test 1 — Viewer Cannot Modify Equipment

Scenario:
1. Buat pengguna Viewer.
2. Buat equipment.
3. Login sebagai Viewer.
4. Kirim request update melalui backend.
5. Periksa respons.

Expected:
- HTTP 403 Forbidden.
- Data tidak berubah.

Pengujian sebaiknya dilakukan melalui endpoint atau Livewire action yang benar-benar melakukan mutasi.

## Test 2 — Duplicate Equipment Code Rejected

Scenario:
1. Buat equipment dengan kode EQ-001.
2. Login sebagai Admin.
3. Tambahkan equipment lain dengan kode EQ-001.
4. Periksa validasi.

Expected:
- Validation error.
- Data duplikat tidak tersimpan.

## Test 3 — Update Without Changing Code

Scenario:
1. Buat equipment EQ-001.
2. Login sebagai Admin.
3. Ubah nama equipment.
4. Jangan mengubah kode.
5. Simpan.

Expected:
- Update berhasil.
- Kode tetap EQ-001.
- Nama berhasil diperbarui.

## Additional Tests

Tambahkan jika waktu memungkinkan:
- Login berhasil.
- Login gagal.
- API menolak unauthenticated request.
- Admin dapat CRUD.
- Viewer dapat melihat data.
- Viewer tidak dapat menghapus.
- Viewer tidak dapat membuat data.
- Kategori tidak valid ditolak.

## Testing Commands

Gunakan perintah sesuai framework testing yang dipilih.

```bash
php artisan test
```

Pastikan seluruh automated test benar-benar dijalankan.

# 14. SECURITY REQUIREMENTS

Implementasikan:
- Authentication middleware.
- Spatie permission middleware.
- Backend authorization.
- CSRF protection.
- Password hashing.
- Input validation.
- Eloquent ORM.
- Mass assignment protection.
- Secure session handling.
- Safe error handling.

Jangan:
- Menaruh password pribadi dalam repository.
- Menaruh API key pribadi dalam repository.
- Mengandalkan frontend authorization.
- Membiarkan Viewer memanggil action mutasi.
- Mengembalikan exception internal kepada pengguna.

# 15. README & GITHUB

Repository wajib Private.

Isi:
- Source code.
- Migration.
- Seeder.
- Factories.
- Tests.
- README.
- Git commit history.

README harus berisi:
1. Project overview.
2. Technology stack.
3. Requirements.
4. Installation guide.
5. Environment configuration.
6. Database setup.
7. Migration and seeder commands.
8. Demo credentials.
9. Application startup.
10. API documentation.
11. Testing instructions.

Undang GitHub account `timddms` sebagai collaborator.

# 16. FINAL SUBMISSION

Tiga tautan wajib disiapkan.

## 16.1 GitHub Repository

Repository Private dengan seluruh source code.

## 16.2 Video Demo

Maksimal 3 menit.

Konten:
- Login Admin.
- Login Viewer.
- Equipment CRUD.
- Pembatasan akses Viewer.
- Penolakan kode duplikat.
- Responsive UI.

## 16.3 PDF Documentation

Maksimal 2 halaman.

Isi:
- Layanan AI dan model.
- Pernyataan penggunaan AI gratis.
- Bantuan AI.
- Pemeriksaan kode.
- Perbaikan kode.
- Hasil testing.
- Lama pengerjaan.
- Kendala.
- Maksimal tiga cuplikan percakapan AI.

Google Drive:
- Access: Restricted.
- Permission: Viewer.
- Berikan akses kepada timddms@gmail.com.

Aplikasi cukup berjalan secara lokal. Hosting tidak diwajibkan.

# 17. DEVELOPMENT ROADMAP

## PHASE 1 — FOUNDATION

- Setup Laravel.
- Install Livewire 4.
- Setup Tailwind CSS 4.
- Configure Vite.
- Setup MySQL.
- Migration.
- Install Spatie Permission.
- Create roles and permissions.
- Seeder.
- Authentication.

## PHASE 2 — BACKEND

- Equipment model.
- Category model.
- Eloquent relationships.
- CRUD logic.
- Backend validation.
- Authorization.
- REST API.
- API session authentication.

## PHASE 3 — FRONTEND

- Application layout.
- Login page.
- Sidebar.
- Equipment listing.
- HTTP API integration.
- Create form.
- Edit form.
- Delete confirmation.
- Notifications.
- Loading states.
- Empty states.
- Error states.
- Responsive design.

## PHASE 4 — QUALITY ASSURANCE

- Automated tests.
- Manual CRUD.
- RBAC testing.
- API testing.
- Responsive testing.
- Bug fixing.
- Security review.

## PHASE 5 — DELIVERY

- README.
- GitHub repository.
- Collaborator invitation.
- Video demo.
- PDF documentation.
- Final submission.

# 18. DEFINITION OF DONE

Project dinyatakan selesai apabila:

- [ ] Laravel berhasil dijalankan.
- [ ] Livewire 4 berhasil diintegrasikan.
- [ ] Tailwind CSS 4 berhasil dikonfigurasi.
- [ ] Spatie Permission berhasil diintegrasikan.
- [ ] Admin dan Viewer tersedia.
- [ ] Permission berhasil di-seed.
- [ ] Login dan logout berjalan.
- [ ] Admin dapat melakukan CRUD.
- [ ] Viewer hanya dapat melihat data.
- [ ] Authorization berjalan di backend.
- [ ] Duplicate code ditolak.
- [ ] Update tanpa mengganti kode berhasil.
- [ ] REST API mengembalikan JSON.
- [ ] API menolak pengguna belum login.
- [ ] Halaman listing menggunakan HTTP API.
- [ ] Loading state tersedia.
- [ ] Empty state tersedia.
- [ ] Error state tersedia.
- [ ] Confirmation modal tersedia.
- [ ] Desktop responsive.
- [ ] Mobile responsive.
- [ ] Tiga automated test wajib berhasil.
- [ ] Manual CRUD testing selesai.
- [ ] README lengkap.
- [ ] Repository Private.
- [ ] Video demo selesai.
- [ ] PDF dokumentasi selesai.

---

# 19. FINAL DEVELOPMENT PRINCIPLES

1. Dokumen assessment DDMS merupakan sumber requirement utama.
2. Jangan menambahkan fitur yang tidak diminta.
3. Gunakan Laravel, Livewire 4, dan Tailwind CSS 4.
4. Gunakan Spatie Permission untuk RBAC.
5. Jangan melakukan overengineering.
6. Prioritaskan keamanan backend.
7. Halaman listing wajib mengambil data melalui HTTP API.
8. Semua automated test wajib dijalankan.
9. Semua kode AI harus diperiksa dan dipahami.
10. Gunakan layanan AI gratis sesuai ketentuan tes.
11. Prioritaskan penyelesaian tepat waktu.
12. Dokumentasikan setiap keputusan teknis yang penting.

**FINAL GOAL**

Menghasilkan aplikasi katalog peralatan kantor yang sederhana, profesional, aman, teruji, mudah dipahami, dan memenuhi seluruh persyaratan seleksi programmer DDMS.