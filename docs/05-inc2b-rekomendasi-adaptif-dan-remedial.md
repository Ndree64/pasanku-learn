[Sebelumnya: Modul 04](./04-inc2a-kuis-unit-dan-buka-bagian-berikutnya.md) | [Daftar Isi](./00-peta-tutorial-dan-persiapan.md) | [Selanjutnya: Modul 06](./06-inc2c-gamifikasi-profil-dan-papan-skor.md)

# Modul 05 (Increment 2B): Rekomendasi Adaptif dan Remedial

Pada **Increment 2A** (Modul 04), Pelajar sudah dapat mengerjakan Kuis Bagian dan otomatis membuka Bagian berikutnya saat nilai mencapai $\ge 75$. Namun ketika Pelajar gagal pada Kuis Bagian (`skor < 75`), sistem belum mengarahkan Pelajar untuk memperbaiki pelajaran yang menjadi sumber kesalahannya.

Pada **Increment 2B** ini, kita membangun fitur inti **Rekomendasi Adaptif Rule-Based & Remedial** dengan pendekatan **Top-Down per Fitur (Frontend-First, Opsi 3)**:
1. **Bagian A (Frontend First):** Memastikan tampilan status `remedial_blocked` & kartu **Rekomendasi Remedial Bagian** pada `LearningPath.jsx` serta dukungan mode `?mode=remedial&assignment={id}` & kartu hasil remedial pada `LessonPlayer.jsx`, lalu menyambungkannya ke *mock route* sementara untuk inspeksi visual di browser (*Checkpoint Visual Browser*).
2. **Bagian B (Backend Nyata & Integrasi):** Memanfaatkan tabel `remedial_assignments`, kolom mode remedial pada `lesson_activity_progress`/`lesson_attempts`, Enum `RemedialStatus`, dan Model `RemedialAssignment` yang sudah tersedia sejak Modul 01; membangun `RecommendationService` (*rule-based* maksimal 3 pelajaran urut `error_count DESC, order_number ASC`), menyambungkannya ke `QuizService` (v2) dan `AccessControlService` (blokir kuis ulang `422`), mengaktifkan penyelesaian remedial terpisah pada `LearningService` (v2) & `LessonController`, memperbarui `LearningPathController`, dan menghapus *mock route* di `routes/web.php`.
3. **Bagian C (Verifikasi Akhir):** Menulis `RecommendationServiceTest`, melengkapi `QuizAndRemedialTest` (v2), dan menguji siklus penuh gagal kuis $\rightarrow$ remedial $\rightarrow$ lulus kuis di browser.

```mermaid
flowchart TD
    Q["Kuis Bagian Selesai (Skor < 75)"] --> R["RecommendationService::generateFromFailedQuiz()"]
    R -->|"error_count DESC, order_number ASC, maks. 3"| RA["Simpan 1-3 RemedialAssignment (pending)"]
    RA --> B["AccessControlService memblokir retake kuis (422 / remedial_blocked)"]
    B --> LP["LearningPath & QuizPlayer tampilkan kartu Rekomendasi Remedial"]
    LP -->|"Buka ?mode=remedial&assignment={id}"| L["LearningService::startOrResumeAttempt() -> in_progress"]
    L --> F["Selesai & Lulus (>= 75): status = completed, best_score reguler utuh"]
    F -->|"Semua remedial selesai?"| C{"Cek activeRemedialsForUnit"}
    C -->|"Belum"| LP
    C -->|"Sudah semua"| U["Kuis Bagian terbuka kembali untuk retake"]
```

**Penjelasan Kode — Diagram Alur Remedial Adaptif**
- **Fungsi & Tujuan:** Memvisualisasikan siklus tertutup Increment 2B dari kegagalan kuis (`skor < 75`) hingga pembukaan kembali Kuis Bagian setelah seluruh tugas remedial tuntas.
- **Penjelasan Kode:** `RecommendationService` membentuk maksimal 3 `RemedialAssignment`, `AccessControlService` memblokir pengulangan kuis selama remedial belum selesai, `LearningService` menjalankan mode `?mode=remedial&assignment={id}` secara terpisah dari progres reguler, dan kuis terbuka kembali setelah semua tugas berstatus `completed`.
- **Breakdown Query & Skema/Transaksi:** Representasi alur transaksi `QuizService::submitAttempt()`, `LearningService::startOrResumeAttempt()`, dan `LearningService::finishAttempt()`.

> **Cakupan Increment 2B (*Zero Forward-Reference Error*):**
> - Hadiah **+5 XP Remedial** dan lencana **`Pantang Menyerah`** (`comeback_learner`) dari `GamificationService` akan disambungkan pada **Increment 2C (Modul 06)**.

Buat branch Git baru khusus Increment 2B dari branch `inc-2a-unit-quiz`:

```powershell
git checkout -b inc-2b-remedial-adaptif
```

**Penjelasan Kode — Persiapan Branch Git Increment 2B**
- **Fungsi & Tujuan:** Mengisolasi seluruh pekerjaan UI, layanan rekomendasi, pemblokiran kuis ulang, dan mode remedial pada branch `inc-2b-remedial-adaptif`.
- **Penjelasan Kode:** `git checkout -b inc-2b-remedial-adaptif` membuat sekaligus berpindah ke branch baru berbasis state akhir Increment 2A.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query atau transaksi database pada pembuatan branch Git.

---

## Bagian A (Frontend First): Kartu Remedial, Mode Remedial `LessonPlayer`, & Mock Route

> **Catatan Alur Top-Down (Bagian A):** Fitur pada bagian ini disusun dari atas ke bawah: **Rute & Data Dummy (`[SEMENTARA / MOCK]`) → Halaman Utama (`Pages/`) → Layout & Komponen Pendukung**. Karena halaman utama mengimpor komponen yang ditulis di langkah akhir Bagian A, **selesaikan seluruh berkas Bagian A terlebih dahulu**, lalu jalankan **Checkpoint Visual Browser**.

### Tujuan dan Konsep

Sebelum menulis logika rekomendasi di backend, kita pastikan seluruh komponen UI remedial siap dan dapat dipratinjau di browser:
1. **`resources/js/Pages/Learner/LearningPath.jsx` `[UBAH]`:** Memastikan `QuizNode` menampilkan keterangan *Terkunci sementara hingga remedial selesai* saat `status === 'remedial_blocked'` dan merender kartu **Rekomendasi Remedial Bagian** berisi skor kuis terakhir, `Prioritas #1..#3`, jumlah kesalahan, badge `Selesai`, serta tombol **Mulai Remedial**.
2. **`resources/js/Pages/Learner/LessonPlayer.jsx` `[UBAH]`:** Memastikan mode `?mode=remedial&assignment={id}` menampilkan bilah progres aksen emas berawalan `Remedial ` serta kartu hasil selesai remedial (skor, badge kelulusan, slot `+5 XP` & lencana baru untuk Modul 06, pembahasan soal, dan tombol kembali ke `/learner`).
3. **`routes/web.php` `[SEMENTARA / MOCK]`:** Menambahkan rute pratinjau sementara untuk memverifikasi tampilan kartu remedial dan alur mode remedial secara interaktif di browser.

### Berkas yang Dibuat atau Diubah (Bagian A)

- `resources/js/Pages/Learner/LearningPath.jsx` `[UBAH]`
- `resources/js/Pages/Learner/LessonPlayer.jsx` `[UBAH]`
- `routes/web.php` `[SEMENTARA / MOCK]`

### Langkah dan Kode Lengkap (Bagian A)

#### Task 5.1: Route Mock Sementara di `routes/web.php` `[SEMENTARA / MOCK]`

Tambahkan impor sementara `Inertia\Inertia` di bagian atas `routes/web.php` serta blok rute pratinjau di dalam grup `learner` (tepat **di atas** `Route::get('/lessons/{lesson}', ...)` agar URL `/learner/lessons/mock-remedial` tidak tertangkap route model binding `Lesson`):

```php
// + TAMBAHKAN sementara import Inertia di atas routes/web.php untuk mock Bagian A
use Inertia\Inertia;
```

**Penjelasan Kode — `routes/web.php` (Impor `Inertia` Sementara)**
- **Fungsi & Tujuan:** Menyediakan helper `Inertia::render(...)` untuk blok mock sementara Bagian A.
- **Penjelasan Kode:** Akan dihapus kembali pada Task 5.5 setelah integrasi backend selesai.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query pada blok impor.

```php
Route::middleware(['auth', 'role:learner'])->prefix('learner')->name('learner.')->group(function () {
    Route::get('/', [LearningPathController::class, 'index'])->name('home');

    // [SEMENTARA / MOCK] Route pratinjau kartu remedial & mode remedial di browser (hapus di Bagian B)
    Route::get('/remedial-preview', function () {
        return Inertia::render('Learner/LearningPath', [
            'units' => [
                [
                    'id' => 'mock-unit-1',
                    'title' => 'Identitas, Sapaan & Kata Tanya',
                    'description' => 'Simulasi tampilan kartu Rekomendasi Remedial Bagian 1.',
                    'order_number' => 1,
                    'is_unlocked' => true,
                    'lessons' => [
                        ['id' => 'l1', 'title' => 'Kata Ganti Tunggal & Jamak Awal', 'order_number' => 1, 'node_status' => 'completed', 'best_score' => 100],
                        ['id' => 'l2', 'title' => "Kata Ganti Jamak & Sandang 'i'", 'order_number' => 2, 'node_status' => 'completed', 'best_score' => 90],
                        ['id' => 'l3', 'title' => 'Salam Harian & Respon Sopan', 'order_number' => 3, 'node_status' => 'completed', 'best_score' => 100],
                        ['id' => 'l4', 'title' => 'Tanya Kabar, Keberadaan & Pamit', 'order_number' => 4, 'node_status' => 'completed', 'best_score' => 85],
                        ['id' => 'l5', 'title' => 'Kata Tanya & Perkenalan Diri', 'order_number' => 5, 'node_status' => 'completed', 'best_score' => 100],
                    ],
                    'quiz' => [
                        'id' => 'mock-quiz-1',
                        'title' => 'Kuis Bagian 1: Identitas, Sapaan & Kata Tanya',
                        'status' => 'remedial_blocked',
                        'latest_failed_score' => 55,
                    ],
                    'active_remedials' => [
                        [
                            'id' => 'mock-rem-1',
                            'lesson_id' => 'mock-remedial',
                            'lesson_title' => 'Kata Tanya & Perkenalan Diri',
                            'lesson_order' => 5,
                            'error_count' => 3,
                            'priority_order' => 1,
                            'status' => 'pending',
                        ],
                        [
                            'id' => 'mock-rem-2',
                            'lesson_id' => 'mock-remedial',
                            'lesson_title' => "Kata Ganti Jamak & Sandang 'i'",
                            'lesson_order' => 2,
                            'error_count' => 2,
                            'priority_order' => 2,
                            'status' => 'in_progress',
                        ],
                        [
                            'id' => 'mock-rem-3',
                            'lesson_id' => 'mock-remedial',
                            'lesson_title' => 'Tanya Kabar, Keberadaan & Pamit',
                            'lesson_order' => 4,
                            'error_count' => 1,
                            'priority_order' => 3,
                            'status' => 'completed',
                        ],
                    ],
                ],
            ],
            'summary' => [
                'total_xp' => 0,
                'level' => [
                    'level' => 1,
                    'title' => 'Pemula Pasan',
                    'total_xp' => 0,
                    'current_min_xp' => 0,
                    'next_level_xp' => 50,
                    'progress_percent' => 0,
                ],
                'completed_lessons' => 5,
                'total_lessons' => 5,
            ],
        ]);
    })->name('remedial.preview');

    Route::get('/lessons/mock-remedial', function () {
        return Inertia::render('Learner/LessonPlayer', [
            'lesson' => [
                'id' => 'mock-remedial',
                'title' => 'Kata Tanya & Perkenalan Diri',
                'description' => 'Simulasi mode remedial.',
                'objective' => 'Mengulang materi kata tanya.',
                'order_number' => 5,
                'unit_title' => 'Identitas, Sapaan & Kata Tanya',
                'unit_order' => 1,
            ],
            'attempt' => [
                'id' => 'mock-rem-attempt-1',
                'attempt_number' => 1,
                'attempt_type' => 'remedial',
                'remedial_assignment_id' => request()->query('assignment', 'mock-rem-1'),
            ],
            'activities' => [
                [
                    'id' => 'mock-act-1',
                    'activity_type' => 'material',
                    'title' => 'Kartu Materi Remedial: Kata Tanya Dasar',
                    'instruction' => 'Tinjau ulang kosakata kunci berikut sebelum menjawab latihan.',
                    'order_number' => 1,
                    'is_required' => true,
                    'material' => [
                        'id' => 'mock-mat-1',
                        'content' => "Bedakan kata tunjuk 'tii' (ini) dan 'tee' (itu).",
                        'explanation' => 'Catatan Baca: tii = ini, tee = itu.',
                        'vocabularies' => [
                            ['id' => 'v1', 'pasan_word' => 'apa tii?', 'indonesian_meaning' => 'apa ini?', 'category' => 'Kata Tanya'],
                            ['id' => 'v2', 'pasan_word' => 'apa tee?', 'indonesian_meaning' => 'apa itu?', 'category' => 'Kata Tanya'],
                        ],
                        'examples' => [
                            ['id' => 'ex1', 'pasan_text' => 'Ikau isai?', 'indonesian_translation' => 'Siapa engkau?'],
                        ],
                    ],
                    'questions' => [],
                ],
                [
                    'id' => 'mock-act-2',
                    'activity_type' => 'exercise',
                    'title' => 'Latihan Remedial 1.5',
                    'instruction' => 'Jawab soal berikut untuk menuntaskan remedial.',
                    'order_number' => 2,
                    'is_required' => true,
                    'material' => null,
                    'questions' => [
                        [
                            'id' => 'mock-rq-1',
                            'question_type' => 'multiple_choice',
                            'question_text' => "Apa arti pertanyaan 'apa tii?'",
                            'question_data' => [
                                'options' => [
                                    ['id' => 'A', 'label' => 'Siapa?'],
                                    ['id' => 'B', 'label' => 'Apa ini?'],
                                    ['id' => 'C', 'label' => 'Apa itu?'],
                                ],
                            ],
                            'points' => 100,
                            'order_number' => 1,
                        ],
                    ],
                ],
            ],
            'completed_activity_ids' => [],
            'submitted_responses' => [],
            'mode' => 'remedial',
        ]);
    });

    Route::post('/lessons/mock-remedial/activities/{activity}/complete', fn () => back());
    Route::post('/lessons/mock-remedial/responses', fn () => back()->with('lesson_feedback', [
        'question_id' => 'mock-rq-1',
        'is_correct' => true,
        'earned_points' => 100,
        'max_points' => 100,
        'explanation' => "'apa tii?' berarti Apa ini?.",
    ]));
    Route::post('/lessons/mock-remedial/finish', fn () => back()->with('lesson_result', [
        'score' => 100,
        'status' => 'passed',
        'xp_awarded' => 0,
        'new_badges' => [],
        'review_items' => [
            [
                'question_id' => 'mock-rq-1',
                'question_text' => "Apa arti pertanyaan 'apa tii?'",
                'is_correct' => true,
                'earned_points' => 100,
                'max_points' => 100,
                'explanation' => "'apa tii?' berarti Apa ini?.",
            ],
        ],
    ]));

    Route::get('/lessons/{lesson}', [LessonController::class, 'show'])->name('lessons.show');
```

**Penjelasan Kode — `routes/web.php` (`[SEMENTARA / MOCK]` Rute Remedial)**
- **Fungsi & Tujuan:** Memungkinkan inspeksi visual kartu `Rekomendasi Remedial Bagian`, status `remedial_blocked`, serta sesi `LessonPlayer` mode `?mode=remedial&assignment={id}` sebelum integrasi backend.
- **Penjelasan Kode:**
  - `/learner/remedial-preview` merender `LearningPath` lengkap dengan `summary.level`, 3 item remedial (`pending`, `in_progress`, `completed`), dan skor kuis gagal `55`.
  - `/learner/lessons/mock-remedial` ditempatkan di atas `/lessons/{lesson}` sehingga klik **Mulai Remedial** langsung membuka `LessonPlayer` dengan `mode === 'remedial'`.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query atau penulisan ke MySQL; seluruh state disimulasikan di memori PHP.

---

#### Task 5.2: Memperbarui `LearningPath.jsx` `[UBAH]` (Status `remedial_blocked` & Kartu Rekomendasi Remedial)

Buka `resources/js/Pages/Learner/LearningPath.jsx` `[UBAH]`, pastikan ikon `AlertTriangle` sudah diimpor, keterangan `remedial_blocked` ada di `QuizNode`, dan kartu **Rekomendasi Remedial Bagian** terpasang tepat di bawah `<QuizNode unit={unit} />`:

```jsx
import React from 'react';
import { Head, Link } from '@inertiajs/react';
// ~ PASTIKAN ikon AlertTriangle tersedia untuk kartu Rekomendasi Remedial
import { Play, Check, Lock, Clock, Trophy, Star, Sparkles, AlertTriangle, BookMarked } from 'lucide-react';
import AppLayout from '../../Layouts/AppLayout';
```

**Penjelasan Kode — `resources/js/Pages/Learner/LearningPath.jsx` (Impor `AlertTriangle`)**
- **Fungsi & Tujuan:** Mengimpor ikon peringatan `AlertTriangle` untuk mendampingi judul kartu Rekomendasi Remedial agar status peringatan tidak hanya bergantung pada warna.
- **Penjelasan Kode:** Memastikan `AlertTriangle` ikut terimpor dari `lucide-react`.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query database pada impor komponen ikon React.

```jsx
            {status === 'unpublished' && (
                <span className="mt-1 text-xs text-ink-soft">Segera hadir (sedang disiapkan)</span>
            )}
            {/* ~ PASTIKAN pesan kunci sementara tampil saat remedial_blocked */}
            {status === 'remedial_blocked' && (
                <span className="mt-1 text-xs font-semibold text-brand">
                    Terkunci sementara hingga remedial selesai
                </span>
            )}
        </div>
    );
}
```

**Penjelasan Kode — `resources/js/Pages/Learner/LearningPath.jsx` (`QuizNode` Status `remedial_blocked`)**
- **Fungsi & Tujuan:** Memberi penjelasan teks langsung di bawah simpul Kuis Bagian saat akses ulang kuis sedang diblokir oleh tugas remedial yang belum tuntas.
- **Penjelasan Kode:** Menampilkan pesan `Terkunci sementara hingga remedial selesai` dengan warna `text-brand` apabila `quiz.status === 'remedial_blocked'`.
- **Breakdown Query & Skema/Transaksi:** Membaca nilai `unit.quiz.status` dari props Inertia tanpa query di sisi klien.

```jsx
                                    <QuizNode unit={unit} />
                                </div>

                                {/* ~ PASTIKAN Kartu Remedial tampil jika Kuis Bagian gagal */}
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
```

**Penjelasan Kode — `resources/js/Pages/Learner/LearningPath.jsx` (Kartu Rekomendasi Remedial)**
- **Fungsi & Tujuan:** Menampilkan daftar prioritas pelajaran remedial di halaman utama Pelajar beserta skor kuis gagal terakhir, jumlah kesalahan, badge `Selesai`, dan tombol aksi ke mode remedial.
- **Penjelasan Kode:**
  - Blok hanya muncul ketika `unit.active_remedials?.length > 0`.
  - Setiap item menampilkan `Prioritas #1..#3`, jumlah kesalahan kuis, judul pelajaran, badge hijau berikon `Check` bila `r.status === 'completed'`, atau tombol `TactileButton` varian `accent` (`min-h-11`) menuju `/learner/lessons/${r.lesson_id}?mode=remedial&assignment=${r.id}`.
- **Breakdown Query & Skema/Transaksi:** Komponen presentasi React murni; membaca array `unit.active_remedials` dan `unit.quiz.latest_failed_score` dari Inertia props.

---

#### Task 5.3: Memperbarui `LessonPlayer.jsx` `[UBAH]` (Dukungan Mode Remedial & Kartu Hasil Remedial)

Buka `resources/js/Pages/Learner/LessonPlayer.jsx` `[UBAH]`, pastikan komponen menerima prop `mode`, menyetel bilah progres `FocusLayout` khusus mode remedial (`progressTone="accent"` & awalan label `Remedial `), dan menampilkan kartu hasil selesai remedial:

```jsx
export default function LessonPlayer({
    lesson,
    attempt,
    activities,
    completed_activity_ids,
    submitted_responses,
    // ~ PASTIKAN prop mode tersedia ('regular' | 'remedial')
    mode,
}) {
```

**Penjelasan Kode — `resources/js/Pages/Learner/LessonPlayer.jsx` (Prop `mode`)**
- **Fungsi & Tujuan:** Menerima indikator mode sesi (`'regular'` atau `'remedial'`) dari `LessonController` agar tampilan pemutar pelajaran menyesuaikan konteks pengerjaan.
- **Penjelasan Kode:** Prop `mode` didestrukturisasi di signature komponen utama `LessonPlayer`.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query pada deklarasi prop React.

```jsx
    return (
        <FocusLayout
            closeHref="/learner"
            progressValue={lessonResult ? totalSteps : totalSteps > 0 ? stepIndex + 1 : 1}
            progressMax={Math.max(1, totalSteps)}
            // ~ PASTIKAN progressTone dan progressLabel membedakan mode remedial vs reguler
            progressTone={mode === 'remedial' ? 'accent' : 'success'}
            progressLabel={
                totalSteps > 0
                    ? `${mode === 'remedial' ? 'Remedial ' : ''}${stepIndex + 1} / ${totalSteps}`
                    : 'Kosong'
            }
        >
            <Head title={lesson.title} />

            {totalSteps === 0 ? (
                <EmptyState
                    title="Materi pelajaran belum tersedia"
                    description="Pelajaran ini belum memiliki aktivitas materi maupun latihan."
                    actionLabel="Kembali ke Jalur Belajar"
                    actionHref="/learner"
                />
            ) : lessonResult ? (
                <div className="bg-surface border border-border-subtle rounded-[20px] shadow-focal p-6 sm:p-8 space-y-6 animate-slide-up">
                    <div className="text-center space-y-3">
                        <StatusBadge
                            status={lessonResult.status}
                            labelOverride={lessonResult.status === 'passed' ? 'Lulus Pelajaran' : 'Belum Lulus (Min. 75)'}
                        />
                        <h1 className="font-display text-4xl font-bold text-ink">
                            {lessonResult.score} / 100
                        </h1>
                        {lessonResult.xp_awarded > 0 && (
                            <span className="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-[10px] bg-accent text-ink text-sm font-bold">
                                <Sparkles className="w-4 h-4" aria-hidden="true" />
                                +{lessonResult.xp_awarded} XP
                            </span>
                        )}
                    </div>
```

**Penjelasan Kode — `resources/js/Pages/Learner/LessonPlayer.jsx` (Mode Remedial & Kartu Hasil)**
- **Fungsi & Tujuan:** Membedakan secara visual sesi remedial dari sesi pelajaran reguler serta merender kartu hasil kelulusan remedial (`>= 75`).
- **Penjelasan Kode:**
  - `FocusLayout` menggunakan `progressTone="accent"` (kuning emas) dan label `Remedial 1 / N` ketika `mode === 'remedial'`.
  - Kartu `lessonResult` menampilkan `StatusBadge`, skor akhir, slot `+{lessonResult.xp_awarded} XP` (akan aktif dengan `+5 XP` setelah Modul 06), lencana baru (`new_badges`), pembahasan soal, serta tombol kembali ke `/learner` (atau `Ulangi Latihan` jika `< 75`).
- **Breakdown Query & Skema/Transaksi:** Seluruh aksi kirim aktivitas/jawaban mengarah ke endpoint `/learner/lessons/{lesson}/...` dengan `attempt.id` milik sesi remedial yang sedang aktif.

---

#### Task 5.4: Checkpoint Visual Browser (Bagian A)

Kompilasi aset frontend lalu jalankan server lokal:

```powershell
npm run build
php artisan serve
```

**Penjelasan Kode — Checkpoint Visual Browser (Bagian A)**
- **Fungsi & Tujuan:** Memastikan `LearningPath.jsx` dan `LessonPlayer.jsx` terkompilasi bersih dan dapat diinspeksi langsung di browser.
- **Penjelasan Kode:** `npm run build` membundel JSX dan Tailwind CSS v4, lalu `php artisan serve` menyajikan aplikasi di `http://127.0.0.1:8000`.
- **Breakdown Query & Skema/Transaksi:** Tidak ada operasi database pada proses build.

**Daftar Periksa Visual di Browser (Login sebagai Pelajar, lalu buka `http://127.0.0.1:8000/learner/remedial-preview`):**
1. Periksa simpul **Evaluasi Bagian 1**: pastikan tampil terkunci dengan teks **`Terkunci sementara hingga remedial selesai`**.
2. Periksa kartu **`Rekomendasi Remedial Bagian 1`**: pastikan tampil badge **`Skor Kuis Terakhir: 55 / 100`**, tiga item prioritas `#1..#3` dengan jumlah kesalahan masing-masing, badge hijau **`Selesai`** pada item ke-3, dan tombol **`Mulai Remedial`** pada item ke-1 dan ke-2.
3. Klik **`Mulai Remedial`** pada Prioritas `#1`: pastikan URL menjadi `/learner/lessons/mock-remedial?mode=remedial&assignment=mock-rem-1`, bilah progres `FocusLayout` berwarna kuning aksen dengan label **`Remedial 1 / 2`**, lalu selesaikan materi dan soal latihan hingga melihat kartu hasil **`Lulus Pelajaran` (`100 / 100`)**.

---

## Bagian B (Backend Nyata & Integrasi): `RecommendationService`, Pemblokiran Retake & Mode Remedial

> **Catatan Alur Top-Down (Bagian B):** Integrasi backend disusun dari gerbang HTTP ke lapisan data: **Rute Nyata (`[UBAH → INTEGRASI BACKEND]`) & Controller → FormRequest / Policy / Middleware → Service (`app/Services/`) → Model / Enum / Migration / Seeder**. **Selesaikan seluruh berkas Bagian B terlebih dahulu** sebelum menjalankan tes otomatis di Bagian C.

### Tujuan dan Konsep

Seluruh tabel remedial (`remedial_assignments`), kolom pemisah mode (`lesson_activity_progress.progress_type`, `lesson_activity_progress.remedial_assignment_id`, `lesson_attempts.attempt_type`, `lesson_attempts.remedial_assignment_id`), Enum `RemedialStatus`, dan Model `RemedialAssignment` (beserta relasinya di `LessonActivityProgress`, `LessonAttempt`, `QuizAttempt`, dan `Profile`) **sudah dibuat utuh sejak Modul 01** (migrasi `2026_01_01_000004`). Ringkasannya:

| Komponen | Lokasi yang Sudah Tersedia dari Modul 01 | Peran di Modul 05 |
| --- | --- | --- |
| **Tabel & Kolom** | `remedial_assignments`, `lesson_activity_progress` (`progress_type`, `remedial_assignment_id`), `lesson_attempts` (`attempt_type`, `remedial_assignment_id`) (`000004`) | Menyimpan daftar remedial dan mengisolasi progres remedial dari reguler |
| **Enum & Model** | `App\Enums\RemedialStatus`, `App\Models\RemedialAssignment`, relasi pada `QuizAttempt`, `LessonAttempt`, `LessonActivityProgress`, `Profile` | *Enum casting* (`pending`, `in_progress`, `completed`) dan query relasi Eloquent |

Pada Bagian B ini kita membangun logika bisnis dan menyambungkan seluruh alur remedial di backend:
1. **`RecommendationService` `[BARU]`:** Mengelompokkan jawaban kuis salah (`is_correct = false`) per `primary_lesson_id`, mengurutkan berdasarkan `error_count DESC` lalu *tie-breaker* `order_number ASC`, dan mengambil maksimal **3 pelajaran** (`->take(3)`).
2. **`QuizService` `[UBAH]` (v2) & `AccessControlService` `[UBAH]`:** Menyuntikkan `RecommendationService` ke `QuizService` untuk membentuk tugas remedial saat skor kuis `< 75`, serta memastikan `AccessControlService::activeRemedialsForUnit()` dan `canStartUnitQuiz()` memblokir kuis ulang (`422`) selama ada remedial yang belum `Completed`.
3. **`LearningService` `[UBAH]` (v2) & `LessonController` `[UBAH]`:** Mengaktifkan transisi `Pending -> InProgress` serta penyelesaian `RemedialAssignment -> Completed` pada mode `?mode=remedial&assignment={id}` **tanpa** menimpa `LearnerLessonProgress::best_score` milik mode reguler.
4. **`LearningPathController` `[UBAH]` & `routes/web.php` `[UBAH → INTEGRASI BACKEND]`:** Menghitung `$activeRemedials`, `$latestFailedQuizScore`, dan status `'remedial_blocked'` untuk `/learner`, serta membersihkan rute `[SEMENTARA / MOCK]`.

### Berkas yang Dibuat atau Diubah (Bagian B)

- `app/Services/RecommendationService.php` `[BARU]`
- `app/Services/AccessControlService.php` `[UBAH]`
- `app/Services/QuizService.php` `[UBAH]` *(v2: tambah `RecommendationService`)*
- `app/Services/LearningService.php` `[UBAH]` *(v2: aktifkan penyelesaian `RemedialAssignment`)*
- `app/Http/Controllers/Learner/LessonController.php` `[UBAH]`
- `app/Http/Controllers/Learner/LearningPathController.php` `[UBAH]`
- `routes/web.php` `[UBAH → INTEGRASI BACKEND]`

### Langkah dan Kode Lengkap (Bagian B)

#### Task 5.5: `LessonController`, `LearningPathController`, & Integrasi Rute `[UBAH → INTEGRASI BACKEND]`

1. Buka `app/Http/Controllers/Learner/LessonController.php` `[UBAH]` dan pastikan penanganan `?mode=remedial&assignment={id}` serta pemisahan progres aktivitas per mode aktif dengan benar (blok ini sudah disiapkan kompatibel di Modul 03 dan kini aktif dipakai oleh `RemedialAssignment` nyata):

```php
        $profile = $request->user()->profile;
        // ~ PASTIKAN deteksi mode remedial dan validasi kepemilikan RemedialAssignment
        $mode = $request->query('mode') === 'remedial' ? 'remedial' : 'regular';
        $assignmentId = $request->query('assignment');
        $remedial = null;

        if ($mode === 'remedial') {
            $remedial = RemedialAssignment::where('id', $assignmentId)
                ->where('user_id', $profile->id)
                ->where('lesson_id', $lesson->id)
                ->firstOrFail();
        } else {
            if (! $this->accessControlService->isLessonUnlocked($profile, $lesson)) {
                abort(403, 'Selesaikan lesson sebelumnya terlebih dahulu.');
            }
        }

        $attempt = $this->learningService->startOrResumeAttempt($profile, $lesson, $mode, $remedial);
```

**Penjelasan Kode — `app/Http/Controllers/Learner/LessonController.php` (Mode Remedial di `show`)**
- **Fungsi & Tujuan:** Memvalidasi bahwa parameter `assignment` pada `?mode=remedial&assignment={id}` benar-benar milik Pelajar aktif dan menunjuk `$lesson->id` yang sesuai (`404` bila tidak sah).
- **Penjelasan Kode:** Mengunci nilai `$mode` ke `'remedial'` atau `'regular'`, lalu meneruskan `$mode` dan `$remedial` ke `LearningService::startOrResumeAttempt()` serta menyaring `LessonActivityProgress` berdasarkan `progress_type = $mode` dan `remedial_assignment_id = $remedial?->id`.
- **Breakdown Query & Skema/Transaksi:** `RemedialAssignment::where('id', $assignmentId)->where('user_id', $profile->id)->where('lesson_id', $lesson->id)->firstOrFail()` mencegah Pelajar mengakses ID remedial milik pengguna atau pelajaran lain.

2. Buka `app/Http/Controllers/Learner/LearningPathController.php` `[UBAH]`, tambahkan perhitungan `$activeRemedials`, `$latestFailedQuizScore`, status `'remedial_blocked'`, dan payload `active_remedials` di dalam loop unit `index()`:

```php
            })->values();

            // + TAMBAHKAN pengambilan remedial aktif dan skor kuis gagal terakhir
            $activeRemedials = $this->accessControlService->activeRemedialsForUnit($profile, $unit);
            $latestFailedQuizScore = null;

            if ($activeRemedials->isNotEmpty()) {
                $latestFailedQuizScore = QuizAttempt::find($activeRemedials->first()->quiz_attempt_id)?->score;
            }

            $quiz = $unit->quiz;
            $quizStatus = 'locked';
            if (! $quiz || $quiz->status !== ContentStatus::Published) {
                $quizStatus = 'unpublished';
            } elseif ($passedQuizIds->contains($quiz->id)) {
                $quizStatus = 'completed';
            } else {
                $eligibility = $this->accessControlService->canStartUnitQuiz($profile, $unit);
                if ($eligibility['allowed']) {
                    $quizStatus = 'active';
                // + TAMBAHKAN status remedial_blocked saat masih ada remedial tertunda
                } elseif ($activeRemedials->contains(fn ($r) => $r->status->value !== 'completed')) {
                    $quizStatus = 'remedial_blocked';
                }
            }

            return [
                'id' => $unit->id,
                'title' => $unit->title,
                'description' => $unit->description,
                'order_number' => $unit->order_number,
                'is_unlocked' => $unitUnlocked,
                'lessons' => $lessonsPayload,
                'quiz' => $quiz ? [
                    'id' => $quiz->id,
                    'title' => $quiz->title,
                    'status' => $quizStatus,
                    // ~ UBAH isi skor gagal terakhir ke payload quiz
                    'latest_failed_score' => $latestFailedQuizScore,
                ] : null,
                // ~ UBAH isi daftar active_remedials ke payload unit
                'active_remedials' => $activeRemedials->map(fn ($r) => [
                    'id' => $r->id,
                    'lesson_id' => $r->lesson_id,
                    'lesson_title' => $r->lesson?->title,
                    'lesson_order' => $r->lesson?->order_number,
                    'error_count' => $r->error_count,
                    'priority_order' => $r->priority_order,
                    'status' => $r->status->value,
                ])->values(),
            ];
        })->values();
```

**Penjelasan Kode — `app/Http/Controllers/Learner/LearningPathController.php` (`active_remedials` & `remedial_blocked`)**
- **Fungsi & Tujuan:** Mengirimkan daftar tugas remedial aktif per unit, skor kuis gagal terakhir, dan status `'remedial_blocked'` ke `LearningPath.jsx`.
- **Penjelasan Kode:** Memanggil `AccessControlService::activeRemedialsForUnit()` dan menandai `quizStatus = 'remedial_blocked'` apabila masih ada remedial yang belum `'completed'`.
- **Breakdown Query & Skema/Transaksi:** `QuizAttempt::find(...)` hanya dieksekusi bila unit memiliki tugas remedial aktif.

3. Buka `routes/web.php` `[UBAH → INTEGRASI BACKEND]`, hapus impor sementara `Inertia\Inertia` dan seluruh blok `[SEMENTARA / MOCK]` (`/remedial-preview` dan `/lessons/mock-remedial*`) sehingga grup rute `learner` kembali bersih memakai controller nyata:

```php
// ~ UBAH -> INTEGRASI BACKEND: hapus blok [SEMENTARA / MOCK] dari Bagian A, sisakan rute controller nyata
Route::middleware(['auth', 'role:learner'])->prefix('learner')->name('learner.')->group(function () {
    Route::get('/', [LearningPathController::class, 'index'])->name('home');
    Route::get('/lessons/{lesson}', [LessonController::class, 'show'])->name('lessons.show');
    Route::post('/lessons/{lesson}/activities/{activity}/complete', [LessonController::class, 'completeActivity'])->name('lessons.activities.complete');
    Route::post('/lessons/{lesson}/responses', [LessonController::class, 'storeResponse'])->name('lessons.responses.store');
    Route::post('/lessons/{lesson}/finish', [LessonController::class, 'finish'])->name('lessons.finish');

    Route::get('/quizzes/{unit}', [LearnerQuizController::class, 'show'])->name('quizzes.show');
    Route::post('/quizzes/{unit}/submit', [LearnerQuizController::class, 'submit'])->name('quizzes.submit');

    Route::get('/kamus', [DictionaryController::class, 'index'])->name('dictionary');
});
```

**Penjelasan Kode — `routes/web.php` (`[UBAH → INTEGRASI BACKEND]` Pembersihan Rute Mock)**
- **Fungsi & Tujuan:** Menghapus rute simulasi Bagian A agar seluruh lalu lintas `/learner`, `/learner/lessons/{lesson}?mode=remedial&assignment={id}`, dan `/learner/quizzes/{unit}` dilayani penuh oleh controller dan service nyata.
- **Penjelasan Kode:** `LessonController@show` menangani baik mode reguler maupun `?mode=remedial&assignment={id}` pada satu endpoint yang sama di bawah middleware `auth` dan `role:learner`.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query pada definisi rute.

---

#### Task 5.6: Integrasi ke `AccessControlService`, `QuizService` (v2), & `LearningService` (v2) `[UBAH]`

1. Buka `app/Services/AccessControlService.php` `[UBAH]`, pastikan `activeRemedialsForUnit()` dan pemeriksaan `$hasPendingRemedial` di `canStartUnitQuiz()` terpasang untuk memblokir kuis ulang selama ada tugas remedial terbaru yang belum berstatus `Completed`:

```php
    // ~ PASTIKAN activeRemedialsForUnit() dan blokir $hasPendingRemedial aktif di AccessControlService.php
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
```

**Penjelasan Kode — `app/Services/AccessControlService.php` (`activeRemedialsForUnit` & `canStartUnitQuiz`)**
- **Fungsi & Tujuan:** Mengambil daftar tugas remedial dari percobaan kuis selesai terbaru (bila `Failed`) dan memblokir pengulangan kuis selama masih ada tugas yang belum berstatus `RemedialStatus::Completed`.
- **Penjelasan Kode:**
  - `activeRemedialsForUnit()` mengabaikan `QuizAttempt` yang masih `InProgress` dan mengembalikan koleksi kosong bila percobaan selesai terbaru berstatus `Passed`.
  - `canStartUnitQuiz()` menolak akses (`allowed => false`) beserta pesan instruksi ketika `$hasPendingRemedial` bernilai `true`.
- **Breakdown Query & Skema/Transaksi:** Menggunakan proyeksi kolom `lesson:id,title,order_number,unit_id` pada eager-load `RemedialAssignment`.

2. Buka `app/Services/QuizService.php` `[UBAH]` (v2), suntikkan `RecommendationService` ke constructor dan tambahkan cabang `else` pada `submitAttempt()` untuk membentuk tugas remedial saat kuis gagal:

```php
class QuizService
{
    public function __construct(
        private AccessControlService $accessControlService,
        private ScoringService $scoringService,
        // + TAMBAHKAN injeksi RecommendationService
        private RecommendationService $recommendationService,
    ) {
    }
```

**Penjelasan Kode — `app/Services/QuizService.php` (Injeksi `RecommendationService`)**
- **Fungsi & Tujuan:** Menyuntikkan `RecommendationService` ke `QuizService` melalui dependency injection Laravel.
- **Penjelasan Kode:** Ditambahkan di constructor tepat setelah `ScoringService`. *(Injeksi `GamificationService` ditambahkan pada Modul 06.)*
- **Breakdown Query & Skema/Transaksi:** Tidak ada query pada constructor.

```php
                    $unlockedNextUnit = [
                        'id' => $nextUnit->id,
                        'title' => $nextUnit->title,
                        'order_number' => $nextUnit->order_number,
                    ];
                }
            // + TAMBAHKAN cabang gagal untuk memicu RecommendationService
            } else {
                $generated = $this->recommendationService->generateFromFailedQuiz($attempt);
                $remedials = $generated->map(function ($r) {
                    $r->loadMissing('lesson:id,title,order_number');
                    return [
                        'id' => $r->id,
                        'lesson_id' => $r->lesson_id,
                        'lesson_title' => $r->lesson?->title,
                        'lesson_order' => $r->lesson?->order_number,
                        'error_count' => $r->error_count,
                        'priority_order' => $r->priority_order,
                    ];
                })->values()->toArray();
            }

            return [
```

**Penjelasan Kode — `app/Services/QuizService.php` (Cabang Gagal di `submitAttempt`)**
- **Fungsi & Tujuan:** Otomatis membentuk 1–3 tugas remedial di database ketika skor kuis `< passing_score` (`75`) dan mengembalikan ringkasannya ke flash `quiz_result` milik `QuizPlayer.jsx`.
- **Penjelasan Kode:** Cabang `else` memanggil `generateFromFailedQuiz($attempt)` dan memetakan atribut tugas remedial (`id`, `lesson_id`, `lesson_title`, `lesson_order`, `error_count`, `priority_order`).
- **Breakdown Query & Skema/Transaksi:** Berjalan di dalam `DB::transaction()` milik `submitAttempt()`, sehingga pembaruan `QuizAttempt` (`Failed`), `QuizResponse`, dan pembuatan `remedial_assignments` berlangsung atomik.

3. Buka `app/Services/LearningService.php` `[UBAH]` (v2), tambahkan impor `RemedialStatus`, aktifkan transisi status `Pending -> InProgress` di `startOrResumeAttempt()`, dan tambahkan penyelesaian `RemedialAssignment` di `finishAttempt()` tanpa menyentuh `LearnerLessonProgress`:

```php
use App\Enums\ActivityType;
use App\Enums\AttemptStatus;
// + TAMBAHKAN import enum RemedialStatus
use App\Enums\RemedialStatus;
use App\Models\LearnerLessonProgress;
```

**Penjelasan Kode — `app/Services/LearningService.php` (Impor `RemedialStatus`)**
- **Fungsi & Tujuan:** Mengimpor `RemedialStatus` untuk transisi status `Pending -> InProgress -> Completed` pada tugas remedial.
- **Penjelasan Kode:** Disisipkan pada blok `use App\Enums\*` (`RemedialAssignment` sudah diimpor sejak Modul 03).
- **Breakdown Query & Skema/Transaksi:** Tidak ada query pada blok impor.

```php
            if ($mode === 'remedial' && $remedial) {
                $query->where('remedial_assignment_id', $remedial->id);
                // + TAMBAHKAN transisi status tugas remedial Pending -> InProgress
                if ($remedial->status === RemedialStatus::Pending) {
                    $remedial->update(['status' => RemedialStatus::InProgress]);
                }
            }
```

**Penjelasan Kode — `app/Services/LearningService.php` (`startOrResumeAttempt` Transisi Remedial)**
- **Fungsi & Tujuan:** Menandai tugas remedial berubah dari `pending` menjadi `in_progress` begitu Pelajar membuka sesi remedialnya.
- **Penjelasan Kode:** Dipanggil di dalam `DB::transaction()` milik `startOrResumeAttempt()` yang sudah mengisolasi `attempt_type` dan `remedial_assignment_id` sejak Modul 03.
- **Breakdown Query & Skema/Transaksi:** Menjalankan `UPDATE remedial_assignments SET status = 'in_progress'` secara atomik bersama pembuatan `LessonAttempt`.

```php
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
            }

            // + TAMBAHKAN penyelesaian tugas remedial tanpa menimpa best_score reguler
            if ($passed && $attempt->attempt_type === 'remedial' && $attempt->remedial_assignment_id) {
                RemedialAssignment::where('id', $attempt->remedial_assignment_id)->update([
                    'status' => RemedialStatus::Completed,
                    'completed_at' => now(),
                ]);
            }
```

**Penjelasan Kode — `app/Services/LearningService.php` (Penyelesaian Remedial di `finishAttempt`)**
- **Fungsi & Tujuan:** Menandai `RemedialAssignment` berstatus `Completed` saat Pelajar lulus mode remedial (`>= 75.0`), tanpa pernah menimpa `best_score` reguler di `learner_lesson_progress`.
- **Penjelasan Kode:** Cabang `regular` dan `remedial` dipisahkan tegas. *(Penambahan `+10 XP` reguler, `+5 XP` remedial, dan evaluasi lencana via `GamificationService` disambungkan pada Modul 06.)*
- **Breakdown Query & Skema/Transaksi:** `RemedialAssignment::where('id', $attempt->remedial_assignment_id)->update(...)` berjalan atomik di dalam `DB::transaction()` milik `finishAttempt()`.

Periksa sintaks ketiga service:

```powershell
php -l app/Services/RecommendationService.php
php -l app/Services/AccessControlService.php
php -l app/Services/QuizService.php
php -l app/Services/LearningService.php
```

**Penjelasan Kode — Checkpoint Verifikasi Task 5.6**
- **Fungsi & Tujuan:** Memastikan keempat file service bebas dari galat sintaks PHP sebelum controller dan rute disambungkan.
- **Penjelasan Kode:** `php -l` melakukan pemeriksaan parser statis PHP.
- **Breakdown Query & Skema/Transaksi:** Tidak ada operasi database saat linting.

---

#### Task 5.7: Membangun `RecommendationService` `[BARU]`

Buat berkas `app/Services/RecommendationService.php` `[BARU]` secara utuh:

```php
<?php

namespace App\Services;

use App\Enums\RemedialStatus;
use App\Models\QuizAttempt;
use App\Models\RemedialAssignment;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RecommendationService
{
    public function generateFromFailedQuiz(QuizAttempt $quizAttempt): Collection
    {
        $wrongResponses = $quizAttempt->responses()
            ->with('question.primaryLesson:id,order_number,content_version,title')
            ->where('is_correct', false)
            ->get();

        if ($wrongResponses->isEmpty()) {
            return collect();
        }

        $grouped = $wrongResponses
            ->groupBy(fn ($response) => $response->question->primary_lesson_id)
            ->map(function (Collection $items, string $lessonId) {
                $lesson = $items->first()->question->primaryLesson;

                return [
                    'lesson_id' => $lessonId,
                    'lesson_order' => $lesson?->order_number ?? 999,
                    'content_version' => $lesson?->content_version ?? 1,
                    'error_count' => $items->count(),
                ];
            })
            ->sort(function (array $a, array $b) {
                if ($a['error_count'] !== $b['error_count']) {
                    return $b['error_count'] <=> $a['error_count'];
                }

                return $a['lesson_order'] <=> $b['lesson_order'];
            })
            ->take(3)
            ->values();

        return DB::transaction(function () use ($quizAttempt, $grouped) {
            $assignments = collect();

            foreach ($grouped as $index => $item) {
                $assignment = RemedialAssignment::create([
                    'user_id' => $quizAttempt->user_id,
                    'quiz_attempt_id' => $quizAttempt->id,
                    'lesson_id' => $item['lesson_id'],
                    'error_count' => $item['error_count'],
                    'priority_order' => $index + 1,
                    'content_version' => $item['content_version'],
                    'status' => RemedialStatus::Pending,
                    'created_at' => now(),
                ]);

                $assignments->push($assignment);
            }

            return $assignments;
        });
    }
}
```

**Penjelasan Kode — `app/Services/RecommendationService.php`**
- **Fungsi & Tujuan:** Mengimplementasikan algoritma rekomendasi adaptif *rule-based* saat kuis gagal: memilih maksimal 3 pelajaran sumber kesalahan terbanyak untuk dipelajari ulang.
- **Penjelasan Kode:**
  - Mengambil seluruh `QuizResponse` bernilai `is_correct = false` beserta relasi `question.primaryLesson`.
  - Mengelompokkan per `primary_lesson_id`, menghitung `error_count`, lalu mengurutkan dua tingkat: `error_count DESC` dan *tie-breaker* `lesson_order ASC` (`order_number`).
  - Mengambil maksimal 3 teratas (`->take(3)->values()`) dan menyimpannya dengan `priority_order` `1..3` dan status `RemedialStatus::Pending`.
- **Breakdown Query & Skema/Transaksi:**
  - Proyeksi kolom `primaryLesson:id,order_number,content_version,title` menghindari N+1 query saat mengelompokkan kesalahan.
  - `DB::transaction(...)` membungkus loop `RemedialAssignment::create([...])` agar 1–3 tugas tersimpan atomik.

---

## Bagian C (Verifikasi Akhir): `RecommendationServiceTest`, `QuizAndRemedialTest` & Uji Browser

### Tujuan dan Konsep

Pada bagian verifikasi ini kita menulis unit test untuk algoritma rekomendasi serta melengkapi feature test `QuizAndRemedialTest.php` (v2) untuk menguji siklus penuh **Increment 2B**:
1. **`tests/Unit/RecommendationServiceTest.php` `[BARU]`:** Menguji pengelompokan kesalahan per `primary_lesson_id`, *tie-breaker* `order_number ASC`, dan batas maksimal 3 pelajaran.
2. **`tests/Feature/QuizAndRemedialTest.php` `[UBAH]` (v2):** Menguji prasyarat 5 pelajaran (`422`), gagal kuis (`< 75`) $\rightarrow$ tepat 3 `RemedialAssignment`, blokir retake `422` sebelum remedial selesai, penyelesaian 3 remedial via `?mode=remedial&assignment={id}` (status `Completed` tanpa menimpa `best_score` reguler `100.0`), hingga retake lulus dan terbukanya Bagian 2.

### Langkah dan Kode Lengkap (Bagian C)

1. Buat unit test `tests/Unit/RecommendationServiceTest.php` `[BARU]` secara utuh:

```php
<?php

use App\Enums\AttemptStatus;
use App\Enums\QuestionType;
use App\Enums\UserRole;
use App\Models\Lesson;
use App\Models\Profile;
use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use App\Models\QuizResponse;
use App\Models\Unit;
use App\Models\UnitQuiz;
use App\Models\User;
use App\Services\RecommendationService;
use Database\Seeders\InitialCurriculumSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(Tests\TestCase::class, RefreshDatabase::class);

test('recommendation service groups errors by primary_lesson_id, breaks ties by order_number, and caps at 3', function () {
    $this->seed(InitialCurriculumSeeder::class);

    $user = User::create(['email' => 'rec@example.com', 'password' => Hash::make('password123')]);
    $profile = Profile::create(['id' => $user->id, 'full_name' => 'Learner Rec', 'role' => UserRole::Learner, 'is_active' => true]);

    $unit = Unit::where('order_number', 1)->firstOrFail();
    $lessons = Lesson::where('unit_id', $unit->id)->orderBy('order_number')->get()->keyBy('order_number');
    $quiz = UnitQuiz::where('unit_id', $unit->id)->firstOrFail();

    $attempt = QuizAttempt::create([
        'user_id' => $profile->id,
        'quiz_id' => $quiz->id,
        'attempt_number' => 1,
        'status' => AttemptStatus::Failed,
        'score' => 40,
        'content_version' => 1,
        'started_at' => now(),
        'completed_at' => now(),
    ]);

    // Errors: Lesson 4 (2 errors), Lesson 2 (2 errors -> tie-breaker puts Lesson 2 before Lesson 4),
    // Lesson 5 (3 errors -> highest priority #1), Lesson 1 (1 error -> dropped by cap of 3)
    $errorDistribution = [1 => 1, 2 => 2, 4 => 2, 5 => 3];
    $order = 1;
    foreach ($errorDistribution as $lessonOrder => $wrongCount) {
        for ($i = 0; $i < $wrongCount; $i++) {
            $q = QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'primary_lesson_id' => $lessons[$lessonOrder]->id,
                'question_type' => QuestionType::MultipleChoice,
                'question_text' => "Soal {$order}",
                'question_data' => ['options' => [['id' => 'A', 'label' => 'A']]],
                'points' => 10,
                'order_number' => $order++,
            ]);
            QuizResponse::create([
                'attempt_id' => $attempt->id,
                'question_id' => $q->id,
                'response_data' => ['selected_option' => 'B'],
                'is_correct' => false,
                'earned_points' => 0,
                'submitted_at' => now(),
            ]);
        }
    }

    $recommendations = (new RecommendationService())->generateFromFailedQuiz($attempt);

    expect($recommendations)->toHaveCount(3);
    expect($recommendations[0]->lesson_id)->toBe($lessons[5]->id);
    expect($recommendations[0]->error_count)->toBe(3);
    expect($recommendations[1]->lesson_id)->toBe($lessons[2]->id);
    expect($recommendations[2]->lesson_id)->toBe($lessons[4]->id);
});
```

**Penjelasan Kode — `tests/Unit/RecommendationServiceTest.php`**
- **Fungsi & Tujuan:** Memverifikasi pengelompokan kesalahan per `primary_lesson_id`, aturan seri (*tie-breaker*) `order_number ASC`, dan pembatasan maksimal 3 pelajaran.
- **Penjelasan Kode:** Menyusun distribusi kesalahan `[1 => 1, 2 => 2, 4 => 2, 5 => 3]` sehingga Pelajaran 5 (`3` salah) menempati posisi `#1`, Pelajaran 2 (`2` salah) menang tie-breaker atas Pelajaran 4 (`2` salah), dan Pelajaran 1 (`1` salah) dipangkas.
- **Breakdown Query & Skema/Transaksi:** Menguji query relasi dan transaksi `INSERT` ke `remedial_assignments` pada SQLite `:memory:`.

2. Buka `tests/Feature/QuizAndRemedialTest.php` `[UBAH]` (v2), tambahkan impor `RemedialStatus`, `LessonAttempt`, dan `RemedialAssignment`, lalu lengkapi skenario siklus kuis $\rightarrow$ 3 remedial $\rightarrow$ blokir retake $\rightarrow$ retake lulus:

```php
<?php

use App\Enums\ContentStatus;
use App\Enums\QuestionType;
// + TAMBAHKAN import RemedialStatus
use App\Enums\RemedialStatus;
use App\Models\LearnerLessonProgress;
use App\Models\Lesson;
// + TAMBAHKAN import LessonAttempt dan RemedialAssignment
use App\Models\LessonAttempt;
use App\Models\QuizAttempt;
use App\Models\RemedialAssignment;
use App\Models\Unit;
use App\Models\UnitQuiz;
use App\Models\UnitUnlock;
use App\Models\User;
use Database\Seeders\BadgeSeeder;
use Database\Seeders\InitialCurriculumSeeder;
use Inertia\Testing\AssertableInertia as Assert;

// ~ UBAH nama dan isi test untuk memverifikasi siklus penuh kuis -> 3 remedial -> blokir retake -> retake lulus
test('unit quiz requires all 5 lessons, blocks retake until remedials complete, and unlocks next unit on pass', function () {
    $this->seed([InitialCurriculumSeeder::class, BadgeSeeder::class]);

    $this->post('/register', [
        'full_name' => 'Pejuang Quiz',
        'email' => 'quiz@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect('/learner');

    $user = User::where('email', 'quiz@example.com')->firstOrFail();
    $unit1 = Unit::where('order_number', 1)->firstOrFail();
    $unit2 = Unit::where('order_number', 2)->firstOrFail();
    $lessons = Lesson::where('unit_id', $unit1->id)->orderBy('order_number')->get();
    $quiz = UnitQuiz::where('unit_id', $unit1->id)->firstOrFail();

    // Publish all 5 lessons (with 1 simple question each for remedial testing)
    foreach ($lessons as $lesson) {
        $act = $lesson->activities()->create([
            'activity_type' => 'exercise',
            'title' => 'Latihan',
            'order_number' => 1,
            'is_required' => true,
        ]);
        $lq = $act->questions()->create([
            'question_type' => QuestionType::MultipleChoice,
            'question_text' => 'Soal remedial',
            'question_data' => ['options' => [['id' => 'A', 'label' => 'Benar'], ['id' => 'B', 'label' => 'Salah']]],
            'points' => 10,
            'order_number' => 1,
        ]);
        $lq->answerKey()->create(['answer_key' => ['correct_option' => 'A']]);
        $lesson->update(['status' => ContentStatus::Published]);
    }

    // Populate 15 quiz questions (3 per lesson) & publish quiz
    $quizQuestions = collect();
    $order = 1;
    foreach ($lessons as $lesson) {
        for ($i = 0; $i < 3; $i++) {
            $qq = $quiz->questions()->create([
                'primary_lesson_id' => $lesson->id,
                'question_type' => QuestionType::MultipleChoice,
                'question_text' => "Quiz Q{$order}",
                'question_data' => ['options' => [['id' => 'A', 'label' => 'Benar'], ['id' => 'B', 'label' => 'Salah']]],
                'points' => 10,
                'order_number' => $order++,
            ]);
            $qq->answerKey()->create(['answer_key' => ['correct_option' => 'A']]);
            $quizQuestions->push($qq);
        }
    }
    $quiz->update(['status' => ContentStatus::Published]);

    // Blocked before 5 lessons completed
    $this->get("/learner/quizzes/{$unit1->id}")->assertStatus(422);

    // Complete 5 lessons regularly
    foreach ($lessons as $lesson) {
        LearnerLessonProgress::create([
            'user_id' => $user->id,
            'lesson_id' => $lesson->id,
            'completed_content_version' => 1,
            'best_score' => 100,
            'status' => 'completed',
            'completed_at' => now(),
        ]);
    }

    // Start & Fail Quiz (< 75)
    $this->get("/learner/quizzes/{$unit1->id}")->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Learner/QuizPlayer')
        ->missing('questions.0.answer_key')
    );
    $attempt1 = QuizAttempt::firstOrFail();

    $wrongResponses = $quizQuestions->map(fn ($qq) => [
        'question_id' => $qq->id,
        'response_data' => ['selected_option' => 'B'],
    ])->toArray();

    $this->post("/learner/quizzes/{$unit1->id}/submit", [
        'attempt_id' => $attempt1->id,
        'responses' => $wrongResponses,
    ])->assertSessionHas('quiz_result', fn ($res) => $res['status'] === 'failed');

    $remedials = RemedialAssignment::where('user_id', $user->id)->get();
    expect($remedials)->toHaveCount(3);

    // Retaking quiz is blocked while remedial pending
    $this->get("/learner/quizzes/{$unit1->id}")->assertStatus(422);

    // Complete all 3 remedials
    foreach ($remedials as $remedial) {
        $this->get("/learner/lessons/{$remedial->lesson_id}?mode=remedial&assignment={$remedial->id}")->assertOk();
        $remAttempt = LessonAttempt::where('remedial_assignment_id', $remedial->id)->firstOrFail();
        $lq = $remedial->lesson->activities()->first()->questions()->first();

        $this->post("/learner/lessons/{$remedial->lesson_id}/responses", [
            'attempt_id' => $remAttempt->id,
            'question_id' => $lq->id,
            'response_data' => ['selected_option' => 'A'],
        ]);
        $this->post("/learner/lessons/{$remedial->lesson_id}/finish", [
            'attempt_id' => $remAttempt->id,
        ])->assertSessionHas('lesson_result', fn ($res) => $res['status'] === 'passed');

        expect($remedial->fresh()->status)->toBe(RemedialStatus::Completed);
        expect(LearnerLessonProgress::where('user_id', $user->id)->where('lesson_id', $remedial->lesson_id)->first()->best_score)->toBe(100.0);
    }

    // Quiz retake unlocked & pass unlocks Unit 2
    $this->get("/learner/quizzes/{$unit1->id}")->assertOk();
    $attempt2 = QuizAttempt::orderByDesc('attempt_number')->firstOrFail();

    $correctResponses = $quizQuestions->map(fn ($qq) => [
        'question_id' => $qq->id,
        'response_data' => ['selected_option' => 'A'],
    ])->toArray();

    $this->post("/learner/quizzes/{$unit1->id}/submit", [
        'attempt_id' => $attempt2->id,
        'responses' => $correctResponses,
    ])->assertSessionHas('quiz_result', fn ($res) => $res['status'] === 'passed');

    expect(UnitUnlock::where('user_id', $user->id)->where('unit_id', $unit2->id)->exists())->toBeTrue();
});
```

**Penjelasan Kode — `tests/Feature/QuizAndRemedialTest.php` (v2)**
- **Fungsi & Tujuan:** Menguji siklus lengkap Increment 2B melalui permintaan HTTP nyata: kegagalan kuis yang membentuk maksimal 3 tugas remedial, penolakan `422` saat mencoba mengulang kuis sebelum remedial selesai, pengerjaan 3 remedial terpisah yang tidak menimpa `best_score` reguler (`100.0`), hingga pembukaan kembali kuis dan terbukanya Bagian 2 saat lulus. *(Asersi `xp_awarded === 5`, `xp_awarded === 25`, dan total `40 XP` ditambahkan pada Modul 06 bersama `GamificationService`.)*
- **Penjelasan Kode:** Mengirim 15 jawaban salah untuk memicu `RecommendationService`, memverifikasi `assertStatus(422)`, menyelesaikan 3 remedial dengan `?mode=remedial&assignment={id}`, lalu mengirim 15 jawaban benar pada percobaan ke-2.
- **Breakdown Query & Skema/Transaksi:** Mengaudit langsung status baris pada `remedial_assignments`, `lesson_attempts`, `learner_lesson_progress`, `quiz_attempts`, dan `unit_unlocks` di SQLite `:memory:`.

### Checkpoint Verifikasi Akhir Increment 2B

Jalankan pemeriksaan sintaks, test suite Unit & Feature, build Vite, dan server lokal:

```powershell
php -l app/Http/Controllers/Learner/LessonController.php
php -l app/Http/Controllers/Learner/LearningPathController.php
php -l routes/web.php
php artisan test --filter=RecommendationServiceTest
php artisan test --filter=QuizAndRemedialTest
npm run build
php artisan serve
```

**Penjelasan Kode — Checkpoint Verifikasi Akhir Modul 05**
- **Fungsi & Tujuan:** Memvalidasi seluruh kode Increment 2B bebas galat sintaks, lulus test suite `RecommendationServiceTest` dan `QuizAndRemedialTest`, serta siap diuji *end-to-end* di browser.
- **Penjelasan Kode:** `php artisan test` menjalankan pengujian Pest pada SQLite `:memory:`, sedangkan `npm run build` dan `php artisan serve` menyajikan aplikasi bersama MySQL lokal.
- **Breakdown Query & Skema/Transaksi:** Memanfaatkan skema penuh `remedial_assignments`, `lesson_activity_progress`, dan `lesson_attempts` yang telah terpasang sejak Modul 01.

**Uji Alur Penuh Gagal Kuis $\rightarrow$ Remedial $\rightarrow$ Lulus Kuis di Browser (`http://127.0.0.1:8000`):**
1. **Login sebagai Pelajar** dan pastikan Pelajaran `1.1`–`1.5` sudah berstatus selesai.
2. **Sengaja Gagal Kuis Bagian 1:** Buka **KUIS BAGIAN 1**, jawab sebagian besar dari 20 soal dengan jawaban salah agar skor akhir `< 75`, lalu klik **Kirim Jawaban Kuis Bagian**.
3. **Verifikasi Layar Hasil Kuis:** Pastikan badge `Belum Lulus Kuis Bagian` muncul bersama daftar **Rekomendasi Remedial Wajib (Maks. 3 Pelajaran)** terurut `Prioritas #1..#3`.
4. **Verifikasi Blokir Retake di Jalur Belajar & URL:** Kembali ke `/learner`, pastikan simpul kuis menampilkan **`Terkunci sementara hingga remedial selesai`**, kartu **Rekomendasi Remedial Bagian 1** tampil dengan skor terakhir, dan membuka langsung `/learner/quizzes/{unit_id}` mengembalikan HTTP `422`.
5. **Selesaikan Seluruh Pelajaran Remedial:** Klik **Mulai Remedial** pada setiap item, selesaikan materi dan latihan hingga nilai $\ge 75$, lalu kembali ke `/learner` dan pastikan tiap item berubah menjadi badge hijau **Selesai**.
6. **Ulangi Kuis Hingga Lulus:** Setelah semua remedial selesai, klik kembali simpul **KUIS BAGIAN 1**, jawab seluruh 20 soal dengan benar ($\ge 75$), dan pastikan **Bagian 2** kini terbuka!

---

[Sebelumnya: Modul 04](./04-inc2a-kuis-unit-dan-buka-bagian-berikutnya.md) | [Daftar Isi](./00-peta-tutorial-dan-persiapan.md) | [Selanjutnya: Modul 06](./06-inc2c-gamifikasi-profil-dan-papan-skor.md)
