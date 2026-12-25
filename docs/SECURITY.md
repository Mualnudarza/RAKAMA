# SECURITY POLICY AND THREAT MODEL — RAKAMA

- **Dokumen Penanggung Jawab**: `PENGUJI` (Direktorat III: Mutu & Keamanan)
- **Lingkup Sistem**: Portal Publik Institusi & Custom Livewire v3 CMS RAKAMA (replatforming BPU UB)
- **Tumpukan Teknologi**: TALL Stack (Tailwind CSS, Alpine.js, Laravel 11/12, Livewire v3) + MySQL 8 via Docker
- **Target Pembaca**: `PEREKAYASA`, `PERANCANG`, `AUDITOR`, `PENGUJI`, dan seluruh agen koding AI
- **Terkait**: [ARCHITECTURE.md](./ARCHITECTURE.md) | [TESTING.md](./TESTING.md) | [SITEMAP-INVENTORY.md](./audit/SITEMAP-INVENTORY.md)

---

## 01 Arsitektur Batas Kepercayaan (Trust Boundaries)

```mermaid
flowchart TD
    Visitor["Pengunjung Publik / Bot"] -->|"HTTPS / GET & POST Form"| Edge["Reverse Proxy & Web Server (Nginx/TLS)"]
    Admin["Pengguna CMS (admin / editor)"] -->|"HTTPS / Auth Session"| Edge
    Edge --> Middleware["Laravel Middleware Pipeline"]
    Middleware -->|"SecurityHeaders, CSRF, Throttle, Locale"| Public["Portal Publik (10 Archetype + Search)"]
    Middleware -->|"auth + role Gate + CSRF"| CMS["CMS Admin (/admin/* & Livewire v3)"]
    Middleware -->|"throttle:5,10 + Honeypot"| Contact["Form Hubungi Kami (/hubungi-kami/)"]
    Public --> Analytics["Service Analitik (Filter Bot + Hash Harian)"]
    Public --> Sanitizer["HTML Allowlist Sanitizer (Rich-Text CMS)"]
    CMS --> Upload["Upload Validator (MIME + UUID + Size Limit)"]
    Public & CMS & Contact & Analytics --> DB[("MySQL 8 Docker (127.0.0.1 Only)")]
    Upload --> Storage["Storage Disk (Non-Executable)"]
```

---

## 02 Model Ancaman Ringkas (STRIDE)

| Kategori STRIDE | Permukaan / Aset | Skenario Ancaman Spesifik | Risiko | Mitigasi Teknis Wajib | ID Uji |
| :--- | :--- | :--- | :---: | :--- | :--- |
| **S**poofing | `/admin/login`, Sesi Admin | Brute-force password, credential stuffing, session fixation | Tinggi | Hashing `bcrypt`/`argon2id`, `throttle` 5/menit, `session()->regenerate()`, cookie `HttpOnly` + `SameSite=Lax` + `Secure` | `TC-CMS-02`, `TC-CMS-03` |
| **T**ampering | `/livewire/update`, CMS CRUD, Form Kontak | Manipulasi ID record pada action Livewire (IDOR), stored XSS via rich-text, CSRF | Tinggi | Properti `#[Locked]`, `Gate::authorize()` di setiap action Livewire, `@csrf`, escaping `{{ }}`, HTML allowlist sanitizer | `TC-SEC-01`, `TC-SEC-04` |
| **R**epudiation | CMS Admin & Inbox | Perubahan konten, penghapusan artikel, atau perubahan Settings tanpa jejak | Sedang | Catat `updated_by`/`created_by` pada entitas utama dan log audit terstruktur (login gagal/sukses, mutasi kritis) tanpa data sensitif | `TC-CMS-04` s.d. `TC-CMS-10` |
| **I**nformation Disclosure | `page_views`, `.env`, Error Handler, MySQL Docker | Kebocoran IP mentah pengunjung, kredensial DB di Git, port MySQL terbuka ke publik, stack trace produksi | Tinggi | Hash visitor harian SHA-256, `APP_DEBUG=false`, `.env` di `.gitignore`, bind port MySQL ke `127.0.0.1:3306:3306` | `TC-ANL-03`, `TC-SEC-05` |
| **D**enial of Service | `/admin/login`, `/hubungi-kami/`, `/search` | Spam massal inbox kontak, flooding query pencarian, bot merusak metrik analitik | Sedang | Rate limiting (`throttle:5,10` kontak, `throttle:5,1` login, `throttle:60,1` search), honeypot form, filter User-Agent bot | `TC-FORM-03`, `TC-FORM-04`, `TC-ANL-02` |
| **E**levation of Privilege | `/admin/*`, Upload Media/PDF | Akun `editor` mengakses fitur `admin`; unggah berkas `.php`/`.svg` berbahaya (RCE / stored XSS) | Kritis | Middleware role & Gate per action, validasi MIME nyata + allowlist ekstensi, nama UUID, blokir `.php`/`.svg`, nonaktifkan eksekusi script di `/storage/` | `TC-CMS-05`, `TC-SEC-03` |

---

## 03 Autentikasi & Otorisasi Admin

### 3.1 Kredensial & Sesi
1. **Hashing Kata Sandi**: Gunakan `argon2id` (`HASH_DRIVER=argon2id`) atau `bcrypt` dengan minimal `BCRYPT_ROUNDS=12`. Dilarang menyimpan kata sandi plaintext, MD5, atau SHA-1.
2. **Siklus Sesi Aman**:
   - Saat login berhasil: panggil `$request->session()->regenerate()` untuk mencegah *session fixation*.
   - Saat logout: panggil `Auth::logout()`, `$request->session()->invalidate()`, dan `$request->session()->regenerateToken()`.
3. **Atribut Cookie Sesi** (`.env` produksi):
   - `SESSION_HTTP_ONLY=true`
   - `SESSION_SAME_SITE=lax`
   - `SESSION_SECURE_COOKIE=true` (wajib pada HTTPS produksi)
   - `SESSION_ENCRYPT=true` (direkomendasikan)

### 3.2 Matriks Akses Role (`admin` vs `editor` vs `guest`)

| Modul / Rute | `guest` | `editor` | `admin` |
| :--- | :---: | :---: | :---: |
| Portal publik (10 archetype, `/search`, `/hubungi-kami/`) | Izinkan | Izinkan | Izinkan |
| `/admin/login` | Izinkan | Redirect dashboard | Redirect dashboard |
| Dashboard Analitik (`/admin`) | Tolak (`302`) | Izinkan (baca) | Izinkan (baca) |
| CRUD Halaman, Artikel, Kategori, Unit Usaha, Hero Slides | Tolak (`302`) | Izinkan | Izinkan |
| Upload Media/PDF tervalidasi | Tolak (`401`/`302`) | Izinkan | Izinkan |
| Inbox Pesan Kontak (baca & ubah status `read`/`unread`) | Tolak (`302`) | Izinkan (baca/status) | Izinkan penuh (termasuk hapus) |
| Settings Situs & Manajemen Akun Pengguna | Tolak (`302`) | Tolak (`403`) | Izinkan |

### 3.3 Proteksi Route `/admin/*` dan Action Livewire v3
Livewire v3 memproses interaksi melalui endpoint bersama `/livewire/update`. Karena itu, proteksi middleware route saja **tidak cukup** untuk mencegah *unauthorized Livewire call* atau IDOR:

1. **Seluruh route `/admin/*`** wajib dibungkus middleware `['auth', 'role:admin,editor']` (dan `role:admin` khusus Settings & manajemen akun).
2. **Setiap komponen Livewire admin** wajib:
   - Memanggil `$this->authorize(...)` atau `Gate::authorize(...)` di dalam `mount()` **dan** di awal setiap action publik (`save`, `delete`, `toggleStatus`, `markAsRead`, dll.).
   - Menandai properti identitas sensitif (`$recordId`, `$userId`, `$pageId`, dll.) dengan atribut `#[Locked]` agar nilainya tidak dapat dimanipulasi dari payload klien.
   - Menggunakan *route/query scoping* tervalidasi saat mengambil model (`Model::findOrFail($this->recordId)`) sebelum melakukan mutasi.

```php
use Livewire\Attributes\Locked;
use Illuminate\Support\Facades\Gate;

#[Locked]
public int $recordId;

public function delete(): void
{
    Gate::authorize('manage-content');
    $article = Article::findOrFail($this->recordId);
    $article->delete();
}
```

---

## 04 Proteksi CSRF & XSS

### 4.1 Cross-Site Request Forgery (CSRF)
- Seluruh form HTML/Blade non-Livewire wajib menyertakan direktif `@csrf`.
- Komponen Livewire v3 menggunakan token CSRF otomatis pada setiap permintaan XHR/fetch; middleware CSRF Laravel tidak boleh dinonaktifkan untuk `/livewire/*`, `/admin/*`, atau `/hubungi-kami/`.
- Aksi pengubahan data (hapus, ubah status, simpan) dilarang menggunakan metode HTTP `GET`.

### 4.2 Cross-Site Scripting (XSS) & Sanitasi Rich-Text CMS
1. **Aturan Default Output Blade**: Wajib menggunakan `{{ $value }}` (auto-escape HTML) untuk seluruh data teks dinamis termasuk judul, nama pengirim kontak, query pencarian, dan metadata.
2. **Larangan `{!! !!}`**: Penggunaan `{!! $content !!}` dilarang keras **kecuali** khusus untuk field *rich-text body* CMS yang telah melewati sanitasi allowlist HTML sisi server sebelum disimpan dan/atau sebelum dirender.
3. **Allowlist Tag & Atribut Aman** (HTML Sanitizer sisi server):
   - **Tag diizinkan**: `p`, `h2`, `h3`, `h4`, `ul`, `ol`, `li`, `a`, `strong`, `em`, `blockquote`, `br`, `img`, `table`, `thead`, `tbody`, `tr`, `th`, `td`.
   - **Atribut diizinkan (terbatas per tag)**:
     - `a`: `href`, `title`, `target`, `rel` (validasi protokol `http:`, `https:`, `mailto:`, `tel:`, atau path relatif `/`; paksa `rel="noopener noreferrer"` bila `target="_blank"`).
     - `img`: `src`, `alt`, `title`, `width`, `height`, `loading` (validasi `src` hanya `https:`, `http:`, atau path relatif `/`).
     - `th`, `td`: `colspan`, `rowspan`, `scope`.
     - Elemen struktur bila dibutuhkan tema: tidak mengizinkan `style` inline arbitrer tanpa allowlist properti ketat.
   - **Blokir Mutlak**:
     - Tag: `script`, `iframe`, `object`, `embed`, `applet`, `form`, `input`, `button`, `textarea`, `select`, `style`, `link`, `meta`, `base`, `svg`, `math`.
     - Atribut: seluruh atribut event handler `on*` (`onclick`, `onerror`, `onload`, `onmouseover`, `onfocus`, dll.), `srcdoc`, `formaction`.
     - Skema URL berbahaya: `javascript:`, `vbscript:`, `data:text/html`, serta `data:` pada tautan/gambar user-submitted.
4. **Implementasi**: Gunakan helper terpusat (mis. `App\Support\HtmlSanitizer::clean(string $html): string`) berbasis parser DOM / HTMLPurifier resmi yang disetujui pada `ARCHITECTURE.md`. Dilarang menggunakan regex sederhana untuk sanitasi HTML.

---

## 05 Proteksi SQL Injection

1. **Eloquent ORM & Parameterized Queries**: Seluruh akses database wajib menggunakan Eloquent ORM atau Query Builder dengan binding parameter otomatis.
2. **Larangan Raw Interpolation**: Dilarang menggabungkan input pengguna langsung ke `DB::raw()`, `whereRaw()`, `selectRaw()`, `orderByRaw()`, atau `havingRaw()`.
3. **Allowlist Pengurutan & Filter Dinamis**: Apabila endpoint publik (`/blog`, `/unit-usaha`, `/search`) atau tabel CMS mendukung pengurutan kolom dinamis, petakan nilai parameter terhadap array allowlist ketat:

```php
$allowedSorts = ['published_at', 'title', 'created_at'];
$sort = in_array($this->sortBy, $allowedSorts, true) ? $this->sortBy : 'published_at';
$direction = $this->sortDirection === 'asc' ? 'asc' : 'desc';
```

4. **Pencarian LIKE Aman**: Escape karakter wildcard (`%`, `_`, `\`) bila diperlukan dan selalu teruskan pola pencarian sebagai parameter terikat (`where('title', 'like', "%{$escaped}%")`).

---

## 06 Rate Limiting & Anti-Spam

| Endpoint / Aksi | Batas Rate Limit | Kunci Limiter | Respons Saat Terlampaui |
| :--- | :--- | :--- | :--- |
| `POST /admin/login` (atau action login Livewire) | `5` percobaan / `1` menit | Kombinasi `strtolower(email)` + IP | HTTP `429` / pesan cooldown generik |
| `POST /hubungi-kami/` (atau action submit Livewire) | `5` kiriman / `10` menit | Alamat IP klien | HTTP `429 Too Many Requests` |
| `GET /search` | `60` permintaan / `1` menit | Alamat IP klien | HTTP `429 Too Many Requests` |

### Protokol Honeypot Form Hubungi Kami
1. Tambahkan field tersembunyi khusus bot pada form `/hubungi-kami/` (mis. `website` atau `company_url`).
2. Render field agar tidak terlihat oleh pengguna manusia dan diabaikan pembaca layar: `aria-hidden="true"`, `tabindex="-1"`, `autocomplete="off"`, serta kelas visual *off-screen* (mis. `position: absolute; left: -9999px; width: 1px; height: 1px; overflow: hidden;`).
3. **Perilaku Server**: Jika field honeypot bernilai tidak kosong (`filled('website')`):
   - Tolak penyimpanan secara **diam-diam** (*silent drop*): jangan simpan ke database dan jangan kirim notifikasi email.
   - Kembalikan respons sukses generik seperti pengiriman normal agar bot tidak mengetahui aturan deteksi.
   - Catat kejadian ke log keamanan tingkat `notice` (tanpa menyimpan IP mentah maupun isi pesan).

---

## 07 Validasi Upload Media & PDF (CMS)

Seluruh unggahan berkas melalui CMS wajib melewati kontrol berlapis sebelum dipindahkan ke disk publik:

| Jenis Berkas | Ekstensi Allowlist | MIME Nyata (`mimetypes:`) | Ukuran Maksimum | Penyimpanan |
| :--- | :--- | :--- | :---: | :--- |
| Gambar (Hero, Thumbnail, Inline Media) | `jpg`, `jpeg`, `png`, `webp` | `image/jpeg`, `image/png`, `image/webp` | `2 MB` (`max:2048` KB) | `storage/app/public/media/` |
| Dokumen Publik (Company Profile, Renstra, SOP) | `pdf` | `application/pdf` | `10 MB` (`max:10240` KB) | `storage/app/public/documents/` |

Aturan wajib tambahan:
1. **Pemeriksaan Ganda**: Validasi ekstensi sekaligus MIME type nyata hasil inspeksi isi berkas (`finfo` via rule Laravel `mimetypes:` dan `image` untuk berkas gambar). Jangan pernah mempercayai ekstensi atau header `Content-Type` kiriman klien.
2. **Penamaan Acak**: Simpan berkas menggunakan `Str::uuid()->toString() . '.' . $safeExtension`. Dilarang memakai `getClientOriginalName()` sebagai path atau nama berkas fisik.
3. **Blokir Berkas Berbahaya**:
   - Tolak tegas `.php`, `.php3`-`.php8`, `.phtml`, `.phar`, `.js`, `.html`, `.htm`, `.exe`, `.sh`, `.bat`, dan arsip eksekusi.
   - **SVG Dinonaktifkan untuk Upload Pengguna**: Berkas `.svg` berisiko memuat `<script>` atau event handler XSS sehingga ditolak pada form upload CMS. Ikon/ilustrasi SVG hanya boleh berasal dari aset statis terkurasi di dalam repositori.
4. **Pencegahan Eksekusi di Direktori Upload**: Konfigurasi Nginx/web server wajib memblokir eksekusi skrip di dalam `/storage/`:

```nginx
location ~* ^/storage/.*\.(php|phtml|phar|pl|py|jsp|asp|sh|cgi)$ {
    deny all;
    return 403;
}
```

5. **Pembersihan File Yatim**: Saat record media/dokumen dihapus atau diganti di CMS, hapus file fisik terkait melalui `Storage::disk('public')->delete($path)`.

---

## 08 Privasi Analitik (`page_views`)

1. **Larangan Menyimpan IP Mentah**: Alamat IPv4/IPv6 pengunjung **tidak boleh** disimpan dalam tabel `page_views`, tabel log aplikasi, maupun ekspor analitik CMS.
2. **Hash Pengunjung Harian**: Gunakan *daily rotating hash* berbasis kunci aplikasi (`APP_KEY`):

```php
$visitorHash = hash('sha256', $ip . $userAgent . $date . config('app.key'));
```

   - `$date` menggunakan format `Y-m-d` zona waktu aplikasi (`Asia/Jakarta`).
   - Output berpanjang tetap `64` karakter heksadesimal; memungkinkan penghitungan *unique visitor* harian tanpa melacak identitas lintas hari dan tanpa dapat dibalik menjadi IP asli.
3. **Filter Bot & Traffic Internal**:
   - Abaikan pencatatan bila `User-Agent` kosong atau cocok dengan pola bot/crawler umum (`bot`, `crawl`, `spider`, `slurp`, `curl`, `wget`, `python`, `httpx`, `lighthouse`, `headless`, `uptime`, `facebookexternalhit`, dll.).
   - Jangan mencatat permintaan ke `/admin/*`, `/livewire/*`, metode non-`GET`, response error (`>= 400`), maupun aset statis (`css`, `js`, gambar, font, PDF jika dihitung terpisah).
4. **Minimalisasi Data**: Kolom yang diizinkan pada `page_views` cukup meliputi: `path`, `page_type`/`reference_id` (opsional), `locale`, `visitor_hash`, `viewed_date` (atau `created_at`), dan `referrer_host` (domain saja, tanpa query string sensitif).

---

## 09 Security Headers Middleware

Terapkan middleware global `App\Http\Middleware\SecurityHeaders` pada seluruh respons HTTP aplikasi:

| Header | Nilai Wajib | Tujuan Keamanan |
| :--- | :--- | :--- |
| `X-Frame-Options` | `SAMEORIGIN` | Mencegah clickjacking dari domain eksternal |
| `X-Content-Type-Options` | `nosniff` | Mencegah MIME-type sniffing oleh browser |
| `Referrer-Policy` | `strict-origin-when-cross-origin` | Membatasi kebocoran path/query ke domain pihak ketiga |
| `Permissions-Policy` | `camera=(), microphone=(), geolocation=(), payment=(), usb=()` | Menonaktifkan API browser yang tidak diperlukan portal |
| `Strict-Transport-Security` | `max-age=31536000; includeSubDomains` | Memaksa HTTPS (aktifkan **hanya** saat `app()->isProduction()` dan TLS aktif) |

### Catatan Content-Security-Policy (CSP) Ramah Livewire v3, Alpine.js & Google Fonts
- Livewire v3 dan Alpine.js v3 menggunakan evaluasi ekspresi inline pada build standar, sehingga penerapan CSP ketat (`script-src 'self'` tanpa konfigurasi tambahan) dapat mematahkan interaktivitas komponen dan widget aksesibilitas.
- Gunakan strategi bertahap:
  1. Mulai dari **`Content-Security-Policy-Report-Only`** untuk mendeteksi pelanggaran tanpa memutus UI.
  2. Konfigurasikan sumber yang sah:
     - `default-src 'self'`
     - `style-src 'self' 'unsafe-inline' https://fonts.googleapis.com`
     - `font-src 'self' https://fonts.gstatic.com data:`
     - `img-src 'self' data: https:`
     - `connect-src 'self'` (tambahkan origin HMR Vite **hanya** pada environment lokal)
     - `frame-ancestors 'self'` (selaras dengan `X-Frame-Options: SAMEORIGIN`)
     - `object-src 'none'`, `base-uri 'self'`, `form-action 'self'`
     - `script-src`: gunakan **nonce per-request** bersama Alpine CSP build bila memungkinkan pada produksi; bila masih memakai build standar Livewire/Alpine, dokumentasikan kebutuhan `'unsafe-inline'`/`'unsafe-eval'` secara eksplisit dan perketat bertahap sebelum enforce penuh.

---

## 10 Isolasi `.env`, Docker & Error Handling

### 10.1 Tata Kelola Rahasia & `.env`
1. **Dilarang Commit `.env`**: Pastikan `.gitignore` memuat `.env`, `.env.local`, `.env.testing`, `.env.production`, serta file kunci privat (`*.pem`, `*.key`).
2. **`.env.example` Bersih**: Hanya berisi daftar kunci konfigurasi dengan nilai dummy lokal yang aman; tanpa kredensial riil atau `APP_KEY` aktif.
3. **Pemisahan Kredensial & Least Privilege**:
   - Gunakan user dan database terpisah antara lingkungan lokal (`rakama_local`), testing (`rakama_testing`), dan produksi.
   - User DB aplikasi tidak boleh menggunakan hak akses `root`; batasi hanya pada hak DDL/DML yang diperlukan di database aplikasi.

### 10.2 Isolasi Port Docker MySQL 8
Pada `docker-compose.yml`, port MySQL 8 **wajib** di-bind hanya ke antarmuka loopback lokal (`127.0.0.1`) agar tidak terekspos ke jaringan eksternal/LAN:

```yaml
services:
  mysql:
    image: mysql:8.0
    ports:
      - "127.0.0.1:3306:3306"
    environment:
      MYSQL_DATABASE: ${DB_DATABASE}
      MYSQL_USER: ${DB_USERNAME}
      MYSQL_PASSWORD: ${DB_PASSWORD}
      MYSQL_ROOT_PASSWORD: ${DB_ROOT_PASSWORD}
```

### 10.3 Penanganan Error & Kebocoran Informasi
- Produksi wajib menggunakan `APP_DEBUG=false` dan `APP_ENV=production`.
- Dilarang menampilkan *stack trace*, query SQL mentah, nama tabel, atau path direktori server ke respons klien; sediakan halaman error kustom (`403`, `404`, `419`, `429`, `500`).
- Jangan mencatat password, `APP_KEY`, token CSRF, cookie sesi, isi pesan kontak lengkap, maupun alamat IP mentah analitik ke berkas log.

---

## 11 Ceklis Audit Keamanan Pra-Handover

Sebelum rilis atau serah terima, `PENGUJI` wajib memverifikasi seluruh butir berikut:

- [ ] Tidak ada kredensial, token, atau berkas `.env` pada working tree maupun riwayat Git (`git ls-files | grep .env` hanya menampilkan `.env.example`).
- [ ] Seluruh route `/admin/*` dilindungi middleware `auth` + role; setiap action Livewire admin memanggil otorisasi dan memakai `#[Locked]` pada properti ID.
- [ ] Tidak ada `{!! !!}` pada view Blade tanpa melalui `HtmlSanitizer` allowlist.
- [ ] Tidak ada string interpolation input pengguna di query raw SQL.
- [ ] Rate limiter login (`5/1 menit`), kontak (`5/10 menit`), dan honeypot form `/hubungi-kami/` terverifikasi aktif.
- [ ] Upload CMS memvalidasi ekstensi + MIME nyata, batas ukuran `2MB` gambar / `10MB` PDF, penamaan `Str::uuid()`, dan menolak `.php` serta `.svg`.
- [ ] `page_views` hanya menyimpan `visitor_hash` SHA-256 harian tanpa IP mentah dan menyaring bot.
- [ ] Middleware `SecurityHeaders` aktif dan teruji pada respons HTTP publik maupun admin.
- [ ] `docker-compose.yml` mengikat port MySQL ke `127.0.0.1` saja.
- [ ] `composer audit` dan `npm audit --omit=dev` bebas kerentanan tingkat *High*/*Critical* yang belum dimitigasi.
- [ ] Seluruh skenario `TC-SEC-*` dan `TC-ANL-*` pada [TESTING.md](./TESTING.md) berstatus lulus.
