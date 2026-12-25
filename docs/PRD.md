# PRODUCT REQUIREMENTS DOCUMENT (PRD) — RAKAMA

- **Nama Proyek**: RAKAMA
- **Dokumen Penanggung Jawab**: ANALIS (Direktorat I: Bisnis & Pengetahuan)
- **Target Pembaca**: Tim Rekayasa Manusia dan Agen Koding AI (Claude Code, Cursor, Codex, PEREKAYASA, PERANCANG, AUDITOR, PENGUJI)
- **Rujukan Audit**: [SITEMAP-INVENTORY.md](audit/SITEMAP-INVENTORY.md)
- **Tanggal Penyusunan**: 24 Desember 2026
- **Status Dokumen**: Draf Pra-Pembekuan (*Pre-Coding Gate*)

---

## 01 Product Overview

- **Product Name**: RAKAMA
- **Tagline**: Platform portal korporat dan direktori unit usaha multibahasa (`id` / `en`) berbasis TALL Stack dengan CMS kustom ringan dan konten dinamis netral siap *rebrand*.
- **Description**: RAKAMA adalah klon mekanisme fungsional dan baseline tata letak visual dari situs `bpu.ub.ac.id` yang dibangun ulang sepenuhnya di atas arsitektur modern **TALL Stack** (Laravel 11/12, Livewire v3, Tailwind CSS, Alpine.js, Vite) dan basis data relasional **MySQL 8.0 / MariaDB 11** via Docker Compose. Seluruh konten, identitas organisasi, daftar unit usaha, kategori, dan kontak dikelola secara dinamis melalui **Custom Admin Panel berbasis Livewire v3** (tanpa Filament) dengan data awal netral agar aman secara hukum dan siap di-*rebrand* untuk instansi pengelola usaha mana pun.
- **Target Platform**: Aplikasi web responsif (*mobile-first*) berbasis TALL Stack, kontainerisasi basis data Docker Compose terisolasi di dalam repositori `RAKAMA`.
- **Dukungan Bahasa**: Multibahasa penuh Indonesia (`id`, default) dan Inggris (`en`) untuk seluruh elemen UI, halaman statis, unit usaha, kategori, artikel/berita, navigasi, dan pengaturan situs.

---

## 02 Problem Statement dan Temuan Audit Situs Acuan

Berdasarkan audit baca-saja terhadap situs acuan `https://bpu.ub.ac.id/` pada 24 Desember 2026 (lihat [SITEMAP-INVENTORY.md](audit/SITEMAP-INVENTORY.md)), teridentifikasi masalah arsitektur, kualitas teknis, SEO, dan ketergantungan platform sebagai berikut:

### 2.1 Ringkasan Bukti Audit (Angka Terverifikasi)

| Indikator Audit | Nilai | Keterangan |
| :--- | ---: | :--- |
| Endpoint indeks/konfigurasi diuji | 5 | `robots.txt`, `sitemap.xml`, `sitemap_index.xml`, `wp-sitemap.xml`, `/` (seluruhnya HTTP 200) |
| Sub-sitemap terdaftar pada `sitemap.xml` | 9 | Dihasilkan plugin All in One SEO v5.0.7 |
| Sitemap tambahan pada `robots.txt` | 1 | `https://bpu.ub.ac.id/sitemap.rss` |
| Sub-sitemap dan RSS berhasil diunduh | 0 | Seluruh 10 URL mengembalikan HTTP 403 (`Cf-Mitigated: challenge`) |
| Total entri `<a>` pada HTML beranda | 115 | Mencakup header desktop, header mobile, topbar, body, dan footer |
| Tautan jangkar kosong (`#`) | 7 | Termasuk 2 menu induk (`TATA KELOLA & LAPORAN`, `KEMITRAAN`) |
| URL internal kanonikal terverifikasi | 29 | Tanpa fragmen `#...` dan setelah normalisasi *trailing slash* |
| URL internal unik dengan fragmen/varian slash | 35 | Termasuk 5 *fragment anchor* dan 1 varian `/blog` tanpa *trailing slash* |
| Tautan proteksi email Cloudflare | 1 | `/cdn-cgi/l/email-protection#...` (`Report a Vulnerability`) |
| Tautan skema telepon (`tel:`) | 1 | Nomor layanan pada topbar |
| URL eksternal unik teridentifikasi | 6 | 4 subdomain instansi/layanan + 2 kanal media sosial/pesan instan |
| Jumlah archetype halaman teridentifikasi | 10 | 9 archetype HTML + 1 archetype dokumen PDF |

> **Catatan Kejujuran Cakupan**: Kesepuluh sub-sitemap/feed (9 sub-sitemap XML dan 1 `sitemap.rss`) tertahan oleh Cloudflare Managed Challenge (`Cf-Mitigated: challenge`, `CF-RAY: a6eee1628b4efd2b-SIN`). Audit tidak melakukan *bypass* anti-bot atau CAPTCHA. Oleh karena itu, 29 URL internal kanonikal merupakan inventaris publik yang terverifikasi langsung dari HTML beranda, navigasi, dan footer, bukan populasi penuh seluruh artikel di basis data WordPress asal.

### 2.2 Titik Friksi Kritis yang Diperbaiki di RAKAMA

1. **Ketergantungan CMS Berat & Eksposur CPT Internal**: Situs asli menumpuk WordPress, tema `pixfort`, Elementor, dan plugin pihak ketiga sehingga objek internal tema (`pixpopup`, `pixfooter`, `pixfort_template`, `pixfort_template_type`) bocor ke indeks `sitemap.xml`.
2. **Tautan Rusak dan Elemen Non-Interaktif**: Tautan `Privacy & Cookies Notice` mengarah ke URL preview draft (`/?page_id=3&preview=true`), sedangkan empat item footer (`Laporan Keuangan`, `Kontribusi PNBP`, `Kolaborasi Sinergi`, `Dokumen Resmi`) dirender tanpa elemen `<a>`.
3. **Inkonsistensi Bahasa dan Slug Kategori**: Deklarasi `<html lang="en-US">`, `og:locale="en_US"`, dan JSON-LD `"inLanguage": "en-US"` tidak sesuai konten berbahasa Indonesia; kategori berita mencampur slug konflik (`/category/berita-2/`) dengan bahasa Inggris (`/category/news/`, `/category/articles/`).
4. **Ketiadaan Halaman Detail Unit Usaha**: Meski beranda mempromosikan pengelolaan lebih dari 15 unit usaha, tidak tersedia tautan ke halaman detail per unit usaha individual (`/unit-usaha/{slug}`).
5. **Kontak dan Metadata Hardcoded**: Informasi kontak, email pelaporan, telepon, dan footer tidak tersentralisasi (terdapat risiko tautan statis/hardcode seperti `contact@site.com`, obfuskasi Cloudflare `/cdn-cgi/l/email-protection#...`, serta tidak adanya baris hak cipta dan alamat instansi di footer).
6. **Inkonsistensi Navigasi**: Menu induk `KEMITRAAN` dan `TATA KELOLA & LAPORAN` memakai `href="#"`, duplikasi target pada beberapa item footer, ejaan tidak baku (`Manajemen Resiko`), varian *trailing slash* (`/blog` vs `/blog/`), serta *double slash* pada tautan survei eksternal.

---

## 03 Goal

Menghadirkan aplikasi web portal korporat **RAKAMA** berbasis TALL Stack yang:
1. Mereplikasi secara fungsional seluruh **10 archetype halaman publik** dari hasil audit (dengan data awal netral multibahasa `id`/`en`).
2. Memperbaiki seluruh cacat kritis tautan, struktur kategori, atribut bahasa dinamis, kontak tersentralisasi, dan ketiadaan halaman detail unit usaha.
3. Memberikan **Custom Admin Panel Livewire v3** yang memungkinkan operator non-teknis mengelola seluruh konten, dokumen PDF, pesan masuk, pengaturan situs, dan analitik pengunjung dasar tanpa menyentuh kode sumber.
4. Dapat dijalankan secara lokal dalam kurang dari 10 menit melalui Docker Compose dan Artisan seeders.

---

## 04 Target Users

| Segmen Pengguna | Profil dan Peran | Kebutuhan Utama |
| :--- | :--- | :--- |
| **Pengunjung Publik** | Masyarakat umum, mahasiswa, media, dan pemangku kepentingan yang mencari informasi organisasi. | Menemukan profil instansi, berita terbaru, daftar unit usaha, serta layanan aksesibilitas dalam bahasa Indonesia atau Inggris. |
| **Mitra dan Calon Klien** | Perwakilan perusahaan, instansi pemerintah, atau vendor yang ingin menjalin kemitraan dengan unit usaha. | Melihat detail profil setiap unit usaha (`/unit-usaha/{slug}`), mengunduh PDF profil perusahaan (Compro), dan mengirim pesan melalui formulir Hubungi Kami. |
| **Pencari Informasi Tata Kelola** | Auditor internal, regulator, dan akademisi. | Mengakses dokumen SOP, Renstra, laporan keuangan, kontribusi PNBP, kebijakan privasi resmi, dan syarat penggunaan secara terstruktur. |
| **Admin CMS / Operator Konten** | Tim humas, sekretariat, atau pengelola situs (peran `super_admin` dan `editor`). | Mengelola halaman, unit usaha, berita, kategori, inbox pesan, pengaturan kontak/hero/statistik, dan melihat ringkasan trafik pengunjung melalui `/admin`. |

---

## 05 Pemetaan 10 Archetype Template dan Rencana Perbaikan

### 5.1 Matriks 10 Archetype Template (`bpu.ub.ac.id` -> RAKAMA)

Total **29 URL internal kanonikal** yang terverifikasi pada audit dipetakan ke 10 archetype template dinamis RAKAMA:

| No | Archetype Template | Jumlah URL Audit | Pola URL Audit (`bpu.ub.ac.id`) | Pola Rute RAKAMA (Session Locale `id`/`en` via `/locale/{lang}`) | Sumber Data Dinamis |
| :---: | :--- | :---: | :--- | :--- | :--- |
| 1 | Home / Beranda | 1 | `/` | `/` | `site_settings`, `hero_slides`, `metrics`, `partners`, `business_units`, `posts` |
| 2 | Halaman Statis Profil & Tata Kelola | 4 | `/profil/`, `/sumber-daya-manusia/`, `/rencana-strategis/`, `/standar-operasional-prosedur/` | `/profil`, `/sumber-daya-manusia`, `/rencana-strategis`, `/standar-operasional-prosedur` (+ anchor `#visi-misi`, `#tugas-pokok-dan-fungsi`, `#peran-dan-nilai-dasar`, `#nilai-organisasi`) | `pages` (translasi `id`/`en`) |
| 3 | Direktori & Detail Unit Usaha / Aset | 4 *(+ detail baru)* | `/unit-usaha/`, `/unit-usaha-berbadan-hukum/`, `/unit-usaha-non-badan-hukum/`, `/sumber-daya-sarana-prasarana/` | `/unit-usaha`, `/unit-usaha-berbadan-hukum`, `/unit-usaha-non-badan-hukum`, `/unit-usaha/{slug}` (halaman detail baru), `/sumber-daya-sarana-prasarana` | `business_units`, `categories` (`type=business_unit`), `pages` |
| 4 | Arsip Berita / Blog | 1 | `/blog/` *(varian `/blog`)* | `/blog` (kanonikal tanpa duplikasi slash) | `posts`, `categories` (`type=post`) |
| 5 | Detail Artikel / Berita | 11 | `/{post-slug}/` (10 kartu `BPU Updates` + 1 CTA hero) | `/blog/{slug}` *(redirect 301 opsional dari `/berita/{slug}` & legacy `/{post-slug}`)* | `posts` (translasi `id`/`en`, `published_at`) |
| 6 | Arsip Kategori | 3 | `/category/berita-2/`, `/category/news/`, `/category/articles/` | `/category/{slug}` | `categories` (kolom `slug`, `name_id`, `name_en` konsisten) |
| 7 | Hubungi Kami / Kontak | 1 | `/hubungi-kami/` | `/hubungi-kami` | `contact_messages`, `site_settings` |
| 8 | Aksesibilitas | 1 | `/accessibility/` | `/accessibility` | `pages` + widget Alpine.js |
| 9 | Legal / Terms / Privacy | 2 | `/terms-of-use/`, `/?page_id=3&preview=true` | `/terms-of-use`, `/privacy-policy` (resmi, bukan preview) | `pages` |
| 10 | Dokumen Publik (PDF) | 1 | `/wp-content/uploads/2026/10/Company-Profil-BPU-UB-2026.pdf` | URL berkas PDF publik di `storage/app/public/documents/` (dikelola via `site_settings`) | `site_settings` |
| | **Total URL Kanonikal Terpetakan** | **29** | **Seluruh URL terverifikasi dari HTML beranda** | **Rute dinamis ternormalisasi + rute detail unit usaha** | **MySQL 8.0 / MariaDB 11** |

### 5.2 Diagram Arsitektur Rute Publik dan Admin RAKAMA

```mermaid
flowchart TD
    Visitor["Pengunjung Publik"] --> LangMW["SetLocale Middleware (Session id/en via /locale/{lang})"]
    LangMW --> ViewMW["TrackPageView Middleware (Non-Bot Analytics)"]

    ViewMW --> Home["/ (Archetype 1: Beranda)"]
    ViewMW --> Profile["/profil, /sumber-daya-manusia, /rencana-strategis, /standar-operasional-prosedur (Archetype 2)"]
    ViewMW --> Units["/unit-usaha, /unit-usaha-berbadan-hukum, /unit-usaha-non-badan-hukum, /unit-usaha/{slug}, /sumber-daya-sarana-prasarana (Archetype 3)"]
    ViewMW --> Blog["/blog (Archetype 4)"]
    Blog --> PostDetail["/blog/{slug} (Archetype 5)"]
    Blog --> CatArchive["/category/{slug} (Archetype 6)"]
    ViewMW --> Contact["/hubungi-kami (Archetype 7)"]
    ViewMW --> A11y["/accessibility (Archetype 8)"]
    ViewMW --> Legal["/terms-of-use, /privacy-policy (Archetype 9)"]
    ViewMW --> Docs["PDF Compro Publik via site_settings (Archetype 10)"]

    ViewMW --> FooterPages["/laporan-keuangan, /kontribusi-pnbp, /kolaborasi-sinergi, /kemitraan"]

    AdminUser["Admin CMS"] --> AuthMW["Auth & Role Middleware"]
    AuthMW --> AdminPanel["/admin (Custom Livewire v3 CMS)"]
    AdminPanel --> AdmDash["Dashboard Analitik 7/30 Hari"]
    AdminPanel --> AdmCRUD["CRUD: Pages, Units, Posts, Categories, Hero Slides"]
    AdminPanel --> AdmInbox["Inbox Pesan Hubungi Kami"]
    AdminPanel --> AdmSettings["Pengaturan Situs, Metrics, Partners & PDF"]
```

### 5.3 Daftar Wajib Perbaikan Cacat Situs Asli

| ID Cacat | Temuan pada Situs Asli (`bpu.ub.ac.id`) | Perbaikan Wajib di RAKAMA |
| :--- | :--- | :--- |
| `FIX-01` | Tautan `Privacy & Cookies Notice` mengarah ke draft `/?page_id=3&preview=true`. | Disediakan rute permanen publik `/privacy-policy` yang dikelola dari tabel `pages` dengan status `is_published = true`. |
| `FIX-02` | Empat item footer (`Laporan Keuangan`, `Kontribusi PNBP`, `Kolaborasi Sinergi`, `Dokumen Resmi`) tanpa tag `<a>`, serta menu `KEMITRAAN` dan `TATA KELOLA & LAPORAN` memakai `href="#"`. | Seluruh item footer dan menu wajib memiliki tag `<a>` valid ke halaman dinamis (`/laporan-keuangan`, `/kontribusi-pnbp`, `/kolaborasi-sinergi`, `/kemitraan`, `/standar-operasional-prosedur`, serta tautan PDF dari `site_settings`). |
| `FIX-03` | Duplikasi slug dan campur bahasa pada kategori (`/category/berita-2/`, `/category/news/`, `/category/articles/`). | Skema tabel `categories` menggunakan `slug` unik bersih dengan `name_id` dan `name_en` yang konsisten (misal `berita`, `artikel`, `siaran-pers`). Tidak ada akhiran konflik `-2`. |
| `FIX-04` | Atribut `<html lang="en-US">`, `og:locale="en_US"`, dan `"inLanguage": "en-US"` tetap berbahasa Inggris walau konten berbahasa Indonesia. | Layout Blade wajib merender `<html lang="{{ app()->getLocale() }}">`, `og:locale` (`id_ID` atau `en_US`), dan JSON-LD `inLanguage` secara dinamis mengikuti locale aktif. |
| `FIX-05` | Alamat email/telepon statis, tautan obfuskasi Cloudflare `/cdn-cgi/l/email-protection#...`, serta temuan `mailto:contact@site.com` dan `tel:+96 325 625 41` pada `/hubungi-kami/`. | Seluruh email kontak, email pelaporan kerentanan, nomor telepon (`tel:`), WhatsApp, alamat, dan media sosial diambil secara dinamis dari tabel `site_settings` melalui helper global/view composer. Tidak boleh ada nilai `contact@site.com` hardcoded. |
| `FIX-06` | Tidak terdapat halaman detail individual Unit Usaha dari beranda. | Disediakan direktori berfilter `/unit-usaha` dan halaman detail dinamis `/unit-usaha/{slug}` (deskripsi lengkap ID/EN, kategori badan hukum/non-badan hukum, logo/gambar, fasilitas, kontak unit, dan tautan eksternal opsional). |
| `FIX-07` | Cacat pendukung audit: ejaan `Manajemen Resiko`, duplikasi target footer, eksposur CPT internal di `sitemap.xml`, inkonsistensi *trailing slash* (`/blog` vs `/blog/`), *double slash* pada URL survei (`//survei/`), serta ketiadaan baris hak cipta dan alamat di footer. | Ejaan baku `Manajemen Risiko`; setiap item footer memiliki target spesifik/anchor yang tepat; `sitemap.xml` RAKAMA hanya memuat rute publik `published`; kanonikal URL dinormalisasi; footer menampilkan hak cipta dan alamat dinamis dari `site_settings`. |

---

## 06 Core Features (MVP / Version 1)

Seluruh fitur di bawah merupakan ruang lingkup wajib rilis V1 (MVP). Setiap fitur dilengkapi *User Story* dan *Acceptance Criteria* objektif berstatus Lulus/Gagal.

### F1: Seluruh 10 Archetype Halaman Publik

- **User Story**: Sebagai Pengunjung Publik, saya dapat menjelajahi seluruh 10 tipe halaman portal (Beranda, Profil + anchor section, Direktori & Detail Unit Usaha, Tata Kelola/SOP/Renstra/SDM/Sarpras, Blog/Berita, Detail Artikel, Arsip Kategori, Hubungi Kami, Aksesibilitas, Legal/Terms/Privacy, serta Unduhan Dokumen PDF Compro) dalam tampilan desktop dan mobile yang konsisten.
- **Mekanisme Inti**:
  - Beranda memuat topbar dinamis, header/mega menu responsif, hero slider, bagian ringkasan profil, statistik counter, grid sorotan unit usaha, daftar berita terbaru, banner/CTA tautan eksternal opsional, dan footer 5 kolom lengkap dengan baris legal, alamat, dan hak cipta dinamis.
  - Halaman Profil mendukung navigasi *anchor section* (`#visi-misi`, `#tugas-pokok-dan-fungsi`, `#peran-dan-nilai-dasar`, `#nilai-organisasi`).
  - Halaman Detail Unit Usaha (`/unit-usaha/{slug}`) menampilkan kategori, profil lengkap, galeri/thumbnail, informasi layanan, dan tombol tautan eksternal unit (jika tersedia).
  - Halaman Unduhan Dokumen PDF menampilkan daftar dokumen publik termasuk Company Profile (Compro) PDF beserta tombol unduh aman dari `storage/app/public/documents/`.
  - Halaman legal resmi tersedia di `/privacy-policy` dan `/terms-of-use`.
  - Seluruh item footer yang sebelumnya tidak bertautan terhubung ke halaman dinamis yang valid.
- **Acceptance Criteria (Lulus/Gagal)**:
  - `AC-F1-01`: Seluruh rute pada 10 archetype mengembalikan HTTP 200 dengan data seeder netral (dan HTTP 404 kustom ramah pengguna untuk slug tidak ada).
  - `AC-F1-02`: Tidak ditemukan tautan kosong `href="#"` pada item menu/footer navigabel, tidak ada `/?page_id=3&preview=true`, dan tidak ada item footer tanpa elemen `<a>`.
  - `AC-F1-03`: Klik kartu unit usaha dari Beranda atau `/unit-usaha` membuka halaman `/unit-usaha/{slug}` yang valid.
  - `AC-F1-04`: Tautan unduh PDF Compro mengunduh/membuka berkas PDF valid (`Content-Type: application/pdf`, HTTP 200).
  - `AC-F1-05`: `/sitemap.xml` publik dapat diakses HTTP 200, hanya memuat URL publik berstatus `published`, tanpa entitas internal CMS.

### F2: Custom CMS Admin Panel (`/admin`) — Livewire v3

- **User Story**: Sebagai Admin CMS, saya dapat masuk ke panel admin khusus yang dibangun murni dengan Livewire v3 (tanpa Filament) untuk mengelola seluruh konten dwibahasa, pesan masuk, pengaturan situs, dan memantau statistik pengunjung.
- **Modul Wajib di `/admin`**:
  1. **Autentikasi Admin**: Halaman `/admin/login`, logout, proteksi middleware `auth`, pembatasan akses berbasis peran (`super_admin` dan `editor`), serta *redirect* tamu ke halaman login.
  2. **Dashboard Analitik**: Kartu ringkasan jumlah halaman, unit usaha, artikel (published/draft), pesan belum dibaca, grafik/tabel ringkasan kunjungan 7 hari & 30 hari, serta daftar halaman terpopuler.
  3. **CRUD Halaman (`pages`)**: Judul `id`/`en`, slug `id`/`en`, konten rich-text/HTML tersanitasi `id`/`en`, template/section anchor, meta SEO `id`/`en`, status (`draft`/`published`).
  4. **CRUD Unit Usaha (`business_units`)**: Nama `id`/`en`, slug, kategori unit (`badan-hukum`/`non-badan-hukum`/`ukk`/sarpras), deskripsi ringkas & lengkap `id`/`en`, unggahan logo dan gambar sampul (validasi MIME & ukuran), kontak unit, URL eksternal opsional, urutan tampil, status sorotan beranda, status publikasi.
  5. **CRUD Berita/Artikel (`posts`)**: Judul `id`/`en`, slug `id`/`en`, ringkasan (`excerpt`) `id`/`en`, isi artikel `id`/`en`, multi-kategori, unggahan thumbnail, tanggal tayang (`published_at`), status (`draft`/`published`).
  6. **CRUD Kategori (`categories`)**: Nama `id`/`en`, slug `id`/`en` unik per tipe (`post` atau `unit`), deskripsi singkat, proteksi agar penghapusan kategori terpakai ditangani aman (konfirmasi/reassign).
  7. **CRUD Dokumen Unduhan (`documents`)**: Judul `id`/`en`, deskripsi singkat, unggahan PDF, versi/tahun, status publikasi (mendukung penandaan Compro utama untuk Mega Menu).
  8. **Inbox Pesan Hubungi Kami (`contact_messages`)**: Daftar pesan dengan filter status (`unread`, `read`, `archived`), tampilan detail pesan, aksi tandai dibaca/arsip, serta hapus pesan.
  9. **Pengaturan Situs (`settings`)**: Nama instansi `id`/`en`, tagline `id`/`en`, email kontak, email pelaporan kerentanan, nomor telepon, nomor WhatsApp, alamat fisik, teks hak cipta, tautan media sosial & tautan survei eksternal, daftar statistik counter (angka + label `id`/`en`), daftar hero slides (gambar, judul/subjudul `id`/`en`, label & URL CTA, urutan), serta kode/URL embed peta lokasi.
- **Acceptance Criteria (Lulus/Gagal)**:
  - `AC-F2-01`: Akses ke `/admin` dan seluruh sub-rute tanpa sesi terautentikasi menghasilkan *redirect* HTTP 302 ke `/admin/login`.
  - `AC-F2-02`: Tidak ada paket `filament/*` di `composer.json` maupun `composer.lock`.
  - `AC-F2-03`: Perubahan nama instansi, email kontak, telepon, hero slide, dan statistik di `/admin/settings` langsung tercermin di topbar, beranda, dan footer situs publik tanpa mengubah kode sumber.
  - `AC-F2-04`: Operasi tambah, ubah, publikasi/draf, dan hapus pada Halaman, Unit Usaha, Berita/Artikel, Kategori, dan Dokumen berfungsi penuh untuk versi `id` dan `en` serta tersimpan permanen di MySQL/MariaDB.
  - `AC-F2-05`: Perubahan status pesan di Inbox (`unread` -> `read` -> `archived`) tersimpan di basis data dan memperbarui lencana jumlah pesan belum dibaca di Dashboard.

### F3: Formulir Hubungi Kami

- **User Story**: Sebagai Pengunjung Publik atau Calon Mitra, saya dapat mengirimkan pertanyaan atau tawaran kerja sama melalui `/hubungi-kami` dengan validasi yang jelas dan konfirmasi keberhasilan.
- **Mekanisme Inti**:
  - Kolom formulir: Nama lengkap, email, nomor telepon (opsional), subjek, isi pesan, serta honeypot anti-spam sederhana.
  - Validasi sisi server menggunakan Livewire Form Object (`app/Livewire/Forms/`).
  - Penyimpanan pesan ke tabel `contact_messages` dengan status awal `unread`.
  - Pengiriman notifikasi email ke alamat admin dari tabel `settings` melalui Laravel Mail yang dapat dikonfigurasi lewat `.env` (`MAIL_MAILER=log` untuk lokal, SMTP untuk produksi). Kegagalan kirim email tidak boleh menggagalkan penyimpanan pesan ke basis data (tercatat di log).
  - Pembatasan laju pengiriman (*rate limiting*) berbasis IP/rute untuk mencegah spam.
- **Acceptance Criteria (Lulus/Gagal)**:
  - `AC-F3-01`: Input kosong atau email tidak valid ditolak oleh server dan menampilkan pesan galat terlokalisasi (`id`/`en`) per kolom.
  - `AC-F3-02`: Pengiriman valid menyimpan baris baru di tabel `contact_messages` dengan status `unread` dan menampilkan pesan sukses kepada pengunjung.
  - `AC-F3-03`: Pengiriman valid memicu pengiriman mailable Laravel Mail (terverifikasi melalui `Mail::fake()` pada pengujian otomatis atau log mail lokal).
  - `AC-F3-04`: Pengiriman melebihi batas *rate limit* (default 5 permintaan per menit per IP) ditolak dengan pesan peringatan ramah tanpa membuat baris duplikat.

### F4: Pencarian Global dan Filter Kategori (Livewire v3)

- **User Story**: Sebagai Pengunjung Publik, saya dapat mencari kata kunci berita atau unit usaha secara cepat serta menyaring daftar berdasarkan kategori tanpa memuat ulang seluruh halaman.
- **Mekanisme Inti**:
  - Komponen pencarian global Livewire v3 pada header/modal yang mencari judul dan ringkasan artikel (`posts`) serta nama dan deskripsi unit usaha (`business_units`) sesuai locale aktif.
  - Halaman `/blog` menyediakan input pencarian langsung (`wire:model.live.debounce.300ms`) dan filter kategori serta paginasi dinamis.
  - Halaman `/unit-usaha` menyediakan input pencarian langsung dan filter kategori (Badan Hukum, Non-Badan Hukum, UKK, Sarana & Prasarana).
  - Parameter pencarian/filter tersinkronisasi pada *query string* URL agar tautan dapat dibagikan.
  - Menampilkan indikator `wire:loading` dan *empty state* terlokalisasi saat hasil kosong.
- **Acceptance Criteria (Lulus/Gagal)**:
  - `AC-F4-01`: Mengetik kata kunci pada pencarian global menampilkan hasil relevan dari Berita/Artikel dan Unit Usaha secara terpisah beserta tautan detail yang benar.
  - `AC-F4-02`: Filter kategori pada `/blog` dan `/unit-usaha` hanya menampilkan entri yang sesuai kategori terpilih dan mempertahankan paginasi.
  - `AC-F4-03`: Pencarian kata kunci yang tidak cocok menampilkan tampilan *empty state* ramah tanpa error HTTP 500 atau error konsol.

### F5: Switcher Multibahasa `ID | EN` Persisten

- **User Story**: Sebagai Pengunjung Publik internasional maupun domestik, saya dapat beralih antara Bahasa Indonesia (`id`) dan Bahasa Inggris (`en`) di halaman mana pun dan mempertahankan pilihan bahasa selama menjelajah situs.
- **Mekanisme Inti**:
  - Switcher `ID | EN` tersedia di topbar/header desktop dan menu navigasi mobile.
  - Bahasa default adalah `id` dengan URL bersih konsisten tanpa duplikasi slash (misal `/profil`, `/unit-usaha`, `/blog`, `/category/{slug}`); pergantian bahasa menggunakan rute `GET /locale/{lang}` (`id` atau `en`) yang menyimpan pilihan pada `session` agar struktur slash halaman identik dengan pola situs referensi.
  - Seluruh label UI diambil dari berkas bahasa Laravel (`lang/id/*.php` dan `lang/en/*.php`), sedangkan konten dinamis diambil dari kolom translasi tabel (`*_id`, `*_en`).
  - Jika terjemahan `en` belum diisi untuk entri tertentu, sistem melakukan *fallback* terkelola ke `id` tanpa error.
  - Tag `<html lang="...">`, `<meta property="og:locale">`, `<link rel="alternate" hreflang="...">`, dan JSON-LD `inLanguage` mengikuti locale aktif secara dinamis.
- **Acceptance Criteria (Lulus/Gagal)**:
  - `AC-F5-01`: Memuat `/` pertama kali menghasilkan `<html lang="id">` dan konten UI Bahasa Indonesia.
  - `AC-F5-02`: Mengklik switcher `EN` mengubah halaman aktif ke Bahasa Inggris, memperbarui `<html lang="en">`, dan mempertahankan locale `en` saat bernavigasi ke halaman lain.
  - `AC-F5-03`: Mengklik kembali `ID` mengembalikan seluruh label navigasi, footer, dan konten ke Bahasa Indonesia.
  - `AC-F5-04`: Entri artikel/unit dengan konten `en` kosong tetap tampil menggunakan *fallback* `id` tanpa menampilkan teks kosong atau galat PHP.

### F6: Widget Aksesibilitas Floating dan Halaman `/accessibility`

- **User Story**: Sebagai pengguna dengan kebutuhan keterbacaan visual khusus, saya dapat menyesuaikan tampilan teks dan kontras situs secara instan serta membaca pernyataan aksesibilitas resmi.
- **Mekanisme Inti**:
  - Tombol mengambang (*floating button*) di sudut layar membuka panel widget aksesibilitas berbasis **Alpine.js** murni tanpa permintaan server.
  - Kontrol wajib pada widget:
    1. Perbesar / perkecil ukuran teks (*text size scaling*).
    2. Mode kontras tinggi (*high contrast*).
    3. Mode skala abu-abu (*grayscale*).
    4. Sorot tautan (*highlight links*).
    5. Tombol atur ulang (*reset all*).
  - Preferensi disimpan di `localStorage` peramban sehingga tetap aktif lintas halaman dan saat *refresh*.
  - Halaman pernyataan aksesibilitas resmi tersedia di `/accessibility` dan ditautkan dari footer.
- **Acceptance Criteria (Lulus/Gagal)**:
  - `AC-F6-01`: Setiap kontrol widget langsung mengubah kelas/atribut CSS pada `<html>`/`<body>` tanpa memuat ulang halaman.
  - `AC-F6-02`: Setelah halaman di-*refresh* atau berpindah rute, preferensi aksesibilitas yang disimpan di `localStorage` tetap diterapkan secara otomatis.
  - `AC-F6-03`: Tombol Reset mengembalikan seluruh pengaturan ke nilai default dan menghapus entri preferensi dari `localStorage`.
  - `AC-F6-04`: Halaman `/accessibility` dapat diakses (HTTP 200) dalam bahasa `id` dan `en` serta menyediakan navigasi keyboard yang valid (`focus-visible`, `aria-label`, `aria-expanded`).

### F7: Analitik Pengunjung Dasar (Tanpa Cookie Pihak Ketiga)

- **User Story**: Sebagai Admin CMS, saya dapat memantau statistik kunjungan dasar situs (ringkasan 7 hari, 30 hari, dan halaman terpopuler) langsung dari Dashboard Admin tanpa memasang pelacak pihak ketiga yang melanggar privasi.
- **Mekanisme Inti**:
  - Middleware Laravel ringan mencatat kunjungan ke tabel `page_views` hanya untuk respons HTTP 200 bertipe `GET` pada rute publik (mengabaikan `/admin/*`, aset statis, permintaan AJAX/Livewire internal, dan *user-agent* bot umum).
  - Data yang disimpan bersifat minimal dan ramah privasi: `path`, `locale`, `viewable_type`, `viewable_id`, `referrer` (opsional, host bersih), `viewed_date` (tanggal), dan `visitor_hash` harian satu arah (SHA-256 dari IP + User-Agent + tanggal + salt aplikasi) untuk estimasi pengunjung unik tanpa cookie tracking pihak ketiga dan tanpa menyimpan IP mentah.
  - Dashboard `/admin` menampilkan total *page views* 7 hari dan 30 hari, estimasi pengunjung unik 7 hari dan 30 hari, serta 10 halaman terpopuler.
- **Acceptance Criteria (Lulus/Gagal)**:
  - `AC-F7-01`: Mengakses halaman publik dengan User-Agent peramban normal menambah baris pada tabel `page_views`.
  - `AC-F7-02`: Mengakses halaman publik dengan User-Agent bot (misal `Googlebot`, `curl`, `python-requests`) atau mengakses `/admin/*` tidak menambah baris pada tabel `page_views`.
  - `AC-F7-03`: Tidak ada skrip analitik pihak ketiga (Google Analytics, Meta Pixel, Site Kit) dan tidak ada *tracking cookie* pihak ketiga pada halaman publik.
  - `AC-F7-04`: Dashboard `/admin` menampilkan ringkasan kunjungan 7 hari, 30 hari, dan daftar halaman terpopuler sesuai data aktual di tabel `page_views`.

---

## 07 Out of Scope (TERKUNCI)

Komponen berikut **secara eksplisit DITOLAK** untuk rilis MVP / Version 1. Agen AI dan pengembang dilarang keras menginisiasi, memasang dependensi, atau menambahkan fungsionalitas berikut tanpa pembaruan dokumen PRD yang disetujui pengguna:

1. **Integrasi Pembayaran / E-Commerce / Booking**: Tidak ada gateway pembayaran, keranjang belanja, transaksi online, maupun sistem pemesanan kamar hotel atau layanan unit usaha.
2. **Portal Login Publik / Registrasi Pelanggan / SSO Kampus**: Tidak ada pendaftaran akun pengunjung, login pelanggan, maupun integrasi Single Sign-On (SSO) universitas/eksternal. Autentikasi hanya berlaku untuk area `/admin`.
3. **Interaksi Komunitas Publik**: Tidak ada fitur komentar artikel publik, forum diskusi, maupun sistem suka (*likes*) seperti `pixfort-likes`.
4. **Teknologi Terlarang**: Dilarang menggunakan **Filament**, **WordPress**, **Elementor**, atau perkakas **REA**.
5. **Integrasi Pihak Ketiga Berbayar**: Tidak ada penggunaan Google Places API key berbayar, layanan translasi otomatis berbayar (DeepL/Google Translate API), maupun layanan pelacakan/analitik komersial berbayar.
6. **Aset dan Data Berhak Cipta Situs Asli**: Dilarang menyalin logo resmi Universitas Brawijaya, foto berhak cipta, dokumen PDF resmi BPU UB, teks berita asli, maupun nomor telepon/email/alamat pribadi milik `bpu.ub.ac.id` ke dalam repositori atau data seeder produksi RAKAMA. Seluruh seeder wajib menggunakan konten contoh netral.

---

## 08 Non-Functional Requirements (NFR)

| Kategori | Persyaratan Spesifik |
| :--- | :--- |
| **Performa** | Query Eloquent bebas N+1 (wajib eager loading `with(...)`). Aset CSS/JS dikompilasi dan di-minify via Vite. Indeks basis data diterapkan pada kolom `slug`, `status`, `published_at`, `locale`, dan `viewed_on`. Target waktu muat lokal TTFB di bawah 500 ms. |
| **Keamanan** | Wajib `declare(strict_types=1);` di setiap berkas PHP. Proteksi CSRF aktif pada seluruh form dan Livewire. Sanitasi HTML rich-text sebelum render (`{!! ... !!}` hanya untuk konten ter-sanitasi). Validasi MIME dan ekstensi untuk unggahan gambar/PDF (dilarang `.php`/skrip). Rate limiting pada `/admin/login` dan `/hubungi-kami`. Tidak ada kredensial/secret hardcoded. |
| **Aksesibilitas** | Memenuhi praktik dasar WCAG 2.1 AA: kontras teks memadai sesuai token `docs/DESIGN-SYSTEM.md`, atribut `alt` pada gambar konten, label `<label>`/`aria-label` pada seluruh input dan tombol ikon, indikator fokus keyboard yang jelas, serta widget aksesibilitas Alpine.js. |
| **SEO dan Kanonikal** | Atribut `<html lang>`, `og:locale`, `hreflang` (`id`/`en`), `<link rel="canonical">`, meta description, dan JSON-LD `inLanguage` dinamis. `/sitemap.xml` publik bersih tanpa CPT internal. |
| **Responsivitas** | Pendekatan *mobile-first* dengan dukungan mulus pada Mobile (`< 640px`), Tablet (`640px - 1024px`), dan Desktop (`> 1024px`). Navigasi mobile menggunakan drawer Alpine.js dengan `x-cloak`. |
| **Portabilitas Lokal** | Basis data MySQL 8.0 / MariaDB 11 berjalan terisolasi melalui `docker-compose.yml` di dalam folder proyek `RAKAMA`, siap dijalankan dengan `docker compose up -d`. |

---

## 09 Success Metrics

| Indikator | Target Kuantitatif MVP | Metode Verifikasi |
| :--- | :--- | :--- |
| Cakupan Archetype Template | 10 / 10 archetype (100%) terimplementasi dan HTTP 200 | Feature test Laravel (`php artisan test`) |
| Resolusi Cacat Situs Asli | 6 / 6 perbaikan wajib (`FIX-01` s.d. `FIX-06`) terverifikasi lulus | Checklist audit QA & Feature test |
| Cakupan Multibahasa | 100% label UI statis & 100% data seeder tersedia dalam `id` dan `en` | Inspeksi `lang/id`, `lang/en`, & Feature test locale |
| Kepatuhan Zero-Emoji & Netralitas | 0 emoji pada UI/kode/seeder; 0 aset/kontak milik `bpu.ub.ac.id` | Audit pencarian teks & peninjauan `AUDITOR` |
| Kesiapan Pengujian Otomatis | Seluruh Feature test rute publik, admin CRUD, form kontak, pencarian, locale, dan analitik lulus (0 gagal) | `php artisan test` |
| Keberhasilan Build Produksi | `npm run build` selesai dengan exit code 0 tanpa error kompilasi | Perintah build Vite |

---

## 10 Requirements Traceability Matrix (RTM)

| ID Kebutuhan | Sumber Audit / Bisnis | Modul MVP | Rujukan Acceptance Criteria |
| :--- | :--- | :--- | :--- |
| `REQ-RAK-001` | 10 archetype, 29 URL kanonikal (`SITEMAP-INVENTORY.md`) | F1: Halaman Publik | `AC-F1-01`, `AC-F1-04`, `AC-F1-05` |
| `REQ-RAK-002` | `FIX-01` (draft preview privacy) & `FIX-02` (footer tanpa `<a>`) | F1: Halaman Publik | `AC-F1-02` |
| `REQ-RAK-003` | `FIX-06` (absennya detail unit usaha) | F1: Halaman Publik | `AC-F1-03` |
| `REQ-RAK-004` | Kebutuhan CMS mandiri tanpa Filament | F2: Admin Panel Livewire v3 | `AC-F2-01`, `AC-F2-02`, `AC-F2-04` |
| `REQ-RAK-005` | `FIX-05` (kontak dinamis, tanpa hardcode `contact@site.com`) | F2: Settings & F3: Kontak | `AC-F2-03`, `AC-F3-02` |
| `REQ-RAK-006` | Formulir `contact-form-7` situs asli + anti-spam | F3: Hubungi Kami | `AC-F3-01`, `AC-F3-02`, `AC-F3-03`, `AC-F3-04` |
| `REQ-RAK-007` | Peningkatan navigasi berita & direktori unit | F4: Pencarian & Filter | `AC-F4-01`, `AC-F4-02`, `AC-F4-03` |
| `REQ-RAK-008` | `FIX-03` (slug kategori) & `FIX-04` (`<html lang>` dinamis) | F5: Multibahasa `ID | EN` | `AC-F5-01`, `AC-F5-02`, `AC-F5-03`, `AC-F5-04` |
| `REQ-RAK-009` | Halaman `/accessibility/` & standar aksesibilitas publik | F6: Widget Aksesibilitas | `AC-F6-01`, `AC-F6-02`, `AC-F6-03`, `AC-F6-04` |
| `REQ-RAK-010` | Pengganti `wp-statistics` & Site Kit tanpa cookie pihak ketiga | F7: Analitik Dasar | `AC-F7-01`, `AC-F7-02`, `AC-F7-03`, `AC-F7-04` |
| `REQ-RAK-011` | Kepatuhan hukum, netralitas rebrand, & rem scope | Pasal 07: Out of Scope | Audit `composer.json`, seeder, dan codebase |

---

## 11 Global Acceptance Criteria (Definition of Done)

Sebelum rilis MVP RAKAMA dinyatakan selesai dan siap diserahkan:
1. Seluruh dokumen spesifikasi (`docs/PRD.md`, `docs/DESIGN-SYSTEM.md`, `docs/ARCHITECTURE.md`, `docs/CODE-STYLE.md`, `docs/SECURITY.md`, `docs/TESTING.md`, `AGENTS.md`, `CLAUDE.md`, `README.md`) selaras tanpa kontradiksi.
2. Seluruh 10 archetype halaman publik, Custom Admin Panel Livewire v3, form Hubungi Kami, pencarian/filter, switcher `ID | EN`, widget aksesibilitas, dan analitik pengunjung dasar memenuhi seluruh `AC-*` berstatus **Lulus**.
3. Tidak ada fitur `Out of Scope` yang terpasang atau diinisiasi.
4. `php artisan migrate:fresh --seed`, `npm run build`, dan `php artisan test` berjalan bersih dengan exit code `0`.
5. Tidak ada error fatal pada konsol peramban maupun `storage/logs/laravel.log` selama pengujian alur utama.
6. Seluruh berkas repositori bebas karakter emoji dan bebas aset/kontak berhak cipta dari `bpu.ub.ac.id`.
