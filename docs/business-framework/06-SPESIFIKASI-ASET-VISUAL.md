# 06 — Spesifikasi Aset Visual dan Dokumen

Dokumen ini adalah inventaris terverifikasi seluruh **78 berkas SVG** di `public/images/` dan **1 berkas PDF** di `storage/app/public/documents/`, lengkap dengan dimensi asli (`viewBox`), rasio aspek, pemetaan slot UI, aturan upload CMS (`MediaStorageService.php`), serta standar mutu penggantian aset saat rebrand.

---

## Struktur Direktori Aset Aktual

```text
public/images/                             # 78 berkas SVG statis repositori
├── (root)                                 # 13 berkas (logo, hero, banner, focus, megamenu)
├── contact/                               # 1 berkas (location-map.svg)
├── facilities/                            # 17 berkas (hero + 4x4 kolase foto fasilitas)
├── governance/                            # 5 berkas (hero + 4 lembar pratinjau SOP A4)
├── news/                                  # 6 berkas (thumbnail berita news-1..6.svg)
├── partners/                              # 9 berkas (logo mitra partner-1..9.svg)
├── partnership/                           # 1 berkas (hero-partnership.svg)
├── profile/                               # 15 berkas (hero, 3 blok, 4 eksekutif, 6 nilai, quote banner)
├── seed/                                  # 3 berkas (salinan hero-1..3.svg untuk HeroSlideSeeder)
└── units/                                 # 8 berkas (4 ilustrasi entitas + 4 cover unit usaha)

storage/app/public/documents/              # 1 berkas PDF publik
└── rakama-company-profile.pdf             # 1.384 byte (placeholder white-label, modified 2026-12-24)
```

---

## Aturan Format & Batas Upload (`app/Services/MediaStorageService.php`)

| Kategori | Jalur Penyimpanan | Format Diizinkan | Batas Ukuran | Catatan Keamanan |
| :--- | :--- | :--- | :--- | :--- |
| **Upload Gambar CMS** (`/admin`) | `storage/app/public/<direktori>/` (diakses via `/storage/...`) | `JPG`, `JPEG`, `PNG`, `WebP` (`image/jpeg`, `image/png`, `image/webp`) | Maks **`2 MB`** (`2.048 KB` / `2.097.152 byte`) | **SVG ditolak** pada form upload CMS untuk mencegah risiko XSS. Nama berkas diubah menjadi UUID. |
| **Aset Vektor Statis** | `public/images/...` | `SVG` (dan raster opsional bila di-reference kode) | Disarankan `< 50 KB` per SVG | Hanya dikelola melalui repositori kode (AI Agent / developer). |
| **Upload Dokumen PDF** (`/admin/settings` & tautan dokumen) | `storage/app/public/documents/` | `PDF` (`application/pdf`) | Maks **`10 MB`** (`10.240 KB` / `10.485.760 byte`) | Nama berkas diubah menjadi UUID; symlink aktif lewat `php artisan storage:link`. |

---

## Aturan Mutu Penggantian Aset Visual

1. **Banner Foto Polos Tanpa Teks Tertanam**: Seluruh banner halaman dalam (`hero-profile`, `hero-governance`, `hero-facilities`, `hero-partnership`) serta banner penuh beranda (`banner-sustainability`, `banner-social`) dan slide hero (`seed/hero-1..3`) wajib berupa **foto atau ilustrasi bersih tanpa teks, logo besar, atau tombol yang ditanam di dalam gambar**. Seluruh teks dan tombol dirender sebagai HTML agar tajam dan ramah aksesibilitas.
2. **Lembar Pratinjau SOP A4 (`210:297`)**: Keempat gambar `governance/sop-a4-1..4.svg` wajib mempertahankan rasio portrait A4 (`630x891` atau kelipatannya `210:297`, `object-cover object-top` pada kartu dan `object-contain` pada modal zoom).
3. **Peta Lokasi Bersih (`contact/location-map.svg`)**: Digunakan sebagai fallback ketika `map_embed_url` kosong. Pastikan jalan, penanda titik, dan kontras netral agar kartu overlay alamat putih di bagian bawah kiri tetap mudah dibaca.
4. **Logo Mitra Kompatibel Grayscale**: Semua logo di `partners/` ditampilkan dengan efek `grayscale` (dan `opacity-75` pada marquee footer), lalu kembali berwarna saat hover. Hindari latar kotak gelap solid agar logo menyatu bersih di atas kartu putih.
5. **Foto Eksekutif (`object-top`)**: Gunakan potret dengan ruang kepala (*headroom*) yang cukup pada rasio portrait `4:5` (`600x760`), karena UI merender `object-cover object-top`.

---

## Inventaris Lengkap `public/images/` (78 Berkas)

### 1. Root `public/images/` (13 Berkas)

| Berkas | Dimensi Asli (`viewBox`) | Rasio | Slot UI / Pemakaian Aktual |
| :--- | :--- | :--- | :--- |
| `rakama-logo.svg` | `220 x 48` | `~4.58:1` | Header saat `scrolled` & baris copyright Footer (`brand_logo`) |
| `rakama-logo-white.svg` | `220 x 48` | `~4.58:1` | Header transparan di atas hero (`brand_logo_white`) |
| `hero-1.svg` | `1600 x 760` | `~2.11:1` | Cadangan root (identik hash SHA dengan `seed/hero-1.svg`) |
| `hero-2.svg` | `1600 x 760` | `~2.11:1` | Cadangan root (identik hash SHA dengan `seed/hero-2.svg`) |
| `hero-3.svg` | `1600 x 760` | `~2.11:1` | Cadangan root (identik hash SHA dengan `seed/hero-3.svg`) |
| `banner-sustainability.svg` | `960 x 540` | `16:9` | Beranda `/` Blok 3 (Banner Full-Width 1) |
| `banner-social.svg` | `960 x 540` | `16:9` | Beranda `/` Blok 5 (Banner Full-Width 2) |
| `banner-green.svg` | `960 x 540` | `16:9` | Beranda `/` Blok 7 (Banner Ilustrasi Bawah) |
| `focus-1.svg` | `640 x 400` | `16:10` | Beranda `/` Blok 4 Kartu Fokus 1 (`Tata Kelola Transparan`) |
| `focus-2.svg` | `640 x 400` | `16:10` | Beranda `/` Blok 4 Kartu Fokus 2 (`Dampak Sosial Berkelanjutan`) |
| `focus-3.svg` | `640 x 400` | `16:10` | Beranda `/` Blok 4 Kartu Fokus 3 (`Operasional Ramah Lingkungan`) |
| `megamenu-profile.svg` | `600 x 450` | `4:3` | Panel kanan Mega Menu `Profil` di `header.blade.php` |
| `megamenu-units.svg` | `600 x 450` | `4:3` | Panel kanan Mega Menu `Unit Usaha` & latar opacity `25%` Promo Card Beranda |

### 2. `public/images/seed/` (3 Berkas)

| Berkas | Dimensi Asli (`viewBox`) | Rasio | Slot UI / Pemakaian Aktual |
| :--- | :--- | :--- | :--- |
| `seed/hero-1.svg` | `1600 x 760` | `~2.11:1` | `HeroSlideSeeder` Slide 1; hero default `/sumber-daya-manusia`, `/kemitraan` (seeder awal), `/unit-usaha-berbadan-hukum` |
| `seed/hero-2.svg` | `1600 x 760` | `~2.11:1` | `HeroSlideSeeder` Slide 2; hero default `/accessibility`, `/unit-usaha-non-badan-hukum`, & page redirect governance |
| `seed/hero-3.svg` | `1600 x 760` | `~2.11:1` | `HeroSlideSeeder` Slide 3; hero default `/kolaborasi-sinergi`, `/kontribusi-pnbp` |

### 3. `public/images/profile/` (15 Berkas)

| Berkas | Dimensi Asli (`viewBox`) | Rasio | Slot UI / Pemakaian Aktual |
| :--- | :--- | :--- | :--- |
| `profile/hero-profile.svg` | `1600 x 400` | `4:1` | Banner gelap polos `h-[200px]` halaman `/profil` |
| `profile/block-kedudukan.svg` | `800 x 560` | `10:7` | `/profil#kedudukan` (blok alternating 1) |
| `profile/block-tupoksi.svg` | `800 x 560` | `10:7` | `/profil#tugas-pokok-dan-fungsi` (blok alternating 2) |
| `profile/block-ruang-lingkup.svg` | `800 x 560` | `10:7` | `/profil#ruang-lingkup` (blok alternating 3) |
| `profile/exec-1.svg` | `600 x 760` | `~4:5` | Eksekutif 1 (`Dr. Hendra Pratama`), avatar `director_quote`, & avatar kontak `/hubungi-kami` |
| `profile/exec-2.svg` | `600 x 760` | `~4:5` | Eksekutif 2 (`Rina Kusumawardhani`) & avatar kontak `/hubungi-kami` |
| `profile/exec-3.svg` | `600 x 760` | `~4:5` | Eksekutif 3 (`Budi Santoso`) |
| `profile/exec-4.svg` | `600 x 760` | `~4:5` | Eksekutif 4 (`Dr. Nadia Rahmawati`) |
| `profile/value-1.svg` .. `value-6.svg` | `800 x 520` | `~1.54:1` | Latar 6 kartu stacking `#nilai-organisasi` di `/profil` |
| `profile/quote-banner.svg` | `1400 x 560` | `5:2` | Latar banner kutipan pimpinan di `/profil` |

### 4. `public/images/governance/` (5 Berkas)

| Berkas | Dimensi Asli (`viewBox`) | Rasio | Slot UI / Pemakaian Aktual |
| :--- | :--- | :--- | :--- |
| `governance/hero-governance.svg` | `1600 x 420` | `~3.81:1` | Banner foto polos halaman `/tata-kelola` (`h-[240px] md:h-[300px]`) |
| `governance/sop-a4-1.svg` | `630 x 891` | `210:297` (A4) | Pratinjau `SOP-ADM-01` (`Layanan Administrasi & Persuratan`) |
| `governance/sop-a4-2.svg` | `630 x 891` | `210:297` (A4) | Pratinjau `SOP-KEU-02` (`Pengajuan Dana & Pelaporan SPJ`) |
| `governance/sop-a4-3.svg` | `630 x 891` | `210:297` (A4) | Pratinjau `SOP-PGD-03` (`Pengadaan Barang & Jasa`) |
| `governance/sop-a4-4.svg` | `630 x 891` | `210:297` (A4) | Pratinjau `SOP-LYN-04` (`Penanganan Pengaduan & Mitra`) |

### 5. `public/images/facilities/` (17 Berkas)

| Berkas | Dimensi Asli (`viewBox`) | Rasio | Slot UI / Pemakaian Aktual |
| :--- | :--- | :--- | :--- |
| `facilities/hero-facilities.svg` | `1600 x 420` | `~3.81:1` | Banner foto polos `/sumber-daya-sarana-prasarana` (`h-[240px] md:h-[300px]`) |
| `facilities/fac-{1..4}-1.svg`, `fac-{1..4}-4.svg` (8 berkas) | `600 x 760` | `~4:5` (portrait) | Slot tinggi pada kolase staggered 4 foto (`h-[280px] sm:h-[340px] md:h-[380px]`) |
| `facilities/fac-{1..4}-2.svg`, `fac-{1..4}-3.svg` (8 berkas) | `600 x 500` | `6:5` (landscape pendek) | Slot pendek pada kolase staggered 4 foto (`h-[200px] sm:h-[220px] md:h-[250px]`) |

### 6. `public/images/partnership/` (1 Berkas) & `public/images/contact/` (1 Berkas)

| Berkas | Dimensi Asli (`viewBox`) | Rasio | Slot UI / Pemakaian Aktual |
| :--- | :--- | :--- | :--- |
| `partnership/hero-partnership.svg` | `1600 x 420` | `~3.81:1` | Banner foto polos halaman `/kemitraan` (`h-[240px] md:h-[300px]`) |
| `contact/location-map.svg` | `1600 x 440` | `~3.64:1` | Fallback peta lokasi `/hubungi-kami` saat `map_embed_url` kosong |

### 7. `public/images/news/` (6 Berkas)

| Berkas | Dimensi Asli (`viewBox`) | Rasio | Slot UI / Pemakaian Aktual |
| :--- | :--- | :--- | :--- |
| `news/news-1.svg` .. `news-6.svg` | `800 x 450` | `16:9` | Gambar unggulan artikel `PostSeeder.php` & fallback kartu berita di carousel `/` |

### 8. `public/images/partners/` (9 Berkas)

| Berkas | Dimensi Asli (`viewBox`) | Rasio | Slot UI / Pemakaian Aktual |
| :--- | :--- | :--- | :--- |
| `partners/partner-1.svg` .. `partner-9.svg` | `220 x 68` | `~3.24:1` | Marquee horizontal Footer & grid ekosistem mitra di `/kemitraan` (`PartnerSeeder.php`) |

### 9. `public/images/units/` (8 Berkas)

| Berkas | Dimensi Asli (`viewBox`) | Rasio | Slot UI / Pemakaian Aktual |
| :--- | :--- | :--- | :--- |
| `units/entity-commercial.svg` | `800 x 700` | `8:7` | Ilustrasi entitas komersial |
| `units/entity-foundation.svg` | `800 x 700` | `8:7` | Ilustrasi entitas yayasan |
| `units/entity-non-legal.svg` | `800 x 700` | `8:7` | Ilustrasi entitas non-badan hukum |
| `units/entity-special-unit.svg` | `800 x 800` | `1:1` | Ilustrasi unit kerja khusus |
| `units/unit-cover-1.svg` .. `unit-cover-4.svg` | `800 x 500` | `16:10` | Cover unit usaha `BusinessUnitSeeder.php` |

---

## Dokumen PDF (`storage/app/public/documents/`)

| Berkas | Ukuran Aktual | Status Saat Ini | Referensi Pemakaian |
| :--- | :--- | :--- | :--- |
| `rakama-company-profile.pdf` | `1.384 byte` | Placeholder white-label minimal (wajib diganti PDF resmi saat produksi) | `SiteSettingSeeder.php` (`compro_pdf_url`), Header mega menu & mobile drawer, Promo card `/`, Footer kolom 5, serta seluruh tautan placeholder PDF SOP dan Laporan Keuangan di `GovernanceStructureSeeder.php` |

Saat rebrand produksi, pisahkan file PDF untuk:
1. Company Profile resmi (diupload via `/admin/settings` -> `compro_pdf_url`).
2. 4 berkas PDF SOP internal (`SOP-ADM-01`, `SOP-KEU-02`, `SOP-PGD-03`, `SOP-LYN-04`).
3. Berkas PDF Laporan Keuangan tahunan (`2023`, `2024`, `2025`, `SM I 2026`).
