# Dokumentasi Teknis Sistem PASANKU (*As-Built Documentation*)

Folder ini berisi dokumentasi **sistem aktual yang sudah dibangun dan terverifikasi** di dalam proyek `pasanku-webapp`, disusun per modul untuk membantu pemahaman arsitektur, alur kerja kode, bekal pengembangan modul berikutnya, serta persiapan penyusunan laporan & sidang skripsi.

> **Beda folder ini dengan folder panduan lain di `docs/`:**
> - `docs/01`–`docs/09`: Referensi lengkap (*full blueprint*) per modul.
> - `docs/bertahap/`: Panduan praktik langkah demi langkah (*Top-Down Incremental*).
> - **`docs/dokumentasi/` (folder ini):** Catatan arsitektur aktual (*as-built*), diagram alur, kontrak data, keputusan desain, dan bukti pengujian dari kode yang benar-benar ada di workspace saat ini.

---

## Standar Struktur Setiap Dokumen Modul

Setiap dokumen modul di folder ini mengikuti 10 bagian agar konsisten dan mudah ditelusuri:

1. **Ringkasan & Ruang Lingkup** — fitur yang sudah selesai, placeholder sementara, dan konfigurasi lokal.
2. **Arsitektur & Alur Kerja** — diagram keterhubungan lapisan *Modern Monolith* (React → Route → Middleware → Controller → Model/DB → Inertia).
3. **Peta File (*Traceability Matrix*)** — daftar file aktual per lapisan beserta peran singkatnya.
4. **Alur Proses Utama** — *sequence diagram* proses bisnis & keamanan inti pada modul terkait.
5. **Matriks Route & Hak Akses (RBAC Matrix)** — daftar *endpoint*, middleware, dan izin peran.
6. **Kontrak Data (Props / Request / Service)** — bentuk data yang dikirim backend ke frontend atau antar layanan.
7. **Peta Skema Database & Enum** — pengelompokan tabel dan nilai enum yang digunakan.
8. **Keputusan Desain (*Mini-ADR*)** — alasan di balik setiap keputusan arsitektur/skema penting (bahan utama Tanya-Jawab sidang).
9. **Bukti Verifikasi & Pengujian** — perintah verifikasi dan daftar skenario uji otomatis yang lulus.
10. **Bekal & Titik Sambung ke Modul Berikutnya** — placeholder apa yang harus diganti, komponen/tabel apa yang siap dipakai ulang, dan pola kode yang wajib dipertahankan.

---

## Indeks Dokumentasi Modul

| Modul | Fokus | Status Sistem & Dokumentasi | Dokumen |
| :--- | :--- | :--- | :--- |
| **Modul 01** | Fondasi, Skema DB 25 Tabel, Auth & RBAC | **Selesai & Terverifikasi** | [01-fondasi-auth-rbac.md](01-fondasi-auth-rbac.md) |
| **Modul 02** | Jalur Belajar & Kamus Digital | Menyusul (saat Modul 02 dibangun) | — |
| **Modul 03** | Pemutar Pelajaran & Mesin Soal | Menyusul | — |
| **Modul 04** | Kuis Bagian & Pembukaan Unit | Menyusul | — |
| **Modul 05** | Remedial Adaptif & Gamifikasi | Menyusul | — |
| **Modul 06** | Profil Pembelajar & Dashboard Progres | Menyusul | — |
| **Modul 07** | Studio Konten Admin & Manajemen User | Menyusul | — |
| **Modul 08** | Mode Pratinjau Admin & Penajaman UI | Menyusul | — |
| **Modul 09** | Konsolidasi Akhir & Pengujian E2E | Menyusul | — |
