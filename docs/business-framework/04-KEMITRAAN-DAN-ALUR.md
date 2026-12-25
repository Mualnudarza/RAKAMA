# 04 — Kemitraan dan Alur Kontak

Dokumen ini memetakan seluruh struktur, slot teks bilingual (ID & EN), batasan kata/validasi, serta berkas sumber pada halaman **`/kemitraan`** dan **`/hubungi-kami`**.

---

## Bagian A — Halaman Kemitraan (`/kemitraan`)

- **Sumber Struktur**: `database/seeders/PartnershipStructureSeeder.php` (disimpan pada `pages.content_sections` untuk slug `kemitraan`).
- **View**: `resources/views/pages/partnership.blade.php` (dipetakan lewat `PageController::show()` saat `slug === 'kemitraan'`).
- **Data Mitra**: Diambil otomatis dari tabel `partners` (`Partner::query()->active()->ordered()->get()`).
- **Fallback**: Bila `schemes`, `steps`, dan `readiness.items` seluruhnya kosong, view beralih menampilkan `title`, `subtitle`, dan rich-text `sanitizedBody`.

### Urutan Blok pada `/kemitraan`

| # | Anchor ID | Blok | Sumber Data |
| :--- | :--- | :--- | :--- |
| 1 | — | Header Spacer (`#050E1A`) + Banner Foto Polos (`h-[240px] md:h-[300px]`, tanpa teks & tombol) + Breadcrumb | `pages.hero_image` (`/images/partnership/hero-partnership.svg`) |
| 2 | — | Pengantar Rata Tengah (Eyebrow, `<h1>`, Deskripsi) | `content_sections.intro` |
| 3 | `#skema-kemitraan` | 3 Skema Kemitraan (grid 3 kolom garis atas `#0D1C2F`) | `content_sections.schemes` |
| 4 | `#alur-kerja-sama` | Alur Kerja Sama 4 Langkah (horizontal desktop, vertikal mobile) | `content_sections.steps` |
| 5 | `#kesiapan-mitra` | Kesiapan Calon Mitra (2 kolom asimetris, 4 poin daftar) | `content_sections.readiness` |
| 6 | `#ekosistem-mitra` | Ekosistem Mitra Terhubung (grid logo `grid-cols-2 sm:grid-cols-3 lg:grid-cols-5`, grayscale -> warna) | Tabel `partners` |
| 7 | — | Blok Penutup CTA Navy `#0D1C2F` | `content_sections.cta` -> `/hubungi-kami` |

### 1. Metadata & Pengantar (`intro`)

| Slot | Rekomendasi Panjang | Baseline ID | Baseline EN |
| :--- | :--- | :--- | :--- |
| `eyebrow` | 2-5 kata | `KEMITRAAN STRATEGIS RAKAMA` | `RAKAMA STRATEGIC PARTNERSHIPS` |
| `title` (`<h1>`) | 1-3 kata | `Kemitraan` | `Partnership` |
| `description` | 25-40 kata | `RAKAMA menjalin kerja sama terukur bersama pelaku industri, investor, penyedia layanan, dan institusi riset. Setiap kemitraan dijalankan berdasarkan kejelasan manfaat ekonomi, kepatuhan hukum, serta standar pengawasan yang transparan.` | `RAKAMA establishes structured partnerships with industry operators, investors, service providers, and research institutions. Every collaboration is governed by clear economic value, legal compliance, and transparent oversight standards.` |

Catatan: `PageSeeder.php` juga mengisi `title_id` awal `Kemitraan Strategis`, namun `PartnershipStructureSeeder.php` yang dijalankan sesudahnya di `DatabaseSeeder.php` menimpanya menjadi `Kemitraan` / `Partnership` dengan `template: standard` dan `content_sections` terstruktur.

### 2. Skema Kemitraan (`schemes` — 3 Slot)

Ikon yang diizinkan di `partnership.blade.php`: `briefcase`, `layers`, `trending-up`, `users`, `handshake`, `building-2`, `target`, `shield-check`, `globe`.

- Heading seksi inline: `Skema Kemitraan` / `Partnership Schemes` (`partnership.blade.php:102`).
- Subheading inline: `Tiga model kerja sama utama yang disesuaikan dengan karakter aset, skala operasional, dan target nilai jangka panjang.`

| # | Ikon | Judul (ID / EN) | Deskripsi Baseline ID | 2 Poin Ruang Lingkup (`scope_id`) |
| :--- | :--- | :--- | :--- | :--- |
| 1 | `briefcase` | `Kerja Sama Operasional` / `Operational Cooperation` | Pengelolaan bersama unit layanan atau fasilitas eksisting dengan pembagian peran operasional, target mutu, dan pelaporan kinerja yang disepakati. | 1) Pengelolaan fasilitas, ritel, dan layanan pendukung secara terjadwal.<br>2) Skema bagi hasil berbasis kinerja dan indikator layanan (SLA). |
| 2 | `trending-up` | `Investasi & Pengembangan Aset` / `Investment & Asset Development` | Optimalisasi aset produktif dan pembiayaan pengembangan infrastruktur baru melalui skema investasi jangka menengah hingga panjang yang teruji. | 1) Renovasi, ekspansi, atau pembangunan sarana komersial terpadu.<br>2) Struktur pembiayaan bersama dengan perlindungan hukum dan mitigasi risiko. |
| 3 | `users` | `Sinergi Riset & Industri` / `Research & Industry Synergy` | Kolaborasi pengembangan produk, pengujian mutu, pelatihan kompetensi, serta penerapan hasil riset ke dalam layanan komersial yang relevan. | 1) Hilirisasi inovasi terapan menuju produk dan layanan siap pasar.<br>2) Program pelatihan bersama, konsultasi teknis, dan berbagi keahlian. |

*Rekomendasi panjang*: Judul `2-4 kata`, deskripsi `18-28 kata`, masing-masing butir ruang lingkup `8-14 kata`.

### 3. Alur Kerja Sama (`steps` — 4 Slot)

- Heading seksi inline: `Alur Kerja Sama` / `Cooperation Workflow` (`partnership.blade.php:153`).
- Subheading inline: `Empat tahapan terukur mulai dari penjajakan awal hingga pemantauan kinerja bersama.`

| Langkah | Judul ID | Judul EN | Deskripsi ID |
| :--- | :--- | :--- | :--- |
| `01` | `Penjajakan & Surat Minat` | `Initial Inquiry & Letter of Intent` | Calon mitra menyampaikan profil organisasi, ruang lingkup kerja sama yang diusulkan, serta surat minat awal melalui kanal resmi RAKAMA. |
| `02` | `Kajian Kelayakan & Uji Tuntas` | `Feasibility Review & Due Diligence` | Tim terkait mengevaluasi kesesuaian strategis, kelayakan finansial, kapasitas teknis, serta aspek hukum dan kepatuhan calon mitra. |
| `03` | `Penyusunan Perjanjian Kerja Sama` | `Cooperation Agreement Drafting` | Para pihak menyelaraskan hak, kewajiban, target kinerja, dan mitigasi risiko sebelum menandatangani perjanjian kerja sama resmi. |
| `04` | `Pelaksanaan & Evaluasi Berkala` | `Execution & Periodic Review` | Implementasi dijalankan sesuai rencana kerja dengan pemantauan indikator kinerja serta rekonsiliasi laporan secara berkala. |

### 4. Kesiapan Calon Mitra (`readiness` — 4 Slot)

- Judul: `Kesiapan Calon Mitra` / `Partner Readiness`.
- Deskripsi ID: `Untuk mempercepat proses penelaahan, calon mitra disarankan menyiapkan empat dokumen dasar berikut sebelum tahap pembahasan teknis.`

| # | Judul ID | Judul EN | Deskripsi ID |
| :--- | :--- | :--- | :--- |
| 1 | `Profil Perusahaan & Legalitas` | `Company Profile & Legal Standing` | Akta pendirian, izin usaha aktif, NPWP, struktur pengurus, serta portofolio pengalaman relevan dalam lima tahun terakhir. |
| 2 | `Proposal Nilai & Model Bisnis` | `Value Proposition & Business Model` | Uraian singkat peluang pasar, skema kerja sama yang diusulkan, pembagian peran, dan keunggulan kompetitif yang ditawarkan. |
| 3 | `Rencana Keuangan & Mitigasi Risiko` | `Financial Plan & Risk Mitigation` | Proyeksi arus kas, estimasi kebutuhan modal, mekanisme bagi hasil, serta rencana penanganan risiko operasional utama. |
| 4 | `Komitmen Kepatuhan & Mutu` | `Compliance & Quality Commitment` | Pernyataan kepatuhan terhadap regulasi usaha, standar keselamatan kerja, integritas tata kelola, dan layanan berkelanjutan. |

### 5. Blok Penutup CTA (`cta`)

| Slot | Rekomendasi Panjang | Baseline ID | Baseline EN |
| :--- | :--- | :--- | :--- |
| `title` | 4-7 kata | `Siap Memulai Diskusi Kemitraan?` | `Ready to Start a Partnership Discussion?` |
| `subtitle` | 12-20 kata | `Sampaikan ringkasan rencana kerja sama Anda melalui tim kemitraan RAKAMA untuk menjadwalkan sesi penjajakan awal.` | `Share a summary of your proposed collaboration with the RAKAMA partnership team to schedule an initial exploratory session.` |
| `button` | 2-3 kata | `Ajukan Penjajakan` -> `/hubungi-kami` | `Submit Inquiry` -> `/hubungi-kami` |

---

## Bagian B — Halaman Hubungi Kami (`/hubungi-kami`)

- **Berkas View**: `resources/views/pages/contact.blade.php` dan komponen Livewire `resources/views/livewire/public/contact-form.blade.php`.
- **Validasi Form**: `app/Livewire/Forms/ContactFormObject.php`.
- **Rate Limiter**: `contact` — `5` pengiriman per `10` menit per `ipHash` (tanpa menyimpan IP mentah).
- **Anti-Spam**: Field honeypot tersembunyi `form.website` (`id="contact-website"`).

### Urutan Blok pada `/hubungi-kami`

| # | Blok | Sumber Data | Catatan Perilaku |
| :--- | :--- | :--- | :--- |
| 1 | Hero Band Gelap (`#0D1C2F`, `min-h-[360px] md:min-h-[420px]`, tanpa breadcrumb) | `site.contact.title` & `site.contact.subtitle` | ID: `Hubungi Kami` / EN: `Contact Us` |
| 2 | Peta Lokasi Full-Width (`h-[320px] md:h-[380px]` / `iframe h-[340px] md:h-[400px]`) | `SiteSetting`: `map_embed_url` atau fallback `/images/contact/location-map.svg` | Kartu alamat overlay dengan tombol `Buka di Peta` / `Open in Maps` mengarah ke Google Maps search query dari `contact_address` |
| 3 | Blok Kontak Utama Terpusat | `brand_name`, `brand_tagline`, `contact_email`, `contact_phone`, `contact_whatsapp` | Termasuk 2 avatar `/images/profile/exec-1.svg` & `exec-2.svg` serta tombol pill `Hubungi via WhatsApp` |
| 4 | Blok 2 Kolom Bawah (`max-w-[880px]`): Kiri `Kantor Kami`, Kanan Formulir Livewire | `contact_hours`, `contact_address`, `contact_email`, `social_*`, dan `ContactForm` | Kolom kanan dirender via `<livewire:public.contact-form />` |

### Teks Inline pada `contact.blade.php` & `contact-form.blade.php`

| Lokasi | Baseline ID | Baseline EN |
| :--- | :--- | :--- |
| Paragraf blok utama (`contact.blade.php:138`) | `Hubungi tim layanan resmi kami melalui email, telepon, atau WhatsApp untuk pertanyaan layanan, koordinasi operasional, maupun penjajakan kemitraan strategis.` | `Reach our official service team via email, phone, or WhatsApp for service inquiries, operational coordination, or strategic partnership proposals.` |
| Tombol WhatsApp (`contact.blade.php:162`) | `Hubungi via WhatsApp` | `Contact via WhatsApp` |
| Judul kolom kiri (`contact.blade.php:176`) | `Kantor Kami` | `Our Office` |
| Subjudul kolom kiri (`contact.blade.php:179`) | `Kunjungi kantor layanan kami pada jam operasional atau hubungi kami melalui saluran resmi di bawah ini.` | `Visit our service office during operating hours or contact us through the official channels below.` |
| Subjudul sosmed (`contact.blade.php:219`) | `Ikuti Kami` | `Follow Us` |
| Subjudul form (`contact-form.blade.php:10`) | `Sampaikan pertanyaan, kebutuhan layanan, atau detail kerja sama melalui formulir di bawah ini.` | `Share your questions, service requests, or partnership details using the form below.` |
| Estimasi respon (`contact-form.blade.php:130`) | `Estimasi respon: 1 Hari Kerja` | `Response estimate: 1 Business Day` |

### Spesifikasi Field Formulir Kontak (`ContactFormObject.php`)

| Field | Aturan Validasi | Label ID / EN | Placeholder ID / EN |
| :--- | :--- | :--- | :--- |
| `form.name` | `required \| string \| min:2 \| max:120` | `Nama Lengkap` / `Full Name` | `Masukkan nama lengkap Anda` / `Enter your full name` |
| `form.email` | `required \| email \| max:191` | `Alamat Surel` / `Email Address` | `nama@instansi.id` / `name@organization.org` |
| `form.subject` | `required \| string \| min:3 \| max:180` | `Perihal` / `Subject` | `Ringkasan topik pesan Anda` / `Brief summary of your message` |
| `form.message` | `required \| string \| min:10 \| max:4000` | `Isi Pesan` / `Message` | `Tuliskan pertanyaan, kebutuhan layanan, atau detail kerja sama...` / `Write your inquiry, service request, or partnership details...` |
| `form.website` | Honeypot (tidak ditampilkan) | `Biarkan kolom ini kosong` / `Leave this field empty` | — |

### Notifikasi Status Formulir
- Sukses (`bg-[#4ADE80] text-[#18181B]`): `site.contact.success_title` & `site.contact.success_message`.
- Rate Limit (`bg-[#FF6C5F] text-[#18181B]`): `site.contact.rate_limited`.
- Error validasi per field (`bg-[#FF6C5F] text-[#18181B]`): pesan validasi standar Laravel menggunakan nama atribut dari `site.contact.*`.
- Pesan tersimpan di tabel `contact_messages` dan masuk ke `/admin/messages` (`MessageInbox.php`).
