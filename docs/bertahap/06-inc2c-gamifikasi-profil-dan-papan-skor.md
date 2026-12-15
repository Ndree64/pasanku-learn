[Sebelumnya: Modul 05](./05-inc2b-rekomendasi-adaptif-dan-remedial.md) | [Daftar Isi Bertahap](./README.md) | [Referensi Penuh Modul 06](../06-inc2c-gamifikasi-profil-dan-papan-skor.md) | [Selanjutnya: Modul 07](./07-inc3a-panel-admin-kurikulum-dan-lesson-builder.md)

# Modul 06 Bertahap (Increment 2C): Gamifikasi, Profil & Papan Skor Top 5

Tautan **Profil** (`/learner/profil`) di sidebar `AppLayout` sudah disiapkan sejak Modul 02, namun halamannya belum dibuat. Di Modul 06 ini kita melengkapi sistem **XP, Level, 5 Lencana, dan Papan Skor Top 5** secara **Top-Down Incremental (Lapisan 24–26)**.

---

### Lapisan 24 — `Profile.jsx` Minimal (Kartu Identitas, Total XP & Level Bar)

- **File disentuh:** `resources/js/Pages/Learner/Profile.jsx`, `routes/web.php` `[SEMENTARA / MOCK]`
- **Fungsi & Sambungan Pipa:**
  `GET /learner/profil` → `routes/web.php` (mock sementara) merender `Learner/Profile` di dalam `AppLayout` → menampilkan kartu profil user (`full_name`, `email`), total XP, tingkat/level saat ini, dan `ProgressBar` menuju tingkat berikutnya.

1. Pasang rute mock `GET /learner/profil` di `routes/web.php` ([Modul 06 — Task 6.1](../06-inc2c-gamifikasi-profil-dan-papan-skor.md#task-61-route-mock-sementara-di-routeswebphp-sementara--mock)).
2. Buat `resources/js/Pages/Learner/Profile.jsx` **versi minimal** dulu (hanya bagian identitas + kartu XP & `ProgressBar` level).

- **Checkpoint Browser:** Klik menu **Profil** di sidebar/bottom nav → halaman `/learner/profil` tampil di `AppLayout` tanpa 404.

---

### Lapisan 25 — Koleksi 5 Lencana, Riwayat Aktivitas & Papan Skor Top 5 (`rightRail`)

- **File disentuh:** `resources/js/Pages/Learner/Profile.jsx`
- **Fungsi & Sambungan Pipa:**
  Melengkapi `Profile.jsx` dengan grid 5 lencana (`sparkles`, `trophy`, `flame`, `award`, `crown` — lencana yang belum diraih tampil redup/terkunci), daftar riwayat kuis/XP terbaru, serta `rightRail` berisi **Papan Skor Top 5** dan info peringkat pengguna aktif (`current_user_rank`) bila berada di luar Top 5.

Lengkapi `Profile.jsx` sesuai [Modul 06 — Task 6.2](../06-inc2c-gamifikasi-profil-dan-papan-skor.md#task-62-halaman-profil-belajar--papan-skor-top-5-profilejsx-baru).

- **Checkpoint Browser:** Refresh `/learner/profil` → periksa grid 5 lencana (yang diraih vs terkunci), riwayat perolehan XP, dan Papan Skor Top 5 di sebelah kanan (atau di bawah pada layar HP).

---

### Lapisan 26 — `GamificationService`, Integrasi XP & Lencana, `ProfileController` & Tes

- **File disentuh:** `app/Services/GamificationService.php`, `app/Services/LearningService.php` *(v3)*, `app/Services/QuizService.php` *(v3)*, `app/Http/Controllers/Learner/LearningPathController.php`, `app/Http/Controllers/Learner/ProfileController.php`, `app/Http/Middleware/HandleInertiaRequests.php`, `routes/web.php` `[UBAH → INTEGRASI BACKEND]`, `tests/Unit/GamificationServiceTest.php`, `tests/Feature/GamificationAndLearnerPagesTest.php`, pembaruan `QuizAndRemedialTest.php` & `LessonLearningAndSecurityTest.php`
- **Fungsi & Sambungan Pipa:**
  - **Tahap 26A (`GamificationService`):** Menerapkan `awardXpOnce()` (dijamin unik oleh constraint DB `(user_id, activity_type, reference_id)` — `+10 XP` lesson reguler, `+5 XP` remedial, `+25 XP` kuis), `calculateLevelInfo()`, dan `checkAndAwardBadges()` (5 lencana idempoten). Verifikasi dengan `tests/Unit/GamificationServiceTest.php`.
  - **Tahap 26B (Suntik ke Learning & Quiz):** `LearningService` dan `QuizService` memanggil `GamificationService` di dalam `DB::transaction()` saat lulus, sehingga `xp_awarded` dan `new_badges` terisi nyata pada hasil pelajaran/kuis.
  - **Tahap 26C (`ProfileController` & Rute):** Buat `ProfileController`, perbarui `LearningPathController` & `HandleInertiaRequests` agar memakai `calculateLevelInfo()`, dan sambungkan `/learner/profil` serta `Route::redirect('/papan-skor', '/learner/profil')` di `routes/web.php`.
  - **Tahap 26D (Verifikasi Penuh Increment 2):** Tulis `GamificationAndLearnerPagesTest.php` dan lengkapi asersi XP di `QuizAndRemedialTest.php` & `LessonLearningAndSecurityTest.php` ([Modul 06 — Bagian C](../06-inc2c-gamifikasi-profil-dan-papan-skor.md#bagian-c-verifikasi-akhir-unit-test-feature-test--uji-browser-end-to-end)).

- **Checkpoint Browser & Terminal (Akhir Increment 2):**
  1. Selesaikan 1 pelajaran baru → cek saldo XP bertambah `+10 XP` di sidebar dan lencana *Langkah Pertama* terbuka di `/learner/profil`.
  2. Jalankan `php artisan test` dan `npm run build` — seluruh tes Unit & Feature Increment 1–2 **PASS**.
