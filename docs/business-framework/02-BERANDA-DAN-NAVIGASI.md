# 02 — Beranda dan Navigasi Global

Dokumen ini memetakan seluruh struktur dan nilai bawaan pada **Topbar & Header Global**, **Halaman Beranda (`/`)**, dan **Footer Global**.

- **Berkas Utama**:
  - `resources/views/components/public/header.blade.php`
  - `resources/views/pages/home.blade.php`
  - `resources/views/components/public/fullwidth-banner.blade.php`
  - `resources/views/components/public/footer.blade.php`
  - `app/Http/Controllers/Public/HomeController.php`
  - `database/seeders/HeroSlideSeeder.php`
  - `database/seeders/MetricSeeder.php`
  - `database/seeders/PartnerSeeder.php`
  - `lang/id/site.php` dan `lang/en/site.php`

---

## 1. Topbar & Header Smart-Sticky Global

### Perilaku Tata Letak & Scroll
- **Posisi Awal (`scrollY <= 40`)**: Full-width (`max-w-full px-4 md:px-8`), latar transparan di desktop dengan border bawah `white/20` (logo putih `brand_logo_white`), sedangkan di mobile topbar berwarna putih (`#FFFFFF`) dengan teks gelap (`#18181B`).
- **Saat Di-scroll (`scrollY > 40`)**: Berubah ke lebar terpusat `max-w-[1140px] px-4 md:px-6`, permukaan glassmorphism putih (`.topbar-scroll` dan `.site-header.is-scroll`), dan beralih ke logo gelap `brand_logo`.
- **Smart Hide Topbar**: Scroll turun menyembunyikan topbar (`-translate-y-full opacity-0`), scroll naik menampilkannya kembali. Sinkron dengan kelas CSS `:root.topbar-visible` yang menggeser `--sticky-top`.
- **Ukuran Bar**: Topbar desktop `41px` / mobile `46px`; Main nav desktop `76px` / mobile `59px`.
- **Aturan Bersih Topbar**: **Tidak ada** tombol pencarian (`search`) dan **tidak ada** pengalih bahasa (`ID | EN`) di topbar atau navbar. Keduanya ditempatkan secara ringkas di legal bar Footer.

### Slot Konten Topbar

| Posisi | Elemen | Sumber Nilai | Catatan |
| :--- | :--- | :--- | :--- |
| Kiri | Lokasi | `SiteSetting`: `contact_location` | Tampil mulai `md:` |
| Kiri | Telepon | `SiteSetting`: `contact_phone` | Tautan `tel:` |
| Kanan | Ikon Media Sosial | `social_instagram`, `contact_whatsapp`, `social_youtube`, `social_linkedin` | Tampil mulai `md:`; otomatis disembunyikan jika kosong |
| Kanan | Tautan Survei | `survey_url` + `__('site.footer.satisfaction_survey')` | ID: `Survei Kepuasan` / EN: `Satisfaction Survey` |

### Struktur Menu Utama (Pill Container Desktop & Drawer Mobile)

Semua tautan induk **dapat diklik langsung** (tidak hanya membuka dropdown):

| # | Label ID / EN | Rute Induk | Tipe Menu | Sub-item & Aset Mega Menu |
| :--- | :--- | :--- | :--- | :--- |
| 1 | `Profil` / `Profile` | `/profil` | Mega menu 2 kolom (`600px`) | 8 anchor `/profil`: `#kedudukan`, `#tugas-pokok-dan-fungsi`, `#ruang-lingkup`, `#peran-dan-nilai-dasar`, `#jajaran-manajemen`, `#timeline`, `#visi-misi`, `#nilai-organisasi` + tautan `/sumber-daya-manusia`. Panel kanan: `/images/megamenu-profile.svg`, judul `Tentang RAKAMA` / `About RAKAMA`, CTA `Download COMPRO` (jika `compro_pdf_url` ada) atau `Lihat Selengkapnya` / `Learn More`. |
| 2 | `Unit Usaha` / `Business Units` | `/unit-usaha` | Mega menu 2 kolom (`600px`) | `Semua Unit Usaha` (`/unit-usaha`), `Badan Hukum` (`/unit-usaha-berbadan-hukum`), `Non-Badan Hukum` (`/unit-usaha-non-badan-hukum`). Panel kanan: `/images/megamenu-units.svg`, judul `Sumber Daya Sarana & Prasarana` / `Facilities & Infrastructure Resources`, tautan `/sumber-daya-sarana-prasarana`. |
| 3 | `Tata Kelola & Laporan` / `Governance & Reports` | `/tata-kelola` | Dropdown 1 kolom (`260px`) | `#rencana-strategis`, `#sop` (`SOP`), `#laporan-keuangan`, `#kontribusi-pnbp`. |
| 4 | `Berita` / `News` | `/blog` | Tautan langsung | Inline di `header.blade.php` |
| 5 | `Kemitraan` / `Partnership` | `/kemitraan` | Tautan langsung | `__('site.nav.partnership')` |
| 6 | `Kontak` / `Contact` | `/hubungi-kami` | Tautan langsung | Inline di `header.blade.php` |

Drawer mobile juga menambahkan tombol penuh `Download COMPRO (PDF)` di bagian bawah apabila `compro_pdf_url` tidak kosong.

---

## 2. Blok 1 — Hero Slider Full-Viewport (`100vh`)

- **Spesifikasi Visual**: `h-screen min-h-[620px]`, latar `#050E1A`, overlay gradien `from-[#050E1A]/75 via-[#0D1C2F]/45 to-black/20`.
- **Interaksi**: Transisi geser horizontal (`translate3d`), autoplay interval **`3500ms`**, pause saat hover/drag, drag/swipe ambang `50px`, hormati `prefers-reduced-motion` dan `.a11y-reduce-motion`.
- **Aturan Tampilan Bersih**: **Tanpa** indikator titik (dots), **tanpa** tombol panah kiri/kanan, dan **tanpa** badge eyebrow di atas judul.
- **Sumber Data**: Tabel `hero_slides` (CMS `/admin/hero-slides`, seeder `HeroSlideSeeder.php`).
- **Validasi CMS (`HeroSlideForm.php`)**: `title` maks `180`, `subtitle` maks `1000`, `cta_label` maks `80`, `cta_url` maks `255` (URL aman), gambar JPG/PNG/WebP maks `2048 KB`.
- **Catatan A11y**: Slide pertama menggunakan `<h1>` dan `fetchpriority="high"`; slide berikutnya menggunakan `<h2>` dan `loading="lazy"`.

### 3 Slide Baseline (`HeroSlideSeeder.php`)

| Urutan | Gambar | Judul (ID / EN) | Subjudul (ID / EN) | CTA (ID / EN) & URL |
| :--- | :--- | :--- | :--- | :--- |
| 1 | `/images/seed/hero-1.svg` | ID: `Mengelola Usaha Strategis dengan Tata Kelola Profesional`<br>EN: `Managing Strategic Enterprises with Professional Governance` | ID: `RAKAMA mengintegrasikan portofolio unit usaha lintas sektor guna memperkuat kemandirian institusi dan menghadirkan layanan publik berkualitas.`<br>EN: `RAKAMA integrates a multi-sector portfolio of business units to strengthen institutional resilience and deliver high-quality public services.` | ID: `Jelajahi Unit Usaha`<br>EN: `Explore Business Units`<br>URL: `/unit-usaha` |
| 2 | `/images/seed/hero-2.svg` | ID: `Transparansi, Akuntabilitas, dan Nilai Tambah Berkelanjutan`<br>EN: `Transparency, Accountability, and Sustainable Value` | ID: `Standar operasional terpadu dan pelaporan keuangan berkala memastikan setiap lini usaha berjalan bersih, terukur, dan patuh regulasi.`<br>EN: `Unified operating procedures and regular financial reporting ensure every business line operates cleanly, measurably, and in full compliance.` | ID: `Pelajari Profil Kami`<br>EN: `Learn About Us`<br>URL: `/profil` |
| 3 | `/images/seed/hero-3.svg` | ID: `Kolaborasi Ekosistem untuk Masa Depan Berkelanjutan`<br>EN: `Ecosystem Collaboration for a Sustainable Future` | ID: `Membuka kemitraan strategis dengan industri, komunitas, dan pemangku kepentingan untuk memperluas dampak sosial dan inovasi layanan.`<br>EN: `Opening strategic partnerships with industry, communities, and stakeholders to expand social impact and service innovation.` | ID: `Ajukan Kemitraan`<br>EN: `Start a Partnership`<br>URL: `/hubungi-kami` |

---

## 3. Blok 2 — Berita Terkini (3-Card Stacked Drag Carousel)

- **Layout**: Grid 12 kolom (`lg:col-span-3` panel judul kiri, `lg:col-span-9` carousel interaktif kanan).
- **Mekanisme Carousel**: Menampilkan `3` kartu di desktop (`>=1024px`), `2` di tablet (`>=768px`), `1` di mobile. Mendukung drag/pointer circular stacking, tombol keyboard kiri/kanan, dan tinggi panggung otomatis (`ResizeObserver`).
- **Kueri Controller (`HomeController.php`)**: `Post::query()->published()->with('category')->recent()->limit(10)->get()`. Di `home.blade.php` hasil diurutkan ulang berdasarkan panjang judul (`mb_strlen`) menurun.
- **Elemen per Kartu**: Gambar (`h-[200px]`, fallback `/images/news/news-1.svg`), badge kategori (link ke `/category/{slug}`), judul `<h3>` (link ke `/blog/{slug}`), tanggal publikasi (`d M Y`).

| Slot | Kunci Bahasa / Sumber | Nilai Baseline ID | Nilai Baseline EN |
| :--- | :--- | :--- | :--- |
| Badge | Inline `home.blade.php:197` | `Berita Terkini` | `Daily News` |
| Judul | `site.home.latest_news_title` | `Berita & Publikasi Terbaru` | `Latest News & Publications` |
| Deskripsi | `site.home.latest_news_subtitle` | `Informasi terkini, laporan kegiatan, dan pengumuman resmi RAKAMA.` | `Recent updates, activity reports, and official announcements from RAKAMA.` |
| Tombol CTA | `site.home.view_all_news` | `Lihat Semua Berita` (`/blog`) | `View All News` (`/blog`) |

---

## 4. Blok 3 & Blok 5 — Full-Width Banner 1 & Banner 2

Menggunakan komponen `<x-public.fullwidth-banner>` (`min-h-[440px] md:min-h-[500px]`, overlay `bg-black/40` yang menggelap menjadi `bg-black/60` saat hover, scale gambar `1.05`). Saat ini seluruh teks banner masih **inline di `home.blade.php`**.

| Blok | Gambar | Judul (ID / EN) | Subjudul (ID / EN) | CTA (ID / EN) & URL |
| :--- | :--- | :--- | :--- | :--- |
| **Blok 3 (Banner 1)** | `/images/banner-sustainability.svg` | ID: `Pengelolaan Usaha Profesional Lintas Sektor Strategis`<br>EN: `Professional Management Across Strategic Sectors` | ID: `Mulai dari perhotelan, kesehatan, ritel, hingga unit kerja khusus, setiap unit beroperasi dengan standar mutu dan kepatuhan terpadu.`<br>EN: `From hospitality and healthcare to retail and special services, every unit operates under unified quality and compliance standards.` | `site.home.view_all_units`: `Lihat Semua Unit Usaha` / `View All Business Units` -> `/unit-usaha` |
| **Blok 5 (Banner 2)** | `/images/banner-social.svg` | ID: `Membangun Kolaborasi Inklusif di Seluruh Ekosistem`<br>EN: `Building Inclusive Collaboration Across Our Ecosystem` | ID: `Kami menghubungkan unit internal, pemasok lokal, dan mitra industri strategis untuk memperluas nilai sosial dan ekonomi bersama.`<br>EN: `We connect internal units, local suppliers, and strategic industry partners to amplify shared social and economic value.` | `site.nav.collaboration`: `Kolaborasi & Sinergi` / `Collaboration & Synergy` -> `/kolaborasi-sinergi` |

---

## 5. Blok 4 — Bidang Fokus (3 Kartu Foto) & 4 Animated Counters

### Pengantar Seksi (`bg-[#FAFAFA]`)

| Slot | Kunci Bahasa / Sumber | Nilai Baseline ID | Nilai Baseline EN |
| :--- | :--- | :--- | :--- |
| Eyebrow | Inline `home.blade.php:492` | `Bidang Fokus` | `Focus Areas` |
| Judul | `site.home.metrics_title` | `Kinerja & Dampak Institusi` | `Institutional Performance & Impact` |
| Subjudul (bawah kartu) | `site.home.metrics_subtitle` | `Indikator pengelolaan aset, kontribusi layanan, dan pertumbuhan ekosistem usaha secara terukur.` | `Measurable indicators of asset stewardship, service contribution, and enterprise ecosystem growth.` |

### 3 Kartu Fokus (`aspect-[16/10]`, hanya gambar + judul + ikon chevron)

Catatan faktual: Kartu fokus saat ini **tidak memiliki slot paragraf deskripsi**.

| # | Gambar | Kunci Judul | Judul ID | Judul EN | Tujuan Tautan |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | `/images/focus-1.svg` | `site.home.sustainability_pillars.governance` | `Tata Kelola Transparan` | `Transparent Governance` | `/profil` (`pages.profile`) |
| 2 | `/images/focus-2.svg` | `site.home.sustainability_pillars.social` | `Dampak Sosial Berkelanjutan` | `Sustainable Social Impact` | `/unit-usaha` (`units.index`) |
| 3 | `/images/focus-3.svg` | `site.home.sustainability_pillars.green` | `Operasional Ramah Lingkungan` | `Eco-Conscious Operations` | `/standar-operasional-prosedur` (301 -> `/tata-kelola#sop`) |

### 4 Borderless Animated Counters (`MetricSeeder.php`)

- **Kueri**: `Metric::query()->active()->ordered()->limit(4)->get()`.
- **Perilaku**: Animasi hitungan ease-out `1200ms` saat masuk viewport (`IntersectionObserver`, threshold `0.25`); langsung tampil statis jika `reduced-motion` aktif.
- **Validasi CMS (`MetricForm.php`, tab `metrics` di `/admin/settings`)**: `value_text` maks `40`, `prefix` maks `20`, `suffix` maks `20`, `label_id` / `label_en` maks `120`.

| Urutan | `value_text` | `numeric_target` | `prefix` | `suffix` | Label ID | Label EN |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | `15+` | `15` | `""` | `+` | `Unit Usaha & Layanan Aktif` | `Active Business & Service Units` |
| 2 | `100%` | `100` | `""` | `%` | `Kepatuhan Tata Kelola & SOP` | `Governance & SOP Compliance` |
| 3 | `Rp40 M+` | `40` | `Rp` | ` M+` | `Target Kontribusi Tahunan` | `Annual Contribution Target` |
| 4 | `98%` | `98` | `""` | `%` | `Indeks Kepuasan Layanan` | `Service Satisfaction Index` |

---

## 6. Blok 6 — Komitmen 5 Bintang + Promo Card

Layout 2 kolom (`lg:col-span-6` kiri + `lg:col-span-6` kanan) pada latar putih.

### Kolom Kiri
| Slot | Sumber | Nilai Baseline ID | Nilai Baseline EN |
| :--- | :--- | :--- | :--- |
| Rating Visual | 5 ikon `star` (`#FFC220`) | `Komitmen Standar Mutu` (inline `home.blade.php:631`) | `Commitment to Excellence` |
| Judul | `site.home.sustainability_title` | `Komitmen Keberlanjutan` | `Sustainability Commitment` |
| Deskripsi | `site.home.sustainability_subtitle` | `Menyelaraskan pertumbuhan ekonomi dengan tanggung jawab sosial, efisiensi energi, dan tata kelola bersih.` | `Aligning economic resilience with social responsibility, energy efficiency, and clean governance.` |
| Tombol | `site.nav.partnership` | `Kemitraan` -> `/kemitraan` | `Partnership` -> `/kemitraan` |

### Kolom Kanan (Promo Card Navy `#0D1C2F`, `min-h-[350px]`, latar dekoratif `/images/megamenu-units.svg` opacity `25%`)
| Slot | Sumber | Nilai Baseline ID | Nilai Baseline EN |
| :--- | :--- | :--- | :--- |
| Badge | Inline `home.blade.php:667` (`bg-[#4ADE80] text-[#18181B]`) | `Kemitraan Terbuka` | `Open Collaboration` |
| Judul | `site.home.cta_title` | `Mari Berkolaborasi Bersama RAKAMA` | `Partner With RAKAMA` |
| Deskripsi | `site.home.cta_subtitle` | `Sampaikan gagasan kemitraan, kebutuhan layanan, atau pertanyaan operasional Anda kepada tim kami.` | `Share your partnership proposals, service requests, or operational inquiries with our team.` |
| Tombol Utama | `site.home.cta_button` (`bg-[#FFC220] text-[#18181B]`) | `Hubungi Tim Kami` -> `/hubungi-kami` | `Contact Our Team` -> `/hubungi-kami` |
| Tombol Sekunder | `compro_pdf_url` (tampil jika terisi) | `PDF` (buka tab baru) | `PDF` (buka tab baru) |

---

## 7. Blok 7 — Banner Ilustrasi Bawah

| Properti | Nilai |
| :--- | :--- |
| Berkas Gambar | `/images/banner-green.svg` |
| Tinggi Kontainer | `h-[220px] md:h-[320px] lg:h-[380px]`, `object-cover` |
| Alt Text ID | `Ilustrasi ekosistem berkelanjutan RAKAMA` |
| Alt Text EN | `RAKAMA sustainable ecosystem illustration` |

---

## 8. Footer Global (`resources/views/components/public/footer.blade.php`)

### Strip 1 — Horizontal Partner Marquee
- **Judul Samping**: `site.home.partners_title` — ID: `Jaringan Mitra & Ekosistem` / EN: `Partner & Ecosystem Network`.
- **Sumber Data**: Tabel `partners` (`PartnerSeeder.php`, 9 mitra baseline aktif: `Arka Stay Hospitality`, `Nusantara Medical Center`, `Karya Prima Konsultan`, `Sentra Niaga Retail`, `Bina Talenta Academy`, `Lestari Energi Solusi`, `Puri Konvensi Hall`, `Citra Kuliner Nusantara`, `Mitra Digital Sistem`).
- **Tampilan**: Diduplikasi 2 kali untuk loop mulus `.animate-marquee-x` (`50s linear infinite`), `h-10`, efek `opacity-75 grayscale` -> penuh warna saat hover.

### Strip 2 — Direktori 5 Kolom

| Kolom | Judul (ID / EN) | Tautan |
| :--- | :--- | :--- |
| 1 | `Tentang` / `About` | Profil (`/profil`), Visi & Misi (`/profil#visi-misi`), Tugas Pokok & Fungsi (`/profil#tugas-pokok-dan-fungsi`), Nilai Organisasi (`/profil#nilai-organisasi`), SDM (`/sumber-daya-manusia`) |
| 2 | `Unit Usaha` / `Business Units` | Semua Unit Usaha (`/unit-usaha`), Berbadan Hukum (`/unit-usaha-berbadan-hukum`), Non-Badan Hukum (`/unit-usaha-non-badan-hukum`), Sarana & Prasarana (`/sumber-daya-sarana-prasarana`) |
| 3 | `Kinerja & Keuangan` / `Performance & Finance` | Rencana Strategis (`/tata-kelola#rencana-strategis`), SOP (`/tata-kelola#sop`), Laporan Keuangan (`/tata-kelola#laporan-keuangan`), Kontribusi PNBP (`/tata-kelola#kontribusi-pnbp`) |
| 4 | `Kemitraan & Berita` / `Partnership & News` | Kolaborasi & Sinergi (`/kolaborasi-sinergi`), Kemitraan (`/kemitraan`), Berita & Artikel (`/blog`), Pencarian (`/search`), Peta Situs (`/sitemap.xml`) |
| 5 | `Informasi & Layanan` / `Information & Services` | Hubungi Kami (`/hubungi-kami`), Company Profile PDF (`compro_pdf_url`), Survei Kepuasan (`survey_url`), Telepon (`contact_phone`), Surel (`contact_email`) |

### Strip 3 — Legal Bar (`.legal-bar-surface`, `rounded-[15px]`)
- **Sisi Kiri** (label statis saat ini): `Terms of Use` (`/terms-of-use`), `Accessibility` (`/accessibility`), `Privacy & Cookies Notice` (`/privacy-policy`).
- **Sisi Kanan**: `Report a Vulnerability` (`mailto:{contact_security_email}?subject=Vulnerability%20Report`), tautan `Pencarian` / `Search` (`/search`), serta pill switcher bahasa ringkas `ID | EN` (`/locale/id`, `/locale/en`).

### Strip 4 — Copyright, Alamat, Logo & Disclaimer
- Kiri: `footer_copyright` dan `contact_address`.
- Kanan: Logo `brand_logo` (`h-6 w-auto`).
- Bawah: `footer_disclaimer` (tampil jika tidak kosong).

---

## Catatan Parity Kode (`HomeController` vs Tampilan)

`HomeController.php` saat ini juga mengirim variabel `$featuredUnits` (limit `6` unit unggulan), namun `pages/home.blade.php` **tidak merender blok Unit Usaha Unggulan** secara terpisah. Kunci bahasa `site.home.featured_units_title` dan `site.home.featured_units_subtitle` masih tersedia di `lang/{id,en}/site.php` apabila di masa depan ingin diaktifkan.
