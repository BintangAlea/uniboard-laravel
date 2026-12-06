# RANCANGAN MASTER — UniBoard: Sistem Informasi & Pengumuman Akademik Terpadu

- **Project Title**: UniBoard – Sistem Informasi & Pengumuman Akademik Terpadu
- **Theme**: Portal Pengumuman & Berita Kampus (Mini Blog)
- **Deskripsi**: Platform CMS mini blog berbasis web sebagai pusat publikasi informasi kampus terpadu yang memisahkan antarmuka publik (Mahasiswa tanpa login maupun Mahasiswa terdaftar untuk notifikasi & preferensi) dan antarmuka management dashboard (Admin/Pengelola Konten). Fokus pada keterbacaan berita yang tinggi, kategorisasi yang jelas, pengelolaan arsip (Soft Delete), notifikasi pengumuman otomatis via antrean (Queue), serta kemudahan mengunggah (Admin) dan mengunduh (Mahasiswa) berkas pengumuman resmi.
- **Sumber Referensi Materi Kelas**: Seluruh standar sintaks pada Bagian A dianalisis langsung dari proyek `class_material/22463_[M12] iNTRO TO MIGRATION/`.

---

## BAGIAN A — STANDAR CARA KODING (Berdasarkan `class_material`)

Berikut adalah hasil analisis teknis gaya dan sintaks kode pada `class_material/22463_[M12] iNTRO TO MIGRATION/` untuk 12 topik utama yang wajib diikuti saat mengimplementasikan UniBoard:

### 1. Routing dan Controller

- **Gaya Routing (`routes/web.php`)**:
  - Materi kelas menggunakan **manual explicit routes** yang dikelompokkan dengan `Route::prefix('...')->group(function () { ... })` (tidak memakai `Route::resource()`).
  - Untuk penamaan route (*named routes*), digunakan `->name('prefix.')` pada grup lalu `->name('aksi')` pada tiap endpoint, seperti pada grup `exportimport`:
    ```php
    Route::prefix('exportimport')->name('exportimport.')->group(function () {
        Route::get('/', [ExportImportController::class, 'index'])->name('index');
        Route::post('/import', [ExportImportController::class, 'importExcel'])->name('import.store');
    });
    ```
  - Parameter route ditulis dengan `{id}` / `{slug}` (atau opsional `{namasaya?}`), dan proteksi grup memakai `->middleware(['CekRole:admin'])`.
- **Struktur Controller (`app/Http/Controllers/*.php`)**:
  - Setiap controller meng-extend `App\Http\Controllers\Controller`.
  - Method mengikuti pola aksi CRUD standar (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`) dengan parameter `Request $request` (seperti pada `TutorDB.php`, `TutorFormController.php`, `GaleriController.php`, `LoginController.php`).
  - Respon method mengembalikan `view('folder.file', compact(...))`, `redirect('...')->with('pesan', '...')`, `redirect()->back()->with('pesan', '...')`, atau `Storage::disk('local')->download(...)`.

### 2. Blade Template

- **Layouting (`resources/views/layout/main.blade.php`)**:
  - Menggunakan **Blade Template Inheritance** (`@extends('layout.main')`, `@yield('pesanpesan')`, `@yield('konten')`, dan `@section('...') ... @endsection`), **bukan** `@component` / `<x-layout>`.
  - Seluruh view fungsional (`auth/login.blade.php`, `tutordb/buku.blade.php`, `tutordb/edit.blade.php`, `galeri/upload.blade.php`, `toko/index.blade.php`, `exportimport/index.blade.php`) memakai **Bootstrap 5.3.8 CDN** (`container`, `row`, `col`, `navbar`, `alert`, `table`, `form-control`, `btn`). *(Starter `welcome.blade.php` juga menyertakan `@vite(['resources/css/app.css', 'resources/js/app.js'])` dengan Tailwind CSS v4).*
- **Menampilkan Data & Error**:
  - Output data memakai `{{ $variabel }}`, perulangan `@foreach` dan `@forelse ... @empty ... @endforelse` (`toko/index.blade.php`), kondisi `@if ... @else ... @endif`, serta nomor urut `{{ $loop->iteration }}` (`exportimport/pdf.blade.php`).
  - Pemanggilan URL & aset memakai `{{ url('...') }}`, `{{ route('...') }}`, dan `{{ asset('...') }}`.
  - Menampilkan seluruh error validasi (`@if ($errors->any()) @foreach ($errors->all() as $pesanError) ... @endforeach @endif`), error per-field (`@error('field') {{ $message }} @enderror`), *sticky input* (`value="{{ old('field') }}"`), dan *flash message* (`@if (null !== session('pesan')) {{ session('pesan') }} @endif`).
  - Form mutasi memakai `@csrf` (`toko/index.blade.php`) serta method spoofing `@method('PUT')` dan `@method('DELETE')` (`tutordb/edit.blade.php`, `tutordb/buku.blade.php`). *(Catatan: beberapa demo form di kelas melewatkan `@csrf`, namun pada UniBoard `@csrf` **wajib** dipasang di semua form `POST`/`PUT`/`DELETE`).*

### 3. Request dan Validation

- **Pola Validasi di Materi Kelas**:
  - Validasi dilakukan **langsung di dalam method Controller** menggunakan `$request->validate([...], [custom_messages], [custom_attributes])` — materi kelas **tidak** memisahkan class `FormRequest` di `app/Http/Requests/`.
  - Contoh dari `TutorFormController.php` & `GaleriController.php`:
    ```php
    $request->validate([
        'title' => 'required|max:200',
        'attachments.*' => 'mimes:pdf,docx,xlsx|max:5120',
    ], [
        'title.required' => 'Isian :attribute harus diisi',
    ], [
        'title' => 'Judul Pengumuman',
    ]);
    ```
  - Untuk aturan validasi kompleks/khusus, materi kelas membuat class rule di `app/Rules/` yang mengimplementasikan `Illuminate\Contracts\Validation\ValidationRule` (pola `CekKodeBukuValidation.php` dengan `validate(string $attribute, mixed $value, Closure $fail): void`).
  - Pembacaan input memakai `$request->all()`, `$request->only([...])`, `$request->except([...])`, `$request->nama_input`, dan `$request->file('...')`.

### 4. Session dan Cookie

- **Session (`TutorFormController.php`)**:
  - Menggunakan Facade `Illuminate\Support\Facades\Session`:
    - Simpan/ubah: `Session::put('key', $value)` dan `Session::push('key', $value)` (mendukung *dot-notation* seperti `kelasmhs.inf`).
    - Baca & cek: `Session::get('key', 'default')` dan `Session::has('key')`.
    - Hapus: `Session::remove('key')` dan `Session::flush()`.
  - Catatan alternatif di materi kelas: helper `session()->put(...)` / `session()->get(...)` dan `$request->session()->put(...)`.
  - **Flash Session**: `return redirect()->back()->with('pesan', '...')` (dibaca di Blade lewat `session('pesan')`).
- **Cookie (`TutorFormController.php` baris 89, 134–136, 149)**:
  - Set cookie pada response redirect menggunakan `->withCookie(cookie('nama_cookie', json_encode($data), 60))` (nilai array/asosiatif di-encode dengan `json_encode`, durasi dalam menit).
  - Membaca cookie menggunakan `$request->cookie('nama_cookie', 'default')` dan `json_decode($hasilcookie, true)`.
  - Menghapus cookie menggunakan `return redirect(...)->withoutCookie('nama_cookie')`.
  - *(Bila diperlukan set cookie pada response non-redirect/fleksibel, `Cookie::queue(...)` juga dapat digunakan sebagai pelengkap standar Laravel).*

### 5. Database (Model)

- **Konfigurasi Properti Model (`Book.php`, `Genre.php`, `Toko.php`, `Users.php`, `User.php`)**:
  - Mendeklarasikan `$table`, `$connection`, `$primaryKey`, `$incrementing`, `$timestamps` secara eksplisit bila berbeda dari default (atau untuk kejelasan).
  - **Mass Assignment**: Materi kelas menampilkan dua cara di `Book.php`:
    - Cara Laravel 13 (atribut PHP 8): `#[Fillable(['col1', 'col2'])]` (`Illuminate\Database\Eloquent\Attributes\Fillable`).
    - Cara standar properti class (yang diberi catatan "cara lama"): `protected $fillable = ['col1', 'col2'];`.
    - *(Pada implementasi UniBoard dapat memakai `#[Fillable([...])]` atau `protected $fillable = [...]` secara konsisten).*
  - **Casting Kolom (`User.php` baris 25–31)**: menggunakan method `protected function casts(): array` (mis. `'email_verified_at' => 'datetime'`, `'password' => 'hashed'`, `'is_published' => 'boolean'`, `'published_at' => 'datetime'`).
  - **Virtual Column / Accessor (`Users.php` baris 17–32)**: `$appends = ['role_text']` dengan `public function getRoleTextAttribute()`.
- **Query Builder vs Eloquent (`TutorDB.php` & `TutorDB.php.bak`)**:
  - Materi kelas memperlihatkan evolusi dari Raw SQL (`DB::select`) & Query Builder (`DB::table('book as b')->select([...])->join(...)->get()`) menuju **Eloquent ORM** (`Book::from('book as b')->select([...])->join(...)->where(fn($q) => ...)->get()`, `Book::find($id)`, `Book::create($request->all())`, `$model->update($request->all())`).
  - UniBoard menggunakan **Eloquent ORM** sebagai standar utama di seluruh controller.

### 6. CRUD dan Soft Delete

- **Pola CRUD & Soft Delete (`Book.php` & `TutorDB.php`)**:
  - Mengaktifkan soft delete dengan `use SoftDeletes;` (`Illuminate\Database\Eloquent\SoftDeletes`) pada model yang tabelnya memiliki kolom `deleted_at` (`categories` dan `posts`).
  - Menampilkan seluruh data termasuk yang terhapus: `Model::withTrashed()->orderBy('id', 'desc')->get()`.
  - Mencari data termasuk yang terhapus: `Model::withTrashed()->find($id)` atau `Model::withTrashed()->findOrFail($id)`.
  - Menghapus sementara (Trash) & memulihkan (Restore):
    ```php
    $post->delete();    // mengisi deleted_at
    $post->restore();   // mengembalikan deleted_at menjadi null
    ```
    *(Di `TutorDB::destroy()`, keduanya digabung dengan pengecekan `if ($model->trashed()) { $model->restore(); } else { $model->delete(); }`; di UniBoard kita pisahkan atau sediakan rute eksplisit untuk `destroy` [soft delete], `restore`, dan `forceDelete` agar manajemen Trash Admin lebih jelas dan aman).*
  - Menghapus permanen dari database (dibutuhkan untuk membersihkan arsip permanen & file storage terkait):
    ```php
    $post->forceDelete();
    ```

### 7. Database Relationship

- **Relasi Eloquent (`Book.php`, `Genre.php`, `Toko.php`, `Users.php`)**:
  - `hasMany` (1-to-Many parent -> child):
    ```php
    public function Posts()
    {
        return $this->hasMany(Post::class, 'category_id', 'id');
    }
    ```
  - `belongsTo` (child -> parent):
    ```php
    public function Category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
    ```
  - `belongsToMany` dengan tabel pivot (`withPivot()`, `orderByPivot()`, `as('aliaspivot')`, `attach()`, `updateExistingPivot()`, `detach()`) dicontohkan di `Toko.php` & `TokoController.php`.
  - Penamaan method relasi di materi kelas memakai **PascalCase** (`Category()`, `Posts()`, `Author()`), sedangkan pemanggilan di Blade memakai null-safe operator bila parent bisa null/trashed: `{{ $post->Category?->name ?? 'Tanpa Kategori' }}` (`exportimport/pdf.blade.php` baris 138).
- **Eager Loading**:
  - Memakai `with('Relasi')` atau `with(['Relasi1', 'Relasi2'])` untuk mencegah *N+1 query*, seperti `Book::with('Genre')->orderBy("id")->get()` pada `ExportImportController.php` baris 56 dan `BooksSheetExport.php` baris 26.

### 8. Authentication

- **Autentikasi Manual (`README_AUTH.md`, `config/auth.php`, `LoginController.php`, `BantuanAuthHelper.php`)**:
  - Materi kelas menggunakan **sistem login manual Laravel** (`Auth::guard('web')->attempt(...)`), **bukan** starter kit seperti Breeze/Jetstream/Fortify.
  - Model user wajib `extends Authenticatable` (`Illuminate\Foundation\Auth\User as Authenticatable`), dan `config/auth.php` mengarahkan `providers.users.model` ke `App\Models\User::class`.
  - Jika nama kolom password tidak standar, override `getAuthPasswordName()` di model.
  - Pada controller login, `$credential` berisi kolom identitas (pada UniBoard: `'email' => $request->email`) dan **wajib** key `'password' => $request->password`, lalu diverifikasi dengan `Auth::guard('web')->attempt($credential)` + `$request->session()->regenerate()`.
  - Untuk **Register Mahasiswa**, input divalidasi lalu dibuat via `User::create([...])` dengan password ter-hash (`casts()` `'password' => 'hashed'` di `User.php`), kemudian langsung login via `Auth::guard('web')->login($user)`.
  - Logout memakai `Auth::guard('web')->logout()`, `$request->session()->invalidate()`, dan `$request->session()->regenerateToken()`.
  - Helper global di `app/Helpers/BantuanAuthHelper.php` (didaftarkan di `composer.json` -> `autoload.files`): `sudahLogin()` dan `getAuthUser()`.

### 9. Middleware dan Authorization

- **Custom Middleware (`app/Http/Middleware/CekRole.php` & `bootstrap/app.php`)**:
  - Dibuat dengan `php artisan make:middleware CekRole` dan didaftarkan alias-nya di `bootstrap/app.php`:
    ```php
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'CekRole' => CekRole::class,
        ]);
    })
    ```
  - Logika `CekRole::handle(Request $request, Closure $next, ...$boleh)`:
    1. Jika `getAuthUser() == false`, `return redirect('login');`.
    2. Loop `$boleh`: jika `getAuthUser()->role_text == $b` (atau `$user->role == $b`), lanjutkan `return $next($request);`.
    3. Jika role tidak cocok, `abort(403);`.
  - Materi kelas **tidak** memakai `Gate` atau `Policy`; otorisasi sepenuhnya menggunakan middleware `CekRole` (misal `->middleware(['CekRole:admin'])` atau `->middleware(['CekRole:mahasiswa,admin'])`) dan pengecekan kepemilikan/status di controller.

### 10. File Management

- **Pemisahan Disk `public` vs `local` (`config/filesystems.php`, `GaleriController.php`, `galeri/upload.blade.php`)**:
  - **Disk `public`** (`storage/app/public`, diakses publik via `public/storage` setelah `php artisan storage:link`):
    - Digunakan untuk **thumbnail berita** (`thumbnail_path`).
    - Simpan: `$path = $request->file('thumbnail')->storeAs('posts/thumbnails', $namaFile, 'public');` (nama acak `Str::random(8) . '.' . $ext`).
    - Tampilkan di Blade: `<img src="{{ asset('storage/' . $post->thumbnail_path) }}">`.
    - Hapus saat ganti/forceDelete: `Storage::disk('public')->delete($post->thumbnail_path)`.
  - **Disk `local` / Private** (`storage/app/private`):
    - Digunakan untuk **berkas pengumuman resmi** (`attachment_path` & `attachment_name`) agar tidak bisa diakses langsung tanpa melewati controller.
    - Simpan: `$path = $request->file('attachment')->storeAs('announcements/attachments', $namaFile, 'local');`.
    - Unduh lewat controller: `return Storage::disk('local')->download($post->attachment_path, $post->attachment_name);`.
    - Hapus saat ganti/forceDelete: `Storage::disk('local')->delete($post->attachment_path)`.

### 11. Mail, Notification, dan Queue

- **Mail (`app/Mail/BeritaMail.php` & `app/Http/Controllers/SuratController.php`)**:
  - Menggunakan class `Mailable` dengan trait `use Queueable, SerializesModels;`, method `envelope()` (`new Envelope(subject: ..., replyTo: [...])`), `content()` (`new Content(view: '...', with: [...])`), dan `attachments()` (`Attachment::fromPath(...)`).
  - Pengiriman memakai Facade `Mail::to(...)->send(new ...)` dan preview di browser dengan mengembalikan `new BeritaMail(...)`.
  - Konfigurasi `.env` memakai `MAIL_MAILER=smtp` (atau `log` saat development tanpa SMTP server).
- **Notification & Queue (`User.php`, `0001_01_01_000002_create_jobs_table.php`, `.env`)**:
  - `User.php` di materi kelas sudah memakai trait `use Notifiable;` (`Illuminate\Notifications\Notifiable`).
  - `BeritaMail.php` sudah meng-import `Illuminate\Contracts\Queue\ShouldQueue`, `.env` sudah mengonfigurasi `QUEUE_CONNECTION=database`, dan migrasi `jobs` (`jobs`, `job_batches`, `failed_jobs`) sudah tersedia.
  - Pada UniBoard, fitur notifikasi pengumuman baru diwujudkan dengan membuat class `App\Notifications\NewAnnouncementNotification extends Notification implements ShouldQueue` (`use Queueable;`) dengan channel:
    ```php
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }
    ```
    Method `toMail(object $notifiable): MailMessage` mengirim email pengumuman resmi ke mahasiswa, dan `toArray(object $notifiable): array` menyimpan ringkasan pengumuman ke tabel `notifications`. Pengiriman massal ke mahasiswa (`Notification::send($students, new NewAnnouncementNotification($post))`) masuk ke tabel `jobs` dan diproses di background oleh `php artisan queue:work`.

### 12. Migration, Factory, dan Seeder

- **Migration (`README_MIGRATION.md`, `database/migrations/*.php`)**:
  - Menggunakan anonymous class `return new class extends Migration` dengan method `up()` (`Schema::create` / `Schema::table`) dan `down()` (`Schema::dropIfExists` / `Schema::dropColumns`).
  - `README_MIGRATION.md` menekankan disiplin `up()`/`down()` agar bisa di-rollback bersih (`migrate:fresh` / `migrate:rollback`).
- **Factory (`database/factories/UserFactory.php`)**:
  - Class di `database/factories/` meng-extend `Illuminate\Database\Eloquent\Factories\Factory`, mendefinisikan `definition(): array` menggunakan helper `fake()->...` (FakerPHP), serta menyediakan *state method* bila diperlukan (misal `admin()`, `mahasiswa()`, `draft()`).
- **Seeder (`database/seeders/DatabaseSeeder.php`)**:
  - Class `DatabaseSeeder` menggunakan `use WithoutModelEvents;`, memanggil Factory atau `Model::create(...)` di dalam `run(): void` untuk mengisi akun demo (`admin` & `mahasiswa`), kategori awal, dan contoh pengumuman awal.

### 13. Export, Import Excel, dan PDF

- Mengikuti contoh `ExportImportController`, `BooksExport`, `BooksSheetExport`, dan `BooksImport` di `class_material`, pengelolaan laporan menggunakan class export/import terpisah di `app/Exports/` dan `app/Imports/`.
- Pengumuman dapat diekspor ke XLSX dan PDF; template XLSX hanya menerima `title`, `category_slug`, dan `content`.
- Baris yang diimpor divalidasi terhadap kategori aktif dan disimpan sebagai draft agar Admin dapat meninjau sebelum publikasi.

### 14. DataTable

- Daftar pengumuman Admin menyediakan DataTable server-side dengan pencarian, pengurutan, dan pagination.
- Endpoint JSON hanya berada di dalam middleware `CekRole:admin`; kolom respons di-escape sebelum dirender.

---

## BAGIAN B — RANCANGAN SISTEM & ALUR UNIBOARD

### 1. Pembagian Role & Hak Akses

| Role | Deskripsi | Hak Akses & Fitur |
| :--- | :--- | :--- |
| **`admin`** | Pengelola konten & administrator portal akademik (`users.role = 'admin'`, diproteksi middleware `CekRole:admin`). | - Akses penuh Dashboard Admin (`/admin`).<br>- **CRUD + Soft Delete (`Trash` / `Restore` / `Force Delete`)** untuk **Kategori** dan **Berita/Pengumuman**.<br>- Upload **thumbnail** ke disk `public` dan **berkas pengumuman resmi** ke disk `local` (private).<br>- Mengatur status publikasi (`is_published`) dan memicu pengiriman **notifikasi email & database** ke seluruh akun Mahasiswa melalui **Queue** (`jobs`). |
| **`mahasiswa` / Publik** | Pengunjung publik (tanpa login) serta Mahasiswa yang memiliki akun (`users.role = 'mahasiswa'`). | - **Tanpa Login (Publik)**: Melihat beranda portal, mencari & memfilter berita per kategori, membaca detail pengumuman terbit (`is_published = true`), menyimpan preferensi bacaan (Cookie & Session), serta **mengunduh berkas pengumuman resmi** dari storage privat.<br>- **Login / Register sebagai `mahasiswa`**: Tetap memiliki seluruh akses portal publik, ditambah fitur menerima **notifikasi email & in-app database (`notifications`)** setiap ada pengumuman baru, melihat halaman daftar notifikasi (`/notifikasi`), dan menandai notifikasi telah dibaca. |

---

### 2. Skema Database & ERD

Berikut rancangan skema database UniBoard yang mencakup tabel `users`, `categories`, `posts`, `notifications`, dan `jobs` (beserta `job_batches` & `failed_jobs` bawaan migrasi queue Laravel):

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

#### Ringkasan Model Eloquent & Trait
- **`User`** (`extends Authenticatable`, `use HasFactory, Notifiable`):
  - `#[Fillable(['name', 'email', 'password', 'role'])]`, `casts(): ['email_verified_at' => 'datetime', 'password' => 'hashed']`, accessor `role_text` (`return $this->role;`), relasi `Posts()` (`hasMany(Post::class, 'user_id', 'id')`).
- **`Category`** (`use HasFactory, SoftDeletes`):
  - `#[Fillable(['name', 'slug', 'description'])]`, relasi `Posts()` (`hasMany(Post::class, 'category_id', 'id')`).
- **`Post`** (`use HasFactory, SoftDeletes`):
  - `#[Fillable(['category_id', 'user_id', 'title', 'slug', 'content', 'thumbnail_path', 'attachment_path', 'attachment_name', 'is_published', 'published_at'])]`, `casts(): ['is_published' => 'boolean', 'published_at' => 'datetime']`, relasi `Category()` (`belongsTo`), `Author()` (`belongsTo(User::class, 'user_id', 'id')`).

---

### 3. Daftar Routes Lengkap

Seluruh route didefinisikan secara eksplisit di `routes/web.php` mengikuti gaya `Route::prefix(...)->name(...)->group(...)` dari `class_material`.

#### A. Public Routes (Tanpa Login & Mahasiswa)

| Method | URI | Controller & Method | Route Name | Fungsi |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | `PublicPostController@index` | `home` | Beranda portal pengumuman terbit (`is_published = true`), filter `?category=` & pencarian `?q=`, membaca preferensi cookie/session. |
| `GET` | `/pengumuman` | `PublicPostController@index` | `posts.public.index` | Direktori seluruh pengumuman terbit dengan pagination. |
| `GET` | `/kategori/{slug}` | `PublicPostController@byCategory` | `posts.public.category` | Daftar pengumuman terbit yang terfilter pada kategori `{slug}`. |
| `GET` | `/pengumuman/{slug}` | `PublicPostController@show` | `posts.public.show` | Halaman baca detail berita/pengumuman + informasi berkas lampiran resmi. |
| `GET` | `/pengumuman/{slug}/download` | `PublicPostController@downloadAttachment` | `posts.public.download` | Mengunduh berkas resmi dari disk `local` (`Storage::disk('local')->download(...)`). |
| `POST` | `/preferensi` | `PublicPostController@savePreference` | `preferences.save` | Menyimpan preferensi bacaan mahasiswa (kategori default / jumlah item per halaman / ukuran font) ke Cookie & Session. |

#### B. Auth Routes (`LoginController`)

| Method | URI | Controller & Method | Route Name | Fungsi |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/login` | `LoginController@showLogin` | `login` | Menampilkan form login Admin / Mahasiswa (`auth.login`). |
| `POST` | `/login` | `LoginController@login` | `login.process` | Memproses autentikasi `Auth::guard('web')->attempt(...)` dan redirect sesuai role (`admin` -> `/admin`, `mahasiswa` -> `/`). |
| `GET` | `/register` | `LoginController@showRegister` | `register` | Menampilkan form registrasi akun Mahasiswa (`auth.register`). |
| `POST` | `/register` | `LoginController@register` | `register.process` | Validasi & buat akun baru ber-role `mahasiswa`, lalu auto-login ke portal. |
| `POST` | `/logout` | `LoginController@logout` | `logout` | Mengakhiri sesi login (`Auth::guard('web')->logout()`) dan redirect ke `/`. |

#### C. Mahasiswa Protected Routes (`middleware(['CekRole:mahasiswa,admin'])`)

| Method | URI | Controller & Method | Route Name | Fungsi |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/notifikasi` | `NotificationController@index` | `notifications.index` | Menampilkan daftar notifikasi pengumuman baru milik user yang login. |
| `POST` | `/notifikasi/{id}/baca` | `NotificationController@markAsRead` | `notifications.read` | Menandai satu notifikasi database sebagai sudah dibaca (`markAsRead()`). |
| `POST` | `/notifikasi/baca-semua` | `NotificationController@markAllAsRead` | `notifications.readAll` | Menandai seluruh notifikasi belum terbaca sebagai sudah dibaca. |

#### D. Admin Protected Routes (`prefix('admin')->name('admin.')->middleware(['CekRole:admin'])`)

| Method | URI | Controller & Method | Route Name | Fungsi |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/admin` | `AdminDashboardController@index` | `admin.dashboard` | Ringkasan statistik berita (terbit, draft, trash), kategori (aktif, trash), jumlah mahasiswa, dan status antrean. |
| `GET` | `/admin/categories` | `AdminCategoryController@index` | `admin.categories.index` | Daftar kategori aktif & tab/filter *Trash* (`withTrashed()`), serta form tambah cepat. |
| `POST` | `/admin/categories` | `AdminCategoryController@store` | `admin.categories.store` | Simpan kategori baru + generate `slug`. |
| `GET` | `/admin/categories/{id}/edit` | `AdminCategoryController@edit` | `admin.categories.edit` | Halaman form edit kategori. |
| `PUT` | `/admin/categories/{id}` | `AdminCategoryController@update` | `admin.categories.update` | Perbarui kategori. |
| `DELETE` | `/admin/categories/{id}` | `AdminCategoryController@destroy` | `admin.categories.destroy` | Soft delete kategori (`delete()`). |
| `POST` | `/admin/categories/{id}/restore` | `AdminCategoryController@restore` | `admin.categories.restore` | Pulihkan kategori dari Trash (`withTrashed()->findOrFail($id)->restore()`). |
| `DELETE` | `/admin/categories/{id}/force` | `AdminCategoryController@forceDelete` | `admin.categories.forceDelete` | Hapus kategori permanen dari database (`forceDelete()`). |
| `GET` | `/admin/posts` | `AdminPostController@index` | `admin.posts.index` | Daftar berita (filter `all`, `published`, `draft`, `trashed`, kategori, kata kunci). |
| `GET` | `/admin/posts/create` | `AdminPostController@create` | `admin.posts.create` | Form buat berita baru + upload thumbnail (`public`) & berkas resmi (`local`). |
| `POST` | `/admin/posts` | `AdminPostController@store` | `admin.posts.store` | Simpan berita + file upload + kirim notifikasi via Queue jika `is_published = true`. |
| `GET` | `/admin/posts/{id}/edit` | `AdminPostController@edit` | `admin.posts.edit` | Form edit berita + preview thumbnail & info berkas lampiran saat ini. |
| `PUT` | `/admin/posts/{id}` | `AdminPostController@update` | `admin.posts.update` | Perbarui berita, ganti thumbnail/berkas (hapus file lama), dan trigger notifikasi bila baru dipublikasikan. |
| `DELETE` | `/admin/posts/{id}` | `AdminPostController@destroy` | `admin.posts.destroy` | Soft delete berita (`delete()`). |
| `POST` | `/admin/posts/{id}/restore` | `AdminPostController@restore` | `admin.posts.restore` | Pulihkan berita dari Trash (`restore()`). |
| `DELETE` | `/admin/posts/{id}/force` | `AdminPostController@forceDelete` | `admin.posts.forceDelete` | Hapus permanen berita (`forceDelete()`) + hapus thumbnail & berkas resmi dari storage. |
| `POST` | `/admin/posts/{id}/notify` | `AdminPostController@sendNotification` | `admin.posts.notify` | Kirim notifikasi pengumuman secara manual ke seluruh Mahasiswa via Queue. |
| `GET` | `/admin/posts/export/excel` | `AdminExportImportController@exportExcel` | `admin.posts.export.excel` | Mengunduh daftar pengumuman sebagai XLSX. |
| `GET` | `/admin/posts/export/pdf` | `AdminExportImportController@exportPdf` | `admin.posts.export.pdf` | Mengunduh daftar pengumuman sebagai PDF. |
| `GET` | `/admin/posts/import/template` | `AdminExportImportController@downloadTemplate` | `admin.posts.import.template` | Mengunduh template XLSX untuk impor sebagai draft. |
| `POST` | `/admin/posts/import` | `AdminExportImportController@import` | `admin.posts.import` | Memvalidasi dan mengimpor pengumuman dari XLSX. |
| `GET` | `/admin/posts/datatable` | `AdminExportImportController@dataTable` | `admin.posts.datatable` | Memuat antarmuka DataTable Admin. |
| `GET` | `/admin/posts/datatable/data` | `AdminPostDataTableController@__invoke` | `admin.posts.datatable.data` | Menyediakan data server-side untuk DataTable. |

---

### 4. Alur Koding (Flow) Fitur Utama

#### Flow 1: Autentikasi (Login/Register) & Proteksi Middleware `CekRole`

```mermaid
flowchart LR
    R["HTTP Request"] --> MW["Middleware CekRole"]
    MW --> CHK{"sudahLogin()?"}
    CHK -- "Tidak" --> RED["Redirect /login"]
    CHK -- "Ya" --> ROL{"role_text cocok parameter?"}
    ROL -- "Tidak" --> E403["abort(403)"]
    ROL -- "Ya" --> CTRL["Controller Tujuan"]
```

- **Alur Login (`POST /login` -> `LoginController@login`)**:
  1. **Request**: Membawa `email`, `password`, dan `_token` (`@csrf`).
  2. **Validation**: `$request->validate(['email' => 'required|email', 'password' => 'required'])`.
  3. **Auth**: Panggil `Auth::guard('web')->attempt(['email' => $request->email, 'password' => $request->password])`.
  4. **Redirect**: Jika gagal, `redirect()->back()->withInput($request->only('email'))->with('pesan', 'Email atau password salah')`. Jika berhasil, `$request->session()->regenerate()`, lalu cek `getAuthUser()->role_text`: jika `'admin'` ke `route('admin.dashboard')`, jika `'mahasiswa'` ke `route('home')`.
- **Alur Register Mahasiswa (`POST /register` -> `LoginController@register`)**:
  1. **Validation**: `name`, `email` (`unique:users,email`), `password` (`required|min:6|confirmed`).
  2. **Model**: `User::create(['name' => ..., 'email' => ..., 'password' => $request->password, 'role' => 'mahasiswa'])` (otomatis ter-hash melalui `casts()` `'password' => 'hashed'`).
  3. **Auto-Login**: `Auth::guard('web')->login($user)` lalu redirect ke `route('home')` dengan flash `'pesan'`.

---

#### Flow 2: Admin CRUD + Soft Delete + Upload Public/Private + Trigger Notifikasi Queue

```mermaid
flowchart TD
    REQ["POST /admin/posts"] --> MW["Middleware CekRole:admin"]
    MW --> CTRL["AdminPostController@store"]
    CTRL --> VAL["$request->validate (judul, kategori, isi, thumbnail image, attachment mimes)"]
    VAL -- "Gagal" --> BACK["Redirect back + $errors & old()"]
    VAL -- "Lolos" --> FILE["Simpan thumbnail ke disk 'public' & attachment ke disk 'local'"]
    FILE --> DB["Post::create(...) ke tabel posts"]
    DB --> PUB{"is_published == true?"}
    PUB -- "Ya" --> QUE["Notification::send($students, new NewAnnouncementNotification($post)) -> masuk tabel jobs"]
    PUB -- "Tidak (Draft)" --> DONE["Redirect admin.posts.index + with('pesan')"]
    QUE --> DONE
```

- **Request -> Middleware -> Controller -> Validation -> Model/Storage/Queue -> View**:
  1. **Middleware**: `CekRole:admin` memastikan hanya user login dengan `role_text === 'admin'` yang boleh masuk.
  2. **Validation**: `$request->validate(...)` memeriksa `title`, `category_id` (`exists:categories,id`), `content`, `thumbnail` (`nullable|image|mimes:jpg,jpeg,png,webp|max:2048`), dan `attachment` (`nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip|max:5120`).
  3. **Storage**:
     - Thumbnail: `$request->file('thumbnail')->storeAs('posts/thumbnails', Str::random(8) . '.' . $ext, 'public')`.
     - Berkas Resmi: `$attachmentPath = $file->storeAs('announcements/attachments', Str::random(8) . '.' . $ext, 'local')` dan simpan nama asli `$attachmentName = $file->getClientOriginalName()`.
  4. **Model & Soft Delete**:
     - `store`: `Post::create([...])` dengan `user_id = getAuthUser()->id`, `slug = Str::slug(...)`, dan `published_at = $request->boolean('is_published') ? now() : null`.
     - `destroy`: `$post->delete()` memindahkan ke Trash (`deleted_at` terisi).
     - `restore`: `Post::withTrashed()->findOrFail($id)->restore()` mengembalikan berita.
     - `forceDelete`: mencari via `withTrashed()`, menghapus file fisik via `Storage::disk('public')->delete(...)` dan `Storage::disk('local')->delete(...)` jika ada, lalu `$post->forceDelete()`.
  5. **Queue & Notification**: Jika `is_published = true` (saat `store`, `update` dari draft ke terbit, atau tombol `notify`), ambil `User::where('role', 'mahasiswa')->get()` lalu panggil `Notification::send($students, new NewAnnouncementNotification($post))`. Karena `NewAnnouncementNotification` mengimplementasikan `ShouldQueue`, tugas pengiriman email & penyimpanan ke tabel `notifications` masuk ke tabel `jobs` dan diproses oleh `php artisan queue:work`.
  6. **View**: Redirect ke `admin.posts.index` dengan flash message `session('pesan')` yang dirender melalui `layout.admin`.

---

#### Flow 3: Mahasiswa Membaca, Menyimpan Preferensi (Cookie/Session), Menerima Notifikasi, & Mengunduh Berkas Resmi

```mermaid
flowchart TD
    A["GET / atau /pengumuman"] --> B["PublicPostController@index"]
    B --> C["Baca preferensi Cookie/Session (per_page, default_category)"]
    C --> D["Eloquent: Post::with('Category', 'Author')->where('is_published', true) + filter & paginate"]
    D --> E["Render view public.home (extends layout.public)"]

    F["POST /preferensi"] --> G["PublicPostController@savePreference"]
    G --> H["Simpan ke Session::put() & ->withCookie(cookie(...))"]

    I["GET /pengumuman/{slug}/download"] --> J["PublicPostController@downloadAttachment"]
    J --> K{"is_published == true & Storage::disk('local')->exists()?"}
    K -- "Tidak" --> L["abort(404)"]
    K -- "Ya" --> M["Storage::disk('local')->download(attachment_path, attachment_name)"]
```

- **Alur Portal Publik & Preferensi**:
  1. `PublicPostController@index` membaca query `?q=` dan `?category=`, serta membaca fallback preferensi dari `$request->cookie('uniboard_pref')` (`json_decode`) / `Session::get(...)` (misal `per_page` 6/9/12 atau `font_size` bacaan).
  2. Query Eloquent selalu menyaring `where('is_published', true)` (dan trait `SoftDeletes` otomatis mengecualikan baris terhapus), melakukan eager loading `with(['Category', 'Author'])`, mengurutkan `published_at DESC`, lalu `paginate($perPage)->withQueryString()`.
  3. Saat Mahasiswa mengubah preferensi pada `POST /preferensi`, controller menyimpan JSON preferensi dengan `return redirect()->back()->withCookie(cookie('uniboard_pref', json_encode($pref), 60 * 24 * 30))->with('pesan', 'Preferensi bacaan disimpan.')` serta `Session::put('uniboard_pref', $pref)`.
- **Alur Unduh Berkas Resmi (`GET /pengumuman/{slug}/download`)**:
  1. Cari `$post = Post::where('slug', $slug)->where('is_published', true)->firstOrFail()`.
  2. Pastikan `$post->attachment_path` terisi dan `Storage::disk('local')->exists($post->attachment_path)` bernilai `true`; jika tidak, `abort(404)`.
  3. Kembalikan `Storage::disk('local')->download($post->attachment_path, $post->attachment_name)` sehingga file privat diunduh dengan nama dokumen aslinya.
- **Alur Notifikasi Mahasiswa (`GET /notifikasi`)**:
  1. Dilindungi middleware `CekRole:mahasiswa,admin`.
  2. `NotificationController@index` mengambil `getAuthUser()->notifications()->paginate(10)` dari tabel `notifications` dan merender view daftar notifikasi.
  3. Klik "Tandai dibaca" memanggil `POST /notifikasi/{id}/baca` -> `$notification->markAsRead()` lalu redirect ke detail pengumuman terkait atau kembali ke daftar notifikasi.

---

### 5. Struktur Folder & File Views (`resources/views/`)

Memisahkan dengan tegas layout & view antarmuka **Publik/Mahasiswa** dan **Dashboard Admin**, mengikuti pola inheritance `layout/main.blade.php` dari `class_material`:

```text
resources/views/
├── layouts/
│   ├── public.blade.php          # Master layout portal publik (navbar, search, badge notifikasi mahasiswa, preferensi, footer)
│   └── admin.blade.php           # Master layout dashboard admin (sidebar menu, info admin, tombol logout POST, alert)
│
├── auth/
│   ├── login.blade.php           # Form login Admin & Mahasiswa
│   └── register.blade.php        # Form registrasi akun Mahasiswa
│
├── emails/
│   └── new-announcement.blade.php # Template email pengumuman baru
│
├── public/
│   ├── home.blade.php            # Beranda portal: filter kategori, pencarian, kartu berita & pagination
│   ├── show.blade.php            # Detail baca berita (tipografi fokus) + panel unduh berkas resmi
│   └── notifications.blade.php   # Halaman daftar notifikasi pengumuman untuk Mahasiswa login
│
├── admin/
│   ├── dashboard.blade.php       # Ringkasan statistik berita, kategori, trash, mahasiswa, dan queue
│   ├── categories/
│   │   ├── index.blade.php       # Daftar kategori aktif & Trash (restore/force delete) + form tambah
│   │   └── edit.blade.php        # Form edit kategori
│   └── posts/
│       ├── index.blade.php       # Daftar berita (filter published/draft/trashed + tombol trash/restore/force delete/notify)
│       ├── create.blade.php      # Form buat berita + upload thumbnail (public) + berkas resmi (local)
│       ├── edit.blade.php        # Form edit berita + preview/ganti thumbnail & berkas resmi
│       ├── trash.blade.php       # Daftar berita yang di-soft-delete
│       ├── datatable.blade.php   # DataTable pencarian/pagination server-side
│       └── pdf.blade.php         # Template laporan PDF
│
└── partials/
    └── alerts.blade.php          # Reusable alert untuk $errors->all() dan session('pesan')
```
