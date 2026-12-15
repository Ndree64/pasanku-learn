[Sebelumnya: Modul 06](./06-inc2c-gamifikasi-profil-dan-papan-skor.md) | [Daftar Isi](./00-peta-tutorial-dan-persiapan.md) | [Selanjutnya: Modul 08](./08-inc3b-panel-admin-kuis-kamus-dan-pratinjau.md)

# Modul 07 (Increment 3A): Panel Admin — Kurikulum dan Lesson Builder

Pada modul ini, kita memulai **Increment 3** dengan membangun fondasi dan alur kerja inti **Panel Admin** untuk mengelola kurikulum Bahasa Pasan. Modul ini disusun dengan pendekatan **Top-Down per Fitur (Frontend-First, Opsi 3)** agar Anda dapat melihat dan menguji langsung pengalaman antarmuka Admin di browser sejak awal, sebelum menyambungkannya ke lapisan otorisasi, service validasi, dan controller nyata:

1. **Bagian A — Frontend First (UI Panel Admin Kurikulum + Mock Routes):** Membangun komponen antarmuka (`QuestionSummary`, `QuestionEditor` untuk 4 jenis soal, `PageSkeleton`, `ErrorState`, serta menu Admin di `AppLayout`), tiga halaman React (`Dashboard`, `Units`, `LessonBuilder`), dan rute mock sementara di `routes/web.php` untuk `/admin`, `/admin/units`, serta `/admin/lessons/{lesson}` yang diuji lewat **Checkpoint Visual Browser**.
2. **Bagian B — Backend Nyata & Integrasi:** Membangun `LessonPolicy`, `QuizPolicy`, `ContentValidationService` (validasi kelengkapan langsung sebelum terbit, `draft ⇄ published`, kenaikan `content_version` otomatis, dan sinkronisasi status kosakata), `SaveQuestionRequest`, serta `DashboardController`, `UnitController`, dan `LessonBuilderController`, lalu mengganti rute mock dengan grup rute `admin.*` yang nyata.
3. **Bagian C — Verifikasi Akhir:** Menulis `ContentValidationAndPreviewTest` (v1) dan `AdminContentManagementTest` (v1) untuk memverifikasi kelengkapan terbit, 4 tipe soal, pengurutan ulang aktivitas, penghapusan dengan *re-indexing*, dan RBAC server.

```mermaid
flowchart LR
    A["Bagian A: Frontend First<br/>Komponen UI + Dashboard/Units/LessonBuilder<br/>+ Mock Routes Inertia"] --> C1["Checkpoint Visual Browser<br/>Tinjau UI & 4 Tipe Soal"]
    C1 --> B["Bagian B: Backend Nyata & Integrasi<br/>Policies + ContentValidationService + SaveQuestionRequest<br/>+ Controllers + Integrasi routes/web.php"]
    B --> C["Bagian C: Verifikasi Akhir<br/>ContentValidationAndPreviewTest (v1)<br/>+ AdminContentManagementTest (v1) + Uji E2E"]
```

**Penjelasan Kode — Alur Pembangunan Frontend-First Modul 07**
- **Fungsi & Tujuan:** Memetakan urutan kerja tiga tahap (Frontend + Mock -> Checkpoint Browser -> Backend + Integrasi -> Feature Test) agar antarmuka Panel Admin dapat divalidasi secara visual sebelum menyentuh logika database.
- **Penjelasan Kode:** Diagram `flowchart LR` menunjukkan bagaimana **Bagian A** menghasilkan seluruh antarmuka React yang sudah siap pakai dengan *mock props* Inertia, lalu **Bagian B** mengganti rute mock dengan controller serta `ContentValidationService` nyata, dan **Bagian C** mengunci seluruh kontrak melalui Pest 3.
- **Breakdown Query & Skema/Transaksi:** Tidak ada eksekusi query pada diagram ini; representasi alur arsitektur pembangunan Modul 07.

Mulailah dengan membuat branch Git baru untuk Increment 3A dari posisi akhir Modul 06:

```powershell
git checkout -b inc-3a-admin-kurikulum
```

**Penjelasan Kode — Persiapan Branch Git**
- **Fungsi & Tujuan:** Mengisolasi seluruh pekerjaan Increment 3A (UI Panel Admin, rute mock sementara, Policy, `ContentValidationService`, Controller Admin, dan feature test kurikulum) di branch terpisah `inc-3a-admin-kurikulum`.
- **Penjelasan Kode:** Perintah `git checkout -b inc-3a-admin-kurikulum` membuat sekaligus berpindah ke branch baru sehingga setiap perubahan dapat diverifikasi sebelum melanjutkan ke Increment 3B di Modul 08.
- **Breakdown Query & Skema/Transaksi:** Tidak ada operasi database; perintah ini hanya mengubah pointer branch Git lokal.

---

## Bagian A — Frontend First (UI Panel Admin Kurikulum + Mock Routes)

> **Catatan Alur Top-Down (Bagian A):** Fitur pada bagian ini disusun dari atas ke bawah: **Rute & Data Dummy (`[SEMENTARA / MOCK]`) → Halaman Utama (`Pages/`) → Layout & Komponen Pendukung**. Karena halaman utama mengimpor komponen yang ditulis di langkah akhir Bagian A, **selesaikan seluruh berkas Bagian A terlebih dahulu**, lalu jalankan **Checkpoint Visual Browser**.

Pada bagian pertama ini, kita membangun seluruh lapisan antarmuka React Admin terlebih dahulu dan menampilkannya di browser menggunakan data mock Inertia di `routes/web.php`.

### Task 7.1: Rute Mock Sementara (`routes/web.php` `[SEMENTARA / MOCK]`)

#### Tujuan dan Konsep

Sebelum membuat Policy, `ContentValidationService`, Request, dan Controller nyata, kita menambahkan rute mock sementara di `routes/web.php` untuk `/admin`, `/admin/units`, dan `/admin/lessons/{lesson}` yang langsung merender halaman Inertia dengan **mock props** statis tanpa query database kurikulum. Dengan demikian, seluruh tampilan Panel Admin dan editor 4 jenis soal bisa langsung diperiksa di browser.

> **Catatan Tahap Mock:** Rute mock pada langkah ini hanya melayani `GET` untuk tinjauan visual UI. Aksi tombol `Simpan`, `Terbitkan`, `Naik/Turun`, dan `Hapus` baru aktif secara penuh setelah **Bagian B (Backend Nyata & Integrasi)** selesai dipasang.

#### Berkas yang Dibuat atau Diubah

- `routes/web.php` `[SEMENTARA / MOCK]`

#### Langkah dan Kode Lengkap

##### 1. `routes/web.php` `[SEMENTARA / MOCK]`

Tambahkan sementara impor `Inertia\Inertia` di bagian atas `routes/web.php`, lalu ganti placeholder `admin.*` dari Modul 01 dengan tiga rute mock Inertia berikut:

```php
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;
// + SEMENTARA / MOCK: impor Inertia untuk merender mock props Panel Admin di browser
use Inertia\Inertia;
```

**Penjelasan Kode — `routes/web.php` (Impor Mock Inertia)**
- **Fungsi & Tujuan:** Memungkinkan closure rute di `routes/web.php` memanggil `Inertia::render(...)` selama fase pratinjau Frontend-First sebelum controller Admin dibuat.
- **Penjelasan Kode:** Baris `use Inertia\Inertia;` bersifat sementara dan akan dihapus saat integrasi backend nyata pada Task 7.4.
- **Breakdown Query & Skema/Transaksi:** Tidak ada operasi database.

Selanjutnya, ubah grup rute placeholder `admin.*` menjadi rute mock sementara berikut:

```php
    Route::get('/kamus', [DictionaryController::class, 'index'])->name('dictionary');
    Route::redirect('/papan-skor', '/learner/profil')->name('leaderboard');
    Route::get('/profil', [ProfileController::class, 'index'])->name('profile');
});

// ~ SEMENTARA / MOCK: ganti placeholder Modul 01 dengan mock props untuk Checkpoint Visual Browser
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => Inertia::render('Admin/Dashboard', [
        'pipeline_counts' => [
            'draft' => 3,
            'published' => 5,
        ],
        'priority_actions' => [
            [
                'id' => 'mock-lesson-1',
                'type' => 'lesson',
                'title' => 'Sapaan Pagi dan Malam',
                'unit_title' => 'Sapaan & Perkenalan Dasar',
                'status' => 'draft',
                'href' => '/admin/lessons/mock-lesson-1',
            ],
            [
                'id' => 'mock-quiz-1',
                'type' => 'quiz',
                'title' => 'Kuis Bagian 1: Sapaan & Perkenalan Dasar',
                'unit_title' => 'Sapaan & Perkenalan Dasar',
                'status' => 'draft',
                'href' => '/admin/quizzes?unit_id=mock-unit-1',
            ],
        ],
        'learner_summary' => [
            'total_learners' => 12,
            'completed_lessons' => 48,
            'published_lessons' => 5,
        ],
    ]))->name('dashboard');

    Route::get('/units', fn () => Inertia::render('Admin/Units', [
        'units' => [
            [
                'id' => 'mock-unit-1',
                'title' => 'Sapaan & Perkenalan Dasar',
                'description' => 'Mengenal salam hormat dan sapaan sehari-hari dalam Bahasa Pasan.',
                'order_number' => 1,
                'status' => 'published',
                'quiz' => [
                    'id' => 'mock-quiz-1',
                    'title' => 'Kuis Bagian 1: Sapaan & Perkenalan Dasar',
                    'status' => 'draft',
                    'content_version' => 1,
                    'questions_count' => 12,
                ],
                'lessons' => [
                    [
                        'id' => 'mock-lesson-1',
                        'title' => 'Sapaan Pagi dan Malam',
                        'order_number' => 1,
                        'content_version' => 1,
                        'status' => 'draft',
                    ],
                    [
                        'id' => 'mock-lesson-2',
                        'title' => 'Menanyakan Kabar dan Nama',
                        'order_number' => 2,
                        'content_version' => 2,
                        'status' => 'published',
                    ],
                ],
            ],
            [
                'id' => 'mock-unit-2',
                'title' => 'Keluarga & Rumah',
                'description' => 'Kosakata anggota keluarga dan percakapan di rumah.',
                'order_number' => 2,
                'status' => 'published',
                'quiz' => [
                    'id' => 'mock-quiz-2',
                    'title' => 'Kuis Bagian 2: Keluarga & Rumah',
                    'status' => 'draft',
                    'content_version' => 1,
                    'questions_count' => 0,
                ],
                'lessons' => [],
            ],
        ],
    ]))->name('units.index');

    Route::get('/lessons/{lesson}', fn (string $lesson) => Inertia::render('Admin/LessonBuilder', [
        'lesson' => [
            'id' => $lesson,
            'unit_id' => 'mock-unit-1',
            'unit_title' => 'Sapaan & Perkenalan Dasar',
            'unit_order' => 1,
            'title' => 'Sapaan Pagi dan Malam',
            'description' => 'Pelajari salam pembuka dan ungkapan sopan santun Bahasa Pasan.',
            'objective' => 'Pelajar mampu menyapa dengan sopan sesuai waktu.',
            'order_number' => 1,
            'content_version' => 1,
            'status' => 'draft',
        ],
        'activities' => [
            [
                'id' => 'mock-act-1',
                'activity_type' => 'material',
                'title' => 'Pengenalan Salam Hormat',
                'instruction' => 'Bacalah kosakata dan contoh kalimat berikut.',
                'order_number' => 1,
                'is_required' => true,
                'material' => [
                    'id' => 'mock-mat-1',
                    'content' => 'Kata "Tabea" digunakan sebagai salam hormat universal dalam percakapan Bahasa Pasan.',
                    'explanation' => 'Dipakai baik kepada orang yang lebih tua maupun teman sebaya.',
                    'estimated_duration' => 60,
                    'vocabularies' => [
                        [
                            'id' => 'mock-voc-1',
                            'pasan_word' => 'Tabea',
                            'indonesian_meaning' => 'Salam hormat',
                            'category' => 'Sapaan',
                            'source_note' => 'Tuturan umum',
                            'validation_status' => 'draft',
                        ],
                    ],
                    'examples' => [
                        [
                            'id' => 'mock-ex-1',
                            'pasan_text' => 'Tabea tuama',
                            'indonesian_translation' => 'Salam hormat bapak',
                            'order_number' => 1,
                        ],
                    ],
                ],
                'questions' => [],
            ],
            [
                'id' => 'mock-act-2',
                'activity_type' => 'exercise',
                'title' => 'Latihan 4 Tipe Soal',
                'instruction' => null,
                'order_number' => 2,
                'is_required' => true,
                'material' => null,
                'questions' => [
                    [
                        'id' => 'mock-q-1',
                        'question_type' => 'multiple_choice',
                        'question_text' => 'Apa arti ungkapan "Tabea"?',
                        'question_data' => [
                            'options' => [
                                ['id' => 'A', 'label' => 'Salam hormat'],
                                ['id' => 'B', 'label' => 'Selamat tidur'],
                            ],
                        ],
                        'answer_key' => ['correct_option' => 'A'],
                        'explanation' => 'Tabea adalah salam hormat Bahasa Pasan.',
                        'points' => 10,
                        'order_number' => 1,
                    ],
                    [
                        'id' => 'mock-q-2',
                        'question_type' => 'word_order',
                        'question_text' => 'Susun ungkapan "Salam hormat bapak"',
                        'question_data' => [
                            'words' => [
                                ['id' => 'W1', 'text' => 'tuama'],
                                ['id' => 'W2', 'text' => 'Tabea'],
                                ['id' => 'W3', 'text' => 'aya'],
                            ],
                        ],
                        'answer_key' => ['correct_order' => ['W2', 'W1']],
                        'explanation' => 'Urutan sapaan mendahului kata sapaan keluarga.',
                        'points' => 10,
                        'order_number' => 2,
                    ],
                    [
                        'id' => 'mock-q-3',
                        'question_type' => 'matching',
                        'question_text' => 'Cocokkan kata Pasan dan artinya',
                        'question_data' => [
                            'left_items' => [
                                ['id' => 'L1', 'text' => 'Tabea'],
                                ['id' => 'L2', 'text' => 'Tuama'],
                            ],
                            'right_items' => [
                                ['id' => 'R1', 'text' => 'Bapak'],
                                ['id' => 'R2', 'text' => 'Salam hormat'],
                            ],
                        ],
                        'answer_key' => ['pairs' => ['L1' => 'R2', 'L2' => 'R1']],
                        'explanation' => null,
                        'points' => 10,
                        'order_number' => 3,
                    ],
                    [
                        'id' => 'mock-q-4',
                        'question_type' => 'fill_blank',
                        'question_text' => 'Lengkapi kalimat sapaan berikut',
                        'question_data' => [
                            'template' => '___ tuama!',
                            'choices' => [
                                ['id' => 'A', 'label' => 'Tabea'],
                                ['id' => 'B', 'label' => 'Aya'],
                            ],
                        ],
                        'answer_key' => ['correct_choice' => 'A'],
                        'explanation' => 'Tabea melengkapi sapaan pembuka.',
                        'points' => 10,
                        'order_number' => 4,
                    ],
                ],
            ],
        ],
    ]))->name('lessons.edit');
});

Route::middleware(['auth', 'role:admin'])->prefix('preview')->name('preview.')->group(function () {
```

**Penjelasan Kode — `routes/web.php` (`[SEMENTARA / MOCK]` Panel Admin)**
- **Fungsi & Tujuan:** Menyediakan tiga endpoint mock Inertia (`/admin`, `/admin/units`, `/admin/lessons/{lesson}`) agar seluruh UI Panel Admin Kurikulum dan LessonBuilder dapat langsung diuji secara visual di browser tanpa bergantung pada controller dan database kurikulum.
- **Penjelasan Kode:**
  - Tetap dibungkus `Route::middleware(['auth', 'role:admin'])` agar login sebagai `admin` (`InitialAdminSeeder`) langsung mengarahkan ke `/admin` dan akun `learner` tetap ditolak `403`.
  - Mock `LessonBuilder` memuat satu aktivitas `material` (lengkap dengan kosakata dan contoh kalimat) serta satu aktivitas `exercise` berisi keempat tipe soal (`multiple_choice`, `word_order`, `matching`, `fill_blank`) sehingga komponen `QuestionSummary` dan `QuestionEditor` bisa langsung diuji interaktif di browser.
- **Breakdown Query & Skema/Transaksi:** Tidak ada query ke tabel kurikulum, pelajaran, atau soal; seluruh *props* disuplai dari array PHP statis di memori.

---

### Task 7.2: Halaman Panel Admin (`Dashboard`, `Units`, `LessonBuilder`)

#### Tujuan dan Konsep

Tiga halaman utama Panel Admin Kurikulum berikut dibangun lengkap di sisi frontend terlebih dahulu agar struktur visual, tata letak responsif, akordeon, dan form editor 4 tipe soal dapat langsung ditinjau:

1. **`Admin/Dashboard.jsx` (`/admin`):** Menyajikan ringkasan dua status konten (`Draf` dan `Terbit`), kartu **Aksi Cepat** (`/admin/units` dan `/admin/kamus`), **Ringkasan Aktivitas** (`total_learners`, `completed_lessons`, `published_lessons`), serta daftar maksimal 8 item **Konten Draf Belum Terbit** (`priority_actions`).
2. **`Admin/Units.jsx` (`/admin/units`):** Pusat kendali kurikulum berbentuk akordeon per Bagian (*Unit*) lengkap dengan form inline tambah Bagian, ubah Bagian, tambah Draf Pelajaran, tombol kontekstual `Terbitkan` / `Kembalikan ke Draf`, tombol `Hapus` Bagian/Pelajaran, tautan `Kelola` ke `LessonBuilder`, dan tautan `Kelola Kuis Bagian`.
3. **`Admin/LessonBuilder.jsx` (`/admin/lessons/{lesson}`):** Ruang kerja tunggal untuk menyusun satu pelajaran: Identitas Pelajaran, daftar aktivitas Materi (isi bacaan, catatan, durasi estimasi, kosakata, contoh kalimat) dan Latihan (4 tipe soal lewat `QuestionSummary` & `QuestionEditor`), pengurutan aktivitas `Naik` / `Turun`, form `Tambah Aktivitas Baru`, banner informasi kenaikan versi otomatis (`content_version + 1` saat mengedit pelajaran terbit), serta tombol `Terbitkan Pelajaran` / `Kembalikan ke Draf`.

#### Berkas yang Dibuat atau Diubah

- `resources/js/Pages/Admin/Dashboard.jsx` `[BARU]`
- `resources/js/Pages/Admin/Units.jsx` `[BARU]`
- `resources/js/Pages/Admin/LessonBuilder.jsx` `[BARU]`

#### Langkah dan Kode Lengkap

##### 1. `resources/js/Pages/Admin/Dashboard.jsx` `[BARU]`

Buat berkas `resources/js/Pages/Admin/Dashboard.jsx` dengan isi lengkap berikut:

```jsx
import React from 'react';
import { Head, Link } from '@inertiajs/react';
import {
    Layers,
    BookMarked,
    Eye,
    ArrowRight,
    Pencil,
    Globe,
} from 'lucide-react';
import AppLayout from '../../Layouts/AppLayout';
import StatusBadge from '../../Components/UI/StatusBadge';
import TactileButton from '../../Components/UI/TactileButton';
import EmptyState from '../../Components/UI/EmptyState';

export default function Dashboard({ pipeline_counts, priority_actions, learner_summary }) {
    const pipelineItems = [
        { key: 'draft', label: 'Draf', count: pipeline_counts.draft, tone: 'bg-surface border-border-subtle', Icon: Pencil },
        { key: 'published', label: 'Terbit', count: pipeline_counts.published, tone: 'bg-success-tint border-success', Icon: Globe },
    ];

    return (
        <AppLayout>
            <Head title="Dasbor Admin" />

            <div className="space-y-6">
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h1 className="font-display text-2xl sm:text-[28px] font-bold text-ink">
                            Ringkasan Kurikulum Pasanku
                        </h1>
                        <p className="text-sm text-ink-soft mt-1">
                            Kelola bagian kurikulum, validasi kelengkapan konten secara langsung, dan uji materi di Mode Pratinjau.
                        </p>
                    </div>
                    <TactileButton variant="accent" href="/preview">
                        <Eye className="w-4 h-4" aria-hidden="true" />
                        <span>Buka Mode Pratinjau</span>
                    </TactileButton>
                </div>

                {/* Status Konten 2 kolom */}
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    {pipelineItems.map((item) => {
                        const Icon = item.Icon;
                        return (
                            <div key={item.key} className={`rounded-[16px] border p-4 space-y-1 ${item.tone}`}>
                                <div className="flex items-center justify-between text-ink-soft">
                                    <span className="text-xs font-bold uppercase tracking-wider">{item.label}</span>
                                    <Icon className="w-4 h-4 shrink-0" aria-hidden="true" />
                                </div>
                                <p className="font-display text-3xl font-bold text-ink">{item.count}</p>
                            </div>
                        );
                    })}
                </div>

                {/* Aksi Cepat + Ringkasan Pelajar */}
                <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div className="bg-surface border border-border-subtle rounded-[16px] p-5 space-y-3">
                        <h2 className="font-display text-lg font-bold text-ink">Aksi Cepat</h2>
                        <div className="space-y-2">
                            <Link
                                href="/admin/units"
                                className="flex items-center justify-between min-h-12 px-4 rounded-[12px] bg-surface-soft hover:bg-surface-highlight border border-border-subtle text-sm font-semibold text-ink"
                            >
                                <span className="inline-flex items-center gap-2.5">
                                    <Layers className="w-4 h-4 text-brand" aria-hidden="true" />
                                    Kelola Kurikulum (Bagian, Pelajaran, & Kuis)
                                </span>
                                <ArrowRight className="w-4 h-4 text-ink-soft" aria-hidden="true" />
                            </Link>
                            <Link
                                href="/admin/kamus"
                                className="flex items-center justify-between min-h-12 px-4 rounded-[12px] bg-surface-soft hover:bg-surface-highlight border border-border-subtle text-sm font-semibold text-ink"
                            >
                                <span className="inline-flex items-center gap-2.5">
                                    <BookMarked className="w-4 h-4 text-brand" aria-hidden="true" />
                                    Kelola Kamus Bahasa Pasan
                                </span>
                                <ArrowRight className="w-4 h-4 text-ink-soft" aria-hidden="true" />
                            </Link>
                        </div>
                    </div>

                    <div className="bg-surface border border-border-subtle rounded-[16px] p-5 space-y-3">
                        <h2 className="font-display text-lg font-bold text-ink">Ringkasan Aktivitas</h2>
                        <dl className="grid grid-cols-3 gap-3 pt-1">
                            <div className="p-3 rounded-[12px] bg-surface-soft border border-border-subtle">
                                <dt className="text-xs text-ink-soft">Pelajar</dt>
                                <dd className="font-display text-2xl font-bold text-ink mt-1">
                                    {learner_summary.total_learners}
                                </dd>
                            </div>
                            <div className="p-3 rounded-[12px] bg-surface-soft border border-border-subtle">
                                <dt className="text-xs text-ink-soft">Pelajaran Lulus</dt>
                                <dd className="font-display text-2xl font-bold text-ink mt-1">
                                    {learner_summary.completed_lessons}
                                </dd>
                            </div>
                            <div className="p-3 rounded-[12px] bg-surface-soft border border-border-subtle">
                                <dt className="text-xs text-ink-soft">Pelajaran Terbit</dt>
                                <dd className="font-display text-2xl font-bold text-ink mt-1">
                                    {learner_summary.published_lessons}
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>

                {/* Daftar Draf Siap Diselesaikan */}
                <div className="space-y-3">
                    <h2 className="font-display text-lg font-bold text-ink">Konten Draf Belum Terbit</h2>
                    {priority_actions.length === 0 ? (
                        <EmptyState
                            title="Semua pelajaran dan kuis sudah diterbitkan"
                            description="Buat pelajaran baru di Daftar Bagian atau uji alur belajar melalui Mode Pratinjau."
                            actionLabel="Buka Daftar Bagian"
                            actionHref="/admin/units"
                        />
                    ) : (
                        <div className="bg-surface border border-border-subtle rounded-[16px] divide-y divide-border-subtle">
                            {priority_actions.map((action) => (
                                <div key={action.id} className="p-4 flex flex-wrap items-center justify-between gap-3">
                                    <div>
                                        <p className="text-xs font-semibold text-ink-soft">
                                            {action.unit_title} ({action.type === 'lesson' ? 'Pelajaran' : 'Kuis Bagian'})
                                        </p>
                                        <p className="font-semibold text-ink">{action.title}</p>
                                    </div>
                                    <div className="flex items-center gap-3">
                                        <StatusBadge status={action.status} />
                                        <TactileButton variant="neutral" href={action.href} className="min-h-11 px-4 text-xs">
                                            Buka
                                        </TactileButton>
                                    </div>
                                </div>
                            ))}
                        </div>
                    )}
                </div>
            </div>
        </AppLayout>
    );
}
```

**Penjelasan Kode — `resources/js/Pages/Admin/Dashboard.jsx`**
- **Fungsi & Tujuan:** Antarmuka React untuk Dasbor Admin (`/admin`) yang memvisualisasikan status konten (`Draf` dan `Terbit`), pintasan cepat manajemen kurikulum & kamus, ringkasan aktivitas, serta daftar konten draf belum terbit.
- **Penjelasan Kode:**
  - Merender grid 2 kolom (`pipelineItems`) untuk jumlah `draft` dan `published` lengkap dengan ikon `Pencil` dan `Globe`.
  - Tombol `Buka Mode Pratinjau` sudah disiapkan mengarah ke `/preview` *(mengarah ke placeholder dari Modul 01 sebelum `PreviewController` dibangun di Modul 08)*.
  - Kartu **Aksi Cepat** menyediakan tautan ke `/admin/units` dan `/admin/kamus` *(halaman `/admin/kamus` dibangun penuh pada Modul 08)*.
  - Bagian **Konten Draf Belum Terbit** menampilkan `<EmptyState />` bila semua konten sudah terbit, atau daftar item `draft` dengan `<StatusBadge />` dan tombol `Buka`.
- **Breakdown Query & Skema/Transaksi:** Komponen presentasi Inertia murni; membaca props `pipeline_counts`, `priority_actions`, dan `learner_summary` dari rute mock pada Bagian A maupun `DashboardController::index()` pada Bagian B.

##### 2. `resources/js/Pages/Admin/Units.jsx` `[BARU]`

Buat berkas `resources/js/Pages/Admin/Units.jsx` dengan isi lengkap berikut:

```jsx
import React, { useState } from 'react';
import { Head, router, useForm, usePage } from '@inertiajs/react';
import {
    Plus,
    Globe,
    RotateCcw,
    Pencil,
    AlertCircle,
    Trophy,
    ChevronDown,
    ChevronUp,
    Trash2,
} from 'lucide-react';
import AppLayout from '../../Layouts/AppLayout';
import StatusBadge from '../../Components/UI/StatusBadge';
import TactileButton from '../../Components/UI/TactileButton';

export default function Units({ units }) {
    const { errors } = usePage().props;
    const [showNewUnitForm, setShowNewUnitForm] = useState(false);
    const [activeUnitId, setActiveUnitId] = useState(null);
    const [editingUnitId, setEditingUnitId] = useState(null);
    const [expandedIds, setExpandedIds] = useState(() => (units[0]?.id ? [units[0].id] : []));

    const newUnitForm = useForm({
        title: '',
        description: '',
    });

    const editUnitForm = useForm({
        title: '',
        description: '',
    });

    const newLessonForm = useForm({
        title: '',
        description: '',
        objective: '',
    });

    const toggleExpand = (unitId) => {
        setExpandedIds((prev) =>
            prev.includes(unitId) ? prev.filter((id) => id !== unitId) : [...prev, unitId]
        );
    };

    const handleCreateUnit = (e) => {
        e.preventDefault();
        newUnitForm.post('/admin/units', {
            preserveScroll: true,
            onSuccess: () => {
                newUnitForm.reset();
                setShowNewUnitForm(false);
            },
        });
    };

    const startEditUnit = (unit) => {
        if (editingUnitId === unit.id) {
            setEditingUnitId(null);
            return;
        }
        setActiveUnitId(null);
        editUnitForm.clearErrors();
        editUnitForm.setData({
            title: unit.title,
            description: unit.description || '',
        });
        setEditingUnitId(unit.id);
    };

    const handleUpdateUnit = (e, unitId) => {
        e.preventDefault();
        editUnitForm.put(`/admin/units/${unitId}`, {
            preserveScroll: true,
            onSuccess: () => setEditingUnitId(null),
        });
    };

    const handleCreateLesson = (e, unitId) => {
        e.preventDefault();
        newLessonForm.post(`/admin/units/${unitId}/lessons`, {
            onSuccess: () => {
                newLessonForm.reset();
                setActiveUnitId(null);
            },
        });
    };

    const handleDeleteUnit = (unit) => {
        if (!window.confirm(`Hapus Bagian ${unit.order_number}: "${unit.title}" beserta seluruh pelajaran dan kuis di dalamnya?`)) {
            return;
        }
        router.delete(`/admin/units/${unit.id}`, { preserveScroll: true });
    };

    const handleDeleteLesson = (unitOrder, lesson) => {
        if (!window.confirm(`Hapus Pelajaran ${unitOrder}.${lesson.order_number}: "${lesson.title}"?`)) {
            return;
        }
        router.delete(`/admin/lessons/${lesson.id}`, { preserveScroll: true });
    };

    return (
        <AppLayout>
            <Head title="Kurikulum & Bagian" />

            <div className="space-y-6">
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h1 className="font-display text-2xl sm:text-[28px] font-bold text-ink">
                            Kurikulum & Bagian
                        </h1>
                        <p className="text-sm text-ink-soft mt-1">
                            Kelola seluruh bagian, pelajaran, dan kuis bagian dalam satu tampilan ringkas.
                        </p>
                    </div>
                    <TactileButton
                        variant="brand"
                        onClick={() => setShowNewUnitForm((prev) => !prev)}
                    >
                        <Plus className="w-4 h-4" aria-hidden="true" />
                        <span>Tambah Bagian</span>
                    </TactileButton>
                </div>

                {(errors.unit || errors.lesson || errors.activities || errors.questions) && (
                    <div
                        role="alert"
                        className="p-4 rounded-[16px] bg-brand-tint border border-brand text-sm font-semibold text-brand flex items-center gap-2.5"
                    >
                        <AlertCircle className="w-5 h-5 shrink-0" aria-hidden="true" />
                        <span>{errors.unit || errors.lesson || errors.activities || errors.questions}</span>
                    </div>
                )}

                {showNewUnitForm && (
                    <form
                        onSubmit={handleCreateUnit}
                        className="bg-surface border border-border-subtle rounded-[20px] shadow-focal p-5 space-y-4"
                    >
                        <h2 className="font-display text-lg font-bold text-ink">Tambah Bagian Baru</h2>
                        <div className="space-y-3">
                            <div>
                                <label htmlFor="new_unit_title" className="block text-sm font-semibold text-ink mb-1">
                                    Judul Bagian
                                </label>
                                <input
                                    id="new_unit_title"
                                    type="text"
                                    value={newUnitForm.data.title}
                                    onChange={(e) => newUnitForm.setData('title', e.target.value)}
                                    placeholder="Contoh: Kegiatan di Pasar"
                                    className="w-full h-11 px-3 rounded-[12px] border border-border-control bg-surface text-sm"
                                    required
                                />
                                {newUnitForm.errors.title && (
                                    <p className="mt-1 text-xs text-brand flex items-center gap-1">
                                        <AlertCircle className="w-4 h-4" aria-hidden="true" />
                                        <span>{newUnitForm.errors.title}</span>
                                    </p>
                                )}
                            </div>
                            <div>
                                <label htmlFor="new_unit_desc" className="block text-sm font-semibold text-ink mb-1">
                                    Deskripsi Singkat (opsional)
                                </label>
                                <textarea
                                    id="new_unit_desc"
                                    rows={2}
                                    value={newUnitForm.data.description}
                                    onChange={(e) => newUnitForm.setData('description', e.target.value)}
                                    placeholder="Gambaran materi yang dipelajari pada bagian ini"
                                    className="w-full p-3 rounded-[12px] border border-border-control bg-surface text-sm"
                                />
                            </div>
                        </div>
                        <div className="flex flex-wrap gap-2 justify-end">
                            <TactileButton
                                variant="neutral"
                                onClick={() => {
                                    newUnitForm.reset();
                                    setShowNewUnitForm(false);
                                }}
                            >
                                Batal
                            </TactileButton>
                            <TactileButton type="submit" variant="brand" disabled={newUnitForm.processing}>
                                {newUnitForm.processing ? 'Menyimpan...' : 'Simpan Bagian'}
                            </TactileButton>
                        </div>
                    </form>
                )}

                <div className="space-y-4">
                    {units.map((unit) => {
                        const publishedCount = unit.lessons.filter((l) => l.status === 'published').length;
                        const isExpanded = expandedIds.includes(unit.id);
                        const quizQuestionsCount = unit.quiz?.questions_count ?? 0;

                        return (
                            <section
                                key={unit.id}
                                className="bg-surface border border-border-subtle rounded-[20px] overflow-hidden"
                            >
                                <button
                                    type="button"
                                    aria-expanded={isExpanded}
                                    onClick={() => toggleExpand(unit.id)}
                                    className="w-full tactile-brand px-5 py-4 flex items-center justify-between gap-3 text-left"
                                >
                                    <div className="min-w-0">
                                        <p className="text-xs font-bold uppercase tracking-wider text-white/90">
                                            BAGIAN {unit.order_number} | {publishedCount} / {unit.lessons.length} Pelajaran Terbit | Kuis: {quizQuestionsCount}/15-20 soal
                                        </p>
                                        <h2 className="font-display text-xl font-bold text-white truncate">
                                            {unit.title}
                                        </h2>
                                    </div>
                                    <span className="inline-flex items-center gap-1.5 min-h-11 px-3 rounded-[12px] bg-white/15 text-white text-xs font-bold shrink-0">
                                        <span>{isExpanded ? 'Tutup' : 'Lihat'}</span>
                                        {isExpanded ? (
                                            <ChevronUp className="w-4 h-4" aria-hidden="true" />
                                        ) : (
                                            <ChevronDown className="w-4 h-4" aria-hidden="true" />
                                        )}
                                    </span>
                                </button>

                                {isExpanded && (
                                    <div>
                                        <div className="px-5 py-3.5 bg-surface-soft border-b border-border-subtle flex flex-wrap items-center justify-between gap-3">
                                            <p className="text-xs sm:text-sm text-ink-soft">
                                                {unit.description || 'Belum ada deskripsi untuk bagian ini.'}
                                            </p>
                                            <div className="flex flex-wrap items-center gap-2 shrink-0">
                                                <button
                                                    type="button"
                                                    onClick={() => startEditUnit(unit)}
                                                    className="inline-flex items-center gap-1.5 min-h-11 px-3.5 rounded-[12px] bg-surface border border-border-control text-ink text-xs font-bold hover:bg-surface-highlight"
                                                >
                                                    <Pencil className="w-4 h-4" aria-hidden="true" />
                                                    <span>Edit Bagian</span>
                                                </button>
                                                <button
                                                    type="button"
                                                    onClick={() => {
                                                        setEditingUnitId(null);
                                                        setActiveUnitId(activeUnitId === unit.id ? null : unit.id);
                                                    }}
                                                    className="inline-flex items-center gap-1.5 min-h-11 px-3.5 rounded-[12px] bg-surface border border-border-control text-ink text-xs font-bold hover:bg-surface-highlight"
                                                >
                                                    <Plus className="w-4 h-4" aria-hidden="true" />
                                                    <span>Tambah Pelajaran Draf</span>
                                                </button>
                                                <button
                                                    type="button"
                                                    disabled={units.length <= 1}
                                                    onClick={() => handleDeleteUnit(unit)}
                                                    className="inline-flex items-center gap-1.5 min-h-11 px-3.5 rounded-[12px] bg-brand-tint text-brand text-xs font-bold hover:opacity-90 disabled:opacity-40"
                                                >
                                                    <Trash2 className="w-4 h-4" aria-hidden="true" />
                                                    <span>Hapus Bagian</span>
                                                </button>
                                            </div>
                                        </div>

                                        {editingUnitId === unit.id && (
                                            <form
                                                onSubmit={(e) => handleUpdateUnit(e, unit.id)}
                                                className="p-4 sm:p-5 bg-surface-soft border-b border-border-subtle space-y-3"
                                            >
                                                <h3 className="font-semibold text-sm text-ink">
                                                    Ubah Bagian {unit.order_number}
                                                </h3>
                                                <div>
                                                    <label
                                                        htmlFor={`edit_unit_title_${unit.id}`}
                                                        className="block text-xs font-semibold text-ink mb-1"
                                                    >
                                                        Judul Bagian
                                                    </label>
                                                    <input
                                                        id={`edit_unit_title_${unit.id}`}
                                                        type="text"
                                                        value={editUnitForm.data.title}
                                                        onChange={(e) => editUnitForm.setData('title', e.target.value)}
                                                        placeholder="Judul bagian"
                                                        className="w-full h-11 px-3 rounded-[12px] border border-border-control bg-surface text-sm"
                                                        required
                                                    />
                                                    {editUnitForm.errors.title && (
                                                        <p className="mt-1 text-xs text-brand flex items-center gap-1">
                                                            <AlertCircle className="w-4 h-4" aria-hidden="true" />
                                                            <span>{editUnitForm.errors.title}</span>
                                                        </p>
                                                    )}
                                                </div>
                                                <div>
                                                    <label
                                                        htmlFor={`edit_unit_desc_${unit.id}`}
                                                        className="block text-xs font-semibold text-ink mb-1"
                                                    >
                                                        Deskripsi Singkat (opsional)
                                                    </label>
                                                    <textarea
                                                        id={`edit_unit_desc_${unit.id}`}
                                                        rows={2}
                                                        value={editUnitForm.data.description}
                                                        onChange={(e) => editUnitForm.setData('description', e.target.value)}
                                                        placeholder="Gambaran materi yang dipelajari pada bagian ini"
                                                        className="w-full p-3 rounded-[12px] border border-border-control bg-surface text-sm"
                                                    />
                                                </div>
                                                <div className="flex gap-2 justify-end">
                                                    <TactileButton variant="neutral" onClick={() => setEditingUnitId(null)}>
                                                        Batal
                                                    </TactileButton>
                                                    <TactileButton type="submit" variant="brand" disabled={editUnitForm.processing}>
                                                        {editUnitForm.processing ? 'Menyimpan...' : 'Simpan Perubahan'}
                                                    </TactileButton>
                                                </div>
                                            </form>
                                        )}

                                        {activeUnitId === unit.id && (
                                            <form
                                                onSubmit={(e) => handleCreateLesson(e, unit.id)}
                                                className="p-4 sm:p-5 bg-surface-soft border-b border-border-subtle space-y-3"
                                            >
                                                <h3 className="font-semibold text-sm text-ink">
                                                    Pelajaran Draf Baru di Bagian {unit.order_number}
                                                </h3>
                                                <div>
                                                    <label
                                                        htmlFor={`new_title_${unit.id}`}
                                                        className="block text-xs font-semibold text-ink mb-1"
                                                    >
                                                        Judul Pelajaran
                                                    </label>
                                                    <input
                                                        id={`new_title_${unit.id}`}
                                                        type="text"
                                                        value={newLessonForm.data.title}
                                                        onChange={(e) => newLessonForm.setData('title', e.target.value)}
                                                        placeholder="Judul pelajaran"
                                                        className="w-full h-11 px-3 rounded-[12px] border border-border-control bg-surface text-sm"
                                                        required
                                                    />
                                                    {newLessonForm.errors.title && (
                                                        <p className="mt-1 text-xs text-brand flex items-center gap-1">
                                                            <AlertCircle className="w-4 h-4" aria-hidden="true" />
                                                            <span>{newLessonForm.errors.title}</span>
                                                        </p>
                                                    )}
                                                </div>
                                                <div className="flex gap-2 justify-end">
                                                    <TactileButton variant="neutral" onClick={() => setActiveUnitId(null)}>
                                                        Batal
                                                    </TactileButton>
                                                    <TactileButton type="submit" variant="brand" disabled={newLessonForm.processing}>
                                                        Simpan Draf
                                                    </TactileButton>
                                                </div>
                                            </form>
                                        )}

                                        <div className="divide-y divide-border-subtle">
                                            {unit.lessons.length === 0 ? (
                                                <div className="px-5 py-4 text-sm text-ink-soft">
                                                    Bagian ini belum memiliki pelajaran. Klik Tambah Pelajaran Draf di atas untuk mulai mengisi materi.
                                                </div>
                                            ) : (
                                                unit.lessons.map((lesson) => (
                                                    <div
                                                        key={lesson.id}
                                                        className="px-5 py-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3"
                                                    >
                                                        <div className="space-y-1">
                                                            <div className="flex flex-wrap items-center gap-2">
                                                                <span className="text-xs font-bold text-ink-soft">
                                                                    Pelajaran {unit.order_number}.{lesson.order_number} (v{lesson.content_version})
                                                                </span>
                                                                <StatusBadge status={lesson.status} />
                                                            </div>
                                                            <p className="font-semibold text-ink">{lesson.title}</p>
                                                        </div>

                                                        <div className="flex flex-wrap items-center gap-2">
                                                            <TactileButton
                                                                variant="neutral"
                                                                href={`/admin/lessons/${lesson.id}`}
                                                                className="min-h-11 px-3.5 text-xs"
                                                            >
                                                                <Pencil className="w-3.5 h-3.5" aria-hidden="true" />
                                                                <span>Kelola</span>
                                                            </TactileButton>

                                                            {lesson.status === 'draft' && (
                                                                <TactileButton
                                                                    variant="success"
                                                                    onClick={() => router.post(`/admin/lessons/${lesson.id}/publish`)}
                                                                    className="min-h-11 px-3.5 text-xs"
                                                                >
                                                                    <Globe className="w-3.5 h-3.5" aria-hidden="true" />
                                                                    <span>Terbitkan</span>
                                                                </TactileButton>
                                                            )}

                                                            {lesson.status === 'published' && (
                                                                <TactileButton
                                                                    variant="neutral"
                                                                    onClick={() => router.post(`/admin/lessons/${lesson.id}/unpublish`)}
                                                                    className="min-h-11 px-3.5 text-xs"
                                                                >
                                                                    <RotateCcw className="w-3.5 h-3.5" aria-hidden="true" />
                                                                    <span>Kembalikan ke Draf</span>
                                                                </TactileButton>
                                                            )}

                                                            <button
                                                                type="button"
                                                                onClick={() => handleDeleteLesson(unit.order_number, lesson)}
                                                                aria-label={`Hapus ${lesson.title}`}
                                                                className="inline-flex items-center gap-1 min-h-11 px-3 rounded-[12px] bg-brand-tint text-brand text-xs font-bold hover:opacity-90 disabled:opacity-40"
                                                            >
                                                                <Trash2 className="w-3.5 h-3.5" aria-hidden="true" />
                                                                <span>Hapus</span>
                                                            </button>
                                                        </div>
                                                    </div>
                                                ))
                                            )}

                                            {unit.quiz && (
                                                <div className="px-5 py-3.5 bg-surface-soft flex flex-wrap items-center justify-between gap-3">
                                                    <div className="flex flex-wrap items-center gap-2">
                                                        <Trophy className="w-4 h-4 text-accent-lip" aria-hidden="true" />
                                                        <span className="text-sm font-bold text-ink">{unit.quiz.title}</span>
                                                        <StatusBadge status={unit.quiz.status} />
                                                        <span className="text-xs font-semibold text-ink-soft">
                                                            ({quizQuestionsCount} / 15-20 soal)
                                                        </span>
                                                    </div>
                                                    <TactileButton
                                                        variant="neutral"
                                                        href={`/admin/quizzes?unit_id=${unit.id}`}
                                                        className="min-h-11 px-3.5 text-xs"
                                                    >
                                                        Kelola Kuis Bagian
                                                    </TactileButton>
                                                </div>
                                            )}
                                        </div>
                                    </div>
                                )}
                            </section>
                        );
                    })}
                </div>
            </div>
        </AppLayout>
    );
}
```

**Penjelasan Kode — `resources/js/Pages/Admin/Units.jsx`**
- **Fungsi & Tujuan:** Antarmuka akordeon untuk mengelola seluruh Bagian kurikulum, daftar Pelajaran di dalam tiap Bagian, penerbitan langsung atau penarikan ke draf, dan tautan ke pengelola Kuis Bagian.
- **Penjelasan Kode:**
  - `expandedIds`: Menyimpan daftar ID Bagian yang sedang terbuka (default hanya Bagian pertama agar halaman tetap ringkas).
  - Menyediakan form inline untuk menambah Bagian (`newUnitForm`), mengubah judul/deskripsi Bagian (`editUnitForm`), dan menambah Pelajaran draf (`newLessonForm`), serta kotak peringatan `role="alert"` untuk `errors.unit || errors.lesson || errors.activities || errors.questions` (termasuk pesan validasi kelengkapan saat tombol `Terbitkan` diklik).
  - Setiap baris pelajaran menampilkan nomor pelajaran + versi (`v1`, `v2`, dst.), `<StatusBadge />`, tombol `Kelola` (`/admin/lessons/{id}`), tombol kontekstual `Terbitkan` (`POST /admin/lessons/{lesson}/publish` saat status `draft`) atau `Kembalikan ke Draf` (`POST /admin/lessons/{lesson}/unpublish` saat status `published`), serta tombol `Hapus`.
  - Baris footer akordeon menampilkan ringkasan Kuis Bagian (`questions_count / 15-20 soal`) beserta tombol menuju `/admin/quizzes?unit_id={id}` *(halaman `/admin/quizzes` akan dibangun di Modul 08)*.
- **Breakdown Query & Skema/Transaksi:** Komponen Inertia murni; mengirim mutasi `POST`, `PUT`, dan `DELETE` ke rute `admin.units.*` dan `admin.lessons.*` lewat `useForm` maupun `router`.

##### 3. `resources/js/Pages/Admin/LessonBuilder.jsx` `[BARU]`

Buat berkas `resources/js/Pages/Admin/LessonBuilder.jsx` dengan isi lengkap berikut:

```jsx
import React, { useState } from 'react';
import { Head, Link, router, useForm, usePage } from '@inertiajs/react';
import {
    ArrowUp,
    ArrowDown,
    ArrowLeft,
    Plus,
    Trash2,
    Globe,
    RotateCcw,
    BookOpen,
    HelpCircle,
    AlertCircle,
} from 'lucide-react';
import AppLayout from '../../Layouts/AppLayout';
import StatusBadge from '../../Components/UI/StatusBadge';
import TactileButton from '../../Components/UI/TactileButton';
import EmptyState from '../../Components/UI/EmptyState';
import QuestionSummary, { questionTypeLabel } from '../../Components/UI/QuestionSummary';
import QuestionEditor from '../../Components/Admin/QuestionEditor';

function MaterialEditor({ activity, disabled }) {
    const initial = activity.material || {};
    const form = useForm({
        title: activity.title || '',
        instruction: activity.instruction || '',
        content: initial.content || '',
        explanation: initial.explanation || '',
        estimated_duration: initial.estimated_duration ?? 60,
        vocabularies: (initial.vocabularies || []).map((v) => ({
            pasan_word: v.pasan_word || '',
            indonesian_meaning: v.indonesian_meaning || '',
            category: v.category || '',
            source_note: v.source_note || '',
        })),
        examples: (initial.examples || []).map((ex) => ({
            pasan_text: ex.pasan_text || '',
            indonesian_translation: ex.indonesian_translation || '',
        })),
    });

    const materialErrors = Object.entries(form.errors).filter(([, msg]) => Boolean(msg));

    const handleSave = (e) => {
        e.preventDefault();
        form.put(`/admin/activities/${activity.id}/material`);
    };

    return (
        <form onSubmit={handleSave} className="space-y-4 pt-3 border-t border-border-subtle">
            {materialErrors.length > 0 && (
                <div role="alert" className="p-3 rounded-[12px] bg-brand-tint border border-brand text-xs font-semibold text-brand space-y-1">
                    {materialErrors.map(([key, msg]) => (
                        <div key={key} className="flex items-start gap-2">
                            <AlertCircle className="w-4 h-4 shrink-0 mt-0.5" aria-hidden="true" />
                            <span>{msg}</span>
                        </div>
                    ))}
                </div>
            )}

            <div className="grid grid-cols-1 sm:grid-cols-4 gap-3">
                <div className="sm:col-span-3">
                    <label htmlFor={`mat_title_${activity.id}`} className="block text-sm font-semibold text-ink mb-1">
                        Judul Aktivitas Materi
                    </label>
                    <input
                        id={`mat_title_${activity.id}`}
                        type="text"
                        value={form.data.title}
                        disabled={disabled}
                        onChange={(e) => form.setData('title', e.target.value)}
                        className="w-full h-11 px-3 rounded-[12px] border border-border-control bg-surface text-sm"
                        required
                    />
                </div>
                <div>
                    <label htmlFor={`dur_${activity.id}`} className="block text-sm font-semibold text-ink mb-1">
                        Estimasi (detik)
                    </label>
                    <input
                        id={`dur_${activity.id}`}
                        type="number"
                        min={10}
                        value={form.data.estimated_duration}
                        disabled={disabled}
                        onChange={(e) => form.setData('estimated_duration', Number(e.target.value) || 60)}
                        className="w-full h-11 px-3 rounded-[12px] border border-border-control bg-surface text-sm"
                    />
                </div>
            </div>

            <div>
                <label htmlFor={`inst_${activity.id}`} className="block text-sm font-semibold text-ink mb-1">
                    Instruksi Belajar (opsional)
                </label>
                <input
                    id={`inst_${activity.id}`}
                    type="text"
                    value={form.data.instruction}
                    disabled={disabled}
                    onChange={(e) => form.setData('instruction', e.target.value)}
                    placeholder="Arahan singkat sebelum Pelajar membaca materi"
                    className="w-full h-11 px-3 rounded-[12px] border border-border-control bg-surface text-sm"
                />
            </div>

            <div>
                <label htmlFor={`content_${activity.id}`} className="block text-sm font-semibold text-ink mb-1">
                    Isi Materi Singkat
                </label>
                <textarea
                    id={`content_${activity.id}`}
                    rows={3}
                    value={form.data.content}
                    disabled={disabled}
                    onChange={(e) => form.setData('content', e.target.value)}
                    placeholder="Tuliskan penjelasan materi singkat Bahasa Pasan"
                    className="w-full p-3 rounded-[12px] border border-border-control bg-surface text-sm"
                    required
                />
            </div>

            <div>
                <label htmlFor={`exp_${activity.id}`} className="block text-sm font-semibold text-ink mb-1">
                    Kotak Catatan (opsional)
                </label>
                <input
                    id={`exp_${activity.id}`}
                    type="text"
                    value={form.data.explanation}
                    disabled={disabled}
                    onChange={(e) => form.setData('explanation', e.target.value)}
                    placeholder="Catatan penggunaan atau konteks budaya"
                    className="w-full h-11 px-3 rounded-[12px] border border-border-control bg-surface text-sm"
                />
            </div>

            {/* Kosakata */}
            <div className="space-y-2">
                <div className="flex items-center justify-between">
                    <span className="text-sm font-semibold text-ink">Daftar Kosakata</span>
                    <button
                        type="button"
                        disabled={disabled}
                        onClick={() =>
                            form.setData('vocabularies', [
                                ...form.data.vocabularies,
                                { pasan_word: '', indonesian_meaning: '', category: '', source_note: '' },
                            ])
                        }
                        className="inline-flex items-center gap-1 min-h-11 px-3 rounded-[12px] border border-border-control bg-surface text-xs font-bold"
                    >
                        <Plus className="w-4 h-4" aria-hidden="true" />
                        Tambah Kosakata
                    </button>
                </div>
                {form.data.vocabularies.map((v, idx) => (
                    <div key={idx} className="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
                        <input
                            type="text"
                            value={v.pasan_word}
                            disabled={disabled}
                            onChange={(e) => {
                                const next = [...form.data.vocabularies];
                                next[idx] = { ...v, pasan_word: e.target.value };
                                form.setData('vocabularies', next);
                            }}
                            placeholder="Kata Bahasa Pasan"
                            className="sm:col-span-3 h-11 px-3 rounded-[10px] border border-border-control bg-surface text-sm"
                            required
                        />
                        <input
                            type="text"
                            value={v.indonesian_meaning}
                            disabled={disabled}
                            onChange={(e) => {
                                const next = [...form.data.vocabularies];
                                next[idx] = { ...v, indonesian_meaning: e.target.value };
                                form.setData('vocabularies', next);
                            }}
                            placeholder="Arti Bahasa Indonesia"
                            className="sm:col-span-4 h-11 px-3 rounded-[10px] border border-border-control bg-surface text-sm"
                            required
                        />
                        <input
                            type="text"
                            value={v.category || ''}
                            disabled={disabled}
                            onChange={(e) => {
                                const next = [...form.data.vocabularies];
                                next[idx] = { ...v, category: e.target.value };
                                form.setData('vocabularies', next);
                            }}
                            placeholder="Kategori"
                            className="sm:col-span-2 h-11 px-3 rounded-[10px] border border-border-control bg-surface text-sm"
                        />
                        <input
                            type="text"
                            value={v.source_note || ''}
                            disabled={disabled}
                            onChange={(e) => {
                                const next = [...form.data.vocabularies];
                                next[idx] = { ...v, source_note: e.target.value };
                                form.setData('vocabularies', next);
                            }}
                            placeholder="Catatan sumber (opsional)"
                            className="sm:col-span-2 h-11 px-3 rounded-[10px] border border-border-control bg-surface text-sm"
                        />
                        <button
                            type="button"
                            disabled={disabled}
                            onClick={() => form.setData('vocabularies', form.data.vocabularies.filter((_, i) => i !== idx))}
                            aria-label="Hapus kosakata"
                            className="sm:col-span-1 min-h-11 flex items-center justify-center text-brand"
                        >
                            <Trash2 className="w-4 h-4" aria-hidden="true" />
                        </button>
                    </div>
                ))}
            </div>

            {/* Contoh Kalimat */}
            <div className="space-y-2">
                <div className="flex items-center justify-between">
                    <span className="text-sm font-semibold text-ink">Contoh Kalimat</span>
                    <button
                        type="button"
                        disabled={disabled}
                        onClick={() =>
                            form.setData('examples', [...form.data.examples, { pasan_text: '', indonesian_translation: '' }])
                        }
                        className="inline-flex items-center gap-1 min-h-11 px-3 rounded-[12px] border border-border-control bg-surface text-xs font-bold"
                    >
                        <Plus className="w-4 h-4" aria-hidden="true" />
                        Tambah Contoh
                    </button>
                </div>
                {form.data.examples.map((ex, idx) => (
                    <div key={idx} className="grid grid-cols-1 sm:grid-cols-11 gap-2 items-center">
                        <input
                            type="text"
                            value={ex.pasan_text}
                            disabled={disabled}
                            onChange={(e) => {
                                const next = [...form.data.examples];
                                next[idx] = { ...ex, pasan_text: e.target.value };
                                form.setData('examples', next);
                            }}
                            placeholder="Kalimat Bahasa Pasan"
                            className="sm:col-span-5 h-11 px-3 rounded-[10px] border border-border-control bg-surface text-sm"
                            required
                        />
                        <input
                            type="text"
                            value={ex.indonesian_translation}
                            disabled={disabled}
                            onChange={(e) => {
                                const next = [...form.data.examples];
                                next[idx] = { ...ex, indonesian_translation: e.target.value };
                                form.setData('examples', next);
                            }}
                            placeholder="Terjemahan Bahasa Indonesia"
                            className="sm:col-span-5 h-11 px-3 rounded-[10px] border border-border-control bg-surface text-sm"
                            required
                        />
                        <button
                            type="button"
                            disabled={disabled}
                            onClick={() => form.setData('examples', form.data.examples.filter((_, i) => i !== idx))}
                            aria-label="Hapus contoh kalimat"
                            className="sm:col-span-1 min-h-11 flex items-center justify-center text-brand"
                        >
                            <Trash2 className="w-4 h-4" aria-hidden="true" />
                        </button>
                    </div>
                ))}
            </div>

            <div className="flex justify-end">
                <TactileButton type="submit" variant="brand" disabled={disabled || form.processing}>
                    {form.processing ? 'Menyimpan...' : 'Simpan Materi'}
                </TactileButton>
            </div>
        </form>
    );
}

function AddActivityForm({ lessonId, disabled, form }) {
    return (
        <form
            onSubmit={(e) => {
                e.preventDefault();
                form.post(`/admin/lessons/${lessonId}/activities`, {
                    preserveScroll: true,
                    onSuccess: () => form.reset('title', 'instruction'),
                });
            }}
            className="bg-surface border border-border-subtle rounded-[16px] p-5 space-y-3"
        >
            <h3 className="font-display text-lg font-bold text-ink">Tambah Aktivitas Baru</h3>
            <div className="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label htmlFor="act_type" className="block text-xs font-semibold text-ink mb-1">
                        Jenis Aktivitas
                    </label>
                    <select
                        id="act_type"
                        value={form.data.activity_type}
                        disabled={disabled}
                        onChange={(e) => form.setData('activity_type', e.target.value)}
                        className="w-full h-11 px-3 rounded-[12px] border border-border-control bg-surface text-sm"
                    >
                        <option value="material">Materi Singkat</option>
                        <option value="exercise">Latihan Interaktif</option>
                    </select>
                </div>
                <div className="sm:col-span-2">
                    <label htmlFor="act_title" className="block text-xs font-semibold text-ink mb-1">
                        Judul Aktivitas
                    </label>
                    <input
                        id="act_title"
                        type="text"
                        value={form.data.title}
                        disabled={disabled}
                        onChange={(e) => form.setData('title', e.target.value)}
                        placeholder="Contoh: Pengenalan Sapaan Pagi"
                        className="w-full h-11 px-3 rounded-[12px] border border-border-control bg-surface text-sm"
                        required
                    />
                </div>
            </div>
            <div className="flex justify-end">
                <TactileButton type="submit" variant="brand" disabled={disabled || form.processing}>
                    <Plus className="w-4 h-4" aria-hidden="true" />
                    <span>{form.processing ? 'Menambahkan...' : 'Tambah Aktivitas'}</span>
                </TactileButton>
            </div>
        </form>
    );
}

export default function LessonBuilder({ lesson, activities }) {
    const { errors } = usePage().props;
    const [addingQuestionFor, setAddingQuestionFor] = useState(null);
    const [editingQuestion, setEditingQuestion] = useState(null);

    const metaForm = useForm({
        title: lesson.title,
        description: lesson.description || '',
        objective: lesson.objective || '',
    });

    const newActivityForm = useForm({
        activity_type: 'material',
        title: '',
        instruction: '',
    });

    const moveActivity = (index, direction) => {
        const targetIndex = index + direction;
        if (targetIndex < 0 || targetIndex >= activities.length) return;
        const reordered = [...activities];
        const [moved] = reordered.splice(index, 1);
        reordered.splice(targetIndex, 0, moved);
        router.patch(`/admin/lessons/${lesson.id}/activities/reorder`, {
            ordered_ids: reordered.map((a) => a.id),
        });
    };

    return (
        <AppLayout>
            <Head title={`Kelola Pelajaran: ${lesson.title}`} />

            <div className="space-y-6">
                <Link
                    href="/admin/units"
                    className="inline-flex items-center gap-1.5 min-h-11 text-sm font-bold text-ink-soft hover:text-ink"
                >
                    <ArrowLeft className="w-4 h-4" aria-hidden="true" />
                    <span>Kembali ke Daftar Bagian & Pelajaran</span>
                </Link>

                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <p className="text-xs font-bold uppercase tracking-wider text-ink-soft">
                            Bagian {lesson.unit_order}: {lesson.unit_title} / Pelajaran {lesson.unit_order}.{lesson.order_number} (v{lesson.content_version})
                        </p>
                        <div className="flex flex-wrap items-center gap-2.5 mt-1">
                            <h1 className="font-display text-2xl font-bold text-ink">{lesson.title}</h1>
                            <StatusBadge status={lesson.status} />
                        </div>
                    </div>

                    <div className="flex flex-wrap items-center gap-2">
                        {lesson.status === 'draft' && (
                            <TactileButton
                                variant="success"
                                onClick={() => router.post(`/admin/lessons/${lesson.id}/publish`)}
                            >
                                <Globe className="w-4 h-4" aria-hidden="true" />
                                <span>Terbitkan Pelajaran</span>
                            </TactileButton>
                        )}
                        {lesson.status === 'published' && (
                            <TactileButton
                                variant="neutral"
                                onClick={() => router.post(`/admin/lessons/${lesson.id}/unpublish`)}
                            >
                                <RotateCcw className="w-4 h-4" aria-hidden="true" />
                                <span>Kembalikan ke Draf</span>
                            </TactileButton>
                        )}
                    </div>
                </div>

                {(errors.activities || errors.questions || errors.status) && (
                    <div role="alert" className="bg-brand-tint border border-brand rounded-[16px] p-4 flex items-start gap-2.5 text-sm font-semibold text-brand">
                        <AlertCircle className="w-5 h-5 shrink-0 mt-0.5" aria-hidden="true" />
                        <span>{errors.activities || errors.questions || errors.status}</span>
                    </div>
                )}

                {lesson.status === 'published' && (
                    <div className="bg-surface-soft border border-border-control rounded-[16px] p-4 text-sm text-ink-soft">
                        Catatan: mengubah pelajaran berstatus Terbit akan menaikkan versi konten otomatis dan mengembalikan status ke Draf hingga diterbitkan ulang.
                    </div>
                )}

                <div className="space-y-6">
                        <form
                            onSubmit={(e) => {
                                e.preventDefault();
                                metaForm.put(`/admin/lessons/${lesson.id}`);
                            }}
                            className="bg-surface border border-border-subtle rounded-[16px] p-5 space-y-4"
                        >
                            <h2 className="font-display text-lg font-bold text-ink">Identitas Pelajaran</h2>
                            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label htmlFor="lesson_title" className="block text-sm font-semibold text-ink mb-1">
                                        Judul Pelajaran
                                    </label>
                                    <input
                                        id="lesson_title"
                                        type="text"
                                        value={metaForm.data.title}
                                        onChange={(e) => metaForm.setData('title', e.target.value)}
                                        className="w-full h-11 px-3 rounded-[12px] border border-border-control text-sm"
                                        required
                                    />
                                </div>
                                <div>
                                    <label htmlFor="lesson_objective" className="block text-sm font-semibold text-ink mb-1">
                                        Tujuan Belajar
                                    </label>
                                    <input
                                        id="lesson_objective"
                                        type="text"
                                        value={metaForm.data.objective}
                                        onChange={(e) => metaForm.setData('objective', e.target.value)}
                                        className="w-full h-11 px-3 rounded-[12px] border border-border-control text-sm"
                                    />
                                </div>
                            </div>
                            <div>
                                <label htmlFor="lesson_desc" className="block text-sm font-semibold text-ink mb-1">
                                    Deskripsi Singkat
                                </label>
                                <textarea
                                    id="lesson_desc"
                                    rows={2}
                                    value={metaForm.data.description}
                                    onChange={(e) => metaForm.setData('description', e.target.value)}
                                    className="w-full p-3 rounded-[12px] border border-border-control text-sm"
                                />
                            </div>
                            <div className="flex justify-end">
                                <TactileButton type="submit" variant="brand" disabled={metaForm.processing}>
                                    Simpan Identitas
                                </TactileButton>
                            </div>
                        </form>

                        {activities.length === 0 ? (
                            <EmptyState
                                title="Pelajaran belum memiliki aktivitas"
                                description="Gunakan formulir Tambah Aktivitas Baru di bawah untuk menambahkan Materi Singkat atau Latihan Interaktif."
                            />
                        ) : (
                            activities.map((activity, idx) => (
                                <section
                                    key={activity.id}
                                    id={`activity-${activity.id}`}
                                    className="bg-surface border border-border-subtle rounded-[16px] p-5 space-y-4"
                                >
                                    <div className="flex flex-wrap items-center justify-between gap-2">
                                        <div className="flex items-center gap-2.5">
                                            {activity.activity_type === 'material' ? (
                                                <BookOpen className="w-5 h-5 text-brand" aria-hidden="true" />
                                            ) : (
                                                <HelpCircle className="w-5 h-5 text-accent-lip" aria-hidden="true" />
                                            )}
                                            <div>
                                                <span className="text-xs font-bold uppercase text-ink-soft">
                                                    Aktivitas {activity.order_number}: {activity.activity_type === 'material' ? 'Materi' : 'Latihan'}
                                                </span>
                                                <h3 className="font-display text-lg font-bold text-ink">{activity.title}</h3>
                                            </div>
                                        </div>
                                        <div className="flex flex-wrap items-center gap-2">
                                            <button
                                                type="button"
                                                disabled={idx === 0}
                                                onClick={() => moveActivity(idx, -1)}
                                                aria-label={`Naikkan ${activity.title}`}
                                                className="inline-flex items-center gap-1 min-h-11 px-3 rounded-[12px] border border-border-control bg-surface text-xs font-bold text-ink disabled:opacity-40"
                                            >
                                                <ArrowUp className="w-4 h-4" aria-hidden="true" />
                                                <span>Naik</span>
                                            </button>
                                            <button
                                                type="button"
                                                disabled={idx === activities.length - 1}
                                                onClick={() => moveActivity(idx, 1)}
                                                aria-label={`Turunkan ${activity.title}`}
                                                className="inline-flex items-center gap-1 min-h-11 px-3 rounded-[12px] border border-border-control bg-surface text-xs font-bold text-ink disabled:opacity-40"
                                            >
                                                <ArrowDown className="w-4 h-4" aria-hidden="true" />
                                                <span>Turun</span>
                                            </button>
                                            <button
                                                type="button"
                                                disabled={false}
                                                onClick={() => router.delete(`/admin/activities/${activity.id}`)}
                                                className="inline-flex items-center gap-1 min-h-11 px-3 rounded-[12px] text-xs font-bold text-brand hover:bg-brand-tint disabled:opacity-40"
                                            >
                                                <Trash2 className="w-4 h-4" aria-hidden="true" />
                                                <span>Hapus Aktivitas</span>
                                            </button>
                                        </div>
                                    </div>

                                    {activity.activity_type === 'material' ? (
                                        <MaterialEditor activity={activity} disabled={false} />
                                    ) : (
                                        <div className="space-y-3 pt-3 border-t border-border-subtle">
                                            {activity.questions.map((q) => (
                                                <div key={q.id} className="p-4 rounded-[12px] bg-surface-soft border border-border-subtle space-y-3">
                                                    <div className="flex flex-wrap items-center justify-between gap-2">
                                                        <span className="text-xs font-bold text-ink-soft">
                                                            Soal #{q.order_number} | {questionTypeLabel(q.question_type)} | {q.points} poin
                                                        </span>
                                                        <div className="flex gap-2">
                                                            <button
                                                                type="button"
                                                                onClick={() => setEditingQuestion(editingQuestion?.id === q.id ? null : q)}
                                                                className="min-h-11 px-3 rounded-[10px] border border-border-control bg-surface text-xs font-bold text-ink"
                                                            >
                                                                Ubah
                                                            </button>
                                                            <button
                                                                type="button"
                                                                onClick={() => router.delete(`/admin/lesson-questions/${q.id}`)}
                                                                className="min-h-11 px-3 rounded-[10px] bg-brand-tint text-xs font-bold text-brand"
                                                            >
                                                                Hapus
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <p className="font-semibold text-ink text-sm">{q.question_text}</p>
                                                    <QuestionSummary question={q} />

                                                    {editingQuestion?.id === q.id && (
                                                        <QuestionEditor
                                                            initialQuestion={q}
                                                            errors={errors}
                                                            onCancel={() => setEditingQuestion(null)}
                                                            onSubmit={(payload) => {
                                                                router.put(`/admin/lesson-questions/${q.id}`, payload, {
                                                                    onSuccess: () => setEditingQuestion(null),
                                                                });
                                                            }}
                                                        />
                                                    )}
                                                </div>
                                            ))}

                                            {addingQuestionFor === activity.id ? (
                                                <QuestionEditor
                                                    errors={errors}
                                                    onCancel={() => setAddingQuestionFor(null)}
                                                    onSubmit={(payload) => {
                                                        router.post(`/admin/activities/${activity.id}/questions`, payload, {
                                                            onSuccess: () => setAddingQuestionFor(null),
                                                        });
                                                    }}
                                                />
                                            ) : (
                                                <TactileButton
                                                    variant="neutral"
                                                    onClick={() => setAddingQuestionFor(activity.id)}
                                                >
                                                    <Plus className="w-4 h-4" aria-hidden="true" />
                                                    <span>Tambah Soal Latihan</span>
                                                </TactileButton>
                                            )}
                                        </div>
                                    )}
                                </section>
                            ))
                        )}

                        <AddActivityForm
                            lessonId={lesson.id}
                            disabled={false}
                            form={newActivityForm}
                        />
                    </div>
            </div>
        </AppLayout>
    );
}
```

**Penjelasan Kode — `resources/js/Pages/Admin/LessonBuilder.jsx`**
- **Fungsi & Tujuan:** Antarmuka penyusunan pelajaran terpadu yang memusatkan pengeditan metadata, manajemen urutan aktivitas, penyuntingan materi + kosakata + contoh kalimat, pengelolaan 4 tipe soal latihan, serta penerbitan langsung dalam satu halaman.
- **Penjelasan Kode:**
  - `MaterialEditor`: Komponen lokal untuk aktivitas `material` yang mengelola `title`, `instruction`, `estimated_duration`, `content`, `explanation`, array dinamis `vocabularies` (termasuk `source_note`), dan array dinamis `examples` via `useForm` lalu mengirim `PUT /admin/activities/{id}/material`.
  - `AddActivityForm`: Menambahkan aktivitas `material` atau `exercise` baru pada urutan terakhir.
  - `LessonBuilder`: Menampilkan kotak peringatan galat (`errors.activities || errors.questions || errors.status`) ketika penerbitan ditolak, catatan kenaikan versi otomatis saat berstatus `published`, tombol kontekstual `Terbitkan Pelajaran` / `Kembalikan ke Draf`, tombol `Naik`/`Turun` (`moveActivity`), serta integrasi `<QuestionSummary />` dan `<QuestionEditor />` untuk tiap soal latihan.
- **Breakdown Query & Skema/Transaksi:** Komponen Inertia murni; membaca props `lesson` dan `activities` dari rute mock (Bagian A) atau `LessonBuilderController::edit()` (Bagian B) serta memicu request ke rute `admin.lessons.*`, `admin.activities.*`, dan `admin.lesson-questions.*`.

---

### Task 7.3: Navigasi Admin (`AppLayout.jsx`) & Komponen Pendukung

#### Tujuan dan Konsep

Sebelum halaman Panel Admin dapat dirender di browser, antarmuka Admin membutuhkan lima komponen fondasi berikut:

1. **Ringkasan & Editor Soal (`QuestionSummary.jsx` & `QuestionEditor.jsx`):** `QuestionSummary.jsx` merender ringkasan soal beserta kunci jawaban secara aman khusus di sisi Admin, sedangkan `QuestionEditor.jsx` menyediakan formulir dinamis untuk keempat tipe soal terstruktur (`multiple_choice`, `word_order`, `matching`, `fill_blank`).
2. **Komponen Status & Navigasi Admin (`PageSkeleton.jsx`, `ErrorState.jsx`, & `AppLayout.jsx`):** Menyediakan komponen *loading skeleton* dan kotak galat standar PASANKU, serta menambahkan konfigurasi menu `role === 'admin'` pada `AppLayout.jsx` (`Ringkasan`, `Kurikulum`, `Kamus`, dan tombol `Keluar` di header mobile). *(Tautan dan banner **Mode Pratinjau** `/preview` ditambahkan pada Modul 08 bersama `PreviewController`.)*

#### Berkas yang Dibuat atau Diubah

- `resources/js/Components/UI/QuestionSummary.jsx` `[BARU]`
- `resources/js/Components/Admin/QuestionEditor.jsx` `[BARU]`
- `resources/js/Components/UI/PageSkeleton.jsx` `[BARU]`
- `resources/js/Components/UI/ErrorState.jsx` `[BARU]`
- `resources/js/Layouts/AppLayout.jsx` `[UBAH]`

#### Langkah dan Kode Lengkap

##### 1. `resources/js/Layouts/AppLayout.jsx` `[UBAH]`

Perbarui `resources/js/Layouts/AppLayout.jsx` dengan menambahkan ikon Admin (`LayoutDashboard`, `Layers`) dan cabang `role === 'admin'` di `getNavConfig(role)` *(tautan Mode Pratinjau `/preview` beserta ikon `Eye` dan banner `isPreview` ditambahkan pada Modul 08 bersama `PreviewController`)*:

```jsx
import {
    BookOpen,
    BookMarked,
    User,
    // + TAMBAHKAN dua ikon navigasi Panel Admin
    LayoutDashboard,
    Layers,
    LogOut,
    CheckCircle2,
    AlertCircle,
    Sparkles,
} from 'lucide-react';

function getNavConfig(role) {
    // + TAMBAHKAN konfigurasi menu mobile & sidebar khusus Admin (tautan Mode Pratinjau ditambahkan di Modul 08)
    if (role === 'admin') {
        return {
            sectionLabel: 'PANEL ADMIN',
            mobileTabs: [
                { label: 'Ringkasan', href: '/admin', match: '/admin', exact: true, Icon: LayoutDashboard },
                { label: 'Kurikulum', href: '/admin/units', matches: ['/admin/units', '/admin/lessons', '/admin/quizzes'], Icon: Layers },
                { label: 'Kamus', href: '/admin/kamus', match: '/admin/kamus', Icon: BookMarked },
            ],
            sidebarItems: [
                { label: 'Ringkasan', href: '/admin', match: '/admin', exact: true, Icon: LayoutDashboard },
                { label: 'Kurikulum', href: '/admin/units', matches: ['/admin/units', '/admin/lessons', '/admin/quizzes'], Icon: Layers },
                { label: 'Kamus', href: '/admin/kamus', match: '/admin/kamus', Icon: BookMarked },
            ],
        };
    }

    return {
        sectionLabel: 'BELAJAR PASAN',
```

**Penjelasan Kode — `resources/js/Layouts/AppLayout.jsx` (Ikon & Menu Admin di `getNavConfig`)**
- **Fungsi & Tujuan:** Menambahkan ikon navigasi Admin (`LayoutDashboard`, `Layers`) dan cabang konfigurasi menu `role === 'admin'` pada `getNavConfig(role)`.
- **Penjelasan Kode:** Mendefinisikan 3 tab bawah mobile dan 3 tautan sidebar desktop (`Ringkasan`, `Kurikulum`, `Kamus`). Properti `matches: ['/admin/units', '/admin/lessons', '/admin/quizzes']` menjaga tab `Kurikulum` tetap aktif saat Admin menyunting pelajaran atau kuis. Menu `Mode Pratinjau` (`/preview`) beserta ikon `Eye` dan banner `isPreview` ditambahkan di **Modul 08** saat Mode Pratinjau dibangun.
- **Breakdown Query & Skema/Transaksi:** Konfigurasi navigasi sisi klien murni; tidak ada query database.

Lalu pada bagian `<header>` mobile di file yang sama (`resources/js/Layouts/AppLayout.jsx`), tambahkan tombol `Keluar` khusus Admin di sebelah kanan badge XP Learner:

```jsx
                    <div className="flex items-center gap-2">
                        {role === 'learner' && (
                            <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-[8px] bg-accent text-ink text-xs font-bold">
                                <Sparkles className="w-3.5 h-3.5" aria-hidden="true" />
                                {user?.total_xp ?? 0} XP
                            </span>
                        )}
                        {/* + TAMBAHKAN tombol keluar mobile untuk peran admin */}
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
```

**Penjelasan Kode — `resources/js/Layouts/AppLayout.jsx` (Tombol Keluar Mobile Admin)**
- **Fungsi & Tujuan:** Menyediakan tombol keluar di bilah atas mobile bagi pengguna berstatus `admin` karena sidebar desktop tersembunyi di layar kecil.
- **Penjelasan Kode:** Ketika `role === 'admin'`, tombol `Keluar` merender ikon `LogOut` dan memanggil `handleLogout` (`router.post('/logout')`) dengan tinggi sentuh minimum `min-h-11`. *(Tautan `Pratinjau` di bilah atas mobile ditambahkan pada Modul 08.)*
- **Breakdown Query & Skema/Transaksi:** Perubahan antarmuka React murni; membaca `props.auth?.user` dari *shared props* Inertia tanpa query tambahan.
##### 2. `resources/js/Components/Admin/QuestionEditor.jsx` `[BARU]`

Buat berkas `resources/js/Components/Admin/QuestionEditor.jsx` dengan isi lengkap berikut:

```jsx
import React, { useState } from 'react';
import { Plus, Trash2, AlertCircle, RotateCcw, X } from 'lucide-react';
import TactileButton from '../UI/TactileButton';

const QUESTION_TYPES = [
    { value: 'multiple_choice', label: 'Pilihan Ganda (Bahasa Pasan dan Indonesia)' },
    { value: 'word_order', label: 'Susun Kata' },
    { value: 'matching', label: 'Mencocokkan Pasangan' },
    { value: 'fill_blank', label: 'Melengkapi Ungkapan / Kalimat Rumpang' },
];

const OPTION_LETTERS = ['A', 'B', 'C', 'D', 'E', 'F'];

function nextNumericSuffix(items, prefix) {
    const maxNum = items.reduce((max, item) => {
        const match = String(item.id || '').match(new RegExp(`^${prefix}(\\d+)$`));
        const num = match ? Number(match[1]) : 0;
        return Math.max(max, num);
    }, 0);

    return maxNum + 1;
}

function buildInitialState(initialQuestion, unitLessons) {
    const qType = initialQuestion?.question_type || 'multiple_choice';
    const qData = initialQuestion?.question_data || {};
    const aKey = initialQuestion?.answer_key || {};

    return {
        primary_lesson_id: initialQuestion?.primary_lesson_id || unitLessons?.[0]?.id || '',
        question_type: qType,
        question_text: initialQuestion?.question_text || '',
        explanation: initialQuestion?.explanation || '',
        points: initialQuestion?.points ?? 10,
        options: qData.options || [
            { id: 'A', label: '' },
            { id: 'B', label: '' },
            { id: 'C', label: '' },
            { id: 'D', label: '' },
        ],
        correct_option: aKey.correct_option || 'A',
        words: qData.words || [
            { id: 'W1', text: '' },
            { id: 'W2', text: '' },
            { id: 'W3', text: '' },
        ],
        correct_order: aKey.correct_order || [],
        left_items: qData.left_items || [
            { id: 'L1', text: '' },
            { id: 'L2', text: '' },
            { id: 'L3', text: '' },
        ],
        right_items: qData.right_items || [
            { id: 'R1', text: '' },
            { id: 'R2', text: '' },
            { id: 'R3', text: '' },
        ],
        pairs: aKey.pairs || { L1: 'R1', L2: 'R2', L3: 'R3' },
        template: qData.template ?? (initialQuestion ? '___' : ''),
        choices: qData.choices || [
            { id: 'A', label: '' },
            { id: 'B', label: '' },
            { id: 'C', label: '' },
        ],
        correct_choice: aKey.correct_choice || 'A',
    };
}

function collectErrorMessages(errors) {
    if (!errors || typeof errors !== 'object') {
        return [];
    }

    return Object.entries(errors)
        .filter(([key, val]) => Boolean(val) && (
            key === 'question_type' ||
            key === 'question_text' ||
            key === 'points' ||
            key === 'primary_lesson_id' ||
            key.startsWith('question_data') ||
            key.startsWith('answer_key')
        ))
        .map(([, val]) => val);
}

export default function QuestionEditor({
    initialQuestion = null,
    unitLessons = null,
    disabled = false,
    processing = false,
    errors = {},
    onSubmit,
    onCancel = null,
    submitLabel = 'Simpan Soal',
}) {
    const [form, setForm] = useState(() => buildInitialState(initialQuestion, unitLessons));
    const errorMessages = collectErrorMessages(errors);

    const handleSubmit = (e) => {
        e.preventDefault();

        let question_data = {};
        let answer_key = {};

        if (form.question_type === 'multiple_choice') {
            question_data = { options: form.options };
            answer_key = { correct_option: form.correct_option };
        } else if (form.question_type === 'word_order') {
            question_data = { words: form.words };
            answer_key = { correct_order: form.correct_order };
        } else if (form.question_type === 'matching') {
            question_data = {
                left_items: form.left_items,
                right_items: form.right_items,
            };
            answer_key = { pairs: form.pairs };
        } else {
            question_data = {
                template: form.template,
                choices: form.choices,
            };
            answer_key = { correct_choice: form.correct_choice };
        }

        const payload = {
            question_type: form.question_type,
            question_text: form.question_text,
            question_data,
            answer_key,
            explanation: form.explanation,
            points: Number(form.points),
        };

        if (unitLessons) {
            payload.primary_lesson_id = form.primary_lesson_id;
        }

        onSubmit(payload);
    };

    const addOptionItem = (listKey, correctKey) => {
        const current = form[listKey];
        if (current.length >= 6) return;
        const nextLetter = OPTION_LETTERS[current.length];
        setForm({
            ...form,
            [listKey]: [...current, { id: nextLetter, label: '' }],
        });
    };

    const removeOptionItem = (listKey, correctKey, index) => {
        const current = form[listKey];
        if (current.length <= 2) return;
        const removedId = current[index].id;
        const reindexed = current
            .filter((_, i) => i !== index)
            .map((item, idx) => ({ ...item, id: OPTION_LETTERS[idx] }));

        let nextCorrect = form[correctKey];
        if (nextCorrect === removedId || !reindexed.some((item) => item.id === nextCorrect)) {
            nextCorrect = reindexed[0].id;
        } else {
            const oldIndex = current.findIndex((item) => item.id === nextCorrect);
            const mappedIndex = oldIndex > index ? oldIndex - 1 : oldIndex;
            nextCorrect = reindexed[mappedIndex]?.id || reindexed[0].id;
        }

        setForm({
            ...form,
            [listKey]: reindexed,
            [correctKey]: nextCorrect,
        });
    };

    const addMatchingPair = () => {
        if (form.left_items.length >= 8) return;
        const nextLeftNum = nextNumericSuffix(form.left_items, 'L');
        const nextRightNum = nextNumericSuffix(form.right_items, 'R');
        const leftId = `L${nextLeftNum}`;
        const rightId = `R${nextRightNum}`;
        setForm({
            ...form,
            left_items: [...form.left_items, { id: leftId, text: '' }],
            right_items: [...form.right_items, { id: rightId, text: '' }],
            pairs: { ...form.pairs, [leftId]: rightId },
        });
    };

    const removeMatchingPair = (index) => {
        if (form.left_items.length <= 2) return;
        const removedLeftId = form.left_items[index].id;
        const removedRightId = form.right_items[index]?.id;
        const nextLeft = form.left_items.filter((_, i) => i !== index);
        const nextRight = form.right_items.filter((_, i) => i !== index);

        const nextPairs = { ...form.pairs };
        delete nextPairs[removedLeftId];

        const validRightIds = new Set(nextRight.map((r) => r.id));
        const usedRightIds = new Set(
            Object.values(nextPairs).filter((rId) => rId !== removedRightId && validRightIds.has(rId))
        );

        nextLeft.forEach((leftItem) => {
            const currentRight = nextPairs[leftItem.id];
            if (!currentRight || currentRight === removedRightId || !validRightIds.has(currentRight)) {
                const fallbackRight = nextRight.find((r) => !usedRightIds.has(r.id))?.id || nextRight[0]?.id;
                if (fallbackRight) {
                    nextPairs[leftItem.id] = fallbackRight;
                    usedRightIds.add(fallbackRight);
                }
            }
        });

        setForm({
            ...form,
            left_items: nextLeft,
            right_items: nextRight,
            pairs: nextPairs,
        });
    };

    const addWordBlock = () => {
        if (form.words.length >= 12) return;
        const nextWordId = `W${nextNumericSuffix(form.words, 'W')}`;
        setForm({
            ...form,
            words: [...form.words, { id: nextWordId, text: '' }],
        });
    };

    const removeWordBlock = (index) => {
        if (form.words.length <= 2) return;
        const removedId = form.words[index].id;
        setForm({
            ...form,
            words: form.words.filter((_, i) => i !== index),
            correct_order: form.correct_order.filter((id) => id !== removedId),
        });
    };

    const wordMap = Object.fromEntries(form.words.map((w) => [w.id, w]));

    const templateParts = (form.template || '').split('___');

    return (
        <form onSubmit={handleSubmit} className="space-y-4 bg-surface-soft border border-border-subtle rounded-[16px] p-4 sm:p-5">
            {errorMessages.length > 0 && (
                <div role="alert" className="p-3 rounded-[12px] bg-brand-tint border border-brand text-xs font-semibold text-brand space-y-1">
                    {errorMessages.map((msg, idx) => (
                        <div key={idx} className="flex items-start gap-2">
                            <AlertCircle className="w-4 h-4 shrink-0 mt-0.5" aria-hidden="true" />
                            <span>{msg}</span>
                        </div>
                    ))}
                </div>
            )}

            {unitLessons && (
                <div>
                    <label htmlFor="primary_lesson_id" className="block text-sm font-semibold text-ink mb-1">
                        Pelajaran Sumber Utama (untuk Rekomendasi Remedial)
                    </label>
                    <select
                        id="primary_lesson_id"
                        value={form.primary_lesson_id}
                        disabled={disabled}
                        onChange={(e) => setForm({ ...form, primary_lesson_id: e.target.value })}
                        className="w-full h-12 px-3 rounded-[12px] border border-border-control bg-surface text-sm text-ink"
                        required
                    >
                        {unitLessons.map((lesson) => (
                            <option key={lesson.id} value={lesson.id}>
                                Pelajaran {lesson.order_number}: {lesson.title}
                            </option>
                        ))}
                    </select>
                </div>
            )}

            <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div className="sm:col-span-2">
                    <label htmlFor="question_type" className="block text-sm font-semibold text-ink mb-1">
                        Jenis Soal
                    </label>
                    <select
                        id="question_type"
                        value={form.question_type}
                        disabled={disabled}
                        onChange={(e) => setForm({ ...form, question_type: e.target.value })}
                        className="w-full h-12 px-3 rounded-[12px] border border-border-control bg-surface text-sm text-ink"
                    >
                        {QUESTION_TYPES.map((t) => (
                            <option key={t.value} value={t.value}>
                                {t.label}
                            </option>
                        ))}
                    </select>
                </div>
                <div>
                    <label htmlFor="points" className="block text-sm font-semibold text-ink mb-1">
                        Bobot Poin
                    </label>
                    <input
                        id="points"
                        type="number"
                        min={1}
                        max={100}
                        value={form.points}
                        disabled={disabled}
                        onChange={(e) => setForm({ ...form, points: e.target.value })}
                        className="w-full h-12 px-3 rounded-[12px] border border-border-control bg-surface text-sm text-ink"
                        required
                    />
                </div>
            </div>

            <div>
                <label htmlFor="question_text" className="block text-sm font-semibold text-ink mb-1">
                    Teks Pertanyaan
                </label>
                <textarea
                    id="question_text"
                    rows={2}
                    value={form.question_text}
                    disabled={disabled}
                    onChange={(e) => setForm({ ...form, question_text: e.target.value })}
                    placeholder="Tulis pertanyaan dengan jelas"
                    className="w-full p-3 rounded-[12px] border border-border-control bg-surface text-sm text-ink"
                    required
                />
            </div>

            {form.question_type === 'multiple_choice' && (
                <div className="space-y-2.5">
                    <div className="flex items-center justify-between gap-2">
                        <p className="text-sm font-semibold text-ink">Opsi Jawaban & Kunci Benar (2 sampai 6 opsi)</p>
                        <button
                            type="button"
                            disabled={disabled || form.options.length >= 6}
                            onClick={() => addOptionItem('options', 'correct_option')}
                            className="inline-flex items-center gap-1 min-h-11 px-3 rounded-[12px] border border-border-control bg-surface text-xs font-bold text-ink disabled:opacity-40"
                        >
                            <Plus className="w-4 h-4" aria-hidden="true" />
                            Tambah Opsi
                        </button>
                    </div>
                    {form.options.map((opt, idx) => (
                        <div key={opt.id} className="flex items-center gap-2">
                            <input
                                type="radio"
                                name="correct_option"
                                id={`opt_${opt.id}`}
                                checked={form.correct_option === opt.id}
                                disabled={disabled}
                                onChange={() => setForm({ ...form, correct_option: opt.id })}
                                className="w-4 h-4 accent-success shrink-0"
                                aria-label={`Jadikan opsi ${opt.id} sebagai kunci benar`}
                            />
                            <span className="w-7 text-sm font-bold text-ink">{opt.id}.</span>
                            <input
                                type="text"
                                value={opt.label}
                                disabled={disabled}
                                onChange={(e) => {
                                    const next = [...form.options];
                                    next[idx] = { ...opt, label: e.target.value };
                                    setForm({ ...form, options: next });
                                }}
                                placeholder={`Teks opsi ${opt.id}`}
                                className="flex-1 h-11 px-3 rounded-[12px] border border-border-control bg-surface text-sm text-ink"
                                required
                            />
                            <button
                                type="button"
                                disabled={disabled || form.options.length <= 2}
                                onClick={() => removeOptionItem('options', 'correct_option', idx)}
                                aria-label={`Hapus opsi ${opt.id}`}
                                className="inline-flex items-center justify-center min-w-11 min-h-11 text-brand disabled:opacity-40"
                            >
                                <Trash2 className="w-4 h-4" aria-hidden="true" />
                            </button>
                        </div>
                    ))}
                </div>
            )}

            {form.question_type === 'word_order' && (
                <div className="space-y-4">
                    <div className="space-y-2.5">
                        <div className="flex items-center justify-between gap-2">
                            <p className="text-sm font-semibold text-ink">
                                Daftar Balok Kata (2 sampai 12 kata, boleh termasuk kata pengecoh)
                            </p>
                            <button
                                type="button"
                                disabled={disabled || form.words.length >= 12}
                                onClick={addWordBlock}
                                className="inline-flex items-center gap-1 min-h-11 px-3 rounded-[12px] border border-border-control bg-surface text-xs font-bold text-ink disabled:opacity-40"
                            >
                                <Plus className="w-4 h-4" aria-hidden="true" />
                                Tambah Balok Kata
                            </button>
                        </div>

                        {form.words.map((word, idx) => (
                            <div key={word.id} className="flex items-center gap-2">
                                <span className="px-2.5 py-1 rounded-[8px] bg-surface border border-border-subtle text-xs font-bold text-ink shrink-0">
                                    {word.id}
                                </span>
                                <input
                                    type="text"
                                    value={word.text}
                                    disabled={disabled}
                                    onChange={(e) => {
                                        const next = [...form.words];
                                        next[idx] = { ...word, text: e.target.value };
                                        setForm({ ...form, words: next });
                                    }}
                                    placeholder={`Kata / potongan ungkapan (${word.id})`}
                                    className="flex-1 h-11 px-3 rounded-[12px] border border-border-control bg-surface text-sm text-ink"
                                    required
                                />
                                <button
                                    type="button"
                                    disabled={disabled || form.words.length <= 2}
                                    onClick={() => removeWordBlock(idx)}
                                    aria-label={`Hapus balok kata ${word.id}`}
                                    className="inline-flex items-center justify-center min-w-11 min-h-11 text-brand disabled:opacity-40"
                                >
                                    <Trash2 className="w-4 h-4" aria-hidden="true" />
                                </button>
                            </div>
                        ))}
                    </div>

                    <div className="space-y-2.5 p-3.5 rounded-[12px] bg-surface border border-border-subtle">
                        <div className="flex items-center justify-between gap-2">
                            <p className="text-sm font-semibold text-ink">
                                Kunci Urutan Benar (klik balok di bawah sesuai urutan)
                            </p>
                            {form.correct_order.length > 0 && (
                                <button
                                    type="button"
                                    disabled={disabled}
                                    onClick={() => setForm({ ...form, correct_order: [] })}
                                    className="inline-flex items-center gap-1 min-h-11 px-3 rounded-[10px] border border-border-control bg-surface-soft text-xs font-bold text-ink-soft hover:text-ink"
                                >
                                    <RotateCcw className="w-3.5 h-3.5" aria-hidden="true" />
                                    Atur Ulang Urutan
                                </button>
                            )}
                        </div>

                        <div className="min-h-[54px] p-2.5 rounded-[10px] border border-dashed border-border-control bg-surface-soft flex flex-wrap items-center gap-2">
                            {form.correct_order.length === 0 ? (
                                <span className="text-xs text-ink-soft">
                                    Belum ada urutan terpilih. Pilih minimal 2 balok kata.
                                </span>
                            ) : (
                                form.correct_order.map((wordId, idx) => {
                                    const item = wordMap[wordId];
                                    return (
                                        <button
                                            key={wordId}
                                            type="button"
                                            disabled={disabled}
                                            onClick={() =>
                                                setForm({
                                                    ...form,
                                                    correct_order: form.correct_order.filter((id) => id !== wordId),
                                                })
                                            }
                                            className="inline-flex items-center gap-1.5 min-h-11 px-3 py-1.5 rounded-[10px] bg-success-tint border border-success text-xs font-bold text-ink"
                                        >
                                            <span>{idx + 1}.</span>
                                            <span>{item?.text || wordId}</span>
                                            <X className="w-3.5 h-3.5 text-success" aria-hidden="true" />
                                        </button>
                                    );
                                })
                            )}
                        </div>

                        <div className="flex flex-wrap gap-2">
                            {form.words.map((word) => {
                                const isPicked = form.correct_order.includes(word.id);
                                return (
                                    <button
                                        key={word.id}
                                        type="button"
                                        disabled={disabled || isPicked}
                                        onClick={() =>
                                            setForm({
                                                ...form,
                                                correct_order: [...form.correct_order, word.id],
                                            })
                                        }
                                        className={`min-h-11 px-3 py-1.5 rounded-[10px] border text-xs font-bold ${
                                            isPicked
                                                ? 'border-dashed border-border-control bg-surface-soft text-ink-soft opacity-45'
                                                : 'border-border-control bg-surface text-ink hover:bg-surface-highlight'
                                        }`}
                                    >
                                        {word.id}: {word.text || '(kosong)'}
                                    </button>
                                );
                            })}
                        </div>

                        {form.correct_order.length < 2 ? (
                            <p className="text-xs font-semibold text-brand">
                                Pilih minimal 2 balok kata untuk menentukan kunci urutan yang benar.
                            </p>
                        ) : (
                            <p className="text-xs text-ink-soft">
                                Pratinjau kunci:{' '}
                                <strong className="text-ink">
                                    {form.correct_order.map((id) => wordMap[id]?.text || id).join(' ')}
                                </strong>
                            </p>
                        )}
                    </div>
                </div>
            )}

            {form.question_type === 'matching' && (
                <div className="space-y-3">
                    <div className="flex items-center justify-between gap-2">
                        <p className="text-sm font-semibold text-ink">Pasangan Kiri, Kanan, & Kunci (2 sampai 8 pasangan)</p>
                        <button
                            type="button"
                            disabled={disabled || form.left_items.length >= 8}
                            onClick={addMatchingPair}
                            className="inline-flex items-center gap-1 min-h-11 px-3 rounded-[12px] border border-border-control bg-surface text-xs font-bold text-ink disabled:opacity-40"
                        >
                            <Plus className="w-4 h-4" aria-hidden="true" />
                            Tambah Pasangan
                        </button>
                    </div>
                    {form.left_items.map((left, idx) => {
                        const rightItem = form.right_items[idx] || { id: `R${idx + 1}`, text: '' };
                        return (
                            <div key={left.id} className="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center bg-surface p-2.5 rounded-[12px] border border-border-subtle">
                                <div className="sm:col-span-4 flex items-center gap-1.5">
                                    <span className="px-2 py-1 rounded-[8px] bg-surface-soft border border-border-subtle text-xs font-bold text-ink shrink-0">
                                        {left.id}
                                    </span>
                                    <input
                                        type="text"
                                        value={left.text}
                                        disabled={disabled}
                                        onChange={(e) => {
                                            const next = [...form.left_items];
                                            next[idx] = { ...left, text: e.target.value };
                                            setForm({ ...form, left_items: next });
                                        }}
                                        placeholder={`Kata kiri (${left.id})`}
                                        className="w-full h-11 px-3 rounded-[10px] border border-border-control text-sm"
                                        required
                                    />
                                </div>
                                <div className="sm:col-span-4 flex items-center gap-1.5">
                                    <span className="px-2 py-1 rounded-[8px] bg-surface-soft border border-border-subtle text-xs font-bold text-ink shrink-0">
                                        {rightItem.id}
                                    </span>
                                    <input
                                        type="text"
                                        value={rightItem.text}
                                        disabled={disabled}
                                        onChange={(e) => {
                                            const next = [...form.right_items];
                                            next[idx] = { id: rightItem.id, text: e.target.value };
                                            setForm({ ...form, right_items: next });
                                        }}
                                        placeholder={`Arti kanan (${rightItem.id})`}
                                        className="w-full h-11 px-3 rounded-[10px] border border-border-control text-sm"
                                        required
                                    />
                                </div>
                                <select
                                    value={form.pairs[left.id] || ''}
                                    disabled={disabled}
                                    onChange={(e) => setForm({ ...form, pairs: { ...form.pairs, [left.id]: e.target.value } })}
                                    aria-label={`Pasangan benar untuk ${left.id}`}
                                    className="sm:col-span-3 h-11 px-2 rounded-[10px] border border-border-control text-sm bg-success-tint text-ink font-semibold"
                                >
                                    {form.right_items.map((r) => (
                                        <option key={r.id} value={r.id}>
                                            Kunci: {r.id}{r.text ? ` (${r.text})` : ''}
                                        </option>
                                    ))}
                                </select>
                                <button
                                    type="button"
                                    disabled={disabled || form.left_items.length <= 2}
                                    onClick={() => removeMatchingPair(idx)}
                                    aria-label={`Hapus pasangan ${left.id}`}
                                    className="sm:col-span-1 inline-flex items-center justify-center min-h-11 text-brand disabled:opacity-40"
                                >
                                    <Trash2 className="w-4 h-4" aria-hidden="true" />
                                </button>
                            </div>
                        );
                    })}
                </div>
            )}

            {form.question_type === 'fill_blank' && (
                <div className="space-y-3">
                    <div>
                        <label htmlFor="template_text" className="block text-sm font-semibold text-ink mb-1">
                            Kalimat Rumpang (wajib menyertakan <code className="px-1 rounded bg-surface">___</code> untuk bagian kosong)
                        </label>
                        <input
                            id="template_text"
                            type="text"
                            value={form.template}
                            disabled={disabled}
                            placeholder="Contoh: ___ kabar?"
                            onChange={(e) => setForm({ ...form, template: e.target.value })}
                            className="w-full h-11 px-3 rounded-[12px] border border-border-control bg-surface text-sm"
                            required
                        />
                        {form.template && !form.template.includes('___') ? (
                            <p className="mt-1 text-xs font-semibold text-brand">
                                Tambahkan tanda tiga garis bawah (___) di posisi kata yang harus dilengkapi Pelajar.
                            </p>
                        ) : form.template.includes('___') ? (
                            <div className="mt-2 px-3 py-2 rounded-[10px] bg-surface border border-border-subtle text-xs text-ink">
                                <span className="font-semibold text-ink-soft mr-1.5">Pratinjau:</span>
                                {templateParts.map((part, idx) => (
                                    <React.Fragment key={idx}>
                                        <span>{part}</span>
                                        {idx < templateParts.length - 1 && (
                                            <span className="inline-block px-2 py-0.5 mx-1 rounded border border-dashed border-brand text-brand font-bold">
                                                ......
                                            </span>
                                        )}
                                    </React.Fragment>
                                ))}
                            </div>
                        ) : null}
                    </div>

                    <div className="flex items-center justify-between gap-2">
                        <p className="text-sm font-semibold text-ink">Pilihan Pengisi & Kunci Benar (2 sampai 6 pilihan)</p>
                        <button
                            type="button"
                            disabled={disabled || form.choices.length >= 6}
                            onClick={() => addOptionItem('choices', 'correct_choice')}
                            className="inline-flex items-center gap-1 min-h-11 px-3 rounded-[12px] border border-border-control bg-surface text-xs font-bold text-ink disabled:opacity-40"
                        >
                            <Plus className="w-4 h-4" aria-hidden="true" />
                            Tambah Pilihan
                        </button>
                    </div>
                    {form.choices.map((ch, idx) => (
                        <div key={ch.id} className="flex items-center gap-2">
                            <input
                                type="radio"
                                name="correct_choice"
                                checked={form.correct_choice === ch.id}
                                disabled={disabled}
                                onChange={() => setForm({ ...form, correct_choice: ch.id })}
                                className="w-4 h-4 accent-success shrink-0"
                                aria-label={`Jadikan pilihan ${ch.id} sebagai kunci benar`}
                            />
                            <span className="w-7 text-sm font-bold text-ink">{ch.id}.</span>
                            <input
                                type="text"
                                value={ch.label}
                                disabled={disabled}
                                onChange={(e) => {
                                    const next = [...form.choices];
                                    next[idx] = { ...ch, label: e.target.value };
                                    setForm({ ...form, choices: next });
                                }}
                                placeholder={`Pilihan ${ch.id}`}
                                className="flex-1 h-11 px-3 rounded-[12px] border border-border-control bg-surface text-sm"
                                required
                            />
                            <button
                                type="button"
                                disabled={disabled || form.choices.length <= 2}
                                onClick={() => removeOptionItem('choices', 'correct_choice', idx)}
                                aria-label={`Hapus pilihan ${ch.id}`}
                                className="inline-flex items-center justify-center min-w-11 min-h-11 text-brand disabled:opacity-40"
                            >
                                <Trash2 className="w-4 h-4" aria-hidden="true" />
                            </button>
                        </div>
                    ))}
                </div>
            )}

            <div>
                <label htmlFor="explanation" className="block text-sm font-semibold text-ink mb-1">
                    Pembahasan Jawaban (opsional)
                </label>
                <textarea
                    id="explanation"
                    rows={2}
                    value={form.explanation}
                    disabled={disabled}
                    onChange={(e) => setForm({ ...form, explanation: e.target.value })}
                    placeholder="Ditampilkan setelah Pelajar menyelesaikan soal"
                    className="w-full p-3 rounded-[12px] border border-border-control bg-surface text-sm text-ink"
                />
            </div>

            <div className="flex flex-wrap gap-2 justify-end">
                {onCancel && (
                    <TactileButton variant="neutral" onClick={onCancel}>
                        Batal
                    </TactileButton>
                )}
                <TactileButton type="submit" variant="brand" disabled={disabled || processing}>
                    {processing ? 'Menyimpan...' : submitLabel}
                </TactileButton>
            </div>
        </form>
    );
}
```

**Penjelasan Kode — `resources/js/Components/Admin/QuestionEditor.jsx`**
- **Fungsi & Tujuan:** Komponen formulir dinamis terpadu yang dipakai ulang di `LessonBuilder.jsx` maupun `Quizzes.jsx` (Modul 08) untuk membuat dan mengubah soal dari keempat tipe terstruktur (`multiple_choice`, `word_order`, `matching`, `fill_blank`).
- **Penjelasan Kode:**
  - `buildInitialState(initialQuestion, unitLessons)`: Menyiapkan nilai awal form (mode tambah maupun mode ubah) beserta nilai bawaan untuk opsi Pilihan Ganda (A–D), balok kata `W1..W3`, pasangan kiri/kanan `L1..L3`/`R1..R3`, serta kalimat rumpang & pilihan pengisi. Jika prop `unitLessons` diberikan (khusus Kuis Bagian), otomatis menyertakan field `primary_lesson_id`.
  - `removeOptionItem()`, `removeMatchingPair()`, dan `removeWordBlock()`: Menjaga keutuhan ID serta memetakan ulang kunci jawaban secara otomatis apabila item yang dihapus adalah kunci jawaban aktif (misalnya menggeser `correct_option` atau mencari pasangan `right_items` cadangan yang belum dipakai).
  - Pada tipe `word_order`, Admin memilih urutan kunci secara visual dengan mengeklik balok kata sehingga `correct_order` selalu terisi ID valid tanpa mengetik manual.
  - Pada tipe `fill_blank`, komponen menampilkan pratinjau visual bagian kosong `......` setiap kali template mengandung tanda `___`.
  - `collectErrorMessages(errors)`: Menyaring pesan galat Inertia untuk field soal agar tampil terpusat di kotak peringatan `role="alert"` pada bagian atas formulir.
- **Breakdown Query & Skema/Transaksi:** Komponen klien murni; saat submit, ia menyusun payload terstruktur `{ question_type, question_text, question_data, answer_key, explanation, points }` (plus `primary_lesson_id` bila di Kuis Bagian) dan mengirimkannya melalui callback `onSubmit(payload)` ke rute backend.

##### 3. `resources/js/Components/UI/QuestionSummary.jsx` `[BARU]`

Buat berkas `resources/js/Components/UI/QuestionSummary.jsx` dengan isi lengkap berikut:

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
- **Fungsi & Tujuan:** Komponen tampilan ringkas khusus Admin untuk meninjau butir soal beserta kunci jawabannya secara visual untuk keempat jenis soal (`multiple_choice`, `word_order`, `matching`, `fill_blank`).
- **Penjelasan Kode:**
  - Mengekspor helper `questionTypeLabel(type)` yang memetakan nilai enum `question_type` ke label berbahasa Indonesia.
  - Untuk setiap tipe soal, komponen menyorot kunci jawaban benar dengan warna `bg-success-tint`, border `border-success`, serta ikon `CheckCircle2` (status tidak hanya bergantung pada warna).
  - Pada `word_order`, `wordMap` menerjemahkan ID balok kata di `correct_order` menjadi kalimat utuh yang mudah dibaca saat meninjau soal.
- **Breakdown Query & Skema/Transaksi:** Komponen presentasi React murni; menerima prop `question` dari rute mock (Bagian A) maupun controller Admin (Bagian B), dan tidak pernah digunakan di halaman Pelajar.

##### 4. `resources/js/Components/UI/PageSkeleton.jsx` `[BARU]`

Buat berkas `resources/js/Components/UI/PageSkeleton.jsx` dengan isi lengkap berikut:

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
- **Fungsi & Tujuan:** Komponen *loading skeleton* standar PASANKU untuk menampilkan kerangka kartu beranimasi saat data halaman sedang dimuat.
- **Penjelasan Kode:** Menerima prop `rows` (default `3`) dan `label` untuk atribut aksesibilitas `aria-busy="true"` serta `aria-label`. Memakai token warna hangat `bg-surface-soft`, `border-border-subtle`, dan `bg-border-subtle`.
- **Breakdown Query & Skema/Transaksi:** Komponen presentasi React murni tanpa operasi data.

##### 5. `resources/js/Components/UI/ErrorState.jsx` `[BARU]`

Buat berkas `resources/js/Components/UI/ErrorState.jsx` dengan isi lengkap berikut:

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
- **Fungsi & Tujuan:** Komponen status galat standar PASANKU dengan `role="alert"` dan tombol kembali opsional.
- **Penjelasan Kode:** Menampilkan ikon `AlertCircle` dalam kotak `bg-brand-tint border-brand`, judul, pesan penjelas, serta tombol `TactileButton` varian `neutral` ketika `backHref` diberikan.
- **Breakdown Query & Skema/Transaksi:** Komponen presentasi React murni tanpa operasi data.


#### Checkpoint Visual Browser (Bagian A)

Sebelum melangkah ke **Bagian B**, kompilasi aset frontend dan jalankan server lokal untuk meninjau UI Panel Admin secara visual:

```powershell
php -l routes/web.php
npm run build
php artisan serve
```

**Penjelasan Kode — Verifikasi Build & Server Lokal Bagian A**
- **Fungsi & Tujuan:** Memastikan tidak ada kesalahan sintaks pada `routes/web.php`, seluruh halaman React baru (`Admin/Dashboard`, `Admin/Units`, `Admin/LessonBuilder`, `QuestionSummary`, `QuestionEditor`) terkompilasi bersih oleh Vite, dan server lokal siap dibuka di browser.
- **Penjelasan Kode:** `php -l` memeriksa sintaks PHP, `npm run build` membundel JSX dan Tailwind CSS v4 ke `public/build/`, dan `php artisan serve` menyalakan aplikasi di `http://127.0.0.1:8000`.
- **Breakdown Query & Skema/Transaksi:** Hanya query autentikasi sesi bawaan saat login `admin`; rute Panel Admin memakai *mock props* statis.

Buka browser dan verifikasi daftar pemeriksaan visual berikut:

1. **Login sebagai Admin:** Masuk lewat `/login` dengan `username`: `admin` dan `password`: `password123`, pastikan otomatis diarahkan ke `/admin`.
2. **Tinjau `Dashboard.jsx` (`/admin`):**
   - Verifikasi 2 kartu status (`Draf`: `3` dan `Terbit`: `5`), kartu **Aksi Cepat**, **Ringkasan Aktivitas**, dan daftar **Konten Draf Belum Terbit**.
   - Verifikasi sidebar desktop (`Ringkasan`, `Kurikulum`, `Kamus`) dan tab navigasi bawah + tombol `Keluar` di mode mobile (`< 768px`).
3. **Tinjau `Units.jsx` (`/admin/units`):**
   - Pastikan akordeon Bagian 1 terbuka otomatis sementara Bagian 2 tertutup, klik header Bagian 2 untuk menguji toggle akordeon.
   - Klik **Tambah Bagian**, **Edit Bagian**, dan **Tambah Pelajaran Draf** untuk memastikan form inline dan tombol target sentuh `>= 44px` tampil rapi tanpa overflow horizontal.
4. **Tinjau `LessonBuilder.jsx` (`/admin/lessons/mock-lesson-1`):**
   - Klik tombol **Buka** di Dashboard atau **Kelola** di Units untuk membuka `/admin/lessons/mock-lesson-1`.
   - Verifikasi panel **Identitas Pelajaran**, form **Aktivitas 1: Materi** (kosakata + contoh kalimat), serta **Aktivitas 2: Latihan** yang menampilkan ringkasan 4 tipe soal lewat `QuestionSummary`.
   - Klik **Ubah** pada masing-masing soal dan **Tambah Soal Latihan** untuk menguji interaksi form dinamis `QuestionEditor` (ganti jenis soal `multiple_choice`, `word_order`, `matching`, `fill_blank`, klik balok kata di `word_order`, dan lihat pratinjau `___` di `fill_blank`).

---

## Bagian B — Backend Nyata & Integrasi

> **Catatan Alur Top-Down (Bagian B):** Integrasi backend disusun dari gerbang HTTP ke lapisan data: **Rute Nyata (`[UBAH → INTEGRASI BACKEND]`) & Controller → FormRequest / Policy / Middleware → Service (`app/Services/`) → Model / Enum / Migration / Seeder**. **Selesaikan seluruh berkas Bagian B terlebih dahulu** sebelum menjalankan tes otomatis di Bagian C.

Setelah seluruh antarmuka Panel Admin tervalidasi di browser, sekarang kita membangun lapisan keamanan (Policy), logika bisnis terpusat (`ContentValidationService`), validasi struktur soal (`SaveQuestionRequest`), tiga Controller Admin, dan menyambungkannya ke `routes/web.php` untuk menggantikan rute mock.

### Task 7.4: Integrasi Rute Nyata (`routes/web.php`) & Controller Admin

#### Tujuan dan Konsep

Kini kita membuat tiga *thin controller* Admin (`DashboardController`, `UnitController`, dan `LessonBuilderController`) dan mengganti rute mock sementara di `routes/web.php` dengan endpoint nyata yang terhubung ke MySQL dan `ContentValidationService`:

1. **`Admin\DashboardController`:** Menghitung `pipeline_counts`, maksimal 8 `priority_actions`, dan `learner_summary` untuk `Admin/Dashboard`.
2. **`Admin\UnitController`:** Mengelola daftar Bagian dan Pelajaran (`index`, `store` + otomatis membuat `UnitQuiz` pendamping `draft` dengan `passing_score = 75.00`, `update`, `storeLesson`, `destroy` dengan penjaga minimal 1 bagian, dan `destroyLesson` dengan pembersihan kosakata serta *re-indexing* `order_number`).
3. **`Admin\LessonBuilderController`:** Mengelola metadata pelajaran, aktivitas (`storeActivity`, `destroyActivity`, `reorderActivities`), materi + kosakata + contoh kalimat (`updateMaterial`), 4 tipe soal (`storeQuestion`, `updateQuestion`, `destroyQuestion`), serta penerbitan langsung (`publish`, `unpublish`). Setiap aksi mutasi memanggil `$this->validationService->prepareForEdit($lesson)`.
4. **`routes/web.php` `[UBAH → INTEGRASI BACKEND]`:** Menghapus impor `Inertia` sementara dan mengganti rute mock `admin.*` dengan 18 endpoint resmi Panel Admin Kurikulum & LessonBuilder.

#### Berkas yang Dibuat atau Diubah

- `app/Http/Controllers/Admin/DashboardController.php` `[BARU]`
- `app/Http/Controllers/Admin/UnitController.php` `[BARU]`
- `app/Http/Controllers/Admin/LessonBuilderController.php` `[BARU]`
- `routes/web.php` `[UBAH → INTEGRASI BACKEND]`

#### Langkah dan Kode Lengkap

##### 1. `routes/web.php` `[UBAH → INTEGRASI BACKEND]`

Sekarang hapus impor `Inertia\Inertia` sementara dan rute mock `admin.*` dari Task 7.1, lalu pasang impor dan grup rute nyata `DashboardController`, `UnitController`, dan `LessonBuilderController`:

```php
<?php

// + TAMBAHKAN impor controller Admin untuk Dashboard, Bagian/Pelajaran, dan LessonBuilder
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LessonBuilderController;
use App\Http\Controllers\Admin\UnitController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
// - HAPUS baris `use Inertia\Inertia;` sementara dari Task 7.3
```

**Penjelasan Kode — `routes/web.php` (Impor Controller Admin Increment 3A)**
- **Fungsi & Tujuan:** Mengimpor `DashboardController`, `LessonBuilderController`, dan `UnitController` ke `routes/web.php` menggantikan impor `Inertia` sementara dari tahap mock.
- **Penjelasan Kode:** Menambahkan tiga statement `use` untuk controller di namespace `App\Http\Controllers\Admin` di bagian atas berkas rute.
- **Breakdown Query & Skema/Transaksi:** Deklarasi namespace PHP saja; tidak ada eksekusi query.

Selanjutnya, ganti seluruh blok mock `Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(...)` dengan 18 rute backend nyata berikut:

```php
    Route::get('/kamus', [DictionaryController::class, 'index'])->name('dictionary');
    Route::redirect('/papan-skor', '/learner/profil')->name('leaderboard');
    Route::get('/profil', [ProfileController::class, 'index'])->name('profile');
});

// ~ UBAH → INTEGRASI BACKEND: ganti rute mock admin.* dengan controller nyata Dashboard, Units, dan LessonBuilder
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/units', [UnitController::class, 'index'])->name('units.index');
    Route::post('/units', [UnitController::class, 'store'])->name('units.store');
    Route::put('/units/{unit}', [UnitController::class, 'update'])->name('units.update');
    Route::delete('/units/{unit}', [UnitController::class, 'destroy'])->name('units.destroy');
    Route::post('/units/{unit}/lessons', [UnitController::class, 'storeLesson'])->name('lessons.store');
    Route::delete('/lessons/{lesson}', [UnitController::class, 'destroyLesson'])->name('lessons.destroy');

    Route::get('/lessons/{lesson}', [LessonBuilderController::class, 'edit'])->name('lessons.edit');
    Route::put('/lessons/{lesson}', [LessonBuilderController::class, 'update'])->name('lessons.update');
    Route::post('/lessons/{lesson}/activities', [LessonBuilderController::class, 'storeActivity'])->name('lessons.activities.store');
    Route::delete('/activities/{activity}', [LessonBuilderController::class, 'destroyActivity'])->name('activities.destroy');
    Route::patch('/lessons/{lesson}/activities/reorder', [LessonBuilderController::class, 'reorderActivities'])->name('lessons.activities.reorder');
    Route::put('/activities/{activity}/material', [LessonBuilderController::class, 'updateMaterial'])->name('activities.material.update');

    Route::post('/activities/{activity}/questions', [LessonBuilderController::class, 'storeQuestion'])->name('activities.questions.store');
    Route::put('/lesson-questions/{question}', [LessonBuilderController::class, 'updateQuestion'])->name('lesson-questions.update');
    Route::delete('/lesson-questions/{question}', [LessonBuilderController::class, 'destroyQuestion'])->name('lesson-questions.destroy');

    Route::post('/lessons/{lesson}/publish', [LessonBuilderController::class, 'publish'])->name('lessons.publish');
    Route::post('/lessons/{lesson}/unpublish', [LessonBuilderController::class, 'unpublish'])->name('lessons.unpublish');
});

Route::middleware(['auth', 'role:admin'])->prefix('preview')->name('preview.')->group(function () {
```

**Penjelasan Kode — `routes/web.php` (Integrasi Backend Admin Increment 3A)**
- **Fungsi & Tujuan:** Menggantikan rute mock sementara `/admin/*` dengan endpoint resmi Dashboard Admin, manajemen Bagian/Pelajaran, serta seluruh aksi CRUD + penerbitan langsung `LessonBuilder`.
- **Penjelasan Kode:**
  - Membungkus 18 rute di bawah middleware `['auth', 'role:admin']`, prefix `admin`, dan nama rute `admin.*` sehingga hanya pengguna berstatus aktif dengan peran `admin` yang dapat mengaksesnya.
  - Menggunakan *route model binding* untuk `{unit}`, `{lesson}`, `{activity}`, dan `{question}` sehingga ID tidak valid otomatis menghasilkan HTTP `404`.
- **Breakdown Query & Skema/Transaksi:** Definisi rute HTTP saja; pemanggilan middleware `EnsureUserHasRole` dan *route model binding* dieksekusi oleh kernel Laravel sebelum controller dipanggil.
##### 2. `app/Http/Controllers/Admin/DashboardController.php` `[BARU]`

Buat berkas `app/Http/Controllers/Admin/DashboardController.php` dengan isi lengkap berikut:

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\LearnerLessonProgress;
use App\Models\Lesson;
use App\Models\Profile;
use App\Models\UnitQuiz;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $lessons = Lesson::with('unit:id,title,order_number')->get();
        $quizzes = UnitQuiz::with('unit:id,title,order_number')->get();

        $pipelineCounts = [
            'draft' => $lessons->where('status', ContentStatus::Draft)->count()
                + $quizzes->where('status', ContentStatus::Draft)->count(),
            'published' => $lessons->where('status', ContentStatus::Published)->count()
                + $quizzes->where('status', ContentStatus::Published)->count(),
        ];

        $priorityActions = collect()
            ->merge(
                $lessons->where('status', ContentStatus::Draft)->map(fn (Lesson $l) => [
                    'id' => $l->id,
                    'type' => 'lesson',
                    'title' => $l->title,
                    'unit_title' => $l->unit?->title,
                    'status' => $l->status->value,
                    'href' => "/admin/lessons/{$l->id}",
                ])
            )
            ->merge(
                $quizzes->where('status', ContentStatus::Draft)->map(fn (UnitQuiz $q) => [
                    'id' => $q->id,
                    'type' => 'quiz',
                    'title' => $q->title,
                    'unit_title' => $q->unit?->title,
                    'status' => $q->status->value,
                    'href' => "/admin/quizzes?unit_id={$q->unit_id}",
                ])
            )
            ->take(8)
            ->values();

        $learnerSummary = [
            'total_learners' => Profile::where('role', UserRole::Learner)->count(),
            'completed_lessons' => LearnerLessonProgress::where('status', 'completed')->count(),
            'published_lessons' => $lessons->where('status', ContentStatus::Published)->count(),
        ];

        return Inertia::render('Admin/Dashboard', [
            'pipeline_counts' => $pipelineCounts,
            'priority_actions' => $priorityActions,
            'learner_summary' => $learnerSummary,
        ]);
    }
}
```

**Penjelasan Kode — `app/Http/Controllers/Admin/DashboardController.php`**
- **Fungsi & Tujuan:** Controller *thin* untuk beranda Admin (`/admin`) yang mengumpulkan ringkasan status konten (`draft` dan `published`), daftar konten draf yang belum diterbitkan, serta statistik Pelajar dan pelajaran terbit.
- **Penjelasan Kode:**
  - `$pipelineCounts`: Menghitung total gabungan `Lesson` dan `UnitQuiz` pada kedua status `ContentStatus::Draft` dan `ContentStatus::Published`.
  - `$priorityActions`: Mengambil maksimal 8 item (`Lesson` dan `UnitQuiz`) yang masih berstatus `ContentStatus::Draft` beserta tautan langsung ke `LessonBuilder` (`/admin/lessons/{id}`) atau pengelola kuis (`/admin/quizzes?unit_id={unit_id}`).
  - `$learnerSummary`: Menghitung total `Learner` (`total_learners`), total penyelesaian pelajaran (`completed_lessons`), dan jumlah pelajaran yang sudah diterbitkan (`published_lessons`).
- **Breakdown Query & Skema/Transaksi:**
  - `Lesson::with('unit:id,title,order_number')->get()` dan `UnitQuiz::with('unit:id,title,order_number')->get()`: Mengambil daftar pelajaran dan kuis beserta proyeksi kolom terbatas relasi `unit` untuk menghindari N+1 query saat menyusun `$priorityActions` dan menghitung `published_lessons`.
  - Dua query agregasi `COUNT(*)` (`Profile::where('role', UserRole::Learner)->count()` dan `LearnerLessonProgress::where('status', 'completed')->count()`) berjalan read-only tanpa transaksi tulis.

##### 3. `app/Http/Controllers/Admin/UnitController.php` `[BARU]`

Buat berkas `app/Http/Controllers/Admin/UnitController.php` dengan isi lengkap berikut:

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Unit;
use App\Models\UnitQuiz;
use App\Models\Vocabulary;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class UnitController extends Controller
{
    public function index(): Response
    {
        $units = Unit::with([
            'lessons' => fn ($q) => $q->orderBy('order_number'),
            'quiz' => fn ($q) => $q->select(['id', 'unit_id', 'title', 'status', 'content_version'])->withCount('questions'),
        ])
            ->orderBy('order_number')
            ->get()
            ->map(fn (Unit $unit) => [
                'id' => $unit->id,
                'title' => $unit->title,
                'description' => $unit->description,
                'order_number' => $unit->order_number,
                'status' => $unit->status->value,
                'quiz' => $unit->quiz ? [
                    'id' => $unit->quiz->id,
                    'title' => $unit->quiz->title,
                    'status' => $unit->quiz->status->value,
                    'content_version' => $unit->quiz->content_version,
                    'questions_count' => (int) ($unit->quiz->questions_count ?? 0),
                ] : null,
                'lessons' => $unit->lessons->map(fn (Lesson $lesson) => [
                    'id' => $lesson->id,
                    'title' => $lesson->title,
                    'order_number' => $lesson->order_number,
                    'content_version' => $lesson->content_version,
                    'status' => $lesson->status->value,
                ])->values(),
            ]);

        return Inertia::render('Admin/Units', [
            'units' => $units,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
        ]);

        $nextOrder = DB::transaction(function () use ($validated) {
            $nextOrder = (int) Unit::max('order_number') + 1;

            $unit = Unit::create([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'order_number' => $nextOrder,
                'status' => ContentStatus::Published,
            ]);

            UnitQuiz::create([
                'unit_id' => $unit->id,
                'title' => "Kuis Bagian {$nextOrder}: {$validated['title']}",
                'description' => "Evaluasi pemahaman seluruh materi pada Bagian {$nextOrder}.",
                'passing_score' => 75.00,
                'content_version' => 1,
                'status' => ContentStatus::Draft,
            ]);

            return $nextOrder;
        });

        return back()->with('success', "Bagian {$nextOrder} berhasil ditambahkan.");
    }

    public function update(Request $request, Unit $unit): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
        ]);

        $unit->update([
            'title' => trim($validated['title']),
            'description' => isset($validated['description']) && trim($validated['description']) !== ''
                ? trim($validated['description'])
                : null,
        ]);

        return back()->with('success', "Bagian {$unit->order_number} berhasil diperbarui.");
    }

    public function storeLesson(Request $request, Unit $unit): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'objective' => ['nullable', 'string'],
            'order_number' => ['nullable', 'integer', 'min:1'],
        ]);

        $orderNumber = $validated['order_number'] ?? ((int) $unit->lessons()->max('order_number') + 1);

        if ($unit->lessons()->where('order_number', $orderNumber)->exists()) {
            return back()->withErrors([
                'order_number' => "Nomor urut pelajaran {$orderNumber} sudah digunakan pada bagian ini.",
            ]);
        }

        $lesson = $unit->lessons()->create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'objective' => $validated['objective'] ?? null,
            'order_number' => $orderNumber,
            'content_version' => 1,
            'status' => ContentStatus::Draft,
        ]);

        return redirect()
            ->route('admin.lessons.edit', $lesson)
            ->with('success', 'Pelajaran draf baru berhasil ditambahkan.');
    }

    public function destroy(Unit $unit): RedirectResponse
    {
        if (Unit::count() <= 1) {
            return back()->withErrors([
                'unit' => 'Minimal harus ada 1 bagian di kurikulum.',
            ]);
        }

        DB::transaction(function () use ($unit) {
            Vocabulary::whereIn('first_lesson_id', $unit->lessons()->pluck('id'))->delete();
            $unit->delete();

            Unit::orderBy('order_number')->get()->each(function (Unit $remaining, int $index) {
                $targetOrder = $index + 1;
                if ($remaining->order_number !== $targetOrder) {
                    $remaining->update(['order_number' => $targetOrder]);
                }
            });
        });

        return back()->with('success', 'Bagian berhasil dihapus.');
    }

    public function destroyLesson(Lesson $lesson): RedirectResponse
    {
        DB::transaction(function () use ($lesson) {
            $unit = $lesson->unit;
            Vocabulary::where('first_lesson_id', $lesson->id)->delete();
            $lesson->delete();

            $unit->lessons()->orderBy('order_number')->get()->each(function (Lesson $remaining, int $index) {
                $targetOrder = $index + 1;
                if ($remaining->order_number !== $targetOrder) {
                    $remaining->update(['order_number' => $targetOrder]);
                }
            });
        });

        return back()->with('success', 'Pelajaran berhasil dihapus.');
    }
}
```

**Penjelasan Kode — `app/Http/Controllers/Admin/UnitController.php`**
- **Fungsi & Tujuan:** Mengelola struktur kurikulum (daftar Bagian, tambah/ubah/hapus Bagian, serta tambah/hapus Pelajaran di dalam Bagian).
- **Penjelasan Kode:**
  - `index()`: Memuat seluruh `Unit` berurutan beserta pelajaran dan ringkasan `quiz` (termasuk `questions_count`) lalu memproyeksikannya menjadi payload terstruktur untuk `Admin/Units`.
  - `store()`: Menambahkan Bagian baru pada `order_number` berikutnya (`max + 1`) sekaligus membuat satu baris `UnitQuiz` pendamping berstatus `ContentStatus::Draft` dengan `passing_score = 75.00`.
  - `update()`: Memperbarui `title` (di-`trim`) dan `description` milik `Unit`.
  - `storeLesson()`: Memvalidasi keunikan `order_number` dalam satu Bagian, membuat `Lesson` baru berstatus `Draft`, lalu langsung mengarahkan Admin ke `admin.lessons.edit`.
  - `destroy()` & `destroyLesson()`: Melindungi konsistensi data dengan menolak penghapusan Bagian terakhir (`Unit::count() <= 1`), menghapus kosakata terkait (`first_lesson_id`), lalu menata ulang `order_number` item yang tersisa agar selalu berurutan `1..N`.
- **Breakdown Query & Skema/Transaksi:**
  - `index()`: `Unit::with(['lessons' => ..., 'quiz' => fn ($q) => $q->select(...)->withCount('questions')])->orderBy('order_number')->get()` mencegah N+1 query sekaligus menghitung jumlah soal kuis melalui subquery `withCount`.
  - `store()`, `destroy()`, dan `destroyLesson()`: Memakai `DB::transaction()` agar pembuatan `Unit` + `UnitQuiz` serta penghapusan + pembersihan `Vocabulary` + *re-indexing* `order_number` selalu bersifat atomik.

##### 4. `app/Http/Controllers/Admin/LessonBuilderController.php` `[BARU]`

Buat berkas `app/Http/Controllers/Admin/LessonBuilderController.php` dengan isi lengkap berikut:

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ActivityType;
use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveQuestionRequest;
use App\Models\Lesson;
use App\Models\LessonActivity;
use App\Models\LessonQuestion;
use App\Models\MaterialExample;
use App\Models\Vocabulary;
use App\Services\ContentValidationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class LessonBuilderController extends Controller
{
    public function __construct(private ContentValidationService $validationService)
    {
    }

    public function edit(Lesson $lesson): Response
    {
        $lesson->load([
            'unit:id,title,order_number',
            'activities' => fn ($q) => $q->orderBy('order_number'),
            'activities.material.vocabularies',
            'activities.material.examples',
            'activities.questions.answerKey',
        ]);

        $activities = $lesson->activities->map(fn (LessonActivity $activity) => [
            'id' => $activity->id,
            'activity_type' => $activity->activity_type->value,
            'title' => $activity->title,
            'instruction' => $activity->instruction,
            'order_number' => $activity->order_number,
            'is_required' => $activity->is_required,
            'material' => $activity->material ? [
                'id' => $activity->material->id,
                'content' => $activity->material->content,
                'explanation' => $activity->material->explanation,
                'estimated_duration' => $activity->material->estimated_duration,
                'vocabularies' => $activity->material->vocabularies->map(fn (Vocabulary $v) => [
                    'id' => $v->id,
                    'pasan_word' => $v->pasan_word,
                    'indonesian_meaning' => $v->indonesian_meaning,
                    'category' => $v->category,
                    'source_note' => $v->source_note,
                    'validation_status' => $v->validation_status->value,
                ])->values(),
                'examples' => $activity->material->examples->map(fn (MaterialExample $ex) => [
                    'id' => $ex->id,
                    'pasan_text' => $ex->pasan_text,
                    'indonesian_translation' => $ex->indonesian_translation,
                    'order_number' => $ex->order_number,
                ])->values(),
            ] : null,
            'questions' => $activity->questions->map(fn (LessonQuestion $q) => [
                'id' => $q->id,
                'question_type' => $q->question_type->value,
                'question_text' => $q->question_text,
                'question_data' => $q->question_data,
                'answer_key' => $q->answerKey?->answer_key ?? [],
                'explanation' => $q->explanation,
                'points' => $q->points,
                'order_number' => $q->order_number,
            ])->values(),
        ])->values();

        return Inertia::render('Admin/LessonBuilder', [
            'lesson' => [
                'id' => $lesson->id,
                'unit_id' => $lesson->unit_id,
                'unit_title' => $lesson->unit?->title,
                'unit_order' => $lesson->unit?->order_number,
                'title' => $lesson->title,
                'description' => $lesson->description,
                'objective' => $lesson->objective,
                'order_number' => $lesson->order_number,
                'content_version' => $lesson->content_version,
                'status' => $lesson->status->value,
            ],
            'activities' => $activities,
        ]);
    }

    public function update(Request $request, Lesson $lesson): RedirectResponse
    {
        $this->validationService->prepareForEdit($lesson);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'objective' => ['nullable', 'string'],
        ]);

        $lesson->update($validated);

        return back()->with('success', 'Identitas pelajaran berhasil diperbarui.');
    }

    public function storeActivity(Request $request, Lesson $lesson): RedirectResponse
    {
        $this->validationService->prepareForEdit($lesson);

        $validated = $request->validate([
            'activity_type' => ['required', Rule::enum(ActivityType::class)],
            'title' => ['required', 'string', 'max:200'],
            'instruction' => ['nullable', 'string'],
            'is_required' => ['boolean'],
        ]);

        DB::transaction(function () use ($lesson, $validated) {
            $nextOrder = (int) $lesson->activities()->max('order_number') + 1;
            $activity = $lesson->activities()->create([
                'activity_type' => $validated['activity_type'],
                'title' => $validated['title'],
                'instruction' => $validated['instruction'] ?? null,
                'order_number' => $nextOrder,
                'is_required' => $validated['is_required'] ?? true,
            ]);

            if ($activity->activity_type === ActivityType::Material) {
                $activity->material()->create([
                    'content' => '',
                    'explanation' => null,
                    'estimated_duration' => 60,
                ]);
            }
        });

        return back()->with('success', 'Aktivitas baru berhasil ditambahkan.');
    }

    public function destroyActivity(LessonActivity $activity): RedirectResponse
    {
        $lesson = $activity->lesson;
        $this->validationService->prepareForEdit($lesson);

        DB::transaction(function () use ($activity, $lesson) {
            $activity->delete();
            $remaining = $lesson->activities()->orderBy('order_number')->get();
            foreach ($remaining as $index => $item) {
                $item->update(['order_number' => $index + 1]);
            }
        });

        return back()->with('success', 'Aktivitas berhasil dihapus.');
    }

    public function reorderActivities(Request $request, Lesson $lesson): RedirectResponse
    {
        $this->validationService->prepareForEdit($lesson);

        $validated = $request->validate([
            'ordered_ids' => ['required', 'array', 'min:1'],
            'ordered_ids.*' => ['required', 'uuid'],
        ]);

        DB::transaction(function () use ($lesson, $validated) {
            foreach ($validated['ordered_ids'] as $index => $activityId) {
                $lesson->activities()
                    ->where('id', $activityId)
                    ->update(['order_number' => $index + 1]);
            }
        });

        return back()->with('success', 'Urutan aktivitas berhasil disimpan.');
    }

    public function updateMaterial(Request $request, LessonActivity $activity): RedirectResponse
    {
        if ($activity->activity_type !== ActivityType::Material) {
            throw ValidationException::withMessages([
                'activity' => 'Konten materi hanya dapat disimpan pada aktivitas bertipe Materi.',
            ]);
        }

        $lesson = $activity->lesson;
        $this->validationService->prepareForEdit($lesson);

        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:200'],
            'instruction' => ['nullable', 'string'],
            'content' => ['required', 'string'],
            'explanation' => ['nullable', 'string'],
            'estimated_duration' => ['nullable', 'integer', 'min:10'],
            'vocabularies' => ['array'],
            'vocabularies.*.pasan_word' => ['required', 'string', 'max:200'],
            'vocabularies.*.indonesian_meaning' => ['required', 'string', 'max:255'],
            'vocabularies.*.category' => ['nullable', 'string', 'max:100'],
            'vocabularies.*.source_note' => ['nullable', 'string'],
            'examples' => ['array'],
            'examples.*.pasan_text' => ['required', 'string'],
            'examples.*.indonesian_translation' => ['required', 'string'],
        ]);

        DB::transaction(function () use ($activity, $lesson, $validated) {
            $activityUpdates = [];
            if (! empty($validated['title'])) {
                $activityUpdates['title'] = $validated['title'];
            }
            if (array_key_exists('instruction', $validated)) {
                $activityUpdates['instruction'] = $validated['instruction'] ?: null;
            }
            if ($activityUpdates !== []) {
                $activity->update($activityUpdates);
            }

            $material = $activity->material()->updateOrCreate(
                ['activity_id' => $activity->id],
                [
                    'content' => $validated['content'],
                    'explanation' => $validated['explanation'] ?? null,
                    'estimated_duration' => $validated['estimated_duration'] ?? 60,
                ]
            );

            $existingPivotIds = $material->vocabularies()->pluck('material_vocabularies.id', 'vocabularies.id');
            $syncVocabs = [];
            foreach ($validated['vocabularies'] ?? [] as $index => $vocabData) {
                $vocab = Vocabulary::firstOrCreate(
                    [
                        'first_lesson_id' => $lesson->id,
                        'pasan_word' => trim($vocabData['pasan_word']),
                        'indonesian_meaning' => trim($vocabData['indonesian_meaning']),
                    ],
                    [
                        'unit_id' => $lesson->unit_id,
                        'category' => $vocabData['category'] ?? null,
                        'source_note' => $vocabData['source_note'] ?? null,
                        'validation_status' => ContentStatus::Draft,
                    ]
                );
                $syncVocabs[$vocab->id] = [
                    'id' => $existingPivotIds[$vocab->id] ?? Str::uuid()->toString(),
                    'order_number' => $index + 1,
                ];
            }
            $material->vocabularies()->sync($syncVocabs);

            $material->examples()->delete();
            foreach ($validated['examples'] ?? [] as $index => $exampleData) {
                $material->examples()->create([
                    'pasan_text' => $exampleData['pasan_text'],
                    'indonesian_translation' => $exampleData['indonesian_translation'],
                    'order_number' => $index + 1,
                ]);
            }
        });

        return back()->with('success', 'Materi, kosakata, dan contoh kalimat berhasil disimpan.');
    }

    public function storeQuestion(SaveQuestionRequest $request, LessonActivity $activity): RedirectResponse
    {
        if ($activity->activity_type !== ActivityType::Exercise) {
            throw ValidationException::withMessages([
                'activity' => 'Soal latihan hanya dapat ditambahkan pada aktivitas bertipe Latihan.',
            ]);
        }

        $lesson = $activity->lesson;
        $this->validationService->prepareForEdit($lesson);

        $validated = $request->validated();

        DB::transaction(function () use ($activity, $validated) {
            $nextOrder = (int) $activity->questions()->max('order_number') + 1;
            $question = $activity->questions()->create([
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

        return back()->with('success', 'Soal latihan berhasil ditambahkan.');
    }

    public function updateQuestion(SaveQuestionRequest $request, LessonQuestion $question): RedirectResponse
    {
        $lesson = $question->activity->lesson;
        $this->validationService->prepareForEdit($lesson);

        $validated = $request->validated();

        DB::transaction(function () use ($question, $validated) {
            $question->update([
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

        return back()->with('success', 'Soal latihan berhasil diperbarui.');
    }

    public function destroyQuestion(LessonQuestion $question): RedirectResponse
    {
        $activity = $question->activity;
        $lesson = $activity->lesson;
        $this->validationService->prepareForEdit($lesson);

        DB::transaction(function () use ($question, $activity) {
            $question->delete();
            $remaining = $activity->questions()->orderBy('order_number')->get();
            foreach ($remaining as $index => $item) {
                $item->update(['order_number' => $index + 1]);
            }
        });

        return back()->with('success', 'Soal latihan berhasil dihapus.');
    }

    public function publish(Lesson $lesson): RedirectResponse
    {
        $this->validationService->publish($lesson);

        return back()->with('success', 'Pelajaran berhasil diterbitkan ke Pelajar.');
    }

    public function unpublish(Lesson $lesson): RedirectResponse
    {
        $this->validationService->unpublish($lesson);

        return back()->with('success', 'Pelajaran dikembalikan ke status Draf.');
    }
}
```

**Penjelasan Kode — `app/Http/Controllers/Admin/LessonBuilderController.php`**
- **Fungsi & Tujuan:** Controller *thin* untuk halaman penyusunan Pelajaran terpadu (`/admin/lessons/{lesson}`) yang menangani identitas pelajaran, aktivitas materi/latihan, kosakata & contoh kalimat, soal 4 tipe + kunci jawaban, serta aksi penerbitan langsung dan penarikan ke draf.
- **Penjelasan Kode:**
  - `edit(Lesson $lesson)`: Memuat relasi lengkap pelajaran (unit, aktivitas berurutan, materi, kosakata, contoh kalimat, serta soal + `answerKey`) lalu merender `Admin/LessonBuilder`.
  - Seluruh aksi mutasi (`update`, `storeActivity`, `destroyActivity`, `reorderActivities`, `updateMaterial`, `storeQuestion`, `updateQuestion`, `destroyQuestion`) memanggil `$this->validationService->prepareForEdit($lesson)` sehingga pelajaran `published` otomatis naik versi (`content_version + 1`) dan kembali ke `draft` ketika disunting.
  - `updateMaterial()` dan `storeQuestion()` menjaga batas tipe aktivitas: materi hanya boleh di `ActivityType::Material`, soal hanya boleh di `ActivityType::Exercise`.
  - `publish()` dan `unpublish()` mendelegasikan validasi kelengkapan dan transisi status ke `ContentValidationService`.
- **Breakdown Query & Skema/Transaksi:**
  - `edit()`: Memanggil `$lesson->load([...])` termasuk `activities.questions.answerKey` (diperbolehkan khusus di sisi Admin karena Admin adalah penyusun kunci jawaban).
  - `storeActivity()`, `destroyActivity()`, `reorderActivities()`, `updateMaterial()`, `storeQuestion()`, `updateQuestion()`, `destroyQuestion()`: Seluruhnya berjalan di dalam `DB::transaction()`. Khusus `updateMaterial()`, kosakata dibuat/diambil lewat `Vocabulary::firstOrCreate(['first_lesson_id' => $lesson->id, ...])`, ID pivot UUID pada `material_vocabularies` dipertahankan bila sudah ada lewat `$existingPivotIds` atau dibuat baru dengan `Str::uuid()->toString()`, lalu disinkronkan via `$material->vocabularies()->sync($syncVocabs)` diikuti penggantian contoh kalimat.

---

### Task 7.5: `SaveQuestionRequest`, Policy Admin & `ContentValidationService`

#### Tujuan dan Konsep

Seluruh rute pengelolaan kurikulum dan kuis harus terlindungi oleh otorisasi sisi server (`Policy`) serta aturan bisnis yang terpusat di `app/Services/`:

1. **`LessonPolicy` & `QuizPolicy`:** Memastikan hanya pengguna aktif (`is_active = true`) dengan peran `UserRole::Admin` yang dapat mengelola (`manage`) maupun menguji pratinjau (`preview`) pelajaran dan kuis bagian.
2. **`ContentValidationService`:** Menegakkan alur penerbitan konten langsung (`draft ⇄ published`) tanpa antrean tinjauan terpisah: menaikkan versi otomatis + reset ke `draft` ketika konten `published` disunting (`bumpVersionIfPublished` dan `prepareForEdit`), memvalidasi kelengkapan konten langsung di server sebelum menerbitkan (`publish`: `Lesson` wajib memiliki minimal 1 aktivitas dan setiap aktivitas latihan minimal 1 soal; `UnitQuiz` wajib memiliki 15–20 soal dengan `primary_lesson_id` di bagian yang sama), mengembalikan konten terbit ke draf (`unpublish`), serta menyinkronkan status kosakata materi (`syncLessonVocabulariesStatus`).
3. **`SaveQuestionRequest`:** Memvalidasi struktur JSON `question_data` dan `answer_key` untuk keempat tipe soal terstruktur, serta memvalidasi kepemilikan `primary_lesson_id` di bagian yang sama ketika menyimpan soal Kuis Bagian.

#### Berkas yang Dibuat atau Diubah

- `app/Policies/LessonPolicy.php` `[BARU]`
- `app/Policies/QuizPolicy.php` `[BARU]`
- `app/Services/ContentValidationService.php` `[BARU]`
- `app/Http/Requests/Admin/SaveQuestionRequest.php` `[BARU]`

#### Langkah dan Kode Lengkap

##### 1. `app/Http/Requests/Admin/SaveQuestionRequest.php` `[BARU]`

Buat berkas `app/Http/Requests/Admin/SaveQuestionRequest.php` dengan isi lengkap berikut:

```php
<?php

namespace App\Http\Requests\Admin;

use App\Enums\QuestionType;
use App\Models\QuizQuestion;
use App\Models\UnitQuiz;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SaveQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'question_type' => ['required', Rule::enum(QuestionType::class)],
            'question_text' => ['required', 'string'],
            'question_data' => ['required', 'array'],
            'answer_key' => ['required', 'array'],
            'explanation' => ['nullable', 'string'],
            'points' => ['required', 'numeric', 'min:1', 'max:100'],
        ];

        $unitId = $this->resolveQuizUnitId();
        if ($unitId !== null) {
            $rules['primary_lesson_id'] = [
                'required',
                'uuid',
                Rule::exists('lessons', 'id')->where(fn ($q) => $q->where('unit_id', $unitId)),
            ];
        }

        $type = QuestionType::tryFrom((string) $this->input('question_type'));

        if ($type === QuestionType::MultipleChoice) {
            $rules['question_data.options'] = ['required', 'array', 'min:2', 'max:6'];
            $rules['question_data.options.*.id'] = ['required', 'string', 'max:10'];
            $rules['question_data.options.*.label'] = ['required', 'string', 'max:255'];
            $rules['answer_key.correct_option'] = ['required', 'string'];
        } elseif ($type === QuestionType::WordOrder) {
            $rules['question_data.words'] = ['required', 'array', 'min:2', 'max:12'];
            $rules['question_data.words.*.id'] = ['required', 'string', 'max:10'];
            $rules['question_data.words.*.text'] = ['required', 'string', 'max:120'];
            $rules['answer_key.correct_order'] = ['required', 'array', 'min:2'];
            $rules['answer_key.correct_order.*'] = ['required', 'string', 'max:10'];
        } elseif ($type === QuestionType::Matching) {
            $rules['question_data.left_items'] = ['required', 'array', 'min:2', 'max:8'];
            $rules['question_data.left_items.*.id'] = ['required', 'string', 'max:10'];
            $rules['question_data.left_items.*.text'] = ['required', 'string', 'max:255'];
            $rules['question_data.right_items'] = ['required', 'array', 'min:2', 'max:8'];
            $rules['question_data.right_items.*.id'] = ['required', 'string', 'max:10'];
            $rules['question_data.right_items.*.text'] = ['required', 'string', 'max:255'];
            $rules['answer_key.pairs'] = ['required', 'array', 'min:2'];
            $rules['answer_key.pairs.*'] = ['required', 'string'];
        } elseif ($type === QuestionType::FillBlank) {
            $rules['question_data.template'] = ['required', 'string'];
            $rules['question_data.choices'] = ['required', 'array', 'min:2', 'max:6'];
            $rules['question_data.choices.*.id'] = ['required', 'string', 'max:10'];
            $rules['question_data.choices.*.label'] = ['required', 'string', 'max:255'];
            $rules['answer_key.correct_choice'] = ['required', 'string'];
        }

        return $rules;
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $type = QuestionType::tryFrom((string) $this->input('question_type'));
                if ($type === null) {
                    return;
                }

                if ($type === QuestionType::MultipleChoice) {
                    $this->validateMultipleChoice($validator);
                } elseif ($type === QuestionType::WordOrder) {
                    $this->validateWordOrder($validator);
                } elseif ($type === QuestionType::Matching) {
                    $this->validateMatching($validator);
                } elseif ($type === QuestionType::FillBlank) {
                    $this->validateFillBlank($validator);
                }
            },
        ];
    }

    private function resolveQuizUnitId(): ?string
    {
        $quiz = $this->route('quiz');
        if ($quiz instanceof UnitQuiz) {
            return $quiz->unit_id;
        }

        $question = $this->route('question');
        if ($question instanceof QuizQuestion) {
            return $question->quiz?->unit_id;
        }

        return null;
    }

    private function validateMultipleChoice(Validator $validator): void
    {
        $options = $this->input('question_data.options', []);
        if (! is_array($options)) {
            return;
        }

        $optionIds = array_map(fn ($opt) => (string) ($opt['id'] ?? ''), $options);
        if (count($optionIds) !== count(array_unique($optionIds))) {
            $validator->errors()->add('question_data.options', 'Setiap opsi jawaban harus memiliki ID yang unik.');
        }

        $correct = (string) $this->input('answer_key.correct_option', '');
        if ($correct !== '' && ! in_array($correct, $optionIds, true)) {
            $validator->errors()->add('answer_key.correct_option', 'Kunci jawaban harus merujuk ke salah satu ID opsi yang tersedia.');
        }
    }

    private function validateWordOrder(Validator $validator): void
    {
        $words = $this->input('question_data.words', []);
        $correctOrder = $this->input('answer_key.correct_order', []);

        if (! is_array($words) || ! is_array($correctOrder)) {
            return;
        }

        $wordIds = array_map(fn ($word) => (string) ($word['id'] ?? ''), $words);
        if (count($wordIds) !== count(array_unique($wordIds))) {
            $validator->errors()->add('question_data.words', 'Setiap balok kata harus memiliki ID yang unik.');
        }

        $normalizedOrder = array_map('strval', $correctOrder);
        if (count($normalizedOrder) !== count(array_unique($normalizedOrder))) {
            $validator->errors()->add('answer_key.correct_order', 'Setiap balok kata pada kunci urutan hanya boleh digunakan satu kali.');

            return;
        }

        foreach ($normalizedOrder as $wordId) {
            if (! in_array($wordId, $wordIds, true)) {
                $validator->errors()->add('answer_key.correct_order', 'Kunci urutan harus merujuk ke ID balok kata yang tersedia.');

                return;
            }
        }
    }

    private function validateMatching(Validator $validator): void
    {
        $leftItems = $this->input('question_data.left_items', []);
        $rightItems = $this->input('question_data.right_items', []);
        $pairs = $this->input('answer_key.pairs', []);

        if (! is_array($leftItems) || ! is_array($rightItems) || ! is_array($pairs)) {
            return;
        }

        if (count($leftItems) !== count($rightItems)) {
            $validator->errors()->add('question_data.right_items', 'Jumlah item kiri dan kanan harus sama.');
            return;
        }

        $leftIds = array_map(fn ($item) => (string) ($item['id'] ?? ''), $leftItems);
        $rightIds = array_map(fn ($item) => (string) ($item['id'] ?? ''), $rightItems);

        if (count($leftIds) !== count(array_unique($leftIds))) {
            $validator->errors()->add('question_data.left_items', 'Setiap item kiri harus memiliki ID yang unik.');
        }

        if (count($rightIds) !== count(array_unique($rightIds))) {
            $validator->errors()->add('question_data.right_items', 'Setiap item kanan harus memiliki ID yang unik.');
        }

        if (count($pairs) !== count($leftIds)) {
            $validator->errors()->add('answer_key.pairs', 'Setiap item kiri harus dipasangkan tepat satu ke item kanan.');
            return;
        }

        $usedRightIds = [];
        foreach ($leftIds as $leftId) {
            if (! array_key_exists($leftId, $pairs)) {
                $validator->errors()->add('answer_key.pairs', "Pasangan kunci untuk {$leftId} belum ditentukan.");
                return;
            }

            $targetRightId = (string) $pairs[$leftId];
            if (! in_array($targetRightId, $rightIds, true)) {
                $validator->errors()->add('answer_key.pairs', "Target pasangan {$targetRightId} untuk {$leftId} tidak valid.");
                return;
            }

            if (in_array($targetRightId, $usedRightIds, true)) {
                $validator->errors()->add('answer_key.pairs', 'Setiap item kanan hanya boleh menjadi pasangan untuk satu item kiri.');
                return;
            }

            $usedRightIds[] = $targetRightId;
        }
    }

    private function validateFillBlank(Validator $validator): void
    {
        $template = (string) $this->input('question_data.template', '');
        if ($template !== '' && ! str_contains($template, '___')) {
            $validator->errors()->add('question_data.template', 'Kalimat rumpang wajib menyertakan tanda ___ untuk bagian yang kosong.');
        }

        $choices = $this->input('question_data.choices', []);
        if (! is_array($choices)) {
            return;
        }

        $choiceIds = array_map(fn ($ch) => (string) ($ch['id'] ?? ''), $choices);
        if (count($choiceIds) !== count(array_unique($choiceIds))) {
            $validator->errors()->add('question_data.choices', 'Setiap pilihan pengisi harus memiliki ID yang unik.');
        }

        $correct = (string) $this->input('answer_key.correct_choice', '');
        if ($correct !== '' && ! in_array($correct, $choiceIds, true)) {
            $validator->errors()->add('answer_key.correct_choice', 'Kunci jawaban harus merujuk ke salah satu ID pilihan yang tersedia.');
        }
    }
}
```

**Penjelasan Kode — `app/Http/Requests/Admin/SaveQuestionRequest.php`**
- **Fungsi & Tujuan:** `FormRequest` terpadu yang memvalidasi seluruh payload soal baik untuk `LessonQuestion` maupun `QuizQuestion` sehingga soal cacat atau kunci jawaban yatim tidak pernah tersimpan ke database.
- **Penjelasan Kode:**
  - `rules()`: Memvalidasi field dasar (`question_type` memakai `Rule::enum(QuestionType::class)`, `question_text`, `question_data`, `answer_key`, `points` 1–100) serta struktur nested spesifik per tipe soal.
  - `resolveQuizUnitId()`: Mendeteksi apakah request berasal dari rute kuis (`$this->route('quiz')` atau `$this->route('question')` bertipe `QuizQuestion`). Jika ya, mewajibkan `primary_lesson_id` berasal dari `unit_id` yang sama.
  - `after()`: Menjalankan validasi semantik lintas-field per tipe soal: keunikan ID & validitas `correct_option` (`validateMultipleChoice`), keunikan ID balok kata & validitas tanpa duplikasi pada `correct_order` (`validateWordOrder`), pemetaan bijektif 1-ke-1 kiri-kanan pada `matching` (`validateMatching`), dan wajib adanya penanda `___` pada `fill_blank` (`validateFillBlank`).
- **Breakdown Query & Skema/Transaksi:**
  - `Rule::exists('lessons', 'id')->where(fn ($q) => $q->where('unit_id', $unitId))`: Mengeksekusi `SELECT COUNT(*)` ke tabel `lessons` untuk memastikan `primary_lesson_id` benar-benar milik bagian kuis bersangkutan. Tidak ada transaksi tulis pada `FormRequest` ini.
##### 2. `app/Policies/LessonPolicy.php` `[BARU]`

Buat berkas `app/Policies/LessonPolicy.php` dengan isi lengkap berikut:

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
- **Fungsi & Tujuan:** Kebijakan otorisasi Laravel (*Policy*) untuk mengatur hak pengelolaan pelajaran di Panel Admin dan hak akses pratinjau pelajaran tanpa menyimpan progres.
- **Penjelasan Kode:**
  - `manage(User $user)`: Memastikan pengguna memiliki profil aktif (`$user->profile?->is_active`) dan berperan `UserRole::Admin` sebelum diizinkan mengelola pelajaran.
  - `preview(User $user)`: Mengizinkan pengguna aktif dengan peran `UserRole::Admin` untuk membuka Mode Pratinjau pelajaran (`/preview`).
- **Breakdown Query & Skema/Transaksi:** Mengakses relasi `$user->profile` untuk membaca atribut `is_active` dan `role` pada pemeriksaan otorisasi di server (tanpa transaksi tulis).

##### 3. `app/Policies/QuizPolicy.php` `[BARU]`

Buat berkas `app/Policies/QuizPolicy.php` dengan isi lengkap berikut:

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
- **Fungsi & Tujuan:** Kebijakan otorisasi Laravel untuk mengatur hak pengelolaan Kuis Bagian serta hak simulasi pratinjau kuis oleh Admin.
- **Penjelasan Kode:**
  - `manage(User $user)` dan `preview(User $user)`: Keduanya mengembalikan `true` hanya jika `$user->profile?->is_active` bernilai benar dan peran profil adalah `UserRole::Admin`.
- **Breakdown Query & Skema/Transaksi:** Membaca relasi `$user->profile` untuk mengevaluasi `is_active` dan `role` pada sisi server (tanpa operasi tulis).

##### 4. `app/Services/ContentValidationService.php` `[BARU]`

Buat berkas `app/Services/ContentValidationService.php` dengan isi lengkap berikut:

```php
<?php

namespace App\Services;

use App\Enums\ActivityType;
use App\Enums\ContentStatus;
use App\Models\Lesson;
use App\Models\UnitQuiz;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ContentValidationService
{
    public function bumpVersionIfPublished(Lesson|UnitQuiz $model): void
    {
        if ($model->status !== ContentStatus::Published) {
            return;
        }

        DB::transaction(function () use ($model) {
            $model->update([
                'content_version' => $model->content_version + 1,
                'status' => ContentStatus::Draft,
            ]);
        });
    }

    public function prepareForEdit(Lesson|UnitQuiz $model): void
    {
        $this->bumpVersionIfPublished($model);
    }

    public function publish(Lesson|UnitQuiz $model): void
    {
        if ($model instanceof Lesson) {
            $activities = $model->activities()->withCount('questions')->get();

            if ($activities->isEmpty()) {
                throw ValidationException::withMessages([
                    'activities' => 'Pelajaran wajib memiliki minimal 1 aktivitas sebelum diterbitkan.',
                ]);
            }

            $emptyExercise = $activities->first(
                fn ($activity) => $activity->activity_type === ActivityType::Exercise && $activity->questions_count < 1
            );

            if ($emptyExercise) {
                throw ValidationException::withMessages([
                    'questions' => "Aktivitas latihan \"{$emptyExercise->title}\" wajib memiliki minimal 1 soal sebelum diterbitkan.",
                ]);
            }
        }

        if ($model instanceof UnitQuiz) {
            $questions = $model->questions()->with('primaryLesson:id,unit_id')->get();
            $count = $questions->count();

            if ($count < 15 || $count > 20) {
                throw ValidationException::withMessages([
                    'questions' => "Kuis Bagian wajib memiliki 15 sampai 20 soal sebelum diterbitkan (saat ini: {$count} soal).",
                ]);
            }

            $invalidLesson = $questions->first(
                fn ($q) => ! $q->primaryLesson || $q->primaryLesson->unit_id !== $model->unit_id
            );

            if ($invalidLesson) {
                throw ValidationException::withMessages([
                    'primary_lesson_id' => 'Setiap soal kuis wajib dipetakan ke satu pelajaran di bagian yang sama.',
                ]);
            }
        }

        DB::transaction(function () use ($model) {
            $model->update(['status' => ContentStatus::Published]);

            if ($model instanceof Lesson) {
                $this->syncLessonVocabulariesStatus($model, ContentStatus::Published);
            }
        });
    }

    public function unpublish(Lesson|UnitQuiz $model): void
    {
        DB::transaction(function () use ($model) {
            $model->update(['status' => ContentStatus::Draft]);

            if ($model instanceof Lesson) {
                $this->syncLessonVocabulariesStatus($model, ContentStatus::Draft);
            }
        });
    }

    private function syncLessonVocabulariesStatus(Lesson $lesson, ContentStatus $targetStatus): void
    {
        $lesson->loadMissing('activities.material.vocabularies');

        foreach ($lesson->activities as $activity) {
            if (! $activity->material) {
                continue;
            }

            foreach ($activity->material->vocabularies as $vocab) {
                $vocab->update(['validation_status' => $targetStatus]);
            }
        }
    }
}
```

**Penjelasan Kode — `app/Services/ContentValidationService.php`**
- **Fungsi & Tujuan:** Pusat logika domain untuk siklus hidup penerbitan langsung (`draft ⇄ published`) dan validasi kelengkapan konten (`Lesson` dan `UnitQuiz`) di sisi server.
- **Penjelasan Kode:**
  - `bumpVersionIfPublished(Lesson|UnitQuiz $model)`: Mengembalikan lebih awal bila status bukan `Published`; jika `Published`, menaikkan `content_version` sebesar `1` dan mengembalikan `status` ke `ContentStatus::Draft` agar revisi konten terbit perlu diterbitkan ulang dan tercatat sebagai versi baru di `learner_lesson_progress`.
  - `prepareForEdit(Lesson|UnitQuiz $model)`: Helper yang dipanggil sebelum aksi mutasi Admin di `LessonBuilderController` (dan `Admin\QuizController` di Modul 08) untuk menjalankan `bumpVersionIfPublished()`.
  - `publish(Lesson|UnitQuiz $model)`: Memvalidasi kelengkapan konten secara langsung sebelum menerbitkan:
    - Untuk `Lesson`: wajib memiliki minimal 1 aktivitas (`'activities'`) dan setiap aktivitas bertipe `ActivityType::Exercise` wajib memiliki `questions_count >= 1` (`'questions'`).
    - Untuk `UnitQuiz`: wajib memiliki 15–20 soal (`'questions'`) dan setiap soal wajib memetakan `primary_lesson_id` di `unit_id` yang sama (`'primary_lesson_id'`).
  - `unpublish(Lesson|UnitQuiz $model)`: Mengembalikan status `Lesson` atau `UnitQuiz` ke `ContentStatus::Draft` tanpa menaikkan `content_version`, serta mengembalikan status kosakata materinya ke `Draft`.
  - `syncLessonVocabulariesStatus(Lesson $lesson, ContentStatus $targetStatus)`: Menyelaraskan `validation_status` seluruh kosakata pada aktivitas materi milik `Lesson` ke `Published` saat terbit atau `Draft` saat dikembalikan ke draf.
- **Breakdown Query & Skema/Transaksi:**
  - `publish()` pada `Lesson` memakai `$model->activities()->withCount('questions')->get()` untuk memeriksa jumlah soal per aktivitas latihan dalam satu query efisien; pada `UnitQuiz` memakai `$model->questions()->with('primaryLesson:id,unit_id')->get()`.
  - `bumpVersionIfPublished()`, `publish()`, dan `unpublish()` membungkus perubahan status model serta sinkronisasi `vocabularies` di dalam `DB::transaction()` agar selalu atomik.
  - `syncLessonVocabulariesStatus()` memakai `$lesson->loadMissing('activities.material.vocabularies')` guna menghindari query berulang apabila relasi sudah dimuat.

---

## Bagian C — Verifikasi Akhir

Pada tahap terakhir ini, kita mengunci seluruh perilaku backend dan kontrak antarmuka Modul 07 menggunakan test suite Pest (`ContentValidationAndPreviewTest` v1 dan `AdminContentManagementTest` v1) lalu menguji alur penuh bersama database nyata.

### Task 7.6: Feature Test Kurikulum, Lesson Builder & Validasi Konten

#### Tujuan dan Konsep

Sebelum melangkah ke Modul 08 (Kuis Bagian, Kamus Admin, dan Mode Pratinjau), kita memverifikasi secara otomatis seluruh aturan domain Modul 07 melalui dua berkas feature test Pest 3:

1. **`tests/Feature/ContentValidationAndPreviewTest.php` `[BARU]` *(v1)*:** Menguji validasi kelengkapan terbit langsung `Lesson` (menolak pelajaran kosong maupun aktivitas latihan tanpa soal), `unpublish` tanpa menaikkan versi, dan kenaikan `content_version` + kembali ke `draft` saat pelajaran `published` disunting. *(Tes Mode Pratinjau `/preview` ditambahkan pada berkas ini di Modul 08.)*
2. **`tests/Feature/AdminContentManagementTest.php` `[BARU]` *(v1)*:** Menguji manajemen Bagian dan Pelajaran (tambah Bagian > 5 beserta pembuatan `UnitQuiz` draf otomatis, ubah Bagian, RBAC `403` untuk Pelajar, hapus Pelajaran & Bagian dengan *re-indexing* `order_number`), penyusunan `LessonBuilder` (aktivitas, reorder, materi + kosakata + contoh kalimat), pembuatan & penilaian 4 tipe soal terstruktur lewat `ScoringService`, serta penolakan payload cacat. *(Dua tes Kuis Bagian ditambahkan pada berkas ini di Modul 08.)*

#### Berkas yang Dibuat atau Diubah

- `tests/Feature/ContentValidationAndPreviewTest.php` `[BARU]` *(v1: validasi `publish`/`unpublish`/`versioning` pelajaran)*
- `tests/Feature/AdminContentManagementTest.php` `[BARU]` *(v1: unit, lesson builder, materi, 4 tipe soal, reorder, delete reindex)*

#### Langkah dan Kode Lengkap

##### 1. `tests/Feature/ContentValidationAndPreviewTest.php` `[BARU]` *(v1)*

Buat berkas `tests/Feature/ContentValidationAndPreviewTest.php` dengan isi lengkap v1 berikut:

```php
<?php

use App\Enums\ContentStatus;
use App\Enums\QuestionType;
use App\Models\Lesson;
use App\Models\User;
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
```

**Penjelasan Kode — `tests/Feature/ContentValidationAndPreviewTest.php` (v1)**
- **Fungsi & Tujuan:** Menguji validasi kelengkapan konten langsung saat Admin menerbitkan pelajaran (`publish` / `unpublish` / `content_version`).
- **Penjelasan Kode:** Memastikan pelajaran kosong ditolak (`errors('activities')`), pelajaran dengan aktivitas latihan tanpa soal ditolak (`errors('questions')`), penerbitan berhasil begitu memiliki minimal 1 soal, `unpublish` mengembalikan status ke `Draft` tanpa menaikkan `content_version`, sedangkan menyunting pelajaran `Published` menaikkan `content_version` ke `2` dan mengembalikannya ke `Draft`.
- **Breakdown Query & Skema/Transaksi:** Memverifikasi mutasi `lessons.status` dan `lessons.content_version` di SQLite `:memory:` melalui `$lesson->fresh()`.

##### 2. `tests/Feature/AdminContentManagementTest.php` `[BARU]` *(v1)*

Buat berkas `tests/Feature/AdminContentManagementTest.php` dengan isi lengkap v1 berikut:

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
use App\Models\Unit;
use App\Models\User;
use App\Services\ScoringService;
use Database\Seeders\InitialAdminSeeder;
use Database\Seeders\InitialCurriculumSeeder;
use Illuminate\Support\Facades\Hash;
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
```

**Penjelasan Kode — `tests/Feature/AdminContentManagementTest.php` (v1)**
- **Fungsi & Tujuan:** Rangkaian 7 tes fitur Pest 3 *end-to-end* untuk memverifikasi kontrak Panel Admin Kurikulum dan `LessonBuilder` pada Modul 07: penyusunan aktivitas, pengurutan ulang, *auto-versioning*, materi + kosakata + contoh kalimat, 4 tipe soal + `ScoringService`, penolakan payload cacat, penambahan/pembaruan Bagian, penghapusan dengan *re-indexing*, serta proteksi RBAC server.
- **Penjelasan Kode:**
  - Menguji siklus penuh pada `/admin/units`, `/admin/lessons/*`, `/admin/activities/*`, dan `/admin/lesson-questions/*` sekaligus memastikan akun `learner` mendapat `403 Forbidden`.
  - Penambahan tes untuk batas 15–20 soal Kuis Bagian dan impor *snapshot* soal pelajaran akan melengkapi berkas ini pada **Modul 08**.
- **Breakdown Query & Skema/Transaksi:** Setiap *test case* memakai `$this->seed([InitialAdminSeeder::class, InitialCurriculumSeeder::class])` pada database SQLite `:memory:` terisolasi dan memverifikasi state akhir lewat `fresh()`, `refresh()`, `firstOrFail()`, serta `assertInertia(...)`.

---

### Checkpoint Verifikasi Akhir Modul 07

1. Jalankan pemeriksaan sintaks PHP seluruh berkas backend baru, jalankan kedua suite feature test Pest 3, serta kompilasi frontend Vite:

```powershell
php -l app/Policies/LessonPolicy.php
php -l app/Policies/QuizPolicy.php
php -l app/Services/ContentValidationService.php
php -l app/Http/Requests/Admin/SaveQuestionRequest.php
php -l app/Http/Controllers/Admin/DashboardController.php
php -l app/Http/Controllers/Admin/UnitController.php
php -l app/Http/Controllers/Admin/LessonBuilderController.php
php -l routes/web.php
php artisan test --filter=ContentValidationAndPreviewTest
php artisan test --filter=AdminContentManagementTest
npm run build
```

**Penjelasan Kode — Checkpoint Verifikasi CLI Modul 07**
- **Fungsi & Tujuan:** Memastikan seluruh kelas PHP bebas kesalahan sintaks, aturan validasi terbit langsung & CRUD LessonBuilder lulus tes Pest 3, serta bundel produksi React + Tailwind CSS v4 berhasil dikompilasi.
- **Penjelasan Kode:** `php -l` memeriksa parser PHP tiap berkas backend, `php artisan test --filter=...` menjalankan feature test pada SQLite `:memory:`, dan `npm run build` mengompilasi halaman `Admin/Dashboard`, `Admin/Units`, `Admin/LessonBuilder`, serta komponen pendukung ke `public/build/`.
- **Breakdown Query & Skema/Transaksi:** `ContentValidationAndPreviewTest` dan `AdminContentManagementTest` menjalankan migrasi penuh dan seeder awal di SQLite `:memory:` untuk setiap test case secara terisolasi.

2. Jalankan server lokal (`php artisan serve` atau melalui virtual host Laragon) lalu verifikasi alur penuh dengan database MySQL nyata di browser:
   - Buka `/login` dan masuk dengan akun Admin bawaan `InitialAdminSeeder` (`username`: `admin` dengan `password`: `password123`).
   - Pastikan redirect langsung ke `/admin` dan halaman **Ringkasan Kurikulum Pasanku** (`Dashboard.jsx`) menampilkan jumlah `Draf` dan `Terbit` nyata dari database, Aksi Cepat (`Kurikulum` dan `Kamus`), Ringkasan Aktivitas (`Pelajar`, `Pelajaran Lulus`, `Pelajaran Terbit`), serta daftar **Konten Draf Belum Terbit** tanpa error konsol.
   - Klik **Kelola Kurikulum** menuju `/admin/units`, coba tambahkan Bagian baru, ubah deskripsi Bagian, dan buat Pelajaran draf baru.
   - Buka halaman **Kelola** (`/admin/lessons/{id}`) pada pelajaran baru tersebut:
     - Klik **Terbitkan Pelajaran** saat masih kosong dan pastikan kotak galat validasi tampil.
     - Tambahkan aktivitas **Materi** (isi bacaan, kosakata, contoh kalimat) dan aktivitas **Latihan** (tambahkan keempat jenis soal lewat `QuestionEditor`), uji tombol **Naik** / **Turun**, lalu klik **Terbitkan Pelajaran** hingga status berubah menjadi `Terbit`.
     - Sunting salah satu bagian pada pelajaran `Terbit` dan verifikasi `content_version` otomatis naik menjadi `v2` serta status kembali ke `Draf`, lalu uji tombol **Kembalikan ke Draf** dari `/admin/units`.

---

[Sebelumnya: Modul 06](./06-inc2c-gamifikasi-profil-dan-papan-skor.md) | [Daftar Isi](./00-peta-tutorial-dan-persiapan.md) | [Selanjutnya: Modul 08](./08-inc3b-panel-admin-kuis-kamus-dan-pratinjau.md)
