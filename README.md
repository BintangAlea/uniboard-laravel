# UniBoard – Sistem Informasi & Pengumuman Akademik Terpadu

**UniBoard** adalah platform CMS *mini blog* berbasis web yang dirancang sebagai pusat publikasi informasi dan pengumuman akademik kampus terpadu. Aplikasi ini memisahkan secara jelas antara **antarmuka publik (Mahasiswa)** dan **antarmuka management dashboard (Admin/Pengelola Konten)** dengan fokus pada keterbacaan berita yang tinggi, kategorisasi yang rapi, pengelolaan arsip (*Soft Delete*), notifikasi pengumuman otomatis melalui antrean (*Queue*), serta kemudahan mengunggah (Admin) dan mengunduh (Mahasiswa) berkas pengumuman resmi.

> Blueprint lengkap arsitektur, konvensi kode materi kelas, daftar route, dan alur teknis tersedia di [RANCANGAN.md](RANCANGAN.md).

---

## ✨ Daftar Fitur Utama

### 🎓 Antarmuka Publik (Mahasiswa)
- **Portal Berita & Pengumuman Terbit**: Membaca daftar pengumuman resmi yang berstatus terbit (`is_published = true`) tanpa perlu login, lengkap dengan pagination.
- **Pencarian & Filter Kategori**: Mencari pengumuman berdasarkan kata kunci (`?q=...`) dan memfilter berita berdasarkan kategori (`/kategori/{slug}` atau `?category=...`).
- **Detail Berita Fokus Baca**: Halaman baca (`/pengumuman/{slug}`) dengan tipografi yang nyaman, metadata penulis & kategori, serta tampilan gambar sampul (*thumbnail*).
- **Unduh Berkas Pengumuman Resmi**: Mengunduh dokumen resmi (PDF/DOCX/XLSX/ZIP) dari penyimpanan privat (`local` disk) menggunakan nama file asli (`/pengumuman/{slug}/download`).
- **Preferensi Bacaan (Session & Cookie)**: Menyimpan preferensi tampilan/bacaan mahasiswa (kategori favorit, jumlah berita per halaman, ukuran teks baca) pada Cookie & Session.
- **Registrasi, Login & Notifikasi Mahasiswa**: Mahasiswa dapat mendaftar/login untuk menerima notifikasi pengumuman baru melalui **Email** dan **In-App Database Notification** (`/notifikasi`) serta menandainya sebagai sudah dibaca.

### 🛡️ Dashboard Admin (Pengelola Konten)
- **Dashboard Statistik (`/admin`)**: Ringkasan jumlah berita terbit, *draft*, arsip (*trash*), kategori aktif/terhapus, total mahasiswa, dan status pekerjaan antrean.
- **Manajemen Kategori (`/admin/categories`)**: CRUD kategori lengkap dengan *Soft Delete* (Trash, Restore, dan Force Delete permanen).
- **Manajemen Berita & Pengumuman (`/admin/posts`)**: CRUD berita (`draft` / `published`), *Soft Delete* (Trash, Restore, dan Force Delete permanen yang sekaligus membersihkan berkas fisik di storage).
- **Upload Media Publik & Berkas Privat**: Mengunggah *thumbnail* berita ke disk `public` (`storage/app/public`) dan berkas pengumuman resmi ke disk `local` (`storage/app/private`).
- **Trigger Notifikasi Pengumuman ke Queue**: Mengirim notifikasi pengumuman baru ke seluruh akun Mahasiswa secara asynchronous melalui database queue (`jobs`).
- **Import & Export**: Import pengumuman dari template Excel sebagai draft, serta export daftar pengumuman ke Excel dan PDF.
- **DataTable Admin**: Tabel berita server-side dengan pencarian, pengurutan, dan pagination menggunakan Yajra Laravel DataTables.

---

## 🧩 Pemetaan Fitur Teknis

Aplikasi dibangun menggunakan **Laravel `^13.17`**, **PHP `^8.3`**, **Bootstrap `5.3.8`** (dan **Vite `^8.0.0`** + **Tailwind CSS `^4.0.0`**), dengan pemetaan implementasi teknis sebagai berikut:

| No. | Komponen penilaian | Lokasi dan implementasi |
| :---: | :--- | :--- |
| 1 | Routing & Controller | `routes/web.php`; `app/Http/Controllers/` (Public, Auth, Admin, Export/Import, DataTable, Notification). Route memakai group `prefix()`/`name()` dan middleware. |
| 2 | Blade Template | `resources/views/layouts/public.blade.php`, `resources/views/layouts/admin.blade.php`, serta `resources/views/public/`, `resources/views/admin/`, `resources/views/auth/`, `resources/views/partials/`. Layout mahasiswa dan admin terpisah; form memakai `@csrf`, `@method`, `@error`, dan `old()`. |
| 3 | Request & Validation | `$request->validate()` di `LoginController`, `PublicPostController`, `AdminCategoryController`, `AdminPostController`, dan `AdminExportImportController`; kesalahan ditampilkan melalui `resources/views/partials/alerts.blade.php` dan validasi per-field. |
| 4 | Session / Cookie | `app/Http/Controllers/PublicPostController.php`; flash message melalui redirect, preferensi kategori/ukuran huruf/jumlah per halaman disimpan pada Session dan Cookie JSON. |
| 5 | Database (Model) | `app/Models/User.php`, `Category.php`, `Post.php`; mass assignment melalui `$fillable`, casts, dan accessor role. |
| 6 | CRUD & Soft Delete | `app/Http/Controllers/AdminCategoryController.php`, `AdminPostController.php`; `app/Models/Category.php` dan `Post.php` memakai `SoftDeletes`, termasuk Trash, Restore, Force Delete, dan penghapusan berkas terkait. |
| 7 | Database Relationship | Relasi `hasMany`/`belongsTo` di `app/Models/User.php`, `Category.php`, `Post.php`; eager loading pada controller publik dan admin. |
| 8 | Authentication | `app/Http/Controllers/LoginController.php`, `app/Models/User.php`, `app/Helpers/BantuanAuthHelper.php`; login manual, registrasi mahasiswa, logout, regenerasi/invalidation session. |
| 9 | Middleware & Authorization | `app/Http/Middleware/CekRole.php`, alias pada `bootstrap/app.php`, dan proteksi group Admin serta notifikasi di `routes/web.php`. Role yang tidak sesuai menerima HTTP 403. |
| 10 | File Management (Upload/Public/Private/Download) | `config/filesystems.php`; upload di `AdminPostController.php`; thumbnail di `storage/app/public/posts/thumbnails`; lampiran privat di `storage/app/private/announcements/attachments`; download melalui `PublicPostController.php`. |
| 11 | Mail / Notification / Queue | `app/Mail/NewAnnouncementMail.php`, `app/Notifications/NewAnnouncementNotification.php`, `resources/views/emails/new-announcement.blade.php`, tabel queue pada `database/migrations/0001_01_01_000002_create_jobs_table.php`. Notification memakai `ShouldQueue` dan channel mail/database. |
| 12 | Migration, Factory & Seeder | `database/migrations/`, `database/factories/`, `database/seeders/DatabaseSeeder.php`; migrasi menyertakan perubahan nama lampiran agar skema mengikuti rancangan. |
| 13 | Export / Import Excel & PDF | `app/Http/Controllers/AdminExportImportController.php`, `app/Exports/PostsExport.php`, `app/Imports/PostsImport.php`, `resources/views/admin/posts/pdf.blade.php`; impor XLSX dibuat sebagai draft agar admin dapat meninjau sebelum publikasi. |
| 14 | DataTable | `app/Http/Controllers/AdminPostDataTableController.php`, `resources/views/admin/posts/datatable.blade.php`; Yajra DataTables memproses pencarian, pengurutan, dan pagination server-side. |

### Ringkasan Queue dan Email

Konfigurasi lokal menggunakan `QUEUE_CONNECTION=database` dan `MAIL_MAILER=log` secara default. Jalankan `php artisan queue:work` agar job diproses; untuk mengirim email sungguhan, isi konfigurasi SMTP pada `.env`. Sebelum demo, jalankan `php artisan storage:link` agar thumbnail publik dapat dimuat.

---

## 🗄️ Diagram ERD

```mermaid
erDiagram
    users ||--o{ posts : "menulis (user_id)"
    categories ||--o{ posts : "mengelompokkan (category_id)"
    users ||--o{ notifications : "menerima (notifiable_id)"

    users {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at "nullable"
        string password
        string role "admin | mahasiswa (default: mahasiswa)"
        string remember_token "nullable"
        timestamp created_at
        timestamp updated_at
    }

    categories {
        bigint id PK
        string name
        string slug UK
        text description "nullable"
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at "nullable (SoftDeletes)"
    }

    posts {
        bigint id PK
        bigint category_id FK
        bigint user_id FK
        string title
        string slug UK
        longtext content
        string thumbnail_path "nullable (disk public)"
        string attachment_path "nullable (disk local / private)"
        string attachment_name "nullable (nama asli berkas)"
        boolean is_published "default: false"
        timestamp published_at "nullable"
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at "nullable (SoftDeletes)"
    }

    notifications {
        uuid id PK
        string type
        string notifiable_type
        bigint notifiable_id
        text data "JSON payload pengumuman"
        timestamp read_at "nullable"
        timestamp created_at
        timestamp updated_at
    }

    jobs {
        bigint id PK
        string queue
        longtext payload
        tinyint attempts
        int reserved_at "nullable"
        int available_at
        int created_at
    }
```

---

## 🚀 Langkah Instalasi & Menjalankan Proyek di Lokal

### Prasyarat
- PHP `>= 8.3`
- Ekstensi PHP `zip`, `gd`, `xml`, `xmlreader`, `simplexml`, `iconv`, dan `zlib` aktif (dibutuhkan oleh Excel/PDF).
- Composer
- Node.js & NPM
- SQLite atau MySQL

### Langkah-langkah

1. **Clone repository dan masuk ke folder proyek**
   ```bash
   git clone <url-repository-anda> uniboard-laravel
   cd uniboard-laravel
   ```

2. **Install dependensi PHP**
   ```bash
   composer install
   ```

3. **Salin dan konfigurasi `.env`**
   - Linux / macOS / Git Bash:
     ```bash
     cp .env.example .env
     ```
   - Windows PowerShell:
     ```powershell
     Copy-Item .env.example .env
     ```
   Sesuaikan konfigurasi database (`DB_CONNECTION=sqlite` atau `mysql`), `QUEUE_CONNECTION=database`, dan pengaturan `MAIL_*` (misalnya `MAIL_MAILER=log` atau SMTP Mailtrap) di dalam `.env`.

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Jalankan migrasi dan seeder database** pada database lokal kosong/khusus demo
   ```bash
   php artisan migrate:fresh --seed
   ```
   > `migrate:fresh` menghapus seluruh tabel dan data pada database yang dikonfigurasi. Jangan jalankan pada database bersama/produksi; untuk database yang sudah berisi data gunakan `php artisan migrate --seed`.

6. **Buat symbolic link storage publik** *(wajib untuk menampilkan gambar thumbnail dari disk `public`)*
   ```bash
   php artisan storage:link
   ```

7. **Install dependensi frontend dan build asset** *(opsional bila memakai bundling Vite)*
   ```bash
   npm install
   npm run build
   ```

8. **Jalankan Queue Worker** *(pada terminal terpisah untuk memproses antrean email & notifikasi pengumuman)*
   ```bash
   php artisan queue:work
   ```

9. **Jalankan server pengembangan lokal**
   ```bash
   php artisan serve
   ```
   Buka aplikasi di browser pada `http://127.0.0.1:8000`.

---

## 🔐 Akun Demo untuk Pengujian

| Role | Email | Password | Akses |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@uniboard.ac.id` | `password` | Dashboard Admin (`/admin`), CRUD + Soft Delete Kategori & Berita, Upload Berkas, Trigger Notifikasi |
| **Mahasiswa** | `mahasiswa@uniboard.ac.id` | `password` | Portal Publik (`/`), Unduh Berkas Resmi, Preferensi Bacaan, Halaman Notifikasi (`/notifikasi`) |

> **Catatan**: Ganti seluruh kredensial default sebelum melakukan *deployment* ke lingkungan produksi.
