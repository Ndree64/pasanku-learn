[Sebelumnya: Modul 07](./07-inc3a-panel-admin-kurikulum-dan-lesson-builder.md) | [Daftar Isi Bertahap](./README.md) | [Referensi Penuh Modul 08](../08-inc3b-panel-admin-kuis-kamus-dan-pratinjau.md) | [Selanjutnya: Modul 09](./09-konsolidasi-pengujian-dan-deployment.md)

# Modul 08 Bertahap (Increment 3B): Panel Admin Kuis, Kamus & Mode Pratinjau

Di Modul 08 ini kita menuntaskan dua pengelola Admin tersisa (**Kuis Bagian** dan **Kamus Mandiri**) serta **Mode Pratinjau `/preview` *stateless*** khusus `admin` secara **Top-Down Incremental (Lapisan 31–34)**.

---

### Lapisan 31 — Pengelola Kuis Bagian Admin (`Admin/Quizzes.jsx`)

- **File disentuh:** `resources/js/Pages/Admin/Quizzes.jsx`, `routes/web.php` `[SEMENTARA / MOCK]`
- **Fungsi & Sambungan Pipa:**
  `/admin/quizzes` → `routes/web.php` (mock) merender `Admin/Quizzes` → menampilkan daftar Kuis Bagian, indikator jumlah soal (`15–20 soal` agar siap terbit), pemilih `primary_lesson_id` wajib per soal, tombol **Impor Soal dari Pelajaran** (*snapshot*), komponen `QuestionEditor` & `QuestionSummary`, serta tombol **Terbit / Tarik ke Draf**.

1. Pasang rute mock `GET /admin/quizzes` di `routes/web.php` ([Modul 08 — Task 8.1](../08-inc3b-panel-admin-kuis-kamus-dan-pratinjau.md#task-81-rute-mock-sementara-routeswebphp-sementara--mock)).
2. Bangun `Admin/Quizzes.jsx` bertahap: daftar kuis & jumlah soal dulu → lalu pasang `QuestionEditor` dengan dropdown `primary_lesson_id` dan modal impor soal ([Modul 08 — Task 8.2](../08-inc3b-panel-admin-kuis-kamus-dan-pratinjau.md#task-82-antarmuka-pengelola-kuis-bagian-adminquizzesjsx)).

- **Checkpoint Browser:** Buka `/admin/quizzes`, pilih salah satu Kuis Bagian, cek daftar soal beserta label `primary_lesson_id` dan tampilan `QuestionEditor`.

---

### Lapisan 32 — Pengelola Kamus Mandiri Admin (`Admin/Dictionary.jsx`)

- **File disentuh:** `resources/js/Pages/Admin/Dictionary.jsx`, `routes/web.php` `[SEMENTARA / MOCK]`
- **Fungsi & Sambungan Pipa:**
  Menu **Kamus** di sidebar Admin (`/admin/kamus`) → `Admin/Dictionary.jsx` menampilkan daftar entri kamus mandiri (`first_lesson_id === null`), pencarian, formulir tambah/ubah kosakata (`pasan_word`, `indonesian_meaning`, `category`, `source_note`), serta tombol **Terbit / Tarik ke Draf**.

1. Pasang rute mock `GET /admin/kamus` di `routes/web.php`.
2. Buat `resources/js/Pages/Admin/Dictionary.jsx` ([Modul 08 — Task 8.3](../08-inc3b-panel-admin-kuis-kamus-dan-pratinjau.md#task-83-antarmuka-kelola-kamus-mandiri-admin-admindictionaryjsx)).

- **Checkpoint Browser:** Klik menu **Kamus** di sidebar Admin → cek tampilan daftar entri, badge `Terbit`/`Draf`, dan formulir tambah/sunting kosakata.

---

### Lapisan 33 — Mode Pratinjau *Stateless* (`Preview/*` + Banner `AppLayout`)

- **File disentuh:** `resources/js/Pages/Preview/PreviewPath.jsx`, `resources/js/Pages/Preview/PreviewLesson.jsx`, `resources/js/Pages/Preview/PreviewQuiz.jsx`, `resources/js/Layouts/AppLayout.jsx`, `routes/web.php` `[SEMENTARA / MOCK]`
- **Fungsi & Sambungan Pipa:**
  Admin membuka `/preview` → melihat seluruh jalur kurikulum (termasuk `draft`) di `PreviewPath.jsx` dengan kontrol simulasi status & banner kuning *"Mode Pratinjau: progres tidak disimpan"* → masuk ke `PreviewLesson.jsx` atau `PreviewQuiz.jsx` (memakai `FocusLayout` dengan `isPreview={true}`).

1. Perbarui `AppLayout.jsx` bila ada penyesuaian banner/kontrol pratinjau ([Modul 08 — Task 8.4.4](../08-inc3b-panel-admin-kuis-kamus-dan-pratinjau.md#4-resourcesjslayoutsapplayoutjsx-ubah)).
2. Pasang 3 rute mock `preview.*` di `routes/web.php`, lalu buat bertahap: `PreviewPath.jsx` → cek browser → `PreviewLesson.jsx` → cek browser → `PreviewQuiz.jsx` ([Modul 08 — Task 8.4](../08-inc3b-panel-admin-kuis-kamus-dan-pratinjau.md#task-84-3-halaman-mode-pratinjau-preview--ekstensi-applayoutjsx)).

- **Checkpoint Browser:** Klik **Mode Pratinjau** di sidebar Admin (`/preview`), pastikan banner kuning tampil, lalu buka pratinjau salah satu lesson dan kuis.

---

### Lapisan 34 — Backend Nyata Modul 08 (`QuizController`, `DictionaryService`, `PreviewController`) & Tes

- **File disentuh:** `app/Http/Controllers/Admin/QuizController.php`, `app/Http/Controllers/Admin/DictionaryController.php`, `app/Http/Requests/Admin/SaveVocabularyRequest.php`, `app/Services/DictionaryService.php`, `app/Http/Controllers/PreviewController.php`, `app/Http/Middleware/HandleInertiaRequests.php` (`preview_result`), `routes/web.php` `[UBAH → INTEGRASI BACKEND]`, `tests/Feature/AdminContentManagementTest.php` *(final)*, `tests/Feature/ContentValidationAndPreviewTest.php` *(final)*, `tests/Feature/DictionaryManagementTest.php`
- **Fungsi & Sambungan Pipa:**
  - **Tahap 34A (`Admin\QuizController`):** CRUD soal kuis, impor *snapshot* soal pelajaran, serta validasi `ContentValidationService` (`15–20` soal, `primary_lesson_id` di unit yang sama) sebelum `publish`.
  - **Tahap 34B (`DictionaryService` & `Admin\DictionaryController`):** Mengedit entri kamus berstatus `published` otomatis mengembalikan `validation_status` ke `draft` (Aturan Domain #6).
  - **Tahap 34C (`PreviewController` *Stateless*):** Menilai jawaban pelajaran dan kuis murni di memori memakai `ScoringService` + `RecommendationService` lewat `flash.preview_result`, **tanpa** menyentuh tabel `lesson_attempts`, `quiz_attempts`, `learner_lesson_progress`, `remedial_assignments`, maupun `xp_transactions` (Aturan Domain #9).
  - **Tahap 34D (Integrasi Rute & Tes):** Ganti seluruh rute mock di `routes/web.php`, lengkapi 3 berkas feature test ([Modul 08 — Task 8.9](../08-inc3b-panel-admin-kuis-kamus-dan-pratinjau.md#task-89-feature-tests-panel-admin-validasi-konten-kamus--mode-pratinjau)).

- **Checkpoint Browser & Terminal (Akhir Increment 3):**
  1. Tambah 1 kata kamus mandiri di `/admin/kamus` lalu terbitkan → cek muncul di `/learner/kamus`; sunting kata tersebut → otomatis kembali `Draf` dan hilang dari sisi Pelajar.
  2. Uji `/preview` untuk lesson & quiz, lalu pastikan tabel progres/XP di DB tetap kosong untuk akun Admin.
  3. Jalankan `php artisan test` dan `npm run build` — seluruh tes lulus.
