[Sebelumnya: Modul 01](./01-inc1a-setup-auth-dan-rbac.md) | [Daftar Isi](./00-peta-tutorial-dan-persiapan.md) | [Selanjutnya: Modul 03](./03-inc1c-pelajaran-dan-latihan-interaktif.md)

# Modul 02 (Increment 1B): Halaman Jalur Belajar & Kamus Digital Learner

Pada Modul 01, seluruh fondasi database (25 tabel, 7 Enum, 25 Model Eloquent UUID, dan seeder awal kurikulum Bagian 1) serta autentikasi dan RBAC dua peran (`admin`, `learner`) telah selesai disiapkan. Mulai Modul 02 ini, kita membangun fitur menggunakan pola **Top-Down per Fitur (Frontend-First, Opsi 3)**:

1. **Bagian A — Frontend First:** Membangun komponen antarmuka dasar (`StatusBadge`, `ProgressBar`, `EmptyState`, `ErrorState`, `PageSkeleton`), `AppLayout`, serta halaman `LearningPath` dan `Dictionary`, lalu memasang rute **mock sementara** (`[SEMENTARA / MOCK]`) di `routes/web.php` agar tampilan dan responsivitas dapat langsung diperiksa di browser (**Checkpoint Visual Browser**).
2. **Bagian B — Backend Nyata & Integrasi:** Membangun `AccessControlService`, `LearningPathController`, dan `DictionaryController`, lalu mengganti rute mock di `routes/web.php` menjadi endpoint controller asli (`[UBAH → INTEGRASI BACKEND]`).
3. **Bagian C — Verifikasi Akhir:** Menguji halaman Jalur Belajar dan Kamus dengan data seeder asli di browser serta menjalankan feature test Pest 3.

> **Rekomendasi Branch Git:** Buat branch terpisah untuk Increment 1B sebelum memulai:
>
> ```powershell
> git checkout -b inc-1b-jalur-belajar-kamus
> ```
>
> **Penjelasan Kode — Branch Git `inc-1b-jalur-belajar-kamus`**
> - **Fungsi & Tujuan:** Mengisolasi seluruh pekerjaan antarmuka dan integrasi Jalur Belajar serta Kamus Digital pada branch tersendiri.
> - **Penjelasan Kode:** `git checkout -b inc-1b-jalur-belajar-kamus` membuat dan langsung berpindah ke branch baru di atas commit akhir Modul 01.

---

## Bagian A — Frontend First (UI React + Mock Route Sementara)

> **Catatan Alur Top-Down (Bagian A):** Fitur pada bagian ini disusun dari atas ke bawah: **Rute & Data Dummy (`[SEMENTARA / MOCK]`) → Halaman Utama (`Pages/`) → Layout & Komponen Pendukung**. Karena halaman utama mengimpor komponen yang ditulis di langkah akhir Bagian A, **selesaikan seluruh berkas Bagian A terlebih dahulu**, lalu jalankan **Checkpoint Visual Browser**.

### Task 2.1: Rute Mock Sementara (`routes/web.php` `[SEMENTARA / MOCK]`)

#### Tujuan dan Konsep

Sesuai pendekatan **Top-Down per Fitur (Frontend-First, Opsi 3)**, sebelum menulis halaman React, Service, maupun Controller, kita pasang dua closure mock sementara di `routes/web.php` untuk `GET /learner` dan `GET /learner/kamus` yang mengembalikan props JSON dummy persis sesuai kontrak `LearningPath.jsx` dan `Dictionary.jsx`. Dengan cara ini setelah seluruh berkas Bagian A selesai ditulis, Anda dapat langsung memverifikasi tata letak, warna, responsivitas desktop/mobile, serta interaksi filter kamus di browser.

#### Berkas yang Diubah

- `routes/web.php` `[SEMENTARA / MOCK]`

#### Langkah dan Kode Lengkap

Buka `routes/web.php`, tambahkan `use Inertia\Inertia;` di bagian atas (sementara untuk mock), dan ubah blok grup rute `learner` menjadi seperti berikut:

```php
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
// + TAMBAHKAN: sementara untuk mock Inertia di Bagian A
use Inertia\Inertia;
```

**Penjelasan Kode — Impor Sementara di `routes/web.php`**
- **Fungsi & Tujuan:** Mengimpor `Request` dan `Inertia` agar closure mock sementara dapat membaca query filter dan merender komponen React `Learner/LearningPath` dan `Learner/Dictionary`.
- **Penjelasan Kode:** Kedua impor tambahan ini hanya dipakai pada tahap Frontend-First dan akan digantikan impor controller nyata pada Bagian B.

Selanjutnya, masih di `routes/web.php`, ganti rute placeholder `learner` dari Modul 01 dengan rute mock sementara berikut:

```php
// ~ UBAH [SEMENTARA / MOCK]: render UI Learner/LearningPath & Learner/Dictionary dengan data dummy
Route::middleware(['auth', 'role:learner'])->prefix('learner')->name('learner.')->group(function () {
    Route::get('/', function () {
        return Inertia::render('Learner/LearningPath', [
            'units' => [
                [
                    'id' => 'mock-unit-1',
                    'title' => 'Identitas, Sapaan & Kata Tanya',
                    'description' => "Mengenal kata ganti orang, kata sandang 'i', salam harian, menanyakan kabar, dan perkenalan diri.",
                    'order_number' => 1,
                    'is_unlocked' => true,
                    'lessons' => [
                        ['id' => 'mock-l1', 'title' => 'Kata Ganti Tunggal & Jamak Awal', 'order_number' => 1, 'node_status' => 'completed', 'best_score' => 100],
                        ['id' => 'mock-l2', 'title' => "Kata Ganti Jamak & Sandang 'i'", 'order_number' => 2, 'node_status' => 'active', 'best_score' => null],
                        ['id' => 'mock-l3', 'title' => 'Salam Harian & Respon Sopan', 'order_number' => 3, 'node_status' => 'locked', 'best_score' => null],
                        ['id' => 'mock-l4', 'title' => 'Tanya Kabar, Keberadaan & Pamit', 'order_number' => 4, 'node_status' => 'unpublished', 'best_score' => null],
                    ],
                    'quiz' => null,
                    'active_remedials' => [],
                ],
                [
                    'id' => 'mock-unit-2',
                    'title' => 'Perkenalan Diri dan Identitas',
                    'description' => 'Mempelajari kata ganti orang, menyebutkan nama, dan asal daerah.',
                    'order_number' => 2,
                    'is_unlocked' => false,
                    'lessons' => [
                        ['id' => 'mock-u2-l1', 'title' => 'Kata Ganti Orang (Saya, Kamu, Dia)', 'order_number' => 1, 'node_status' => 'locked', 'best_score' => null],
                    ],
                    'quiz' => null,
                    'active_remedials' => [],
                ],
            ],
            'summary' => [
                'total_xp' => 10,
                'level' => [
                    'level' => 1,
                    'title' => 'Pemula Pasan',
                    'total_xp' => 10,
                    'current_min_xp' => 0,
                    'next_level_xp' => 50,
                    'progress_percent' => 20,
                ],
                'completed_lessons' => 1,
                'total_lessons' => 3,
            ],
        ]);
    })->name('home');

    Route::get('/kamus', function (Request $request) {
        $q = trim((string) $request->query('q', ''));
        $letter = mb_strtoupper(trim((string) $request->query('letter', '')));

        $dummy = collect([
            ['id' => 'd1', 'pasan_word' => 'Bale', 'indonesian_meaning' => 'Rumah', 'source_note' => 'Kosakata dasar benda sekitar'],
            ['id' => 'd2', 'pasan_word' => 'Kumu', 'indonesian_meaning' => 'Kamu / Engkau', 'source_note' => 'Kata ganti orang kedua tunggal'],
            ['id' => 'd3', 'pasan_word' => 'Mange', 'indonesian_meaning' => 'Pergi', 'source_note' => 'Kata kerja aktivitas harian'],
            ['id' => 'd4', 'pasan_word' => 'Siapa', 'indonesian_meaning' => 'Siapa', 'source_note' => 'Kata tanya identitas'],
        ]);

        $letters = $dummy->map(fn ($v) => mb_strtoupper(mb_substr($v['pasan_word'], 0, 1)))->unique()->sort()->values();

        $filtered = $dummy->filter(function ($v) use ($q, $letter) {
            if ($letter !== '' && mb_strtoupper(mb_substr($v['pasan_word'], 0, 1)) !== $letter) {
                return false;
            }
            return $q === ''
                || mb_stripos($v['pasan_word'], $q) !== false
                || mb_stripos($v['indonesian_meaning'], $q) !== false;
        })->values();

        return Inertia::render('Learner/Dictionary', [
            'vocabularies' => $filtered,
            'letters' => $letters,
            'filters' => ['q' => $q, 'letter' => $letter],
        ]);
    })->name('dictionary');
});
```

**Penjelasan Kode — Rute Mock Sementara `learner.home` & `learner.dictionary` (`routes/web.php`)**
- **Fungsi & Tujuan:** Memungkinkan komponen `LearningPath.jsx` dan `Dictionary.jsx` dirender langsung melalui Inertia di browser tanpa menunggu controller dan service backend selesai.
- **Penjelasan Kode:**
  - Closure `/learner` menyajikan 2 unit dummy dengan keempat status simpul (`completed`, `active`, `locked`, `unpublished`) serta ringkasan XP/Level agar seluruh variasi visual dapat diinspeksi sekaligus.
  - Closure `/learner/kamus` mensimulasikan penyaringan `q` dan `letter` di memori sehingga fitur pencarian *debounce* dan tombol filter huruf di `Dictionary.jsx` sudah interaktif sejak fase mock.

---

### Task 2.2: Halaman `LearningPath.jsx` dan `Dictionary.jsx` `[BARU]`

#### Tujuan dan Konsep

1. **`LearningPath.jsx`:** Menampilkan daftar Bagian (`units`) sebagai banner berwarna `tactile-brand`, diikuti simpul pelajaran zig-zag (`LessonNode`) dengan empat status (`completed`, `active`, `locked`, `unpublished`), `QuizNode` (aktif ketika `unit.quiz` tersedia di Modul 04), kartu `Rekomendasi Remedial` (aktif ketika `unit.active_remedials` terisi di Modul 05), serta `rightRail` berisi kartu **Tingkat & XP** dan **Progres Kurikulum** lengkap dengan tombol pintasan ke `/learner/kamus`.
2. **`Dictionary.jsx`:** Menampilkan kamus Bahasa Pasan *real-time* dengan kotak pencarian (*debounce* `300ms`), chip filter huruf awal (`Semua`, `A`, ...), serta daftar kartu kosakata berstatus terbit (`Terbit`).

#### Berkas yang Dibuat

- `resources/js/Pages/Learner/LearningPath.jsx` `[BARU]`
- `resources/js/Pages/Learner/Dictionary.jsx` `[BARU]`

#### Langkah dan Kode Lengkap

##### 1. `resources/js/Pages/Learner/LearningPath.jsx` `[BARU]`

```jsx
import React from 'react';
import { Head, Link } from '@inertiajs/react';
import { Play, Check, Lock, Clock, Trophy, Star, Sparkles, AlertTriangle, BookMarked } from 'lucide-react';
import AppLayout from '../../Layouts/AppLayout';
import ProgressBar from '../../Components/UI/ProgressBar';
import TactileButton from '../../Components/UI/TactileButton';
import EmptyState from '../../Components/UI/EmptyState';

const ZIGZAG_OFFSETS = ['translate-x-0', 'sm:translate-x-10', 'sm:-translate-x-8', 'sm:translate-x-8', 'translate-x-0'];

function LessonNode({ unitOrder, lesson, index }) {
    const offset = ZIGZAG_OFFSETS[index % ZIGZAG_OFFSETS.length];
    const status = lesson.node_status;

    const circleContent = () => {
        if (status === 'completed') {
            return (
                <Link
                    href={`/learner/lessons/${lesson.id}`}
                    aria-label={`Ulangi Pelajaran ${unitOrder}.${lesson.order_number}: ${lesson.title} (Selesai)`}
                    className="w-[72px] h-[72px] rounded-full tactile-success flex items-center justify-center"
                >
                    <Check className="w-8 h-8 text-white stroke-[2.75]" aria-hidden="true" />
                </Link>
            );
        }

        if (status === 'active') {
            return (
                <div className="flex flex-col items-center gap-2">
                    <span className="px-3 py-1 rounded-[8px] bg-surface border border-accent-border text-[11px] font-bold uppercase tracking-wider text-ink shadow-focal">
                        MULAI
                    </span>
                    <Link
                        href={`/learner/lessons/${lesson.id}`}
                        aria-label={`Mulai Pelajaran ${unitOrder}.${lesson.order_number}: ${lesson.title}`}
                        className="w-[84px] h-[84px] rounded-full tactile-accent border-2 border-accent-border flex items-center justify-center"
                    >
                        <Play className="w-8 h-8 text-ink fill-ink ml-0.5" aria-hidden="true" />
                    </Link>
                </div>
            );
        }

        if (status === 'unpublished') {
            return (
                <div
                    aria-label={`Pelajaran ${unitOrder}.${lesson.order_number}: Segera hadir (sedang disiapkan)`}
                    className="w-[72px] h-[72px] rounded-full bg-surface-soft border-2 border-dashed border-border-control flex items-center justify-center text-ink-soft"
                >
                    <Clock className="w-6 h-6" aria-hidden="true" />
                </div>
            );
        }

        return (
            <div
                aria-label={`Pelajaran ${unitOrder}.${lesson.order_number}: Terkunci`}
                className="w-[72px] h-[72px] rounded-full tactile-locked flex items-center justify-center"
            >
                <Lock className="w-6 h-6 text-ink-soft" aria-hidden="true" />
            </div>
        );
    };

    return (
        <div className={`flex flex-col items-center text-center max-w-[240px] ${offset}`}>
            {circleContent()}
            <p className="mt-2.5 text-xs font-bold text-ink-soft">
                Pelajaran {unitOrder}.{lesson.order_number}
            </p>
            <p className="text-sm font-bold text-ink leading-snug">{lesson.title}</p>
            {status === 'unpublished' && (
                <span className="mt-1 text-xs font-medium text-ink-soft">
                    Segera hadir (sedang disiapkan)
                </span>
            )}
        </div>
    );
}

function QuizNode({ unit }) {
    const quiz = unit.quiz;
    if (!quiz) return null;

    const status = quiz.status;

    return (
        <div className="flex flex-col items-center text-center max-w-[240px] pt-2">
            {status === 'active' ? (
                <div className="flex flex-col items-center gap-2">
                    <span className="px-3 py-1 rounded-[8px] bg-surface border border-accent-border text-[11px] font-bold uppercase tracking-wider text-ink shadow-focal">
                        KUIS BAGIAN
                    </span>
                    <Link
                        href={`/learner/quizzes/${unit.id}`}
                        aria-label={`Mulai ${quiz.title}`}
                        className="w-[84px] h-[84px] rounded-full tactile-accent border-2 border-accent-border flex items-center justify-center"
                    >
                        <Trophy className="w-8 h-8 text-ink" aria-hidden="true" />
                    </Link>
                </div>
            ) : status === 'completed' ? (
                <Link
                    href={`/learner/quizzes/${unit.id}`}
                    aria-label={`${quiz.title} (Lulus)`}
                    className="w-[82px] h-[82px] rounded-full tactile-success flex items-center justify-center"
                >
                    <Trophy className="w-8 h-8 text-white" aria-hidden="true" />
                </Link>
            ) : (
                <div
                    aria-label={`${quiz.title} (${status === 'unpublished' ? 'Belum terbit' : 'Terkunci'})`}
                    className="w-[82px] h-[82px] rounded-full tactile-locked flex items-center justify-center"
                >
                    <Trophy className="w-7 h-7 text-ink-soft" aria-hidden="true" />
                </div>
            )}

            <p className="mt-2.5 text-xs font-bold text-ink-soft">Evaluasi Bagian {unit.order_number}</p>
            <p className="text-sm font-bold text-ink">{quiz.title}</p>
            {status === 'unpublished' && (
                <span className="mt-1 text-xs text-ink-soft">Segera hadir (sedang disiapkan)</span>
            )}
            {status === 'remedial_blocked' && (
                <span className="mt-1 text-xs font-semibold text-brand">
                    Terkunci sementara hingga remedial selesai
                </span>
            )}
        </div>
    );
}

export default function LearningPath({ units, summary }) {
    const rightRail = (
        <div className="space-y-4">
            <div className="bg-surface border border-border-subtle rounded-[20px] shadow-focal p-5 space-y-3">
                <div className="flex items-center justify-between gap-2">
                    <div>
                        <p className="text-xs font-bold uppercase tracking-wider text-ink-soft">
                            Tingkat {summary.level.level}
                        </p>
                        <h2 className="font-display text-lg font-bold text-ink">{summary.level.title}</h2>
                    </div>
                    <span className="inline-flex items-center gap-1 px-3 py-1 rounded-[8px] bg-accent text-ink text-sm font-bold">
                        <Sparkles className="w-4 h-4" aria-hidden="true" />
                        {summary.total_xp} XP
                    </span>
                </div>
                <ProgressBar
                    value={summary.level.progress_percent}
                    max={100}
                    tone="accent"
                    label="Progres menuju tingkat berikutnya"
                />
                <p className="text-xs text-ink-soft">
                    {summary.level.next_level_xp
                        ? `${summary.total_xp} / ${summary.level.next_level_xp} XP menuju tingkat berikutnya`
                        : 'Tingkat tertinggi tercapai'}
                </p>
            </div>

            <div className="bg-surface border border-border-subtle rounded-[16px] p-5 space-y-3">
                <h2 className="font-display text-base font-bold text-ink">Progres Kurikulum</h2>
                <ProgressBar
                    value={summary.completed_lessons}
                    max={Math.max(1, summary.total_lessons)}
                    tone="success"
                    label="Pelajaran terbit yang sudah lulus"
                />
                <p className="text-xs text-ink-soft">
                    {summary.completed_lessons} dari {summary.total_lessons} pelajaran terbit selesai.
                </p>
                <div className="pt-1">
                    <TactileButton variant="neutral" href="/learner/kamus" className="w-full min-h-11 text-sm">
                        <BookMarked className="w-4 h-4" aria-hidden="true" />
                        <span>Buka Kamus Bahasa Pasan</span>
                    </TactileButton>
                </div>
            </div>
        </div>
    );

    return (
        <AppLayout rightRail={rightRail}>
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

                {units.length === 0 ? (
                    <EmptyState
                        title="Kurikulum belum tersedia"
                        description="Materi pembelajaran sedang disiapkan oleh Admin."
                    />
                ) : (
                    <div className="space-y-10">
                        {units.map((unit) => (
                            <section key={unit.id} className="space-y-6">
                                {/* Bagian Banner */}
                                <div className="tactile-brand rounded-[20px] p-5 sm:p-6">
                                    <div className="flex flex-wrap items-start justify-between gap-3">
                                        <div className="space-y-1 max-w-xl">
                                            <p className="text-xs font-bold uppercase tracking-[0.08em] text-white/90">
                                                BAGIAN {unit.order_number}
                                            </p>
                                            <h2 className="font-display text-xl sm:text-[22px] font-bold text-white leading-snug">
                                                {unit.title}
                                            </h2>
                                            {unit.description && (
                                                <p className="text-sm text-white/90 leading-relaxed">
                                                    {unit.description}
                                                </p>
                                            )}
                                        </div>

                                        <span className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[10px] bg-white/15 border border-white/25 text-xs font-bold text-white shrink-0">
                                            {unit.is_unlocked ? (
                                                <>
                                                    <Star className="w-3.5 h-3.5" aria-hidden="true" />
                                                    <span>Aktif</span>
                                                </>
                                            ) : (
                                                <>
                                                    <Lock className="w-3.5 h-3.5" aria-hidden="true" />
                                                    <span>Terkunci</span>
                                                </>
                                            )}
                                        </span>
                                    </div>
                                </div>

                                {/* Vertical Zig-Zag Nodes */}
                                <div className="flex flex-col items-center gap-7 py-2">
                                    {unit.lessons.map((lesson, idx) => (
                                        <LessonNode
                                            key={lesson.id}
                                            unitOrder={unit.order_number}
                                            lesson={lesson}
                                            index={idx}
                                        />
                                    ))}

                                    <QuizNode unit={unit} />
                                </div>

                                {/* Kartu Remedial jika Kuis Bagian gagal */}
                                {unit.active_remedials?.length > 0 && (
                                    <div className="bg-accent-tint border-2 border-accent-border rounded-[20px] p-5 space-y-4">
                                        <div className="flex flex-wrap items-center justify-between gap-2">
                                            <div className="flex items-center gap-2">
                                                <AlertTriangle className="w-5 h-5 text-ink shrink-0" aria-hidden="true" />
                                                <h3 className="font-display text-lg font-bold text-ink">
                                                    Rekomendasi Remedial Bagian {unit.order_number}
                                                </h3>
                                            </div>
                                            {unit.quiz?.latest_failed_score !== null && (
                                                <span className="px-2.5 py-1 rounded-[8px] bg-surface border border-accent-border text-xs font-bold text-ink">
                                                    Skor Kuis Terakhir: {unit.quiz.latest_failed_score} / 100
                                                </span>
                                            )}
                                        </div>

                                        <p className="text-sm text-ink-soft">
                                            Selesaikan pelajaran berikut dengan nilai minimal 75 untuk membuka kembali Kuis Bagian {unit.order_number}.
                                        </p>

                                        <div className="space-y-2.5">
                                            {unit.active_remedials.map((r) => (
                                                <div
                                                    key={r.id}
                                                    className="bg-surface border border-accent-border rounded-[14px] p-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3"
                                                >
                                                    <div>
                                                        <p className="text-xs font-bold text-ink-soft">
                                                            Prioritas #{r.priority_order} | {r.error_count} kesalahan di kuis
                                                        </p>
                                                        <p className="font-bold text-ink">
                                                            Pelajaran {unit.order_number}.{r.lesson_order}: {r.lesson_title}
                                                        </p>
                                                    </div>

                                                    {r.status === 'completed' ? (
                                                        <span className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[10px] bg-success-tint border border-success text-success text-xs font-bold">
                                                            <Check className="w-4 h-4" aria-hidden="true" />
                                                            <span>Selesai</span>
                                                        </span>
                                                    ) : (
                                                        <TactileButton
                                                            variant="accent"
                                                            href={`/learner/lessons/${r.lesson_id}?mode=remedial&assignment=${r.id}`}
                                                            className="min-h-11 px-4 text-xs shrink-0"
                                                        >
                                                            Mulai Remedial
                                                        </TactileButton>
                                                    )}
                                                </div>
                                            ))}
                                        </div>
                                    </div>
                                )}
                            </section>
                        ))}
                    </div>
                )}
            </div>
        </AppLayout>
    );
}
```

**Penjelasan Kode — `resources/js/Pages/Learner/LearningPath.jsx`**
- **Fungsi & Tujuan:** Menampilkan peta perjalanan belajar Bahasa Pasan per Bagian dengan simpul zig-zag pelajaran, ringkasan tingkat & XP, serta progres kurikulum di bilah kanan.
- **Penjelasan Kode:**
  - `ZIGZAG_OFFSETS` memakai prefix responsif `sm:` agar jalur simpul bergeser zig-zag di layar lebar namun tetap rata tengah di ponsel.
  - `LessonNode` merender empat kondisi visual (`completed`, `active` `MULAI`, `unpublished`, `locked`); simpul aktif (`84px`, `tactile-accent`) dan selesai (`72px`, `tactile-success`) menjadi `<Link>` ke `/learner/lessons/{id}` (yang akan dibangun di Modul 03).
  - `QuizNode` otomatis tersembunyi selama `unit.quiz` bernilai `null` (aktif di Modul 04), dan blok `unit.active_remedials` otomatis tersembunyi ketika array kosong (kartu remedial aktif di Modul 05).

##### 2. `resources/js/Pages/Learner/Dictionary.jsx` `[BARU]`

```jsx
import React, { useEffect, useState } from 'react';
import { Head, router } from '@inertiajs/react';
import { Search, CheckCircle2 } from 'lucide-react';
import AppLayout from '../../Layouts/AppLayout';
import EmptyState from '../../Components/UI/EmptyState';

export default function Dictionary({ vocabularies, letters, filters }) {
    const [q, setQ] = useState(filters.q || '');

    useEffect(() => {
        const timer = setTimeout(() => {
            if (q !== (filters.q || '')) {
                router.get(
                    '/learner/kamus',
                    { q, letter: filters.letter },
                    { preserveState: true, replace: true }
                );
            }
        }, 300);

        return () => clearTimeout(timer);
    }, [q]);

    const chips = [{ key: '', label: 'Semua' }, ...letters.map((l) => ({ key: l, label: l }))];

    return (
        <AppLayout>
            <Head title="Kamus Bahasa Pasan" />

            <div className="space-y-6">
                <div>
                    <h1 className="font-display text-2xl sm:text-[28px] font-bold text-ink">
                        Kamus Bahasa Pasan
                    </h1>
                    <p className="text-sm text-ink-soft mt-1">
                        Cari kosakata Bahasa Pasan yang sudah diterbitkan, diurutkan sesuai abjad.
                    </p>
                </div>

                <div className="space-y-3">
                    <div className="relative">
                        <Search className="w-5 h-5 text-ink-soft absolute left-3.5 top-1/2 -translate-y-1/2" aria-hidden="true" />
                        <label htmlFor="dict_search" className="sr-only">
                            Cari kosakata Bahasa Pasan atau arti Indonesia
                        </label>
                        <input
                            id="dict_search"
                            type="search"
                            value={q}
                            onChange={(e) => setQ(e.target.value)}
                            placeholder="Cari kata Bahasa Pasan atau arti Indonesia..."
                            className="w-full h-12 pl-11 pr-4 rounded-[12px] border border-border-control bg-surface text-[15px]"
                        />
                    </div>

                    <div className="flex flex-wrap gap-2" role="group" aria-label="Filter huruf awal">
                        {chips.map((chip) => (
                            <button
                                key={chip.key || 'semua'}
                                type="button"
                                onClick={() =>
                                    router.get(
                                        '/learner/kamus',
                                        { q, letter: chip.key },
                                        { preserveState: true, replace: true }
                                    )
                                }
                                className={`min-h-11 min-w-11 px-4 rounded-[10px] text-sm font-bold border ${
                                    (filters.letter || '') === chip.key
                                        ? 'bg-brand text-white border-brand-lip'
                                        : 'bg-surface text-ink-soft border-border-control hover:bg-surface-soft'
                                }`}
                            >
                                {chip.label}
                            </button>
                        ))}
                    </div>
                </div>

                {vocabularies.length === 0 ? (
                    <EmptyState
                        title="Belum ada kosakata ditemukan"
                        description="Kosakata akan muncul di sini setelah ditambahkan dan diterbitkan oleh Admin."
                    />
                ) : (
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                        {vocabularies.map((v) => (
                            <article key={v.id} className="bg-surface border border-border-subtle rounded-[16px] p-4 space-y-2">
                                <div className="flex items-start justify-between gap-2">
                                    <div>
                                        <h2 className="font-bold text-lg text-ink">{v.pasan_word}</h2>
                                        <p className="text-sm font-semibold text-ink-soft">{v.indonesian_meaning}</p>
                                    </div>
                                    <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded-[8px] bg-success-tint border border-success text-success text-xs font-semibold shrink-0">
                                        <CheckCircle2 className="w-3.5 h-3.5" aria-hidden="true" />
                                        <span>Terbit</span>
                                    </span>
                                </div>
                                {v.source_note && <p className="text-xs text-ink-soft">{v.source_note}</p>}
                            </article>
                        ))}
                    </div>
                )}
            </div>
        </AppLayout>
    );
}
```

**Penjelasan Kode — `resources/js/Pages/Learner/Dictionary.jsx`**
- **Fungsi & Tujuan:** Menyediakan halaman Kamus Digital Bahasa Pasan yang responsif dengan pencarian teks *real-time* dan filter huruf awal.
- **Penjelasan Kode:**
  - `useEffect` menjalankan `setTimeout(..., 300)` (*debounce* 300ms) lalu memanggil `router.get('/learner/kamus', { q, letter: filters.letter }, { preserveState: true, replace: true })` sehingga input pencarian tidak kehilangan fokus dan riwayat browser tetap bersih.
  - Chip huruf awal berukuran minimal `44×44px` (`min-h-11 min-w-11`) dengan status aktif berwarna `bg-brand text-white`.
  - Kartu kosakata menampilkan `pasan_word`, `indonesian_meaning`, badge `Terbit`, dan `source_note` opsional, atau `EmptyState` jika hasil kosong.

---

### Task 2.3: `AppLayout.jsx` & Komponen UI Dasar `[BARU]`

#### Tujuan dan Konsep

Sebelum merakit halaman Pelajar, kita menyiapkan lima komponen UI yang dapat dipakai ulang lintas halaman (`StatusBadge`, `ProgressBar`, `EmptyState`, `ErrorState`, `PageSkeleton`) serta layout utama aplikasi `AppLayout`:

- **`StatusBadge.jsx`:** Badge status domain (`draft`, `published`, `passed`, `failed`, `locked`) yang memadukan warna token `@theme`, teks Bahasa Indonesia, dan ikon Lucide agar aksesibel tanpa bergantung pada warna semata.
- **`ProgressBar.jsx`:** Bilah progres persentase dengan atribut ARIA lengkap (`role="progressbar"`, `aria-valuenow`, `aria-valuemin`, `aria-valuemax`).
- **`EmptyState.jsx`, `ErrorState.jsx`, `PageSkeleton.jsx`:** Tiga komponen status antarmuka standar untuk kondisi data kosong, galat, dan pemuatan.
- **`AppLayout.jsx`:** Kerangka navigasi responsif (*left sidebar* di tablet/desktop, *top bar* & *bottom navigation* di ponsel, slot `rightRail` opsional, serta banner *flash*). Struktur menu sudah disiapkan lengkap untuk peran `learner` (`Belajar`, `Kamus`, `Profil`), peran `admin` (`Ringkasan`, `Kurikulum`, `Kamus`, `Mode Pratinjau`), serta prop `isPreview` & `previewControls` yang akan aktif penuh saat modul Profil/Gamifikasi (Modul 06) dan Panel Admin/Pratinjau (Increment 3) selesai dibangun. *(Catatan: sebelum Modul 06 selesai, tautan `/learner/profil` belum memiliki rute aktif sehingga jangan diklik dulu saat uji visual).*

#### Berkas yang Dibuat

- `resources/js/Components/UI/StatusBadge.jsx` `[BARU]`
- `resources/js/Components/UI/ProgressBar.jsx` `[BARU]`
- `resources/js/Components/UI/EmptyState.jsx` `[BARU]`
- `resources/js/Components/UI/ErrorState.jsx` `[BARU]`
- `resources/js/Components/UI/PageSkeleton.jsx` `[BARU]`
- `resources/js/Layouts/AppLayout.jsx` `[BARU]`

#### Langkah dan Kode Lengkap

##### 1. `resources/js/Layouts/AppLayout.jsx` `[BARU]`

```jsx
import React from 'react';
import { Link, router, usePage } from '@inertiajs/react';
import {
    BookOpen,
    BookMarked,
    User,
    Eye,
    LayoutDashboard,
    Layers,
    LogOut,
    CheckCircle2,
    AlertCircle,
    Sparkles,
} from 'lucide-react';

function getNavConfig(role) {
    if (role === 'admin') {
        return {
            sectionLabel: 'PANEL ADMIN',
            mobileTabs: [
                { label: 'Ringkasan', href: '/admin', match: '/admin', exact: true, Icon: LayoutDashboard },
                { label: 'Kurikulum', href: '/admin/units', matches: ['/admin/units', '/admin/lessons', '/admin/quizzes'], Icon: Layers },
                { label: 'Kamus', href: '/admin/kamus', match: '/admin/kamus', Icon: BookMarked },
                { label: 'Pratinjau', href: '/preview', match: '/preview', Icon: Eye },
            ],
            sidebarItems: [
                { label: 'Ringkasan', href: '/admin', match: '/admin', exact: true, Icon: LayoutDashboard },
                { label: 'Kurikulum', href: '/admin/units', matches: ['/admin/units', '/admin/lessons', '/admin/quizzes'], Icon: Layers },
                { label: 'Kamus', href: '/admin/kamus', match: '/admin/kamus', Icon: BookMarked },
                { label: 'Mode Pratinjau', href: '/preview', match: '/preview', Icon: Eye },
            ],
        };
    }

    return {
        sectionLabel: 'BELAJAR PASAN',
        mobileTabs: [
            { label: 'Belajar', href: '/learner', match: '/learner', exact: true, Icon: BookOpen },
            { label: 'Kamus', href: '/learner/kamus', match: '/learner/kamus', Icon: BookMarked },
            { label: 'Profil', href: '/learner/profil', match: '/learner/profil', Icon: User },
        ],
        sidebarItems: [
            { label: 'Belajar', href: '/learner', match: '/learner', exact: true, Icon: BookOpen },
            { label: 'Kamus', href: '/learner/kamus', match: '/learner/kamus', Icon: BookMarked },
            { label: 'Profil', href: '/learner/profil', match: '/learner/profil', Icon: User },
        ],
    };
}

const ROLE_LABELS = {
    learner: 'Pelajar',
    admin: 'Admin',
};

function isRouteActive(url, item) {
    const cleanUrl = url.split('?')[0];
    if (item.exact) {
        return cleanUrl === item.match;
    }
    const prefixes = item.matches || [item.match];
    return prefixes.some((prefix) => cleanUrl === prefix || cleanUrl.startsWith(prefix + '/'));
}

export default function AppLayout({
    children,
    rightRail = null,
    isPreview = false,
    previewControls = null,
}) {
    const { url, props } = usePage();
    const user = props.auth?.user;
    const flash = props.flash || {};
    const role = user?.role || 'learner';
    const nav = getNavConfig(role);
    const exitPreviewHref = '/admin';

    const handleLogout = () => {
        router.post('/logout');
    };

    return (
        <div className="min-h-screen bg-canvas text-ink flex flex-col md:flex-row">
            {/* Tablet & Desktop Left Sidebar */}
            <aside
                aria-label="Navigasi utama"
                className="hidden md:flex md:flex-col md:w-56 lg:w-[248px] shrink-0 bg-surface border-r border-border-subtle sticky top-0 h-screen"
            >
                <div className="h-16 px-5 flex items-center gap-2.5 border-b border-border-subtle">
                    <Link href={role === 'learner' ? '/learner' : `/${role}`} className="flex items-center gap-2.5 min-h-11">
                        <img
                            src="/images/pasanku_app_icon.png"
                            alt="Ikon Pasanku"
                            width={34}
                            height={35}
                            className="w-8 h-8 rounded-[8px] object-contain"
                        />
                        <span className="font-display font-bold text-xl text-ink">PASANKU</span>
                    </Link>
                </div>

                <div className="flex-1 overflow-y-auto px-3 py-4 space-y-1">
                    <p className="px-3 pb-2 text-[11px] font-bold uppercase tracking-[0.08em] text-ink-soft">
                        {nav.sectionLabel}
                    </p>
                    {nav.sidebarItems.map((item) => {
                        const active = isRouteActive(url, item);
                        const Icon = item.Icon;
                        return (
                            <Link
                                key={item.href}
                                href={item.href}
                                aria-current={active ? 'page' : undefined}
                                className={`flex items-center gap-3 min-h-12 px-3 rounded-[12px] text-[15px] transition-colors ${
                                    active
                                        ? 'bg-surface-highlight text-brand font-bold border border-border-subtle'
                                        : 'text-ink-soft font-medium hover:bg-surface-soft hover:text-ink'
                                }`}
                            >
                                <Icon className="w-5 h-5 shrink-0" aria-hidden="true" />
                                <span>{item.label}</span>
                            </Link>
                        );
                    })}
                </div>

                <div className="p-3 border-t border-border-subtle space-y-2">
                    <div className="px-3 py-2 rounded-[12px] bg-surface-soft border border-border-subtle">
                        <p className="text-sm font-semibold text-ink truncate">{user?.full_name}</p>
                        <div className="flex items-center justify-between gap-2 mt-1">
                            <span className="text-xs uppercase font-semibold text-ink-soft">{ROLE_LABELS[role] ?? role}</span>
                            {role === 'learner' && (
                                <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded-[8px] bg-accent text-ink text-xs font-bold">
                                    <Sparkles className="w-3 h-3" aria-hidden="true" />
                                    {user?.total_xp ?? 0} XP
                                </span>
                            )}
                        </div>
                    </div>
                    <button
                        type="button"
                        onClick={handleLogout}
                        className="w-full flex items-center gap-3 min-h-11 px-3 rounded-[12px] text-sm font-semibold text-ink-soft hover:bg-brand-tint hover:text-brand"
                    >
                        <LogOut className="w-4 h-4 shrink-0" aria-hidden="true" />
                        <span>Keluar</span>
                    </button>
                </div>
            </aside>

            {/* Right Area (Mobile Top Bar + Preview Banner + Main Content + Bottom Nav) */}
            <div className="flex-1 flex flex-col min-w-0">
                {/* Mobile Top Bar (< 768px) */}
                <header className="md:hidden sticky top-0 z-20 h-14 px-4 bg-surface border-b border-border-subtle shadow-focal flex items-center justify-between gap-2">
                    <Link href={role === 'learner' ? '/learner' : `/${role}`} className="flex items-center gap-2 min-h-11">
                        <img
                            src="/images/pasanku_app_icon.png"
                            alt="Ikon Pasanku"
                            width={30}
                            height={31}
                            className="w-7 h-7 rounded-[8px] object-contain"
                        />
                        <span className="font-display font-bold text-lg text-ink">PASANKU</span>
                    </Link>

                    <div className="flex items-center gap-2">
                        {role === 'learner' && (
                            <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-[8px] bg-accent text-ink text-xs font-bold">
                                <Sparkles className="w-3.5 h-3.5" aria-hidden="true" />
                                {user?.total_xp ?? 0} XP
                            </span>
                        )}
                        {role === 'admin' && (
                            <Link
                                href="/preview"
                                className="inline-flex items-center gap-1 min-h-11 px-2.5 rounded-[12px] text-xs font-semibold text-ink hover:bg-surface-soft"
                            >
                                <Eye className="w-4 h-4" aria-hidden="true" />
                                <span>Pratinjau</span>
                            </Link>
                        )}
                        {role === 'admin' && (
                            <button
                                type="button"
                                onClick={handleLogout}
                                className="inline-flex items-center gap-1 min-h-11 px-2.5 rounded-[12px] text-xs font-semibold text-brand hover:bg-brand-tint"
                            >
                                <LogOut className="w-4 h-4" aria-hidden="true" />
                                <span>Keluar</span>
                            </button>
                        )}
                    </div>
                </header>

                {/* Preview Sticky Banner */}
                {isPreview && (
                    <div
                        role="region"
                        aria-label="Mode Pratinjau"
                        className="sticky top-14 md:top-0 z-20 bg-accent-tint border-b-2 border-accent-border px-4 sm:px-6 py-2.5"
                    >
                        <div className="max-w-[1280px] mx-auto flex flex-wrap items-center justify-between gap-3">
                            <div className="flex items-center gap-2 text-sm font-bold text-ink">
                                <Eye className="w-4 h-4 shrink-0" aria-hidden="true" />
                                <span>Mode Pratinjau: progres tidak disimpan</span>
                            </div>
                            <div className="flex flex-wrap items-center gap-2">
                                {previewControls}
                                <Link
                                    href={exitPreviewHref}
                                    className="inline-flex items-center justify-center min-h-11 px-3.5 rounded-[12px] bg-surface border border-accent-border text-xs font-bold text-ink hover:bg-surface-soft"
                                >
                                    Keluar Pratinjau
                                </Link>
                            </div>
                        </div>
                    </div>
                )}

                {/* Main Content Container */}
                <main className="flex-1 w-full max-w-[1280px] mx-auto px-4 md:px-7 py-5 md:py-7 pb-24 md:pb-8">
                    {(flash.success || flash.error) && (
                        <div className={`mb-5 space-y-2 ${rightRail ? 'max-w-[896px]' : 'max-w-[1120px] mx-auto'}`}>
                            {flash.success && (
                                <div
                                    role="status"
                                    className="flex items-center gap-2.5 px-4 py-3 rounded-[12px] bg-success-tint border border-success text-success text-sm font-semibold"
                                >
                                    <CheckCircle2 className="w-5 h-5 shrink-0" aria-hidden="true" />
                                    <span>{flash.success}</span>
                                </div>
                            )}
                            {flash.error && (
                                <div
                                    role="alert"
                                    className="flex items-center gap-2.5 px-4 py-3 rounded-[12px] bg-brand-tint border border-brand text-brand text-sm font-semibold"
                                >
                                    <AlertCircle className="w-5 h-5 shrink-0" aria-hidden="true" />
                                    <span>{flash.error}</span>
                                </div>
                            )}
                        </div>
                    )}

                    {rightRail ? (
                        <div className="flex flex-col xl:flex-row gap-6 items-start">
                            <div className="w-full max-w-[896px] min-w-0 flex-1">{children}</div>
                            <aside className="w-full xl:w-[360px] shrink-0 space-y-4">
                                {rightRail}
                            </aside>
                        </div>
                    ) : (
                        <div className="w-full max-w-[1120px] mx-auto min-w-0">{children}</div>
                    )}
                </main>
            </div>

            {/* Mobile Bottom Navigation */}
            <nav
                aria-label="Navigasi bawah"
                className={`md:hidden fixed bottom-0 inset-x-0 z-30 h-[68px] bg-surface border-t border-border-subtle shadow-focal grid ${
                    nav.mobileTabs.length === 3 ? 'grid-cols-3' : 'grid-cols-4'
                }`}
            >
                {nav.mobileTabs.map((item) => {
                    const active = isRouteActive(url, item);
                    const Icon = item.Icon;
                    return (
                        <Link
                            key={item.href}
                            href={item.href}
                            aria-current={active ? 'page' : undefined}
                            className={`flex flex-col items-center justify-center gap-1 min-h-11 px-1 text-[11px] leading-tight ${
                                active ? 'text-brand font-bold bg-surface-highlight' : 'text-ink-soft font-medium'
                            }`}
                        >
                            <Icon className="w-5 h-5 shrink-0" aria-hidden="true" />
                            <span className="truncate max-w-full">{item.label}</span>
                        </Link>
                    );
                })}
            </nav>
        </div>
    );
}
```

**Penjelasan Kode — `resources/js/Layouts/AppLayout.jsx`**
- **Fungsi & Tujuan:** Menyediakan kerangka navigasi utama untuk halaman Pelajar (`/learner`, `/learner/kamus`, dan nantinya `/learner/profil` di Modul 06) serta Panel Admin (`/admin/*`, `/preview` di Increment 3).
- **Penjelasan Kode:**
  - `getNavConfig(role)` memilih daftar menu sidebar dan *mobile bottom navigation* berdasarkan `auth.user.role`.
  - `isRouteActive(url, item)` menandai tautan aktif dengan `aria-current="page"` dan warna `--color-brand`.
  - Di atas latar `--color-accent`, teks pill XP memakai `text-ink` (`#4A1F0C`) demi kontras tinggi, dan seluruh target sentuh memenuhi minimal `44px` (`min-h-11` / `min-h-12`).
  - Blok `isPreview` dan menu `admin` sudah terpasang rapi sehingga Increment 3 tinggal mengaktifkannya tanpa merombak layout.
##### 2. `resources/js/Components/UI/StatusBadge.jsx` `[BARU]`

```jsx
import React from 'react';
import { CheckCircle2, Clock, Pencil, Lock, AlertTriangle, Globe } from 'lucide-react';

const STATUS_MAP = {
    draft: {
        label: 'Draf',
        classes: 'bg-surface-soft text-ink-soft border-border-control',
        Icon: Pencil,
    },
    published: {
        label: 'Terbit',
        classes: 'bg-success text-white border-success-lip',
        Icon: Globe,
    },
    passed: {
        label: 'Lulus',
        classes: 'bg-success-tint text-success border-success',
        Icon: CheckCircle2,
    },
    failed: {
        label: 'Belum Lulus',
        classes: 'bg-brand-tint text-brand border-brand',
        Icon: AlertTriangle,
    },
    locked: {
        label: 'Terkunci',
        classes: 'bg-locked text-ink-soft border-border-control',
        Icon: Lock,
    },
};

export default function StatusBadge({ status, labelOverride = null, className = '' }) {
    const config = STATUS_MAP[status] ?? {
        label: status,
        classes: 'bg-surface-soft text-ink-soft border-border-control',
        Icon: Clock,
    };
    const Icon = config.Icon;

    return (
        <span
            className={`inline-flex items-center gap-1.5 px-2.5 py-1 rounded-[8px] border text-xs font-semibold leading-none whitespace-nowrap ${config.classes} ${className}`}
        >
            <Icon className="w-3.5 h-3.5 shrink-0" aria-hidden="true" />
            <span>{labelOverride ?? config.label}</span>
        </span>
    );
}
```

**Penjelasan Kode — `resources/js/Components/UI/StatusBadge.jsx`**
- **Fungsi & Tujuan:** Merender lencana status konten maupun hasil evaluasi dengan label teks dan ikon pendamping yang konsisten.
- **Penjelasan Kode:** Objek `STATUS_MAP` memetakan lima status (`draft`, `published`, `passed`, `failed`, `locked`) ke kombinasi kelas warna token `@theme`, label baku Bahasa Indonesia, dan ikon Lucide. Prop `labelOverride` memungkinkan halaman pemutar pelajaran atau kuis mengganti teks bawaan (misalnya `'Tersimpan: Benar'`).

##### 3. `resources/js/Components/UI/ProgressBar.jsx` `[BARU]`

```jsx
import React from 'react';

export default function ProgressBar({
    value = 0,
    max = 100,
    tone = 'success',
    label = 'Progres belajar',
    className = '',
}) {
    const percentage = max > 0 ? Math.min(100, Math.max(0, Math.round((value / max) * 100))) : 0;
    const barColor = tone === 'accent' ? 'bg-accent' : 'bg-success';

    return (
        <div
            role="progressbar"
            aria-label={label}
            aria-valuenow={percentage}
            aria-valuemin={0}
            aria-valuemax={100}
            className={`w-full h-3.5 rounded-full bg-surface-soft border border-border-subtle overflow-hidden ${className}`}
        >
            <div
                className={`h-full rounded-full transition-all duration-200 ${barColor}`}
                style={{ width: `${percentage}%` }}
            />
        </div>
    );
}
```

**Penjelasan Kode — `resources/js/Components/UI/ProgressBar.jsx`**
- **Fungsi & Tujuan:** Menampilkan bilah progres horizontal untuk progres kurikulum (`tone="success"`) dan progres XP level (`tone="accent"`).
- **Penjelasan Kode:** Menghitung `percentage` secara aman dengan batas `[0, 100]` dan penjaga `max > 0`, serta menyertakan atribut aksesibilitas `role="progressbar"`, `aria-label`, dan `aria-valuenow`.

##### 4. `resources/js/Components/UI/EmptyState.jsx` `[BARU]`

```jsx
import React from 'react';
import TactileButton from './TactileButton';

export default function EmptyState({
    title = 'Belum ada data',
    description = 'Data yang diminta belum tersedia saat ini.',
    actionLabel = null,
    actionHref = null,
    onAction = null,
}) {
    return (
        <div className="bg-surface border border-border-subtle rounded-[16px] p-8 text-center flex flex-col items-center gap-3">
            <img
                src="/images/pasanku_app_icon.png"
                alt="Ikon Pasanku"
                width={64}
                height={65}
                className="w-16 h-16 rounded-[12px] object-contain"
            />
            <div className="space-y-1 max-w-md">
                <h2 className="font-display text-lg font-bold text-ink">{title}</h2>
                <p className="text-sm text-ink-soft leading-relaxed">{description}</p>
            </div>
            {actionLabel && (actionHref || onAction) && (
                <div className="pt-2">
                    <TactileButton variant="brand" href={actionHref} onClick={onAction}>
                        {actionLabel}
                    </TactileButton>
                </div>
            )}
        </div>
    );
}
```

**Penjelasan Kode — `resources/js/Components/UI/EmptyState.jsx`**
- **Fungsi & Tujuan:** Memberikan umpan balik visual yang ramah saat daftar unit, aktivitas, atau hasil pencarian kamus kosong.
- **Penjelasan Kode:** Memanfaatkan ikon aplikasi `/images/pasanku_app_icon.png` dan komponen `TactileButton` dari Modul 01 untuk tombol aksi opsional (`actionHref` atau `onAction`).

##### 5. `resources/js/Components/UI/ErrorState.jsx` `[BARU]`

```jsx
import React from 'react';
import { AlertCircle } from 'lucide-react';
import TactileButton from './TactileButton';

export default function ErrorState({
    title = 'Terjadi kendala',
    message = 'Permintaan tidak dapat diproses saat ini. Silakan coba kembali.',
    backHref = '/',
    backLabel = 'Kembali',
}) {
    return (
        <div
            role="alert"
            className="bg-brand-tint border border-brand rounded-[16px] p-6 flex flex-col sm:flex-row sm:items-center gap-4"
        >
            <div className="flex items-start gap-3 flex-1">
                <AlertCircle className="w-6 h-6 text-brand shrink-0 mt-0.5" aria-hidden="true" />
                <div className="space-y-1">
                    <h2 className="font-display text-lg font-bold text-ink">{title}</h2>
                    <p className="text-sm text-ink-soft">{message}</p>
                </div>
            </div>
            {backHref && (
                <TactileButton variant="neutral" href={backHref} className="shrink-0">
                    {backLabel}
                </TactileButton>
            )}
        </div>
    );
}
```

**Penjelasan Kode — `resources/js/Components/UI/ErrorState.jsx`**
- **Fungsi & Tujuan:** Komponen standar untuk menampilkan kondisi error halaman atau kegagalan permintaan beserta tombol kembali.
- **Penjelasan Kode:** Memakai `role="alert"`, ikon `AlertCircle`, palet `bg-brand-tint border-brand`, dan tombol `TactileButton` varian `neutral`.

##### 6. `resources/js/Components/UI/PageSkeleton.jsx` `[BARU]`

```jsx
import React from 'react';

export default function PageSkeleton({ rows = 3, label = 'Memuat data...' }) {
    return (
        <div className="space-y-4" aria-busy="true" aria-label={label}>
            <div className="h-8 w-52 rounded-[12px] bg-surface-soft animate-pulse" />
            <div className="space-y-3">
                {Array.from({ length: rows }).map((_, index) => (
                    <div
                        key={index}
                        className="p-5 rounded-[16px] bg-surface-soft border border-border-subtle space-y-2.5 animate-pulse"
                    >
                        <div className="h-4 w-2/5 rounded bg-border-subtle" />
                        <div className="h-3.5 w-4/5 rounded bg-border-subtle" />
                    </div>
                ))}
            </div>
        </div>
    );
}
```

**Penjelasan Kode — `resources/js/Components/UI/PageSkeleton.jsx`**
- **Fungsi & Tujuan:** Menyediakan placeholder pemuatan (*skeleton screen*) yang aksesibel ketika data halaman sedang dimuat.
- **Penjelasan Kode:** Merender `rows` kartu placeholder dengan `aria-busy="true"` dan `animate-pulse` yang otomatis tunduk pada aturan `prefers-reduced-motion` di `resources/css/app.css`.


#### Checkpoint Visual Browser (Bagian A)

Jalankan build aset dan server lokal di dua terminal PowerShell:

```powershell
# Terminal 1: Jalankan server HTTP Laravel
php artisan serve
```

**Penjelasan Kode — Menjalankan Server Laravel Lokal**
- **Fungsi & Tujuan:** Membuka aplikasi web di `http://127.0.0.1:8000` untuk inspeksi visual fase mock.
- **Penjelasan Kode:** `php artisan serve` melayani permintaan HTTP dan rute Inertia yang baru didefinisikan.

```powershell
# Terminal 2: Jalankan Vite Dev Server (HMR React + Tailwind CSS v4)
npm run dev
```

**Penjelasan Kode — Menjalankan Vite Dev Server**
- **Fungsi & Tujuan:** Menyajikan kompilasi langsung berkas `.jsx` dan Tailwind CSS v4 ke browser.
- **Penjelasan Kode:** `npm run dev` memantau perubahan komponen React di `resources/js/` secara *real-time*.

Periksa langsung di browser:
1. Daftar atau masuk sebagai akun Pelajar (via `/register` atau akun yang sudah Anda daftarkan di Modul 01) sehingga diarahkan ke `http://127.0.0.1:8000/learner`.
2. **Cek `LearningPath` (`/learner`):** Pastikan sidebar kiri (`Belajar`, `Kamus`, `Profil`), kartu user + pill `10 XP`, banner `BAGIAN 1` berwarna merah taktil, 4 simpul zig-zag (`completed` hijau, `active` kuning dengan label `MULAI`, `locked` abu-abu, `unpublished` ikon jam), serta `rightRail` kartu **Tingkat 1** dan **Progres Kurikulum** tampil rapi. Ubah lebar jendela ke ukuran ponsel (`< 768px`) untuk memastikan *bottom navigation* muncul dan jalur tidak meluber ke samping.
3. **Cek `Dictionary` (`/learner/kamus`):** Klik tombol **Buka Kamus Bahasa Pasan** atau menu **Kamus** di sidebar. Ketik `bale` di kolom pencarian, lalu klik chip huruf `K` dan `Semua` untuk memastikan filter dan tata letak kartu bekerja mulus.

---

## Bagian B — Backend Nyata & Integrasi

> **Catatan Alur Top-Down (Bagian B):** Integrasi backend disusun dari gerbang HTTP ke lapisan data: **Rute Nyata (`[UBAH → INTEGRASI BACKEND]`) & Controller → FormRequest / Policy / Middleware → Service (`app/Services/`) → Model / Enum / Migration / Seeder**. **Selesaikan seluruh berkas Bagian B terlebih dahulu** sebelum menjalankan tes otomatis di Bagian C.

Setelah tampilan visual dan interaktivitas UI terbukti bersih di browser, kita mengganti sumber data mock menjadi logika bisnis server yang sebenarnya.

### Task 2.4: Integrasi `routes/web.php`, `LearningPathController`, & `DictionaryController` `[UBAH → INTEGRASI BACKEND]` `[BARU]`

#### Tujuan dan Konsep

Sekarang kita menulis dua controller tipis di `app/Http/Controllers/Learner/`:

1. **`LearningPathController.php` (v1):** Mengambil seluruh unit terbit beserta daftar pelajarannya, menghitung status simpul via `AccessControlService`, dan mengirim `units` + `summary` ke `Learner/LearningPath`.
   - *Catatan Konsistensi Increment:* Pada Modul 02 ini `GamificationService` (Modul 06), halaman `QuizPlayer` (Modul 04), dan alur Remedial (Modul 05) belum dihubungkan. Karena itu versi v1 ini membaca total XP langsung dari `XpTransaction::where(...)->sum('xp_amount')` dengan info level dasar `'Pemula Pasan'`, serta mengirim `'quiz' => null` dan `'active_remedials' => []`. Pada Modul 04–06, ketiga bagian tersebut akan disambungkan ke `QuizAttempt`, `activeRemedialsForUnit`, dan `GamificationService`.
2. **`DictionaryController.php`:** Mengambil entri kamus mandiri (`Vocabulary::dictionary()`, yaitu entri dengan `first_lesson_id === null`) yang berstatus `ContentStatus::Published`, menghasilkan daftar huruf awal unik (`letters`), menyaring kata Bahasa Pasan maupun arti Indonesia berdasarkan query `q` dan `letter`, lalu mengurutkan sesuai abjad.

#### Berkas yang Dibuat atau Diubah

- `app/Http/Controllers/Learner/LearningPathController.php` `[BARU]` *(v1)*
- `app/Http/Controllers/Learner/DictionaryController.php` `[BARU]`
- `routes/web.php` `[UBAH → INTEGRASI BACKEND]`

#### Langkah dan Kode Lengkap

##### 1. `routes/web.php` `[UBAH → INTEGRASI BACKEND]`

Hapus impor sementara `Illuminate\Http\Request` dan `Inertia\Inertia` pada `routes/web.php`, lalu impor kedua controller baru:

```php
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
// + TAMBAHKAN: controller Jalur Belajar dan Kamus Digital Learner
use App\Http\Controllers\Learner\DictionaryController;
use App\Http\Controllers\Learner\LearningPathController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;
```

**Penjelasan Kode — Pembaruan Impor di `routes/web.php`**
- **Fungsi & Tujuan:** Menghubungkan `routes/web.php` dengan `LearningPathController` dan `DictionaryController`, sekaligus membersihkan impor mock sementara.
- **Penjelasan Kode:** Menghapus `use Illuminate\Http\Request;` dan `use Inertia\Inertia;` yang tidak lagi dipakai di berkas rute.

Selanjutnya, masih di `routes/web.php`, ganti seluruh closure mock sementara pada grup `learner` dengan kedua rute controller asli:

```php
// ~ UBAH [UBAH -> INTEGRASI BACKEND]: ganti rute mock sementara dengan Controller asli
Route::middleware(['auth', 'role:learner'])->prefix('learner')->name('learner.')->group(function () {
    Route::get('/', [LearningPathController::class, 'index'])->name('home');
    Route::get('/kamus', [DictionaryController::class, 'index'])->name('dictionary');
});
```

**Penjelasan Kode — Integrasi Rute Backend `learner.home` & `learner.dictionary`**
- **Fungsi & Tujuan:** Mengarahkan `/learner` dan `/learner/kamus` ke controller backend nyata di bawah proteksi middleware `auth` dan `role:learner`.
- **Penjelasan Kode:** Penamaan rute (`learner.home` dan `learner.dictionary`) tetap konsisten sehingga seluruh helper `route()` di Redirect maupun Ziggy tetap berjalan tanpa perubahan.
##### 2. `app/Http/Controllers/Learner/LearningPathController.php` `[BARU]` *(v1)*

```php
<?php

namespace App\Http\Controllers\Learner;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\LearnerLessonProgress;
use App\Models\Lesson;
use App\Models\Unit;
use App\Models\XpTransaction;
use App\Services\AccessControlService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LearningPathController extends Controller
{
    public function __construct(
        private AccessControlService $accessControlService,
    ) {
    }

    public function index(Request $request): Response
    {
        $profile = $request->user()->profile;

        $units = Unit::with([
            'lessons' => fn ($q) => $q->orderBy('order_number'),
        ])
            ->where('status', ContentStatus::Published)
            ->orderBy('order_number')
            ->get();

        $completedProgress = LearnerLessonProgress::where('user_id', $profile->id)
            ->where('status', 'completed')
            ->get()
            ->keyBy('lesson_id');

        $totalPublishedLessons = 0;
        $completedPublishedLessons = 0;

        $unitsPayload = $units->map(function (Unit $unit) use (
            $profile,
            $completedProgress,
            &$totalPublishedLessons,
            &$completedPublishedLessons
        ) {
            $unitUnlocked = $this->accessControlService->isUnitUnlocked($profile, $unit);

            $lessonsPayload = $unit->lessons->map(function (Lesson $lesson) use (
                $profile,
                $unitUnlocked,
                $completedProgress,
                &$totalPublishedLessons,
                &$completedPublishedLessons
            ) {
                $isPublished = $lesson->status === ContentStatus::Published;
                if ($isPublished) {
                    $totalPublishedLessons++;
                }

                $progress = $completedProgress->get($lesson->id);
                $isCompleted = $isPublished
                    && $progress
                    && (int) $progress->completed_content_version === (int) $lesson->content_version;

                if ($isCompleted) {
                    $completedPublishedLessons++;
                }

                $nodeStatus = 'locked';
                if (! $isPublished) {
                    $nodeStatus = 'unpublished';
                } elseif ($isCompleted) {
                    $nodeStatus = 'completed';
                } elseif ($unitUnlocked && $this->accessControlService->isLessonUnlocked($profile, $lesson)) {
                    $nodeStatus = 'active';
                }

                return [
                    'id' => $lesson->id,
                    'title' => $lesson->title,
                    'order_number' => $lesson->order_number,
                    'node_status' => $nodeStatus,
                    'best_score' => $progress?->best_score,
                ];
            })->values();

            return [
                'id' => $unit->id,
                'title' => $unit->title,
                'description' => $unit->description,
                'order_number' => $unit->order_number,
                'is_unlocked' => $unitUnlocked,
                'lessons' => $lessonsPayload,
                // v1: status QuizNode dan active_remedials diaktifkan penuh di Modul 04 dan Modul 05
                'quiz' => null,
                'active_remedials' => [],
            ];
        })->values();

        // v1: perhitungan tier level lengkap dipindahkan ke GamificationService di Modul 06
        $totalXp = (int) XpTransaction::where('user_id', $profile->id)->sum('xp_amount');

        return Inertia::render('Learner/LearningPath', [
            'units' => $unitsPayload,
            'summary' => [
                'total_xp' => $totalXp,
                'level' => [
                    'level' => 1,
                    'title' => 'Pemula Pasan',
                    'total_xp' => $totalXp,
                    'current_min_xp' => 0,
                    'next_level_xp' => 50,
                    'progress_percent' => min(100, (int) round(($totalXp / 50) * 100)),
                ],
                'completed_lessons' => $completedPublishedLessons,
                'total_lessons' => $totalPublishedLessons,
            ],
        ]);
    }
}
```

**Penjelasan Kode — `app/Http/Controllers/Learner/LearningPathController.php` (v1)**
- **Fungsi & Tujuan:** Menyusun payload peta jalur belajar dan ringkasan progres Pelajar dari database nyata untuk halaman `/learner`.
- **Penjelasan Kode:**
  - Hanya unit berstatus `ContentStatus::Published` yang dimuat. Pelajaran yang masih `draft` di dalam unit terbit tetap dipetakan sebagai `node_status = 'unpublished'` agar tampil non-interaktif dengan label *Segera hadir*.
  - Penentuan `completed`, `active`, atau `locked` memanfaatkan `AccessControlService` sehingga urutan pelajaran tidak dapat dilewati.
- **Breakdown Query & Skema/Transaksi:**
  - `Unit::with(['lessons' => ...])->where('status', ContentStatus::Published)` melakukan *eager loading* terurut untuk mencegah N+1 query.
  - `LearnerLessonProgress::where('user_id', $profile->id)->where('status', 'completed')->get()->keyBy('lesson_id')` mengambil seluruh riwayat kelulusan pelajar dalam satu query lalu mencocokkan `completed_content_version`.

##### 3. `app/Http/Controllers/Learner/DictionaryController.php` `[BARU]`

```php
<?php

namespace App\Http\Controllers\Learner;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Vocabulary;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DictionaryController extends Controller
{
    public function index(Request $request): Response
    {
        $q = trim((string) $request->query('q', ''));
        $letter = mb_strtoupper(trim((string) $request->query('letter', '')));

        $published = Vocabulary::dictionary()
            ->where('validation_status', ContentStatus::Published)
            ->get();

        $letters = $published
            ->map(fn (Vocabulary $v) => mb_strtoupper(mb_substr($v->pasan_word, 0, 1)))
            ->unique()
            ->sort()
            ->values();

        $vocabularies = $published
            ->filter(function (Vocabulary $v) use ($q, $letter) {
                if ($letter !== '' && mb_strtoupper(mb_substr($v->pasan_word, 0, 1)) !== $letter) {
                    return false;
                }

                return $q === ''
                    || mb_stripos($v->pasan_word, $q) !== false
                    || mb_stripos($v->indonesian_meaning, $q) !== false;
            })
            ->sortBy(fn (Vocabulary $v) => mb_strtolower($v->pasan_word))
            ->map(fn (Vocabulary $v) => [
                'id' => $v->id,
                'pasan_word' => $v->pasan_word,
                'indonesian_meaning' => $v->indonesian_meaning,
                'source_note' => $v->source_note,
            ])
            ->values();

        return Inertia::render('Learner/Dictionary', [
            'vocabularies' => $vocabularies,
            'letters' => $letters,
            'filters' => [
                'q' => $q,
                'letter' => $letter,
            ],
        ]);
    }
}
```

**Penjelasan Kode — `app/Http/Controllers/Learner/DictionaryController.php`**
- **Fungsi & Tujuan:** Melayani halaman Kamus Digital Bahasa Pasan (`/learner/kamus`) dengan jaminan hanya entri kamus terbit yang ditampilkan ke Pelajar.
- **Penjelasan Kode:**
  - `Vocabulary::dictionary()` memanggil scope `whereNull('first_lesson_id')` agar kosakata internal materi pelajaran tidak tercampur dengan entri kamus mandiri, lalu disaring `where('validation_status', ContentStatus::Published)` sesuai Aturan Domain #11.
  - Daftar huruf awal `letters` dihitung dari keseluruhan entri terbit agar chip huruf tidak hilang saat pengguna memfilter satu huruf tertentu.
  - Pencarian `q` bersifat *case-insensitive* (`mb_stripos`) di kedua kolom `pasan_word` dan `indonesian_meaning`, lalu diurutkan alfabetis berdasarkan `pasan_word`.
- **Breakdown Query & Skema/Transaksi:**
  - Menjalankan satu query `SELECT` ke tabel `vocabularies` (`WHERE first_lesson_id IS NULL AND validation_status = 'published'`).

---

### Task 2.5: `AccessControlService` `[BARU]`

#### Tujuan dan Konsep

Aturan pembukaan bagian (`unit_unlocks`), kelulusan pelajaran berbasis `content_version`, pengurutan pelajaran, serta prasyarat Kuis Bagian dan Remedial harus dipusatkan di `app/Services/AccessControlService.php` agar tidak pernah diduplikasi di controller maupun dipercaya dari klien.

#### Berkas yang Dibuat

- `app/Services/AccessControlService.php` `[BARU]`

#### Langkah dan Kode Lengkap

##### 1. `app/Services/AccessControlService.php` `[BARU]`

```php
<?php

namespace App\Services;

use App\Enums\AttemptStatus;
use App\Enums\ContentStatus;
use App\Enums\RemedialStatus;
use App\Models\LearnerLessonProgress;
use App\Models\Lesson;
use App\Models\Profile;
use App\Models\QuizAttempt;
use App\Models\RemedialAssignment;
use App\Models\Unit;
use App\Models\UnitUnlock;

class AccessControlService
{
    public function isUnitUnlocked(Profile $profile, Unit $unit): bool
    {
        return UnitUnlock::where('user_id', $profile->id)
            ->where('unit_id', $unit->id)
            ->exists();
    }

    public function isLessonCompleted(Profile $profile, Lesson $lesson): bool
    {
        return LearnerLessonProgress::where('user_id', $profile->id)
            ->where('lesson_id', $lesson->id)
            ->where('status', 'completed')
            ->where('completed_content_version', $lesson->content_version)
            ->exists();
    }

    public function isLessonUnlocked(Profile $profile, Lesson $lesson): bool
    {
        if ($lesson->status !== ContentStatus::Published) {
            return false;
        }

        $unit = $lesson->unit;
        if (! $unit || ! $this->isUnitUnlocked($profile, $unit)) {
            return false;
        }

        if ($lesson->order_number <= 1) {
            return true;
        }

        $previousLesson = Lesson::where('unit_id', $unit->id)
            ->where('order_number', '<', $lesson->order_number)
            ->orderByDesc('order_number')
            ->first();

        if (! $previousLesson) {
            return true;
        }

        return $this->isLessonCompleted($profile, $previousLesson);
    }

    public function activeRemedialsForUnit(Profile $profile, Unit $unit)
    {
        $quiz = $unit->quiz;
        if (! $quiz) {
            return collect();
        }

        $latestAttempt = QuizAttempt::where('user_id', $profile->id)
            ->where('quiz_id', $quiz->id)
            ->whereIn('status', [AttemptStatus::Passed, AttemptStatus::Failed])
            ->orderByDesc('attempt_number')
            ->first();

        if (! $latestAttempt || $latestAttempt->status === AttemptStatus::Passed) {
            return collect();
        }

        return RemedialAssignment::with('lesson:id,title,order_number,unit_id')
            ->where('user_id', $profile->id)
            ->where('quiz_attempt_id', $latestAttempt->id)
            ->orderBy('priority_order')
            ->get();
    }

    public function canStartUnitQuiz(Profile $profile, Unit $unit): array
    {
        $quiz = $unit->quiz;
        if (! $quiz || $quiz->status !== ContentStatus::Published) {
            return ['allowed' => false, 'reason' => 'Kuis Bagian belum diterbitkan.'];
        }

        if (! $this->isUnitUnlocked($profile, $unit)) {
            return ['allowed' => false, 'reason' => 'Bagian ini masih terkunci.'];
        }

        $lessons = $unit->lessons()->orderBy('order_number')->get();
        if ($lessons->count() < 5) {
            return ['allowed' => false, 'reason' => 'Seluruh 5 pelajaran dalam bagian harus tersedia.'];
        }

        foreach ($lessons as $lesson) {
            if ($lesson->status !== ContentStatus::Published || ! $this->isLessonCompleted($profile, $lesson)) {
                return ['allowed' => false, 'reason' => 'Selesaikan seluruh 5 pelajaran pada bagian ini terlebih dahulu.'];
            }
        }

        $activeRemedials = $this->activeRemedialsForUnit($profile, $unit);
        $hasPendingRemedial = $activeRemedials->contains(fn (RemedialAssignment $r) => $r->status !== RemedialStatus::Completed);

        if ($hasPendingRemedial) {
            return ['allowed' => false, 'reason' => 'Selesaikan seluruh pelajaran remedial yang direkomendasikan sebelum mengulang Kuis Bagian.'];
        }

        return ['allowed' => true, 'reason' => null];
    }
}
```

**Penjelasan Kode — `app/Services/AccessControlService.php`**
- **Fungsi & Tujuan:** Menjadi otoritas tunggal di server untuk memeriksa keterbukaan unit, kelulusan pelajaran per versi konten, urutan akses pelajaran, daftar remedial aktif, serta kelayakan memulai Kuis Bagian.
- **Penjelasan Kode:**
  - `isLessonCompleted()` memeriksa `status === 'completed'` sekaligus `completed_content_version === $lesson->content_version` sehingga revisi konten yang diterbitkan ulang Admin otomatis menuntut pelajar menuntaskan versi terbaru.
  - `isLessonUnlocked()` memastikan pelajaran berstatus `Published`, unitnya sudah terbuka di `unit_unlocks`, dan pelajaran sebelumnya (`order_number < current`) sudah selesai.
  - `activeRemedialsForUnit()` dan `canStartUnitQuiz()` memanfaatkan model `QuizAttempt` dan `RemedialAssignment` (yang tabelnya sudah hadir sejak Modul 01) untuk dipakai langsung pada Modul 04 dan Modul 05.
- **Breakdown Query & Skema/Transaksi:**
  - Setiap metode membaca langsung tabel `unit_unlocks`, `learner_lesson_progress`, `lessons`, `quiz_attempts`, dan `remedial_assignments` dengan filter `user_id = $profile->id`.

---

## Bagian C — Verifikasi Akhir

### Task 2.6: Pengujian Otomatis (`LearningPathAndDictionaryTest`) & Uji Browser dengan Data Asli

#### Tujuan dan Konsep

Kita memverifikasi dua kontrak inti Modul 02 lewat Pest 3 (`assertInertia`):
1. Halaman Jalur Belajar (`/learner`) hanya menampilkan unit `published`, menandai Bagian 1 terbuka (`is_unlocked === true`) beserta Pelajaran 1.1 berstatus `active`, serta menjaga unit `draft` tetap tersembunyi.
2. Halaman Kamus (`/learner/kamus`) hanya menampilkan entri kamus mandiri (`first_lesson_id === null`) yang berstatus `published`, menyembunyikan entri `draft`, serta menyaring pencarian `q` dan huruf awal `letter` secara akurat. *(Catatan: pengujian bagian Profil & Papan Skor Top 5 pada `GamificationAndLearnerPagesTest` akan ditambahkan pada Modul 06).*

#### Berkas yang Dibuat

- `tests/Feature/LearningPathAndDictionaryTest.php` `[BARU]`

#### Langkah dan Kode Lengkap

##### 1. `tests/Feature/LearningPathAndDictionaryTest.php` `[BARU]`

```php
<?php

use App\Enums\ContentStatus;
use App\Enums\UserRole;
use App\Models\Profile;
use App\Models\Unit;
use App\Models\User;
use App\Models\Vocabulary;
use Database\Seeders\InitialCurriculumSeeder;
use Database\Seeders\SectionOneContentSeeder;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

test('learning path renders published units with unlocked unit 1 and hides draft units', function () {
    $this->seed([InitialCurriculumSeeder::class, SectionOneContentSeeder::class]);

    Unit::create([
        'title' => 'Unit Draf Rahasia',
        'order_number' => 99,
        'status' => ContentStatus::Draft,
    ]);

    $this->post('/register', [
        'full_name' => 'Pelajar Jalur',
        'email' => 'jalur@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect('/learner');

    $this->get('/learner')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Learner/LearningPath')
        ->has('units', 5)
        ->where('units.0.is_unlocked', true)
        ->where('units.0.lessons.0.node_status', 'active')
        ->where('units.0.lessons.1.node_status', 'locked')
        ->where('units.1.is_unlocked', false)
        ->where('summary.total_lessons', 5)
    );
});

test('dictionary only exposes published standalone vocabularies and supports search and letter filters', function () {
    $this->seed([InitialCurriculumSeeder::class, SectionOneContentSeeder::class]);

    $unit1 = Unit::where('order_number', 1)->firstOrFail();

    Vocabulary::create([
        'unit_id' => $unit1->id,
        'pasan_word' => 'Bale',
        'indonesian_meaning' => 'Rumah',
        'validation_status' => ContentStatus::Published,
    ]);
    Vocabulary::create([
        'unit_id' => $unit1->id,
        'pasan_word' => 'Mange',
        'indonesian_meaning' => 'Pergi',
        'validation_status' => ContentStatus::Published,
    ]);
    Vocabulary::create([
        'unit_id' => $unit1->id,
        'pasan_word' => 'KataDrafRahasia',
        'indonesian_meaning' => 'Belum tervalidasi',
        'validation_status' => ContentStatus::Draft,
    ]);

    $user = User::create(['email' => 'kamus@example.com', 'password' => Hash::make('password123')]);
    Profile::create(['id' => $user->id, 'full_name' => 'Pembaca Kamus', 'role' => UserRole::Learner, 'is_active' => true]);

    $this->actingAs($user);

    // Kosakata milik lesson (first_lesson_id != null) & entri Draft tidak muncul di Kamus
    $this->get('/learner/kamus')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Learner/Dictionary')
        ->has('vocabularies', 2)
        ->where('vocabularies.0.pasan_word', 'Bale')
        ->where('vocabularies.1.pasan_word', 'Mange')
    );

    $this->get('/learner/kamus?q=rumah')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->has('vocabularies', 1)
        ->where('vocabularies.0.pasan_word', 'Bale')
    );

    $this->get('/learner/kamus?letter=M')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->has('vocabularies', 1)
        ->where('vocabularies.0.pasan_word', 'Mange')
    );
});
```

**Penjelasan Kode — `tests/Feature/LearningPathAndDictionaryTest.php`**
- **Fungsi & Tujuan:** Menguji integrasi backend nyata untuk halaman Jalur Belajar (`/learner`) dan Kamus Digital (`/learner/kamus`).
- **Penjelasan Kode:**
  - Tes pertama mendaftarkan akun baru (otomatis membuka Unit 1), menambahkan unit berstatus `Draft`, lalu memastikan `LearningPath` merender tepat 5 unit terbit dengan Pelajaran 1.1 berstatus `active`, Pelajaran 1.2 `locked`, serta `summary.total_lessons === 5`.
  - Tes kedua memverifikasi `SectionOneContentSeeder` (yang memiliki 25 kosakata terikat pelajaran dengan `first_lesson_id !== null`) tidak bocor ke kamus mandiri, entri `Draft` disembunyikan, dan parameter `?q=rumah` maupun `?letter=M` menyaring hasil dengan tepat.
- **Breakdown Query & Skema/Transaksi:**
  - `Unit::create(...)` dan `Vocabulary::create(...)` menulis data uji ke SQLite `:memory:` per test case yang otomatis di-*reset* antar pengujian.

#### Checkpoint Verifikasi Akhir Modul 02

1. Jalankan pengujian Pest dan build aset produksi Vite:

```powershell
php artisan test --filter=LearningPathAndDictionaryTest
php artisan test
npm run build
```

**Penjelasan Kode — Eksekusi Test Suite & Build Frontend**
- **Fungsi & Tujuan:** Membuktikan seluruh fitur Jalur Belajar, Kamus Digital, dan suite tes terdahulu berjalan hijau serta aset React terkompilasi tanpa galat.
- **Penjelasan Kode:** `php artisan test` menjalankan seluruh test suite di SQLite `:memory:`, lalu `npm run build` mengompilasi bundel Vite.

2. **Uji Coba di Browser dengan Data Seeder Asli:**
   - Pastikan database lokal sudah terisi seeder awal (`php artisan migrate:fresh --seed` bila belum), lalu akses `http://127.0.0.1:8000/learner` sebagai Pelajar.
   - Verifikasi seluruh 5 Bagian dari `InitialCurriculumSeeder` tampil, **Bagian 1 (`Identitas, Sapaan & Kata Tanya`)** berstatus **Aktif** dengan Pelajaran 1.1 (`Kata Ganti Tunggal & Jamak Awal`) berlabel **MULAI**, dan Pelajaran 1.2–1.5 berstatus **Terkunci** (`locked`).
   - Buka `http://127.0.0.1:8000/learner/kamus`: secara bawaan seeder awal hanya mengisi kosakata milik pelajaran (`first_lesson_id != null`), sehingga `EmptyState` tampil bersih. Bila Anda ingin melihat kartu kamus dengan data nyata dari MySQL sebelum Panel Kamus Admin dibangun di Modul 08, Anda dapat menyisipkan 1 contoh entri terbit lewat `php artisan tinker`:

```powershell
php artisan tinker --execute="App\Models\Vocabulary::create(['pasan_word' => 'Bale', 'indonesian_meaning' => 'Rumah', 'source_note' => 'Contoh entri kamus', 'validation_status' => App\Enums\ContentStatus::Published]);"
```

**Penjelasan Kode — Menambahkan Contoh Entri Kamus Terbit via Tinker (Opsional)**
- **Fungsi & Tujuan:** Menguji tampilan kartu kosakata, chip huruf `B`, dan pencarian `Bale` di `/learner/kamus` dengan data nyata dari MySQL.
- **Penjelasan Kode:** `Vocabulary::create(...)` tanpa `first_lesson_id` menghasilkan entri kamus mandiri yang otomatis tercakup oleh scope `Vocabulary::dictionary()` dan `validation_status = published`.

---

[Sebelumnya: Modul 01](./01-inc1a-setup-auth-dan-rbac.md) | [Daftar Isi](./00-peta-tutorial-dan-persiapan.md) | [Selanjutnya: Modul 03](./03-inc1c-pelajaran-dan-latihan-interaktif.md)
