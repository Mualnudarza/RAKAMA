# 07 — Matriks Kelola: CMS Admin vs Agent Baseline Docs

Dokumen ini adalah matriks referensi tunggal untuk mengetahui **siapa mengelola apa**, **di tabel/file mana datanya berada**, serta **status implementasi aktual modul `/admin`** pada kode RAKAMA saat ini.

---

## Ringkasan Role & Otorisasi (`app/Providers/AppServiceProvider.php`)

| Role | Gate yang Dimiliki | Hak Akses |
| :--- | :--- | :--- |
| **`editor`** | `manage-content` | Mengelola konten operasional harian (halaman statis prose, eksekutif, timeline, unit usaha, mitra, statistik counter, tata kelola/SOP/laporan/PNBP, sarana & prasarana, berita, kategori, hero slide, pesan kontak). Tidak dapat mengakses `/admin/settings` atau `/admin/users`. |
| **`admin`** | `manage-content`, `manage-settings`, `manage-users` | Seluruh hak `editor` ditambah pengaturan situs (`/admin/settings`) dan manajemen pengguna CMS (`/admin/users`). |
| **`AI Agent`** | Akses repositori kode & baseline docs | Mengubah kode sumber Blade, CSS, `lang/*.php`, seeder JSON terstruktur, dan aset statis `public/images/` sesuai `AGENT-REBRAND-PLAYBOOK.md`. |

---

## Matriks Induk Pengelolaan Seluruh Elemen Website

| Halaman / Area | Elemen / Slot | Dikelola Oleh | Role | Tabel DB / Berkas Target | Route CMS / Dokumen Baseline |
| :--- | :--- | :--- | :--- | :--- | :--- |
| Global (Brand) | `brand_name`, `brand_tagline`, `brand_description` | CMS Admin | `admin` | `site_settings` (`SiteSettingSeeder.php`) | `/admin/settings` (tab `general`) / Doc `01` |
| Global (Logo) | `brand_logo`, `brand_logo_white` | CMS Admin & Agent Baseline Docs | `admin` / `AI Agent` | `site_settings` + `public/images/rakama-logo*.svg` | `/admin/settings` (PNG/JPG/WebP) / Doc `01`, `06` (master SVG) |
| Global (Kontak) | `contact_location`, `contact_address`, `contact_phone`, `contact_whatsapp`, `contact_email`, `contact_security_email`, `contact_hours` | CMS Admin | `admin` | `site_settings` | `/admin/settings` (tab `general`) / Doc `01` |
| Global (Sosmed) | `social_instagram`, `social_youtube`, `social_linkedin` | CMS Admin | `admin` | `site_settings` | `/admin/settings` (tab `general`) / Doc `01` |
| Global (Peta & Dok) | `map_embed_url`, `map_coordinates`, `survey_url`, `compro_pdf_url` | CMS Admin | `admin` | `site_settings` + `storage/app/public/documents/` | `/admin/settings` (tab `general`) / Doc `01`, `06` |
| Global (Footer Text) | `footer_copyright`, `footer_disclaimer` | CMS Admin | `admin` | `site_settings` | `/admin/settings` (tab `general`) / Doc `01` |
| Global (Tema/UI) | Token warna hex, tipografi `Roboto`, radius, glassmorphism | Agent Baseline Docs | `AI Agent` | `resources/css/app.css` | Repositori kode / Doc `01` |
| Global (Header & Footer) | Struktur mega menu, label inline, legal bar, layout 5 kolom | Agent Baseline Docs | `AI Agent` | `header.blade.php`, `footer.blade.php`, `lang/{id,en}/site.php` | Repositori kode / Doc `02`, `05` |
| Global (Aset Statis) | `megamenu-profile.svg`, `megamenu-units.svg`, `location-map.svg` | Agent Baseline Docs | `AI Agent` | `public/images/` | Repositori kode / Doc `06` |
| Global (Mitra Marquee & Grid) | Logo, nama, URL, urutan, status aktif mitra | CMS Admin | `editor` / `admin` | `partners` (`PartnerSeeder.php`) | `/admin/partners` / Doc `02`, `04` |
| `/` (Hero) | Slide hero (judul, subjudul, CTA, URL, gambar, urutan, aktif) | CMS Admin | `editor` / `admin` | `hero_slides` (`HeroSlideSeeder.php`) | `/admin/hero-slides` / Doc `02` |
| `/` (Berita Carousel) | 10 berita terpublikasi terbaru (judul, kategori, gambar, tanggal) | CMS Admin | `editor` / `admin` | `posts`, `categories` | `/admin/posts`, `/admin/categories` / Doc `02` |
| `/` (Banner 1 & 2) | Teks banner, CTA, & gambar `banner-sustainability.svg`, `banner-social.svg` | Agent Baseline Docs | `AI Agent` | `pages/home.blade.php`, `public/images/` | Repositori kode / Doc `02`, `06` |
| `/` (3 Focus Cards) | Judul pilar (`lang/*.php`), tautan, & gambar `focus-1..3.svg` | Agent Baseline Docs | `AI Agent` | `pages/home.blade.php`, `lang/*.php`, `public/images/` | Repositori kode / Doc `02`, `06` |
| `/` (4 Counters) | Angka target, prefix/suffix, `value_text`, label ID/EN | CMS Admin | `editor` / `admin` | `metrics` (`MetricSeeder.php`) | `/admin/metrics` / Doc `02` |
| `/` (Komitmen & Promo) | Teks 5 bintang, badge, judul promo, CTA, ilustrasi `banner-green.svg` | Agent Baseline Docs | `AI Agent` | `pages/home.blade.php`, `lang/*.php`, `public/images/` | Repositori kode / Doc `02`, `06` |
| `/profil` (Struktur) | 3 blok alternating, 7 nilai `GIRAFFE`, Visi & 4 Misi, 6 Nilai Organisasi, Kutipan Pimpinan | Agent Baseline Docs | `AI Agent` | `pages.content_sections` (`ProfileStructureSeeder.php`), `pages/profile.blade.php` | Tidak ada form JSON di `/admin/pages` / Doc `03` |
| `/profil` (Eksekutif) | Nama, jabatan ID/EN, bio ID/EN, foto, urutan, aktif | CMS Admin | `editor` / `admin` | `executives` (`ProfileStructureSeeder.php`) | `/admin/executives` / Doc `03` |
| `/profil` (Timeline) | Periode, judul ID/EN, deskripsi ID/EN, urutan, aktif | CMS Admin | `editor` / `admin` | `profile_milestones` (`ProfileStructureSeeder.php`) | `/admin/milestones` / Doc `03` |
| `/tata-kelola` (Item Dinamis) | 4 sasaran Renstra, lembar SOP A4 + PDF, baris Laporan Keuangan PDF, metrik PNBP | CMS Admin | `editor` / `admin` | `governance_items` (`GovernanceStructureSeeder.php`) | `/admin/governance` / Doc `05`, `06` |
| `/tata-kelola` (Intro) | Eyebrow, judul, dan paragraf pengantar | Agent Baseline Docs | `AI Agent` | `pages.content_sections` (`GovernanceStructureSeeder.php`) | Repositori kode / Doc `05` |
| `/sumber-daya-sarana-prasarana` (Blok Fasilitas) | Daftar blok fasilitas, fitur ikon Lucide, kolase 4 foto | CMS Admin | `editor` / `admin` | `facilities` (`FacilitiesStructureSeeder.php`) | `/admin/facilities` / Doc `05`, `06` |
| `/sumber-daya-sarana-prasarana` (Intro) | 3 paragraf intro dan 3 highlight laurel | Agent Baseline Docs | `AI Agent` | `pages.content_sections` (`FacilitiesStructureSeeder.php`) | Repositori kode / Doc `05` |
| `/kemitraan` | Intro, 3 skema, 4 langkah alur, 4 kesiapan mitra, blok CTA | Agent Baseline Docs | `AI Agent` | `pages.content_sections` (`PartnershipStructureSeeder.php`), `pages/partnership.blade.php` | Tidak ada form JSON di `/admin/pages` / Doc `04` |
| `/unit-usaha` & detail | Nama, slug, tipe entitas, kategori, ringkasan, deskripsi, logo/cover, kontak, unggulan | CMS Admin | `editor` / `admin` | `business_units` (`BusinessUnitSeeder.php`) | `/admin/business-units` / Doc `05` |
| `/blog`, `/category`, detail | Judul, slug, kategori, kutipan, isi rich-text, gambar, status terbit/draf | CMS Admin | `editor` / `admin` | `posts`, `categories` (`PostSeeder.php`) | `/admin/posts`, `/admin/categories` / Doc `05` |
| `/hubungi-kami` (Konten) | Heading, teks pengantar, fallback peta SVG, struktur formulir | Agent Baseline Docs | `AI Agent` | `contact.blade.php`, `contact-form.blade.php`, `lang/*.php` | Repositori kode / Doc `04` |
| `/hubungi-kami` (Inbox) | Pesan masuk pengunjung, status baca/arsip, catatan internal | CMS Admin | `editor` / `admin` | `contact_messages` | `/admin/messages` / Doc `04` |
| Halaman Prose & Legal | `sumber-daya-manusia`, `kolaborasi-sinergi`, `unit-usaha-berbadan-hukum`, `unit-usaha-non-badan-hukum`, `accessibility`, `terms-of-use`, `privacy-policy` (judul, excerpt, rich-text body, hero image, SEO meta) | CMS Admin (atau Seed) | `editor` / `admin` | `pages` (`PageSeeder.php`) | `/admin/pages` / Doc `05` |
| `/search` & Modal Cari | Teks UI pencarian, prompt, label hasil, pesan rate-limit | Agent Baseline Docs | `AI Agent` | `search.blade.php`, `global-search-modal.blade.php`, `lang/*.php` | Repositori kode / Doc `05` |
| `/admin` (Dasbor) | Analitik kunjungan 7/30 hari, tren harian, halaman populer, pesan terbaru | Sistem Otomatis (Read-only) | `editor` / `admin` | `page_views`, `contact_messages`, `posts`, `business_units` | `/admin` |

---

## Inventaris Modul `/admin` Aktif (`routes/admin.php` — 15 Route, 4 Grup Sidebar)

### A. Ringkasan
| Route | Komponen Livewire | Akses Role | Fungsi |
| :--- | :--- | :--- | :--- |
| `/admin` | `Dashboard` | `editor`, `admin` | Statistik 7/30 hari, tren harian, top pages, pesan belum dibaca |

### B. Konten Dinamis
| Route | Komponen Livewire | Akses Role | Fungsi |
| :--- | :--- | :--- | :--- |
| `/admin/posts` | `PostManager` | `editor`, `admin` | CRUD berita & artikel |
| `/admin/categories` | `CategoryManager` | `editor`, `admin` | CRUD kategori berita & unit usaha |
| `/admin/hero-slides` | `HeroSlideManager` | `editor`, `admin` | CRUD slide hero beranda |
| `/admin/business-units` | `BusinessUnitManager` | `editor`, `admin` | CRUD direktori unit usaha |
| `/admin/partners` | `PartnerManager` | `editor`, `admin` | CRUD logo mitra & ekosistem (footer marquee & `/kemitraan`) |
| `/admin/metrics` | `MetricManager` | `editor`, `admin` | CRUD statistik counter beranda |

### C. Tata Kelola & Aset
| Route | Komponen Livewire | Akses Role | Fungsi |
| :--- | :--- | :--- | :--- |
| `/admin/governance` | `GovernanceManager` | `editor`, `admin` | CRUD 4 tab `governance_items`: Renstra, SOP (gambar A4 + PDF), Laporan Keuangan (PDF), Kontribusi PNBP |
| `/admin/facilities` | `FacilityManager` | `editor`, `admin` | CRUD `facilities` beserta 4 poin fitur Lucide & kolase 4 foto |
| `/admin/executives` | `ExecutiveManager` | `editor`, `admin` | CRUD tim eksekutif (`/profil#jajaran-manajemen`) |
| `/admin/milestones` | `MilestoneManager` | `editor`, `admin` | CRUD timeline perjalanan (`/profil#timeline`) |
| `/admin/pages` | `PageManager` | `editor`, `admin` | CRUD halaman statis prose/legal dengan badge `Terikat Framework` / `Teks Bebas` (menjaga `content_sections`) |

### D. Interaksi & Sistem
| Route | Komponen Livewire | Akses Role | Fungsi |
| :--- | :--- | :--- | :--- |
| `/admin/messages` | `MessageInbox` | `editor`, `admin` | Kotak masuk pesan formulir kontak |
| `/admin/settings` | `SettingsManager` | `admin` saja | Pengaturan 21 key situs (termasuk upload logo PNG/JPG/WebP & PDF Compro) |
| `/admin/users` | `UserManager` | `admin` saja | CRUD akun CMS (`admin`/`editor`), reset password, aktif/nonaktif dengan proteksi akun sendiri |
