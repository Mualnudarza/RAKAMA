# DESIGN SYSTEM: RAKAMA

Dokumen Penanggung Jawab: PERANCANG (Direktorat II: Teknologi & Rekayasa)
Target Pembaca AI: Seluruh agen koding (Claude Code, Cursor, Codex, Antigravity).
Basis Visual: Token faktual hasil audit `bpu.ub.ac.id` ([VISUAL-TOKENS.md](audit/VISUAL-TOKENS.md) dan [MECHANISM-MAP.md](audit/MECHANISM-MAP.md)).
Stack Target: Laravel 11/12, Livewire v3, Tailwind CSS, Alpine.js, Vite, Lucide Icons.

---

## 01 Brand Identity

Karakter visual **RAKAMA** ditentukan oleh lima kata kunci operasional: **institusional, terstruktur, tegas, bersih, dapat diakses**.

Aturan netralitas merek:
- Seluruh nama komponen, label contoh, teks *placeholder*, nomor telepon, alamat, surel, serta aset visual pada seeder dan pratinjau wajib bersifat **netral** dan dapat diganti dari panel admin (*white-label*).
- Dilarang menyalin logo, nama institusi asli, kontak, atau konten berhak cipta dari situs acuan.

---

## 02 Colour Palette

Dilarang keras menggunakan nilai warna arbitrer di luar tabel heksadesimal dan `rgba(...)` berikut. Setiap pasangan teks-latar wajib mematuhi kolom kontras WCAG 2.1.

### 2.1 Token Permukaan, Merek, dan Kontrol

| Nama Token | CSS Variable | Nilai Hex / RGBA | Peruntukan Elemen | Kontras Referensi |
| :--- | :--- | :--- | :--- | :--- |
| Background | `--color-bg` | `#FFFFFF` | Latar belakang kanvas halaman utama, footer, drawer mobile | - |
| Surface Subtle | `--color-surface-50` | `#FAFAFA` | Permukaan panel ringan dan baris tabel selang-seling admin | - |
| Surface Muted | `--color-surface-100` | `#F4F4F5` | Latar input, badge netral, kartu sekunder | - |
| Hero Dark | `--color-hero-dark` | `#050E1A` | Latar hero direktori unit usaha (`/unit-usaha/`) | Teks `#FFFFFF`: `19.37:1` |
| Brand Secondary | `--color-secondary` | `#0D1C2F` | Hero `/hubungi-kami/` & `/accessibility/`, latar tombol sekunder | Teks `#DEE9F6`: `13.96:1` |
| Brand Secondary Hover | `--color-secondary-hover` | `#09121F` | State hover tombol sekunder | Teks `#DEE9F6`: `15.29:1` |
| Brand Secondary Focus | `--color-secondary-focus` | `#020407` | State focus tombol sekunder | Teks `#DEE9F6`: `16.71:1` |
| Brand Secondary Text | `--color-secondary-text` | `#DEE9F6` | Teks di atas tombol `#0D1C2F` | `13.96:1` di atas `#0D1C2F` |
| Brand Primary | `--color-primary` | `#212529` | Tombol aksi utama (`.btn-primary`), `.text-body` utilitas | Teks `#EFF1F3`: `13.62:1` |
| Brand Primary Hover | `--color-primary-hover` | `#181B1E` | State hover `.btn-primary` | Teks `#EFF1F3`: `15.27:1` |
| Brand Primary Focus | `--color-primary-focus` | `#0A0C0D` | State focus `.btn-primary` | Teks `#EFF1F3`: `17.31:1` |
| Brand Primary Text | `--color-primary-text` | `#EFF1F3` | Teks di atas tombol `#212529` | `13.62:1` di atas `#212529` |

### 2.2 Skala Netral Abu-Abu, Teks, dan Garis Pembatas

| Nama Token | Nilai Hex | Peruntukan Elemen | Catatan WCAG |
| :--- | :--- | :--- | :--- |
| `gray-50` | `#FAFAFA` | Latar seksi lembut & baris tabel hover | Gunakan teks `#18181B` / `#52525B` |
| `gray-100` | `#F4F4F5` | Surface input, badge netral, filter chip non-aktif | Teks `#18181B`: `16.12:1` |
| `gray-200` | `#E4E4E7` | Border default kartu, input, tabel, pemisah | - |
| `gray-300` | `#D4D4D8` | Border input aktif/sekunder, pemisah tegas | - |
| `gray-400` | `#A1A1AA` | Hanya ikon dekoratif/disabled (BUKAN teks terbaca) | `2.56:1` di `#FFFFFF` (GAGAL AA) |
| `gray-500` | `#71717A` | Teks sekunder, tanggal artikel, metadata kecil | `4.83:1` di `#FFFFFF` (LULUS AA) |
| `gray-600` | `#52525B` | Teks body utama (`--pix-body-default`) | `7.73:1` di `#FFFFFF` (LULUS AAA) |
| `gray-700` | `#3F3F46` | Sub-heading sekunder dan label form | Teks terbaca tinggi |
| `gray-800` | `#27272A` | Teks/elemen penekanan tinggi di permukaan terang | `13.55:1` di `#F4F4F5` |
| `gray-900` | `#18181B` | Heading utama (`--pix-heading-default`), teks header scroll | `17.72:1` di `#FFFFFF` (LULUS AAA) |
| `gray-950` | `#09090B` | Nada hitam arang terdalam (focus ring kuat/footer berat) | - |
| Dynamic Heading | `#000000` | Kontras maksimum mode aksesibilitas kontras tinggi | `21.00:1` di `#FFFFFF` |
| Footer Divider | `#E9ECEF` | Garis pemisah horizontal kolom footer | - |

### 2.3 Palet Aksen Semantik & Utilitas

Semua warna berasal dari token aksen Pixfort dan global Elementor teraudit. Gunakan teks yang telah dikunci pada kolom terakhir.

| Nama Token | Nilai Hex | Peruntukan Semantik | Warna Teks Wajib di Atasnya |
| :--- | :--- | :--- | :--- |
| `accent-blue` | `#0389FF` | Indikator tautan info, NProgress bar, aksen fokus | `#18181B` (`5.08:1` LULUS AA) |
| `accent-yellow` | `#FFC220` | Ikon 5 bintang komitmen keberlanjutan, badge peringatan | `#18181B` (`10.96:1` LULUS AAA) |
| `accent-green` | `#4ADE80` | Badge status aktif/sukses/terpublikasi | `#18181B` (`10.17:1` LULUS AAA) |
| `accent-cyan` | `#0DD3FF` | Aksen data visual / kategori informatif | `#18181B` (`9.94:1` LULUS AAA) |
| `accent-red` | `#FF6C5F` | Pesan error, validasi gagal, tombol aksi destruktif | `#18181B` (`6.38:1` LULUS AA) |
| `accent-purple` | `#873EFF` | Kategori aksen sekunder opsional | `#FFFFFF` (`5.04:1` LULUS AA) |
| `accent-brown` | `#806D5E` | Label kategori netral-hangat opsional | `#FFFFFF` (`4.92:1` LULUS AA) |
| `accent-orange` | `#FF9900` | Cadangan aksen peringatan sekunder (JANGAN dipakai teks putih) | `#18181B` (`8.27:1` LULUS AAA) |
| `surface-indigo` | `#7456F1` | Aksen interaktif sekunder panel admin (dari override teraudit) | `#FFFFFF` (`4.83:1` LULUS AA) |
| `surface-indigo-dark` | `#5E3FDE` | Hover `surface-indigo` (dari override teraudit) | `#FFFFFF` (`6.48:1` LULUS AA) |
| `surface-slate` | `#4D5D6D` | Badge status draf/arsip netral | `#FFFFFF` (`6.77:1` LULUS AA) |
| `surface-navy` | `#102136` | Variasi permukaan gelap sidebar admin / banner | `#FFFFFF` (`16.24:1` LULUS AAA) |

### 2.4 Gradien & Lapisan Translucent

| Nama Token | Nilai CSS Eksak | Peruntukan |
| :--- | :--- | :--- |
| `gradient-brand-accent` | `linear-gradient(to right, #0229ed, #0389ff, #96ceff)` | Aksen dekoratif tipis (mis. indikator progres / garis atas opsional) |
| `gradient-legal-bar` | `linear-gradient(90deg, #F7F7F7 40%, #F7F7F7BF 100%)` | Latar legal bar footer (radius `15px`, teks `#18181B` / `#52525B`) |
| `header-pill-top` | `rgba(0,0,0,0.3)` | Container pill menu saat header transparan di atas hero |
| `header-glass-scroll` | `rgba(255,255,255,0.8)` | Latar header sticky `.is-scroll` dengan `backdrop-filter: saturate(180%) blur(20px)` |
| `header-pill-scroll` | `rgba(0,0,0,0.1)` | Container pill menu saat header dalam state `.is-scroll` |

---

## 03 Typography

### 3.1 Keluarga Font

- **Font Family Utama (`font-sans`)**: `"Roboto", Arial, Helvetica, sans-serif` (weights: `400`, `600`).
- **Font Family Sekunder (`font-serif`)**: `"Roboto Slab", serif` (weights: `400`, `500`, `600`, `700`).
- Pemuatan font dilakukan lokal melalui bundler Vite (`@fontsource` atau berkas `.woff2` di `public/fonts/`) atau `<link>` Google Fonts dengan `display=swap`.

### 3.2 Skala Tipografi Deterministik

Catatan koreksi audit: pada situs acuan terdapat anomali `h4` (`22.5px`) < `h5` (`24px`). Skala berikut merapikan hierarki sambil menjaga nilai faktual teraudit.

| Level / Kelas | Desktop (`>= 1024px`) | Tablet (`768px - 1023px`) | Mobile (`<= 767px`) | Weight | Line-Height | Letter-Spacing | Font |
| :--- | :--- | :--- | :--- | :---: | :---: | :---: | :--- |
| `h1` Global Display | `60px` | `48px` | `30px` | `600` | `1.1` | `-0.02em` | `Roboto Slab` / `Roboto` |
| `h1` Hero Beranda | `48px` | `36px` | `30px` | `600` | `1.15` | `-0.02em` | `Roboto` |
| `h2` Section | `45px` (maks `48px`) | `36px` | `30px` | `600` | `1.2` | `-0.02em` | `Roboto` |
| `h2` Global Inline | `28.8px` | `28.8px` | `24px` | `600` | `1.25` | `-0.01em` | `Roboto` |
| `h3` Sub-section | `36px` | `28.8px` | `24px` | `600` | `1.25` | `-0.01em` | `Roboto` |
| `h4` Card / Panel Title | `24px` | `22.5px` | `20px` | `600` | `1.3` | `-0.01em` | `Roboto` |
| `h5` Sub-card | `22.5px` | `20px` | `18px` | `600` | `1.35` | `0em` | `Roboto` |
| `h6` Micro Heading | `17.1px` | `16px` | `16px` | `600` | `1.4` | `0em` | `Roboto` |
| Lead Paragraph | `18px - 24px` | `18px` | `16px` | `400` | `1.6` | `-0.01em` | `Roboto` |
| Body Regular | `16px` | `16px` | `16px` | `400` | `1.8` | `-0.02em` | `Roboto` |
| Footer Col Heading | `14px` | `14px` | `14px` | `600` | `1.4` | `0.02em` | `Roboto` |
| Small / `sm` | `14px` | `14px` | `14px` | `400` | `1.5` | `0em` | `Roboto` |
| Micro / Badge / `xs` | `12px` | `12px` | `12px` | `600` | `1.3` | `0.01em` | `Roboto` |

---

## 04 Layout, Container, dan Spacing

### 4.1 Dimensi Kontainer & Section

| Parameter | Desktop | Tablet | Mobile |
| :--- | :--- | :--- | :--- |
| Container `max-width` | `1140px` | `1024px` | `767px` (padding horizontal `16px`) |
| Section Padding Vertikal | `80px` | `60px` | `30px - 40px` |
| Hero Inner Page `padding-top` | `120px - 200px` | `120px` | `100px` |
| Topbar Height | `41px` | `41px` | `46.2px` (latar `#FFFFFF`) |
| Header Awal Total Height | `137px` | `137px` | `105.2px` (topbar `46.2px` + bar `59px`) |
| Header Sticky Bar Height | `76px` | `76px` | `59px` |
| Scroll Anchor Offset (`scroll-margin-top`) | `92px` | `92px` | `75px` |
| Hero Slider Beranda Height | `800px` / `100vh` | `680px` | `600px` (`min-h`) |
| Full-width Banner Height | `500px` | `420px` | `360px` |
| Promo Card `min-height` | `350px` | `320px` | `280px` |

### 4.2 Skala Gap & Padding Komponen

- `4px`: jarak mikro ikon inline ke teks badge.
- `8px`: jarak antar badge, gap kecil tombol ikon.
- `12px`: padding vertikal kontrol input & tombol kompak.
- `16px`: padding horizontal standar tombol, jarak antar baris form, gutter mobile.
- `24px`: padding internal kartu artikel/unit usaha, gap grid desktop 3 kolom.
- `32px`: pemisah antar blok konten internal halaman.
- `48px`: margin pemisah antar grup elemen besar dalam seksi.
- `60px` / `80px`: padding vertikal seksi tablet / desktop.

---

## 05 Border Radius & Elevation (Shadow)

### 5.1 Border Radius

| Token Tailwind / CSS | Nilai | Peruntukan |
| :--- | :--- | :--- |
| `rounded-xs` (`--radius-sm`) | `2px` | Garis indikator dan sudut mikro |
| `rounded-norm` (`--radius-normal`) | `4.8px` | Elemen utilitas standar |
| `rounded-card` (`--radius-lg`) | `5px` | Kartu artikel, kartu unit usaha, kotak info |
| `rounded-control` (`--radius-btn`) | `10px` | Tombol standar dan field input/textarea/select |
| `rounded-container` (`--radius-pill-box`) | `15px` | Pill menu header, promo card Green Campus, legal bar footer |
| `rounded-badge` (`--radius-badge`) | `20px` | Badge kategori pill |
| `rounded-full` (`--radius-rounded`) | `9999px` | Tombol kapsul (`btn-rounded`), avatar, tombol widget aksesibilitas floating |

### 5.2 Box Shadow

| Token | Nilai CSS Eksak | Peruntukan |
| :--- | :--- | :--- |
| `shadow-sm` | `0px 1px 5px 0px rgba(0,0,0,0.15)` | Badge melayang, kontrol sekunder, tombol widget |
| `shadow-base` | `0px 0.125rem 0.375rem 0px rgba(0,0,0,0.05), 0px 0.5rem 1.2rem 0px rgba(0,0,0,0.1)` | Kartu artikel, dropdown menu, kartu kantor |
| `shadow-lg` | `0px 0.25rem 0.5rem 0px rgba(0,0,0,0.05), 0px 1.5rem 2.2rem 0px rgba(0,0,0,0.1)` | Modal pencarian, drawer aksesibilitas, promo card |

---

## 06 Motion & Transitions

| Token / Mekanisme | Nilai CSS Eksak | Perilaku |
| :--- | :--- | :--- |
| `--transition-base` | `all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1)` | Default seluruh tombol, kartu, dan overlay |
| `--transition-header` | `all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1)` | Transisi header transparan ke frosted glass `.is-scroll` |
| Overlay Hover Banner | Opasitas `0.4` ke `0.6` (`0.4s`) | Full-width banner beranda |
| Marquee Logo Footer | `50s linear infinite` horizontal | Grayscale (`100%`) ke warna asli saat hover; pause saat hover |
| Marquee Foto `/unit-usaha/` | Loop vertikal tak terbatas | Pause saat hover |
| Top Loading Bar | NProgress warna `#0389FF`, tinggi `3px` | Dipicu event navigasi `wire:navigate` |
| Scroll Reveal | `fade-in-up` | Alpine.js + `IntersectionObserver` |
| Odometer Counter-Up | Animasi angka berbasis `requestAnimationFrame` | Dipicu saat elemen masuk viewport |
| Aksesibilitas Gerak | `@media (prefers-reduced-motion: reduce)` | Mematikan marquee, scroll-reveal animasi, dan mempercepat counter ke nilai akhir |

---

## 07 Components (Kontrak UI TALL Stack)

Seluruh contoh label dan placeholder di bawah wajib netral dan disuplai melalui mekanisme lokalisasi `__('...')` Laravel (`id` dan `en`).

### 7.1 Tombol (`x-ui.button`)

- **Primary Button**: latar `#212529`, teks `#EFF1F3`, hover `#181B1E`, focus `#0A0C0D`, radius `10px`, padding `12px 24px`, font `14px` weight `600`, transisi `--transition-base`.
- **Secondary Button**: latar `#0D1C2F`, teks `#DEE9F6`, hover `#09121F`, focus `#020407`, radius `10px`, padding `12px 24px`.
- **Outline Button**: latar `#FFFFFF`, border `1px solid #D4D4D8`, teks `#18181B`, hover latar `#F4F4F5`, radius `10px`.
- **Destructive Button**: latar `#FF6C5F`, teks `#18181B`, radius `10px`, focus ring `2px solid #18181B`.
- **Rounded Pill CTA**: sama seperti Primary/Secondary dengan radius `9999px`.

### 7.2 Form Input & Field Kontak (`x-ui.input`, `x-ui.textarea`)

- Latar `#F4F4F5` (atau `#FFFFFF` di dalam kartu `#F4F4F5`), border `1px solid #E4E4E7`, teks `#18181B`, placeholder `#71717A` (memenuhi AA `4.83:1`), radius `10px`, padding `12px 16px`, font `16px`.
- State fokus: border `#0389FF`, ring `2px solid #0389FF` (tanpa menghilangkan outline keyboard).
- State error: border `#FF6C5F`, pesan error di bawah field dengan teks `#18181B` di atas latar `#FF6C5F` atau teks `#18181B` disertai ikon Lucide `alert-circle`.
- Contoh label netral form kontak (3 field): `Nama Lengkap`, `Alamat Surel`, `Pesan Anda`.

### 7.3 Header Global (`x-layout.header`)

- Topbar desktop `41px` (smart-sticky): lokasi netral, telepon dinamis dari Settings, ikon sosial Lucide, tautan survei layanan.
- Main bar `76px` sticky / total awal `137px`: logo kiri, container pill menu tengah (`radius 15px`), utilitas kanan terdiri dari:
  - Tombol **Pencarian Global** (ikon Lucide `search`, membuka modal pencarian Alpine.js + Livewire).
  - Switcher Bahasa **`ID | EN`** (status aktif tegas `#18181B` di atas `#FFFFFF` atau `#FFFFFF` di atas `#0D1C2F`, non-aktif berbatas jelas).
- Mobile (`<= 767px`): topbar `#FFFFFF` `46.2px`, bar `59px`, tombol hamburger membuka drawer vertikal penuh (`x-cloak`) berisi navigasi, pencarian, dan switcher `ID | EN`.

### 7.4 Modal Pencarian Global (`livewire:global-search`)

- Trigger dari header desktop & mobile drawer.
- Overlay gelap `rgba(0,0,0,0.6)`, panel `#FFFFFF` radius `15px` shadow `shadow-lg`, `max-w: 640px`.
- Input pencarian `wire:model.live.debounce.300ms`, indikator `wire:loading`, hasil terkelompok (Unit Usaha & Berita) dengan navigasi `wire:navigate`, tombol tutup ikon Lucide `x` dan dukungan tombol `Escape`.

### 7.5 Kartu Artikel & Unit Usaha (`x-ui.card-article`, `x-ui.card-unit`)

- Latar `#FFFFFF`, border `1px solid #E4E4E7`, radius `5px`, shadow `shadow-base`.
- Rasio gambar konsisten (`aspect-video` / `16:9`, `object-cover`).
- Badge kategori pill (`radius 20px`): teks `12px` weight `600`, warna sesuai tabel 2.3 dengan kontras terjamin (`#18181B` di atas `#F4F4F5`, `#FFC220`, `#4ADE80`, `#0DD3FF`, atau `#0389FF`; `#FFFFFF` di atas `#0D1C2F` atau `#873EFF`).
- Hover: angkat tipis (`translateY(-4px)`) dengan transisi `--transition-base`.

### 7.6 Filter Direktori Unit Usaha & Blog (Livewire v3)

- Bar pencarian (`wire:model.live.debounce.300ms`) + deretan chip filter kategori:
  - `/unit-usaha/`: `Semua`, `Badan Hukum`, `Non-Badan Hukum`, `UKK`.
  - `/blog/`: `Semua` + daftar kategori aktif dari basis data.
- Chip aktif: latar `#212529`, teks `#EFF1F3`, radius `20px`.
- Chip non-aktif: latar `#F4F4F5`, border `1px solid #E4E4E7`, teks `#18181B`, radius `20px`.
- Grid responsif: `1` kolom mobile, `2` kolom tablet, `3` kolom desktop (`9` item/halaman pada `/blog/`).

### 7.7 Widget Aksesibilitas Floating (`x-layout.a11y-widget`)

- Tombol pemicu melayang sudut kanan bawah (`z-40`), latar `#0D1C2F`, teks `#DEE9F6`, radius `9999px`, shadow `shadow-lg`, ikon Lucide `accessibility`.
- Panel kontrol Alpine.js (`x-cloak`), latar `#FFFFFF`, border `1px solid #E4E4E7`, radius `15px`, shadow `shadow-lg`, persistensi `localStorage`:
  1. Perbesar Teks (`fontScale` naik, ikon `zoom-in`).
  2. Perkecil Teks (`fontScale` turun, ikon `zoom-out`).
  3. Kontras Tinggi (kelas root `a11y-high-contrast`, teks `#000000` di atas `#FFFFFF`).
  4. Skala Abu-Abu / Grayscale (kelas root `a11y-grayscale`).
  5. Garis Bawah Tautan (kelas root `a11y-underline-links`).
  6. Reset Pengaturan (hapus kunci `localStorage`, kembalikan default).

### 7.8 Footer Global (`x-layout.footer`)

- Latar `#FFFFFF`, garis atas `#E9ECEF`.
- Baris atas: marquee horizontal `50s` logo mitra/unit (efek `grayscale` ke penuh warna saat hover).
- Baris tengah: grid 5 kolom tautan dengan heading `14px` weight `600` warna `#18181B`, tautan `14px` warna `#52525B` hover `#18181B`. Seluruh label wajib mengarah ke rute valid.
- Baris bawah: legal bar rounded `15px` dengan latar `linear-gradient(90deg, #F7F7F7 40%, #F7F7F7BF 100%)`, berisi tautan Ketentuan, Aksesibilitas, Kebijakan Privasi permanen, dan hak cipta dinamis dari Settings.

### 7.9 Panel Admin Kustom (Livewire v3)

Menggunakan palet teraudit yang sama tanpa menambah warna baru:
- Sidebar navigasi: latar `#102136` (atau `#0D1C2F`), teks `#DEE9F6`, item aktif `#0389FF` berteks `#18181B` atau `#FFFFFF` di atas `#5E3FDE`.
- Area konten: latar `#FAFAFA`, kartu & tabel `#FFFFFF`, border `#E4E4E7`, heading `#18181B`, teks `#52525B`.
- Status badge: Terpublikasi (`#4ADE80`, teks `#18181B`), Draf (`#4D5D6D`, teks `#FFFFFF`), Peringatan (`#FFC220`, teks `#18181B`), Error/Nonaktif (`#FF6C5F`, teks `#18181B`).

---

## 08 Icons

- **Pustaka Ikon Resmi**: **Lucide Icons** (SVG inline atau Blade components).
- **Gaya**: murni garis (*outline*), `stroke-width="1.5"`, `stroke-linecap="round"`, `stroke-linejoin="round"`.
- **Ukuran Standar**: `16px` (inline teks & badge), `20px` (tombol, input, header utilitas), `24px` (navigasi utama, widget aksesibilitas, hamburger).
- **Ikon Bintang Komitmen**: Lucide `star` dengan warna fill dan stroke `#FFC220`.
- **Larangan**: dilarang memakai font ikon berat pihak ketiga maupun karakter emoji pada seluruh UI.

---

## 09 Breakpoints

Selaras dengan kontainer teraudit (`1140px` desktop, `1024px` tablet, `767px` mobile):

| Breakpoint | Rentang Lebar | Container `max-width` | Kolom Grid Standar |
| :--- | :--- | :--- | :--- |
| Mobile | `< 768px` (uji utama `390px`) | `100%` (maks `767px`, padding `16px`) | `1` kolom |
| Tablet | `768px - 1023px` | `1024px` (padding `24px`) | `2` kolom |
| Desktop | `>= 1024px` (uji utama `1440px`) | `1140px` (terpusat) | `3` kolom (footer `5` kolom) |

---

## 10 CSS Custom Properties & Pemetaan Tailwind

Salin blok berikut ke `resources/css/app.css` sebagai sumber tunggal kebenaran token:

```css
:root {
    --color-bg: #FFFFFF;
    --color-surface-50: #FAFAFA;
    --color-surface-100: #F4F4F5;
    --color-hero-dark: #050E1A;

    --color-primary: #212529;
    --color-primary-hover: #181B1E;
    --color-primary-focus: #0A0C0D;
    --color-primary-text: #EFF1F3;

    --color-secondary: #0D1C2F;
    --color-secondary-hover: #09121F;
    --color-secondary-focus: #020407;
    --color-secondary-text: #DEE9F6;

    --color-gray-50: #FAFAFA;
    --color-gray-100: #F4F4F5;
    --color-gray-200: #E4E4E7;
    --color-gray-300: #D4D4D8;
    --color-gray-400: #A1A1AA;
    --color-gray-500: #71717A;
    --color-gray-600: #52525B;
    --color-gray-700: #3F3F46;
    --color-gray-800: #27272A;
    --color-gray-900: #18181B;
    --color-gray-950: #09090B;

    --color-heading: #18181B;
    --color-heading-hc: #000000;
    --color-body: #52525B;
    --color-border: #E4E4E7;
    --color-border-strong: #D4D4D8;
    --color-footer-divider: #E9ECEF;

    --color-accent-blue: #0389FF;
    --color-accent-yellow: #FFC220;
    --color-accent-green: #4ADE80;
    --color-accent-cyan: #0DD3FF;
    --color-accent-red: #FF6C5F;
    --color-accent-purple: #873EFF;
    --color-accent-brown: #806D5E;
    --color-accent-orange: #FF9900;

    --color-indigo: #7456F1;
    --color-indigo-dark: #5E3FDE;
    --color-slate: #4D5D6D;
    --color-navy: #102136;

    --gradient-accent: linear-gradient(to right, #0229ed, #0389ff, #96ceff);
    --gradient-legal-bar: linear-gradient(90deg, #F7F7F7 40%, #F7F7F7BF 100%);

    --font-sans: "Roboto", Arial, Helvetica, sans-serif;
    --font-serif: "Roboto Slab", serif;

    --radius-sm: 2px;
    --radius-normal: 4.8px;
    --radius-card: 5px;
    --radius-control: 10px;
    --radius-container: 15px;
    --radius-badge: 20px;
    --radius-rounded: 9999px;

    --shadow-sm: 0px 1px 5px 0px rgba(0, 0, 0, 0.15);
    --shadow-base: 0px 0.125rem 0.375rem 0px rgba(0, 0, 0, 0.05), 0px 0.5rem 1.2rem 0px rgba(0, 0, 0, 0.1);
    --shadow-lg: 0px 0.25rem 0.5rem 0px rgba(0, 0, 0, 0.05), 0px 1.5rem 2.2rem 0px rgba(0, 0, 0, 0.1);

    --transition-base: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    --transition-header: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
}
```

---

## 11 Aturan Mutlak Antarmuka

1. **Disiplin Hex Pasti**: Dilarang menambahkan warna baru di luar Bagian 02 dan Bagian 10 tanpa memperbarui dokumen ini.
2. **Kepatuhan Kontras WCAG 2.1 AA**: Dilarang menempatkan teks `#FFFFFF` di atas `#FFC220`, `#4ADE80`, `#FF6C5F`, `#FF9900`, atau `#0389FF` (teks reguler); gunakan `#18181B`. Dilarang memakai `#A1A1AA` untuk teks terbaca; gunakan `#71717A` atau `#52525B`.
3. **Zero Emoji**: Dilarang menggunakan emoji/emoticon pada tombol, judul, badge, notifikasi, maupun data seeder. Gunakan Lucide Icons.
4. **Mobile-First & Dual-Viewport**: Seluruh halaman wajib teruji utuh tanpa overflow horizontal pada lebar `390px` (Mobile) dan `1440px` (Desktop).
5. **Isolasi Alpine.js**: Elemen interaktif yang awalnya tersembunyi (drawer mobile, modal pencarian, panel widget aksesibilitas, dropdown) wajib memakai `x-cloak` untuk mencegah *flash of unstyled content*.
6. **Konsistensi Navigasi & Aksesibilitas**: Seluruh link internal memakai `wire:navigate` dengan NProgress `#0389FF`, seluruh anchor sub-navigasi memiliki `scroll-margin-top`, dan deklarasi `<html lang>` wajib mengikuti locale aktif (`id` atau `en`).
7. **Netralitas Brand**: Tidak ada nama institusi, alamat, surel, telepon, maupun aset visual milik `bpu.ub.ac.id` yang di-hardcode pada komponen atau template Blade RAKAMA.
