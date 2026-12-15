[Sebelumnya: Modul 07](./07-inc3a-panel-admin-kurikulum-dan-lesson-builder.md) | [Daftar Isi](./00-peta-tutorial-dan-persiapan.md) | [Selanjutnya: Modul 09](./09-konsolidasi-pengujian-dan-deployment.md)

# Modul 08 (Increment 3B): Panel Admin — Kuis Bagian, Kamus, dan Mode Pratinjau Stateless

Pada modul **Increment 3B** ini, kita menuntaskan seluruh fitur manajemen konten dan simulasi di **Panel Admin** dalam arsitektur **2 peran** (`admin` dan `learner`) dengan siklus publikasi langsung `draft ⇄ published` tanpa antrean Validator. Selaras dengan pendekatan **Top-Down per Fitur (Frontend-First, Opsi 3)**, modul ini dibagi menjadi tiga tahap berurutan:

1. **Bagian A — Frontend First (UI Panel Admin Kuis, Kamus, & Mode Pratinjau + Mock Routes):** Membangun halaman `Admin/Quizzes.jsx`, `Admin/Dictionary.jsx`, perluasan navigasi & banner sticky di `AppLayout.jsx`, serta 3 halaman simulasi Mode Pratinjau (`PreviewPath.jsx`, `PreviewLesson.jsx`, `PreviewQuiz.jsx`) lengkap dengan rute `[SEMENTARA / MOCK]` di `routes/web.php` untuk **Checkpoint Visual Browser** terlebih dahulu.
2. **Bagian B — Backend Nyata & Integrasi:** Mengimplementasikan `Admin\QuizController`, `DictionaryService`, `SaveVocabularyRequest`, `Admin\DictionaryController`, memverifikasi `LessonPolicy` dan `QuizPolicy` (`preview` khusus `UserRole::Admin` aktif), memperbarui `HandleInertiaRequests` (`flash.preview_result`), membangun `PreviewController` (*stateless* tanpa mutasi database), lalu mengganti seluruh rute mock di `routes/web.php` menjadi rute produksi (`[UBAH → INTEGRASI BACKEND]`).
3. **Bagian C — Verifikasi Akhir:** Menulis dan menjalankan 3 *suite* Feature Test (`AdminContentManagementTest`, `ContentValidationAndPreviewTest`, `DictionaryManagementTest`), menguji kompilasi produksi Vite, serta memverifikasi alur *end-to-end* di browser.

Mulailah dengan membuat branch Git baru untuk Increment 3B dari branch Increment 3A sebelumnya:

```powershell
git checkout -b inc-3b-admin-kuis-kamus-pratinjau
```

**Penjelasan Kode — Persiapan Branch Git Increment 3B**
- **Fungsi & Tujuan:** Mengisolasi pekerjaan Increment 3B (UI & backend Kuis Bagian Admin, Kamus Mandiri Admin, Mode Pratinjau *stateless*, pembaruan `AppLayout`, `HandleInertiaRequests`, `routes/web.php`, serta 3 suite Feature Test) di branch `inc-3b-admin-kuis-kamus-pratinjau`.
- **Penjelasan Kode:** Menjalankan `git checkout -b inc-3b-admin-kuis-kamus-pratinjau` di atas branch `inc-3a-admin-kurikulum` agar seluruh fondasi Modul 07 (`ContentValidationService`, `LessonPolicy`, `QuizPolicy`, `SaveQuestionRequest`, `QuestionSummary`, `QuestionEditor`) sudah tersedia.
- **Breakdown Query & Skema/Transaksi:** Tidak ada operasi database; perintah ini hanya membuat dan mengaktifkan pointer branch Git lokal.

---

## Bagian A — Frontend First (UI Panel Admin Kuis, Kamus, & Mode Pratinjau + Mock Routes)

> **Catatan Alur Top-Down (Bagian A):** Fitur pada bagian ini disusun dari atas ke bawah: **Rute & Data Dummy (`[SEMENTARA / MOCK]`) → Halaman Utama (`Pages/`) → Layout & Komponen Pendukung**. Karena halaman utama mengimpor komponen yang ditulis di langkah akhir Bagian A, **selesaikan seluruh berkas Bagian A terlebih dahulu**, lalu jalankan **Checkpoint Visual Browser**.

Pada Bagian A, seluruh antarmuka React dibangun utuh terlebih dahulu dengan data *mock* dari `routes/web.php` sehingga kita dapat memeriksa tata letak, responsivitas, komponen soal, form kamus, serta banner Mode Pratinjau di browser sebelum menulis logika controller dan service.

### Task 8.1: Rute Mock Sementara (`routes/web.php` `[SEMENTARA / MOCK]`)

#### Tujuan dan Konsep

Sebelum membangun controller dan service di Bagian B, kita menambahkan rute `[SEMENTARA / MOCK]` pada `routes/web.php` untuk `/admin/quizzes`, `/admin/kamus`, `/preview`, `/preview/lessons/{lesson}`, dan `/preview/quizzes/{unit}` berisi *mock props* yang sesuai dengan kontrak halaman React di atas. Tujuannya agar seluruh tampilan, kontras warna, tata letak mobile/desktop, modal impor soal, dan banner Mode Pratinjau bisa langsung diverifikasi secara visual di browser.

#### Berkas yang Dibuat atau Diubah

- `routes/web.php` `[SEMENTARA / MOCK]`

#### Langkah dan Kode Lengkap

Perbarui `routes/web.php` sementara dengan dua potongan berikut:

**a. Impor `Inertia` di bagian atas `routes/web.php`:**

```php
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;
// + TAMBAHKAN sementara untuk mock Inertia::render pada Bagian A
use Inertia\Inertia;
```

**Penjelasan Kode — `routes/web.php` (Impor `Inertia` Sementara)**
- **Fungsi & Tujuan:** Memungkinkan closure rute mock di Bagian A memanggil `Inertia::render(...)` langsung tanpa memerlukan controller backend terlebih dahulu.
- **Penjelasan Kode:** Menambahkan `use Inertia\Inertia;` di bagian impor; baris ini akan dihapus kembali pada Task 8.5 saat rute mock digantikan oleh controller nyata.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query database; hanya deklarasi namespace PHP.

**b. Tambah rute mock `/admin/quizzes`, `/admin/kamus`, dan grup `/preview/*` pada `routes/web.php`:**

```php
    Route::post('/lessons/{lesson}/publish', [LessonBuilderController::class, 'publish'])->name('lessons.publish');
    Route::post('/lessons/{lesson}/unpublish', [LessonBuilderController::class, 'unpublish'])->name('lessons.unpublish');

    // [SEMENTARA / MOCK] Rute visual sementara Bagian A — akan diganti pada Bagian B
    Route::get('/quizzes', function () {
        $units = [
            ['id' => 'mock-unit-1', 'title' => 'Sapaan dan Perkenalan Dasar', 'order_number' => 1],
            ['id' => 'mock-unit-2', 'title' => 'Perkenalan Diri dan Identitas', 'order_number' => 2],
        ];
        $unitLessons = [
            ['id' => 'mock-lesson-1', 'title' => 'Salam Hormat Pasan', 'order_number' => 1],
            ['id' => 'mock-lesson-2', 'title' => 'Menanyakan Kabar', 'order_number' => 2],
        ];

        return Inertia::render('Admin/Quizzes', [
            'units' => $units,
            'selected_unit_id' => 'mock-unit-1',
            'unit_lessons' => $unitLessons,
            'lesson_question_bank' => [
                [
                    'lesson_id' => 'mock-lesson-1',
                    'order_number' => 1,
                    'title' => 'Salam Hormat Pasan',
                    'status' => 'published',
                    'questions' => [
                        [
                            'id' => 'mock-lq-1',
                            'question_type' => 'multiple_choice',
                            'question_text' => 'Apa arti kata Tabea?',
                            'question_data' => ['options' => [['id' => 'A', 'label' => 'Salam hormat'], ['id' => 'B', 'label' => 'Sampai jumpa']]],
                            'answer_key' => ['correct_option' => 'A'],
                            'explanation' => 'Tabea adalah salam hormat Bahasa Pasan.',
                            'points' => 10,
                        ],
                    ],
                ],
            ],
            'selected_quiz' => [
                'id' => 'mock-quiz-1',
                'unit_id' => 'mock-unit-1',
                'title' => 'Kuis Bagian 1: Sapaan Dasar',
                'description' => 'Evaluasi penguasaan sapaan dan perkenalan.',
                'passing_score' => 75,
                'content_version' => 1,
                'status' => 'draft',
                'questions' => [
                    [
                        'id' => 'mock-qq-1',
                        'primary_lesson_id' => 'mock-lesson-1',
                        'primary_lesson_title' => 'Salam Hormat Pasan',
                        'question_type' => 'multiple_choice',
                        'question_text' => 'Apa arti kata Tabea?',
                        'question_data' => ['options' => [['id' => 'A', 'label' => 'Salam hormat'], ['id' => 'B', 'label' => 'Pulang']]],
                        'answer_key' => ['correct_option' => 'A'],
                        'explanation' => null,
                        'points' => 10,
                        'order_number' => 1,
                    ],
                ],
            ],
        ]);
    })->name('quizzes.index');

    Route::get('/kamus', function () {
        return Inertia::render('Admin/Dictionary', [
            'vocabularies' => [
                ['id' => 'mock-voc-1', 'pasan_word' => 'Aya', 'indonesian_meaning' => 'Ayam', 'source_note' => 'Tuturan umum', 'validation_status' => 'published'],
                ['id' => 'mock-voc-2', 'pasan_word' => 'Tabea', 'indonesian_meaning' => 'Salam hormat', 'source_note' => 'Sapaan formal', 'validation_status' => 'draft'],
            ],
            'filters' => ['q' => (string) request('q', '')],
        ]);
    })->name('dictionary.index');
});

// [SEMENTARA / MOCK] Grup rute Mode Pratinjau sementara Bagian A — akan diganti pada Bagian B
Route::middleware(['auth', 'role:admin'])->prefix('preview')->name('preview.')->group(function () {
    Route::get('/', function () {
        $filter = request('filter', 'all') === 'published' ? 'published' : 'all';
        $lessons = [
            ['id' => 'mock-lesson-1', 'title' => 'Salam Hormat Pasan', 'order_number' => 1, 'status' => 'published', 'content_version' => 1],
            ['id' => 'mock-lesson-2', 'title' => 'Menanyakan Kabar', 'order_number' => 2, 'status' => 'draft', 'content_version' => 1],
        ];
        if ($filter === 'published') {
            $lessons = array_values(array_filter($lessons, fn ($l) => $l['status'] === 'published'));
        }

        return Inertia::render('Preview/PreviewPath', [
            'filter' => $filter,
            'units' => [
                [
                    'id' => 'mock-unit-1',
                    'title' => 'Sapaan dan Perkenalan Dasar',
                    'description' => 'Mengenal salam pembuka dan ungkapan sopan santun.',
                    'order_number' => 1,
                    'lessons' => $lessons,
                    'quiz' => ['id' => 'mock-quiz-1', 'title' => 'Kuis Bagian 1', 'status' => 'draft'],
                ],
            ],
        ]);
    })->name('path');

    Route::get('/lessons/{lesson}', fn () => Inertia::render('Preview/PreviewLesson', [
        'lesson' => [
            'id' => 'mock-lesson-1',
            'title' => 'Salam Hormat Pasan',
            'description' => 'Memahami ungkapan sapaan harian.',
            'objective' => 'Mengucapkan salam hormat dengan tepat.',
            'status' => 'published',
            'unit_title' => 'Sapaan dan Perkenalan Dasar',
        ],
        'activities' => [
            [
                'id' => 'mock-act-1',
                'activity_type' => 'material',
                'title' => 'Materi: Tabea',
                'instruction' => 'Pelajari arti dan contoh penggunaannya.',
                'order_number' => 1,
                'material' => [
                    'content' => 'Kata Tabea dipakai sebagai salam hormat saat menyapa.',
                    'explanation' => 'Cocok untuk situasi formal maupun santai.',
                    'vocabularies' => [['id' => 'v1', 'pasan_word' => 'Tabea', 'indonesian_meaning' => 'Salam hormat']],
                    'examples' => [['id' => 'e1', 'pasan_text' => 'Tabea tuama', 'indonesian_translation' => 'Salam hormat bapak']],
                ],
                'questions' => [],
            ],
            [
                'id' => 'mock-act-2',
                'activity_type' => 'exercise',
                'title' => 'Latihan 1',
                'instruction' => 'Pilih jawaban yang paling tepat.',
                'order_number' => 2,
                'material' => null,
                'questions' => [
                    [
                        'id' => 'mock-q-1',
                        'question_type' => 'multiple_choice',
                        'question_text' => 'Apa arti kata Tabea?',
                        'question_data' => ['options' => [['id' => 'A', 'label' => 'Salam hormat'], ['id' => 'B', 'label' => 'Terima kasih']]],
                        'points' => 10,
                        'order_number' => 1,
                    ],
                ],
            ],
        ],
    ]))->name('lessons.show');

    Route::get('/quizzes/{unit}', fn () => Inertia::render('Preview/PreviewQuiz', [
        'unit' => ['id' => 'mock-unit-1', 'title' => 'Sapaan dan Perkenalan Dasar', 'order_number' => 1],
        'quiz' => ['id' => 'mock-quiz-1', 'title' => 'Kuis Bagian 1', 'description' => 'Simulasi evaluasi akhir bagian.', 'status' => 'draft', 'passing_score' => 75],
        'questions' => [
            [
                'id' => 'mock-pq-1',
                'question_type' => 'multiple_choice',
                'question_text' => 'Apa arti kata Tabea?',
                'question_data' => ['options' => [['id' => 'A', 'label' => 'Salam hormat'], ['id' => 'B', 'label' => 'Tidur']]],
                'points' => 10,
                'order_number' => 1,
                'primary_lesson_title' => 'Salam Hormat Pasan',
            ],
        ],
    ]))->name('quizzes.show');
});
```

**Penjelasan Kode — `routes/web.php` (`[SEMENTARA / MOCK]` Bagian A)**
- **Fungsi & Tujuan:** Menyediakan data *mock* sementara untuk 5 halaman GET baru (`Admin/Quizzes`, `Admin/Dictionary`, `PreviewPath`, `PreviewLesson`, `PreviewQuiz`) di bawah otorisasi `['auth', 'role:admin']` agar tampilan dapat langsung diinspeksi di browser sebelum backend nyata dibuat.
- **Penjelasan Kode:**
  - Setiap *closure* mengirim struktur prop identik dengan yang akan dihasilkan `Admin\QuizController`, `Admin\DictionaryController`, dan `PreviewController` di Bagian B.
  - Pada `/preview`, parameter `?filter=published` sudah langsung memfilter item *mock* di memori agar tombol filter **Semua Status** dan **Hanya Terbit** dapat dicoba secara visual.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query SQL maupun penulisan database; seluruh data *mock* berasal dari array statis PHP sementara.

---

### Task 8.2: Antarmuka Pengelola Kuis Bagian (`Admin/Quizzes.jsx`)

#### Tujuan dan Konsep

Setiap Bagian (*Unit*) memiliki tepat satu `UnitQuiz` sebagai evaluasi akhir sebelum Pelajar membuka Bagian berikutnya. Halaman `/admin/quizzes` (`Admin/Quizzes.jsx`) menyediakan antarmuka berikut:

1. **Pemilih Bagian & Indikator Kuota `15–20` Soal:** Dropdown `#unit_selector` berpindah antar Bagian, disertai `<StatusBadge />`, `<ProgressBar />`, dan peringatan visual apabila jumlah soal berada di bawah 15 soal.
2. **Impor Soal dari Pelajaran (`Ambil dari Soal Pelajaran`):** Menampilkan bank soal pelajaran di Bagian yang sama (`lesson_question_bank`) lengkap dengan penanda `Sudah ada di kuis` dan perhitungan sisa slot (`20 - questionCount`).
3. **Tambah, Ubah, & Hapus Soal Manual dengan `primary_lesson_id`:** Menggunakan ulang `<QuestionEditor unitLessons={unit_lessons} ... />` dan `<QuestionSummary />` dari Modul 07 sehingga setiap soal kuis terpetakan ke satu pelajaran sumber utama.
4. **Kontrol Penerbitan Langsung:** Tombol **Terbitkan Kuis** saat berstatus `draft` dan **Kembalikan ke Draf** saat berstatus `published`, disertai catatan otomatis kenaikan `content_version` jika kuis terbit disunting.

#### Berkas yang Dibuat atau Diubah

- `resources/js/Pages/Admin/Quizzes.jsx` `[BARU]`

#### Langkah dan Kode Lengkap

Buat berkas `resources/js/Pages/Admin/Quizzes.jsx` dengan isi lengkap berikut:

```jsx
import React, { useState } from 'react';
import { Head, Link, router, usePage } from '@inertiajs/react';
import { ArrowLeft, Plus, CopyPlus, Globe, RotateCcw, AlertCircle } from 'lucide-react';
import AppLayout from '../../Layouts/AppLayout';
import StatusBadge from '../../Components/UI/StatusBadge';
import ProgressBar from '../../Components/UI/ProgressBar';
import TactileButton from '../../Components/UI/TactileButton';
import EmptyState from '../../Components/UI/EmptyState';
import QuestionSummary, { questionTypeLabel } from '../../Components/UI/QuestionSummary';
import QuestionEditor from '../../Components/Admin/QuestionEditor';

export default function Quizzes({
    units,
    selected_unit_id,
    unit_lessons,
    lesson_question_bank = [],
    selected_quiz,
}) {
    const { errors } = usePage().props;
    const [showAdd, setShowAdd] = useState(false);
    const [showImport, setShowImport] = useState(false);
    const [selectedImportIds, setSelectedImportIds] = useState([]);
    const [importing, setImporting] = useState(false);
    const [editingId, setEditingId] = useState(null);

    const questionCount = selected_quiz?.questions?.length || 0;
    const isCountValid = questionCount >= 15 && questionCount <= 20;
    const remainingSlots = Math.max(0, 20 - questionCount);
    const totalLessonQuestions = lesson_question_bank.reduce(
        (sum, lesson) => sum + (lesson.questions?.length || 0),
        0
    );
    const existingQuestionTexts = new Set(
        (selected_quiz?.questions || []).map((q) => q.question_text)
    );

    const toggleImportId = (questionId) => {
        setSelectedImportIds((prev) =>
            prev.includes(questionId)
                ? prev.filter((id) => id !== questionId)
                : [...prev, questionId]
        );
    };

    const handleImportSubmit = (e) => {
        e.preventDefault();
        if (!selected_quiz || selectedImportIds.length === 0 || selectedImportIds.length > remainingSlots) {
            return;
        }
        setImporting(true);
        router.post(
            `/admin/quizzes/${selected_quiz.id}/questions/import`,
            { lesson_question_ids: selectedImportIds },
            {
                preserveScroll: true,
                onFinish: () => setImporting(false),
                onSuccess: () => {
                    setShowImport(false);
                    setSelectedImportIds([]);
                },
            }
        );
    };

    return (
        <AppLayout>
            <Head title="Manajemen Kuis Bagian" />

            <div className="space-y-6">
                <Link
                    href="/admin/units"
                    className="inline-flex items-center gap-1.5 min-h-11 text-sm font-bold text-ink-soft hover:text-ink"
                >
                    <ArrowLeft className="w-4 h-4" aria-hidden="true" />
                    <span>Kembali ke Kurikulum</span>
                </Link>

                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h1 className="font-display text-2xl sm:text-[28px] font-bold text-ink">
                            Manajemen Kuis Bagian
                        </h1>
                        <p className="text-sm text-ink-soft mt-1">
                            Setiap Kuis Bagian wajib berisi 15 sampai 20 soal dan dipetakan ke satu pelajaran sumber utama.
                        </p>
                    </div>

                    <div>
                        <label htmlFor="unit_selector" className="sr-only">
                            Pilih Bagian
                        </label>
                        <select
                            id="unit_selector"
                            value={selected_unit_id || ''}
                            onChange={(e) => {
                                setShowAdd(false);
                                setShowImport(false);
                                setSelectedImportIds([]);
                                router.get('/admin/quizzes', { unit_id: e.target.value });
                            }}
                            className="h-12 px-4 rounded-[12px] border border-border-control bg-surface font-semibold text-sm text-ink"
                        >
                            {units.map((u) => (
                                <option key={u.id} value={u.id}>
                                    Bagian {u.order_number}: {u.title}
                                </option>
                            ))}
                        </select>
                    </div>
                </div>

                {selected_quiz && (
                    <div className="space-y-5">
                        <div className="bg-surface border border-border-subtle rounded-[20px] shadow-focal p-5 space-y-4">
                            <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                <div className="space-y-1">
                                    <div className="flex flex-wrap items-center gap-2">
                                        <h2 className="font-display text-xl font-bold text-ink">{selected_quiz.title}</h2>
                                        <StatusBadge status={selected_quiz.status} />
                                    </div>
                                    <p className={`text-sm font-semibold ${isCountValid ? 'text-success' : 'text-brand'}`}>
                                        Jumlah soal saat ini: {questionCount} / 15 sampai 20 soal
                                    </p>
                                </div>

                                <div className="flex flex-wrap gap-2">
                                    {selected_quiz.status === 'draft' && (
                                        <TactileButton
                                            variant="success"
                                            onClick={() => router.post(`/admin/quizzes/${selected_quiz.id}/publish`)}
                                        >
                                            <Globe className="w-4 h-4" aria-hidden="true" />
                                            <span>Terbitkan Kuis</span>
                                        </TactileButton>
                                    )}
                                    {selected_quiz.status === 'published' && (
                                        <TactileButton
                                            variant="neutral"
                                            onClick={() => router.post(`/admin/quizzes/${selected_quiz.id}/unpublish`)}
                                        >
                                            <RotateCcw className="w-4 h-4" aria-hidden="true" />
                                            <span>Kembalikan ke Draf</span>
                                        </TactileButton>
                                    )}
                                </div>
                            </div>

                            <ProgressBar
                                value={Math.min(15, questionCount)}
                                max={15}
                                tone={isCountValid ? 'success' : 'accent'}
                                label="Kelengkapan minimal 15 soal Kuis Bagian"
                            />
                        </div>

                        {!showImport && (errors?.questions || errors?.primary_lesson_id || errors?.status) && (
                            <div role="alert" className="bg-brand-tint border border-brand rounded-[16px] p-4 flex items-center gap-2.5 text-sm font-semibold text-brand">
                                <AlertCircle className="w-5 h-5 shrink-0" aria-hidden="true" />
                                <span>{errors.questions || errors.primary_lesson_id || errors.status}</span>
                            </div>
                        )}

                        {selected_quiz.status === 'published' && (
                            <div className="bg-surface-soft border border-border-control rounded-[16px] p-4 text-sm text-ink-soft">
                                Catatan: mengubah kuis berstatus Terbit akan menaikkan versi konten otomatis dan mengembalikan status ke Draf hingga diterbitkan ulang.
                            </div>
                        )}

                        {!isCountValid && (
                            <div className="bg-brand-tint border border-brand rounded-[16px] p-4 flex items-center gap-2.5 text-sm font-semibold text-brand">
                                <AlertCircle className="w-5 h-5 shrink-0" aria-hidden="true" />
                                <span>Tambahkan soal hingga berjumlah 15 sampai 20 soal sebelum menerbitkan kuis.</span>
                            </div>
                        )}

                        {questionCount < 20 && (
                            <div className="space-y-4">
                                {showImport ? (
                                    <form
                                        onSubmit={handleImportSubmit}
                                        className="bg-surface border border-border-subtle rounded-[20px] shadow-focal p-5 space-y-4"
                                    >
                                        <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pb-3 border-b border-border-subtle">
                                            <div>
                                                <h3 className="font-display text-lg font-bold text-ink">
                                                    Ambil dari Soal Pelajaran
                                                </h3>
                                                <p className="text-xs text-ink-soft">
                                                    Pilih soal dari pelajaran pada bagian ini (semua status diterima) untuk disalin ke kuis. Dipilih:{' '}
                                                    <strong className="text-ink">{selectedImportIds.length}</strong> | Sisa slot:{' '}
                                                    <strong className="text-ink">{remainingSlots} soal</strong>
                                                </p>
                                            </div>
                                            <button
                                                type="button"
                                                onClick={() => {
                                                    setShowImport(false);
                                                    setSelectedImportIds([]);
                                                }}
                                                className="self-start sm:self-auto min-h-11 px-3 rounded-[10px] border border-border-control bg-surface text-xs font-bold text-ink"
                                            >
                                                Tutup
                                            </button>
                                        </div>

                                        {(errors?.lesson_question_ids || errors?.questions) && (
                                            <div role="alert" className="p-3 rounded-[12px] bg-brand-tint border border-brand text-xs font-semibold text-brand flex items-start gap-2">
                                                <AlertCircle className="w-4 h-4 shrink-0 mt-0.5" aria-hidden="true" />
                                                <span>{errors.lesson_question_ids || errors.questions}</span>
                                            </div>
                                        )}

                                        {totalLessonQuestions === 0 ? (
                                            <EmptyState
                                                title="Belum ada soal di pelajaran pada bagian ini"
                                                description="Tambahkan soal latihan pada pelajaran terlebih dahulu atau gunakan tombol Tambah Soal Manual."
                                                actionLabel="Kelola Pelajaran di Kurikulum"
                                                actionHref="/admin/units"
                                            />
                                        ) : (
                                            <div className="space-y-4 max-h-[480px] overflow-y-auto pr-1">
                                                {lesson_question_bank.map((lesson) => {
                                                    if (!lesson.questions || lesson.questions.length === 0) {
                                                        return null;
                                                    }

                                                    return (
                                                        <div key={lesson.lesson_id} className="space-y-2.5">
                                                            <div className="flex flex-wrap items-center justify-between gap-2 px-1">
                                                                <div className="flex flex-wrap items-center gap-2">
                                                                    <span className="text-sm font-bold text-ink">
                                                                        Pelajaran {lesson.order_number}: {lesson.title}
                                                                    </span>
                                                                    <StatusBadge status={lesson.status} />
                                                                </div>
                                                                <span className="text-xs font-semibold text-ink-soft">
                                                                    {lesson.questions.length} soal
                                                                </span>
                                                            </div>

                                                            <div className="space-y-2">
                                                                {lesson.questions.map((q) => {
                                                                    const isChecked = selectedImportIds.includes(q.id);
                                                                    const alreadyInQuiz = existingQuestionTexts.has(q.question_text);

                                                                    return (
                                                                        <label
                                                                            key={q.id}
                                                                            className={`flex items-start gap-3 p-3.5 rounded-[12px] border cursor-pointer transition-colors min-h-11 ${
                                                                                isChecked
                                                                                    ? 'bg-surface-highlight border-2 border-brand'
                                                                                    : 'bg-surface-soft border-border-subtle hover:bg-surface'
                                                                            }`}
                                                                        >
                                                                            <input
                                                                                type="checkbox"
                                                                                checked={isChecked}
                                                                                disabled={importing}
                                                                                onChange={() => toggleImportId(q.id)}
                                                                                className="mt-1 w-4 h-4 accent-brand shrink-0"
                                                                            />
                                                                            <div className="flex-1 space-y-1 min-w-0">
                                                                                <div className="flex flex-wrap items-center gap-2">
                                                                                    <span className="text-xs font-bold text-ink-soft">
                                                                                        {questionTypeLabel(q.question_type)} | {q.points} poin
                                                                                    </span>
                                                                                    {alreadyInQuiz && (
                                                                                        <span className="px-2 py-0.5 rounded-[6px] bg-accent-tint border border-accent-border text-[11px] font-bold text-ink">
                                                                                            Sudah ada di kuis
                                                                                        </span>
                                                                                    )}
                                                                                </div>
                                                                                <p className="text-sm font-semibold text-ink">
                                                                                    {q.question_text}
                                                                                </p>
                                                                            </div>
                                                                        </label>
                                                                    );
                                                                })}
                                                            </div>
                                                        </div>
                                                    );
                                                })}
                                            </div>
                                        )}

                                        {selectedImportIds.length > remainingSlots && (
                                            <div role="alert" className="p-3 rounded-[12px] bg-brand-tint border border-brand text-xs font-semibold text-brand flex items-center gap-2">
                                                <AlertCircle className="w-4 h-4 shrink-0" aria-hidden="true" />
                                                <span>
                                                    Jumlah pilihan ({selectedImportIds.length}) melebihi sisa kuota ({remainingSlots} soal). Kurangi pilihan Anda.
                                                </span>
                                            </div>
                                        )}

                                        <div className="flex flex-wrap justify-end gap-2 pt-2 border-t border-border-subtle">
                                            <TactileButton
                                                variant="neutral"
                                                disabled={importing}
                                                onClick={() => {
                                                    setShowImport(false);
                                                    setSelectedImportIds([]);
                                                }}
                                            >
                                                Batal
                                            </TactileButton>
                                            <TactileButton
                                                type="submit"
                                                variant="brand"
                                                disabled={
                                                    importing ||
                                                    selectedImportIds.length === 0 ||
                                                    selectedImportIds.length > remainingSlots
                                                }
                                            >
                                                <CopyPlus className="w-4 h-4" aria-hidden="true" />
                                                <span>
                                                    {importing
                                                        ? 'Menyalin Soal...'
                                                        : `Salin ${selectedImportIds.length} Soal ke Kuis`}
                                                </span>
                                            </TactileButton>
                                        </div>
                                    </form>
                                ) : showAdd ? (
                                    <QuestionEditor
                                        unitLessons={unit_lessons}
                                        errors={errors}
                                        onCancel={() => setShowAdd(false)}
                                        onSubmit={(payload) => {
                                            router.post(`/admin/quizzes/${selected_quiz.id}/questions`, payload, {
                                                onSuccess: () => setShowAdd(false),
                                            });
                                        }}
                                    />
                                ) : (
                                    <div className="flex flex-wrap gap-2.5">
                                        <TactileButton
                                            variant="brand"
                                            onClick={() => {
                                                setShowAdd(false);
                                                setShowImport(true);
                                            }}
                                        >
                                            <CopyPlus className="w-4 h-4" aria-hidden="true" />
                                            <span>Ambil dari Soal Pelajaran</span>
                                        </TactileButton>
                                        <TactileButton
                                            variant="neutral"
                                            onClick={() => {
                                                setShowImport(false);
                                                setShowAdd(true);
                                            }}
                                        >
                                            <Plus className="w-4 h-4" aria-hidden="true" />
                                            <span>Tambah Soal Manual</span>
                                        </TactileButton>
                                    </div>
                                )}
                            </div>
                        )}

                        {selected_quiz.questions.length === 0 ? (
                            <EmptyState
                                title="Belum ada soal di Kuis Bagian ini"
                                description="Mulai tambahkan soal terstruktur dan petakan masing-masing ke pelajaran sumber utama untuk rekomendasi remedial."
                            />
                        ) : (
                            <div className="space-y-3">
                                {selected_quiz.questions.map((q) => (
                                    <div key={q.id} className="bg-surface border border-border-subtle rounded-[16px] p-5 space-y-3">
                                        <div className="flex flex-wrap items-center justify-between gap-2">
                                            <div className="text-xs font-bold text-ink-soft">
                                                Soal #{q.order_number} | {questionTypeLabel(q.question_type)} | Sumber: {q.primary_lesson_title} | {q.points} poin
                                            </div>
                                            <div className="flex gap-2">
                                                <button
                                                    type="button"
                                                    onClick={() => setEditingId(editingId === q.id ? null : q.id)}
                                                    className="min-h-11 px-3 rounded-[10px] border border-border-control bg-surface text-xs font-bold"
                                                >
                                                    Ubah
                                                </button>
                                                <button
                                                    type="button"
                                                    onClick={() => router.delete(`/admin/quiz-questions/${q.id}`)}
                                                    className="min-h-11 px-3 rounded-[10px] bg-brand-tint text-xs font-bold text-brand"
                                                >
                                                    Hapus
                                                </button>
                                            </div>
                                        </div>
                                        <p className="font-semibold text-ink">{q.question_text}</p>
                                        <QuestionSummary question={q} />

                                        {editingId === q.id && (
                                            <QuestionEditor
                                                initialQuestion={q}
                                                unitLessons={unit_lessons}
                                                errors={errors}
                                                onCancel={() => setEditingId(null)}
                                                onSubmit={(payload) => {
                                                    router.put(`/admin/quiz-questions/${q.id}`, payload, {
                                                        onSuccess: () => setEditingId(null),
                                                    });
                                                }}
                                            />
                                        )}
                                    </div>
                                ))}
                            </div>
                        )}
                    </div>
                )}
            </div>
        </AppLayout>
    );
}
```

**Penjelasan Kode — `resources/js/Pages/Admin/Quizzes.jsx`**
- **Fungsi & Tujuan:** Antarmuka pengelola Kuis Bagian (`/admin/quizzes`) untuk berpindah antar Bagian, memantau pencapaian kuota 15–20 soal, menyalin soal dari pelajaran di Bagian yang sama, menambah/mengubah soal manual dengan `primary_lesson_id`, serta menerbitkan atau mengembalikan kuis ke status Draf secara langsung.
- **Penjelasan Kode:**
  - `<StatusBadge status={selected_quiz.status} />` menampilkan status langsung (`draft` -> `Draf`, `published` -> `Terbit`), sementara tombol **Terbitkan Kuis** (`POST /admin/quizzes/{id}/publish`) dan **Kembalikan ke Draf** (`POST /admin/quizzes/{id}/unpublish`) berganti sesuai status aktif.
  - Menampilkan pesan galat validasi server (`errors.questions`, `errors.primary_lesson_id`, `errors.status`) saat `publish` gagal, serta kotak catatan bahwa menyunting kuis berstatus `published` akan menaikkan `content_version` otomatis dan mengembalikannya ke `draft`.
  - Fitur **Ambil dari Soal Pelajaran** (`showImport`) menampilkan bank soal dari `lesson_question_bank` per pelajaran lengkap dengan penanda `Sudah ada di kuis`, menghitung sisa slot (`remainingSlots = Math.max(0, 20 - questionCount)`), dan menonaktifkan tombol kirim bila jumlah melebihi sisa kuota.
  - Fitur **Tambah Soal Manual** & **Ubah** menggunakan ulang `<QuestionEditor unitLessons={unit_lessons} ... />` sehingga setiap soal kuis wajib memiliki `primary_lesson_id`.
- **Breakdown Query & Skema/Transaksi:** Komponen Inertia murni di klien; mengganti Bagian memicu `router.get('/admin/quizzes', { unit_id })`, sedangkan seluruh operasi tulis dikirim ke endpoint `admin.quizzes.*` dan `admin.quiz-questions.*`.

---

### Task 8.3: Antarmuka Kelola Kamus Mandiri Admin (`Admin/Dictionary.jsx`)

#### Tujuan dan Konsep

Kamus Digital Bahasa Pasan di `/admin/kamus` dikelola mandiri oleh Admin (`first_lesson_id IS NULL`) dan terpisah dari kosakata internal materi pelajaran. Halaman `Admin/Dictionary.jsx` menyediakan daftar kamus berkelompok abjad, pencarian *real-time* berjeda (*debounced* 300 ms), formulir tambah/ubah sebaris, serta tombol **Terbitkan** / **Kembalikan ke Draf**.

#### Berkas yang Dibuat atau Diubah

- `resources/js/Pages/Admin/Dictionary.jsx` `[BARU]`

#### Langkah dan Kode Lengkap

Buat berkas `resources/js/Pages/Admin/Dictionary.jsx` dengan isi lengkap berikut:

```jsx
import React, { useEffect, useState } from 'react';
import { Head, router, useForm, usePage } from '@inertiajs/react';
import { Plus, Search, Globe, RotateCcw, Trash2, Pencil, AlertCircle } from 'lucide-react';
import AppLayout from '../../Layouts/AppLayout';
import StatusBadge from '../../Components/UI/StatusBadge';
import TactileButton from '../../Components/UI/TactileButton';
import EmptyState from '../../Components/UI/EmptyState';

function EntryForm({ initial = null, onDone, onCancel = null }) {
    const form = useForm({
        pasan_word: initial?.pasan_word ?? '',
        indonesian_meaning: initial?.indonesian_meaning ?? '',
        source_note: initial?.source_note ?? '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        const options = {
            preserveScroll: true,
            onSuccess: () => {
                if (!initial) form.reset();
                onDone();
            },
        };
        if (initial) {
            form.put(`/admin/kamus/${initial.id}`, options);
        } else {
            form.post('/admin/kamus', options);
        }
    };

    const field = (name, label, placeholder, required = true) => (
        <div>
            <label htmlFor={`${initial?.id ?? 'new'}_${name}`} className="block text-sm font-semibold text-ink mb-1">
                {label}
            </label>
            <input
                id={`${initial?.id ?? 'new'}_${name}`}
                type="text"
                value={form.data[name]}
                onChange={(e) => form.setData(name, e.target.value)}
                placeholder={placeholder}
                required={required}
                className="w-full h-11 px-3 rounded-[12px] border border-border-control bg-surface text-sm"
            />
            {form.errors[name] && (
                <p className="mt-1 text-xs text-brand flex items-center gap-1">
                    <AlertCircle className="w-4 h-4" aria-hidden="true" />
                    <span>{form.errors[name]}</span>
                </p>
            )}
        </div>
    );

    return (
        <form onSubmit={handleSubmit} className="space-y-3 bg-surface-soft border border-border-subtle rounded-[16px] p-4">
            <div className="grid grid-cols-1 md:grid-cols-3 gap-3">
                {field('pasan_word', 'Kata Bahasa Pasan', 'Contoh: Tabea')}
                {field('indonesian_meaning', 'Arti Bahasa Indonesia', 'Contoh: Salam hormat')}
                {field('source_note', 'Catatan Sumber (opsional)', 'Penutur atau asal data', false)}
            </div>
            <div className="flex flex-wrap gap-2 justify-end">
                {onCancel && (
                    <TactileButton variant="neutral" onClick={onCancel}>
                        Batal
                    </TactileButton>
                )}
                <TactileButton type="submit" variant="brand" disabled={form.processing}>
                    {form.processing ? 'Menyimpan...' : initial ? 'Simpan Perubahan' : 'Simpan Entri'}
                </TactileButton>
            </div>
        </form>
    );
}

function EntryRow({ entry }) {
    const [editing, setEditing] = useState(false);

    const act = (method, url) => router[method](url, {}, { preserveScroll: true });

    const handleDelete = () => {
        if (window.confirm(`Hapus entri "${entry.pasan_word}" dari kamus?`)) {
            act('delete', `/admin/kamus/${entry.id}`);
        }
    };

    return (
        <div className="p-4 space-y-3">
            <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div className="space-y-0.5 min-w-0">
                    <div className="flex flex-wrap items-center gap-2">
                        <span className="font-bold text-lg text-ink">{entry.pasan_word}</span>
                        <StatusBadge status={entry.validation_status} />
                    </div>
                    <p className="text-sm font-semibold text-ink-soft">{entry.indonesian_meaning}</p>
                    {entry.source_note && <p className="text-xs text-ink-soft">{entry.source_note}</p>}
                </div>

                <div className="flex flex-wrap items-center gap-2 shrink-0">
                    <button
                        type="button"
                        onClick={() => setEditing((prev) => !prev)}
                        className="inline-flex items-center gap-1 min-h-11 px-3 rounded-[12px] border border-border-control bg-surface text-xs font-bold text-ink"
                    >
                        <Pencil className="w-3.5 h-3.5" aria-hidden="true" />
                        <span>Ubah</span>
                    </button>
                    {entry.validation_status === 'draft' && (
                        <TactileButton
                            variant="success"
                            onClick={() => act('post', `/admin/kamus/${entry.id}/publish`)}
                            className="min-h-11 px-3 text-xs"
                        >
                            <Globe className="w-3.5 h-3.5" aria-hidden="true" />
                            <span>Terbitkan</span>
                        </TactileButton>
                    )}
                    {entry.validation_status === 'published' && (
                        <TactileButton
                            variant="neutral"
                            onClick={() => act('post', `/admin/kamus/${entry.id}/unpublish`)}
                            className="min-h-11 px-3 text-xs"
                        >
                            <RotateCcw className="w-3.5 h-3.5" aria-hidden="true" />
                            <span>Kembalikan ke Draf</span>
                        </TactileButton>
                    )}
                    <button
                        type="button"
                        onClick={handleDelete}
                        aria-label={`Hapus ${entry.pasan_word}`}
                        className="inline-flex items-center gap-1 min-h-11 px-3 rounded-[12px] bg-brand-tint text-brand text-xs font-bold"
                    >
                        <Trash2 className="w-3.5 h-3.5" aria-hidden="true" />
                        <span>Hapus</span>
                    </button>
                </div>
            </div>

            {editing && (
                <EntryForm initial={entry} onDone={() => setEditing(false)} onCancel={() => setEditing(false)} />
            )}
        </div>
    );
}

export default function Dictionary({ vocabularies, filters }) {
    const { errors } = usePage().props;
    const [q, setQ] = useState(filters.q || '');
    const [showAdd, setShowAdd] = useState(false);

    useEffect(() => {
        const timer = setTimeout(() => {
            if (q !== (filters.q || '')) {
                router.get('/admin/kamus', { q }, { preserveState: true, replace: true });
            }
        }, 300);

        return () => clearTimeout(timer);
    }, [q]);

    const groups = vocabularies.reduce((acc, entry) => {
        const letter = entry.pasan_word.charAt(0).toUpperCase();
        (acc[letter] ||= []).push(entry);
        return acc;
    }, {});

    return (
        <AppLayout>
            <Head title="Kelola Kamus" />

            <div className="space-y-6">
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h1 className="font-display text-2xl sm:text-[28px] font-bold text-ink">Kelola Kamus</h1>
                        <p className="text-sm text-ink-soft mt-1">
                            Kelola entri kamus langsung oleh Admin dan terbitkan ketika siap tampil bagi Pelajar. Kosakata pada materi pelajaran tidak otomatis masuk kamus.
                        </p>
                    </div>
                    <TactileButton variant="brand" onClick={() => setShowAdd((prev) => !prev)}>
                        <Plus className="w-4 h-4" aria-hidden="true" />
                        <span>Tambah Entri</span>
                    </TactileButton>
                </div>

                {errors.status && (
                    <div role="alert" className="p-4 rounded-[16px] bg-brand-tint border border-brand text-sm font-semibold text-brand flex items-center gap-2.5">
                        <AlertCircle className="w-5 h-5 shrink-0" aria-hidden="true" />
                        <span>{errors.status}</span>
                    </div>
                )}

                {showAdd && <EntryForm onDone={() => setShowAdd(false)} onCancel={() => setShowAdd(false)} />}

                <div className="relative">
                    <Search className="w-5 h-5 text-ink-soft absolute left-3.5 top-1/2 -translate-y-1/2" aria-hidden="true" />
                    <label htmlFor="admin_dict_search" className="sr-only">
                        Cari kata Bahasa Pasan atau arti Indonesia
                    </label>
                    <input
                        id="admin_dict_search"
                        type="search"
                        value={q}
                        onChange={(e) => setQ(e.target.value)}
                        placeholder="Cari kata Bahasa Pasan atau arti..."
                        className="w-full h-12 pl-11 pr-4 rounded-[12px] border border-border-control bg-surface text-[15px]"
                    />
                </div>

                {vocabularies.length === 0 ? (
                    <EmptyState
                        title="Belum ada entri kamus"
                        description="Klik Tambah Entri untuk menambahkan kata Bahasa Pasan beserta artinya."
                    />
                ) : (
                    <div className="space-y-5">
                        {Object.entries(groups).map(([letter, entries]) => (
                            <section key={letter} className="space-y-2">
                                <h2 className="font-display text-lg font-bold text-brand">{letter}</h2>
                                <div className="bg-surface border border-border-subtle rounded-[16px] divide-y divide-border-subtle">
                                    {entries.map((entry) => (
                                        <EntryRow key={entry.id} entry={entry} />
                                    ))}
                                </div>
                            </section>
                        ))}
                    </div>
                )}
            </div>
        </AppLayout>
    );
}
```

**Penjelasan Kode — `resources/js/Pages/Admin/Dictionary.jsx`**
- **Fungsi & Tujuan:** Antarmuka pengelolaan Kamus Digital sisi Admin (`/admin/kamus`) lengkap dengan pengelompokan abjad, pencarian *real-time*, form tambah/ubah sebaris, serta kontrol penerbitan langsung (`Terbitkan` / `Kembalikan ke Draf`).
- **Penjelasan Kode:**
  - `EntryForm`: Komponen form terpadu untuk mode buat (`POST /admin/kamus`) dan mode ubah (`PUT /admin/kamus/{id}`) memakai `useForm` dengan `preserveScroll: true`.
  - `EntryRow`: Menampilkan tombol **Terbitkan** (`POST /admin/kamus/{id}/publish`) saat `validation_status === 'draft'`, tombol **Kembalikan ke Draf** (`POST /admin/kamus/{id}/unpublish`) saat `validation_status === 'published'`, serta tombol `Ubah` dan `Hapus` (`min-h-11`).
  - `Dictionary`: Menggunakan `useEffect` dengan *debounce* 300 ms untuk `router.get('/admin/kamus', { q }, { preserveState: true, replace: true })` dan mengelompokkan daftar entri berdasarkan huruf awal (`groups`).
- **Breakdown Query & Skema/Transaksi:** Komponen Inertia murni di klien; membaca props `vocabularies` dan `filters` dari server.

---

### Task 8.4: 3 Halaman Mode Pratinjau (`Preview/*`) & Ekstensi `AppLayout.jsx`

#### Tujuan dan Konsep

**Mode Pratinjau (`/preview`)** khusus untuk **Admin** menyajikan simulasi jalur belajar zig-zag, pemutar pelajaran, serta pemutar Kuis Bagian lengkap dengan hasil penilaian dan simulasi rekomendasi remedial—tanpa menyimpan progres apa pun. `FocusLayout.jsx` sejak Modul 03 telah memiliki dukungan prop `isPreview`, sehingga pada tahap frontend ini kita memperluas `AppLayout.jsx` lalu membuat tiga halaman pratinjau di `resources/js/Pages/Preview/`.

#### Berkas yang Dibuat atau Diubah

- `resources/js/Layouts/AppLayout.jsx` `[UBAH]` *(tambahkan ikon `Eye`, tab mobile `Pratinjau` & menu sidebar `Mode Pratinjau` untuk `admin`, props `isPreview` & `previewControls`, tombol cepat mobile `Pratinjau`, banner sticky `Mode Pratinjau: progres tidak disimpan`, dan tombol `Keluar Pratinjau` ke `/admin`)*
- `resources/js/Pages/Preview/PreviewPath.jsx` `[BARU]`
- `resources/js/Pages/Preview/PreviewLesson.jsx` `[BARU]`
- `resources/js/Pages/Preview/PreviewQuiz.jsx` `[BARU]`

#### Langkah dan Kode Lengkap

##### 1. `resources/js/Pages/Preview/PreviewPath.jsx` `[BARU]`

Buat berkas `resources/js/Pages/Preview/PreviewPath.jsx` dengan isi lengkap berikut:

```jsx
import React from 'react';
import { Head, Link, router } from '@inertiajs/react';
import { Play, Clock, Trophy, Star, Eye, Layers } from 'lucide-react';
import AppLayout from '../../Layouts/AppLayout';
import StatusBadge from '../../Components/UI/StatusBadge';
import EmptyState from '../../Components/UI/EmptyState';

const ZIGZAG_OFFSETS = ['translate-x-0', 'sm:translate-x-10', 'sm:-translate-x-8', 'sm:translate-x-8', 'translate-x-0'];

function PreviewLessonNode({ unitOrder, lesson, index }) {
    const offset = ZIGZAG_OFFSETS[index % ZIGZAG_OFFSETS.length];
    const isPublished = lesson.status === 'published';

    return (
        <div className={`flex flex-col items-center text-center max-w-[240px] ${offset}`}>
            {isPublished ? (
                <div className="flex flex-col items-center gap-2">
                    <span className="px-3 py-1 rounded-[8px] bg-surface border border-accent-border text-[11px] font-bold uppercase tracking-wider text-ink shadow-focal">
                        SIMULASI
                    </span>
                    <Link
                        href={`/preview/lessons/${lesson.id}`}
                        aria-label={`Simulasi Pelajaran ${unitOrder}.${lesson.order_number}: ${lesson.title}`}
                        className="w-[84px] h-[84px] rounded-full tactile-accent border-2 border-accent-border flex items-center justify-center"
                    >
                        <Play className="w-8 h-8 text-ink fill-ink ml-0.5" aria-hidden="true" />
                    </Link>
                </div>
            ) : (
                <Link
                    href={`/preview/lessons/${lesson.id}`}
                    aria-label={`Simulasi Pelajaran ${unitOrder}.${lesson.order_number}: ${lesson.title}`}
                    className="w-[72px] h-[72px] rounded-full bg-surface border-2 border-dashed border-accent-border flex items-center justify-center text-ink hover:bg-accent-tint transition-colors"
                >
                    <Clock className="w-6 h-6 text-ink-soft" aria-hidden="true" />
                </Link>
            )}

            <p className="mt-2.5 text-xs font-bold text-ink-soft">
                Pelajaran {unitOrder}.{lesson.order_number} (v{lesson.content_version})
            </p>
            <p className="text-sm font-bold text-ink leading-snug">{lesson.title}</p>
            <div className="mt-1.5">
                <StatusBadge status={lesson.status} />
            </div>
        </div>
    );
}

export default function PreviewPath({ units, filter }) {
    const totalLessons = units.reduce((acc, u) => acc + u.lessons.length, 0);
    const publishedLessons = units.reduce(
        (acc, u) => acc + u.lessons.filter((l) => l.status === 'published').length,
        0
    );

    const previewControls = (
        <div className="flex items-center gap-1.5">
            <button
                type="button"
                onClick={() => router.get('/preview', { filter: 'all' })}
                className={`min-h-11 px-3 rounded-[10px] text-xs font-bold border ${
                    filter === 'all' ? 'bg-ink text-canvas border-ink' : 'bg-surface text-ink border-accent-border'
                }`}
            >
                Semua Status
            </button>
            <button
                type="button"
                onClick={() => router.get('/preview', { filter: 'published' })}
                className={`min-h-11 px-3 rounded-[10px] text-xs font-bold border ${
                    filter === 'published' ? 'bg-ink text-canvas border-ink' : 'bg-surface text-ink border-accent-border'
                }`}
            >
                Hanya Terbit
            </button>
        </div>
    );

    const rightRail = (
        <div className="space-y-4">
            <div className="bg-accent-tint border-2 border-accent-border rounded-[20px] shadow-focal p-5 space-y-2.5">
                <div className="flex items-center gap-2 text-ink font-display font-bold text-lg">
                    <Eye className="w-5 h-5 shrink-0" aria-hidden="true" />
                    <span>Tentang Mode Pratinjau</span>
                </div>
                <p className="text-sm text-ink-soft leading-relaxed">
                    Tata letak di halaman ini mengikuti jalur belajar Pelajar. Anda dapat mencoba pelajaran maupun kuis status apa pun tanpa batasan kunci urutan dan tanpa mengubah basis data.
                </p>
            </div>

            <div className="bg-surface border border-border-subtle rounded-[16px] p-5 space-y-3">
                <div className="flex items-center gap-2 font-display font-bold text-base text-ink">
                    <Layers className="w-4 h-4 text-brand" aria-hidden="true" />
                    <span>Ringkasan Kurikulum</span>
                </div>
                <dl className="grid grid-cols-2 gap-2.5 text-sm">
                    <div className="p-3 rounded-[12px] bg-surface-soft border border-border-subtle">
                        <dt className="text-xs text-ink-soft">Ditampilkan</dt>
                        <dd className="font-display text-2xl font-bold text-ink mt-0.5">{totalLessons}</dd>
                    </div>
                    <div className="p-3 rounded-[12px] bg-success-tint border border-success">
                        <dt className="text-xs text-ink-soft">Sudah Terbit</dt>
                        <dd className="font-display text-2xl font-bold text-ink mt-0.5">{publishedLessons}</dd>
                    </div>
                </dl>
            </div>
        </div>
    );

    return (
        <AppLayout isPreview previewControls={previewControls} rightRail={rightRail}>
            <Head title="Mode Pratinjau Jalur Belajar" />

            <div className="space-y-8">
                <div>
                    <h1 className="font-display text-[24px] sm:text-[26px] lg:text-[28px] font-bold text-ink">
                        Jalur Belajar Bahasa Pasan (Pratinjau)
                    </h1>
                    <p className="text-sm sm:text-[15px] text-ink-soft mt-1">
                        Klik butir pelajaran atau piala Kuis Bagian mana saja untuk menguji materi dan penilaian tanpa menyimpan progres.
                    </p>
                </div>

                {units.length === 0 ? (
                    <EmptyState
                        title="Belum ada konten pada filter ini"
                        description="Ubah filter ke Semua Status untuk melihat pelajaran yang masih berstatus Draf."
                    />
                ) : (
                    <div className="space-y-10">
                        {units.map((unit) => (
                            <section key={unit.id} className="space-y-6">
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
                                            <Star className="w-3.5 h-3.5" aria-hidden="true" />
                                            <span>Pratinjau Bebas</span>
                                        </span>
                                    </div>
                                </div>

                                <div className="flex flex-col items-center gap-7 py-2">
                                    {unit.lessons.length === 0 ? (
                                        <p className="text-sm text-ink-soft py-2">
                                            Belum ada pelajaran yang cocok dengan filter aktif di bagian ini.
                                        </p>
                                    ) : (
                                        unit.lessons.map((lesson, idx) => (
                                            <PreviewLessonNode
                                                key={lesson.id}
                                                unitOrder={unit.order_number}
                                                lesson={lesson}
                                                index={idx}
                                            />
                                        ))
                                    )}

                                    {unit.quiz && (
                                        <div className="flex flex-col items-center text-center max-w-[240px] pt-2">
                                            <div className="flex flex-col items-center gap-2">
                                                <span className="px-3 py-1 rounded-[8px] bg-surface border border-accent-border text-[11px] font-bold uppercase tracking-wider text-ink shadow-focal">
                                                    SIMULASI KUIS
                                                </span>
                                                <Link
                                                    href={`/preview/quizzes/${unit.id}`}
                                                    aria-label={`Simulasi ${unit.quiz.title}`}
                                                    className="w-[84px] h-[84px] rounded-full tactile-accent border-2 border-accent-border flex items-center justify-center"
                                                >
                                                    <Trophy className="w-8 h-8 text-ink" aria-hidden="true" />
                                                </Link>
                                            </div>
                                            <p className="mt-2.5 text-xs font-bold text-ink-soft">
                                                Evaluasi Bagian {unit.order_number}
                                            </p>
                                            <p className="text-sm font-bold text-ink">{unit.quiz.title}</p>
                                            <div className="mt-1.5">
                                                <StatusBadge status={unit.quiz.status} />
                                            </div>
                                        </div>
                                    )}
                                </div>
                            </section>
                        ))}
                    </div>
                )}
            </div>
        </AppLayout>
    );
}
```

**Penjelasan Kode — `resources/js/Pages/Preview/PreviewPath.jsx`**
- **Fungsi & Tujuan:** Menampilkan replika jalur belajar zig-zag Pelajar di `/preview` beserta banner Mode Pratinjau, filter status (`Semua Status` vs `Hanya Terbit`), dan ringkasan kurikulum di `rightRail`.
- **Penjelasan Kode:**
  - `PreviewLessonNode` memakai posisi `ZIGZAG_OFFSETS` yang sama dengan jalur Pelajar: simpul `published` berikon `Play` besar (`84×84px`), sedangkan pelajaran berstatus `draft` memakai lingkaran putus-putus (`72×72px`) dengan ikon `Clock` dan `<StatusBadge status={lesson.status} />`.
  - Meneruskan `isPreview`, `previewControls`, dan `rightRail` ke `AppLayout`.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query atau penulisan DB dari klien; tombol filter hanya memicu navigasi `GET /preview?filter=...`.

##### 2. `resources/js/Pages/Preview/PreviewLesson.jsx` `[BARU]`

Buat berkas `resources/js/Pages/Preview/PreviewLesson.jsx` dengan isi lengkap berikut:

```jsx
import React, { useMemo, useState } from 'react';
import { Head, router, usePage } from '@inertiajs/react';
import { BookOpen, RotateCcw, Eye, ChevronUp, ArrowRight } from 'lucide-react';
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

export default function PreviewLesson({ lesson, activities }) {
    const { flash } = usePage().props;
    const previewResult = flash?.preview_result;
    const steps = useMemo(() => buildLessonSteps(activities), [activities]);
    const totalSteps = steps.length;

    const [stepIndex, setStepIndex] = useState(0);
    const [showMaterialRef, setShowMaterialRef] = useState(false);
    const [responses, setResponses] = useState({});

    const current = steps[stepIndex];
    const nextStep = steps[stepIndex + 1];

    const goToStep = (nextIndex) => {
        setShowMaterialRef(false);
        setStepIndex(nextIndex);
    };

    const handleEvaluate = () => {
        router.post(`/preview/lessons/${lesson.id}/evaluate`, { responses }, { preserveScroll: true });
    };

    const renderQuestion = (q) => {
        const props = {
            question: q,
            value: responses[q.id],
            onChange: (val) => setResponses({ ...responses, [q.id]: val }),
        };

        if (q.question_type === 'word_order') return <WordOrder key={q.id} {...props} />;
        if (q.question_type === 'matching') return <MatchingPairs key={q.id} {...props} />;
        if (q.question_type === 'fill_blank') return <FillBlank key={q.id} {...props} />;
        return <MultipleChoice key={q.id} {...props} />;
    };

    const currentQuestion = current?.type === 'question' ? current.question : null;

    return (
        <FocusLayout
            isPreview
            closeHref="/preview"
            progressValue={previewResult ? totalSteps : totalSteps > 0 ? stepIndex + 1 : 1}
            progressMax={Math.max(1, totalSteps)}
            progressTone="accent"
            progressLabel={totalSteps > 0 ? `Langkah ${stepIndex + 1} / ${totalSteps}` : 'Kosong'}
        >
            <Head title={`Pratinjau: ${lesson.title}`} />

            {totalSteps === 0 ? (
                <EmptyState
                    title="Belum ada materi atau soal di pelajaran ini"
                    description="Tambahkan materi atau soal latihan di Editor Pelajaran Admin terlebih dahulu."
                    actionLabel="Kembali ke Pratinjau"
                    actionHref="/preview"
                />
            ) : previewResult ? (
                <div className="bg-surface border border-border-subtle rounded-[20px] shadow-focal p-6 sm:p-8 space-y-6 animate-slide-up">
                    <div className="text-center space-y-3">
                        <StatusBadge
                            status={previewResult.passed ? 'passed' : 'failed'}
                            labelOverride={
                                previewResult.passed
                                    ? 'Simulasi Lulus (Tidak Disimpan)'
                                    : 'Simulasi Belum Lulus (Min. 75)'
                            }
                        />
                        <h1 className="font-display text-4xl font-bold text-ink">{previewResult.score} / 100</h1>
                    </div>

                    <div className="space-y-2.5">
                        <h2 className="font-display text-lg font-bold text-ink">Pembahasan Simulasi Soal</h2>
                        {previewResult.items.map((item, idx) => (
                            <div
                                key={item.question_id}
                                className="p-3.5 rounded-[12px] bg-surface-soft border border-border-subtle space-y-1"
                            >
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

                    <div className="flex flex-wrap justify-center gap-3 pt-2">
                        <TactileButton
                            variant="accent"
                            onClick={() => router.visit(`/preview/lessons/${lesson.id}`)}
                        >
                            <RotateCcw className="w-4 h-4" aria-hidden="true" />
                            <span>Ulangi Simulasi</span>
                        </TactileButton>
                        <TactileButton variant="neutral" href="/preview">
                            Kembali ke Pratinjau
                        </TactileButton>
                    </div>
                </div>
            ) : (
                <div className="space-y-4">
                    <div className="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p className="text-xs font-bold uppercase tracking-wider text-ink-soft">
                                {lesson.unit_title}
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
                        <div className="space-y-4">
                            {showMaterialRef && current.refMaterial && (
                                <div className="animate-slide-up">
                                    <MaterialCard activity={current.refMaterial} />
                                </div>
                            )}

                            <div className="bg-surface border border-border-subtle rounded-[20px] p-5 sm:p-6 space-y-4">
                                <span className="text-xs font-bold text-ink-soft">
                                    Soal {current.questionNumber} dari {current.totalQuestions} ({currentQuestion.points} poin)
                                </span>
                                <p className="font-semibold text-base sm:text-lg text-ink">{currentQuestion.question_text}</p>
                                {renderQuestion(currentQuestion)}
                            </div>
                        </div>
                    )}

                    <div className="flex justify-end pt-1">
                        {stepIndex < totalSteps - 1 ? (
                            <TactileButton
                                variant={current.type === 'material' ? 'success' : 'brand'}
                                disabled={current.type === 'question' && !hasAnswer(currentQuestion, responses[currentQuestion.id])}
                                onClick={() => goToStep(stepIndex + 1)}
                            >
                                <span>
                                    {current.type === 'material' && nextStep?.type === 'question'
                                        ? 'Lanjut ke Latihan'
                                        : 'Lanjut'}
                                </span>
                                <ArrowRight className="w-4 h-4" aria-hidden="true" />
                            </TactileButton>
                        ) : (
                            <TactileButton
                                variant="accent"
                                disabled={current.type === 'question' && !hasAnswer(currentQuestion, responses[currentQuestion.id])}
                                onClick={handleEvaluate}
                            >
                                Hitung Simulasi Nilai
                            </TactileButton>
                        )}
                    </div>
                </div>
            )}
        </FocusLayout>
    );
}
```

**Penjelasan Kode — `resources/js/Pages/Preview/PreviewLesson.jsx`**
- **Fungsi & Tujuan:** Menyimulasikan pemutaran satu pelajaran 1-langkah-per-layar di dalam `FocusLayout` Mode Pratinjau, selaras dengan UX `LessonPlayer` Pelajar, lengkap dengan penilaian dan pembahasan tiap soal tanpa menyimpan ke database.
- **Penjelasan Kode:**
  - `buildLessonSteps(activities)` meratakan segmen materi (`MaterialCard` ringkas 2 kolom) dan tiap soal latihan menjadi langkah terpisah berlabel `Langkah X / Y`, dilengkapi tombol **Lihat Materi** / **Tutup Materi** selama soal berlangsung.
  - Menyimpan jawaban sementara pada state React `responses`, memvalidasi isian lewat `hasAnswer`, dan mengirimnya ke `POST /preview/lessons/{id}/evaluate` saat tombol **Hitung Simulasi Nilai** di langkah terakhir ditekan.
  - Merender hasil dari `flash?.preview_result` dengan label eksplisit `(Tidak Disimpan)` agar Admin yakin simulasi tidak memengaruhi database.
- **Breakdown Query & Skema/Transaksi:** Seluruh state langkah dan jawaban bertahan hanya di memori komponen React hingga dikirim ke endpoint *stateless* server.

##### 3. `resources/js/Pages/Preview/PreviewQuiz.jsx` `[BARU]`

Buat berkas `resources/js/Pages/Preview/PreviewQuiz.jsx` dengan isi lengkap berikut:

```jsx
import React, { useState } from 'react';
import { Head, router, usePage } from '@inertiajs/react';
import { AlertTriangle, RotateCcw } from 'lucide-react';
import FocusLayout from '../../Layouts/FocusLayout';
import TactileButton from '../../Components/UI/TactileButton';
import StatusBadge from '../../Components/UI/StatusBadge';
import MultipleChoice from '../../Components/Questions/MultipleChoice';
import WordOrder from '../../Components/Questions/WordOrder';
import MatchingPairs from '../../Components/Questions/MatchingPairs';
import FillBlank from '../../Components/Questions/FillBlank';
import EmptyState from '../../Components/UI/EmptyState';

export default function PreviewQuiz({ unit, quiz, questions }) {
    const { flash } = usePage().props;
    const previewResult = flash?.preview_result;
    const [responses, setResponses] = useState({});

    const answeredCount = questions.filter((q) => Boolean(responses[q.id])).length;

    const renderQuestion = (q) => {
        const props = {
            question: q,
            value: responses[q.id],
            onChange: (val) => setResponses({ ...responses, [q.id]: val }),
        };

        if (q.question_type === 'word_order') return <WordOrder {...props} />;
        if (q.question_type === 'matching') return <MatchingPairs {...props} />;
        if (q.question_type === 'fill_blank') return <FillBlank {...props} />;
        return <MultipleChoice {...props} />;
    };

    return (
        <FocusLayout
            isPreview
            closeHref="/preview"
            progressValue={previewResult ? questions.length : answeredCount}
            progressMax={Math.max(1, questions.length)}
            progressTone="accent"
            progressLabel={`${answeredCount} / ${questions.length} terjawab`}
        >
            <Head title={`Pratinjau: ${quiz.title}`} />

            {questions.length === 0 ? (
                <EmptyState
                    title="Belum ada soal pada Kuis Bagian ini"
                    description="Tambahkan 15 sampai 20 soal pada Manajemen Kuis Bagian Admin."
                    actionLabel="Kembali ke Pratinjau"
                    actionHref="/preview"
                />
            ) : previewResult ? (
                <div className="bg-surface border border-border-subtle rounded-[20px] shadow-focal p-6 sm:p-8 space-y-6 animate-slide-up">
                    <div className="text-center space-y-3">
                        <StatusBadge
                            status={previewResult.passed ? 'passed' : 'failed'}
                            labelOverride={
                                previewResult.passed
                                    ? 'Simulasi Lulus Kuis Bagian (Tidak Disimpan)'
                                    : 'Simulasi Belum Lulus Kuis Bagian'
                            }
                        />
                        <h1 className="font-display text-4xl font-bold text-ink">{previewResult.score} / 100</h1>
                    </div>

                    {previewResult.simulated_remedials?.length > 0 && (
                        <div className="bg-accent-tint border-2 border-accent-border rounded-[16px] p-5 space-y-3">
                            <div className="flex items-center gap-2 font-display font-bold text-lg text-ink">
                                <AlertTriangle className="w-5 h-5" aria-hidden="true" />
                                <span>Simulasi Rekomendasi Remedial (Maks. 3 Pelajaran)</span>
                            </div>
                            <div className="space-y-2">
                                {previewResult.simulated_remedials.map((r, idx) => (
                                    <div
                                        key={r.lesson_id}
                                        className="bg-surface border border-accent-border rounded-[12px] p-3.5 flex items-center justify-between gap-2"
                                    >
                                        <div>
                                            <p className="text-xs font-bold text-ink-soft">
                                                Prioritas #{idx + 1} | {r.error_count} kesalahan
                                            </p>
                                            <p className="font-bold text-ink">{r.lesson_title}</p>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    )}

                    <div className="space-y-2.5">
                        <h2 className="font-display text-lg font-bold text-ink">Pembahasan Simulasi Jawaban</h2>
                        {previewResult.items?.map((item, idx) => (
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

                    <div className="flex flex-wrap justify-center gap-3">
                        <TactileButton variant="accent" onClick={() => router.visit(`/preview/quizzes/${unit.id}`)}>
                            <RotateCcw className="w-4 h-4" aria-hidden="true" />
                            <span>Ulangi Simulasi</span>
                        </TactileButton>
                        <TactileButton variant="neutral" href="/preview">
                            Kembali ke Pratinjau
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
                            Simulasi {questions.length} soal dengan nilai kelulusan minimal {quiz.passing_score}.
                        </p>
                        <div className="flex flex-wrap gap-1.5 pt-1">
                            {questions.map((q, idx) => (
                                <a
                                    key={q.id}
                                    href={`#preview-quiz-q-${idx + 1}`}
                                    className={`w-9 h-9 rounded-[8px] flex items-center justify-center text-xs font-bold border ${
                                        responses[q.id]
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
                            id={`preview-quiz-q-${idx + 1}`}
                            key={q.id}
                            className="bg-surface border border-border-subtle rounded-[16px] p-5 space-y-4"
                        >
                            <span className="text-xs font-bold text-ink-soft">
                                Soal {idx + 1} / {questions.length} | Sumber: {q.primary_lesson_title} ({q.points} poin)
                            </span>
                            <p className="font-semibold text-ink">{q.question_text}</p>
                            {renderQuestion(q)}
                        </section>
                    ))}

                    <div className="flex justify-end">
                        <TactileButton
                            variant="accent"
                            onClick={() =>
                                router.post(`/preview/quizzes/${unit.id}/evaluate`, { responses }, { preserveScroll: true })
                            }
                        >
                            Hitung Simulasi Kuis
                        </TactileButton>
                    </div>
                </div>
            )}
        </FocusLayout>
    );
}
```

**Penjelasan Kode — `resources/js/Pages/Preview/PreviewQuiz.jsx`**
- **Fungsi & Tujuan:** Menyimulasikan pengerjaan Kuis Bagian (15–20 soal) lengkap dengan navigasi nomor soal, skor akhir, pembahasan, dan pratinjau urutan rekomendasi remedial ketika skor belum mencapai `passing_score`.
- **Penjelasan Kode:**
  - Menghitung `answeredCount` untuk bilah progres `FocusLayout`, menyorot nomor soal yang sudah diisi dengan warna hijau (`bg-success`), serta merender keempat jenis soal.
  - Saat `previewResult.simulated_remedials` tidak kosong, menampilkan daftar maksimal 3 pelajaran prioritas (`Prioritas #{idx + 1} | {r.error_count} kesalahan`).
- **Breakdown Query & Skema/Transaksi:** Tidak ada query SQL dari klien; evaluasi dikirim ke endpoint *stateless* `POST /preview/quizzes/{unit}/evaluate`.
##### 4. `resources/js/Layouts/AppLayout.jsx` `[UBAH]`

Perbarui `resources/js/Layouts/AppLayout.jsx` dalam empat potongan berjangkar berikut:

**a. Impor ikon `Eye` dari `lucide-react`:**

```jsx
import {
    BookOpen,
    BookMarked,
    User,
    // + TAMBAHKAN ikon Mode Pratinjau
    Eye,
    LayoutDashboard,
    Layers,
```

**Penjelasan Kode — `resources/js/Layouts/AppLayout.jsx` (impor `Eye`)**
- **Fungsi & Tujuan:** Mengimpor ikon `Eye` dari `lucide-react` untuk item navigasi Pratinjau Admin dan banner sticky Mode Pratinjau.
- **Penjelasan Kode:** Mengimpor `Eye` bersama ikon navigasi lain agar *tree-shaking* Vite tetap ringkas.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query atau transaksi database; hanya impor komponen ikon React.

**b. Tambah item `Pratinjau` (tab bawah mobile) dan `Mode Pratinjau` (sidebar) pada cabang `role === 'admin'` di `getNavConfig()`:**

```jsx
function getNavConfig(role) {
    if (role === 'admin') {
        return {
            sectionLabel: 'PANEL ADMIN',
            mobileTabs: [
                { label: 'Ringkasan', href: '/admin', match: '/admin', exact: true, Icon: LayoutDashboard },
                { label: 'Kurikulum', href: '/admin/units', matches: ['/admin/units', '/admin/lessons', '/admin/quizzes'], Icon: Layers },
                { label: 'Kamus', href: '/admin/kamus', match: '/admin/kamus', Icon: BookMarked },
                // + TAMBAHKAN tab Pratinjau sebagai tab ke-4 mobile Admin
                { label: 'Pratinjau', href: '/preview', match: '/preview', Icon: Eye },
            ],
            sidebarItems: [
                { label: 'Ringkasan', href: '/admin', match: '/admin', exact: true, Icon: LayoutDashboard },
                { label: 'Kurikulum', href: '/admin/units', matches: ['/admin/units', '/admin/lessons', '/admin/quizzes'], Icon: Layers },
                { label: 'Kamus', href: '/admin/kamus', match: '/admin/kamus', Icon: BookMarked },
                // + TAMBAHKAN item Mode Pratinjau pada sidebar Admin
                { label: 'Mode Pratinjau', href: '/preview', match: '/preview', Icon: Eye },
            ],
        };
    }

    return {
        sectionLabel: 'BELAJAR PASAN',
```

**Penjelasan Kode — `resources/js/Layouts/AppLayout.jsx` (`getNavConfig`)**
- **Fungsi & Tujuan:** Melengkapi navigasi Admin menjadi 4 tab bawah mobile dan 4 menu sidebar desktop (`Ringkasan`, `Kurikulum`, `Kamus`, dan `Mode Pratinjau`).
- **Penjelasan Kode:** Properti `match: '/preview'` menandai item `Mode Pratinjau` tetap aktif baik saat berada di `/preview` maupun sub-rutenya (`/preview/lessons/{id}`, `/preview/quizzes/{id}`). Tidak ada cabang peran lain selain `admin` dan `learner` (*default*).
- **Breakdown Query & Skema/Transaksi:** Tidak ada query database; konfigurasi dibentuk murni dari `role` pada shared prop `auth.user`.

**c. Tambah props `isPreview` & `previewControls` serta `exitPreviewHref` pada `AppLayout`:**

```jsx
export default function AppLayout({
    children,
    rightRail = null,
    // + TAMBAHKAN props Mode Pratinjau pada AppLayout
    isPreview = false,
    previewControls = null,
}) {
    const { url, props } = usePage();
    const user = props.auth?.user;
    const flash = props.flash || {};
    const role = user?.role || 'learner';
    const nav = getNavConfig(role);
    // + TAMBAHKAN tujuan tautan Keluar Pratinjau kembali ke Dasbor Admin
    const exitPreviewHref = '/admin';
```

**Penjelasan Kode — `resources/js/Layouts/AppLayout.jsx` (props pratinjau & `exitPreviewHref`)**
- **Fungsi & Tujuan:** Menambahkan props `isPreview` dan `previewControls` ke komponen `AppLayout` serta menetapkan tujuan keluar Mode Pratinjau kembali ke `/admin`.
- **Penjelasan Kode:** `isPreview` mengaktifkan banner sticky pengingat *stateless*, `previewControls` menyediakan slot tombol filter dari `PreviewPath.jsx`, dan `exitPreviewHref = '/admin'` mengembalikan Admin ke dasbor utama saat menekan **Keluar Pratinjau**.
- **Breakdown Query & Skema/Transaksi:** Tidak ada operasi database; tautan keluar menggunakan navigasi GET Inertia standar.

**d. Tambah tombol cepat `Pratinjau` di header mobile `admin` dan banner sticky `isPreview` tepat di atas `<main>`:**

```jsx
                    <div className="flex items-center gap-2">
                        {role === 'learner' && (
                            <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-[8px] bg-accent text-ink text-xs font-bold">
                                <Sparkles className="w-3.5 h-3.5" aria-hidden="true" />
                                {user?.total_xp ?? 0} XP
                            </span>
                        )}
                        {/* + TAMBAHKAN tombol cepat Pratinjau di header mobile Admin */}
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

                {/* + TAMBAHKAN banner sticky Mode Pratinjau stateless */}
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
```

**Penjelasan Kode — `resources/js/Layouts/AppLayout.jsx` (header mobile & banner `isPreview`)**
- **Fungsi & Tujuan:** Memberikan akses cepat ke Mode Pratinjau di layar kecil untuk Admin serta menampilkan penanda visual permanen (`sticky`) selama Admin berada di `/preview`.
- **Penjelasan Kode:**
  - Tombol mobile **Pratinjau** (`min-h-11` ≥ 44px) hanya muncul untuk `role === 'admin'`.
  - Banner `isPreview` memakai warna token `--color-accent-tint` dan `--color-ink` (kontras WCAG AA terjaga), merender `previewControls` dari `PreviewPath.jsx`, serta menempel tepat di bawah header mobile (`top-14 md:top-0`).
- **Breakdown Query & Skema/Transaksi:** Tidak ada query atau transaksi DB pada komponen layout ini; kontrol hanya menavigasi rute Inertia.


#### Checkpoint Visual Browser (Bagian A)

Jalankan Vite dan server lokal untuk memverifikasi seluruh tampilan baru di browser sebelum melanjutkan ke Bagian B:

```powershell
npm run build
php artisan serve
```

**Penjelasan Kode — Checkpoint Visual Browser Bagian A**
- **Fungsi & Tujuan:** Mengompilasi halaman React baru (`Quizzes.jsx`, `Dictionary.jsx`, `Preview/*`, dan pembaruan `AppLayout.jsx`) serta menjalankan server lokal untuk verifikasi tampilan visual.
- **Penjelasan Kode:** `npm run build` memastikan seluruh impor komponen UI, ikon Lucide, dan token `@theme` valid tanpa galat kompilasi Vite; `php artisan serve` menyajikan aplikasi pada `http://127.0.0.1:8000` (atau jalankan `npm run dev` di terminal kedua untuk *hot-reload*).
- **Breakdown Query & Skema/Transaksi:** Tidak mengeksekusi migrasi maupun query baru di luar sesi autentikasi Admin.

Buka browser, login sebagai `admin` (`password123`), lalu periksa daftar visual berikut:
1. **`/admin/quizzes`:** Pastikan dropdown Bagian, bilah progres `1 / 15 sampai 20 soal`, tombol **Ambil dari Soal Pelajaran** (buka panelnya dan lihat checkbox soal + lencana `Sudah ada di kuis`), serta **Tambah Soal Manual** tampil rapi di desktop dan mobile tanpa error konsol.
2. **`/admin/kamus`:** Pastikan pengelompokan huruf `A` dan `T`, lencana `Terbit` vs `Draf`, form **Tambah Entri**, tombol **Ubah**, dan kotak pencarian tampil rapi.
3. **`/preview` (serta `/preview/lessons/mock-lesson-1` dan `/preview/quizzes/mock-unit-1`):** Pastikan item **Mode Pratinjau** (sidebar) & **Pratinjau** (mobile tab + header) tampil di `AppLayout`, banner sticky `Mode Pratinjau: progres tidak disimpan` menempel di atas konten, tombol filter **Semua Status** vs **Hanya Terbit** berfungsi, dan klik **Keluar Pratinjau** kembali ke `/admin`. *(Catatan: pengiriman form dan evaluasi skor baru aktif setelah Bagian B terintegrasi.)*

---

## Bagian B — Backend Nyata & Integrasi

> **Catatan Alur Top-Down (Bagian B):** Integrasi backend disusun dari gerbang HTTP ke lapisan data: **Rute Nyata (`[UBAH → INTEGRASI BACKEND]`) & Controller → FormRequest / Policy / Middleware → Service (`app/Services/`) → Model / Enum / Migration / Seeder**. **Selesaikan seluruh berkas Bagian B terlebih dahulu** sebelum menjalankan tes otomatis di Bagian C.

Setelah seluruh antarmuka Bagian A terverifikasi secara visual di browser, sekarang kita membangun controller, service, form request, policy, dan middleware backend yang sesungguhnya, lalu mengganti seluruh rute `[SEMENTARA / MOCK]` dengan rute produksi.

### Task 8.5: Integrasi Rute Nyata di `routes/web.php` `[UBAH → INTEGRASI BACKEND]`

#### Tujuan dan Konsep

Sekarang seluruh rute `[SEMENTARA / MOCK]` pada `routes/web.php` digantikan dengan rute produksi asli (`admin.quizzes.*`, `admin.quiz-questions.*`, `admin.dictionary.*`, dan `preview.*`) yang terhubung ke `Admin\QuizController`, `Admin\DictionaryController`, dan `PreviewController`.

#### Berkas yang Dibuat atau Diubah

- `routes/web.php` `[UBAH → INTEGRASI BACKEND]`

#### Langkah dan Kode Lengkap

Perbarui `routes/web.php` dalam tiga potongan berjangkar berikut:

**a. Ganti impor `Inertia\Inertia` sementara dengan impor controller Kuis Admin, Kamus Admin, dan Mode Pratinjau:**

```php
<?php

use App\Http\Controllers\Admin\DashboardController;
// + TAMBAHKAN impor controller Kuis & Kamus Admin
use App\Http\Controllers\Admin\DictionaryController as AdminDictionaryController;
use App\Http\Controllers\Admin\LessonBuilderController;
use App\Http\Controllers\Admin\QuizController as AdminQuizController;
use App\Http\Controllers\Admin\UnitController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Learner\DictionaryController;
use App\Http\Controllers\Learner\LearningPathController;
use App\Http\Controllers\Learner\LessonController;
use App\Http\Controllers\Learner\ProfileController;
use App\Http\Controllers\Learner\QuizController as LearnerQuizController;
// + TAMBAHKAN impor controller Mode Pratinjau (dan hapus use Inertia\Inertia;)
use App\Http\Controllers\PreviewController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;
```

**Penjelasan Kode — `routes/web.php` (Impor Controller Admin 3B & Preview)**
- **Fungsi & Tujuan:** Mengimpor controller Kuis Admin, Kamus Admin, dan Mode Pratinjau ke `routes/web.php` tanpa konflik nama kelas, sekaligus membersihkan impor `Inertia\Inertia` sementara dari Bagian A.
- **Penjelasan Kode:** Memakai alias `AdminDictionaryController` dan `AdminQuizController` agar berdampingan aman dengan `Learner\DictionaryController` dan `Learner\QuizController`, serta mengimpor `PreviewController`.
- **Breakdown Query & Skema/Transaksi:** Deklarasi namespace PHP saja tanpa operasi database.

**b. Ganti rute mock `/quizzes` dan `/kamus` di grup `admin.*` dengan 13 rute backend nyata:**

```php
    Route::post('/lessons/{lesson}/publish', [LessonBuilderController::class, 'publish'])->name('lessons.publish');
    Route::post('/lessons/{lesson}/unpublish', [LessonBuilderController::class, 'unpublish'])->name('lessons.unpublish');

    // ~ UBAH → INTEGRASI BACKEND (ganti rute mock /quizzes & /kamus dengan controller nyata)
    Route::get('/quizzes', [AdminQuizController::class, 'index'])->name('quizzes.index');
    Route::post('/quizzes/{quiz}/questions/import', [AdminQuizController::class, 'importQuestions'])->name('quizzes.questions.import');
    Route::post('/quizzes/{quiz}/questions', [AdminQuizController::class, 'storeQuestion'])->name('quizzes.questions.store');
    Route::put('/quiz-questions/{question}', [AdminQuizController::class, 'updateQuestion'])->name('quiz-questions.update');
    Route::delete('/quiz-questions/{question}', [AdminQuizController::class, 'destroyQuestion'])->name('quiz-questions.destroy');
    Route::post('/quizzes/{quiz}/publish', [AdminQuizController::class, 'publish'])->name('quizzes.publish');
    Route::post('/quizzes/{quiz}/unpublish', [AdminQuizController::class, 'unpublish'])->name('quizzes.unpublish');

    Route::get('/kamus', [AdminDictionaryController::class, 'index'])->name('dictionary.index');
    Route::post('/kamus', [AdminDictionaryController::class, 'store'])->name('dictionary.store');
    Route::put('/kamus/{vocabulary}', [AdminDictionaryController::class, 'update'])->name('dictionary.update');
    Route::delete('/kamus/{vocabulary}', [AdminDictionaryController::class, 'destroy'])->name('dictionary.destroy');
    Route::post('/kamus/{vocabulary}/publish', [AdminDictionaryController::class, 'publish'])->name('dictionary.publish');
    Route::post('/kamus/{vocabulary}/unpublish', [AdminDictionaryController::class, 'unpublish'])->name('dictionary.unpublish');
});
```

**Penjelasan Kode — `routes/web.php` (Rute Nyata Kuis & Kamus Admin)**
- **Fungsi & Tujuan:** Menggantikan rute mock Bagian A dengan seluruh endpoint pengelolaan Kuis Bagian (7 rute) dan Kamus Mandiri Admin (6 rute) di bawah perlindungan `['auth', 'role:admin']`.
- **Penjelasan Kode:**
  - Rute `POST /quizzes/{quiz}/questions/import` ditempatkan sebelum `POST /quizzes/{quiz}/questions` agar segmen statis `/import` dicocokkan lebih dulu.
  - Baik Kuis maupun Kamus menggunakan pasangan endpoint `publish` dan `unpublish` langsung tanpa rute antrean tinjauan.
- **Breakdown Query & Skema/Transaksi:** Definisi rute HTTP saja; middleware `EnsureUserHasRole` (`role:admin`) dan *route model binding* (`{quiz}`, `{question}`, `{vocabulary}`) dijalankan oleh kernel Laravel sebelum controller dipanggil.

**c. Ganti grup mock `preview.*` dengan 5 rute `PreviewController` khusus `admin`:**

```php
// ~ UBAH → INTEGRASI BACKEND (ganti grup mock preview.* dengan PreviewController stateless)
Route::middleware(['auth', 'role:admin'])->prefix('preview')->name('preview.')->group(function () {
    Route::get('/', [PreviewController::class, 'path'])->name('path');
    Route::get('/lessons/{lesson}', [PreviewController::class, 'showLesson'])->name('lessons.show');
    Route::post('/lessons/{lesson}/evaluate', [PreviewController::class, 'evaluateLesson'])->name('lessons.evaluate');
    Route::get('/quizzes/{unit}', [PreviewController::class, 'showQuiz'])->name('quizzes.show');
    Route::post('/quizzes/{unit}/evaluate', [PreviewController::class, 'evaluateQuiz'])->name('quizzes.evaluate');
});
```

**Penjelasan Kode — `routes/web.php` (Grup Rute Nyata `preview.*`)**
- **Fungsi & Tujuan:** Menghubungkan 5 endpoint Mode Pratinjau (`/preview/*`) ke `PreviewController` secara eksklusif bagi pengguna aktif berstatus `admin`.
- **Penjelasan Kode:** Middleware `['auth', 'role:admin']` memastikan `learner` atau akun nonaktif otomatis ditolak dengan HTTP `403`, sejalan dengan `LessonPolicy::preview()` dan `QuizPolicy::preview()`.
- **Breakdown Query & Skema/Transaksi:** Seluruh endpoint di grup ini bersifat *stateless*; tidak ada query `INSERT` maupun `UPDATE` ke tabel progres Pelajar.

---

### Task 8.6: Controller Kuis Bagian Admin (`Admin\QuizController`)

#### Tujuan dan Konsep

`Admin\QuizController` mengelola seluruh logika endpoint `/admin/quizzes*`:

1. **Validasi Kelengkapan Langsung saat Terbit (`15–20` soal & `primary_lesson_id`):** `ContentValidationService::publish()` memvalidasi bahwa `UnitQuiz` memiliki **15 sampai 20 soal** dan setiap soal memetakan tepat satu `primary_lesson_id` dari `unit_id` yang sama. `storeQuestion()` dan `importQuestions()` menolak penambahan jika total soal melebihi 20.
2. **Impor *Snapshot* dari Soal Pelajaran (`importQuestions`):** Menyalin soal terpilih dari pelajaran di Bagian yang sama (baik `draft` maupun `published`) beserta `answer_key`-nya sebagai *snapshot* independen dengan `primary_lesson_id` menunjuk langsung ke `$source->activity->lesson_id`.
3. **Auto-Versioning & Penerbitan Langsung:** Memodifikasi kuis yang berstatus `published` menaikkan `content_version` (+1) dan mengembalikan status ke `draft` lewat `ContentValidationService::prepareForEdit()` / `bumpVersionIfPublished()`.

#### Berkas yang Dibuat atau Diubah

- `app/Http/Controllers/Admin/QuizController.php` `[BARU]`

#### Langkah dan Kode Lengkap

Buat berkas `app/Http/Controllers/Admin/QuizController.php` dengan isi lengkap berikut:

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ActivityType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveQuestionRequest;
use App\Models\Lesson;
use App\Models\LessonActivity;
use App\Models\LessonQuestion;
use App\Models\QuizQuestion;
use App\Models\Unit;
use App\Models\UnitQuiz;
use App\Services\ContentValidationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class QuizController extends Controller
{
    public function __construct(private ContentValidationService $validationService)
    {
    }

    public function index(Request $request): Response
    {
        $units = Unit::orderBy('order_number')->get(['id', 'title', 'order_number']);
        $selectedUnitId = $request->query('unit_id') ?: $units->first()?->id;

        $selectedQuiz = null;
        $unitLessons = [];
        $lessonQuestionBank = [];

        if ($selectedUnitId) {
            $selectedQuiz = UnitQuiz::with(['questions' => fn ($q) => $q->orderBy('order_number'), 'questions.answerKey', 'questions.primaryLesson:id,title,order_number'])
                ->where('unit_id', $selectedUnitId)
                ->first();

            $lessons = Lesson::where('unit_id', $selectedUnitId)
                ->with([
                    'activities' => fn ($q) => $q->where('activity_type', ActivityType::Exercise)->orderBy('order_number'),
                    'activities.questions.answerKey',
                ])
                ->orderBy('order_number')
                ->get();

            $unitLessons = $lessons->map(fn (Lesson $lesson) => [
                'id' => $lesson->id,
                'title' => $lesson->title,
                'order_number' => $lesson->order_number,
            ])->values()->all();

            $lessonQuestionBank = $lessons->map(fn (Lesson $lesson) => [
                'lesson_id' => $lesson->id,
                'order_number' => $lesson->order_number,
                'title' => $lesson->title,
                'status' => $lesson->status->value,
                'questions' => $lesson->activities
                    ->flatMap(fn (LessonActivity $activity) => $activity->questions)
                    ->map(fn (LessonQuestion $q) => [
                        'id' => $q->id,
                        'question_type' => $q->question_type->value,
                        'question_text' => $q->question_text,
                        'question_data' => $q->question_data,
                        'answer_key' => $q->answerKey?->answer_key ?? [],
                        'explanation' => $q->explanation,
                        'points' => $q->points,
                    ])
                    ->values(),
            ])->values();
        }

        return Inertia::render('Admin/Quizzes', [
            'units' => $units,
            'selected_unit_id' => $selectedUnitId,
            'unit_lessons' => $unitLessons,
            'lesson_question_bank' => $lessonQuestionBank,
            'selected_quiz' => $selectedQuiz ? [
                'id' => $selectedQuiz->id,
                'unit_id' => $selectedQuiz->unit_id,
                'title' => $selectedQuiz->title,
                'description' => $selectedQuiz->description,
                'passing_score' => $selectedQuiz->passing_score,
                'content_version' => $selectedQuiz->content_version,
                'status' => $selectedQuiz->status->value,
                'questions' => $selectedQuiz->questions->map(fn (QuizQuestion $q) => [
                    'id' => $q->id,
                    'primary_lesson_id' => $q->primary_lesson_id,
                    'primary_lesson_title' => $q->primaryLesson?->title,
                    'question_type' => $q->question_type->value,
                    'question_text' => $q->question_text,
                    'question_data' => $q->question_data,
                    'answer_key' => $q->answerKey?->answer_key ?? [],
                    'explanation' => $q->explanation,
                    'points' => $q->points,
                    'order_number' => $q->order_number,
                ])->values(),
            ] : null,
        ]);
    }

    public function storeQuestion(SaveQuestionRequest $request, UnitQuiz $quiz): RedirectResponse
    {
        $this->validationService->prepareForEdit($quiz);

        if ($quiz->questions()->count() >= 20) {
            return back()->withErrors([
                'questions' => 'Kuis Bagian maksimal memiliki 20 soal.',
            ]);
        }

        $validated = $request->validated();

        DB::transaction(function () use ($quiz, $validated) {
            $nextOrder = (int) $quiz->questions()->max('order_number') + 1;
            $question = $quiz->questions()->create([
                'primary_lesson_id' => $validated['primary_lesson_id'],
                'question_type' => $validated['question_type'],
                'question_text' => $validated['question_text'],
                'question_data' => $validated['question_data'],
                'explanation' => $validated['explanation'] ?? null,
                'points' => $validated['points'],
                'order_number' => $nextOrder,
            ]);

            $question->answerKey()->create([
                'answer_key' => $validated['answer_key'],
            ]);
        });

        return back()->with('success', 'Soal kuis berhasil ditambahkan.');
    }

    public function importQuestions(Request $request, UnitQuiz $quiz): RedirectResponse
    {
        $validated = $request->validate([
            'lesson_question_ids' => ['required', 'array', 'min:1'],
            'lesson_question_ids.*' => ['required', 'uuid'],
        ], [
            'lesson_question_ids.required' => 'Pilih minimal satu soal pelajaran untuk disalin ke kuis.',
            'lesson_question_ids.min' => 'Pilih minimal satu soal pelajaran untuk disalin ke kuis.',
        ]);

        $requestedIds = $validated['lesson_question_ids'];
        $sources = LessonQuestion::with(['activity.lesson:id,unit_id', 'answerKey'])
            ->whereIn('id', $requestedIds)
            ->whereHas('activity.lesson', fn ($q) => $q->where('unit_id', $quiz->unit_id))
            ->get()
            ->keyBy('id');

        foreach ($requestedIds as $id) {
            if (! $sources->has($id)) {
                return back()->withErrors([
                    'lesson_question_ids' => 'Hanya soal dari pelajaran pada bagian yang sama yang dapat disalin ke kuis ini.',
                ]);
            }
        }

        $currentCount = $quiz->questions()->count();
        $incomingCount = count($requestedIds);

        if ($currentCount + $incomingCount > 20) {
            $remaining = max(0, 20 - $currentCount);

            return back()->withErrors([
                'questions' => "Kuis Bagian maksimal memiliki 20 soal (sisa slot saat ini: {$remaining} soal).",
            ]);
        }

        DB::transaction(function () use ($quiz, $requestedIds, $sources) {
            $this->validationService->bumpVersionIfPublished($quiz);
            $nextOrder = (int) $quiz->questions()->max('order_number') + 1;

            foreach ($requestedIds as $sourceId) {
                $source = $sources->get($sourceId);

                $question = $quiz->questions()->create([
                    'primary_lesson_id' => $source->activity->lesson_id,
                    'question_type' => $source->question_type,
                    'question_text' => $source->question_text,
                    'question_data' => $source->question_data,
                    'explanation' => $source->explanation,
                    'points' => $source->points,
                    'order_number' => $nextOrder++,
                ]);

                $question->answerKey()->create([
                    'answer_key' => $source->answerKey?->answer_key ?? [],
                ]);
            }
        });

        return back()->with('success', "{$incomingCount} soal pelajaran berhasil disalin ke Kuis Bagian.");
    }

    public function updateQuestion(SaveQuestionRequest $request, QuizQuestion $question): RedirectResponse
    {
        $quiz = $question->quiz;
        $this->validationService->prepareForEdit($quiz);

        $validated = $request->validated();

        DB::transaction(function () use ($question, $validated) {
            $question->update([
                'primary_lesson_id' => $validated['primary_lesson_id'],
                'question_type' => $validated['question_type'],
                'question_text' => $validated['question_text'],
                'question_data' => $validated['question_data'],
                'explanation' => $validated['explanation'] ?? null,
                'points' => $validated['points'],
            ]);

            $question->answerKey()->updateOrCreate(
                ['question_id' => $question->id],
                ['answer_key' => $validated['answer_key']]
            );
        });

        return back()->with('success', 'Soal kuis berhasil diperbarui.');
    }

    public function destroyQuestion(QuizQuestion $question): RedirectResponse
    {
        $quiz = $question->quiz;
        $this->validationService->prepareForEdit($quiz);

        DB::transaction(function () use ($question, $quiz) {
            $question->delete();
            $remaining = $quiz->questions()->orderBy('order_number')->get();
            foreach ($remaining as $index => $item) {
                $item->update(['order_number' => $index + 1]);
            }
        });

        return back()->with('success', 'Soal kuis berhasil dihapus.');
    }

    public function publish(UnitQuiz $quiz): RedirectResponse
    {
        $this->validationService->publish($quiz);

        return back()->with('success', 'Kuis Bagian berhasil diterbitkan ke Pelajar.');
    }

    public function unpublish(UnitQuiz $quiz): RedirectResponse
    {
        $this->validationService->unpublish($quiz);

        return back()->with('success', 'Kuis Bagian dikembalikan ke status Draf.');
    }
}
```

**Penjelasan Kode — `app/Http/Controllers/Admin/QuizController.php`**
- **Fungsi & Tujuan:** Controller *thin* untuk mengelola Kuis Bagian (`/admin/quizzes`), menyediakan pemilih Bagian, bank soal pelajaran sumber, CRUD soal kuis terstruktur dengan `primary_lesson_id`, penyalinan *snapshot* soal dari pelajaran (`importQuestions`), serta aksi penerbitan langsung (`publish` & `unpublish`).
- **Penjelasan Kode:**
  - `index(Request $request)`: Mengambil daftar Bagian berurutan, menentukan `$selectedUnitId` dari query `?unit_id` (atau Bagian pertama), memuat `UnitQuiz` beserta soal, `answerKey`, dan `primaryLesson`, serta menyusun `lesson_question_bank` dari aktivitas bertipe `ActivityType::Exercise` di Bagian yang sama.
  - `storeQuestion()`, `updateQuestion()`, `destroyQuestion()`: Memanggil `$this->validationService->prepareForEdit($quiz)` (yang mengeksekusi `bumpVersionIfPublished($quiz)`) sebelum memodifikasi soal. `storeQuestion()` menolak penambahan jika jumlah soal sudah `>= 20`, sedangkan `destroyQuestion()` menata ulang `order_number` soal yang tersisa.
  - `importQuestions(Request $request, UnitQuiz $quiz)`: Memvalidasi seluruh UUID soal pelajaran agar berasal dari `unit_id` yang sama (`whereHas('activity.lesson', ...)`), menolak bila total soal setelah impor melebihi `20`, lalu di dalam transaksi memanggil `bumpVersionIfPublished($quiz)` dan menyalin tiap soal beserta `answer_key`-nya sebagai *snapshot* independen dengan `primary_lesson_id` menunjuk langsung ke `$source->activity->lesson_id`.
  - `publish()` & `unpublish()`: Mendelegasikan transisi status langsung `draft ⇄ published` ke `ContentValidationService`. Pada `UnitQuiz`, `publish()` memastikan jumlah soal berada pada rentang 15–20 dan seluruh `primaryLesson` berada di `unit_id` yang sama.
- **Breakdown Query & Skema/Transaksi:**
  - `index()`: Eager loading `UnitQuiz::with(['questions' => ..., 'questions.answerKey', 'questions.primaryLesson:id,title,order_number'])` serta `Lesson::where('unit_id', ...)->with(['activities' => ..., 'activities.questions.answerKey'])` mencegah N+1 query.
  - `importQuestions()`: Menjalankan `LessonQuestion::with(['activity.lesson:id,unit_id', 'answerKey'])->whereIn('id', $requestedIds)->whereHas(...)->get()->keyBy('id')` untuk memverifikasi kepemilikan bagian secara serentak, lalu membungkus `bumpVersionIfPublished($quiz)` dan penyalinan soal + `answerKey` dalam `DB::transaction()`.
  - `storeQuestion()`, `updateQuestion()`, dan `destroyQuestion()` juga dibungkus `DB::transaction()` agar `quiz_questions`, `quiz_question_answer_keys`, dan `order_number` selalu konsisten.

---

### Task 8.7: Controller, Validasi & Service Kamus Admin (`Admin\DictionaryController`, `SaveVocabularyRequest`, `DictionaryService`)

#### Tujuan dan Konsep

Lapisan backend Kamus Mandiri Admin menjaga aturan isolasi dan validasi berikut:

1. **`DictionaryService`:** Menangani `save()` (membuat entri baru atau menyunting entri lama sambil mengembalikan `validation_status` ke `ContentStatus::Draft`), `delete()`, `publish()`, dan `unpublish()`, dilengkapi `ensureEntry()` (`abort_if($entry->first_lesson_id !== null, 404)`) agar kosakata internal materi pelajaran tidak pernah diubah melalui endpoint `/admin/kamus`.
2. **`SaveVocabularyRequest`:** Menormalkan `pasan_word` dan `indonesian_meaning` dengan `trim()` serta menegakkan keunikan pasangan kata–arti khusus entri kamus mandiri (`whereNull('first_lesson_id')`).
3. **`Admin\DictionaryController`:** Memfilter `Vocabulary::dictionary()` berdasarkan query pencarian `?q`, mengurutkan alfabetis *case-insensitive*, dan mendelegasikan seluruh mutasi ke `DictionaryService`.

#### Berkas yang Dibuat atau Diubah

- `app/Services/DictionaryService.php` `[BARU]`
- `app/Http/Requests/Admin/SaveVocabularyRequest.php` `[BARU]`
- `app/Http/Controllers/Admin/DictionaryController.php` `[BARU]`

#### Langkah dan Kode Lengkap

##### 1. `app/Http/Controllers/Admin/DictionaryController.php` `[BARU]`

Buat berkas `app/Http/Controllers/Admin/DictionaryController.php` dengan isi lengkap berikut:

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveVocabularyRequest;
use App\Models\Vocabulary;
use App\Services\DictionaryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DictionaryController extends Controller
{
    public function __construct(private DictionaryService $dictionary)
    {
    }

    public function index(Request $request): Response
    {
        $q = trim((string) $request->query('q', ''));

        $query = Vocabulary::dictionary();
        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('pasan_word', 'like', "%{$q}%")
                    ->orWhere('indonesian_meaning', 'like', "%{$q}%");
            });
        }

        $vocabularies = $query->get()
            ->sortBy(fn (Vocabulary $v) => mb_strtolower($v->pasan_word))
            ->map(fn (Vocabulary $v) => [
                'id' => $v->id,
                'pasan_word' => $v->pasan_word,
                'indonesian_meaning' => $v->indonesian_meaning,
                'source_note' => $v->source_note,
                'validation_status' => $v->validation_status->value,
            ])
            ->values();

        return Inertia::render('Admin/Dictionary', [
            'vocabularies' => $vocabularies,
            'filters' => ['q' => $q],
        ]);
    }

    public function store(SaveVocabularyRequest $request): RedirectResponse
    {
        $this->dictionary->save(null, $request->validated());

        return back()->with('success', 'Entri kamus berhasil ditambahkan sebagai Draf.');
    }

    public function update(SaveVocabularyRequest $request, Vocabulary $vocabulary): RedirectResponse
    {
        $this->dictionary->save($vocabulary, $request->validated());

        return back()->with('success', 'Entri kamus berhasil diperbarui dan kembali berstatus Draf.');
    }

    public function destroy(Vocabulary $vocabulary): RedirectResponse
    {
        $this->dictionary->delete($vocabulary);

        return back()->with('success', 'Entri kamus berhasil dihapus.');
    }

    public function publish(Vocabulary $vocabulary): RedirectResponse
    {
        $this->dictionary->publish($vocabulary);

        return back()->with('success', 'Entri kamus berhasil diterbitkan ke Pelajar.');
    }

    public function unpublish(Vocabulary $vocabulary): RedirectResponse
    {
        $this->dictionary->unpublish($vocabulary);

        return back()->with('success', 'Entri kamus dikembalikan ke status Draf.');
    }
}
```

**Penjelasan Kode — `app/Http/Controllers/Admin/DictionaryController.php`**
- **Fungsi & Tujuan:** Controller *thin* untuk halaman Kelola Kamus Admin (`/admin/kamus`) yang menyediakan pencarian serta mendelegasikan seluruh mutasi entri ke `DictionaryService`.
- **Penjelasan Kode:**
  - `index(Request $request)`: Membaca parameter query `?q`, memfilter `Vocabulary::dictionary()`, mengurutkan alfabetis *case-insensitive*, memproyeksikan 5 field eksplisit, lalu merender `Admin/Dictionary`.
  - `store()`, `update()`, `destroy()`, `publish()`, `unpublish()`: Mengarahkan seluruh operasi ke `DictionaryService` dan mengembalikan `redirect()->back()` beserta pesan flash yang informatif.
- **Breakdown Query & Skema/Transaksi:**
  - `index()`: Memakai scope `Vocabulary::dictionary()` (`whereNull('first_lesson_id')`) dan mengelompokkan kondisi `OR` pencarian di dalam closure `where(fn ($sub) => ...)` agar filter `first_lesson_id IS NULL` tetap terjaga.
  - Seluruh query tulis didelegasikan ke `DictionaryService`.
##### 2. `app/Http/Requests/Admin/SaveVocabularyRequest.php` `[BARU]`

Buat berkas `app/Http/Requests/Admin/SaveVocabularyRequest.php` dengan isi lengkap berikut:

```php
<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveVocabularyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'pasan_word' => trim((string) $this->input('pasan_word', '')),
            'indonesian_meaning' => trim((string) $this->input('indonesian_meaning', '')),
        ]);
    }

    public function rules(): array
    {
        $current = $this->route('vocabulary');

        return [
            'pasan_word' => ['required', 'string', 'max:200'],
            'indonesian_meaning' => [
                'required',
                'string',
                'max:255',
                Rule::unique('vocabularies', 'indonesian_meaning')
                    ->whereNull('first_lesson_id')
                    ->where('pasan_word', $this->input('pasan_word'))
                    ->ignore($current?->id),
            ],
            'source_note' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'indonesian_meaning.unique' => 'Entri dengan kata dan arti yang sama sudah ada di kamus.',
        ];
    }
}
```

**Penjelasan Kode — `app/Http/Requests/Admin/SaveVocabularyRequest.php`**
- **Fungsi & Tujuan:** `FormRequest` untuk memvalidasi pembuatan dan pembaruan entri kamus mandiri Admin agar kata Bahasa Pasan dan artinya bersih dari spasi berlebih serta bebas duplikasi.
- **Penjelasan Kode:**
  - `prepareForValidation()`: Melakukan `trim()` pada `pasan_word` dan `indonesian_meaning` sebelum aturan `required` dan `unique` dijalankan.
  - `rules()`: Mengambil parameter rute `$this->route('vocabulary')` untuk pengecualian ID saat operasi `update`, serta menetapkan batas panjang sesuai kolom tabel `vocabularies`.
  - `messages()`: Memberikan pesan error berbahasa Indonesia saat kombinasi kata dan arti yang identik sudah tersimpan di kamus mandiri.
- **Breakdown Query & Skema/Transaksi:**
  - `Rule::unique('vocabularies', 'indonesian_meaning')->whereNull('first_lesson_id')->where('pasan_word', ...)->ignore($current?->id)`: Mengeksekusi query `SELECT COUNT(*)` ke `vocabularies` khusus baris `first_lesson_id IS NULL` agar kosakata materi pelajaran tidak memblokir entri kamus mandiri.

##### 3. `app/Services/DictionaryService.php` `[BARU]`

Buat berkas `app/Services/DictionaryService.php` dengan isi lengkap berikut:

```php
<?php

namespace App\Services;

use App\Enums\ContentStatus;
use App\Models\Vocabulary;

class DictionaryService
{
    public function save(?Vocabulary $entry, array $data): Vocabulary
    {
        $attributes = [
            'pasan_word' => $data['pasan_word'],
            'indonesian_meaning' => $data['indonesian_meaning'],
            'source_note' => $data['source_note'] ?? null,
            'validation_status' => ContentStatus::Draft,
        ];

        if ($entry === null) {
            return Vocabulary::create($attributes);
        }

        $this->ensureEntry($entry);
        $entry->update($attributes);

        return $entry;
    }

    public function delete(Vocabulary $entry): void
    {
        $this->ensureEntry($entry);
        $entry->delete();
    }

    public function publish(Vocabulary $entry): void
    {
        $this->ensureEntry($entry);
        $entry->update(['validation_status' => ContentStatus::Published]);
    }

    public function unpublish(Vocabulary $entry): void
    {
        $this->ensureEntry($entry);
        $entry->update(['validation_status' => ContentStatus::Draft]);
    }

    private function ensureEntry(Vocabulary $entry): void
    {
        abort_if($entry->first_lesson_id !== null, 404);
    }
}
```

**Penjelasan Kode — `app/Services/DictionaryService.php`**
- **Fungsi & Tujuan:** Layanan domain khusus untuk mengelola entri kamus mandiri Admin (`first_lesson_id IS NULL`) — meliputi penyimpanan, penghapusan, penerbitan langsung ke Pelajar (`publish`), dan pengembalian ke Draf (`unpublish`).
- **Penjelasan Kode:**
  - `save(?Vocabulary $entry, array $data)`: Mengisi atribut dengan `validation_status => ContentStatus::Draft`. Jika `$entry === null`, membuat record baru; jika tidak, memanggil `ensureEntry($entry)` lalu memperbarui baris sehingga entri `published` yang disunting ulang otomatis kembali berstatus `Draft` dan disembunyikan dari Pelajar sampai diterbitkan kembali.
  - `delete(Vocabulary $entry)`: Memanggil `ensureEntry($entry)` sebelum menghapus baris dari tabel `vocabularies`.
  - `publish()` & `unpublish()`: Mengubah `validation_status` menjadi `ContentStatus::Published` atau `ContentStatus::Draft` setelah memastikan entri bukan kosakata internal pelajaran.
  - `ensureEntry(Vocabulary $entry)`: Menolak akses dengan HTTP `404` (`abort_if($entry->first_lesson_id !== null, 404)`) jika entri berasal dari materi pelajaran.
- **Breakdown Query & Skema/Transaksi:**
  - `save()`: Menjalankan `INSERT INTO vocabularies` (`Vocabulary::create`) atau `UPDATE vocabularies` (`$entry->update`).
  - `delete()`: Menjalankan `DELETE FROM vocabularies WHERE id = ?`.
  - `publish()` & `unpublish()`: Menjalankan pembaruan status tunggal `UPDATE vocabularies SET validation_status = ? WHERE id = ?`.

---

### Task 8.8: `PreviewController` (*Stateless*), Flash Middleware & Verifikasi Policy Pratinjau

#### Tujuan dan Konsep

`PreviewController` menggerakkan seluruh endpoint `/preview/*` secara **100% *stateless*** khusus untuk **Admin** aktif (`UserRole::Admin`), selaras dengan `LessonPolicy::preview()` dan `QuizPolicy::preview()`. Evaluasi pelajaran dan kuis meminjam `ScoringService` di memori PHP dan mengembalikan hasilnya lewat `flash.preview_result` di `HandleInertiaRequests` tanpa menyentuh tabel `lesson_attempts`, `quiz_attempts`, `learner_lesson_progress`, `remedial_assignments`, maupun `xp_transactions`.

#### Berkas yang Dibuat atau Diubah

- `app/Policies/LessonPolicy.php` `[VERIFIKASI]` *(memastikan `preview()` khusus `UserRole::Admin` aktif)*
- `app/Policies/QuizPolicy.php` `[VERIFIKASI]` *(memastikan `preview()` khusus `UserRole::Admin` aktif)*
- `app/Http/Middleware/HandleInertiaRequests.php` `[UBAH]` *(tambahkan `'preview_result'` di array `'flash'`)*
- `app/Http/Controllers/PreviewController.php` `[BARU]`

#### Langkah dan Kode Lengkap

##### 1. `app/Http/Controllers/PreviewController.php` `[BARU]`

Buat berkas `app/Http/Controllers/PreviewController.php` dengan isi lengkap berikut:

```php
<?php

namespace App\Http\Controllers;

use App\Enums\ContentStatus;
use App\Models\Lesson;
use App\Models\LessonActivity;
use App\Models\LessonQuestion;
use App\Models\QuizQuestion;
use App\Models\Unit;
use App\Services\ScoringService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PreviewController extends Controller
{
    public function __construct(private ScoringService $scoringService)
    {
    }

    public function path(Request $request): Response
    {
        $filter = $request->query('filter', 'all');
        $onlyPublished = $filter === 'published';

        $units = Unit::with([
            'lessons' => function ($q) use ($onlyPublished) {
                $q->orderBy('order_number');
                if ($onlyPublished) {
                    $q->where('status', ContentStatus::Published);
                }
            },
            'quiz',
        ])
            ->orderBy('order_number')
            ->get()
            ->map(function (Unit $unit) use ($onlyPublished) {
                $quiz = $unit->quiz;
                if ($onlyPublished && $quiz && $quiz->status !== ContentStatus::Published) {
                    $quiz = null;
                }

                return [
                    'id' => $unit->id,
                    'title' => $unit->title,
                    'description' => $unit->description,
                    'order_number' => $unit->order_number,
                    'lessons' => $unit->lessons->map(fn (Lesson $lesson) => [
                        'id' => $lesson->id,
                        'title' => $lesson->title,
                        'order_number' => $lesson->order_number,
                        'status' => $lesson->status->value,
                        'content_version' => $lesson->content_version,
                    ])->values(),
                    'quiz' => $quiz ? [
                        'id' => $quiz->id,
                        'title' => $quiz->title,
                        'status' => $quiz->status->value,
                    ] : null,
                ];
            })->values();

        return Inertia::render('Preview/PreviewPath', [
            'units' => $units,
            'filter' => $onlyPublished ? 'published' : 'all',
        ]);
    }

    public function showLesson(Lesson $lesson): Response
    {
        $lesson->load([
            'unit:id,title,order_number',
            'activities' => fn ($q) => $q->orderBy('order_number'),
            'activities.material.vocabularies',
            'activities.material.examples',
            'activities.questions' => fn ($q) => $q->orderBy('order_number'),
        ]);

        return Inertia::render('Preview/PreviewLesson', [
            'lesson' => [
                'id' => $lesson->id,
                'title' => $lesson->title,
                'description' => $lesson->description,
                'objective' => $lesson->objective,
                'status' => $lesson->status->value,
                'unit_title' => $lesson->unit?->title,
            ],
            'activities' => $lesson->activities->map(fn (LessonActivity $act) => [
                'id' => $act->id,
                'activity_type' => $act->activity_type->value,
                'title' => $act->title,
                'instruction' => $act->instruction,
                'order_number' => $act->order_number,
                'material' => $act->material ? [
                    'content' => $act->material->content,
                    'explanation' => $act->material->explanation,
                    'vocabularies' => $act->material->vocabularies->map(fn ($v) => [
                        'id' => $v->id,
                        'pasan_word' => $v->pasan_word,
                        'indonesian_meaning' => $v->indonesian_meaning,
                    ])->values(),
                    'examples' => $act->material->examples->map(fn ($ex) => [
                        'id' => $ex->id,
                        'pasan_text' => $ex->pasan_text,
                        'indonesian_translation' => $ex->indonesian_translation,
                    ])->values(),
                ] : null,
                'questions' => $act->questions->map(fn (LessonQuestion $q) => [
                    'id' => $q->id,
                    'question_type' => $q->question_type->value,
                    'question_text' => $q->question_text,
                    'question_data' => $q->question_data,
                    'points' => $q->points,
                    'order_number' => $q->order_number,
                ])->values(),
            ])->values(),
        ]);
    }

    public function evaluateLesson(Request $request, Lesson $lesson): RedirectResponse
    {
        $validated = $request->validate([
            'responses' => ['array'],
        ]);

        $lesson->load('activities.questions.answerKey');
        $questions = $lesson->activities->flatMap(fn (LessonActivity $a) => $a->questions);

        $responses = $validated['responses'] ?? [];
        $maxPoints = 0.0;
        $earnedPoints = 0.0;
        $items = [];

        foreach ($questions as $question) {
            $resp = $responses[$question->id] ?? [];
            $grade = $this->scoringService->gradeQuestion($question, is_array($resp) ? $resp : []);
            $maxPoints += (float) $question->points;
            $earnedPoints += (float) $grade['earned_points'];

            $items[] = [
                'question_id' => $question->id,
                'question_text' => $question->question_text,
                'is_correct' => $grade['is_correct'],
                'earned_points' => $grade['earned_points'],
                'max_points' => (float) $question->points,
                'explanation' => $question->explanation,
            ];
        }

        $score = $questions->isEmpty() ? 100.0 : $this->scoringService->calculatePercentage($earnedPoints, $maxPoints);

        return back()->with('preview_result', [
            'score' => $score,
            'passed' => $score >= 75.0,
            'items' => $items,
        ]);
    }

    public function showQuiz(Unit $unit): Response
    {
        $quiz = $unit->quiz()->with([
            'questions' => fn ($q) => $q->orderBy('order_number'),
            'questions.primaryLesson:id,title,order_number',
        ])->firstOrFail();

        return Inertia::render('Preview/PreviewQuiz', [
            'unit' => [
                'id' => $unit->id,
                'title' => $unit->title,
                'order_number' => $unit->order_number,
            ],
            'quiz' => [
                'id' => $quiz->id,
                'title' => $quiz->title,
                'description' => $quiz->description,
                'status' => $quiz->status->value,
                'passing_score' => $quiz->passing_score,
            ],
            'questions' => $quiz->questions->map(fn (QuizQuestion $q) => [
                'id' => $q->id,
                'question_type' => $q->question_type->value,
                'question_text' => $q->question_text,
                'question_data' => $q->question_data,
                'points' => $q->points,
                'order_number' => $q->order_number,
                'primary_lesson_title' => $q->primaryLesson?->title,
            ])->values(),
        ]);
    }

    public function evaluateQuiz(Request $request, Unit $unit): RedirectResponse
    {
        $validated = $request->validate([
            'responses' => ['array'],
        ]);

        $quiz = $unit->quiz()->with(['questions.answerKey', 'questions.primaryLesson:id,title,order_number'])->firstOrFail();
        $responses = $validated['responses'] ?? [];

        $maxPoints = 0.0;
        $earnedPoints = 0.0;
        $items = [];
        $errorsByLesson = [];

        foreach ($quiz->questions as $question) {
            $resp = $responses[$question->id] ?? [];
            $grade = $this->scoringService->gradeQuestion($question, is_array($resp) ? $resp : []);
            $maxPoints += (float) $question->points;
            $earnedPoints += (float) $grade['earned_points'];

            if (! $grade['is_correct'] && $question->primaryLesson) {
                $lid = $question->primaryLesson->id;
                if (! isset($errorsByLesson[$lid])) {
                    $errorsByLesson[$lid] = [
                        'lesson_id' => $lid,
                        'lesson_title' => $question->primaryLesson->title,
                        'order_number' => $question->primaryLesson->order_number,
                        'error_count' => 0,
                    ];
                }
                $errorsByLesson[$lid]['error_count']++;
            }

            $items[] = [
                'question_id' => $question->id,
                'question_text' => $question->question_text,
                'is_correct' => $grade['is_correct'],
                'earned_points' => $grade['earned_points'],
                'max_points' => (float) $question->points,
                'explanation' => $question->explanation,
            ];
        }

        $score = $this->scoringService->calculatePercentage($earnedPoints, $maxPoints);
        $passed = $score >= (float) $quiz->passing_score;

        $simulatedRemedials = [];
        if (! $passed) {
            $simulatedRemedials = collect($errorsByLesson)
                ->sort(fn ($a, $b) => $b['error_count'] !== $a['error_count']
                    ? $b['error_count'] <=> $a['error_count']
                    : $a['order_number'] <=> $b['order_number'])
                ->take(3)
                ->values()
                ->toArray();
        }

        return back()->with('preview_result', [
            'score' => $score,
            'passed' => $passed,
            'items' => $items,
            'simulated_remedials' => $simulatedRemedials,
        ]);
    }
}
```

**Penjelasan Kode — `app/Http/Controllers/PreviewController.php`**
- **Fungsi & Tujuan:** Menggerakkan seluruh endpoint Mode Pratinjau (`/preview`) khusus Admin secara 100% *stateless*—mulai dari jalur belajar, simulasi pelajaran, hingga simulasi kuis bagian beserta simulasi rekomendasi remedial.
- **Penjelasan Kode:**
  - `path(Request $request)`: Memetakan seluruh Bagian, Pelajaran, dan Kuis beserta filter opsional `?filter=published` untuk menyembunyikan konten berstatus `draft` saat ingin meninjau tampilan Pelajar.
  - `showLesson()` & `showQuiz()`: Memuat aktivitas dan soal tanpa `answer_key` agar simulasi terasa autentik saat diisi.
  - `evaluateLesson()` & `evaluateQuiz()`: Meminjam `ScoringService` untuk menilai seluruh jawaban di memori PHP, lalu pada `evaluateQuiz()` menyusun `simulated_remedials` maksimal 3 pelajaran berurutan (`error_count DESC`, lalu `order_number ASC`) jika skor belum mencapai `passing_score`.
- **Breakdown Query & Skema/Transaksi:**
  - **Nol `INSERT`/`UPDATE` dan nol transaksi tulis:** Tidak ada model progres (`LessonAttempt`, `QuizAttempt`, `LearnerLessonProgress`, `RemedialAssignment`, `XpTransaction`) yang dipanggil.
  - **Isolasi `answerKey`:** `showLesson()` dan `showQuiz()` tidak memuat relasi `answerKey`; kunci jawaban baru dimuat di server saat `evaluateLesson()` dan `evaluateQuiz()`.
##### 2. `app/Http/Middleware/HandleInertiaRequests.php` `[UBAH]`

Buka `app/Http/Middleware/HandleInertiaRequests.php`, lalu tambahkan kunci `'preview_result'` tepat di bawah `'quiz_result'` pada array `'flash'` di method `share()`:

```php
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'lesson_feedback' => fn () => $request->session()->get('lesson_feedback'),
                'lesson_result' => fn () => $request->session()->get('lesson_result'),
                'quiz_result' => fn () => $request->session()->get('quiz_result'),
                // + TAMBAHKAN flash key preview_result untuk hasil simulasi Mode Pratinjau stateless
                'preview_result' => fn () => $request->session()->get('preview_result'),
            ],
        ];
    }
}
```

**Penjelasan Kode — `app/Http/Middleware/HandleInertiaRequests.php` (penambahan `preview_result`)**
- **Fungsi & Tujuan:** Membagikan payload hasil evaluasi simulasi dari `PreviewController` ke `PreviewLesson.jsx` dan `PreviewQuiz.jsx` lewat `flash.preview_result` tanpa penyimpanan database.
- **Penjelasan Kode:** Closure `'preview_result' => fn () => $request->session()->get('preview_result')` dievaluasi *lazy* saat Inertia merender halaman setelah `back()->with('preview_result', [...])`.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query atau tabel baru; hasil evaluasi hanya hidup sekali pakai di sesi PHP.

##### 3. Verifikasi `app/Policies/LessonPolicy.php` & `app/Policies/QuizPolicy.php` `[VERIFIKASI]`

Pastikan kedua berkas policy yang dibuat di Modul 07 sudah memiliki method `preview(User $user): bool` yang hanya mengizinkan `UserRole::Admin` aktif (`is_active = true`):

```php
<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class LessonPolicy
{
    public function manage(User $user): bool
    {
        return $user->profile?->is_active && $user->profile->role === UserRole::Admin;
    }

    public function preview(User $user): bool
    {
        return $user->profile?->is_active
            && $user->profile->role === UserRole::Admin;
    }
}
```

**Penjelasan Kode — `app/Policies/LessonPolicy.php`**
- **Fungsi & Tujuan:** Menjamin hanya pengguna aktif berstatus `UserRole::Admin` yang berhak mengelola maupun mensimulasikan pelajaran di Mode Pratinjau (`/preview`).
- **Penjelasan Kode:** `preview(User $user)` memeriksa `$user->profile?->is_active && $user->profile->role === UserRole::Admin` sehingga `learner` maupun akun nonaktif ditolak.
- **Breakdown Query & Skema/Transaksi:** Mengakses relasi `$user->profile` secara *read-only* tanpa query tulis ke database.

```php
<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class QuizPolicy
{
    public function manage(User $user): bool
    {
        return $user->profile?->is_active && $user->profile->role === UserRole::Admin;
    }

    public function preview(User $user): bool
    {
        return $user->profile?->is_active
            && $user->profile->role === UserRole::Admin;
    }
}
```

**Penjelasan Kode — `app/Policies/QuizPolicy.php`**
- **Fungsi & Tujuan:** Menjamin hanya pengguna aktif berstatus `UserRole::Admin` yang berhak mengelola Kuis Bagian maupun mensimulasikannya di Mode Pratinjau.
- **Penjelasan Kode:** `manage()` dan `preview()` keduanya memverifikasi `is_active` dan `UserRole::Admin` pada profil pengguna terautentikasi.
- **Breakdown Query & Skema/Transaksi:** Pembacaan relasi `$user->profile` saja tanpa transaksi tulis.


#### Checkpoint Pemeriksaan Sintaks Backend (Bagian B)

Periksa sintaks seluruh berkas PHP baru dan yang diperbarui:

```powershell
php -l app/Http/Controllers/Admin/QuizController.php
php -l app/Services/DictionaryService.php
php -l app/Http/Requests/Admin/SaveVocabularyRequest.php
php -l app/Http/Controllers/Admin/DictionaryController.php
php -l app/Http/Middleware/HandleInertiaRequests.php
php -l app/Http/Controllers/PreviewController.php
php -l routes/web.php
```

**Penjelasan Kode — Pemeriksaan Sintaks PHP Bagian B**
- **Fungsi & Tujuan:** Memvalidasi seluruh kelas backend baru serta `routes/web.php` bebas galat sintaks PHP sebelum menulis suite pengujian otomatis di Bagian C.
- **Penjelasan Kode:** Menjalankan parser CLI PHP (`php -l`) pada ketujuh berkas backend Increment 3B.
- **Breakdown Query & Skema/Transaksi:** Tidak menjalankan migrasi maupun query ke database.

---

## Bagian C — Verifikasi Akhir (Feature Tests & End-to-End Browser)

### Task 8.9: Feature Tests Panel Admin, Validasi Konten, Kamus & Mode Pratinjau

#### Tujuan dan Konsep

Untuk mengunci seluruh aturan bisnis Increment 3A dan 3B secara otomatis, kita menulis tiga *suite* Feature Test Pest 3:

1. `tests/Feature/AdminContentManagementTest.php` — menguji penyusunan aktivitas, *auto-versioning*, validasi 4 jenis soal, aturan 15–20 soal kuis, impor *snapshot* soal pelajaran lintas status, penghapusan & *re-indexing* bagian/pelajaran, serta RBAC server.
2. `tests/Feature/ContentValidationAndPreviewTest.php` — menguji validasi langsung kelengkapan pelajaran sebelum terbit (`publish`/`unpublish`/`content_version`) serta isolasi *stateless* `/preview`.
3. `tests/Feature/DictionaryManagementTest.php` — menguji pengelolaan kamus mandiri Admin (`draft ⇄ published`), pencegahan duplikat, penyajian alfabetis di sisi Pelajar, dan isolasi kosakata materi pelajaran.

#### Berkas yang Dibuat atau Diubah

- `tests/Feature/AdminContentManagementTest.php` `[BARU]`
- `tests/Feature/ContentValidationAndPreviewTest.php` `[BARU]`
- `tests/Feature/DictionaryManagementTest.php` `[BARU]`

#### Langkah dan Kode Lengkap

##### 1. `tests/Feature/AdminContentManagementTest.php` `[BARU]`

Buat berkas `tests/Feature/AdminContentManagementTest.php` dengan isi lengkap berikut:

```php
<?php

use App\Enums\ActivityType;
use App\Enums\ContentStatus;
use App\Enums\QuestionType;
use App\Enums\UserRole;
use App\Models\Lesson;
use App\Models\LessonActivity;
use App\Models\LessonQuestion;
use App\Models\Profile;
use App\Models\QuizQuestion;
use App\Models\Unit;
use App\Models\UnitQuiz;
use App\Models\User;
use App\Services\ScoringService;
use Database\Seeders\InitialAdminSeeder;
use Database\Seeders\InitialCurriculumSeeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;

test('admin can build lesson activities, reorder them, and version published edits', function () {
    $this->seed([InitialAdminSeeder::class, InitialCurriculumSeeder::class]);

    $admin = User::where('username', 'admin')->firstOrFail();
    $this->actingAs($admin);

    $lesson = Lesson::firstOrFail();

    $this->post("/admin/lessons/{$lesson->id}/activities", [
        'activity_type' => 'material',
        'title' => 'Materi 1',
    ])->assertRedirect();

    $this->post("/admin/lessons/{$lesson->id}/activities", [
        'activity_type' => 'exercise',
        'title' => 'Latihan 1',
    ])->assertRedirect();

    $activities = LessonActivity::where('lesson_id', $lesson->id)->orderBy('order_number')->get();
    expect($activities)->toHaveCount(2);

    $this->patch("/admin/lessons/{$lesson->id}/activities/reorder", [
        'ordered_ids' => [$activities[1]->id, $activities[0]->id],
    ])->assertRedirect();

    expect($activities[1]->fresh()->order_number)->toBe(1);
    expect($activities[0]->fresh()->order_number)->toBe(2);

    $this->post("/admin/activities/{$activities[1]->id}/questions", [
        'question_type' => QuestionType::MultipleChoice->value,
        'question_text' => 'Apa arti kata uji?',
        'question_data' => ['options' => [['id' => 'A', 'label' => 'Satu'], ['id' => 'B', 'label' => 'Dua']]],
        'answer_key' => ['correct_option' => 'A'],
        'points' => 10,
    ])->assertRedirect();

    $lesson->update(['status' => ContentStatus::Published]);

    $this->put("/admin/lessons/{$lesson->id}", [
        'title' => 'Judul Revisi',
        'description' => 'Deskripsi baru',
        'objective' => 'Tujuan baru',
    ])->assertRedirect();

    $lesson->refresh();
    expect($lesson->content_version)->toBe(2);
    expect($lesson->status)->toBe(ContentStatus::Draft);
});

test('admin cannot publish unit quiz unless it has 15 to 20 questions mapped to unit lessons', function () {
    $this->seed([InitialAdminSeeder::class, InitialCurriculumSeeder::class]);

    $admin = User::where('username', 'admin')->firstOrFail();
    $this->actingAs($admin);

    $unit = Unit::where('order_number', 1)->firstOrFail();
    $quiz = UnitQuiz::where('unit_id', $unit->id)->firstOrFail();
    $lesson = Lesson::where('unit_id', $unit->id)->firstOrFail();

    for ($i = 1; $i <= 14; $i++) {
        $this->post("/admin/quizzes/{$quiz->id}/questions", [
            'primary_lesson_id' => $lesson->id,
            'question_type' => QuestionType::MultipleChoice->value,
            'question_text' => "Soal {$i}",
            'question_data' => ['options' => [['id' => 'A', 'label' => 'A'], ['id' => 'B', 'label' => 'B']]],
            'answer_key' => ['correct_option' => 'A'],
            'points' => 10,
        ])->assertRedirect();
    }

    $this->post("/admin/quizzes/{$quiz->id}/publish")
        ->assertSessionHasErrors('questions');

    $this->post("/admin/quizzes/{$quiz->id}/questions", [
        'primary_lesson_id' => $lesson->id,
        'question_type' => QuestionType::MultipleChoice->value,
        'question_text' => 'Soal 15',
        'question_data' => ['options' => [['id' => 'A', 'label' => 'A'], ['id' => 'B', 'label' => 'B']]],
        'answer_key' => ['correct_option' => 'A'],
        'points' => 10,
    ])->assertRedirect();

    $this->post("/admin/quizzes/{$quiz->id}/publish")
        ->assertSessionHasNoErrors();

    expect($quiz->fresh()->status)->toBe(ContentStatus::Published);
});

test('admin can save complete material activity with vocabularies and examples', function () {
    $this->seed([InitialAdminSeeder::class, InitialCurriculumSeeder::class]);

    $admin = User::where('username', 'admin')->firstOrFail();
    $this->actingAs($admin);

    $lesson = Lesson::firstOrFail();

    $this->post("/admin/lessons/{$lesson->id}/activities", [
        'activity_type' => 'material',
        'title' => 'Materi Awal',
    ])->assertRedirect();

    $materialActivity = LessonActivity::where('lesson_id', $lesson->id)->firstOrFail();

    $this->put("/admin/activities/{$materialActivity->id}/material", [
        'title' => 'Sapaan Pagi Pasan',
        'instruction' => 'Bacalah kosakata dan contoh berikut.',
        'estimated_duration' => 90,
        'content' => 'Materi pengenalan sapaan pagi.',
        'explanation' => 'Digunakan pada situasi formal maupun santai.',
        'vocabularies' => [
            [
                'pasan_word' => 'Tabea',
                'indonesian_meaning' => 'Salam hormat',
                'category' => 'Sapaan',
                'source_note' => 'Tuturan umum',
            ],
        ],
        'examples' => [
            [
                'pasan_text' => 'Tabea tuama',
                'indonesian_translation' => 'Salam hormat bapak',
            ],
        ],
    ])->assertRedirect()->assertSessionHasNoErrors();

    $materialActivity->refresh()->load('material.vocabularies', 'material.examples');
    expect($materialActivity->title)->toBe('Sapaan Pagi Pasan');
    expect($materialActivity->instruction)->toBe('Bacalah kosakata dan contoh berikut.');
    expect($materialActivity->material->estimated_duration)->toBe(90);
    expect($materialActivity->material->vocabularies)->toHaveCount(1);
    expect($materialActivity->material->vocabularies->first()->source_note)->toBe('Tuturan umum');
    expect($materialActivity->material->examples)->toHaveCount(1);
});

test('admin can create all 4 structured question types and scoring service grades each accurately', function () {
    $this->seed([InitialAdminSeeder::class, InitialCurriculumSeeder::class]);

    $admin = User::where('username', 'admin')->firstOrFail();
    $this->actingAs($admin);

    $lesson = Lesson::firstOrFail();
    $this->post("/admin/lessons/{$lesson->id}/activities", [
        'activity_type' => 'exercise',
        'title' => 'Latihan 4 Tipe',
    ])->assertRedirect();

    $exercise = LessonActivity::where('lesson_id', $lesson->id)
        ->where('activity_type', ActivityType::Exercise)
        ->firstOrFail();

    $this->post("/admin/activities/{$exercise->id}/questions", [
        'question_type' => QuestionType::MultipleChoice->value,
        'question_text' => 'Apa arti kata Pasan A?',
        'question_data' => [
            'options' => [
                ['id' => 'A', 'label' => 'Pagi'],
                ['id' => 'B', 'label' => 'Malam'],
            ],
        ],
        'answer_key' => ['correct_option' => 'A'],
        'points' => 10,
    ])->assertRedirect()->assertSessionHasNoErrors();

    $this->post("/admin/activities/{$exercise->id}/questions", [
        'question_type' => QuestionType::WordOrder->value,
        'question_text' => "Susun kalimat 'saya juga'",
        'question_data' => [
            'words' => [
                ['id' => 'W1', 'text' => 'ren'],
                ['id' => 'W2', 'text' => "ya'"],
                ['id' => 'W3', 'text' => 'kumu'],
            ],
        ],
        'answer_key' => ['correct_order' => ['W2', 'W1']],
        'points' => 10,
    ])->assertRedirect()->assertSessionHasNoErrors();

    $this->post("/admin/activities/{$exercise->id}/questions", [
        'question_type' => QuestionType::Matching->value,
        'question_text' => 'Cocokkan pasangan kata berikut',
        'question_data' => [
            'left_items' => [
                ['id' => 'L1', 'text' => 'Kiri 1'],
                ['id' => 'L2', 'text' => 'Kiri 2'],
            ],
            'right_items' => [
                ['id' => 'R1', 'text' => 'Kanan 1'],
                ['id' => 'R2', 'text' => 'Kanan 2'],
            ],
        ],
        'answer_key' => ['pairs' => ['L1' => 'R2', 'L2' => 'R1']],
        'points' => 10,
    ])->assertRedirect()->assertSessionHasNoErrors();

    $this->post("/admin/activities/{$exercise->id}/questions", [
        'question_type' => QuestionType::FillBlank->value,
        'question_text' => 'Lengkapi kalimat rumpang',
        'question_data' => [
            'template' => '___ kabar hari ini?',
            'choices' => [
                ['id' => 'A', 'label' => 'Apa'],
                ['id' => 'B', 'label' => 'Siapa'],
            ],
        ],
        'answer_key' => ['correct_choice' => 'A'],
        'points' => 10,
    ])->assertRedirect()->assertSessionHasNoErrors();

    $questions = LessonQuestion::where('activity_id', $exercise->id)->orderBy('order_number')->get();
    expect($questions)->toHaveCount(4);

    $scoring = app(ScoringService::class);
    expect($scoring->gradeQuestion($questions[0], ['selected_option' => 'A'])['is_correct'])->toBeTrue();
    expect($scoring->gradeQuestion($questions[1], ['ordered_words' => ['W2', 'W1']])['is_correct'])->toBeTrue();
    expect($scoring->gradeQuestion($questions[1], ['ordered_words' => ['W1', 'W2']])['earned_points'])->toBe(0.0);
    expect($scoring->gradeQuestion($questions[2], ['pairs' => ['L1' => 'R2', 'L2' => 'R1']])['is_correct'])->toBeTrue();
    expect($scoring->gradeQuestion($questions[2], ['pairs' => ['L1' => 'R2', 'L2' => 'R2']])['earned_points'])->toBe(5.0);
    expect($scoring->gradeQuestion($questions[3], ['selected_choice' => 'A'])['is_correct'])->toBeTrue();
});

test('admin rejects malformed question payloads and mismatched activity actions', function () {
    $this->seed([InitialAdminSeeder::class, InitialCurriculumSeeder::class]);

    $admin = User::where('username', 'admin')->firstOrFail();
    $this->actingAs($admin);

    $lesson = Lesson::firstOrFail();
    $this->post("/admin/lessons/{$lesson->id}/activities", [
        'activity_type' => 'material',
        'title' => 'Aktivitas Materi',
    ])->assertRedirect();
    $this->post("/admin/lessons/{$lesson->id}/activities", [
        'activity_type' => 'exercise',
        'title' => 'Aktivitas Latihan',
    ])->assertRedirect();

    $material = LessonActivity::where('lesson_id', $lesson->id)->where('activity_type', ActivityType::Material)->firstOrFail();
    $exercise = LessonActivity::where('lesson_id', $lesson->id)->where('activity_type', ActivityType::Exercise)->firstOrFail();

    // Wrong activity type guards
    $this->post("/admin/activities/{$material->id}/questions", [
        'question_type' => QuestionType::MultipleChoice->value,
        'question_text' => 'Tidak boleh di materi',
        'question_data' => ['options' => [['id' => 'A', 'label' => 'Satu'], ['id' => 'B', 'label' => 'Dua']]],
        'answer_key' => ['correct_option' => 'A'],
        'points' => 10,
    ])->assertSessionHasErrors('activity');

    $this->put("/admin/activities/{$exercise->id}/material", [
        'content' => 'Tidak boleh di latihan',
    ])->assertSessionHasErrors('activity');

    // Multiple choice with unknown correct_option
    $this->post("/admin/activities/{$exercise->id}/questions", [
        'question_type' => QuestionType::MultipleChoice->value,
        'question_text' => 'Kunci tidak valid',
        'question_data' => ['options' => [['id' => 'A', 'label' => 'Satu'], ['id' => 'B', 'label' => 'Dua']]],
        'answer_key' => ['correct_option' => 'Z'],
        'points' => 10,
    ])->assertSessionHasErrors('answer_key.correct_option');

    // Matching with duplicate right target
    $this->post("/admin/activities/{$exercise->id}/questions", [
        'question_type' => QuestionType::Matching->value,
        'question_text' => 'Pasangan duplikat',
        'question_data' => [
            'left_items' => [['id' => 'L1', 'text' => 'Satu'], ['id' => 'L2', 'text' => 'Dua']],
            'right_items' => [['id' => 'R1', 'text' => 'One'], ['id' => 'R2', 'text' => 'Two']],
        ],
        'answer_key' => ['pairs' => ['L1' => 'R1', 'L2' => 'R1']],
        'points' => 10,
    ])->assertSessionHasErrors('answer_key.pairs');

    // Fill blank missing ___ placeholder
    $this->post("/admin/activities/{$exercise->id}/questions", [
        'question_type' => QuestionType::FillBlank->value,
        'question_text' => 'Tanpa rumpang',
        'question_data' => [
            'template' => 'Kalimat tanpa garis bawah',
            'choices' => [['id' => 'A', 'label' => 'Apa'], ['id' => 'B', 'label' => 'Siapa']],
        ],
        'answer_key' => ['correct_choice' => 'A'],
        'points' => 10,
    ])->assertSessionHasErrors('question_data.template');

    // Word order referencing unknown word ID
    $this->post("/admin/activities/{$exercise->id}/questions", [
        'question_type' => QuestionType::WordOrder->value,
        'question_text' => 'Urutan ID tidak valid',
        'question_data' => [
            'words' => [['id' => 'W1', 'text' => 'Satu'], ['id' => 'W2', 'text' => 'Dua']],
        ],
        'answer_key' => ['correct_order' => ['W1', 'W9']],
        'points' => 10,
    ])->assertSessionHasErrors('answer_key.correct_order');

    // Word order duplicate word ID in correct_order
    $this->post("/admin/activities/{$exercise->id}/questions", [
        'question_type' => QuestionType::WordOrder->value,
        'question_text' => 'Urutan duplikat',
        'question_data' => [
            'words' => [['id' => 'W1', 'text' => 'Satu'], ['id' => 'W2', 'text' => 'Dua']],
        ],
        'answer_key' => ['correct_order' => ['W1', 'W1']],
        'points' => 10,
    ])->assertSessionHasErrors('answer_key.correct_order');
});

test('admin can create additional unit beyond 5 and view units with quiz question counts', function () {
    $this->seed([InitialAdminSeeder::class, InitialCurriculumSeeder::class]);

    $admin = User::where('username', 'admin')->firstOrFail();
    $this->actingAs($admin);

    $this->post('/admin/units', [
        'title' => 'Kegiatan di Pasar',
        'description' => 'Kosakata jual beli sehari-hari.',
    ])->assertRedirect()->assertSessionHasNoErrors();

    $unit6 = Unit::where('order_number', 6)->firstOrFail();
    expect($unit6->title)->toBe('Kegiatan di Pasar');
    expect($unit6->status)->toBe(ContentStatus::Published);
    expect($unit6->quiz)->not->toBeNull();
    expect($unit6->quiz->status)->toBe(ContentStatus::Draft);
    expect((float) $unit6->quiz->passing_score)->toBe(75.0);

    $this->get('/admin/units')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Admin/Units')
        ->has('units', 6)
        ->where('units.5.title', 'Kegiatan di Pasar')
        ->where('units.5.quiz.questions_count', 0)
    );
});

test('admin can delete unit and lesson safely, reindexing remaining order numbers', function () {
    $this->seed([InitialAdminSeeder::class, InitialCurriculumSeeder::class]);

    $admin = User::where('username', 'admin')->firstOrFail();
    $this->actingAs($admin);

    $unit2 = Unit::where('order_number', 2)->firstOrFail();
    $lesson2 = Lesson::where('unit_id', $unit2->id)->where('order_number', 2)->firstOrFail();

    // Delete lesson 2, verify remaining lessons reindex 1..4
    $this->delete("/admin/lessons/{$lesson2->id}")
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    expect(Lesson::where('unit_id', $unit2->id)->orderBy('order_number')->pluck('order_number')->all())
        ->toBe([1, 2, 3, 4]);

    // Delete Unit 2, verify remaining units reindex 1..4
    $this->delete("/admin/units/{$unit2->id}")
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    expect(Unit::find($unit2->id))->toBeNull();
    expect(Unit::orderBy('order_number')->pluck('order_number')->all())->toBe([1, 2, 3, 4]);
});

test('admin can update unit title and description, rejects empty title, and blocks non-admin', function () {
    $this->seed([InitialAdminSeeder::class, InitialCurriculumSeeder::class]);

    $admin = User::where('username', 'admin')->firstOrFail();
    $learner = User::create(['email' => 'nonadmin@example.com', 'password' => Hash::make('password123')]);
    Profile::create(['id' => $learner->id, 'full_name' => 'Pelajar Uji', 'role' => UserRole::Learner, 'is_active' => true]);
    $unit1 = Unit::where('order_number', 1)->firstOrFail();

    $this->actingAs($learner)
        ->put("/admin/units/{$unit1->id}", ['title' => 'Tidak Boleh'])
        ->assertForbidden();

    $this->actingAs($admin)
        ->put("/admin/units/{$unit1->id}", ['title' => '   '])
        ->assertSessionHasErrors('title');

    $this->put("/admin/units/{$unit1->id}", [
        'title' => 'Sapaan Dasar Ratahan',
        'description' => 'Deskripsi baru bagian 1.',
    ])->assertRedirect()->assertSessionHasNoErrors();

    $unit1->refresh();
    expect($unit1->title)->toBe('Sapaan Dasar Ratahan');
    expect($unit1->description)->toBe('Deskripsi baru bagian 1.');

    $this->get('/admin/units')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Admin/Units')
        ->where('units.0.title', 'Sapaan Dasar Ratahan')
    );
});

test('admin can import lesson questions as independent quiz snapshots across statuses with guards', function () {
    $this->seed([InitialAdminSeeder::class, InitialCurriculumSeeder::class]);

    $admin = User::where('username', 'admin')->firstOrFail();
    $learner = User::create(['email' => 'importblock@example.com', 'password' => Hash::make('password123')]);
    Profile::create(['id' => $learner->id, 'full_name' => 'Pelajar Import', 'role' => UserRole::Learner, 'is_active' => true]);

    $unit1 = Unit::where('order_number', 1)->firstOrFail();
    $unit2 = Unit::where('order_number', 2)->firstOrFail();
    $quiz1 = UnitQuiz::where('unit_id', $unit1->id)->firstOrFail();

    $lessonDraft = Lesson::where('unit_id', $unit1->id)->where('order_number', 1)->firstOrFail();
    $lessonPublished = Lesson::where('unit_id', $unit1->id)->where('order_number', 2)->firstOrFail();
    $lessonPublished->update(['status' => ContentStatus::Published]);

    $otherUnitLesson = Lesson::where('unit_id', $unit2->id)->where('order_number', 1)->firstOrFail();

    $actDraft = $lessonDraft->activities()->create([
        'activity_type' => ActivityType::Exercise,
        'title' => 'Latihan Draf',
        'order_number' => 1,
        'is_required' => true,
    ]);
    $qMc = $actDraft->questions()->create([
        'question_type' => QuestionType::MultipleChoice,
        'question_text' => 'Soal PG Draf',
        'question_data' => ['options' => [['id' => 'A', 'label' => 'Satu'], ['id' => 'B', 'label' => 'Dua']]],
        'explanation' => 'Penjelasan PG',
        'points' => 10,
        'order_number' => 1,
    ]);
    $qMc->answerKey()->create(['answer_key' => ['correct_option' => 'B']]);

    $actPublished = $lessonPublished->activities()->create([
        'activity_type' => ActivityType::Exercise,
        'title' => 'Latihan Terbit',
        'order_number' => 1,
        'is_required' => true,
    ]);
    $qWordOrder = $actPublished->questions()->create([
        'question_type' => QuestionType::WordOrder,
        'question_text' => 'Soal Susun Kata Terbit',
        'question_data' => ['words' => [['id' => 'W1', 'text' => 'ren'], ['id' => 'W2', 'text' => "ya'"], ['id' => 'W3', 'text' => 'se']]],
        'explanation' => 'Penjelasan Susun Kata',
        'points' => 15,
        'order_number' => 1,
    ]);
    $qWordOrder->answerKey()->create(['answer_key' => ['correct_order' => ['W2', 'W1']]]);

    $actOther = $otherUnitLesson->activities()->create([
        'activity_type' => ActivityType::Exercise,
        'title' => 'Latihan Bagian 2',
        'order_number' => 1,
        'is_required' => true,
    ]);
    $qOtherUnit = $actOther->questions()->create([
        'question_type' => QuestionType::MultipleChoice,
        'question_text' => 'Soal Bagian Lain',
        'question_data' => ['options' => [['id' => 'A', 'label' => 'X'], ['id' => 'B', 'label' => 'Y']]],
        'points' => 10,
        'order_number' => 1,
    ]);
    $qOtherUnit->answerKey()->create(['answer_key' => ['correct_option' => 'A']]);

    // Non-admin is forbidden (403)
    $this->actingAs($learner)
        ->post("/admin/quizzes/{$quiz1->id}/questions/import", [
            'lesson_question_ids' => [$qMc->id],
        ])
        ->assertForbidden();

    // Admin sees lesson_question_bank on /admin/quizzes
    $this->actingAs($admin)
        ->get("/admin/quizzes?unit_id={$unit1->id}")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Quizzes')
            ->has('lesson_question_bank', 5)
            ->where('lesson_question_bank.0.status', 'draft')
            ->where('lesson_question_bank.0.questions.0.id', $qMc->id)
            ->where('lesson_question_bank.1.status', 'published')
            ->where('lesson_question_bank.1.questions.0.id', $qWordOrder->id)
        );

    // Import across draft & published lessons
    $this->post("/admin/quizzes/{$quiz1->id}/questions/import", [
        'lesson_question_ids' => [$qMc->id, $qWordOrder->id],
    ])->assertRedirect()->assertSessionHasNoErrors();

    $imported = QuizQuestion::with('answerKey')->where('quiz_id', $quiz1->id)->orderBy('order_number')->get();
    expect($imported)->toHaveCount(2);
    expect($imported[0]->primary_lesson_id)->toBe($lessonDraft->id);
    expect($imported[0]->question_text)->toBe('Soal PG Draf');
    expect($imported[0]->answerKey->answer_key)->toBe(['correct_option' => 'B']);
    expect($imported[1]->primary_lesson_id)->toBe($lessonPublished->id);
    expect($imported[1]->question_type)->toBe(QuestionType::WordOrder);
    expect($imported[1]->answerKey->answer_key)->toBe(['correct_order' => ['W2', 'W1']]);

    // Snapshot independence: modifying source question does not mutate quiz copy
    $qMc->update(['question_text' => 'Soal PG Draf Diubah']);
    $qMc->answerKey->update(['answer_key' => ['correct_option' => 'A']]);
    expect($imported[0]->fresh()->question_text)->toBe('Soal PG Draf');
    expect($imported[0]->answerKey->fresh()->answer_key)->toBe(['correct_option' => 'B']);

    // Duplicate copy of same question is allowed
    $this->post("/admin/quizzes/{$quiz1->id}/questions/import", [
        'lesson_question_ids' => [$qWordOrder->id],
    ])->assertRedirect()->assertSessionHasNoErrors();
    expect(QuizQuestion::where('quiz_id', $quiz1->id)->count())->toBe(3);

    // Reject cross-unit question
    $this->post("/admin/quizzes/{$quiz1->id}/questions/import", [
        'lesson_question_ids' => [$qOtherUnit->id],
    ])->assertSessionHasErrors('lesson_question_ids');

    // Reject overflow > 20 questions
    $overflowIds = array_fill(0, 18, $qWordOrder->id);
    $this->post("/admin/quizzes/{$quiz1->id}/questions/import", [
        'lesson_question_ids' => $overflowIds,
    ])->assertSessionHasErrors('questions');

    // Bump version and revert to draft when importing into published quiz
    $quiz1->update(['status' => ContentStatus::Published, 'content_version' => 1]);
    $this->post("/admin/quizzes/{$quiz1->id}/questions/import", [
        'lesson_question_ids' => [$qWordOrder->id],
    ])->assertRedirect()->assertSessionHasNoErrors();

    $quiz1->refresh();
    expect($quiz1->content_version)->toBe(2);
    expect($quiz1->status)->toBe(ContentStatus::Draft);
});
```

**Penjelasan Kode — `tests/Feature/AdminContentManagementTest.php`**
- **Fungsi & Tujuan:** Rangkaian 9 tes fitur Pest 3 *end-to-end* untuk memverifikasi kontrak Panel Admin pada arsitektur 2 peran: penyusunan aktivitas, *auto-versioning*, validasi 4 jenis soal, batas 15–20 soal kuis pada penerbitan langsung, impor *snapshot* soal pelajaran lintas status, penghapusan & *re-indexing* bagian/pelajaran, serta RBAC server.
- **Penjelasan Kode:**
  - **Test 1 (`admin can build lesson activities, reorder them, and version published edits`):** Memverifikasi pembuatan & pengurutan aktivitas, pembuatan soal PG, kenaikan `content_version` ke `2` saat menyunting pelajaran `Published`, dan kembalinya status ke `Draft`.
  - **Test 2 (`admin cannot publish unit quiz unless it has 15 to 20 questions mapped to unit lessons`):** Menguji penolakan `POST /admin/quizzes/{id}/publish` pada 14 soal (`errors('questions')`) dan keberhasilan penerbitan langsung ke `ContentStatus::Published` setelah soal ke-15 ditambahkan.
  - **Test 3 (`admin can save complete material activity with vocabularies and examples`):** Memverifikasi penyimpanan penuh materi, durasi, kosakata beserta `source_note`, dan contoh kalimat.
  - **Test 4 (`admin can create all 4 structured question types and scoring service grades each accurately`):** Menguji pembuatan 4 tipe soal serta akurasi penilaian di `ScoringService::gradeQuestion()` (termasuk nilai parsial `5.0` pada `Matching`).
  - **Test 5 (`admin rejects malformed question payloads and mismatched activity actions`):** Menguji seluruh guard negatif (`activity`, `correct_option`, duplikat `pairs`, missing `___`, dan `correct_order`).
  - **Test 6 (`admin can create additional unit beyond 5 and view units with quiz question counts`):** Memverifikasi penambahan Bagian 6 beserta pembuatan `UnitQuiz` otomatis dan tampilan props Inertia `Admin/Units`.
  - **Test 7 (`admin can delete unit and lesson safely, reindexing remaining order numbers`):** Menguji penghapusan Pelajaran 2 (sisa terurut `[1, 2, 3, 4]`) dan penghapusan Bagian 2 (sisa bagian terurut `[1, 2, 3, 4]`).
  - **Test 8 (`admin can update unit title and description, rejects empty title, and blocks non-admin`):** Menguji penolakan Pelajar (`403 Forbidden`), validasi judul kosong, dan pembaruan Bagian 1.
  - **Test 9 (`admin can import lesson questions as independent quiz snapshots across statuses with guards`):** Menguji RBAC `403` untuk Pelajar, tampilan `lesson_question_bank` di `Admin/Quizzes`, impor lintas status `draft`/`published`, independensi *snapshot* saat soal sumber diubah, penolakan lintas bagian & overflow `> 20`, serta auto-versioning kuis `published`.
- **Breakdown Query & Skema/Transaksi:** Setiap *test case* memakai `$this->seed([InitialAdminSeeder::class, InitialCurriculumSeeder::class])` pada database SQLite `:memory:` terisolasi dan memverifikasi state akhir lewat `fresh()`, `refresh()`, `firstOrFail()`, serta `assertInertia(...)`.

##### 2. `tests/Feature/ContentValidationAndPreviewTest.php` `[BARU]`

Buat berkas `tests/Feature/ContentValidationAndPreviewTest.php` dengan isi lengkap berikut:

```php
<?php

use App\Enums\ActivityType;
use App\Enums\ContentStatus;
use App\Enums\QuestionType;
use App\Models\LearnerLessonProgress;
use App\Models\Lesson;
use App\Models\LessonAttempt;
use App\Models\QuizAttempt;
use App\Models\RemedialAssignment;
use App\Models\Unit;
use App\Models\User;
use App\Models\XpTransaction;
use Database\Seeders\InitialAdminSeeder;
use Database\Seeders\InitialCurriculumSeeder;

test('lesson requires at least one activity and non-empty exercises before direct publish, with unpublish and versioning', function () {
    $this->seed([InitialAdminSeeder::class, InitialCurriculumSeeder::class]);

    $admin = User::where('username', 'admin')->firstOrFail();
    $lesson = Lesson::firstOrFail();

    // Cannot publish empty lesson
    $this->actingAs($admin)
        ->post("/admin/lessons/{$lesson->id}/publish")
        ->assertSessionHasErrors('activities');

    // Add empty exercise -> still blocked until it has >= 1 question
    $this->post("/admin/lessons/{$lesson->id}/activities", [
        'activity_type' => 'exercise',
        'title' => 'Latihan Kosong',
    ])->assertRedirect();

    $this->post("/admin/lessons/{$lesson->id}/publish")
        ->assertSessionHasErrors('questions');

    // Add question -> direct publish succeeds
    $activity = $lesson->activities()->firstOrFail();
    $this->post("/admin/activities/{$activity->id}/questions", [
        'question_type' => QuestionType::MultipleChoice->value,
        'question_text' => 'Apa arti tabea?',
        'question_data' => ['options' => [['id' => 'A', 'label' => 'Salam'], ['id' => 'B', 'label' => 'Pulang']]],
        'answer_key' => ['correct_option' => 'A'],
        'points' => 10,
    ])->assertRedirect()->assertSessionHasNoErrors();

    $this->post("/admin/lessons/{$lesson->id}/publish")
        ->assertRedirect()
        ->assertSessionHasNoErrors();
    expect($lesson->fresh()->status)->toBe(ContentStatus::Published);

    // Unpublish reverts back to draft without incrementing content_version
    $this->post("/admin/lessons/{$lesson->id}/unpublish")
        ->assertRedirect()
        ->assertSessionHasNoErrors();
    expect($lesson->fresh()->status)->toBe(ContentStatus::Draft);
    expect($lesson->fresh()->content_version)->toBe(1);

    // Re-publish then edit bumps content_version and reverts to draft
    $this->post("/admin/lessons/{$lesson->id}/publish")->assertRedirect();
    $this->put("/admin/lessons/{$lesson->id}", ['title' => 'Pelajaran Revisi'])
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    expect($lesson->fresh()->content_version)->toBe(2);
    expect($lesson->fresh()->status)->toBe(ContentStatus::Draft);
});

test('preview mode is stateless and writes no learner progress, attempts, remedials, or xp', function () {
    $this->seed([InitialAdminSeeder::class, InitialCurriculumSeeder::class]);

    $admin = User::where('username', 'admin')->firstOrFail();
    $lesson = Lesson::firstOrFail();
    $unit = Unit::findOrFail($lesson->unit_id);

    $activity = $lesson->activities()->create([
        'activity_type' => ActivityType::Exercise,
        'title' => 'Latihan Pratinjau',
        'order_number' => 1,
        'is_required' => true,
    ]);
    $question = $activity->questions()->create([
        'question_type' => QuestionType::MultipleChoice,
        'question_text' => 'Pertanyaan Pratinjau',
        'question_data' => ['options' => [['id' => 'A', 'label' => 'Ya']]],
        'points' => 10,
        'order_number' => 1,
    ]);
    $question->answerKey()->create(['answer_key' => ['correct_option' => 'A']]);

    $this->actingAs($admin);

    $this->get('/preview')->assertOk();
    $this->get("/preview/lessons/{$lesson->id}")->assertOk();
    $this->post("/preview/lessons/{$lesson->id}/evaluate", [
        'responses' => [$question->id => ['selected_option' => 'A']],
    ])->assertSessionHas('preview_result');

    $this->post("/preview/quizzes/{$unit->id}/evaluate", ['responses' => []])
        ->assertSessionHas('preview_result');

    expect(LessonAttempt::count())->toBe(0);
    expect(QuizAttempt::count())->toBe(0);
    expect(LearnerLessonProgress::count())->toBe(0);
    expect(RemedialAssignment::count())->toBe(0);
    expect(XpTransaction::count())->toBe(0);
});
```

**Penjelasan Kode — `tests/Feature/ContentValidationAndPreviewTest.php`**
- **Fungsi & Tujuan:** Menguji validasi kelengkapan konten langsung saat Admin menerbitkan pelajaran (`publish` / `unpublish` / `content_version`) serta sifat *stateless* Mode Pratinjau (`/preview`) khusus `admin`.
- **Penjelasan Kode:**
  - Tes 1 memastikan pelajaran kosong ditolak (`errors('activities')`), pelajaran dengan aktivitas latihan tanpa soal ditolak (`errors('questions')`), penerbitan berhasil begitu memiliki soal, `unpublish` mengembalikan status ke `Draft` tanpa menaikkan `content_version`, sedangkan menyunting pelajaran `Published` menaikkan `content_version` ke `2` dan mengembalikannya ke `Draft`.
  - Tes 2 menjalankan jalur `/preview`, pratinjau pelajaran, evaluasi pelajaran, dan evaluasi kuis sebagai `$admin`, memeriksa flash `preview_result`, lalu memverifikasi nol baris di kelima tabel belajar Pelajar.
- **Breakdown Query & Skema/Transaksi:** Memverifikasi mutasi `lessons.status` dan `lessons.content_version` melalui `$lesson->fresh()` serta membuktikan lewat lima asersi `::count() === 0` bahwa evaluasi `/preview` tidak mengeksekusi transaksi tulis ke tabel belajar.

##### 3. `tests/Feature/DictionaryManagementTest.php` `[BARU]`

Buat berkas `tests/Feature/DictionaryManagementTest.php` dengan isi lengkap berikut:

```php
<?php

use App\Enums\ContentStatus;
use App\Enums\UserRole;
use App\Models\Lesson;
use App\Models\Profile;
use App\Models\User;
use App\Models\Vocabulary;
use Database\Seeders\InitialAdminSeeder;
use Database\Seeders\InitialCurriculumSeeder;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

test('admin manages dictionary entries, publishes directly, and learner sees them alphabetically', function () {
    $this->seed([InitialAdminSeeder::class, InitialCurriculumSeeder::class]);

    $admin = User::where('username', 'admin')->firstOrFail();
    $learner = User::create(['email' => 'kamus@example.com', 'password' => Hash::make('password123')]);
    Profile::create(['id' => $learner->id, 'full_name' => 'Pelajar Kamus', 'role' => UserRole::Learner, 'is_active' => true]);

    $this->actingAs($admin)
        ->post('/admin/kamus', ['pasan_word' => 'Tabea', 'indonesian_meaning' => 'Salam hormat', 'source_note' => 'Tuturan umum'])
        ->assertRedirect()
        ->assertSessionHasNoErrors();
    $this->post('/admin/kamus', ['pasan_word' => 'Aya', 'indonesian_meaning' => 'Ayam'])->assertSessionHasNoErrors();

    $this->post('/admin/kamus', ['pasan_word' => 'Tabea', 'indonesian_meaning' => 'Salam hormat'])
        ->assertSessionHasErrors('indonesian_meaning');

    $entry = Vocabulary::dictionary()->where('pasan_word', 'Tabea')->firstOrFail();
    expect($entry->validation_status)->toBe(ContentStatus::Draft);

    $this->actingAs($learner)->get('/learner/kamus')->assertInertia(fn (Assert $page) => $page->has('vocabularies', 0));

    $this->actingAs($admin)->post("/admin/kamus/{$entry->id}/publish")->assertSessionHasNoErrors();
    expect($entry->fresh()->validation_status)->toBe(ContentStatus::Published);

    $aya = Vocabulary::dictionary()->where('pasan_word', 'Aya')->firstOrFail();
    $this->actingAs($admin)->post("/admin/kamus/{$aya->id}/publish")->assertSessionHasNoErrors();

    $this->actingAs($learner)->get('/learner/kamus')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Learner/Dictionary')
        ->has('vocabularies', 2)
        ->where('vocabularies.0.pasan_word', 'Aya')
        ->where('vocabularies.1.pasan_word', 'Tabea')
        ->where('letters', ['A', 'T'])
    );

    $this->get('/learner/kamus?letter=T')->assertInertia(fn (Assert $page) => $page
        ->has('vocabularies', 1)
        ->where('vocabularies.0.pasan_word', 'Tabea')
    );

    // Mengubah entri yang sudah terbit mengembalikannya ke Draf dan menyembunyikannya dari Pelajar.
    $this->actingAs($admin)->put("/admin/kamus/{$entry->id}", ['pasan_word' => 'Tabea', 'indonesian_meaning' => 'Salam hormat bapak'])
        ->assertSessionHasNoErrors();
    expect($entry->fresh()->validation_status)->toBe(ContentStatus::Draft);

    $this->actingAs($learner)->get('/learner/kamus')->assertInertia(fn (Assert $page) => $page->has('vocabularies', 1));

    $this->actingAs($admin)->post("/admin/kamus/{$aya->id}/unpublish")->assertSessionHasNoErrors();
    expect($aya->fresh()->validation_status)->toBe(ContentStatus::Draft);

    $this->actingAs($learner)->get('/learner/kamus')->assertInertia(fn (Assert $page) => $page->has('vocabularies', 0));
});

test('lesson material vocabulary stays out of the dictionary and is removed with its lesson', function () {
    $this->seed([InitialAdminSeeder::class, InitialCurriculumSeeder::class]);

    $admin = User::where('username', 'admin')->firstOrFail();
    $this->actingAs($admin);

    $lesson = Lesson::firstOrFail();
    $this->post("/admin/lessons/{$lesson->id}/activities", ['activity_type' => 'material', 'title' => 'Materi'])->assertRedirect();
    $activity = $lesson->activities()->firstOrFail();

    $this->put("/admin/activities/{$activity->id}/material", [
        'content' => 'Isi materi',
        'vocabularies' => [['pasan_word' => 'Tabea', 'indonesian_meaning' => 'Salam hormat']],
    ])->assertSessionHasNoErrors();

    expect(Vocabulary::count())->toBe(1);
    expect(Vocabulary::dictionary()->count())->toBe(0);

    $this->get('/admin/kamus')->assertInertia(fn (Assert $page) => $page->has('vocabularies', 0));

    $this->delete("/admin/lessons/{$lesson->id}")->assertSessionHasNoErrors();
    expect(Vocabulary::count())->toBe(0);
});
```

**Penjelasan Kode — `tests/Feature/DictionaryManagementTest.php`**
- **Fungsi & Tujuan:** Memverifikasi alur *end-to-end* kamus mandiri antara Admin dan Pelajar, pencegahan duplikat, penerbitan dan pengembalian ke Draf secara langsung, penyuntingan entri terbit yang mereset status ke `draft`, serta isolasi kosakata materi pelajaran.
- **Penjelasan Kode:**
  - Tes 1 menguji penambahan entri (`Tabea`, `Aya`), penolakan duplikat pada `indonesian_meaning`, penerbitan langsung (`publish`), tampilan alfabetis + filter huruf awal di `/learner/kamus`, penyembunyian kembali saat entri disunting (`put /admin/kamus/{id}`), dan `unpublish`.
  - Tes 2 memastikan kosakata yang tersimpan di aktivitas materi tidak muncul di `Vocabulary::dictionary()` maupun `/admin/kamus`, serta ikut terhapus saat pelajarannya dihapus.
- **Breakdown Query & Skema/Transaksi:** Menguji scope `Vocabulary::dictionary()` (`first_lesson_id IS NULL`) dibandingkan `Vocabulary::count()`, memverifikasi integritas *cascade* saat `DELETE /admin/lessons/{id}`, dan memvalidasi mutasi `validation_status` melalui `->fresh()->validation_status`.

---

### Checkpoint Verifikasi Akhir Modul 08

1. Jalankan ketiga suite Feature Test terkait Panel Admin, Validasi/Pratinjau, dan Kamus beserta kompilasi aset produksi Vite:

```powershell
php artisan test --filter=AdminContentManagementTest
php artisan test --filter=ContentValidationAndPreviewTest
php artisan test --filter=DictionaryManagementTest
npm run build
```

**Penjelasan Kode — Checkpoint Verifikasi CLI Modul 08**
- **Fungsi & Tujuan:** Memverifikasi seluruh skenario Panel Admin (Kuis Bagian, Kamus Mandiri, dan Mode Pratinjau *stateless*) lulus 100% di Pest 3 serta bundel frontend React + Tailwind CSS v4 terkompilasi tanpa kesalahan.
- **Penjelasan Kode:** Ketiga perintah `--filter=...` menjalankan 13 *test case* (`9` di `AdminContentManagementTest`, `2` di `ContentValidationAndPreviewTest`, dan `2` di `DictionaryManagementTest`), dan `npm run build` mengompilasi `AppLayout.jsx`, `Quizzes.jsx`, `Dictionary.jsx`, serta 3 halaman `Preview/*` ke `public/build/`.
- **Breakdown Query & Skema/Transaksi:** `php artisan test` menjalankan seluruh migrasi dan seeder pada database SQLite `:memory:` secara terisolasi tanpa memengaruhi database MySQL lokal.

2. Verifikasi langsung di browser dengan backend nyata (`php artisan serve`, login sebagai `admin`):
   - Buka **`/admin/quizzes`**: pilih Bagian dari dropdown, uji **Ambil dari Soal Pelajaran** maupun **Tambah Soal Manual**, pastikan validasi `15 sampai 20 soal` serta `primary_lesson_id` berjalan, lalu coba **Terbitkan Kuis** dan **Kembalikan ke Draf**.
   - Buka **`/admin/kamus`**: tambah satu entri kamus baru, cari kata pada kolom pencarian, klik **Terbitkan**, lalu pastikan suntingan pada entri terbit otomatis mengembalikannya ke `Draf`.
   - Buka **`/preview`**: coba filter **Semua Status** vs **Hanya Terbit**, jalankan simulasi pelajaran dan kuis hingga layar hasil (termasuk skenario gagal untuk melihat **Simulasi Rekomendasi Remedial**), lalu klik **Keluar Pratinjau** untuk memastikan kembali ke `/admin` tanpa meninggalkan data progres atau XP di database.

---

[Sebelumnya: Modul 07](./07-inc3a-panel-admin-kurikulum-dan-lesson-builder.md) | [Daftar Isi](./00-peta-tutorial-dan-persiapan.md) | [Selanjutnya: Modul 09](./09-konsolidasi-pengujian-dan-deployment.md)
