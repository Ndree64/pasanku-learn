[Sebelumnya: Modul 08](./08-inc3b-panel-admin-kuis-kamus-dan-pratinjau.md) | [Daftar Isi Bertahap](./README.md) | [Referensi Penuh Modul 09](../09-konsolidasi-pengujian-dan-deployment.md)

# Modul 09 Bertahap (Final): Konsolidasi Rute, Pengujian E2E & Deployment

Seluruh fitur dari **Increment 1, 2, dan 3** kini sudah tersambung. Pada tahap penutup ini kita melakukan konsolidasi akhir dalam **2 lapisan (Lapisan 35–36)**.

---

### Lapisan 35 — Konsolidasi `routes/web.php` & Verifikasi Penuh 33 Tes Pest 3

- **File disentuh:** `routes/web.php` `[VERIFIKASI]`, `tests/TestCase.php`, `tests/Feature/ExampleTest.php`
- **Fungsi & Sambungan Pipa:**
  Memastikan tidak ada lagi rute `[SEMENTARA / MOCK]` atau placeholder tersisa di `routes/web.php`, seluruh *named routes* konsisten dengan Ziggy (`route()`), dan seluruh grup rute terlindungi middleware `role:learner` atau `role:admin`.

1. Bandingkan `routes/web.php` Anda baris demi baris dengan konsolidasi final di [Modul 09 — Task 9.1](../09-konsolidasi-pengujian-dan-deployment.md#task-91-konsolidasi-kode-utuh-routeswebphp-dan-eksekusi-seluruh-pengujian-otomatis).
2. Jalankan pemeriksaan menyeluruh:
   ```powershell
   php artisan route:list
   php artisan test
   npm run build
   ```
- **Checkpoint Terminal:** Pastikan **33 tes Pest 3** lulus 100% tanpa skip dan `npm run build` sukses tanpa error.

---

### Lapisan 36 — Uji End-to-End 2 Peran di Browser & Persiapan Deployment

- **File disentuh:** `.env.example` / `.env` produksi (jangan pernah commit `.env`), konfigurasi server web / cache Laravel.
- **Fungsi & Sambungan Pipa:**
  Membuktikan seluruh alur bisnis dari awal hingga akhir berjalan nyata di browser dengan MySQL lokal sebelum dirilis ke lingkungan produksi.

1. **Uji Klik Nyata Peran `admin`:**
   - Login (`admin` / `password123`) → buka `/admin` → masuk `/admin/units` & `/admin/lessons/{id}` → coba terbitkan lesson kosong (ditolak), tambah materi/soal lalu terbitkan → cek `/admin/quizzes` & `/admin/kamus` → buka `/preview` dan selesaikan simulasi tanpa mutasi DB.
2. **Uji Klik Nyata Peran `learner`:**
   - Daftar akun baru di `/register` → selesaikan Pelajaran 1.1–1.5 (`+10 XP` per lesson) → uji Kuis Bagian 1 gagal (`< 75`) hingga muncul maks. 3 remedial dan blokir retake → selesaikan remedial (`+5 XP`) → ulangi Kuis hingga lulus (`+25 XP` & Bagian 2 terbuka) → cek `/learner/kamus` & `/learner/profil` (Level, 5 Lencana, Top 5 Papan Skor).
   - Cek akses lintas peran (`/admin` oleh Pelajar) ditolak **403** dan *View Page Source* di halaman soal Pelajar bebas `answer_key`.
3. **Langkah Deployment Produksi:**
   Ikuti checklist konfigurasi produksi (`APP_ENV=production`, `APP_DEBUG=false`, `php artisan config:cache`, `route:cache`, `view:cache`, `npm run build`) di [Modul 09 — Task 9.2](../09-konsolidasi-pengujian-dan-deployment.md#task-92-panduan-uji-coba-end-to-end-2-peran-di-browser-dan-persiapan-deployment-produksi).

- **Checkpoint Akhir:** Aplikasi **PASANKU** utuh, teruji otomatis (33 tes) dan manual (E2E 2 peran), serta siap *deploy*.
