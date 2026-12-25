# RAKAMA

Portal korporat dan direktori unit usaha multibahasa (`id` default / `en`) yang mereplikasi mekanisme dan tata letak baseline `bpu.ub.ac.id` menggunakan **TALL Stack** dengan konten dinamis netral siap *rebrand*.

Dokumen ini adalah panduan orientasi pengembang manusia (*Human Onboarding Guide*). Untuk aturan agen koding AI, lihat [AGENTS.md](AGENTS.md) dan [CLAUDE.md](CLAUDE.md).

---

## 1. Ringkasan Proyek

RAKAMA dibangun ulang dari hasil audit publik [docs/audit/SITEMAP-INVENTORY.md](docs/audit/SITEMAP-INVENTORY.md) (29 URL internal kanonikal terverifikasi ke dalam **10 archetype template**; catatan: 9 sub-sitemap XML dan 1 `sitemap.rss` situs acuan tertahan Cloudflare Managed Challenge sehingga audit bersifat baca-saja parsial terverifikasi).

Fitur utama MVP:
- **10 Archetype Halaman Publik**: Beranda, Profil (+ *anchor section*), Direktori & Detail Unit Usaha (`/unit-usaha/{slug}`), Tata Kelola/SOP/Renstra/SDM/Sarpras, Blog/Berita, Detail Artikel, Arsip Kategori, Hubungi Kami, Aksesibilitas, Legal (`terms-of-use` & `privacy-policy`), serta Unduhan Dokumen PDF Compro.
- **Custom CMS Admin Panel (`/admin`)**: Dibangun murni dengan **Livewire v3** (tanpa Filament) mencakup autentikasi, dashboard analitik, CRUD Halaman/Unit Usaha/Berita/Kategori/Dokumen, Inbox Pesan Hubungi Kami, dan Pengaturan Situs.
- **Multibahasa Penuh `ID | EN`**: Switcher persisten berbasis session dan prefix URL (`/en`), atribut `<html lang>` serta `og:locale` dan JSON-LD dinamis.
- **Pencarian Global & Filter Kategori**: Komponen interaktif Livewire v3 pada Berita/Artikel dan Unit Usaha.
- **Form Hubungi Kami**: Validasi server, simpan ke DB, notifikasi Laravel Mail configurable, dan *rate limiting*.
- **Widget Aksesibilitas Floating**: Berbasis Alpine.js + `localStorage` (ukuran teks, kontras tinggi, grayscale, highlight tautan, reset) beserta halaman `/accessibility`.
- **Analitik Pengunjung Dasar**: Middleware `page_views` non-bot dengan ringkasan 7/30 hari dan halaman terpopuler tanpa cookie pelacak pihak ketiga.

### Perbaikan Cacat Situs Asli yang Diterapkan

- Tautan draft `/?page_id=3&preview=true` diganti halaman publik resmi `/privacy-policy`.
- Item footer yang sebelumnya tanpa tag `<a>` dan menu induk `#` diarahkan ke halaman dinamis yang valid.
- Duplikasi slug dan campur bahasa kategori (`/category/berita-2/`, `news`, `articles`) dinormalisasi dengan slug dan terjemahan `id`/`en` yang konsisten.
- Atribut `<html lang="id">` / `<html lang="en">` dirender dinamis mengikuti locale aktif.
- Email kontak, email pelaporan kerentanan, telepon, dan alamat dibaca dinamis dari tabel `settings` (tanpa hardcode `contact@site.com`).
- Halaman detail Unit Usaha (`/unit-usaha/{slug}`) ditambahkan agar setiap unit memiliki profil mandiri.

---

## 2. Arsitektur Singkat

```mermaid
flowchart LR
    Browser["Peramban Web (Pengunjung / Admin)"] --> Web["Laravel 11/12 (HTTP & Routing)"]
    Web --> UI["Blade + Tailwind CSS + Alpine.js + Vite"]
    Web --> LW["Livewire v3 (Publik Interaktif & Admin CMS /admin)"]
    Web --> MW["Locale, Auth, Rate Limit, & PageView Middleware"]
    LW --> DB["MySQL 8.0 / MariaDB 11 (Docker Compose)"]
    MW --> DB
    Web --> Storage["Storage Lokal (Gambar & PDF Compro)"]
    Web --> Mail["Laravel Mail (log lokal / SMTP produksi)"]
```

- **Backend & Frontend**: Laravel 11/12, Livewire v3, Tailwind CSS, Alpine.js, Vite
- **Basis Data**: MySQL 8.0 / MariaDB 11 terisolasi melalui `docker-compose.yml` di dalam folder `RAKAMA`
- **CMS Admin**: Custom Livewire v3 Admin Panel (`/admin`), tanpa Filament
- **Batasan Penting**: Tanpa e-commerce/pembayaran/booking, tanpa login publik/SSO, tanpa komentar/likes publik, tanpa API berbayar, dan tanpa menyalin aset/logo/kontak berhak cipta milik `bpu.ub.ac.id`. Rincian lengkap ada pada pasal **Out of Scope** di [docs/PRD.md](docs/PRD.md).

---

## 3. Prasyarat Sistem

Pastikan perangkat lokal telah terpasang:
- **PHP** versi `8.3` atau lebih baru (dengan ekstensi standar Laravel: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `gd`/`imagick`, `bcmath`)
- **Composer** versi `2.x`
- **Node.js** versi `20.x` LTS atau lebih baru dan `npm`
- **Docker Desktop** (menjalankan container MySQL 8.0 / MariaDB 11)
- **Git** untuk kontrol versi

---

## 4. Langkah Setup Cepat (Pengembangan Lokal)

Jalankan perintah berikut dari direktori root proyek `RAKAMA`:

```powershell
# 1. Jalankan container basis data MySQL/MariaDB
docker compose up -d

# 2. Pasang dependensi PHP dan Node.js
composer install
npm install

# 3. Siapkan berkas lingkungan (.env) dan application key
Copy-Item .env.example .env
php artisan key:generate

# 4. Jalankan migrasi dan seeder data contoh netral
php artisan migrate:fresh --seed

# 5. Buat symlink penyimpanan publik untuk gambar dan PDF
php artisan storage:link

# 6. Jalankan server Laravel (terminal 1) dan Vite dev server (terminal 2)
php artisan serve
npm run dev
```

Setelah server aktif:
- Situs publik (Bahasa Indonesia, default): `http://127.0.0.1:8000`
- Situs publik (Bahasa Inggris): `http://127.0.0.1:8000/en`
- Panel Admin CMS: `http://127.0.0.1:8000/admin`

Untuk build aset produksi:

```powershell
npm run build
```

### Variabel Lingkungan Utama (`.env`)

Sesuaikan variabel berikut agar cocok dengan `docker-compose.yml` dan kebutuhan lingkungan Anda:

```dotenv
APP_NAME=RAKAMA
APP_URL=http://127.0.0.1:8000
APP_LOCALE=id
APP_FALLBACK_LOCALE=id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rakama
DB_USERNAME=rakama
DB_PASSWORD=ubah_password_lokal

# Gunakan 'log' saat pengembangan lokal, ganti ke 'smtp' pada server produksi
MAIL_MAILER=log
MAIL_FROM_ADDRESS=noreply@rakama.local
MAIL_FROM_NAME="${APP_NAME}"
```

---

## 5. Akun Admin Seeder Lokal

Data seeder menyediakan akun contoh lokal untuk keperluan pengembangan dan pengujian manual di `/admin/login`:

| Peran | Email Lokal | Kata Sandi Default Lokal | Hak Akses |
| :--- | :--- | :--- | :--- |
| Super Admin | `admin@rakama.local` | Dikonfigurasi via `SEED_ADMIN_PASSWORD` di `.env` (fallback dev lokal) | Akses penuh seluruh modul termasuk Pengaturan Situs dan manajemen pengguna admin |
| Editor Konten | `editor@rakama.local` | Dikonfigurasi via `SEED_EDITOR_PASSWORD` di `.env` (fallback dev lokal) | Pengelolaan Halaman, Unit Usaha, Berita/Artikel, Kategori, Dokumen, dan Inbox Pesan |

> **Peringatan Keamanan Produksi**: Akun di atas **hanya untuk lingkungan pengembangan lokal**. Sebelum deployment ke server staging/produksi, wajib mengganti seluruh alamat email dan kata sandi default dengan kredensial kuat serta tidak menjalankan seeder data demo di produksi.

---

## 6. Menjalankan Pengujian

```powershell
# Menjalankan seluruh rangkaian pengujian Laravel (Feature & Unit)
php artisan test

# Verifikasi kompilasi aset frontend
npm run build
```

Strategi pengujian dan kriteria gerbang mutu lengkap tercantum pada [docs/TESTING.md](docs/TESTING.md).

---

## 7. Peta Dokumentasi Proyek

| Dokumen | Lokasi | Fungsi |
| :--- | :--- | :--- |
| Product Requirements Document | [docs/PRD.md](docs/PRD.md) | Ruang lingkup MVP, 10 archetype, perbaikan cacat audit, User Stories, Acceptance Criteria, RTM, dan pasal Out of Scope |
| Design System | [docs/DESIGN-SYSTEM.md](docs/DESIGN-SYSTEM.md) | Token warna Hex, tipografi, skala spacing, komponen, dan aturan visual |
| System Architecture | [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) | Topologi TALL Stack, skema basis data, struktur folder, dan batas dependensi |
| Code Style | [docs/CODE-STYLE.md](docs/CODE-STYLE.md) | Konvensi PHP strict, Livewire v3, Alpine.js, Blade, dan Tailwind CSS |
| Security Specification | [docs/SECURITY.md](docs/SECURITY.md) | Model ancaman, proteksi `/admin`, sanitasi HTML, unggahan berkas, dan rate limiting |
| Testing Strategy | [docs/TESTING.md](docs/TESTING.md) | Piramida pengujian, daftar Feature Test wajib, dan ambang lulus |
| Audit Sitemap Situs Acuan | [docs/audit/SITEMAP-INVENTORY.md](docs/audit/SITEMAP-INVENTORY.md) | Hasil audit baca-saja `bpu.ub.ac.id` (29 URL kanonikal, 10 archetype, status Cloudflare Challenge) |
| Aturan Agen AI | [AGENTS.md](AGENTS.md) | Protokol wajib agen koding AI dan daftar perintah utilitas |
| Jembatan Claude Code | [CLAUDE.md](CLAUDE.md) | Jembatan otomatis pemuatan `@AGENTS.md` |

---

## 8. Kepatuhan Kontribusi dan Agen AI

- Setiap agen AI wajib membaca [AGENTS.md](AGENTS.md) dan seluruh dokumen spesifikasi di `docs/` sebelum mengubah kode sumber.
- Dilarang menambah dependensi baru (seperti Filament) atau menginisiasi fitur di luar pasal `Out of Scope` tanpa memperbarui `docs/PRD.md` dan `docs/ARCHITECTURE.md` terlebih dahulu.
- Dilarang menggunakan karakter emoji pada dokumen, komentar kode, antarmuka UI, maupun data seeder.
- Dilarang memasukkan aset berhak cipta, logo resmi UB, maupun kontak asli milik `bpu.ub.ac.id` ke dalam repositori ini.
