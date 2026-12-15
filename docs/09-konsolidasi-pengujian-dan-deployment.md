[Sebelumnya: Modul 08](./08-inc3b-panel-admin-kuis-kamus-dan-pratinjau.md) | [Daftar Isi](./00-peta-tutorial-dan-persiapan.md) | Modul Penutup (Akhir Tutorial)

# Modul 09: Konsolidasi Rute, Pengujian End-to-End, dan Deployment Produksi

Pada modul penutup ini, kita menuntaskan perjalanan seri tutorial **3 Increment × Top-Down per Fitur (Modul 00–09)** untuk aplikasi **PASANKU** dalam arsitektur **2 peran** (`admin` dan `learner` ditambah Mode Pratinjau `/preview` *stateless* khusus `admin`, tanpa peran Validator maupun antrean tinjauan). Kita mengonsolidasikan seluruh definisi rute di `routes/web.php`, memverifikasi kelulusan seluruh **33 pengujian otomatis Pest 3** beserta kompilasi aset produksi Vite pada **PHP 8.2+ / Laravel 12 / Inertia.js v2**, serta menelusuri panduan uji coba *end-to-end* di browser hingga kesiapan deployment produksi.

### Ringkasan Seri 3 Increment × Top-Down per Fitur (Modul 00–09)

Sepanjang seri tutorial ini, aplikasi PASANKU dibangun secara bertahap dengan pendekatan **Top-Down per Fitur (Frontend-First, Opsi 3)** — di mana setiap fitur dimulai dari kontrak rute *mock* & antarmuka halaman utama React untuk diverifikasi secara visual di browser lalu turun ke komponen pendukung, kemudian di backend dimulai dari rute produksi & `Controller`, turun ke `FormRequest`/`Policy`, `Service`, hingga `Model`/`Migration`/`Seeder` dan pengujian otomatis:

1. **Persiapan — Modul 00:** Peta arsitektur Modern Monolith (PHP 8.2+, Laravel 12, Inertia.js v2, React 19, Tailwind CSS v4, Pest 3), 12 aturan domain inti, serta verifikasi prasyarat lingkungan lokal.
2. **Increment 1 — Fondasi, Jalur Belajar, Kamus & Pelajaran (`Modul 01–03`):** Setup proyek, autentikasi & RBAC 2 peran (`admin` & `learner`), skema database utuh 25 tabel UUID beserta model dan seeder awal, halaman jalur belajar zig-zag (`LearningPath`), kamus digital (`Dictionary`), serta pemutar pelajaran (`LessonPlayer`) dan empat tipe soal terstruktur (`multiple_choice`, `word_order`, `matching`, `fill_blank`).
3. **Increment 2 — Kuis Bagian, Rekomendasi Adaptif, Remedial & Gamifikasi (`Modul 04–06`):** Evaluasi Kuis Bagian 15–20 soal (`QuizPlayer`) dengan pembukaan unit berikutnya otomatis (`>= 75`), mesin rekomendasi remedial adaptif berbasis aturan (`RecommendationService`: maks. 3 pelajaran berurutan `error_count DESC, order_number ASC`), alur remedial (`+5 XP`) beserta blokir pengulangan kuis selama remedial belum tuntas, serta gamifikasi lengkap (XP anti-duplikat `+10/+5/+25`, Level, 5 Lencana, Profil, dan Papan Skor Top 5).
4. **Increment 3 — Panel Admin & Mode Pratinjau Stateless (`Modul 07–08`):** Dasbor Admin, manajemen Bagian/Pelajaran akordeon (`Units`), dan *Lesson Builder* terpadu (`Modul 07`), dilanjutkan pengelola Kuis Bagian (`Quizzes`, termasuk impor *snapshot* soal pelajaran), Kamus Mandiri Admin (`/admin/kamus`), penerbitan langsung `draft ⇄ published` dengan *auto-versioning*, serta Mode Pratinjau `/preview` *stateless* khusus `admin` (`Modul 08`).
5. **Final — Konsolidasi, Pengujian & Deployment (`Modul 09`):** Audit utuh `routes/web.php`, verifikasi kerangka tes & seluruh 33 tes Pest 3, panduan uji coba *end-to-end* 2 peran di browser, dan langkah rilis produksi.

> **Rekomendasi Branch Git:** Sebelum melakukan audit akhir dan persiapan rilis produksi, buat branch final dari posisi akhir Increment 3B:
>
> ```powershell
> git checkout -b final-deploy
> ```
>
> **Penjelasan Kode — Inisialisasi Branch Final Deployment**
> - **Fungsi & Tujuan:** Menyediakan branch terisolasi `final-deploy` untuk konsolidasi akhir rute, verifikasi seluruh *test suite*, dan pengecekan konfigurasi sebelum rilis ke `main`.
> - **Penjelasan Kode:** `git checkout -b final-deploy`: Membuat dan langsung mengaktifkan branch baru `final-deploy` untuk tahap penutup Modul 09.
> - **Breakdown Query & Skema/Transaksi:** Perintah Git lokal ini tidak mengakses database dan tidak memicu migrasi maupun perubahan tabel.

---

## Task 9.1: Konsolidasi Kode Utuh `routes/web.php` dan Eksekusi Seluruh Pengujian Otomatis

### Tujuan dan Konsep

Sejak Modul 01 hingga Modul 08, kita menambahkan rute secara bertahap per kelompok peran (`guest`, `learner`, `admin`, dan `preview`). Pada tahap konsolidasi ini, kita memastikan isi final `routes/web.php` sudah rapi, konsisten memakai penamaan *named route* Ziggy, dan setiap grup rute terlindungi tepat oleh middleware `EnsureUserHasRole` (`role:learner` atau `role:admin`).

Selain itu, kita memastikan kerangka dasar pengujian (`tests/TestCase.php` dan `tests/Feature/ExampleTest.php`) tetap selaras dengan seluruh *test suite* Pest 3. Sebagai catatan, berkas `app/Http/Controllers/Controller.php`, `app/Providers/AppServiceProvider.php`, dan `tests/Unit/ExampleTest.php` pada proyek ini tetap menggunakan kerangka standar bawaan instalasi Laravel 12 / Pest 3 tanpa modifikasi khusus.

### Berkas yang Dibuat atau Diubah

- `routes/web.php` `[VERIFIKASI]` *(konsolidasi final dari Modul 01–08)*
- `tests/TestCase.php` `[VERIFIKASI]` *(kerangka dasar pengujian)*
- `tests/Feature/ExampleTest.php` `[VERIFIKASI]` *(tes dasar halaman utama)*

### Langkah dan Kode Lengkap

1. Pastikan isi lengkap `routes/web.php` (baris 1 sampai 93) sama persis dengan kode berikut:

```php
<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DictionaryController as AdminDictionaryController;
use App\Http\Controllers\Admin\LessonBuilderController;
use App\Http\Controllers\Admin\QuizController as AdminQuizController;
use App\Http\Controllers\Admin\UnitController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Learner\DictionaryController;
use App\Http\Controllers\Learner\LearningPathController;
use App\Http\Controllers\Learner\LessonController;
use App\Http\Controllers\Learner\ProfileController;
use App\Http\Controllers\Learner\QuizController as LearnerQuizController;
use App\Http\Controllers\PreviewController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
});

Route::post('/logout', [LogoutController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:learner'])->prefix('learner')->name('learner.')->group(function () {
    Route::get('/', [LearningPathController::class, 'index'])->name('home');
    Route::get('/lessons/{lesson}', [LessonController::class, 'show'])->name('lessons.show');
    Route::post('/lessons/{lesson}/activities/{activity}/complete', [LessonController::class, 'completeActivity'])->name('lessons.activities.complete');
    Route::post('/lessons/{lesson}/responses', [LessonController::class, 'storeResponse'])->name('lessons.responses.store');
    Route::post('/lessons/{lesson}/finish', [LessonController::class, 'finish'])->name('lessons.finish');

    Route::get('/quizzes/{unit}', [LearnerQuizController::class, 'show'])->name('quizzes.show');
    Route::post('/quizzes/{unit}/submit', [LearnerQuizController::class, 'submit'])->name('quizzes.submit');

    Route::get('/kamus', [DictionaryController::class, 'index'])->name('dictionary');
    Route::redirect('/papan-skor', '/learner/profil')->name('leaderboard');
    Route::get('/profil', [ProfileController::class, 'index'])->name('profile');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/units', [UnitController::class, 'index'])->name('units.index');
    Route::post('/units', [UnitController::class, 'store'])->name('units.store');
    Route::put('/units/{unit}', [UnitController::class, 'update'])->name('units.update');
    Route::delete('/units/{unit}', [UnitController::class, 'destroy'])->name('units.destroy');
    Route::post('/units/{unit}/lessons', [UnitController::class, 'storeLesson'])->name('lessons.store');
    Route::delete('/lessons/{lesson}', [UnitController::class, 'destroyLesson'])->name('lessons.destroy');

    Route::get('/lessons/{lesson}', [LessonBuilderController::class, 'edit'])->name('lessons.edit');
    Route::put('/lessons/{lesson}', [LessonBuilderController::class, 'update'])->name('lessons.update');
    Route::post('/lessons/{lesson}/activities', [LessonBuilderController::class, 'storeActivity'])->name('lessons.activities.store');
    Route::delete('/activities/{activity}', [LessonBuilderController::class, 'destroyActivity'])->name('activities.destroy');
    Route::patch('/lessons/{lesson}/activities/reorder', [LessonBuilderController::class, 'reorderActivities'])->name('lessons.activities.reorder');
    Route::put('/activities/{activity}/material', [LessonBuilderController::class, 'updateMaterial'])->name('activities.material.update');

    Route::post('/activities/{activity}/questions', [LessonBuilderController::class, 'storeQuestion'])->name('activities.questions.store');
    Route::put('/lesson-questions/{question}', [LessonBuilderController::class, 'updateQuestion'])->name('lesson-questions.update');
    Route::delete('/lesson-questions/{question}', [LessonBuilderController::class, 'destroyQuestion'])->name('lesson-questions.destroy');

    Route::post('/lessons/{lesson}/publish', [LessonBuilderController::class, 'publish'])->name('lessons.publish');
    Route::post('/lessons/{lesson}/unpublish', [LessonBuilderController::class, 'unpublish'])->name('lessons.unpublish');

    Route::get('/quizzes', [AdminQuizController::class, 'index'])->name('quizzes.index');
    Route::post('/quizzes/{quiz}/questions/import', [AdminQuizController::class, 'importQuestions'])->name('quizzes.questions.import');
    Route::post('/quizzes/{quiz}/questions', [AdminQuizController::class, 'storeQuestion'])->name('quizzes.questions.store');
    Route::put('/quiz-questions/{question}', [AdminQuizController::class, 'updateQuestion'])->name('quiz-questions.update');
    Route::delete('/quiz-questions/{question}', [AdminQuizController::class, 'destroyQuestion'])->name('quiz-questions.destroy');
    Route::post('/quizzes/{quiz}/publish', [AdminQuizController::class, 'publish'])->name('quizzes.publish');
    Route::post('/quizzes/{quiz}/unpublish', [AdminQuizController::class, 'unpublish'])->name('quizzes.unpublish');

    Route::get('/kamus', [AdminDictionaryController::class, 'index'])->name('dictionary.index');
    Route::post('/kamus', [AdminDictionaryController::class, 'store'])->name('dictionary.store');
    Route::put('/kamus/{vocabulary}', [AdminDictionaryController::class, 'update'])->name('dictionary.update');
    Route::delete('/kamus/{vocabulary}', [AdminDictionaryController::class, 'destroy'])->name('dictionary.destroy');
    Route::post('/kamus/{vocabulary}/publish', [AdminDictionaryController::class, 'publish'])->name('dictionary.publish');
    Route::post('/kamus/{vocabulary}/unpublish', [AdminDictionaryController::class, 'unpublish'])->name('dictionary.unpublish');
});

Route::middleware(['auth', 'role:admin'])->prefix('preview')->name('preview.')->group(function () {
    Route::get('/', [PreviewController::class, 'path'])->name('path');
    Route::get('/lessons/{lesson}', [PreviewController::class, 'showLesson'])->name('lessons.show');
    Route::post('/lessons/{lesson}/evaluate', [PreviewController::class, 'evaluateLesson'])->name('lessons.evaluate');
    Route::get('/quizzes/{unit}', [PreviewController::class, 'showQuiz'])->name('quizzes.show');
    Route::post('/quizzes/{unit}/evaluate', [PreviewController::class, 'evaluateQuiz'])->name('quizzes.evaluate');
});
```

**Penjelasan Kode — `routes/web.php`**
- **Fungsi & Tujuan:** Menjadi peta rute tunggal seluruh aplikasi PASANKU yang mengisolasi area `guest`, `learner`, `admin`, dan `preview` menggunakan middleware `auth` serta `EnsureUserHasRole` (`role:...`), sekaligus menyediakan *named routes* yang konsisten bagi Ziggy.
- **Penjelasan Kode:**
  - **Impor & Alias Controller:** Menggunakan alias eksplisit `AdminDictionaryController`, `AdminQuizController`, dan `LearnerQuizController` untuk mencegah tabrakan nama kelas antar namespace `Admin\*` dan `Learner\*`.
  - **Rute Publik, Tamu, dan Logout:** `GET /` (`welcome`) menyajikan halaman pembuka publik; grup `middleware('guest')` membungkus `/login` dan `/register`; `POST /logout` dilindungi `middleware('auth')`.
  - **Grup `learner` (`role:learner`):** Mencakup jalur belajar (`/`), pemutar pelajaran (`/lessons/{lesson}*`), kuis bagian (`/quizzes/{unit}*`), kamus (`/kamus`), profil (`/profil`), serta `Route::redirect('/papan-skor', '/learner/profil')` demi kompatibilitas tautan lama.
  - **Grup `admin` (`role:admin`):** Mencakup dasbor (`/`), CRUD bagian dan pelajaran (`/units*`, `/lessons/{lesson}`), `LessonBuilder` beserta `publish`/`unpublish`, kelola kuis bagian (`/quizzes*`) beserta `publish`/`unpublish`, dan kelola kamus mandiri (`/kamus*`) beserta `publish`/`unpublish` — tanpa rute akun Validator maupun antrean review.
  - **Grup `preview` (`role:admin`):** Mengizinkan `admin` menjalankan simulasi jalur belajar, pelajaran, dan kuis secara *stateless* melalui `PreviewController`, sementara `learner` ditolak HTTP `403`.
- **Breakdown Query & Skema/Transaksi:** Berkas definisi rute tidak mengeksekusi query SQL secara langsung; seluruh endpoint penulisan di balik rute-rute ini mendelegasikan transaksi ke lapisan `app/Services/` dan dilindungi middleware RBAC (`EnsureUserHasRole`) yang membaca `profiles.role` serta `profiles.is_active`.

2. Verifikasi berkas dasar pengujian `tests/TestCase.php`:

```php
<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    //
}
```

**Penjelasan Kode — `tests/TestCase.php`**
- **Fungsi & Tujuan:** Menyediakan kelas induk abstrak bagi seluruh *Feature Test* PHPUnit/Pest agar setiap tes mewarisi utilitas HTTP, autentikasi, session, dan bootstrap aplikasi Laravel 12.
- **Penjelasan Kode:** `abstract class TestCase extends BaseTestCase`: Mewarisi `Illuminate\Foundation\Testing\TestCase` tanpa modifikasi tambahan, karena konfigurasi *trait* seperti `RefreshDatabase` untuk `tests/Feature` dikelola terpusat melalui `tests/Pest.php`.
- **Breakdown Query & Skema/Transaksi:** Tidak memiliki skema atau query langsung; berperan sebagai kelas dasar pengujian yang bekerja bersama `RefreshDatabase` di `tests/Pest.php`.

3. Verifikasi berkas `tests/Feature/ExampleTest.php`:

```php
<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
```

**Penjelasan Kode — `tests/Feature/ExampleTest.php`**
- **Fungsi & Tujuan:** Menjadi *smoke test* paling dasar untuk memastikan aplikasi dapat melakukan *boot* penuh dan merender halaman depan publik tanpa galat server.
- **Penjelasan Kode:** `test_the_application_returns_a_successful_response()`: Mengirim permintaan `GET /` melalui `$this->get('/')` dan memverifikasi status respons HTTP `200` (`assertStatus(200)`), memastikan rute `welcome`, middleware web, dan render Inertia berjalan normal.
- **Breakdown Query & Skema/Transaksi:** Menguji rute publik `GET /` yang merender `Welcome` secara *read-only* tanpa melakukan `INSERT` atau `UPDATE` ke database.

> **Catatan Berkas Kerangka Bawaan:** Berkas `app/Http/Controllers/Controller.php`, `app/Providers/AppServiceProvider.php`, dan `tests/Unit/ExampleTest.php` tetap menggunakan templat bawaan Laravel 12 dan Pest 3 (tanpa kode tambahan) agar struktur proyek tetap bersih dan ringan.

### Checkpoint Verifikasi

Jalankan seluruh Unit Test dan Feature Test Pest 3 serta kompilasi produksi Vite:

```powershell
php artisan test
npm run build
```

**Penjelasan Kode — Eksekusi Suite Pengujian & Build Produksi**
- **Fungsi & Tujuan:** Memverifikasi kelulusan seluruh **33 tes** backend (`7` Unit Test di `tests/Unit/` + `26` Feature Test di `tests/Feature/`) serta memastikan seluruh halaman React dan aset Tailwind CSS v4 siap dikompilasi untuk produksi.
- **Penjelasan Kode:**
  - `php artisan test`: Menjalankan seluruh Unit Test dan Feature Test Pest 3 di atas database SQLite `:memory:` (`ExampleTest`, `GamificationServiceTest`, `RecommendationServiceTest`, `ScoringServiceTest`, `AdminContentManagementTest`, `AuthAndRbacTest`, `ContentValidationAndPreviewTest`, `DictionaryManagementTest`, `FoundationSmokeTest`, `GamificationAndLearnerPagesTest`, `LessonLearningAndSecurityTest`, `QuizAndRemedialTest`, dan `SectionOneContentSeederTest`).
  - `npm run build`: Menjalankan Vite untuk menghasilkan berkas JS/CSS produksi ter-hash di direktori `public/build/`.
- **Breakdown Query & Skema/Transaksi:** Eksekusi `php artisan test` menjalankan seluruh migrasi skema 25 tabel domain UUID (tanpa `content_reviews` maupun peran `validator`) di SQLite `:memory:` pada setiap pengujian `RefreshDatabase`, termasuk verifikasi transaksi `DB::transaction()` pada `ScoringService`, `LearningService`, `QuizService`, `RecommendationService`, `GamificationService`, dan `ContentValidationService`.

Hasil yang diharapkan saat seluruh langkah dari Modul 01 sampai Modul 08 berhasil dibangun:
- `php artisan test`: seluruh **33 tes** pada `tests/Unit/` dan `tests/Feature/` lulus 100% tanpa ada yang gagal atau dilewati.
- `npm run build`: Vite selesai mengompilasi aset produksi React dan Tailwind CSS v4 ke `public/build/` tanpa galat kompilasi maupun impor modul yang hilang.

---

## Task 9.2: Panduan Uji Coba End-to-End 2 Peran di Browser dan Persiapan Deployment Produksi

### Tujuan dan Konsep

Pengujian otomatis Pest memastikan aturan bisnis, RBAC, dan skema Inertia berjalan benar di atas database memori SQLite. Namun, sebelum aplikasi dinyatakan tuntas, kita perlu memverifikasi pengalaman interaksi nyata di browser menggunakan MySQL lokal (Laragon) untuk alur **2 peran** (`Admin` dan `Pelajar`) plus **Mode Pratinjau `/preview`** *stateless*: **Admin** menyusun kurikulum, menguji di pratinjau, serta menerbitkan langsung pelajaran, kuis bagian, dan kamus (`draft ⇄ published`), lalu **Pelajar** mempelajari materi, mengikuti kuis/remedial, mencari kamus, dan melihat profil gamifikasi. Setelah verifikasi lokal tuntas, aplikasi disiapkan mengikuti standar deployment produksi (`VPS Nginx + PHP-FPM`, `Shared Hosting`, atau `Laravel Cloud`).

### Berkas yang Dibuat atau Diubah

- `.env` `[UBAH]` *(konfigurasi lingkungan lokal Laragon dan server produksi; tidak masuk Git)*
- `README.md` `[VERIFIKASI]` *(referensi panduan instalasi dan kredensial demo)*
- [docs/TECH_STACK.md](../docs/TECH_STACK.md) `[VERIFIKASI]` *(referensi standar deployment produksi)*

### Langkah dan Kode Lengkap

#### A. Persiapan Database Lokal dan Akun Demo

1. Pastikan layanan MySQL di Laragon aktif dan database `pasanku` sudah dibuat, lalu jalankan migrasi, seeder, dan server lokal:

```powershell
php artisan migrate --seed
npm run build
php artisan serve
```

**Penjelasan Kode — Perintah Persiapan Database Lokal dan Server Pengembangan (Bagian A)**
- **Fungsi & Tujuan:** Menyiapkan database MySQL lokal (Laragon) beserta data awal aplikasi, membangun aset frontend, dan menjalankan server pengembangan lokal untuk uji coba klik nyata 2 peran di browser.
- **Penjelasan Kode:**
  - `php artisan migrate --seed`: Menjalankan seluruh berkas migrasi skema tabel di `database/migrations/` lalu langsung mengeksekusi `DatabaseSeeder` (`InitialAdminSeeder` untuk akun `admin`, `InitialCurriculumSeeder` untuk 5 bagian, 25 kerangka pelajaran, dan 5 kerangka kuis, `BadgeSeeder` untuk 5 lencana master, serta `SectionOneContentSeeder` yang mengisi dan menerbitkan Bagian 1 Pelajaran 1.1–1.5 + Kuis Bagian 1).
  - `npm run build`: Mengompilasi aset React (JSX) dan Tailwind CSS v4 ke `public/build/` agar dapat langsung disajikan oleh `php artisan serve` tanpa perlu Vite dev server (kecuali jika ingin *hot-reload* dengan `npm run dev`).
  - `php artisan serve`: Menjalankan server HTTP bawaan PHP pada `http://127.0.0.1:8000` untuk verifikasi *end-to-end* di browser.
- **Breakdown Query & Skema/Transaksi:** `php artisan migrate --seed` mengeksekusi DDL penciptaan 25 tabel domain UUID beserta tabel sesi/cache/jobs Laravel, lalu menyisipkan seed awal secara idempoten (aman dijalankan ulang tanpa menduplikasi data).

Jika ingin menguji perubahan tampilan dengan *hot-reload*, jalankan `npm run dev` di terminal kedua. Buka aplikasi di `http://127.0.0.1:8000`.

2. Gunakan akun bawaan dari `InitialAdminSeeder` dan pendaftaran mandiri Pelajar:

| Peran | Kredensial Login | Password | Halaman Awal |
| --- | --- | --- | --- |
| **Admin** | `admin` (username) | `password123` | `/admin` |
| **Pelajar** | Daftar mandiri di `/register` (email) | Pilihan pengguna (min. 8 karakter) | `/learner` |

#### B. Skenario Klik Nyata End-to-End 2 Peran di Browser

1. **Tahap 1: Admin Menyusun, Menguji di Pratinjau, dan Menerbitkan Konten Langsung**
   - Masuk lewat `/login` menggunakan akun `admin` (`password123`).
   - Buka menu **Kurikulum** (`/admin/units`), perluas **Bagian 2: Perkenalan Diri dan Identitas**, lalu klik **Kelola** pada Pelajaran 2.1 (`/admin/lessons/{lesson}`) *(Bagian 1 beserta Pelajaran 1.1–1.5 dan Kuis Bagian 1 sudah terisi dan terbit otomatis oleh `SectionOneContentSeeder`, sedangkan perubahan pada Bagian 1 yang sudah terbit akan menaikkan `content_version` ke v2 dan mengembalikan statusnya ke `draft`)*.
   - Tambahkan aktivitas **Materi** (isi teks materi, catatan, kosakata, dan contoh kalimat) serta aktivitas **Latihan** berisi soal-soal (pilihan ganda, susun kata, mencocokkan pasangan, dan isian rumpang). Coba tombol **Naik** atau **Turun** pada kartu aktivitas untuk memastikan urutan tersimpan.
   - Uji validasi terbit langsung: klik **Terbitkan Pelajaran** saat aktivitas latihan masih kosong untuk memastikan muncul pesan galat validasi, tambahkan minimal 1 soal lalu klik **Terbitkan Pelajaran** hingga status berubah menjadi `published` (`Terbit`), serta coba **Kembalikan ke Draf** (`unpublish`).
   - Buka **Kelola Kuis Bagian** (`/admin/quizzes`), pilih Bagian 2, lengkapi 15 sampai 20 soal (lewat **Ambil dari Soal Pelajaran** maupun **Tambah Soal Manual**) dengan pemetaan `primary_lesson_id`, verifikasi penolakan terbit di bawah 15 soal, lalu klik **Terbitkan Kuis**.
   - Buka menu **Kamus** (`/admin/kamus`), tambah entri kata Bahasa Pasan baru lewat **Simpan Entri**, lalu klik **Terbitkan** agar tampil di sisi Pelajar.
   - Buka **Mode Pratinjau** (`/preview`), uji filter **Semua Status** vs **Hanya Terbit**, jalankan simulasi pelajaran maupun kuis, dan pastikan tidak ada progres atau XP yang tercatat. Klik **Keluar Pratinjau** untuk kembali ke `/admin`, lalu klik **Keluar**.

2. **Tahap 2: Pelajar Belajar, Mencari Kamus, Kuis/Remedial, dan Memantau Gamifikasi**
   - Buka `/register`, isi **Nama Lengkap**, **Email**, **Password**, dan **Konfirmasi Password**, lalu klik **Buat Akun Pelajar**.
   - Di halaman `/learner`, pastikan Bagian 1 terbuka dan Pelajaran 1.1 menampilkan tombol **MULAI**. Klik untuk membuka `LessonPlayer`.
   - Baca seluruh materi dan jawab semua soal latihan hingga akhir. Pastikan skor `>= 75` menghasilkan status lulus, hadiah `+10 XP`, dan terbukanya pelajaran berikutnya.
   - Buka menu **Kamus** (`/learner/kamus`), coba kolom pencarian dan filter huruf awal untuk memastikan hanya entri kamus yang sudah diterbitkan Admin (`published`) yang tampil, sementara kosakata internal materi pelajaran tetap tersembunyi.
   - Buka menu **Profil** (`/learner/profil`), verifikasi tampilan **Tingkat** (*Level*), **Lencana Pencapaian**, **Riwayat Kuis Bagian**, **Riwayat XP**, serta **Papan Skor** 5 teratas di kolom kanan. Kunjungi `/learner/papan-skor` di bilah alamat dan pastikan otomatis dialihkan ke `/learner/profil`.
   - Kerjakan Kuis Bagian 1 dengan skenario gagal (`< 75`) terlebih dahulu untuk memverifikasi munculnya maksimal 3 tugas remedial adaptif dan pemblokiran pengulangan kuis sebelum remedial tuntas, lalu selesaikan remedial (`+5 XP` per pelajaran remedial) dan ulangi kuis hingga lulus (`>= 75`, `+25 XP`, serta Bagian 2 terbuka).

#### C. Persiapan Konfigurasi dan Langkah Deployment Produksi

Sebelum mengunggah aplikasi ke server produksi (**VPS Nginx + PHP-FPM**, **Shared Hosting**, atau **Laravel Cloud**), sesuaikan variabel kunci pada berkas `.env` server produksi (jangan pernah mengunggah `.env` ke repositori Git):

```env
APP_NAME="Pasanku"
APP_ENV=production
APP_KEY=base64:ISI_KUNCI_APLIKASI_PRODUKSI
APP_DEBUG=false
APP_URL=https://domain-pasanku-anda.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pasanku_prod
DB_USERNAME=user_db_produksi
DB_PASSWORD=password_kuat_db

SESSION_DRIVER=database
```

**Penjelasan Kode — Konfigurasi Lingkungan Produksi (`.env`) (Bagian C)**
- **Fungsi & Tujuan:** Menyimpan kredensial dan parameter runtime khusus server produksi secara terpisah dari kode sumber agar `.env` tidak pernah masuk ke repositori Git.
- **Penjelasan Kode:**
  - `APP_NAME="Pasanku"`, `APP_ENV=production`, `APP_DEBUG=false`: Mengaktifkan mode produksi dan mematikan tampilan *stack trace* agar detail query SQL, nama tabel, atau rahasia lingkungan tidak bocor ke pengguna saat terjadi error.
  - `APP_KEY=base64:...`: Kunci enkripsi aplikasi untuk cookie, sesi, dan payload terenkripsi; harus unik di server produksi (`php artisan key:generate`).
  - `APP_URL=https://domain-pasanku-anda.com`: Wajib menggunakan protokol `https://` yang sama dengan domain publik agar cookie sesi dan generator URL Ziggy konsisten.
  - `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`: Kredensial koneksi MySQL 8.0+ khusus database produksi dengan kata sandi kuat.
  - `SESSION_DRIVER=database`: Menyimpan sesi pengguna di tabel `sessions` database sehingga konsisten dengan migrasi Laravel dan aman saat aplikasi diskalakan.
- **Breakdown Query & Skema/Transaksi:** Dengan `SESSION_DRIVER=database`, Laravel membaca dan menulis sesi terenkripsi ke tabel `sessions` (dari migrasi awal) serta menghubungkan seluruh operasi Eloquent ke instance MySQL produksi `pasanku_prod`.

Jalankan urutan perintah deployment standar di server produksi berikut (sesuai [docs/TECH_STACK.md](../docs/TECH_STACK.md) bagian 6):

```bash
# 1. Tarik kode terbaru dari branch main di GitHub
git pull origin main

# 2. Instal dependensi PHP khusus produksi
composer install --no-dev --optimize-autoloader

# 3. Instal dependensi frontend dan kompilasi bundle React + Tailwind CSS v4
npm ci && npm run build

# 4. Jalankan migrasi skema database secara non-interaktif
php artisan migrate --force

# 5. Jalankan seeder awal (hanya dijalankan sekali saat inisialisasi awal)
php artisan db:seed

# 6. Tautkan folder storage publik
php artisan storage:link

# 7. Optimalkan cache konfigurasi, route, dan view Laravel
php artisan optimize
```

**Penjelasan Kode — Urutan Perintah Deployment Produksi 7 Langkah (Bagian C)**
- **Fungsi & Tujuan:** Menstandardisasi proses rilis dari repositori GitHub ke server produksi (**VPS Nginx + PHP-FPM**, **Shared Hosting**, atau **Laravel Cloud**) agar deterministik, aman, dan berkinerja optimal.
- **Penjelasan Kode:**
  - `git pull origin main`: Mengambil commit rilis terbaru dari cabang `main`.
  - `composer install --no-dev --optimize-autoloader`: Menginstal dependensi PHP produksi saja (tanpa Pest/Faker/dev tools) serta membangun *classmap autoloader* yang dioptimalkan.
  - `npm ci && npm run build`: Menginstal dependensi Node secara bersih dan deterministik mengikuti `package-lock.json`, lalu membangun aset statis produksi (`public/build/manifest.json` dan berkas JS/CSS ter-hash) sehingga server produksi tidak menjalankan `npm run dev`.
  - `php artisan migrate --force`: Menjalankan seluruh migrasi skema secara non-interaktif di mode produksi; flag `--force` wajib di `APP_ENV=production` agar proses deployment tidak terhenti menunggu konfirmasi manual.
  - `php artisan db:seed`: Dijalankan **hanya satu kali** saat instalasi pertama untuk membuat akun awal `admin`, kurikulum awal 5 bagian, 5 lencana master, dan konten Bagian 1 terbit (segera ganti password bawaan `admin` setelah aktif).
  - `php artisan storage:link`: Membuat *symbolic link* dari `public/storage` ke `storage/app/public` agar berkas publik dapat diakses web server.
  - `php artisan optimize`: Meng-cache konfigurasi, rute, dan view Laravel agar setiap kunjungan Inertia memiliki latensi minimal.
- **Breakdown Query & Skema/Transaksi:**
  - Seluruh berkas migrasi di `database/migrations/` (termasuk penghapusan `content_reviews` dan penyederhanaan peran menjadi `admin`/`learner`) berjalan berurutan secara deterministik dan dicatat di tabel `migrations`, membentuk 25 tabel domain UUID beserta tabel sistem Laravel.
  - `php artisan db:seed` mengeksekusi penyisipan awal akun `admin`, kurikulum awal, 5 lencana master, dan konten Bagian 1 secara idempoten.

Setelah perintah di atas selesai, pastikan hak akses direktori `storage/` dan `bootstrap/cache/` dapat ditulis oleh pengguna web server (misalnya `www-data` pada Nginx + PHP-FPM) serta aktifkan sertifikat SSL (HTTPS).

### Checkpoint Verifikasi

Pastikan seluruh butir verifikasi akhir berikut terpenuhi (merujuk [docs/ACCEPTANCE_CRITERIA.md](../docs/ACCEPTANCE_CRITERIA.md)) sebelum proyek dinyatakan selesai dan siap dirilis:

- [ ] Seluruh **33 tes** (`7` Unit Test dan `26` Feature Test) pada `php artisan test` lulus 100% tanpa ada yang gagal atau dilewati.
- [ ] Perintah `npm run build` selesai membangun bundle `public/build/` tanpa galat.
- [ ] Uji coba manual **2 peran** di browser (`admin` dan akun `learner` baru) beserta simulasi `/preview` berjalan lancar tanpa pesan galat konsol browser maupun error HTTP 500.
- [ ] Inspeksi jaringan atau HTML halaman Pelajar memastikan kunci jawaban (`answer_key`) tidak pernah dikirim ke browser Pelajar.
- [ ] Evaluasi di `/preview` dipastikan tidak menulis data baru ke tabel progres, percobaan, remedial, atau transaksi XP.
- [ ] Berkas `.env` tidak tercatat di `git status` dan tetap aman tercantum di `.gitignore`.

---

[Sebelumnya: Modul 08](./08-inc3b-panel-admin-kuis-kamus-dan-pratinjau.md) | [Daftar Isi](./00-peta-tutorial-dan-persiapan.md) | Modul Penutup (Akhir Tutorial)
