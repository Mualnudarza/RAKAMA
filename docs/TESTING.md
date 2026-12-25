# TESTING STRATEGY AND QUALITY ASSURANCE — RAKAMA

- **Dokumen Penanggung Jawab**: `PENGUJI` & `AUDITOR` (Direktorat III: Mutu & Keamanan)
- **Lingkup Sistem**: Portal Publik Institusi & Custom Livewire v3 CMS RAKAMA (replatforming BPU UB)
- **Tumpukan Teknologi**: TALL Stack (Tailwind CSS, Alpine.js, Laravel 11/12, Livewire v3) + MySQL 8 via Docker
- **Target Pembaca**: `PEREKAYASA`, `PERANCANG`, `AUDITOR`, `PENGUJI`, dan seluruh agen koding AI
- **Terkait**: [SECURITY.md](./SECURITY.md) | [ARCHITECTURE.md](./ARCHITECTURE.md) | [DESIGN-SYSTEM.md](./DESIGN-SYSTEM.md) | [SITEMAP-INVENTORY.md](./audit/SITEMAP-INVENTORY.md)

---

## 01 Piramida Pengujian

Pengujian RAKAMA menerapkan 3 lapisan terstruktur untuk mencegah regresi fungsional, kebocoran keamanan, dan kerusakan tampilan:

```mermaid
flowchart TB
    E2E["Lapisan 3: Verifikasi Browser / E2E Manual + Visual + Aksesibilitas\nResponsif desktop/mobile, localStorage widget A11Y, keyboard, kontras WCAG AA, console bersih"]
    Feature["Lapisan 2: Feature Tests (Laravel HTTP + Livewire v3 + DB)\n10 archetype publik, i18n, search, form kontak, throttle 429, CRUD CMS, auth/role, XSS/SQLi/upload, page_views"]
    Unit["Lapisan 1: Unit Tests (PHPUnit / Pest)\nHTML allowlist sanitizer, hashing harian & bot filter analitik, helper translasi ID/EN, rule validasi murni"]
    Unit --> Feature --> E2E
```

### Fokus Tiap Lapisan
1. **Unit Test** (`tests/Unit/`): Logika murni tanpa ketergantungan HTTP penuh — helper/service sanitizer HTML allowlist, service analitik (`visitor_hash` harian SHA-256 & deteksi bot), helper translasi `ID <-> EN`, dan formatter/validator terisolasi.
2. **Feature Test** (`tests/Feature/`): Integrasi HTTP, middleware keamanan, session/auth/role, komponen Livewire v3 (`Livewire::test(...)`), serta persistensi database (MySQL 8 test di Docker atau SQLite in-memory untuk iterasi cepat).
3. **Verifikasi Browser / E2E Manual + Visual + Aksesibilitas**: Pengujian langsung di peramban nyata pada viewport desktop (`>= 1280px`) dan mobile (`375px` - `390px`) untuk memastikan tata letak, target sentuh, kontras warna, widget aksesibilitas (`localStorage`), navigasi keyboard, dan konsol browser bebas error.

---

## 02 Struktur & Konvensi Berkas Uji

```text
tests/
├── Unit/
│   ├── HtmlSanitizerTest.php
│   ├── AnalyticsServiceTest.php
│   └── TranslationHelperTest.php
├── Feature/
│   ├── Public/
│   │   ├── PublicArchetypesTest.php
│   │   ├── LocaleSwitcherTest.php
│   │   ├── SearchAndFilterTest.php
│   │   └── ContactFormTest.php
│   ├── Admin/
│   │   ├── AdminAuthTest.php
│   │   └── CmsCrudTest.php
│   ├── Security/
│   │   └── SecurityHardeningTest.php
│   └── Analytics/
│       └── PageViewTrackingTest.php
└── TestCase.php
```

Konvensi wajib:
- Gunakan pola **AAA (*Arrange, Act, Assert*)** secara jelas di setiap test case.
- Gunakan trait `RefreshDatabase` hanya pada konfigurasi database pengujian terisolasi (`.env.testing` / `phpunit.xml`), **dilarang** dijalankan ke database pengembangan utama.
- Gunakan `Storage::fake('public')` untuk seluruh uji upload media/PDF dan `Carbon::setTestNow(...)` untuk uji hash harian analitik maupun batas *rate limit*.
- Gunakan SQLite `:memory:` hanya jika seluruh migrasi dan query kompatibel; jalankan verifikasi akhir terhadap **MySQL 8 Docker** (`rakama_testing`) sebelum handover untuk memastikan paritas query, collation, dan constraint.

---

## 03 Matriks Skenario Uji Wajib

### 3.1 Halaman Publik — 10 Archetype (`TC-PUB-*`)
Referensi archetype berasal dari [SITEMAP-INVENTORY.md](./audit/SITEMAP-INVENTORY.md).

| ID Test | Skenario Uji | Ekspektasi Lulus | Kriteria Gagal | Lapisan |
| :--- | :--- | :--- | :--- | :--- |
| `TC-PUB-01` | Akses Beranda (`/`) | HTTP `200`, header, navigasi utama, hero slides, konten utama, dan footer tampil utuh | Status bukan `200`, exception, atau bagian layout hilang | Feature + Browser |
| `TC-PUB-02` | Akses Halaman Statis Profil & Tata Kelola (`/profil/`, `/sumber-daya-manusia/`, `/rencana-strategis/`, `/standar-operasional-prosedur/`) | Seluruh rute mengembalikan HTTP `200` dengan konten & anchor seksi valid | Ada rute `404`/`500` atau isi kosong | Feature |
| `TC-PUB-03` | Akses Direktori Unit Usaha & Aset (`/unit-usaha/`, `/unit-usaha-berbadan-hukum/`, `/unit-usaha-non-badan-hukum/`, `/sumber-daya-sarana-prasarana/`) | HTTP `200`, daftar unit/aset dari DB tampil benar | Status gagal atau kartu unit tidak ter-render | Feature |
| `TC-PUB-04` | Akses Arsip Berita / Blog (`/blog/`) | HTTP `200`, daftar artikel terbit tampil berurut terbaru dengan pagination valid | Artikel `draft` ikut tampil atau status gagal | Feature |
| `TC-PUB-05` | Akses Detail Artikel (`/{post-slug}/`) | HTTP `200`, judul, tanggal, kategori, dan body ter-sanitasi tampil lengkap | Error `404`/`500` pada slug valid atau tag HTML mentah rusak | Feature |
| `TC-PUB-06` | Akses Arsip Kategori (`/category/{slug}/`) | HTTP `200`, hanya artikel dalam kategori terkait yang tampil | Artikel kategori lain bocor atau slug valid `404` | Feature |
| `TC-PUB-07` | Akses Hubungi Kami (`/hubungi-kami/`) | HTTP `200`, form kontak lengkap dengan token CSRF dan field honeypot tersembunyi | Form gagal tampil atau tidak ada token CSRF | Feature |
| `TC-PUB-08` | Akses Halaman Aksesibilitas (`/accessibility/`) | HTTP `200`, pernyataan dan panduan aksesibilitas tampil | Rute `404`/`500` | Feature |
| `TC-PUB-09` | Akses Halaman Legal (`/terms-of-use/`, `/privacy-policy/` permanen) | HTTP `200`, tidak ada tautan footer yang mengarah ke URL draft preview (`?preview=true`) | Ditemukan `?preview=true` atau halaman `404` | Feature |
| `TC-PUB-10` | Akses Dokumen Publik PDF yang tertaut | Tautan PDF aktif mengembalikan HTTP `200` dengan `Content-Type: application/pdf` | Tautan putus (`404`) atau MIME salah | Feature + Browser |
| `TC-PUB-11` | Pemeriksaan integritas shell global & konsol browser | Header, footer, navigasi desktop/mobile valid pada ke-10 archetype; 0 JS error, 0 failed network request (`4xx`/`5xx`), halaman `404` kustom rapi | Ada console error, aset hilang, atau tautan menu kosong tak disengaja | Browser |

### 3.2 Multi-Bahasa `ID <-> EN` (`TC-I18N-*`)

| ID Test | Skenario Uji | Ekspektasi Lulus | Kriteria Gagal | Lapisan |
| :--- | :--- | :--- | :--- | :--- |
| `TC-I18N-01` | Default kunjungan pertama | `<html lang="id">` (atau `id-ID`), navigasi, footer, dan konten DB menggunakan Bahasa Indonesia | Atribut `lang` salah (mis. `en-US` untuk konten ID) | Feature |
| `TC-I18N-02` | Alihkan switcher bahasa ke `EN` | `<html lang="en">`, teks navigasi, label tombol/form, dan kolom konten EN dari DB tampil konsisten | Ada label UI yang tetap ID atau error saat terjemahan kosong | Feature + Browser |
| `TC-I18N-03` | Navigasi ke halaman lain lalu kembali ke `ID` | Pilihan bahasa bertahan antar halaman (session/cookie/URL); beralih balik ke `ID` memulihkan seluruh UI & DB | Bahasa reset sendiri tanpa aksi pengguna atau tercampur | Feature + Browser |

### 3.3 Pencarian & Filter (`TC-SRCH-*`)

| ID Test | Skenario Uji | Ekspektasi Lulus | Kriteria Gagal | Lapisan |
| :--- | :--- | :--- | :--- | :--- |
| `TC-SRCH-01` | Pencarian kata kunci di `/blog` + filter kategori | Hanya artikel terbit yang cocok kata kunci dan kategori yang tampil; pagination mempertahankan filter | Artikel tidak relevan/draft muncul atau filter hilang saat pindah halaman | Feature |
| `TC-SRCH-02` | Pencarian & filter kategori di `/unit-usaha` | Daftar unit usaha tersaring akurat sesuai kategori/tipe badan hukum & kata kunci | Filter tidak mengubah hasil atau memicu error SQL | Feature |
| `TC-SRCH-03` | Pencarian global di `/search` (ada hasil & tidak ada hasil) | Query cocok menampilkan hasil lintas entitas (artikel/unit/halaman); query kosong/tidak cocok menampilkan *empty state* ramah tanpa error | HTTP `500` atau tampilan kosong tanpa pesan | Feature |

### 3.4 Form Hubungi Kami (`TC-FORM-*`)

| ID Test | Skenario Uji | Ekspektasi Lulus | Kriteria Gagal | Lapisan |
| :--- | :--- | :--- | :--- | :--- |
| `TC-FORM-01` | Kirim form kosong atau email tidak valid | Validasi server gagal, pesan error tiap field tampil jelas, tidak ada baris baru di DB | Form tersimpan dengan data tidak valid | Feature |
| `TC-FORM-02` | Kirim form valid (honeypot kosong) | Data tersimpan ke tabel inbox/pesan DB dengan status awal `unread`, pesan konfirmasi sukses tampil | Data tidak tersimpan atau status bukan `unread` | Feature |
| `TC-FORM-03` | Kirim form dengan field honeypot terisi | Server menolak diam-diam (0 baris baru di DB), respons terlihat generik tanpa membocorkan mekanisme honeypot | Pesan bot masuk ke DB atau respons membocorkan detail proteksi | Feature |
| `TC-FORM-04` | Kirim form melebihi batas throttle (`> 5` kiriman / `10` menit dari IP sama) | Permintaan ke-6 ditolak HTTP `429 Too Many Requests` (tidak tersimpan ke DB) | Kiriman berlebih tetap diterima dan disimpan | Feature |

### 3.5 Aksesibilitas & Widget A11Y (`TC-A11Y-*`)

| ID Test | Skenario Uji | Ekspektasi Lulus | Kriteria Gagal | Lapisan |
| :--- | :--- | :--- | :--- | :--- |
| `TC-A11Y-01` | Widget aksesibilitas: font scale, high contrast, grayscale, link underline | Setiap tombol mengubah kelas/variabel CSS di DOM secara langsung dan dapat dikombinasikan | Fitur tidak memberi efek visual nyata atau merusak layout hingga tak terbaca | Browser |
| `TC-A11Y-02` | Persistensi `localStorage` & tombol Reset | Pengaturan widget bertahan setelah reload & pindah halaman; tombol Reset menghapus seluruh state dan mengembalikan tampilan default | Pengaturan hilang saat reload atau Reset tidak bersih | Browser |
| `TC-A11Y-03` | Target sentuh mobile (`375px` - `390px`) | Tombol navigasi mobile, switcher bahasa, trigger widget A11Y, dan CTA utama berukuran minimal `44x44px` | Ada kontrol interaktif utama berukuran `< 44x44px` | Browser |
| `TC-A11Y-04` | Kontras warna WCAG AA | Rasio kontras teks normal `>= 4.5:1` dan teks besar/ikon UI penting `>= 3:1` pada mode normal maupun high contrast | Ada teks utama/tombol dengan rasio kontras di bawah ambang | Browser |
| `TC-A11Y-05` | Skip-to-content link & navigasi keyboard | Menekan `Tab` pertama kali memfokuskan tautan *skip-to-content*; saat diaktifkan fokus lompat ke `<main>`; focus ring terlihat jelas | Fokus terjebak, link skip hilang, atau outline fokus dihilangkan | Browser |

### 3.6 CMS Admin & Auth (`TC-CMS-*`)

| ID Test | Skenario Uji | Ekspektasi Lulus | Kriteria Gagal | Lapisan |
| :--- | :--- | :--- | :--- | :--- |
| `TC-CMS-01` | Akses `guest` ke seluruh rute `/admin/*` | Seluruh rute terproteksi mengalihkan (`302`) ke `/admin/login` | `guest` dapat melihat atau memuat halaman admin | Feature |
| `TC-CMS-02` | Login dengan kredensial valid | Redirect ke dashboard `/admin`, user terautentikasi, dan **session ID beregenerasi** | Gagal masuk atau session ID tidak berubah | Feature |
| `TC-CMS-03` | Login dengan kredensial invalid & uji brute force | Gagal dengan pesan generik (tidak membocorkan apakah email terdaftar); setelah `5` gagal/menit terkena throttle (`429`/cooldown) | Pesan membocorkan enumerasi email atau tidak ada throttle | Feature |
| `TC-CMS-04` | Logout admin | Sesi diinvalidasi, token CSRF diregenerasi; akses ulang ke `/admin` redirect ke `/admin/login` | Sesi lama masih dapat digunakan | Feature |
| `TC-CMS-05` | Kontrol role `editor` vs `admin` | `editor` ditolak (`403`) saat mengakses Settings / manajemen akun khusus `admin`, namun dapat mengelola konten sesuai izin | `editor` bisa mengubah Settings/akun atau terblokir dari konten yang sah | Feature |
| `TC-CMS-06` | CRUD Halaman (Pages) | Create, Read, Update, Delete tersimpan akurat di DB dan tercermin di URL publik | Data tidak sinkron dengan tampilan publik | Feature |
| `TC-CMS-07` | CRUD Unit Usaha | Create, Read, Update, Delete (termasuk kategori badan hukum/non-badan hukum) tersimpan & tampil di direktori publik | Data gagal disimpan atau salah pengelompokan | Feature |
| `TC-CMS-08` | CRUD Artikel & Kategori | Create/Edit/Publish/Delete artikel beserta relasi kategori bekerja dan hanya artikel `published` yang tampil di `/blog` | Artikel `draft` bocor ke publik atau relasi kategori rusak | Feature |
| `TC-CMS-09` | Manajemen Inbox Pesan Kontak | Daftar pesan tampil, detail dapat dibaca, status dapat diubah `unread` -> `read`, dan hapus khusus role berwenang | Perubahan status gagal bertahan di DB | Feature |
| `TC-CMS-10` | CRUD Hero Slides & Settings | Tambah/ubah urutan/toggle aktif Hero Slides tercermin di Beranda; perubahan Settings (nama/kontak/metadata) tersimpan dan tampil di header/footer | Perubahan tidak tercermin di portal publik | Feature |

### 3.7 Pengujian Keamanan (`TC-SEC-*`)

| ID Test | Skenario Uji | Ekspektasi Lulus | Kriteria Gagal | Lapisan |
| :--- | :--- | :--- | :--- | :--- |
| `TC-SEC-01` | Uji XSS pada Form Kontak & body rich-text CMS (`<script>alert(1)</script>`, `<img src=x onerror=alert(1)>`, `<iframe src=//evil.test>`, `<a href="javascript:alert(1)">klik</a>`) | Pada Kontak: output ter-escape sebagai teks biasa di CMS. Pada body CMS: tag/atribut berbahaya & skema `javascript:` dihapus oleh sanitizer, sementara tag aman (`p, h2-h4, ul, ol, li, a, strong, em, blockquote, br, img, table`) tetap utuh | Payload dieksekusi di browser atau muncul mentah di DOM sebagai elemen berbahaya | Unit + Feature |
| `TC-SEC-02` | Uji SQL Injection pada `/search`, `/blog`, dan `/unit-usaha` (`' OR '1'='1`, `"; DROP TABLE articles; --`, parameter sort liar) | Respons aman (tidak membocorkan data tak berhak, tidak menghasilkan error SQL/`500`), parameter sort liar jatuh ke default allowlist | Terjadi error SQL, kebocoran struktur tabel, atau bypass filter | Feature |
| `TC-SEC-03` | Uji upload file terlarang di CMS (`.php`, `.phtml`, `.svg`, file `.php` di-rename `.jpg`, gambar `> 2MB`, PDF `> 10MB`) | Seluruh file terlarang ditolak validasi server tanpa ditulis ke disk; file valid tersimpan dengan nama `Str::uuid()` | File berbahaya lolos upload atau nama asli klien dipakai langsung | Feature |
| `TC-SEC-04` | Uji CSRF & unauthorized Livewire action | Request POST form tanpa token CSRF mengembalikan `419`; `guest`/`editor` yang memanggil action mutasi Livewire terproteksi atau mencoba memodifikasi properti `#[Locked]` ditolak (`401`/`403`/exception) tanpa mutasi DB | Mutasi terjadi tanpa token CSRF atau tanpa otorisasi role | Feature |
| `TC-SEC-05` | Uji Security Headers & error production | Respons memuat `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`, dan `Permissions-Policy`; saat `APP_DEBUG=false`, error tidak menampilkan stack trace | Header wajib hilang atau stack trace bocor ke respons | Feature |

### 3.8 Analitik Privasi (`TC-ANL-*`)

| ID Test | Skenario Uji | Ekspektasi Lulus | Kriteria Gagal | Lapisan |
| :--- | :--- | :--- | :--- | :--- |
| `TC-ANL-01` | Kunjungan halaman publik valid (`GET /`, `/profil/`, `/blog/`) | Tercatat di tabel `page_views` dengan path, locale, tanggal, dan `visitor_hash` valid | Kunjungan publik valid tidak tercatat | Feature |
| `TC-ANL-02` | Kunjungan oleh bot (`Googlebot`, `curl/8.x`, `HeadlessChrome`, UA kosong) | Tidak tercatat di tabel `page_views` | Traffic bot ikut masuk statistik | Unit + Feature |
| `TC-ANL-03` | Audit privasi kolom `page_views` | Tidak ada IP mentah (IPv4/IPv6) di kolom mana pun; `visitor_hash` berupa string SHA-256 (`64` hex) yang berubah saat tanggal atau UA berubah | IP mentah ditemukan atau hash kosong/statis | Unit + Feature |
| `TC-ANL-04` | Eksklusi rute internal | Kunjungan `/admin/*` dan request `/livewire/update` tidak dicatat ke `page_views` | Statistik publik tercemar aktivitas admin | Feature |

---

## 04 Ambang Quality Gate Sebelum Handover

Sebuah rilis atau serah terima pekerjaan dinyatakan **Lulus Gate Mutu** hanya apabila seluruh ambang berikut terpenuhi:

1. **Automated Tests**: `php artisan test` lulus **100%** (0 failure, 0 error; tidak ada skenario wajib yang di-skip tanpa justifikasi tertulis).
2. **Frontend Build**: `npm run build` selesai dengan exit code `0` tanpa error Vite, Tailwind CSS, atau bundling JS.
3. **Zero Emoji Audit**: Tidak ada karakter emoji atau emoticon di seluruh kode sumber, template Blade, seeder/migrasi, maupun dokumen proyek.
4. **Cakupan Skenario Kritis**: Seluruh baris pada matriks `TC-PUB-*`, `TC-I18N-*`, `TC-SRCH-*`, `TC-FORM-*`, `TC-A11Y-*`, `TC-CMS-*`, `TC-SEC-*`, dan `TC-ANL-*` berstatus terverifikasi lulus.
5. **Audit Dependensi & Keamanan**: `composer audit` dan `npm audit --omit=dev` bebas celah *High*/*Critical* yang belum dimitigasi; seluruh ceklis pada [SECURITY.md](./SECURITY.md) bagian 11 telah dicentang.
6. **Paritas MySQL 8**: Migrasi bersih (`migrate:fresh --seed`) dan feature test lulus terhadap instance MySQL 8 Docker (database pengujian terpisah), bukan hanya SQLite in-memory.

---

## 05 Perintah Eksekusi Uji Standar

```bash
# Menyalakan container database MySQL 8 lokal (hanya bind 127.0.0.1)
docker compose up -d mysql

# Menjalankan seluruh rangkaian pengujian Laravel (Unit + Feature)
php artisan test

# Menjalankan suite atau berkas uji spesifik
php artisan test --testsuite=Unit
php artisan test tests/Feature/Security/SecurityHardeningTest.php
php artisan test --filter=ContactFormTest

# Menjalankan uji secara paralel (bila paratest tersedia)
php artisan test --parallel

# Verifikasi migrasi & seeder bersih pada environment testing
php artisan migrate:fresh --seed --env=testing

# Build produksi aset frontend (Vite + Tailwind + Alpine)
npm run build

# Audit keamanan dependensi PHP & Node
composer audit
npm audit --omit=dev
```

Contoh audit cepat karakter non-ASCII/emoji pada PowerShell sebelum handover (tinjau hasil yang bukan simbol tipografi/tanda panah standar):

```powershell
# Cari kode non-ASCII di luar karakter umum Latin/tanda baca pada folder sumber
rg --pcre2 "[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]" app resources routes tests docs
```

---

## 06 Standar Mocking & Isolasi State

- Gunakan `Storage::fake('public')` saat menguji upload/hapus media CMS agar tidak meninggalkan sampah berkas di disk lokal.
- Gunakan `Http::fake()` / `Mail::fake()` / `Notification::fake()` untuk mencegah komunikasi jaringan eksternal selama pengujian otomatis.
- Gunakan `Carbon::setTestNow(...)` saat menguji pergantian hash harian `page_views` dan reset jendela *rate limit*, lalu panggil `Carbon::setTestNow()` kembali pada `tearDown()`.
- Jangan melakukan mocking terhadap kelas logika inti yang sedang diuji (seperti `HtmlSanitizer`, service analitik, atau middleware keamanan).
- Simpan seluruh kredensial dan konfigurasi database pengujian pada `.env.testing` (termasuk di `.gitignore`) yang terpisah total dari database operasional lokal.
