# Dokumentasi Modul 01: Fondasi, Skema Database, Autentikasi & RBAC

**Status:** Selesai & Terverifikasi  
**Stack:** PHP 8.2+ · Laravel 12 · Inertia.js v2 · React 19 (JSX) · Tailwind CSS v4 · MySQL (`pasanku_db`) · Pest 3

---

## 1. Ringkasan & Ruang Lingkup Modul 01

Modul 01 membangun fondasi lengkap arsitektur *Modern Monolith* PASANKU — mulai dari antarmuka publik, autentikasi berbasis peran (*Role-Based Access Control* / RBAC), hingga seluruh struktur skema database (25 tabel) yang menjadi tulang punggung Modul 02 sampai Modul 09.

### Fitur yang Sudah Selesai
- **Antarmuka Publik & Auth (React + Inertia):** Halaman utama (`Welcome.jsx`), halaman masuk (`Auth/Login.jsx`), dan halaman pendaftaran (`Auth/Register.jsx`) dengan komponen desain `TactileButton`, `WovenDivider`, dan `GuestLayout`.
- **Autentikasi Nyata:**
  - **Registrasi Pembelajar:** Memvalidasi input, selalu menetapkan peran `learner`, membuat profil, dan otomatis membuka **Unit 1** dalam satu `DB::transaction()`.
  - **Login Multi-Identifier:** Mendukung login menggunakan `username` (mis. akun admin) maupun `email` (akun pembelajar), dilengkapi pembatasan percobaan (*rate limit* maksimal 5 kali dalam 60 detik) serta penolakan akun nonaktif (`is_active = false`).
  - **Logout:** Membersihkan sesi, melakukan invalidasi token CSRF, dan mengarahkan kembali ke halaman utama.
- **RBAC Server-Side:** Middleware `EnsureUserHasRole` (alias `'role'`) memeriksa sesi aktif, status `is_active`, dan kecocokan peran sebelum mengizinkan akses ke route terproteksi.
- **Fondasi Domain & Database Penuh:** 7 PHP Enum, 7 file migrasi (25 tabel inti + tabel Laravel pendukung), 25 Eloquent Model ber-UUID, 1 factory (`UserFactory`), dan 4 seeder konten awal (`InitialAdminSeeder`, `InitialCurriculumSeeder`, `BadgeSeeder`, `SectionOneContentSeeder`).
- **Pengujian Otomatis:** 7 test suite/case Pest lulus (`ExampleTest` unit & feature, `AuthAndRbacTest`, `FoundationSmokeTest`).

### Placeholder Sementara (Akan Diganti di Modul Berikutnya)
- `GET /learner` → menampilkan teks `"Learner Home Placeholder"` (diganti di **Modul 02**).
- `GET /admin` → menampilkan teks `"Admin Dashboard Placeholder"` (diganti di **Modul 07**).
- `GET /preview` → menampilkan teks `"Preview Path Placeholder"` (diganti di **Modul 08**).

### Konfigurasi & Kredensial Lokal
- **Database MySQL lokal:** `pasanku_db` (pengujian Pest memakai SQLite `:memory:` sesuai `phpunit.xml`).
- **Akun Admin Bawaan (`InitialAdminSeeder`):** `username: admin` · `password: password123` (email `null`).
- **Catatan:** Saat ini seeder tidak membuat akun `learner` bawaan; akun pembelajar dibuat melalui halaman `/register`.

---

## 2. Arsitektur & Alur Kerja Modern Monolith

PASANKU tidak memisahkan backend REST API dan frontend SPA secara terpisah. Laravel berperan sebagai pengendali route, autentikasi, validasi, dan query database, lalu mengirimkan data (*props*) langsung ke komponen halaman React melalui **Inertia.js**.

```mermaid
flowchart LR
    Browser["Browser (React 19 + Inertia)"] -->|"HTTP Request"| Route["routes/web.php"]
    Route -->|"Middleware web, guest, auth, role"| MW["HandleInertiaRequests & EnsureUserHasRole"]
    MW -->|"Lolos Akses"| Req["FormRequest (Validasi Input)"]
    Req --> Ctrl["Controller (Welcome, Login, Register, Logout)"]
    Ctrl -->|"Eloquent ORM + Enum"| DB[("MySQL: pasanku_db")]
    Ctrl -->|"Inertia::render / Redirect"| MW
    MW -->|"Sisipkan auth.user & flash"| Browser
```

**Cara membacanya:**
1. User mengklik tombol atau mengirim form di **React** (`useForm` atau `<Link>` Inertia).
2. Permintaan masuk ke `routes/web.php`, lalu melewati **Middleware** (`HandleInertiaRequests` untuk berbagi data sesi, dan `EnsureUserHasRole` untuk mengecek izin peran).
3. Input divalidasi oleh **FormRequest**, diproses oleh **Controller** bersama **Model/Enum** di MySQL, lalu Laravel mengembalikan halaman React baru atau `redirect` secara mulus tanpa reload penuh.

---

## 3. Peta File (*Traceability Matrix*)

| Lapisan | File Aktual | Peran Singkat |
| :--- | :--- | :--- |
| **Bootstrap & Route** | `bootstrap/app.php` | Mendaftarkan `HandleInertiaRequests` ke grup `web` dan alias middleware `'role'` |
| | `routes/web.php` | Mendefinisikan route publik, guest auth, logout, serta placeholder `/learner`, `/admin`, `/preview` |
| | `resources/views/app.blade.php` | Root HTML template tempat Inertia me-mount aplikasi React |
| | `resources/js/app.jsx`, `resources/css/app.css` | Entry point Vite + React/Inertia dan konfigurasi tema Tailwind CSS v4 |
| **Middleware** | `app/Http/Middleware/HandleInertiaRequests.php` | Membagikan props global `auth.user` (termasuk `total_xp`) dan `flash` ke seluruh halaman React |
| | `app/Http/Middleware/EnsureUserHasRole.php` | Menolak user tidak aktif atau lintas peran dengan HTTP `403` |
| **FormRequest** | `app/Http/Requests/Auth/RegisterRequest.php` | Validasi `full_name`, `email` unik, dan `password` minimal 8 karakter (`confirmed`) |
| | `app/Http/Requests/Auth/LoginRequest.php` | Validasi `login` (email atau username), `password`, dan opsional `remember` |
| **Controller** | `app/Http/Controllers/WelcomeController.php` | Merender halaman `Welcome` |
| | `app/Http/Controllers/Auth/RegisterController.php` | Membuat `User`, `Profile`, `UnitUnlock` Unit 1 dalam transaksi, lalu login otomatis |
| | `app/Http/Controllers/Auth/LoginController.php` | Rate limiting, autentikasi `email`/`username`, cek `is_active`, redirect per peran |
| | `app/Http/Controllers/Auth/LogoutController.php` | Logout, invalidasi sesi, regenerasi token, redirect ke `welcome` |
| **Domain (Enum)** | `app/Enums/*.php` (7 file) | Nilai konstan bertipe PHP Enum untuk peran, status, tipe aktivitas, dan tipe soal |
| **Domain (Model)** | `app/Models/*.php` (25 file) | Representasi tabel Eloquent ber-UUID (`HasUuids`) beserta relasi dan cast Enum |
| **Database** | `database/migrations/*.php` (7 file) | Definisi seluruh 25 tabel proyek + `cache` & `jobs` bawaan Laravel |
| | `database/factories/UserFactory.php` | Factory dasar untuk pembuatan user pada testing |
| | `database/seeders/*.php` (5 file) | `DatabaseSeeder` memanggil 4 seeder awal (admin, kerangka 5 unit, 5 badge, konten Unit 1) |
| **Frontend UI** | `resources/js/Components/UI/TactileButton.jsx` | Komponen tombol taktil bergaya *duotone/3D press* |
| | `resources/js/Components/UI/WovenDivider.jsx` | Garis pemisah bermotif tenun sebagai identitas visual PASANKU |
| | `resources/js/Layouts/GuestLayout.jsx` | Kerangka layout halaman publik & autentikasi |
| | `resources/js/Pages/Welcome.jsx`, `Auth/Login.jsx`, `Auth/Register.jsx` | Halaman landing, form masuk, dan form pendaftaran pembelajar |
| **Testing** | `tests/Feature/AuthAndRbacTest.php` | Menguji render Inertia, paksaan role `learner`, login multi-field, akun nonaktif, dan `403` |
| | `tests/Feature/FoundationSmokeTest.php` | Menguji hasil migrasi & `DatabaseSeeder` (akun, kurikulum, badge) |

---

## 4. Alur Proses Utama

### A. Alur Registrasi Pembelajar Baru

```mermaid
sequenceDiagram
    actor U as Calon Pembelajar
    participant R as Register.jsx
    participant Req as RegisterRequest
    participant C as RegisterController
    participant DB as MySQL (Transaction)

    U->>R: Isi Nama, Email, Password lalu kirim
    R->>C: POST /register
    C->>Req: Validasi input (email unik, password min 8)
    Req-->>C: Data valid
    C->>DB: Mulai DB::transaction()
    DB->>DB: Buat record users (UUID, email lowercase, hash password)
    DB->>DB: Buat record profiles (id sama, role = learner, is_active = true)
    DB->>DB: Cari Unit order_number 1 -> buat unit_unlocks
    DB-->>C: Commit transaksi
    C->>C: Auth::login(user) & session()->regenerate()
    C-->>U: Redirect ke route learner.home (/learner)
```

### B. Alur Login & Penegakan RBAC

```mermaid
sequenceDiagram
    actor U as Pengguna
    participant L as Login.jsx
    participant C as LoginController
    participant RL as RateLimiter
    participant MW as EnsureUserHasRole

    U->>L: Kirim login (email/username) & password
    L->>C: POST /login
    C->>RL: Cek batas percobaan (maks 5x per 60 detik per IP+login)
    alt Terlalu banyak percobaan
        RL-->>L: ValidationException (pesan tunggu detik)
    else Masih dalam batas
        C->>C: Deteksi field: ada "@" -> email, selain itu -> username
        C->>C: Auth::attempt(credentials, remember)
        alt Kredensial salah atau profile tidak aktif
            C->>RL: Catat kegagalan (hit 60 detik) / paksa logout
            C-->>L: ValidationException pada field login
        else Valid & is_active = true
            C->>RL: Reset counter (clear) & regenerate session
            C-->>U: Redirect admin.dashboard (Admin) / learner.home (Learner)
        end
    end

    Note over U,MW: Saat mengakses halaman terproteksi (mis. Learner buka /admin)
    U->>MW: GET /admin (middleware auth, role:admin)
    MW->>MW: Cek user login, profile->is_active, dan role cocok
    MW-->>U: Tolak akses dengan HTTP 403 Forbidden
```

---

## 5. Matriks Route & Hak Akses (RBAC Matrix)

| Method | URI | Nama Route | Middleware | Akses Diizinkan | Perilaku Saat Ini |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | `welcome` | `web` | Semua pengguna | Render `Pages/Welcome.jsx` |
| `GET` | `/login` | `login` | `web`, `guest` | Belum login | Render `Pages/Auth/Login.jsx` |
| `POST` | `/login` | `login.store` | `web`, `guest` | Belum login | Proses login & redirect per peran |
| `GET` | `/register` | `register` | `web`, `guest` | Belum login | Render `Pages/Auth/Register.jsx` |
| `POST` | `/register` | `register.store` | `web`, `guest` | Belum login | Buat pembelajar baru & buka Unit 1 |
| `POST` | `/logout` | `logout` | `web`, `auth` | Sudah login | Hapus sesi & redirect ke `welcome` |
| `GET` | `/learner` | `learner.home` | `web`, `auth`, `role:learner` | `learner` aktif | **Placeholder** teks `"Learner Home Placeholder"` |
| `GET` | `/admin` | `admin.dashboard` | `web`, `auth`, `role:admin` | `admin` aktif | **Placeholder** teks `"Admin Dashboard Placeholder"` |
| `GET` | `/preview` | `preview.path` | `web`, `auth`, `role:admin` | `admin` aktif | **Placeholder** teks `"Preview Path Placeholder"` |

---

## 6. Kontrak Shared Props Inertia (Bekal Frontend Modul 02+)

Setiap kali Laravel merender halaman React lewat Inertia, `app/Http/Middleware/HandleInertiaRequests.php` otomatis mengirimkan props global berikut ke seluruh komponen halaman dan layout:

```json
{
  "auth": {
    "user": {
      "id": "uuid-user",
      "username": "admin atau null",
      "email": "learner@example.com atau null",
      "full_name": "Nama Lengkap",
      "role": "learner | admin",
      "is_active": true,
      "total_xp": 0
    }
  },
  "flash": {
    "success": null,
    "error": null,
    "lesson_feedback": null,
    "lesson_result": null,
    "quiz_result": null,
    "preview_result": null
  }
}
```

- Jika pengunjung belum login, `auth.user` bernilai `null`.
- Nilai `total_xp` dihitung langsung dari jumlah `xp_amount` pada tabel `xp_transactions` milik `profile->id`.

**Cara membaca di React (dipakai di `AppLayout.jsx` pada Modul 02+):**

```jsx
import { usePage } from '@inertiajs/react';

const { auth, flash } = usePage().props;
// auth.user?.full_name -> nama pengguna di navbar
// auth.user?.total_xp  -> lencana XP di header
```

---

## 7. Peta Skema Database (25 Tabel Domain) & 7 Enum

Seluruh 25 tabel domain (sesuai 25 Model Eloquent) sudah dimigrasikan pada Modul 01 agar Modul 02–08 fokus pada logika bisnis dan antarmuka tanpa perlu merombak ulang struktur relasi inti.

### A. Pengelompokan 25 Tabel Domain

| Klaster | Tabel | Jumlah | Fungsi Utama |
| :--- | :--- | :---: | :--- |
| **1. Auth & Profil** | `users`, `profiles` | 2 | Kredensial akun (`username`/`email` nullable unique), data profil, peran (`admin`/`learner`), dan status aktif |
| **2. Kurikulum, Materi & Kamus** | `units`, `lessons`, `lesson_activities`, `lesson_materials`, `vocabularies`, `material_vocabularies`, `material_examples` | 7 | Hierarki Unit → Pelajaran → Aktivitas (`material`/`exercise`), kosakata Bahasa Pasan untuk kamus digital, dan contoh kalimat |
| **3. Bank Soal & Kuis** | `lesson_questions`, `lesson_question_answer_keys`, `unit_quizzes`, `quiz_questions`, `quiz_question_answer_keys` | 5 | Soal latihan pelajaran dan soal kuis unit beserta pemetaan `primary_lesson_id`, sedangkan kunci jawaban dipisah ke tabel `*_answer_keys` |
| **4. Progres, Remedial & Gamifikasi** | `unit_unlocks`, `learner_lesson_progress`, `lesson_activity_progress`, `lesson_attempts`, `lesson_responses`, `quiz_attempts`, `quiz_responses`, `remedial_assignments`, `xp_transactions`, `badges`, `user_badges` | 11 | Pelacakan unit terbuka, progres & percobaan pelajaran/kuis, antrean remedial adaptif, transaksi XP unik, dan lencana pengguna |

*(Catatan: selain 25 tabel domain di atas, terdapat tabel infrastruktur bawaan Laravel dari migrasi `0001_01_01_*`: `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, dan `failed_jobs`.)*

### B. Daftar 7 PHP Enum (`app/Enums/`)

| Enum | Nilai (`value`) | Dipakai Mulai Modul |
| :--- | :--- | :--- |
| `UserRole` | `learner`, `admin` | Modul 01 (RBAC & registrasi) |
| `ContentStatus` | `draft`, `published` | Modul 01 (Seeder), Modul 02+ (filter konten tayang) |
| `ActivityType` | `material`, `exercise` | Modul 01 (Seeder), Modul 03 (Pemutar Pelajaran) |
| `QuestionType` | `multiple_choice`, `word_order`, `matching`, `fill_blank` | Modul 01 (Seeder), Modul 03 (Mesin 4 Tipe Soal) |
| `AttemptStatus` | `in_progress`, `passed`, `failed` | Modul 03 (Lesson) & Modul 04 (Quiz) |
| `RemedialStatus` | `pending`, `in_progress`, `completed` | Modul 05 (Remedial Adaptif) |
| `XpActivityType` | `lesson`, `remedial`, `quiz` | Modul 03–05 (Pemberian XP anti-duplikasi) |

---

## 8. Keputusan Desain Penting (*Mini-ADR*)

Bagian ini merangkum alasan di balik desain teknis Modul 01 — sangat berguna untuk menjawab pertanyaan *"mengapa dibuat seperti ini?"* saat pengembangan lanjutan maupun sidang skripsi.

1. **UUID (`HasUuids`) sebagai Primary Key**
   - **Keputusan:** Seluruh 25 model domain memakai UUID alih-alih integer *auto-increment*.
   - **Alasan:** Mencegah ID mudah ditebak di URL (enumerasi data) serta menjaga konsistensi referensi lintas tabel (misalnya `reference_id` pada `xp_transactions`).

2. **Pemisahan `users` dan `profiles` dengan Relasi 1:1 (*Shared PK*)**
   - **Keputusan:** `profiles.id` bertindak sekaligus sebagai Primary Key dan Foreign Key ke `users.id` (`cascadeOnDelete`).
   - **Alasan:** Memisahkan data autentikasi sensitif (`password`, `remember_token`, kredensial login) dari data aplikasi pembelajar (`full_name`, `role`, `is_active`, serta relasi progres/XP/badge).

3. **Pemisahan Tabel Kunci Jawaban (`*_answer_keys`)**
   - **Keputusan:** Kunci jawaban disimpan di `lesson_question_answer_keys` dan `quiz_question_answer_keys`, terpisah dari `lesson_questions` dan `quiz_questions`.
   - **Alasan:** Mencegah kunci jawaban ikut terbawa saat model soal di-query dan dikirim ke props Inertia React (sehingga aman dari inspeksi *DevTools* / `data-page` oleh pembelajar).

4. **Registrasi Publik Selalu `learner` & Auto-Unlock Unit 1**
   - **Keputusan:** `RegisterController::store` mengabaikan input `role` apa pun dari request dan memaksa `UserRole::Learner`, lalu langsung membuka Unit 1 dalam `DB::transaction()`.
   - **Alasan:** Mencegah eskalasi hak akses menjadi `admin` dari form publik dan menjamin pembelajar baru langsung bisa memulai belajar di Modul 02 tanpa kondisi database setengah jadi.

5. **Penegakan RBAC Server-Side + Cek `is_active`**
   - **Keputusan:** `EnsureUserHasRole` memeriksa `is_active` dan `role` di setiap request route terproteksi dan mengembalikan `403`.
   - **Alasan:** Keamanan tidak boleh hanya mengandalkan menyembunyikan tombol di frontend; jika akun dinonaktifkan, sesi langsung diinvalidasi.

6. **Menyiapkan Kunci `flash` Sejak Modul 01**
   - **Keputusan:** `HandleInertiaRequests` sudah mendefinisikan `lesson_feedback`, `lesson_result`, `quiz_result`, dan `preview_result` sejak awal.
   - **Alasan:** Menjaga kontrak antara Controller dan React tetap konsisten saat Modul 03–08 ditambahkan tanpa mengubah struktur middleware global.

---

## 9. Bukti Verifikasi & Skenario Pengujian

Verifikasi dijalankan setelah seluruh kode Modul 01 selesai:

| Perintah Verifikasi | Lingkungan | Hasil |
| :--- | :--- | :--- |
| `npm run build` | Vite + Tailwind CSS v4 | **PASS** (1.57s, menghasilkan `public/build/manifest.json`) |
| `php artisan migrate:fresh --seed` | MySQL `pasanku_db` | **PASS** (seluruh migrasi + 4 seeder berjalan tanpa error) |
| `php artisan test` | Pest 3 (`phpunit.xml` SQLite `:memory:`) | **PASS** — **7 passed (58 assertions)** |

### Ringkasan Kasus Uji Otomatis yang Sudah Lulus

| Sumber Test | Skenario yang Diuji | Hasil yang Diharapkan | Status |
| :--- | :--- | :--- | :--- |
| `AuthAndRbacTest` | Akses `/`, `/login`, `/register` via Inertia | Merender komponen `Welcome`, `Auth/Login`, `Auth/Register` | **PASS** |
| `AuthAndRbacTest` | Daftar lewat `POST /register` sambil menyelipkan `role=admin` | Role tetap `learner`, `is_active=true`, Unit 1 terbuka, redirect ke `learner.home` | **PASS** |
| `AuthAndRbacTest` | Login admin pakai `username`, login learner pakai `email`, dan akun `is_active=false` | Redirect sesuai peran, logout kembali ke `welcome`, akun nonaktif ditolak dengan error `login` | **PASS** |
| `AuthAndRbacTest` | Pembelajar login mencoba `GET /admin` dan `GET /preview` | Ditolak server dengan HTTP `403 Forbidden` | **PASS** |
| `FoundationSmokeTest` | Jalankan `DatabaseSeeder` lengkap | Tercipta 1 admin (`Profile` total 1), 5 unit `published`, 5 lesson `published` & 20 `draft`, 1 unit quiz `published` & 4 `draft`, serta 5 badge | **PASS** |

---

## 10. Bekal & Titik Sambung ke Modul 02 (Jalur Belajar & Kamus Digital)

Saat melanjutkan pembangunan ke **Modul 02**, berikut bagian Modul 01 yang langsung disambungkan atau dipakai ulang:

1. **Route yang Siap Diganti di `routes/web.php`:**
   - Ganti placeholder `GET /learner` dengan `LearningPathController@index` (tetap di dalam grup `middleware(['auth', 'role:learner'])`).
   - Tambahkan route kamus digital pembelajar (mis. `GET /learner/dictionary` ke `DictionaryController`).
2. **Layout & Props Siap Pakai di Frontend:**
   - Buat `AppLayout.jsx` yang membaca `usePage().props.auth.user` (untuk menampilkan `full_name`, `total_xp`, navigasi Jalur Belajar/Kamus, dan tombol `POST /logout`).
   - Komponen `TactileButton.jsx` dan `WovenDivider.jsx` sudah siap dipakai ulang tanpa membuat ulang dari nol.
3. **Model & Data Seeder yang Langsung Dipakai Modul 02:**
   - Jalur Belajar: `Unit`, `UnitUnlock`, `Lesson`, `LearnerLessonProgress`, `UnitQuiz`, `RemedialAssignment`.
   - Kamus Digital: `Vocabulary` (`validation_status = ContentStatus::Published`) yang sudah terisi kosakata Unit 1 oleh `SectionOneContentSeeder`.
4. **Pola Arsitektur yang Harus Dipertahankan:**
   - Logika pembukaan unit/pelajaran dan aturan akses diletakkan di `app/Services/` (mis. `AccessControlService`), bukan menumpuk di Controller.
   - Hanya konten berstatus `ContentStatus::Published` yang ditampilkan ke pembelajar.
   - Jangan pernah mengirim kolom `answer_key` atau `explanation` ke props halaman learner.
