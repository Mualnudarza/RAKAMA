# Baseline Business Information Framework — RAKAMA

Dokumentasi ini adalah paket **Baseline Markdown murni** yang memetakan seluruh struktur halaman, slot konten, nilai bawaan (ID & EN), batasan karakter/validasi, spesifikasi aset visual, serta peta berkas sumber pada portal web **RAKAMA**.

Paket ini **bukan** mesin sinkronisasi runtime, **bukan** skrip CLI, dan **bukan** konfigurasi page-builder. Tujuannya satu: menjadi *single source of truth* yang presisi agar ketika portal hendak diadaptasi atau di-rebrand ke bisnis nyata, pengguna atau AI Agent dapat memperbarui dokumen baseline ini terlebih dahulu lalu merevisi kode sumber, seeder, file bahasa, dan aset visual tanpa menebak-nebak slot mana yang berubah di file mana.

> Status Baseline Saat Ini: Portal RAKAMA berada dalam kondisi **white-label netral (demonstratif)**. Seluruh nama institusi, alamat, nomor telepon, surel, nama direksi, mitra, angka metrik, dan dokumen PDF adalah contoh netral yang siap diganti dengan data resmi bisnis target.

---

## Model Tata Kelola Dua Jalur

Pengelolaan konten dan struktur portal RAKAMA dipisahkan secara tegas menjadi dua jalur:

```mermaid
flowchart TD
    Change["Kebutuhan Perubahan Website"] --> Decide{"Skala Perubahan?"}
    Decide -->|"Operasional Harian / Konten Berkala"| PathA["Jalur A: Panel CMS /admin"]
    Decide -->|"Rebrand Total / Pivot Bisnis / Ubah Struktur"| PathB["Jalur B: Baseline Framework Docs"]

    PathA --> A1["Admin & Editor Login ke /admin"]
    A1 --> A2["Kelola Berita, Unit Usaha, Hero Slide, Eksekutif, Timeline, Pesan, Pengaturan"]
    A2 --> A3["Tersimpan Langsung di Database"]

    PathB --> B1["Perbarui Dokumen 01 sampai 07 di docs/business-framework/"]
    B1 --> B2["Kunci Fakta Bisnis Resmi (Zero Guessing)"]
    B2 --> B3["AI Agent Merevisi Seeder, lang/*.php, Blade, CSS, & Aset Visual"]
    B3 --> B4["Migrasi, Seed, Build, Automated Test & Visual QA"]
```

| Jalur | Pengelola | Cakupan Utama | Dampak Teknis |
| :--- | :--- | :--- | :--- |
| **Jalur A (CMS `/admin`)** | Admin & Editor | Konten operasional yang terus berubah: berita/artikel, kategori, unit usaha, hero slide, tim eksekutif, timeline profil, kotak masuk pesan, pengaturan situs (termasuk tab metrik & mitra), serta halaman statis berbasis rich-text (`body_id` / `body_en`). | Data langsung berubah di database tanpa deploy kode. |
| **Jalur B (Baseline Docs)** | Pemilik Bisnis + AI Agent | Identitas brand total, token warna & logo, copywriting hardcoded pada Blade & `lang/{id,en}/site.php`, struktur JSON `content_sections` (`/profil`, `/tata-kelola`, `/sumber-daya-sarana-prasarana`, `/kemitraan`), serta aset statis di `public/images/`. | Memerlukan pembaruan seeder/kode, build Vite, dan pengujian ulang. |

---

## Struktur Direktori Paket

```text
docs/business-framework/
├── README.md                              # Ikhtisar model dua jalur & aturan desain wajib
├── AGENT-REBRAND-PLAYBOOK.md              # SOP langkah demi langkah AI Agent & Change Impact Map
├── 01-IDENTITAS-DAN-BRAND.md              # Inventaris 21 key SiteSettingSeeder & token CSS app.css
├── 02-BERANDA-DAN-NAVIGASI.md             # Inventaris /, Header, Topbar, Hero, Berita, Banner, Footer
├── 03-PROFIL-DAN-NILAI.md                 # Inventaris /profil, 3 blok alternating, GIRAFFE, Direksi, Visi-Misi
├── 04-KEMITRAAN-DAN-ALUR.md               # Inventaris /kemitraan dan /hubungi-kami + formulir kontak
├── 05-TEKS-SISTEM-DAN-LEGAL.md            # Inventaris 14 PageSeeder, intro Tata Kelola/Sarpras, & lang/*.php
├── 06-SPESIFIKASI-ASET-VISUAL.md          # Inventaris terverifikasi public/images/ & aturan upload/PDF
└── 07-MATRIKS-KELOLA-CMS-VS-AGENT.md      # Matriks induk semua elemen situs & status modul /admin
```

---

## Cara Menggunakan Paket Ini

1. **Untuk Audit Konten Cepat**: Baca dokumen `01` hingga `06` untuk melihat secara persis teks ID/EN, jumlah slot, dan aset visual yang aktif saat ini.
2. **Untuk Rebrand ke Bisnis Nyata**:
   - Duplikasi atau sunting langsung nilai pada kolom *Target Bisnis Baru* (atau ganti nilai baseline pada dokumen `01` hingga `06`).
   - Siapkan aset gambar/PDF pengganti sesuai rasio aspek dan batas ukuran di `06-SPESIFIKASI-ASET-VISUAL.md`.
   - Instruksikan AI Agent mengikuti seluruh urutan kerja di `AGENT-REBRAND-PLAYBOOK.md`.
3. **Untuk Menentukan Tempat Edit**: Gunakan `07-MATRIKS-KELOLA-CMS-VS-AGENT.md` untuk memastikan apakah sebuah elemen cukup diedit lewat `/admin` atau wajib direvisi lewat dokumen baseline dan repositori kode.

---

## Aturan Desain & Kualitas Non-Negotiable

Seluruh revisi yang diturunkan dari paket ini wajib mempertahankan prinsip berikut:

1. **Zero Emoji**: Dilarang menyematkan karakter emoji atau emoticon di seluruh dokumen, salinan teks publik, label CMS, maupun pesan sistem. Gunakan ikon SVG melalui komponen `<x-public.icon>` pada antarmuka web.
2. **Paritas Bilingual ID / EN**: Setiap slot teks publik harus memiliki pasangan Bahasa Indonesia (`id`) dan Bahasa Inggris (`en`) dengan makna setara. Fallback sistem selalu mengarah ke nilai `id` apabila `en` kosong (`HasLocalizedAttributes` dan helper `$locKey`).
3. **Kontras Aksesibilitas WCAG AA**: Seluruh pasangan warna teks dan latar belakang wajib memenuhi rasio kontras minimal WCAG AA (`4.5:1` untuk teks normal). Secara khusus, gunakan teks gelap `#18181B` di atas latar aksen terang:
   - Kuning `#FFC220`
   - Hijau `#4ADE80`
   - Merah/Koral `#FF6C5F`
   - Cyan `#0DD3FF`
   - Biru `#0389FF` (pada sidebar aktif admin & monogram brand)
4. **Tipografi Publik Sans-Serif `Roboto`**: Font utama publik adalah `Roboto` (`--font-sans: "Roboto", Arial, Helvetica, sans-serif`). Font `Roboto Slab` (`--font-serif`) hanya digunakan pada heading `.rakama-prose h2` dan beberapa halaman sekunder/legacy (`standard`, `accessibility`, `legal`, `search`); jangan mengganti tipografi halaman beranda, profil, tata kelola, sarana prasarana, kemitraan, dan kontak menjadi serif dekoratif.
5. **Kebersihan White-Label**: Jangan pernah menyisakan teks contoh, domain dummy `*.local`, nomor telepon placeholder `(+62) 800-0000-0000`, atau referensi merek luar saat portal diluncurkan ke produksi.
6. **Keamanan & Sanitasi**: HTML rich-text disaring melalui `HtmlSanitizerService`; URL divalidasi melalui `ValidatesSafeUrl`; unggahan gambar/dokumen divalidasi melalui `MediaStorageService`; modal profil eksekutif dan SOP menggunakan `x-text` tanpa `x-html`.
