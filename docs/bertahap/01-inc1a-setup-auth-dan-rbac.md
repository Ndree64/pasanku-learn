[Daftar Isi Bertahap](./README.md) | [Referensi Penuh Modul 01](../01-inc1a-setup-auth-dan-rbac.md) | [Selanjutnya: Modul 02](./02-inc1b-jalur-belajar-dan-kamus-digital.md)

# Modul 01 Bertahap (Increment 1A): UI Publik, Auth & Fondasi DB

Panduan ini dimulai dari **Task 1.2** (dengan asumsi **Task 1.1** setup proyek Laravel 12, React 19, Tailwind v4, `app.blade.php`, `app.jsx`, `app.css`, dan `public/images/*.png` sudah selesai).

> **Tip `.env` Frontend-First:** Selama mengerjakan **Fase 1A (Lapisan 1–6)** sebelum tabel `sessions` dibuat di Fase 1B, pastikan `.env` menggunakan `SESSION_DRIVER=file` dan `CACHE_STORE=file`.

---

## Fase 1A — UI Publik & Auth (Hidup di Browser di Tiap Lapisan)

### Lapisan 1 — `Welcome.jsx` Versi Minimal (`GET /`)

- **File disentuh:** `routes/web.php`, `resources/js/Pages/Welcome.jsx`
- **Fungsi & Sambungan Pipa:**
  `Browser (GET /)` → `routes/web.php` memanggil `Inertia::render('Welcome')` → `app.blade.php` → `app.jsx` memuat `Pages/Welcome.jsx` versi paling minimal (tanpa layout maupun komponen anak dulu), memakai `bg-canvas` & `text-ink` dari `resources/css/app.css`.

1. Pastikan `routes/web.php` mendaftarkan rute mock awal:

```php
<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn () => Inertia::render('Welcome'))->name('welcome');
```

2. Isi `resources/js/Pages/Welcome.jsx` dengan versi minimal berikut:

```jsx
import React from 'react';
import { Head } from '@inertiajs/react';

export default function Welcome() {
    return (
        <div className="min-h-screen bg-canvas text-ink flex flex-col items-center justify-center text-center px-4">
            <Head title="Belajar Bahasa Pasan" />

            <p className="text-xs font-bold uppercase tracking-[0.08em] text-brand">
                Bahasa kita, warisan kita.
            </p>
            <h1 className="font-display text-3xl font-bold text-ink mt-2">
                Belajar Bahasa Pasan Langkah demi Langkah
            </h1>
            <p className="text-ink-soft mt-2 max-w-xl">
                Pelajaran singkat, latihan interaktif, evaluasi bagian, dan rekomendasi remedial adaptif untuk pemula Bahasa Pasan di Ratahan.
            </p>
        </div>
    );
}
```

- **Checkpoint Browser:** Buka `http://127.0.0.1:8000/`. Pastikan latar belakang krem hangat (`#FFF9F0`), judul tab browser `Belajar Bahasa Pasan - Pasanku`, dan teks tampil rapi di tengah.

---

### Lapisan 2 — Kerangka `GuestLayout.jsx`

- **File disentuh:** `resources/js/Layouts/GuestLayout.jsx`, `resources/js/Pages/Welcome.jsx`
- **Fungsi & Sambungan Pipa:**
  `Welcome.jsx` membungkus isinya dengan `<GuestLayout>` agar seluruh halaman publik punya header seragam (logo `PASANKU` + navigasi tamu `Masuk` → `/login`, `Daftar` → `/register`). Pembacaan `usePage().props.auth?.user` memakai `?.` agar aman sebelum backend Auth dibuat.

1. Buat `resources/js/Layouts/GuestLayout.jsx` (kode lengkap ada di [Modul 01 — `GuestLayout.jsx`](../01-inc1a-setup-auth-dan-rbac.md#3-resourcesjslayoutsguestlayoutjsx-baru)). Intinya merender:
   - `<header>` dengan `<Link href="/">` + ikon `/images/pasanku_app_icon.png` + `PASANKU`.
   - `{showAuthLinks && (<nav>...</nav>)}` yang menampilkan `Buka Dasbor` jika `auth?.user` ada, atau `Masuk` + `Daftar` jika tamu.
   - `<main className="flex-1 flex flex-col">{children}</main>`.
2. Ubah pembungkus luar di `Welcome.jsx` dari `<div className="min-h-screen bg-canvas...">` menjadi `<GuestLayout>...</GuestLayout>` dengan `<section className="max-w-4xl mx-auto px-4 sm:px-6 py-10 sm:py-14 w-full flex flex-col items-center text-center">`.

- **Checkpoint Browser:** Refresh `http://127.0.0.1:8000/`. Header *sticky* putih dengan logo dan tombol `Masuk` / `Daftar` langsung muncul di atas konten.

---

### Lapisan 3 — Maskot Hero & `WovenDivider.jsx`

- **File disentuh:** `resources/js/Components/UI/WovenDivider.jsx`, `resources/js/Pages/Welcome.jsx`
- **Fungsi & Sambungan Pipa:**
  Menambahkan aset maskot `/images/pasanku_logo_cream.png` ke area hero `Welcome.jsx` dan memisahkannya dengan komponen dekoratif `WovenDivider` (3 belah ketupat memakai `bg-brand` & `bg-accent`).

1. Isi `resources/js/Components/UI/WovenDivider.jsx`:

```jsx
import React from 'react';

export default function WovenDivider({ className = '' }) {
    return (
        <div
            className={`flex items-center justify-center gap-3 py-2 ${className}`}
            aria-hidden="true"
        >
            <span className="h-2.5 w-2.5 rotate-45 bg-brand rounded-[2px]" />
            <span className="h-3 w-3 rotate-45 bg-accent rounded-[2px]" />
            <span className="h-2.5 w-2.5 rotate-45 bg-brand rounded-[2px]" />
        </div>
    );
}
```

2. Di `Welcome.jsx`, tambahkan `<img>` maskot di atas tagline (`width={630} height={593}`) dan `<WovenDivider />` di bawah paragraf deskripsi.

- **Checkpoint Browser:** Refresh `/`. Maskot ayam jago menyatu mulus dengan latar `#FFF9F0` tanpa kotak putih, diikuti pemisah 3 belah ketupat.

---

### Lapisan 4 — `TactileButton.jsx` & 3 Kartu Fitur di `Welcome.jsx`

- **File disentuh:** `resources/js/Components/UI/TactileButton.jsx`, `resources/js/Pages/Welcome.jsx`
- **Fungsi & Sambungan Pipa:**
  `TactileButton` menyediakan tombol 3D taktil (`tactile-brand`, `tactile-accent`, `tactile-success`, `tactile-neutral` dari `app.css`) yang otomatis menjadi `<Link>` Inertia saat diberi prop `href`. Di `Welcome.jsx`, ia dipakai untuk CTA `MULAI BELAJAR` (`/register`) dan `SUDAH PUNYA AKUN` (`/login`), lalu dilengkapi 3 kartu fitur (`BookOpen`, `Target`, `ShieldCheck` dari `lucide-react`).

1. Buat `resources/js/Components/UI/TactileButton.jsx` (rujuk [Modul 01 — `TactileButton.jsx`](../01-inc1a-setup-auth-dan-rbac.md#1-resourcesjscomponentsuitactilebuttonjsx-baru)).
2. Lengkapi `Welcome.jsx` sesuai [Modul 01 — `Welcome.jsx`](../01-inc1a-setup-auth-dan-rbac.md#4-resourcesjspageswelcomejsx-baru).

- **Checkpoint Browser:** Refresh `/`. Tahan klik tombol `MULAI BELAJAR` untuk melihat efek tekan ke bawah `4px`, dan cek responsivitas 3 kartu fitur (3 kolom di desktop, 1 kolom di HP).

---

### Lapisan 5 — Halaman `/login` Bertahap

- **File disentuh:** `routes/web.php`, `resources/js/Pages/Auth/Login.jsx`
- **Fungsi & Sambungan Pipa:**
  `GET /login` → `Inertia::render('Auth/Login')` → `Login.jsx` memakai `GuestLayout` (`showAuthLinks={false}`), `TactileButton`, dan hook `useForm` Inertia (`login`, `password`, `remember`) yang kelak mengirim `POST /login`.

1. Pastikan rute mock `Route::get('/login', fn () => Inertia::render('Auth/Login'))->name('login');` sudah ada di `routes/web.php`.
2. Bangun `resources/js/Pages/Auth/Login.jsx` secara bertahap:
   - Mulai dengan `<GuestLayout showAuthLinks={false}>` + kolom kiri (maskot) dan kolom kanan (kartu form input `login` & `password` setinggi `h-12`).
   - Pasang `useForm({ login: '', password: '', remember: false })`, checkbox `remember`, serta blok `{errors.login && ...}` / `{errors.password && ...}` (kode lengkap: [Modul 01 — `Login.jsx`](../01-inc1a-setup-auth-dan-rbac.md#5-resourcesjspagesauthloginjsx-baru)).

- **Checkpoint Browser:** Dari `/`, klik **Masuk** atau **SUDAH PUNYA AKUN**. Halaman berpindah mulus ke `/login` tanpa reload penuh; ring fokus merah terlihat saat berpindah input dengan tombol `Tab`.

---

### Lapisan 6 — Halaman `/register` Bertahap

- **File disentuh:** `routes/web.php`, `resources/js/Pages/Auth/Register.jsx`
- **Fungsi & Sambungan Pipa:**
  `GET /register` → `Inertia::render('Auth/Register')` → `Register.jsx` mengelola 4 field (`full_name`, `email`, `password`, `password_confirmation`) via `useForm` Inertia dan terhubung balik ke `/login` melalui `<Link>`.

1. Pastikan rute mock `Route::get('/register', fn () => Inertia::render('Auth/Register'))->name('register');` ada di `routes/web.php`.
2. Isi `resources/js/Pages/Auth/Register.jsx` sesuai [Modul 01 — `Register.jsx`](../01-inc1a-setup-auth-dan-rbac.md#6-resourcesjspagesauthregisterjsx-baru).

- **Checkpoint Browser:** Uji navigasi SPA bolak-balik `/` ↔ `/login` ↔ `/register`. Seluruh antarmuka Fase 1A sudah hidup dan siap disambungkan ke database.

---

## Fase 1B — Menghidupkan Backend & Database Lapis demi Lapis

> Kembalikan `.env` ke `SESSION_DRIVER=database` dan `CACHE_STORE=database`, lalu pastikan MySQL lokal sudah memiliki database `pasanku_db` (atau `pasanku` sesuai `.env`).

### Lapisan 7 — Identitas Pengguna UUID (`users` & `profiles`) + Admin Awal

- **File disentuh:** `app/Enums/UserRole.php`, `database/migrations/0001_01_01_000000_create_users_table.php`, `database/migrations/2026_01_01_000001_create_profiles_table.php`, `app/Models/User.php`, `app/Models/Profile.php`, `database/seeders/InitialAdminSeeder.php`
- **Fungsi & Sambungan Pipa:**
  Memisahkan data login (`users` dengan UUID PK, `username` untuk Admin, `email` untuk Pelajar) dan data profil domain (`profiles` dengan *Shared Primary Key* `id = users.id`, kolom `role`, `is_active`). `InitialAdminSeeder` menanamkan akun awal `admin` (`password123`) karena registrasi publik dilarang membuat admin.

Rujuk kode lengkap di [Modul 01 — Task 1.3 & Task 1.4](../01-inc1a-setup-auth-dan-rbac.md#bagian-b-integrasi-backend-nyata--skema-database-utuh-7-enum-25-tabel-25-model-seeder-awal-auth--rbac) untuk:
- Enum `UserRole`, migrasi `0001_01_01_000000` & `2026_01_01_000001`, model `User` & `Profile` *(sementara di `Profile.php`, Anda cukup pasang relasi `user()` dulu sampai tabel lain dibuat pada Lapisan 10)*, dan `InitialAdminSeeder`.

- **Checkpoint Terminal:** Jalankan `php artisan migrate:fresh` dan `php artisan db:seed --class=InitialAdminSeeder` — pastikan migrasi sukses dan akun `admin` tersimpan di tabel `users` & `profiles`.

---

### Lapisan 8 — Login, Logout & Middleware RBAC Nyata

- **File disentuh:** `app/Http/Middleware/HandleInertiaRequests.php`, `app/Http/Middleware/EnsureUserHasRole.php`, `bootstrap/app.php`, `app/Http/Controllers/WelcomeController.php`, `app/Http/Requests/Auth/LoginRequest.php`, `app/Http/Controllers/Auth/LoginController.php`, `app/Http/Controllers/Auth/LogoutController.php`, `routes/web.php` `[UBAH → INTEGRASI BACKEND]`
- **Fungsi & Sambungan Pipa:**
  `routes/web.php` → `HandleInertiaRequests` (membagikan `auth.user` dan `flash` ke React) → `EnsureUserHasRole` (cek `role` & `is_active`, tolak lintas peran dengan HTTP `403`) → `LoginController` (deteksi email vs username + *rate limit* 5x/60s) & `LogoutController`.
  *(Catatan: selama tabel `xp_transactions` belum dimigrasi di Lapisan 10, isi `'total_xp' => 0` dulu di `HandleInertiaRequests.php`.)*

Rujuk kode lengkap di [Modul 01 — Task 1.5](../01-inc1a-setup-auth-dan-rbac.md#task-15-middleware-rbac-auth-controllers-dan-ubah--integrasi-backend-routeswebphp).

- **Checkpoint Browser:** Buka `/login`, masuk dengan username `admin` dan password `password123` → langsung diarahkan ke `/admin` (*Admin Dashboard Placeholder*). Buka `/` → tombol berubah menjadi `Lanjutkan sebagai Admin Pasanku`.

---

### Lapisan 9 — Registrasi Pelajar Nyata & Pembukaan Bagian 1

- **File disentuh:** `app/Enums/ContentStatus.php`, tabel `units` & `unit_unlocks` (atau langsung migrasi `2026_01_01_000002` + `unit_unlocks`), `app/Models/Unit.php`, `app/Models/UnitUnlock.php`, `app/Http/Requests/Auth/RegisterRequest.php`, `app/Http/Controllers/Auth/RegisterController.php`
- **Fungsi & Sambungan Pipa:**
  `POST /register` → `RegisterRequest` (tanpa rule `role`) → `RegisterController::store` menjalankan `DB::transaction()` untuk membuat `User`, `Profile` (`UserRole::Learner`), dan membuka Bagian 1 (`order_number = 1`) di `unit_unlocks`, lalu login dan redirect ke `/learner`.

- **Checkpoint Browser:** Logout dari Admin, buka `/register`, daftarkan akun Pelajar baru → otomatis diarahkan ke `/learner`. Coba buka `/admin` atau `/preview` → server mengembalikan **403 Forbidden**.

---

### Lapisan 10 — Lengkapi Skema 25 Tabel, 25 Model, Seeder Lengkap & Tes Modul 01

- **File disentuh:** Sisa Enum (`ActivityType`, `QuestionType`, `AttemptStatus`, `RemedialStatus`, `XpActivityType`), seluruh 5 berkas migrasi final, sisa Model UUID (`app/Models/*`), `UserFactory`, `InitialCurriculumSeeder`, `BadgeSeeder`, `SectionOneContentSeeder`, `DatabaseSeeder`, aktifkan query `XpTransaction` di `HandleInertiaRequests.php`, serta tulis `tests/Feature/AuthAndRbacTest.php` dan `tests/Feature/FoundationSmokeTest.php`.
- **Fungsi & Sambungan Pipa:** Mengunci seluruh skema 25 tabel domain sejak Increment 1 dan memverifikasi integritasnya secara otomatis di SQLite `:memory:`.

Rujuk kode lengkap tiap berkas di [Modul 01 — Task 1.3, 1.4 & 1.6](../01-inc1a-setup-auth-dan-rbac.md#bagian-c-verifikasi-akhir-tes-pest--browser).

- **Checkpoint Terminal:** Jalankan berurutan:
  ```powershell
  php artisan migrate:fresh --seed
  npm run build
  php artisan test
  ```
  Pastikan seluruh tes (`AuthAndRbacTest` & `FoundationSmokeTest`) **PASS**.
