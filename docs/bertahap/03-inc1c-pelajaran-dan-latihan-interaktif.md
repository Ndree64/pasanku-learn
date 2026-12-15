[Sebelumnya: Modul 02](./02-inc1b-jalur-belajar-dan-kamus-digital.md) | [Daftar Isi Bertahap](./README.md) | [Referensi Penuh Modul 03](../03-inc1c-pelajaran-dan-latihan-interaktif.md) | [Selanjutnya: Modul 04](./04-inc2a-kuis-unit-dan-buka-bagian-berikutnya.md)

# Modul 03 Bertahap (Increment 1C): Pelajaran, Materi & 4 Tipe Latihan

Di akhir Modul 02, Pelajar sudah bisa membuka `/learner` dan `/learner/kamus`, tetapi tombol **MULAI** pada Pelajaran 1.1 belum memiliki tujuan. Pada Modul 03 ini kita membangun pemutar pelajaran secara **Top-Down Incremental (Lapisan 15–17)**: mulai dari kartu Materi saja, menambah 4 tipe soal satu per satu, lalu menutup dengan integrasi backend + audit anti-bocor kunci jawaban.

---

### Lapisan 15 — `FocusLayout.jsx` & `LessonPlayer.jsx` Minimal (Kartu Materi Saja)

- **File disentuh:** `resources/js/Layouts/FocusLayout.jsx`, `resources/js/Pages/Learner/LessonPlayer.jsx`, `routes/web.php` `[SEMENTARA / MOCK]`
- **Fungsi & Sambungan Pipa:**
  Klik simpul **MULAI** di `LearningPath.jsx` → `GET /learner/lessons/{lesson}` → `routes/web.php` (mock sementara) merender `Learner/LessonPlayer` di dalam `FocusLayout` (header bebas distraksi dengan tombol tutup `X` ke `/learner` + `ProgressBar` + kartu Materi Singkat, Catatan, Kosakata Kunci, dan Contoh Kalimat).

1. Buat `resources/js/Layouts/FocusLayout.jsx` (kode lengkap: [Modul 03 — `FocusLayout.jsx`](../03-inc1c-pelajaran-dan-latihan-interaktif.md#1-resourcesjslayoutsfocuslayoutjsx-baru)).
2. Buat `LessonPlayer.jsx` **versi minimal** terlebih dahulu (hanya merender kartu `activity_type === 'material'` dan tombol `Sebelumnya` / `Berikutnya` untuk berpindah `stepIndex`, tanpa komponen soal dulu), lalu pasang rute mock `GET /learner/lessons/{lesson}` dari [Modul 03 — Task 3.3](../03-inc1c-pelajaran-dan-latihan-interaktif.md#3-routeswebphp-sementara--mock).

- **Checkpoint Browser:** Buka `/learner`, klik simpul **MULAI** pada Pelajaran 1.1. Pastikan `FocusLayout` tampil bersih tanpa sidebar/bottom nav, isi Materi Singkat & Kosakata Kunci tampil rapi, dan tombol `X` mengembalikan ke `/learner`.

---

### Lapisan 16 — 4 Komponen Soal Satu per Satu & Panel Umpan Balik / Hasil

Kita tambahkan komponen latihan **satu per satu** di `resources/js/Components/Questions/` agar setiap tipe soal langsung bisa dicoba interaksinya di browser:

- **16A — `MultipleChoice.jsx` + Flash Umpan Balik:**
  - Buat `MultipleChoice.jsx` ([Modul 03 — Task 3.2.1](../03-inc1c-pelajaran-dan-latihan-interaktif.md#1-resourcesjscomponentsquestionsmultiplechoicejsx-baru)).
  - Tambahkan `lesson_feedback` & `lesson_result` ke `flash` di `app/Http/Middleware/HandleInertiaRequests.php` ([Modul 03 — Task 3.3.2](../03-inc1c-pelajaran-dan-latihan-interaktif.md#2-apphttpmiddlewarehandleinertiarequestsphp-ubah)).
  - Pasang `MultipleChoice` + tombol **Periksa Jawaban** + panel `flash.lesson_feedback` di `LessonPlayer.jsx` + mock `POST .../responses` di `routes/web.php`.
  - *Checkpoint Browser:* Pilih opsi di soal pilihan ganda → klik **Periksa Jawaban** → panel umpan balik `animate-slide-up` dan badge `Tersimpan: Benar` muncul.

- **16B — `FillBlank.jsx` (Kalimat Rumpang):**
  - Buat `FillBlank.jsx` ([Modul 03 — Task 3.2.4](../03-inc1c-pelajaran-dan-latihan-interaktif.md#4-resourcesjscomponentsquestionsfillblankjsx-baru)) dan sambungkan di `renderQuestion()` pada `LessonPlayer.jsx`.
  - *Checkpoint Browser:* Klik opsi pada soal kalimat rumpang → celah `___` langsung terisi label yang dipilih.

- **16C — `WordOrder.jsx` (Susun Kata):**
  - Buat `WordOrder.jsx` ([Modul 03 — Task 3.2.2](../03-inc1c-pelajaran-dan-latihan-interaktif.md#2-resourcesjscomponentsquestionswordorderjsx-baru)) dan sambungkan di `LessonPlayer.jsx`.
  - *Checkpoint Browser:* Ketuk balok di *Bank Balok Kata* untuk menyusunnya, ketuk chip di *Susunan Jawaban* untuk menghapus, dan coba tombol *Atur Ulang*.

- **16D — `MatchingPairs.jsx` + Panel Hasil Akhir & `QuestionSummary.jsx`:**
  - Buat `MatchingPairs.jsx` ([Modul 03 — Task 3.2.3](../03-inc1c-pelajaran-dan-latihan-interaktif.md#3-resourcesjscomponentsquestionsmatchingpairsjsx-baru)) dan `QuestionSummary.jsx` ([Modul 03 — Task 3.1.2](../03-inc1c-pelajaran-dan-latihan-interaktif.md#2-resourcesjscomponentsuiquestionsummaryjsx-baru)).
  - Lengkapi `LessonPlayer.jsx` sesuai [Modul 03 — `LessonPlayer.jsx`](../03-inc1c-pelajaran-dan-latihan-interaktif.md#1-resourcesjspageslearnerlessonplayerjsx-baru) dan pasang mock `POST .../complete` & `POST .../finish`.
  - *Checkpoint Browser:* Pasangkan item kiri-kanan (periksa badge nomor `Link2`), periksa semua 4 soal, lalu klik **Selesaikan Pelajaran** untuk melihat panel skor akhir `100 / 100`.

---

### Lapisan 17 — `ScoringService`, `LearningService`, `LessonController` (Anti-Bocor Kunci) & Tes Modul 03

- **File disentuh:** `app/Services/ScoringService.php`, `app/Services/LearningService.php`, `app/Http/Controllers/Learner/LessonController.php`, `routes/web.php` `[UBAH → INTEGRASI BACKEND]`, `tests/Unit/ScoringServiceTest.php`, `tests/Feature/LessonLearningAndSecurityTest.php`, `tests/Feature/SectionOneContentSeederTest.php`
- **Fungsi & Sambungan Pipa:**
  - **Tahap 17A (Mesin Penilai):** Buat `ScoringService.php` (menilai 4 tipe soal + skor parsial `matching` + aman pembagi nol) dan verifikasi dengan `tests/Unit/ScoringServiceTest.php`.
  - **Tahap 17B (Transaksi Belajar):** Buat `LearningService.php` (v1: mulai/lanjut attempt, selesai materi, simpan respons, finalisasi kelulusan `>= 75` dalam `DB::transaction()`).
  - **Tahap 17C (Controller Anti-Bocor & Rute):** Buat `LessonController.php` dengan **proyeksi kolom eksplisit** pada `activities.questions` (tanpa kolom `explanation` dan **dilarang** *eager-load* `answerKey`), lalu ganti 4 rute mock pelajaran di `routes/web.php` ke `LessonController`.
  - **Tahap 17D (Verifikasi Penuh):** Tulis `LessonLearningAndSecurityTest.php` & `SectionOneContentSeederTest.php` ([Modul 03 — Task 3.6](../03-inc1c-pelajaran-dan-latihan-interaktif.md#task-36-unit--feature-test-scoringservicetest-lessonlearningandsecuritytest-sectiononecontentseedertest--uji-anti-bocor-kunci-jawaban)).

- **Checkpoint Browser & Terminal (Akhir Increment 1):**
  1. Buka `/learner` → mulai **Pelajaran 1.1**, selesaikan materi & seluruh latihan hingga lulus (`>= 75`). Kembali ke `/learner` dan pastikan simpul 1.1 berubah menjadi hijau (selesai) dan **Pelajaran 1.2** terbuka (`MULAI`).
  2. **Audit Anti-Bocor Kunci Jawaban:** Di halaman `/learner/lessons/{id}`, buka *View Page Source* (atau elemen `<div id="app" data-page="...">`), cari `answer_key`, `correct_option`, `correct_order`, atau `correct_choice` — wajib **0 hasil ditemukan**.
  3. Jalankan seluruh test suite dan build produksi:
     ```powershell
     php artisan test
     npm run build
     ```
     Pastikan seluruh 17 tes (Unit & Feature) lulus tanpa error.
