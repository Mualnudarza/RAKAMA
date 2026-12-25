# AUDIT TOKEN VISUAL: `bpu.ub.ac.id`

- **Penanggung Jawab**: PERANCANG (Direktorat II: Teknologi & Rekayasa)
- **Target Audit**: `https://bpu.ub.ac.id/`
- **Cakupan Pengamatan**: 6 halaman archetype pada viewport Desktop (`1440px`) dan Mobile (`390px`)
- **Metode**: Inspeksi langsung DOM, *computed styles*, dan properti kustom CSS melalui peramban terautomasi (*read-only*)
- **Tanggal Dokumen**: 24 Desember 2026
- **Lokasi Berkas**: `E:\WORKSPACE\PROJECT\WEB-APPS\RAKAMA\docs\audit\VISUAL-TOKENS.md`
- **Status**: Terverifikasi dari bukti inspeksi langsung (tanpa asumsi warna atau tipografi di luar bukti)

---

## 1. Ringkasan Eksekutif

Dokumen ini merekam seluruh token visual faktual yang terdeteksi dari implementasi tema Pixfort dan override global Elementor pada `https://bpu.ub.ac.id/`. Seluruh nilai warna dinyatakan dalam kode heksadesimal pasti atau `rgba(...)` sesuai pembacaan DOM. Rasio kontras pada Bagian 8 dihitung secara matematis mengikuti rumus luminansi relatif WCAG 2.1.

Temuan utama:
1. Lapisan token terbagi menjadi tiga sumber: token tema Pixfort (`--pix-*`), skala netral abu-abu, dan override parsial token global Elementor (`#7456F1`, `#5E3FDE`, `#4D5D6D`, `#102136`).
2. Kontras pasangan teks utama dan tombol primer/sekunder memenuhi WCAG AA dan AAA (`>= 7.0:1`), tetapi sejumlah aksen terang (`#FFC220`, `#4ADE80`, `#FF6C5F`, `#FF9900`) dan teks muted `#A1A1AA` gagal WCAG AA bila dipasangkan dengan `#FFFFFF`.
3. Skala tipografi mengandalkan pasangan `"Roboto"` (sans-serif) dan `"Roboto Slab"` (serif) dengan ketidakseragaman lokal pada tag `<h4>` (`22.5px`) dibanding `<h5>` (`24px`).

---

## 2. Token Warna Faktual

### 2.1 Latar Belakang & Permukaan (*Surfaces*)

| Token / Peran | Nilai Faktual | Lokasi Teramati | Catatan |
| :--- | :--- | :--- | :--- |
| Page Background | `#FFFFFF` | Latar belakang utama seluruh halaman | Kanvas dasar dokumen |
| Light Surface (Input / Badge) | `#F4F4F5` | Field input, badge kategori, permukaan netral | Setara `gray-100` |
| Hero Dark Surface (`/unit-usaha/`) | `#050E1A` | Hero banner halaman `/unit-usaha/` | Permukaan gelap terdalam |
| Secondary Brand / Inner Hero | `#0D1C2F` | Hero banner `/hubungi-kami/` dan `/accessibility/` | Juga digunakan untuk tombol sekunder |
| Secondary Brand Hover | `#09121F` | State hover tombol `#0D1C2F` | Lebih gelap dari `#0D1C2F` |
| Secondary Brand Focus | `#020407` | State focus tombol `#0D1C2F` | Mendekati hitam murni |
| Secondary Button Text | `#DEE9F6` | Teks tombol di atas latar `#0D1C2F` | Biru-abu sangat terang |
| Primary Brand / `.btn-primary` | `#212529` | Tombol utama `.btn-primary` dan aksen merek | Abu-abu arang gelap |
| Primary Button Text | `#EFF1F3` | Teks tombol di atas latar `#212529` | Putih keabuan |
| Primary Button Hover | `#181B1E` | State hover `.btn-primary` | Lebih gelap dari `#212529` |
| Primary Button Focus | `#0A0C0D` | State focus `.btn-primary` | Hampir hitam |

### 2.2 Skala Netral Abu-Abu (*Gray Scale*)

| Level | Nilai Hex | Penggunaan Dominan pada Situs Acuan |
| :---: | :--- | :--- |
| 50 | `#FAFAFA` | Permukaan netral sangat terang |
| 100 | `#F4F4F5` | Permukaan input, badge netral |
| 200 | `#E4E4E7` | Garis tepi (*border*) default elemen |
| 300 | `#D4D4D8` | Garis tepi (*border*) sekunder / input aktif |
| 400 | `#A1A1AA` | Teks placeholder / ikon pasif (gagal AA di atas `#FFFFFF`) |
| 500 | `#71717A` | Teks sekunder / keterangan tanggal |
| 600 | `#52525B` | Teks body utama (`--pix-body-default`) |
| 700 | `#3F3F46` | Teks sub-kontras menengah |
| 800 | `#27272A` | Teks/elemen gelap sekunder |
| 900 | `#18181B` | Teks heading utama (`--pix-heading-default`) dan teks header `.is-scroll` |
| 950 | `#09090B` | Nada netral tergelap pada skala |

### 2.3 Teks & Garis Pembatas (*Text & Borders*)

| Token / Selektor | Nilai Hex | Peruntukan |
| :--- | :--- | :--- |
| `--pix-heading-default` | `#18181B` | Heading utama standar |
| Dynamic Heading | `#000000` | Judul dinamis tertentu pada builder |
| `--pix-body-default` | `#52525B` | Paragraf dan konten tubuh utama |
| `.text-body` | `#212529` | Kelas teks tubuh utilitas tema |
| Border Default | `#E4E4E7` | Batas kartu, kontainer, dan input |
| Border Secondary | `#D4D4D8` | Batas sekunder / pemisah tegas |
| Footer Divider | `#E9ECEF` | Garis pembagi horizontal pada area footer |

### 2.4 Warna Aksen Pixfort

| Nama Aksen | Nilai Hex | Pengamatan Penggunaan |
| :--- | :--- | :--- |
| Pixfort Blue | `#0389FF` | Aksen biru utama dan midpoint gradien |
| Pixfort Yellow | `#FFC220` | Lima ikon bintang blok Green Campus |
| Pixfort Green | `#4ADE80` | Aksen hijau utilitas |
| Pixfort Cyan | `#0DD3FF` | Aksen sian utilitas |
| Pixfort Red | `#FF6C5F` | Aksen merah utilitas |
| Pixfort Purple | `#873EFF` | Aksen ungu utilitas |
| Pixfort Brown | `#806D5E` | Aksen cokelat utilitas |
| Pixfort Orange | `#FF9900` | Terdeteksi pada stylesheet; kelas `.bg-orange` disembunyikan inline pada situs asli |

### 2.5 Gradien & Token Override Elementor

| Sumber | Nilai Faktual | Penggunaan / Catatan |
| :--- | :--- | :--- |
| Gradient Utility | `linear-gradient(to right, #0229ed, #0389ff, #96ceff)` | Utilitas aksen gradien horizontal |
| Legal Bar Footer | `linear-gradient(90deg, #F7F7F7 40%, #F7F7F7BF 100%)` | Latar baris legal rounded `15px` di footer |
| Elementor Global #1 | `#7456F1` | Override parsial warna global Elementor |
| Elementor Global #2 | `#5E3FDE` | Override parsial warna global Elementor |
| Elementor Global #3 | `#4D5D6D` | Override parsial warna global Elementor |
| Elementor Global #4 | `#102136` | Override parsial warna global Elementor |

### 2.6 Token Permukaan Header & Overlay

| Kondisi | Properti | Nilai Faktual |
| :--- | :--- | :--- |
| Header Awal (Top) | Teks navigasi | `#FFFFFF` |
| Header Awal (Top) | Latar container pill menu | `rgba(0,0,0,0.3)` |
| Header Scroll (`.is-scroll`) | Latar bar (*frosted glass*) | `rgba(255,255,255,0.8)` |
| Header Scroll (`.is-scroll`) | Backdrop filter | `saturate(180%) blur(20px)` |
| Header Scroll (`.is-scroll`) | Teks navigasi | `#18181B` |
| Header Scroll (`.is-scroll`) | Latar container pill menu | `rgba(0,0,0,0.1)` |
| Header Mobile | Latar topbar mobile | `#FFFFFF` |
| Banner Keberlanjutan Overlay | Opasitas overlay gelap | `0.4` normal, `0.6` saat hover |

---

## 3. Tipografi Faktual

### 3.1 Keluarga Font (*Font Families*)

| Peran | Font Stack | Bobot Terdeteksi (*Weights*) |
| :--- | :--- | :--- |
| Primary Sans-Serif | `"Roboto", Arial, Helvetica, sans-serif` | `400`, `600` |
| Secondary Serif | `"Roboto Slab", serif` | `400` hingga `700` |

### 3.2 Skala Tipografi

| Elemen / Peran | Desktop | Tablet | Mobile | Line-Height | Letter-Spacing | Weight | Catatan Audit |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `h1` Global | `60px` | - | - | `1.1 - 1.2` | - | `600` | Skala display global |
| `h1` Hero Beranda | `48px` | `36px` | `30px` | `1.1 - 1.2` | - | `600` | Responsif per breakpoint |
| `h2` Section | `45px - 48px` | - | `30px` | - | - | - | Nilai global dasar `28.8px` |
| `h3` | `36px` | - | - | - | - | - | Sub-section besar |
| `h4` | `22.5px` | - | - | - | - | - | Anomali: lebih kecil dari `h5` (`24px`) |
| `h5` | `24px` | - | - | - | - | - | Lebih besar dari `h4` pada situs asli |
| `h6` | `17.1px` | - | - | - | - | - | Sub-label kecil |
| Footer Column Heading | `14px` | - | - | - | - | - | Judul kolom tautan footer |
| Lead Text | `18px - 24px` | - | - | - | - | - | Paragraf pengantar hero/section |
| Body | `16px` | - | - | `1.8` | `-0.02em` | `400` | Paragraf utama |
| Small / `sm` | `14px` | - | - | - | - | - | Metadata sekunder, tautan menu kecil |
| Micro / `xs` | `12px` | - | - | - | - | - | Caption, badge, teks legal mikro |

---

## 4. Layout, Dimensi Kontainer, dan Spacing

| Parameter | Desktop (`1440px`) | Tablet | Mobile (`390px`) | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| Container `max-width` | `1140px` | `1024px` | `767px` | Lebar konten terpusat |
| Section Padding Vertikal | `80px` | `60px` | `30px - 40px` | Jarak napas atas-bawah antar blok |
| Hero Inner Page `padding-top` | `120px - 200px` | - | - | Ruang bebas di bawah header fixed/sticky |
| Topbar Height | `41px` | - | `46.2px` | Bar utilitas smart-sticky (mobile latar `#FFFFFF`) |
| Header Total Height (Awal) | `137px` | - | - | Topbar + bar navigasi utama |
| Header Sticky Bar Height | `76px` | - | `59px` | Bar utama saat digulir / mobile |
| Hero Slider Beranda Height | `800px` / `100vh` | - | - | Full-height viewport |
| Full-width Banner Height | `500px` | - | - | Banner Keberlanjutan & Peran Sosial |
| Promo Card Green Campus `min-height` | `350px` | - | - | Kartu promo kanan dengan radius `15px` |

---

## 5. Border Radius & Elevasi (Shadow)

### 5.1 Skala Border Radius

| Token | Nilai | Penggunaan Teramati |
| :--- | :--- | :--- |
| `radius-sm` | `2px` | Sudut mikro elemen kecil |
| `radius-normal` | `4.8px` | Sudut standar utilitas tema |
| `radius-lg` / Card | `5px` | Kartu konten dan kotak standar |
| `radius-control` | `10px` | Tombol standar dan input formulir |
| `radius-pill-container` | `15px` | Container pill menu header, promo card, legal bar footer |
| `radius-badge` | `20px` | Badge kategori pill |
| `radius-rounded` | `9999px` | Tombol kapsul penuh (`btn-rounded`) |

### 5.2 Skala Elevasi (*Box Shadow*)

| Token | Nilai CSS Faktual | Penggunaan |
| :--- | :--- | :--- |
| `shadow-sm` | `0px 1px 5px 0px rgba(0,0,0,0.15)` | Elemen ringan, kontrol mengambang kecil |
| `shadow-base` | `0px 0.125rem 0.375rem 0px rgba(0,0,0,0.05), 0px 0.5rem 1.2rem 0px rgba(0,0,0,0.1)` | Kartu artikel, dropdown, komponen terangkat |
| `shadow-lg` | `0px 0.25rem 0.5rem 0px rgba(0,0,0,0.05), 0px 1.5rem 2.2rem 0px rgba(0,0,0,0.1)` | Panel modal, promo card berpenekanan tinggi |

---

## 6. Token Transisi & Gerak (*Motion*)

| Parameter | Nilai Faktual | Penerapan |
| :--- | :--- | :--- |
| `--transition-base` | `all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1)` | Hover tombol, overlay kartu, perubahan state UI |
| Sticky Header Transition | `0.6s` | Peralihan transparan ke frosted glass `.is-scroll` |
| Marquee Logo Footer | `50s` horizontal loop | 9 logo unit, transisi `grayscale` ke penuh warna saat hover |
| Marquee Vertikal `/unit-usaha/` | Loop vertikal foto | Kolom kanan hero halaman `/unit-usaha/` |
| Overlay Banner Hover | Opasitas `0.4` ke `0.6` | Full-width banner Keberlanjutan |

---

## 7. Hierarki Lapisan Sumber Token

```mermaid
flowchart TD
    Base["Pixfort Base Theme (--pix-heading-default #18181B, --pix-body-default #52525B)"]
    Gray["Skala Netral Gray (#FAFAFA s.d. #09090B)"]
    Accent["Aksen Pixfort (#0389FF, #FFC220, #4ADE80, #0DD3FF, #FF6C5F, #873EFF, #806D5E, #FF9900)"]
    Elementor["Override Parsial Elementor (#7456F1, #5E3FDE, #4D5D6D, #102136)"]
    Brand["Permukaan & Tombol Merek (#212529, #0D1C2F, #050E1A)"]
    DOM["Computed Styles Aktual pada Halaman"]

    Base --> DOM
    Gray --> DOM
    Accent --> DOM
    Elementor -->|"Menimpa sebagian selektor"| DOM
    Brand --> DOM
```

---

## 8. Audit Rasio Kontras WCAG 2.1

Perhitungan eksak berdasarkan rumus luminansi relatif sRGB terhadap pasangan warna faktual situs acuan:

| Pasangan Elemen | Foreground | Background | Rasio | WCAG AA (4.5:1) | WCAG AAA (7.0:1) |
| :--- | :---: | :---: | :---: | :---: | :---: |
| Heading default di atas kanvas | `#18181B` | `#FFFFFF` | `17.72:1` | LULUS | LULUS |
| Dynamic heading di atas kanvas | `#000000` | `#FFFFFF` | `21.00:1` | LULUS | LULUS |
| Body default di atas kanvas | `#52525B` | `#FFFFFF` | `7.73:1` | LULUS | LULUS |
| `.text-body` di atas kanvas | `#212529` | `#FFFFFF` | `15.43:1` | LULUS | LULUS |
| Gray-500 di atas kanvas | `#71717A` | `#FFFFFF` | `4.83:1` | LULUS | AAA-Large |
| Gray-400 di atas kanvas | `#A1A1AA` | `#FFFFFF` | `2.56:1` | GAGAL | GAGAL |
| Heading di atas `#F4F4F5` | `#18181B` | `#F4F4F5` | `16.12:1` | LULUS | LULUS |
| Body di atas `#F4F4F5` | `#52525B` | `#F4F4F5` | `7.03:1` | LULUS | LULUS |
| Heading di atas `#E4E4E7` | `#18181B` | `#E4E4E7` | `13.96:1` | LULUS | LULUS |
| Heading di atas legal bar `#F7F7F7` | `#18181B` | `#F7F7F7` | `16.54:1` | LULUS | LULUS |
| Body di atas legal bar `#F7F7F7` | `#52525B` | `#F7F7F7` | `7.22:1` | LULUS | LULUS |
| `.btn-primary` normal | `#EFF1F3` | `#212529` | `13.62:1` | LULUS | LULUS |
| `.btn-primary` hover | `#EFF1F3` | `#181B1E` | `15.27:1` | LULUS | LULUS |
| `.btn-primary` focus | `#EFF1F3` | `#0A0C0D` | `17.31:1` | LULUS | LULUS |
| Tombol sekunder normal | `#DEE9F6` | `#0D1C2F` | `13.96:1` | LULUS | LULUS |
| Tombol sekunder hover | `#DEE9F6` | `#09121F` | `15.29:1` | LULUS | LULUS |
| Tombol sekunder focus | `#DEE9F6` | `#020407` | `16.71:1` | LULUS | LULUS |
| Teks putih pada hero `#0D1C2F` | `#FFFFFF` | `#0D1C2F` | `17.15:1` | LULUS | LULUS |
| Teks putih pada hero `#050E1A` | `#FFFFFF` | `#050E1A` | `19.37:1` | LULUS | LULUS |
| Teks putih pada Pixfort Blue | `#FFFFFF` | `#0389FF` | `3.48:1` | AA-Large | GAGAL |
| Teks `#18181B` pada Pixfort Blue | `#18181B` | `#0389FF` | `5.08:1` | LULUS | AAA-Large |
| Teks putih pada Pixfort Yellow | `#FFFFFF` | `#FFC220` | `1.62:1` | GAGAL | GAGAL |
| Teks `#18181B` pada Pixfort Yellow | `#18181B` | `#FFC220` | `10.96:1` | LULUS | LULUS |
| Teks putih pada Pixfort Green | `#FFFFFF` | `#4ADE80` | `1.74:1` | GAGAL | GAGAL |
| Teks `#18181B` pada Pixfort Green | `#18181B` | `#4ADE80` | `10.17:1` | LULUS | LULUS |
| Teks putih pada Pixfort Red | `#FFFFFF` | `#FF6C5F` | `2.78:1` | GAGAL | GAGAL |
| Teks `#18181B` pada Pixfort Red | `#18181B` | `#FF6C5F` | `6.38:1` | LULUS | AAA-Large |
| Teks `#18181B` pada Pixfort Cyan | `#18181B` | `#0DD3FF` | `9.94:1` | LULUS | LULUS |
| Teks putih pada Pixfort Orange | `#FFFFFF` | `#FF9900` | `2.14:1` | GAGAL | GAGAL |
| Teks `#18181B` pada Pixfort Orange | `#18181B` | `#FF9900` | `8.27:1` | LULUS | LULUS |
| Teks putih pada Pixfort Purple | `#FFFFFF` | `#873EFF` | `5.04:1` | LULUS | AAA-Large |
| Teks putih pada Pixfort Brown | `#FFFFFF` | `#806D5E` | `4.92:1` | LULUS | AAA-Large |
| Teks putih pada Elementor `#7456F1` | `#FFFFFF` | `#7456F1` | `4.83:1` | LULUS | AAA-Large |
| Teks putih pada Elementor `#5E3FDE` | `#FFFFFF` | `#5E3FDE` | `6.48:1` | LULUS | AAA-Large |
| Teks putih pada Elementor `#4D5D6D` | `#FFFFFF` | `#4D5D6D` | `6.77:1` | LULUS | AAA-Large |
| Teks putih pada Elementor `#102136` | `#FFFFFF` | `#102136` | `16.24:1` | LULUS | LULUS |

---

## 9. Anomali Visual untuk Dikoreksi pada RAKAMA

1. **Inversi hierarki `h4` vs `h5`**: Pada situs acuan, `h4` (`22.5px`) lebih kecil dari `h5` (`24px`). Pada `DESIGN-SYSTEM.md` RAKAMA, urutan ukuran ditetapkan monoton menurun.
2. **Override ganda Pixfort vs Elementor**: Empat token global Elementor (`#7456F1`, `#5E3FDE`, `#4D5D6D`, `#102136`) hidup berdampingan dengan palet Pixfort dan menciptakan ambiguitas peran. Pada RAKAMA, setiap token wajib dipetakan ke satu peran tunggal tanpa duplikasi.
3. **Aturan inline tersembunyi pada `.bg-orange`**: Kelas `#FF9900` disembunyikan melalui gaya inline di situs asli; jangan dipakai sebagai latar teks `#FFFFFF` karena kontrasnya hanya `2.14:1`.
4. **Kepatuhan kontras badge & muted text**: Untuk teks sekunder yang terbaca, wajib gunakan `#71717A` (`4.83:1`) atau `#52525B` (`7.73:1`), bukan `#A1A1AA` (`2.56:1`). Untuk badge `#FFC220`, `#4ADE80`, `#FF6C5F`, `#0DD3FF`, dan `#0389FF`, wajib gunakan teks `#18181B`.
