# SYSTEM ARCHITECTURE — RAKAMA

Dokumen Penanggung Jawab: PEREKAYASA (Direktorat II: Teknologi & Rekayasa)
Target Pembaca: Pengembang manusia, Claude Code, Cursor, Codex, dan seluruh instans agen koding.
Repositori: `E:\WORKSPACE\PROJECT\WEB-APPS\RAKAMA`
Rujukan Terkait: [PRD.md](PRD.md) | [DESIGN-SYSTEM.md](DESIGN-SYSTEM.md) | [CODE-STYLE.md](CODE-STYLE.md) | [SECURITY.md](SECURITY.md) | [TESTING.md](TESTING.md) | [SITEMAP-INVENTORY.md](audit/SITEMAP-INVENTORY.md)

---

## 01 Ringkasan Sistem & Keputusan Arsitektur Terkunci

RAKAMA adalah aplikasi web portal institusional dan pengelola unit usaha multibahasa (`id` default dan `en`) yang mengadopsi arsitektur rute, archetype halaman, dan mekanisme CMS ringan dari baseline audit `bpu.ub.ac.id`.

Keputusan arsitektur yang **terkunci** untuk V1:
1. **TALL Stack murni**: PHP 8.3+, Laravel 11/12, Livewire v3, Tailwind CSS, Alpine.js, dan Vite.
2. **Custom Livewire v3 Admin Panel**: seluruh antarmuka CMS dibangun langsung dengan Livewire v3 + Blade di bawah prefix `/admin`. **Dilarang memasang Filament** atau panel admin pihak ketiga lain.
3. **Database MySQL 8.0 (atau MariaDB 11)** dijalankan secara lokal melalui `docker-compose.yml` di root repositori dengan port terkonfigurasi `.env`, volume persisten, dan *healthcheck*.
4. **URL Bersih Tanpa Prefix Bahasa**: switching bahasa dilakukan via `/locale/{lang}` dan disimpan di session (`id` sebagai default), menjaga URL publik tetap bersih seperti `/profil`, `/unit-usaha`, dan `/blog`.
5. **Privasi Analitik & Kontak Tanpa IP Mentah**: pencatatan kunjungan (`page_views`) dan pesan kontak (`contact_messages`) hanya menyimpan hash SHA-256 bersalt harian, bukan alamat IP mentah pengunjung.
6. **Perbaikan Temuan Audit Baseline**: deklarasi `<html lang>` dinamis (`id`/`en`), URL `/privacy-policy` permanen (tanpa bug preview draft), tidak ada menu placeholder kosong tanpa aksi yang jelas, tidak ada eksposur CPT internal di `sitemap.xml`, dan konsistensi *canonical route* tanpa *double slash* maupun *trailing-slash mismatch*.

---

## 02 Tech Stack Terotorisasi

Agen AI **dilarang keras** memasang paket Composer atau npm di luar tabel berikut tanpa pembaruan dokumen ini dan persetujuan pemilik proyek:

| Ranah Sistem | Teknologi Terpilih | Versi / Keterangan |
| :--- | :--- | :--- |
| Runtime Backend | PHP | `8.3+` dengan `declare(strict_types=1);` wajib |
| Framework Backend | Laravel | `11.x` atau `12.x` (sesuai rilis stabil installer) |
| Reactivity & CMS Admin | Livewire | `v3.x` (Custom CMS Admin di `/admin`, **tanpa Filament**) |
| Frontend Styling | Tailwind CSS | `v3.x` atau `v4.x` (sesuai default Laravel installer terpilih) |
| Bundler Aset | Vite | `laravel-vite-plugin` bawaan Laravel |
| Interaktivitas Client | Alpine.js | Bawaan Livewire v3 (tanpa duplikasi bundel Alpine terpisah) |
| Ikon Antarmuka | Blade SVG inline / `lucide` ringan | Outline stroke seragam `1.5px`, tanpa emoji |
| Basis Data Utama | MySQL `8.0` (alternatif `mariadb:11`) | Dijalankan via `docker-compose.yml` di root `RAKAMA` |
| Penyimpanan Media/PDF | Laravel Local Public Disk | `storage/app/public` diakses via symlink `public/storage` |
| Mail Development | `log` driver (default lokal) | Opsional Mailpit via profil Docker Compose |
| Pengujian Otomatis | PHPUnit (bawaan Laravel) | Pest opsional hanya jika tetap ringan |
| Pemformatan Kode | Laravel Pint | Standar PSR-12 bawaan ekosistem Laravel |

> **Catatan YAGNI (Tanpa Dependensi Spekulatif)**: Tidak memasang Redis, Elasticsearch, Meilisearch, Filament, Inertia, React, Vue, atau library translasi pihak ketiga berbasis database. Pencarian V1 menggunakan kueri MySQL terindeks (`LIKE` / `FULLTEXT` bila volume meningkat), dan UI multibahasa statis menggunakan `lang/id/*.php` serta `lang/en/*.php` bawaan Laravel.

### 2.1 Kontrak Layanan Lokal (`docker-compose.yml`)

Berkas `docker-compose.yml` di root `E:\WORKSPACE\PROJECT\WEB-APPS\RAKAMA` menyediakan layanan basis data terisolasi dan layanan surat uji opsional:

```yaml
services:
  db:
    image: mysql:8.0
    # Alternatif ringan: image: mariadb:11
    container_name: rakama-db
    restart: unless-stopped
    ports:
      - "${DB_PORT:-3306}:3306"
    environment:
      MYSQL_DATABASE: ${DB_DATABASE:-rakama}
      MYSQL_USER: ${DB_USERNAME:-rakama}
      MYSQL_PASSWORD: ${DB_PASSWORD:-rakama_secret}
      MYSQL_ROOT_PASSWORD: ${DB_ROOT_PASSWORD:-root_secret}
    volumes:
      - rakama_db_data:/var/lib/mysql
    healthcheck:
      test: ["CMD-SHELL", "mysqladmin ping -h localhost -u root -p\"$$MYSQL_ROOT_PASSWORD\" --silent"]
      interval: 10s
      timeout: 5s
      retries: 5
      start_period: 20s

  mailpit:
    image: axllent/mailpit:latest
    container_name: rakama-mailpit
    profiles: ["mail"]
    restart: unless-stopped
    ports:
      - "${MAILPIT_UI_PORT:-8025}:8025"
      - "${MAILPIT_SMTP_PORT:-1025}:1025"

volumes:
  rakama_db_data:
```

Cara pakai:
- Default lokal (mail ke `storage/logs/laravel.log`): `docker compose up -d`
- Dengan Mailpit aktif: `docker compose --profile mail up -d`
- Jika port host `3306` sudah terpakai, ubah `DB_PORT` di `.env` (misalnya `DB_PORT=3307`) tanpa mengedit `docker-compose.yml`.

---

## 03 Topologi Arsitektur 5 Layer

```mermaid
flowchart TD
    subgraph L1["Layer 1: Client / Browser"]
        Browser["Peramban Web Desktop & Mobile"]
    end

    subgraph L2["Layer 2: Routing & Middleware"]
        Router["Laravel Router (routes/web.php)"]
        MWLocale["SetLocale (Session id/en)"]
        MWSec["SecurityHeaders (CSP/X-Frame/NoSniff)"]
        MWView["TrackPageView (Non-Bot SHA-256 Logger)"]
        MWAuth["Auth, ActiveUser & Throttle (Admin/Kontak)"]
    end

    subgraph L3["Layer 3: Presentation"]
        Blade["Blade Archetypes & UI Components"]
        LW["Livewire v3 Components (Search, Contact, CMS Admin)"]
        Alpine["Alpine.js (Dropdown, Drawer, Modal, A11y, Carousel)"]
    end

    subgraph L4["Layer 4: Domain / Application"]
        Forms["Livewire Form Objects (Validasi & Payload)"]
        Services["Services (HtmlSanitizer, MediaStorage, Analytics, Locale)"]
        Models["Eloquent Models, Scopes & HasLocalizedAttributes"]
    end

    subgraph L5["Layer 5: Data & Storage"]
        DB["MySQL 8.0 / MariaDB 11 (Docker Volume Persisten)"]
        Disk["Local Public Storage (storage/app/public: Media & PDF)"]
        Mail["Mail Log Driver / Mailpit (Dev)"]
    end

    Browser -->|"HTTP/HTTPS + Livewire AJAX"| Router
    Router --> MWLocale
    MWLocale --> MWSec
    MWSec --> MWAuth
    MWSec --> MWView
    MWAuth --> Blade
    MWAuth --> LW
    MWView --> Blade
    Blade <--> Alpine
    LW <--> Alpine
    LW --> Forms
    Blade --> Models
    Forms --> Services
    Forms --> Models
    Services --> Models
    Services --> Disk
    Services --> Mail
    Models -->|"Prepared Statements (PDO)"| DB
```

Penjelasan tanggung jawab tiap layer:
1. **Layer 1 (Client / Browser)**: merender HTML semantik, aset Vite (Tailwind CSS + Alpine.js), dan mengirim interaksi asinkron melalui protokol Livewire v3.
2. **Layer 2 (Routing & Middleware)**: mengatur normalisasi rute kanonikal, penetapan locale `id`/`en` dari session, penyuntikan header keamanan HTTP, pembatasan laju permintaan (`throttle`), otentikasi panel `/admin`, dan pencatatan kunjungan non-bot tanpa IP mentah.
3. **Layer 3 (Presentation)**: Blade menyusun 10 archetype halaman publik dan shell admin; Livewire v3 mengelola interaksi server-driven (filter, pencarian, formulir kontak, CRUD CMS); Alpine.js khusus menangani state visual lokal tanpa round-trip server.
4. **Layer 4 (Domain / Application)**: Eloquent Models menampung relasi, query scopes, dan helper lokalisasi `*_id`/`*_en`; Form Objects merangkum aturan validasi dan normalisasi input; Services ringan mengisolasi sanitasi HTML, unggahan/penghapusan berkas, hashing privasi pengunjung, dan agregasi analitik.
5. **Layer 5 (Data & Storage)**: MySQL 8.0 (atau MariaDB 11) menyimpan data terstruktur; `storage/app/public` menyimpan gambar hero, thumbnail berita, logo unit usaha, logo mitra, dan dokumen PDF Company Profile/SOP; pengiriman email dev memakai driver `log` atau Mailpit opsional.

---

## 04 Skema Basis Data Relasional

### 4.1 Diagram Entity-Relationship (ERD)

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string email UK
        string password
        string role
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    site_settings {
        bigint id PK
        string group
        string key UK
        text value_id
        text value_en
        string type
        timestamp created_at
        timestamp updated_at
    }

    hero_slides {
        bigint id PK
        string image_path
        string title_id
        string title_en
        text subtitle_id
        text subtitle_en
        string cta_label_id
        string cta_label_en
        string cta_url
        int sort_order
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    metrics {
        bigint id PK
        string value_text
        bigint numeric_target
        string prefix
        string suffix
        string label_id
        string label_en
        int sort_order
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    pages {
        bigint id PK
        string slug UK
        string template
        string title_id
        string title_en
        string subtitle_id
        string subtitle_en
        text excerpt_id
        text excerpt_en
        longtext body_id
        longtext body_en
        string hero_image
        string meta_title_id
        string meta_title_en
        text meta_description_id
        text meta_description_en
        boolean is_published
        int sort_order
        timestamp created_at
        timestamp updated_at
    }

    categories {
        bigint id PK
        string type
        string slug UK
        string name_id
        string name_en
        text description_id
        text description_en
        int sort_order
        timestamp created_at
        timestamp updated_at
    }

    posts {
        bigint id PK
        bigint category_id FK
        bigint author_id FK
        string slug UK
        string title_id
        string title_en
        text excerpt_id
        text excerpt_en
        longtext body_id
        longtext body_en
        string featured_image
        string status
        timestamp published_at
        bigint views_count
        string meta_title_id
        string meta_title_en
        text meta_description_id
        text meta_description_en
        timestamp created_at
        timestamp updated_at
    }

    business_units {
        bigint id PK
        bigint category_id FK
        string slug UK
        string entity_type
        string name_id
        string name_en
        text summary_id
        text summary_en
        longtext description_id
        longtext description_en
        string logo_path
        string cover_image
        string external_url
        string email
        string phone
        text address
        boolean is_featured
        boolean is_published
        int sort_order
        timestamp created_at
        timestamp updated_at
    }

    contact_messages {
        bigint id PK
        string name
        string email
        string subject
        text message
        string ip_hash
        string status
        text admin_note
        timestamp created_at
        timestamp updated_at
    }

    page_views {
        bigint id PK
        string path
        string locale
        string viewable_type
        bigint viewable_id
        string visitor_hash
        string referrer
        date viewed_date
        timestamp created_at
    }

    partners {
        bigint id PK
        string name
        string logo_path
        string url
        int sort_order
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    users ||--o{ posts : "authors"
    categories ||--o{ posts : "classifies"
    categories ||--o{ business_units : "classifies"
    posts ||--o{ page_views : "tracked_as_viewable"
    business_units ||--o{ page_views : "tracked_as_viewable"
    pages ||--o{ page_views : "tracked_as_viewable"
```

> Catatan: tabel infrastruktur bawaan Laravel (`sessions`, `cache`, `cache_locks`, `jobs`, `failed_jobs`, `password_reset_tokens`) tetap memakai migrasi standar Laravel dan terpisah dari 11 tabel domain di atas.

### 4.2 Spesifikasi Kolom, Tipe Data, Indeks, dan Foreign Key

#### 1. `users`
Akun pengelola CMS admin.

| Kolom | Tipe MySQL | Nullable | Default | Indeks / Constraint | Keterangan |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto | `PRIMARY KEY` | Identifier unik |
| `name` | `VARCHAR(120)` | Tidak | - | - | Nama lengkap admin |
| `email` | `VARCHAR(191)` | Tidak | - | `UNIQUE` | Kredensial login |
| `password` | `VARCHAR(255)` | Tidak | - | - | Hash bcrypt/argon2id via Laravel |
| `role` | `VARCHAR(30)` | Tidak | `'editor'` | `INDEX` | Nilai valid: `admin`, `editor` |
| `is_active` | `BOOLEAN` | Tidak | `true` | `INDEX` | Nonaktifkan akses tanpa hapus riwayat artikel |
| `remember_token` | `VARCHAR(100)` | Ya | `NULL` | - | Standar sesi "ingat saya" Laravel |
| `created_at` | `TIMESTAMP` | Ya | `NULL` | - | Timestamp pembuatan |
| `updated_at` | `TIMESTAMP` | Ya | `NULL` | - | Timestamp pembaruan |

#### 2. `site_settings`
Konfigurasi global dwibahasa: kontak, alamat, link sosmed, embed peta, label brand, URL PDF company profile, serta metadata footer.

| Kolom | Tipe MySQL | Nullable | Default | Indeks / Constraint | Keterangan |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto | `PRIMARY KEY` | Identifier unik |
| `group` | `VARCHAR(50)` | Tidak | `'general'` | `INDEX` | Kelompok setting (`brand`, `contact`, `social`, `map`, `documents`, `footer`) |
| `key` | `VARCHAR(100)` | Tidak | - | `UNIQUE` | Kunci unik (mis. `contact_phone`, `compro_pdf_url`) |
| `value_id` | `TEXT` | Ya | `NULL` | - | Nilai Bahasa Indonesia (atau nilai tunggal untuk URL/email/telp) |
| `value_en` | `TEXT` | Ya | `NULL` | - | Nilai Bahasa Inggris |
| `type` | `VARCHAR(30)` | Tidak | `'text'` | - | Tipe input CMS: `text`, `textarea`, `url`, `email`, `file`, `boolean`, `embed` |
| `created_at` | `TIMESTAMP` | Ya | `NULL` | - | Timestamp pembuatan |
| `updated_at` | `TIMESTAMP` | Ya | `NULL` | - | Timestamp pembaruan |

#### 3. `hero_slides`
Banner carousel beranda dwibahasa.

| Kolom | Tipe MySQL | Nullable | Default | Indeks / Constraint | Keterangan |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto | `PRIMARY KEY` | Identifier unik |
| `image_path` | `VARCHAR(255)` | Tidak | - | - | Path relatif pada disk `public` |
| `title_id` | `VARCHAR(180)` | Tidak | - | - | Judul slide Bahasa Indonesia |
| `title_en` | `VARCHAR(180)` | Ya | `NULL` | - | Judul slide Bahasa Inggris |
| `subtitle_id` | `TEXT` | Ya | `NULL` | - | Subjudul Bahasa Indonesia |
| `subtitle_en` | `TEXT` | Ya | `NULL` | - | Subjudul Bahasa Inggris |
| `cta_label_id` | `VARCHAR(80)` | Ya | `NULL` | - | Label tombol CTA (`id`) |
| `cta_label_en` | `VARCHAR(80)` | Ya | `NULL` | - | Label tombol CTA (`en`) |
| `cta_url` | `VARCHAR(255)` | Ya | `NULL` | - | URL internal relatif atau eksternal tervalidasi (`https://`) |
| `sort_order` | `INT UNSIGNED` | Tidak | `0` | `INDEX` | Urutan tampil (ASC) |
| `is_active` | `BOOLEAN` | Tidak | `true` | `INDEX (is_active, sort_order)` | Status tayang slide |
| `created_at` | `TIMESTAMP` | Ya | `NULL` | - | Timestamp pembuatan |
| `updated_at` | `TIMESTAMP` | Ya | `NULL` | - | Timestamp pembaruan |

#### 4. `metrics`
Empat counter statistik utama di beranda (beserta angka target untuk animasi Alpine.js ringan).

| Kolom | Tipe MySQL | Nullable | Default | Indeks / Constraint | Keterangan |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto | `PRIMARY KEY` | Identifier unik |
| `value_text` | `VARCHAR(40)` | Tidak | - | - | Fallback teks statis (mis. `15+`, `2026`) |
| `numeric_target` | `BIGINT UNSIGNED` | Ya | `NULL` | - | Target numerik animasi counter |
| `prefix` | `VARCHAR(20)` | Ya | `NULL` | - | Awalan tampilan (mis. `Rp `) |
| `suffix` | `VARCHAR(20)` | Ya | `NULL` | - | Akhiran tampilan (mis. `+`, `%`, ` M`) |
| `label_id` | `VARCHAR(120)` | Tidak | - | - | Label statistik Bahasa Indonesia |
| `label_en` | `VARCHAR(120)` | Ya | `NULL` | - | Label statistik Bahasa Inggris |
| `sort_order` | `INT UNSIGNED` | Tidak | `0` | `INDEX` | Urutan tampil (ASC) |
| `is_active` | `BOOLEAN` | Tidak | `true` | `INDEX (is_active, sort_order)` | Status tampil counter |
| `created_at` | `TIMESTAMP` | Ya | `NULL` | - | Timestamp pembuatan |
| `updated_at` | `TIMESTAMP` | Ya | `NULL` | - | Timestamp pembaruan |

#### 5. `pages`
Halaman statis terkelola CMS (profil, SDM, renstra, SOP, sarpras, aksesibilitas, legal, kontak).

| Kolom | Tipe MySQL | Nullable | Default | Indeks / Constraint | Keterangan |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto | `PRIMARY KEY` | Identifier unik |
| `slug` | `VARCHAR(160)` | Tidak | - | `UNIQUE` | Slug URL kanonikal (mis. `profil`, `privacy-policy`) |
| `template` | `ENUM('standard','profile','governance','accessibility','legal','contact')` | Tidak | `'standard'` | `INDEX` | Archetype Blade renderer |
| `title_id` | `VARCHAR(200)` | Tidak | - | - | Judul halaman (`id`) |
| `title_en` | `VARCHAR(200)` | Ya | `NULL` | - | Judul halaman (`en`) |
| `subtitle_id` | `VARCHAR(255)` | Ya | `NULL` | - | Subjudul header (`id`) |
| `subtitle_en` | `VARCHAR(255)` | Ya | `NULL` | - | Subjudul header (`en`) |
| `excerpt_id` | `TEXT` | Ya | `NULL` | - | Ringkasan (`id`) |
| `excerpt_en` | `TEXT` | Ya | `NULL` | - | Ringkasan (`en`) |
| `body_id` | `LONGTEXT` | Ya | `NULL` | - | Konten HTML tersanitasi (`id`) |
| `body_en` | `LONGTEXT` | Ya | `NULL` | - | Konten HTML tersanitasi (`en`) |
| `hero_image` | `VARCHAR(255)` | Ya | `NULL` | - | Gambar banner halaman pada disk `public` |
| `meta_title_id` | `VARCHAR(160)` | Ya | `NULL` | - | SEO title (`id`) |
| `meta_title_en` | `VARCHAR(160)` | Ya | `NULL` | - | SEO title (`en`) |
| `meta_description_id` | `VARCHAR(320)` | Ya | `NULL` | - | SEO meta description (`id`) |
| `meta_description_en` | `VARCHAR(320)` | Ya | `NULL` | - | SEO meta description (`en`) |
| `is_published` | `BOOLEAN` | Tidak | `true` | `INDEX (is_published, sort_order)` | Status publikasi |
| `sort_order` | `INT UNSIGNED` | Tidak | `0` | - | Urutan daftar |
| `created_at` | `TIMESTAMP` | Ya | `NULL` | - | Timestamp pembuatan |
| `updated_at` | `TIMESTAMP` | Ya | `NULL` | - | Timestamp pembaruan |

#### 6. `categories`
Taksonomi tunggal bertipe untuk artikel berita (`post`) dan unit usaha (`business_unit`).

| Kolom | Tipe MySQL | Nullable | Default | Indeks / Constraint | Keterangan |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto | `PRIMARY KEY` | Identifier unik |
| `type` | `ENUM('post','business_unit')` | Tidak | `'post'` | `INDEX (type, sort_order)` | Ruang lingkup kategori |
| `slug` | `VARCHAR(140)` | Tidak | - | `UNIQUE` | Slug bersih tanpa akhiran konflik seperti `-2` |
| `name_id` | `VARCHAR(120)` | Tidak | - | - | Nama kategori (`id`) |
| `name_en` | `VARCHAR(120)` | Ya | `NULL` | - | Nama kategori (`en`) |
| `description_id` | `TEXT` | Ya | `NULL` | - | Deskripsi kategori (`id`) |
| `description_en` | `TEXT` | Ya | `NULL` | - | Deskripsi kategori (`en`) |
| `sort_order` | `INT UNSIGNED` | Tidak | `0` | - | Urutan tampil |
| `created_at` | `TIMESTAMP` | Ya | `NULL` | - | Timestamp pembuatan |
| `updated_at` | `TIMESTAMP` | Ya | `NULL` | - | Timestamp pembaruan |

#### 7. `posts`
Artikel berita, publikasi, dan pembaruan kegiatan.

| Kolom | Tipe MySQL | Nullable | Default | Indeks / Constraint | Keterangan |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto | `PRIMARY KEY` | Identifier unik |
| `category_id` | `BIGINT UNSIGNED` | Ya | `NULL` | `FK -> categories.id (NULL ON DELETE)` | Kategori artikel |
| `author_id` | `BIGINT UNSIGNED` | Tidak | - | `FK -> users.id (RESTRICT ON DELETE)` | Penulis / admin penerbit |
| `slug` | `VARCHAR(191)` | Tidak | - | `UNIQUE` | Slug kanonikal untuk `/blog/{slug}` |
| `title_id` | `VARCHAR(220)` | Tidak | - | - | Judul artikel (`id`) |
| `title_en` | `VARCHAR(220)` | Ya | `NULL` | - | Judul artikel (`en`) |
| `excerpt_id` | `TEXT` | Ya | `NULL` | - | Ringkasan kartu berita (`id`) |
| `excerpt_en` | `TEXT` | Ya | `NULL` | - | Ringkasan kartu berita (`en`) |
| `body_id` | `LONGTEXT` | Tidak | - | - | Isi artikel HTML tersanitasi (`id`) |
| `body_en` | `LONGTEXT` | Ya | `NULL` | - | Isi artikel HTML tersanitasi (`en`) |
| `featured_image` | `VARCHAR(255)` | Ya | `NULL` | - | Gambar utama pada disk `public` |
| `status` | `ENUM('draft','published')` | Tidak | `'draft'` | `INDEX (status, published_at)` | Status publikasi |
| `published_at` | `TIMESTAMP` | Ya | `NULL` | `INDEX` | Tanggal/waktu tayang efektif |
| `views_count` | `BIGINT UNSIGNED` | Tidak | `0` | - | Penghitung ringkas pembaca artikel |
| `meta_title_id` | `VARCHAR(160)` | Ya | `NULL` | - | SEO title (`id`) |
| `meta_title_en` | `VARCHAR(160)` | Ya | `NULL` | - | SEO title (`en`) |
| `meta_description_id` | `VARCHAR(320)` | Ya | `NULL` | - | SEO meta description (`id`) |
| `meta_description_en` | `VARCHAR(320)` | Ya | `NULL` | - | SEO meta description (`en`) |
| `created_at` | `TIMESTAMP` | Ya | `NULL` | - | Timestamp pembuatan |
| `updated_at` | `TIMESTAMP` | Ya | `NULL` | - | Timestamp pembaruan |

#### 8. `business_units`
Direktori unit usaha berbadan hukum, non-badan hukum, dan unit kerja khusus.

| Kolom | Tipe MySQL | Nullable | Default | Indeks / Constraint | Keterangan |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto | `PRIMARY KEY` | Identifier unik |
| `category_id` | `BIGINT UNSIGNED` | Ya | `NULL` | `FK -> categories.id (NULL ON DELETE)` | Sektor / kategori usaha |
| `slug` | `VARCHAR(160)` | Tidak | - | `UNIQUE` | Slug detail `/unit-usaha/{slug}` |
| `entity_type` | `ENUM('legal_entity','non_legal_entity','special_unit')` | Tidak | `'legal_entity'` | `INDEX (entity_type, is_published, sort_order)` | Klasifikasi hukum unit |
| `name_id` | `VARCHAR(180)` | Tidak | - | - | Nama unit (`id`) |
| `name_en` | `VARCHAR(180)` | Ya | `NULL` | - | Nama unit (`en`) |
| `summary_id` | `TEXT` | Ya | `NULL` | - | Ringkasan kartu (`id`) |
| `summary_en` | `TEXT` | Ya | `NULL` | - | Ringkasan kartu (`en`) |
| `description_id` | `LONGTEXT` | Ya | `NULL` | - | Profil lengkap HTML tersanitasi (`id`) |
| `description_en` | `LONGTEXT` | Ya | `NULL` | - | Profil lengkap HTML tersanitasi (`en`) |
| `logo_path` | `VARCHAR(255)` | Ya | `NULL` | - | Logo unit usaha |
| `cover_image` | `VARCHAR(255)` | Ya | `NULL` | - | Foto sampul halaman detail |
| `external_url` | `VARCHAR(255)` | Ya | `NULL` | - | Situs resmi unit (`https://`) |
| `email` | `VARCHAR(191)` | Ya | `NULL` | - | Email layanan unit |
| `phone` | `VARCHAR(40)` | Ya | `NULL` | - | Nomor telepon unit |
| `address` | `TEXT` | Ya | `NULL` | - | Alamat lokasi unit |
| `is_featured` | `BOOLEAN` | Tidak | `false` | `INDEX` | Sorotan beranda |
| `is_published` | `BOOLEAN` | Tidak | `true` | `INDEX` | Status tayang publik |
| `sort_order` | `INT UNSIGNED` | Tidak | `0` | - | Urutan tampil |
| `created_at` | `TIMESTAMP` | Ya | `NULL` | - | Timestamp pembuatan |
| `updated_at` | `TIMESTAMP` | Ya | `NULL` | - | Timestamp pembaruan |

#### 9. `contact_messages`
Pesan masuk dari formulir publik `/hubungi-kami`.

| Kolom | Tipe MySQL | Nullable | Default | Indeks / Constraint | Keterangan |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto | `PRIMARY KEY` | Identifier unik |
| `name` | `VARCHAR(120)` | Tidak | - | - | Nama pengirim |
| `email` | `VARCHAR(191)` | Tidak | - | - | Email balasan pengirim |
| `subject` | `VARCHAR(180)` | Tidak | - | - | Perihal pesan |
| `message` | `TEXT` | Tidak | - | - | Isi pesan teks polos (disanitasi/di-escape saat render) |
| `ip_hash` | `CHAR(64)` | Ya | `NULL` | `INDEX` | SHA-256 bersalt harian dari IP (tanpa IP mentah) |
| `status` | `ENUM('unread','read','archived')` | Tidak | `'unread'` | `INDEX (status, created_at)` | Status penanganan admin |
| `admin_note` | `TEXT` | Ya | `NULL` | - | Catatan tindak lanjut internal |
| `created_at` | `TIMESTAMP` | Ya | `NULL` | - | Waktu masuk pesan |
| `updated_at` | `TIMESTAMP` | Ya | `NULL` | - | Waktu perubahan status/catatan |

#### 10. `page_views`
Log analitik kunjungan ringan yang ramah privasi (*append-only*, tanpa IP mentah, tanpa `updated_at`).

| Kolom | Tipe MySQL | Nullable | Default | Indeks / Constraint | Keterangan |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto | `PRIMARY KEY` | Identifier unik |
| `path` | `VARCHAR(255)` | Tidak | - | `INDEX` | Path URL ternormalisasi tanpa query sensitif |
| `locale` | `VARCHAR(5)` | Tidak | `'id'` | - | Bahasa aktif saat kunjungan (`id` atau `en`) |
| `viewable_type` | `VARCHAR(120)` | Ya | `NULL` | `INDEX (viewable_type, viewable_id)` | Morph class model (mis. `App\Models\Post`) |
| `viewable_id` | `BIGINT UNSIGNED` | Ya | `NULL` | (bagian dari indeks morph) | ID entitas terkait |
| `visitor_hash` | `CHAR(64)` | Tidak | - | `INDEX` | `SHA-256(APP_KEY + viewed_date + ip + user_agent)` |
| `referrer` | `VARCHAR(255)` | Ya | `NULL` | - | Host/URL referrer yang telah dipotong 255 karakter |
| `viewed_date` | `DATE` | Tidak | - | `INDEX (viewed_date, path)` | Tanggal kunjungan untuk agregasi harian cepat |
| `created_at` | `TIMESTAMP` | Tidak | `CURRENT_TIMESTAMP` | - | Waktu pencatatan |

#### 11. `partners`
Logo mitra/afiliasi untuk marquee footer.

| Kolom | Tipe MySQL | Nullable | Default | Indeks / Constraint | Keterangan |
| :--- | :--- | :---: | :---: | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto | `PRIMARY KEY` | Identifier unik |
| `name` | `VARCHAR(120)` | Tidak | - | - | Nama mitra (wajib dipakai sebagai `alt` gambar) |
| `logo_path` | `VARCHAR(255)` | Tidak | - | - | Path relatif logo pada disk `public` |
| `url` | `VARCHAR(255)` | Ya | `NULL` | - | Tautan opsional ke situs mitra (`https://`) |
| `sort_order` | `INT UNSIGNED` | Tidak | `0` | `INDEX` | Urutan marquee |
| `is_active` | `BOOLEAN` | Tidak | `true` | `INDEX (is_active, sort_order)` | Status tampil logo |
| `created_at` | `TIMESTAMP` | Ya | `NULL` | - | Timestamp pembuatan |
| `updated_at` | `TIMESTAMP` | Ya | `NULL` | - | Timestamp pembaruan |

---

## 05 Peta Routing Lengkap (`routes/web.php`)

### 5.1 Konvensi Rute Kanonikal & Resolusi Konflik Slug

Untuk menghindari tabrakan antara slug halaman statis dan slug artikel berita (temuan pada baseline WordPress `/{post-slug}/`), RAKAMA menetapkan:
1. **Artikel berita kanonikal**: `/blog/{slug}`.
2. **Alias berita lama**: `/berita/{slug}` melakukan **HTTP 301 Redirect** permanen ke `/blog/{slug}`.
3. **Redirect legacy `/{post-slug}` (opsional)**: hanya dipasang melalui `Route::fallback(...)` terbatasi yang memeriksa keberadaan `posts.slug` terpublikasi; jika cocok, sistem mengembalikan HTTP 301 ke `/blog/{slug}`; jika tidak cocok, sistem mengembalikan HTTP 404.
4. **Switching Bahasa Tanpa Prefix URL**: `/locale/{lang}` memvalidasi whitelist `['id', 'en']`, menyimpan ke session, lalu `redirect()->back()` (dengan fallback ke `/`).
5. **Tanpa Trailing-Slash Ganda / Eksposur Internal**: seluruh URL menggunakan format konsisten tanpa *trailing slash* tambahan, dan `sitemap.xml` hanya memuat halaman, unit usaha, kategori, serta artikel terpublikasi.

```mermaid
flowchart TD
    Req["Permintaan HTTP Masuk"] --> LocCheck{"GET /locale/{lang}?"}
    LocCheck -->|"Ya (id|en)"| SetSess["Simpan Session Locale & Redirect Back"]
    LocCheck -->|"Tidak"| AdminCheck{"Prefix /admin/*?"}
    AdminCheck -->|"Ya"| AuthMW["Middleware auth + active"]
    AuthMW --> AdminRoute["Livewire Admin CMS"]
    AdminCheck -->|"Tidak"| PublicCheck{"Cocok Route Publik Eksplisit?"}
    PublicCheck -->|"Ya: /berita/{slug}"| Redir301["301 Redirect ke /blog/{slug}"]
    PublicCheck -->|"Ya: Halaman/Unit/Blog/Category/Search"| Render["Render Blade / Livewire + TrackPageView"]
    PublicCheck -->|"Tidak (Fallback)"| LegacyPost{"Ada published post slug cocok?"}
    LegacyPost -->|"Ya"| Redir301
    LegacyPost -->|"Tidak"| NotFound["HTTP 404 Page"]
```

### 5.2 Daftar Rute Publik

| Method | URI | Nama Rute | Handler | Catatan / Archetype |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/locale/{lang}` | `locale.switch` | `LocaleController@switch` | Whitelist `id`, `en`; simpan di session |
| `GET` | `/` | `home` | `HomeController@index` | Hero carousel, 4 metrics, featured units, berita terbaru, partners |
| `GET` | `/profil` | `pages.profile` | `PageController@show` (`slug: profil`) | Mendukung anchor `#visi-misi`, `#tugas-pokok-dan-fungsi`, `#peran-dan-nilai-dasar`, `#nilai-organisasi` |
| `GET` | `/unit-usaha` | `units.index` | `BusinessUnitController@index` | Direktori gabungan dengan filter Livewire |
| `GET` | `/unit-usaha/{slug}` | `units.show` | `BusinessUnitController@show` | Halaman detail unit usaha individual |
| `GET` | `/unit-usaha-berbadan-hukum` | `units.legal` | `BusinessUnitController@legal` | Filter `entity_type = legal_entity` |
| `GET` | `/unit-usaha-non-badan-hukum` | `units.non-legal` | `BusinessUnitController@nonLegal` | Filter `non_legal_entity` & seksi `#unit-kerja-khusus` (`special_unit`) |
| `GET` | `/rencana-strategis` | `pages.renstra` | `PageController@show` (`slug: rencana-strategis`) | Template `governance` |
| `GET` | `/standar-operasional-prosedur` | `pages.sop` | `PageController@show` (`slug: standar-operasional-prosedur`) | Template `governance` |
| `GET` | `/sumber-daya-manusia` | `pages.sdm` | `PageController@show` (`slug: sumber-daya-manusia`) | Template `profile` |
| `GET` | `/sumber-daya-sarana-prasarana` | `pages.sarpras` | `PageController@show` (`slug: sumber-daya-sarana-prasarana`) | Template `standard` |
| `GET` | `/blog` | `blog.index` | `PostController@index` | Arsip berita dengan filter kategori & pencarian Livewire |
| `GET` | `/blog/{slug}` | `blog.show` | `PostController@show` | Kanonikal detail artikel berita |
| `GET` | `/berita/{slug}` | `blog.legacy-alias` | Closure / Controller | `301` redirect ke `route('blog.show', $slug)` |
| `GET` | `/category/{slug}` | `category.show` | `CategoryController@show` | Arsip berita / unit berdasarkan kategori |
| `GET` | `/hubungi-kami` | `contact.show` | `PageController@contact` | Halaman kontak + Livewire `ContactFormSection` (`throttle` pada aksi submit) |
| `GET` | `/accessibility` | `pages.accessibility` | `PageController@show` (`slug: accessibility`) | Template `accessibility` |
| `GET` | `/terms-of-use` | `pages.terms` | `PageController@show` (`slug: terms-of-use`) | Template `legal` |
| `GET` | `/privacy-policy` | `pages.privacy` | `PageController@show` (`slug: privacy-policy`) | URL permanen (memperbaiki bug preview draft audit) |
| `GET` | `/search` | `search.index` | `SearchController@index` | Pencarian global lintas halaman, unit usaha, dan berita via Livewire |
| `GET` | `/sitemap.xml` | `sitemap` | `SitemapController@index` | XML dinamis hanya entitas terpublikasi |

### 5.3 Daftar Rute Panel CMS Admin (`/admin/*`)

Seluruh rute admin selain `/admin/login` wajib dilindungi middleware `['auth', 'admin.active']`. Rute `/admin/login` dilindungi `['guest']` dan `throttle:login`.

| Method | URI | Nama Rute | Handler | Fungsi Utama |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/admin/login` | `admin.login` | `App\Livewire\Admin\Auth\Login` | Form login admin berbasis Livewire v3 |
| `POST` | `/admin/logout` | `admin.logout` | `AdminAuthController@logout` | Invalidasi sesi & regenerasi CSRF token |
| `GET` | `/admin` | `admin.dashboard` | `App\Livewire\Admin\Dashboard` | Ringkasan analitik kunjungan, artikel populer, pesan belum dibaca |
| `GET` | `/admin/pages` | `admin.pages.index` | `App\Livewire\Admin\PageManager` | CRUD halaman statis dwibahasa & SEO meta |
| `GET` | `/admin/business-units` | `admin.business-units.index` | `App\Livewire\Admin\BusinessUnitManager` | CRUD unit usaha, logo, cover, tipe badan hukum |
| `GET` | `/admin/posts` | `admin.posts.index` | `App\Livewire\Admin\PostManager` | CRUD berita, draft/publish, featured image, preview |
| `GET` | `/admin/categories` | `admin.categories.index` | `App\Livewire\Admin\CategoryManager` | CRUD kategori `post` dan `business_unit` |
| `GET` | `/admin/hero-slides` | `admin.hero-slides.index` | `App\Livewire\Admin\HeroSlideManager` | CRUD & pengurutan slide beranda |
| `GET` | `/admin/messages` | `admin.messages.index` | `App\Livewire\Admin\MessageInbox` | Inbox pesan kontak, ubah status (`read`/`archived`), catatan internal |
| `GET` | `/admin/settings` | `admin.settings.index` | `App\Livewire\Admin\SettingsManager` | Setting situs, upload PDF compro, tab manajemen `metrics` & `partners` |

---

## 06 Lima Alur Data Utama

### 6.1 Submit Formulir Hubungi Kami

```mermaid
sequenceDiagram
    actor User as Pengunjung
    participant LW as Livewire ContactFormSection
    participant Form as ContactForm (Form Object)
    participant RL as RateLimiter
    participant DB as MySQL contact_messages
    participant Mail as Mail Log / Mailpit

    User->>LW: Isi nama, email, subjek, pesan & klik Kirim
    LW->>RL: Periksa kuota per ip_hash (mis. 5 req/10 mnt)
    RL-->>LW: Diizinkan / 429 terlalu banyak percobaan
    LW->>Form: Validasi server-side (required, email, max length)
    Form-->>LW: Payload tervalidasi
    LW->>DB: Insert contact_messages (status='unread', ip_hash SHA-256 harian)
    LW->>Mail: Kirim notifikasi internal (opsional ke log/Mailpit)
    LW-->>User: Reset form + banner sukses terlokalisasi
```

Catatan keamanan: kolom `ip_hash` memakai `hash('sha256', config('app.key') . '|' . now()->toDateString() . '|' . request()->ip())`. Alamat IP mentah tidak pernah disimpan.

### 6.2 Pencarian & Filter Direktori / Berita (Livewire v3)

1. Pengguna mengetik kata kunci atau memilih kategori/tipe entitas pada halaman `/unit-usaha`, `/blog`, atau `/search`.
2. Input menggunakan `wire:model.live.debounce.300ms` dan parameter query disinkronkan via atribut `#[Url]` agar tautan hasil filter dapat dibagikan.
3. Komponen Livewire menjalankan kueri Eloquent terparameterisasi dengan *eager loading* (`with('category')`) dan pagination (`paginate(9)` atau `paginate(12)`).
4. Antarmuka menangani 4 state secara eksplisit: *idle*, *loading* (`wire:loading`), *empty* (pesan kosong + tombol reset filter), dan *error* (fallback ramah pengguna).
5. Saat hasil dirender ulang, kartu menggunakan `wire:key` unik untuk mencegah anomali diffing DOM.

### 6.3 Pergantian Bahasa ID / EN

1. Pengguna menekan toggle `ID` atau `EN` pada topbar/header (mengarah ke `GET /locale/{lang}`).
2. `LocaleController` memeriksa apakah `{lang}` termasuk whitelist `['id', 'en']`; bila tidak valid, tolak dengan `abort(404)` atau fallback `id`.
3. Nilai disimpan ke `session(['locale' => $lang])`, lalu diarahkan kembali ke halaman sebelumnya (`redirect()->back(fallback: route('home'))`).
4. Pada request berikutnya, middleware `SetLocale` membaca `session('locale', config('app.locale', 'id'))` dan memanggil `app()->setLocale($locale)`.
5. Blade menampilkan teks UI dari `lang/{locale}/*.php`, atribut `<html lang="{{ app()->getLocale() }}">`, serta konten database melalui helper `$model->localized('title')` (jika kolom `*_en` kosong, otomatis fallback ke `*_id`).

### 6.4 Operasi CRUD pada CMS Admin

1. Admin membuka modul di `/admin/*`; middleware `auth` dan `admin.active` memverifikasi sesi serta status `users.is_active`.
2. Aksi *create/edit* mengisi Livewire Form Object (`app/Livewire/Forms/*Form.php`) yang memvalidasi seluruh input, URL eksternal (`http`/`https` only), serta MIME/ukuran berkas gambar/PDF.
3. Field rich text (`body_id`, `body_en`) melewati `HtmlSanitizerService` sebelum disimpan agar bebas skrip XSS.
4. Di dalam `DB::transaction(...)`, sistem menyimpan perubahan model, memindahkan berkas baru ke disk `public` (`storage/app/public/<folder>`), lalu menghapus berkas lama bila diganti/dihapus.
5. Cache ringan terkait (`site_settings`, `hero_slides`, `metrics`, `partners`) di-invalidasi, kemudian UI menampilkan notifikasi status dan menutup modal via event Livewire/Alpine.

### 6.5 Logging Analitik Non-Bot (`TrackPageView`)

1. Request `GET` publik yang merespons `200 OK` melewati middleware `TrackPageView` (berjalan pada fase `terminate` agar tidak menghambat TTFB).
2. Middleware **melewati** pencatatan bila:
   - metode bukan `GET` atau respons bukan HTML `200`,
   - path diawali `/admin`, `/livewire`, `/locale`, `/storage`, `/build`, atau `/sitemap.xml`,
   - header `User-Agent` kosong atau cocok dengan pola bot/crawler umum (`bot`, `crawl`, `spider`, `slurp`, `lighthouse`, `curl`, `wget`).
3. Middleware menghitung `visitor_hash = hash('sha256', config('app.key') . '|' . $date . '|' . $ip . '|' . $ua)`. Tidak ada IP mentah ataupun cookie pelacak lintas situs.
4. Data ditulis ke `page_views` dengan `path`, `locale`, `viewable_type`, `viewable_id` (diisi bila request merender model `Page`, `Post`, atau `BusinessUnit`), `referrer`, dan `viewed_date`.
5. Untuk detail artikel `/blog/{slug}`, `Post::increment('views_count')` dijalankan maksimal satu kali per `visitor_hash` + artikel + hari (deduplikasi via kueri `exists()` ringan pada indeks `page_views(viewable_type, viewable_id)` dan `viewed_date`).

---

## 07 Denah Pohon Folder Laravel (`RAKAMA`)

```text
RAKAMA/
├── .env.example                           # Contoh variabel lingkungan tanpa rahasia
├── .gitignore
├── AGENTS.md                              # Aturan operasional agen AI
├── CLAUDE.md                              # Jembatan satu baris ke AGENTS.md
├── README.md                              # Panduan instalasi pengembang manusia
├── docker-compose.yml                     # MySQL 8.0 (atau MariaDB 11) + Mailpit opsional
├── composer.json                          # Dependensi PHP (Laravel, Livewire v3)
├── package.json                           # Dependensi frontend (Vite, Tailwind CSS)
├── vite.config.js                         # Konfigurasi kompilasi aset
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── HomeController.php         # Beranda publik
│   │   │   ├── LocaleController.php       # Switch bahasa session /locale/{lang}
│   │   │   ├── PageController.php         # Halaman statis & kontak
│   │   │   ├── BusinessUnitController.php # Direktori & detail unit usaha
│   │   │   ├── PostController.php         # Arsip & detail berita /blog/{slug}
│   │   │   ├── CategoryController.php     # Arsip kategori /category/{slug}
│   │   │   ├── SearchController.php       # Halaman pencarian global
│   │   │   ├── SitemapController.php      # Generator /sitemap.xml terpublikasi
│   │   │   └── Admin/
│   │   │       └── AdminAuthController.php # Logout admin
│   │   └── Middleware/
│   │       ├── SetLocale.php              # Terapkan locale session (default id)
│   │       ├── SecurityHeaders.php        # Header keamanan HTTP standar
│   │       ├── TrackPageView.php          # Analitik non-bot SHA-256 harian
│   │       └── EnsureAdminIsActive.php    # Tolak user admin nonaktif
│   ├── Livewire/
│   │   ├── Forms/
│   │   │   ├── ContactForm.php            # Validasi pesan kontak publik
│   │   │   ├── PageForm.php               # Validasi CRUD halaman
│   │   │   ├── BusinessUnitForm.php       # Validasi CRUD unit usaha
│   │   │   ├── PostForm.php               # Validasi CRUD artikel
│   │   │   ├── CategoryForm.php           # Validasi CRUD kategori
│   │   │   ├── HeroSlideForm.php          # Validasi CRUD hero slide
│   │   │   └── SettingForm.php            # Validasi setting, metric, & partner
│   │   ├── Public/
│   │   │   ├── ContactFormSection.php     # Form Hubungi Kami + rate limit
│   │   │   ├── BusinessUnitDirectory.php  # Filter & pencarian unit usaha
│   │   │   ├── PostArchive.php            # Arsip berita + filter kategori
│   │   │   └── GlobalSearch.php           # Pencarian lintas entitas
│   │   └── Admin/
│   │       ├── Auth/
│   │       │   └── Login.php              # Login panel admin
│   │       ├── Dashboard.php              # Metrik kunjungan & ringkasan konten
│   │       ├── PageManager.php
│   │       ├── BusinessUnitManager.php
│   │       ├── PostManager.php
│   │       ├── CategoryManager.php
│   │       ├── HeroSlideManager.php
│   │       ├── MessageInbox.php
│   │       └── SettingsManager.php        # Setting global + tab metrics & partners
│   ├── Models/
│   │   ├── Concerns/
│   │   │   └── HasLocalizedAttributes.php # Helper localized('title') fallback ke id
│   │   ├── User.php
│   │   ├── SiteSetting.php
│   │   ├── HeroSlide.php
│   │   ├── Metric.php
│   │   ├── Page.php
│   │   ├── Category.php
│   │   ├── Post.php
│   │   ├── BusinessUnit.php
│   │   ├── ContactMessage.php
│   │   ├── PageView.php
│   │   └── Partner.php
│   ├── Providers/
│   │   └── AppServiceProvider.php         # preventLazyLoading dev, RateLimiter, View Composer
│   └── Services/
│       ├── AnalyticsService.php           # Query agregasi dashboard & hash pengunjung
│       ├── HtmlSanitizerService.php       # Allowlist sanitasi HTML rich text
│       ├── MediaStorageService.php        # Upload & cleanup berkas disk public
│       └── SiteSettingsService.php        # Akses setting ter-cache & invalidasi
├── bootstrap/
├── config/
├── database/
│   ├── factories/                         # Factory Eloquent untuk pengujian
│   ├── migrations/                        # Seluruh migrasi 11 tabel domain + Laravel
│   └── seeders/
│       ├── DatabaseSeeder.php             # Seeder utama (data contoh netral bebas hak cipta)
│       ├── AdminUserSeeder.php            # Kredensial dari .env (tanpa hardcoded produksi)
│       ├── SiteSettingSeeder.php
│       ├── PageSeeder.php
│       ├── CategorySeeder.php
│       ├── BusinessUnitSeeder.php
│       ├── PostSeeder.php
│       ├── HeroSlideSeeder.php
│       ├── MetricSeeder.php
│       └── PartnerSeeder.php
├── lang/
│   ├── id/                                # Teks UI Bahasa Indonesia (default)
│   │   ├── nav.php
│   │   ├── common.php
│   │   ├── home.php
│   │   ├── contact.php
│   │   ├── search.php
│   │   └── admin.php
│   └── en/                                # Teks UI Bahasa Inggris (paritas kunci 100%)
│       ├── nav.php
│       ├── common.php
│       ├── home.php
│       ├── contact.php
│       ├── search.php
│       └── admin.php
├── public/
│   ├── build/                             # Output Vite (gitignore bila build CI)
│   └── storage/                           # Symlink ke storage/app/public
├── resources/
│   ├── css/
│   │   └── app.css                        # Tailwind CSS & aturan [x-cloak]
│   ├── js/
│   │   └── app.js                         # Inisialisasi Alpine.data ringan
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php              # Shell publik (topbar, header, footer, a11y widget)
│       │   ├── admin.blade.php            # Shell sidebar custom Livewire admin
│       │   └── guest-admin.blade.php      # Shell login admin
│       ├── components/
│       │   ├── ui/                        # Button, badge, card, modal, empty-state, alert
│       │   ├── layout/                    # Topbar, navbar, mobile-drawer, footer, partner-marquee
│       │   └── icons/                     # Blade SVG inline outline 1.5px
│       ├── pages/                         # Archetype halaman publik
│       │   ├── home.blade.php
│       │   ├── standard.blade.php
│       │   ├── profile.blade.php
│       │   ├── governance.blade.php
│       │   ├── accessibility.blade.php
│       │   ├── legal.blade.php
│       │   ├── contact.blade.php
│       │   ├── units-index.blade.php
│       │   ├── unit-show.blade.php
│       │   ├── blog-index.blade.php
│       │   ├── post-show.blade.php
│       │   ├── category-show.blade.php
│       │   └── search.blade.php
│       ├── livewire/
│       │   ├── public/                    # View komponen Livewire publik
│       │   └── admin/                     # View komponen Livewire CMS admin
│       └── sitemap/
│           └── xml.blade.php
├── routes/
│   └── web.php                            # Seluruh rute publik, locale, fallback & /admin
├── storage/
│   └── app/public/                        # Media upload (hero, posts, units, partners, docs)
├── tests/
│   ├── Feature/                           # Uji rute publik, locale, kontak, auth, CRUD admin
│   └── Unit/                              # Uji sanitasi HTML, hash privasi, localized helper
└── docs/
    ├── PRD.md
    ├── DESIGN-SYSTEM.md
    ├── ARCHITECTURE.md
    ├── CODE-STYLE.md
    ├── SECURITY.md
    ├── TESTING.md
    └── audit/
        └── SITEMAP-INVENTORY.md
```

---

## 08 Aturan Skalabilitas, Caching & Modularitas

1. **Caching Ringan Terarah (Tanpa Redis)**: `site_settings`, `hero_slides`, `metrics`, dan `partners` aktif boleh di-cache melalui `Cache::remember(...)` menggunakan driver `database`/`file` bawaan Laravel. Setiap mutasi pada CMS wajib memanggil `Cache::forget(...)` untuk kunci terkait agar perubahan admin langsung tampil.
2. **Batas Ukuran Berkas**: komponen Livewire, controller, atau Blade view idealnya tetap di bawah 250 baris; bila membesar, pisahkan validasi ke `Form Object`, logika domain ke `Services/`, atau potongan antarmuka ke Blade components (`resources/views/components/`).
3. **Kesiapan Produksi Media**: seluruh berkas unggahan disimpan melalui disk `public` dengan nama file acak (`Str::uuid()`) dan divalidasi MIME serta ekstensi. Jangan menyimpan path absolut host Windows/Linux di database.
4. **Kepatuhan Keamanan & Pengujian**: rincian threat model, sanitasi HTML, rate limiting, dan CSP mengacu pada [SECURITY.md](SECURITY.md), sedangkan piramida pengujian PHPUnit mengacu pada [TESTING.md](TESTING.md).
5. **Larangan Mutasi Skema Liar**: setiap perubahan kolom, indeks, atau tabel baru wajib melalui berkas migrasi Laravel dan memperbarui bagian 04 dokumen ini terlebih dahulu.
