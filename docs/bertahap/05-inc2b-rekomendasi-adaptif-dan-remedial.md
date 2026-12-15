[Sebelumnya: Modul 04](./04-inc2a-kuis-unit-dan-buka-bagian-berikutnya.md) | [Daftar Isi Bertahap](./README.md) | [Referensi Penuh Modul 05](../05-inc2b-rekomendasi-adaptif-dan-remedial.md) | [Selanjutnya: Modul 06](./06-inc2c-gamifikasi-profil-dan-papan-skor.md)

# Modul 05 Bertahap (Increment 2B): Rekomendasi Adaptif & Remedial

Pada Modul 04, jika Pelajar gagal kuis (`< 75`), belum ada rekomendasi perbaikan. Di Modul 05 ini kita menambahkan **Kartu Remedial Prioritas**, **Mode Remedial pada `LessonPlayer`**, dan **Pemblokiran Kuis Ulang** secara **Top-Down Incremental (Lapisan 21–23)**.

---

### Lapisan 21 — Kartu Rekomendasi Remedial & Status `remedial_blocked` di `LearningPath.jsx`

- **File disentuh:** `resources/js/Pages/Learner/LearningPath.jsx`, `routes/web.php` `[SEMENTARA / MOCK]`
- **Fungsi & Sambungan Pipa:**
  `LearningPath.jsx` membaca `unit.active_remedials` dan `unit.quiz.status === 'remedial_blocked'` untuk menampilkan banner peringatan skor kuis terakhir, daftar maksimal 3 pelajaran prioritas (`Prioritas #1..#3 | X kesalahan di kuis`), serta tombol **Mulai Remedial** menuju `/learner/lessons/{lesson_id}?mode=remedial&assignment={id}`.

1. Pasang rute mock sementara `/learner/remedial-preview` di `routes/web.php` ([Modul 05 — Task 5.1](../05-inc2b-rekomendasi-adaptif-dan-remedial.md#task-51-route-mock-sementara-di-routeswebphp-sementara--mock)).
2. Perbarui `LearningPath.jsx` untuk merender kartu remedial dan pesan blokir kuis pada `QuizNode` ([Modul 05 — Task 5.2](../05-inc2b-rekomendasi-adaptif-dan-remedial.md#task-52-memperbarui-learningpathjsx-ubah-status-remedial_blocked--kartu-rekomendasi-remedial)).

- **Checkpoint Browser:** Buka `/learner/remedial-preview` → pastikan kartu **Rekomendasi Remedial** tampil dengan label prioritas, jumlah kesalahan, dan tombol `Mulai Remedial`, sementara `QuizNode` terkunci dengan tulisan *Terkunci sementara hingga remedial selesai*.

---

### Lapisan 22 — Mode Remedial pada `LessonPlayer.jsx`

- **File disentuh:** `resources/js/Pages/Learner/LessonPlayer.jsx`, `routes/web.php` `[SEMENTARA / MOCK]`
- **Fungsi & Sambungan Pipa:**
  Saat `mode === 'remedial'`, `LessonPlayer.jsx` memakai `progressTone="accent"` pada `FocusLayout`, menampilkan badge **Mode Remedial** di header soal, dan menampilkan informasi status tugas remedial setelah menekan **Selesaikan Pelajaran**.

1. Tambahkan rute mock `/learner/lessons/mock-remedial` di `routes/web.php` (tepat **di atas** `/lessons/{lesson}` agar tidak tertangkap *route model binding*).
2. Perbarui `LessonPlayer.jsx` sesuai [Modul 05 — Task 5.3](../05-inc2b-rekomendasi-adaptif-dan-remedial.md#task-53-memperbarui-lessonplayerjsx-ubah-dukungan-mode-remedial--kartu-hasil-remedial).

- **Checkpoint Browser:** Klik tombol **Mulai Remedial** dari `/learner/remedial-preview` → bilah progres berwarna emas (`accent`), badge Mode Remedial tampil, dan submit akhir menampilkan kartu hasil remedial.

---

### Lapisan 23 — Backend Nyata (`RecommendationService`, Blokir Retake & Mode Remedial)

- **File disentuh:** `app/Services/RecommendationService.php`, `app/Services/AccessControlService.php`, `app/Services/QuizService.php` *(v2)*, `app/Services/LearningService.php` *(v2)*, `app/Http/Controllers/Learner/LessonController.php`, `app/Http/Controllers/Learner/LearningPathController.php`, `routes/web.php` `[UBAH → INTEGRASI BACKEND]`, `tests/Unit/RecommendationServiceTest.php`, `tests/Feature/QuizAndRemedialTest.php` *(v2)*
- **Fungsi & Sambungan Pipa:**
  - **Tahap 23A (`RecommendationService`):** Mengelompokkan jawaban salah pada `QuizAttempt` berdasarkan `primary_lesson_id`, mengurutkan `error_count DESC` lalu `order_number ASC`, mengambil maksimal **3 pelajaran**, dan menyimpan `RemedialAssignment` (verifikasi lewat `RecommendationServiceTest`).
  - **Tahap 23B (Blokir Kuis & Remedial):** `QuizService` (v2) memanggil `RecommendationService` bila skor `< 75`; `AccessControlService` & `LearningPathController` memblokir pengulangan kuis selama masih ada `RemedialAssignment` berstatus `pending`/`in_progress`.
  - **Tahap 23C (Penyelesaian Remedial):** `LessonController` & `LearningService` (v2) memisahkan `attempt_type = 'remedial'` sehingga menuntaskan remedial mengubah status `RemedialAssignment` menjadi `Completed` **tanpa** menimpa `best_score` reguler, lalu membersihkan rute mock di `routes/web.php`.
  - **Tahap 23D (Verifikasi):** Lengkapi `tests/Feature/QuizAndRemedialTest.php` (v2) ([Modul 05 — Bagian C](../05-inc2b-rekomendasi-adaptif-dan-remedial.md#bagian-c-verifikasi-akhir-recommendationservicetest-quizandremedialtest--uji-browser)).

- **Checkpoint Browser & Terminal:**
  1. Ikuti Kuis Bagian 1 dan sengaja jawab salah beberapa soal agar skor `< 75` → kembali ke `/learner`, cek maksimal 3 rekomendasi remedial muncul dan kuis terblokir.
  2. Selesaikan semua remedial (`>= 75`) → kuis terbuka kembali dan bisa diulang hingga lulus.
  3. Jalankan `php artisan test --filter=RecommendationServiceTest` dan `php artisan test --filter=QuizAndRemedialTest` — semua **PASS**.
