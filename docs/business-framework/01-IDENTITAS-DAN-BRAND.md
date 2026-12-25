# 01 — Identitas dan Brand

Dokumen ini memetakan seluruh **21 key** pada `database/seeders/SiteSettingSeeder.php` (disimpan di tabel `site_settings` dan dikelola lewat `SiteSettingsService`) serta seluruh token desain visual pada `resources/css/app.css`.

- **Sumber Database**: Tabel `site_settings` (kolom: `group`, `key`, `value_id`, `value_en`, `type`).
- **Sumber Seeder**: `database/seeders/SiteSettingSeeder.php`.
- **Antarmuka CMS**: `/admin/settings` tab `general` (`app/Livewire/Admin/SettingsManager.php`, hanya role `admin` via Gate `manage-settings`).
- **Catatan Penting**: Key `brand_logo` dan `brand_logo_white` kini memiliki opsi unggah gambar `JPG/PNG/WebP` (maks 2 MB) di `/admin/settings`, sedangkan master logo vektor `SVG` tetap dikelola melalui Jalur B di `public/images/rakama-logo*.svg`.

---

## Inventaris Lengkap 21 Key `SiteSettingSeeder`

### Grup 1: `brand` (5 Key)

| Key | Tipe | Maks Karakter (`SettingsManager`) | Nilai Baseline ID | Nilai Baseline EN | Dirender di |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `brand_name` | `text` | `120` (wajib) | `RAKAMA` | `RAKAMA` | `layouts/app.blade.php` (`<title>`, OG `site_name`, JSON-LD `Organization.name`), `header.blade.php` (alt logo), `footer.blade.php` (alt logo), `home.blade.php` (aria-label hero), `contact.blade.php` (heading utama), `profile.blade.php` (modal direksi), `layouts/admin.blade.php` (sidebar header) |
| `brand_tagline` | `text` | `200` | `Badan Pengelola Usaha Terpadu` | `Integrated Enterprise Management Agency` | `layouts/app.blade.php` (fallback `<title>` & meta description), `contact.blade.php` (heading utama), `profile.blade.php` (modal direksi) |
| `brand_description` | `textarea` | `1000` | `RAKAMA mengelola portofolio unit usaha strategis secara profesional, transparan, dan berkelanjutan guna memperkuat kemandirian institusi serta mutu layanan publik.` | `RAKAMA manages a portfolio of strategic business units with professionalism, transparency, and sustainability to strengthen institutional resilience and public service quality.` | `layouts/app.blade.php` (fallback meta description & OG description, dibatasi 160 karakter), `home.blade.php` (fallback jika hero slide kosong) |
| `brand_logo` | `text` / upload | JPG/PNG/WebP maks 2 MB (atau seeder SVG) | `/images/rakama-logo.svg` | `/images/rakama-logo.svg` | `header.blade.php` (saat `scrolled`), `footer.blade.php` (baris copyright) |
| `brand_logo_white` | `text` / upload | JPG/PNG/WebP maks 2 MB (atau seeder SVG) | `/images/rakama-logo-white.svg` | `/images/rakama-logo-white.svg` | `header.blade.php` (saat di puncak / transparan) |

### Grup 2: `contact` (7 Key)

| Key | Tipe | Maks Karakter (`SettingsManager`) | Nilai Baseline ID | Nilai Baseline EN | Dirender di |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `contact_location` | `text` | `160` | `Kota Malang, Jawa Timur` | `Malang City, East Java` | `header.blade.php` (topbar kiri, tampil mulai breakpoint `md`) |
| `contact_address` | `textarea` | `500` | `Gedung Layanan Terpadu Lt. 3, Jl. Nusantara Raya No. 10, Lowokwaru, Kota Malang, Jawa Timur 65141, Indonesia` | `Integrated Service Building, 3rd Floor, Jl. Nusantara Raya No. 10, Lowokwaru, Malang City, East Java 65141, Indonesia` | `footer.blade.php` (baris copyright), `contact.blade.php` (kartu overlay peta fallback, query Google Maps link, kolom "Kantor Kami") |
| `contact_phone` | `text` | `50` | `(+62) 800-0000-0000` | `(+62) 800-0000-0000` | `header.blade.php` (topbar kiri), `footer.blade.php` (kolom 5), `contact.blade.php` (pill kontak utama), `layouts/app.blade.php` (JSON-LD `telephone`) |
| `contact_whatsapp` | `text` | `30` | `6280000000000` | `6280000000000` | `header.blade.php` (ikon WA topbar kanan, diubah ke `https://wa.me/{digits}`), `contact.blade.php` (tombol pill "Hubungi via WhatsApp") |
| `contact_email` | `email` | `191` (format email) | `info@rakama.local` | `info@rakama.local` | `footer.blade.php` (kolom 5), `contact.blade.php` (pill kontak utama & kolom "Kantor Kami"), `layouts/app.blade.php` (JSON-LD `email`) |
| `contact_security_email` | `email` | `191` (format email) | `security@rakama.local` | `security@rakama.local` | `footer.blade.php` (tautan "Report a Vulnerability" pada legal bar) |
| `contact_hours` | `text` | `160` | `Senin - Jumat, 08:00 - 16:00 WIB` | `Monday - Friday, 08:00 - 16:00 WIB` | `contact.blade.php` (kolom "Kantor Kami") |

### Grup 3: `social` (3 Key)

| Key | Tipe | Maks Karakter (`SettingsManager`) | Nilai Baseline ID | Nilai Baseline EN | Dirender di |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `social_instagram` | `url` | `255` (URL `http/https` aman) | `https://instagram.com/rakama.official` | `https://instagram.com/rakama.official` | `header.blade.php` (topbar kanan desktop), `contact.blade.php` ("Ikuti Kami") |
| `social_youtube` | `url` | `255` (URL `http/https` aman) | `https://youtube.com/@rakamaofficial` | `https://youtube.com/@rakamaofficial` | `header.blade.php` (topbar kanan desktop), `contact.blade.php` ("Ikuti Kami") |
| `social_linkedin` | `url` | `255` (URL `http/https` aman) | `https://linkedin.com/company/rakama-official` | `https://linkedin.com/company/rakama-official` | `header.blade.php` (topbar kanan desktop), `contact.blade.php` ("Ikuti Kami") |

### Grup 4: `map` (2 Key)

| Key | Tipe | Maks Karakter (`SettingsManager`) | Nilai Baseline ID | Nilai Baseline EN | Dirender di |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `map_embed_url` | `embed` | `500` (URL `http/https` aman; view mewajibkan `https://`) | `""` (kosong — memicu fallback SVG) | `""` (kosong) | `contact.blade.php` (`<iframe>` jika terisi `https://`, atau fallback `/images/contact/location-map.svg`) |
| `map_coordinates` | `text` | `80` | `-7.9526, 112.6139` | `-7.9526, 112.6139` | Disimpan & diedit di `/admin/settings` (belum dirender langsung di Blade publik; disiapkan untuk metadata/integrasi peta) |

### Grup 5: `documents` (2 Key)

| Key | Tipe | Maks Karakter / Validasi | Nilai Baseline ID | Nilai Baseline EN | Dirender di |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `compro_pdf_url` | `file` | Upload PDF `mimes:pdf`, maks `10240 KB` (`10 MB`) via `MediaStorageService` | `/storage/documents/rakama-company-profile.pdf` | `/storage/documents/rakama-company-profile.pdf` | `header.blade.php` (mega menu Profil "Download COMPRO" & tombol drawer mobile), `home.blade.php` (tombol "PDF" pada promo card), `footer.blade.php` (kolom 5 "Company Profile (PDF)") |
| `survey_url` | `url` | `255` (URL relatif atau `http/https` aman) | `/hubungi-kami` | `/hubungi-kami` | `header.blade.php` (topbar kanan "Survei Kepuasan"), `footer.blade.php` (kolom 5 "Survei Kepuasan") |

### Grup 6: `footer` (2 Key)

| Key | Tipe | Maks Karakter (`SettingsManager`) | Nilai Baseline ID | Nilai Baseline EN | Dirender di |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `footer_copyright` | `text` | `255` | `2026 RAKAMA - Badan Pengelola Usaha Terpadu. Seluruh hak cipta dilindungi.` | `2026 RAKAMA - Integrated Enterprise Management Agency. All rights reserved.` | `footer.blade.php` (baris copyright di bawah legal bar) |
| `footer_disclaimer` | `textarea` | `600` | `Data dan publikasi pada portal ini bersifat demonstratif netral (white-label) dan dapat dikelola penuh melalui panel CMS admin.` | `Data and publications on this portal are neutral white-label samples and can be managed directly through the admin CMS panel.` | `footer.blade.php` (paragraf paling bawah) |

Total: `5 + 7 + 3 + 2 + 2 + 2 = 21` key.

---

## Token Desain CSS (`resources/css/app.css`)

### Palet Warna Inti & Permukaan

| Token CSS | Hex / Nilai | Fungsi Utama |
| :--- | :--- | :--- |
| `--color-bg` | `#FFFFFF` | Latar belakang utama halaman |
| `--color-surface-50` / `--color-gray-50` | `#FAFAFA` | Permukaan seksi alternatif |
| `--color-surface-100` / `--color-gray-100` | `#F4F4F5` | Latar kartu netral, input form, dan workspace admin |
| `--color-hero-dark` | `#050E1A` | Latar hero penuh & header spacer halaman dalam |
| `--color-primary` | `#212529` | Tombol aksi primer gelap |
| `--color-primary-hover` | `#181B1E` | State hover tombol primer |
| `--color-primary-focus` | `#0A0C0D` | State focus tombol primer |
| `--color-primary-text` | `#EFF1F3` | Teks di atas tombol primer |
| `--color-secondary` | `#0D1C2F` | Navy brand (banner, sidebar admin, CTA box, pill aktif bahasa) |
| `--color-secondary-hover` | `#09121F` | State hover navy |
| `--color-secondary-focus` | `#020407` | State focus navy |
| `--color-secondary-text` | `#DEE9F6` | Teks terang di atas permukaan navy |
| `--color-navy` / `--color-surface-navy` | `#102136` | Hover item navigasi sidebar admin |
| `--color-heading` | `#18181B` | Warna heading utama & teks kuat |
| `--color-heading-hc` | `#000000` | Warna heading pada mode kontras tinggi |
| `--color-body` | `#52525B` | Warna teks paragraf standar |
| `--color-border` / `--color-gray-200` | `#E4E4E7` | Garis pemisah & border kartu standar |
| `--color-border-strong` / `--color-gray-300` | `#D4D4D8` | Garis penghubung timeline & pemisah vertikal |
| `--color-footer-divider` | `#E9ECEF` | Border atas footer & pembatas marquee mitra |

### Skala Grayscale & Permukaan Tambahan

| Token CSS | Hex | Catatan |
| :--- | :--- | :--- |
| `--color-gray-400` | `#A1A1AA` | Ikon chevron breadcrumb & aksen dekoratif |
| `--color-gray-500` | `#71717A` | Eyebrow, caption, metadata, placeholder input |
| `--color-gray-600` | `#52525B` | Teks isi |
| `--color-gray-700` | `#3F3F46` | Label input, teks list sekunder |
| `--color-gray-800` | `#27272A` | Teks paragraf modal direksi |
| `--color-gray-900` | `#18181B` | Teks heading & teks di atas aksen terang |
| `--color-gray-950` | `#09090B` | Hover tombol hitam di halaman kontak |
| `--color-indigo` | `#7456F1` | Token tersedia pada `@theme` |
| `--color-indigo-dark` | `#5E3FDE` | Token tersedia pada `@theme` |
| `--color-slate` | `#4D5D6D` | Token tersedia pada `@theme` |

### Palet Aksen & Aturan Kontras Wajib (WCAG AA)

| Token CSS | Hex | Pasangan Teks Wajib | Contoh Penggunaan Faktual |
| :--- | :--- | :--- | :--- |
| `--color-accent-blue` | `#0389FF` | `#18181B` (atau fokus outline) | Nav aktif sidebar admin, indikator focus outline, NProgress bar, underline tautan `.rakama-prose` |
| `--color-accent-yellow` | `#FFC220` | `#18181B` | Bintang komitmen beranda, tombol CTA promo card, badge unread admin, tombol cari `/search` |
| `--color-accent-green` | `#4ADE80` | `#18181B` | Badge "Kemitraan Terbuka" beranda, toast sukses admin, notifikasi sukses form kontak |
| `--color-accent-cyan` | `#0DD3FF` | `#18181B` | Badge jumlah hasil ditemukan pada `/search` |
| `--color-accent-red` | `#FF6C5F` | `#18181B` | Toast error admin, alert rate-limit & error validasi form kontak |
| `--color-accent-purple` | `#873EFF` | Putih (jika digunakan) | Token tersedia |
| `--color-accent-brown` | `#806D5E` | Putih (jika digunakan) | Token tersedia |
| `--color-accent-orange` | `#FF9900` | `#18181B` | Token tersedia |

### Gradien

| Token CSS | Nilai | Penggunaan |
| :--- | :--- | :--- |
| `--gradient-accent` | `linear-gradient(to right, #0229ed, #0389ff, #96ceff)` | Token tersedia |
| `--gradient-legal-bar` | `linear-gradient(90deg, #F7F7F7 40%, #F7F7F7BF 100%)` | Permukaan `.legal-bar-surface` di footer |

### Tipografi

| Token CSS | Nilai | Penggunaan |
| :--- | :--- | :--- |
| `--font-sans` | `"Roboto", Arial, Helvetica, sans-serif` | Font dasar seluruh halaman publik dan admin (`html`, `h1..h6`, UI) |
| `--font-serif` | `"Roboto Slab", serif` | Hanya pada `.rakama-prose h2` dan heading halaman `standard`, `accessibility`, `legal`, `search` |

### Radius, Bayangan, Transisi & Offset Sticky

| Kategori | Token | Nilai |
| :--- | :--- | :--- |
| Radius | `--radius-sm` / `--radius-xs` | `2px` |
| Radius | `--radius-normal` / `--radius-norm` | `4.8px` |
| Radius | `--radius-card` | `5px` |
| Radius | `--radius-control` | `10px` |
| Radius | `--radius-container` | `15px` |
| Radius | `--radius-badge` | `20px` |
| Radius | `--radius-rounded` | `9999px` |
| Shadow | `--shadow-sm` | `0px 1px 5px 0px rgba(0, 0, 0, 0.15)` |
| Shadow | `--shadow-base` | `0px 0.125rem 0.375rem 0px rgba(0, 0, 0, 0.05), 0px 0.5rem 1.2rem 0px rgba(0, 0, 0, 0.1)` |
| Shadow | `--shadow-lg` | `0px 0.25rem 0.5rem 0px rgba(0, 0, 0, 0.05), 0px 1.5rem 2.2rem 0px rgba(0, 0, 0, 0.1)` |
| Transisi | `--transition-base` | `all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1)` |
| Transisi | `--transition-header` | `all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1)` |
| Sticky Offset | `--sticky-top` | Mobile: `86px` (tanpa topbar) / `132px` (dengan `.topbar-visible`). Desktop (`md+`): `108px` / `148px`. |

### Utilitas Glassmorphism & Aksesibilitas

- `.topbar-transparent`: latar transparan + border bawah `rgba(255, 255, 255, 0.2)`.
- `.topbar-scroll` & `.site-header.is-scroll`: `rgba(255, 255, 255, 0.85)` + `backdrop-filter: saturate(180%) blur(20px)`.
- `.header-pill-top`: `rgba(0, 0, 0, 0.30)` + `border: 1px solid rgba(255, 255, 255, 0.16)` + `blur(8px)`.
- `.header-pill-scroll`: `rgba(0, 0, 0, 0.08)` + `border: 1px solid rgba(0, 0, 0, 0.08)`.
- `.a11y-high-contrast`: memaksa teks `#000000` di atas putih, `#FFFFFF` di atas `#050E1A`/`#0D1C2F`, dan `#18181B` di atas putih/`#FFC220`/`#4ADE80`.
- `.a11y-grayscale`, `.a11y-highlight-links`, `.a11y-underline-links`, `.a11y-reduce-motion` dikontrol oleh widget aksesibilitas (`localStorage.rakama_a11y`).
- Animasi marquee: `rakama-marquee-x` (`50s linear infinite`, jeda saat hover) dan `rakama-marquee-y` (`40s linear infinite`).
