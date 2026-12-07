[Daftar Isi](./00-peta-tutorial-dan-persiapan.md) | [Selanjutnya: Modul 01](./01-inc1a-setup-auth-dan-rbac.md)

# Modul 00: Peta Tutorial dan Persiapan Lingkungan PASANKU

Selamat datang di panduan pembangunan aplikasi web **PASANKU** dari nol hingga siap diuji dan di-deploy. Tutorial ini disusun dengan pendekatan **3 Increment × Frontend-First Vertical Slice (Opsi 2)**: di setiap modul Anda membangun antarmuka React + Tailwind CSS v4 terlebih dahulu bersama *mock route* sementara agar hasilnya langsung dapat diperiksa secara visual di browser, lalu mengintegrasikan lapisan database, service bisnis, controller Laravel, serta pengujian otomatis Pest 3 hingga menjadi irisan vertikal yang utuh.

---

## 1. Gambaran Umum PASANKU dan Arsitektur Modern Monolith

**PASANKU** adalah aplikasi web pembelajaran **Bahasa Pasan** (Ratahan, Minahasa Tenggara) berbasis *microlearning*, evaluasi bagian, rekomendasi remedial adaptif berbasis aturan, gamifikasi (XP, Level, Lencana, Papan Skor Top 5), kamus Bahasa Pasan *real-time*, serta manajemen kurikulum dan penerbitan konten langsung oleh Admin.

Aplikasi ini melayani dua peran utama beserta satu mode simulasi khusus:

- **Pelajar (`learner`):** Menelusuri jalur belajar zig-zag per bagian, mempelajari materi singkat, mengerjakan empat jenis soal terstruktur, mengikuti Kuis Bagian (15 sampai 20 soal), menyelesaikan remedial adaptif bila diperlukan, mencari kata di Kamus, serta memantau Level, Lencana, dan Papan Skor di halaman Profil.
- **Admin (`admin`):** Mengelola unit, pelajaran, urutan aktivitas, soal dan kunci jawaban, kuis bagian (15–20 soal dengan `primary_lesson_id`), serta entri kamus mandiri; sekaligus memvalidasi kelengkapan dan menerbitkan atau menarik kembali konten secara langsung (`draft ⇄ published`).
- **Mode Pratinjau (`/preview`):** Khusus untuk `admin` guna menguji alur pelajaran dan kuis secara *stateless* tanpa menyimpan data ke tabel progres, percobaan, remedial, atau XP.

### Pipa Koneksi Antar-Berkas (Modern Monolith)

PASANKU menggunakan pola **Modern Monolith** dengan **PHP 8.2+ + Laravel 12 + Inertia.js v2 + React 19 (JSX) + Tailwind CSS v4 + MySQL** serta diuji dengan **Pest 3**. Seluruh perpindahan halaman terasa seperti SPA, namun tetap memanfaatkan autentikasi sesi Laravel, CSRF, RBAC server, dan transaksi database tanpa harus memelihara REST API terpisah.

```mermaid
flowchart LR
    P["React Page<br/>(resources/js/Pages/*.jsx)"] -->|"Inertia Form / Link + Ziggy route()"| R["routes/web.php"]
    R -->|"HTTP + Session + CSRF"| M["Middleware<br/>(HandleInertiaRequests, EnsureUserHasRole)"]
    M -->|"Otorisasi & Shared Props"| C["Controller + FormRequest + Policy<br/>(app/Http/, app/Policies/)"]
    C -->|"Validasi Input & Delegasi"| S["Service + DB::transaction()<br/>(app/Services/)"]
    S -->|"Query Atomik & Type Safety"| E["Model & Enum<br/>(app/Models/, app/Enums/)"]
    E -->|"Eloquent UUID"| DB[("MySQL 8.0+ / SQLite :memory:")]
```

Setiap permintaan dari browser mengikuti alur kerja yang ketat:

1. **React Page (`resources/js/Pages/*.jsx`):** Komponen React menerima `props` JSON dari Inertia dan mengirim aksi menggunakan `router`, `useForm`, atau `Link` dengan URL dari helper `route()`.
2. **`routes/web.php` & Middleware:** Rute web memetakan URL ke controller melalui gerbang `HandleInertiaRequests` (*shared props* global seperti `auth` dan `flash`) serta `EnsureUserHasRole` (`role`) yang memverifikasi peran dan status `is_active`.
3. **Controller + FormRequest + Policy:** Controller tetap tipis (*thin controllers*). Input divalidasi oleh `FormRequest`, hak akses entitas diperiksa oleh `Policy`, lalu eksekusi didelegasikan ke `Service`.
4. **Service + `DB::transaction()`:** Operasi kritis seperti penilaian jawaban, pemberian XP, pembukaan unit, dan penentuan remedial dieksekusi di `app/Services/` secara atomik agar data tidak pernah setengah tersimpan.
5. **Model & Enum -> MySQL:** Seluruh tabel domain menggunakan kunci utama UUID (`HasUuids`) dan *Backed String Enums* PHP 8.2+ yang dipetakan ke MySQL 8.0+ (serta SQLite `:memory:` saat menjalankan test suite Pest 3).

### Alur Kerja Frontend-First (Opsi 2) di Setiap Modul

Mulai Modul 01 hingga Modul 08, setiap irisan fitur dibangun dalam tiga tahap yang konsisten agar Anda dapat merasakan umpan balik visual lebih cepat tanpa mengorbankan ketangguhan backend:

```mermaid
flowchart LR
    A["Bagian A: UI React + Mock Route<br/>[SEMENTARA / MOCK]"] --> B["Checkpoint Visual Browser<br/>(php artisan serve + npm run dev)"]
    B --> C["Bagian B: Integrasi Backend Nyata<br/>[UBAH → INTEGRASI BACKEND]"]
    C --> D["Bagian C: Verifikasi Tes Pest<br/>(php artisan test)"]
```

1. **Bagian A (Frontend-First + Mock Route):** Anda membangun tata letak, komponen UI, dan halaman React JSX lebih dulu, lalu mendaftarkan rute `[SEMENTARA / MOCK]` di `routes/web.php` yang mengembalikan `Inertia::render(...)` beserta data contoh (*dummy props*) yang bentuknya mengikuti kontrak akhir di [API_DOCUMENTATION.md](../docs/API_DOCUMENTATION.md).
2. **Checkpoint Visual Browser:** Anda menyalakan `php artisan serve` dan `npm run dev` (atau `npm run build`) untuk memeriksa langsung tipografi, palet *warm cream*, responsivitas mobile/desktop, aksesibilitas fokus, dan interaksi UI di browser sebelum menulis backend.
3. **Bagian B (Integrasi Backend Nyata) & Bagian C (Verifikasi Pest):** Anda membangun Enum, Migrasi/Model, Service (`app/Services/`), FormRequest, Policy, serta Controller nyata, kemudian mengganti rute `[SEMENTARA / MOCK]` dengan tag `[UBAH → INTEGRASI BACKEND]` di `routes/web.php` dan memverifikasinya lewat test suite Pest 3 (`php artisan test`).

### Peta Koneksi 3 Increment (Modul 00–09)

Pembangunan PASANKU dibagi menjadi tiga increment fungsional yang bertumbuh secara berurutan, ditambah tahap konsolidasi final pada total **10 modul (`00` sampai `09`)**:

```mermaid
flowchart TD
    I1["Increment 1 (Modul 01–03): Fondasi, Skema DB Utuh, Pembelajaran Inti & Kamus Digital<br/>• Inc 1A (01): Setup, Design System, UI Auth + Mock -> Skema DB Utuh 25 Tabel/7 Enum/25 Model/Seeder + Auth & RBAC<br/>• Inc 1B (02): UI AppLayout, LearningPath & Kamus Digital + Mock -> AccessControlService & Controllers<br/>• Inc 1C (03): UI FocusLayout, 4 Tipe Soal, LessonPlayer + Mock -> ScoringService, LearningService & Anti-Bocor Kunci"]
    I2["Increment 2 (Modul 04–06): Evaluasi Kuis, Remedial Adaptif & Gamifikasi<br/>• Inc 2A (04): UI QuizPlayer + Mock -> QuizService, Lulus >= 75 Buka Bagian Berikutnya<br/>• Inc 2B (05): UI Kartu & Mode Remedial + Mock -> RecommendationService (maks 3 lesson) & Blokir Kuis Ulang<br/>• Inc 2C (06): UI Profil, Lencana & Papan Skor Top 5 + Mock -> GamificationService (XP/Level/Badge) & ProfileController"]
    I3["Increment 3 (Modul 07–08): Panel Admin & Mode Pratinjau Stateless<br/>• Inc 3A (07): UI Dashboard, Units, LessonBuilder, QuestionEditor + Mock -> ContentValidationService & Admin Kurikulum<br/>• Inc 3B (08): UI Admin Quizzes, Kamus & Mode Pratinjau + Mock -> DictionaryService, PreviewController & Policies"]
    F["Final (Modul 09): Konsolidasi Rute, 33 Tes Pest, E2E Browser & Deployment<br/>• Audit routes/web.php lengkap & seluruh test suite Pest 3 (33 tes)<br/>• Uji coba E2E 2 peran (Admin & Pelajar) + panduan deployment produksi"]

    I1 --> I2 --> I3 --> F
```

---

## 2. Dua Belas Aturan Domain Wajib

Aturan berikut merupakan hukum inti domain PASANKU (merujuk [AGENTS.md](../AGENTS.md) bagian 5 dan [PRD.md](../docs/PRD.md)). Pelanggaran terhadap salah satu aturan di bawah ini dianggap sebagai bug serius:

1. **Kunci jawaban tidak pernah ke browser Pelajar:** Data `lesson_question_answer_keys` dan `quiz_question_answer_keys` dilarang masuk ke *props* Inertia sisi Pelajar (`data-page`), HTML, maupun payload jaringan. Controller Pelajar dilarang melakukan *eager-load* relasi `answerKey` dan wajib menggunakan proyeksi kolom eksplisit; kunci jawaban hanya di-query di server oleh `ScoringService` saat evaluasi.
2. **Logika bisnis berada di `app/Services/`:** Controller tetap tipis (*thin controllers*): validasi input lewat `FormRequest`, periksa `Policy`, panggil service, lalu kembalikan respons Inertia atau redirect.
3. **Penilaian, kelulusan, XP, pembukaan unit, dan remedial dihitung di server:** Seluruh proses ini wajib dibungkus `DB::transaction()` agar tidak pernah terjadi status lulus tanpa XP, atau XP tercatat tanpa status lulus.
4. **Ambang lulus 75 dan empat jenis soal terstruktur:** Ambang kelulusan untuk lesson maupun quiz adalah `75`. Lesson hanya lulus bila semua materi selesai, semua soal terjawab, dan nilai akhir minimal `75`. Empat jenis soal yang didukung adalah `multiple_choice` (terjemahan Bahasa Pasan ↔ Bahasa Indonesia), `word_order` (susun kata), `matching` (dengan penilaian parsial), dan `fill_blank`.
5. **XP tidak pernah ganda:** Dijaga melalui unique constraint pada `xp_transactions` (`user_id`, `activity_type`, `reference_id`). Nilai perolehan XP: lesson reguler `+10 XP`, remedial `+5 XP`, dan kuis bagian `+25 XP`.
6. **Alur status konten langsung (`draft ⇄ published`):** Tidak ada antrean tinjauan manual. Admin memvalidasi kelengkapan konten langsung di server sebelum menerbitkan (`Lesson`: minimal 1 aktivitas dan setiap aktivitas latihan minimal 1 soal; `UnitQuiz`: 15–20 soal dengan `primary_lesson_id` di unit yang sama). Mengedit konten `published` (`Lesson` / `UnitQuiz`) otomatis menaikkan `content_version` dan mengembalikan status ke `draft`. Mengedit entri kamus yang sudah terbit mengembalikan `validation_status` ke `draft`.
7. **RBAC ditegakkan di server:** Akses dikawal middleware `EnsureUserHasRole` (termasuk cek `profiles.is_active`) dan `Policy` (`role:admin`, `role:learner`). Akses lintas peran menghasilkan HTTP `403`. Menyembunyikan tombol di antarmuka React bukan pengganti otorisasi server.
8. **Registrasi publik selalu menghasilkan peran `learner`:** Input peran apa pun dari formulir pendaftaran diabaikan oleh server, dan akun baru langsung membuka Bagian 1 di `unit_unlocks`. Akun Admin awal hanya dibuat melalui seeder.
9. **Mode Pratinjau `/preview` bersifat *stateless* (khusus `admin`):** Evaluasi pelajaran maupun kuis di `/preview` berjalan murni di memori dan dilarang melakukan `INSERT` atau `UPDATE` ke `lesson_attempts`, `quiz_attempts`, `learner_lesson_progress`, `remedial_assignments`, maupun `xp_transactions`.
10. **Aturan Kuis Bagian dan Remedial:** Kuis unit berisi 15 sampai 20 soal, dan setiap soal wajib memetakan tepat satu `primary_lesson_id`. Jika gagal kuis, sistem membuat maksimal 3 tugas remedial yang diurutkan berdasarkan `error_count DESC` lalu `order_number ASC`. Pengulangan kuis diblokir selama remedial terbaru belum selesai, dan unit yang sudah terbuka tidak pernah terkunci kembali.
11. **Konten belum terbit tidak tampil ke Pelajar:** Hanya pelajaran, kuis, serta entri kamus berstatus `published` yang boleh muncul di halaman Pelajar.
12. **Berkas `.env` tidak boleh masuk ke Git:** Seluruh kredensial lokal maupun produksi harus tetap terisolasi di luar riwayat repositori Git.

---

## 3. Prasyarat Lingkungan Lokal dan Verifikasi PowerShell

Untuk membangun dan menjalankan proyek ini di Windows (disarankan menggunakan **Laragon**), siapkan komponen berikut (lihat juga [TECH_STACK.md](../docs/TECH_STACK.md)):

| Komponen | Spesifikasi Minimum | Keterangan |
| --- | --- | --- |
| **PHP** | 8.2+ | Wajib mengaktifkan ekstensi `pdo_mysql`, `pdo_sqlite`, `gd`, `mbstring`, dan `openssl`. |
| **Composer** | 2.x | Manajer paket PHP untuk Laravel 12, Inertia v2, Ziggy, dan Pest 3. |
| **Node.js & NPM** | Node.js 20 LTS+ | Runtime untuk Tailwind CSS v4, Vite, React 19, dan paket frontend. |
| **MySQL** | 8.0+ | Database utama aplikasi lokal (bawaan Laragon). |
| **SQLite** | Ekstensi `pdo_sqlite` | Digunakan otomatis di memori (`:memory:`) saat menjalankan `php artisan test`. |

### Langkah Verifikasi Prasyarat di PowerShell

Buka terminal PowerShell (atau Terminal di dalam Laragon) dan jalankan perintah berikut satu per satu untuk memastikan seluruh alat sudah terpasang dan siap dipakai:

```powershell
# 1. Periksa versi PHP (harus 8.2 atau lebih baru)
php -v

# 2. Periksa ekstensi PHP wajib (pdo_mysql, pdo_sqlite, gd, mbstring, openssl)
php -m | Select-String -Pattern "pdo_mysql|pdo_sqlite|gd|mbstring|openssl"

# 3. Periksa versi Composer (harus 2.x)
composer --version

# 4. Periksa versi Node.js dan NPM (disarankan Node 20 LTS+)
node -v
npm -v

# 5. Periksa layanan MySQL (pastikan MySQL di Laragon sudah dijalankan)
mysql --version
```

**Penjelasan Kode — Verifikasi Prasyarat Lingkungan (PowerShell)**
- **Fungsi & Tujuan:** Memastikan seluruh perangkat lunak dan ekstensi runtime lokal memenuhi spesifikasi minimum PASANKU sebelum instalasi proyek dimulai.
- **Penjelasan Kode:** `php -v` memverifikasi PHP 8.2+; `php -m | Select-String ...` menyaring lima ekstensi wajib (`pdo_mysql`, `pdo_sqlite`, `gd`, `mbstring`, `openssl`); `composer --version`, `node -v`, `npm -v`, dan `mysql --version` memastikan manajer paket, bundler Vite, serta server MySQL 8.0+ siap dipakai.

Jika seluruh perintah di atas menampilkan versi yang sesuai dan kelima ekstensi PHP muncul pada hasil pencarian `php -m`, lingkungan lokal Anda siap masuk ke Modul 01.

---

## 4. Peta Lengkap 10 Modul Tutorial (`00`–`09` — 3 Increment × Frontend-First Vertical Slice)

### Konvensi Penulisan Modul

Agar setiap modul langsung dapat dieksekusi tanpa *forward-reference error* dan alur **Frontend-First → Checkpoint Browser → Integrasi Backend** mudah diikuti:

- **`[BARU]` (Berkas Utuh):** Berkas yang baru dibuat pertama kali pada modul tersebut ditulis lengkap dari baris pertama hingga baris terakhir.
- **`[UBAH]` (Potongan Perubahan Berjangkar):** Berkas yang sudah dibuat sebelumnya hanya menampilkan bagian yang berubah bersama konteks baris jangkar (*anchored snippet*).
- **`[SEMENTARA / MOCK]`:** Rute atau data contoh sementara pada fase **Frontend-First** di `routes/web.php` agar komponen React langsung dapat dibuka dan diuji secara visual di browser sebelum backend dibangun.
- **`[UBAH → INTEGRASI BACKEND]`:** Penanda penggantian rute atau kode `[SEMENTARA / MOCK]` menjadi integrasi Controller, Service, dan Database nyata pada Bagian B di modul yang sama.
- **Penjelasan Inline Wajib:** Tidak ada bagian bedah kode terpisah di akhir Task. Setiap blok kode non-diagram (` ``` `) langsung diikuti di bawahnya oleh blok **`Penjelasan Kode — <nama berkas atau bagian>`** (berisi *Fungsi & Tujuan*, *Penjelasan Kode*, dan *Breakdown Query & Skema/Transaksi* bila menyentuh migrasi/skema, query, transaksi, validasi DB, atau keamanan payload).

### Daftar 10 Modul Tutorial

| Increment & Modul | Berkas Tutorial | Rekomendasi Branch Git | Fokus Frontend-First & Vertical Slice |
| --- | --- | --- | --- |
| **Persiapan — Modul 00** | [Peta Tutorial dan Persiapan](./00-peta-tutorial-dan-persiapan.md) | `-` | Peta arsitektur Modern Monolith, alur kerja **Frontend-First (Opsi 2)**, 12 aturan domain (2 peran & status `draft ⇄ published`), verifikasi prasyarat lokal, serta daftar lengkap 10 modul (`00`–`09`). |
| **Inc 1A — Modul 01** | [Setup, Auth, dan RBAC](./01-inc1a-setup-auth-dan-rbac.md) | `inc-1a-auth-rbac` | **Bagian A (Frontend-First):** Setup Laravel 12 + Inertia v2 + React 19 + Tailwind CSS v4 + Pest 3, token desain `app.css`, `TactileButton`, `WovenDivider`, `GuestLayout`, `Welcome`, `Auth/Login`, `Auth/Register` + rute `[SEMENTARA / MOCK]` & Checkpoint Visual Browser.<br/>**Bagian B (Backend Nyata & Skema DB Utuh):** 7 Enum PHP, migrasi skema DB utuh 25 tabel domain, 25 Eloquent Model UUID, seluruh Seeder awal (`InitialAdminSeeder`, `InitialCurriculumSeeder`, `BadgeSeeder`, `SectionOneContentSeeder`, `DatabaseSeeder`), `EnsureUserHasRole`, `HandleInertiaRequests`, Auth Requests & Controllers + `[UBAH → INTEGRASI BACKEND]` `routes/web.php` (rute Auth + placeholder `/learner`, `/admin`, `/preview`), serta `AuthAndRbacTest` & `FoundationSmokeTest`. |
| **Inc 1B — Modul 02** | [Jalur Belajar dan Kamus Digital](./02-inc1b-jalur-belajar-dan-kamus-digital.md) | `inc-1b-jalur-kamus` | **Bagian A:** `AppLayout`, `ProgressBar`, `StatusBadge`, `EmptyState`, `PageSkeleton`, `ErrorState`, halaman `Learner/LearningPath`, `Learner/Dictionary` + rute `[SEMENTARA / MOCK]` & Checkpoint Visual Browser.<br/>**Bagian B:** `AccessControlService` v1, `LearningPathController`, `Learner\DictionaryController` (published-only & pencarian real-time), `[UBAH → INTEGRASI BACKEND]` `routes/web.php`, serta `SectionOneContentSeederTest` & uji akses jalur/kamus. |
| **Inc 1C — Modul 03** | [Pelajaran dan Latihan Interaktif](./03-inc1c-pelajaran-dan-latihan-interaktif.md) | `inc-1c-pelajaran-latihan` | **Bagian A:** `FocusLayout`, 4 komponen soal terstruktur (`MultipleChoice`, `WordOrder`, `MatchingPairs`, `FillBlank`), `Learner/LessonPlayer` + rute `[SEMENTARA / MOCK]` & Checkpoint Visual Browser.<br/>**Bagian B:** `ScoringService` (+ unit test 4 tipe soal & skor parsial matching), `LearningService` (mode reguler, transaksi kelulusan ≥ 75), `Learner\LessonController` dengan proyeksi kolom tanpa `answerKey`, `[UBAH → INTEGRASI BACKEND]` `routes/web.php`, serta `LessonLearningAndSecurityTest` (audit anti-bocor kunci). |
| **Inc 2A — Modul 04** | [Kuis Unit dan Buka Bagian Berikutnya](./04-inc2a-kuis-unit-dan-buka-bagian-berikutnya.md) | `inc-2a-kuis-unit` | **Bagian A:** Halaman `Learner/QuizPlayer` (15–20 soal, ringkasan hasil lulus/gagal) + rute `[SEMENTARA / MOCK]` & Checkpoint Visual Browser.<br/>**Bagian B:** Perluasan `AccessControlService` untuk gerbang kuis (semua lesson unit wajib selesai), `QuizService` (penilaian atomik & pembukaan unit berikutnya otomatis saat nilai ≥ 75), `Learner\QuizController`, `[UBAH → INTEGRASI BACKEND]` `routes/web.php`, serta `QuizAndRemedialTest` (skenario kelulusan & buka unit). |
| **Inc 2B — Modul 05** | [Rekomendasi Adaptif dan Remedial](./05-inc2b-rekomendasi-adaptif-dan-remedial.md) | `inc-2b-remedial-adaptif` | **Bagian A:** Kartu rekomendasi remedial prioritas & badge mode remedial pada `LearningPath` dan `LessonPlayer` + rute `[SEMENTARA / MOCK]` & Checkpoint Visual Browser.<br/>**Bagian B:** `RecommendationService` + unit test (maks. 3 lesson: `error_count DESC`, `order_number ASC`), integrasi mode remedial ke `LearningService` (`progress_type`/`attempt_type = remedial`), pemblokiran kuis ulang di `AccessControlService` & `QuizService` selama remedial aktif, serta `QuizAndRemedialTest` lengkap. |
| **Inc 2C — Modul 06** | [Gamifikasi, Profil, dan Papan Skor](./06-inc2c-gamifikasi-profil-dan-papan-skor.md) | `inc-2c-gamifikasi-profil` | **Bagian A:** Halaman `Learner/Profile` (kartu XP, tingkat/level, koleksi 5 lencana, riwayat kuis/XP, serta Papan Skor Top 5 di *right rail*) + rute `[SEMENTARA / MOCK]` & Checkpoint Visual Browser.<br/>**Bagian B:** `GamificationService` + unit test (XP unik `+10` lesson, `+5` remedial, `+25` quiz; kalkulasi level; 5 lencana idempoten), integrasi XP & badge ke `LearningService` dan `QuizService`, `Learner\ProfileController`, redirect `/learner/papan-skor` → `/learner/profil`, `[UBAH → INTEGRASI BACKEND]` `routes/web.php`, serta `GamificationAndLearnerPagesTest`. |
| **Inc 3A — Modul 07** | [Panel Admin: Kurikulum dan Lesson Builder](./07-inc3a-panel-admin-kurikulum-dan-lesson-builder.md) | `inc-3a-admin-kurikulum` | **Bagian A:** Sidebar Admin di `AppLayout`, `QuestionSummary`, `QuestionEditor` (4 tipe soal), halaman `Admin/Dashboard`, `Admin/Units` (akordeon unit & lesson), `Admin/LessonBuilder` + rute `[SEMENTARA / MOCK]` & Checkpoint Visual Browser.<br/>**Bagian B:** `ContentValidationService` (validasi kelengkapan sebelum terbit langsung, `draft ⇄ published`, kenaikan `content_version` saat edit konten terbit), `SaveQuestionRequest`, `Admin\DashboardController`, `Admin\UnitController`, `Admin\LessonBuilderController`, `[UBAH → INTEGRASI BACKEND]` `routes/web.php`, serta `AdminContentManagementTest`. |
| **Inc 3B — Modul 08** | [Panel Admin: Kuis, Kamus, dan Mode Pratinjau](./08-inc3b-panel-admin-kuis-kamus-dan-pratinjau.md) | `inc-3b-admin-kuis-kamus-preview` | **Bagian A:** Halaman `Admin/Quizzes` (15–20 soal & pemetaan `primary_lesson_id`), `Admin/Dictionary`, banner Pratinjau di `AppLayout`, halaman `Preview/PreviewPath`, `Preview/PreviewLesson`, `Preview/PreviewQuiz` + rute `[SEMENTARA / MOCK]` & Checkpoint Visual Browser.<br/>**Bagian B:** `LessonPolicy`, `QuizPolicy`, `DictionaryService`, `SaveVocabularyRequest`, `Admin\QuizController`, `Admin\DictionaryController`, `PreviewController` (*stateless* tanpa mutasi DB), `[UBAH → INTEGRASI BACKEND]` `routes/web.php`, serta `ContentValidationAndPreviewTest` dan `DictionaryManagementTest`. |
| **Final — Modul 09** | [Konsolidasi, Pengujian, dan Deployment](./09-konsolidasi-pengujian-dan-deployment.md) | `final-deploy` | Konsolidasi penuh `routes/web.php`, verifikasi seluruh 33 test suite `php artisan test`, uji coba *end-to-end* 2 peran (`admin` & `learner`) di browser, serta panduan deployment produksi. |

Referensi lengkap spesifikasi produk dan desain tersedia di [PRD.md](../docs/PRD.md), [DATABASE_SCHEMA.md](../docs/DATABASE_SCHEMA.md), [API_DOCUMENTATION.md](../docs/API_DOCUMENTATION.md), [ARCHITECTURE.md](../docs/ARCHITECTURE.md), [DESIGN.md](../docs/DESIGN.md), dan [ACCEPTANCE_CRITERIA.md](../docs/ACCEPTANCE_CRITERIA.md).

---

## 5. Kamus Konsep Inti

Berikut tujuh istilah teknis yang paling sering muncul di seluruh tutorial ini:

1. **Frontend-First Vertical Slice (Opsi 2):** Pola kerja di mana setiap irisan modul membangun antarmuka React + *mock route* `[SEMENTARA / MOCK]` lebih dulu untuk dicek langsung di browser, baru kemudian diganti (`[UBAH → INTEGRASI BACKEND]`) dengan database, service, controller, dan tes Pest nyata.
2. **Inertia Shared Props:** Data global yang dikirim otomatis oleh `App\Http\Middleware\HandleInertiaRequests` ke setiap komponen halaman React (misalnya `auth.user`, `total_xp`, dan pesan `flash`) sehingga dapat dibaca lewat hook `usePage().props` tanpa harus dikirim berulang di setiap Controller.
3. **Ziggy (`tightenco/ziggy`):** Paket yang mengekspor daftar *named routes* Laravel ke browser melalui direktif `@routes` di `app.blade.php`. Dengan Ziggy, kode React dapat memanggil `route('learner.lessons.show', lesson.id)` tanpa menulis URL secara manual.
4. **Backed String Enum:** Fitur PHP 8.2+ (*Backed String Enum*, misalnya `enum ContentStatus: string`) yang mengikat setiap kasus Enum ke nilai string spesifik di database. Penggunaan Enum mencegah salah ketik string mentah dan memudahkan validasi serta *casting* di Eloquent Model.
5. **UUID Primary Key (`HasUuids`):** Setiap tabel domain menggunakan string UUID 36 karakter sebagai `id` alih-alih angka auto-increment. Keuntungannya adalah ID tidak mudah ditebak dari URL browser dan lebih aman saat menyinkronkan data.
6. **Service Layer:** Kelas bisnis murni di folder `app/Services/` (seperti `ScoringService` dan `LearningService`) yang memisahkan aturan domain dan `DB::transaction()` dari Controller HTTP. Ini membuat logika bisnis mudah diuji lewat Unit Test tanpa perlu simulasi request HTTP.
7. **Stateless Preview:** Mekanisme di `PreviewController` (`/preview`) yang meminjam `ScoringService` dan `RecommendationService` untuk menghitung hasil latihan atau kuis hanya di memori PHP, lalu langsung mengirim umpan balik ke React tanpa menyimpan baris apa pun ke database.

---

[Daftar Isi](./00-peta-tutorial-dan-persiapan.md) | [Selanjutnya: Modul 01](./01-inc1a-setup-auth-dan-rbac.md)
