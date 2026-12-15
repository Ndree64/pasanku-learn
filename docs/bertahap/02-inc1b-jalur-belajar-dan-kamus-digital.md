[Sebelumnya: Modul 01](./01-inc1a-setup-auth-dan-rbac.md) | [Daftar Isi Bertahap](./README.md) | [Referensi Penuh Modul 02](../02-inc1b-jalur-belajar-dan-kamus-digital.md) | [Selanjutnya: Modul 03](./03-inc1c-pelajaran-dan-latihan-interaktif.md)

# Modul 02 Bertahap (Increment 1B): Jalur Belajar & Kamus Digital

Di akhir Modul 01, rute `/learner` baru berupa placeholder teks. Pada Modul 02 ini kita membangun halaman **Jalur Belajar** (`/learner`) dan **Kamus Digital** (`/learner/kamus`) secara **Top-Down Incremental (Lapisan 11–14)**.

---

### Lapisan 11 — `AppLayout.jsx` & `LearningPath.jsx` Minimal (Banner Bagian Saja)

- **File disentuh:** `resources/js/Layouts/AppLayout.jsx`, `resources/js/Pages/Learner/LearningPath.jsx`, `routes/web.php` `[SEMENTARA / MOCK]`
- **Fungsi & Sambungan Pipa:**
  `GET /learner` (dilindungi `['auth', 'role:learner']`) → `routes/web.php` memanggil `Inertia::render('Learner/LearningPath', [...])` → `LearningPath.jsx` membungkus konten dengan `AppLayout` (sidebar desktop `Belajar`, `Kamus`, `Profil`, kartu user + `total_xp`, top bar mobile, bottom nav mobile, slot `rightRail` opsional, dan tombol `Keluar`).

#### 1. `resources/js/Layouts/AppLayout.jsx` `[BARU]`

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

#### 2. `resources/js/Pages/Learner/LearningPath.jsx` `[BARU — VERSI MINIMAL]`

Buat `LearningPath.jsx` **versi minimal dulu** (tanpa `LessonNode`, `QuizNode`, `ProgressBar`, atau `rightRail` — hanya judul halaman dan daftar banner `BAGIAN {order_number}` berwarna `tactile-brand`):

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

#### 3. `routes/web.php` `[SEMENTARA / MOCK]`

Tambahkan impor `Inertia\Inertia` (dan `Illuminate\Http\Request` yang juga disiapkan untuk mock Kamus di Lapisan 14) di bagian atas `routes/web.php`:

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

Lalu ganti rute placeholder `learner` dari Modul 01 dengan rute mock `GET /learner` berikut:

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
});
```

- **Checkpoint Browser:** Login sebagai Pelajar (atau daftar akun baru), lalu buka `http://127.0.0.1:8000/learner`. Pastikan sidebar kiri (desktop) / bottom nav (mobile) dan banner `BAGIAN 1` & `BAGIAN 2` tampil rapi.

---

### Lapisan 12 — Komponen UI Dasar, Simpul Zig-Zag (`LessonNode`) & `rightRail`

- **File disentuh:** `resources/js/Components/UI/StatusBadge.jsx`, `ProgressBar.jsx`, `EmptyState.jsx`, `ErrorState.jsx`, `PageSkeleton.jsx`, serta perluasan `resources/js/Pages/Learner/LearningPath.jsx`
- **Fungsi & Sambungan Pipa:**
  Menambahkan 5 komponen status UI standar yang dipakai lintas halaman, lalu melengkapi `LearningPath.jsx` dengan simpul zig-zag `LessonNode` (4 status: `completed`, `active` `MULAI`, `locked`, `unpublished`), `QuizNode`, dan bilah kanan `rightRail` (Tingkat & XP + Progres Kurikulum + tombol ke `/learner/kamus`).

#### 1. Komponen UI Dasar (`resources/js/Components/UI/`) `[BARU]`

##### a. `resources/js/Components/UI/StatusBadge.jsx` `[BARU]`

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

##### b. `resources/js/Components/UI/ProgressBar.jsx` `[BARU]`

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

##### c. `resources/js/Components/UI/EmptyState.jsx` `[BARU]`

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

##### d. `resources/js/Components/UI/ErrorState.jsx` `[BARU]`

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

##### e. `resources/js/Components/UI/PageSkeleton.jsx` `[BARU]`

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

#### 2. `resources/js/Pages/Learner/LearningPath.jsx` `[UBAH — VERSI LENGKAP]`

Lengkapi `LearningPath.jsx` dengan `LessonNode`, `QuizNode`, blok `active_remedials`, `EmptyState`, dan `rightRail`:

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

- **Checkpoint Browser:** Refresh `/learner`. Cek 4 variasi simpul zig-zag (`completed` hijau, `active` kuning bertanda `MULAI`, `locked` abu-abu, `unpublished` ikon jam) serta kartu Tingkat & Progres di `rightRail`. *(Jangan klik tombol ke `/learner/kamus` atau simpul `MULAI` dulu karena rutenya baru dibuat di Lapisan 14 dan 15).*

---

### Lapisan 13 — Integrasi Backend Jalur Belajar (`AccessControlService` & `LearningPathController`)

- **File disentuh:** `app/Services/AccessControlService.php`, `app/Http/Controllers/Learner/LearningPathController.php`, `routes/web.php` `[UBAH → INTEGRASI BACKEND]`
- **Fungsi & Sambungan Pipa:**
  `GET /learner` → `LearningPathController@index` → memanggil `AccessControlService` untuk mengecek `unit_unlocks` dan urutan kelulusan `learner_lesson_progress` berbasis `content_version` → mengirim `units` & `summary` asli ke `LearningPath.jsx`.

#### 1. `app/Services/AccessControlService.php` `[BARU]`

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

#### 2. `app/Http/Controllers/Learner/LearningPathController.php` `[BARU]` *(v1)*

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

#### 3. `routes/web.php` `[UBAH → INTEGRASI BACKEND]`

Perbarui bagian `use` di `routes/web.php` (hapus impor mock sementara `Request` dan `Inertia`, lalu impor `LearningPathController`):

```php
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
// + TAMBAHKAN: controller Jalur Belajar Learner
use App\Http\Controllers\Learner\LearningPathController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;
```

Lalu ganti closure mock `GET /learner` menjadi `[LearningPathController::class, 'index']`:

```php
// ~ UBAH [UBAH -> INTEGRASI BACKEND]: ganti rute mock /learner dengan LearningPathController
Route::middleware(['auth', 'role:learner'])->prefix('learner')->name('learner.')->group(function () {
    Route::get('/', [LearningPathController::class, 'index'])->name('home');
});
```

- **Checkpoint Browser:** Refresh `/learner`. Sekarang data berasal dari MySQL: 5 Bagian tampil, Bagian 1 aktif dengan **Pelajaran 1.1** berlabel `MULAI` dan Pelajaran 1.2–1.5 terkunci, sedangkan Bagian 2–5 terkunci.

---

### Lapisan 14 — Kamus Digital Bertahap (`Dictionary.jsx` + `DictionaryController` + Tes)

- **File disentuh:** `resources/js/Pages/Learner/Dictionary.jsx`, `app/Http/Controllers/Learner/DictionaryController.php`, `routes/web.php`, `tests/Feature/LearningPathAndDictionaryTest.php`
- **Fungsi & Sambungan Pipa:**
  `GET /learner/kamus` → `DictionaryController@index` menyaring `Vocabulary::dictionary()` (`first_lesson_id === null` & `validation_status === 'published'`) berdasarkan query `q` & `letter` → `Dictionary.jsx` merender daftar kartu kosakata atau `EmptyState` dengan pencarian *debounce* `300ms` (`router.get(..., { preserveState: true, replace: true })`).

#### 1. Tahap 14A — UI Minimal + Rute Mock `/learner/kamus`

##### a. `resources/js/Pages/Learner/Dictionary.jsx` `[BARU — VERSI MINIMAL]`

Buat versi minimal berisi `AppLayout`, judul, daftar kartu `vocabularies`, dan `EmptyState` (belum memakai kotak pencarian *debounce* dan chip huruf):

```jsx
import React from 'react';
import { Head } from '@inertiajs/react';
import { CheckCircle2 } from 'lucide-react';
import AppLayout from '../../Layouts/AppLayout';
import EmptyState from '../../Components/UI/EmptyState';

export default function Dictionary({ vocabularies }) {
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

##### b. `routes/web.php` `[SEMENTARA / MOCK]`

Tambahkan sementara `use Illuminate\Http\Request;` dan `use Inertia\Inertia;` agar rute mock `/learner/kamus` dapat dijalankan lebih dulu:

```php
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Learner\LearningPathController;
use App\Http\Controllers\WelcomeController;
// + TAMBAHKAN: sementara untuk mock rute /learner/kamus
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
```

Tambahkan closure mock `GET /kamus` di dalam grup rute `learner` berdampingan dengan `LearningPathController`:

```php
Route::middleware(['auth', 'role:learner'])->prefix('learner')->name('learner.')->group(function () {
    Route::get('/', [LearningPathController::class, 'index'])->name('home');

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

*(Checkpoint Browser Tahap 14A: buka `http://127.0.0.1:8000/learner/kamus` dan pastikan 4 kosakata dummy `Bale`, `Kumu`, `Mange`, `Siapa` tampil rapi dalam grid.)*

#### 2. Tahap 14B — Interaktif (Pencarian *Debounce* & Filter Huruf)

##### `resources/js/Pages/Learner/Dictionary.jsx` `[UBAH — VERSI LENGKAP]`

Lengkapi `Dictionary.jsx` dengan kotak pencarian `useEffect` *debounce* `300ms` dan chip filter huruf awal:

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

*(Checkpoint Browser Tahap 14B: refresh `/learner/kamus`, ketik kata di kotak pencarian dan klik chip huruf awal — daftar kosakata tersaring otomatis tanpa reload penuh.)*

#### 3. Tahap 14C — Integrasi Backend & Pengujian Otomatis

##### a. `app/Http/Controllers/Learner/DictionaryController.php` `[BARU]`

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

##### b. `routes/web.php` `[UBAH → INTEGRASI BACKEND]`

Hapus impor sementara `Request` dan `Inertia`, lalu sambungkan `DictionaryController` di grup rute `learner`:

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

```php
// ~ UBAH [UBAH -> INTEGRASI BACKEND]: ganti rute mock sementara dengan Controller asli
Route::middleware(['auth', 'role:learner'])->prefix('learner')->name('learner.')->group(function () {
    Route::get('/', [LearningPathController::class, 'index'])->name('home');
    Route::get('/kamus', [DictionaryController::class, 'index'])->name('dictionary');
});
```

##### c. `tests/Feature/LearningPathAndDictionaryTest.php` `[BARU]`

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

- **Checkpoint Browser & Terminal:**
  1. Buka `http://127.0.0.1:8000/learner/kamus` (menu **Kamus** di sidebar / tombol dari `LearningPath`) — pastikan `EmptyState` tampil bersih (karena kosakata pelajaran Bagian 1 tidak bocor ke kamus mandiri).
  2. Jalankan:
     ```powershell
     php artisan test --filter=LearningPathAndDictionaryTest
     npm run build
     ```
     Pastikan semua tes **PASS**.
