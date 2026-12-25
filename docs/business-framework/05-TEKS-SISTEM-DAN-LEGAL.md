# 05 — Teks Sistem, Halaman Statis, dan Legal

Dokumen ini memetakan seluruh **15 halaman** database (14 dari `PageSeeder.php` + 1 halaman terpadu `tata-kelola` dari `GovernanceStructureSeeder.php`), struktur intro `/tata-kelola` dan `/sumber-daya-sarana-prasarana`, ringkasan seeder data awal (`Category`, `BusinessUnit`, `Post`), serta kelompok utama string UI di `lang/id/site.php` dan `lang/en/site.php`.

---

## 1. Inventaris Lengkap `PageSeeder.php` + `GovernanceStructureSeeder.php`

### Aturan Redirect Permanen (301) di `routes/public.php`
Keempat URL lama di bawah tetap ada barisnya di `PageSeeder.php`, namun akses publiknya dialihkan secara permanen (`301`) ke anchor di halaman terpadu `/tata-kelola`:
- `/rencana-strategis` -> `/tata-kelola#rencana-strategis`
- `/standar-operasional-prosedur` -> `/tata-kelola#sop`
- `/laporan-keuangan` -> `/tata-kelola#laporan-keuangan`
- `/kontribusi-pnbp` -> `/tata-kelola#kontribusi-pnbp`

Legacy `/berita/{slug}` juga dialihkan `301` ke `/blog/{slug}`.

### Daftar 15 Halaman Database

| # | Slug | Template DB | View Aktual (`PageController`) | Judul ID / EN | Hero Image | Catatan |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | `profil` | `profile` | `pages.profile` | `Profil RAKAMA` / `About RAKAMA` | `/images/profile/hero-profile.svg` | Diperkaya `ProfileStructureSeeder` (`content_sections`) |
| 2 | `sumber-daya-manusia` | `profile` | `pages.profile` (fallback prose) | `Sumber Daya Manusia` / `Human Resources` | `/images/seed/hero-1.svg` | Memakai fallback `sanitizedBody` karena `content_sections` kosong |
| 3 | `tata-kelola` | `governance` | `pages.governance` | `Tata Kelola & Laporan` / `Governance & Reports` | `/images/governance/hero-governance.svg` | Dibuat oleh `GovernanceStructureSeeder` |
| 4 | `rencana-strategis` | `governance` | Redirect 301 | `Rencana Strategis` / `Strategic Plan` | `/images/seed/hero-2.svg` | Redirect ke `/tata-kelola#rencana-strategis` |
| 5 | `standar-operasional-prosedur` | `governance` | Redirect 301 | `Standar Operasional Prosedur` / `Standard Operating Procedures` | `/images/seed/hero-2.svg` | Redirect ke `/tata-kelola#sop` |
| 6 | `sumber-daya-sarana-prasarana` | `standard` | `pages.facilities` | `Sumber Daya Sarana & Prasarana` / `Facilities & Infrastructure` | `/images/facilities/hero-facilities.svg` | Diperkaya `FacilitiesStructureSeeder` (catatan: `facilities` belum masuk ENUM `pages.template`) |
| 7 | `accessibility` | `accessibility` | `pages.accessibility` | `Pernyataan Aksesibilitas` / `Accessibility Statement` | `/images/seed/hero-2.svg` | Memuat email kontak `info@rakama.local` di body |
| 8 | `terms-of-use` | `legal` | `pages.legal` | `Ketentuan Penggunaan` / `Terms of Use` | `null` | Sidebar navigasi 3 halaman legal |
| 9 | `privacy-policy` | `legal` | `pages.legal` | `Kebijakan Privasi` / `Privacy Policy` | `null` | Memuat email `security@rakama.local` & penjelasan hash IP |
| 10 | `laporan-keuangan` | `governance` | Redirect 301 | `Laporan Keuangan` / `Financial Reports` | `/images/seed/hero-2.svg` | Redirect ke `/tata-kelola#laporan-keuangan` |
| 11 | `kontribusi-pnbp` | `governance` | Redirect 301 | `Kontribusi PNBP` / `Non-Tax Revenue Contribution` | `/images/seed/hero-3.svg` | Redirect ke `/tata-kelola#kontribusi-pnbp` |
| 12 | `kolaborasi-sinergi` | `standard` | `pages.standard` | `Kolaborasi & Sinergi` / `Collaboration & Synergy` | `/images/seed/hero-3.svg` | Rich-text `body_id` / `body_en` + CTA footer |
| 13 | `kemitraan` | `standard` | `pages.partnership` | `Kemitraan` / `Partnership` | `/images/partnership/hero-partnership.svg` | Diperkaya `PartnershipStructureSeeder` |
| 14 | `unit-usaha-berbadan-hukum` | `standard` | `pages.standard` | `Unit Usaha Berbadan Hukum` / `Legal Entity Business Units` | `/images/seed/hero-1.svg` | Menampilkan daftar kartu `BusinessUnit` tipe `legal_entity` |
| 15 | `unit-usaha-non-badan-hukum` | `standard` | `pages.standard` | `Unit Usaha Non-Badan Hukum` / `Non-Legal Entity Business Units` | `/images/seed/hero-2.svg` | Menampilkan kartu `non_legal_entity` + blok `#unit-kerja-khusus` (`special_unit`) |

Catatan penting saat rebrand:
- Pada `accessibility`, ganti `info@rakama.local` di teks HTML `body_id` dan `body_en`.
- Pada `privacy-policy`, ganti `security@rakama.local` di teks HTML `body_id` dan `body_en`.
- Pada `pages.legal`, periksa sidebar: saat ini tautan `Ketentuan Penggunaan`, `Kebijakan Privasi`, dan `Pernyataan Aksesibilitas` memakai `lang/*.php`, sedangkan di footer legal bar tertulis inline dalam Bahasa Inggris.

---

## 2. Struktur Intro & Slot pada `/tata-kelola` (`GovernanceStructureSeeder.php`)

- **View**: `resources/views/pages/governance.blade.php`.
- **Hero Banner**: Foto polos `/images/governance/hero-governance.svg` (`h-[240px] md:h-[300px]`), tanpa teks overlay & tombol, diikuti breadcrumb.
- **Teks Intro**:
  - Eyebrow ID: `MEWUJUDKAN TATA KELOLA USAHA YANG PROFESIONAL` / EN: `BUILDING PROFESSIONAL ENTERPRISE GOVERNANCE`.
  - Title ID: `Tata Kelola & Laporan` / EN: `Governance & Reports`.
  - Description ID: `Halaman ini menghimpun arah rencana strategis, standar operasional prosedur (SOP), ringkasan laporan keuangan, serta kontribusi penerimaan bukan pajak (PNBP) RAKAMA dalam satu acuan terbuka. Setiap dokumen disusun sebagai panduan kerja terukur bagi unit usaha, mitra, dan pemangku kepentingan.`
- **4 Navigasi Anchor Pill**: `#rencana-strategis`, `#sop`, `#laporan-keuangan`, `#kontribusi-pnbp`.

### Ringkasan 4 Seksi `/tata-kelola`

| Seksi | Jumlah Item Baseline | Detail Slot |
| :--- | :--- | :--- |
| `#rencana-strategis` | `4` sasaran (`01`..`04`) | 01 Standarisasi Tata Kelola & Kepatuhan; 02 Optimalisasi Aset & Diversifikasi Pendapatan; 03 Digitalisasi Proses & Layanan Mitra; 04 Keberlanjutan & Dampak Institusional. |
| `#sop` | `4` lembar A4 (`210:297`) | `SOP-ADM-01` (Administrasi & Persuratan), `SOP-KEU-02` (Pengajuan Dana & SPJ), `SOP-PGD-03` (Pengadaan Barang & Jasa), `SOP-LYN-04` (Penanganan Pengaduan & Mitra). Pratinjau gambar `/images/governance/sop-a4-1..4.svg` + modal zoom + tombol `SOP Internal (PDF)`. |
| `#laporan-keuangan` | `4` baris tabel | Tahun `2025` (Wajar Tanpa Pengecualian), `2024` (WTP), `2023` (WTP), `SM I 2026` (Reviu Internal Selesai). Saat ini semua tautan PDF masih mengarah ke placeholder `/storage/documents/rakama-company-profile.pdf`. |
| `#kontribusi-pnbp` | `3` metrik highlight | `100%` (Ketepatan waktu penyetoran PNBP), `15+` (Unit usaha aktif berkontribusi), `4x` (Evaluasi kinerja & rekonsiliasi fiskal per tahun). |

---

## 3. Struktur Intro & Slot pada `/sumber-daya-sarana-prasarana` (`FacilitiesStructureSeeder.php`)

- **View**: `resources/views/pages/facilities.blade.php`.
- **Hero Banner**: Foto polos `/images/facilities/hero-facilities.svg` (`h-[240px] md:h-[300px]`), diikuti breadcrumb (`Beranda > Unit Usaha > Sumber Daya Sarana & Prasarana`).
- **Teks Intro (3 paragraf)**:
  - Paragraf 1 ID: `RAKAMA mengelola portofolio sarana dan prasarana terpadu yang dirancang untuk menopang operasional unit usaha, layanan publik, dan kegiatan kolaborasi lintas sektor secara optimal.`
  - Paragraf 2 ID: `Seluruh aset fisik mulai dari fasilitas produksi, pusat pendidikan terapan, sarana kesehatan, hingga ruang komersial dirawat berdasarkan standar keselamatan, efisiensi energi, dan tata kelola yang transparan.`
  - Paragraf 3 ID: `Pendekatan pengelolaan aset terencana ini memastikan setiap infrastruktur memberikan nilai ekonomi berkelanjutan sekaligus pengalaman layanan yang andal bagi mitra dan masyarakat.`
- **3 Highlight Beraksen Daun SVG**: `15+ Unit Usaha Dikelola`, `Puluhan Aset Strategis`, `4+ Sektor Utama`.
- **4 Blok Alternating Sticky Split (masing-masing 4 fitur + kolase 4 foto)**:
  1. `Fasilitas Manufaktur & Produksi` (`Kawasan Industri Terpadu`) — `fac-1-1.svg` .. `fac-1-4.svg`
  2. `Fasilitas Pendidikan & Pengembangan SDM` (`Kompleks Pengembangan Utama`) — `fac-2-1.svg` .. `fac-2-4.svg`
  3. `Layanan Kesehatan & Laboratorium Terpadu` (`Koridor Layanan Publik`) — `fac-3-1.svg` .. `fac-3-4.svg`
  4. `Akomodasi, Perhotelan & Area Komersial` (`Sentra Bisnis & Konvensi`) — `fac-4-1.svg` .. `fac-4-4.svg`

---

## 4. Ringkasan Seeder Data Operasional Awal

Data berikut bersifat demonstratif awal dan **selanjutnya dikelola lewat CMS `/admin`**:

- **`CategorySeeder.php` (6 kategori)**:
  - Post: `berita` (`Berita`/`News`), `artikel` (`Artikel`/`Articles`), `pengumuman` (`Pengumuman`/`Announcements`).
  - Unit Usaha: `perhotelan-dan-properti`, `kesehatan-dan-pendidikan`, `kuliner-dan-retail`.
- **`BusinessUnitSeeder.php` (8 unit usaha)**:
  - `legal_entity` (3): `arka-stay-residence`, `puri-konvensi-hall`, `nusantara-medical-center`.
  - `non_legal_entity` (3): `bina-talenta-academy`, `citra-kuliner-hub`, `sentra-niaga-retail`.
  - `special_unit` (2): `unit-lestari-energi`, `unit-mitra-digital`.
- **`PostSeeder.php` (13 publikasi)**: 12 artikel terpublikasi + 1 draf (`Draf Ringkasan Evaluasi Kinerja Semester Mendatang`).
- **`AdminUserSeeder.php` (2 akun default)**: `admin@rakama.local` (role `admin`, env `SEED_ADMIN_PASSWORD`) dan `editor@rakama.local` (role `editor`, env `SEED_EDITOR_PASSWORD`).

---

## 5. Kelompok Teks UI Sistem (`lang/id/site.php` & `lang/en/site.php`)

Kedua file bahasa memiliki **325 baris** dengan struktur key identik 100%:

| Grup Key | Cakupan Utama | Berkas Utama Pengguna |
| :--- | :--- | :--- |
| `brand` | `name`, `tagline`, `skip_to_content` | `layouts/app.blade.php`, `header`, `footer` |
| `topbar` | Label pemilih bahasa, `portal_label`, `download_compro`, `search`, `office_hours` | `header`, `footer`, `contact` |
| `header` | A11y buka/tutup menu, placeholder pencarian, `home_link` | `header`, `global-search-modal`, `layouts/admin` |
| `nav` | 26 key navigasi utama, sub-menu, dan legal | `header`, `footer`, `legal`, `accessibility`, `standard` |
| `hero` | Kontrol aksesibilitas carousel & `default_cta` | `home` |
| `home` | Judul/subjudul berita, metrik, unit unggulan, keberlanjutan, 3 pilar, mitra, CTA | `home`, `footer`, `standard`, `partnership` |
| `units` | Judul direktori `/unit-usaha`, filter, label 3 tipe entitas, empty state | `pages/units/*`, `unit-card`, `standard` |
| `blog` | Judul arsip `/blog`, filter kategori, metadata artikel, share, empty state | `pages/blog/*`, `post-card` |
| `contact` | Judul `/hubungi-kami`, label/placeholder form, notifikasi sukses/rate-limit, label info kontak | `contact`, `contact-form`, `ContactFormObject` |
| `search` | Judul `/search`, placeholder, hasil pencarian, prompt minimal 2 karakter, empty state | `search`, `global-search-modal` |
| `footer` | Judul kolom, `rights_reserved`, `download_compro`, `satisfaction_survey`, `sitemap` | `footer`, `header` |
| `accessibility` | Label widget aksesibilitas mengambang (font size, kontras tinggi, underline, motion, reset) | `a11y-widget`, `accessibility` |
| `pagination`, `empty`, `common` | Tombol umum (`Simpan`, `Batal`, `Hapus`, status `Terpublikasi`/`Draf`, dll.) | Seluruh view publik & admin |
| `errors` | Judul & pesan HTTP `403`, `404`, `419`, `429`, `500` | Halaman error & `global-search-modal` |
| `auth` | Halaman login `/admin/login`, pesan error kredensial/akun nonaktif/throttle | `admin/login.blade.php`, `AuthController` |
| `admin` | Judul panel, navigasi sidebar, label analitik 7/30 hari, tab pengaturan, petunjuk upload (`JPG, PNG, atau WebP. Maksimal 2 MB.` / `PDF. Maksimal 10 MB.`) | Seluruh `layouts/admin` & `livewire/admin/*` |

### Kunci Rute Publik Terkait Pencarian, Blog & Unit Usaha
- `/unit-usaha` (`units.index`) dan `/unit-usaha/{slug}` (`units.show`)
- `/blog` (`blog.index`), `/category/{slug}` (`blog.category`), `/blog/{slug}` (`blog.show`)
- `/search` (`search`, throttle `60/menit/IP`)
- `/locale/{lang}` (`locale.switch`, `id` atau `en`, berbasis sesi tanpa prefix URL)
- `/sitemap.xml` (`sitemap`)
