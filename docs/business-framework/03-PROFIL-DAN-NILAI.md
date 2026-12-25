# 03 — Profil dan Nilai Organisasi

Dokumen ini memetakan seluruh struktur dan nilai bawaan pada halaman **`/profil`**.

- **Sumber Data**:
  - Struktur halaman (JSON `pages.content_sections` untuk slug `profil`): `database/seeders/ProfileStructureSeeder.php`.
  - Jajaran eksekutif (tabel `executives`): dikelola lewat CMS **`/admin/executives`** (`ExecutiveManager.php`).
  - Tonggak sejarah (tabel `profile_milestones`): dikelola lewat CMS **`/admin/milestones`** (`MilestoneManager.php`).
- **View**: `resources/views/pages/profile.blade.php`.
- **Fallback**: Jika `content_sections` kosong (misalnya halaman `/sumber-daya-manusia` yang juga memakai `template: profile`), view otomatis menampilkan judul, kutipan, dan rich-text `sanitizedBody`.

---

## Ringkasan Urutan 9 Blok pada `/profil`

| # | Anchor ID | Blok | Sumber Data | Aset Visual |
| :--- | :--- | :--- | :--- | :--- |
| 1 | — | Hero Gelap Polos (`h-[200px]`, tanpa teks visual & tanpa breadcrumb; `<h1 class="sr-only">`) | `pages.hero_image` | `/images/profile/hero-profile.svg` |
| 2 | — | `intro_quote` (disiapkan di JSON; tidak dirender sebagai blok terpisah di template saat ini) | `content_sections.intro_quote` | — |
| 3 | `#kedudukan`, `#tugas-pokok-dan-fungsi`, `#ruang-lingkup` | 3 Blok Alternating 2 Kolom (`aspect-[10/7]`) | `content_sections.alternating_blocks` | `block-kedudukan.svg`, `block-tupoksi.svg`, `block-ruang-lingkup.svg` |
| 4 | `#peran-dan-nilai-dasar` | Sticky Kiri + 7 Kartu Nilai Dasar (`GIRAFFE`) | `content_sections.role_section` + `core_values` | Ikon `<x-public.icon>` |
| 5 | `#jajaran-manajemen` | Manajemen Eksekutif (4 kartu full-width + modal 2 kolom) | Tabel `executives` (`/admin/executives`) | `exec-1.svg` .. `exec-4.svg` |
| 6 | `#timeline` | Timeline Horizontal 6 Kolom Desktop / Vertikal Mobile | Tabel `profile_milestones` (`/admin/milestones`) | Garis & titik CSS |
| 7 | `#visi-misi` | Visi (1 pernyataan) & Misi (4 kartu beranimasi scroll) | `content_sections.vision` + `missions` | Ikon `<x-public.icon>` |
| 8 | `#nilai-organisasi` | Sticky Kiri + 6 Kartu Stacking | `content_sections.org_values` | `value-1.svg` .. `value-6.svg` |
| 9 | — | Banner Kutipan Pimpinan (`min-h-[360px] md:min-h-[420px]`) | `content_sections.director_quote` | `quote-banner.svg` + `exec-1.svg` |

Catatan penting: Elemen ancestor untuk blok sticky (`#peran-dan-nilai-dasar` dan `#nilai-organisasi`) **tidak boleh** menggunakan `overflow-hidden` agar perilaku `position: sticky` berjalan baik (`overflow-x-clip` dipasang pada `<body>` di `layouts/app.blade.php`).

---

## Detail Baseline Setiap Blok

### 1. Metadata Halaman `profil`

| Field | Baseline ID | Baseline EN |
| :--- | :--- | :--- |
| `title` | `Profil RAKAMA` | `About RAKAMA` |
| `subtitle` | `Mengenal struktur, mandat, visi, misi, dan nilai dasar Badan Pengelola Usaha Terpadu.` | `Understanding the structure, mandate, vision, mission, and core values of the Integrated Enterprise Management Agency.` |
| `excerpt` | `RAKAMA adalah unit pengelola portofolio usaha yang berfokus pada tata kelola bersih, kemandirian pendanaan, dan pelayanan prima.` | `RAKAMA is an enterprise portfolio management body focused on clean governance, financial resilience, and service excellence.` |

### 2. Tiga Blok Alternating 2 Kolom (`alternating_blocks`)

Rasio gambar `aspect-[10/7]`, posisi bergantian (indeks genap: gambar kiri; indeks ganjil: gambar kanan pada `lg:`). Setiap blok memiliki `2` paragraf.

| Anchor ID | Gambar | Judul ID / EN | Ringkasan Isi Baseline ID |
| :--- | :--- | :--- | :--- |
| `#kedudukan` | `/images/profile/block-kedudukan.svg` | `Kedudukan` / `Institutional Position` | Menjelaskan RAKAMA sebagai badan pengelola usaha terpadu yang bertanggung jawab langsung kepada pimpinan institusi dalam mengoordinasikan aset produktif, SDM, dan peluang pasar. |
| `#tugas-pokok-dan-fungsi` | `/images/profile/block-tupoksi.svg` | `Tugas Pokok dan Fungsi` / `Core Duties and Functions` | Perencanaan bisnis jangka menengah, pembinaan operasional unit, pengendalian mutu, pelaporan keuangan berkala, kepatuhan regulasi, manajemen risiko, kemitraan, dan transformasi digital. |
| `#ruang-lingkup` | `/images/profile/block-ruang-lingkup.svg` | `Ruang Lingkup` / `Scope of Operations` | Unit usaha berbadan hukum, non-badan hukum, dan unit kerja khusus lintas sektor (perhotelan, kesehatan, pendidikan terapan, kuliner, ritel, pengelolaan fasilitas). |

### 3. Sticky Peran Strategis & 7 Nilai Dasar (`GIRAFFE`)

- **Kolom Kiri (`role_section`)**:
  - Judul ID: `Peran Strategis & Prinsip Kerja` / EN: `Strategic Role & Operating Principles`.
  - Subjudul ID: `Menyelaraskan potensi aset, inovasi layanan, dan disiplin tata kelola dalam satu ekosistem usaha yang saling menguatkan.`
  - Heading Panel Kanan ID: `Tujuh Nilai Dasar Tata Kelola (GIRAFFE)` / EN: `Seven Core Governance Values (GIRAFFE)`.
  - Intro Panel Kanan ID: `Kerangka nilai operasional yang menjadi kompas keputusan harian seluruh pimpinan dan pengelola unit usaha RAKAMA.`

| # | Ikon | Nilai (ID & EN) | Deskripsi Baseline ID | Deskripsi Baseline EN |
| :--- | :--- | :--- | :--- | :--- |
| 1 | `shield-check` | `Governance` | Menjunjung tata kelola transparan, patuh regulasi, dan dapat diaudit di setiap lini keputusan bisnis. | Upholding transparent, regulation-compliant, and auditable governance across every business decision. |
| 2 | `sparkles` | `Innovation` | Mendorong pembaruan produk, layanan digital, dan proses kerja yang menjawab perubahan kebutuhan pasar. | Driving product renewal, digital services, and smarter workflows that respond to evolving market needs. |
| 3 | `award` | `Reputation` | Membangun kepercayaan jangka panjang melalui konsistensi mutu layanan dan etika usaha yang kokoh. | Building lasting trust through consistent service quality and unwavering business ethics. |
| 4 | `zap` | `Agile` | Merumuskan keputusan cepat, responsif, dan terukur dalam menghadapi dinamika ekonomi serta industri. | Making swift, responsive, and measured decisions to navigate economic and industry shifts. |
| 5 | `target` | `Focused` | Mengarahkan sumber daya pada prioritas berdampak tinggi dengan indikator kinerja yang jelas. | Directing resources toward high-impact priorities backed by clear performance indicators. |
| 6 | `trending-up` | `Fund` | Memperkuat kemandirian pendanaan institusi melalui pertumbuhan pendapatan usaha yang sehat. | Strengthening institutional financial resilience through healthy and disciplined revenue growth. |
| 7 | `layers` | `Efficiency` | Mengoptimalkan pemanfaatan aset, biaya operasional, dan sinergi sumber daya lintas unit usaha. | Optimizing asset utilization, operating costs, and shared resources across business units. |

### 4. Manajemen Eksekutif (CMS `/admin/executives`)

- **Pengelolaan**: Dikelola penuh melalui panel `/admin/executives` (`ExecutiveManager.php`, tabel `executives`).
- **Validasi CMS (`ExecutiveForm.php`)**: `name` maks `160` (wajib), `position_id` / `position_en` maks `180`, `bio_id` / `bio_en` maks `5000` (pisah paragraf dengan baris kosong ganda `\n\n`), foto JPG/PNG/WebP maks `2048 KB`.
- **Aturan Layout & Modal**:
  - Bagian heading tetap terpusat (`max-w-[1140px]`), sedangkan baris kartu `4` kolom melebar penuh (`w-full px-4 md:px-8 lg:px-10`).
  - Rasio foto `aspect-[4/5] object-cover object-top` dengan kartu putih overlap `-mt-14`.
  - Klik `Lihat Profil` / `View Profile` membuka **modal dialog 2 kolom** (`max-w-5xl`, kolom teks kiri `md:col-span-7` dan foto kanan `md:col-span-5`, `max-h-[480px]`).
  - Keamanan: **ZERO `x-html`** — seluruh teks nama, jabatan, dan paragraf biografi dirender dengan `x-text`. Focus kembali ke tombol pemicu saat modal ditutup (`Escape` atau klik backdrop).

| Urutan | Nama Baseline | Jabatan (ID / EN) | Foto | Jumlah Paragraf Bio |
| :--- | :--- | :--- | :--- | :--- |
| 1 | `Dr. Hendra Pratama, M.Si.` | `Direktur Utama` / `President Director` | `/images/profile/exec-1.svg` | 3 paragraf |
| 2 | `Rina Kusumawardhani, S.E., M.M.` | `Direktur Keuangan & Manajemen Risiko` / `Director of Finance & Risk Management` | `/images/profile/exec-2.svg` | 3 paragraf |
| 3 | `Budi Santoso, S.T., M.T.` | `Direktur Operasional & Transformasi Digital` / `Director of Operations & Digital Transformation` | `/images/profile/exec-3.svg` | 3 paragraf |
| 4 | `Dr. Nadia Rahmawati, M.Ak.` | `Direktur Kemitraan, Tata Kelola & SDM` / `Director of Partnerships, Governance & People` | `/images/profile/exec-4.svg` | 3 paragraf |

### 5. Timeline Perjalanan (CMS `/admin/milestones`)

- **Pengelolaan**: Dikelola penuh melalui panel `/admin/milestones` (`MilestoneManager.php`, tabel `profile_milestones`).
- **Validasi CMS (`MilestoneForm.php`)**: `period` maks `60` (wajib), `title_id` / `title_en` maks `180`, `description_id` / `description_en` maks `3000`.
- **Layout**: `grid-cols-1 md:grid-cols-6` (garis vertikal di mobile, garis horizontal + dot di desktop). Pertahankan jumlah **6 langkah** agar grid desktop tetap simetris.

| Urutan | Periode | Judul ID | Judul EN |
| :--- | :--- | :--- | :--- |
| 1 | `2014` | `Pendirian & Konsolidasi Awal` | `Founding & Initial Consolidation` |
| 2 | `2017` | `Standardisasi Tata Kelola` | `Governance Standardization` |
| 3 | `2020` | `Ketahanan & Diversifikasi Layanan` | `Resilience & Service Diversification` |
| 4 | `2022` | `Penguatan Kemitraan Strategis` | `Strategic Partnership Expansion` |
| 5 | `2024-2025` | `Integrasi Platform Digital` | `Digital Platform Integration` |
| 6 | `2026-2027` | `Akselerasi Ekonomi Berkelanjutan` | `Sustainable Growth Acceleration` |

### 6. Visi & Misi

- **Visi (1 pernyataan, kolom kiri)**:
  - Label: `Visi Kami` / `Our Vision`.
  - Teks ID: `Menjadi badan pengelola usaha yang unggul, berdaya saing tinggi, dan berkelanjutan dalam menciptakan nilai ekonomi serta layanan publik berkualitas.`
  - Teks EN: `To become a premier, competitive, and sustainable enterprise management agency generating lasting economic value and high-quality public services.`
- **Misi (4 kartu berurutan, kolom kanan `#F4F4F5`)**:
  - Label: `Misi Kami` / `Our Mission`.
  - Animasi muncul bertahap (`transition-delay: idx * 70ms`, hormati `reduced-motion`).

| # | Ikon | Teks Misi ID | Teks Misi EN |
| :--- | :--- | :--- | :--- |
| 1 | `building-2` | Mengembangkan portofolio unit usaha berbasis inovasi dan kebutuhan nyata pemangku kepentingan. | Expand an innovation-driven business unit portfolio responsive to real stakeholder needs. |
| 2 | `shield` (alias `shield-check`) | Menerapkan tata kelola perusahaan yang bersih, transparan, akuntabel, dan patuh terhadap regulasi. | Enforce clean, transparent, accountable, and regulation-compliant corporate governance. |
| 3 | `users` | Meningkatkan kapasitas sumber daya manusia yang profesional, adaptif, dan berintegritas tinggi. | Strengthen professional, adaptive, and high-integrity human capital across every unit. |
| 4 | `handshake` | Membangun kemitraan strategis jangka panjang bersama industri, komunitas, dan lembaga mitra. | Cultivate long-term strategic partnerships with industry, communities, and institutional allies. |

### 7. Sticky Nilai Organisasi (6 Kartu Stacking)

- Judul ID: `Nilai Organisasi` / EN: `Organizational Values`.
- Intro ID: `Enam karakter budaya kerja yang hidup dalam operasional sehari-hari dan menjadi standar interaksi di seluruh unit RAKAMA.`
- Mekanisme Stacking: Setiap kartu berposisi `sticky` dengan offset vertikal bertambah `24px` (`top: calc(var(--sticky-top, 108px) + idx * 24px)`) dan `z-index: 10 + idx`. Tinggi minimal `300px` mobile / `340px` desktop.

| # | Gambar | Judul ID / EN | Deskripsi ID |
| :--- | :--- | :--- | :--- |
| 1 | `/images/profile/value-1.svg` | `Integritas` / `Integrity` | Berkomitmen pada kejujuran, transparansi data, dan tanggung jawab penuh atas setiap keputusan operasional. |
| 2 | `/images/profile/value-2.svg` | `Profesionalisme` / `Professionalism` | Menghadirkan pelayanan bermutu tinggi berbasis kompetensi, standar baku, dan orientasi solusi. |
| 3 | `/images/profile/value-3.svg` | `Kolaborasi` / `Collaboration` | Mengutamakan sinergi lintas divisi dan kemitraan terbuka untuk memperbesar dampak bersama. |
| 4 | `/images/profile/value-4.svg` | `Adaptabilitas` / `Adaptability` | Siap belajar dan menyesuaikan strategi secara cepat di tengah dinamika teknologi serta pasar. |
| 5 | `/images/profile/value-5.svg` | `Akuntabilitas` / `Accountability` | Mengukur setiap program secara objektif melalui target kinerja, evaluasi berkala, dan pelaporan jujur. |
| 6 | `/images/profile/value-6.svg` | `Keberlanjutan` / `Sustainability` | Menyeimbangkan pertumbuhan finansial dengan kepedulian sosial serta efisiensi sumber daya lingkungan. |

### 8. Banner Kutipan Pimpinan (`director_quote`)

| Slot | Baseline ID | Baseline EN | Aset |
| :--- | :--- | :--- | :--- |
| Heading | `Pesan Pimpinan` | `Leadership Message` | — |
| Subheading | `Arah dan komitmen kepemimpinan dalam menjaga keberlanjutan ekosistem usaha RAKAMA.` | `Leadership direction and commitment to sustaining the RAKAMA enterprise ecosystem.` | — |
| Kutipan | `Keunggulan sebuah badan pengelola usaha tidak hanya diukur dari pertumbuhan pendapatan, tetapi dari seberapa kuat tata kelola, integritas, dan manfaat nyata yang dirasakan oleh pemangku kepentingan setiap hari.` | `The strength of an enterprise management agency is measured not solely by revenue growth, but by the durability of its governance, integrity, and everyday value delivered to stakeholders.` | Background: `/images/profile/quote-banner.svg` |
| Nama & Jabatan | `Dr. Hendra Pratama, M.Si.` — `Direktur Utama RAKAMA` | `Dr. Hendra Pratama, M.Si.` — `President Director of RAKAMA` | Avatar: `/images/profile/exec-1.svg` (`h-12 w-12 rounded-full`) |

### Catatan Heading Inline pada `profile.blade.php`

Judul seksi `#jajaran-manajemen` (`Manajemen Eksekutif` / `Executive Management`), subjudulnya, serta judul & subjudul `#timeline` (`Timeline RAKAMA` / `RAKAMA Timeline`) saat ini ditulis **inline di `resources/views/pages/profile.blade.php`** (bukan di JSON `content_sections`). Saat melakukan rebrand nama institusi, periksa juga kedua blok tersebut.
