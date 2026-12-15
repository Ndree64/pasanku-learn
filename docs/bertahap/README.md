[Kembali ke Peta Utama](../00-peta-tutorial-dan-persiapan.md) | [Mulai: Modul 01 Bertahap](./01-inc1a-setup-auth-dan-rbac.md)

# Panduan Bertahap (Top-Down Incremental / Walking Skeleton) — Modul 01–09

Folder `docs/bertahap/` ini berisi versi tutorial yang disusun ulang dengan pendekatan **Top-Down Incremental (Walking Skeleton)** untuk seluruh **Increment 1, 2, dan 3 hingga Konsolidasi Final (Modul 01–09, total 36 lapisan)**. Berkas tutorial asli di `docs/01`–`docs/09` tetap dipertahankan utuh sebagai arsip referensi kode lengkap.

## Cara Menggunakan Panduan Ini

1. **Mulai dari versi paling tipis yang langsung hidup:** Di setiap fitur baru, kita membuat dulu rute + halaman minimal tanpa semua komponen hiasan, lalu langsung membukanya di browser.
2. **Tambah satu lapisan per langkah (1–2 file):** Setelah lapisan sebelumnya tampil rapi di browser/terminal, barulah kita menambahkan lapisan berikutnya (Layout → Komponen UI → Interaksi/Form → Service & DB → Tes Pest).
3. **Setiap langkah selalu menyertakan:**
   - **Fungsi & Sambungan Pipa:** Bagaimana file tersebut terhubung (`Route → Controller/Mock → Inertia → React/Service/DB`).
   - **Kode Bertahap & Rujukan:** Potongan kode kecil per lapisan, serta tautan ke berkas referensi `../01-...` s.d. `../09-...` untuk kode lengkapnya.
   - **Checkpoint Browser / Terminal:** Apa yang harus dicek sebelum lanjut ke lapisan berikutnya.

## Daftar Modul Bertahap (Lapisan 1–36)

| Increment & Modul | Berkas | Cakupan Lapisan |
| --- | --- | --- |
| **Inc 1A — Modul 01** | [01-inc1a-setup-auth-dan-rbac.md](./01-inc1a-setup-auth-dan-rbac.md) | **Lapisan 1–10:** Mulai Task 1.2 (`Welcome` minimal → `GuestLayout` → `WovenDivider` → `TactileButton` → `Login` → `Register` → `User`/`Profile` + Admin → Login/RBAC → Register + Bagian 1 → 25 Tabel/Model/Seeder & Tes). |
| **Inc 1B — Modul 02** | [02-inc1b-jalur-belajar-dan-kamus-digital.md](./02-inc1b-jalur-belajar-dan-kamus-digital.md) | **Lapisan 11–14:** `AppLayout` + `LearningPath` minimal → `LessonNode` zig-zag + `ProgressBar` + `rightRail` → Integrasi `AccessControlService` & `LearningPathController` → `Dictionary` bertahap + `DictionaryController` & Tes. |
| **Inc 1C — Modul 03** | [03-inc1c-pelajaran-dan-latihan-interaktif.md](./03-inc1c-pelajaran-dan-latihan-interaktif.md) | **Lapisan 15–17:** `FocusLayout` + `LessonPlayer` (Materi) → 4 tipe soal satu per satu (`MultipleChoice`, `FillBlank`, `WordOrder`, `MatchingPairs`) → `ScoringService`, `LearningService`, `LessonController` (anti-bocor kunci) & Tes. |
| **Inc 2A — Modul 04** | [04-inc2a-kuis-unit-dan-buka-bagian-berikutnya.md](./04-inc2a-kuis-unit-dan-buka-bagian-berikutnya.md) | **Lapisan 18–20:** `QuizPlayer` minimal & `QuizNode` → Pengiriman jawaban & panel hasil → `AccessControlService`, `QuizService` v1 (lulus `>= 75` buka Bagian berikutnya), `Learner\QuizController` & Tes. |
| **Inc 2B — Modul 05** | [05-inc2b-rekomendasi-adaptif-dan-remedial.md](./05-inc2b-rekomendasi-adaptif-dan-remedial.md) | **Lapisan 21–23:** Kartu Rekomendasi Remedial & `remedial_blocked` → Mode Remedial `LessonPlayer` → `RecommendationService` (maks. 3 lesson: `error_count DESC`, `order_number ASC`), blokir retake & Tes. |
| **Inc 2C — Modul 06** | [06-inc2c-gamifikasi-profil-dan-papan-skor.md](./06-inc2c-gamifikasi-profil-dan-papan-skor.md) | **Lapisan 24–26:** `Profile` minimal (XP & Level) → 5 Lencana, riwayat & Papan Skor Top 5 → `GamificationService` (`+10/+5/+25` XP unik), `ProfileController` & Tes. |
| **Inc 3A — Modul 07** | [07-inc3a-panel-admin-kurikulum-dan-lesson-builder.md](./07-inc3a-panel-admin-kurikulum-dan-lesson-builder.md) | **Lapisan 27–30:** Sidebar Admin & `Admin/Dashboard` → `Admin/Units` akordeon → `Admin/LessonBuilder` & `QuestionEditor` → `ContentValidationService`, Policies, Admin Controllers & Tes. |
| **Inc 3B — Modul 08** | [08-inc3b-panel-admin-kuis-kamus-dan-pratinjau.md](./08-inc3b-panel-admin-kuis-kamus-dan-pratinjau.md) | **Lapisan 31–34:** `Admin/Quizzes` (15–20 soal & `primary_lesson_id`) → `Admin/Dictionary` → Mode Pratinjau `Preview/*` & banner → `Admin\QuizController`, `DictionaryService`, `PreviewController` *stateless* & Tes. |
| **Final — Modul 09** | [09-konsolidasi-pengujian-dan-deployment.md](./09-konsolidasi-pengujian-dan-deployment.md) | **Lapisan 35–36:** Konsolidasi final `routes/web.php` + verifikasi penuh 33 tes Pest 3 → Uji E2E 2 peran di browser & persiapan deployment produksi. |

---

> **Catatan Jalankan Server Lokal:** Selama mempraktikkan bagian Frontend-First di browser, buka 2 terminal PowerShell di root proyek (`d:\Projects\pasankuu\pasanku-webapp`):
> - Terminal 1: `php artisan serve`
> - Terminal 2: `npm run dev`
