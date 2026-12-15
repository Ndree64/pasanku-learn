[Sebelumnya: Modul 06](./06-inc2c-gamifikasi-profil-dan-papan-skor.md) | [Daftar Isi Bertahap](./README.md) | [Referensi Penuh Modul 07](../07-inc3a-panel-admin-kurikulum-dan-lesson-builder.md) | [Selanjutnya: Modul 08](./08-inc3b-panel-admin-kuis-kamus-dan-pratinjau.md)

# Modul 07 Bertahap (Increment 3A): Panel Admin — Kurikulum & Lesson Builder

Mulai Increment 3, kita mengganti placeholder `/admin` dengan **Panel Admin** sesungguhnya (2 peran: `admin` dan `learner` — admin menerbitkan langsung `draft ⇄ published`). Pembangunan dilakukan secara **Top-Down Incremental (Lapisan 27–30)**.

---

### Lapisan 27 — Sidebar Admin & `Admin/Dashboard.jsx` Minimal

- **File disentuh:** `resources/js/Layouts/AppLayout.jsx`, `resources/js/Pages/Admin/Dashboard.jsx`, `routes/web.php` `[SEMENTARA / MOCK]`
- **Fungsi & Sambungan Pipa:**
  `GET /admin` (`role:admin`) → `routes/web.php` (mock sementara) merender `Admin/Dashboard` → `Admin/Dashboard.jsx` memakai `AppLayout` (sidebar Admin: *Ringkasan*, *Kurikulum*, *Kamus*, *Mode Pratinjau*, serta tombol keluar di mobile & desktop) untuk menampilkan kartu statistik kurikulum (`units`, `lessons`, `quizzes`, `vocabularies`).

1. Pastikan konfigurasi menu `admin` dan header mobile tombol `Pratinjau` + `Keluar` di `AppLayout.jsx` sesuai [Modul 07 — Task 7.3.1](../07-inc3a-panel-admin-kurikulum-dan-lesson-builder.md#1-resourcesjslayoutsapplayoutjsx-ubah).
2. Pasang rute mock `GET /admin` di `routes/web.php` ([Modul 07 — Task 7.1](../07-inc3a-panel-admin-kurikulum-dan-lesson-builder.md#task-71-rute-mock-sementara-routeswebphp-sementara--mock)).
3. Buat `resources/js/Pages/Admin/Dashboard.jsx` ([Modul 07 — Task 7.2.1](../07-inc3a-panel-admin-kurikulum-dan-lesson-builder.md#1-resourcesjspagesadmindashboardjsx-baru)).

- **Checkpoint Browser:** Login sebagai `admin` (`password123`) → masuk `/admin`. Sidebar Admin, metrik ringkasan, dan pintasan ke `/admin/units` & `/preview` tampil rapi.

---

### Lapisan 28 — Manajemen Bagian & Pelajaran (`Admin/Units.jsx`) Bertahap

- **File disentuh:** `resources/js/Pages/Admin/Units.jsx`, `routes/web.php` `[SEMENTARA / MOCK]`
- **Fungsi & Sambungan Pipa:**
  Klik **Kurikulum** (`/admin/units`) → `routes/web.php` (mock) merender `Admin/Units` → menampilkan akordeon daftar Bagian beserta daftar Pelajaran di dalamnya, lalu ditambah formulir modal/inline untuk Tambah/Ubah/Hapus Bagian, Tambah Pelajaran, dan tombol **Terbit / Tarik ke Draf** + tautan **Kelola Isi** ke `/admin/lessons/{lesson}`.

1. Pasang rute mock `/admin/units` (+ placeholder POST/PUT/DELETE sementara) di `routes/web.php`.
2. Bangun `Admin/Units.jsx` bertahap: daftar akordeon `units` & `lessons` + `StatusBadge` (`Draf`/`Terbit`) terlebih dahulu → cek browser → lalu tambah form CRUD Bagian & Pelajaran ([Modul 07 — Task 7.2.2](../07-inc3a-panel-admin-kurikulum-dan-lesson-builder.md#2-resourcesjspagesadminunitsjsx-baru)).

- **Checkpoint Browser:** Buka `/admin/units` — buka-tutup akordeon Bagian 1–5, uji tampilan form tambah Bagian dan daftar Pelajaran dengan badge `Terbit`/`Draf`.

---

### Lapisan 29 — `Admin/LessonBuilder.jsx` & `QuestionEditor.jsx` Bertahap

- **File disentuh:** `resources/js/Pages/Admin/LessonBuilder.jsx`, `resources/js/Components/Admin/QuestionEditor.jsx`, `routes/web.php` `[SEMENTARA / MOCK]`
- **Fungsi & Sambungan Pipa:**
  Klik **Kelola Isi** pada sebuah pelajaran → `GET /admin/lessons/{lesson}` → `LessonBuilder.jsx` mengelola metadata pelajaran, daftar aktivitas terurut (`material` / `exercise` dengan tombol naik/turun urutan), editor materi (konten, catatan, kosakata, contoh kalimat), dan editor soal `QuestionEditor.jsx` (4 tipe soal + kunci jawaban) + ringkasan `QuestionSummary.jsx`.

1. **Tahap 29A (Kerangka & Aktivitas Materi):** Buat `LessonBuilder.jsx` dengan info pelajaran, daftar aktivitas, dan form editor materi dulu + mock `GET /admin/lessons/{lesson}` → cek browser.
2. **Tahap 29B (`QuestionEditor.jsx`):** Buat `resources/js/Components/Admin/QuestionEditor.jsx` (mendukung form dinamis `multiple_choice`, `word_order`, `matching`, `fill_blank` beserta `answer_key`) dan pasang ke `LessonBuilder.jsx` ([Modul 07 — Task 7.2.3 & Task 7.3.2](../07-inc3a-panel-admin-kurikulum-dan-lesson-builder.md#3-resourcesjspagesadminlessonbuilderjsx-baru)).

- **Checkpoint Browser:** Buka `/admin/lessons/{id}` (mock) → tambah/sunting teks materi, lalu buka `QuestionEditor` dan ganti pilihan jenis soal antara 4 tipe untuk memastikan input opsi & kunci berubah dinamis.

---

### Lapisan 30 — Backend Admin Kurikulum, `ContentValidationService`, Policies & Tes

- **File disentuh:** `app/Services/ContentValidationService.php`, `app/Policies/LessonPolicy.php`, `app/Policies/QuizPolicy.php`, `app/Http/Requests/Admin/SaveQuestionRequest.php`, `app/Http/Controllers/Admin/DashboardController.php`, `app/Http/Controllers/Admin/UnitController.php`, `app/Http/Controllers/Admin/LessonBuilderController.php`, `routes/web.php` `[UBAH → INTEGRASI BACKEND]`, `tests/Feature/ContentValidationAndPreviewTest.php` *(v1)*, `tests/Feature/AdminContentManagementTest.php` *(v1)*
- **Fungsi & Sambungan Pipa:**
  - **Tahap 30A (Policies & Validasi Terbit):** Buat `LessonPolicy`, `QuizPolicy`, dan `ContentValidationService`:
    - `publishLesson()`: wajib punya minimal 1 aktivitas dan setiap aktivitas `exercise` minimal punya 1 soal.
    - `markLessonEdited()` / `unpublish`: mengedit pelajaran `published` otomatis menaikkan `content_version` dan mengembalikan `status` ke `draft`; `unpublish` mengembalikan ke `draft` tanpa menaikkan versi.
  - **Tahap 30B (Controllers & Rute):** Buat `SaveQuestionRequest`, `DashboardController`, `UnitController` (termasuk *re-indexing* `order_number` saat hapus unit/lesson & membuat kerangka `UnitQuiz` otomatis untuk unit baru), `LessonBuilderController`, lalu ganti rute mock Admin di `routes/web.php`.
  - **Tahap 30C (Verifikasi):** Tulis `ContentValidationAndPreviewTest.php` (v1) dan `AdminContentManagementTest.php` (v1) ([Modul 07 — Bagian C](../07-inc3a-panel-admin-kurikulum-dan-lesson-builder.md#bagian-c--verifikasi-akhir)).

- **Checkpoint Browser & Terminal:**
  1. Uji buat unit baru atau sunting pelajaran di `/admin/units` dan `/admin/lessons/{id}` dengan database asli.
  2. Jalankan:
     ```powershell
     php artisan test --filter=ContentValidationAndPreviewTest
     php artisan test --filter=AdminContentManagementTest
     ```
     Pastikan seluruh tes **PASS**.
