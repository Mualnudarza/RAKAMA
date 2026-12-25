# AGENTS.md — Protokol Operasional Agen AI (RAKAMA)

Dokumen ini adalah aturan induk bagi seluruh agen AI yang bekerja pada repositori **RAKAMA** (`E:\WORKSPACE\PROJECT\WEB-APPS\RAKAMA`).

## 1. Identitas Proyek
- **Nama Proyek**: RAKAMA (Clone Mekanisme & Baseline Visual `bpu.ub.ac.id`)
- **Stack Resmi**: TALL Stack — **Laravel 13**, **Livewire v3**, **Tailwind CSS v4**, **Alpine.js**, **Vite**, **MySQL 8.0 (via Docker Compose)**
- **Bahasa Antarmuka**: Multibahasa **Indonesia (`id`, default)** dan **Inggris (`en`)**
- **CMS Admin**: **Custom Livewire v3 Admin Panel** (tanpa Filament)

## 2. Pre-Flight Checklist (Wajib Sebelum Mengedit Kode)
1. Baca [PRD.md](docs/PRD.md) — pastikan perubahan masuk ruang lingkup MVP dan tidak melanggar pasal **Out of Scope**.
2. Baca [DESIGN-SYSTEM.md](docs/DESIGN-SYSTEM.md) — gunakan token warna Hex pasti, font `Roboto` / `Roboto Slab`, dan skala spacing yang telah dikunci.
3. Baca [ARCHITECTURE.md](docs/ARCHITECTURE.md) — patuhi struktur folder, skema tabel relasional, dan pembatasan dependensi.
4. Baca [CODE-STYLE.md](docs/CODE-STYLE.md), [SECURITY.md](docs/SECURITY.md), dan [TESTING.md](docs/TESTING.md).
5. Jangan pernah mengubah kontrak database atau menambah dependensi baru tanpa memperbarui dokumen di `docs/` terlebih dahulu.

## 3. Aturan Kerja Ketat
- **PHP Strict**: Wajib `declare(strict_types=1);` di baris pertama setiap berkas PHP.
- **Database**: Semua perubahan skema wajib melalui migrasi Laravel. Gunakan Eloquent eager loading (`with(...)`) untuk mencegah N+1 query.
- **Livewire v3**: Pisahkan validasi/input form kompleks ke `app/Livewire/Forms/`. Gunakan `wire:navigate` pada link internal, `wire:model.blur` atau `wire:model.live.debounce.300ms`, dan indikator `wire:loading`.
- **Alpine.js**: Hanya untuk state UI lokal tanpa request server (dropdown, drawer mobile, modal, widget aksesibilitas, carousel ringan). Wajib gunakan `x-cloak`.
- **Zero Emoji**: Dilarang menggunakan emoji/emoticon di seluruh dokumen, komentar kode, antarmuka UI, dan seeder.
- **Hak Cipta & Netralitas Konten**: Gunakan data contoh netral pada seeder. Jangan menyalin konten berhak cipta, logo resmi UB, maupun nomor/email asli milik `bpu.ub.ac.id` ke data produksi.
- **Keamanan**: Tidak ada hardcoded secret/kredensial. Semua kredensial melalui `.env`. Lindungi seluruh route `/admin/*` dengan middleware autentikasi, CSRF, sanitasi HTML, dan rate limiting pada form kontak.

## 4. Perintah Utilitas Standar
```powershell
# Jalankan database MySQL/MariaDB lokal
docker compose up -d

# Migrasi & seed ulang data contoh
php artisan migrate:fresh --seed

# Jalankan server dev
php artisan serve
npm run dev

# Build aset produksi
npm run build

# Jalankan pengujian otomatis
php artisan test
```

## 5. Protokol Saat Ragu
Jika menemukan ambiguitas skema, kebutuhan bisnis, atau perbedaan perilaku terhadap hasil audit di `docs/audit/`, hentikan asumsi sepihak, catat fakta yang ditemukan, dan minta konfirmasi pengguna sebelum memodifikasi kode.
