[Sebelumnya: Modul 05](./05-inc2b-rekomendasi-adaptif-dan-remedial.md) | [Daftar Isi](./00-peta-tutorial-dan-persiapan.md) | [Selanjutnya: Modul 07](./07-inc3a-panel-admin-kurikulum-dan-lesson-builder.md)

# Modul 06 (Increment 2C): Gamifikasi, Profil Belajar, dan Papan Skor

Modul ini adalah **penutup Increment 2**: kita mengaktifkan seluruh sistem **Gamifikasi** (`+10 XP` pelajaran reguler, `+5 XP` pelajaran remedial, `+25 XP` kuis bagian, 5 tingkatan level Bahasa Pasan, dan 5 lencana pencapaian), halaman **Profil Belajar** (`/learner/profil`) yang menyatukan **Papan Skor Top 5** beserta peringkat pengguna di luar 5 besar, serta menyambungkan `GamificationService` ke `LearningService`, `QuizService`, dan `LearningPathController`.

Sesuai pendekatan **Top-Down per Fitur (Frontend-First, Opsi 3)**, kita membaginya menjadi tiga bagian berurutan:
1. **Bagian A (Frontend First):** Membangun `resources/js/Pages/Learner/Profile.jsx` `[BARU]` dan menghubungkannya ke *mock route* `GET /learner/profil` di `routes/web.php` untuk inspeksi visual kartu Tingkat & XP, 5 Lencana, Riwayat Kuis/XP, serta Papan Skor Top 5 di browser (*Checkpoint Visual Browser*). *(Navigasi `Profil` dan *pill* `{user?.total_xp ?? 0} XP` di `AppLayout.jsx` serta kartu Tingkat & XP di `LearningPath.jsx` sudah disiapkan sejak Modul 02.)*
2. **Bagian B (Backend Nyata & Integrasi):** Memanfaatkan tabel `xp_transactions`, `badges`, `user_badges`, Enum `XpActivityType`, Model (`XpTransaction`, `Badge`, `UserBadge`), dan `BadgeSeeder` yang sudah tersedia sejak Modul 01; membangun `GamificationService` (`+10`/`+5`/`+25` XP anti-duplikasi via unique constraint `(user_id, activity_type, reference_id)`, 5 Tier Level, dan 5 Badge idempoten), menyambungkannya ke `LearningService` (v3) dan `QuizService` (v3), membuat `Learner\ProfileController`, memperbarui `LearningPathController` (mengganti stub level Tier 1 dengan `GamificationService`), memastikan `total_xp` pada `HandleInertiaRequests`, dan mengganti *mock route* di `routes/web.php` (`/profil` serta pengalihan `/papan-skor` $\rightarrow$ `/learner/profil`).
3. **Bagian C (Verifikasi Akhir):** Menulis `GamificationServiceTest` dan `GamificationAndLearnerPagesTest`, melengkapi asersi XP pada `QuizAndRemedialTest` dan `LessonLearningAndSecurityTest`, lalu menguji perolehan XP dan Papan Skor Top 5 di browser.

> **Catatan Arsitektur Increment 2C:**
> - Seluruh pemberian XP dan pengecekan lencana dijalankan secara atomik di dalam `DB::transaction()` milik `LearningService` dan `QuizService`. Tidak pernah ada status lulus tanpa XP, atau XP tercatat tanpa status lulus.
> - Karena model `RemedialAssignment` sudah aktif sejak Modul 01–05, `GamificationService::checkAndAwardBadges()` langsung mengevaluasi seluruh 5 lencana termasuk `comeback_learner` (`Pantang Menyerah`).

Buat branch Git baru khusus Increment 2C dari branch `inc-2b-remedial-adaptif`:

```powershell
git checkout -b inc-2c-gamifikasi-profil
```

**Penjelasan Kode — Persiapan Branch Git Increment 2C**
- **Fungsi & Tujuan:** Mengisolasi seluruh perubahan gamifikasi, halaman Profil Belajar, Papan Skor Top 5, serta integrasi XP di `inc-2c-gamifikasi-profil`.
- **Penjelasan Kode:** `git checkout -b inc-2c-gamifikasi-profil` membuat sekaligus berpindah ke branch baru di atas state akhir Modul 05.
- **Breakdown Query & Skema/Transaksi:** Tidak ada operasi database pada pembuatan branch Git.

---

## Bagian A (Frontend First): Halaman Profil Belajar & Mock Route Sementara

> **Catatan Alur Top-Down (Bagian A):** Fitur pada bagian ini disusun dari atas ke bawah: **Rute & Data Dummy (`[SEMENTARA / MOCK]`) → Halaman Utama (`Pages/`) → Layout & Komponen Pendukung**. Karena halaman utama mengimpor komponen yang ditulis di langkah akhir Bagian A, **selesaikan seluruh berkas Bagian A terlebih dahulu**, lalu jalankan **Checkpoint Visual Browser**.

### Tujuan dan Konsep

Pada Bagian A ini kita membangun antarmuka halaman **Profil Belajar** dan mengujinya langsung melalui tautan **Profil** di `AppLayout` (yang sudah terpasang sejak Modul 02):
1. **`resources/js/Pages/Learner/Profile.jsx` `[BARU]`:** Menampilkan identitas Pelajar + tombol `Keluar`, kartu **Tingkat & XP** dengan `ProgressBar`, grid **5 Lencana Pencapaian** (ikon `Award` pada latar `bg-accent-tint` vs ikon `Lock` saat belum diraih), dua kolom **Riwayat Kuis Bagian** dan **Riwayat XP**, serta slot `rightRail` berisi **Papan Skor Top 5** (plus blok `Peringkat kamu` di bawah bila peringkat $> 5$).
2. **`routes/web.php` `[SEMENTARA / MOCK]`:** Menambahkan route sementara `GET /learner/profil` berisi data simulasi lengkap (termasuk pengguna di peringkat `#7` agar blok `Peringkat kamu` di luar Top 5 ikut terlihat).

### Berkas yang Dibuat atau Diubah (Bagian A)

- `resources/js/Pages/Learner/Profile.jsx` `[BARU]`
- `routes/web.php` `[SEMENTARA / MOCK]`

### Langkah dan Kode Lengkap (Bagian A)

#### Task 6.1: Route Mock Sementara di `routes/web.php` `[SEMENTARA / MOCK]`

Tambahkan impor sementara `Inertia\Inertia` di bagian atas `routes/web.php` dan route simulasi `GET /learner/profil` di dalam grup `learner`:

```php
// + TAMBAHKAN sementara import Inertia di atas routes/web.php untuk mock Bagian A
use Inertia\Inertia;
```

**Penjelasan Kode — `routes/web.php` (Impor `Inertia` Sementara)**
- **Fungsi & Tujuan:** Menyediakan `Inertia::render(...)` untuk route mock `/learner/profil` selama Bagian A.
- **Penjelasan Kode:** Akan dihapus kembali pada Task 6.4 saat diganti dengan `ProfileController`.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query database pada blok impor.

```php
    // [SEMENTARA / MOCK] Simulasi halaman Profile & Papan Skor Top 5 (ganti di Bagian B)
    Route::get('/profil', function () {
        $user = request()->user();

        return Inertia::render('Learner/Profile', [
            'profile' => [
                'id' => $user->id,
                'full_name' => $user->profile?->full_name ?? 'Pelajar Simulasi',
                'email' => $user->email,
                'role' => 'learner',
            ],
            'level_info' => [
                'level' => 2,
                'title' => 'Penjelajah Kata',
                'total_xp' => 75,
                'current_min_xp' => 50,
                'next_level_xp' => 125,
                'progress_percent' => 33,
            ],
            'badges' => [
                ['id' => 'b1', 'code' => 'first_lesson', 'name' => 'Langkah Pertama', 'description' => 'Menyelesaikan lesson Bahasa Pasan pertama dengan nilai lulus.', 'icon' => 'sparkles', 'earned' => true, 'awarded_at' => '2026-01-10 09:00:00'],
                ['id' => 'b2', 'code' => 'first_unit', 'name' => 'Penakluk Bagian Pertama', 'description' => 'Lulus Kuis Bagian 1 dengan skor minimal 75.', 'icon' => 'trophy', 'earned' => true, 'awarded_at' => '2026-01-10 10:15:00'],
                ['id' => 'b3', 'code' => 'comeback_learner', 'name' => 'Pantang Menyerah', 'description' => 'Menyelesaikan lesson remedial pertama setelah evaluasi kuis.', 'icon' => 'flame', 'earned' => false, 'awarded_at' => null],
                ['id' => 'b4', 'code' => 'xp_collector_100', 'name' => 'Pengumpul 100 XP', 'description' => 'Mengumpulkan minimal 100 XP dari seluruh aktivitas belajar.', 'icon' => 'award', 'earned' => false, 'awarded_at' => null],
                ['id' => 'b5', 'code' => 'curriculum_master', 'name' => 'Penjelajah Bahasa Pasan', 'description' => 'Menyelesaikan seluruh 5 Kuis Bagian pada kurikulum Pasanku.', 'icon' => 'crown', 'earned' => false, 'awarded_at' => null],
            ],
            'quiz_history' => [
                ['id' => 'qh1', 'quiz_title' => 'Kuis Bagian 1: Identitas, Sapaan & Kata Tanya', 'unit_order' => 1, 'attempt_number' => 2, 'score' => 90, 'status' => 'passed', 'completed_at' => '2026-01-10 10:15:00'],
                ['id' => 'qh2', 'quiz_title' => 'Kuis Bagian 1: Identitas, Sapaan & Kata Tanya', 'unit_order' => 1, 'attempt_number' => 1, 'score' => 60, 'status' => 'failed', 'completed_at' => '2026-01-10 09:40:00'],
            ],
            'xp_history' => [
                ['id' => 'xp1', 'activity_type' => 'quiz', 'xp_amount' => 25, 'created_at' => '2026-01-10 10:15:00'],
                ['id' => 'xp2', 'activity_type' => 'lesson', 'xp_amount' => 10, 'created_at' => '2026-01-10 09:00:00'],
            ],
            'leaderboard' => [
                ['rank' => 1, 'user_id' => 'u1', 'full_name' => 'Rina Mangindaan', 'total_xp' => 260, 'level' => 4, 'level_title' => 'Penutur Muda', 'is_current_user' => false],
                ['rank' => 2, 'user_id' => 'u2', 'full_name' => 'Joni Kawengian', 'total_xp' => 195, 'level' => 3, 'level_title' => 'Perangkai Kalimat', 'is_current_user' => false],
                ['rank' => 3, 'user_id' => 'u3', 'full_name' => 'Wulan Ratulangi', 'total_xp' => 150, 'level' => 3, 'level_title' => 'Perangkai Kalimat', 'is_current_user' => false],
                ['rank' => 4, 'user_id' => 'u4', 'full_name' => 'Alek Sondakh', 'total_xp' => 115, 'level' => 2, 'level_title' => 'Penjelajah Kata', 'is_current_user' => false],
                ['rank' => 5, 'user_id' => 'u5', 'full_name' => 'Mari Tombokan', 'total_xp' => 95, 'level' => 2, 'level_title' => 'Penjelajah Kata', 'is_current_user' => false],
            ],
            'current_user_rank' => [
                'rank' => 7,
                'user_id' => $user->id,
                'full_name' => $user->profile?->full_name ?? 'Pelajar Simulasi',
                'total_xp' => 75,
                'level' => 2,
                'level_title' => 'Penjelajah Kata',
                'is_current_user' => true,
            ],
        ]);
    })->name('profile');
```

**Penjelasan Kode — `routes/web.php` (`[SEMENTARA / MOCK]` `/learner/profil`)**
- **Fungsi & Tujuan:** Menyajikan data *dummy* lengkap untuk halaman `Profile.jsx` agar kartu Tingkat & XP, 5 Lencana, Riwayat Kuis/XP, serta Papan Skor Top 5 dan peringkat luar 5 besar (`#7`) dapat langsung diverifikasi di browser.
- **Penjelasan Kode:** Mengembalikan 5 lencana (2 diraih, 3 terkunci), riwayat kuis lulus/gagal, riwayat XP, dan 5 peringkat teratas ditambah `current_user_rank` bernilai `rank: 7`.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query ke tabel `xp_transactions` maupun `badges` pada simulasi sementara ini.

---

#### Task 6.2: Halaman Profil Belajar & Papan Skor Top 5 (`Profile.jsx`) `[BARU]`

Buat halaman React `resources/js/Pages/Learner/Profile.jsx` `[BARU]` dengan isi lengkap berikut:

```jsx
import React from 'react';
import { Head, router } from '@inertiajs/react';
import { Award, LogOut, Sparkles, Lock, Trophy } from 'lucide-react';
import AppLayout from '../../Layouts/AppLayout';
import ProgressBar from '../../Components/UI/ProgressBar';
import StatusBadge from '../../Components/UI/StatusBadge';
import TactileButton from '../../Components/UI/TactileButton';

const ACTIVITY_TYPE_LABELS = {
    lesson: 'Pelajaran',
    remedial: 'Remedial',
    quiz: 'Kuis',
};

function getRankBadgeClass(rank) {
    if (rank === 1) {
        return 'bg-accent text-ink border border-accent-border';
    }
    if (rank <= 3) {
        return 'bg-accent-tint text-ink border border-accent-border';
    }

    return 'bg-surface-soft text-ink-soft border border-border-subtle';
}

export default function Profile({
    profile,
    level_info,
    badges,
    quiz_history,
    xp_history,
    leaderboard = [],
    current_user_rank = null,
}) {
    const leaderboardRail = (
        <aside className="bg-surface border border-border-subtle rounded-[20px] shadow-focal p-5 space-y-4">
            <div className="flex items-start gap-3">
                <div className="w-10 h-10 rounded-[12px] bg-accent-tint border border-accent-border flex items-center justify-center shrink-0">
                    <Trophy className="w-5 h-5 text-ink" aria-hidden="true" />
                </div>
                <div>
                    <h2 className="font-display text-lg font-bold text-ink leading-tight">
                        Papan Skor
                    </h2>
                    <p className="text-xs text-ink-soft mt-0.5">
                        5 teratas berdasarkan Total XP
                    </p>
                </div>
            </div>

            {leaderboard.length === 0 ? (
                <p className="text-sm text-ink-soft">
                    Belum ada peserta di papan skor.
                </p>
            ) : (
                <div className="space-y-2">
                    {leaderboard.map((entry) => (
                        <div
                            key={entry.user_id}
                            className={`px-3 py-2.5 rounded-[12px] flex items-center justify-between gap-2.5 ${
                                entry.is_current_user
                                    ? 'bg-surface-highlight border border-border-subtle'
                                    : 'bg-surface-soft border border-border-subtle/70'
                            }`}
                        >
                            <div className="flex items-center gap-2.5 min-w-0">
                                <span
                                    className={`w-7 h-7 rounded-[8px] flex items-center justify-center text-xs font-bold shrink-0 ${getRankBadgeClass(entry.rank)}`}
                                >
                                    #{entry.rank}
                                </span>
                                <div className="min-w-0">
                                    <p className="text-sm font-semibold text-ink truncate">
                                        {entry.full_name} {entry.is_current_user ? '(Kamu)' : ''}
                                    </p>
                                    <p className="text-[11px] text-ink-soft truncate">
                                        Tingkat {entry.level}: {entry.level_title}
                                    </p>
                                </div>
                            </div>
                            <span className="inline-flex items-center gap-1 px-2 py-1 rounded-[8px] bg-accent text-ink text-xs font-bold shrink-0">
                                {entry.total_xp} XP
                            </span>
                        </div>
                    ))}
                </div>
            )}

            {current_user_rank && current_user_rank.rank > 5 && (
                <div className="pt-3 border-t border-border-subtle flex items-center justify-between gap-2 text-xs">
                    <span className="font-semibold text-ink-soft">
                        Peringkat kamu
                    </span>
                    <div className="flex items-center gap-2">
                        <span className="font-bold text-ink">#{current_user_rank.rank}</span>
                        <span className="px-2 py-0.5 rounded-[8px] bg-accent text-ink font-bold">
                            {current_user_rank.total_xp} XP
                        </span>
                    </div>
                </div>
            )}
        </aside>
    );

    return (
        <AppLayout rightRail={leaderboardRail}>
            <Head title="Profil Belajar" />

            <div className="space-y-6">
                <div className="bg-surface border border-border-subtle rounded-[20px] shadow-focal p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 className="font-display text-2xl font-bold text-ink">{profile.full_name}</h1>
                        <p className="text-sm text-ink-soft">{profile.email}</p>
                    </div>
                    <TactileButton variant="neutral" onClick={() => router.post('/logout')}>
                        <LogOut className="w-4 h-4" aria-hidden="true" />
                        <span>Keluar</span>
                    </TactileButton>
                </div>

                {/* Tingkat & XP */}
                <div className="bg-surface border border-border-subtle rounded-[16px] p-5 space-y-3">
                    <div className="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <p className="text-xs font-bold uppercase tracking-wider text-ink-soft">
                                Tingkat {level_info.level}
                            </p>
                            <h2 className="font-display text-xl font-bold text-ink">{level_info.title}</h2>
                        </div>
                        <span className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[10px] bg-accent text-ink text-sm font-bold">
                            <Sparkles className="w-4 h-4" aria-hidden="true" />
                            {level_info.total_xp} XP
                        </span>
                    </div>
                    <ProgressBar value={level_info.progress_percent} max={100} tone="accent" label="Progres XP tingkat" />
                    <p className="text-xs text-ink-soft">
                        {level_info.next_level_xp
                            ? `${level_info.total_xp} / ${level_info.next_level_xp} XP menuju tingkat berikutnya`
                            : 'Selamat, kamu berada di tingkat tertinggi!'}
                    </p>
                </div>

                {/* Lencana */}
                <section className="space-y-3">
                    <h2 className="font-display text-lg font-bold text-ink">Lencana Pencapaian</h2>
                    <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        {badges.map((badge) => (
                            <div
                                key={badge.id}
                                className={`rounded-[16px] border p-4 space-y-1.5 ${
                                    badge.earned
                                        ? 'bg-accent-tint border-accent-border'
                                        : 'bg-surface-soft border-border-subtle opacity-75'
                                }`}
                            >
                                <div className="flex items-center gap-2 font-bold text-ink">
                                    {badge.earned ? (
                                        <Award className="w-5 h-5 text-accent-lip shrink-0" aria-hidden="true" />
                                    ) : (
                                        <Lock className="w-4 h-4 text-ink-soft shrink-0" aria-hidden="true" />
                                    )}
                                    <span>{badge.name}</span>
                                </div>
                                <p className="text-xs text-ink-soft">{badge.description}</p>
                            </div>
                        ))}
                    </div>
                </section>

                {/* Riwayat Kuis & XP */}
                <div className="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <section className="bg-surface border border-border-subtle rounded-[16px] p-5 space-y-3">
                        <h2 className="font-display text-lg font-bold text-ink">Riwayat Kuis Bagian</h2>
                        {quiz_history.length === 0 ? (
                            <p className="text-sm text-ink-soft">Belum ada percobaan Kuis Bagian.</p>
                        ) : (
                            <div className="divide-y divide-border-subtle">
                                {quiz_history.map((item) => (
                                    <div key={item.id} className="py-2.5 flex items-center justify-between gap-2">
                                        <div>
                                            <p className="text-sm font-semibold text-ink">{item.quiz_title}</p>
                                            <p className="text-xs text-ink-soft">
                                                Percobaan #{item.attempt_number} | Nilai: {item.score}
                                            </p>
                                        </div>
                                        <StatusBadge status={item.status} />
                                    </div>
                                ))}
                            </div>
                        )}
                    </section>

                    <section className="bg-surface border border-border-subtle rounded-[16px] p-5 space-y-3">
                        <h2 className="font-display text-lg font-bold text-ink">Riwayat XP</h2>
                        {xp_history.length === 0 ? (
                            <p className="text-sm text-ink-soft">Belum ada transaksi XP.</p>
                        ) : (
                            <div className="divide-y divide-border-subtle">
                                {xp_history.map((tx) => (
                                    <div key={tx.id} className="py-2.5 flex items-center justify-between gap-2">
                                        <div>
                                            <p className="text-sm font-semibold text-ink">
                                                {ACTIVITY_TYPE_LABELS[tx.activity_type] ?? tx.activity_type}
                                            </p>
                                            <p className="text-xs text-ink-soft">{tx.created_at}</p>
                                        </div>
                                        <span className="px-2.5 py-1 rounded-[8px] bg-accent text-ink text-xs font-bold">
                                            +{tx.xp_amount} XP
                                        </span>
                                    </div>
                                ))}
                            </div>
                        )}
                    </section>
                </div>
            </div>
        </AppLayout>
    );
}
```

**Penjelasan Kode — `resources/js/Pages/Learner/Profile.jsx`**
- **Fungsi & Tujuan:** Merender halaman **Profil Belajar** lengkap dengan kartu Tingkat & XP, koleksi 5 Lencana Pencapaian, Riwayat Kuis Bagian, Riwayat XP, dan panel **Papan Skor Top 5** di `rightRail`.
- **Penjelasan Kode:**
  - `leaderboardRail` menyorot baris pengguna aktif dengan `(Kamu)` (`bg-surface-highlight`) dan menampilkan blok `Peringkat kamu` apabila `current_user_rank.rank > 5`.
  - Lencana yang sudah diraih memakai latar `bg-accent-tint` dan ikon `Award`, sedangkan yang belum diraih memakai ikon `Lock` sehingga status tidak hanya bergantung pada warna.
  - Seluruh *pill* XP memakai token `bg-accent text-ink` agar kontras teks di atas aksen emas tetap terjaga.
- **Breakdown Query & Skema/Transaksi:** Komponen presentasi React murni; seluruh data berasal dari props Inertia dan tombol Keluar memanggil `POST /logout`.

---

#### Task 6.3: Checkpoint Visual Browser (Bagian A)

Bangun aset frontend lalu jalankan server pengembangan:

```powershell
npm run build
php artisan serve
```

**Penjelasan Kode — Checkpoint Visual Browser (Bagian A)**
- **Fungsi & Tujuan:** Mengompilasi `Profile.jsx` dan menampilkan hasilnya di browser lokal (`http://127.0.0.1:8000/learner/profil`).
- **Penjelasan Kode:** `npm run build` membundel JSX dan CSS Tailwind v4; `php artisan serve` menyalakan server HTTP lokal.
- **Breakdown Query & Skema/Transaksi:** Tidak ada operasi database pada proses build aset.

**Daftar Periksa Visual di Browser (Login sebagai Pelajar, klik menu `Profil` di sidebar atau buka `http://127.0.0.1:8000/learner/profil`):**
1. Periksa navigasi `AppLayout` (dari Modul 02): pastikan menu **Profil** aktif di sidebar desktop maupun tab bawah mobile (`3` tab sejajar).
2. Periksa kartu **Tingkat 2 (`Penjelajah Kata`)**: pastikan *pill* `75 XP`, bilah progres emas (`33%`), dan teks `75 / 125 XP menuju tingkat berikutnya` tampil sejajar.
3. Periksa grid **Lencana Pencapaian**: pastikan 2 lencana pertama memakai latar `bg-accent-tint` berikon `Award` dan 3 sisanya memakai ikon `Lock` dengan teks deskripsi terbaca jelas.
4. Periksa `rightRail` **Papan Skor**: pastikan tampil 5 peserta teratas (`#1` berlatar `bg-accent`, `#2–#3` `bg-accent-tint`, `#4–#5` netral) serta baris pemisah **`Peringkat kamu: #7 | 75 XP`** di bawahnya.

---

## Bagian B (Backend Nyata & Integrasi): `GamificationService`, Integrasi XP & `ProfileController`

> **Catatan Alur Top-Down (Bagian B):** Integrasi backend disusun dari gerbang HTTP ke lapisan data: **Rute Nyata (`[UBAH → INTEGRASI BACKEND]`) & Controller → FormRequest / Policy / Middleware → Service (`app/Services/`) → Model / Enum / Migration / Seeder**. **Selesaikan seluruh berkas Bagian B terlebih dahulu** sebelum menjalankan tes otomatis di Bagian C.

### Tujuan dan Konsep

Seluruh tabel gamifikasi (`xp_transactions` dengan unique constraint `['user_id', 'activity_type', 'reference_id']`, `badges`, `user_badges`), Enum `XpActivityType`, Model (`XpTransaction`, `Badge`, `UserBadge`, beserta relasinya di `Profile`), serta Seeder `BadgeSeeder` (5 lencana resmi) **sudah dibuat utuh dan dijalankan sejak Modul 01** (migrasi `2026_01_01_000004`). Ringkasannya:

| Komponen | Lokasi yang Sudah Tersedia dari Modul 01 | Peran di Modul 06 |
| --- | --- | --- |
| **Tabel & Constraint** | `xp_transactions` (`UNIQUE(user_id, activity_type, reference_id)`), `badges`, `user_badges` (`UNIQUE(user_id, badge_id)`) (`000004`) | Penjaga tingkat database agar XP dan lencana tidak pernah ganda |
| **Enum & Model** | `App\Enums\XpActivityType`, `XpTransaction`, `Badge`, `UserBadge`, relasi di `Profile` | *Enum casting* (`lesson`, `remedial`, `quiz`) dan agregasi `withSum` |
| **Seeder & Smoke Test** | `BadgeSeeder` (5 lencana resmi), `DatabaseSeeder`, `FoundationSmokeTest` | Mengisi 5 lencana resmi ke database sejak awal |

Pada Bagian B ini kita membangun logika gamifikasi di server dan menyambungkannya ke seluruh alur belajar:
1. **`GamificationService` `[BARU]`:** Memusatkan konstanta XP (`XP_LESSON = 10`, `XP_REMEDIAL = 5`, `XP_QUIZ = 25`), `awardXpOnce()` yang idempoten, `calculateLevelInfo()` (5 tingkatan level), dan `checkAndAwardBadges()` (5 lencana termasuk `comeback_learner`).
2. **Integrasi `LearningService` (v3) & `QuizService` (v3) `[UBAH]`:** Memanggil `awardXpOnce()` dan `checkAndAwardBadges()` di dalam `DB::transaction()` saat pelajaran reguler lulus (`+10 XP`), pelajaran remedial lulus (`+5 XP`), dan kuis bagian lulus (`+25 XP`).
3. **`ProfileController` `[BARU]` & `LearningPathController` `[UBAH]`:** Menyajikan halaman `/learner/profil` dengan Papan Skor Top 5 nyata dan mengganti stub level Tier 1 pada `LearningPathController` dengan `GamificationService`.
4. **`HandleInertiaRequests` `[UBAH]` & `routes/web.php` `[UBAH → INTEGRASI BACKEND]`:** Memastikan `auth.user.total_xp` selalu mutakhir dan mengganti route mock `/learner/profil` dengan `ProfileController@index` serta menambahkan redirect `/learner/papan-skor` $\rightarrow$ `/learner/profil`.

### Berkas yang Dibuat atau Diubah (Bagian B)

- `app/Services/GamificationService.php` `[BARU]`
- `app/Services/LearningService.php` `[UBAH]` *(v3: tambah `GamificationService`)*
- `app/Services/QuizService.php` `[UBAH]` *(v3: tambah `GamificationService`)*
- `app/Http/Controllers/Learner/ProfileController.php` `[BARU]`
- `app/Http/Controllers/Learner/LearningPathController.php` `[UBAH]`
- `app/Http/Middleware/HandleInertiaRequests.php` `[UBAH]`
- `routes/web.php` `[UBAH → INTEGRASI BACKEND]`

### Langkah dan Kode Lengkap (Bagian B)

#### Task 6.4: `ProfileController` `[BARU]`, `LearningPathController` & `HandleInertiaRequests` `[UBAH]`, & Integrasi Rute `[UBAH → INTEGRASI BACKEND]`

1. Buat controller `app/Http/Controllers/Learner/ProfileController.php` `[BARU]` secara utuh:

```php
<?php

namespace App\Http\Controllers\Learner;

use App\Enums\AttemptStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Badge;
use App\Models\Profile;
use App\Models\QuizAttempt;
use App\Models\UserBadge;
use App\Models\XpTransaction;
use App\Services\GamificationService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function __construct(private GamificationService $gamificationService)
    {
    }

    public function index(Request $request): Response
    {
        $user = $request->user();
        $profile = $user->profile;
        $totalXp = $this->gamificationService->totalXp($profile);
        $levelInfo = $this->gamificationService->calculateLevelInfo($totalXp);

        $awardedBadges = UserBadge::where('user_id', $profile->id)
            ->get()
            ->keyBy('badge_id');

        $badges = Badge::all()->map(function (Badge $badge) use ($awardedBadges) {
            $userBadge = $awardedBadges->get($badge->id);

            return [
                'id' => $badge->id,
                'code' => $badge->code,
                'name' => $badge->name,
                'description' => $badge->description,
                'icon' => $badge->icon,
                'earned' => $userBadge !== null,
                'awarded_at' => $userBadge?->awarded_at?->toDateTimeString(),
            ];
        })->values();

        $quizHistory = QuizAttempt::with('quiz.unit:id,title,order_number')
            ->where('user_id', $profile->id)
            ->where('status', '!=', AttemptStatus::InProgress)
            ->orderByDesc('completed_at')
            ->limit(20)
            ->get()
            ->map(fn (QuizAttempt $attempt) => [
                'id' => $attempt->id,
                'quiz_title' => $attempt->quiz?->title,
                'unit_order' => $attempt->quiz?->unit?->order_number,
                'attempt_number' => $attempt->attempt_number,
                'score' => $attempt->score,
                'status' => $attempt->status->value,
                'completed_at' => $attempt->completed_at?->toDateTimeString(),
            ])->values();

        $xpHistory = XpTransaction::where('user_id', $profile->id)
            ->orderByDesc('created_at')
            ->limit(30)
            ->get()
            ->map(fn (XpTransaction $tx) => [
                'id' => $tx->id,
                'activity_type' => $tx->activity_type->value,
                'xp_amount' => $tx->xp_amount,
                'created_at' => $tx->created_at?->toDateTimeString(),
            ])->values();

        $rankings = Profile::withSum('xpTransactions as total_xp', 'xp_amount')
            ->where('role', UserRole::Learner)
            ->where('is_active', true)
            ->get()
            ->sort(function (Profile $a, Profile $b) {
                $xpA = (int) ($a->total_xp ?? 0);
                $xpB = (int) ($b->total_xp ?? 0);
                if ($xpA !== $xpB) {
                    return $xpB <=> $xpA;
                }

                return strcmp($a->full_name, $b->full_name);
            })
            ->values()
            ->map(function (Profile $learnerProfile, int $index) use ($profile) {
                $learnerXp = (int) ($learnerProfile->total_xp ?? 0);
                $learnerLevel = $this->gamificationService->calculateLevelInfo($learnerXp);

                return [
                    'rank' => $index + 1,
                    'user_id' => $learnerProfile->id,
                    'full_name' => $learnerProfile->full_name,
                    'total_xp' => $learnerXp,
                    'level' => $learnerLevel['level'],
                    'level_title' => $learnerLevel['title'],
                    'is_current_user' => $learnerProfile->id === $profile->id,
                ];
            })
            ->values();

        return Inertia::render('Learner/Profile', [
            'profile' => [
                'id' => $profile->id,
                'full_name' => $profile->full_name,
                'email' => $user->email,
                'role' => $profile->role->value,
            ],
            'level_info' => $levelInfo,
            'badges' => $badges,
            'quiz_history' => $quizHistory,
            'xp_history' => $xpHistory,
            'leaderboard' => $rankings->take(5)->values(),
            'current_user_rank' => $rankings->firstWhere('is_current_user', true),
        ]);
    }
}
```

**Penjelasan Kode — `app/Http/Controllers/Learner/ProfileController.php`**
- **Fungsi & Tujuan:** Mengumpulkan data profil, tingkat & total XP, status 5 lencana, riwayat kuis & XP, serta Papan Skor Top 5 + peringkat pengguna aktif untuk halaman `Learner/Profile`.
- **Penjelasan Kode:**
  - Menghitung `$totalXp` dan `$levelInfo` melalui `GamificationService`.
  - Menyusun peringkat seluruh Pelajar aktif (`role = learner`, `is_active = true`) berdasarkan `total_xp` tertinggi lalu abjad `full_name`, membatasi `leaderboard` ke Top 5 (`take(5)`), dan mengirim posisi pengguna aktif di `current_user_rank`.
- **Breakdown Query & Skema/Transaksi:**
  - `Profile::withSum('xpTransactions as total_xp', 'xp_amount')->where('role', UserRole::Learner)->where('is_active', true)->get()`: Menghitung total XP tiap Pelajar aktif dalam satu agregasi subquery SQL.
  - `QuizAttempt::with('quiz.unit:...')->limit(20)` dan `XpTransaction::where(...)->limit(30)`: Membatasi ukuran payload riwayat.

2. Buka `app/Http/Controllers/Learner/LearningPathController.php` `[UBAH]`, ganti impor sementara `XpTransaction` dengan `GamificationService`, suntikkan di constructor, dan ganti perhitungan level Tier 1 statis dari Modul 02 dengan `GamificationService::totalXp()` serta `calculateLevelInfo()`:

```php
use App\Models\QuizAttempt;
use App\Models\Unit;
// - HAPUS use App\Models\XpTransaction; dan + TAMBAHKAN import GamificationService
use App\Services\AccessControlService;
use App\Services\GamificationService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LearningPathController extends Controller
{
    public function __construct(
        private AccessControlService $accessControlService,
        // + TAMBAHKAN injeksi GamificationService
        private GamificationService $gamificationService,
    ) {
    }
```

**Penjelasan Kode — `app/Http/Controllers/Learner/LearningPathController.php` (Injeksi `GamificationService`)**
- **Fungsi & Tujuan:** Menggantikan perhitungan XP & level sementara v1 (Modul 02) dengan layanan terpusat `GamificationService`.
- **Penjelasan Kode:** Menghapus impor `XpTransaction` yang tidak lagi diperlukan dan menyuntikkan `GamificationService` di constructor.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query pada constructor.

```php
        })->values();

        // ~ UBAH pakai GamificationService untuk menghitung total_xp dan 5 tier level dinamis
        $totalXp = $this->gamificationService->totalXp($profile);

        return Inertia::render('Learner/LearningPath', [
            'units' => $unitsPayload,
            'summary' => [
                'total_xp' => $totalXp,
                'level' => $this->gamificationService->calculateLevelInfo($totalXp),
                'completed_lessons' => $completedPublishedLessons,
                'total_lessons' => $totalPublishedLessons,
            ],
        ]);
    }
}
```

**Penjelasan Kode — `app/Http/Controllers/Learner/LearningPathController.php` (Payload `summary` Level & XP)**
- **Fungsi & Tujuan:** Mengirimkan `total_xp` dan objek `level` dinamis (5 tingkatan) ke kartu Tingkat & XP pada `LearningPath.jsx`.
- **Penjelasan Kode:** Memanggil `totalXp($profile)` sekali lalu meneruskannya ke `calculateLevelInfo($totalXp)`.
- **Breakdown Query & Skema/Transaksi:** `totalXp($profile)` mengeksekusi satu query `SUM(xp_amount)` pada `xp_transactions`.

3. Buka `app/Http/Middleware/HandleInertiaRequests.php` `[UBAH]`, pastikan properti `'total_xp'` pada shared props `auth.user` selalu menghitung total XP langsung dari `XpTransaction` (sudah disiapkan sejak Modul 01; verifikasi keberadaannya agar *pill* XP di `AppLayout.jsx` otomatis terbarui setiap kali menyelesaikan pelajaran, remedial, maupun kuis):

```php
                'user' => $user && $profile ? [
                    'id' => $user->id,
                    'username' => $user->username,
                    'email' => $user->email,
                    'full_name' => $profile->full_name,
                    'role' => $profile->role->value,
                    'is_active' => $profile->is_active,
                    // ~ PASTIKAN total_xp selalu dikirim pada shared props auth.user
                    'total_xp' => (int) XpTransaction::where('user_id', $profile->id)->sum('xp_amount'),
                ] : null,
```

**Penjelasan Kode — `app/Http/Middleware/HandleInertiaRequests.php` (`total_xp`)**
- **Fungsi & Tujuan:** Memastikan `auth.user.total_xp` selalu mencerminkan total saldo XP terbaru di setiap respons Inertia.
- **Penjelasan Kode:** Hasil agregasi di-cast ke `(int)` agar bernilai `0` bila belum ada transaksi XP.
- **Breakdown Query & Skema/Transaksi:** Menjalankan `SUM(xp_amount)` pada `xp_transactions` untuk `user_id = $profile->id`.

4. Buka `routes/web.php` `[UBAH → INTEGRASI BACKEND]`, hapus impor sementara `Inertia\Inertia` dari Bagian A, impor `ProfileController`, lalu ganti route mock `/profil` dengan `ProfileController@index` beserta pengalihan `/papan-skor` $\rightarrow$ `/learner/profil`:

```php
use App\Http\Controllers\Learner\DictionaryController;
use App\Http\Controllers\Learner\LearningPathController;
use App\Http\Controllers\Learner\LessonController;
// + TAMBAHKAN import ProfileController (dan hapus use Inertia\Inertia sementara dari Bagian A)
use App\Http\Controllers\Learner\ProfileController;
use App\Http\Controllers\Learner\QuizController as LearnerQuizController;
```

**Penjelasan Kode — `routes/web.php` (Impor `ProfileController`)**
- **Fungsi & Tujuan:** Mengimpor `Learner\ProfileController` ke berkas rute web utama.
- **Penjelasan Kode:** Ditempatkan alfabetis di kelompok `App\Http\Controllers\Learner\*`.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query pada blok impor.

```php
    Route::get('/kamus', [DictionaryController::class, 'index'])->name('dictionary');
    // ~ UBAH -> INTEGRASI BACKEND: ganti route mock /profil dengan ProfileController & tambahkan redirect /papan-skor
    Route::redirect('/papan-skor', '/learner/profil')->name('leaderboard');
    Route::get('/profil', [ProfileController::class, 'index'])->name('profile');
});
```

**Penjelasan Kode — `routes/web.php` (`[UBAH → INTEGRASI BACKEND]` Rute Profil & Papan Skor)**
- **Fungsi & Tujuan:** Membuka endpoint nyata `learner.profile` (`/learner/profil`) dan menjaga kompatibilitas URL `/learner/papan-skor` lewat `Route::redirect` ke `/learner/profil`.
- **Penjelasan Kode:** Seluruh rute tetap berada di dalam grup middleware `['auth', 'role:learner']`.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query pada definisi rute; proteksi akses ditegakkan oleh `EnsureUserHasRole`.

---

#### Task 6.5: Membangun `GamificationService` `[BARU]` & Integrasi ke `LearningService` dan `QuizService` `[UBAH]`

1. Buat berkas `app/Services/GamificationService.php` `[BARU]` secara utuh:

```php
<?php

namespace App\Services;

use App\Enums\AttemptStatus;
use App\Enums\RemedialStatus;
use App\Enums\XpActivityType;
use App\Models\Badge;
use App\Models\LearnerLessonProgress;
use App\Models\Profile;
use App\Models\QuizAttempt;
use App\Models\RemedialAssignment;
use App\Models\Unit;
use App\Models\UserBadge;
use App\Models\XpTransaction;
use Illuminate\Support\Facades\DB;

class GamificationService
{
    public const XP_LESSON = 10;
    public const XP_REMEDIAL = 5;
    public const XP_QUIZ = 25;

    private const LEVEL_TIERS = [
        ['level' => 1, 'title' => 'Pemula Pasan', 'min_xp' => 0, 'next_xp' => 50],
        ['level' => 2, 'title' => 'Penjelajah Kata', 'min_xp' => 50, 'next_xp' => 125],
        ['level' => 3, 'title' => 'Perangkai Kalimat', 'min_xp' => 125, 'next_xp' => 225],
        ['level' => 4, 'title' => 'Penutur Muda', 'min_xp' => 225, 'next_xp' => 350],
        ['level' => 5, 'title' => 'Penjaga Warisan', 'min_xp' => 350, 'next_xp' => null],
    ];

    public function awardXpOnce(Profile $profile, XpActivityType $activityType, string $referenceId, int $xpAmount): int
    {
        return DB::transaction(function () use ($profile, $activityType, $referenceId, $xpAmount) {
            $existing = XpTransaction::where('user_id', $profile->id)
                ->where('activity_type', $activityType)
                ->where('reference_id', $referenceId)
                ->first();

            if ($existing) {
                return 0;
            }

            XpTransaction::create([
                'user_id' => $profile->id,
                'activity_type' => $activityType,
                'reference_id' => $referenceId,
                'xp_amount' => $xpAmount,
                'created_at' => now(),
            ]);

            return $xpAmount;
        });
    }

    public function totalXp(Profile $profile): int
    {
        return (int) XpTransaction::where('user_id', $profile->id)->sum('xp_amount');
    }

    public function calculateLevelInfo(int $totalXp): array
    {
        $activeTier = self::LEVEL_TIERS[0];

        foreach (self::LEVEL_TIERS as $tier) {
            if ($totalXp >= $tier['min_xp']) {
                $activeTier = $tier;
            }
        }

        $nextXp = $activeTier['next_xp'];
        $progressPercent = 100;

        if ($nextXp !== null && $nextXp > $activeTier['min_xp']) {
            $span = $nextXp - $activeTier['min_xp'];
            $gained = $totalXp - $activeTier['min_xp'];
            $progressPercent = min(100, max(0, (int) round(($gained / $span) * 100)));
        }

        return [
            'level' => $activeTier['level'],
            'title' => $activeTier['title'],
            'total_xp' => $totalXp,
            'current_min_xp' => $activeTier['min_xp'],
            'next_level_xp' => $nextXp,
            'progress_percent' => $progressPercent,
        ];
    }

    public function checkAndAwardBadges(Profile $profile): array
    {
        $completedLessonsCount = LearnerLessonProgress::where('user_id', $profile->id)
            ->where('status', 'completed')
            ->count();

        $passedQuizIds = QuizAttempt::where('user_id', $profile->id)
            ->where('status', AttemptStatus::Passed)
            ->pluck('quiz_id')
            ->unique();

        $unit1QuizId = Unit::where('order_number', 1)->first()?->quiz?->id;
        $totalUnits = Unit::count();
        $completedRemedialsCount = RemedialAssignment::where('user_id', $profile->id)
            ->where('status', RemedialStatus::Completed)
            ->count();
        $totalXp = $this->totalXp($profile);

        $eligibleCodes = [];
        if ($completedLessonsCount >= 1) {
            $eligibleCodes[] = 'first_lesson';
        }
        if ($unit1QuizId && $passedQuizIds->contains($unit1QuizId)) {
            $eligibleCodes[] = 'first_unit';
        }
        if ($completedRemedialsCount >= 1) {
            $eligibleCodes[] = 'comeback_learner';
        }
        if ($totalXp >= 100) {
            $eligibleCodes[] = 'xp_collector_100';
        }
        if ($totalUnits > 0 && $passedQuizIds->count() >= $totalUnits) {
            $eligibleCodes[] = 'curriculum_master';
        }

        if (empty($eligibleCodes)) {
            return [];
        }

        $awarded = [];
        $badges = Badge::whereIn('code', $eligibleCodes)->get();

        foreach ($badges as $badge) {
            $exists = UserBadge::where('user_id', $profile->id)
                ->where('badge_id', $badge->id)
                ->exists();

            if (! $exists) {
                UserBadge::create([
                    'user_id' => $profile->id,
                    'badge_id' => $badge->id,
                    'awarded_at' => now(),
                ]);

                $awarded[] = [
                    'code' => $badge->code,
                    'name' => $badge->name,
                    'description' => $badge->description,
                    'icon' => $badge->icon,
                ];
            }
        }

        return $awarded;
    }
}
```

**Penjelasan Kode — `app/Services/GamificationService.php`**
- **Fungsi & Tujuan:** Mengelola pencatatan XP anti-duplikasi (`+10` pelajaran, `+5` remedial, `+25` kuis), pemetaan 5 tingkatan level, dan pemberian 5 lencana pencapaian secara idempoten di sisi server.
- **Penjelasan Kode:**
  - `awardXpOnce()` mengembalikan `0` apabila transaksi `(user_id, activity_type, reference_id)` sudah ada, atau menyisipkan baris baru dan mengembalikan `$xpAmount`.
  - `calculateLevelInfo()` menentukan tier tertinggi yang memenuhi `min_xp` (`Pemula Pasan` `0+`, `Penjelajah Kata` `50+`, `Perangkai Kalimat` `125+`, `Penutur Muda` `225+`, `Penjaga Warisan` `350+`) dan menghitung `progress_percent`.
  - `checkAndAwardBadges()` mengevaluasi seluruh 5 kondisi lencana (termasuk `comeback_learner` dari `RemedialAssignment::where(...)->where('status', RemedialStatus::Completed)->count()`) dan hanya menyisipkan baris baru di `user_badges` bila belum dimiliki.
- **Breakdown Query & Skema/Transaksi:**
  - `DB::transaction()` pada `awardXpOnce()` membungkus lookup duplikasi dan `XpTransaction::create([...])` yang diperkuat unique index database.
  - `totalXp()` mengeksekusi `SUM(xp_amount)` pada `xp_transactions`.

2. Buka `app/Services/LearningService.php` `[UBAH]` (v3), tambahkan impor `XpActivityType`, suntikkan `GamificationService`, dan tambahkan pemberian `+10 XP` (reguler), `+5 XP` (remedial), serta evaluasi lencana di `finishAttempt()`:

```php
use App\Enums\ActivityType;
use App\Enums\AttemptStatus;
use App\Enums\RemedialStatus;
// + TAMBAHKAN import enum XpActivityType
use App\Enums\XpActivityType;
use App\Models\LearnerLessonProgress;
```

**Penjelasan Kode — `app/Services/LearningService.php` (Impor `XpActivityType`)**
- **Fungsi & Tujuan:** Mengimpor `XpActivityType` agar `LearningService` dapat mencatat jenis `XpActivityType::Lesson` dan `XpActivityType::Remedial`.
- **Penjelasan Kode:** Ditambahkan di blok `use App\Enums\*`.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query pada blok impor.

```php
class LearningService
{
    public function __construct(
        private ScoringService $scoringService,
        // + TAMBAHKAN injeksi GamificationService
        private GamificationService $gamificationService,
    ) {
    }
```

**Penjelasan Kode — `app/Services/LearningService.php` (Injeksi `GamificationService`)**
- **Fungsi & Tujuan:** Menyuntikkan `GamificationService` ke `LearningService` melalui constructor.
- **Penjelasan Kode:** Menambahkan `private GamificationService $gamificationService` setelah `ScoringService`.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query pada constructor.

```php
            $xpAwarded = 0;

            if ($passed && $attempt->attempt_type === 'regular') {
                $existingProgress = LearnerLessonProgress::where('user_id', $profile->id)
                    ->where('lesson_id', $lesson->id)
                    ->first();

                $bestScore = $existingProgress
                    ? max((float) ($existingProgress->best_score ?? 0), $score)
                    : $score;

                LearnerLessonProgress::updateOrCreate(
                    [
                        'user_id' => $profile->id,
                        'lesson_id' => $lesson->id,
                    ],
                    [
                        'completed_content_version' => $lesson->content_version,
                        'best_score' => $bestScore,
                        'status' => 'completed',
                        'completed_at' => $existingProgress?->completed_at ?? now(),
                    ]
                );

                // + TAMBAHKAN pemberian +10 XP pelajaran reguler satu kali
                $xpAwarded = $this->gamificationService->awardXpOnce(
                    $profile,
                    XpActivityType::Lesson,
                    $lesson->id,
                    GamificationService::XP_LESSON
                );
            }

            if ($passed && $attempt->attempt_type === 'remedial' && $attempt->remedial_assignment_id) {
                RemedialAssignment::where('id', $attempt->remedial_assignment_id)->update([
                    'status' => RemedialStatus::Completed,
                    'completed_at' => now(),
                ]);

                // + TAMBAHKAN pemberian +5 XP remedial satu kali per pelajaran
                $xpAwarded = $this->gamificationService->awardXpOnce(
                    $profile,
                    XpActivityType::Remedial,
                    $lesson->id,
                    GamificationService::XP_REMEDIAL
                );
            }

            // ~ UBAH evaluasi lencana baru dan teruskan $xpAwarded ke respons
            $newBadges = $passed ? $this->gamificationService->checkAndAwardBadges($profile) : [];

            $reviewItems = $allQuestions->map(function (LessonQuestion $q) use ($responses) {
                $resp = $responses->get($q->id);
                return [
                    'question_id' => $q->id,
                    'question_text' => $q->question_text,
                    'is_correct' => (bool) ($resp?->is_correct ?? false),
                    'earned_points' => (float) ($resp?->earned_points ?? 0),
                    'max_points' => (float) $q->points,
                    'explanation' => $q->explanation,
                ];
            })->values();

            return [
                'score' => $score,
                'status' => $status->value,
                // ~ UBAH kirim nilai $xpAwarded aktual
                'xp_awarded' => $xpAwarded,
                'new_badges' => $newBadges,
                'review_items' => $reviewItems,
            ];
```

**Penjelasan Kode — `app/Services/LearningService.php` (`+10 XP` Reguler, `+5 XP` Remedial, & Lencana)**
- **Fungsi & Tujuan:** Memastikan pemberian `+10 XP` reguler, `+5 XP` remedial, dan evaluasi lencana (`first_lesson`, `comeback_learner`, `xp_collector_100`) berjalan atomik di dalam `DB::transaction()` milik `finishAttempt()`.
- **Penjelasan Kode:** Kedua panggilan `awardXpOnce()` memakai `$lesson->id` sebagai `reference_id` dengan `activity_type` berbeda (`XpActivityType::Lesson` vs `XpActivityType::Remedial`) sehingga Pelajar tetap mendapat `+5 XP` saat menyelesaikan remedial pelajaran yang sebelumnya sudah pernah memberi `+10 XP` di mode reguler, namun tidak pernah mendapat XP ganda pada tipe aktivitas yang sama.
- **Breakdown Query & Skema/Transaksi:** Seluruh pembaruan `lesson_attempts`, `learner_lesson_progress` / `remedial_assignments`, `xp_transactions`, dan `user_badges` terikat satu transaksi atomik.

3. Buka `app/Services/QuizService.php` `[UBAH]` (v3), tambahkan impor `XpActivityType`, suntikkan `GamificationService`, dan panggil `awardXpOnce()` + `checkAndAwardBadges()` pada cabang `if ($passed)` di `submitAttempt()`:

```php
use App\Enums\AttemptStatus;
// + TAMBAHKAN import enum XpActivityType
use App\Enums\XpActivityType;
use App\Models\Profile;
```

**Penjelasan Kode — `app/Services/QuizService.php` (Impor `XpActivityType`)**
- **Fungsi & Tujuan:** Mengimpor `XpActivityType` agar `QuizService` dapat mencatat `XpActivityType::Quiz`.
- **Penjelasan Kode:** Ditambahkan di blok `use App\Enums\*` tepat di bawah `AttemptStatus`.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query pada blok impor.

```php
class QuizService
{
    public function __construct(
        private AccessControlService $accessControlService,
        private ScoringService $scoringService,
        private RecommendationService $recommendationService,
        // + TAMBAHKAN injeksi GamificationService
        private GamificationService $gamificationService,
    ) {
    }
```

**Penjelasan Kode — `app/Services/QuizService.php` (Injeksi `GamificationService`)**
- **Fungsi & Tujuan:** Menyuntikkan `GamificationService` ke `QuizService` bersama tiga kolaborator lainnya.
- **Penjelasan Kode:** Menambahkan `private GamificationService $gamificationService` di akhir constructor.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query pada constructor.

```php
                    $unlockedNextUnit = [
                        'id' => $nextUnit->id,
                        'title' => $nextUnit->title,
                        'order_number' => $nextUnit->order_number,
                    ];
                }

                // + TAMBAHKAN pemberian +25 XP Kuis Bagian dan evaluasi lencana baru
                $xpAwarded = $this->gamificationService->awardXpOnce(
                    $profile,
                    XpActivityType::Quiz,
                    $quiz->id,
                    GamificationService::XP_QUIZ
                );
                $newBadges = $this->gamificationService->checkAndAwardBadges($profile);
            } else {
```

**Penjelasan Kode — `app/Services/QuizService.php` (`+25 XP` Kuis & Lencana)**
- **Fungsi & Tujuan:** Memberikan hadiah `+25 XP` satu kali saat Pelajar lulus Kuis Bagian dan memeriksa pencapaian lencana baru (`first_unit`, `xp_collector_100`, `curriculum_master`).
- **Penjelasan Kode:** Dipanggil di dalam cabang `if ($passed)` tepat setelah `UnitUnlock::firstOrCreate(...)`.
- **Breakdown Query & Skema/Transaksi:** Berjalan di dalam `DB::transaction()` milik `submitAttempt()`.

Periksa sintaks ketiga service:

```powershell
php -l app/Services/GamificationService.php
php -l app/Services/LearningService.php
php -l app/Services/QuizService.php
```

**Penjelasan Kode — Checkpoint Verifikasi Task 6.5**
- **Fungsi & Tujuan:** Memastikan `GamificationService`, `LearningService`, dan `QuizService` bebas dari galat sintaks PHP sebelum controller dan rute disambungkan.
- **Penjelasan Kode:** `php -l` memeriksa parse tree masing-masing file service.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query dijalankan saat linting.

---

## Bagian C (Verifikasi Akhir): Unit Test, Feature Test & Uji Browser End-to-End

### Tujuan dan Konsep

Pada bagian penutup Increment 2 ini kita memverifikasi seluruh mekanisme gamifikasi, profil, papan skor, dan integrasi XP lintas modul:
1. **`tests/Unit/GamificationServiceTest.php` `[BARU]`:** Menguji `awardXpOnce()` anti-duplikasi, idempotensi `checkAndAwardBadges()`, dan `calculateLevelInfo()`.
2. **`tests/Feature/GamificationAndLearnerPagesTest.php` `[BARU]`:** Menguji isolasi kamus `published`, pengalihan `/learner/papan-skor` $\rightarrow$ `/learner/profil`, akurasi total XP & 5 lencana di `Learner/Profile`, serta pembatasan Papan Skor Top 5 sambil menampilkan `current_user_rank` untuk peringkat $> 5$.
3. **Pembaruan Asersi XP di `QuizAndRemedialTest.php` & `LessonLearningAndSecurityTest.php` `[UBAH]`:** Melengkapi kedua feature test terdahulu dengan verifikasi `+10 XP` pelajaran reguler (`+0 XP` ulang), `+5 XP` per remedial, dan `+25 XP` kuis (total `40 XP` pada siklus kuis-remedial-retake).

### Langkah dan Kode Lengkap (Bagian C)

1. Buat unit test `tests/Unit/GamificationServiceTest.php` `[BARU]`:

```php
<?php

use App\Enums\UserRole;
use App\Enums\XpActivityType;
use App\Models\LearnerLessonProgress;
use App\Models\Lesson;
use App\Models\Profile;
use App\Models\User;
use App\Services\GamificationService;
use Database\Seeders\BadgeSeeder;
use Database\Seeders\InitialCurriculumSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(Tests\TestCase::class, RefreshDatabase::class);

test('gamification service prevents duplicate xp and awards badges idempotently', function () {
    $this->seed([BadgeSeeder::class, InitialCurriculumSeeder::class]);

    $user = User::create(['email' => 'xp@example.com', 'password' => Hash::make('password123')]);
    $profile = Profile::create(['id' => $user->id, 'full_name' => 'XP Tester', 'role' => UserRole::Learner, 'is_active' => true]);

    $lesson = Lesson::firstOrFail();
    $service = new GamificationService();

    expect($service->awardXpOnce($profile, XpActivityType::Lesson, $lesson->id, 10))->toBe(10);
    expect($service->awardXpOnce($profile, XpActivityType::Lesson, $lesson->id, 10))->toBe(0);
    expect($service->totalXp($profile))->toBe(10);

    LearnerLessonProgress::create([
        'user_id' => $profile->id,
        'lesson_id' => $lesson->id,
        'completed_content_version' => 1,
        'best_score' => 90,
        'status' => 'completed',
        'completed_at' => now(),
    ]);

    $firstBadges = $service->checkAndAwardBadges($profile);
    expect(collect($firstBadges)->pluck('code'))->toContain('first_lesson');

    $secondBadges = $service->checkAndAwardBadges($profile);
    expect($secondBadges)->toBeEmpty();

    $levelInfo = $service->calculateLevelInfo(130);
    expect($levelInfo['level'])->toBe(3);
});
```

**Penjelasan Kode — `tests/Unit/GamificationServiceTest.php`**
- **Fungsi & Tujuan:** Menguji anti-duplikasi XP, idempotensi pemberian lencana, dan kalkulasi tingkat level pada `GamificationService`.
- **Penjelasan Kode:** Memanggil `awardXpOnce()` dua kali untuk `$lesson->id` yang sama (`10`, lalu `0`, total tetap `10`), memverifikasi `checkAndAwardBadges()` hanya mengembalikan `first_lesson` pada pemanggilan pertama, dan memastikan `calculateLevelInfo(130)` mengembalikan `level = 3`.
- **Breakdown Query & Skema/Transaksi:** Menguji query dan transaksi pada `xp_transactions`, `badges`, `user_badges`, dan `learner_lesson_progress` di SQLite `:memory:`.

2. Buat feature test `tests/Feature/GamificationAndLearnerPagesTest.php` `[BARU]`:

```php
<?php

use App\Enums\ContentStatus;
use App\Enums\UserRole;
use App\Enums\XpActivityType;
use App\Models\Profile;
use App\Models\Unit;
use App\Models\User;
use App\Models\Vocabulary;
use App\Models\XpTransaction;
use Database\Seeders\BadgeSeeder;
use Database\Seeders\InitialCurriculumSeeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;

test('dictionary only exposes published vocabularies to learner and leaderboard/profile render xp accurately', function () {
    $this->seed([InitialCurriculumSeeder::class, BadgeSeeder::class]);

    $unit1 = Unit::where('order_number', 1)->firstOrFail();

    Vocabulary::create([
        'unit_id' => $unit1->id,
        'pasan_word' => 'KataTervalidasi',
        'indonesian_meaning' => 'Arti tervalidasi',
        'validation_status' => ContentStatus::Published,
    ]);
    Vocabulary::create([
        'unit_id' => $unit1->id,
        'pasan_word' => 'KataDrafRahasia',
        'indonesian_meaning' => 'Belum tervalidasi',
        'validation_status' => ContentStatus::Draft,
    ]);

    $user1 = User::create(['email' => 'top@example.com', 'password' => Hash::make('password123')]);
    Profile::create(['id' => $user1->id, 'full_name' => 'Juara Satu', 'role' => UserRole::Learner, 'is_active' => true]);
    XpTransaction::create([
        'user_id' => $user1->id,
        'activity_type' => XpActivityType::Quiz,
        'reference_id' => Str::uuid()->toString(),
        'xp_amount' => 25,
        'created_at' => now(),
    ]);

    $user2 = User::create(['email' => 'me@example.com', 'password' => Hash::make('password123')]);
    Profile::create(['id' => $user2->id, 'full_name' => 'Saya Belajar', 'role' => UserRole::Learner, 'is_active' => true]);
    XpTransaction::create([
        'user_id' => $user2->id,
        'activity_type' => XpActivityType::Lesson,
        'reference_id' => Str::uuid()->toString(),
        'xp_amount' => 10,
        'created_at' => now(),
    ]);

    $this->actingAs($user2);

    $this->get('/learner/kamus')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Learner/Dictionary')
        ->has('vocabularies', 1)
        ->where('vocabularies.0.pasan_word', 'KataTervalidasi')
    );

    $this->get('/learner/papan-skor')->assertRedirect('/learner/profil');

    $this->get('/learner/profil')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Learner/Profile')
        ->where('level_info.total_xp', 10)
        ->has('badges', 5)
        ->has('leaderboard', 2)
        ->where('leaderboard.0.full_name', 'Juara Satu')
        ->where('leaderboard.1.is_current_user', true)
        ->where('current_user_rank.rank', 2)
    );
});

test('profile leaderboard is capped at top 5 while exposing current user rank outside top 5', function () {
    $this->seed([InitialCurriculumSeeder::class, BadgeSeeder::class]);

    $learners = [];
    for ($i = 1; $i <= 7; $i++) {
        $user = User::create([
            'email' => "learner{$i}@example.com",
            'password' => Hash::make('password123'),
        ]);
        Profile::create([
            'id' => $user->id,
            'full_name' => "Learner {$i}",
            'role' => UserRole::Learner,
            'is_active' => true,
        ]);
        XpTransaction::create([
            'user_id' => $user->id,
            'activity_type' => XpActivityType::Lesson,
            'reference_id' => Str::uuid()->toString(),
            'xp_amount' => (8 - $i) * 10,
            'created_at' => now(),
        ]);
        $learners[$i] = $user;
    }

    $this->actingAs($learners[7]);

    $this->get('/learner/profil')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Learner/Profile')
        ->has('leaderboard', 5)
        ->where('leaderboard.0.full_name', 'Learner 1')
        ->where('leaderboard.4.full_name', 'Learner 5')
        ->where('current_user_rank.rank', 7)
        ->where('current_user_rank.total_xp', 10)
    );
});
```

**Penjelasan Kode — `tests/Feature/GamificationAndLearnerPagesTest.php`**
- **Fungsi & Tujuan:** Menguji isolasi kosakata `published` pada `/learner/kamus`, redirect `/learner/papan-skor` $\rightarrow$ `/learner/profil`, akurasi props `Learner/Profile` (total XP, 5 lencana, urutan leaderboard), serta pembatasan Papan Skor Top 5 sambil tetap mengirim `current_user_rank` ketika peringkat pengguna $> 5$.
- **Penjelasan Kode:** Tes pertama memverifikasi urutan skor `25 XP` vs `10 XP`; tes kedua membuat 7 Pelajar aktif (`70..10 XP`) lalu memastikan `leaderboard` berisi tepat 5 entri sementara `current_user_rank.rank` bernilai `7`.
- **Breakdown Query & Skema/Transaksi:** Menguji langsung query `Profile::withSum('xpTransactions as total_xp', 'xp_amount')` pada `ProfileController` dan isolasi `Vocabulary::dictionary()`.

3. Buka `tests/Feature/QuizAndRemedialTest.php` `[UBAH]`, tambahkan impor `XpTransaction` serta asersi `+5 XP` per remedial, `+25 XP` kuis lulus, dan total `40 XP`:

```php
use App\Models\Unit;
use App\Models\UnitQuiz;
use App\Models\UnitUnlock;
use App\Models\User;
// + TAMBAHKAN import model XpTransaction
use App\Models\XpTransaction;
use Database\Seeders\BadgeSeeder;
use Database\Seeders\InitialCurriculumSeeder;
```

**Penjelasan Kode — `tests/Feature/QuizAndRemedialTest.php` (Impor `XpTransaction`)**
- **Fungsi & Tujuan:** Mengimpor model `XpTransaction` agar feature test dapat mengaudit total saldo XP pengguna setelah menyelesaikan remedial dan kuis.
- **Penjelasan Kode:** Menambahkan `use App\Models\XpTransaction;` pada blok impor atas.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query pada blok impor.

```php
        $this->post("/learner/lessons/{$remedial->lesson_id}/finish", [
            'attempt_id' => $remAttempt->id,
        // ~ UBAH verifikasi setiap remedial memberi +5 XP
        ])->assertSessionHas('lesson_result', fn ($res) => $res['status'] === 'passed' && $res['xp_awarded'] === 5);

        expect($remedial->fresh()->status)->toBe(RemedialStatus::Completed);
        expect(LearnerLessonProgress::where('user_id', $user->id)->where('lesson_id', $remedial->lesson_id)->first()->best_score)->toBe(100.0);
    }

    // Quiz retake unlocked & pass unlocks Unit 2 + 25 XP
    $this->get("/learner/quizzes/{$unit1->id}")->assertOk();
    $attempt2 = QuizAttempt::orderByDesc('attempt_number')->firstOrFail();

    $correctResponses = $quizQuestions->map(fn ($qq) => [
        'question_id' => $qq->id,
        'response_data' => ['selected_option' => 'A'],
    ])->toArray();

    $this->post("/learner/quizzes/{$unit1->id}/submit", [
        'attempt_id' => $attempt2->id,
        'responses' => $correctResponses,
    // ~ UBAH verifikasi lulus kuis memberi +25 XP
    ])->assertSessionHas('quiz_result', fn ($res) => $res['status'] === 'passed' && $res['xp_awarded'] === 25);

    expect(UnitUnlock::where('user_id', $user->id)->where('unit_id', $unit2->id)->exists())->toBeTrue();
    // + TAMBAHKAN asersi total saldo XP = 40 (3 * 5 remedial + 25 quiz)
    expect(XpTransaction::where('user_id', $user->id)->sum('xp_amount'))->toBe(40); // 3*5 remedial + 25 quiz
});
```

**Penjelasan Kode — `tests/Feature/QuizAndRemedialTest.php` (Asersi `+5 XP` Remedial & `+25 XP` Kuis)**
- **Fungsi & Tujuan:** Membuktikan integrasi penuh gamifikasi pada siklus kuis gagal $\rightarrow$ 3 remedial $\rightarrow$ retake lulus: setiap remedial memberi `+5 XP`, lulus kuis memberi `+25 XP`, dan saldo akhir di `xp_transactions` tepat `40`.
- **Penjelasan Kode:** Memperbarui `assertSessionHas('lesson_result', ...)` dan `assertSessionHas('quiz_result', ...)` serta memverifikasi `XpTransaction::where('user_id', $user->id)->sum('xp_amount')`.
- **Breakdown Query & Skema/Transaksi:** Mengaudit langsung agregasi baris `xp_transactions` di akhir siklus.

4. Buka `tests/Feature/LessonLearningAndSecurityTest.php` `[UBAH]` (yang dibuat di Modul 03), tambahkan impor `XpTransaction` dan asersi anti-duplikasi `+10 XP` pelajaran reguler (`0 XP` saat gagal, `+10 XP` saat lulus pertama, `+0 XP` saat diulang):

```php
use App\Models\Unit;
use App\Models\User;
// + TAMBAHKAN import model XpTransaction
use App\Models\XpTransaction;
use Database\Seeders\BadgeSeeder;
use Database\Seeders\InitialCurriculumSeeder;
use Inertia\Testing\AssertableInertia as Assert;
```

**Penjelasan Kode — `tests/Feature/LessonLearningAndSecurityTest.php` (Impor `XpTransaction`)**
- **Fungsi & Tujuan:** Mengimpor model `XpTransaction` untuk memeriksa saldo XP hasil penyelesaian pelajaran reguler.
- **Penjelasan Kode:** Menambahkan `use App\Models\XpTransaction;` di blok impor atas.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query pada blok impor.

```php
    $this->post("/learner/lessons/{$lesson1->id}/finish", ['attempt_id' => $attemptId])
        // ~ UBAH tambahkan asersi xp_awarded === 0 saat gagal
        ->assertSessionHas('lesson_result', fn ($res) => $res['status'] === 'failed' && $res['xp_awarded'] === 0);

    // Attempt 2: pass (>= 75) -> +10 XP
    $this->get("/learner/lessons/{$lesson1->id}")->assertOk();
    $attempt2Id = LessonAttempt::orderByDesc('attempt_number')->firstOrFail()->id;
    $this->post("/learner/lessons/{$lesson1->id}/responses", [
        'attempt_id' => $attempt2Id,
        'question_id' => $question->id,
        'response_data' => ['selected_option' => 'B'],
    ]);
    $this->post("/learner/lessons/{$lesson1->id}/responses", [
        'attempt_id' => $attempt2Id,
        'question_id' => $wordOrderQuestion->id,
        'response_data' => ['ordered_words' => ['W2', 'W1']],
    ]);
    $this->post("/learner/lessons/{$lesson1->id}/finish", ['attempt_id' => $attempt2Id])
        // ~ UBAH tambahkan asersi xp_awarded === 10 saat lulus pertama
        ->assertSessionHas('lesson_result', fn ($res) => $res['status'] === 'passed' && $res['xp_awarded'] === 10);

    // + TAMBAHKAN Attempt 3: repeat pass -> +0 XP dan total saldo XP tetap 10
    $this->get("/learner/lessons/{$lesson1->id}")->assertOk();
    $attempt3Id = LessonAttempt::orderByDesc('attempt_number')->firstOrFail()->id;
    $this->post("/learner/lessons/{$lesson1->id}/responses", [
        'attempt_id' => $attempt3Id,
        'question_id' => $question->id,
        'response_data' => ['selected_option' => 'B'],
    ]);
    $this->post("/learner/lessons/{$lesson1->id}/responses", [
        'attempt_id' => $attempt3Id,
        'question_id' => $wordOrderQuestion->id,
        'response_data' => ['ordered_words' => ['W2', 'W1']],
    ]);
    $this->post("/learner/lessons/{$lesson1->id}/finish", ['attempt_id' => $attempt3Id])
        ->assertSessionHas('lesson_result', fn ($res) => $res['status'] === 'passed' && $res['xp_awarded'] === 0);

    expect(XpTransaction::where('user_id', $learner->id)->sum('xp_amount'))->toBe(10);
});
```

**Penjelasan Kode — `tests/Feature/LessonLearningAndSecurityTest.php` (Asersi `+10 XP` Anti-Duplikasi)**
- **Fungsi & Tujuan:** Menguji aturan domain anti-duplikasi XP pada pelajaran reguler (`0 XP` saat gagal, `+10 XP` saat lulus pertama, `+0 XP` saat lulus ulang).
- **Penjelasan Kode:** Memeriksa `xp_awarded` pada ketiga percobaan dan saldo akhir di `xp_transactions` tetap `10`.
- **Breakdown Query & Skema/Transaksi:** Mengaudit tabel `xp_transactions` setelah tiga percobaan selesai.

### Checkpoint Verifikasi Akhir Increment 2

Jalankan pemeriksaan sintaks, seluruh test suite Unit & Feature Increment 1–2, build Vite, dan server lokal:

```powershell
php -l app/Services/GamificationService.php
php -l app/Services/LearningService.php
php -l app/Services/QuizService.php
php -l app/Http/Controllers/Learner/ProfileController.php
php -l app/Http/Controllers/Learner/LearningPathController.php
php -l app/Http/Middleware/HandleInertiaRequests.php
php -l routes/web.php
php artisan test --filter=FoundationSmokeTest
php artisan test --filter=GamificationServiceTest
php artisan test --filter=RecommendationServiceTest
php artisan test --filter=SectionOneContentSeederTest
php artisan test --filter=LessonLearningAndSecurityTest
php artisan test --filter=QuizAndRemedialTest
php artisan test --filter=GamificationAndLearnerPagesTest
npm run build
php artisan serve
```

**Penjelasan Kode — Checkpoint Verifikasi Akhir Modul 06 (Penutup Increment 2)**
- **Fungsi & Tujuan:** Memvalidasi bahwa seluruh fitur Increment 2 (Kuis Unit, Rekomendasi Adaptif & Remedial, Gamifikasi XP/Level/Lencana, Profil Belajar, dan Papan Skor Top 5) lulus 100% di Pest 3 dan siap diuji langsung di browser.
- **Penjelasan Kode:** Tujuh perintah `php artisan test --filter=...` menguji seluruh lapisan Unit dan Feature di SQLite `:memory:`, sedangkan `npm run build` dan `php artisan serve` menyajikan aplikasi bersama MySQL lokal.
- **Breakdown Query & Skema/Transaksi:** Seluruh test suite berjalan di SQLite `:memory:` menggunakan skema lengkap dan seeder dari Modul 01.

**Uji XP & Papan Skor di Browser (`http://127.0.0.1:8000`):**
1. **Login sebagai Pelajar** dan cek *pill* XP di sidebar desktop / topbar mobile serta kartu **Tingkat & XP** di panel kanan `/learner`.
2. **Selesaikan Pelajaran Reguler & Remedial:** Amati kemunculan badge **`+10 XP`** saat lulus pelajaran reguler pertama kali (`+0 XP` saat diulang), **`+5 XP`** + lencana **`Pantang Menyerah`** saat lulus remedial pertama, dan **`+25 XP`** + lencana **`Penakluk Bagian Pertama`** saat lulus Kuis Bagian 1.
3. **Buka `/learner/profil` dan `/learner/papan-skor`:** Pastikan `/learner/papan-skor` otomatis mengarah ke `/learner/profil`, kartu Tingkat & progres XP terbarui, lencana yang diraih menyala dengan ikon `Award`, riwayat kuis & XP tercatat akurat, dan panel **Papan Skor Top 5** menampilkan peringkat peserta berdasarkan Total XP.

---

[Sebelumnya: Modul 05](./05-inc2b-rekomendasi-adaptif-dan-remedial.md) | [Daftar Isi](./00-peta-tutorial-dan-persiapan.md) | [Selanjutnya: Modul 07](./07-inc3a-panel-admin-kurikulum-dan-lesson-builder.md)
