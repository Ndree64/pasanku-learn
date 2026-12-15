[Sebelumnya: Modul 02](./02-inc1b-jalur-belajar-dan-kamus-digital.md) | [Daftar Isi](./00-peta-tutorial-dan-persiapan.md) | [Selanjutnya: Modul 04](./04-inc2a-kuis-unit-dan-buka-bagian-berikutnya.md)

# Modul 03 (Increment 1C): Halaman Pelajaran, Materi Microlearning & 4 Komponen Latihan Interaktif

Pada Modul 02, Pelajar sudah dapat membuka Jalur Belajar (`/learner`) dan Kamus Digital (`/learner/kamus`). Kini pada Modul 03 (**Increment 1C**), kita menuntaskan pengalaman belajar inti **Pelajaran & Latihan Interaktif** dengan alur **Top-Down per Fitur (Frontend-First, Opsi 3)**:

1. **Bagian A — Frontend First:** Membangun `FocusLayout`, `QuestionSummary`, empat komponen soal terstruktur (`MultipleChoice`, `WordOrder`, `MatchingPairs`, `FillBlank`), dan halaman `LessonPlayer`, ditambah penyiapan flash Inertia (`lesson_feedback` & `lesson_result`) serta rute mock sementara (`[SEMENTARA / MOCK]`) di `routes/web.php` agar tombol **Periksa Jawaban** dan panel hasil dapat langsung diuji interaktif di browser (**Checkpoint Visual Browser**).
2. **Bagian B — Backend Nyata & Integrasi:** Membangun `ScoringService`, `LearningService` (mode reguler), dan `LessonController` dengan proyeksi kolom eksplisit tanpa relasi `answerKey` maupun kolom `explanation`, lalu menyambungkan rute `learner.lessons.*` ke controller asli (`[UBAH → INTEGRASI BACKEND]`).
3. **Bagian C — Verifikasi Akhir:** Menulis dan menjalankan `ScoringServiceTest`, `LessonLearningAndSecurityTest`, dan `SectionOneContentSeederTest`, serta memeriksa langsung isi atribut `data-page` di browser guna memastikan kunci jawaban tidak pernah bocor ke sisi Pelajar.

> **Rekomendasi Branch Git:** Buat branch baru di atas `inc-1b-jalur-belajar-kamus` sebelum memulai:
>
> ```powershell
> git checkout -b inc-1c-pelajaran-latihan
> ```
>
> **Penjelasan Kode — Branch Git `inc-1c-pelajaran-latihan`**
> - **Fungsi & Tujuan:** Mengisolasi pengembangan pemutar pelajaran, empat komponen soal, dan engine penilaian ke dalam branch fitur tersendiri.
> - **Penjelasan Kode:** Perintah `git checkout -b inc-1c-pelajaran-latihan` membuat dan langsung beralih ke branch baru dari posisi akhir Modul 02.

---

## Bagian A — Frontend First (UI React + Mock Route Sementara)

> **Catatan Alur Top-Down (Bagian A):** Fitur pada bagian ini disusun dari atas ke bawah: **Rute & Data Dummy (`[SEMENTARA / MOCK]`) → Halaman Utama (`Pages/`) → Layout & Komponen Pendukung**. Karena halaman utama mengimpor komponen yang ditulis di langkah akhir Bagian A, **selesaikan seluruh berkas Bagian A terlebih dahulu**, lalu jalankan **Checkpoint Visual Browser**.

### Task 3.1: Mock Route `[SEMENTARA / MOCK]`, Flash `HandleInertiaRequests` & `LessonPlayer.jsx` `[BARU]` `[UBAH]`

#### Tujuan dan Konsep

`LessonPlayer.jsx` mengatur alur pembelajaran **1 langkah per layar** ala Duolingo melalui fungsi `buildLessonSteps(activities)` dan state `stepIndex`:
- `buildLessonSteps(activities)` meratakan daftar aktivitas menjadi langkah berurutan: setiap aktivitas `material` menjadi satu langkah kartu materi (`MaterialCard`), sedangkan setiap soal di dalam aktivitas `exercise` dipecah menjadi langkah tersendiri yang terhubung ke kartu materi sebelumnya (`refMaterial`).
- Jika langkah aktif bertipe `material`, komponen `MaterialCard` merender materi singkat dua kolom (tanpa perlu *scroll* berlebih: narasi, kotak **Catatan**, **Kosakata Kunci**, dan **Contoh Kalimat**), lalu tombol **Lanjut ke Latihan** / **Tandai Selesai & Lanjut** (`POST .../complete`).
- Jika langkah aktif bertipe `question`, halaman merender satu soal per layar menggunakan `MultipleChoice`, `WordOrder`, `MatchingPairs`, atau `FillBlank` sesuai `question_type`, lengkap dengan tombol toggle **Lihat Materi** / **Tutup Materi** untuk mengintip `refMaterial`. Menekan **Periksa Jawaban** mengirim jawaban ke `POST .../responses`, mengunci input soal tersebut, dan menampilkan umpan balik `flash.lesson_feedback` (dengan animasi `animate-slide-up`) serta badge `StatusBadge` (`Benar` / `Belum Tepat`).
- Setelah soal aktif tersimpan di `submitted_responses`, tombol berubah menjadi **Lanjut** (untuk pindah ke soal/materi berikutnya) atau **Selesaikan Pelajaran** (`POST .../finish`) di langkah terakhir untuk menampilkan panel hasil `flash.lesson_result` (skor akhir, status lulus/belum lulus, `+XP`, lencana baru bila ada, dan **Pembahasan Soal**).

Agar tombol **Periksa Jawaban** dan **Selesaikan Pelajaran** dapat langsung dicoba di browser pada fase mock, kita juga memperbarui `HandleInertiaRequests.php` agar membagikan `flash.lesson_feedback` dan `flash.lesson_result`, serta menambahkan 4 rute mock sementara di `routes/web.php` dengan bantuan `session()` Laravel.

#### Berkas yang Dibuat atau Diubah

- `resources/js/Pages/Learner/LessonPlayer.jsx` `[BARU]`
- `app/Http/Middleware/HandleInertiaRequests.php` `[UBAH]`
- `routes/web.php` `[SEMENTARA / MOCK]`

#### Langkah dan Kode Lengkap

##### 1. `routes/web.php` `[SEMENTARA / MOCK]`

Untuk menguji tampilan materi + seluruh 4 tipe soal + interaksi tombol **Periksa Jawaban** dan panel hasil di browser sebelum menyusun service dan controller backend, tambahkan sementara `use Illuminate\Http\Request;` dan `use Inertia\Inertia;` di bagian atas `routes/web.php`, lalu tambahkan 4 rute mock pelajaran di dalam grup `learner`:

```php
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Learner\DictionaryController;
use App\Http\Controllers\Learner\LearningPathController;
use App\Http\Controllers\WelcomeController;
// + TAMBAHKAN: sementara untuk mock LessonPlayer di Bagian A
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
```

**Penjelasan Kode — Impor Sementara di `routes/web.php`**
- **Fungsi & Tujuan:** Mengizinkan closure mock di `routes/web.php` membaca input HTTP `Request` dan merender `Learner/LessonPlayer` via `Inertia::render`.
- **Penjelasan Kode:** Kedua impor ini bersifat sementara pada Bagian A dan akan dihapus kembali saat integrasi backend di Bagian B.

Selanjutnya, di dalam grup `Route::middleware(['auth', 'role:learner'])->prefix('learner')->name('learner.')->group(...)`, tambahkan 4 rute mock berikut tepat di bawah rute `/kamus`:

```php
Route::middleware(['auth', 'role:learner'])->prefix('learner')->name('learner.')->group(function () {
    Route::get('/', [LearningPathController::class, 'index'])->name('home');
    Route::get('/kamus', [DictionaryController::class, 'index'])->name('dictionary');

    // + TAMBAHKAN [SEMENTARA / MOCK]: render LessonPlayer dengan materi & 4 tipe soal dummy
    Route::get('/lessons/{lesson}', function (Request $request, string $lesson) {
        $submitted = $request->session()->get("mock_lesson_submitted.{$lesson}", []);

        return Inertia::render('Learner/LessonPlayer', [
            'lesson' => [
                'id' => $lesson,
                'title' => 'Kata Ganti Tunggal & Jamak Awal (Mock)',
                'description' => 'Pratinjau visual komponen materi dan 4 bentuk soal.',
                'objective' => 'Memahami kata ganti dasar Bahasa Pasan.',
                'order_number' => 1,
                'unit_title' => 'Identitas, Sapaan & Kata Tanya',
                'unit_order' => 1,
            ],
            'attempt' => [
                'id' => 'mock-attempt-1',
                'attempt_number' => 1,
                'attempt_type' => 'regular',
                'remedial_assignment_id' => null,
            ],
            'activities' => [
                [
                    'id' => 'mock-act-1',
                    'activity_type' => 'material',
                    'title' => 'Mengenal Kata Ganti Dasar',
                    'instruction' => 'Baca materi singkat dan kosakata kunci di bawah ini.',
                    'order_number' => 1,
                    'is_required' => true,
                    'material' => [
                        'id' => 'mock-mat-1',
                        'content' => "Dalam Bahasa Pasan (Ratahan), kata ganti orang pertama tunggal adalah 'yaku' (saya) dan kata ganti orang kedua tunggal adalah 'kumu' (kamu).",
                        'explanation' => 'Perhatikan pelafalan akhiran vokal pada tiap kata ganti.',
                        'vocabularies' => [
                            ['id' => 'mv1', 'pasan_word' => 'Yaku', 'indonesian_meaning' => 'Saya / Aku', 'category' => 'Pronomina'],
                            ['id' => 'mv2', 'pasan_word' => 'Kumu', 'indonesian_meaning' => 'Kamu / Engkau', 'category' => 'Pronomina'],
                        ],
                        'examples' => [
                            ['id' => 'me1', 'pasan_text' => 'Yaku i Budi.', 'indonesian_translation' => 'Saya adalah Budi.'],
                        ],
                    ],
                    'questions' => [],
                ],
                [
                    'id' => 'mock-act-2',
                    'activity_type' => 'exercise',
                    'title' => 'Latihan 4 Tipe Soal',
                    'instruction' => 'Uji seluruh komponen soal lalu tekan Periksa Jawaban pada tiap soal.',
                    'order_number' => 2,
                    'is_required' => true,
                    'material' => null,
                    'questions' => [
                        [
                            'id' => 'mq1',
                            'question_type' => 'multiple_choice',
                            'question_text' => 'Apa arti kata Bahasa Pasan "yaku"?',
                            'question_data' => [
                                'options' => [
                                    ['id' => 'A', 'label' => 'Kamu'],
                                    ['id' => 'B', 'label' => 'Saya'],
                                    ['id' => 'C', 'label' => 'Mereka'],
                                ],
                            ],
                            'points' => 10,
                            'order_number' => 1,
                        ],
                        [
                            'id' => 'mq2',
                            'question_type' => 'word_order',
                            'question_text' => 'Susun kalimat Bahasa Pasan untuk "Saya pergi":',
                            'question_data' => [
                                'words' => [
                                    ['id' => 'W1', 'text' => 'mange'],
                                    ['id' => 'W2', 'text' => 'yaku'],
                                    ['id' => 'W3', 'text' => 'kumu'],
                                ],
                            ],
                            'points' => 10,
                            'order_number' => 2,
                        ],
                        [
                            'id' => 'mq3',
                            'question_type' => 'matching',
                            'question_text' => 'Cocokkan kata Bahasa Pasan berikut dengan artinya:',
                            'question_data' => [
                                'left_items' => [
                                    ['id' => 'L1', 'text' => 'Yaku'],
                                    ['id' => 'L2', 'text' => 'Kumu'],
                                ],
                                'right_items' => [
                                    ['id' => 'R1', 'text' => 'Kamu'],
                                    ['id' => 'R2', 'text' => 'Saya'],
                                ],
                            ],
                            'points' => 10,
                            'order_number' => 3,
                        ],
                        [
                            'id' => 'mq4',
                            'question_type' => 'fill_blank',
                            'question_text' => 'Lengkapi kalimat perkenalan berikut:',
                            'question_data' => [
                                'template' => '___ i Budi.',
                                'choices' => [
                                    ['id' => 'A', 'label' => 'Yaku'],
                                    ['id' => 'B', 'label' => 'Bale'],
                                ],
                            ],
                            'points' => 10,
                            'order_number' => 4,
                        ],
                    ],
                ],
            ],
            'completed_activity_ids' => [],
            'submitted_responses' => $submitted,
            'mode' => 'regular',
        ]);
    })->name('lessons.show');

    Route::post('/lessons/{lesson}/activities/{activity}/complete', fn () => back())
        ->name('lessons.activities.complete');

    Route::post('/lessons/{lesson}/responses', function (Request $request, string $lesson) {
        $qId = (string) $request->input('question_id');
        $submitted = $request->session()->get("mock_lesson_submitted.{$lesson}", []);
        $submitted[$qId] = [
            'question_id' => $qId,
            'response_data' => $request->input('response_data', []),
            'is_correct' => true,
            'earned_points' => 10,
        ];
        $request->session()->put("mock_lesson_submitted.{$lesson}", $submitted);

        return back()->with('lesson_feedback', [
            'question_id' => $qId,
            'is_correct' => true,
            'earned_points' => 10,
            'max_points' => 10,
            'explanation' => 'Contoh umpan balik mock untuk memastikan tampilan panel feedback.',
        ]);
    })->name('lessons.responses.store');

    Route::post('/lessons/{lesson}/finish', function (Request $request, string $lesson) {
        $request->session()->forget("mock_lesson_submitted.{$lesson}");

        return back()->with('lesson_result', [
            'score' => 100,
            'status' => 'passed',
            'xp_awarded' => 0,
            'new_badges' => [],
            'review_items' => [
                ['question_id' => 'mq1', 'question_text' => 'Apa arti kata Bahasa Pasan "yaku"?', 'is_correct' => true, 'earned_points' => 10, 'max_points' => 10, 'explanation' => '"Yaku" berarti Saya / Aku.'],
            ],
        ]);
    })->name('lessons.finish');
});
```

**Penjelasan Kode — Rute Mock Sementara `LessonPlayer` (`routes/web.php`)**
- **Fungsi & Tujuan:** Memungkinkan seluruh alur `LessonPlayer` (kartu materi, keempat tipe soal, tombol **Periksa Jawaban**, badge `Tersimpan: Benar`, hingga layar skor akhir **Selesaikan Pelajaran**) diuji secara visual dan interaktif di browser sebelum menulis service dan controller backend.
- **Penjelasan Kode:**
  - Parameter `{lesson}` sementara bertipe `string` agar mengeklik simpul aktif Pelajaran 1.1 di `/learner` langsung membuka mock `LessonPlayer` tanpa terhalang *route model binding*.
  - `session("mock_lesson_submitted.{$lesson}")` menyimpan status per soal yang sudah diklik **Periksa Jawaban** sehingga setelah tombol tersebut ditekan, input soal terkunci dan tombol di pojok kanan bawah berubah menjadi **Lanjut** untuk melangkah ke soal berikutnya hingga tombol **Selesaikan Pelajaran** pada langkah terakhir.
##### 2. `app/Http/Middleware/HandleInertiaRequests.php` `[UBAH]`

Pastikan array `'flash'` pada metode `share()` di `app/Http/Middleware/HandleInertiaRequests.php` sudah membagikan `lesson_feedback` dan `lesson_result` (jika belum ada dari Modul 01, tambahkan sekarang agar fase Mock Browser Checkpoint dapat menampilkan umpan balik & hasil):

```php
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                // + TAMBAHKAN: flash umpan balik per soal dan hasil akhir pelajaran
                'lesson_feedback' => fn () => $request->session()->get('lesson_feedback'),
                'lesson_result' => fn () => $request->session()->get('lesson_result'),
            ],
```

**Penjelasan Kode — `app/Http/Middleware/HandleInertiaRequests.php`**
- **Fungsi & Tujuan:** Mengekspos sesi flash `lesson_feedback` dan `lesson_result` ke `usePage().props.flash` pada komponen `LessonPlayer.jsx`.
- **Penjelasan Kode:** Pembungkusan `fn () => $request->session()->get(...)` membuat pengambilan flash bersifat *lazy* hanya ketika respons Inertia dikirim.

##### 3. `resources/js/Pages/Learner/LessonPlayer.jsx` `[BARU]`

```jsx
import React, { useMemo, useState } from 'react';
import { Head, router, usePage } from '@inertiajs/react';
import { CheckCircle2, AlertCircle, Sparkles, BookOpen, RotateCcw, Eye, ChevronUp, ArrowRight } from 'lucide-react';
import FocusLayout from '../../Layouts/FocusLayout';
import TactileButton from '../../Components/UI/TactileButton';
import StatusBadge from '../../Components/UI/StatusBadge';
import MultipleChoice from '../../Components/Questions/MultipleChoice';
import WordOrder from '../../Components/Questions/WordOrder';
import MatchingPairs from '../../Components/Questions/MatchingPairs';
import FillBlank from '../../Components/Questions/FillBlank';
import EmptyState from '../../Components/UI/EmptyState';

function buildLessonSteps(activities) {
    const steps = [];
    const totalQuestions = activities.reduce(
        (sum, act) => sum + (act.activity_type === 'exercise' ? (act.questions?.length || 0) : 0),
        0
    );
    let lastMaterial = null;
    let questionSeq = 0;

    activities.forEach((act) => {
        if (act.activity_type === 'material') {
            lastMaterial = act;
            steps.push({
                type: 'material',
                key: `material_${act.id}`,
                activity: act,
            });
            return;
        }

        const questions = act.questions || [];
        questions.forEach((q) => {
            questionSeq += 1;
            steps.push({
                type: 'question',
                key: `question_${q.id}`,
                activity: act,
                question: q,
                questionNumber: questionSeq,
                totalQuestions,
                refMaterial: lastMaterial,
            });
        });
    });

    return steps;
}

function hasAnswer(question, value) {
    if (!value) return false;
    if (question.question_type === 'word_order') {
        return Array.isArray(value.ordered_words) && value.ordered_words.length > 0;
    }
    if (question.question_type === 'matching') {
        return Boolean(value.pairs) && Object.keys(value.pairs).length > 0;
    }
    if (question.question_type === 'fill_blank') {
        return Boolean(value.selected_choice);
    }
    return Boolean(value.selected_option);
}

function MaterialCard({ activity }) {
    const vocabs = activity.material?.vocabularies || [];
    const examples = activity.material?.examples || [];
    const hasBothColumns = vocabs.length > 0 && examples.length > 0;

    return (
        <div className="bg-surface border border-border-subtle rounded-[20px] p-4 sm:p-5 space-y-3">
            <div className="flex flex-wrap items-center gap-2 text-xs sm:text-sm">
                <span className="inline-flex items-center gap-1.5 text-brand font-bold">
                    <BookOpen className="w-4 h-4" aria-hidden="true" />
                    <span>Materi Singkat</span>
                </span>
                {activity.title && (
                    <span className="text-ink-soft font-semibold">— {activity.title}</span>
                )}
            </div>

            <p className="text-sm sm:text-[15px] text-ink leading-relaxed whitespace-pre-line">
                {activity.material?.content || '(Materi sedang dilengkapi.)'}
            </p>

            {activity.material?.explanation && (
                <div className="px-3 py-2 rounded-[10px] bg-surface-soft border border-border-subtle text-xs sm:text-sm text-ink-soft">
                    <strong className="text-ink">Catatan:</strong> {activity.material.explanation}
                </div>
            )}

            {(vocabs.length > 0 || examples.length > 0) && (
                <div className={`grid grid-cols-1 ${hasBothColumns ? 'md:grid-cols-2' : ''} gap-3.5`}>
                    {vocabs.length > 0 && (
                        <div className="space-y-1.5">
                            <h2 className="font-display text-sm font-bold text-ink">Kosakata Kunci</h2>
                            <div className="space-y-1.5">
                                {vocabs.map((v) => (
                                    <div
                                        key={v.id}
                                        className="flex items-baseline justify-between gap-2 px-3 py-2 rounded-[10px] bg-surface-soft border border-border-subtle text-sm"
                                    >
                                        <span className="font-bold text-ink">{v.pasan_word}</span>
                                        <span className="font-medium text-ink-soft text-right">{v.indonesian_meaning}</span>
                                    </div>
                                ))}
                            </div>
                        </div>
                    )}

                    {examples.length > 0 && (
                        <div className="space-y-1.5">
                            <h2 className="font-display text-sm font-bold text-ink">Contoh Kalimat</h2>
                            <div className="space-y-1.5">
                                {examples.map((ex) => (
                                    <div
                                        key={ex.id}
                                        className="px-3 py-2 rounded-[10px] bg-surface-highlight border border-border-subtle text-sm"
                                    >
                                        <p className="font-bold text-ink">{ex.pasan_text}</p>
                                        <p className="text-xs sm:text-sm text-ink-soft">{ex.indonesian_translation}</p>
                                    </div>
                                ))}
                            </div>
                        </div>
                    )}
                </div>
            )}
        </div>
    );
}

export default function LessonPlayer({
    lesson,
    attempt,
    activities,
    completed_activity_ids,
    submitted_responses,
    mode,
}) {
    const { flash } = usePage().props;
    const lessonFeedback = flash?.lesson_feedback;
    const lessonResult = flash?.lesson_result;

    const steps = useMemo(() => buildLessonSteps(activities), [activities]);
    const totalSteps = steps.length;

    const [stepIndex, setStepIndex] = useState(() => {
        if (steps.length === 0) return 0;
        const firstPending = steps.findIndex((step) =>
            step.type === 'material'
                ? !(completed_activity_ids || []).includes(step.activity.id)
                : !submitted_responses?.[step.question.id]
        );
        return firstPending >= 0 ? firstPending : steps.length - 1;
    });
    const [showMaterialRef, setShowMaterialRef] = useState(false);
    const [answers, setAnswers] = useState(() => {
        const init = {};
        Object.entries(submitted_responses || {}).forEach(([qId, r]) => {
            init[qId] = r.response_data;
        });
        return init;
    });
    const [submitting, setSubmitting] = useState(false);

    const current = steps[stepIndex];
    const nextStep = steps[stepIndex + 1];

    const goToStep = (nextIndex) => {
        setShowMaterialRef(false);
        setStepIndex(nextIndex);
    };

    const handleCompleteMaterial = () => {
        setSubmitting(true);
        router.post(
            `/learner/lessons/${lesson.id}/activities/${current.activity.id}/complete`,
            { attempt_id: attempt.id },
            {
                preserveScroll: true,
                onFinish: () => setSubmitting(false),
                onSuccess: () => {
                    if (stepIndex < totalSteps - 1) {
                        goToStep(stepIndex + 1);
                    }
                },
            }
        );
    };

    const handleSubmitQuestion = (questionId) => {
        const responseData = answers[questionId];
        if (!responseData) return;

        setSubmitting(true);
        router.post(
            `/learner/lessons/${lesson.id}/responses`,
            {
                attempt_id: attempt.id,
                question_id: questionId,
                response_data: responseData,
            },
            {
                preserveScroll: true,
                onFinish: () => setSubmitting(false),
            }
        );
    };

    const handleFinishLesson = () => {
        setSubmitting(true);
        router.post(
            `/learner/lessons/${lesson.id}/finish`,
            { attempt_id: attempt.id },
            {
                preserveScroll: true,
                onFinish: () => setSubmitting(false),
            }
        );
    };

    const renderQuestion = (step) => {
        const q = step.question;
        const saved = submitted_responses?.[q.id];
        const isSubmitted = Boolean(saved);
        const showLiveFeedback = lessonFeedback && lessonFeedback.question_id === q.id;
        const props = {
            question: q,
            value: answers[q.id],
            disabled: submitting || isSubmitted,
            onChange: (val) => setAnswers({ ...answers, [q.id]: val }),
        };

        return (
            <div className="space-y-4">
                {showMaterialRef && step.refMaterial && (
                    <div className="animate-slide-up">
                        <MaterialCard activity={step.refMaterial} />
                    </div>
                )}

                <div key={q.id} className="bg-surface border border-border-subtle rounded-[20px] p-5 sm:p-6 space-y-4">
                    <div className="flex flex-wrap items-center justify-between gap-2">
                        <span className="text-xs font-bold text-ink-soft">
                            Soal {step.questionNumber} dari {step.totalQuestions} ({q.points} poin)
                        </span>
                        {saved && (
                            <StatusBadge
                                status={saved.is_correct ? 'passed' : 'failed'}
                                labelOverride={saved.is_correct ? 'Benar' : 'Belum Tepat'}
                            />
                        )}
                    </div>

                    <p className="font-semibold text-base sm:text-lg text-ink">{q.question_text}</p>

                    {q.question_type === 'word_order' ? (
                        <WordOrder {...props} />
                    ) : q.question_type === 'matching' ? (
                        <MatchingPairs {...props} />
                    ) : q.question_type === 'fill_blank' ? (
                        <FillBlank {...props} />
                    ) : (
                        <MultipleChoice {...props} />
                    )}

                    {(showLiveFeedback || saved) && (
                        <div
                            className={`p-3.5 rounded-[12px] border text-sm space-y-1 animate-slide-up ${
                                (showLiveFeedback ? lessonFeedback.is_correct : saved.is_correct)
                                    ? 'bg-success-tint border-success text-ink'
                                    : 'bg-brand-tint border-brand text-ink'
                            }`}
                        >
                            <p className="font-bold flex items-center gap-1.5">
                                {(showLiveFeedback ? lessonFeedback.is_correct : saved.is_correct) ? (
                                    <CheckCircle2 className="w-4 h-4 text-success shrink-0" aria-hidden="true" />
                                ) : (
                                    <AlertCircle className="w-4 h-4 text-brand shrink-0" aria-hidden="true" />
                                )}
                                <span>
                                    {(showLiveFeedback ? lessonFeedback.is_correct : saved.is_correct)
                                        ? 'Jawaban tepat!'
                                        : 'Belum tepat.'}{' '}
                                    ({showLiveFeedback ? lessonFeedback.earned_points : saved.earned_points} /{' '}
                                    {showLiveFeedback ? lessonFeedback.max_points : q.points} poin)
                                </span>
                            </p>
                            {showLiveFeedback && lessonFeedback.explanation && (
                                <p className="text-ink-soft">{lessonFeedback.explanation}</p>
                            )}
                        </div>
                    )}
                </div>
            </div>
        );
    };

    const currentQuestion = current?.type === 'question' ? current.question : null;
    const isCurrentQuestionSubmitted = currentQuestion
        ? Boolean(submitted_responses?.[currentQuestion.id])
        : false;

    return (
        <FocusLayout
            closeHref="/learner"
            progressValue={lessonResult ? totalSteps : totalSteps > 0 ? stepIndex + 1 : 1}
            progressMax={Math.max(1, totalSteps)}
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

                    {lessonResult.new_badges?.length > 0 && (
                        <div className="p-4 rounded-[16px] bg-accent-tint border border-accent-border text-sm text-ink">
                            <p className="font-bold">Lencana Baru Diraih:</p>
                            <ul className="list-disc pl-5 mt-1">
                                {lessonResult.new_badges.map((b) => (
                                    <li key={b.code}>{b.name}</li>
                                ))}
                            </ul>
                        </div>
                    )}

                    {lessonResult.review_items?.length > 0 && (
                        <div className="space-y-2.5">
                            <h2 className="font-display text-lg font-bold text-ink">Pembahasan Soal</h2>
                            {lessonResult.review_items.map((item, idx) => (
                                <div key={item.question_id} className="p-3.5 rounded-[12px] bg-surface-soft border border-border-subtle space-y-1">
                                    <p className="font-semibold text-sm text-ink">
                                        {idx + 1}. {item.question_text}
                                    </p>
                                    <p className={`text-xs font-bold ${item.is_correct ? 'text-success' : 'text-brand'}`}>
                                        {item.is_correct ? 'Benar' : 'Perlu diperbaiki'} ({item.earned_points} / {item.max_points} poin)
                                    </p>
                                    {item.explanation && <p className="text-xs text-ink-soft">{item.explanation}</p>}
                                </div>
                            ))}
                        </div>
                    )}

                    <div className="flex flex-wrap justify-center gap-3 pt-2">
                        {lessonResult.status !== 'passed' && (
                            <TactileButton
                                variant="accent"
                                onClick={() => router.visit(window.location.href)}
                            >
                                <RotateCcw className="w-4 h-4" aria-hidden="true" />
                                <span>Ulangi Latihan</span>
                            </TactileButton>
                        )}
                        <TactileButton variant="brand" href="/learner">
                            Kembali ke Jalur Belajar
                        </TactileButton>
                    </div>
                </div>
            ) : (
                <div className="space-y-4">
                    <div className="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p className="text-xs font-bold uppercase tracking-wider text-ink-soft">
                                Bagian {lesson.unit_order}: {lesson.unit_title} | Pelajaran {lesson.unit_order}.{lesson.order_number}
                            </p>
                            <h1 className="font-display text-xl sm:text-2xl font-bold text-ink mt-0.5">{lesson.title}</h1>
                        </div>

                        {current.type === 'question' && current.refMaterial && (
                            <button
                                type="button"
                                aria-expanded={showMaterialRef}
                                onClick={() => setShowMaterialRef((prev) => !prev)}
                                className="inline-flex items-center gap-1.5 min-h-11 px-3.5 rounded-[12px] border border-border-control bg-surface text-xs font-bold text-ink hover:bg-surface-soft shrink-0"
                            >
                                {showMaterialRef ? (
                                    <>
                                        <ChevronUp className="w-4 h-4" aria-hidden="true" />
                                        <span>Tutup Materi</span>
                                    </>
                                ) : (
                                    <>
                                        <Eye className="w-4 h-4" aria-hidden="true" />
                                        <span>Lihat Materi</span>
                                    </>
                                )}
                            </button>
                        )}
                    </div>

                    {current.type === 'material' ? (
                        <MaterialCard activity={current.activity} />
                    ) : (
                        renderQuestion(current)
                    )}

                    <div className="flex justify-end pt-1">
                        {current.type === 'material' ? (
                            stepIndex < totalSteps - 1 ? (
                                <TactileButton variant="success" disabled={submitting} onClick={handleCompleteMaterial}>
                                    <span>{nextStep?.type === 'question' ? 'Lanjut ke Latihan' : 'Tandai Selesai & Lanjut'}</span>
                                    <ArrowRight className="w-4 h-4" aria-hidden="true" />
                                </TactileButton>
                            ) : (
                                <TactileButton
                                    variant="success"
                                    disabled={submitting}
                                    onClick={() => {
                                        router.post(
                                            `/learner/lessons/${lesson.id}/activities/${current.activity.id}/complete`,
                                            { attempt_id: attempt.id },
                                            { onSuccess: () => handleFinishLesson() }
                                        );
                                    }}
                                >
                                    Tandai Selesai & Akhiri
                                </TactileButton>
                            )
                        ) : !isCurrentQuestionSubmitted ? (
                            <TactileButton
                                variant="accent"
                                disabled={submitting || !hasAnswer(currentQuestion, answers[currentQuestion.id])}
                                onClick={() => handleSubmitQuestion(currentQuestion.id)}
                            >
                                Periksa Jawaban
                            </TactileButton>
                        ) : stepIndex < totalSteps - 1 ? (
                            <TactileButton
                                variant="success"
                                disabled={submitting}
                                onClick={() => goToStep(stepIndex + 1)}
                            >
                                <span>Lanjut</span>
                                <ArrowRight className="w-4 h-4" aria-hidden="true" />
                            </TactileButton>
                        ) : (
                            <TactileButton
                                variant="success"
                                disabled={submitting}
                                onClick={handleFinishLesson}
                            >
                                Selesaikan Pelajaran
                            </TactileButton>
                        )}
                    </div>
                </div>
            )}
        </FocusLayout>
    );
}
```

**Penjelasan Kode — `resources/js/Pages/Learner/LessonPlayer.jsx`**
- **Fungsi & Tujuan:** Komponen pemutar pelajaran 1-langkah-per-layar (*Duolingo-style*) untuk membaca materi singkat, mengintip materi saat latihan, menjawab 4 jenis soal satu per satu, menerima umpan balik langsung, serta melihat ringkasan nilai akhir.
- **Penjelasan Kode:**
  - `buildLessonSteps(activities)` meratakan segmen materi dan soal latihan ke satu daftar langkah berurutan; tiap langkah soal menyimpan referensi `refMaterial` ke kartu materi sebelumnya agar tombol **Lihat Materi** tersedia selama latihan.
  - `stepIndex` diinisialisasi ke langkah pertama yang belum selesai (`firstPending`), sehingga sesi yang di-*resume* langsung melanjutkan tepat di tempat terakhir pelajar berhenti.
  - `MaterialCard` menyusun **Kosakata Kunci** dan **Contoh Kalimat** dalam grid 2 kolom ringkas (`md:grid-cols-2`) agar muat pada satu layar tanpa perlu *scroll* panjang.
  - `hasAnswer(question, value)` memvalidasi jawaban tidak kosong di setiap tipe soal sebelum tombol **Periksa Jawaban** aktif; setelah soal terkirim, input dikunci (`disabled: submitting || isSubmitted`) dan tombol berubah menjadi **Lanjut** atau **Selesaikan Pelajaran**.

---

### Task 3.2: `FocusLayout` & `QuestionSummary` `[BARU]`

#### Tujuan dan Konsep

1. **`FocusLayout.jsx`:** Layout khusus sesi belajar dan kuis bebas distraksi (tanpa sidebar maupun *bottom navigation*). Hanya menampilkan tombol tutup (`X`) menuju `closeHref`, bilah progres `ProgressBar`, label langkah di sisi kanan, serta area konten terpusat (`max-w-[960px]`). Layout ini juga sudah mendukung prop `isPreview` untuk Mode Pratinjau Admin di Increment 3.
2. **`QuestionSummary.jsx`:** Komponen tampilan ringkasan terstruktur untuk seluruh 4 jenis soal (`multiple_choice`, `word_order`, `matching`, `fill_blank`) beserta visualisasi kunci jawabannya yang akan dipakai ulang pada Modul Admin (Increment 3).

#### Berkas yang Dibuat

- `resources/js/Layouts/FocusLayout.jsx` `[BARU]`
- `resources/js/Components/UI/QuestionSummary.jsx` `[BARU]`

#### Langkah dan Kode Lengkap

##### 1. `resources/js/Layouts/FocusLayout.jsx` `[BARU]`

```jsx
import React from 'react';
import { Link } from '@inertiajs/react';
import { X, Eye } from 'lucide-react';
import ProgressBar from '../Components/UI/ProgressBar';

export default function FocusLayout({
    children,
    closeHref = '/learner',
    progressValue = 0,
    progressMax = 100,
    progressTone = 'success',
    progressLabel = '',
    isPreview = false,
}) {
    return (
        <div className="min-h-screen bg-canvas text-ink flex flex-col">
            {isPreview && (
                <div
                    role="region"
                    aria-label="Mode Pratinjau"
                    className="sticky top-0 z-30 bg-accent-tint border-b-2 border-accent-border px-4 py-2"
                >
                    <div className="max-w-[960px] mx-auto flex items-center justify-between gap-3">
                        <span className="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-ink">
                            <Eye className="w-4 h-4 shrink-0" aria-hidden="true" />
                            Mode Pratinjau: progres tidak disimpan
                        </span>
                        <Link
                            href="/preview"
                            className="inline-flex items-center min-h-11 px-3 rounded-[12px] bg-surface border border-accent-border text-xs font-bold text-ink"
                        >
                            Kembali ke Pratinjau
                        </Link>
                    </div>
                </div>
            )}

            <header className="sticky top-0 z-20 bg-surface border-b border-border-subtle shadow-focal">
                <div className="max-w-[960px] mx-auto px-4 py-2.5 flex items-center gap-3 sm:gap-4">
                    <Link
                        href={closeHref}
                        aria-label="Tutup sesi belajar"
                        className="inline-flex items-center justify-center w-11 h-11 rounded-[12px] border border-border-control bg-surface text-ink hover:bg-surface-soft shrink-0"
                    >
                        <X className="w-5 h-5" aria-hidden="true" />
                    </Link>

                    <div className="flex-1 min-w-0">
                        <ProgressBar
                            value={progressValue}
                            max={progressMax}
                            tone={progressTone}
                            label={progressLabel || 'Progres sesi'}
                        />
                    </div>

                    {progressLabel && (
                        <span className="text-xs sm:text-sm font-bold text-ink-soft whitespace-nowrap shrink-0">
                            {progressLabel}
                        </span>
                    )}
                </div>
            </header>

            <main className="flex-1 w-full max-w-[960px] mx-auto px-4 py-4 sm:py-5">
                {children}
            </main>
        </div>
    );
}
```

**Penjelasan Kode — `resources/js/Layouts/FocusLayout.jsx`**
- **Fungsi & Tujuan:** Menyediakan wadah belajar bebas distraksi untuk `LessonPlayer` (dan `QuizPlayer` di Modul 04) dengan header lengket berisi tombol keluar, bilah progres, dan indikator langkah.
- **Penjelasan Kode:**
  - Tombol tutup (`Link` ke `closeHref`) berukuran `44×44px` (`w-11 h-11`) dengan `aria-label="Tutup sesi belajar"`.
  - Meneruskan `progressValue`, `progressMax`, dan `progressTone` (`'success'` untuk sesi reguler, `'accent'` untuk sesi remedial) ke komponen `ProgressBar` dari Modul 02.

##### 2. `resources/js/Components/UI/QuestionSummary.jsx` `[BARU]`

```jsx
import React from 'react';
import { CheckCircle2 } from 'lucide-react';

const QUESTION_TYPE_LABELS = {
    multiple_choice: 'Pilihan Ganda',
    word_order: 'Susun Kata',
    matching: 'Mencocokkan Pasangan',
    fill_blank: 'Melengkapi Kalimat Rumpang',
};

export function questionTypeLabel(type) {
    return QUESTION_TYPE_LABELS[type] ?? type;
}

export default function QuestionSummary({ question }) {
    const qType = question.question_type;
    const qData = question.question_data || {};
    const aKey = question.answer_key || {};

    if (qType === 'multiple_choice') {
        const correctId = aKey.correct_option;
        const options = qData.options || [];

        return (
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-2">
                {options.map((opt) => {
                    const isCorrect = opt.id === correctId;
                    return (
                        <div
                            key={opt.id}
                            className={`px-3 py-2 rounded-[10px] border text-sm flex items-center justify-between gap-2 ${
                                isCorrect
                                    ? 'bg-success-tint border-success text-ink font-semibold'
                                    : 'bg-surface border-border-subtle text-ink-soft'
                            }`}
                        >
                            <span>
                                <strong className="mr-1.5">{opt.id}.</strong>
                                {opt.label}
                            </span>
                            {isCorrect && <CheckCircle2 className="w-4 h-4 text-success shrink-0" aria-hidden="true" />}
                        </div>
                    );
                })}
            </div>
        );
    }

    if (qType === 'word_order') {
        const words = qData.words || [];
        const wordMap = Object.fromEntries(words.map((w) => [w.id, w.text]));
        const correctOrder = aKey.correct_order || [];

        return (
            <div className="space-y-2">
                <div className="flex flex-wrap gap-1.5">
                    {words.map((w) => {
                        const isUsed = correctOrder.includes(w.id);
                        return (
                            <span
                                key={w.id}
                                className={`px-2.5 py-1 rounded-[8px] border text-xs ${
                                    isUsed
                                        ? 'bg-surface border-border-control text-ink font-semibold'
                                        : 'bg-surface-soft border-border-subtle text-ink-soft'
                                }`}
                            >
                                {w.text}
                            </span>
                        );
                    })}
                </div>
                {correctOrder.length > 0 && (
                    <div className="px-3 py-2 rounded-[10px] bg-success-tint border border-success text-sm flex items-center justify-between gap-2 text-ink">
                        <span>
                            <strong>Kunci urutan:</strong>{' '}
                            {correctOrder.map((id) => wordMap[id] || id).join(' ')}
                        </span>
                        <CheckCircle2 className="w-4 h-4 text-success shrink-0" aria-hidden="true" />
                    </div>
                )}
            </div>
        );
    }

    if (qType === 'matching') {
        const leftItems = qData.left_items || [];
        const rightMap = Object.fromEntries((qData.right_items || []).map((r) => [r.id, r.text]));
        const pairs = aKey.pairs || {};

        return (
            <div className="space-y-1.5">
                {leftItems.map((left) => {
                    const rightId = pairs[left.id];
                    return (
                        <div
                            key={left.id}
                            className="px-3 py-2 rounded-[10px] bg-success-tint border border-success text-sm flex flex-wrap items-center justify-between gap-2 text-ink"
                        >
                            <span className="font-semibold">{left.text}</span>
                            <span className="text-xs font-bold text-success">
                                Pasangan: {rightMap[rightId] || rightId || '-'}
                            </span>
                        </div>
                    );
                })}
            </div>
        );
    }

    if (qType === 'fill_blank') {
        const correctChoiceId = aKey.correct_choice;
        const choices = qData.choices || [];

        return (
            <div className="space-y-2">
                <p className="px-3 py-2 rounded-[10px] bg-surface border border-border-subtle text-sm text-ink font-medium">
                    Kalimat: {qData.template || '___'}
                </p>
                <div className="flex flex-wrap gap-2">
                    {choices.map((ch) => {
                        const isCorrect = ch.id === correctChoiceId;
                        return (
                            <span
                                key={ch.id}
                                className={`inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[10px] border text-xs ${
                                    isCorrect
                                        ? 'bg-success-tint border-success text-ink font-bold'
                                        : 'bg-surface border-border-subtle text-ink-soft'
                                }`}
                            >
                                <span>
                                    {ch.id}. {ch.label}
                                </span>
                                {isCorrect && <CheckCircle2 className="w-3.5 h-3.5 text-success" aria-hidden="true" />}
                            </span>
                        );
                    })}
                </div>
            </div>
        );
    }

    return null;
}
```

**Penjelasan Kode — `resources/js/Components/UI/QuestionSummary.jsx`**
- **Fungsi & Tujuan:** Merender pratinjau ringkasan empat tipe soal beserta indikator kunci jawaban (dipakai di panel Admin pada Increment 3; tidak pernah dipakai di sisi Pelajar).
- **Penjelasan Kode:** Mengekspor helper `questionTypeLabel(type)` serta komponen `QuestionSummary` yang bercabang seragam untuk `multiple_choice`, `word_order`, `matching`, dan `fill_blank`.

---

### Task 3.3: Empat Komponen Soal Interaktif (`Components/Questions/*`) `[BARU]`

#### Tujuan dan Konsep

PASANKU mendukung tepat **4 jenis soal terstruktur** (`QuestionType`), masing-masing memiliki bentuk `question_data` (yang dikirim ke browser Pelajar) dan `response_data` (yang dikirim balik ke server saat submit):

| Komponen | `question_type` | Struktur `question_data` | Struktur `value` (`response_data`) |
| --- | --- | --- | --- |
| `MultipleChoice.jsx` | `multiple_choice` | `{ options: [{ id, label }] }` | `{ selected_option: "A" }` |
| `WordOrder.jsx` | `word_order` | `{ words: [{ id, text }] }` | `{ ordered_words: ["W2", "W1"] }` |
| `MatchingPairs.jsx` | `matching` | `{ left_items: [{ id, text }], right_items: [{ id, text }] }` | `{ pairs: { L1: "R2", ... } }` |
| `FillBlank.jsx` | `fill_blank` | `{ template: "... ___ ...", choices: [{ id, label }] }` | `{ selected_choice: "B" }` |

#### Berkas yang Dibuat

- `resources/js/Components/Questions/MultipleChoice.jsx` `[BARU]`
- `resources/js/Components/Questions/WordOrder.jsx` `[BARU]`
- `resources/js/Components/Questions/MatchingPairs.jsx` `[BARU]`
- `resources/js/Components/Questions/FillBlank.jsx` `[BARU]`

#### Langkah dan Kode Lengkap

##### 1. `resources/js/Components/Questions/MultipleChoice.jsx` `[BARU]`

```jsx
import React from 'react';
import { Check } from 'lucide-react';

export default function MultipleChoice({
    question,
    value = null,
    onChange,
    disabled = false,
}) {
    const selectedOption = value?.selected_option || '';
    const options = question.question_data?.options || [];

    return (
        <div className="space-y-3" role="radiogroup" aria-label={question.question_text}>
            {options.map((opt) => {
                const isSelected = selectedOption === opt.id;
                return (
                    <button
                        key={opt.id}
                        type="button"
                        role="radio"
                        aria-checked={isSelected}
                        disabled={disabled}
                        onClick={() => onChange({ selected_option: opt.id })}
                        className={`w-full min-h-12 px-4 py-3 rounded-[12px] border text-left flex items-center justify-between gap-3 transition-colors ${
                            isSelected
                                ? 'bg-surface-highlight border-2 border-brand text-ink font-semibold'
                                : 'bg-surface border-border-control text-ink hover:bg-surface-soft'
                        }`}
                    >
                        <div className="flex items-center gap-3">
                            <span
                                className={`w-8 h-8 rounded-[8px] flex items-center justify-center text-sm font-bold shrink-0 ${
                                    isSelected
                                        ? 'bg-brand text-white'
                                        : 'bg-surface-soft text-ink border border-border-subtle'
                                }`}
                            >
                                {opt.id}
                            </span>
                            <span className="text-[15px]">{opt.label}</span>
                        </div>
                        {isSelected && <Check className="w-5 h-5 text-brand shrink-0" aria-hidden="true" />}
                    </button>
                );
            })}
        </div>
    );
}
```

**Penjelasan Kode — `resources/js/Components/Questions/MultipleChoice.jsx`**
- **Fungsi & Tujuan:** Komponen soal Pilihan Ganda untuk terjemahan Bahasa Pasan ↔ Bahasa Indonesia maupun pemahaman konsep.
- **Penjelasan Kode:** Merender daftar opsi dalam `role="radiogroup"` dengan masing-masing tombol memakai `role="radio"` dan `aria-checked`, tinggi minimum `48px` (`min-h-12`), serta memanggil `onChange({ selected_option: opt.id })` saat diklik.

##### 2. `resources/js/Components/Questions/WordOrder.jsx` `[BARU]`

```jsx
import React from 'react';
import { RotateCcw, X } from 'lucide-react';

export default function WordOrder({
    question,
    value = null,
    onChange,
    disabled = false,
}) {
    const words = question.question_data?.words || [];
    const orderedIds = Array.isArray(value?.ordered_words) ? value.ordered_words : [];
    const wordMap = Object.fromEntries(words.map((w) => [w.id, w]));

    const emitOrder = (nextOrder) => {
        onChange(nextOrder.length > 0 ? { ordered_words: nextOrder } : null);
    };

    const handleAddWord = (wordId) => {
        if (disabled || orderedIds.includes(wordId)) return;
        emitOrder([...orderedIds, wordId]);
    };

    const handleRemoveWord = (wordId) => {
        if (disabled) return;
        emitOrder(orderedIds.filter((id) => id !== wordId));
    };

    const handleReset = () => {
        if (disabled) return;
        onChange(null);
    };

    return (
        <div className="space-y-4">
            <div className="space-y-2">
                <div className="flex items-center justify-between gap-2">
                    <span className="text-xs font-bold uppercase tracking-wider text-ink-soft">
                        Susunan Jawaban
                    </span>
                    {orderedIds.length > 0 && (
                        <button
                            type="button"
                            disabled={disabled}
                            onClick={handleReset}
                            className="inline-flex items-center gap-1.5 min-h-11 px-3 rounded-[10px] border border-border-control bg-surface text-xs font-bold text-ink-soft hover:text-ink disabled:opacity-40"
                        >
                            <RotateCcw className="w-3.5 h-3.5" aria-hidden="true" />
                            <span>Atur Ulang</span>
                        </button>
                    )}
                </div>

                <div
                    role="region"
                    aria-label="Area susunan jawaban"
                    className="min-h-[68px] p-3.5 rounded-[16px] border-2 border-dashed border-border-control bg-surface-soft flex flex-wrap items-center gap-2"
                >
                    {orderedIds.length === 0 ? (
                        <span className="text-sm text-ink-soft">
                            Pilih balok kata di bawah secara berurutan untuk menyusun jawaban.
                        </span>
                    ) : (
                        orderedIds.map((wordId, idx) => {
                            const word = wordMap[wordId];
                            if (!word) return null;
                            return (
                                <button
                                    key={wordId}
                                    type="button"
                                    disabled={disabled}
                                    onClick={() => handleRemoveWord(wordId)}
                                    aria-label={`Hapus kata ${word.text} dari posisi ${idx + 1}`}
                                    className="inline-flex items-center gap-2 min-h-11 px-3.5 py-2 rounded-[12px] border-2 border-brand bg-surface-highlight text-sm font-bold text-ink hover:bg-brand-tint disabled:opacity-60"
                                >
                                    <span className="w-5 h-5 rounded-full bg-brand text-white text-xs font-bold flex items-center justify-center shrink-0">
                                        {idx + 1}
                                    </span>
                                    <span>{word.text}</span>
                                    <X className="w-4 h-4 text-brand shrink-0" aria-hidden="true" />
                                </button>
                            );
                        })
                    )}
                </div>
            </div>

            <div className="space-y-2">
                <span className="block text-xs font-bold uppercase tracking-wider text-ink-soft">
                    Bank Balok Kata
                </span>
                <div className="flex flex-wrap gap-2.5" role="group" aria-label={question.question_text}>
                    {words.map((word) => {
                        const isUsed = orderedIds.includes(word.id);
                        return (
                            <button
                                key={word.id}
                                type="button"
                                disabled={disabled || isUsed}
                                aria-pressed={isUsed}
                                onClick={() => handleAddWord(word.id)}
                                className={`min-h-11 px-4 py-2 rounded-[12px] border text-sm font-bold transition-colors ${
                                    isUsed
                                        ? 'border-dashed border-border-control bg-surface-soft text-ink-soft opacity-45 cursor-not-allowed'
                                        : 'border-border-control border-b-[3px] bg-surface text-ink hover:bg-surface-highlight active:translate-y-0.5'
                                }`}
                            >
                                {word.text}
                            </button>
                        );
                    })}
                </div>
            </div>
        </div>
    );
}
```

**Penjelasan Kode — `resources/js/Components/Questions/WordOrder.jsx`**
- **Fungsi & Tujuan:** Komponen soal **Susun Kata** (*tap-to-assemble* ala Duolingo) yang menyusun balok kata ke area jawaban dan mendukung pengecoh (*distractor*) tanpa harus menggunakan seluruh balok.
- **Penjelasan Kode:**
  - `orderedIds` menyimpan urutan ID kata yang telah dipilih (`value.ordered_words`). Mengetuk balok di **Bank Balok Kata** memanggil `handleAddWord`, mengetuk chip di **Susunan Jawaban** menghapusnya lewat `handleRemoveWord`, dan `Atur Ulang` mengembalikan `null` sehingga tombol *Periksa Jawaban* ikut nonaktif.

##### 3. `resources/js/Components/Questions/MatchingPairs.jsx` `[BARU]`

```jsx
import React, { useState } from 'react';
import { Link2, RotateCcw } from 'lucide-react';

export default function MatchingPairs({
    question,
    value = null,
    onChange,
    disabled = false,
}) {
    const [selectedLeft, setSelectedLeft] = useState(null);
    const leftItems = question.question_data?.left_items || [];
    const rightItems = question.question_data?.right_items || [];
    const pairs = value?.pairs || {};

    const handleLeftClick = (leftId) => {
        if (disabled) return;
        setSelectedLeft(selectedLeft === leftId ? null : leftId);
    };

    const handleRightClick = (rightId) => {
        if (disabled || !selectedLeft) return;

        const nextPairs = { ...pairs };
        Object.keys(nextPairs).forEach((k) => {
            if (nextPairs[k] === rightId) {
                delete nextPairs[k];
            }
        });
        nextPairs[selectedLeft] = rightId;

        onChange({ pairs: nextPairs });
        setSelectedLeft(null);
    };

    const pairIndexForLeft = (leftId) => {
        const idx = leftItems.findIndex((i) => i.id === leftId);
        return pairs[leftId] ? idx + 1 : null;
    };

    const pairIndexForRight = (rightId) => {
        const matchedLeftId = Object.keys(pairs).find((k) => pairs[k] === rightId);
        if (!matchedLeftId) return null;
        const idx = leftItems.findIndex((i) => i.id === matchedLeftId);
        return idx >= 0 ? idx + 1 : null;
    };

    return (
        <div className="space-y-4">
            <div className="flex flex-wrap items-center justify-between gap-2 text-xs text-ink-soft">
                <span>Pilih satu kata di kolom kiri, lalu ketuk pasangannya di kolom kanan.</span>
                {Object.keys(pairs).length > 0 && !disabled && (
                    <button
                        type="button"
                        onClick={() => {
                            setSelectedLeft(null);
                            onChange({ pairs: {} });
                        }}
                        className="inline-flex items-center gap-1 min-h-11 px-3 rounded-[10px] border border-border-control bg-surface font-semibold text-ink"
                    >
                        <RotateCcw className="w-3.5 h-3.5" aria-hidden="true" />
                        <span>Atur Ulang Pasangan</span>
                    </button>
                )}
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div className="space-y-2.5">
                    <p className="text-xs font-bold uppercase tracking-wider text-ink-soft">Kata / Ungkapan</p>
                    {leftItems.map((item) => {
                        const isActive = selectedLeft === item.id;
                        const pairNum = pairIndexForLeft(item.id);

                        return (
                            <button
                                key={item.id}
                                type="button"
                                disabled={disabled}
                                onClick={() => handleLeftClick(item.id)}
                                className={`w-full min-h-12 px-4 py-2.5 rounded-[12px] border text-left flex items-center justify-between gap-2 ${
                                    isActive
                                        ? 'bg-accent text-ink border-2 border-accent-border font-bold'
                                        : pairNum
                                        ? 'bg-surface-highlight border-brand text-ink font-semibold'
                                        : 'bg-surface border-border-control text-ink hover:bg-surface-soft'
                                }`}
                            >
                                <span>{item.text}</span>
                                {pairNum && (
                                    <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded-[8px] bg-brand text-white text-xs font-bold">
                                        <Link2 className="w-3 h-3" aria-hidden="true" />
                                        {pairNum}
                                    </span>
                                )}
                            </button>
                        );
                    })}
                </div>

                <div className="space-y-2.5">
                    <p className="text-xs font-bold uppercase tracking-wider text-ink-soft">Pasangan Arti</p>
                    {rightItems.map((item) => {
                        const pairNum = pairIndexForRight(item.id);
                        return (
                            <button
                                key={item.id}
                                type="button"
                                disabled={disabled || !selectedLeft}
                                onClick={() => handleRightClick(item.id)}
                                className={`w-full min-h-12 px-4 py-2.5 rounded-[12px] border text-left flex items-center justify-between gap-2 ${
                                    pairNum
                                        ? 'bg-surface-highlight border-brand text-ink font-semibold'
                                        : selectedLeft
                                        ? 'bg-surface border-accent-border text-ink hover:bg-accent-tint'
                                        : 'bg-surface-soft border-border-subtle text-ink-soft'
                                }`}
                            >
                                <span>{item.text}</span>
                                {pairNum && (
                                    <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded-[8px] bg-brand text-white text-xs font-bold">
                                        <Link2 className="w-3 h-3" aria-hidden="true" />
                                        {pairNum}
                                    </span>
                                )}
                            </button>
                        );
                    })}
                </div>
            </div>
        </div>
    );
}
```

**Penjelasan Kode — `resources/js/Components/Questions/MatchingPairs.jsx`**
- **Fungsi & Tujuan:** Komponen soal **Mencocokkan Pasangan** berbasis ketuk dua langkah (*tap-to-pair*) yang mudah dioperasikan lewat sentuhan maupun keyboard tanpa *drag-and-drop* rumit.
- **Penjelasan Kode:**
  - `selectedLeft` menandai item kolom kiri yang aktif (`bg-accent text-ink`). Saat pengguna mengetuk pasangan di kolom kanan, `handleRightClick` mencegah duplikasi pemetaan ke `rightId` yang sama, memperbarui objek `pairs`, dan menampilkan nomor pasangan (`Link2`) pada kedua sisi.

##### 4. `resources/js/Components/Questions/FillBlank.jsx` `[BARU]`

```jsx
import React from 'react';
import { Check } from 'lucide-react';

export default function FillBlank({
    question,
    value = null,
    onChange,
    disabled = false,
}) {
    const selectedChoiceId = value?.selected_choice || '';
    const template = question.question_data?.template || '___';
    const choices = question.question_data?.choices || [];
    const selectedLabel = choices.find((c) => c.id === selectedChoiceId)?.label;
    const parts = template.split('___');

    return (
        <div className="space-y-4">
            <div className="p-4 rounded-[16px] bg-surface-soft border border-border-subtle text-base sm:text-lg font-semibold text-ink leading-relaxed">
                {parts.map((part, idx) => (
                    <React.Fragment key={idx}>
                        <span>{part}</span>
                        {idx < parts.length - 1 && (
                            <span className="inline-flex items-center px-3 py-0.5 mx-1 rounded-[8px] border-2 border-dashed border-brand bg-surface text-brand font-bold min-w-[80px] justify-center">
                                {selectedLabel || '......'}
                            </span>
                        )}
                    </React.Fragment>
                ))}
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-3" role="radiogroup" aria-label={question.question_text}>
                {choices.map((ch) => {
                    const isSelected = selectedChoiceId === ch.id;
                    return (
                        <button
                            key={ch.id}
                            type="button"
                            role="radio"
                            aria-checked={isSelected}
                            disabled={disabled}
                            onClick={() => onChange({ selected_choice: ch.id })}
                            className={`min-h-12 px-4 py-2.5 rounded-[12px] border text-left flex items-center justify-between gap-2 ${
                                isSelected
                                    ? 'bg-surface-highlight border-2 border-brand text-ink font-semibold'
                                    : 'bg-surface border-border-control text-ink hover:bg-surface-soft'
                            }`}
                        >
                            <span>
                                <strong className="mr-2">{ch.id}.</strong>
                                {ch.label}
                            </span>
                            {isSelected && <Check className="w-4 h-4 text-brand shrink-0" aria-hidden="true" />}
                        </button>
                    );
                })}
            </div>
        </div>
    );
}
```

**Penjelasan Kode — `resources/js/Components/Questions/FillBlank.jsx`**
- **Fungsi & Tujuan:** Komponen soal **Melengkapi Kalimat Rumpang** yang langsung menyisipkan label pilihan terpilih ke celah `___` secara visual.
- **Penjelasan Kode:** `template.split('___')` membelah kalimat rumpang dan mengganti celah dengan kotak putus-putus berisi `selectedLabel` (atau `'......'` jika belum memilih), sementara opsi di bawah mengirim `{ selected_choice: ch.id }`.

#### Checkpoint Visual Browser (Bagian A)

Jalankan server Laravel dan Vite dev server di dua jendela PowerShell:

```powershell
# Terminal 1: Jalankan server HTTP Laravel
php artisan serve
```

**Penjelasan Kode — Menjalankan Server Laravel Lokal**
- **Fungsi & Tujuan:** Menjalankan backend HTTP Laravel pada `http://127.0.0.1:8000` untuk melayani rute mock `LessonPlayer`.
- **Penjelasan Kode:** `php artisan serve` memproses sesi, autentikasi Learner, dan closure Inertia mock dari Bagian A.

```powershell
# Terminal 2: Jalankan Vite Dev Server (HMR React + Tailwind CSS v4)
npm run dev
```

**Penjelasan Kode — Menjalankan Vite Dev Server**
- **Fungsi & Tujuan:** Menyajikan kompilasi langsung JSX React dan Tailwind CSS v4 ke browser selama inspeksi visual `LessonPlayer`.
- **Penjelasan Kode:** `npm run dev` memantau perubahan `FocusLayout`, `LessonPlayer`, dan keempat komponen soal secara *real-time*.

Uji di browser (`http://127.0.0.1:8000/learner`):
1. Klik simpul **MULAI** pada **Pelajaran 1.1**. Pastikan `FocusLayout` tampil bersih tanpa sidebar/bottom nav, dengan tombol `X` di kiri atas dan `ProgressBar` menunjukkan `1 / 5` (1 materi + 4 soal satu per satu).
2. Pada langkah `1 / 5` (**Materi Singkat**), periksa tampilan ringkas dua kolom (teks materi, kotak **Catatan**, kartu **Kosakata Kunci**, dan **Contoh Kalimat**) yang nyaman dibaca tanpa perlu *scroll* berlebih, lalu klik **Lanjut ke Latihan**.
3. Pada langkah `2 / 5` hingga `5 / 5`, uji satu per satu keempat komponen soal beserta tombol **Lihat Materi** / **Tutup Materi**:
   - Langkah `2 / 5` (`MultipleChoice`): pilih opsi B, klik **Periksa Jawaban** -> umpan balik `animate-slide-up` dan badge `Benar` tampil -> klik **Lanjut**.
   - Langkah `3 / 5` (`WordOrder`): ketuk balok `yaku` lalu `mange`, coba hapus dan `Atur Ulang`, lalu **Periksa Jawaban** -> **Lanjut**.
   - Langkah `4 / 5` (`MatchingPairs`): ketuk item di kolom kiri lalu pasangannya di kolom kanan, periksa badge angka `Link2`, lalu **Periksa Jawaban** -> **Lanjut**.
   - Langkah `5 / 5` (`FillBlank`): pilih `Yaku` dan pastikan teks rumpang `___` langsung terisi, lalu klik **Periksa Jawaban** dan akhiri dengan **Selesaikan Pelajaran** untuk memverifikasi layar skor akhir `100 / 100`.

---

## Bagian B — Backend Nyata & Integrasi

> **Catatan Alur Top-Down (Bagian B):** Integrasi backend disusun dari gerbang HTTP ke lapisan data: **Rute Nyata (`[UBAH → INTEGRASI BACKEND]`) & Controller → FormRequest / Policy / Middleware → Service (`app/Services/`) → Model / Enum / Migration / Seeder**. **Selesaikan seluruh berkas Bagian B terlebih dahulu** sebelum menjalankan tes otomatis di Bagian C.

### Task 3.4: Integrasi `routes/web.php` & `LessonController` `[UBAH → INTEGRASI BACKEND]` `[BARU]`

#### Tujuan dan Konsep

`LessonController` adalah titik paling kritis untuk **Aturan Domain #1 (Kunci jawaban tidak pernah ke browser)**:
1. Mengembalikan `404` apabila `$lesson->status !== ContentStatus::Published`.
2. Mengembalikan `403` apabila `! $this->accessControlService->isLessonUnlocked($profile, $lesson)` pada mode reguler.
3. Saat *eager-loading* soal latihan (`activities.questions`), **wajib memakai proyeksi kolom eksplisit** `['id', 'activity_id', 'question_type', 'question_text', 'question_data', 'points', 'order_number']` — **TANPA** kolom `explanation` dan **DILARANG** memuat relasi `answerKey`.
4. Memvalidasi UUID kepemilikan `attempt_id` terhadap `$profile->id` dan `$lesson->id` pada setiap endpoint POST (`completeActivity`, `storeResponse`, `finish`) guna mencegah manipulasi antar-akun atau antar-pelajaran.

#### Berkas yang Dibuat atau Diubah

- `app/Http/Controllers/Learner/LessonController.php` `[BARU]`
- `routes/web.php` `[UBAH → INTEGRASI BACKEND]`

#### Langkah dan Kode Lengkap

##### 1. `routes/web.php` `[UBAH → INTEGRASI BACKEND]`

Hapus impor sementara `Illuminate\Http\Request` dan `Inertia\Inertia` pada `routes/web.php`, lalu tambahkan impor `LessonController`:

```php
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Learner\DictionaryController;
use App\Http\Controllers\Learner\LearningPathController;
// + TAMBAHKAN: controller pemutar pelajaran Learner
use App\Http\Controllers\Learner\LessonController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;
```

**Penjelasan Kode — Impor `LessonController` di `routes/web.php`**
- **Fungsi & Tujuan:** Mendaftarkan namespace `LessonController` dan menghapus impor mock sementara dari Bagian A.
- **Penjelasan Kode:** Menjaga `routes/web.php` tetap bersih hanya berisi controller nyata.

Selanjutnya, di dalam grup `learner`, ganti keempat closure mock pelajaran dengan rute `LessonController`:

```php
Route::middleware(['auth', 'role:learner'])->prefix('learner')->name('learner.')->group(function () {
    Route::get('/', [LearningPathController::class, 'index'])->name('home');
    // ~ UBAH [UBAH -> INTEGRASI BACKEND]: sambungkan 4 endpoint pelajaran ke LessonController
    Route::get('/lessons/{lesson}', [LessonController::class, 'show'])->name('lessons.show');
    Route::post('/lessons/{lesson}/activities/{activity}/complete', [LessonController::class, 'completeActivity'])->name('lessons.activities.complete');
    Route::post('/lessons/{lesson}/responses', [LessonController::class, 'storeResponse'])->name('lessons.responses.store');
    Route::post('/lessons/{lesson}/finish', [LessonController::class, 'finish'])->name('lessons.finish');

    Route::get('/kamus', [DictionaryController::class, 'index'])->name('dictionary');
});
```

**Penjelasan Kode — Integrasi Rute `learner.lessons.*` di `routes/web.php`**
- **Fungsi & Tujuan:** Mengaktifkan endpoint pemutar pelajaran nyata dengan *route model binding* UUID `{lesson}` dan `{activity}` di bawah middleware `['auth', 'role:learner']`.
- **Penjelasan Kode:** Keempat nama rute (`learner.lessons.show`, `learner.lessons.activities.complete`, `learner.lessons.responses.store`, `learner.lessons.finish`) tetap persis sama sehingga `LessonPlayer.jsx` langsung terhubung ke backend tanpa perubahan kode React.
##### 2. `app/Http/Controllers/Learner/LessonController.php` `[BARU]`

```php
<?php

namespace App\Http\Controllers\Learner;

use App\Enums\ActivityType;
use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\LessonActivity;
use App\Models\LessonActivityProgress;
use App\Models\LessonAttempt;
use App\Models\LessonQuestion;
use App\Models\LessonResponse;
use App\Models\RemedialAssignment;
use App\Services\AccessControlService;
use App\Services\LearningService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LessonController extends Controller
{
    public function __construct(
        private AccessControlService $accessControlService,
        private LearningService $learningService,
    ) {
    }

    public function show(Request $request, Lesson $lesson): Response
    {
        if ($lesson->status !== ContentStatus::Published) {
            abort(404, 'Lesson ini belum diterbitkan.');
        }

        $profile = $request->user()->profile;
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

        $lesson->load([
            'unit:id,title,order_number',
            'activities' => fn ($q) => $q->orderBy('order_number'),
            'activities.material.vocabularies:id,pasan_word,indonesian_meaning,category',
            'activities.material.examples:id,material_id,pasan_text,indonesian_translation,order_number',
            'activities.questions' => fn ($q) => $q->select([
                'id',
                'activity_id',
                'question_type',
                'question_text',
                'question_data',
                'points',
                'order_number',
            ])->orderBy('order_number'),
        ]);

        $completedActivityIds = LessonActivityProgress::where('user_id', $profile->id)
            ->where('lesson_id', $lesson->id)
            ->where('progress_type', $mode)
            ->where('remedial_assignment_id', $remedial?->id)
            ->where('status', 'completed')
            ->pluck('activity_id')
            ->values();

        $submittedResponses = LessonResponse::where('attempt_id', $attempt->id)
            ->get(['question_id', 'response_data', 'is_correct', 'earned_points'])
            ->keyBy('question_id');

        $activitiesPayload = $lesson->activities->map(fn (LessonActivity $act) => [
            'id' => $act->id,
            'activity_type' => $act->activity_type->value,
            'title' => $act->title,
            'instruction' => $act->instruction,
            'order_number' => $act->order_number,
            'is_required' => $act->is_required,
            'material' => $act->activity_type === ActivityType::Material && $act->material ? [
                'id' => $act->material->id,
                'content' => $act->material->content,
                'explanation' => $act->material->explanation,
                'vocabularies' => $act->material->vocabularies->map(fn ($v) => [
                    'id' => $v->id,
                    'pasan_word' => $v->pasan_word,
                    'indonesian_meaning' => $v->indonesian_meaning,
                    'category' => $v->category,
                ])->values(),
                'examples' => $act->material->examples->map(fn ($ex) => [
                    'id' => $ex->id,
                    'pasan_text' => $ex->pasan_text,
                    'indonesian_translation' => $ex->indonesian_translation,
                ])->values(),
            ] : null,
            'questions' => $act->activity_type === ActivityType::Exercise ? $act->questions->map(fn (LessonQuestion $q) => [
                'id' => $q->id,
                'question_type' => $q->question_type->value,
                'question_text' => $q->question_text,
                'question_data' => $q->question_data,
                'points' => $q->points,
                'order_number' => $q->order_number,
            ])->values() : [],
        ])->values();

        return Inertia::render('Learner/LessonPlayer', [
            'lesson' => [
                'id' => $lesson->id,
                'title' => $lesson->title,
                'description' => $lesson->description,
                'objective' => $lesson->objective,
                'order_number' => $lesson->order_number,
                'unit_title' => $lesson->unit?->title,
                'unit_order' => $lesson->unit?->order_number,
            ],
            'attempt' => [
                'id' => $attempt->id,
                'attempt_number' => $attempt->attempt_number,
                'attempt_type' => $attempt->attempt_type,
                'remedial_assignment_id' => $attempt->remedial_assignment_id,
            ],
            'activities' => $activitiesPayload,
            'completed_activity_ids' => $completedActivityIds,
            'submitted_responses' => $submittedResponses,
            'mode' => $mode,
        ]);
    }

    public function completeActivity(Request $request, Lesson $lesson, LessonActivity $activity): RedirectResponse
    {
        $validated = $request->validate([
            'attempt_id' => ['required', 'uuid'],
        ]);

        $profile = $request->user()->profile;
        $attempt = LessonAttempt::where('id', $validated['attempt_id'])
            ->where('user_id', $profile->id)
            ->where('lesson_id', $lesson->id)
            ->firstOrFail();

        if ($activity->lesson_id !== $lesson->id) {
            abort(404);
        }

        $this->learningService->completeActivity($profile, $lesson, $activity, $attempt);

        return back();
    }

    public function storeResponse(Request $request, Lesson $lesson): RedirectResponse
    {
        $validated = $request->validate([
            'attempt_id' => ['required', 'uuid'],
            'question_id' => ['required', 'uuid'],
            'response_data' => ['required', 'array'],
        ]);

        $profile = $request->user()->profile;
        $attempt = LessonAttempt::where('id', $validated['attempt_id'])
            ->where('user_id', $profile->id)
            ->where('lesson_id', $lesson->id)
            ->firstOrFail();

        $question = LessonQuestion::where('id', $validated['question_id'])
            ->whereHas('activity', fn ($q) => $q->where('lesson_id', $lesson->id))
            ->firstOrFail();

        $feedback = $this->learningService->submitResponse($attempt, $question, $validated['response_data']);

        return back()->with('lesson_feedback', [
            'question_id' => $question->id,
            ...$feedback,
        ]);
    }

    public function finish(Request $request, Lesson $lesson): RedirectResponse
    {
        $validated = $request->validate([
            'attempt_id' => ['required', 'uuid'],
        ]);

        $profile = $request->user()->profile;
        $attempt = LessonAttempt::where('id', $validated['attempt_id'])
            ->where('user_id', $profile->id)
            ->where('lesson_id', $lesson->id)
            ->firstOrFail();

        $result = $this->learningService->finishAttempt($attempt);

        return back()->with('lesson_result', $result);
    }
}
```

**Penjelasan Kode — `app/Http/Controllers/Learner/LessonController.php`**
- **Fungsi & Tujuan:** Controller HTTP tipis untuk merender `LessonPlayer`, menandai aktivitas materi selesai, mengevaluasi jawaban per soal, dan mengakhiri percobaan pelajaran.
- **Penjelasan Kode:**
  - `show()` memeriksa status `Published` (`404`), memverifikasi izin akses lewat `AccessControlService::isLessonUnlocked()` (`403`), lalu menyaring ketat field soal dalam array `$activitiesPayload` sehingga hanya metadata soal yang dikirim ke React.
  - `completeActivity()`, `storeResponse()`, dan `finish()` memvalidasi `attempt_id` milik `$profile->id` & `$lesson->id`, mendelegasikan proses ke `LearningService`, dan mengembalikan `back()` dengan flash `lesson_feedback` atau `lesson_result`.
- **Breakdown Query & Skema/Transaksi:**
  - `'activities.questions' => fn ($q) => $q->select(['id', 'activity_id', 'question_type', 'question_text', 'question_data', 'points', 'order_number'])`: Proyeksi kolom eksplisit menjamin kolom `explanation` tidak ikut terambil dari database dan relasi `answerKey` tidak pernah di-*eager-load*.
  - `LessonAttempt::where('id', ...)->where('user_id', $profile->id)->where('lesson_id', $lesson->id)->firstOrFail()`: Mencegah IDOR antar-pelajar dan antar-pelajaran.

---

### Task 3.5: `LearningService` (v1) & `ScoringService` `[BARU]`

#### Tujuan dan Konsep

Seluruh perhitungan skor dan status kelulusan wajib dieksekusi di server dalam `DB::transaction()`:

1. **`ScoringService.php`:** Menilai tepat 4 tipe soal berdasarkan relasi `answerKey`:
   - `multiple_choice` dan `fill_blank`: penilaian biner (`100%` poin atau `0`).
   - `word_order`: pencocokan urutan array string yang ketat (mendukung balok pengecoh yang tidak ikut disusun).
   - `matching`: penilaian parsial proporsional `round((correctPairs / totalPairs) * maxPoints, 2)`, sementara `is_correct` bernilai `true` hanya jika seluruh pasangan benar.
   - `calculatePercentage()`: aman terhadap pembagi nol (`maxPoints <= 0 -> 0.0`).
2. **`LearningService.php` (v1 — Mode Reguler):**
   - Mengelola `startOrResumeAttempt()` (melanjutkan sesi `InProgress` atau membuat `attempt_number` baru), `completeActivity()`, `submitResponse()` (otomatis menandai aktivitas latihan selesai begitu semua soal di aktivitas itu terjawab), serta `finishAttempt()` (memvalidasi semua materi wajib & semua soal telah terisi, menghitung skor dengan ambang lulus `75.0`, serta memperbarui `LearnerLessonProgress` dengan menjaga `best_score` tidak pernah turun).
   - *Catatan Konsistensi Increment:* Pada Modul 03 ini kita fokus pada **alur belajar reguler** (`mode = 'regular'`). Penanganan penyelesaian tugas remedial (`+5 XP`) pada kolom `remedial_assignment_id` ditambahkan di **Modul 05 (Remedial)**, dan penyuntikan `GamificationService` (`+10 XP` pelajaran & pencapaian lencana) ditambahkan di **Modul 06 (Gamifikasi)**. Oleh sebab itu versi v1 ini masih mengembalikan `'xp_awarded' => 0` dan `'new_badges' => []`.

#### Berkas yang Dibuat

- `app/Services/ScoringService.php` `[BARU]`
- `app/Services/LearningService.php` `[BARU]` *(v1 — mode reguler)*

#### Langkah dan Kode Lengkap

##### 1. `app/Services/LearningService.php` `[BARU]` *(v1)*

```php
<?php

namespace App\Services;

use App\Enums\ActivityType;
use App\Enums\AttemptStatus;
use App\Models\LearnerLessonProgress;
use App\Models\Lesson;
use App\Models\LessonActivity;
use App\Models\LessonActivityProgress;
use App\Models\LessonAttempt;
use App\Models\LessonQuestion;
use App\Models\LessonResponse;
use App\Models\Profile;
use App\Models\RemedialAssignment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LearningService
{
    public function __construct(
        private ScoringService $scoringService,
    ) {
    }

    public function startOrResumeAttempt(
        Profile $profile,
        Lesson $lesson,
        string $mode = 'regular',
        ?RemedialAssignment $remedial = null
    ): LessonAttempt {
        return DB::transaction(function () use ($profile, $lesson, $mode, $remedial) {
            $query = LessonAttempt::where('user_id', $profile->id)
                ->where('lesson_id', $lesson->id)
                ->where('attempt_type', $mode)
                ->where('status', AttemptStatus::InProgress);

            if ($mode === 'remedial' && $remedial) {
                $query->where('remedial_assignment_id', $remedial->id);
            }

            $existing = $query->first();
            if ($existing) {
                return $existing;
            }

            $nextAttemptNumber = (int) LessonAttempt::where('user_id', $profile->id)
                ->where('lesson_id', $lesson->id)
                ->max('attempt_number') + 1;

            return LessonAttempt::create([
                'user_id' => $profile->id,
                'lesson_id' => $lesson->id,
                'attempt_type' => $mode,
                'remedial_assignment_id' => $mode === 'remedial' ? $remedial?->id : null,
                'attempt_number' => $nextAttemptNumber,
                'status' => AttemptStatus::InProgress,
                'content_version' => $lesson->content_version,
                'started_at' => now(),
            ]);
        });
    }

    public function completeActivity(
        Profile $profile,
        Lesson $lesson,
        LessonActivity $activity,
        LessonAttempt $attempt
    ): void {
        LessonActivityProgress::updateOrCreate(
            [
                'user_id' => $profile->id,
                'lesson_id' => $lesson->id,
                'activity_id' => $activity->id,
                'progress_type' => $attempt->attempt_type,
                'remedial_assignment_id' => $attempt->remedial_assignment_id,
            ],
            [
                'status' => 'completed',
                'completed_at' => now(),
            ]
        );
    }

    public function submitResponse(LessonAttempt $attempt, LessonQuestion $question, array $responseData): array
    {
        if ($attempt->status !== AttemptStatus::InProgress) {
            throw ValidationException::withMessages([
                'attempt' => 'Percobaan pelajaran ini sudah selesai.',
            ]);
        }

        $result = $this->scoringService->gradeQuestion($question, $responseData);

        DB::transaction(function () use ($attempt, $question, $responseData, $result) {
            LessonResponse::updateOrCreate(
                [
                    'attempt_id' => $attempt->id,
                    'question_id' => $question->id,
                ],
                [
                    'response_data' => $responseData,
                    'is_correct' => $result['is_correct'],
                    'earned_points' => $result['earned_points'],
                    'submitted_at' => now(),
                ]
            );

            $activity = $question->activity;
            $totalQuestionsInActivity = $activity->questions()->count();
            $answeredCount = LessonResponse::where('attempt_id', $attempt->id)
                ->whereIn('question_id', $activity->questions()->pluck('id'))
                ->count();

            if ($answeredCount >= $totalQuestionsInActivity) {
                $this->completeActivity($attempt->profile, $attempt->lesson, $activity, $attempt);
            }
        });

        return [
            'is_correct' => $result['is_correct'],
            'earned_points' => $result['earned_points'],
            'max_points' => (float) $question->points,
            'explanation' => $question->explanation,
        ];
    }

    public function finishAttempt(LessonAttempt $attempt): array
    {
        return DB::transaction(function () use ($attempt) {
            $lesson = $attempt->lesson()->with(['activities.questions'])->firstOrFail();
            $profile = $attempt->profile;

            $requiredMaterials = $lesson->activities
                ->where('activity_type', ActivityType::Material)
                ->where('is_required', true);

            $completedActivityIds = LessonActivityProgress::where('user_id', $profile->id)
                ->where('lesson_id', $lesson->id)
                ->where('progress_type', $attempt->attempt_type)
                ->where('remedial_assignment_id', $attempt->remedial_assignment_id)
                ->where('status', 'completed')
                ->pluck('activity_id');

            foreach ($requiredMaterials as $materialActivity) {
                if (! $completedActivityIds->contains($materialActivity->id)) {
                    throw ValidationException::withMessages([
                        'materials' => 'Selesaikan seluruh aktivitas materi terlebih dahulu sebelum mengakhiri pelajaran.',
                    ]);
                }
            }

            $allQuestions = $lesson->activities
                ->where('activity_type', ActivityType::Exercise)
                ->flatMap(fn (LessonActivity $act) => $act->questions);

            $responses = LessonResponse::where('attempt_id', $attempt->id)->get()->keyBy('question_id');

            if ($allQuestions->isNotEmpty() && $responses->count() < $allQuestions->count()) {
                throw ValidationException::withMessages([
                    'questions' => 'Seluruh soal latihan wajib dijawab sebelum menyelesaikan pelajaran.',
                ]);
            }

            $maxPoints = (float) $allQuestions->sum('points');
            $earnedPoints = (float) $responses->sum('earned_points');
            $score = $allQuestions->isEmpty()
                ? 100.0
                : $this->scoringService->calculatePercentage($earnedPoints, $maxPoints);

            $passed = $score >= 75.0;
            $status = $passed ? AttemptStatus::Passed : AttemptStatus::Failed;

            $attempt->update([
                'score' => $score,
                'status' => $status,
                'completed_at' => now(),
            ]);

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

            // Catatan Modul 05 & 06:
            // - Di Modul 05, penyelesaian attempt_type === 'remedial' menandai RemedialAssignment menjadi Completed.
            // - Di Modul 06, GamificationService::awardXpOnce() & checkAndAwardBadges() dipanggil di sini (+10 XP reguler, +5 XP remedial).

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
                'xp_awarded' => 0,
                'new_badges' => [],
                'review_items' => $reviewItems,
            ];
        });
    }
}
```

**Penjelasan Kode — `app/Services/LearningService.php` (v1)**
- **Fungsi & Tujuan:** Mengatur siklus penuh percobaan belajar reguler (memulai/melanjutkan, menandai materi selesai, menyimpan jawaban terstruktur per soal, dan mengevaluasi kelulusan ≥ 75) secara atomik.
- **Penjelasan Kode:**
  - `finishAttempt()` menegakkan Aturan Domain #4: seluruh materi wajib (`is_required = true`) harus berstatus `completed`, seluruh soal latihan harus terjawab, dan skor minimum kelulusan adalah `75.0`.
  - Ketika lulus (`$passed && $attempt->attempt_type === 'regular'`), `LearnerLessonProgress` menyimpan `completed_content_version` terkini dan mempertahankan nilai `best_score` tertinggi.
  - Titik kait untuk status `RemedialAssignment` (Modul 05) serta pemberian `+10 XP`/`+5 XP` & lencana oleh `GamificationService` (Modul 06) sudah disiapkan secara struktural.
- **Breakdown Query & Skema/Transaksi:**
  - `startOrResumeAttempt`, `submitResponse`, dan `finishAttempt` masing-masing dibungkus `DB::transaction(...)` agar penulisan `lesson_attempts`, `lesson_responses`, `lesson_activity_progress`, dan `learner_lesson_progress` selalu konsisten.
##### 2. `app/Services/ScoringService.php` `[BARU]`

```php
<?php

namespace App\Services;

use App\Enums\QuestionType;
use App\Models\LessonQuestion;
use App\Models\QuizQuestion;

class ScoringService
{
    public function gradeQuestion(LessonQuestion|QuizQuestion $question, array $responseData): array
    {
        if (! $question->relationLoaded('answerKey')) {
            $question->load('answerKey');
        }
        $answerKey = $question->answerKey?->answer_key ?? [];
        $maxPoints = (float) $question->points;

        return match ($question->question_type) {
            QuestionType::MultipleChoice => $this->gradeSingleChoice(
                $responseData['selected_option'] ?? null,
                $answerKey['correct_option'] ?? null,
                $maxPoints
            ),
            QuestionType::WordOrder => $this->gradeWordOrder(
                $responseData['ordered_words'] ?? [],
                $answerKey['correct_order'] ?? [],
                $maxPoints
            ),
            QuestionType::FillBlank => $this->gradeSingleChoice(
                $responseData['selected_choice'] ?? null,
                $answerKey['correct_choice'] ?? null,
                $maxPoints
            ),
            QuestionType::Matching => $this->gradeMatching(
                $responseData['pairs'] ?? [],
                $answerKey['pairs'] ?? [],
                $maxPoints
            ),
        };
    }

    public function calculatePercentage(float $earnedPoints, float $maxPoints): float
    {
        if ($maxPoints <= 0) {
            return 0.0;
        }

        return round(($earnedPoints / $maxPoints) * 100, 2);
    }

    private function gradeSingleChoice(mixed $selected, mixed $correct, float $maxPoints): array
    {
        $isCorrect = $selected !== null && $correct !== null && (string) $selected === (string) $correct;

        return [
            'is_correct' => $isCorrect,
            'earned_points' => $isCorrect ? $maxPoints : 0.0,
        ];
    }

    private function gradeWordOrder(mixed $givenOrder, mixed $expectedOrder, float $maxPoints): array
    {
        if (! is_array($givenOrder) || ! is_array($expectedOrder) || count($expectedOrder) === 0) {
            return [
                'is_correct' => false,
                'earned_points' => 0.0,
            ];
        }

        $normalizedGiven = array_values(array_map('strval', $givenOrder));
        $normalizedExpected = array_values(array_map('strval', $expectedOrder));
        $isCorrect = $normalizedGiven === $normalizedExpected;

        return [
            'is_correct' => $isCorrect,
            'earned_points' => $isCorrect ? $maxPoints : 0.0,
        ];
    }

    private function gradeMatching(mixed $givenPairs, mixed $expectedPairs, float $maxPoints): array
    {
        if (! is_array($givenPairs) || ! is_array($expectedPairs) || count($expectedPairs) === 0) {
            return [
                'is_correct' => false,
                'earned_points' => 0.0,
            ];
        }

        $totalPairs = count($expectedPairs);
        $correctPairs = 0;

        foreach ($expectedPairs as $leftId => $rightId) {
            if (isset($givenPairs[$leftId]) && (string) $givenPairs[$leftId] === (string) $rightId) {
                $correctPairs++;
            }
        }

        $earnedPoints = round(($correctPairs / $totalPairs) * $maxPoints, 2);

        return [
            'is_correct' => $correctPairs === $totalPairs,
            'earned_points' => $earnedPoints,
        ];
    }
}
```

**Penjelasan Kode — `app/Services/ScoringService.php`**
- **Fungsi & Tujuan:** Mesin penilaian terpusat di server untuk keempat jenis soal pelajaran (`LessonQuestion`) dan nantinya soal kuis (`QuizQuestion`).
- **Penjelasan Kode:**
  - `gradeQuestion()` hanya memuat `answerKey` jika belum termuat (*lazy-load* aman di server), lalu melakukan pencabangan `match` berdasarkan enum `QuestionType`.
  - `gradeWordOrder()` menormalkan elemen array dengan `array_values(array_map('strval', ...))` sehingga urutan maupun panjang array harus persis sama dengan `correct_order`.
  - `gradeMatching()` menghitung proporsi pasangan benar untuk mendukung penilaian parsial sesuai Aturan Domain #4.
- **Breakdown Query & Skema/Transaksi:**
  - `$question->load('answerKey')` mengeksekusi query ke tabel `lesson_question_answer_keys` murni di memori server saat evaluasi berlangsung.

---

## Bagian C — Verifikasi Akhir

### Task 3.6: Unit & Feature Test (`ScoringServiceTest`, `LessonLearningAndSecurityTest`, `SectionOneContentSeederTest`) & Uji Anti-Bocor Kunci Jawaban

#### Tujuan dan Konsep

Kita menulis dan menjalankan tiga berkas tes untuk memverifikasi seluruh lapisan:
1. **`tests/Unit/ScoringServiceTest.php`:** Menguji penilaian 4 tipe soal (`MultipleChoice`, `FillBlank`, `WordOrder` ketat + distractor, `Matching` dengan penilaian parsial) serta keamanan pembagi nol di `calculatePercentage()`.
2. **`tests/Feature/LessonLearningAndSecurityTest.php` (v1):** Menguji penolakan `404` pada pelajaran `draft`, memverifikasi `answer_key`, `explanation`, `DO_NOT_LEAK`, `correct_option`, dan `correct_order` tidak muncul di props Inertia maupun HTML `data-page`, serta memverifikasi percobaan gagal (`< 75`), lulus (`>= 75`), dan pencatatan `LearnerLessonProgress`. *(Catatan: asersi pemberian `+10 XP` pada `lesson_result['xp_awarded']` dan `XpTransaction` ditambahkan pada Modul 06 bersama `GamificationService`).*
3. **`tests/Feature/SectionOneContentSeederTest.php`:** Memverifikasi integritas seeder Bagian 1 (5 pelajaran, 10 materi, 10 latihan, 25 kosakata pelajaran, 30 soal pelajaran, 20 soal kuis, 0 kosakata kamus mandiri), akurasi penilaian seluruh soal ter-seed lewat `ScoringService`, serta keamanan `GET /learner/lessons/{lesson1}` tanpa kebocoran kunci jawaban.

#### Berkas yang Dibuat

- `tests/Unit/ScoringServiceTest.php` `[BARU]`
- `tests/Feature/LessonLearningAndSecurityTest.php` `[BARU]` *(v1)*
- `tests/Feature/SectionOneContentSeederTest.php` `[BARU]`

#### Langkah dan Kode Lengkap

##### 1. `tests/Unit/ScoringServiceTest.php` `[BARU]`

```php
<?php

use App\Enums\QuestionType;
use App\Models\LessonQuestion;
use App\Models\LessonQuestionAnswerKey;
use App\Services\ScoringService;

test('scoring service grades multiple choice and fill blank questions', function () {
    $service = new ScoringService();

    $mc = new LessonQuestion(['question_type' => QuestionType::MultipleChoice, 'points' => 10]);
    $mc->setRelation('answerKey', new LessonQuestionAnswerKey(['answer_key' => ['correct_option' => 'B']]));

    expect($service->gradeQuestion($mc, ['selected_option' => 'B']))->toBe(['is_correct' => true, 'earned_points' => 10.0]);
    expect($service->gradeQuestion($mc, ['selected_option' => 'A']))->toBe(['is_correct' => false, 'earned_points' => 0.0]);

    $fill = new LessonQuestion(['question_type' => QuestionType::FillBlank, 'points' => 15]);
    $fill->setRelation('answerKey', new LessonQuestionAnswerKey(['answer_key' => ['correct_choice' => 'C']]));

    expect($service->gradeQuestion($fill, ['selected_choice' => 'C']))->toBe(['is_correct' => true, 'earned_points' => 15.0]);
    expect($service->gradeQuestion($fill, ['selected_choice' => 'A']))->toBe(['is_correct' => false, 'earned_points' => 0.0]);
});

test('scoring service grades word order questions strictly with distractor support', function () {
    $service = new ScoringService();

    $wordOrder = new LessonQuestion(['question_type' => QuestionType::WordOrder, 'points' => 10]);
    $wordOrder->setRelation('answerKey', new LessonQuestionAnswerKey([
        'answer_key' => ['correct_order' => ['W2', 'W1']],
    ]));

    expect($service->gradeQuestion($wordOrder, ['ordered_words' => ['W2', 'W1']]))
        ->toBe(['is_correct' => true, 'earned_points' => 10.0]);
    expect($service->gradeQuestion($wordOrder, ['ordered_words' => ['W1', 'W2']]))
        ->toBe(['is_correct' => false, 'earned_points' => 0.0]);
    expect($service->gradeQuestion($wordOrder, ['ordered_words' => ['W2']]))
        ->toBe(['is_correct' => false, 'earned_points' => 0.0]);
    expect($service->gradeQuestion($wordOrder, ['ordered_words' => ['W2', 'W1', 'W3']]))
        ->toBe(['is_correct' => false, 'earned_points' => 0.0]);
    expect($service->gradeQuestion($wordOrder, []))
        ->toBe(['is_correct' => false, 'earned_points' => 0.0]);
});

test('scoring service grades matching questions with partial credit', function () {
    $service = new ScoringService();

    $matching = new LessonQuestion(['question_type' => QuestionType::Matching, 'points' => 9]);
    $matching->setRelation('answerKey', new LessonQuestionAnswerKey([
        'answer_key' => ['pairs' => ['L1' => 'R2', 'L2' => 'R1', 'L3' => 'R3']],
    ]));

    $partial = $service->gradeQuestion($matching, ['pairs' => ['L1' => 'R2', 'L2' => 'R1', 'L3' => 'R1']]);
    expect($partial)->toBe(['is_correct' => false, 'earned_points' => 6.0]);

    $full = $service->gradeQuestion($matching, ['pairs' => ['L1' => 'R2', 'L2' => 'R1', 'L3' => 'R3']]);
    expect($full)->toBe(['is_correct' => true, 'earned_points' => 9.0]);
});

test('scoring service safely handles zero max points', function () {
    $service = new ScoringService();

    expect($service->calculatePercentage(0, 0))->toBe(0.0);
    expect($service->calculatePercentage(75, 100))->toBe(75.0);
});
```

**Penjelasan Kode — `tests/Unit/ScoringServiceTest.php`**
- **Fungsi & Tujuan:** Menguji logika penilaian murni `ScoringService` untuk keempat jenis soal tanpa ketergantungan HTTP atau database.
- **Penjelasan Kode:** Membangun instance `LessonQuestion` dengan relasi `answerKey` di memori, memverifikasi `WordOrder` menolak urutan terbalik/kurang/kelebihan distraktor, serta memverifikasi `Matching` memberi skor parsial `6.0` dari `9.0` untuk 2 dari 3 pasangan benar.

##### 2. `tests/Feature/LessonLearningAndSecurityTest.php` `[BARU]` *(v1)*

```php
<?php

use App\Enums\ActivityType;
use App\Enums\ContentStatus;
use App\Enums\QuestionType;
use App\Models\LearnerLessonProgress;
use App\Models\Lesson;
use App\Models\LessonAttempt;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\BadgeSeeder;
use Database\Seeders\InitialCurriculumSeeder;
use Inertia\Testing\AssertableInertia as Assert;

function registerLearner($test, string $email = 'siswa@example.com'): User
{
    $test->post('/register', [
        'full_name' => 'Siswa Uji',
        'email' => $email,
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect('/learner');

    return User::where('email', $email)->firstOrFail();
}

test('unpublished lessons are hidden from learner and answer keys never appear in learner inertia props', function () {
    $this->seed([InitialCurriculumSeeder::class, BadgeSeeder::class]);
    $learner = registerLearner($this);

    $unit1 = Unit::where('order_number', 1)->firstOrFail();
    $lesson1 = Lesson::where('unit_id', $unit1->id)->where('order_number', 1)->firstOrFail();

    // Draft lesson cannot be opened
    $this->get("/learner/lessons/{$lesson1->id}")->assertNotFound();

    // Add material + exercise with secret answer_key and publish
    $matAct = $lesson1->activities()->create([
        'activity_type' => ActivityType::Material,
        'title' => 'Materi 1',
        'order_number' => 1,
        'is_required' => true,
    ]);
    $matAct->material()->create(['content' => 'Konten materi']);

    $exAct = $lesson1->activities()->create([
        'activity_type' => ActivityType::Exercise,
        'title' => 'Latihan 1',
        'order_number' => 2,
        'is_required' => true,
    ]);
    $question = $exAct->questions()->create([
        'question_type' => QuestionType::MultipleChoice,
        'question_text' => 'Pilih opsi rahasia',
        'question_data' => ['options' => [['id' => 'A', 'label' => 'Salah'], ['id' => 'B', 'label' => 'Benar']]],
        'explanation' => 'Pembahasan rahasia',
        'points' => 10,
        'order_number' => 1,
    ]);
    $question->answerKey()->create(['answer_key' => ['correct_option' => 'B', 'secret_marker' => 'DO_NOT_LEAK']]);

    $wordOrderQuestion = $exAct->questions()->create([
        'question_type' => QuestionType::WordOrder,
        'question_text' => 'Susun kata rahasia',
        'question_data' => [
            'words' => [
                ['id' => 'W1', 'text' => 'ren'],
                ['id' => 'W2', 'text' => "ya'"],
                ['id' => 'W3', 'text' => 'kumu'],
            ],
        ],
        'explanation' => 'Pembahasan susun kata',
        'points' => 10,
        'order_number' => 2,
    ]);
    $wordOrderQuestion->answerKey()->create(['answer_key' => ['correct_order' => ['W2', 'W1']]]);
    $lesson1->update(['status' => ContentStatus::Published]);

    $response = $this->get("/learner/lessons/{$lesson1->id}");
    $response->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Learner/LessonPlayer')
        ->missing('activities.0.questions.0.answer_key')
        ->missing('activities.1.questions.0.answer_key')
        ->missing('activities.1.questions.0.explanation')
        ->missing('activities.1.questions.1.answer_key')
        ->missing('activities.1.questions.1.explanation')
    );

    expect($response->getContent())->not->toContain('DO_NOT_LEAK');
    expect($response->getContent())->not->toContain('correct_option');
    expect($response->getContent())->not->toContain('correct_order');

    // Attempt 1: fail (< 75)
    $attemptId = LessonAttempt::firstOrFail()->id;
    $this->post("/learner/lessons/{$lesson1->id}/activities/{$matAct->id}/complete", ['attempt_id' => $attemptId]);
    $this->post("/learner/lessons/{$lesson1->id}/responses", [
        'attempt_id' => $attemptId,
        'question_id' => $question->id,
        'response_data' => ['selected_option' => 'A'],
    ]);
    $this->post("/learner/lessons/{$lesson1->id}/responses", [
        'attempt_id' => $attemptId,
        'question_id' => $wordOrderQuestion->id,
        'response_data' => ['ordered_words' => ['W1', 'W2']],
    ]);
    $this->post("/learner/lessons/{$lesson1->id}/finish", ['attempt_id' => $attemptId])
        ->assertSessionHas('lesson_result', fn ($res) => $res['status'] === 'failed');

    // Attempt 2: pass (>= 75) -> LearnerLessonProgress tercatat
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
        ->assertSessionHas('lesson_result', fn ($res) => $res['status'] === 'passed');

    $progress = LearnerLessonProgress::where('user_id', $learner->id)
        ->where('lesson_id', $lesson1->id)
        ->firstOrFail();

    expect($progress->status)->toBe('completed');
    expect((float) $progress->best_score)->toBe(100.0);
});
```

**Penjelasan Kode — `tests/Feature/LessonLearningAndSecurityTest.php` (v1)**
- **Fungsi & Tujuan:** Menguji kontrak keamanan kunci jawaban di Inertia props & HTML mentah (`data-page`), proteksi pelajaran `draft` (`404`), serta alur percobaan gagal dan lulus reguler.
- **Penjelasan Kode:**
  - `assertInertia()->missing(...)` memastikan properti `answer_key` dan `explanation` tidak ikut terkirim ke props halaman `Learner/LessonPlayer`, dan `expect($response->getContent())->not->toContain(...)` memverifikasi token rahasia `DO_NOT_LEAK`, `correct_option`, dan `correct_order` tidak muncul di HTML respons.
  - *(Asersi `+10 XP` pada `lesson_result` dan `XpTransaction` akan melengkapi berkas tes ini di Modul 06).*
- **Breakdown Query & Skema/Transaksi:**
  - Memverifikasi pembuatan `LessonAttempt` berurutan (`attempt_number` 1 dan 2) serta penyimpanan `LearnerLessonProgress` (`status = 'completed'`, `best_score = 100.0`) setelah lulus.

##### 3. `tests/Feature/SectionOneContentSeederTest.php` `[BARU]`

```php
<?php

use App\Enums\ActivityType;
use App\Enums\ContentStatus;
use App\Enums\QuestionType;
use App\Models\Lesson;
use App\Models\LessonActivity;
use App\Models\LessonQuestion;
use App\Models\LessonQuestionAnswerKey;
use App\Models\QuizQuestion;
use App\Models\QuizQuestionAnswerKey;
use App\Models\Unit;
use App\Models\UnitQuiz;
use App\Models\User;
use App\Models\Vocabulary;
use App\Services\ScoringService;
use Database\Seeders\BadgeSeeder;
use Database\Seeders\InitialCurriculumSeeder;
use Database\Seeders\SectionOneContentSeeder;
use Inertia\Testing\AssertableInertia as Assert;

test('section one content seeder populates lessons 1.1-1.5 and quiz idempotently without leaking dictionary entries', function () {
    $this->seed([InitialCurriculumSeeder::class, BadgeSeeder::class, SectionOneContentSeeder::class]);
    $this->seed([SectionOneContentSeeder::class]);

    $unit1 = Unit::where('order_number', 1)->firstOrFail();
    expect($unit1->title)->toBe('Identitas, Sapaan & Kata Tanya');

    $lessons = Lesson::where('unit_id', $unit1->id)->orderBy('order_number')->get();

    expect($lessons)->toHaveCount(5);
    expect($lessons->every(fn (Lesson $l) => $l->status === ContentStatus::Published))->toBeTrue();

    expect(LessonActivity::where('activity_type', ActivityType::Material)->count())->toBe(10);
    expect(LessonActivity::where('activity_type', ActivityType::Exercise)->count())->toBe(10);
    expect(Vocabulary::whereNotNull('first_lesson_id')->count())->toBe(25);

    expect(LessonQuestion::count())->toBe(30);
    expect(LessonQuestionAnswerKey::count())->toBe(30);
    expect(LessonQuestion::where('question_type', QuestionType::MultipleChoice)->count())->toBe(14);
    expect(LessonQuestion::where('question_type', QuestionType::WordOrder)->count())->toBe(3);
    expect(LessonQuestion::where('question_type', QuestionType::Matching)->count())->toBe(3);
    expect(LessonQuestion::where('question_type', QuestionType::FillBlank)->count())->toBe(10);

    $quiz = UnitQuiz::where('unit_id', $unit1->id)->firstOrFail();
    expect($quiz->status)->toBe(ContentStatus::Published);
    expect(QuizQuestion::where('quiz_id', $quiz->id)->count())->toBe(20);
    expect(QuizQuestion::where('quiz_id', $quiz->id)->where('question_type', QuestionType::WordOrder)->count())->toBe(2);
    expect(QuizQuestionAnswerKey::count())->toBe(20);

    foreach ($lessons as $lesson) {
        $activities = $lesson->activities()->orderBy('order_number')->get();
        expect($activities)->toHaveCount(4);
        expect($activities[0]->activity_type)->toBe(ActivityType::Material);
        expect($activities[1]->activity_type)->toBe(ActivityType::Exercise);
        expect($activities[2]->activity_type)->toBe(ActivityType::Material);
        expect($activities[3]->activity_type)->toBe(ActivityType::Exercise);
        expect(QuizQuestion::where('quiz_id', $quiz->id)->where('primary_lesson_id', $lesson->id)->count())->toBe(4);
    }

    expect(Vocabulary::dictionary()->count())->toBe(0);
});

test('all seeded lesson and quiz questions grade accurately including partial matching', function () {
    $this->seed([InitialCurriculumSeeder::class, SectionOneContentSeeder::class]);

    $scoring = app(ScoringService::class);

    foreach (LessonQuestion::with('answerKey')->get() as $question) {
        $key = $question->answerKey->answer_key;
        $response = match ($question->question_type) {
            QuestionType::MultipleChoice => ['selected_option' => $key['correct_option']],
            QuestionType::WordOrder => ['ordered_words' => $key['correct_order']],
            QuestionType::FillBlank => ['selected_choice' => $key['correct_choice']],
            QuestionType::Matching => ['pairs' => $key['pairs']],
        };

        $graded = $scoring->gradeQuestion($question, $response);
        expect($graded['is_correct'])->toBeTrue();
        expect($graded['earned_points'])->toBe((float) $question->points);

        if ($question->question_type === QuestionType::WordOrder) {
            $wrongOrder = $scoring->gradeQuestion($question, [
                'ordered_words' => array_reverse($key['correct_order']),
            ]);
            expect($wrongOrder['is_correct'])->toBeFalse();
            expect($wrongOrder['earned_points'])->toBe(0.0);
        }

        if ($question->question_type === QuestionType::Matching) {
            $halfPairs = array_slice($key['pairs'], 0, 2, true);
            $partial = $scoring->gradeQuestion($question, ['pairs' => $halfPairs]);
            expect($partial['is_correct'])->toBeFalse();
            expect($partial['earned_points'])->toBe(5.0);
        }
    }

    foreach (QuizQuestion::with('answerKey')->get() as $quizQuestion) {
        $key = $quizQuestion->answerKey->answer_key;
        $response = match ($quizQuestion->question_type) {
            QuestionType::MultipleChoice => ['selected_option' => $key['correct_option']],
            QuestionType::WordOrder => ['ordered_words' => $key['correct_order']],
            QuestionType::FillBlank => ['selected_choice' => $key['correct_choice']],
            QuestionType::Matching => ['pairs' => $key['pairs']],
        };

        $graded = $scoring->gradeQuestion($quizQuestion, $response);
        expect($graded['is_correct'])->toBeTrue();
        expect($graded['earned_points'])->toBe((float) $quizQuestion->points);
    }
});

test('learner can open seeded lesson 1.1 without answer keys in inertia props', function () {
    $this->seed([InitialCurriculumSeeder::class, BadgeSeeder::class, SectionOneContentSeeder::class]);

    $this->post('/register', [
        'full_name' => 'Pelajar Bagian 1',
        'email' => 'pelajar.bagian1@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect('/learner');

    $user = User::where('email', 'pelajar.bagian1@example.com')->firstOrFail();
    $this->actingAs($user);

    $unit1 = Unit::where('order_number', 1)->firstOrFail();
    $lesson1 = Lesson::where('unit_id', $unit1->id)->where('order_number', 1)->firstOrFail();

    $response = $this->get("/learner/lessons/{$lesson1->id}");
    $response->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Learner/LessonPlayer')
        ->has('activities', 4)
        ->has('activities.1.questions', 3)
        ->has('activities.3.questions', 3)
        ->missing('activities.1.questions.0.answer_key')
        ->missing('activities.1.questions.0.explanation')
        ->missing('activities.3.questions.0.answer_key')
        ->missing('activities.3.questions.0.explanation')
    );

    expect($response->getContent())->not->toContain('correct_option');
    expect($response->getContent())->not->toContain('correct_choice');
    expect($response->getContent())->not->toContain('correct_order');
});
```

**Penjelasan Kode — `tests/Feature/SectionOneContentSeederTest.php`**
- **Fungsi & Tujuan:** Memastikan konten Bagian 1 ter-seed secara idempoten, seluruh 30 soal pelajaran + 20 soal kuis dinilai akurat oleh `ScoringService`, dan Pelajaran 1.1 aman dibuka tanpa membocorkan kunci jawaban.
- **Penjelasan Kode:**
  - Tes 1 menjalankan `SectionOneContentSeeder` dua kali untuk membuktikan sifat idempoten dan memverifikasi sebaran 4 jenis soal serta `Vocabulary::dictionary()->count() === 0`.
  - Tes 2 menguji setiap `LessonQuestion` dan `QuizQuestion` terhadap kunci jawabannya, termasuk pembalikan `WordOrder` dan penilaian parsial `Matching` (`5.0` poin).
  - Tes 3 membuka `GET /learner/lessons/{lesson1}` dan memastikan `activities.1.questions` serta `activities.3.questions` bebas `answer_key`, `explanation`, `correct_option`, `correct_choice`, dan `correct_order`.
- **Breakdown Query & Skema/Transaksi:**
  - Menjalankan seeder penuh ke SQLite `:memory:` lalu mengaudit agregat baris serta payload Inertia.

#### Checkpoint Verifikasi Akhir Modul 03

1. Jalankan seluruh test suite dan kompilasi Vite:

```powershell
php artisan test --filter=ScoringServiceTest
php artisan test --filter=LessonLearningAndSecurityTest
php artisan test --filter=SectionOneContentSeederTest
php artisan test
npm run build
```

**Penjelasan Kode — Eksekusi Tes Unit, Fitur, Seeder & Build Frontend**
- **Fungsi & Tujuan:** Memastikan mesin penilaian, keamanan anti-bocor kunci jawaban, seeder Bagian 1, seluruh suite tes aplikasi, dan bundel produksi Vite lulus sempurna.
- **Penjelasan Kode:** Perintah `--filter` menjalankan masing-masing suite baru secara terfokus, `php artisan test` menjalankan regresi penuh, dan `npm run build` mengompilasi aset akhir.

2. **Uji Langsung Pelajaran 1.1 & Audit `data-page` di Browser:**
   - Buka `http://127.0.0.1:8000/learner` sebagai Pelajar, lalu klik simpul **MULAI** pada **Pelajaran 1.1: Kata Ganti Tunggal & Jamak Awal**.
   - **Audit Anti-Bocor Kunci Jawaban:** Klik kanan pada halaman -> pilih **View Page Source** (atau buka DevTools -> tab Elements pada `<div id="app" data-page="...">`), lalu tekan `Ctrl+F` dan cari `answer_key`, `correct_option`, `correct_order`, atau `correct_choice`. Pastikan **0 hasil ditemukan**!
   - Selesaikan seluruh langkah secara berurutan (kartu materi singkat → soal satu per satu dengan **Periksa Jawaban** lalu **Lanjut** → kartu materi berikutnya → soal satu per satu), lalu klik **Selesaikan Pelajaran**. Pastikan skor tampil (`>= 75` untuk lulus) dan saat kembali ke `/learner`, simpul **Pelajaran 1.1** berubah menjadi lingkaran hijau (**Selesai**) sementara **Pelajaran 1.2** terbuka menjadi **MULAI**.

---

[Sebelumnya: Modul 02](./02-inc1b-jalur-belajar-dan-kamus-digital.md) | [Daftar Isi](./00-peta-tutorial-dan-persiapan.md) | [Selanjutnya: Modul 04](./04-inc2a-kuis-unit-dan-buka-bagian-berikutnya.md)
