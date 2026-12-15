[Daftar Isi](./00-peta-tutorial-dan-persiapan.md) | [Folder Panduan Bertahap (Modul 01–03)](./bertahap/README.md) | [Modul 01 (Referensi Penuh)](./01-inc1a-setup-auth-dan-rbac.md)

# Alur Praktik Top-Down Incremental (Walking Skeleton) — Increment 1 (Modul 01–03)

> **Panduan Detail per Modul:** Versi detail dengan potongan kode bertahap tersedia di [`docs/bertahap/`](./bertahap/README.md): [Modul 01](./bertahap/01-inc1a-setup-auth-dan-rbac.md) | [Modul 02](./bertahap/02-inc1b-jalur-belajar-dan-kamus-digital.md) | [Modul 03](./bertahap/03-inc1c-pelajaran-dan-latihan-interaktif.md).

Dokumen ini menyusun ulang langkah praktik **Increment 1** (mulai **Task 1.2** hingga akhir **Modul 03**) dengan pendekatan **Top-Down Incremental (Walking Skeleton)**:
- Mulai dari versi halaman paling tipis yang **langsung hidup di browser**, lalu tambah lapisan demi lapisan secara mengalir.
- Setiap lapisan hanya menyentuh **1–2 file inti** dan selalu diakhiri **Checkpoint Browser / Terminal**.
- Kode lengkap setiap file tetap merujuk ke dokumen referensi (`01`, `02`, `03`) agar dokumen ini tetap ringkas sebagai peta belajar.

---

## Prasyarat Awal (Sudah Selesai di Task 1.1)

- Proyek Laravel 12 + Inertia v2 + React 19 + Tailwind v4 + Pest 3 terpasang.
- Konfigurasi `app.blade.php`, `app.jsx`, `app.css` (token *warm cream* & kelas `.tactile-*`), `vite.config.js`, `phpunit.xml`, dan aset `public/images/*.png` siap.
- `.env` memakai `SESSION_DRIVER=file` dan `CACHE_STORE=file` sementara selama fase *mock* Bagian A (dikembalikan ke `database` saat mulai menyambung DB di Fase 1B).

---

## Modul 01 (Task 1.2 – 1.6): UI Publik, Autentikasi & Fondasi DB

### Fase 1A — UI Publik & Auth (Selalu Hidup di Browser)

- [ ] **Lapisan 1 — `Welcome.jsx` Versi Minimal**
  - **File disentuh:** `routes/web.php` `[SEMENTARA / MOCK]`, `resources/js/Pages/Welcome.jsx`
  - **Fungsi & Sambungan:** `GET /` di `routes/web.php` memanggil `Inertia::render('Welcome')` → `app.blade.php` → `app.jsx` memuat `Pages/Welcome.jsx` versi paling minimal (hanya `<Head>`, tagline, judul, dan deskripsi singkat memakai `bg-canvas` & `text-ink` dari `app.css`).
  - **Checkpoint Browser:** Jalankan `php artisan serve` + `npm run dev`, buka `http://127.0.0.1:8000/`. Halaman tampil dengan latar krem hangat `#FFF9F0` tanpa error.
  - **Rujukan Kode Penuh:** [Modul 01 — Task 1.2 (`routes/web.php` & `Welcome.jsx`)](./01-inc1a-setup-auth-dan-rbac.md#task-12-membangun-ui-autentikasi-tactilebutton-wovendivider-guestlayout-welcome-login-register-dan-mock-route-sementara--mock)

- [ ] **Lapisan 2 — Kerangka `GuestLayout.jsx`**
  - **File disentuh:** `resources/js/Layouts/GuestLayout.jsx`, `resources/js/Pages/Welcome.jsx`
  - **Fungsi & Sambungan:** Membuat kerangka header *sticky* (ikon `pasanku_app_icon.png`, teks `PASANKU`, tombol `Masuk` → `/login` dan `Daftar` → `/register`, serta pembacaan aman `usePage().props.auth?.user`), lalu membungkus isi `Welcome.jsx` dengan `<GuestLayout>`.
  - **Checkpoint Browser:** Refresh `/` — header logo dan tautan tamu muncul rapi di atas; pada mobile maupun desktop tidak ada overflow.
  - **Rujukan Kode Penuh:** [Modul 01 — `GuestLayout.jsx`](./01-inc1a-setup-auth-dan-rbac.md#3-resourcesjslayoutsguestlayoutjsx-baru)

- [ ] **Lapisan 3 — Hero Maskot & `WovenDivider.jsx`**
  - **File disentuh:** `resources/js/Components/UI/WovenDivider.jsx`, `resources/js/Pages/Welcome.jsx`
  - **Fungsi & Sambungan:** Menambahkan gambar maskot `/images/pasanku_logo_cream.png` pada `Welcome.jsx`, lalu membuat ornamen pemisah belah ketupat `WovenDivider` (`bg-brand` & `bg-accent` dari `app.css`) dan memasangnya di bawah deskripsi hero.
  - **Checkpoint Browser:** Refresh `/` — maskot menyatu mulus di atas latar `#FFF9F0` dan pemisah tenun 3 belah ketupat tampil di tengah.
  - **Rujukan Kode Penuh:** [Modul 01 — `WovenDivider.jsx`](./01-inc1a-setup-auth-dan-rbac.md#2-resourcesjscomponentsuiwovendividerjsx-baru)

- [ ] **Lapisan 4 — `TactileButton.jsx` & 3 Kartu Fitur di `Welcome.jsx`**
  - **File disentuh:** `resources/js/Components/UI/TactileButton.jsx`, `resources/js/Pages/Welcome.jsx`
  - **Fungsi & Sambungan:** Membuat komponen tombol 3D taktil (`brand`, `accent`, `success`, `neutral` + auto-`<Link>` bila ada `href`), lalu memasang tombol CTA (`MULAI BELAJAR` → `/register`, `SUDAH PUNYA AKUN` → `/login`, atau `Lanjutkan sebagai ...` saat login) dan 3 kartu fitur di `Welcome.jsx`.
  - **Checkpoint Browser:** Refresh `/` — klik tahan tombol CTA untuk melihat efek tekan ke bawah (`4px`), dan uji lebar layar desktop (3 kolom kartu) vs mobile (1 kolom).
  - **Rujukan Kode Penuh:** [Modul 01 — `TactileButton.jsx` & `Welcome.jsx`](./01-inc1a-setup-auth-dan-rbac.md#1-resourcesjscomponentsuitactilebuttonjsx-baru)

- [ ] **Lapisan 5 — Halaman `/login` Bertahap**
  - **File disentuh:** `resources/js/Pages/Auth/Login.jsx`
  - **Fungsi & Sambungan:** `GET /login` di `routes/web.php` merender `Auth/Login`. Mulai dari kerangka `<GuestLayout showAuthLinks={false}>` + input `login` & `password`, lalu pasang `useForm` Inertia (`post('/login')`), checkbox `remember`, dan pesan error per field (`errors.login`, `errors.password`).
  - **Checkpoint Browser:** Klik `Masuk` dari `/` — berpindah mulus ke `/login` tanpa reload penuh, header bersih tanpa link tamu, dan tautan `Daftar di sini` siap dipakai.
  - **Rujukan Kode Penuh:** [Modul 01 — `Auth/Login.jsx`](./01-inc1a-setup-auth-dan-rbac.md#5-resourcesjspagesauthloginjsx-baru)

- [ ] **Lapisan 6 — Halaman `/register` Bertahap**
  - **File disentuh:** `resources/js/Pages/Auth/Register.jsx`
  - **Fungsi & Sambungan:** `GET /register` di `routes/web.php` merender `Auth/Register`. Menggunakan `GuestLayout` + `TactileButton` + `useForm` untuk 4 field (`full_name`, `email`, `password`, `password_confirmation`) yang kelak mengirim `POST /register`.
  - **Checkpoint Browser:** Uji navigasi bolak-balik `/` ↔ `/login` ↔ `/register` di browser. Seluruh UI publik Modul 01 sudah utuh.
  - **Rujukan Kode Penuh:** [Modul 01 — `Auth/Register.jsx`](./01-inc1a-setup-auth-dan-rbac.md#6-resourcesjspagesauthregisterjsx-baru)

---

### Fase 1B — Menghidupkan Backend & Database Lapis demi Lapis

- [ ] **Lapisan 7 — Identitas Pengguna UUID (`users`, `profiles`) & Akun Admin Awal**
  - **File disentuh:** `app/Enums/UserRole.php`, `database/migrations/0001_01_01_000000_create_users_table.php`, `database/migrations/2026_01_01_000001_create_profiles_table.php`, `app/Models/User.php`, `app/Models/Profile.php`, `database/seeders/InitialAdminSeeder.php`
  - **Fungsi & Sambungan:** Mengubah `users` ke UUID (`username` & `email` nullable), memisahkan profil peran (`UserRole::Admin` / `UserRole::Learner`, `is_active`) ke `profiles` 1:1, dan menanamkan akun awal `admin` (`password123`).
  - **Checkpoint Terminal:** Kembalikan `.env` ke `SESSION_DRIVER=database` & `CACHE_STORE=database`, jalankan `php artisan migrate:fresh`, lalu `php artisan db:seed --class=InitialAdminSeeder` dan cek baris `users` + `profiles` terbuat.
  - **Rujukan Kode Penuh:** [Modul 01 — Task 1.3 & Task 1.4](./01-inc1a-setup-auth-dan-rbac.md#bagian-b-integrasi-backend-nyata--skema-database-utuh-7-enum-25-tabel-25-model-seeder-awal-auth--rbac)

- [ ] **Lapisan 8 — Login, Logout & RBAC Nyata (`HandleInertiaRequests`, `EnsureUserHasRole`)**
  - **File disentuh:** `app/Http/Middleware/HandleInertiaRequests.php`, `app/Http/Middleware/EnsureUserHasRole.php`, `bootstrap/app.php`, `app/Http/Controllers/WelcomeController.php`, `app/Http/Requests/Auth/LoginRequest.php`, `app/Http/Controllers/Auth/LoginController.php`, `app/Http/Controllers/Auth/LogoutController.php`, `routes/web.php` `[UBAH → INTEGRASI BACKEND]`
  - **Fungsi & Sambungan:** `routes/web.php` mengganti rute mock `/` & `/login` dengan controller nyata + memasang middleware `role:admin` & `role:learner` serta placeholder `/learner`, `/admin`, `/preview`. `HandleInertiaRequests` membagikan `auth.user` dan `flash` ke seluruh halaman React.
  - **Checkpoint Browser:** Buka `/login`, masuk dengan `admin` / `password123` → langsung diarahkan ke `/admin` (*Admin Dashboard Placeholder*). Cek juga `Welcome` saat login: tombol berubah menjadi *Lanjutkan sebagai Admin Pasanku*.
  - **Rujukan Kode Penuh:** [Modul 01 — Task 1.5](./01-inc1a-setup-auth-dan-rbac.md#task-15-middleware-rbac-auth-controllers-dan-ubah--integrasi-backend-routeswebphp)

- [ ] **Lapisan 9 — Register Nyata & Pembukaan Bagian 1 Otomatis**
  - **File disentuh:** `app/Enums/ContentStatus.php`, migrasi `units` & `unit_unlocks`, `app/Models/Unit.php`, `app/Models/UnitUnlock.php`, `app/Http/Requests/Auth/RegisterRequest.php`, `app/Http/Controllers/Auth/RegisterController.php`
  - **Fungsi & Sambungan:** `POST /register` memvalidasi input tanpa field `role`, lalu dalam `DB::transaction()` membuat `User`, `Profile` (`UserRole::Learner`), dan membuka Bagian 1 di `unit_unlocks`.
  - **Checkpoint Browser:** Daftar akun baru di `/register` → otomatis login dan diarahkan ke `/learner`. Coba buka `/admin` atau `/preview` dengan akun Pelajar tersebut → ditolak **403 Forbidden**.
  - **Rujukan Kode Penuh:** [Modul 01 — `RegisterRequest` & `RegisterController`](./01-inc1a-setup-auth-dan-rbac.md#5-apphttprequestsauthregisterrequestphp-baru)

- [ ] **Lapisan 10 — Lengkapi Skema 25 Tabel, 25 Model, Seeder Lengkap & Tes Modul 01**
  - **File disentuh:** Sisa Enum (`ActivityType`, `QuestionType`, `AttemptStatus`, `RemedialStatus`, `XpActivityType`), sisa migrasi (`2026_01_01_000002` s.d. `000004`), sisa Model UUID (`app/Models/*`), `UserFactory`, `InitialCurriculumSeeder`, `BadgeSeeder`, `SectionOneContentSeeder`, `DatabaseSeeder`, `tests/Feature/AuthAndRbacTest.php`, `tests/Feature/FoundationSmokeTest.php`
  - **Fungsi & Sambungan:** Melengkapi seluruh 25 tabel domain, relasi model, dan seeder kurikulum Bagian 1 + lencana agar fondasi Modul 02–09 siap pakai. *(Catatan: jika `HandleInertiaRequests` di Lapisan 8 belum menghitung `total_xp` dari `XpTransaction`, aktifkan baris tersebut di langkah ini).*
  - **Checkpoint Terminal:** Jalankan `php artisan migrate:fresh --seed`, `php artisan test`, dan `npm run build` — seluruh tes Modul 01 lulus.
  - **Rujukan Kode Penuh:** [Modul 01 — Task 1.3, 1.4 & 1.6](./01-inc1a-setup-auth-dan-rbac.md#bagian-c-verifikasi-akhir-tes-pest--browser)

---

## Modul 02: Jalur Belajar & Kamus Digital Learner

- [ ] **Lapisan 11 — `AppLayout.jsx` & `LearningPath.jsx` Minimal (Banner Bagian)**
  - **File disentuh:** `resources/js/Layouts/AppLayout.jsx`, `resources/js/Pages/Learner/LearningPath.jsx` (versi awal: judul + daftar banner Bagian), `routes/web.php` `[SEMENTARA / MOCK]`
  - **Fungsi & Sambungan:** `GET /learner` merender `Learner/LearningPath` di dalam `AppLayout` (sidebar desktop, top bar & bottom nav mobile, menu user + logout).
  - **Checkpoint Browser:** Login sebagai Pelajar → masuk `/learner`, lihat sidebar & bottom nav responsif beserta banner `BAGIAN 1` merah taktil.
  - **Rujukan Kode Penuh:** [Modul 02 — Task 2.1, 2.2 & 2.3](./02-inc1b-jalur-belajar-dan-kamus-digital.md)

- [ ] **Lapisan 12 — Simpul Zig-Zag (`LessonNode`), `ProgressBar`, Komponen Status & `rightRail`**
  - **File disentuh:** `resources/js/Components/UI/ProgressBar.jsx`, `StatusBadge.jsx`, `EmptyState.jsx`, `ErrorState.jsx`, `PageSkeleton.jsx`, perluasan `LearningPath.jsx`
  - **Fungsi & Sambungan:** Menambahkan simpul zig-zag 4 status (`completed`, `active` `MULAI`, `locked`, `unpublished`) serta bilah kanan (`rightRail`) untuk kartu Tingkat/XP dan Progres Kurikulum.
  - **Checkpoint Browser:** Refresh `/learner` — simpul zig-zag tampil di tengah dan bilah kanan tampil di desktop (atau di bawah pada mobile).
  - **Rujukan Kode Penuh:** [Modul 02 — Task 2.1 & 2.2](./02-inc1b-jalur-belajar-dan-kamus-digital.md#task-21-komponen-ui-dasar--applayoutjsx-baru)

- [ ] **Lapisan 13 — Integrasi Backend Jalur Belajar (`AccessControlService` & `LearningPathController`)**
  - **File disentuh:** `app/Services/AccessControlService.php`, `app/Http/Controllers/Learner/LearningPathController.php`, `routes/web.php` `[UBAH → INTEGRASI BACKEND]`
  - **Fungsi & Sambungan:** `GET /learner` memanggil `LearningPathController@index` → membaca `Unit` terbit dari DB dan menentukan status tiap pelajaran lewat `AccessControlService` (berbasis `unit_unlocks` dan `learner_lesson_progress`).
  - **Checkpoint Browser:** Refresh `/learner` dengan data seeder asli — Bagian 1 aktif (Pelajaran 1.1 `MULAI`, 1.2–1.5 `Terkunci`), Bagian 2–5 terkunci.
  - **Rujukan Kode Penuh:** [Modul 02 — Task 2.4 & 2.5](./02-inc1b-jalur-belajar-dan-kamus-digital.md#bagian-b--backend-nyata--integrasi)

- [ ] **Lapisan 14 — Kamus Digital Bertahap (`Dictionary.jsx` + `DictionaryController` + Tes)**
  - **File disentuh:** `resources/js/Pages/Learner/Dictionary.jsx` (minimal `EmptyState` & kartu kata → tambah search *debounce* 300ms & chip huruf), `app/Http/Controllers/Learner/DictionaryController.php`, `routes/web.php`, `tests/Feature/LearningPathAndDictionaryTest.php`
  - **Fungsi & Sambungan:** `GET /learner/kamus` memanggil `DictionaryController@index` yang hanya mengambil `Vocabulary::dictionary()` berstatus `Published` (kosakata internal pelajaran tidak bocor ke kamus).
  - **Checkpoint Browser & Terminal:** Buka `/learner/kamus` dari tombol/sidebar, uji tampilan kosong atau contoh entri, lalu jalankan `php artisan test --filter=LearningPathAndDictionaryTest`.
  - **Rujukan Kode Penuh:** [Modul 02 — `Dictionary.jsx`, `DictionaryController` & Task 2.6](./02-inc1b-jalur-belajar-dan-kamus-digital.md#2-resourcesjspageslearnerdictionaryjsx-baru)

---

## Modul 03: Pelajaran, Materi Microlearning & 4 Tipe Latihan

- [ ] **Lapisan 15 — `FocusLayout.jsx` & `LessonPlayer.jsx` Minimal (Kartu Materi Saja)**
  - **File disentuh:** `resources/js/Layouts/FocusLayout.jsx`, `resources/js/Pages/Learner/LessonPlayer.jsx` (versi awal: header `X` + `ProgressBar` + kartu Materi Singkat, Catatan, Kosakata Kunci, Contoh Kalimat), `routes/web.php` `[SEMENTARA / MOCK]`
  - **Fungsi & Sambungan:** Mengklik simpul `MULAI` pada Pelajaran 1.1 di `/learner` membuka `/learner/lessons/{lesson}` dalam mode fokus bebas distraksi.
  - **Checkpoint Browser:** Klik `MULAI` di `/learner` — masuk ke `FocusLayout`, baca kartu materi pertama, dan pastikan tombol `X` kembali ke `/learner`.
  - **Rujukan Kode Penuh:** [Modul 03 — Task 3.1 & 3.3](./03-inc1c-pelajaran-dan-latihan-interaktif.md)

- [ ] **Lapisan 16 — 4 Komponen Soal Satu per Satu & Panel Umpan Balik / Hasil**
  - **File disentuh:** `resources/js/Components/Questions/MultipleChoice.jsx` → `FillBlank.jsx` → `WordOrder.jsx` → `MatchingPairs.jsx`, `QuestionSummary.jsx`, perluasan `LessonPlayer.jsx`, `HandleInertiaRequests.php` (`flash.lesson_feedback` & `lesson_result`), mock POST di `routes/web.php`
  - **Fungsi & Sambungan:** Menambahkan komponen latihan satu per satu ke `LessonPlayer.jsx` dan menyambungkan tombol **Periksa Jawaban** & **Selesaikan Pelajaran** ke flash Inertia sementara.
  - **Checkpoint Browser:** Uji setiap jenis soal di browser (klik opsi, lengkapi rumpang, susun/hapus balok kata, pasangkan kiri-kanan) hingga panel umpan balik `animate-slide-up` dan layar skor akhir tampil.
  - **Rujukan Kode Penuh:** [Modul 03 — Task 3.2 & 3.3](./03-inc1c-pelajaran-dan-latihan-interaktif.md#task-32-empat-komponen-soal-interaktif-componentsquestions-baru)

- [ ] **Lapisan 17 — `ScoringService`, `LearningService`, `LessonController` (Anti-Bocor Kunci) & Tes Modul 03**
  - **File disentuh:** `app/Services/ScoringService.php`, `app/Services/LearningService.php`, `app/Http/Controllers/Learner/LessonController.php`, `routes/web.php` `[UBAH → INTEGRASI BACKEND]`, `tests/Unit/ScoringServiceTest.php`, `tests/Feature/LessonLearningAndSecurityTest.php`, `tests/Feature/SectionOneContentSeederTest.php`
  - **Fungsi & Sambungan:** Memindahkan penilaian 4 tipe soal (termasuk skor parsial `matching`) dan kelulusan `>= 75` ke transaksi server. `LessonController` memakai proyeksi kolom eksplisit **tanpa** `answerKey` dan **tanpa** `explanation` pada payload soal Pelajar.
  - **Checkpoint Browser & Terminal:** Selesaikan Pelajaran 1.1 di `/learner`, audit *View Page Source* (`data-page`) untuk memastikan `0` kemunculan `answer_key`/`correct_option`, lalu jalankan `php artisan test` dan `npm run build` hingga seluruh suite lulus.
  - **Rujukan Kode Penuh:** [Modul 03 — Task 3.4, 3.5 & 3.6](./03-inc1c-pelajaran-dan-latihan-interaktif.md#bagian-b--backend-nyata--integrasi)
