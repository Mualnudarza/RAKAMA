# Audit Inventaris Sitemap dan Struktur Rute Publik: `bpu.ub.ac.id`

- **Target Audit**: `https://bpu.ub.ac.id/` (Badan Pengelola Usaha Universitas Brawijaya)
- **Tanggal Audit**: 24 Desember 2026
- **Metode**: Permintaan HTTP GET publik baca-saja (*read-only*, tanpa REA, tanpa melewati/mem-bypass anti-bot atau CAPTCHA)
- **Lokasi Dokumen**: `E:\WORKSPACE\PROJECT\WEB-APPS\RAKAMA\docs\audit\SITEMAP-INVENTORY.md`
- **Status Cakupan**: Parsial terverifikasi (berhasil: `robots.txt`, `sitemap.xml`, dan HTML beranda; tertahan Cloudflare Managed Challenge pada 9 sub-sitemap XML dan `sitemap.rss`)

---

## 1. Ringkasan Eksekutif dan Statistik Pasti

Pengambilan data dilakukan terhadap berkas konfigurasi perayapan publik (`robots.txt`), indeks sitemap (`sitemap.xml`, `sitemap_index.xml`, `wp-sitemap.xml`), seluruh sub-sitemap terdaftar, serta HTML beranda (`https://bpu.ub.ac.id/`).

| Indikator | Nilai | Keterangan |
| :--- | ---: | :--- |
| Endpoint indeks/konfigurasi diuji | 5 | `robots.txt`, `sitemap.xml`, `sitemap_index.xml`, `wp-sitemap.xml`, `/` |
| Endpoint indeks/konfigurasi berhasil (HTTP 200) | 5 | Seluruhnya merespons normal melalui Cloudflare |
| Sub-sitemap terdaftar pada `sitemap.xml` | 9 | Dihasilkan oleh All in One SEO v5.0.7 |
| Sitemap tambahan pada `robots.txt` | 1 | `https://bpu.ub.ac.id/sitemap.rss` |
| Sub-sitemap + RSS berhasil diunduh | 0 | Seluruh 10 URL mengembalikan HTTP 403 (`Cf-Mitigated: challenge`) |
| Total entri `<a>` pada HTML beranda | 115 | Mencakup navigasi desktop, navigasi mobile, konten utama, topbar, dan footer |
| Tautan jangkar kosong (`#`) | 7 | Termasuk 2 menu induk (`TATA KELOLA & LAPORAN`, `KEMITRAAN`) |
| URL internal kanonikal teridentifikasi dari beranda | 29 | Tanpa fragmen `#...` dan setelah normalisasi *trailing slash* |
| URL internal unik dengan fragmen/varian slash | 35 | Mencakup 5 *fragment anchor* dan 1 varian `/blog` tanpa *trailing slash* |
| Tautan proteksi email Cloudflare | 1 | `/cdn-cgi/l/email-protection#...` (`Report a Vulnerability`) |
| Tautan skema telepon (`tel:`) | 1 | `tel:(+62)851-7686-0680` |
| URL eksternal unik teridentifikasi | 6 | 4 subdomain UB/layanan + 2 media sosial/pesan instan |
| Jumlah archetype halaman teridentifikasi | 10 | 9 archetype HTML + 1 archetype dokumen PDF |

> **Catatan Kejujuran Cakupan**: Seluruh sub-sitemap XML dan `sitemap.rss` berada di balik tantangan anti-bot Cloudflare (`Cf-Mitigated: challenge`, `CF-RAY: a6eee1628b4efd2b-SIN`). Sesuai prinsip kepatuhan akses, audit ini tidak melakukan *bypass* CAPTCHA/anti-bot. Oleh sebab itu, daftar URL dan jumlah per archetype di bawah merepresentasikan **inventaris publik yang terverifikasi secara langsung dari HTML beranda, struktur menu navigasi, dan footer**, bukan populasi penuh seluruh posting/halaman dalam basis data WordPress.

---

## 2. Hasil Pemeriksaan `robots.txt` dan Kebijakan Akses

### 2.1 Ringkasan Respons HTTP

| URL yang Diminta | URL Akhir | Status | Ukuran | Content-Type | Server | Header Tambahan |
| :--- | :--- | :---: | ---: | :--- | :--- | :--- |
| `https://bpu.ub.ac.id/robots.txt` | `https://bpu.ub.ac.id/robots.txt` | 200 | 2.222 byte | `text/plain; charset=utf-8` | `cloudflare` | - |
| `https://bpu.ub.ac.id/sitemap.xml` | `https://bpu.ub.ac.id/sitemap.xml` | 200 | 1.782 byte | `text/xml; charset=UTF-8` | `cloudflare` | `X-Robots-Tag: noindex, follow` |
| `https://bpu.ub.ac.id/sitemap_index.xml` | `https://bpu.ub.ac.id/sitemap.xml` | 200 | 1.782 byte | `text/xml; charset=UTF-8` | `cloudflare` | `X-Robots-Tag: noindex, follow` |
| `https://bpu.ub.ac.id/wp-sitemap.xml` | `https://bpu.ub.ac.id/sitemap.xml` | 200 | 1.782 byte | `text/xml; charset=UTF-8` | `cloudflare` | `X-Robots-Tag: noindex, follow` |
| `https://bpu.ub.ac.id/` | `https://bpu.ub.ac.id/` | 200 | 252.435 byte | `text/html; charset=UTF-8` | `cloudflare` | - |

### 2.2 Temuan Isi `robots.txt`

Berkas `robots.txt` terdiri atas dua bagian utama:

1. **Blok Cloudflare Managed Content** (baris 1-78):
   - Menetapkan aturan umum `User-agent: *` dengan sinyal konten `Content-Signal: search=yes,ai-train=yes,use=reference` dan `Allow: /`.
   - Mencantumkan reservasi hak sesuai *Article 4 of the European Union Directive 2019/790*.
   - Memblokir (`Disallow: /`) **15 pengenal `User-agent` agen AI/fetcher** dalam **14 blok aturan**: `Perplexity-User`, `FireCrawl`, `FirecrawlAgent`, `Claude-User`, `ChatGPT-User`, `Google-Agent`, `Google-GeminiNotebook`, `Google-NotebookLM`, `MistralAI-User`, `Kimi-User`, `Amzn-User`, `meta-externalfetcher`, `Retool`, `Instapaper`, dan `ChathiveCrawler`.
2. **Blok Standar WordPress** (baris 80-85):
   - `User-agent: *`
   - `Disallow: /wp-admin/`
   - `Allow: /wp-admin/admin-ajax.php`
   - `Sitemap: https://bpu.ub.ac.id/sitemap.xml`
   - `Sitemap: https://bpu.ub.ac.id/sitemap.rss`

---

## 3. Inventaris Indeks Sitemap dan Status Sub-Sitemap

Indeks `https://bpu.ub.ac.id/sitemap.xml` dihasilkan secara dinamis pada `24 Desember 2026 pukul 17:21` oleh plugin **All in One SEO v5.0.7**. Seluruh jalur alternatif (`sitemap_index.xml` dan `wp-sitemap.xml`) dialihkan secara otomatis ke `sitemap.xml`.

| No | Sub-Sitemap / Feed | Tipe Konten WordPress | `lastmod` pada Indeks (UTC) | Status Pengambilan | Jumlah URL Terambil | Catatan Teknis |
| :---: | :--- | :--- | :--- | :---: | :---: | :--- |
| 1 | `https://bpu.ub.ac.id/post-sitemap.xml` | Post (`post` - Berita/Artikel) | `2026-12-22T08:36:10+00:00` | HTTP 403 | 0 | `Cf-Mitigated: challenge` (Cloudflare) |
| 2 | `https://bpu.ub.ac.id/page-sitemap.xml` | Page (`page` - Halaman Statis) | `2026-11-17T02:12:07+00:00` | HTTP 403 | 0 | `Cf-Mitigated: challenge` (Cloudflare) |
| 3 | `https://bpu.ub.ac.id/pixpopup-sitemap.xml` | CPT Tema (`pixpopup`) | `2026-10-28T10:18:16+00:00` | HTTP 403 | 0 | CPT internal PixFort terekspos di sitemap |
| 4 | `https://bpu.ub.ac.id/pixfooter-sitemap.xml` | CPT Tema (`pixfooter`) | `2026-07-13T04:41:58+00:00` | HTTP 403 | 0 | CPT internal PixFort terekspos di sitemap |
| 5 | `https://bpu.ub.ac.id/pixfort_template-sitemap.xml` | CPT Tema (`pixfort_template`) | `2026-07-12T16:00:09+00:00` | HTTP 403 | 0 | CPT internal PixFort terekspos di sitemap |
| 6 | `https://bpu.ub.ac.id/post-archive-sitemap.xml` | Arsip Post / Blog | `2026-07-13T04:41:58+00:00` | HTTP 403 | 0 | `Cf-Mitigated: challenge` (Cloudflare) |
| 7 | `https://bpu.ub.ac.id/category-sitemap.xml` | Taksonomi Kategori (`category`) | `2026-12-22T08:36:10+00:00` | HTTP 403 | 0 | `Cf-Mitigated: challenge` (Cloudflare) |
| 8 | `https://bpu.ub.ac.id/post_tag-sitemap.xml` | Taksonomi Tag (`post_tag`) | `2026-12-22T08:36:10+00:00` | HTTP 403 | 0 | `Cf-Mitigated: challenge` (Cloudflare) |
| 9 | `https://bpu.ub.ac.id/pixfort_template_type-sitemap.xml` | Taksonomi CPT (`pixfort_template_type`) | `2026-07-12T16:00:09+00:00` | HTTP 403 | 0 | Taksonomi internal PixFort terekspos di sitemap |
| 10 | `https://bpu.ub.ac.id/sitemap.rss` | Feed RSS Sitemap (`robots.txt`) | Tidak tersedia | HTTP 403 | 0 | `Cf-Mitigated: challenge` (Cloudflare) |

### 3.1 Bukti Diagnostik Blokir Cloudflare

Sampel respons pada `https://bpu.ub.ac.id/post-sitemap.xml`:
- **Status HTTP**: `403 Forbidden`
- **Header Kunci**: `Server: cloudflare`, `Cf-Mitigated: challenge`, `CF-RAY: a6eee1628b4efd2b-SIN`
- **Judul HTML**: `<title>Just a moment...</title>`
- **Content-Security-Policy**: memuat `https://challenges.cloudflare.com`
- **Dampak**: Isi XML sub-sitemap dan feed RSS tidak dapat diparsing secara otomatis tanpa menyelesaikan tantangan interaktif Cloudflare di peramban.

### 3.2 Korelasi `lastmod` Indeks dengan Tanggal pada Beranda

- `post-sitemap.xml` memiliki `lastmod` `2026-12-22T08:36:10+00:00` (berkorespondensi dengan artikel terbaru di beranda tertanggal `December 22, 2026`, yaitu berita *benchmarking* RSH Dinas Peternakan Provinsi Jawa Timur ke RSHP UB).
- `page-sitemap.xml` memiliki `lastmod` `2026-11-17T02:12:07+00:00` (berkorespondensi persis dengan `dateModified` pada JSON-LD beranda yaitu `2026-11-17T09:12:07+07:00`).

---

## 4. Diagram Arsitektur Sitemap dan Hierarki Rute Publik

### 4.1 Diagram Alur Indeks Sitemap dan Status Akses

```mermaid
flowchart TD
    Root["https://bpu.ub.ac.id/"]
    Robots["robots.txt (HTTP 200)"]
    SM["sitemap.xml - AIOSEO v5.0.7 (HTTP 200)"]
    Alt1["sitemap_index.xml (redirect ke sitemap.xml)"]
    Alt2["wp-sitemap.xml (redirect ke sitemap.xml)"]
    RSS["sitemap.rss (HTTP 403 Challenge)"]

    Root --> Robots
    Robots --> SM
    Robots --> RSS
    Alt1 --> SM
    Alt2 --> SM

    SM --> P1["post-sitemap.xml (HTTP 403)"]
    SM --> P2["page-sitemap.xml (HTTP 403)"]
    SM --> P3["post-archive-sitemap.xml (HTTP 403)"]
    SM --> P4["category-sitemap.xml (HTTP 403)"]
    SM --> P5["post_tag-sitemap.xml (HTTP 403)"]
    SM --> C1["pixpopup-sitemap.xml (HTTP 403 - Internal CPT)"]
    SM --> C2["pixfooter-sitemap.xml (HTTP 403 - Internal CPT)"]
    SM --> C3["pixfort_template-sitemap.xml (HTTP 403 - Internal CPT)"]
    SM --> C4["pixfort_template_type-sitemap.xml (HTTP 403 - Internal Tax)"]
```

### 4.2 Diagram Hierarki Rute Terverifikasi dari HTML Beranda

```mermaid
flowchart LR
    Home["/ (Beranda - Page ID 3760)"]

    Home --> Profil["/profil/"]
    Profil --> PVisi["#visi-misi"]
    Profil --> PTupoksi["#tugas-pokok-dan-fungsi"]
    Profil --> PPeran["#peran-dan-nilai-dasar"]
    Profil --> PNilai["#nilai-organisasi"]
    Home --> SDM["/sumber-daya-manusia/"]
    Home --> Renstra["/rencana-strategis/"]
    Home --> SOP["/standar-operasional-prosedur/"]
    Home --> Compro["Company-Profil-BPU-UB-2026.pdf"]

    Home --> Unit["/unit-usaha/"]
    Unit --> UnitBH["/unit-usaha-berbadan-hukum/"]
    Unit --> UnitNBH["/unit-usaha-non-badan-hukum/"]
    UnitNBH --> UKK["#unit-kerja-khusus"]
    Unit --> Sarpras["/sumber-daya-sarana-prasarana/"]

    Home --> Blog["/blog/"]
    Blog --> Posts["11 Detail Artikel (/{post-slug}/)"]
    Blog --> Cats["3 Arsip Kategori (/category/{slug}/)"]

    Home --> Kontak["/hubungi-kami/"]
    Home --> Legal["/terms-of-use/"]
    Home --> A11y["/accessibility/"]
    Home --> Priv["/?page_id=3&preview=true (Bug Preview)"]

    Home --> Ext1["greencampus.ub.ac.id"]
    Home --> Ext2["yayasan.ub.ac.id"]
    Home --> Ext3["ikm.ub.ac.id (Survei SKM UB)"]
    Home --> Ext4["instagram.com/bpu.brawijaya"]
    Home --> Ext5["api.whatsapp.com (6285176860680)"]
```

---

## 5. Pengelompokan Archetype Template Halaman Dinamis

Seluruh 29 URL internal kanonikal yang terverifikasi dari HTML beranda dikelompokkan ke dalam **10 archetype template**:

| No | Archetype Template | Pola URL | Jumlah URL | Contoh / Rincian URL | Sumber Terverifikasi |
| :---: | :--- | :--- | :---: | :--- | :--- |
| 1 | Home / Beranda | `/` | 1 | `https://bpu.ub.ac.id/` | HTTP 200, `page-id-3760`, JSON-LD |
| 2 | Halaman Statis Profil & Tata Kelola | `/{slug}/` | 4 | `/profil/`, `/sumber-daya-manusia/`, `/rencana-strategis/`, `/standar-operasional-prosedur/` | Header, Footer |
| 3 | Direktori & Kategori Unit Usaha / Aset | `/{slug}/` | 4 | `/unit-usaha/`, `/unit-usaha-berbadan-hukum/`, `/unit-usaha-non-badan-hukum/`, `/sumber-daya-sarana-prasarana/` | Header, Footer, Body |
| 4 | Arsip Berita / Blog | `/blog/` | 1 | `https://bpu.ub.ac.id/blog/` (varian non-slash: `/blog`) | Header, Footer, Body |
| 5 | Detail Artikel / Berita (*Single Post*) | `/{post-slug}/` | 11 | 10 kartu pada `BPU Updates` + 1 CTA `Jelajahi Inisiatif Kami` | Body |
| 6 | Arsip Kategori | `/category/{slug}/` | 3 | `/category/berita-2/`, `/category/news/`, `/category/articles/` | Body (`BPU Updates`) |
| 7 | Hubungi Kami / Kontak | `/hubungi-kami/` | 1 | `https://bpu.ub.ac.id/hubungi-kami/` | Header |
| 8 | Aksesibilitas | `/accessibility/` | 1 | `https://bpu.ub.ac.id/accessibility/` | Footer |
| 9 | Legal / Terms / Privacy | `/{slug}/` atau query | 2 | `/terms-of-use/`, `/?page_id=3&preview=true` | Footer |
| 10 | Dokumen Publik (PDF) | `/wp-content/uploads/{tahun}/{bulan}/{file}.pdf` | 1 | `/wp-content/uploads/2026/10/Company-Profil-BPU-UB-2026.pdf` | Header Mega Menu |
| | **Total URL Internal Kanonikal** | | **29** | **Seluruh URL internal terverifikasi dari HTML beranda** | |

Catatan archetype tambahan yang **terdeteksi di indeks sitemap tetapi belum dapat dihitung atau diinspeksi**:
- **Detail Unit Usaha individual**: tidak ada tautan langsung ke halaman detail per unit usaha (seperti RSGM, RSHP, UB Hotel, atau unit lainnya) dari HTML beranda; seluruh navigasi mengarah ke halaman pengelompokan (`/unit-usaha-berbadan-hukum/`, `/unit-usaha-non-badan-hukum/`, `/sumber-daya-sarana-prasarana/`). Keberadaan halaman detail per unit baru dapat dipastikan setelah `page-sitemap.xml` dapat diakses.
- **Arsip Tag (`post_tag`)**: terdaftar pada `post_tag-sitemap.xml` (HTTP 403).
- **CPT Internal Tema PixFort**: `pixpopup`, `pixfooter`, `pixfort_template`, dan taksonomi `pixfort_template_type` terdaftar pada indeks sitemap (HTTP 403).

---

## 6. Inventaris Lengkap Seluruh URL Terverifikasi

### 6.1 Halaman Statis, Direktori, Arsip, dan Utilitas (14 URL)

| No | URL Kanonikal | Archetype | Fragmen / Varian Terdeteksi | `lastmod` (Jika Tersedia) | Lokasi Tautan |
| :---: | :--- | :--- | :--- | :--- | :--- |
| 1 | `https://bpu.ub.ac.id/` | Home / Beranda | - | `2026-11-17T09:12:07+07:00` (JSON-LD) | Logo Header |
| 2 | `https://bpu.ub.ac.id/profil/` | Halaman Statis Profil | `#visi-misi`, `#tugas-pokok-dan-fungsi`, `#peran-dan-nilai-dasar`, `#nilai-organisasi` | Tidak tersedia di HTML | Header, Footer |
| 3 | `https://bpu.ub.ac.id/sumber-daya-manusia/` | Halaman Statis Profil | - | Tidak tersedia di HTML | Header, Footer (2 label) |
| 4 | `https://bpu.ub.ac.id/rencana-strategis/` | Halaman Statis Tata Kelola | - | Tidak tersedia di HTML | Footer |
| 5 | `https://bpu.ub.ac.id/standar-operasional-prosedur/` | Halaman Statis Tata Kelola | - | Tidak tersedia di HTML | Header, Footer (2 label) |
| 6 | `https://bpu.ub.ac.id/unit-usaha/` | Direktori Unit Usaha | - | Tidak tersedia di HTML | Header, Body |
| 7 | `https://bpu.ub.ac.id/unit-usaha-berbadan-hukum/` | Direktori Unit Usaha | - | Tidak tersedia di HTML | Header, Footer |
| 8 | `https://bpu.ub.ac.id/unit-usaha-non-badan-hukum/` | Direktori Unit Usaha | `#unit-kerja-khusus` | Tidak tersedia di HTML | Header, Footer (2 label) |
| 9 | `https://bpu.ub.ac.id/sumber-daya-sarana-prasarana/` | Direktori Aset & Infrastruktur | - | Tidak tersedia di HTML | Header, Footer, Body |
| 10 | `https://bpu.ub.ac.id/blog/` | Arsip Berita / Blog | `https://bpu.ub.ac.id/blog` (tanpa slash) | Tidak tersedia di HTML | Header, Footer, Body |
| 11 | `https://bpu.ub.ac.id/hubungi-kami/` | Hubungi Kami / Kontak | - | Tidak tersedia di HTML | Header |
| 12 | `https://bpu.ub.ac.id/accessibility/` | Aksesibilitas | - | Tidak tersedia di HTML | Footer |
| 13 | `https://bpu.ub.ac.id/terms-of-use/` | Legal / Terms | - | Tidak tersedia di HTML | Footer |
| 14 | `https://bpu.ub.ac.id/?page_id=3&preview=true` | Legal / Privacy (Bug Preview) | Parameter query draft preview | Tidak tersedia di HTML | Footer |

### 6.2 Arsip Kategori (3 URL)

| No | URL Kanonikal | Nama Kategori di UI | Catatan |
| :---: | :--- | :--- | :--- |
| 1 | `https://bpu.ub.ac.id/category/berita-2/` | `Berita` | Slug memakai akhiran `-2` (indikasi konflik slug sebelumnya) |
| 2 | `https://bpu.ub.ac.id/category/news/` | `News` | Kategori berbahasa Inggris bercampur dengan Bahasa Indonesia |
| 3 | `https://bpu.ub.ac.id/category/articles/` | `Articles` | Kategori berbahasa Inggris bercampur dengan Bahasa Indonesia |

### 6.3 Detail Artikel / Berita yang Tertaut di Beranda (11 URL)

| No | URL Artikel | Judul / Label Tautan | Tanggal Tayang (DOM) | Kategori | Posisi di Beranda |
| :---: | :--- | :--- | :--- | :--- | :--- |
| 1 | `https://bpu.ub.ac.id/dari-kampus-ke-arena-global-strategi-memperkuat-unit-bisnis-di-tengah-persaingan-dunia/` | Jelajahi Inisiatif Kami | Tidak tercantum di beranda | Tidak tercantum | CTA Hero / Section |
| 2 | `https://bpu.ub.ac.id/rsh-dinas-peternakan-provinsi-jawa-timur-lakukan-benchmarking-ke-rshp-ub-pelajari-pengembangan-layanan-kesehatan-hewan/` | RSH Dinas Peternakan Provinsi Jawa Timur Lakukan Benchmarking ke RSHP UB, Pelajari Pengembangan Layanan Kesehatan Hewan | 22 Desember 2026 | `Berita`, `News` | BPU Updates #1 |
| 3 | `https://bpu.ub.ac.id/bpu-ub-dan-pasinbis-unair-berbagi-pengalaman-pengelolaan-usaha/` | BPU UB dan PASINBIS UNAIR Berbagi Pengalaman Pengelolaan Usaha | 17 November 2026 | `Berita` | BPU Updates #2 |
| 4 | `https://bpu.ub.ac.id/hari-batik-nasional-ketika-selembar-kain-menjadi-cerita-tentang-indonesia/` | Hari Batik Nasional: Ketika Selembar Kain Menjadi Cerita tentang Indonesia | 2 Oktober 2026 | `Articles`, `Berita` | BPU Updates #3 |
| 5 | `https://bpu.ub.ac.id/bpu-ub-gelar-rapat-kerja-2026-evaluasi-kinerja-dan-perkuat-strategi-pengembangan-unit-usaha/` | BPU UB Gelar Rapat Kerja 2026, Evaluasi Kinerja dan Perkuat Strategi Pengembangan Unit Usaha | 7 September 2026 | `Berita` | BPU Updates #4 |
| 6 | `https://bpu.ub.ac.id/meriahkan-hut-ke-81-ri-bpu-ub-hadirkan-semarak-bhinneka-nusantara-dalam-kirab-kemerdekaan/` | Meriahkan HUT ke-81 RI, BPU UB Hadirkan Semarak Bhinneka Nusantara dalam Kirab Kemerdekaan | 20 Agustus 2026 | `Articles`, `Berita`, `News` | BPU Updates #5 |
| 7 | `https://bpu.ub.ac.id/bisnis-berkelanjutan-investasi-masa-depan-bukan-sekadar-tren/` | Bisnis Berkelanjutan: Investasi Masa Depan, Bukan Sekadar Tren | 3 Juli 2026 | `Berita` | BPU Updates #6 |
| 8 | `https://bpu.ub.ac.id/seminar-bye-9-to-5-hello-wfa-berhasil-digelar-peserta-antusias-mengenal-peluang-kerja-remote-global/` | Seminar "BYE 9-TO-5, HELLO WFA" Berhasil Digelar, Peserta Antusias Mengenal Peluang Kerja Remote Global | 26 Juni 2026 | `Berita` | BPU Updates #7 |
| 9 | `https://bpu.ub.ac.id/waspada-hantavirus-kenali-gejala-penyebab-dan-cara-pencegahannya/` | Waspada Hantavirus: Kenali Gejala, Penyebab, dan Cara Pencegahannya | 13 Mei 2026 | `Berita` | BPU Updates #8 |
| 10 | `https://bpu.ub.ac.id/menjajaki-kolaborasi-teknologi-kunjungan-bpu-ub-ke-gamatechno-ugm/` | Menjajaki Kolaborasi Teknologi: Kunjungan BPU UB ke Gamatechno UGM | 23 April 2026 | `Berita` | BPU Updates #9 |
| 11 | `https://bpu.ub.ac.id/halal-bihalal-bpu-ub-2026-bersinergi-dalam-silaturahmi-bertumbuh-dalam-keberkahan/` | Halal Bihalal BPU UB 2026: Bersinergi dalam Silaturahmi, Bertumbuh dalam Keberkahan | 8 April 2026 | `Berita` | BPU Updates #10 |

### 6.4 Dokumen Publik dan Endpoint Khusus (3 Entri)

| No | URL / Skema | Jenis | Keterangan |
| :---: | :--- | :--- | :--- |
| 1 | `https://bpu.ub.ac.id/wp-content/uploads/2026/10/Company-Profil-BPU-UB-2026.pdf` | Dokumen PDF | Company Profile BPU UB 2026 (ditautkan di Mega Menu `PROFIL`) |
| 2 | `/cdn-cgi/l/email-protection#781a080d380d1a56191b56111c` | Email terproteksi Cloudflare | Tautan `Report a Vulnerability` pada footer |
| 3 | `tel:(+62)851-7686-0680` | Skema telepon | Nomor layanan pada topbar |

### 6.5 Tautan Eksternal dan Subdomain UB (6 URL)

| No | URL Eksternal | Label / Konteks | Lokasi | Catatan |
| :---: | :--- | :--- | :--- | :--- |
| 1 | `https://greencampus.ub.ac.id/` | `Green Campus` / `Tentang Green Campus` | Footer, Body | Subdomain UB |
| 2 | `https://greencampus.ub.ac.id/pendampingan/` | `Pendampingan SDGs` | Body | Subdomain UB |
| 3 | `https://yayasan.ub.ac.id/` | `Program Sosial` | Body | Subdomain UB |
| 4 | `https://ikm.ub.ac.id//survei/?data=eyJpZF91bml0IjoiNzQ1IiwidW5pdF9ha3RpZiI6IkJhZGFuIFBlbmdlbG9sYSBVc2FoYSJ9` | `Survei Kepuasan Masyarakat (SKM) UB` | Topbar | Terdapat *double slash* (`//survei/`) |
| 5 | `https://www.instagram.com/bpu.brawijaya` | Ikon Instagram | Topbar | Media sosial resmi (juga `sameAs` di JSON-LD) |
| 6 | `https://api.whatsapp.com/send?phone=6285176860680` | Ikon WhatsApp | Topbar | Kanal pesan instan resmi |

---

## 7. Struktur Menu Navigasi Utama dan Footer

### 7.1 Topbar (Di Atas `<header id="masthead">`)

- Lokasi statis: `Malang`
- Telepon: `(+62) 851-7686-0680` (`tel:(+62)851-7686-0680`)
- Ikon Instagram: `https://www.instagram.com/bpu.brawijaya`
- Ikon WhatsApp: `https://api.whatsapp.com/send?phone=6285176860680`
- Tautan eksternal: `Survei Kepuasan Masyarakat (SKM) UB` (`https://ikm.ub.ac.id//survei/?data=...`)

### 7.2 Menu Navigasi Utama (Header Desktop & Mobile)

Struktur item menu identik antara desktop (`#menu-original-menu-2026`, `header#masthead`) dan mobile (`#menu-original-menu-2027`, `header#mobile_head`):

1. **PROFIL** -> `https://bpu.ub.ac.id/profil/`
   - Tentang BPU -> `https://bpu.ub.ac.id/profil/`
   - Visi & Misi -> `https://bpu.ub.ac.id/profil/#visi-misi`
   - Tugas Pokok & Fungsi -> `https://bpu.ub.ac.id/profil/#tugas-pokok-dan-fungsi`
   - Peran & Ruang Lingkup -> `https://bpu.ub.ac.id/profil/#peran-dan-nilai-dasar`
   - Nilai-Nilai Organisasi -> `https://bpu.ub.ac.id/profil/#nilai-organisasi`
   - Sumber Daya Manusia -> `https://bpu.ub.ac.id/sumber-daya-manusia/`
   - Tentang BPU UB / Download COMPRO BPU -> `https://bpu.ub.ac.id/wp-content/uploads/2026/10/Company-Profil-BPU-UB-2026.pdf`
2. **UNIT USAHA** -> `https://bpu.ub.ac.id/unit-usaha/`
   - Badan Hukum (PT & Yayasan) -> `https://bpu.ub.ac.id/unit-usaha-berbadan-hukum/`
   - Non-Badan Hukum (UKK) -> `https://bpu.ub.ac.id/unit-usaha-non-badan-hukum/`
   - Sumber Daya Sarana & Prasarana (Lihat Selengkapnya) -> `https://bpu.ub.ac.id/sumber-daya-sarana-prasarana/`
3. **TATA KELOLA & LAPORAN** -> `#` *(tautan kosong/induk non-navigabel)*
   - Standard Operating Procedure (SOP) -> `https://bpu.ub.ac.id/standar-operasional-prosedur/`
4. **BERITA** -> `https://bpu.ub.ac.id/blog/`
5. **KEMITRAAN** -> `#` *(tautan kosong dan tidak memiliki submenu)*
6. **KONTAK** -> `https://bpu.ub.ac.id/hubungi-kami/`

### 7.3 Struktur Footer (`<footer id="pix-page-footer">`)

Tagline merek: *Mengelola lebih dari 15+ unit usaha Universitas Brawijaya*

| Kolom Footer | Label Item | Target URL | Status Tautan |
| :--- | :--- | :--- | :--- |
| **TENTANG BPU** | Sekilas BPU UB | `https://bpu.ub.ac.id/profil/` | Aktif |
| | Visi, Misi & Nilai | `https://bpu.ub.ac.id/profil/#visi-misi` | Aktif (fragmen) |
| | Struktur Organisasi | `https://bpu.ub.ac.id/sumber-daya-manusia/` | Aktif (duplikat target) |
| | Sumber Daya Manusia | `https://bpu.ub.ac.id/sumber-daya-manusia/` | Aktif (duplikat target) |
| | Aset & Infrastruktur | `https://bpu.ub.ac.id/sumber-daya-sarana-prasarana/` | Aktif |
| **UNIT** | Unit Usaha Berbadan Hukum | `https://bpu.ub.ac.id/unit-usaha-berbadan-hukum/` | Aktif |
| | Unit Usaha Non-Badan Hukum | `https://bpu.ub.ac.id/unit-usaha-non-badan-hukum/` | Aktif |
| | Unit Kerja Khusus (UKK) | `https://bpu.ub.ac.id/unit-usaha-non-badan-hukum/#unit-kerja-khusus` | Aktif (fragmen) |
| **KINERJA & KEUANGAN** | Laporan Keuangan | *(tidak ada tag `<a>`)* | Teks statis tanpa tautan |
| | Kontribusi PNBP | *(tidak ada tag `<a>`)* | Teks statis tanpa tautan |
| | Tata Kelola & Kepatuhan | `https://bpu.ub.ac.id/standar-operasional-prosedur/` | Aktif (duplikat target) |
| **KEBERLANJUTAN** | Renstra 2024-2028 | `https://bpu.ub.ac.id/rencana-strategis/` | Aktif |
| | Manajemen Resiko | `https://bpu.ub.ac.id/standar-operasional-prosedur/` | Aktif (duplikat target, ejaan tidak baku) |
| | Kolaborasi Sinergi | *(tidak ada tag `<a>`)* | Teks statis tanpa tautan |
| | Green Campus | `https://greencampus.ub.ac.id/` | Aktif (eksternal subdomain UB) |
| **INFORMASI & LAYANAN** | Berita & Publikasi | `https://bpu.ub.ac.id/blog/` | Aktif |
| | Dokumen Resmi | *(tidak ada tag `<a>`)* | Teks statis tanpa tautan |
| **Baris Legal / Utilitas** | Terms Of Use | `https://bpu.ub.ac.id/terms-of-use/` | Aktif |
| | Accessibility | `https://bpu.ub.ac.id/accessibility/` | Aktif |
| | Privacy & Cookies Notice | `https://bpu.ub.ac.id/?page_id=3&preview=true` | Bug: mengarah ke URL preview draft |
| | Report a Vulnerability | `/cdn-cgi/l/email-protection#...` | Aktif (email terproteksi Cloudflare) |

---

## 8. Profil Tumpukan Teknologi Terdeteksi dari HTML Publik

- **CMS**: WordPress (terlihat dari `/wp-content/`, `/wp-json/`, `/wp-admin/`, kelas body `wp-singular`, `page-id-3760`)
- **Tema**: `pixfort` (berbasis `pixfort-core`)
- **Page Builder**: Elementor `4.4.4` (`elementor-kit-228`, `elementor-page-3760`)
- **Plugin yang Teridentifikasi dari Aset HTML**:
  - `all-in-one-seo-pack` (AIOSEO v5.0.7)
  - `contact-form-7`
  - `elementor`
  - `pixfort-core`
  - `universally-language-translation-multilingual-tool`
  - `wp-statistics`
  - `Site Kit by Google 1.194.0`
- **CDN / Proteksi**: Cloudflare (dengan *Managed Content* di `robots.txt`, *Email Address Obfuscation*, dan *Managed Challenge* pada sub-sitemap XML/RSS)
- **Antarmuka REST & Feed di `<head>`**:
  - `https://bpu.ub.ac.id/wp-json/` (dan `wp-json/wp/v2/pages/3760`)
  - `https://bpu.ub.ac.id/feed/`
  - `https://bpu.ub.ac.id/comments/feed/`

---

## 9. Temuan Kualitas, SEO, dan Arsitektur Rute

1. **Tautan Privacy Policy Mengarah ke URL Preview Draft**: Footer `Privacy & Cookies Notice` menautkan ke `https://bpu.ub.ac.id/?page_id=3&preview=true`, bukan URL halaman publik permanen. Pengunjung anonim berisiko menerima halaman error atau tidak berizin.
2. **Empat Item Footer Tidak Memiliki Tautan**: `Laporan Keuangan`, `Kontribusi PNBP`, `Kolaborasi Sinergi`, dan `Dokumen Resmi` ditampilkan sebagai elemen tombol visual (`pix-button`) namun tanpa tag `<a>`.
3. **Menu Induk Kosong / Placeholder**: `TATA KELOLA & LAPORAN` dan `KEMITRAAN` menggunakan `href="#"`. Khusus `KEMITRAAN`, tidak ada submenu sama sekali.
4. **Duplikasi Target Navigasi**:
   - `Struktur Organisasi` dan `Sumber Daya Manusia` sama-sama mengarah ke `/sumber-daya-manusia/`.
   - `Tata Kelola & Kepatuhan` dan `Manajemen Resiko` (juga terdapat ketidakbakuan ejaan; bentuk baku KBBI adalah *Risiko*) sama-sama mengarah ke `/standar-operasional-prosedur/`.
5. **Eksposur CPT Internal di `sitemap.xml`**: `pixpopup`, `pixfooter`, `pixfort_template`, dan `pixfort_template_type` ikut tercantum pada indeks sitemap AIOSEO. Praktik terbaik SEO menyarankan objek internal tema dikeluarkan dari indeks sitemap agar tidak mengindeks *thin content*.
6. **Ketidakcocokan Deklarasi Bahasa**: Tag `<html lang="en-US">`, `og:locale="en_US"`, dan `"inLanguage": "en-US"` pada JSON-LD menggunakan lokal Inggris AS, padahal seluruh konten situs berbahasa Indonesia.
7. **Inkonsistensi Slug & Bahasa Kategori**: Kategori `Berita` memakai slug `/category/berita-2/` dan bercampur dengan kategori berbahasa Inggris (`/category/news/`, `/category/articles/`).
8. **Inkonsistensi *Trailing Slash* dan *Double Slash***:
   - Tombol `Lihat Semua` di beranda menggunakan `/blog` (tanpa *trailing slash*), sedangkan navigasi/footer menggunakan `/blog/`.
   - Tautan SKM UB pada topbar mengandung *double slash*: `https://ikm.ub.ac.id//survei/?data=...`.
9. **Ketiadaan Tautan Langsung ke Halaman Detail Unit Usaha**: Meski tagline menyebut "mengelola lebih dari 15+ unit usaha Universitas Brawijaya", beranda belum menautkan kartu atau direktori ke halaman/situs masing-masing unit usaha secara individual.
10. **Catatan Footer Tanpa Informasi Hak Cipta dan Alamat**: Pada markup `<footer id="pix-page-footer">` tidak ditemukan baris hak cipta (*copyright*) maupun alamat jalan kampus (seperti Jl. Veteran Malang).
11. **Keterbatasan Audit Otomatis akibat Cloudflare Challenge**: Sembilan sub-sitemap XML dan `sitemap.rss` terblokir `Cf-Mitigated: challenge` untuk klien HTTP standar, sementara `robots.txt` juga memblokir 15 `User-agent` agen AI. Untuk audit populasi URL penuh di masa mendatang (mis. migrasi/redesign ke RAKAMA), disarankan memperoleh ekspor XML sitemap atau daftar URL langsung dari admin WordPress/AIOSEO BPU UB.

---

## 10. Langkah Lanjutan yang Direkomendasikan

1. Meminta ekspor resmi daftar *post*, *page*, *category*, *tag*, dan daftar unit usaha (beserta URL/domain masing-masing) dari pengelola BPU UB agar migrasi rute tidak ada yang terlewat.
2. Menyusun matriks pemetaan URL lama ke rute baru (`redirect map` 301) terutama untuk menangani `/category/berita-2/`, inkonsistensi `/blog` vs `/blog/`, dan halaman baru untuk item footer yang selama ini belum memiliki tautan (`Laporan Keuangan`, `Kontribusi PNBP`, `Kolaborasi Sinergi`, `Dokumen Resmi`, `KEMITRAAN`).
3. Mengoreksi atribut bahasa menjadi `id-ID` / `id_ID`, menghapus CPT internal dari sitemap publik, dan menetapkan URL halaman kebijakan privasi permanen pada rancangan situs baru.
