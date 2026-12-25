# Agent Rebrand Playbook — SOP Revisi Website dari Baseline

Dokumen ini adalah panduan operasional standar bagi AI Agent untuk mengeksekusi rebrand atau revisi menyeluruh portal web RAKAMA berdasarkan pembaruan pada `docs/business-framework/`.

---

## Alur Eksekusi End-to-End

```mermaid
flowchart LR
    S1["1. Discovery"] --> S2["2. Update Docs 01-06"]
    S2 --> S3["3. Replace Assets"]
    S3 --> S4["4. Update Code, Seeders & Lang"]
    S4 --> S5["5. Migrate & Seed"]
    S5 --> S6["6. Build & Test"]
    S6 --> S7["7. Visual QA Desktop & Mobile"]
```

### Tahap 1 — Discovery & Kunci Fakta Bisnis

1. Periksa apakah pengguna telah mengisi seluruh fakta bisnis wajib (lihat daftar **Never Guess** di bawah).
2. Jika ada fakta yang kosong atau ambigu, **berhenti dan tanyakan ke pengguna** sebelum mengubah kode atau seeder.
3. Konfirmasi apakah ruang lingkup mencakup penggantian nama folder/env/database atau hanya brand, copy, dan aset pada kode yang sama.

### Tahap 2 — Perbarui Dokumen Baseline `01` sampai `06`

1. Selaraskan perubahan identitas pada `01-IDENTITAS-DAN-BRAND.md` (21 key `SiteSetting` dan token warna jika palet berubah).
2. Perbarui copy ID dan EN di `02-BERANDA-DAN-NAVIGASI.md`, `03-PROFIL-DAN-NILAI.md`, `04-KEMITRAAN-DAN-ALUR.md`, dan `05-TEKS-SISTEM-DAN-LEGAL.md`.
3. Periksa batas karakter dan jumlah slot pada setiap tabel agar tata letak tidak meluap (terutama card 3 kolom, counter 4 kolom, timeline 6 kolom, dan heading hero).
4. Tandai seluruh berkas visual dan PDF yang wajib diganti di `06-SPESIFIKASI-ASET-VISUAL.md`.

### Tahap 3 — Ganti Aset Visual & Dokumen PDF

1. Pastikan seluruh berkas baru memenuhi rasio aspek dan batas ukuran di `06-SPESIFIKASI-ASET-VISUAL.md`:
   - Banner foto halaman dalam (`hero-profile`, `hero-governance`, `hero-facilities`, `hero-partnership`): foto polos tanpa teks tertanam.
   - Lembar pratinjau SOP: rasio A4 `210:297` (`630x891` atau proporsional).
   - Logo mitra: kompatibel dengan efek `grayscale` lalu berwarna saat hover.
   - Upload CMS: JPG, PNG, atau WebP maksimal `2 MB`; dokumen PDF maksimal `10 MB`.
2. Ganti berkas logo utama (`public/images/rakama-logo.svg` dan `public/images/rakama-logo-white.svg`) serta `storage/app/public/documents/rakama-company-profile.pdf` (atau perbarui path pada `SiteSettingSeeder.php` dan `GovernanceStructureSeeder.php`).
3. Jika nama berkas berubah (bukan timpa nama sama), pastikan seluruh referensi path di seeder, Blade, dan CSS ikut diperbarui.

### Tahap 4 — Perbarui Berkas Target Kode, Seeder, dan Bahasa

Gunakan **Change Impact Map** di bagian akhir dokumen ini. Perubahan wajib mencakup:

1. **Seeders** (`database/seeders/`): sesuaikan data ID & EN pada `SiteSettingSeeder`, `HeroSlideSeeder`, `MetricSeeder`, `PartnerSeeder`, `CategorySeeder`, `PageSeeder`, `ProfileStructureSeeder`, `GovernanceStructureSeeder`, `FacilitiesStructureSeeder`, `PartnershipStructureSeeder`, `BusinessUnitSeeder`, `PostSeeder`, serta `AdminUserSeeder` (email admin/editor).
2. **Bahasa** (`lang/id/site.php` dan `lang/en/site.php`): perbarui label brand, navigasi, beranda, unit usaha, blog, kontak, pencarian, footer, error, auth, dan admin secara paralel.
3. **Inline Strings pada Blade**: periksa ekspresi `$locale === 'en' ? ... : ...` yang belum ditarik ke `lang/*.php` pada `header.blade.php`, `footer.blade.php`, `home.blade.php`, `profile.blade.php`, `partnership.blade.php`, `contact.blade.php`, `contact-form.blade.php`, `governance.blade.php`, `facilities.blade.php`, dan `accessibility.blade.php`.
4. **Token CSS** (`resources/css/app.css`): hanya sunting jika palet warna atau font berubah; pastikan aturan `.a11y-high-contrast` tetap valid.
5. **Layout & Metadata** (`resources/views/layouts/app.blade.php`): periksa kunci `localStorage` (`rakama_a11y`), schema JSON-LD `Organization`, dan tag Open Graph.
6. **Admin Credential Hygiene**: jangan pernah menulis kata sandi produksi di seeder; gunakan `SEED_ADMIN_PASSWORD` dan `SEED_EDITOR_PASSWORD` melalui `.env`.

### Tahap 5 — Migrasi & Seed Database

Jalankan di lingkungan lokal/staging setelah mendapat konfirmasi pengguna bila menyentuh data eksis:

```text
php artisan migrate:fresh --seed
php artisan storage:link
php artisan optimize:clear
```

Catatan: Untuk memperbarui lingkungan yang sudah berisi artikel/pesan nyata dari `/admin`, jangan gunakan `migrate:fresh`; jalankan seeder selektif atau perbarui melalui CMS agar data operasional tidak hilang.

### Tahap 6 — Build & Automated Verification

```text
npm run build
php artisan test
```

Pastikan:
- Kompilasi Vite sukses tanpa error CSS/Tailwind.
- Seluruh pengujian fitur & keamanan lulus.
- Lakukan pencarian teks (`Select-String` / `grep`) untuk memastikan tidak ada sisa teks `RAKAMA`, `rakama.local`, `(+62) 800-0000-0000`, atau `demonstratif netral` jika sudah beralih ke merek produksi.

### Tahap 7 — Visual QA Desktop & Mobile

Periksa secara langsung minimal pada viewport desktop (`1440px` atau `1280px`) dan mobile (`390px`):
- `/` (Header transparan vs scrolled, Hero slider horizontal, Berita Terkini 3-card carousel, 2 banner full-width, 3 focus cards, 4 counters, komitmen 5 bintang, footer marquee + legal bar).
- `/profil` (Hero 200px, 3 blok alternating, sticky nilai GIRAFFE, 4 kartu direksi + modal 2 kolom, timeline 6 kolom desktop / vertikal mobile, visi-misi, 6 kartu stacking nilai organisasi, banner kutipan pimpinan).
- `/tata-kelola` (Anchor links, renstra, grid 4 kolom A4 SOP + modal preview, tabel laporan keuangan, highlight PNBP).
- `/sumber-daya-sarana-prasarana` (Intro + 3 highlight, 4 blok alternating sticky split dengan kolase 4 foto).
- `/kemitraan` (3 skema, 4 langkah alur, 4 dokumen kesiapan, grid logo mitra, blok CTA).
- `/hubungi-kami` (Hero, peta penuh atau fallback SVG + kartu alamat, blok kontak utama + WA, form Livewire + validasi).
- Uji toggle bahasa `ID | EN` dari legal bar footer, mode kontras tinggi dari widget aksesibilitas, dan tidak ada overflow horizontal di mobile.

---

## Daftar Cek "Never Guess" (Fakta Bisnis Wajib Konfirmasi)

AI Agent **dilarang keras mengarang** nilai berikut saat melakukan rebrand ke bisnis nyata:

- [ ] **Nama legal & nama tampilan brand** (`brand_name`, `brand_tagline`, `footer_copyright`)
- [ ] **Nomor telepon resmi** (`contact_phone`)
- [ ] **Nomor WhatsApp resmi** format digit tanpa `+` atau spasi (`contact_whatsapp`)
- [ ] **Alamat surel resmi & surel pelaporan keamanan** (`contact_email`, `contact_security_email`)
- [ ] **Alamat kantor lengkap** (`contact_address`) dan kota/wilayah singkat (`contact_location`)
- [ ] **Koordinat lokasi & URL embed peta** (`map_coordinates`, `map_embed_url`)
- [ ] **Jam operasional resmi** (`contact_hours`)
- [ ] **URL media sosial resmi** (Instagram, YouTube, LinkedIn) dan URL survei kepuasan (`survey_url`)
- [ ] **Nama lengkap, jabatan, foto, dan biografi pimpinan / direksi** (tabel `executives` & `director_quote`)
- [ ] **Dokumen resmi PDF** (Company Profile, berkas SOP internal, Laporan Keuangan tahunan)
- [ ] **Angka kinerja & finansial** (target kontribusi tahunan, jumlah unit usaha, indeks kepuasan, status opini audit)
- [ ] **Daftar mitra resmi & izin penggunaan logo** (tabel `partners`)
- [ ] **Teks legal resmi** (Ketentuan Penggunaan, Kebijakan Privasi, Pernyataan Aksesibilitas)

---

## Change Impact Map (Dokumen Baseline ke Berkas Kode)

| Dokumen Baseline | Berkas Kode, Seeder, & Konfigurasi yang Terdampak |
| :--- | :--- |
| `01-IDENTITAS-DAN-BRAND.md` | `database/seeders/SiteSettingSeeder.php`, `app/Livewire/Admin/SettingsManager.php`, `resources/css/app.css`, `resources/views/layouts/app.blade.php`, `resources/views/layouts/admin.blade.php`, `public/images/rakama-logo.svg`, `public/images/rakama-logo-white.svg` |
| `02-BERANDA-DAN-NAVIGASI.md` | `resources/views/pages/home.blade.php`, `resources/views/components/public/header.blade.php`, `resources/views/components/public/footer.blade.php`, `resources/views/components/public/fullwidth-banner.blade.php`, `app/Http/Controllers/Public/HomeController.php`, `database/seeders/HeroSlideSeeder.php`, `database/seeders/MetricSeeder.php`, `database/seeders/PartnerSeeder.php`, `lang/id/site.php`, `lang/en/site.php` |
| `03-PROFIL-DAN-NILAI.md` | `database/seeders/ProfileStructureSeeder.php`, `resources/views/pages/profile.blade.php`, `app/Livewire/Admin/ExecutiveManager.php`, `app/Livewire/Admin/MilestoneManager.php`, `app/Http/Controllers/Public/PageController.php`, `public/images/profile/*` |
| `04-KEMITRAAN-DAN-ALUR.md` | `database/seeders/PartnershipStructureSeeder.php`, `resources/views/pages/partnership.blade.php`, `resources/views/pages/contact.blade.php`, `resources/views/livewire/public/contact-form.blade.php`, `app/Livewire/Forms/ContactFormObject.php`, `public/images/partnership/*`, `public/images/contact/location-map.svg` |
| `05-TEKS-SISTEM-DAN-LEGAL.md` | `database/seeders/PageSeeder.php`, `database/seeders/GovernanceStructureSeeder.php`, `database/seeders/FacilitiesStructureSeeder.php`, `database/seeders/CategorySeeder.php`, `database/seeders/BusinessUnitSeeder.php`, `database/seeders/PostSeeder.php`, `resources/views/pages/governance.blade.php`, `resources/views/pages/facilities.blade.php`, `resources/views/pages/standard.blade.php`, `resources/views/pages/legal.blade.php`, `resources/views/pages/accessibility.blade.php`, `resources/views/pages/search.blade.php`, `resources/views/livewire/public/global-search-modal.blade.php`, `lang/id/site.php`, `lang/en/site.php` |
| `06-SPESIFIKASI-ASET-VISUAL.md` | Seluruh berkas di `public/images/`, `storage/app/public/documents/rakama-company-profile.pdf`, `app/Services/MediaStorageService.php` |
| `07-MATRIKS-KELOLA-CMS-VS-AGENT.md` | `routes/admin.php`, `routes/public.php`, `app/Providers/AppServiceProvider.php`, `app/Livewire/Admin/*`, `resources/views/layouts/admin.blade.php` |
