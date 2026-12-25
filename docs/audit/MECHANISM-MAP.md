# PETA MEKANISME & ANALISIS GAP: `bpu.ub.ac.id` ke RAKAMA

- **Penanggung Jawab**: PERANCANG (Direktorat II: Teknologi & Rekayasa)
- **Sumber Bukti**: Inspeksi langsung `https://bpu.ub.ac.id/` pada 6 halaman archetype (Desktop `1440px` & Mobile `390px`)
- **Rujukan Pendamping**: [SITEMAP-INVENTORY.md](SITEMAP-INVENTORY.md) dan [VISUAL-TOKENS.md](VISUAL-TOKENS.md)
- **Target Implementasi**: RAKAMA (Laravel 11/12, Livewire v3, Tailwind CSS, Alpine.js, Vite, MySQL/MariaDB)
- **Tanggal Dokumen**: 24 Desember 2026
- **Lokasi Berkas**: `E:\WORKSPACE\PROJECT\WEB-APPS\RAKAMA\docs\audit\MECHANISM-MAP.md`

---

## 1. Tujuan Dokumen

Dokumen ini memetakan seluruh mekanisme antarmuka, perilaku navigasi, struktur blok halaman, interaksi, serta cacat/kekurangan (*GAP*) yang teramati pada `bpu.ub.ac.id`, lalu menetapkan kontrak perilaku pengganti pada **RAKAMA**. Tidak ada fitur spekulatif di luar temuan audit dan kebutuhan resmi proyek.

---

## 2. Arsitektur Navigasi Global (Header & Mobile Drawer)

### 2.1 Desktop (`1440px`)

| Komponen | Tinggi / Dimensi | Keadaan Awal (Scroll = 0) | Keadaan Scroll (`.is-scroll`) | Konten / Aksi |
| :--- | :--- | :--- | :--- | :--- |
| Topbar (*smart-sticky*) | `41px` | Tampak di atas bar utama | Tersembunyi/smart-sticky sesuai arah scroll | Lokasi, telepon, tautan media sosial (IG, WA), tautan SKM |
| Header Total / Sticky Bar | `137px` awal / `76px` sticky | Latar transparan, teks `#FFFFFF` | Frosted glass `rgba(255,255,255,0.8)` + `backdrop-filter: saturate(180%) blur(20px)`, teks `#18181B` | Logo, pill menu navigasi, tombol pencarian & switcher bahasa (lihat GAP) |
| Pill Menu Container | Radius `15px` | Latar `rgba(0,0,0,0.3)` | Latar `rgba(0,0,0,0.1)` | Item menu utama dan submenu dropdown |

Transisi perubahan state header: `0.6s` (selaras dengan token gerak situs acuan).

### 2.2 Mobile (`390px`)

| Komponen | Tinggi / Dimensi | Latar | Perilaku |
| :--- | :--- | :--- | :--- |
| Mobile Topbar | `46.2px` | `#FFFFFF` | Informasi kontak singkat & utilitas |
| Mobile Header Bar | `59px` | Menyesuaikan scroll | Logo + tombol hamburger |
| Mobile Drawer | Vertikal penuh | `#FFFFFF` | Menu bertingkat vertikal (accordion), ditambah pencarian & switcher `ID/EN` pada RAKAMA |

### 2.3 Diagram State Transisi Header

```mermaid
stateDiagram-v2
    [*] --> TopTransparent: Scroll Y = 0 (Desktop)
    TopTransparent --> ScrolledFrosted: Scroll Y > threshold (transisi 0.6s)
    ScrolledFrosted --> TopTransparent: Kembali ke Scroll Y = 0

    state TopTransparent {
        [*] --> DarkPill
        DarkPill: Teks #FFFFFF / Pill rgba(0,0,0,0.3) / Tinggi total 137px
    }

    state ScrolledFrosted {
        [*] --> LightGlass
        LightGlass: Teks #18181B / rgba(255,255,255,0.8) blur(20px) / Tinggi 76px
    }
```

### 2.4 GAP Header & Kewajiban RAKAMA

| Elemen | Kondisi di `bpu.ub.ac.id` | Kontrak Wajib RAKAMA |
| :--- | :--- | :--- |
| Tombol Pencarian Header | Tidak aktif di DOM | Modal/overlay pencarian global (Alpine.js `x-cloak` + kueri Livewire v3 ke artikel & unit usaha) |
| Switcher Bahasa `ID/EN` | Tidak aktif di DOM (walaupun plugin translasi terpasang) | Switcher `ID/EN` bersih di header desktop & mobile drawer, menyimpan locale sesi (`id` default, `en` opsional) |

---

## 3. Anatomi Beranda (8 Blok Berurutan)

| Urutan | Nama Blok (Acuan) | Struktur & Dimensi | Mekanisme Interaktif | Adaptasi Kontrak RAKAMA |
| :---: | :--- | :--- | :--- | :--- |
| 1 | Hero Slider | Full-height `800px` / `100vh`, overlay gelap, heading `48px` desktop / `36px` tablet / `30px` mobile, CTA | Slider penuh dengan transisi halus | Alpine.js carousel (slide dari CMS, teks netral ID/EN, tombol fokus jelas) |
| 2 | Updates / Berita (2 kolom) | Kiri: intro + tautan `Lihat Semua`; Kanan: carousel horizontal `10` artikel | Geser horizontal kartu artikel | Livewire/Blade data 10 artikel terbaru; tautan `Lihat Semua` kanonikal `/blog` (konsisten tanpa konflik trailing slash) |
| 3 | Full-width Banner Keberlanjutan | Tinggi `500px`, latar foto penuh, teks `#FFFFFF` | Overlay gelap berubah dari `0.4` ke `0.6` saat hover (`0.4s`) | Komponen Blade reusable `fullwidth-banner` dengan konten CMS |
| 4 | Bidang Fokus & Counter | Grid 3 kolom bidang fokus + 4 counter animasi (contoh acuan: `15+`, `100%`, `Rp40 Miliar+`, `Rp5.12 Triliun`) | Animasi odometer *counter-up* saat masuk viewport | Alpine.js + `IntersectionObserver`, angka & label dinamis dari CMS Settings (bukan hardcoded angka milik UB) |
| 5 | Full-width Banner Peran Sosial | Tinggi `500px`, latar foto penuh, teks `#FFFFFF` | Overlay gelap hover `0.4` ke `0.6` | Menggunakan komponen Blade `fullwidth-banner` yang sama |
| 6 | Komitmen Keberlanjutan (2 kolom) | Kiri: 5 bintang `#FFC220` + heading + CTA; Kanan: promo card `rounded-15` `min-h: 350px` | Hover elevasi & `fade-in-up` | Ikon bintang Lucide `star` (`#FFC220`), konten & tautan dinamis dari CMS |
| 7 | Banner Ilustrasi Full-width | Lebar penuh, visual ilustrasi | Scroll-reveal `fade-in-up` | Media unggahan admin melalui Storage Laravel |
| 8 | Footer Putih (`#FFFFFF`) | Marquee horizontal `50s` (9 logo, `grayscale` ke penuh warna saat hover), 5 kolom tautan (heading `14px`, divider `#E9ECEF`), legal bar `rounded-15` gradien `linear-gradient(90deg, #F7F7F7 40%, #F7F7F7BF 100%)` | Animasi CSS marquee kontinu (berhenti saat hover), link aktif | Seluruh item kolom wajib tautan valid (tanpa teks mati), alamat & hak cipta dinamis, tanpa bug draft preview |

```mermaid
flowchart TD
    B1["Blok 1: Hero Slider (800px / 100vh)"] --> B2["Blok 2: Updates 2 Kolom (Carousel 10 Artikel)"]
    B2 --> B3["Blok 3: Full-Width Banner Keberlanjutan (500px)"]
    B3 --> B4["Blok 4: Bidang Fokus (3 Kolom) + 4 Counter Animasi"]
    B4 --> B5["Blok 5: Full-Width Banner Peran Sosial (500px)"]
    B5 --> B6["Blok 6: Komitmen 2 Kolom (5 Bintang #FFC220 + Promo Card 350px)"]
    B6 --> B7["Blok 7: Banner Ilustrasi Full-Width"]
    B7 --> B8["Blok 8: Footer (Marquee 50s + 5 Kolom + Legal Bar #F7F7F7)"]
```

---

## 4. Peta Mekanisme & GAP Per Halaman Archetype

### 4.1 `/profil/` — Profil Organisasi

- **Mekanisme Acuan**:
  - Hero gelap (`padding-top: 120px - 200px`).
  - Sub-navigasi anchor 8 item: Sekilas, Struktur, Visi Misi, Tupoksi, Peran, Nilai, SDM, dan unduhan COMPRO.
  - Blok konten 2 kolom bergantian (media kiri-teks kanan / teks kiri-media kanan).
  - Komponen *timeline* perjalanan/tonggak organisasi.
  - Blok kutipan pimpinan.
- **GAP & Kontrak RAKAMA**:
  - Pastikan smooth-scroll anchor memperhitungkan offset sticky header (`76px` desktop / `59px` mobile) via `scroll-margin-top`.
  - Tandai anchor aktif saat pengguna menggulir dengan `IntersectionObserver` (Alpine.js).
  - Tautan dokumen Company Profile (PDF) berasal dari unggahan media CMS, bukan path statis pihak ketiga.

### 4.2 `/unit-usaha/` — Direktori Unit Usaha

- **Mekanisme Acuan**:
  - Hero gelap `#050E1A` (`padding-top: 120px - 200px`).
  - Layout 2 kolom dengan marquee vertikal foto pada sisi kanan.
- **GAP Terdeteksi di Situs Acuan**:
  - TIDAK tersedia kolom pencarian maupun tab/filter kategori.
  - TIDAK tersedia tautan langsung ke halaman detail masing-masing unit usaha dari direktori utama.
- **Kontrak Wajib RAKAMA**:
  - Pertahankan hero `#050E1A` dengan marquee vertikal foto pada sisi kanan.
  - **Tambahkan pencarian & filter kategori interaktif** berbasis Livewire v3 (`wire:model.live.debounce.300ms`): `Semua`, `Badan Hukum`, `Non-Badan Hukum`, `UKK`.
  - **Tambahkan halaman detail unit usaha** (`/unit-usaha/{slug}`) lengkap dengan deskripsi, layanan, kontak unit, galeri, dan tautan eksternal opsional.

### 4.3 `/blog/` — Arsip Berita & Artikel

- **Mekanisme Acuan**:
  - Grid 3 kolom pada desktop (`9` item per halaman).
  - Badge kategori berbentuk pill (radius `20px`).
  - Pagination numerik.
- **GAP Terdeteksi di Situs Acuan**:
  - TIDAK tersedia search bar maupun sidebar/bar filter kategori interaktif.
  - Kategori pada situs acuan bercampur Bahasa Indonesia dan Inggris (`Berita`, `News`, `Articles`) dengan konflik slug (`berita-2`).
- **Kontrak Wajib RAKAMA**:
  - Pertahankan grid 3 kolom (`9` item per halaman) dan badge pill radius `20px`.
  - **Tambahkan search bar dan filter kategori interaktif** via Livewire v3 dengan query string sinkron (`#[Url]`) agar URL hasil filter dapat dibagikan.
  - Konsistensi taksonomi multibahasa: satu entitas kategori memiliki kolom nama/label `id` dan `en` tanpa duplikasi slug lintas bahasa.

### 4.4 `/hubungi-kami/` — Kontak & Lokasi

- **Mekanisme Acuan**:
  - Hero gelap `#0D1C2F`.
  - Embed peta interaktif.
  - Kartu informasi kantor.
  - Tombol WhatsApp.
  - Formulir kontak 3 field: `Nama`, `Email`, `Pesan`.
- **GAP & Cacat Terdeteksi di Situs Acuan**:
  - Embed peta gagal dengan error `PERMISSION_DENIED` serta tumpang tindih (*overlap*) dengan area hero.
  - Tautan `mailto:` dan `tel:` salah/tidak sesuai.
- **Kontrak Wajib RAKAMA**:
  - Pisahkan container peta dalam blok flow normal (bebas negative margin yang menumpuk hero).
  - URL embed peta, alamat kantor, `mailto:`, `tel:`, dan nomor WhatsApp **wajib dinamis dari tabel Settings** admin CMS (tidak hardcoded).
  - Formulir 3 field (`Nama`, `Email`, `Pesan`) diproses melalui Livewire v3 Form Object (`app/Livewire/Forms/`), validasi server-side, proteksi CSRF, sanitasi HTML, dan rate limiting.

### 4.5 `/accessibility/` — Aksesibilitas & Widget Floating

- **Mekanisme Acuan**:
  - Hero gelap `#0D1C2F`.
  - Konten teks pernyataan aksesibilitas.
- **GAP Terdeteksi di Situs Acuan**:
  - Kelas plugin `ally-default` muncul pada elemen `<body>`, tetapi widget floating aksesibilitas **tidak terender** di antarmuka pengguna.
- **Kontrak Wajib RAKAMA**:
  - Pertahankan halaman pernyataan aksesibilitas berhero `#0D1C2F`.
  - **Wajib implementasikan widget aksesibilitas floating nyata** menggunakan Alpine.js (`x-cloak`) dan persistensi `localStorage`:
    1. Perbesar teks (`font-scale` naik bertahap).
    2. Perkecil teks (`font-scale` turun bertahap).
    3. Kontras tinggi (toggle kelas root `a11y-high-contrast`).
    4. Grayscale (`filter: grayscale(100%)` pada root/konten).
    5. Garis bawah tautan (`a11y-underline-links`).
    6. Reset seluruh preferensi ke kondisi awal.

---

## 5. Matriks Transisi, Navigasi SPA, dan Interaktivitas

| Mekanisme | Referensi Acuan | Implementasi RAKAMA |
| :--- | :--- | :--- |
| Transisi umum | `all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1)` | Utilitas global CSS / Tailwind `--transition-base` |
| Sticky header | `0.6s` | Alpine.js scroll listener + transisi CSS `0.6s` |
| Top loading bar navigasi | Belum teridentifikasi eksplisit | NProgress top loading bar yang dipicu siklus `wire:navigate` Livewire v3 |
| Scroll reveal | `fade-in-up` | `IntersectionObserver` ringan via Alpine.js directive/helper |
| Counter-up statistik | Animasi angka pada blok Bidang Fokus | Alpine.js + `IntersectionObserver` (`prefers-reduced-motion` dihormati) |
| Marquee logo footer | Horizontal `50s`, `grayscale` ke warna | Keyframes CSS murni, `animation-play-state: paused` saat hover |
| Marquee foto `/unit-usaha/` | Vertikal kolom kanan | Keyframes CSS murni, pause saat hover, mati saat `prefers-reduced-motion: reduce` |
| Ikonografi | Campuran ikon tema | **Lucide Icons** (SVG inline / Blade components, stroke `1.5px`, bebas emoji) |

---

## 6. Alur Interaksi GAP Utama (Pencarian, Filter, dan Widget Aksesibilitas)

```mermaid
sequenceDiagram
    participant U as Pengguna
    participant H as Header (Alpine.js)
    participant LW as Livewire v3 Server
    participant DB as MySQL / MariaDB
    participant LS as localStorage

    U->>H: Klik tombol Pencarian / Ketik query
    H->>LW: Kirim query (debounce 300ms)
    LW->>DB: Kueri artikel & unit usaha (dengan eager loading)
    DB-->>LW: Hasil terfilter (ID/EN aktif)
    LW-->>H: Render daftar hasil + wire:loading indicator

    U->>H: Klik switch bahasa (ID | EN)
    H->>LW: Mutasi locale sesi
    LW-->>U: Muat ulang label terlokalisasi

    U->>H: Klik widget Aksesibilitas Floating
    H->>LS: Simpan preferensi (scale, contrast, grayscale, underline)
    LS-->>H: Terapkan kelas root HTML saat reload berikutnya
```

---

## 7. Ringkasan Prioritas Perbaikan (Checklist Verifikasi QA)

| ID | Area | Kondisi Acuan (`bpu.ub.ac.id`) | Kriteria Lulus RAKAMA |
| :---: | :--- | :--- | :--- |
| GAP-01 | Header | Tidak ada search modal & switcher ID/EN aktif | Modal search berfungsi dan toggle `ID/EN` mengubah teks antarmuka |
| GAP-02 | `/unit-usaha/` | Tidak ada search/filter & halaman detail unit | Filter kategori (Badan Hukum, Non-Badan Hukum, UKK), search live, dan rute detail `/unit-usaha/{slug}` berfungsi |
| GAP-03 | `/blog/` | Tidak ada search/filter kategori | Grid 3 kolom (9/halaman) dengan search live & filter kategori tersinkron query URL |
| GAP-04 | `/hubungi-kami/` | Map `PERMISSION_DENIED` + overlap hero; `mailto:`/`tel:` salah | Peta berada di luar area hero, seluruh data kontak dinamis dari Settings, form terproteksi rate limiting |
| GAP-05 | `/accessibility/` | Kelas `ally-default` ada tapi widget tidak terender | Widget floating nyata dengan 6 kontrol (A+, A-, kontras tinggi, grayscale, garis bawah tautan, reset) tersimpan di `localStorage` |
| GAP-06 | Footer & Legal | Tautan mati & link privacy mengarah ke preview draft | Seluruh item navigasi footer valid; tanpa parameter draft preview |
| GAP-07 | Bahasa & HTML | Deklarasi `<html lang="en-US">` padahal konten Indonesia | `<html lang="id">` saat locale `id` dan `<html lang="en">` saat locale `en` |
| GAP-08 | Ikon & Media | Ketergantungan ikon tema & aset pihak ketiga | Seluruh ikon memakai Lucide Icons SVG/Blade, bebas emoji, dan aset contoh netral |
