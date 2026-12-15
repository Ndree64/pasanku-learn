[Sebelumnya: Modul 01](./01-inc1a-setup-auth-dan-rbac.md) | [Daftar Isi Bertahap](./README.md) | [Referensi Penuh Modul 02](../02-inc1b-jalur-belajar-dan-kamus-digital.md) | [Selanjutnya: Modul 03](./03-inc1c-pelajaran-dan-latihan-interaktif.md)

# Modul 02 Bertahap (Increment 1B): Jalur Belajar & Kamus Digital

Di akhir Modul 01, rute `/learner` baru berupa placeholder teks. Pada Modul 02 ini kita membangun halaman **Jalur Belajar** (`/learner`) dan **Kamus Digital** (`/learner/kamus`) secara **Top-Down Incremental (Lapisan 11–14)**.

---

### Lapisan 11 — `AppLayout.jsx` & `LearningPath.jsx` Minimal (Banner Bagian Saja)

- **File disentuh:** `resources/js/Layouts/AppLayout.jsx`, `resources/js/Pages/Learner/LearningPath.jsx`, `routes/web.php` `[SEMENTARA / MOCK]`
- **Fungsi & Sambungan Pipa:**
  `GET /learner` (dilindungi `['auth', 'role:learner']`) → `routes/web.php` memanggil `Inertia::render('Learner/LearningPath', [...])` → `LearningPath.jsx` membungkus konten dengan `AppLayout` (sidebar desktop `Belajar`, `Kamus`, `Profil`, kartu user + `total_xp`, top bar mobile, bottom nav mobile, slot `rightRail` opsional, dan tombol `Keluar`).

1. Buat `resources/js/Layouts/AppLayout.jsx` (kode lengkap: [Modul 02 — `AppLayout.jsx`](../02-inc1b-jalur-belajar-dan-kamus-digital.md#6-resourcesjslayoutsapplayoutjsx-baru)).
2. Buat `resources/js/Pages/Learner/LearningPath.jsx` **versi minimal dulu** (tanpa `LessonNode`, `QuizNode`, `ProgressBar`, atau `rightRail` — hanya judul halaman dan daftar banner `BAGIAN {order_number}` berwarna `tactile-brand`):

```jsx
import React from 'react';
import { Head } from '@inertiajs/react';
import { Star, Lock } from 'lucide-react';
import AppLayout from '../../Layouts/AppLayout';

export default function LearningPath({ units }) {
    return (
        <AppLayout>
            <Head title="Jalur Belajar Bahasa Pasan" />

            <div className="space-y-8">
                <div>
                    <h1 className="font-display text-[24px] sm:text-[26px] lg:text-[28px] font-bold text-ink">
                        Jalur Belajar Bahasa Pasan
                    </h1>
                    <p className="text-sm sm:text-[15px] text-ink-soft mt-1">
                        Ikuti pelajaran secara berurutan, lalu taklukkan Kuis Bagian untuk membuka bagian berikutnya.
                    </p>
                </div>

                <div className="space-y-6">
                    {units.map((unit) => (
                        <section key={unit.id} className="tactile-brand rounded-[20px] p-5 sm:p-6">
                            <div className="flex flex-wrap items-start justify-between gap-3">
                                <div className="space-y-1 max-w-xl">
                                    <p className="text-xs font-bold uppercase tracking-[0.08em] text-white/90">
                                        BAGIAN {unit.order_number}
                                    </p>
                                    <h2 className="font-display text-xl sm:text-[22px] font-bold text-white">
                                        {unit.title}
                                    </h2>
                                    {unit.description && (
                                        <p className="text-sm text-white/90">{unit.description}</p>
                                    )}
                                </div>

                                <span className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[10px] bg-white/15 border border-white/25 text-xs font-bold text-white shrink-0">
                                    {unit.is_unlocked ? (
                                        <><Star className="w-3.5 h-3.5" aria-hidden="true" /><span>Aktif</span></>
                                    ) : (
                                        <><Lock className="w-3.5 h-3.5" aria-hidden="true" /><span>Terkunci</span></>
                                    )}
                                </span>
                            </div>
                        </section>
                    ))}
                </div>
            </div>
        </AppLayout>
    );
}
```

3. Pasang rute mock `GET /learner` di `routes/web.php` (rujuk [Modul 02 — Task 2.3](../02-inc1b-jalur-belajar-dan-kamus-digital.md#task-23-rute-mock-sementara--checkpoint-visual-browser-sementara--mock)).

- **Checkpoint Browser:** Login sebagai Pelajar (atau daftar akun baru), lalu buka `http://127.0.0.1:8000/learner`. Pastikan sidebar kiri (desktop) / bottom nav (mobile) dan banner `BAGIAN 1` & `BAGIAN 2` tampil rapi.

---

### Lapisan 12 — Komponen UI Dasar, Simpul Zig-Zag (`LessonNode`) & `rightRail`

- **File disentuh:** `resources/js/Components/UI/StatusBadge.jsx`, `ProgressBar.jsx`, `EmptyState.jsx`, `ErrorState.jsx`, `PageSkeleton.jsx`, serta perluasan `resources/js/Pages/Learner/LearningPath.jsx`
- **Fungsi & Sambungan Pipa:**
  Menambahkan 5 komponen status UI standar yang dipakai lintas halaman, lalu melengkapi `LearningPath.jsx` dengan simpul zig-zag `LessonNode` (4 status: `completed`, `active` `MULAI`, `locked`, `unpublished`), `QuizNode`, dan bilah kanan `rightRail` (Tingkat & XP + Progres Kurikulum + tombol ke `/learner/kamus`).

1. Buat kelima komponen di `resources/js/Components/UI/` (kode lengkap: [Modul 02 — Task 2.1](../02-inc1b-jalur-belajar-dan-kamus-digital.md#task-21-komponen-ui-dasar--applayoutjsx-baru)).
2. Lengkapi `LearningPath.jsx` sesuai [Modul 02 — `LearningPath.jsx`](../02-inc1b-jalur-belajar-dan-kamus-digital.md#1-resourcesjspageslearnerlearningpathjsx-baru).

- **Checkpoint Browser:** Refresh `/learner`. Cek 4 variasi simpul zig-zag (`completed` hijau, `active` kuning bertanda `MULAI`, `locked` abu-abu, `unpublished` ikon jam) serta kartu Tingkat & Progres di `rightRail`. *(Jangan klik tombol ke `/learner/kamus` atau simpul `MULAI` dulu karena rutenya baru dibuat di Lapisan 14 dan 15).*

---

### Lapisan 13 — Integrasi Backend Jalur Belajar (`AccessControlService` & `LearningPathController`)

- **File disentuh:** `app/Services/AccessControlService.php`, `app/Http/Controllers/Learner/LearningPathController.php`, `routes/web.php` `[UBAH → INTEGRASI BACKEND]`
- **Fungsi & Sambungan Pipa:**
  `GET /learner` → `LearningPathController@index` → memanggil `AccessControlService` untuk mengecek `unit_unlocks` dan urutan kelulusan `learner_lesson_progress` berbasis `content_version` → mengirim `units` & `summary` asli ke `LearningPath.jsx`.

1. Buat `app/Services/AccessControlService.php` (kode lengkap: [Modul 02 — Task 2.4](../02-inc1b-jalur-belajar-dan-kamus-digital.md#task-24-accesscontrolservice-baru)).
2. Buat `app/Http/Controllers/Learner/LearningPathController.php` (v1) ([Modul 02 — Task 2.5](../02-inc1b-jalur-belajar-dan-kamus-digital.md#task-25-learningpathcontroller-dictionarycontroller--integrasi-routeswebphp-baru-ubah--integrasi-backend)).
3. Ganti closure mock `/learner` di `routes/web.php` menjadi `[LearningPathController::class, 'index']`.

- **Checkpoint Browser:** Refresh `/learner`. Sekarang data berasal dari MySQL: 5 Bagian tampil, Bagian 1 aktif dengan **Pelajaran 1.1** berlabel `MULAI` dan Pelajaran 1.2–1.5 terkunci, sedangkan Bagian 2–5 terkunci.

---

### Lapisan 14 — Kamus Digital Bertahap (`Dictionary.jsx` + `DictionaryController` + Tes)

- **File disentuh:** `resources/js/Pages/Learner/Dictionary.jsx`, `app/Http/Controllers/Learner/DictionaryController.php`, `routes/web.php`, `tests/Feature/LearningPathAndDictionaryTest.php`
- **Fungsi & Sambungan Pipa:**
  `GET /learner/kamus` → `DictionaryController@index` menyaring `Vocabulary::dictionary()` (`first_lesson_id === null` & `validation_status === 'published'`) berdasarkan query `q` & `letter` → `Dictionary.jsx` merender daftar kartu kosakata atau `EmptyState` dengan pencarian *debounce* `300ms` (`router.get(..., { preserveState: true, replace: true })`).

1. **Tahap UI Minimal:** Buat `Dictionary.jsx` berisi `AppLayout`, judul, dan daftar kartu `vocabularies` + `EmptyState` dulu, lalu pasang rute mock `/learner/kamus` di `routes/web.php` dan cek di browser.
2. **Tahap Interaktif:** Tambahkan kotak pencarian `useEffect` *debounce* `300ms` dan chip filter huruf awal (kode lengkap: [Modul 02 — `Dictionary.jsx`](../02-inc1b-jalur-belajar-dan-kamus-digital.md#2-resourcesjspageslearnerdictionaryjsx-baru)).
3. **Tahap Backend & Tes:** Buat `DictionaryController.php`, sambungkan `Route::get('/kamus', [DictionaryController::class, 'index'])->name('dictionary');` di `routes/web.php`, dan tulis `tests/Feature/LearningPathAndDictionaryTest.php` ([Modul 02 — Task 2.6](../02-inc1b-jalur-belajar-dan-kamus-digital.md#task-26-pengujian-otomatis-learningpathanddictionarytest--uji-browser-dengan-data-asli)).

- **Checkpoint Browser & Terminal:**
  1. Buka `http://127.0.0.1:8000/learner/kamus` (menu **Kamus** di sidebar / tombol dari `LearningPath`) — pastikan `EmptyState` tampil bersih (karena kosakata pelajaran Bagian 1 tidak bocor ke kamus mandiri).
  2. Jalankan:
     ```powershell
     php artisan test --filter=LearningPathAndDictionaryTest
     npm run build
     ```
     Pastikan semua tes **PASS**.
