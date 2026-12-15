[Sebelumnya: Modul 03](./03-inc1c-pelajaran-dan-latihan-interaktif.md) | [Daftar Isi](./00-peta-tutorial-dan-persiapan.md) | [Selanjutnya: Modul 05](./05-inc2b-rekomendasi-adaptif-dan-remedial.md)

# Modul 04 (Increment 2A): Kuis Unit dan Pembukaan Bagian Berikutnya

Pada modul ini kita memulai **Increment 2** dengan mengaktifkan alur **Kuis Bagian** untuk Pelajar: setelah menyelesaikan seluruh 5 pelajaran pada Bagian 1 (Increment 1C), Pelajar kini dapat mengerjakan **Kuis Bagian** berisi 15–20 soal terstruktur. Jika memperoleh skor minimal **75**, sistem mencatat kelulusan di server dan **otomatis membuka Bagian 2** secara permanen pada tabel `unit_unlocks` (unit yang sudah terbuka tidak pernah terkunci kembali).

Modul ini disusun dengan pendekatan **Top-Down per Fitur (Frontend-First, Opsi 3)**:
1. **Bagian A (Frontend First):** Membangun halaman fokus `QuizPlayer.jsx` dan menyambungkan `QuizNode` pada `LearningPath.jsx`, lalu memasang *mock route* sementara di `routes/web.php` untuk langsung memverifikasi tampilan dan interaksi 4 jenis soal kuis di browser (*Checkpoint Visual Browser*).
2. **Bagian B (Backend Nyata & Integrasi):** Menggunakan skema, enum, model, dan seeder Kuis Bagian yang sudah tersedia sejak Modul 01, memperluas `AccessControlService`, membangun `QuizService` (v1) dan `Learner\QuizController` (tanpa membocorkan `answerKey`), memperbarui `LearningPathController`, memastikan kanal flash `quiz_result` di `HandleInertiaRequests`, serta mengganti *mock route* dengan rute backend nyata.
3. **Bagian C (Verifikasi Akhir):** Menulis `QuizAndRemedialTest` (v1) untuk memverifikasi gerbang 5 pelajaran, keamanan props Inertia, dan pembukaan Bagian 2 otomatis, lalu melakukan uji coba *end-to-end* di browser.

> **Cakupan Increment 2A (*Zero Forward-Reference Error*):**
> - Fitur **Rekomendasi Remedial Adaptif** (`RecommendationService`, `RemedialAssignment`, serta pemblokiran kuis ulang `422` saat remedial belum tuntas) diaktifkan pada **Increment 2B (Modul 05)**.
> - Pemberian **+25 XP Kuis**, Level, dan Lencana (`GamificationService`) diaktifkan pada **Increment 2C (Modul 06)**.

Sebelum mulai menulis kode, buat branch Git khusus Increment 2A dari posisi akhir Modul 03:

```powershell
git checkout -b inc-2a-unit-quiz
```

**Penjelasan Kode — Persiapan Branch Git Increment 2A**
- **Fungsi & Tujuan:** Mengisolasi seluruh perubahan fitur Kuis Unit dan pembukaan Bagian berikutnya pada branch `inc-2a-unit-quiz` agar riwayat pengembangan per increment tetap rapi.
- **Penjelasan Kode:** Perintah `git checkout -b inc-2a-unit-quiz` membuat sekaligus memindahkan *working tree* ke branch baru berbasis state terakhir Modul 03.
- **Breakdown Query & Skema/Transaksi:** Tidak ada operasi database; seluruh perubahan di Bagian A hanya menyentuh antarmuka React dan rute simulasi.

---

## Bagian A (Frontend First): UI Pemutar Kuis, Simpul Jalur & Mock Route

> **Catatan Alur Top-Down (Bagian A):** Fitur pada bagian ini disusun dari atas ke bawah: **Rute & Data Dummy (`[SEMENTARA / MOCK]`) → Halaman Utama (`Pages/`) → Layout & Komponen Pendukung**. Karena halaman utama mengimpor komponen yang ditulis di langkah akhir Bagian A, **selesaikan seluruh berkas Bagian A terlebih dahulu**, lalu jalankan **Checkpoint Visual Browser**.

### Tujuan dan Konsep

Membangun antarmuka **Kuis Bagian** terlebih dahulu memungkinkan Anda menguji tata letak `FocusLayout`, indikator nomor soal, keempat komponen soal terstruktur (`MultipleChoice`, `WordOrder`, `MatchingPairs`, `FillBlank`), validasi kelengkapan di klien, serta kartu hasil lulus/gagal langsung di browser sebelum menyambungkannya ke controller dan service backend:

1. **`resources/js/Pages/Learner/QuizPlayer.jsx` `[BARU]`:** Pemutar Kuis Bagian berbasis `FocusLayout` yang siap menerima prop `unit`, `quiz`, `attempt`, `questions`, dan flash `quiz_result` (termasuk slot `xp_awarded` dan `remedials` yang otomatis tersembunyi bila nilainya `0`/`[]` hingga Modul 05 dan 06).
2. **`resources/js/Pages/Learner/LearningPath.jsx` `[UBAH]`:** Memastikan komponen `QuizNode` pada jalur belajar merender simpul Kuis Bagian untuk status `active`, `completed`, `unpublished`, dan `locked` serta terhubung ke `/learner/quizzes/${unit.id}`.
3. **`routes/web.php` `[SEMENTARA / MOCK]`:** Menambahkan rute simulasi `GET /learner/quizzes/{unit}` dan `POST /learner/quizzes/{unit}/submit` untuk menguji skenario lulus (`>= 75`) maupun gagal (`< 75`) secara visual di browser.

### Berkas yang Dibuat atau Diubah (Bagian A)

- `resources/js/Pages/Learner/QuizPlayer.jsx` `[BARU]`
- `resources/js/Pages/Learner/LearningPath.jsx` `[UBAH]`
- `routes/web.php` `[SEMENTARA / MOCK]`

### Langkah dan Kode Lengkap (Bagian A)

#### Task 4.1: Route Mock Sementara di `routes/web.php` `[SEMENTARA / MOCK]`

Untuk langsung mencoba `QuizPlayer.jsx` di browser sebelum menyambungkan `QuizService` dan `QuizController`, tambahkan impor sementara `Inertia\Inertia` di bagian atas `routes/web.php` serta rute simulasi di dalam grup `learner`:

```php
// + TAMBAHKAN sementara import Inertia di atas routes/web.php untuk mock Bagian A
use Inertia\Inertia;
```

**Penjelasan Kode — `routes/web.php` (Impor `Inertia` Sementara)**
- **Fungsi & Tujuan:** Memungkinkan closure route sementara memanggil `Inertia::render(...)` secara langsung.
- **Penjelasan Kode:** Impor ini hanya dipakai selama fase *mock* di Bagian A dan dibersihkan kembali pada Bagian B saat diganti oleh `LearnerQuizController`.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query database pada blok impor.

```php
    // [SEMENTARA / MOCK] Route simulasi UI QuizPlayer (akan diganti LearnerQuizController di Bagian B)
    Route::get('/quizzes/{unit}', function (string $unit) {
        return Inertia::render('Learner/QuizPlayer', [
            'unit' => [
                'id' => $unit,
                'title' => 'Identitas, Sapaan & Kata Tanya',
                'order_number' => 1,
            ],
            'quiz' => [
                'id' => 'mock-quiz-1',
                'title' => 'Kuis Bagian 1: Identitas, Sapaan & Kata Tanya',
                'description' => 'Simulasi UI 4 jenis soal Kuis Bagian (mock sementara).',
                'passing_score' => 75,
            ],
            'attempt' => [
                'id' => 'mock-attempt-1',
                'attempt_number' => 1,
            ],
            'questions' => [
                [
                    'id' => 'mock-q1',
                    'question_type' => 'multiple_choice',
                    'question_text' => "Apa arti kata ganti 'i kau'?",
                    'question_data' => [
                        'options' => [
                            ['id' => 'A', 'label' => 'Aku'],
                            ['id' => 'B', 'label' => 'Engkau'],
                            ['id' => 'C', 'label' => 'Ia'],
                            ['id' => 'D', 'label' => 'Mereka'],
                        ],
                    ],
                    'points' => 25,
                    'order_number' => 1,
                ],
                [
                    'id' => 'mock-q2',
                    'question_type' => 'word_order',
                    'question_text' => "Susun balok kata berikut untuk arti 'saya juga':",
                    'question_data' => [
                        'words' => [
                            ['id' => 'W1', 'text' => 'ren'],
                            ['id' => 'W2', 'text' => "ya'"],
                            ['id' => 'W3', 'text' => 'kumu'],
                        ],
                    ],
                    'points' => 25,
                    'order_number' => 2,
                ],
                [
                    'id' => 'mock-q3',
                    'question_type' => 'matching',
                    'question_text' => 'Cocokkan salam dengan artinya:',
                    'question_data' => [
                        'left_items' => [
                            ['id' => 'L1', 'text' => 'Siambae'],
                            ['id' => 'L2', 'text' => 'Tabea'],
                        ],
                        'right_items' => [
                            ['id' => 'R1', 'text' => 'Selamat siang'],
                            ['id' => 'R2', 'text' => 'Selamat pagi'],
                        ],
                    ],
                    'points' => 25,
                    'order_number' => 3,
                ],
                [
                    'id' => 'mock-q4',
                    'question_type' => 'fill_blank',
                    'question_text' => "Lengkapi ungkapan 'Terima kasih. Sampai ketemu lagi':",
                    'question_data' => [
                        'template' => 'Tirima kase. ___',
                        'choices' => [
                            ['id' => 'A', 'label' => 'Men musoma'],
                            ['id' => 'B', 'label' => 'Siambae'],
                            ['id' => 'C', 'label' => 'Tabea'],
                        ],
                    ],
                    'points' => 25,
                    'order_number' => 4,
                ],
            ],
        ]);
    })->name('quizzes.show');

    Route::post('/quizzes/{unit}/submit', function () {
        $responses = collect(request()->input('responses', []))->keyBy('question_id');
        $q1Selected = data_get($responses->get('mock-q1'), 'response_data.selected_option');
        $passed = $q1Selected === 'B';

        return back()->with('quiz_result', [
            'score' => $passed ? 85 : 50,
            'status' => $passed ? 'passed' : 'failed',
            'xp_awarded' => 0,
            'new_badges' => [],
            'unlocked_next_unit' => $passed ? [
                'id' => 'mock-unit-2',
                'title' => 'Keluarga, Tempat Tinggal & Arah',
                'order_number' => 2,
            ] : null,
            'remedials' => [],
            'review_items' => [
                [
                    'question_id' => 'mock-q1',
                    'question_text' => "Apa arti kata ganti 'i kau'?",
                    'is_correct' => $passed,
                    'earned_points' => $passed ? 25 : 0,
                    'max_points' => 25,
                    'explanation' => "'i kau' berarti Engkau.",
                ],
            ],
        ]);
    })->name('quizzes.submit');
```

**Penjelasan Kode — `routes/web.php` (`[SEMENTARA / MOCK]` Rute Kuis)**
- **Fungsi & Tujuan:** Menyediakan data *dummy* terstruktur untuk keempat jenis soal dan simulasi hasil `quiz_result` (lulus vs gagal) agar UI `QuizPlayer.jsx` dapat langsung diuji interaktif di browser sebelum service dan controller backend dihubungkan.
- **Penjelasan Kode:**
  - `GET /learner/quizzes/{unit}` menerima parameter string `$unit` (misalnya `mock-unit-1`) tanpa route-model binding `Unit::class` sehingga langsung merender 4 soal contoh tanpa menyentuh tabel `unit_quizzes`.
  - `POST /learner/quizzes/{unit}/submit` memeriksa jawaban soal pertama (`mock-q1`): jika memilih `'B'`, simulasi mengembalikan status `'passed'` (`85 / 100` + `unlocked_next_unit`); jika memilih opsi lain, simulasi mengembalikan `'failed'` (`50 / 100`).
- **Breakdown Query & Skema/Transaksi:** Tidak ada query atau penulisan database; seluruh payload dibentuk di memori PHP sebagai simulasi sementara.

---

#### Task 4.2: Halaman Pemutar Kuis (`QuizPlayer.jsx`) `[BARU]` & Simpul Kuis (`LearningPath.jsx`) `[UBAH]`

1. Buat halaman React `resources/js/Pages/Learner/QuizPlayer.jsx` `[BARU]` dengan isi lengkap berikut:

```jsx
import React, { useState } from 'react';
import { Head, router, usePage } from '@inertiajs/react';
import { Sparkles, AlertTriangle, AlertCircle } from 'lucide-react';
import FocusLayout from '../../Layouts/FocusLayout';
import TactileButton from '../../Components/UI/TactileButton';
import StatusBadge from '../../Components/UI/StatusBadge';
import MultipleChoice from '../../Components/Questions/MultipleChoice';
import WordOrder from '../../Components/Questions/WordOrder';
import MatchingPairs from '../../Components/Questions/MatchingPairs';
import FillBlank from '../../Components/Questions/FillBlank';

export default function QuizPlayer({ unit, quiz, attempt, questions }) {
    const { flash, errors } = usePage().props;
    const quizResult = flash?.quiz_result;

    const [answers, setAnswers] = useState({});
    const [confirmError, setConfirmError] = useState('');
    const [submitting, setSubmitting] = useState(false);

    const answeredCount = questions.filter((q) => Boolean(answers[q.id])).length;

    const handleSubmit = () => {
        if (answeredCount < questions.length) {
            setConfirmError(`Masih ada ${questions.length - answeredCount} soal yang belum dijawab.`);
            return;
        }
        setConfirmError('');
        setSubmitting(true);

        const payload = questions.map((q) => ({
            question_id: q.id,
            response_data: answers[q.id],
        }));

        router.post(
            `/learner/quizzes/${unit.id}/submit`,
            {
                attempt_id: attempt.id,
                responses: payload,
            },
            {
                preserveScroll: true,
                onFinish: () => setSubmitting(false),
            }
        );
    };

    return (
        <FocusLayout
            closeHref="/learner"
            progressValue={quizResult ? questions.length : answeredCount}
            progressMax={Math.max(1, questions.length)}
            progressTone="accent"
            progressLabel={`${answeredCount} / ${questions.length} terjawab`}
        >
            <Head title={quiz.title} />

            {quizResult ? (
                <div className="bg-surface border border-border-subtle rounded-[20px] shadow-focal p-6 sm:p-8 space-y-6 animate-slide-up">
                    <div className="text-center space-y-3">
                        <StatusBadge
                            status={quizResult.status}
                            labelOverride={quizResult.status === 'passed' ? 'Lulus Kuis Bagian' : 'Belum Lulus Kuis Bagian'}
                        />
                        <h1 className="font-display text-4xl font-bold text-ink">{quizResult.score} / 100</h1>

                        {quizResult.xp_awarded > 0 && (
                            <span className="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-[10px] bg-accent text-ink text-sm font-bold">
                                <Sparkles className="w-4 h-4" aria-hidden="true" />
                                +{quizResult.xp_awarded} XP
                            </span>
                        )}

                        {quizResult.unlocked_next_unit && (
                            <p className="text-sm font-semibold text-success">
                                Bagian {quizResult.unlocked_next_unit.order_number} ({quizResult.unlocked_next_unit.title}) kini terbuka!
                            </p>
                        )}
                    </div>

                    {quizResult.remedials?.length > 0 && (
                        <div className="bg-accent-tint border-2 border-accent-border rounded-[16px] p-5 space-y-3">
                            <div className="flex items-center gap-2 font-display font-bold text-lg text-ink">
                                <AlertTriangle className="w-5 h-5" aria-hidden="true" />
                                <span>Rekomendasi Remedial Wajib (Maks. 3 Pelajaran)</span>
                            </div>
                            <p className="text-sm text-ink-soft">
                                Selesaikan pelajaran berikut terlebih dahulu sebelum mengulang Kuis Bagian:
                            </p>
                            <div className="space-y-2">
                                {quizResult.remedials.map((r) => (
                                    <div key={r.id} className="bg-surface border border-accent-border rounded-[12px] p-3.5 flex flex-wrap items-center justify-between gap-2">
                                        <div>
                                            <p className="text-xs font-bold text-ink-soft">
                                                Prioritas #{r.priority_order} | {r.error_count} kesalahan
                                            </p>
                                            <p className="font-bold text-ink">
                                                Pelajaran {unit.order_number}.{r.lesson_order}: {r.lesson_title}
                                            </p>
                                        </div>
                                        <TactileButton
                                            variant="accent"
                                            href={`/learner/lessons/${r.lesson_id}?mode=remedial&assignment=${r.id}`}
                                            className="min-h-11 px-4 text-xs"
                                        >
                                            Mulai Remedial
                                        </TactileButton>
                                    </div>
                                ))}
                            </div>
                        </div>
                    )}

                    <div className="space-y-2.5">
                        <h2 className="font-display text-lg font-bold text-ink">Pembahasan Jawaban</h2>
                        {quizResult.review_items?.map((item, idx) => (
                            <div key={item.question_id} className="p-3.5 rounded-[12px] bg-surface-soft border border-border-subtle space-y-1">
                                <p className="font-semibold text-sm text-ink">
                                    {idx + 1}. {item.question_text}
                                </p>
                                <p className={`text-xs font-bold ${item.is_correct ? 'text-success' : 'text-brand'}`}>
                                    {item.is_correct ? 'Benar' : 'Belum tepat'} ({item.earned_points} / {item.max_points} poin)
                                </p>
                                {item.explanation && <p className="text-xs text-ink-soft">{item.explanation}</p>}
                            </div>
                        ))}
                    </div>

                    <div className="flex justify-center">
                        <TactileButton variant="brand" href="/learner">
                            Kembali ke Jalur Belajar
                        </TactileButton>
                    </div>
                </div>
            ) : (
                <div className="space-y-6">
                    <div className="bg-surface border border-border-subtle rounded-[20px] p-5 space-y-3">
                        <p className="text-xs font-bold uppercase text-ink-soft">
                            Evaluasi Bagian {unit.order_number}: {unit.title}
                        </p>
                        <h1 className="font-display text-2xl font-bold text-ink">{quiz.title}</h1>
                        <p className="text-sm text-ink-soft">
                            Jawab seluruh {questions.length} soal dengan nilai kelulusan minimal {quiz.passing_score}.
                        </p>
                        <div className="flex flex-wrap gap-1.5 pt-1">
                            {questions.map((q, idx) => (
                                <a
                                    key={q.id}
                                    href={`#quiz-q-${idx + 1}`}
                                    className={`w-9 h-9 rounded-[8px] flex items-center justify-center text-xs font-bold border ${
                                        answers[q.id]
                                            ? 'bg-success text-white border-success-lip'
                                            : 'bg-surface-soft text-ink-soft border-border-control'
                                    }`}
                                >
                                    {idx + 1}
                                </a>
                            ))}
                        </div>
                    </div>

                    {questions.map((q, idx) => (
                        <section
                            id={`quiz-q-${idx + 1}`}
                            key={q.id}
                            className={`bg-surface border rounded-[16px] p-5 space-y-4 ${
                                confirmError && !answers[q.id] ? 'border-2 border-brand' : 'border-border-subtle'
                            }`}
                        >
                            <div className="flex items-center justify-between">
                                <span className="text-xs font-bold text-ink-soft">
                                    Soal {idx + 1} / {questions.length} ({q.points} poin)
                                </span>
                                {!answers[q.id] && confirmError && (
                                    <span className="text-xs font-bold text-brand">Belum dijawab</span>
                                )}
                            </div>
                            <p className="font-semibold text-ink">{q.question_text}</p>

                            {q.question_type === 'word_order' ? (
                                <WordOrder
                                    question={q}
                                    value={answers[q.id]}
                                    disabled={submitting}
                                    onChange={(val) => setAnswers({ ...answers, [q.id]: val })}
                                />
                            ) : q.question_type === 'matching' ? (
                                <MatchingPairs
                                    question={q}
                                    value={answers[q.id]}
                                    disabled={submitting}
                                    onChange={(val) => setAnswers({ ...answers, [q.id]: val })}
                                />
                            ) : q.question_type === 'fill_blank' ? (
                                <FillBlank
                                    question={q}
                                    value={answers[q.id]}
                                    disabled={submitting}
                                    onChange={(val) => setAnswers({ ...answers, [q.id]: val })}
                                />
                            ) : (
                                <MultipleChoice
                                    question={q}
                                    value={answers[q.id]}
                                    disabled={submitting}
                                    onChange={(val) => setAnswers({ ...answers, [q.id]: val })}
                                />
                            )}
                        </section>
                    ))}

                    {(confirmError || errors?.responses) && (
                        <div role="alert" className="p-4 rounded-[12px] bg-brand-tint border border-brand text-brand text-sm font-semibold flex items-center gap-2">
                            <AlertCircle className="w-5 h-5 shrink-0" aria-hidden="true" />
                            <span>{confirmError || errors.responses}</span>
                        </div>
                    )}

                    <div className="flex justify-end">
                        <TactileButton variant="brand" disabled={submitting} onClick={handleSubmit}>
                            {submitting ? 'Menilai Jawaban...' : 'Kirim Jawaban Kuis Bagian'}
                        </TactileButton>
                    </div>
                </div>
            )}
        </FocusLayout>
    );
}
```

**Penjelasan Kode — `resources/js/Pages/Learner/QuizPlayer.jsx`**
- **Fungsi & Tujuan:** Menyediakan halaman fokus pengerjaan Kuis Bagian di atas `FocusLayout` yang mendukung keempat jenis soal terstruktur (`MultipleChoice`, `WordOrder`, `MatchingPairs`, `FillBlank`), navigasi nomor soal cepat, validasi kelengkapan sebelum dikirim, dan layar hasil evaluasi (`quiz_result`).
- **Penjelasan Kode:**
  - Membaca `flash?.quiz_result` dan `errors` dari `usePage().props`. Selama `quizResult` kosong, halaman merender daftar soal beserta tombol lompat nomor `#quiz-q-{n}` yang berubah hijau saat soal terjawab.
  - `handleSubmit()` memeriksa apakah `answeredCount < questions.length`; bila belum lengkap, kotak soal yang masih kosong otomatis mendapat bingkai merah `border-2 border-brand` beserta pesan peringatan.
  - Saat `quizResult` terisi, layar menampilkan skor `/ 100`, `StatusBadge` (`Lulus Kuis Bagian` atau `Belum Lulus Kuis Bagian`), notifikasi pembukaan Bagian berikutnya (`quizResult.unlocked_next_unit`), serta pembahasan setiap soal (`review_items`). Slot `xp_awarded` dan `remedials` tetap tersembunyi rapi bila bernilai `0` dan `[]` hingga Modul 05 dan 06.
- **Breakdown Query & Skema/Transaksi:** Komponen klien murni; payload jawaban dikirim ke `POST /learner/quizzes/{unit}/submit` tanpa pernah menerima kunci jawaban di props.

2. Buka `resources/js/Pages/Learner/LearningPath.jsx` `[UBAH]`, pastikan komponen `QuizNode` dan pemanggilannya di akhir daftar `LessonNode` sudah lengkap untuk merender status `active`, `completed`, `unpublished`, dan `locked` (komponen ini telah disiapkan kerangkanya sejak Modul 02 dan kini diaktifkan oleh data `unit.quiz`):

```jsx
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
```

**Penjelasan Kode — `resources/js/Pages/Learner/LearningPath.jsx` (`QuizNode`)**
- **Fungsi & Tujuan:** Menampilkan simpul evaluasi akhir bagian tepat di bawah simpul pelajaran ke-5 (`<QuizNode unit={unit} />`) dengan pembedaan status `active`, `completed`, `unpublished`, dan `locked` secara visual maupun aksesibel.
- **Penjelasan Kode:**
  - Ketika `status === 'active'`, simpul menampilkan tag `KUIS BAGIAN` dan tombol lingkaran `84×84px` (`tactile-accent`, ikon `text-ink` kontras di atas aksen emas) yang mengarah ke `/learner/quizzes/${unit.id}`.
  - Status `completed` memakai `tactile-success` dengan ikon putih, sedangkan status terkunci/belum terbit memakai `tactile-locked` yang non-interaktif.
- **Breakdown Query & Skema/Transaksi:** Komponen tampilan murni; membaca properti `unit.quiz` dari props Inertia.

---

#### Task 4.3: Checkpoint Visual Browser (Bagian A)

Bangun aset frontend lalu jalankan server pengembangan lokal:

```powershell
npm run build
php artisan serve
```

**Penjelasan Kode — Checkpoint Visual Browser (Bagian A)**
- **Fungsi & Tujuan:** Mengompilasi JSX `QuizPlayer.jsx` dan `LearningPath.jsx` dengan Vite serta membuka server lokal `http://127.0.0.1:8000` untuk inspeksi visual sebelum masuk ke integrasi backend.
- **Penjelasan Kode:** `npm run build` memastikan tidak ada galat sintaks JSX/CSS Tailwind v4, sedangkan `php artisan serve` menyajikan rute simulasi `/learner/quizzes/mock-unit-1`.
- **Breakdown Query & Skema/Transaksi:** Tidak ada operasi database pada proses build aset.

**Daftar Periksa Visual di Browser (Login sebagai Pelajar, lalu buka `http://127.0.0.1:8000/learner/quizzes/mock-unit-1`):**
1. Periksa header `FocusLayout`: tombol tutup (`X`) menuju `/learner`, bilah progres berwarna aksen emas, dan nomor soal `1`–`4` di kartu atas.
2. Coba klik **Kirim Jawaban Kuis Bagian** saat ada soal yang kosong: pastikan muncul pesan kesalahan `Masih ada ... soal yang belum dijawab.` dan kartu soal yang belum dijawab mendapat bingkai merah `border-brand`.
3. Jawab keempat tipe soal (`MultipleChoice`, `WordOrder`, `MatchingPairs`, `FillBlank`) dan uji **dua skenario hasil**:
   - Pilih opsi **`B` (`Engkau`)** pada Soal 1 $\rightarrow$ klik kirim $\rightarrow$ pastikan muncul badge **`Lulus Kuis Bagian`**, skor **`85 / 100`**, pesan **`Bagian 2 (Keluarga, Tempat Tinggal & Arah) kini terbuka!`**, dan daftar pembahasan.
   - Muat ulang halaman, pilih opsi **`A` (`Aku`)** pada Soal 1 $\rightarrow$ klik kirim $\rightarrow$ pastikan muncul badge **`Belum Lulus Kuis Bagian`** dan skor **`50 / 100`**.
4. Periksa responsivitas di DevTools (`< 768px` dan desktop `>= 1024px`). Setelah tampilan lolos inspeksi visual, lanjutkan ke **Bagian B**.

---

## Bagian B (Backend Nyata & Integrasi): Service, Controller & Rute Kuis

> **Catatan Alur Top-Down (Bagian B):** Integrasi backend disusun dari gerbang HTTP ke lapisan data: **Rute Nyata (`[UBAH → INTEGRASI BACKEND]`) & Controller → FormRequest / Policy / Middleware → Service (`app/Services/`) → Model / Enum / Migration / Seeder**. **Selesaikan seluruh berkas Bagian B terlebih dahulu** sebelum menjalankan tes otomatis di Bagian C.

### Tujuan dan Konsep

Seluruh skema basis data lengkap (25 tabel), 7 Enum PHP, 25 Eloquent Model, serta Seeder awal **sudah dibuat utuh dan dijalankan sejak Modul 01** (migrasi `2026_01_01_000003` & `000004`, seeder `InitialCurriculumSeeder` & `SectionOneContentSeeder`), dan `SectionOneContentSeederTest.php` sudah dibuat pada Modul 03. Ringkasan komponen yang telah tersedia untuk fitur Kuis Bagian:

| Komponen | Lokasi yang Sudah Tersedia dari Modul 01 / 03 | Peran di Modul 04 |
| --- | --- | --- |
| **Tabel & Migrasi** | `unit_quizzes`, `quiz_questions`, `quiz_question_answer_keys`, `quiz_attempts`, `quiz_responses`, `unit_unlocks` (`000003` & `000004`) | Penyimpanan metadata kuis, soal + kunci terisolasi, percobaan, jawaban, dan pembukaan unit |
| **Enum PHP** | `ContentStatus`, `QuestionType`, `AttemptStatus` | Status terbit, 4 tipe soal, dan status percobaan (`in_progress`, `passed`, `failed`) |
| **Eloquent Models** | `UnitQuiz`, `QuizQuestion`, `QuizQuestionAnswerKey`, `QuizAttempt`, `QuizResponse`, `Unit`, `UnitUnlock`, `Profile` | Relasi Eloquent dan *Enum casting* |
| **Seeder & Tes Seeder** | `SectionOneContentSeeder` (Bagian 1: 5 pelajaran, 30 soal, 20 soal Kuis Bagian 1 `published`) & `SectionOneContentSeederTest` | Data awal Kuis Bagian 1 siap uji |

Pada Bagian B ini kita mengganti rute simulasi dengan logika bisnis dan controller nyata:
1. **`AccessControlService` `[UBAH]`:** Menegakkan aturan kelayakan `canStartUnitQuiz()` di server (kuis terbit, unit terbuka, dan seluruh 5 pelajaran terbit sudah lulus pada `content_version` terkini).
2. **`QuizService` `[BARU]` (v1):** Mengelola `startOrResumeAttempt()` dan `submitAttempt()` (mewajibkan seluruh soal terisi, menilai dengan `ScoringService` + `answerKey` hanya di server di dalam `DB::transaction()`, serta otomatis membuka unit berikutnya di `unit_unlocks` saat skor $\ge 75$ tanpa pernah mengunci ulang unit yang sudah terbuka).
3. **`Learner\QuizController` `[BARU]` & `LearningPathController` `[UBAH]`:** Menyajikan soal kuis dengan proyeksi kolom eksplisit tanpa `answerKey` maupun `explanation`, serta menghitung status `quiz` pada `/learner`.
4. **`HandleInertiaRequests` `[UBAH]` & `routes/web.php` `[UBAH → INTEGRASI BACKEND]`:** Memastikan flash `quiz_result` aktif dan menyambungkan `/learner/quizzes/{unit}` ke `LearnerQuizController`.

### Berkas yang Dibuat atau Diubah (Bagian B)

- `app/Services/AccessControlService.php` `[UBAH]`
- `app/Services/QuizService.php` `[BARU]` *(v1: sebelum `RecommendationService` & `GamificationService`)*
- `app/Http/Controllers/Learner/QuizController.php` `[BARU]`
- `app/Http/Controllers/Learner/LearningPathController.php` `[UBAH]`
- `app/Http/Middleware/HandleInertiaRequests.php` `[UBAH]`
- `routes/web.php` `[UBAH → INTEGRASI BACKEND]`

### Langkah dan Kode Lengkap (Bagian B)

#### Task 4.4: `QuizController`, `LearningPathController`, `HandleInertiaRequests`, & Integrasi Rute `[UBAH → INTEGRASI BACKEND]`

1. Buat controller `app/Http/Controllers/Learner/QuizController.php` `[BARU]` dengan isi lengkap berikut:

```php
<?php

namespace App\Http\Controllers\Learner;

use App\Http\Controllers\Controller;
use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use App\Models\Unit;
use App\Services\AccessControlService;
use App\Services\QuizService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class QuizController extends Controller
{
    public function __construct(
        private AccessControlService $accessControlService,
        private QuizService $quizService,
    ) {
    }

    public function show(Request $request, Unit $unit): Response
    {
        $profile = $request->user()->profile;
        $eligibility = $this->accessControlService->canStartUnitQuiz($profile, $unit);

        if (! $eligibility['allowed']) {
            abort(422, $eligibility['reason']);
        }

        $attempt = $this->quizService->startOrResumeAttempt($profile, $unit);
        $quiz = $unit->quiz()->with([
            'questions' => fn ($q) => $q->select([
                'id',
                'quiz_id',
                'primary_lesson_id',
                'question_type',
                'question_text',
                'question_data',
                'points',
                'order_number',
            ])->orderBy('order_number'),
        ])->firstOrFail();

        return Inertia::render('Learner/QuizPlayer', [
            'unit' => [
                'id' => $unit->id,
                'title' => $unit->title,
                'order_number' => $unit->order_number,
            ],
            'quiz' => [
                'id' => $quiz->id,
                'title' => $quiz->title,
                'description' => $quiz->description,
                'passing_score' => $quiz->passing_score,
            ],
            'attempt' => [
                'id' => $attempt->id,
                'attempt_number' => $attempt->attempt_number,
            ],
            'questions' => $quiz->questions->map(fn (QuizQuestion $q) => [
                'id' => $q->id,
                'question_type' => $q->question_type->value,
                'question_text' => $q->question_text,
                'question_data' => $q->question_data,
                'points' => $q->points,
                'order_number' => $q->order_number,
            ])->values(),
        ]);
    }

    public function submit(Request $request, Unit $unit): RedirectResponse
    {
        $validated = $request->validate([
            'attempt_id' => ['required', 'uuid'],
            'responses' => ['required', 'array'],
            'responses.*.question_id' => ['required', 'uuid'],
            'responses.*.response_data' => ['required', 'array'],
        ]);

        $profile = $request->user()->profile;
        $quiz = $unit->quiz()->firstOrFail();

        $attempt = QuizAttempt::where('id', $validated['attempt_id'])
            ->where('user_id', $profile->id)
            ->where('quiz_id', $quiz->id)
            ->firstOrFail();

        $result = $this->quizService->submitAttempt($attempt, $validated['responses']);

        return back()->with('quiz_result', $result);
    }
}
```

**Penjelasan Kode — `app/Http/Controllers/Learner/QuizController.php`**
- **Fungsi & Tujuan:** Menjadi *thin controller* untuk endpoint Kuis Bagian Pelajar (`show` dan `submit`), menegakkan gerbang kelayakan akses, menjaga kerahasiaan kunci jawaban, dan mengembalikan hasil evaluasi melalui flash `quiz_result`.
- **Penjelasan Kode:**
  - `show()`: memanggil `AccessControlService::canStartUnitQuiz()` (`abort(422)` jika ditolak), memulai/melanjutkan percobaan melalui `QuizService::startOrResumeAttempt()`, memuat soal terproyeksi, dan merender `Learner/QuizPlayer`.
  - `submit()`: memvalidasi `attempt_id` dan array `responses`, memverifikasi kepemilikan `QuizAttempt`, memanggil `QuizService::submitAttempt()`, dan mengembalikan `back()->with('quiz_result', $result)`.
- **Breakdown Query & Skema/Transaksi:**
  - Proyeksi kolom eksplisit `select(['id', 'quiz_id', 'primary_lesson_id', 'question_type', 'question_text', 'question_data', 'points', 'order_number'])` **tanpa** eager-load `answerKey` maupun kolom `explanation` menjamin kunci jawaban tidak pernah muncul di props Inertia (`data-page`), HTML, maupun payload jaringan Pelajar.
  - `QuizAttempt::where('id', ...)->where('user_id', $profile->id)->where('quiz_id', $quiz->id)->firstOrFail()` mencegah manipulasi `attempt_id` milik pengguna lain.

2. Buka `app/Http/Controllers/Learner/LearningPathController.php` `[UBAH]`, tambahkan impor `AttemptStatus` & `QuizAttempt`, eager-load `'quiz'`, ambil `$passedQuizIds`, dan hitung status simpul kuis (`unpublished`, `completed`, `active`, `locked`) menggantikan `'quiz' => null`:

```php
namespace App\Http\Controllers\Learner;

// + TAMBAHKAN import AttemptStatus
use App\Enums\AttemptStatus;
use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\LearnerLessonProgress;
use App\Models\Lesson;
// + TAMBAHKAN import QuizAttempt
use App\Models\QuizAttempt;
use App\Models\Unit;
use App\Models\XpTransaction;
use App\Services\AccessControlService;
```

**Penjelasan Kode — `app/Http/Controllers/Learner/LearningPathController.php` (Impor Kuis)**
- **Fungsi & Tujuan:** Mengimpor enum `AttemptStatus` dan model `QuizAttempt` untuk mengecek kuis mana saja yang sudah pernah lulus oleh Pelajar.
- **Penjelasan Kode:** Kedua `use` disisipkan secara alfabetis pada blok impor atas tanpa menghapus impor yang sudah ada dari Modul 02.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query pada blok impor.

```php
        $units = Unit::with([
            'lessons' => fn ($q) => $q->orderBy('order_number'),
            // + TAMBAHKAN eager-load metadata quiz per unit
            'quiz',
        ])
            ->where('status', ContentStatus::Published)
            ->orderBy('order_number')
            ->get();

        $completedProgress = LearnerLessonProgress::where('user_id', $profile->id)
            ->where('status', 'completed')
            ->get()
            ->keyBy('lesson_id');

        // + TAMBAHKAN daftar ID kuis yang sudah berstatus Passed
        $passedQuizIds = QuizAttempt::where('user_id', $profile->id)
            ->where('status', AttemptStatus::Passed)
            ->pluck('quiz_id')
            ->unique();

        $totalPublishedLessons = 0;
        $completedPublishedLessons = 0;

        $unitsPayload = $units->map(function (Unit $unit) use (
            $profile,
            $completedProgress,
            // + TAMBAHKAN $passedQuizIds ke closure
            $passedQuizIds,
            &$totalPublishedLessons,
            &$completedPublishedLessons
        ) {
```

**Penjelasan Kode — `app/Http/Controllers/Learner/LearningPathController.php` (Eager-Load `quiz` & `$passedQuizIds`)**
- **Fungsi & Tujuan:** Memuat metadata `unit_quizzes` per unit dan ID kuis yang sudah lulus dalam satu query sebelum iterasi unit.
- **Penjelasan Kode:** Hanya memuat relasi `'quiz'` tanpa `'quiz.questions'` maupun `'answerKey'`.
- **Breakdown Query & Skema/Transaksi:** Menghindari N+1 query saat merender halaman `/learner`.

```php
            })->values();

            // + TAMBAHKAN kalkulasi status Kuis Bagian untuk unit terkait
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
                }
            }

            return [
                'id' => $unit->id,
                'title' => $unit->title,
                'description' => $unit->description,
                'order_number' => $unit->order_number,
                'is_unlocked' => $unitUnlocked,
                'lessons' => $lessonsPayload,
                // ~ UBAH payload quiz dengan status hasil evaluasi server
                'quiz' => $quiz ? [
                    'id' => $quiz->id,
                    'title' => $quiz->title,
                    'status' => $quizStatus,
                    'latest_failed_score' => null,
                ] : null,
                'active_remedials' => [],
            ];
        })->values();
```

**Penjelasan Kode — `app/Http/Controllers/Learner/LearningPathController.php` (Payload `quiz` Unit)**
- **Fungsi & Tujuan:** Menentukan status `QuizNode` (`unpublished`, `completed`, `active`, atau `locked`) di server dan meneruskannya ke `LearningPath.jsx`.
- **Penjelasan Kode:** Memanfaatkan `$passedQuizIds` dan `AccessControlService::canStartUnitQuiz()`. *(Status `'remedial_blocked'` dan `'active_remedials'` ditambahkan pada Modul 05.)*
- **Breakdown Query & Skema/Transaksi:** Memakai data koleksi `$passedQuizIds` di memori dan delegasi validasi 5 pelajaran ke `AccessControlService`.

3. Buka `app/Http/Middleware/HandleInertiaRequests.php` `[UBAH]`, pastikan kunci `'quiz_result'` tersedia di array `'flash'` pada metode `share()` (sudah disiapkan sejak Modul 01; verifikasi keberadaannya agar flash hasil evaluasi kuis diteruskan ke `QuizPlayer.jsx`):

```php
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'lesson_feedback' => fn () => $request->session()->get('lesson_feedback'),
                'lesson_result' => fn () => $request->session()->get('lesson_result'),
                // ~ PASTIKAN flash quiz_result tersedia untuk QuizPlayer.jsx
                'quiz_result' => fn () => $request->session()->get('quiz_result'),
                'preview_result' => fn () => $request->session()->get('preview_result'),
            ],
```

**Penjelasan Kode — `app/Http/Middleware/HandleInertiaRequests.php` (`quiz_result`)**
- **Fungsi & Tujuan:** Mengalirkan flash session `quiz_result` dari `QuizController@submit` ke `usePage().props.flash` di `QuizPlayer.jsx`.
- **Penjelasan Kode:** Menggunakan closure *lazy* agar hanya dibaca dari session ketika respons Inertia dirender.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query database; membaca langsung dari session HTTP Laravel.

4. Buka `routes/web.php` `[UBAH → INTEGRASI BACKEND]`, hapus impor sementara `Inertia\Inertia` dari Bagian A, impor `LearnerQuizController`, dan ganti kedua rute `[SEMENTARA / MOCK]` dengan rute controller nyata:

```php
use App\Http\Controllers\Learner\DictionaryController;
use App\Http\Controllers\Learner\LearningPathController;
use App\Http\Controllers\Learner\LessonController;
// + TAMBAHKAN import Learner\QuizController dengan alias LearnerQuizController (dan hapus use Inertia\Inertia sementara)
use App\Http\Controllers\Learner\QuizController as LearnerQuizController;
```

**Penjelasan Kode — `routes/web.php` (Impor `LearnerQuizController`)**
- **Fungsi & Tujuan:** Mengimpor controller Kuis Bagian Pelajar dengan alias `LearnerQuizController` agar tidak bentrok dengan `Admin\QuizController` di Increment 3.
- **Penjelasan Kode:** Menggantikan impor sementara `Inertia\Inertia` dari Bagian A.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query database pada blok impor.

```php
    // ~ UBAH -> INTEGRASI BACKEND: ganti blok [SEMENTARA / MOCK] dengan LearnerQuizController nyata
    Route::get('/quizzes/{unit}', [LearnerQuizController::class, 'show'])->name('quizzes.show');
    Route::post('/quizzes/{unit}/submit', [LearnerQuizController::class, 'submit'])->name('quizzes.submit');
```

**Penjelasan Kode — `routes/web.php` (`[UBAH → INTEGRASI BACKEND]` Rute Kuis Nyata)**
- **Fungsi & Tujuan:** Menyambungkan `/learner/quizzes/{unit}` (`GET`) dan `/learner/quizzes/{unit}/submit` (`POST`) ke `LearnerQuizController` di bawah proteksi middleware `auth` dan `role:learner`.
- **Penjelasan Kode:** Route model binding `{unit}` otomatis mengambil model `Unit` dari UUID URL; akses non-`learner` otomatis ditolak dengan HTTP `403`.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query pada definisi rute; Laravel me-resolve `{unit}` sebelum masuk ke `QuizController`.

---

#### Task 4.5: `AccessControlService` `[UBAH]` & `QuizService` `[BARU]` (v1)

1. Buka `app/Services/AccessControlService.php` `[UBAH]` dan periksa/pastikan metode `canStartUnitQuiz(Profile $profile, Unit $unit): array` tersedia untuk mengecek kuis terbit, unit terbuka, dan kelulusan seluruh 5 pelajaran pada `content_version` terkini *(pada versi Modul 02 kerangka ini sudah disiapkan bersama `activeRemedialsForUnit()`; pada Bagian B Modul 04 ini kita aktif memakainya untuk gerbang kuis)*:

```php
    // ~ PASTIKAN / UBAH metode gerbang kelayakan Kuis Bagian di AccessControlService.php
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

**Penjelasan Kode — `app/Services/AccessControlService.php` (`canStartUnitQuiz`)**
- **Fungsi & Tujuan:** Menjadi otoritas tunggal di server untuk memastikan Kuis Bagian hanya dapat dimulai bila kuis sudah `Published`, unitnya terbuka di `unit_unlocks`, tersedia 5 pelajaran `Published`, seluruh 5 pelajaran sudah diselesaikan pada `content_version` terkini, dan tidak ada remedial tertunda.
- **Penjelasan Kode:** Mengembalikan struktur `['allowed' => bool, 'reason' => ?string]` agar pesan penolakan yang sama digunakan oleh `QuizController` (`422`), `QuizService` (`ValidationException`), dan `LearningPathController`. *(Selama belum ada `RemedialAssignment` yang dibuat sebelum Modul 05, `$activeRemedials` otomatis kosong dan blokir remedial aktif penuh saat Modul 05 disambungkan.)*
- **Breakdown Query & Skema/Transaksi:** Memeriksa tabel `unit_quizzes`, `unit_unlocks`, `lessons`, `learner_lesson_progress`, dan `remedial_assignments`.

2. Buat berkas `app/Services/QuizService.php` `[BARU]` (v1) dengan isi lengkap berikut:

```php
<?php

namespace App\Services;

use App\Enums\AttemptStatus;
use App\Models\Profile;
use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use App\Models\QuizResponse;
use App\Models\Unit;
use App\Models\UnitUnlock;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class QuizService
{
    public function __construct(
        private AccessControlService $accessControlService,
        private ScoringService $scoringService,
    ) {
    }

    public function startOrResumeAttempt(Profile $profile, Unit $unit): QuizAttempt
    {
        $eligibility = $this->accessControlService->canStartUnitQuiz($profile, $unit);
        if (! $eligibility['allowed']) {
            throw ValidationException::withMessages([
                'quiz' => $eligibility['reason'],
            ]);
        }

        $quiz = $unit->quiz;

        return DB::transaction(function () use ($profile, $quiz) {
            $existing = QuizAttempt::where('user_id', $profile->id)
                ->where('quiz_id', $quiz->id)
                ->where('status', AttemptStatus::InProgress)
                ->first();

            if ($existing) {
                return $existing;
            }

            $nextAttemptNumber = (int) QuizAttempt::where('user_id', $profile->id)
                ->where('quiz_id', $quiz->id)
                ->max('attempt_number') + 1;

            return QuizAttempt::create([
                'user_id' => $profile->id,
                'quiz_id' => $quiz->id,
                'attempt_number' => $nextAttemptNumber,
                'status' => AttemptStatus::InProgress,
                'content_version' => $quiz->content_version,
                'started_at' => now(),
            ]);
        });
    }

    public function submitAttempt(QuizAttempt $attempt, array $responsesInput): array
    {
        if ($attempt->status !== AttemptStatus::InProgress) {
            throw ValidationException::withMessages([
                'attempt' => 'Percobaan kuis ini sudah selesai.',
            ]);
        }

        return DB::transaction(function () use ($attempt, $responsesInput) {
            $quiz = $attempt->quiz()->with(['unit', 'questions.answerKey', 'questions.primaryLesson:id,title,order_number'])->firstOrFail();
            $questions = $quiz->questions;

            $mappedInput = collect($responsesInput)->keyBy('question_id');

            foreach ($questions as $question) {
                $item = $mappedInput->get($question->id);
                if (! $item || empty($item['response_data'])) {
                    throw ValidationException::withMessages([
                        'responses' => 'Semua soal kuis wajib dijawab sebelum dikirim.',
                    ]);
                }
            }

            $totalMax = 0.0;
            $totalEarned = 0.0;
            $reviewItems = [];

            foreach ($questions as $question) {
                $responseData = $mappedInput->get($question->id)['response_data'];
                $grade = $this->scoringService->gradeQuestion($question, $responseData);

                QuizResponse::updateOrCreate(
                    [
                        'attempt_id' => $attempt->id,
                        'question_id' => $question->id,
                    ],
                    [
                        'response_data' => $responseData,
                        'is_correct' => $grade['is_correct'],
                        'earned_points' => $grade['earned_points'],
                        'submitted_at' => now(),
                    ]
                );

                $totalMax += (float) $question->points;
                $totalEarned += (float) $grade['earned_points'];

                $reviewItems[] = [
                    'question_id' => $question->id,
                    'question_text' => $question->question_text,
                    'is_correct' => $grade['is_correct'],
                    'earned_points' => $grade['earned_points'],
                    'max_points' => (float) $question->points,
                    'explanation' => $question->explanation,
                    'primary_lesson_title' => $question->primaryLesson?->title,
                ];
            }

            $score = $this->scoringService->calculatePercentage($totalEarned, $totalMax);
            $passed = $score >= (float) $quiz->passing_score;
            $status = $passed ? AttemptStatus::Passed : AttemptStatus::Failed;

            $attempt->update([
                'score' => $score,
                'status' => $status,
                'completed_at' => now(),
            ]);

            $profile = $attempt->profile;
            $xpAwarded = 0;
            $newBadges = [];
            $unlockedNextUnit = null;
            $remedials = [];

            if ($passed) {
                $nextUnit = Unit::where('order_number', $quiz->unit->order_number + 1)->first();
                if ($nextUnit) {
                    UnitUnlock::firstOrCreate(
                        [
                            'user_id' => $profile->id,
                            'unit_id' => $nextUnit->id,
                        ],
                        ['unlocked_at' => now()]
                    );
                    $unlockedNextUnit = [
                        'id' => $nextUnit->id,
                        'title' => $nextUnit->title,
                        'order_number' => $nextUnit->order_number,
                    ];
                }
            }

            return [
                'score' => $score,
                'status' => $status->value,
                'xp_awarded' => $xpAwarded,
                'new_badges' => $newBadges,
                'unlocked_next_unit' => $unlockedNextUnit,
                'remedials' => $remedials,
                'review_items' => $reviewItems,
            ];
        });
    }
}
```

**Penjelasan Kode — `app/Services/QuizService.php` (v1)**
- **Fungsi & Tujuan:** Mengelola siklus hidup percobaan Kuis Bagian di sisi server: memulai/melanjutkan percobaan, mewajibkan seluruh soal terisi, menilai setiap soal dengan `answerKey` hanya di server, mencatat kelulusan `>= 75`, dan otomatis membuka Bagian berikutnya tanpa pernah mengunci ulang unit yang sudah terbuka.
- **Penjelasan Kode:**
  - Constructor v1 menyuntikkan `AccessControlService` dan `ScoringService`. Pada **Modul 05** kita menambahkan `RecommendationService` untuk cabang gagal kuis, dan pada **Modul 06** kita menambahkan `GamificationService` untuk `+25 XP` dan evaluasi lencana.
  - `submitAttempt()` mengembalikan struktur lengkap (`score`, `status`, `xp_awarded => 0`, `new_badges => []`, `unlocked_next_unit`, `remedials => []`, `review_items`) yang langsung kompatibel dengan `QuizPlayer.jsx`.
- **Breakdown Query & Skema/Transaksi:**
  - `DB::transaction()` membungkus eager-load `questions.answerKey`, penyimpanan seluruh `QuizResponse`, pembaruan `QuizAttempt`, serta `UnitUnlock::firstOrCreate(['user_id' => $profile->id, 'unit_id' => $nextUnit->id], ['unlocked_at' => now()])` yang bersifat idempoten.

Periksa sintaks kedua service:

```powershell
php -l app/Services/AccessControlService.php
php -l app/Services/QuizService.php
```

**Penjelasan Kode — Checkpoint Verifikasi Task 4.5**
- **Fungsi & Tujuan:** Memastikan tidak ada galat sintaks PHP pada `AccessControlService` dan `QuizService` sebelum dihubungkan ke controller.
- **Penjelasan Kode:** `php -l` memeriksa parse tree kedua file PHP.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query dijalankan saat linting.

---

## Bagian C (Verifikasi Akhir): Feature Test & Uji Browser End-to-End

### Tujuan dan Konsep

Pada bagian penutup modul ini, kita menulis feature test `tests/Feature/QuizAndRemedialTest.php` (v1) untuk memverifikasi secara otomatis seluruh kontrak Increment 2A:
1. Prasyarat 5 pelajaran lulus: akses `GET /learner/quizzes/{unit1}` ditolak (`422`) sebelum kelima pelajaran selesai.
2. Keamanan props Inertia: `QuizPlayer` menerima soal tanpa `answer_key` maupun `explanation` di props atau HTML respons.
3. Gagal kuis (`< 75`): status `'failed'` dan Bagian 2 tetap terkunci di `unit_unlocks`.
4. Lulus kuis (`>= 75`): status `'passed'` dan Bagian 2 otomatis terbuka di `unit_unlocks`.

### Langkah dan Kode Lengkap (Bagian C)

Buat berkas pengujian `tests/Feature/QuizAndRemedialTest.php` `[BARU]` (v1):

```php
<?php

use App\Enums\ContentStatus;
use App\Enums\QuestionType;
use App\Models\LearnerLessonProgress;
use App\Models\Lesson;
use App\Models\QuizAttempt;
use App\Models\Unit;
use App\Models\UnitQuiz;
use App\Models\UnitUnlock;
use App\Models\User;
use Database\Seeders\BadgeSeeder;
use Database\Seeders\InitialCurriculumSeeder;
use Inertia\Testing\AssertableInertia as Assert;

test('unit quiz requires all 5 lessons, hides answer keys, and unlocks next unit on pass', function () {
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

    foreach ($lessons as $lesson) {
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
                'explanation' => "Pembahasan rahasia Q{$order}",
                'points' => 10,
                'order_number' => $order++,
            ]);
            $qq->answerKey()->create(['answer_key' => ['correct_option' => 'A', 'secret_marker' => 'QUIZ_SECRET']]);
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

    // Start Quiz without leaking answer keys or explanations
    $quizPage = $this->get("/learner/quizzes/{$unit1->id}");
    $quizPage->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Learner/QuizPlayer')
        ->has('questions', 15)
        ->missing('questions.0.answer_key')
        ->missing('questions.0.explanation')
    );
    expect($quizPage->getContent())->not->toContain('QUIZ_SECRET');
    expect($quizPage->getContent())->not->toContain('correct_option');

    $attempt1 = QuizAttempt::firstOrFail();

    $wrongResponses = $quizQuestions->map(fn ($qq) => [
        'question_id' => $qq->id,
        'response_data' => ['selected_option' => 'B'],
    ])->toArray();

    $this->post("/learner/quizzes/{$unit1->id}/submit", [
        'attempt_id' => $attempt1->id,
        'responses' => $wrongResponses,
    ])->assertSessionHas('quiz_result', fn ($res) => $res['status'] === 'failed');

    expect(UnitUnlock::where('user_id', $user->id)->where('unit_id', $unit2->id)->exists())->toBeFalse();

    // Retake & pass unlocks Unit 2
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

**Penjelasan Kode — `tests/Feature/QuizAndRemedialTest.php` (v1)**
- **Fungsi & Tujuan:** Feature test Pest yang menguji seluruh kontrak Increment 2A: gerbang 5 pelajaran (`422`), isolasi kunci jawaban & pembahasan dari respons `QuizPlayer`, kegagalan kuis (`< 75`) yang tidak membuka Bagian 2, serta kelulusan kuis (`>= 75`) yang membuka Bagian 2 di `unit_unlocks`. *(Pemblokiran retake `422` & 3 remedial ditambahkan di Modul 05; asersi `+25 XP` dan `+5 XP` ditambahkan di Modul 06.)*
- **Penjelasan Kode:**
  - Menyiapkan 5 pelajaran `Published` dan 15 soal kuis `Published` (3 soal per pelajaran dengan kunci `'A'` dan penanda `'QUIZ_SECRET'`).
  - Memastikan `assertInertia` dan `getContent()` tidak memuat `answer_key`, `explanation`, `'QUIZ_SECRET'`, maupun `'correct_option'`.
  - Mengirim 15 jawaban `'B'` (`failed`) lalu memastikan Bagian 2 belum terbuka; kemudian mengirim 15 jawaban `'A'` (`passed`) dan memastikan `UnitUnlock` untuk `$unit2->id` tercipta.
- **Breakdown Query & Skema/Transaksi:** Menguji interaksi nyata terhadap `unit_quizzes`, `quiz_questions`, `quiz_question_answer_keys`, `learner_lesson_progress`, `quiz_attempts`, `quiz_responses`, dan `unit_unlocks` pada SQLite `:memory:`.

### Checkpoint Verifikasi Akhir Increment 2A

Jalankan pemeriksaan sintaks, tes otomatis Pest, build aset produksi, dan server lokal:

```powershell
php -l app/Http/Controllers/Learner/QuizController.php
php -l app/Http/Controllers/Learner/LearningPathController.php
php -l app/Http/Middleware/HandleInertiaRequests.php
php -l routes/web.php
php artisan test --filter=SectionOneContentSeederTest
php artisan test --filter=QuizAndRemedialTest
npm run build
php artisan serve
```

**Penjelasan Kode — Checkpoint Verifikasi Akhir Modul 04**
- **Fungsi & Tujuan:** Memvalidasi seluruh kode Increment 2A bebas galat sintaks, lulus test suite terkait, dan berjalan mulus di browser bersama database MySQL lokal yang telah diisi sejak Modul 01.
- **Penjelasan Kode:** `php artisan test --filter=SectionOneContentSeederTest` dan `QuizAndRemedialTest` memverifikasi kontrak data seeder serta integrasi end-to-end kuis di SQLite `:memory:`, sementara `npm run build` dan `php artisan serve` menyiapkan uji manual di `http://127.0.0.1:8000`.
- **Breakdown Query & Skema/Transaksi:** Menggunakan skema penuh dan data seeder Bagian 1 (`5` pelajaran + `20` soal Kuis Bagian 1) yang sudah terpasang sejak Modul 01.

**Uji End-to-End di Browser (`http://127.0.0.1:8000`):**
1. Daftar akun Pelajar baru atau login sebagai Pelajar, lalu pastikan di `/learner` simpul **KUIS BAGIAN 1** masih berstatus terkunci sebelum seluruh Pelajaran `1.1`–`1.5` selesai.
2. Selesaikan Pelajaran `1.1` sampai `1.5` hingga muncul label **KUIS BAGIAN** aktif di ujung Bagian 1.
3. Buka `DevTools -> Network / Elements` (`data-page`), klik simpul **KUIS BAGIAN**, dan pastikan tidak ada properti `answer_key`, `correct_option`, ataupun `explanation` di payload halaman `QuizPlayer`.
4. Kerjakan seluruh 20 soal Kuis Bagian 1 dengan benar (`>= 75`), klik **Kirim Jawaban Kuis Bagian**, lalu kembali ke `/learner` dan pastikan **Bagian 2** berubah dari *Terkunci* menjadi *Aktif*.

---

[Sebelumnya: Modul 03](./03-inc1c-pelajaran-dan-latihan-interaktif.md) | [Daftar Isi](./00-peta-tutorial-dan-persiapan.md) | [Selanjutnya: Modul 05](./05-inc2b-rekomendasi-adaptif-dan-remedial.md)
