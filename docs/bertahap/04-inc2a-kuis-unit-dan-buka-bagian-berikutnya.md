[Sebelumnya: Modul 03](./03-inc1c-pelajaran-dan-latihan-interaktif.md) | [Daftar Isi Bertahap](./README.md) | [Referensi Penuh Modul 04](../04-inc2a-kuis-unit-dan-buka-bagian-berikutnya.md) | [Selanjutnya: Modul 05](./05-inc2b-rekomendasi-adaptif-dan-remedial.md)

# Modul 04 Bertahap (Increment 2A): Kuis Bagian & Pembukaan Bagian Berikutnya

Di akhir Increment 1, Pelajar sudah bisa menyelesaikan 5 pelajaran di Bagian 1, tetapi `QuizNode` masih bernilai `null`. Di Modul 04 ini kita membangun **Kuis Bagian** (`/learner/quizzes/{unit}`) secara **Top-Down Incremental (Lapisan 18–20)**.

---

### Lapisan 18 — `QuizPlayer.jsx` Minimal & Aktivasi `QuizNode` di `LearningPath.jsx`

- **File disentuh:** `resources/js/Pages/Learner/QuizPlayer.jsx`, `resources/js/Pages/Learner/LearningPath.jsx`, `routes/web.php` `[SEMENTARA / MOCK]`
- **Fungsi & Sambungan Pipa:**
  `LearningPath.jsx` merender `QuizNode` (ikon trofi di bawah Pelajaran 1.5) menuju `/learner/quizzes/{unit}` → `routes/web.php` (mock sementara) memanggil `Inertia::render('Learner/QuizPlayer', [...])` → `QuizPlayer.jsx` versi minimal membungkus daftar soal dengan `FocusLayout` (`closeHref="/learner"`, `ProgressBar` jumlah soal terjawab).

1. Tambahkan blok mock `GET /learner/quizzes/{unit}` di `routes/web.php` (rujuk [Modul 04 — Task 4.1](../04-inc2a-kuis-unit-dan-buka-bagian-berikutnya.md#task-41-route-mock-sementara-di-routeswebphp-sementara--mock)).
2. Buat `resources/js/Pages/Learner/QuizPlayer.jsx` **versi minimal dulu** (tampilkan `FocusLayout`, header judul kuis, dan daftar pertanyaan memakai 4 komponen soal `MultipleChoice`, `WordOrder`, `MatchingPairs`, `FillBlank` — belum perlu form submit maupun panel hasil akhir dulu).
3. Pastikan `QuizNode` di `LearningPath.jsx` aktif saat prop `unit.quiz` terisi.

- **Checkpoint Browser:** Buka `/learner` (pakai mock `quiz.status = 'active'`), klik simpul trofi **KUIS BAGIAN** → halaman `/learner/quizzes/mock-unit-1` tampil di `FocusLayout` dengan seluruh soal dan `ProgressBar` bergerak saat opsi dipilih.

---

### Lapisan 19 — Pengiriman Jawaban Kuis & Panel Hasil Lulus / Gagal

- **File disentuh:** `resources/js/Pages/Learner/QuizPlayer.jsx`, `app/Http/Middleware/HandleInertiaRequests.php`, `routes/web.php` `[SEMENTARA / MOCK]`
- **Fungsi & Sambungan Pipa:**
  Saat tombol **Kirim Jawaban Kuis** ditekan → `router.post('/learner/quizzes/' + unit.id + '/submit', { answers })` → backend (mock dulu) menghitung skor dan mengirim `flash.quiz_result` → `HandleInertiaRequests` meneruskannya ke `usePage().props.flash.quiz_result` → `QuizPlayer.jsx` menampilkan panel skor akhir (`StatusBadge` Lulus / Belum Lulus, `+XP`, dan pembahasan soal).

1. Pastikan `'quiz_result' => fn () => $request->session()->get('quiz_result')` ada di `HandleInertiaRequests.php`.
2. Lengkapi `QuizPlayer.jsx` dengan tombol submit dan panel `quizResult` sesuai [Modul 04 — Task 4.2](../04-inc2a-kuis-unit-dan-buka-bagian-berikutnya.md#task-42-halaman-pemutar-kuis-quizplayerjsx-baru--simpul-kuis-learningpathjsx-ubah).
3. Pasang mock `POST /learner/quizzes/{unit}/submit` di `routes/web.php`.

- **Checkpoint Browser:** Isi semua soal kuis mock lalu klik **Kirim Jawaban Kuis** → panel hasil skor dan status lulus/gagal muncul rapi dengan tombol **Kembali ke Jalur Belajar**.

---

### Lapisan 20 — Backend Nyata (`AccessControlService`, `QuizService` v1, `QuizController`) & Tes

- **File disentuh:** `app/Services/AccessControlService.php`, `app/Services/QuizService.php` *(v1)*, `app/Http/Controllers/Learner/QuizController.php`, `app/Http/Controllers/Learner/LearningPathController.php`, `routes/web.php` `[UBAH → INTEGRASI BACKEND]`, `tests/Feature/QuizAndRemedialTest.php` *(v1)*
- **Fungsi & Sambungan Pipa:**
  - **Tahap 20A (Gerbang Akses):** Perluas `AccessControlService::canStartUnitQuiz()` untuk mengecek unit terbuka, `UnitQuiz` berstatus `Published`, dan seluruh 5 pelajaran unit sudah `completed` pada versi konten terkini.
  - **Tahap 20B (Penilaian Atomik & Buka Unit):** Buat `QuizService` (v1) dalam `DB::transaction()`: menilai 15–20 soal memakai `ScoringService`, mencatat `QuizAttempt` + `QuizResponse`, dan jika skor `>= passing_score` (`75`), otomatis membuka `Unit` berikutnya di `unit_unlocks`.
  - **Tahap 20C (Controller Anti-Bocor & Rute):** Buat `App\Http\Controllers\Learner\QuizController` dengan **proyeksi kolom eksplisit** (tanpa `answerKey` maupun `explanation` di props Pelajar), perbarui `LearningPathController` agar mengirim status `quiz` nyata, dan sambungkan `LearnerQuizController` di `routes/web.php`.
  - **Tahap 20D (Verifikasi):** Tulis `tests/Feature/QuizAndRemedialTest.php` (v1) ([Modul 04 — Bagian C](../04-inc2a-kuis-unit-dan-buka-bagian-berikutnya.md#bagian-c-verifikasi-akhir-feature-test--uji-browser-end-to-end)).

- **Checkpoint Browser & Terminal:**
  1. Coba akses `/learner/quizzes/{unit1}` sebelum 5 pelajaran selesai → ditolak (`422` / redirect dengan pesan).
  2. Selesaikan Pelajaran 1.1–1.5 lalu ikuti Kuis Bagian 1 hingga lulus (`>= 75`) → kembali ke `/learner` dan pastikan **Bagian 2 otomatis terbuka** (`Aktif`).
  3. Audit *View Page Source* di `/learner/quizzes/{unit1}` untuk memastikan `0` kebocoran `answer_key`.
  4. Jalankan `php artisan test --filter=QuizAndRemedialTest` — pastikan **PASS**.
