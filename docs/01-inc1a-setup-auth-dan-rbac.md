[Daftar Isi](./00-peta-tutorial-dan-persiapan.md) | [Selanjutnya: Modul 02](./02-inc1b-jalur-belajar-dan-kamus-digital.md)

# Modul 01 (Increment 1A): Setup Proyek, Design System, Skema DB Utuh, Auth & RBAC

Modul pertama ini merupakan irisan vertikal pembuka (**Increment 1A**) yang mengikuti alur **Top-Down per Fitur (Frontend-First, Opsi 3)**:

1. **Bagian A (Frontend-First + Mock Route `[SEMENTARA / MOCK]`):** Anda menyiapkan proyek **PHP 8.2+ + Laravel 12 + Inertia.js v2 + React 19 + Tailwind CSS v4 + Pest 3**, token desain *warm cream* (`resources/css/app.css`), aset maskot, tiga komponen UI tamu (`TactileButton`, `WovenDivider`, `GuestLayout`), serta halaman `Welcome`, `Auth/Login`, dan `Auth/Register`. Seluruh halaman langsung diuji tampilannya di browser melalui rute mock sementara sebelum tabel database atau controller dibuat.
2. **Bagian B (Backend Nyata & Skema DB Utuh):** Karena seluruh skema database PASANKU diterapkan utuh sejak Increment 1, Anda membangun **7 Enum PHP**, **migrasi lengkap 25 tabel domain**, **25 Eloquent Model UUID**, **seluruh Seeder awal** (`InitialAdminSeeder`, `InitialCurriculumSeeder`, `BadgeSeeder`, `SectionOneContentSeeder`, `DatabaseSeeder`), middleware RBAC (`HandleInertiaRequests`, `EnsureUserHasRole`), FormRequest & Controller Auth, lalu mengganti rute mock dengan `[UBAH → INTEGRASI BACKEND] routes/web.php`.
3. **Bagian C (Verifikasi Akhir):** Menulis dan menjalankan `AuthAndRbacTest.php` dan `FoundationSmokeTest.php` melalui Pest 3, serta menguji alur registrasi, login, dan proteksi RBAC `403` langsung di browser.

> **Rekomendasi Branch Git:** Sebelum mulai menulis kode untuk Increment 1A, buat branch kerja terisolasi dari repositori Anda:
>
> ```powershell
> git checkout -b inc-1a-auth-rbac
> ```
>
> **Penjelasan Kode — Branch Git `inc-1a-auth-rbac`**
> - **Fungsi & Tujuan:** Memisahkan seluruh perubahan Increment 1A (setup proyek, design system, UI auth, skema DB utuh 25 tabel, dan Auth + RBAC) ke dalam satu branch fitur yang bersih.
> - **Penjelasan Kode:** Perintah `git checkout -b inc-1a-auth-rbac` membuat branch baru bernama `inc-1a-auth-rbac` sekaligus berpindah ke branch tersebut (jika repo Git belum diinisialisasi, jalankan `git init` terlebih dahulu setelah proyek Laravel dibuat).

---

## Bagian A: Frontend-First (Setup, Design System & UI Autentikasi + Mock Route)

> **Catatan Alur Top-Down (Bagian A):** Fitur pada bagian ini disusun dari atas ke bawah: **Rute & Data Dummy (`[SEMENTARA / MOCK]`) → Halaman Utama (`Pages/`) → Layout & Komponen Pendukung**. Karena halaman utama mengimpor komponen yang ditulis di langkah akhir Bagian A, **selesaikan seluruh berkas Bagian A terlebih dahulu**, lalu jalankan **Checkpoint Visual Browser**.

### Task 1.1: Inisialisasi Proyek, Konfigurasi Lingkungan, Aset Maskot, dan Design System (`app.css`)

#### Tujuan dan Konsep

PASANKU menggabungkan backend PHP 8.2+ & Laravel 12 dengan antarmuka React 19 dalam satu repositori menggunakan Inertia.js v2, Ziggy, dan Pest 3. Pada task ini Anda:
1. Membuat kerangka proyek Laravel, memasang paket backend (`inertiajs/inertia-laravel`, `tightenco/ziggy`, `pestphp/pest`) dan frontend (`react`, `@inertiajs/react`, `lucide-react`, `tailwindcss`, `@tailwindcss/vite`), serta membersihkan berkas sisa bawaan Laravel.
2. Mengonfigurasi `.env.example`, `.env`, database MySQL `pasanku`, `phpunit.xml` + `tests/Pest.php` (SQLite `:memory:` untuk tes), `vite.config.js`, template root `resources/views/app.blade.php`, dan entrypoint `resources/js/app.jsx`.
3. Menyiapkan tiga berkas logo/maskot di `public/images/` dan menulis token desain hangat (*warm cream*) beserta kelas tombol taktil 3D di `resources/css/app.css`.

#### Berkas yang Dibuat atau Diubah

- `composer.json` `[UBAH]`
- `package.json` `[UBAH]`
- Penghapusan berkas sisa bawaan: `resources/js/app.js` dan `resources/views/welcome.blade.php`
- `.env.example` `[UBAH]` dan `.env` `[BARU]`
- `phpunit.xml` `[UBAH]`
- `tests/Pest.php` `[UBAH]`
- `vite.config.js` `[UBAH]`
- `resources/views/app.blade.php` `[BARU]`
- `resources/js/app.jsx` `[BARU]`
- `public/images/pasanku_app_icon.png`, `public/images/pasanku_logo_cream.png`, `public/images/pasanku_logo_full.png` `[BARU]`
- `resources/css/app.css` `[UBAH]`

#### Langkah dan Kode Lengkap

Jalankan perintah inisialisasi proyek dan instalasi paket berikut di PowerShell pada folder kerja Anda (misalnya `D:\Projects\`):

```powershell
# 1. Buat proyek Laravel 12 baru bernama pasanku-clone dan masuk ke direktori proyek
composer create-project laravel/laravel:^12.0 pasanku-clone
cd pasanku-clone

# 2. Pasang adapter Inertia.js v2 sisi server dan Ziggy untuk named routes
composer require inertiajs/inertia-laravel:^2.0 tightenco/ziggy

# 3. Pasang Pest PHP v3 dan plugin Laravel untuk pengujian otomatis
composer require --dev pestphp/pest:^3.8 pestphp/pest-plugin-laravel:^3.2

# 4. Pasang React 19, adapter Inertia React v2, dan ikon Lucide React
npm install react react-dom @inertiajs/react@^2.0.0 lucide-react

# 5. Pasang Tailwind CSS v4, plugin Vite React, dan concurrently
npm install -D tailwindcss @tailwindcss/vite @vitejs/plugin-react concurrently

# 6. Hapus berkas sisa bawaan instalasi Laravel (jika ada)
Remove-Item -Path resources/js/app.js -ErrorAction SilentlyContinue
Remove-Item -Path resources/views/welcome.blade.php -ErrorAction SilentlyContinue
```

**Penjelasan Kode — Perintah Inisialisasi Proyek & Pembersihan Berkas Bawaan (PowerShell)**
- **Fungsi & Tujuan:** Membentuk kerangka Laravel baru, memasang seluruh dependensi backend/frontend inti PASANKU, dan menghapus berkas bawaan yang digantikan oleh Inertia + React JSX.
- **Penjelasan Kode:**
  - `composer require inertiajs/inertia-laravel:^2.0 tightenco/ziggy` memasang jembatan respons server-ke-React (Inertia.js v2) serta generator *named routes* sisi klien (`route(...)` dari Ziggy).
  - `composer require --dev pestphp/pest:^3.8 pestphp/pest-plugin-laravel:^3.2` memasang Pest 3 sebagai *test runner* utama lengkap dengan helper `assertInertia()`.
  - `npm install react react-dom @inertiajs/react@^2.0.0 lucide-react` dan paket `-D tailwindcss @tailwindcss/vite @vitejs/plugin-react concurrently` menyiapkan React 19, adapter Inertia React v2, Tailwind CSS v4 (berbasis plugin Vite tanpa `tailwind.config.js`), dan Fast Refresh.
  - `Remove-Item ... -ErrorAction SilentlyContinue` menghapus `resources/js/app.js` dan `resources/views/welcome.blade.php` karena PASANKU memakai `resources/js/app.jsx` dan root view `resources/views/app.blade.php`.

Selanjutnya, pastikan isi `composer.json` dan `package.json` di root proyek sesuai dengan manifes berikut:

##### 1. `composer.json` `[UBAH]`

```json
{
    "$schema": "https://getcomposer.org/schema.json",
    "name": "laravel/laravel",
    "type": "project",
    "description": "The skeleton application for the Laravel framework.",
    "keywords": ["laravel", "framework"],
    "license": "MIT",
    "require": {
        "php": "^8.2",
        "inertiajs/inertia-laravel": "^2.0",
        "laravel/framework": "^12.0",
        "laravel/tinker": "^2.10.1",
        "tightenco/ziggy": "^2.7"
    },
    "require-dev": {
        "fakerphp/faker": "^1.23",
        "laravel/pail": "^1.2.2",
        "laravel/pint": "^1.13",
        "mockery/mockery": "^1.6",
        "nunomaduro/collision": "^8.6",
        "pestphp/pest": "^3.8",
        "pestphp/pest-plugin-laravel": "^3.2",
        "phpunit/phpunit": "^11.5.3"
    },
    "autoload": {
        "psr-4": {
            "App\\": "app/",
            "Database\\Factories\\": "database/factories/",
            "Database\\Seeders\\": "database/seeders/"
        }
    },
    "autoload-dev": {
        "psr-4": {
            "Tests\\": "tests/"
        }
    },
    "scripts": {
        "setup": [
            "composer install",
            "@php -r \"file_exists('.env') || copy('.env.example', '.env');\"",
            "@php artisan key:generate",
            "@php artisan migrate --force",
            "npm install --ignore-scripts",
            "npm run build"
        ],
        "dev": [
            "Composer\\Config::disableProcessTimeout",
            "npx concurrently -c \"#93c5fd,#c4b5fd,#fb7185,#fdba74\" \"php artisan serve\" \"php artisan queue:listen --tries=1\" \"php artisan pail --timeout=0\" \"npm run dev\" --names=server,queue,logs,vite --kill-others"
        ],
        "test": [
            "@php artisan config:clear --ansi @no_additional_args",
            "@php artisan test"
        ],
        "post-autoload-dump": [
            "Illuminate\\Foundation\\ComposerScripts::postAutoloadDump",
            "@php artisan package:discover --ansi"
        ],
        "post-update-cmd": [
            "@php artisan vendor:publish --tag=laravel-assets --ansi --force"
        ],
        "post-root-package-install": [
            "@php -r \"file_exists('.env') || copy('.env.example', '.env');\""
        ],
        "post-create-project-cmd": [
            "@php artisan key:generate --ansi",
            "@php -r \"file_exists('database/database.sqlite') || touch('database/database.sqlite');\"",
            "@php artisan migrate --graceful --ansi"
        ],
        "pre-package-uninstall": [
            "Illuminate\\Foundation\\ComposerScripts::prePackageUninstall"
        ]
    },
    "extra": {
        "laravel": {
            "dont-discover": []
        }
    },
    "config": {
        "optimize-autoloader": true,
        "preferred-install": "dist",
        "sort-packages": true,
        "allow-plugins": {
            "pestphp/pest-plugin": true,
            "php-http/discovery": true
        }
    },
    "minimum-stability": "stable",
    "prefer-stable": true
}
```

**Penjelasan Kode — `composer.json`**
- **Fungsi & Tujuan:** Menjadi manifes resmi dependensi PHP, pemetaan *autoloading* PSR-4, skrip Composer, dan izin plugin backend.
- **Penjelasan Kode:**
  - Blok `require` mengunci versi minimum `php: ^8.2`, `laravel/framework: ^12.0`, `inertiajs/inertia-laravel: ^2.0`, dan `tightenco/ziggy: ^2.7`; `require-dev` memuat `pestphp/pest: ^3.8`, `pestphp/pest-plugin-laravel: ^3.2`, dan `phpunit/phpunit: ^11.5.3`.
  - Blok `autoload` & `autoload-dev` memetakan `App\\` ke `app/`, `Database\\Factories\\` & `Database\\Seeders\\` ke `database/`, serta `Tests\\` ke `tests/`.
  - Blok `config.allow-plugins` mengaktifkan `"pestphp/pest-plugin": true` agar instalasi dan pengujian Pest berjalan tanpa prompt interaktif.

##### 2. `package.json` `[UBAH]`

```json
{
    "$schema": "https://www.schemastore.org/package.json",
    "private": true,
    "type": "module",
    "scripts": {
        "build": "vite build",
        "dev": "vite"
    },
    "devDependencies": {
        "@tailwindcss/vite": "^4.0.0",
        "@vitejs/plugin-react": "^6.3.0",
        "concurrently": "^10.0.3",
        "laravel-vite-plugin": "^3.1",
        "tailwindcss": "^4.0.0",
        "vite": "^8.0.0"
    },
    "dependencies": {
        "@inertiajs/react": "^2.0.0",
        "lucide-react": "^1.82.0",
        "react": "^19.3.1",
        "react-dom": "^19.3.1"
    }
}
```

**Penjelasan Kode — `package.json`**
- **Fungsi & Tujuan:** Mendefinisikan paket runtime React/Inertia dan toolchain kompilasi Vite + Tailwind CSS v4.
- **Penjelasan Kode:**
  - `"type": "module"` mengaktifkan sintaks ES Modules pada `vite.config.js`.
  - `scripts` menyediakan `npm run dev` (server HMR Vite) dan `npm run build` (bundel produksi di `public/build/`).
  - `dependencies` mengunci `react` & `react-dom` (`^19.3.1`), `@inertiajs/react` (`^2.0.0`), dan `lucide-react` (`^1.82.0`).

##### 3. `.env.example` `[UBAH]`

```env
APP_NAME="Pasanku"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

APP_LOCALE=id
APP_FALLBACK_LOCALE=id
APP_FAKER_LOCALE=id_ID

APP_MAINTENANCE_DRIVER=file

BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pasanku
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database

CACHE_STORE=database

MAIL_MAILER=log
MAIL_SCHEME=null
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS="hello@pasanku.test"
MAIL_FROM_NAME="${APP_NAME}"

VITE_APP_NAME="${APP_NAME}"
```

**Penjelasan Kode — `.env.example`**
- **Fungsi & Tujuan:** Templat konfigurasi lingkungan lokal yang aman masuk ke Git sebagai acuan pembentukan berkas `.env` pada Laragon.
- **Penjelasan Kode:**
  - `APP_NAME="Pasanku"`, `APP_LOCALE=id`, dan `APP_FAKER_LOCALE=id_ID` menyetel bahasa default aplikasi ke Bahasa Indonesia.
  - `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=pasanku`, `DB_USERNAME=root` mengarahkan koneksi utama ke MySQL lokal.
  - `SESSION_DRIVER=database`, `QUEUE_CONNECTION=database`, dan `CACHE_STORE=database` menyimpan sesi, antrean, dan cache di MySQL. *(Catatan: pada Bagian A sebelum migrasi database dijalankan, kita akan memakai `SESSION_DRIVER=file` sementara di `.env` atau langsung menyiapkan database di akhir Bagian A sebelum menguji rute mock.)*

##### 4. `phpunit.xml` `[UBAH]`

```xml
<?xml version="1.0" encoding="UTF-8"?>
<phpunit xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
         xsi:noNamespaceSchemaLocation="vendor/phpunit/phpunit/phpunit.xsd"
         bootstrap="vendor/autoload.php"
         colors="true"
>
    <testsuites>
        <testsuite name="Unit">
            <directory>tests/Unit</directory>
        </testsuite>
        <testsuite name="Feature">
            <directory>tests/Feature</directory>
        </testsuite>
    </testsuites>
    <source>
        <include>
            <directory>app</directory>
        </include>
    </source>
    <php>
        <env name="APP_ENV" value="testing"/>
        <env name="APP_MAINTENANCE_DRIVER" value="file"/>
        <env name="BCRYPT_ROUNDS" value="4"/>
        <env name="BROADCAST_CONNECTION" value="null"/>
        <env name="CACHE_STORE" value="array"/>
        <env name="DB_CONNECTION" value="sqlite"/>
        <env name="DB_DATABASE" value=":memory:"/>
        <env name="DB_URL" value=""/>
        <env name="MAIL_MAILER" value="array"/>
        <env name="QUEUE_CONNECTION" value="sync"/>
        <env name="SESSION_DRIVER" value="array"/>
        <env name="PULSE_ENABLED" value="false"/>
        <env name="TELESCOPE_ENABLED" value="false"/>
        <env name="NIGHTWATCH_ENABLED" value="false"/>
    </php>
</phpunit>
```

**Penjelasan Kode — `phpunit.xml`**
- **Fungsi & Tujuan:** Mengonfigurasi suite pengujian `Unit` dan `Feature` serta mengisolasi lingkungan test dari database MySQL pengembangan.
- **Penjelasan Kode:**
  - `<env name="DB_CONNECTION" value="sqlite"/>` dan `<env name="DB_DATABASE" value=":memory:"/>` menjalankan seluruh test suite di SQLite memori.
  - `<env name="BCRYPT_ROUNDS" value="4"/>` mempercepat hashing password di skenario autentikasi, sementara `SESSION_DRIVER=array` dan `CACHE_STORE=array` meniadakan ketergantungan I/O eksternal.

##### 5. `tests/Pest.php` `[UBAH]`

```php
<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');
```

**Penjelasan Kode — `tests/Pest.php`**
- **Fungsi & Tujuan:** Berkas bootstrap global Pest agar seluruh pengujian di `tests/Feature` mewarisi `Tests\TestCase` dan otomatis me-reset database per kasus uji.
- **Penjelasan Kode:**
  - `->use(RefreshDatabase::class)->in('Feature')` memastikan setiap berkas test fitur menjalankan migrasi bersih di SQLite `:memory:` tanpa sisa data antar-test.

##### 6. `vite.config.js` `[UBAH]`

```js
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.jsx'],
            refresh: true,
        }),
        react(),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
```

**Penjelasan Kode — `vite.config.js`**
- **Fungsi & Tujuan:** Mengatur bundler Vite untuk mengompilasi CSS Tailwind v4 dan entrypoint React JSX.
- **Penjelasan Kode:**
  - `laravel({ input: ['resources/css/app.css', 'resources/js/app.jsx'], refresh: true })` mendaftarkan dua titik masuk aset utama.
  - `react()` mengaktifkan transformasi JSX dan React Fast Refresh, sedangkan `tailwindcss()` (`@tailwindcss/vite`) memproses direktif `@theme` tanpa `tailwind.config.js`.
  - `server.watch.ignored` mengabaikan folder cache view Blade agar file watcher tidak memicu reload berulang.

##### 7. `resources/views/app.blade.php` `[BARU]`

```blade
<!DOCTYPE html>
<html lang="id" style="color-scheme: light;">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title inertia>{{ config('app.name', 'Pasanku') }}</title>
    <link rel="icon" type="image/png" href="/images/pasanku_app_icon.png" />
    @routes
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])
    @inertiaHead
</head>
<body class="bg-canvas text-ink font-body antialiased selection:bg-accent/30 selection:text-ink">
    @inertia
</body>
</html>
```

**Penjelasan Kode — `resources/views/app.blade.php`**
- **Fungsi & Tujuan:** Satu-satunya *root template* HTML tempat seluruh halaman Inertia + React dirender di browser.
- **Penjelasan Kode:**
  - `<html lang="id" style="color-scheme: light;">` menetapkan bahasa Indonesia dan mengunci skema warna terang agar sesuai palet hangat PASANKU.
  - `@routes` (Ziggy) wajib dimuat sebelum `@viteReactRefresh` dan `@vite(...)` agar fungsi `route()` tersedia saat skrip React dieksekusi; `@inertiaHead` menyuntikkan tag `<Head>` dinamis tiap halaman.
  - `@inertia` di dalam `<body>` merender elemen root `<div id="app" data-page="...">`.

##### 8. `resources/js/app.jsx` `[BARU]`

```jsx
import { createRoot } from 'react-dom/client';
import { createInertiaApp } from '@inertiajs/react';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';

const appName = import.meta.env.VITE_APP_NAME || 'Pasanku';

createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    resolve: (name) =>
        resolvePageComponent(`./Pages/${name}.jsx`, import.meta.glob('./Pages/**/*.jsx')),
    setup({ el, App, props }) {
        const root = createRoot(el);
        root.render(<App {...props} />);
    },
    progress: {
        color: '#C92A2A',
    },
});
```

**Penjelasan Kode — `resources/js/app.jsx`**
- **Fungsi & Tujuan:** Titik masuk JavaScript sisi klien yang menghubungkan nama halaman dari `Inertia::render(...)` ke berkas JSX di `resources/js/Pages/`.
- **Penjelasan Kode:**
  - `resolvePageComponent('./Pages/' + name + '.jsx', import.meta.glob('./Pages/**/*.jsx'))` memuat komponen halaman React secara dinamis.
  - `setup({ el, App, props })` menggunakan `createRoot(el).render(<App {...props} />)` milik React 19, dan `progress: { color: '#C92A2A' }` menyelaraskan indikator loading navigasi dengan warna merek `--color-brand`.

Buat database MySQL `pasanku`, salin `.env.example` menjadi `.env`, buat kunci aplikasi, dan siapkan folder aset `public/images/` dengan ketiga gambar resmi (`pasanku_app_icon.png`, `pasanku_logo_cream.png`, `pasanku_logo_full.png`):

```powershell
# 1. Buat database MySQL 'pasanku' (pastikan MySQL Laragon sedang berjalan)
mysql -u root -e "CREATE DATABASE IF NOT EXISTS pasanku CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 2. Salin .env.example menjadi .env (JANGAN pernah commit .env ke Git)
Copy-Item .env.example .env

# 3. Hasilkan APP_KEY secara otomatis ke dalam .env
php artisan key:generate

# 4. Siapkan direktori aset maskot dan salin ketiga berkas PNG resmi PASANKU ke public/images/
New-Item -ItemType Directory -Force -Path public/images
```

**Penjelasan Kode — Setup Database MySQL, `.env`, dan Direktori Aset (PowerShell)**
- **Fungsi & Tujuan:** Menyiapkan database fisik MySQL `pasanku`, berkas konfigurasi lokal `.env` lengkap dengan `APP_KEY`, serta folder tujuan ketiga aset maskot (`pasanku_app_icon.png`, `pasanku_logo_cream.png`, `pasanku_logo_full.png`).
- **Penjelasan Kode:**
  - `Copy-Item .env.example .env` dan `php artisan key:generate` memastikan aplikasi memiliki kunci enkripsi cookie/sesi yang valid sambil menjaga `.env` tetap terisolasi di luar Git (Aturan Domain 12).
  - Folder `public/images/` menampung `pasanku_app_icon.png` (favicon & header), `pasanku_logo_cream.png` (maskot berlatar `#FFF9F0` untuk `Welcome`, `Login`, `Register`), dan `pasanku_logo_full.png` (latar putih).
  - *Tip Frontend-First:* Karena `.env.example` memakai `SESSION_DRIVER=database`, pada **Bagian A** ubah sementara `SESSION_DRIVER=file` dan `CACHE_STORE=file` di `.env` (atau jalankan migrasi awal `sessions` & `cache` di Bagian B) bila Anda ingin langsung membuka browser tanpa tabel `sessions` terlebih dahulu, lalu kembalikan ke `database` di Bagian B setelah `php artisan migrate:fresh --seed`.
- **Breakdown Query & Skema/Transaksi:**
  - `CREATE DATABASE IF NOT EXISTS pasanku CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`: membuat skema database MySQL secara idempoten (`IF NOT EXISTS`) dengan dukungan karakter Unicode penuh (`utf8mb4`).

##### 9. `resources/css/app.css` `[UBAH]`

```css
@import "tailwindcss";

@source "../../vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php";
@source "../../storage/framework/views/*.php";
@source "../js/**/*.jsx";

@theme {
    --color-canvas: #FFF9F0;
    --color-surface: #FFFFFF;
    --color-surface-soft: #FAF2E6;
    --color-surface-highlight: #FDF3E3;
    --color-border-subtle: #EFE4D4;
    --color-border-control: #D9C5AD;
    --color-ink: #4A1F0C;
    --color-ink-soft: #6E4735;
    --color-brand: #C92A2A;
    --color-brand-lip: #9E1F1F;
    --color-brand-tint: #FDF0F0;
    --color-accent: #F5A623;
    --color-accent-lip: #B36B00;
    --color-accent-border: #C97E0A;
    --color-accent-tint: #FFF4DE;
    --color-success: #2B7A4B;
    --color-success-lip: #1E5C37;
    --color-success-tint: #EEF7F1;
    --color-locked: #E5DACB;

    --font-display: "Candara", "Trebuchet MS", "Segoe UI", sans-serif;
    --font-body: "Segoe UI", system-ui, -apple-system, sans-serif;

    --radius-chip: 8px;
    --radius-control: 12px;
    --radius-card: 16px;
    --radius-panel: 20px;

    --shadow-focal: 0 4px 12px rgb(74 31 12 / 0.07);
}

@layer base {
    html {
        color-scheme: light;
    }

    body {
        background-color: var(--color-canvas);
        color: var(--color-ink);
        font-family: var(--font-body);
    }

    h1, h2, h3, .font-display {
        font-family: var(--font-display);
    }

    a[href],
    button:not(:disabled),
    summary,
    select:not(:disabled),
    label[for],
    input[type="checkbox"]:not(:disabled),
    input[type="radio"]:not(:disabled),
    [role="button"]:not([aria-disabled="true"]),
    [role="tab"]:not([aria-disabled="true"]) {
        cursor: pointer;
    }

    button:disabled,
    select:disabled,
    input:disabled,
    [aria-disabled="true"] {
        cursor: not-allowed;
    }

    :is(a, button, input, select, textarea, summary, [tabindex]):focus-visible {
        outline: 2px solid var(--color-brand);
        outline-offset: 2px;
    }
}

.tactile-brand {
    background-color: var(--color-brand);
    color: #FFFFFF;
    box-shadow: 0 4px 0 var(--color-brand-lip);
    transition: transform 80ms ease, box-shadow 80ms ease;
}
.tactile-brand:hover:not(:disabled) {
    filter: brightness(1.03);
}
.tactile-brand:active:not(:disabled) {
    transform: translateY(4px);
    box-shadow: 0 0 0 var(--color-brand-lip);
}

.tactile-accent {
    background-color: var(--color-accent);
    color: var(--color-ink);
    box-shadow: 0 4px 0 var(--color-accent-lip);
    transition: transform 80ms ease, box-shadow 80ms ease;
}
.tactile-accent:hover:not(:disabled) {
    filter: brightness(1.03);
}
.tactile-accent:active:not(:disabled) {
    transform: translateY(4px);
    box-shadow: 0 0 0 var(--color-accent-lip);
}

.tactile-success {
    background-color: var(--color-success);
    color: #FFFFFF;
    box-shadow: 0 4px 0 var(--color-success-lip);
    transition: transform 80ms ease, box-shadow 80ms ease;
}
.tactile-success:hover:not(:disabled) {
    filter: brightness(1.03);
}
.tactile-success:active:not(:disabled) {
    transform: translateY(4px);
    box-shadow: 0 0 0 var(--color-success-lip);
}

.tactile-neutral {
    background-color: var(--color-surface);
    color: var(--color-ink);
    border: 1px solid var(--color-border-control);
    box-shadow: 0 4px 0 var(--color-border-control);
    transition: transform 80ms ease, box-shadow 80ms ease;
}
.tactile-neutral:hover:not(:disabled) {
    background-color: var(--color-surface-soft);
}
.tactile-neutral:active:not(:disabled) {
    transform: translateY(4px);
    box-shadow: 0 0 0 var(--color-border-control);
}

.tactile-locked {
    background-color: var(--color-locked);
    color: var(--color-ink-soft);
    box-shadow: 0 4px 0 var(--color-border-control);
}

@keyframes slideUpFeedback {
    from {
        opacity: 0;
        transform: translateY(16px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-slide-up {
    animation: slideUpFeedback 200ms ease-out both;
}

@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
        scroll-behavior: auto !important;
    }
}
```

**Penjelasan Kode — `resources/css/app.css`**
- **Fungsi & Tujuan:** Sumber kebenaran tunggal *design system* PASANKU pada Tailwind CSS v4 (merujuk [DESIGN.md](../docs/DESIGN.md)), memuat pemindaian kelas, token `@theme`, gaya dasar aksesibilitas, tombol taktil 3D, animasi umpan balik, dan dukungan *reduced motion*.
- **Penjelasan Kode:**
  - Blok `@theme` mendefinisikan token semantik (`--color-canvas`, `--color-surface`, `--color-ink`, `--color-brand`, `--color-accent`, `--color-success`, `--font-display`, `--font-body`, radius, dan `--shadow-focal`).
  - Blok `@layer base` menetapkan kursor `pointer` bagi elemen interaktif, `not-allowed` saat nonaktif, dan `:focus-visible` `2px solid var(--color-brand)` untuk aksesibilitas papan ketik.
  - Kelas `.tactile-brand`, `.tactile-accent`, `.tactile-success`, `.tactile-neutral`, dan `.tactile-locked` memberi bayangan bawah `4px` yang menyusut ke `0` dengan `translateY(4px)` saat `:active`. Khusus `.tactile-accent` selalu memakai warna teks `var(--color-ink)` agar kontras di atas warna aksen emas tetap tinggi.
  - `@media (prefers-reduced-motion: reduce)` memangkas animasi dan transisi menjadi `0.01ms` bagi pengguna yang sensitif terhadap gerak.

---

### Task 1.2: UI Autentikasi Top-Down (Mock Route `[SEMENTARA / MOCK]`, `Welcome`, `Login`, `Register`, `GuestLayout`, & Komponen UI)

#### Tujuan dan Konsep

Pada fase **Frontend-First** ini Anda membangun komponen UI tamu (`TactileButton`, `WovenDivider`, `GuestLayout`) beserta tiga halaman React publik (`Welcome`, `Auth/Login`, `Auth/Register`), lalu menghubungkannya ke rute `[SEMENTARA / MOCK]` di `routes/web.php`. Dengan cara ini Anda bisa langsung memverifikasi tampilan visual di browser sebelum menulis kode database maupun Auth controller.

*(Catatan: `GuestLayout` dan `Welcome` membaca `usePage().props.auth?.user` menggunakan optional chaining `?.`, sehingga halaman tetap merender tampilan tamu secara aman meskipun middleware `HandleInertiaRequests` belum dipasang pada tahap Bagian A.)*

#### Berkas yang Dibuat atau Diubah

- `resources/js/Components/UI/TactileButton.jsx` `[BARU]`
- `resources/js/Components/UI/WovenDivider.jsx` `[BARU]`
- `resources/js/Layouts/GuestLayout.jsx` `[BARU]`
- `resources/js/Pages/Welcome.jsx` `[BARU]`
- `resources/js/Pages/Auth/Login.jsx` `[BARU]`
- `resources/js/Pages/Auth/Register.jsx` `[BARU]`
- `routes/web.php` `[SEMENTARA / MOCK]`

#### Langkah dan Kode Lengkap

##### 1. `routes/web.php` `[SEMENTARA / MOCK]`

Untuk keperluan inspeksi visual di browser pada tahap **Frontend-First**, daftarkan tiga rute sementara berikut di `routes/web.php` (nanti pada Task 1.3 akan diganti total lewat `[UBAH → INTEGRASI BACKEND]`):

```php
<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// [SEMENTARA / MOCK] Rute pratinjau UI Auth sebelum Backend & DB dibangun
Route::get('/', fn () => Inertia::render('Welcome'))->name('welcome');
Route::get('/login', fn () => Inertia::render('Auth/Login'))->name('login');
Route::get('/register', fn () => Inertia::render('Auth/Register'))->name('register');
```

**Penjelasan Kode — `routes/web.php` (`[SEMENTARA / MOCK]`)**
- **Fungsi & Tujuan:** Menyajikan halaman `Welcome`, `Auth/Login`, dan `Auth/Register` secara langsung di browser tanpa memerlukan controller, middleware `role`, atau koneksi database terlebih dahulu.
- **Penjelasan Kode:** Ketiga closure rute memanggil `Inertia::render(...)` sesuai nama file komponen di `resources/js/Pages/`, lengkap dengan *named routes* `welcome`, `login`, dan `register`.
##### 2. `resources/js/Pages/Welcome.jsx` `[BARU]`

```jsx
import React from 'react';
import { Head, usePage } from '@inertiajs/react';
import { BookOpen, Target, ShieldCheck } from 'lucide-react';
import GuestLayout from '../Layouts/GuestLayout';
import TactileButton from '../Components/UI/TactileButton';
import WovenDivider from '../Components/UI/WovenDivider';

export default function Welcome() {
    const { auth } = usePage().props;
    const user = auth?.user;

    return (
        <GuestLayout>
            <Head title="Belajar Bahasa Pasan" />

            <section className="max-w-4xl mx-auto px-4 sm:px-6 py-10 sm:py-14 w-full flex flex-col items-center text-center">
                <img
                    src="/images/pasanku_logo_cream.png"
                    alt="Logo dan maskot ayam jago merah Pasanku"
                    width={630}
                    height={593}
                    fetchPriority="high"
                    className="w-44 sm:w-52 h-auto mb-3"
                />

                <p className="text-xs font-bold uppercase tracking-[0.08em] text-brand">
                    Bahasa kita, warisan kita.
                </p>

                <h1 className="font-display text-[28px] sm:text-[34px] lg:text-[40px] font-bold leading-[1.2] text-ink max-w-2xl mt-3">
                    Belajar Bahasa Pasan Langkah demi Langkah
                </h1>

                <p className="text-[15px] sm:text-base text-ink-soft leading-relaxed max-w-xl mt-3">
                    Pelajaran singkat, latihan interaktif, evaluasi bagian, dan rekomendasi remedial adaptif untuk pemula Bahasa Pasan di Ratahan.
                </p>

                <div className="my-5">
                    <WovenDivider />
                </div>

                {user ? (
                    <div className="w-full max-w-md">
                        <TactileButton
                            variant="brand"
                            href={`/${user.role}`}
                            className="min-h-[50px] w-full text-base"
                        >
                            Lanjutkan sebagai {user.full_name}
                        </TactileButton>
                    </div>
                ) : (
                    <div className="w-full max-w-md flex flex-col sm:flex-row gap-3 justify-center">
                        <TactileButton
                            variant="brand"
                            href="/register"
                            className="min-h-[50px] flex-1 text-base"
                        >
                            MULAI BELAJAR
                        </TactileButton>
                        <TactileButton
                            variant="neutral"
                            href="/login"
                            className="min-h-[50px] flex-1 text-base"
                        >
                            SUDAH PUNYA AKUN
                        </TactileButton>
                    </div>
                )}

                <div className="grid grid-cols-1 md:grid-cols-3 gap-4 w-full text-left mt-10">
                    <div className="bg-surface border border-border-subtle rounded-[16px] p-5 space-y-2">
                        <div className="w-10 h-10 rounded-[12px] bg-brand-tint border border-border-subtle flex items-center justify-center text-brand">
                            <BookOpen className="w-5 h-5" aria-hidden="true" />
                        </div>
                        <h2 className="font-display text-lg font-bold text-ink">Pembelajaran Bertahap</h2>
                        <p className="text-sm text-ink-soft leading-relaxed">
                            Materi per bagian dengan pelajaran singkat yang langsung dipraktikkan lewat latihan.
                        </p>
                    </div>

                    <div className="bg-surface border border-border-subtle rounded-[16px] p-5 space-y-2">
                        <div className="w-10 h-10 rounded-[12px] bg-accent-tint border border-border-subtle flex items-center justify-center text-accent-lip">
                            <Target className="w-5 h-5" aria-hidden="true" />
                        </div>
                        <h2 className="font-display text-lg font-bold text-ink">Remedial Adaptif</h2>
                        <p className="text-sm text-ink-soft leading-relaxed">
                            Analisis otomatis kesalahan kuis bagian untuk merekomendasikan pelajaran prioritas.
                        </p>
                    </div>

                    <div className="bg-surface border border-border-subtle rounded-[16px] p-5 space-y-2">
                        <div className="w-10 h-10 rounded-[12px] bg-success-tint border border-border-subtle flex items-center justify-center text-success">
                            <ShieldCheck className="w-5 h-5" aria-hidden="true" />
                        </div>
                        <h2 className="font-display text-lg font-bold text-ink">Konten Terstruktur</h2>
                        <p className="text-sm text-ink-soft leading-relaxed">
                            Kosakata, materi, dan kunci jawaban dikelola terstruktur sebelum diterbitkan ke Pelajar.
                        </p>
                    </div>
                </div>
            </section>
        </GuestLayout>
    );
}
```

**Penjelasan Kode — `resources/js/Pages/Welcome.jsx`**
- **Fungsi & Tujuan:** Halaman landing utama PASANKU yang memperkenalkan pembelajaran Bahasa Pasan dan menyediakan pintu masuk ke `/register`, `/login`, atau dasbor peran pengguna.
- **Penjelasan Kode:**
  - Membaca `auth.user` dari `usePage().props` untuk mengganti dua tombol tamu (`MULAI BELAJAR` dan `SUDAH PUNYA AKUN`) menjadi satu tombol `Lanjutkan sebagai {user.full_name}` menuju `/${user.role}` ketika sudah login.
  - Menggunakan komponen `GuestLayout`, `TactileButton`, dan `WovenDivider` serta dimensi eksplisit gambar maskot (`width={630} height={593}`) agar tidak terjadi pergeseran tata letak (CLS).

##### 3. `resources/js/Pages/Auth/Login.jsx` `[BARU]`

```jsx
import React from 'react';
import { Head, Link, useForm } from '@inertiajs/react';
import { AlertCircle } from 'lucide-react';
import GuestLayout from '../../Layouts/GuestLayout';
import TactileButton from '../../Components/UI/TactileButton';

export default function Login() {
    const { data, setData, post, processing, errors } = useForm({
        login: '',
        password: '',
        remember: false,
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post('/login');
    };

    return (
        <GuestLayout showAuthLinks={false}>
            <Head title="Masuk" />

            <div className="flex-1 flex items-center justify-center px-4 py-8 sm:py-12">
                <div className="w-full max-w-4xl grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
                    <div className="md:col-span-5 flex flex-col items-center text-center space-y-3">
                        <img
                            src="/images/pasanku_logo_cream.png"
                            alt="Maskot Pasanku"
                            width={630}
                            height={593}
                            fetchPriority="high"
                            className="w-44 sm:w-56 md:w-64 h-auto"
                        />
                        <h1 className="font-display text-2xl sm:text-[28px] font-bold text-ink">
                            Mari Belajar Pasan!
                        </h1>
                        <p className="text-sm text-ink-soft max-w-xs">
                            Masuk dengan email (Pelajar) atau username (Admin).
                        </p>
                    </div>

                    <div className="md:col-span-7">
                        <div className="bg-surface border border-border-subtle rounded-[20px] shadow-focal p-6 sm:p-8">
                            <h2 className="font-display text-xl font-bold text-ink mb-1">
                                Masuk ke Akun Pasanku
                            </h2>
                            <p className="text-sm text-ink-soft mb-6">
                                Gunakan email atau username beserta password kamu.
                            </p>

                            <form onSubmit={handleSubmit} className="space-y-4">
                                <div>
                                    <label htmlFor="login" className="block text-sm font-semibold text-ink mb-1.5">
                                        Email atau Username
                                    </label>
                                    <input
                                        id="login"
                                        type="text"
                                        autoComplete="username"
                                        placeholder="email@contoh.com atau username"
                                        value={data.login}
                                        onChange={(e) => setData('login', e.target.value)}
                                        className="w-full h-12 px-3.5 rounded-[12px] border border-border-control bg-surface text-ink text-[15px]"
                                        required
                                    />
                                    {errors.login && (
                                        <p className="mt-1.5 flex items-center gap-1.5 text-xs font-semibold text-brand">
                                            <AlertCircle className="w-4 h-4 shrink-0" aria-hidden="true" />
                                            <span>{errors.login}</span>
                                        </p>
                                    )}
                                </div>

                                <div>
                                    <label htmlFor="password" className="block text-sm font-semibold text-ink mb-1.5">
                                        Password
                                    </label>
                                    <input
                                        id="password"
                                        type="password"
                                        autoComplete="current-password"
                                        placeholder="Masukkan password"
                                        value={data.password}
                                        onChange={(e) => setData('password', e.target.value)}
                                        className="w-full h-12 px-3.5 rounded-[12px] border border-border-control bg-surface text-ink text-[15px]"
                                        required
                                    />
                                    {errors.password && (
                                        <p className="mt-1.5 flex items-center gap-1.5 text-xs font-semibold text-brand">
                                            <AlertCircle className="w-4 h-4 shrink-0" aria-hidden="true" />
                                            <span>{errors.password}</span>
                                        </p>
                                    )}
                                </div>

                                <div className="flex items-center gap-2.5">
                                    <input
                                        id="remember"
                                        type="checkbox"
                                        checked={data.remember}
                                        onChange={(e) => setData('remember', e.target.checked)}
                                        className="w-4 h-4 accent-brand rounded"
                                    />
                                    <label htmlFor="remember" className="text-sm text-ink-soft">
                                        Ingat saya di perangkat ini
                                    </label>
                                </div>

                                <TactileButton
                                    type="submit"
                                    variant="brand"
                                    disabled={processing}
                                    className="w-full"
                                >
                                    {processing ? 'Memproses...' : 'Masuk'}
                                </TactileButton>
                            </form>

                            <p className="mt-5 text-sm text-center text-ink-soft">
                                Belum punya akun Pelajar?{' '}
                                <Link href="/register" className="font-bold text-brand underline underline-offset-2">
                                    Daftar di sini
                                </Link>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </GuestLayout>
    );
}
```

**Penjelasan Kode — `resources/js/Pages/Auth/Login.jsx`**
- **Fungsi & Tujuan:** Antarmuka masuk terpadu untuk seluruh peran (Pelajar dengan email; Admin dengan username).
- **Penjelasan Kode:**
  - `useForm` mengelola field `login`, `password`, dan `remember`, serta menonaktifkan tombol submit saat `processing` bernilai `true`.
  - Input `login` (`type="text"`) dan `password` memenuhi tinggi 48px (`h-12`) dengan pesan galat per field yang disertai ikon `AlertCircle`.

##### 4. `resources/js/Pages/Auth/Register.jsx` `[BARU]`

```jsx
import React from 'react';
import { Head, Link, useForm } from '@inertiajs/react';
import { AlertCircle } from 'lucide-react';
import GuestLayout from '../../Layouts/GuestLayout';
import TactileButton from '../../Components/UI/TactileButton';

export default function Register() {
    const { data, setData, post, processing, errors } = useForm({
        full_name: '',
        email: '',
        password: '',
        password_confirmation: '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post('/register');
    };

    return (
        <GuestLayout showAuthLinks={false}>
            <Head title="Daftar Akun Pelajar" />

            <div className="flex-1 flex items-center justify-center px-4 py-8 sm:py-12">
                <div className="w-full max-w-4xl grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
                    <div className="md:col-span-5 flex flex-col items-center text-center space-y-3">
                        <img
                            src="/images/pasanku_logo_cream.png"
                            alt="Maskot Pasanku"
                            width={630}
                            height={593}
                            fetchPriority="high"
                            className="w-44 sm:w-56 md:w-64 h-auto"
                        />
                        <h1 className="font-display text-2xl sm:text-[28px] font-bold text-ink">
                            Mari Belajar Pasan!
                        </h1>
                        <p className="text-sm text-ink-soft max-w-xs">
                            Buat akun Pelajar gratis untuk langsung membuka Bagian 1 dan menyimpan progres XP belajarmu.
                        </p>
                    </div>

                    <div className="md:col-span-7">
                        <div className="bg-surface border border-border-subtle rounded-[20px] shadow-focal p-6 sm:p-8">
                            <h2 className="font-display text-xl font-bold text-ink mb-1">
                                Daftar Akun Baru
                            </h2>
                            <p className="text-sm text-ink-soft mb-6">
                                Pendaftaran publik membuat akun Pelajar secara otomatis.
                            </p>

                            <form onSubmit={handleSubmit} className="space-y-4">
                                <div>
                                    <label htmlFor="full_name" className="block text-sm font-semibold text-ink mb-1.5">
                                        Nama Lengkap
                                    </label>
                                    <input
                                        id="full_name"
                                        type="text"
                                        autoComplete="name"
                                        placeholder="Masukkan nama lengkap"
                                        value={data.full_name}
                                        onChange={(e) => setData('full_name', e.target.value)}
                                        className="w-full h-12 px-3.5 rounded-[12px] border border-border-control bg-surface text-ink text-[15px]"
                                        required
                                    />
                                    {errors.full_name && (
                                        <p className="mt-1.5 flex items-center gap-1.5 text-xs font-semibold text-brand">
                                            <AlertCircle className="w-4 h-4 shrink-0" aria-hidden="true" />
                                            <span>{errors.full_name}</span>
                                        </p>
                                    )}
                                </div>

                                <div>
                                    <label htmlFor="email" className="block text-sm font-semibold text-ink mb-1.5">
                                        Email
                                    </label>
                                    <input
                                        id="email"
                                        type="email"
                                        autoComplete="email"
                                        placeholder="nama@email.com"
                                        value={data.email}
                                        onChange={(e) => setData('email', e.target.value)}
                                        className="w-full h-12 px-3.5 rounded-[12px] border border-border-control bg-surface text-ink text-[15px]"
                                        required
                                    />
                                    {errors.email && (
                                        <p className="mt-1.5 flex items-center gap-1.5 text-xs font-semibold text-brand">
                                            <AlertCircle className="w-4 h-4 shrink-0" aria-hidden="true" />
                                            <span>{errors.email}</span>
                                        </p>
                                    )}
                                </div>

                                <div>
                                    <label htmlFor="password" className="block text-sm font-semibold text-ink mb-1.5">
                                        Password (minimal 8 karakter)
                                    </label>
                                    <input
                                        id="password"
                                        type="password"
                                        autoComplete="new-password"
                                        placeholder="Minimal 8 karakter"
                                        value={data.password}
                                        onChange={(e) => setData('password', e.target.value)}
                                        className="w-full h-12 px-3.5 rounded-[12px] border border-border-control bg-surface text-ink text-[15px]"
                                        required
                                    />
                                    {errors.password && (
                                        <p className="mt-1.5 flex items-center gap-1.5 text-xs font-semibold text-brand">
                                            <AlertCircle className="w-4 h-4 shrink-0" aria-hidden="true" />
                                            <span>{errors.password}</span>
                                        </p>
                                    )}
                                </div>

                                <div>
                                    <label
                                        htmlFor="password_confirmation"
                                        className="block text-sm font-semibold text-ink mb-1.5"
                                    >
                                        Konfirmasi Password
                                    </label>
                                    <input
                                        id="password_confirmation"
                                        type="password"
                                        autoComplete="new-password"
                                        placeholder="Ulangi password"
                                        value={data.password_confirmation}
                                        onChange={(e) => setData('password_confirmation', e.target.value)}
                                        className="w-full h-12 px-3.5 rounded-[12px] border border-border-control bg-surface text-ink text-[15px]"
                                        required
                                    />
                                </div>

                                <TactileButton
                                    type="submit"
                                    variant="brand"
                                    disabled={processing}
                                    className="w-full"
                                >
                                    {processing ? 'Mendaftarkan...' : 'Buat Akun Pelajar'}
                                </TactileButton>
                            </form>

                            <p className="mt-5 text-sm text-center text-ink-soft">
                                Sudah punya akun?{' '}
                                <Link href="/login" className="font-bold text-brand underline underline-offset-2">
                                    Masuk sekarang
                                </Link>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </GuestLayout>
    );
}
```

**Penjelasan Kode — `resources/js/Pages/Auth/Register.jsx`**
- **Fungsi & Tujuan:** Formulir pendaftaran Pelajar responsif dengan umpan balik error validasi per kolom.
- **Penjelasan Kode:**
  - `useForm` mengelola payload formulir dan mengirim `post('/register')`.
  - Setiap field input memiliki tinggi `h-12` (48px), label `<label htmlFor>`, dan pesan error disertai ikon `AlertCircle` agar pesan kesalahan tidak hanya mengandalkan warna.

##### 5. `resources/js/Layouts/GuestLayout.jsx` `[BARU]`

```jsx
import React from 'react';
import { Link, usePage } from '@inertiajs/react';

export default function GuestLayout({ children, showAuthLinks = true }) {
    const { auth } = usePage().props;

    return (
        <div className="min-h-screen bg-canvas text-ink flex flex-col">
            <header className="border-b border-border-subtle bg-surface/90 sticky top-0 z-20">
                <div className="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
                    <Link
                        href="/"
                        className="inline-flex items-center gap-2.5 min-h-11 px-1 rounded-[12px]"
                    >
                        <img
                            src="/images/pasanku_app_icon.png"
                            alt="Logo Pasanku"
                            width={36}
                            height={37}
                            className="w-9 h-9 rounded-[8px] object-contain"
                        />
                        <span className="font-display font-bold text-xl tracking-tight text-ink">
                            PASANKU
                        </span>
                    </Link>

                    {showAuthLinks && (
                        <nav aria-label="Navigasi tamu" className="flex items-center gap-2">
                            {auth?.user ? (
                                <Link
                                    href={`/${auth.user.role}`}
                                    className="tactile-brand inline-flex items-center justify-center min-h-11 px-4 rounded-[12px] text-sm font-semibold"
                                >
                                    Buka Dasbor
                                </Link>
                            ) : (
                                <>
                                    <Link
                                        href="/login"
                                        className="inline-flex items-center justify-center min-h-11 px-4 rounded-[12px] text-sm font-semibold text-ink hover:bg-surface-soft"
                                    >
                                        Masuk
                                    </Link>
                                    <Link
                                        href="/register"
                                        className="tactile-brand inline-flex items-center justify-center min-h-11 px-4 rounded-[12px] text-sm font-semibold"
                                    >
                                        Daftar
                                    </Link>
                                </>
                            )}
                        </nav>
                    )}
                </div>
            </header>

            <main className="flex-1 flex flex-col">{children}</main>
        </div>
    );
}
```

**Penjelasan Kode — `resources/js/Layouts/GuestLayout.jsx`**
- **Fungsi & Tujuan:** Kerangka tata letak publik untuk halaman `Welcome`, `Login`, dan `Register`.
- **Penjelasan Kode:**
  - Membaca `auth` dari `usePage().props` untuk menampilkan tautan `Masuk` dan `Daftar` bagi tamu, atau tombol `Buka Dasbor` menuju `/${auth.user.role}` bagi pengguna yang sudah masuk.
  - Prop `showAuthLinks` (default `true`) dapat dimatikan (`false`) pada halaman `/login` dan `/register` agar header tetap bersih tanpa tautan berulang.
  - Seluruh tautan di header memiliki tinggi minimum `min-h-11` (44px) sesuai standar target sentuh.

##### 6. `resources/js/Components/UI/TactileButton.jsx` `[BARU]`

```jsx
import React from 'react';
import { Link } from '@inertiajs/react';

const VARIANT_CLASSES = {
    brand: 'tactile-brand',
    accent: 'tactile-accent',
    success: 'tactile-success',
    neutral: 'tactile-neutral',
};

export default function TactileButton({
    variant = 'brand',
    href = null,
    type = 'button',
    disabled = false,
    className = '',
    children,
    ...props
}) {
    const base =
        'inline-flex items-center justify-center gap-2 min-h-12 px-5 py-2.5 rounded-[12px] font-semibold text-[15px] leading-snug select-none disabled:opacity-60';
    const classes = `${base} ${VARIANT_CLASSES[variant] ?? VARIANT_CLASSES.brand} ${className}`;

    if (href && !disabled) {
        return (
            <Link href={href} className={classes} {...props}>
                {children}
            </Link>
        );
    }

    return (
        <button type={type} disabled={disabled} className={classes} {...props}>
            {children}
        </button>
    );
}
```

**Penjelasan Kode — `resources/js/Components/UI/TactileButton.jsx`**
- **Fungsi & Tujuan:** Menyediakan komponen tombol standar dengan gaya 3D taktil dan tinggi minimum 48px (`min-h-12` ≥ 44px target sentuh).
- **Penjelasan Kode:**
  - Memetakan prop `variant` (`brand`, `accent`, `success`, `neutral`) ke kelas CSS di `resources/css/app.css`.
  - Jika prop `href` diberikan dan tombol tidak `disabled`, komponen merender `<Link>` milik `@inertiajs/react` untuk navigasi SPA; jika tidak, merender elemen `<button>` native untuk aksi form/klik.

##### 7. `resources/js/Components/UI/WovenDivider.jsx` `[BARU]`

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

**Penjelasan Kode — `resources/js/Components/UI/WovenDivider.jsx`**
- **Fungsi & Tujuan:** Elemen pemisah dekoratif bermotif belah ketupat tenun khas Ratahan untuk halaman publik.
- **Penjelasan Kode:** Menggunakan tiga kotak kecil yang diputar 45 derajat (`rotate-45`) dengan warna `--color-brand` dan `--color-accent`, serta atribut `aria-hidden="true"` agar diabaikan oleh *screen reader*.


#### Checkpoint Visual Browser (Bagian A)

Jalankan server Laravel dan bundler Vite di dua terminal PowerShell terpisah:

```powershell
# Terminal 1: server pengembangan Laravel
php artisan serve

# Terminal 2: server HMR Vite untuk React + Tailwind CSS v4
npm run dev
```

**Penjelasan Kode — Menjalankan Server Lokal untuk Checkpoint Visual (PowerShell)**
- **Fungsi & Tujuan:** Menyajikan aplikasi Laravel dan mengompilasi JSX/Tailwind CSS v4 secara *live* dengan Fast Refresh agar perubahan UI langsung terlihat di browser.
- **Penjelasan Kode:** `php artisan serve` berjalan di `http://127.0.0.1:8000`, sementara `npm run dev` menyajikan aset dari `resources/css/app.css` dan `resources/js/app.jsx` selama pengembangan.

Buka browser dan periksa checklist visual berikut *(pastikan sementara `.env` memakai `SESSION_DRIVER=file` bila tabel `sessions` belum dimigrasi)*:
1. **`http://127.0.0.1:8000/` (`Welcome`):** Latar `#FFF9F0` (`--color-canvas`), logo/maskot `pasanku_logo_cream.png` menyatu rapi tanpa kotak putih, pemisah `WovenDivider` tampil di tengah, tombol `MULAI BELAJAR` (merah taktil 3D) dan `SUDAH PUNYA AKUN` memantul ke bawah saat ditekan, dan 3 kartu fitur tersusun 3 kolom di desktop / 1 kolom di mobile.
2. **`http://127.0.0.1:8000/login` (`Login`):** Header tanpa link tamu (`showAuthLinks={false}`), layout 2 kolom di desktop (maskot kiri, form kanan) & 1 kolom di mobile, seluruh input `h-12` (48px), serta ring fokus merah terlihat saat navigasi dengan tombol `Tab`.
3. **`http://127.0.0.1:8000/register` (`Register`):** Navigasi SPA lewat link `Daftar di sini` dari `/login` berpindah mulus tanpa reload halaman penuh, semua label dan placeholder Bahasa Indonesia rapi.

*(Jika Anda mengubah `.env` menjadi `SESSION_DRIVER=file` untuk preview Bagian A, kembalikan ke `SESSION_DRIVER=database` dan `CACHE_STORE=database` sebelum masuk ke Bagian B.)*

---

## Bagian B: Integrasi Backend Nyata & Skema Database Utuh (7 Enum, 25 Tabel, 25 Model, Seeder Awal, Auth & RBAC)

> **Catatan Alur Top-Down (Bagian B):** Integrasi backend disusun dari gerbang HTTP ke lapisan data: **Rute Nyata (`[UBAH → INTEGRASI BACKEND]`) & Controller → FormRequest / Policy / Middleware → Service (`app/Services/`) → Model / Enum / Migration / Seeder**. **Selesaikan seluruh berkas Bagian B terlebih dahulu** sebelum menjalankan tes otomatis di Bagian C.

### Task 1.3: `[UBAH → INTEGRASI BACKEND]` `routes/web.php`, Auth Controllers, FormRequest & Middleware RBAC

#### Tujuan dan Konsep

Sekarang Anda menyambungkan UI Auth yang sudah lolos Checkpoint Visual pada Bagian A ke backend Laravel nyata:
1. **`HandleInertiaRequests` & `EnsureUserHasRole`:** Membagikan `auth.user` (termasuk `total_xp` dari `XpTransaction`) dan `flash` ke React, serta menegakkan otorisasi peran + cek `is_active` di server (`role:admin`, `role:learner`).
2. **Auth FormRequests & Controllers:** `WelcomeController`, `RegisterRequest` + `RegisterController` (memaksa `UserRole::Learner`, mengabaikan input `role` palsu, dan otomatis membuka Bagian 1 di `unit_unlocks`), serta `LoginRequest` + `LoginController` + `LogoutController`.
3. **`[UBAH → INTEGRASI BACKEND] routes/web.php`:** Mengganti tiga rute `[SEMENTARA / MOCK]` dengan rute Welcome/Auth nyata serta 3 rute placeholder terproteksi RBAC (`learner.home`, `admin.dashboard`, `preview.path`) yang akan diganti Controller masing-masing pada modul-modul berikutnya.

#### Berkas yang Dibuat atau Diubah

- `app/Http/Middleware/HandleInertiaRequests.php` `[BARU]`
- `app/Http/Middleware/EnsureUserHasRole.php` `[BARU]`
- `bootstrap/app.php` `[UBAH]`
- `app/Http/Controllers/WelcomeController.php` `[BARU]`
- `app/Http/Requests/Auth/RegisterRequest.php` `[BARU]`
- `app/Http/Controllers/Auth/RegisterController.php` `[BARU]`
- `app/Http/Requests/Auth/LoginRequest.php` `[BARU]`
- `app/Http/Controllers/Auth/LoginController.php` `[BARU]`
- `app/Http/Controllers/Auth/LogoutController.php` `[BARU]`
- `routes/web.php` `[UBAH → INTEGRASI BACKEND]`

#### Langkah dan Kode Lengkap

##### 1. `routes/web.php` `[UBAH → INTEGRASI BACKEND]`

Ganti seluruh isi `routes/web.php` (yang sebelumnya berisi rute `[SEMENTARA / MOCK]` pada Bagian A) dengan rute Auth nyata dan 3 rute placeholder berproteksi RBAC berikut:

```php
<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
});

Route::post('/logout', [LogoutController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Placeholder sementara (diganti Controller asli pada Modul 02, 07, dan 08)
Route::middleware(['auth', 'role:learner'])->prefix('learner')->name('learner.')->group(function () {
    Route::get('/', fn () => response('Learner Home Placeholder'))->name('home');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => response('Admin Dashboard Placeholder'))->name('dashboard');
});

Route::middleware(['auth', 'role:admin'])->prefix('preview')->name('preview.')->group(function () {
    Route::get('/', fn () => response('Preview Path Placeholder'))->name('path');
});
```

**Penjelasan Kode — `routes/web.php` (`[UBAH → INTEGRASI BACKEND]`)**
- **Fungsi & Tujuan:** Menggantikan rute `[SEMENTARA / MOCK]` dengan rute Auth nyata (`WelcomeController`, `LoginController`, `RegisterController`, `LogoutController`) serta 3 rute placeholder berproteksi `['auth', 'role:...']`.
- **Penjelasan Kode:**
  - Middleware `guest` mencegah pengguna yang sudah login membuka `/login` atau `/register` lagi.
  - Tiga placeholder (`learner.home`, `admin.dashboard`, `preview.path`) sudah menegakkan middleware RBAC server yang sesungguhnya, sehingga pengalihan pasca-login/register dan penolakan HTTP `403` langsung aktif sejak Increment 1A.
##### 2. `app/Http/Controllers/WelcomeController.php` `[BARU]`

```php
<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class WelcomeController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Welcome');
    }
}
```

**Penjelasan Kode — `app/Http/Controllers/WelcomeController.php`**
- **Fungsi & Tujuan:** *Thin controller* untuk halaman landing publik `/`.
- **Penjelasan Kode:** Merender komponen `Welcome`; data sesi `auth.user` disuplai otomatis oleh `HandleInertiaRequests`.

##### 3. `app/Http/Controllers/Auth/RegisterController.php` `[BARU]`

```php
<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Profile;
use App\Models\Unit;
use App\Models\UnitUnlock;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class RegisterController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Auth/Register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $user = DB::transaction(function () use ($request) {
            $user = User::create([
                'email' => $request->string('email')->lower()->toString(),
                'password' => Hash::make($request->string('password')->toString()),
            ]);

            $profile = Profile::create([
                'id' => $user->id,
                'full_name' => $request->string('full_name')->trim()->toString(),
                'role' => UserRole::Learner,
                'is_active' => true,
            ]);

            $unitOne = Unit::where('order_number', 1)->first();
            if ($unitOne) {
                UnitUnlock::firstOrCreate(
                    [
                        'user_id' => $profile->id,
                        'unit_id' => $unitOne->id,
                    ],
                    ['unlocked_at' => now()]
                );
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('learner.home');
    }
}
```

**Penjelasan Kode — `app/Http/Controllers/Auth/RegisterController.php`**
- **Fungsi & Tujuan:** Membuat akun `learner` baru, profilnya, sekaligus membuka Bagian 1 (`order_number = 1`) di `unit_unlocks` dalam satu transaksi atomik (Aturan Domain 8).
- **Penjelasan Kode:**
  - `'role' => UserRole::Learner` ditetapkan mutlak di server meskipun pengirim menyisipkan `'role' => 'admin'`.
  - `Auth::login($user)` dan `$request->session()->regenerate()` mengamankan sesi baru sebelum mengalihkan ke `learner.home`.
- **Breakdown Query & Skema/Transaksi:**
  - **`DB::transaction(...)`:** Mengikat pembuatan `users`, `profiles`, dan `unit_unlocks` (untuk Bagian 1) sebagai satu kesatuan atomik sehingga tidak ada Pelajar baru yang gagal membuka Bagian 1.

##### 4. `app/Http/Controllers/Auth/LoginController.php` `[BARU]`

```php
<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class LoginController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Auth/Login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $loginInput = Str::lower(trim($request->string('login')->toString()));
        $throttleKey = Str::transliterate($loginInput.'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'login' => "Terlalu banyak percobaan masuk. Coba lagi dalam {$seconds} detik.",
            ]);
        }

        $field = str_contains($loginInput, '@') ? 'email' : 'username';
        $credentials = [
            $field => $loginInput,
            'password' => $request->string('password')->toString(),
        ];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'login' => 'Email/username atau password tidak sesuai.',
            ]);
        }

        $user = Auth::user()->load('profile');
        $profile = $user->profile;

        if (! $profile || ! $profile->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'login' => 'Email/username atau password tidak sesuai, atau akun sedang dinonaktifkan.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        return match ($profile->role) {
            UserRole::Admin => redirect()->route('admin.dashboard'),
            UserRole::Learner => redirect()->route('learner.home'),
        };
    }
}
```

**Penjelasan Kode — `app/Http/Controllers/Auth/LoginController.php`**
- **Fungsi & Tujuan:** Menangani login `username`/`email` dengan *rate limiting* (maks. 5 kali / 60 detik), pemeriksaan `is_active`, regenerasi sesi, dan pengalihan per peran.
- **Penjelasan Kode:** `str_contains($loginInput, '@') ? 'email' : 'username'` mendeteksi jenis kredensial secara otomatis, sedangkan `match ($profile->role)` mengarahkan ke `admin.dashboard` atau `learner.home`.

##### 5. `app/Http/Controllers/Auth/LogoutController.php` `[BARU]`

```php
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('welcome');
    }
}
```

**Penjelasan Kode — `app/Http/Controllers/Auth/LogoutController.php`**
- **Fungsi & Tujuan:** Mengakhiri sesi pengguna secara bersih.
- **Penjelasan Kode:** Menginvalidasi sesi dan meregenerasi token CSRF sebelum redirect ke `welcome`.

##### 6. `app/Http/Requests/Auth/RegisterRequest.php` `[BARU]`

```php
<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ];
    }
}
```

**Penjelasan Kode — `app/Http/Requests/Auth/RegisterRequest.php`**
- **Fungsi & Tujuan:** Memvalidasi input pendaftaran Pelajar pada batas kepercayaan sebelum menyentuh controller.
- **Penjelasan Kode:** Field `role` tidak masuk ke `rules()` sehingga manipulasi input peran dari browser diabaikan sepenuhnya.

##### 7. `app/Http/Requests/Auth/LoginRequest.php` `[BARU]`

```php
<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
            'remember' => ['boolean'],
        ];
    }
}
```

**Penjelasan Kode — `app/Http/Requests/Auth/LoginRequest.php`**
- **Fungsi & Tujuan:** Memvalidasi input login multi-identitas (`email` atau `username`).
- **Penjelasan Kode:** Field `login` memakai aturan `string` agar username `admin` lolos validasi.

##### 8. `app/Http/Middleware/EnsureUserHasRole.php` `[BARU]`

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        if (! $user) {
            return redirect()->route('login');
        }

        $profile = $user->profile;
        if (! $profile || ! $profile->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            abort(403, 'Akun Anda tidak aktif.');
        }

        if (! in_array($profile->role->value, $roles, true)) {
            abort(403, 'Anda tidak memiliki izin mengakses halaman ini.');
        }

        return $next($request);
    }
}
```

**Penjelasan Kode — `app/Http/Middleware/EnsureUserHasRole.php`**
- **Fungsi & Tujuan:** Menegakkan RBAC dan pemeriksaan status aktif akun di sisi server (Aturan Domain 7).
- **Penjelasan Kode:**
  - Akun nonaktif (`! $profile->is_active`) dilogout paksa, sesinya diinvalidasi, token CSRF diregenerasi, lalu ditolak dengan HTTP `403`.
  - Akses lintas peran (`admin` vs `learner`) ditolak dengan `abort(403, ...)` memakai perbandingan ketat (`strict: true`).

##### 9. `app/Http/Middleware/HandleInertiaRequests.php` `[BARU]`

```php
<?php

namespace App\Http\Middleware;

use App\Models\XpTransaction;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $user = $request->user()?->loadMissing('profile');
        $profile = $user?->profile;

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user && $profile ? [
                    'id' => $user->id,
                    'username' => $user->username,
                    'email' => $user->email,
                    'full_name' => $profile->full_name,
                    'role' => $profile->role->value,
                    'is_active' => $profile->is_active,
                    'total_xp' => (int) XpTransaction::where('user_id', $profile->id)->sum('xp_amount'),
                ] : null,
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'lesson_feedback' => fn () => $request->session()->get('lesson_feedback'),
                'lesson_result' => fn () => $request->session()->get('lesson_result'),
                'quiz_result' => fn () => $request->session()->get('quiz_result'),
                'preview_result' => fn () => $request->session()->get('preview_result'),
            ],
        ];
    }
}
```

**Penjelasan Kode — `app/Http/Middleware/HandleInertiaRequests.php`**
- **Fungsi & Tujuan:** Menyuntikkan *shared props* global (`auth.user` beserta `total_xp` serta seluruh kanal `flash`) ke setiap halaman Inertia.
- **Penjelasan Kode:**
  - Karena tabel `xp_transactions` dan model `XpTransaction` disiapkan pada Task 1.4–1.5 di bawah, `total_xp` langsung dihitung aman dari sekarang (bernilai `0` bagi akun baru).
  - Kanal `flash` (`lesson_feedback`, `lesson_result`, `quiz_result`, `preview_result`) siap dipakai controller pada Increment 1C hingga 3B tanpa perlu mengubah middleware ini lagi.
- **Breakdown Query & Skema/Transaksi:**
  - Proyeksi kolom eksplisit pada `'user'` menjamin kolom sensitif (`password`, `remember_token`) tidak pernah terserialisasi ke JSON `data-page` di browser.

##### 10. `bootstrap/app.php` `[UBAH]`

```php
<?php

use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            HandleInertiaRequests::class,
        ]);

        $middleware->alias([
            'role' => EnsureUserHasRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
```

**Penjelasan Kode — `bootstrap/app.php`**
- **Fungsi & Tujuan:** Mendaftarkan `HandleInertiaRequests` ke grup middleware `web` dan alias `'role'` ke `EnsureUserHasRole`.
- **Penjelasan Kode:** `$middleware->alias(['role' => EnsureUserHasRole::class])` memungkinkan penulisan `role:learner` dan `role:admin` di `routes/web.php`.

---

### Task 1.4: Menulis 25 Eloquent Models UUID, `UserFactory`, dan Seluruh Seeder Awal

#### Tujuan dan Konsep

Agar seluruh 25 tabel dapat langsung diakses secara *type-safe* oleh Seeder, Controller, dan Service di modul ini maupun modul berikutnya, Anda membuat seluruh **25 Eloquent Models** beserta relasi Eloquent dan *Enum casting*-nya sekarang, memperbarui `UserFactory`, lalu menulis keempat seeder resmi PASANKU (`InitialAdminSeeder`, `InitialCurriculumSeeder`, `BadgeSeeder`, `SectionOneContentSeeder`) dan `DatabaseSeeder`.

#### Berkas yang Dibuat atau Diubah

- **25 Eloquent Models (`app/Models/`):**
  - *Auth & Profil:* `User.php` `[UBAH]`, `Profile.php` `[BARU]`
  - *Kurikulum & Kamus:* `Unit.php`, `Lesson.php`, `LessonActivity.php`, `LessonMaterial.php`, `Vocabulary.php`, `MaterialVocabulary.php`, `MaterialExample.php` `[BARU]`
  - *Soal, Kuis & Kunci Jawaban:* `LessonQuestion.php`, `LessonQuestionAnswerKey.php`, `UnitQuiz.php`, `QuizQuestion.php`, `QuizQuestionAnswerKey.php` `[BARU]`
  - *Progres, Percobaan & Remedial:* `UnitUnlock.php`, `LearnerLessonProgress.php`, `LessonActivityProgress.php`, `LessonAttempt.php`, `LessonResponse.php`, `QuizAttempt.php`, `QuizResponse.php`, `RemedialAssignment.php` `[BARU]`
  - *Gamifikasi:* `XpTransaction.php`, `Badge.php`, `UserBadge.php` `[BARU]`
- `database/factories/UserFactory.php` `[UBAH]`
- **5 Berkas Seeder (`database/seeders/`):**
  - `InitialAdminSeeder.php` `[BARU]`
  - `InitialCurriculumSeeder.php` `[BARU]`
  - `BadgeSeeder.php` `[BARU]`
  - `SectionOneContentSeeder.php` `[BARU]`
  - `DatabaseSeeder.php` `[UBAH]`

#### Langkah dan Kode Lengkap: 25 Eloquent Models (`app/Models/`)

##### Grup A — Auth & Profil (`User.php` & `Profile.php`)

###### 1. `app/Models/User.php` `[UBAH]`

```php
<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasUuids, Notifiable;

    protected $fillable = [
        'username',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class, 'id', 'id');
    }
}
```

**Penjelasan Kode — `app/Models/User.php`**
- **Fungsi & Tujuan:** Model `Authenticatable` utama dengan PK UUID (`HasUuids`) dan relasi 1:1 ke `Profile`.
- **Penjelasan Kode:** `$hidden` menyembunyikan `password` dan `remember_token`, sedangkan `profile()` memetakan `hasOne(Profile::class, 'id', 'id')` sesuai pola *Shared Primary Key*.

###### 2. `app/Models/Profile.php` `[BARU]`

```php
<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Profile extends Model
{
    use HasUuids;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'full_name',
        'role',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'role' => UserRole::class,
            'is_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id', 'id');
    }

    public function unitUnlocks(): HasMany
    {
        return $this->hasMany(UnitUnlock::class, 'user_id');
    }

    public function lessonProgress(): HasMany
    {
        return $this->hasMany(LearnerLessonProgress::class, 'user_id');
    }

    public function lessonAttempts(): HasMany
    {
        return $this->hasMany(LessonAttempt::class, 'user_id');
    }

    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class, 'user_id');
    }

    public function remedialAssignments(): HasMany
    {
        return $this->hasMany(RemedialAssignment::class, 'user_id');
    }

    public function xpTransactions(): HasMany
    {
        return $this->hasMany(XpTransaction::class, 'user_id');
    }

    public function userBadges(): HasMany
    {
        return $this->hasMany(UserBadge::class, 'user_id');
    }
}
```

**Penjelasan Kode — `app/Models/Profile.php`**
- **Fungsi & Tujuan:** Pusat relasi domain pengguna (peran `UserRole`, status aktif, pembukaan unit, progres pelajaran, percobaan latihan/kuis, remedial, XP, dan lencana).
- **Penjelasan Kode:** `$incrementing = false` + `'id'` di `$fillable` memungkinkan UUID milik `User` diteruskan saat `Profile::create(...)`. Seluruh relasi `HasMany` memakai FK `'user_id'` yang menunjuk ke `profiles.id`.

##### Grup B — Kurikulum & Kamus (`Unit`, `Lesson`, `LessonActivity`, `LessonMaterial`, `Vocabulary`, `MaterialVocabulary`, `MaterialExample`)

###### 3. `app/Models/Unit.php` `[BARU]`

```php
<?php

namespace App\Models;

use App\Enums\ContentStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Unit extends Model
{
    use HasUuids;

    protected $fillable = [
        'title',
        'description',
        'order_number',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'order_number' => 'integer',
            'status' => ContentStatus::class,
        ];
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('order_number');
    }

    public function quiz(): HasOne
    {
        return $this->hasOne(UnitQuiz::class, 'unit_id');
    }

    public function vocabularies(): HasMany
    {
        return $this->hasMany(Vocabulary::class);
    }
}
```

**Penjelasan Kode — `app/Models/Unit.php`**
- **Fungsi & Tujuan:** Merepresentasikan Bagian (Unit) dalam kurikulum beserta urutan (`order_number`) dan status terbit (`ContentStatus`).
- **Penjelasan Kode:** Memiliki relasi `lessons()` terurut otomatis (`orderBy('order_number')`), `quiz()` (`HasOne` ke `UnitQuiz`), dan `vocabularies()`.

###### 4. `app/Models/Lesson.php` `[BARU]`

```php
<?php

namespace App\Models;

use App\Enums\ContentStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lesson extends Model
{
    use HasUuids;

    protected $fillable = [
        'unit_id',
        'title',
        'description',
        'objective',
        'order_number',
        'content_version',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'order_number' => 'integer',
            'content_version' => 'integer',
            'status' => ContentStatus::class,
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(LessonActivity::class)->orderBy('order_number');
    }

    public function quizQuestions(): HasMany
    {
        return $this->hasMany(QuizQuestion::class, 'primary_lesson_id');
    }
}
```

**Penjelasan Kode — `app/Models/Lesson.php`**
- **Fungsi & Tujuan:** Model Pelajaran di dalam `Unit` lengkap dengan pelacakan revisi `content_version` dan `ContentStatus`.
- **Penjelasan Kode:** Terhubung ke induk `unit()`, daftar terurut `activities()`, dan soal kuis yang memetakan `primary_lesson_id` lewat `quizQuestions()`.

###### 5. `app/Models/LessonActivity.php` `[BARU]`

```php
<?php

namespace App\Models;

use App\Enums\ActivityType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class LessonActivity extends Model
{
    use HasUuids;

    protected $fillable = [
        'lesson_id',
        'activity_type',
        'title',
        'instruction',
        'order_number',
        'is_required',
    ];

    protected function casts(): array
    {
        return [
            'activity_type' => ActivityType::class,
            'order_number' => 'integer',
            'is_required' => 'boolean',
        ];
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function material(): HasOne
    {
        return $this->hasOne(LessonMaterial::class, 'activity_id');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(LessonQuestion::class, 'activity_id')->orderBy('order_number');
    }
}
```

**Penjelasan Kode — `app/Models/LessonActivity.php`**
- **Fungsi & Tujuan:** Mewakili satu langkah aktivitas (`material` atau `exercise`) dalam alur sebuah `Lesson`.
- **Penjelasan Kode:** Jika `activity_type === ActivityType::Material`, ia memuat `material()`; jika `Exercise`, ia memuat koleksi terurut `questions()`.

###### 6. `app/Models/LessonMaterial.php` `[BARU]`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LessonMaterial extends Model
{
    use HasUuids;

    protected $fillable = [
        'activity_id',
        'content',
        'explanation',
        'estimated_duration',
    ];

    protected function casts(): array
    {
        return [
            'estimated_duration' => 'integer',
        ];
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(LessonActivity::class, 'activity_id');
    }

    public function vocabularies(): BelongsToMany
    {
        return $this->belongsToMany(Vocabulary::class, 'material_vocabularies', 'material_id', 'vocabulary_id')
            ->withPivot(['id', 'order_number'])
            ->orderByPivot('order_number');
    }

    public function examples(): HasMany
    {
        return $this->hasMany(MaterialExample::class, 'material_id')->orderBy('order_number');
    }
}
```

**Penjelasan Kode — `app/Models/LessonMaterial.php`**
- **Fungsi & Tujuan:** Menyimpan narasi materi singkat, catatan baca (`explanation`), kosakata terkait, dan contoh kalimat.
- **Penjelasan Kode:** `vocabularies()` memakai relasi `BelongsToMany` melalui tabel pivot `material_vocabularies` dengan pengurutan pivot `order_number`.

###### 7. `app/Models/Vocabulary.php` `[BARU]`

```php
<?php

namespace App\Models;

use App\Enums\ContentStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Vocabulary extends Model
{
    use HasUuids;

    protected $fillable = [
        'unit_id',
        'first_lesson_id',
        'pasan_word',
        'indonesian_meaning',
        'category',
        'source_note',
        'validation_status',
    ];

    protected function casts(): array
    {
        return [
            'validation_status' => ContentStatus::class,
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function firstLesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class, 'first_lesson_id');
    }

    public function materials(): BelongsToMany
    {
        return $this->belongsToMany(LessonMaterial::class, 'material_vocabularies', 'vocabulary_id', 'material_id');
    }

    /** Entri kamus mandiri: tidak dimiliki pelajaran mana pun (first_lesson_id kosong). */
    public function scopeDictionary($query)
    {
        return $query->whereNull('first_lesson_id');
    }
}
```

**Penjelasan Kode — `app/Models/Vocabulary.php`**
- **Fungsi & Tujuan:** Menyimpan kosakata Bahasa Pasan baik yang terikat pada materi pelajaran maupun entri kamus mandiri Admin.
- **Penjelasan Kode:** `scopeDictionary()` memfilter entri kamus mandiri (`whereNull('first_lesson_id')`) agar terpisah dari kosakata internal materi lesson, dan `validation_status` di-cast ke `ContentStatus`.

###### 8. `app/Models/MaterialVocabulary.php` `[BARU]`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialVocabulary extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'material_id',
        'vocabulary_id',
        'order_number',
    ];

    public function material(): BelongsTo
    {
        return $this->belongsTo(LessonMaterial::class, 'material_id');
    }

    public function vocabulary(): BelongsTo
    {
        return $this->belongsTo(Vocabulary::class);
    }
}
```

**Penjelasan Kode — `app/Models/MaterialVocabulary.php`**
- **Fungsi & Tujuan:** Model tabel pivot terurut antara `LessonMaterial` dan `Vocabulary`.
- **Penjelasan Kode:** Menonaktifkan `$timestamps = false` dan menyediakan relasi `material()` serta `vocabulary()`.

###### 9. `app/Models/MaterialExample.php` `[BARU]`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialExample extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'material_id',
        'pasan_text',
        'indonesian_translation',
        'order_number',
    ];

    public function material(): BelongsTo
    {
        return $this->belongsTo(LessonMaterial::class, 'material_id');
    }
}
```

**Penjelasan Kode — `app/Models/MaterialExample.php`**
- **Fungsi & Tujuan:** Menyimpan daftar contoh kalimat Bahasa Pasan beserta terjemahannya pada sebuah `LessonMaterial`.
- **Penjelasan Kode:** Menonaktifkan `$timestamps = false` sesuai skema DB dan terhubung ke induk `material()`.

##### Grup C — Soal, Kuis & Kunci Jawaban (`LessonQuestion`, `LessonQuestionAnswerKey`, `UnitQuiz`, `QuizQuestion`, `QuizQuestionAnswerKey`)

###### 10. `app/Models/LessonQuestion.php` `[BARU]`

```php
<?php

namespace App\Models;

use App\Enums\QuestionType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class LessonQuestion extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'activity_id',
        'question_type',
        'question_text',
        'question_data',
        'explanation',
        'points',
        'order_number',
    ];

    protected function casts(): array
    {
        return [
            'question_type' => QuestionType::class,
            'question_data' => 'array',
            'points' => 'float',
            'order_number' => 'integer',
        ];
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(LessonActivity::class, 'activity_id');
    }

    public function answerKey(): HasOne
    {
        return $this->hasOne(LessonQuestionAnswerKey::class, 'question_id');
    }
}
```

**Penjelasan Kode — `app/Models/LessonQuestion.php`**
- **Fungsi & Tujuan:** Model soal latihan pada aktivitas `exercise` (tanpa kolom kunci jawaban).
- **Penjelasan Kode:** `question_type` di-cast ke `QuestionType` dan `question_data` di-cast ke `array`. Relasi `answerKey()` hanya boleh di-query oleh Admin/Preview/ScoringService dan **dilarang** di-*eager-load* oleh controller Pelajar (Aturan Domain 1).

###### 11. `app/Models/LessonQuestionAnswerKey.php` `[BARU]`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LessonQuestionAnswerKey extends Model
{
    public $incrementing = false;

    public $timestamps = false;

    protected $primaryKey = 'question_id';

    protected $keyType = 'string';

    protected $fillable = [
        'question_id',
        'answer_key',
    ];

    protected function casts(): array
    {
        return [
            'answer_key' => 'array',
        ];
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(LessonQuestion::class, 'question_id');
    }
}
```

**Penjelasan Kode — `app/Models/LessonQuestionAnswerKey.php`**
- **Fungsi & Tujuan:** Menyimpan kunci jawaban soal latihan secara terisolasi.
- **Penjelasan Kode:** Memakai `question_id` (UUID) sebagai *primary key* non-increment dan meng-cast kolom JSON `answer_key` ke `array`.

###### 12. `app/Models/UnitQuiz.php` `[BARU]`

```php
<?php

namespace App\Models;

use App\Enums\ContentStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UnitQuiz extends Model
{
    use HasUuids;

    protected $fillable = [
        'unit_id',
        'title',
        'description',
        'passing_score',
        'content_version',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'passing_score' => 'float',
            'content_version' => 'integer',
            'status' => ContentStatus::class,
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(QuizQuestion::class, 'quiz_id')->orderBy('order_number');
    }
}
```

**Penjelasan Kode — `app/Models/UnitQuiz.php`**
- **Fungsi & Tujuan:** Model Kuis Bagian (1 kuis per `Unit`) dengan skor kelulusan default 75 dan pelacakan `content_version`.
- **Penjelasan Kode:** Terhubung ke `unit()` dan koleksi terurut `questions()`.

###### 13. `app/Models/QuizQuestion.php` `[BARU]`

```php
<?php

namespace App\Models;

use App\Enums\QuestionType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class QuizQuestion extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'quiz_id',
        'primary_lesson_id',
        'question_type',
        'question_text',
        'question_data',
        'explanation',
        'points',
        'order_number',
    ];

    protected function casts(): array
    {
        return [
            'question_type' => QuestionType::class,
            'question_data' => 'array',
            'points' => 'float',
            'order_number' => 'integer',
        ];
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(UnitQuiz::class, 'quiz_id');
    }

    public function primaryLesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class, 'primary_lesson_id');
    }

    public function answerKey(): HasOne
    {
        return $this->hasOne(QuizQuestionAnswerKey::class, 'question_id');
    }
}
```

**Penjelasan Kode — `app/Models/QuizQuestion.php`**
- **Fungsi & Tujuan:** Model butir soal Kuis Bagian (tanpa kunci jawaban).
- **Penjelasan Kode:** Memetakan relasi wajib `primaryLesson()` (`primary_lesson_id`) sebagai acuan `RecommendationService` menghitung kesalahan per pelajaran; `answerKey()` tidak pernah di-*eager-load* di controller Pelajar.

###### 14. `app/Models/QuizQuestionAnswerKey.php` `[BARU]`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuizQuestionAnswerKey extends Model
{
    public $incrementing = false;

    public $timestamps = false;

    protected $primaryKey = 'question_id';

    protected $keyType = 'string';

    protected $fillable = [
        'question_id',
        'answer_key',
    ];

    protected function casts(): array
    {
        return [
            'answer_key' => 'array',
        ];
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(QuizQuestion::class, 'question_id');
    }
}
```

**Penjelasan Kode — `app/Models/QuizQuestionAnswerKey.php`**
- **Fungsi & Tujuan:** Menyimpan kunci jawaban soal Kuis Bagian secara terpisah dari tabel soal.
- **Penjelasan Kode:** Menggunakan `question_id` sebagai PK non-increment dan meng-cast `answer_key` ke `array`.

##### Grup D — Progres Belajar, Percobaan & Remedial (`UnitUnlock`, `LearnerLessonProgress`, `LessonActivityProgress`, `LessonAttempt`, `LessonResponse`, `QuizAttempt`, `QuizResponse`, `RemedialAssignment`)

###### 15. `app/Models/UnitUnlock.php` `[BARU]`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UnitUnlock extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'unit_id',
        'unlocked_at',
    ];

    protected function casts(): array
    {
        return [
            'unlocked_at' => 'datetime',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class, 'user_id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }
}
```

**Penjelasan Kode — `app/Models/UnitUnlock.php`**
- **Fungsi & Tujuan:** Mencatat setiap Bagian (`Unit`) yang sudah terbuka permanen bagi seorang Pelajar.
- **Penjelasan Kode:** Menghubungkan `profile()` dan `unit()` dengan timestamp `unlocked_at` (diisi saat registrasi Bagian 1 dan saat lulus Kuis Bagian).

###### 16. `app/Models/LearnerLessonProgress.php` `[BARU]`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearnerLessonProgress extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $table = 'learner_lesson_progress';

    protected $fillable = [
        'user_id',
        'lesson_id',
        'completed_content_version',
        'best_score',
        'status',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'completed_content_version' => 'integer',
            'best_score' => 'float',
            'completed_at' => 'datetime',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class, 'user_id');
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }
}
```

**Penjelasan Kode — `app/Models/LearnerLessonProgress.php`**
- **Fungsi & Tujuan:** Menyimpan status kelulusan reguler, versi konten terselesaikan, dan skor terbaik per pelajaran untuk Pelajar.
- **Penjelasan Kode:** Menetapkan `$table = 'learner_lesson_progress'` secara eksplisit dan menghubungkan `profile()` serta `lesson()`.

###### 17. `app/Models/LessonActivityProgress.php` `[BARU]`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LessonActivityProgress extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $table = 'lesson_activity_progress';

    protected $fillable = [
        'user_id',
        'lesson_id',
        'activity_id',
        'progress_type',
        'remedial_assignment_id',
        'status',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class, 'user_id');
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(LessonActivity::class, 'activity_id');
    }

    public function remedialAssignment(): BelongsTo
    {
        return $this->belongsTo(RemedialAssignment::class, 'remedial_assignment_id');
    }
}
```

**Penjelasan Kode — `app/Models/LessonActivityProgress.php`**
- **Fungsi & Tujuan:** Melacak penyelesaian per aktivitas materi/latihan dengan pemisahan `progress_type` (`regular` vs `remedial`).
- **Penjelasan Kode:** Relasi `remedialAssignment()` mengaitkan progres aktivitas mode remedial ke tugas remedial tertentu tanpa menimpa progres reguler.

###### 18. `app/Models/LessonAttempt.php` `[BARU]`

```php
<?php

namespace App\Models;

use App\Enums\AttemptStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LessonAttempt extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'lesson_id',
        'attempt_type',
        'remedial_assignment_id',
        'attempt_number',
        'score',
        'status',
        'content_version',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'attempt_number' => 'integer',
            'score' => 'float',
            'status' => AttemptStatus::class,
            'content_version' => 'integer',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class, 'user_id');
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function remedialAssignment(): BelongsTo
    {
        return $this->belongsTo(RemedialAssignment::class, 'remedial_assignment_id');
    }

    public function responses(): HasMany
    {
        return $this->hasMany(LessonResponse::class, 'attempt_id');
    }
}
```

**Penjelasan Kode — `app/Models/LessonAttempt.php`**
- **Fungsi & Tujuan:** Mencatat riwayat sesi pengerjaan pelajaran (mode `regular` maupun `remedial`) beserta skor, versi konten, dan status `AttemptStatus`.
- **Penjelasan Kode:** Terhubung ke `profile()`, `lesson()`, `remedialAssignment()`, serta daftar jawaban soal `responses()`.

###### 19. `app/Models/LessonResponse.php` `[BARU]`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LessonResponse extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'attempt_id',
        'question_id',
        'response_data',
        'is_correct',
        'earned_points',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'response_data' => 'array',
            'is_correct' => 'boolean',
            'earned_points' => 'float',
            'submitted_at' => 'datetime',
        ];
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(LessonAttempt::class, 'attempt_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(LessonQuestion::class, 'question_id');
    }
}
```

**Penjelasan Kode — `app/Models/LessonResponse.php`**
- **Fungsi & Tujuan:** Menyimpan jawaban Pelajar per soal pada satu `LessonAttempt` beserta hasil penilaian server (`is_correct`, `earned_points`).
- **Penjelasan Kode:** Meng-cast `response_data` ke `array` dan menghubungkan `attempt()` serta `question()`.

###### 20. `app/Models/QuizAttempt.php` `[BARU]`

```php
<?php

namespace App\Models;

use App\Enums\AttemptStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizAttempt extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'quiz_id',
        'attempt_number',
        'score',
        'status',
        'content_version',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'attempt_number' => 'integer',
            'score' => 'float',
            'status' => AttemptStatus::class,
            'content_version' => 'integer',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class, 'user_id');
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(UnitQuiz::class, 'quiz_id');
    }

    public function responses(): HasMany
    {
        return $this->hasMany(QuizResponse::class, 'attempt_id');
    }

    public function remedialAssignments(): HasMany
    {
        return $this->hasMany(RemedialAssignment::class, 'quiz_attempt_id')->orderBy('priority_order');
    }
}
```

**Penjelasan Kode — `app/Models/QuizAttempt.php`**
- **Fungsi & Tujuan:** Mencatat setiap percobaan Kuis Bagian oleh Pelajar beserta skor akhir dan status `AttemptStatus`.
- **Penjelasan Kode:** Memiliki relasi `responses()` dan `remedialAssignments()` (terurut menurut `priority_order` bila percobaan kuis gagal).

###### 21. `app/Models/QuizResponse.php` `[BARU]`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuizResponse extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'attempt_id',
        'question_id',
        'response_data',
        'is_correct',
        'earned_points',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'response_data' => 'array',
            'is_correct' => 'boolean',
            'earned_points' => 'float',
            'submitted_at' => 'datetime',
        ];
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(QuizAttempt::class, 'attempt_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(QuizQuestion::class, 'question_id');
    }
}
```

**Penjelasan Kode — `app/Models/QuizResponse.php`**
- **Fungsi & Tujuan:** Menyimpan jawaban per butir soal Kuis Bagian beserta skor dan status kebenarannya.
- **Penjelasan Kode:** Terhubung ke `attempt()` (`QuizAttempt`) dan `question()` (`QuizQuestion`).

###### 22. `app/Models/RemedialAssignment.php` `[BARU]`

```php
<?php

namespace App\Models;

use App\Enums\RemedialStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RemedialAssignment extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'quiz_attempt_id',
        'lesson_id',
        'error_count',
        'priority_order',
        'content_version',
        'status',
        'created_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'error_count' => 'integer',
            'priority_order' => 'integer',
            'content_version' => 'integer',
            'status' => RemedialStatus::class,
            'created_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class, 'user_id');
    }

    public function quizAttempt(): BelongsTo
    {
        return $this->belongsTo(QuizAttempt::class, 'quiz_attempt_id');
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }
}
```

**Penjelasan Kode — `app/Models/RemedialAssignment.php`**
- **Fungsi & Tujuan:** Menyimpan daftar rekomendasi remedial prioritas (maksimal 3 lesson per percobaan kuis gagal) beserta `error_count`, `priority_order`, dan status `RemedialStatus`.
- **Penjelasan Kode:** Menghubungkan `profile()`, `quizAttempt()`, dan `lesson()` yang wajib diulang sebelum kuis ulang dibuka.

##### Grup E — Gamifikasi (`XpTransaction`, `Badge`, `UserBadge`)

###### 23. `app/Models/XpTransaction.php` `[BARU]`

```php
<?php

namespace App\Models;

use App\Enums\XpActivityType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class XpTransaction extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'activity_type',
        'reference_id',
        'xp_amount',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'activity_type' => XpActivityType::class,
            'xp_amount' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class, 'user_id');
    }
}
```

**Penjelasan Kode — `app/Models/XpTransaction.php`**
- **Fungsi & Tujuan:** Buku besar perolehan XP (`lesson` +10, `remedial` +5, `quiz` +25) yang dilindungi unique constraint di DB.
- **Penjelasan Kode:** Meng-cast `activity_type` ke `XpActivityType` dan `xp_amount` ke `integer`.

###### 24. `app/Models/Badge.php` `[BARU]`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Badge extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'code',
        'name',
        'description',
        'icon',
    ];

    public function userBadges(): HasMany
    {
        return $this->hasMany(UserBadge::class, 'badge_id');
    }
}
```

**Penjelasan Kode — `app/Models/Badge.php`**
- **Fungsi & Tujuan:** Master definisi 5 lencana pencapaian (`code`, `name`, `description`, `icon`).
- **Penjelasan Kode:** Memiliki relasi `userBadges()` ke kepemilikan lencana per Pelajar.

###### 25. `app/Models/UserBadge.php` `[BARU]`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserBadge extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'badge_id',
        'awarded_at',
    ];

    protected function casts(): array
    {
        return [
            'awarded_at' => 'datetime',
        ];
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class, 'user_id');
    }

    public function badge(): BelongsTo
    {
        return $this->belongsTo(Badge::class);
    }
}
```

**Penjelasan Kode — `app/Models/UserBadge.php`**
- **Fungsi & Tujuan:** Mencatat lencana yang telah diraih oleh masing-masing Pelajar beserta waktu pemberian (`awarded_at`).
- **Penjelasan Kode:** Menghubungkan `profile()` dan `badge()` dengan indeks unik `(user_id, badge_id)` di DB.

##### Factory: `database/factories/UserFactory.php` `[UBAH]`

```php
<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
```

**Penjelasan Kode — `database/factories/UserFactory.php`**
- **Fungsi & Tujuan:** Factory pembuatan data `User` yang cepat untuk pengujian Pest.
- **Penjelasan Kode:** Menghapus atribut `name` bawaan Laravel (karena nama lengkap ada di tabel `profiles`) dan men-cache hash password ke `$password`.

#### Langkah dan Kode Lengkap: Seluruh Seeder Awal (`database/seeders/`)

##### 1. `database/seeders/InitialAdminSeeder.php` `[BARU]`

```php
<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InitialAdminSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'username' => 'admin',
                'legacy_email' => 'admin@pasanku.test',
                'full_name' => 'Admin Pasanku',
                'role' => UserRole::Admin,
            ],
        ];

        foreach ($accounts as $account) {
            $user = User::where('username', $account['username'])
                ->orWhere('email', $account['legacy_email'])
                ->first();

            if ($user) {
                $user->update([
                    'username' => $account['username'],
                    'email' => null,
                ]);
            } else {
                $user = User::create([
                    'username' => $account['username'],
                    'email' => null,
                    'password' => Hash::make('password123'),
                ]);
            }

            Profile::updateOrCreate(
                ['id' => $user->id],
                [
                    'full_name' => $account['full_name'],
                    'role' => $account['role'],
                    'is_active' => true,
                ]
            );
        }
    }
}
```

**Penjelasan Kode — `database/seeders/InitialAdminSeeder.php`**
- **Fungsi & Tujuan:** Menanamkan akun awal `admin` (username `admin`, password `password123`) karena pendaftaran publik hanya boleh membuat akun `learner` (Aturan Domain 8).
- **Penjelasan Kode:** Memeriksa `username` atau `legacy_email` sebelum membuat akun baru agar seeder bersifat idempoten jika dijalankan ulang.
- **Breakdown Query & Skema/Transaksi:**
  - `Profile::updateOrCreate(['id' => $user->id], [...])` memastikan relasi *Shared Primary Key* `users.id = profiles.id` dan status `is_active => true` selalu sinkron.

##### 2. `database/seeders/InitialCurriculumSeeder.php` `[BARU]`

```php
<?php

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Models\Lesson;
use App\Models\Unit;
use App\Models\UnitQuiz;
use Illuminate\Database\Seeder;

class InitialCurriculumSeeder extends Seeder
{
    public function run(): void
    {
        $curriculum = [
            1 => [
                'title' => 'Identitas, Sapaan & Kata Tanya',
                'description' => "Mengenal kata ganti orang, kata sandang 'i', salam harian, menanyakan kabar, keberadaan, perpisahan, kata tanya dasar, dan perkenalan diri.",
                'lessons' => [
                    1 => 'Kata Ganti Tunggal & Jamak Awal',
                    2 => "Kata Ganti Jamak & Sandang 'i'",
                    3 => 'Salam Harian & Respon Sopan',
                    4 => 'Tanya Kabar, Keberadaan & Pamit',
                    5 => 'Kata Tanya & Perkenalan Diri',
                ],
            ],
            2 => [
                'title' => 'Perkenalan Diri dan Identitas',
                'description' => 'Mempelajari kata ganti orang, menyebutkan nama, asal daerah, tempat tinggal, dan perkenalan diri.',
                'lessons' => [
                    1 => 'Kata Ganti Orang (Saya, Kamu, Dia)',
                    2 => 'Menyebutkan Nama',
                    3 => 'Menanyakan & Menyebutkan Asal',
                    4 => 'Menyebutkan Tempat Tinggal',
                    5 => 'Memperkenalkan Diri',
                ],
            ],
            3 => [
                'title' => 'Angka dan Benda di Sekitar',
                'description' => 'Mengenal angka 1 sampai 10, benda di sekitar, menyebutkan jumlah benda, dan penggunaannya dalam ungkapan.',
                'lessons' => [
                    1 => 'Angka 1 sampai 5',
                    2 => 'Angka 6 sampai 10',
                    3 => 'Benda-benda di Sekitar',
                    4 => 'Menyebutkan Jumlah Benda',
                    5 => 'Angka & Nama Benda dalam Ungkapan',
                ],
            ],
            4 => [
                'title' => 'Keluarga dan Kehidupan Sehari-hari',
                'description' => 'Mengenal anggota keluarga, orang di sekitar, makanan dan minuman, serta aktivitas sehari-hari.',
                'lessons' => [
                    1 => 'Anggota Keluarga',
                    2 => 'Orang-orang di Sekitar',
                    3 => 'Makanan dan Minuman',
                    4 => 'Aktivitas Sehari-hari',
                    5 => 'Kosakata dalam Ungkapan Sederhana',
                ],
            ],
            5 => [
                'title' => 'Ungkapan dan Percakapan Sederhana',
                'description' => 'Menyusun ungkapan sederhana serta mempraktikkan percakapan seputar sapaan, perkenalan, dan keluarga.',
                'lessons' => [
                    1 => 'Susunan Ungkapan Sederhana',
                    2 => 'Percakapan Sapaan',
                    3 => 'Percakapan Perkenalan Diri',
                    4 => 'Percakapan tentang Keluarga',
                    5 => 'Percakapan Sehari-hari',
                ],
            ],
        ];

        foreach ($curriculum as $unitOrder => $unitData) {
            $unit = Unit::updateOrCreate(
                ['order_number' => $unitOrder],
                [
                    'title' => $unitData['title'],
                    'description' => $unitData['description'],
                    'status' => ContentStatus::Published,
                ]
            );

            foreach ($unitData['lessons'] as $lessonOrder => $lessonTitle) {
                Lesson::firstOrCreate(
                    [
                        'unit_id' => $unit->id,
                        'order_number' => $lessonOrder,
                    ],
                    [
                        'title' => $lessonTitle,
                        'description' => null,
                        'objective' => null,
                        'content_version' => 1,
                        'status' => ContentStatus::Draft,
                    ]
                );
            }

            UnitQuiz::firstOrCreate(
                ['unit_id' => $unit->id],
                [
                    'title' => "Kuis Bagian {$unitOrder}: {$unitData['title']}",
                    'description' => "Evaluasi pemahaman seluruh materi pada Bagian {$unitOrder}.",
                    'passing_score' => 75.00,
                    'content_version' => 1,
                    'status' => ContentStatus::Draft,
                ]
            );
        }
    }
}
```

**Penjelasan Kode — `database/seeders/InitialCurriculumSeeder.php`**
- **Fungsi & Tujuan:** Menanamkan kerangka lengkap 5 Bagian (`units` `published`), 25 Pelajaran (`lessons` awal `draft`), dan 5 kerangka Kuis Bagian (`unit_quizzes` awal `draft`).
- **Penjelasan Kode:** `firstOrCreate` memastikan seeder aman dijalankan ulang tanpa menimpa pelajaran/kuis Bagian 1 yang sudah diisi oleh `SectionOneContentSeeder`.

##### 3. `database/seeders/BadgeSeeder.php` `[BARU]`

```php
<?php

namespace Database\Seeders;

use App\Models\Badge;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    public function run(): void
    {
        $badges = [
            [
                'code' => 'first_lesson',
                'name' => 'Langkah Pertama',
                'description' => 'Menyelesaikan lesson Bahasa Pasan pertama dengan nilai lulus.',
                'icon' => 'sparkles',
            ],
            [
                'code' => 'first_unit',
                'name' => 'Penakluk Bagian Pertama',
                'description' => 'Lulus Kuis Bagian 1 dengan skor minimal 75.',
                'icon' => 'trophy',
            ],
            [
                'code' => 'comeback_learner',
                'name' => 'Pantang Menyerah',
                'description' => 'Menyelesaikan lesson remedial pertama setelah evaluasi kuis.',
                'icon' => 'flame',
            ],
            [
                'code' => 'xp_collector_100',
                'name' => 'Pengumpul 100 XP',
                'description' => 'Mengumpulkan minimal 100 XP dari seluruh aktivitas belajar.',
                'icon' => 'award',
            ],
            [
                'code' => 'curriculum_master',
                'name' => 'Penjelajah Bahasa Pasan',
                'description' => 'Menyelesaikan seluruh 5 Kuis Bagian pada kurikulum Pasanku.',
                'icon' => 'crown',
            ],
        ];

        foreach ($badges as $badge) {
            Badge::updateOrCreate(
                ['code' => $badge['code']],
                $badge
            );
        }
    }
}
```

**Penjelasan Kode — `database/seeders/BadgeSeeder.php`**
- **Fungsi & Tujuan:** Mengisi master 5 lencana pencapaian resmi PASANKU secara idempoten berdasarkan `code` unik.
- **Penjelasan Kode:** `Badge::updateOrCreate(['code' => $badge['code']], $badge)` memastikan kode lencana (`first_lesson`, `first_unit`, `comeback_learner`, `xp_collector_100`, `curriculum_master`) konsisten dengan aturan `GamificationService`.

##### 4. `database/seeders/SectionOneContentSeeder.php` `[BARU]`

```php
<?php

namespace Database\Seeders;

use App\Enums\ActivityType;
use App\Enums\ContentStatus;
use App\Enums\QuestionType;
use App\Models\Lesson;
use App\Models\MaterialExample;
use App\Models\Unit;
use App\Models\UnitQuiz;
use App\Models\Vocabulary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SectionOneContentSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $unit1 = Unit::where('order_number', 1)->firstOrFail();
            $unit1->update([
                'title' => 'Identitas, Sapaan & Kata Tanya',
                'description' => "Mengenal kata ganti orang, kata sandang 'i', salam harian, menanyakan kabar, keberadaan, perpisahan, kata tanya dasar, dan perkenalan diri.",
                'status' => ContentStatus::Published,
            ]);

            $quiz = UnitQuiz::where('unit_id', $unit1->id)->firstOrFail();

            $lessonDefinitions = $this->lessonDefinitions();
            $quizQuestions = [];

            foreach ($lessonDefinitions as $orderNumber => $definition) {
                $lesson = Lesson::updateOrCreate(
                    [
                        'unit_id' => $unit1->id,
                        'order_number' => $orderNumber,
                    ],
                    [
                        'title' => $definition['title'],
                        'description' => $definition['description'],
                        'objective' => $definition['objective'],
                        'content_version' => 1,
                        'status' => ContentStatus::Published,
                    ]
                );

                $this->resetLessonContent($lesson);

                $activityOrder = 1;
                foreach ($definition['segments'] as $segment) {
                    $materialActivity = $lesson->activities()->create([
                        'activity_type' => ActivityType::Material,
                        'title' => $segment['material_title'],
                        'instruction' => 'Pelajari kosakata dan catatan baca berikut sebelum melanjutkan ke latihan.',
                        'order_number' => $activityOrder++,
                        'is_required' => true,
                    ]);

                    $material = $materialActivity->material()->create([
                        'content' => $segment['material_content'],
                        'explanation' => $segment['material_explanation'],
                        'estimated_duration' => 3,
                    ]);

                    foreach ($segment['vocabularies'] as $vocabIndex => $vocabData) {
                        $vocab = Vocabulary::create([
                            'unit_id' => $unit1->id,
                            'first_lesson_id' => $lesson->id,
                            'pasan_word' => $vocabData['pasan_word'],
                            'indonesian_meaning' => $vocabData['indonesian_meaning'],
                            'category' => $vocabData['category'],
                            'source_note' => 'Materi Modul 1 Bahasa Pasan (Ratahan)',
                            'validation_status' => ContentStatus::Published,
                        ]);

                        $material->vocabularies()->attach($vocab->id, [
                            'id' => Str::uuid()->toString(),
                            'order_number' => $vocabIndex + 1,
                        ]);
                    }

                    foreach ($segment['examples'] as $exampleIndex => $exampleData) {
                        MaterialExample::create([
                            'material_id' => $material->id,
                            'pasan_text' => $exampleData['pasan_text'],
                            'indonesian_translation' => $exampleData['indonesian_translation'],
                            'order_number' => $exampleIndex + 1,
                        ]);
                    }

                    $exerciseActivity = $lesson->activities()->create([
                        'activity_type' => ActivityType::Exercise,
                        'title' => $segment['exercise_title'],
                        'instruction' => 'Pilih atau susun jawaban yang paling tepat.',
                        'order_number' => $activityOrder++,
                        'is_required' => true,
                    ]);

                    foreach ($segment['questions'] as $questionIndex => $questionData) {
                        $question = $exerciseActivity->questions()->create([
                            'question_type' => $questionData['question_type'],
                            'question_text' => $questionData['question_text'],
                            'question_data' => $questionData['question_data'],
                            'explanation' => $questionData['explanation'],
                            'points' => 10.00,
                            'order_number' => $questionIndex + 1,
                        ]);

                        $question->answerKey()->create([
                            'answer_key' => $questionData['answer_key'],
                        ]);

                        if ($questionData['in_quiz'] ?? false) {
                            $quizQuestions[] = [
                                'primary_lesson_id' => $lesson->id,
                                'question_type' => $questionData['question_type'],
                                'question_text' => $questionData['question_text'],
                                'question_data' => $questionData['question_data'],
                                'explanation' => $questionData['explanation'],
                                'answer_key' => $questionData['answer_key'],
                            ];
                        }
                    }
                }
            }

            $quiz->update([
                'title' => "Kuis Bagian 1: {$unit1->title}",
                'description' => 'Evaluasi pemahaman seluruh materi pada Bagian 1.',
                'passing_score' => 75.00,
                'content_version' => 1,
                'status' => ContentStatus::Published,
            ]);

            $quiz->questions()->delete();

            foreach ($quizQuestions as $quizIndex => $quizItem) {
                $quizQuestion = $quiz->questions()->create([
                    'primary_lesson_id' => $quizItem['primary_lesson_id'],
                    'question_type' => $quizItem['question_type'],
                    'question_text' => $quizItem['question_text'],
                    'question_data' => $quizItem['question_data'],
                    'explanation' => $quizItem['explanation'],
                    'points' => 5.00,
                    'order_number' => $quizIndex + 1,
                ]);

                $quizQuestion->answerKey()->create([
                    'answer_key' => $quizItem['answer_key'],
                ]);
            }
        });
    }

    private function resetLessonContent(Lesson $lesson): void
    {
        $lesson->activities()->delete();
        Vocabulary::where('first_lesson_id', $lesson->id)->delete();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function lessonDefinitions(): array
    {
        return [
            1 => [
                'title' => 'Kata Ganti Tunggal & Jamak Awal',
                'description' => "Mengenal kata ganti orang tunggal ('i ya'', 'i kau', 'i se') serta perbedaan bentuk jamak 'i kami' dan 'i kite'.",
                'objective' => "Pelajar mampu membedakan kata ganti tunggal dan kata ganti jamak orang pertama ('i kami' vs 'i kite').",
                'segments' => [
                    [
                        'material_title' => "Kata Ganti Tunggal & Sandang 'i'",
                        'material_content' => "Dalam bahasa Ratahan, kata ganti orang selalu diawali kata sandang 'i'. Khusus 'i ya'' (aku), huruf 'i' sering luluh menjadi ya'.",
                        'material_explanation' => "Catatan Baca: Tanda petik (') pada ya' dibaca sebagai henti singkat (glotal).",
                        'vocabularies' => [
                            ['pasan_word' => "i ya'", 'indonesian_meaning' => 'aku / saya', 'category' => 'Kata Ganti'],
                            ['pasan_word' => 'i kau', 'indonesian_meaning' => 'engkau', 'category' => 'Kata Ganti'],
                            ['pasan_word' => 'i se', 'indonesian_meaning' => 'ia / dia', 'category' => 'Kata Ganti'],
                        ],
                        'examples' => [
                            ['pasan_text' => "i ya'", 'indonesian_translation' => 'aku / saya'],
                            ['pasan_text' => 'i se', 'indonesian_translation' => 'ia / dia'],
                        ],
                        'exercise_title' => 'Latihan Kata Ganti Tunggal',
                        'questions' => [
                            [
                                'question_type' => QuestionType::MultipleChoice,
                                'question_text' => "Apa arti kata ganti 'i kau'?",
                                'question_data' => [
                                    'options' => [
                                        ['id' => 'A', 'label' => 'Aku'],
                                        ['id' => 'B', 'label' => 'Engkau'],
                                        ['id' => 'C', 'label' => 'Ia'],
                                        ['id' => 'D', 'label' => 'Mereka'],
                                    ],
                                ],
                                'answer_key' => ['correct_option' => 'B'],
                                'explanation' => "'i kau' berarti Engkau.",
                                'in_quiz' => true,
                            ],
                            [
                                'question_type' => QuestionType::MultipleChoice,
                                'question_text' => "Bagaimana mengatakan 'ia / dia' dalam bahasa Ratahan?",
                                'question_data' => [
                                    'options' => [
                                        ['id' => 'A', 'label' => "i ya'"],
                                        ['id' => 'B', 'label' => 'i kau'],
                                        ['id' => 'C', 'label' => 'i se'],
                                        ['id' => 'D', 'label' => "ya'"],
                                    ],
                                ],
                                'answer_key' => ['correct_option' => 'C'],
                                'explanation' => "Kata ganti untuk 'ia / dia' dalam bahasa Ratahan adalah 'i se'.",
                                'in_quiz' => true,
                            ],
                            [
                                'question_type' => QuestionType::FillBlank,
                                'question_text' => "Lengkapi kata ganti untuk 'aku / saya':",
                                'question_data' => [
                                    'template' => 'i ___',
                                    'choices' => [
                                        ['id' => 'A', 'label' => "ya'"],
                                        ['id' => 'B', 'label' => 'kau'],
                                        ['id' => 'C', 'label' => 'se'],
                                    ],
                                ],
                                'answer_key' => ['correct_choice' => 'A'],
                                'explanation' => "Aku / saya dalam bahasa Ratahan adalah i ya'.",
                                'in_quiz' => false,
                            ],
                        ],
                    ],
                    [
                        'material_title' => "Kata Ganti 'i kami' & 'i kite'",
                        'material_content' => "Bedakan dua bentuk jamak orang pertama: 'i kami' (tidak menyertakan lawan bicara) dan 'i kite' (menyertakan lawan bicara).",
                        'material_explanation' => "Catatan Baca: Keduanya tetap memakai kata sandang 'i' di depan.",
                        'vocabularies' => [
                            ['pasan_word' => 'i kami', 'indonesian_meaning' => 'kami', 'category' => 'Kata Ganti'],
                            ['pasan_word' => 'i kite', 'indonesian_meaning' => 'kita', 'category' => 'Kata Ganti'],
                        ],
                        'examples' => [
                            ['pasan_text' => 'i kami', 'indonesian_translation' => 'kami (tidak menyertakan lawan bicara)'],
                            ['pasan_text' => 'i kite', 'indonesian_translation' => 'kita (menyertakan lawan bicara)'],
                        ],
                        'exercise_title' => "Latihan Kata Ganti 'i kami' & 'i kite'",
                        'questions' => [
                            [
                                'question_type' => QuestionType::MultipleChoice,
                                'question_text' => "Apa arti kata ganti 'i kami'?",
                                'question_data' => [
                                    'options' => [
                                        ['id' => 'A', 'label' => 'Aku / saya'],
                                        ['id' => 'B', 'label' => 'Engkau'],
                                        ['id' => 'C', 'label' => 'Kami'],
                                        ['id' => 'D', 'label' => 'Kita'],
                                    ],
                                ],
                                'answer_key' => ['correct_option' => 'C'],
                                'explanation' => "'i kami' berarti Kami (tidak menyertakan lawan bicara).",
                                'in_quiz' => true,
                            ],
                            [
                                'question_type' => QuestionType::FillBlank,
                                'question_text' => "Lengkapi kata ganti untuk 'kita' (termasuk lawan bicara):",
                                'question_data' => [
                                    'template' => 'i ___',
                                    'choices' => [
                                        ['id' => 'A', 'label' => 'kite'],
                                        ['id' => 'B', 'label' => 'kami'],
                                        ['id' => 'C', 'label' => 'kau'],
                                    ],
                                ],
                                'answer_key' => ['correct_choice' => 'A'],
                                'explanation' => "Bentuk 'kita' yang menyertakan lawan bicara adalah i kite.",
                                'in_quiz' => true,
                            ],
                            [
                                'question_type' => QuestionType::MultipleChoice,
                                'question_text' => "Manakah kata ganti untuk 'kita' (termasuk lawan bicara)?",
                                'question_data' => [
                                    'options' => [
                                        ['id' => 'A', 'label' => 'i kami'],
                                        ['id' => 'B', 'label' => 'i kite'],
                                        ['id' => 'C', 'label' => 'i kau'],
                                        ['id' => 'D', 'label' => 'i se'],
                                    ],
                                ],
                                'answer_key' => ['correct_option' => 'B'],
                                'explanation' => "'i kite' berarti kita (menyertakan lawan bicara).",
                                'in_quiz' => false,
                            ],
                        ],
                    ],
                ],
            ],
            2 => [
                'title' => "Kata Ganti Jamak & Sandang 'i'",
                'description' => "Mempelajari kata ganti jamak 'i kumu' dan 'i mangase', serta penggunaan kata sandang 'i' pada nama pribadi, jabatan, dan partikel 'ren'.",
                'objective' => "Pelajar mampu menggunakan 'i kumu', 'i mangase', sandang nama/jabatan dengan 'i', dan ungkapan 'ya'' ren'.",
                'segments' => [
                    [
                        'material_title' => "Kata Ganti 'i kumu' & 'i mangase'",
                        'material_content' => "Lengkapi kata ganti jamak untuk orang kedua ('i kumu') dan orang ketiga ('i mangase').",
                        'material_explanation' => "Catatan Baca: Semua kata ganti orang dalam bahasa Ratahan diawali sandang 'i'.",
                        'vocabularies' => [
                            ['pasan_word' => 'i kumu', 'indonesian_meaning' => 'kamu sekalian', 'category' => 'Kata Ganti'],
                            ['pasan_word' => 'i mangase', 'indonesian_meaning' => 'mereka', 'category' => 'Kata Ganti'],
                        ],
                        'examples' => [
                            ['pasan_text' => 'i kumu', 'indonesian_translation' => 'kamu sekalian'],
                            ['pasan_text' => 'i mangase', 'indonesian_translation' => 'mereka'],
                        ],
                        'exercise_title' => 'Latihan Kata Ganti Jamak',
                        'questions' => [
                            [
                                'question_type' => QuestionType::MultipleChoice,
                                'question_text' => "Terjemahan yang tepat untuk 'mereka' adalah...",
                                'question_data' => [
                                    'options' => [
                                        ['id' => 'A', 'label' => 'i kami'],
                                        ['id' => 'B', 'label' => 'i kite'],
                                        ['id' => 'C', 'label' => 'i kumu'],
                                        ['id' => 'D', 'label' => 'i mangase'],
                                    ],
                                ],
                                'answer_key' => ['correct_option' => 'D'],
                                'explanation' => "'i mangase' berarti mereka.",
                                'in_quiz' => true,
                            ],
                            [
                                'question_type' => QuestionType::Matching,
                                'question_text' => 'Cocokkan kata ganti dengan artinya:',
                                'question_data' => [
                                    'left_items' => [
                                        ['id' => 'L1', 'text' => 'i kami'],
                                        ['id' => 'L2', 'text' => 'i kite'],
                                        ['id' => 'L3', 'text' => 'i kumu'],
                                        ['id' => 'L4', 'text' => "i ya'"],
                                    ],
                                    'right_items' => [
                                        ['id' => 'R1', 'text' => 'Kita'],
                                        ['id' => 'R2', 'text' => 'Aku / saya'],
                                        ['id' => 'R3', 'text' => 'Kami'],
                                        ['id' => 'R4', 'text' => 'Kamu sekalian'],
                                    ],
                                ],
                                'answer_key' => [
                                    'pairs' => [
                                        'L1' => 'R3',
                                        'L2' => 'R1',
                                        'L3' => 'R4',
                                        'L4' => 'R2',
                                    ],
                                ],
                                'explanation' => "i kami = Kami, i kite = Kita, i kumu = Kamu sekalian, i ya' = Aku / saya.",
                                'in_quiz' => true,
                            ],
                            [
                                'question_type' => QuestionType::MultipleChoice,
                                'question_text' => "Apa arti kata ganti 'i kumu'?",
                                'question_data' => [
                                    'options' => [
                                        ['id' => 'A', 'label' => 'Kami'],
                                        ['id' => 'B', 'label' => 'Kita'],
                                        ['id' => 'C', 'label' => 'Kamu sekalian'],
                                        ['id' => 'D', 'label' => 'Mereka'],
                                    ],
                                ],
                                'answer_key' => ['correct_option' => 'C'],
                                'explanation' => "'i kumu' berarti Kamu (sekalian).",
                                'in_quiz' => false,
                            ],
                        ],
                    ],
                    [
                        'material_title' => "Kata Sandang Nama, Jabatan & 'ren'",
                        'material_content' => "Kata sandang 'i' juga dipakai di depan nama pribadi dan jabatan. Tambahkan 'ren' untuk menyatakan 'juga'.",
                        'material_explanation' => 'Catatan Baca: Contoh jabatan lain: i kapala skola (kepala sekolah).',
                        'vocabularies' => [
                            ['pasan_word' => 'i Alek', 'indonesian_meaning' => 'si Alek', 'category' => 'Kata Sandang'],
                            ['pasan_word' => 'i kuntua', 'indonesian_meaning' => 'hukum tua / kepala desa', 'category' => 'Jabatan'],
                            ['pasan_word' => 'ren', 'indonesian_meaning' => 'juga', 'category' => 'Partikel'],
                            ['pasan_word' => "ya' ren", 'indonesian_meaning' => 'saya juga', 'category' => 'Ungkapan'],
                        ],
                        'examples' => [
                            ['pasan_text' => 'i Alek', 'indonesian_translation' => 'si Alek'],
                            ['pasan_text' => "ya' ren", 'indonesian_translation' => 'saya juga'],
                        ],
                        'exercise_title' => "Latihan Kata Sandang Nama, Jabatan & 'ren'",
                        'questions' => [
                            [
                                'question_type' => QuestionType::FillBlank,
                                'question_text' => "Lengkapi kata sandang yang tepat untuk menyebut nama 'si Wulan':",
                                'question_data' => [
                                    'template' => '___ Wulan',
                                    'choices' => [
                                        ['id' => 'A', 'label' => 'i'],
                                        ['id' => 'B', 'label' => 'su'],
                                        ['id' => 'C', 'label' => 'si'],
                                    ],
                                ],
                                'answer_key' => ['correct_choice' => 'A'],
                                'explanation' => "Kata sandang di depan nama pribadi adalah 'i' (i Wulan).",
                                'in_quiz' => true,
                            ],
                            [
                                'question_type' => QuestionType::MultipleChoice,
                                'question_text' => "Apa arti ungkapan 'i kuntua'?",
                                'question_data' => [
                                    'options' => [
                                        ['id' => 'A', 'label' => 'Si guru'],
                                        ['id' => 'B', 'label' => 'Hukum tua / kepala desa'],
                                        ['id' => 'C', 'label' => 'Anak-anak'],
                                        ['id' => 'D', 'label' => 'Mereka sekalian'],
                                    ],
                                ],
                                'answer_key' => ['correct_option' => 'B'],
                                'explanation' => "'i kuntua' berarti Hukum tua / kepala desa.",
                                'in_quiz' => false,
                            ],
                            [
                                'question_type' => QuestionType::WordOrder,
                                'question_text' => "Susun balok kata berikut untuk arti 'saya juga':",
                                'question_data' => [
                                    'words' => [
                                        ['id' => 'W1', 'text' => 'ren'],
                                        ['id' => 'W2', 'text' => "ya'"],
                                        ['id' => 'W3', 'text' => 'kumu'],
                                        ['id' => 'W4', 'text' => 'se'],
                                    ],
                                ],
                                'answer_key' => ['correct_order' => ['W2', 'W1']],
                                'explanation' => "Susunan yang benar untuk 'saya juga' adalah ya' ren.",
                                'in_quiz' => true,
                            ],
                        ],
                    ],
                ],
            ],
            3 => [
                'title' => 'Salam Harian & Respon Sopan',
                'description' => "Mempelajari salam pagi 'Siambae', salam siang 'Tabea', serta respon sopan 'Oo'' dan 'Tirima kase'.",
                'objective' => 'Pelajar mampu menyapa sesuai waktu dan membalas percakapan dengan santun.',
                'segments' => [
                    [
                        'material_title' => 'Salam Pagi & Siang',
                        'material_content' => "Gunakan salam sesuai waktu: 'Siambae' untuk pagi hari dan 'Tabea' untuk siang atau tengah hari.",
                        'material_explanation' => "Catatan Baca: 'Tabea' (tabik) adalah salam sopan yang dibalas kembali dengan 'Tabea'.",
                        'vocabularies' => [
                            ['pasan_word' => 'Siambae', 'indonesian_meaning' => 'selamat pagi', 'category' => 'Salam'],
                            ['pasan_word' => 'Tabea', 'indonesian_meaning' => 'selamat siang / tengah hari', 'category' => 'Salam'],
                        ],
                        'examples' => [
                            ['pasan_text' => 'Siambae, i Alek.', 'indonesian_translation' => 'Selamat pagi, si Alek.'],
                            ['pasan_text' => 'Tabea, ses Mari.', 'indonesian_translation' => 'Selamat siang, zus Mari.'],
                        ],
                        'exercise_title' => 'Latihan Salam Pagi & Siang',
                        'questions' => [
                            [
                                'question_type' => QuestionType::MultipleChoice,
                                'question_text' => "Apa arti salam 'Tabea'?",
                                'question_data' => [
                                    'options' => [
                                        ['id' => 'A', 'label' => 'Selamat pagi'],
                                        ['id' => 'B', 'label' => 'Selamat siang / tengah hari'],
                                        ['id' => 'C', 'label' => 'Terima kasih'],
                                        ['id' => 'D', 'label' => 'Ya'],
                                    ],
                                ],
                                'answer_key' => ['correct_option' => 'B'],
                                'explanation' => "'Tabea' berarti Selamat siang / tengah hari.",
                                'in_quiz' => true,
                            ],
                            [
                                'question_type' => QuestionType::FillBlank,
                                'question_text' => 'Lengkapi sapaan pagi berikut:',
                                'question_data' => [
                                    'template' => '___, i Alek.',
                                    'choices' => [
                                        ['id' => 'A', 'label' => 'Siambae'],
                                        ['id' => 'B', 'label' => 'Tabea'],
                                        ['id' => 'C', 'label' => "Ya' ren"],
                                    ],
                                ],
                                'answer_key' => ['correct_choice' => 'A'],
                                'explanation' => "Salam pagi hari dalam bahasa Ratahan adalah 'Siambae'.",
                                'in_quiz' => true,
                            ],
                            [
                                'question_type' => QuestionType::FillBlank,
                                'question_text' => 'Lengkapi balasan salam tengah hari berikut:',
                                'question_data' => [
                                    'template' => '___, ses Mari. (Selamat siang, zus Mari.)',
                                    'choices' => [
                                        ['id' => 'A', 'label' => 'Tabea'],
                                        ['id' => 'B', 'label' => 'Siambae'],
                                        ['id' => 'C', 'label' => "Ya' ren"],
                                        ['id' => 'D', 'label' => 'I kau'],
                                    ],
                                ],
                                'answer_key' => ['correct_choice' => 'A'],
                                'explanation' => "Salam siang 'Tabea' dibalas kembali dengan 'Tabea'.",
                                'in_quiz' => false,
                            ],
                        ],
                    ],
                    [
                        'material_title' => "Respon Sopan: 'Oo'' & 'Tirima kase'",
                        'material_content' => "Biasakan membalas dengan santun menggunakan 'Oo'' (ya) dan 'Tirima kase' (terima kasih).",
                        'material_explanation' => "Catatan Baca: 'Tirima kase' juga sering disingkat menjadi 'Makase'.",
                        'vocabularies' => [
                            ['pasan_word' => "Oo'", 'indonesian_meaning' => 'ya', 'category' => 'Respon Sopan'],
                            ['pasan_word' => 'Tirima kase', 'indonesian_meaning' => 'terima kasih', 'category' => 'Respon Sopan'],
                        ],
                        'examples' => [
                            ['pasan_text' => "Oo'", 'indonesian_translation' => 'ya'],
                            ['pasan_text' => 'Tirima kase', 'indonesian_translation' => 'terima kasih'],
                        ],
                        'exercise_title' => 'Latihan Respon Sopan',
                        'questions' => [
                            [
                                'question_type' => QuestionType::MultipleChoice,
                                'question_text' => 'Salam yang digunakan untuk menyapa pada pagi hari adalah...',
                                'question_data' => [
                                    'options' => [
                                        ['id' => 'A', 'label' => 'Tabea'],
                                        ['id' => 'B', 'label' => 'Siambae'],
                                        ['id' => 'C', 'label' => 'Tirima kase'],
                                        ['id' => 'D', 'label' => "Oo'"],
                                    ],
                                ],
                                'answer_key' => ['correct_option' => 'B'],
                                'explanation' => "'Siambae' digunakan untuk menyapa pada pagi hari.",
                                'in_quiz' => false,
                            ],
                            [
                                'question_type' => QuestionType::MultipleChoice,
                                'question_text' => "Bagaimana mengucapkan 'terima kasih' dalam bahasa Ratahan?",
                                'question_data' => [
                                    'options' => [
                                        ['id' => 'A', 'label' => 'Siambae'],
                                        ['id' => 'B', 'label' => 'Tabea'],
                                        ['id' => 'C', 'label' => "Oo'"],
                                        ['id' => 'D', 'label' => 'Tirima kase'],
                                    ],
                                ],
                                'answer_key' => ['correct_option' => 'D'],
                                'explanation' => "'Tirima kase' berarti terima kasih.",
                                'in_quiz' => true,
                            ],
                            [
                                'question_type' => QuestionType::Matching,
                                'question_text' => 'Cocokkan salam dan respon sopan:',
                                'question_data' => [
                                    'left_items' => [
                                        ['id' => 'L1', 'text' => 'Siambae'],
                                        ['id' => 'L2', 'text' => 'Tabea'],
                                        ['id' => 'L3', 'text' => "Oo'"],
                                        ['id' => 'L4', 'text' => 'Tirima kase'],
                                    ],
                                    'right_items' => [
                                        ['id' => 'R1', 'text' => 'Terima kasih'],
                                        ['id' => 'R2', 'text' => 'Selamat pagi'],
                                        ['id' => 'R3', 'text' => 'Ya'],
                                        ['id' => 'R4', 'text' => 'Selamat siang'],
                                    ],
                                ],
                                'answer_key' => [
                                    'pairs' => [
                                        'L1' => 'R2',
                                        'L2' => 'R4',
                                        'L3' => 'R3',
                                        'L4' => 'R1',
                                    ],
                                ],
                                'explanation' => "Siambae = Selamat pagi, Tabea = Selamat siang, Oo' = Ya, Tirima kase = Terima kasih.",
                                'in_quiz' => true,
                            ],
                        ],
                    ],
                ],
            ],
            4 => [
                'title' => 'Tanya Kabar, Keberadaan & Pamit',
                'description' => "Menanyakan kabar ('Kuntan pakura?', 'Mapiho-piho'?'), menanyakan keberadaan ('one'), serta berpamitan ('Men musoma').",
                'objective' => "Pelajar mampu menanyakan kabar, memakai ungkapan 'one' saat bertamu, dan berpamitan dengan 'Men musoma'.",
                'segments' => [
                    [
                        'material_title' => 'Menanyakan Kabar',
                        'material_content' => 'Dua ungkapan hangat untuk menanyakan kabar keluarga atau kenalan.',
                        'material_explanation' => "Catatan Baca: 'Mapiho-piho'?' berasal dari pengulangan kata 'mapiho'' (baik).",
                        'vocabularies' => [
                            ['pasan_word' => 'Kuntan pakura?', 'indonesian_meaning' => 'apa kabar?', 'category' => 'Tanya Kabar'],
                            ['pasan_word' => "Mapiho-piho'?", 'indonesian_meaning' => 'baik-baik?', 'category' => 'Tanya Kabar'],
                        ],
                        'examples' => [
                            ['pasan_text' => 'Tabea, kuntan pakura?', 'indonesian_translation' => 'Selamat siang, apa kabar?'],
                            ['pasan_text' => "Mapiho-piho'?", 'indonesian_translation' => 'Baik-baik?'],
                        ],
                        'exercise_title' => 'Latihan Menanyakan Kabar',
                        'questions' => [
                            [
                                'question_type' => QuestionType::MultipleChoice,
                                'question_text' => "Apa arti pertanyaan 'Kuntan pakura?'",
                                'question_data' => [
                                    'options' => [
                                        ['id' => 'A', 'label' => 'Terima kasih'],
                                        ['id' => 'B', 'label' => 'Apa kabar?'],
                                        ['id' => 'C', 'label' => 'Selamat pagi'],
                                        ['id' => 'D', 'label' => 'Baik-baik?'],
                                    ],
                                ],
                                'answer_key' => ['correct_option' => 'B'],
                                'explanation' => "'Kuntan pakura?' berarti Apa kabar?.",
                                'in_quiz' => true,
                            ],
                            [
                                'question_type' => QuestionType::MultipleChoice,
                                'question_text' => "Apa arti pertanyaan 'Mapiho-piho'?'",
                                'question_data' => [
                                    'options' => [
                                        ['id' => 'A', 'label' => 'Apa kabar?'],
                                        ['id' => 'B', 'label' => 'Baik-baik?'],
                                        ['id' => 'C', 'label' => 'Ada?'],
                                        ['id' => 'D', 'label' => 'Sampai ketemu lagi'],
                                    ],
                                ],
                                'answer_key' => ['correct_option' => 'B'],
                                'explanation' => "'Mapiho-piho'?' berarti Baik-baik?.",
                                'in_quiz' => false,
                            ],
                            [
                                'question_type' => QuestionType::WordOrder,
                                'question_text' => "Susun sapaan siang 'Selamat siang, apa kabar?':",
                                'question_data' => [
                                    'words' => [
                                        ['id' => 'W1', 'text' => 'kuntan pakura?'],
                                        ['id' => 'W2', 'text' => 'Tabea,'],
                                        ['id' => 'W3', 'text' => 'Siambae,'],
                                        ['id' => 'W4', 'text' => "Oo'"],
                                    ],
                                ],
                                'answer_key' => ['correct_order' => ['W2', 'W1']],
                                'explanation' => "Susunan yang benar adalah Tabea, kuntan pakura?.",
                                'in_quiz' => true,
                            ],
                        ],
                    ],
                    [
                        'material_title' => "Keberadaan ('one') & Berpamitan",
                        'material_content' => "Kata 'one' (ada) bisa dipakai untuk bertanya ('one?') sekaligus menjawab ('one!'). Akhiri percakapan dengan 'Men musoma'.",
                        'material_explanation' => "Catatan Baca: Intonasi naik saat bertanya 'one?', intonasi tegas saat menjawab 'one!'.",
                        'vocabularies' => [
                            ['pasan_word' => 'one', 'indonesian_meaning' => 'ada', 'category' => 'Keberadaan'],
                            ['pasan_word' => 'Men musoma', 'indonesian_meaning' => 'sampai ketemu lagi / nanti ketemu', 'category' => 'Pamit'],
                        ],
                        'examples' => [
                            ['pasan_text' => 'One? / One!', 'indonesian_translation' => 'Ada? / Ada!'],
                            ['pasan_text' => 'Tirima kase. Men musoma.', 'indonesian_translation' => 'Terima kasih. Sampai ketemu lagi.'],
                        ],
                        'exercise_title' => 'Latihan Keberadaan & Berpamitan',
                        'questions' => [
                            [
                                'question_type' => QuestionType::FillBlank,
                                'question_text' => "Lengkapi ungkapan untuk bertanya maupun menjawab 'Ada':",
                                'question_data' => [
                                    'template' => '___? / ___! (Ada? / Ada!)',
                                    'choices' => [
                                        ['id' => 'A', 'label' => 'One'],
                                        ['id' => 'B', 'label' => "Oo'"],
                                        ['id' => 'C', 'label' => 'Siambae'],
                                        ['id' => 'D', 'label' => 'Tabea'],
                                    ],
                                ],
                                'answer_key' => ['correct_choice' => 'A'],
                                'explanation' => "Kata 'One' dipakai baik untuk bertanya 'One?' maupun menjawab 'One!'.",
                                'in_quiz' => true,
                            ],
                            [
                                'question_type' => QuestionType::FillBlank,
                                'question_text' => "Lengkapi jawaban 'Ya, terima kasih' berikut:",
                                'question_data' => [
                                    'template' => '___, tirima kase.',
                                    'choices' => [
                                        ['id' => 'A', 'label' => "Oo'"],
                                        ['id' => 'B', 'label' => 'One'],
                                        ['id' => 'C', 'label' => 'Apa'],
                                    ],
                                ],
                                'answer_key' => ['correct_choice' => 'A'],
                                'explanation' => "'Ya' dalam bahasa Ratahan adalah Oo'.",
                                'in_quiz' => false,
                            ],
                            [
                                'question_type' => QuestionType::FillBlank,
                                'question_text' => "Lengkapi ungkapan berpamitan 'Terima kasih. Sampai ketemu lagi':",
                                'question_data' => [
                                    'template' => 'Tirima kase. ___',
                                    'choices' => [
                                        ['id' => 'A', 'label' => 'Men musoma'],
                                        ['id' => 'B', 'label' => 'Siambae'],
                                        ['id' => 'C', 'label' => 'Tabea'],
                                        ['id' => 'D', 'label' => "Mapiho-piho'"],
                                    ],
                                ],
                                'answer_key' => ['correct_choice' => 'A'],
                                'explanation' => "'Sampai ketemu lagi' adalah Men musoma.",
                                'in_quiz' => true,
                            ],
                        ],
                    ],
                ],
            ],
            5 => [
                'title' => 'Kata Tanya & Perkenalan Diri',
                'description' => "Mengenal 4 kata tanya dasar ('isai?', 'apa tii?', 'apa tee?', 'makura?') serta pola kalimat perkenalan diri.",
                'objective' => "Pelajar mampu menanyakan identitas dengan 'Ikau isai?' dan memperkenalkan diri dengan pola 'Ya'' i [Nama]'.",
                'segments' => [
                    [
                        'material_title' => 'Kata Tanya Dasar',
                        'material_content' => "Kenali 4 kata tanya penting dan bedakan kata tunjuk 'tii' (ini) dengan 'tee' (itu).",
                        'material_explanation' => 'Catatan Baca: Ingat pasangan pendeknya: tii = ini, tee = itu.',
                        'vocabularies' => [
                            ['pasan_word' => 'isai?', 'indonesian_meaning' => 'siapa?', 'category' => 'Kata Tanya'],
                            ['pasan_word' => 'apa tii?', 'indonesian_meaning' => 'apa ini?', 'category' => 'Kata Tanya'],
                            ['pasan_word' => 'apa tee?', 'indonesian_meaning' => 'apa itu?', 'category' => 'Kata Tanya'],
                            ['pasan_word' => 'makura?', 'indonesian_meaning' => 'kenapa? / mengapa?', 'category' => 'Kata Tanya'],
                        ],
                        'examples' => [
                            ['pasan_text' => 'apa tii?', 'indonesian_translation' => 'apa ini?'],
                            ['pasan_text' => 'apa tee?', 'indonesian_translation' => 'apa itu?'],
                        ],
                        'exercise_title' => 'Latihan Kata Tanya Dasar',
                        'questions' => [
                            [
                                'question_type' => QuestionType::Matching,
                                'question_text' => 'Pasangkan kata tanya dengan artinya:',
                                'question_data' => [
                                    'left_items' => [
                                        ['id' => 'L1', 'text' => 'isai?'],
                                        ['id' => 'L2', 'text' => 'apa tii?'],
                                        ['id' => 'L3', 'text' => 'apa tee?'],
                                        ['id' => 'L4', 'text' => 'makura?'],
                                    ],
                                    'right_items' => [
                                        ['id' => 'R1', 'text' => 'Apa itu?'],
                                        ['id' => 'R2', 'text' => 'Kenapa?'],
                                        ['id' => 'R3', 'text' => 'Siapa?'],
                                        ['id' => 'R4', 'text' => 'Apa ini?'],
                                    ],
                                ],
                                'answer_key' => [
                                    'pairs' => [
                                        'L1' => 'R3',
                                        'L2' => 'R4',
                                        'L3' => 'R1',
                                        'L4' => 'R2',
                                    ],
                                ],
                                'explanation' => 'isai? = Siapa?, apa tii? = Apa ini?, apa tee? = Apa itu?, makura? = Kenapa?.',
                                'in_quiz' => true,
                            ],
                            [
                                'question_type' => QuestionType::MultipleChoice,
                                'question_text' => "Apa arti pertanyaan 'apa tii?'",
                                'question_data' => [
                                    'options' => [
                                        ['id' => 'A', 'label' => 'Siapa?'],
                                        ['id' => 'B', 'label' => 'Apa ini?'],
                                        ['id' => 'C', 'label' => 'Apa itu?'],
                                        ['id' => 'D', 'label' => 'Kenapa?'],
                                    ],
                                ],
                                'answer_key' => ['correct_option' => 'B'],
                                'explanation' => "'apa tii?' berarti Apa ini?.",
                                'in_quiz' => false,
                            ],
                            [
                                'question_type' => QuestionType::FillBlank,
                                'question_text' => "Lengkapi pertanyaan 'Apa itu?' (ingat tee = itu):",
                                'question_data' => [
                                    'template' => 'apa ___?',
                                    'choices' => [
                                        ['id' => 'A', 'label' => 'tee'],
                                        ['id' => 'B', 'label' => 'tii'],
                                        ['id' => 'C', 'label' => 'isai'],
                                    ],
                                ],
                                'answer_key' => ['correct_choice' => 'A'],
                                'explanation' => "'Apa itu?' dalam bahasa Ratahan adalah apa tee?.",
                                'in_quiz' => true,
                            ],
                        ],
                    ],
                    [
                        'material_title' => 'Perkenalan Diri',
                        'material_content' => "Tanyakan nama dengan 'Ikau isai?' dan perkenalkan diri dengan pola 'Ya' i [Nama]'.",
                        'material_explanation' => "Catatan Baca: Jangan lupa kata sandang 'i' di depan nama pribadi: Ya' i Joni.",
                        'vocabularies' => [
                            ['pasan_word' => 'Ikau isai?', 'indonesian_meaning' => 'siapa engkau?', 'category' => 'Perkenalan'],
                            ['pasan_word' => "Ya' i Joni", 'indonesian_meaning' => 'saya Joni', 'category' => 'Perkenalan'],
                        ],
                        'examples' => [
                            ['pasan_text' => 'Ikau isai?', 'indonesian_translation' => 'Siapa engkau?'],
                            ['pasan_text' => "Siambae. Ya' i Joni.", 'indonesian_translation' => 'Selamat pagi. Saya Joni.'],
                        ],
                        'exercise_title' => 'Latihan Perkenalan Diri',
                        'questions' => [
                            [
                                'question_type' => QuestionType::WordOrder,
                                'question_text' => "Susun kalimat perkenalan 'Saya Joni':",
                                'question_data' => [
                                    'words' => [
                                        ['id' => 'W1', 'text' => 'i'],
                                        ['id' => 'W2', 'text' => "Ya'"],
                                        ['id' => 'W3', 'text' => 'Joni'],
                                        ['id' => 'W4', 'text' => 'isai'],
                                    ],
                                ],
                                'answer_key' => ['correct_order' => ['W2', 'W1', 'W3']],
                                'explanation' => "Susunan yang benar adalah Ya' i Joni.",
                                'in_quiz' => false,
                            ],
                            [
                                'question_type' => QuestionType::MultipleChoice,
                                'question_text' => "Bagaimana menanyakan 'Siapa engkau?' dalam bahasa Ratahan?",
                                'question_data' => [
                                    'options' => [
                                        ['id' => 'A', 'label' => 'Ikau isai?'],
                                        ['id' => 'B', 'label' => "Ya' i Joni"],
                                        ['id' => 'C', 'label' => 'Makura?'],
                                        ['id' => 'D', 'label' => 'Kuntan pakura?'],
                                    ],
                                ],
                                'answer_key' => ['correct_option' => 'A'],
                                'explanation' => "'Siapa engkau?' diucapkan Ikau isai?.",
                                'in_quiz' => true,
                            ],
                            [
                                'question_type' => QuestionType::FillBlank,
                                'question_text' => "Lengkapi ungkapan perkenalan 'Selamat pagi. Saya Joni':",
                                'question_data' => [
                                    'template' => 'Siambae. ___',
                                    'choices' => [
                                        ['id' => 'A', 'label' => "Ya' i Joni"],
                                        ['id' => 'B', 'label' => 'Men musoma'],
                                        ['id' => 'C', 'label' => 'Apa tii'],
                                        ['id' => 'D', 'label' => 'Kuntan pakura'],
                                    ],
                                ],
                                'answer_key' => ['correct_choice' => 'A'],
                                'explanation' => "Untuk melengkapi perkenalan 'Saya Joni', gunakan Ya' i Joni.",
                                'in_quiz' => true,
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }
}
```

**Penjelasan Kode — `database/seeders/SectionOneContentSeeder.php`**
- **Fungsi & Tujuan:** Mengisi konten lengkap Bagian 1 (*Identitas, Sapaan & Kata Tanya*): 5 pelajaran terbit (`ContentStatus::Published`), masing-masing berisi 2 segmen materi + kosakata + contoh kalimat + 2 latihan (total 30 soal dari 4 tipe `QuestionType`), serta 20 soal Kuis Bagian 1 (`in_quiz => true`) dengan pemetaan `primary_lesson_id` ke masing-masing pelajaran.
- **Penjelasan Kode:**
  - `resetLessonContent($lesson)` membersihkan aktivitas dan kosakata milik lesson sebelum memasukkan ulang konten sehingga seeder aman dijalankan berkali-kali (*idempoten*).
  - Setiap soal dan soal kuis memisahkan kunci jawaban ke relasi `answerKey()` (`lesson_question_answer_keys` & `quiz_question_answer_keys`).
- **Breakdown Query & Skema/Transaksi:**
  - Seluruh penanaman data dibungkus `DB::transaction(...)` agar tidak pernah meninggalkan pelajaran tanpa soal atau kuis tanpa kunci jawaban apabila terjadi galat di tengah proses.

##### 5. `database/seeders/DatabaseSeeder.php` `[UBAH]`

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            InitialAdminSeeder::class,
            InitialCurriculumSeeder::class,
            BadgeSeeder::class,
            SectionOneContentSeeder::class,
        ]);
    }
}
```

**Penjelasan Kode — `database/seeders/DatabaseSeeder.php`**
- **Fungsi & Tujuan:** Mengorkestrasi urutan seeder utama saat `php artisan db:seed` atau `php artisan migrate:fresh --seed` dijalankan.
- **Penjelasan Kode:** Menjalankan `InitialAdminSeeder`, `InitialCurriculumSeeder`, `BadgeSeeder`, lalu `SectionOneContentSeeder` secara berurutan agar `Unit 1` dan `UnitQuiz 1` sudah ada sebelum diisi konten Bagian 1.

---

### Task 1.5: Menulis 7 Enum PHP dan Seluruh Migrasi Skema Database Utuh (25 Tabel Domain)

#### Tujuan dan Konsep

Sesuai arsitektur PASANKU di [DATABASE_SCHEMA.md](../docs/DATABASE_SCHEMA.md), seluruh **7 Enum PHP** dan **25 tabel domain** diterapkan utuh sejak Increment 1 agar fondasi relasi antar-modul (kurikulum, kosakata kamus, 4 tipe soal + kunci terpisah, progres aktivitas/lesson, kuis, remedial, XP, dan lencana) langsung tersedia dan konsisten di MySQL maupun SQLite `:memory:`.

> **Catatan Riwayat Migrasi Repositori:** Pada repositori referensi, penyederhanaan kolom (penambahan `username` & `email` nullable di `users`, penyatuan 4 tipe soal `QuestionType`, serta penghapusan peran `validator` dan tabel `content_reviews`) tercatat pada tiga migrasi evolusi (`2026_01_02_000001_add_username_to_users_table.php`, `2026_01_03_000001_update_question_types_enum.php`, dan `2026_01_04_000001_remove_validator_and_content_reviews.php`). Dalam panduan pembangunan bersih dari awal ini, seluruh perbaikan tersebut sudah dikonsolidasikan langsung ke dalam **5 berkas migrasi final** (ditambah 2 migrasi bawaan Laravel `create_cache_table` dan `create_jobs_table`) sehingga menghasilkan struktur 25 tabel domain yang identik 100% dengan kondisi akhir repositori.

#### Berkas yang Dibuat atau Diubah

- **7 Enum PHP (`app/Enums/`):**
  - `app/Enums/UserRole.php` `[BARU]`
  - `app/Enums/ContentStatus.php` `[BARU]`
  - `app/Enums/ActivityType.php` `[BARU]`
  - `app/Enums/QuestionType.php` `[BARU]`
  - `app/Enums/AttemptStatus.php` `[BARU]`
  - `app/Enums/RemedialStatus.php` `[BARU]`
  - `app/Enums/XpActivityType.php` `[BARU]`
- **5 Berkas Migrasi Utuh (`database/migrations/`):**
  - `database/migrations/0001_01_01_000000_create_users_table.php` `[UBAH]`
  - `database/migrations/2026_01_01_000001_create_profiles_table.php` `[BARU]`
  - `database/migrations/2026_01_01_000002_create_curriculum_tables.php` `[BARU]`
  - `database/migrations/2026_01_01_000003_create_questions_and_quizzes_tables.php` `[BARU]`
  - `database/migrations/2026_01_01_000004_create_learning_and_gamification_tables.php` `[BARU]`

*(Dua migrasi sistem bawaan Laravel: `0001_01_01_000001_create_cache_table.php` dan `0001_01_01_000002_create_jobs_table.php` tetap dibiarkan apa adanya.)*

#### Langkah dan Kode Lengkap: 7 Enum PHP

Buat direktori `app/Enums/` dan ketujuh *Backed String Enum* berikut:

##### 1. `app/Enums/UserRole.php` `[BARU]`

```php
<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Learner = 'learner';
}
```

**Penjelasan Kode — `app/Enums/UserRole.php`**
- **Fungsi & Tujuan:** Mendefinisikan dua peran akses resmi PASANKU (`admin` dan `learner`) agar tidak memakai string mentah di middleware, controller, maupun model.
- **Penjelasan Kode:** Kasus `Admin = 'admin'` dan `Learner = 'learner'` dipetakan ke kolom `profiles.role`.

##### 2. `app/Enums/ContentStatus.php` `[BARU]`

```php
<?php

namespace App\Enums;

enum ContentStatus: string
{
    case Draft = 'draft';
    case Published = 'published';
}
```

**Penjelasan Kode — `app/Enums/ContentStatus.php`**
- **Fungsi & Tujuan:** Mengunci siklus status konten langsung dua tahap (`draft ⇄ published`) untuk `Unit`, `Lesson`, `UnitQuiz`, dan `Vocabulary` tanpa antrean tinjauan manual.
- **Penjelasan Kode:** Hanya konten berstatus `ContentStatus::Published` (`'published'`) yang boleh tampil ke Pelajar (Aturan Domain 11).

##### 3. `app/Enums/ActivityType.php` `[BARU]`

```php
<?php

namespace App\Enums;

enum ActivityType: string
{
    case Material = 'material';
    case Exercise = 'exercise';
}
```

**Penjelasan Kode — `app/Enums/ActivityType.php`**
- **Fungsi & Tujuan:** Membedakan dua jenis aktivitas terurut di dalam sebuah `Lesson`: kartu materi (`material`) dan blok latihan soal (`exercise`).
- **Penjelasan Kode:** Kolom `lesson_activities.activity_type` di-cast ke enum ini untuk menentukan apakah aktivitas terhubung ke `lesson_materials` atau `lesson_questions`.

##### 4. `app/Enums/QuestionType.php` `[BARU]`

```php
<?php

namespace App\Enums;

enum QuestionType: string
{
    case MultipleChoice = 'multiple_choice';
    case WordOrder = 'word_order';
    case Matching = 'matching';
    case FillBlank = 'fill_blank';
}
```

**Penjelasan Kode — `app/Enums/QuestionType.php`**
- **Fungsi & Tujuan:** Menetapkan empat jenis soal terstruktur yang didukung oleh `lesson_questions` dan `quiz_questions` (Aturan Domain 4).
- **Penjelasan Kode:** Mencakup `multiple_choice` (pilihan ganda dua arah terjemahan), `word_order` (susun balok kata), `matching` (mencocokkan pasangan dengan penilaian parsial), dan `fill_blank` (melengkapi kalimat).

##### 5. `app/Enums/AttemptStatus.php` `[BARU]`

```php
<?php

namespace App\Enums;

enum AttemptStatus: string
{
    case InProgress = 'in_progress';
    case Passed = 'passed';
    case Failed = 'failed';
}
```

**Penjelasan Kode — `app/Enums/AttemptStatus.php`**
- **Fungsi & Tujuan:** Menyatakan status pengerjaan pada tabel `lesson_attempts` dan `quiz_attempts`.
- **Penjelasan Kode:** Bernilai `in_progress` selama sesi berjalan, lalu berubah menjadi `passed` (nilai ≥ 75) atau `failed` (nilai < 75) ketika diselesaikan di server.

##### 6. `app/Enums/RemedialStatus.php` `[BARU]`

```php
<?php

namespace App\Enums;

enum RemedialStatus: string
{
    case Pending = 'pending';
    case InProgress = 'in_progress';
    case Completed = 'completed';
}
```

**Penjelasan Kode — `app/Enums/RemedialStatus.php`**
- **Fungsi & Tujuan:** Melacak siklus tugas rekomendasi remedial pada `remedial_assignments` setelah Kuis Bagian gagal.
- **Penjelasan Kode:** Kuis ulang diblokir selama masih ada tugas remedial terbaru yang berstatus `pending` atau `in_progress` hingga seluruhnya menjadi `completed`.

##### 7. `app/Enums/XpActivityType.php` `[BARU]`

```php
<?php

namespace App\Enums;

enum XpActivityType: string
{
    case Lesson = 'lesson';
    case Remedial = 'remedial';
    case Quiz = 'quiz';
}
```

**Penjelasan Kode — `app/Enums/XpActivityType.php`**
- **Fungsi & Tujuan:** Mengklasifikasikan sumber transaksi XP di tabel `xp_transactions`.
- **Penjelasan Kode:** Bersinergi dengan unique constraint `(user_id, activity_type, reference_id)` agar hadiah XP (`lesson` +10, `remedial` +5, `quiz` +25) tidak pernah diberikan ganda.

#### Langkah dan Kode Lengkap: 5 Migrasi Skema DB Utuh (25 Tabel Domain)

##### 1. `database/migrations/0001_01_01_000000_create_users_table.php` `[UBAH]`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('username', 50)->nullable()->unique();
            $table->string('email')->nullable()->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignUuid('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
```

**Penjelasan Kode — `database/migrations/0001_01_01_000000_create_users_table.php`**
- **Fungsi & Tujuan:** Membentuk tabel autentikasi `users` (UUID PK) beserta `password_reset_tokens` dan `sessions` yang kompatibel dengan UUID.
- **Penjelasan Kode:**
  - Kolom `username` dan `email` sama-sama `nullable()->unique()`: Admin login memakai `username` (`email = null`), sedangkan Pelajar mendaftar memakai `email` (`username = null`).
  - Tabel `sessions` memakai `foreignUuid('user_id')->nullable()->index()` agar `SESSION_DRIVER=database` dapat menyimpan UUID pengguna 36 karakter.
- **Breakdown Query & Skema/Transaksi:**
  - Di MySQL dan SQLite, indeks `UNIQUE` pada kolom `nullable` mengizinkan banyak nilai `NULL` sambil tetap mencegah duplikasi `username` maupun `email` yang terisi.

##### 2. `database/migrations/2026_01_01_000001_create_profiles_table.php` `[BARU]`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreign('id')->references('id')->on('users')->cascadeOnDelete();
            $table->string('full_name', 150);
            $table->enum('role', ['admin', 'learner'])->default('learner');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
```

**Penjelasan Kode — `database/migrations/2026_01_01_000001_create_profiles_table.php`**
- **Fungsi & Tujuan:** Menyimpan profil domain pengguna (`full_name`, `role`, `is_active`) dengan pola *Shared Primary Key* 1:1 terhadap `users`.
- **Penjelasan Kode:** Kolom `role` menggunakan `enum('role', ['admin', 'learner'])` dengan default `'learner'` dan `is_active` default `true`.
- **Breakdown Query & Skema/Transaksi:**
  - `$table->uuid('id')->primary()` diikuti `$table->foreign('id')->references('id')->on('users')->cascadeOnDelete()` menjamin integritas 1:1 antara `users` dan `profiles`; seluruh tabel domain lain mereferensikan `profiles.id` sebagai `user_id`.

##### 3. `database/migrations/2026_01_01_000002_create_curriculum_tables.php` `[BARU]`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('units', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->integer('order_number')->unique();
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->timestamps();
        });

        Schema::create('lessons', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('unit_id')->constrained('units')->cascadeOnDelete();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->text('objective')->nullable();
            $table->integer('order_number');
            $table->integer('content_version')->default(1);
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->timestamps();

            $table->unique(['unit_id', 'order_number']);
        });

        Schema::create('lesson_activities', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('lesson_id')->constrained('lessons')->cascadeOnDelete();
            $table->enum('activity_type', ['material', 'exercise']);
            $table->string('title', 200);
            $table->text('instruction')->nullable();
            $table->integer('order_number');
            $table->boolean('is_required')->default(true);
            $table->timestamps();
        });

        Schema::create('lesson_materials', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('activity_id')->unique()->constrained('lesson_activities')->cascadeOnDelete();
            $table->text('content');
            $table->text('explanation')->nullable();
            $table->integer('estimated_duration')->nullable();
            $table->timestamps();
        });

        Schema::create('vocabularies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('unit_id')->nullable()->constrained('units')->nullOnDelete();
            $table->foreignUuid('first_lesson_id')->nullable()->constrained('lessons')->nullOnDelete();
            $table->string('pasan_word', 200);
            $table->string('indonesian_meaning', 255);
            $table->string('category', 100)->nullable();
            $table->text('source_note')->nullable();
            $table->enum('validation_status', ['draft', 'published'])->default('draft');
            $table->timestamps();
        });

        Schema::create('material_vocabularies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('material_id')->constrained('lesson_materials')->cascadeOnDelete();
            $table->foreignUuid('vocabulary_id')->constrained('vocabularies')->cascadeOnDelete();
            $table->integer('order_number')->default(1);
        });

        Schema::create('material_examples', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('material_id')->constrained('lesson_materials')->cascadeOnDelete();
            $table->text('pasan_text');
            $table->text('indonesian_translation');
            $table->integer('order_number')->default(1);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_examples');
        Schema::dropIfExists('material_vocabularies');
        Schema::dropIfExists('vocabularies');
        Schema::dropIfExists('lesson_materials');
        Schema::dropIfExists('lesson_activities');
        Schema::dropIfExists('lessons');
        Schema::dropIfExists('units');
    }
};
```

**Penjelasan Kode — `database/migrations/2026_01_01_000002_create_curriculum_tables.php`**
- **Fungsi & Tujuan:** Membuat 7 tabel inti kurikulum dan kamus (`units`, `lessons`, `lesson_activities`, `lesson_materials`, `vocabularies`, `material_vocabularies`, `material_examples`).
- **Penjelasan Kode:**
  - `units.status`, `lessons.status`, dan `vocabularies.validation_status` seragam memakai `['draft', 'published']`.
  - `vocabularies.first_lesson_id` bernilai `nullable()->nullOnDelete()`: entri kamus mandiri Admin membiarkan kolom ini `NULL`, sedangkan kosakata milik materi pelajaran mengisinya dengan `lesson_id`.
- **Breakdown Query & Skema/Transaksi:**
  - `unique(['unit_id', 'order_number'])` pada `lessons` mencegah nomor urut pelajaran kembar dalam satu bagian.
  - `activity_id` pada `lesson_materials` bersifat `unique()` sehingga satu aktivitas bertipe `material` maksimal memiliki satu kartu materi.

##### 4. `database/migrations/2026_01_01_000003_create_questions_and_quizzes_tables.php` `[BARU]`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lesson_questions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('activity_id')->constrained('lesson_activities')->cascadeOnDelete();
            $table->enum('question_type', ['multiple_choice', 'word_order', 'matching', 'fill_blank']);
            $table->text('question_text');
            $table->json('question_data');
            $table->text('explanation')->nullable();
            $table->decimal('points', 6, 2)->default(10.00);
            $table->integer('order_number')->default(1);
        });

        Schema::create('lesson_question_answer_keys', function (Blueprint $table) {
            $table->foreignUuid('question_id')->primary()->constrained('lesson_questions')->cascadeOnDelete();
            $table->json('answer_key');
        });

        Schema::create('unit_quizzes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('unit_id')->unique()->constrained('units')->cascadeOnDelete();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->decimal('passing_score', 5, 2)->default(75.00);
            $table->integer('content_version')->default(1);
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->timestamps();
        });

        Schema::create('quiz_questions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('quiz_id')->constrained('unit_quizzes')->cascadeOnDelete();
            $table->foreignUuid('primary_lesson_id')->constrained('lessons')->cascadeOnDelete();
            $table->enum('question_type', ['multiple_choice', 'word_order', 'matching', 'fill_blank']);
            $table->text('question_text');
            $table->json('question_data');
            $table->text('explanation')->nullable();
            $table->decimal('points', 6, 2)->default(10.00);
            $table->integer('order_number')->default(1);
        });

        Schema::create('quiz_question_answer_keys', function (Blueprint $table) {
            $table->foreignUuid('question_id')->primary()->constrained('quiz_questions')->cascadeOnDelete();
            $table->json('answer_key');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_question_answer_keys');
        Schema::dropIfExists('quiz_questions');
        Schema::dropIfExists('unit_quizzes');
        Schema::dropIfExists('lesson_question_answer_keys');
        Schema::dropIfExists('lesson_questions');
    }
};
```

**Penjelasan Kode — `database/migrations/2026_01_01_000003_create_questions_and_quizzes_tables.php`**
- **Fungsi & Tujuan:** Membentuk 5 tabel soal dan kuis bagian (`lesson_questions`, `lesson_question_answer_keys`, `unit_quizzes`, `quiz_questions`, `quiz_question_answer_keys`).
- **Penjelasan Kode:**
  - `question_type` mendukung keempat tipe soal: `multiple_choice`, `word_order`, `matching`, `fill_blank`.
  - `unit_quizzes.passing_score` bernilai default `75.00`, dan `quiz_questions.primary_lesson_id` bersifat wajib (`NOT NULL`) sebagai dasar pengelompokan kesalahan remedial adaptif.
- **Breakdown Query & Skema/Transaksi:**
  - **Pemisahan Tabel Kunci Jawaban (Aturan Domain 1):** `lesson_question_answer_keys` dan `quiz_question_answer_keys` dipisah dari tabel soal dengan `question_id` sebagai PK sekaligus FK `cascadeOnDelete()`. Controller Pelajar hanya membaca tabel soal, sehingga kunci jawaban tidak pernah ikut terkirim ke browser.

##### 5. `database/migrations/2026_01_01_000004_create_learning_and_gamification_tables.php` `[BARU]`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unit_unlocks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('profiles')->cascadeOnDelete();
            $table->foreignUuid('unit_id')->constrained('units')->cascadeOnDelete();
            $table->timestamp('unlocked_at');

            $table->unique(['user_id', 'unit_id']);
        });

        Schema::create('learner_lesson_progress', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('profiles')->cascadeOnDelete();
            $table->foreignUuid('lesson_id')->constrained('lessons')->cascadeOnDelete();
            $table->integer('completed_content_version')->nullable();
            $table->decimal('best_score', 5, 2)->nullable();
            $table->enum('status', ['in_progress', 'completed'])->default('in_progress');
            $table->timestamp('completed_at')->nullable();

            $table->unique(['user_id', 'lesson_id']);
        });

        Schema::create('quiz_attempts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('profiles')->cascadeOnDelete();
            $table->foreignUuid('quiz_id')->constrained('unit_quizzes')->cascadeOnDelete();
            $table->integer('attempt_number');
            $table->decimal('score', 5, 2)->nullable();
            $table->enum('status', ['in_progress', 'passed', 'failed'])->default('in_progress');
            $table->integer('content_version');
            $table->timestamp('started_at');
            $table->timestamp('completed_at')->nullable();
        });

        Schema::create('quiz_responses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('attempt_id')->constrained('quiz_attempts')->cascadeOnDelete();
            $table->foreignUuid('question_id')->constrained('quiz_questions')->cascadeOnDelete();
            $table->json('response_data');
            $table->boolean('is_correct');
            $table->decimal('earned_points', 6, 2);
            $table->timestamp('submitted_at');

            $table->unique(['attempt_id', 'question_id']);
        });

        Schema::create('remedial_assignments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('profiles')->cascadeOnDelete();
            $table->foreignUuid('quiz_attempt_id')->constrained('quiz_attempts')->cascadeOnDelete();
            $table->foreignUuid('lesson_id')->constrained('lessons')->cascadeOnDelete();
            $table->integer('error_count');
            $table->integer('priority_order');
            $table->integer('content_version');
            $table->enum('status', ['pending', 'in_progress', 'completed'])->default('pending');
            $table->timestamp('created_at');
            $table->timestamp('completed_at')->nullable();
        });

        Schema::create('lesson_activity_progress', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('profiles')->cascadeOnDelete();
            $table->foreignUuid('lesson_id')->constrained('lessons')->cascadeOnDelete();
            $table->foreignUuid('activity_id')->constrained('lesson_activities')->cascadeOnDelete();
            $table->enum('progress_type', ['regular', 'remedial'])->default('regular');
            $table->foreignUuid('remedial_assignment_id')->nullable()->constrained('remedial_assignments')->cascadeOnDelete();
            $table->enum('status', ['not_started', 'completed'])->default('not_started');
            $table->timestamp('completed_at')->nullable();
        });

        Schema::create('lesson_attempts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('profiles')->cascadeOnDelete();
            $table->foreignUuid('lesson_id')->constrained('lessons')->cascadeOnDelete();
            $table->enum('attempt_type', ['regular', 'remedial'])->default('regular');
            $table->foreignUuid('remedial_assignment_id')->nullable()->constrained('remedial_assignments')->cascadeOnDelete();
            $table->integer('attempt_number');
            $table->decimal('score', 5, 2)->nullable();
            $table->enum('status', ['in_progress', 'passed', 'failed'])->default('in_progress');
            $table->integer('content_version');
            $table->timestamp('started_at');
            $table->timestamp('completed_at')->nullable();
        });

        Schema::create('lesson_responses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('attempt_id')->constrained('lesson_attempts')->cascadeOnDelete();
            $table->foreignUuid('question_id')->constrained('lesson_questions')->cascadeOnDelete();
            $table->json('response_data');
            $table->boolean('is_correct');
            $table->decimal('earned_points', 6, 2);
            $table->timestamp('submitted_at');

            $table->unique(['attempt_id', 'question_id']);
        });

        Schema::create('xp_transactions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('profiles')->cascadeOnDelete();
            $table->enum('activity_type', ['lesson', 'remedial', 'quiz']);
            $table->uuid('reference_id');
            $table->integer('xp_amount');
            $table->timestamp('created_at');

            $table->unique(['user_id', 'activity_type', 'reference_id']);
        });

        Schema::create('badges', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 100)->unique();
            $table->string('name', 150);
            $table->text('description');
            $table->string('icon', 100);
        });

        Schema::create('user_badges', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('profiles')->cascadeOnDelete();
            $table->foreignUuid('badge_id')->constrained('badges')->cascadeOnDelete();
            $table->timestamp('awarded_at');

            $table->unique(['user_id', 'badge_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_badges');
        Schema::dropIfExists('badges');
        Schema::dropIfExists('xp_transactions');
        Schema::dropIfExists('lesson_responses');
        Schema::dropIfExists('lesson_attempts');
        Schema::dropIfExists('lesson_activity_progress');
        Schema::dropIfExists('remedial_assignments');
        Schema::dropIfExists('quiz_responses');
        Schema::dropIfExists('quiz_attempts');
        Schema::dropIfExists('learner_lesson_progress');
        Schema::dropIfExists('unit_unlocks');
    }
};
```

**Penjelasan Kode — `database/migrations/2026_01_01_000004_create_learning_and_gamification_tables.php`**
- **Fungsi & Tujuan:** Membuat 11 tabel progres pembelajaran, percobaan latihan/kuis, tugas remedial, buku besar XP, dan lencana (`unit_unlocks` sampai `user_badges`), melengkapi total **25 tabel domain** PASANKU.
- **Penjelasan Kode:**
  - `lesson_activity_progress` dan `lesson_attempts` memisahkan `progress_type`/`attempt_type` (`regular` vs `remedial`) beserta FK opsional `remedial_assignment_id` agar aktivitas remedial tidak menimpa progres reguler.
  - `badges.code` berindeks `unique` untuk lookup deterministik oleh `GamificationService`.
- **Breakdown Query & Skema/Transaksi:**
  - `xp_transactions` mengunci `unique(['user_id', 'activity_type', 'reference_id'])` di level skema DB sehingga klaim XP tidak pernah ganda bahkan saat terjadi *race condition*.
  - `unit_unlocks` (`unique(['user_id', 'unit_id'])`), `learner_lesson_progress` (`unique(['user_id', 'lesson_id'])`), `lesson_responses` (`unique(['attempt_id', 'question_id'])`), `quiz_responses` (`unique(['attempt_id', 'question_id'])`), dan `user_badges` (`unique(['user_id', 'badge_id'])`) menjaga integritas data tanpa baris duplikat.

#### Checkpoint Verifikasi Skema DB & Seeder

Pastikan di `.env` kembali memakai `SESSION_DRIVER=database` dan `CACHE_STORE=database`, lalu jalankan migrasi & seeder:

```powershell
php -l app/Enums/UserRole.php
php -l app/Models/Profile.php
php -l database/seeders/SectionOneContentSeeder.php
php artisan migrate:fresh --seed
```

**Penjelasan Kode — Verifikasi Migrasi 25 Tabel & Seeder Awal (PowerShell)**
- **Fungsi & Tujuan:** Memvalidasi sintaks PHP dan membentuk seluruh 25 tabel domain beserta data awal di MySQL `pasanku`.
- **Penjelasan Kode:** `php artisan migrate:fresh --seed` menjalankan ke-7 migrasi (5 migrasi domain + `cache` + `jobs`) dan menanamkan akun `admin`, 5 bagian kurikulum, 5 lencana, serta 5 pelajaran + 20 soal kuis Bagian 1.

---

## Bagian C: Verifikasi Akhir (Tes Pest & Browser)

### Task 1.6: Menulis `AuthAndRbacTest.php` & `FoundationSmokeTest.php` dan Menjalankan Verifikasi Penuh

#### Tujuan dan Konsep

Pada tahap verifikasi akhir Increment 1A ini Anda memastikan seluruh fondasi database, seeder, Auth, dan RBAC lulus pengujian otomatis Pest 3 serta terverifikasi langsung di browser.

#### Berkas yang Dibuat

- `tests/Feature/AuthAndRbacTest.php` `[BARU]`
- `tests/Feature/FoundationSmokeTest.php` `[BARU]`

#### Langkah dan Kode Lengkap

##### 1. `tests/Feature/AuthAndRbacTest.php` `[BARU]`

```php
<?php

use App\Enums\UserRole;
use App\Models\Profile;
use App\Models\Unit;
use App\Models\UnitUnlock;
use App\Models\User;
use Database\Seeders\InitialAdminSeeder;
use Database\Seeders\InitialCurriculumSeeder;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

test('welcome, login, and register pages render via inertia', function () {
    $this->get('/')->assertOk()->assertInertia(fn (Assert $page) => $page->component('Welcome'));
    $this->get('/login')->assertOk()->assertInertia(fn (Assert $page) => $page->component('Auth/Login'));
    $this->get('/register')->assertOk()->assertInertia(fn (Assert $page) => $page->component('Auth/Register'));
});

test('public registration always assigns learner role, ignores forged role input, and unlocks unit 1', function () {
    $this->seed(InitialCurriculumSeeder::class);

    $response = $this->post('/register', [
        'full_name' => 'Peserta Baru',
        'email' => 'learner@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'admin',
    ]);

    $response->assertRedirect(route('learner.home'));

    $user = User::where('email', 'learner@example.com')->firstOrFail();
    $profile = $user->profile;

    expect($profile->role)->toBe(UserRole::Learner);
    expect($profile->is_active)->toBeTrue();

    $unit1 = Unit::where('order_number', 1)->firstOrFail();
    expect(UnitUnlock::where('user_id', $profile->id)->where('unit_id', $unit1->id)->exists())->toBeTrue();
});

test('login accepts username for admin and email for learner, redirecting per role and rejecting inactive accounts', function () {
    $this->seed([InitialAdminSeeder::class, InitialCurriculumSeeder::class]);

    $this->post('/login', [
        'login' => 'admin',
        'password' => 'password123',
    ])->assertRedirect(route('admin.dashboard'));

    $this->post('/logout')->assertRedirect(route('welcome'));

    $admin = User::where('username', 'admin')->firstOrFail();
    $admin->profile->update(['is_active' => false]);

    $this->post('/login', [
        'login' => 'admin',
        'password' => 'password123',
    ])->assertSessionHasErrors('login');

    $this->assertGuest();

    // Learner registers with email and logs back in with email
    $this->post('/register', [
        'full_name' => 'Siswa Email',
        'email' => 'siswa_email@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect(route('learner.home'));

    $this->post('/logout');

    $this->post('/login', [
        'login' => 'siswa_email@example.com',
        'password' => 'password123',
    ])->assertRedirect(route('learner.home'));
});

test('cross-role routes return 403 forbidden', function () {
    $user = User::create([
        'email' => 'learner2@example.com',
        'password' => Hash::make('password123'),
    ]);
    Profile::create([
        'id' => $user->id,
        'full_name' => 'Learner Dua',
        'role' => UserRole::Learner,
        'is_active' => true,
    ]);

    $this->actingAs($user);

    $this->get('/admin')->assertForbidden();
    $this->get('/preview')->assertForbidden();
});
```

**Penjelasan Kode — `tests/Feature/AuthAndRbacTest.php`**
- **Fungsi & Tujuan:** Menguji seluruh alur Auth dan RBAC secara otomatis di SQLite `:memory:` menggunakan Pest 3 dan `assertInertia`.
- **Penjelasan Kode:**
  - **Test 1:** Memverifikasi `/`, `/login`, dan `/register` merender komponen `Welcome`, `Auth/Login`, dan `Auth/Register`.
  - **Test 2:** Mengirim payload `'role' => 'admin'` ke `POST /register` dan memastikan server menetapkannya sebagai `UserRole::Learner`, `is_active === true`, dan membuka Bagian 1 di `unit_unlocks`.
  - **Test 3:** Menguji login `username` untuk `admin`, penolakan akun `is_active = false`, serta siklus daftar dan masuk ulang `learner` dengan `email`.
  - **Test 4:** Memastikan akun `learner` menerima HTTP `403 Forbidden` saat mengakses `/admin` dan `/preview`.

##### 2. `tests/Feature/FoundationSmokeTest.php` `[BARU]`

```php
<?php

use App\Enums\ContentStatus;
use App\Enums\UserRole;
use App\Models\Badge;
use App\Models\Lesson;
use App\Models\Profile;
use App\Models\Unit;
use App\Models\UnitQuiz;
use Database\Seeders\DatabaseSeeder;

test('migrations and seeders populate initial accounts, curriculum shells, and badges', function () {
    $this->seed(DatabaseSeeder::class);

    expect(Profile::where('role', UserRole::Admin)->count())->toBe(1);
    expect(Profile::count())->toBe(1);
    expect(Unit::where('status', ContentStatus::Published)->count())->toBe(5);
    expect(Lesson::where('status', ContentStatus::Published)->count())->toBe(5);
    expect(Lesson::where('status', ContentStatus::Draft)->count())->toBe(20);
    expect(UnitQuiz::where('status', ContentStatus::Published)->count())->toBe(1);
    expect(UnitQuiz::where('status', ContentStatus::Draft)->count())->toBe(4);
    expect(Badge::count())->toBe(5);
});
```

**Penjelasan Kode — `tests/Feature/FoundationSmokeTest.php`**
- **Fungsi & Tujuan:** *Smoke test* untuk membuktikan seluruh 25 tabel migrasi dan `DatabaseSeeder` lengkap menghasilkan jumlah akun, unit, pelajaran, kuis, dan lencana yang tepat.
- **Penjelasan Kode:** Memastikan `Admin` berjumlah 1, `Unit` terbit 5, `Lesson` terbit 5 (Bagian 1) dan `draft` 20 (Bagian 2–5), `UnitQuiz` terbit 1 dan `draft` 4, serta `Badge` berjumlah 5.

#### Checkpoint Verifikasi Akhir Modul 01

Jalankan migrasi bersih beserta seeder lengkap, eksekusi seluruh test suite, dan bangun aset produksi Vite:

```powershell
php artisan migrate:fresh --seed
php artisan test
npm run build
```

**Penjelasan Kode — Verifikasi Database, Test Suite, dan Build Vite (PowerShell)**
- **Fungsi & Tujuan:** Membuktikan seluruh 25 tabel domain, `DatabaseSeeder`, tes `AuthAndRbacTest` + `FoundationSmokeTest` (+ tes bawaan Laravel), serta kompilasi React JSX + Tailwind CSS v4 lulus tanpa galat.
- **Penjelasan Kode:** `php artisan migrate:fresh --seed` membentuk ulang MySQL `pasanku` dengan data awal penuh; `php artisan test` menjalankan seluruh test suite di SQLite memori; `npm run build` mengompilasi bundel frontend ke `public/build/`.

Setelah seluruh tes lulus, uji alur autentikasi nyata di browser (`php artisan serve` + `npm run dev` atau hasil `npm run build`):
1. Buka `http://127.0.0.1:8000/register`, daftarkan akun Pelajar baru (mis. `budi@example.com`, password min. 8 karakter) → pastikan langsung diarahkan ke `/learner` (`Learner Home Placeholder`) dan di tabel `unit_unlocks` tercatat pembukaan Bagian 1.
2. Coba akses `http://127.0.0.1:8000/admin` dan `/preview` saat masih login sebagai Pelajar → pastikan server mengembalikan status **403 Forbidden**.
3. Hapus cookie sesi atau buka jendela Incognito/Private ke `http://127.0.0.1:8000/login`, masuk dengan username `admin` dan password `password123` → pastikan langsung diarahkan ke `/admin` (`Admin Dashboard Placeholder`).

---

[Daftar Isi](./00-peta-tutorial-dan-persiapan.md) | [Selanjutnya: Modul 02](./02-inc1b-jalur-belajar-dan-kamus-digital.md)
