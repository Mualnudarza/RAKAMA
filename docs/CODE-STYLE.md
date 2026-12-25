# CODE STYLE AND CONVENTIONS — RAKAMA

Dokumen Penanggung Jawab: PEREKAYASA (Direktorat II: Teknologi & Rekayasa)
Target Pembaca: Pengembang manusia, Claude Code, Cursor, Codex, dan seluruh instans agen koding.
Repositori: `E:\WORKSPACE\PROJECT\WEB-APPS\RAKAMA`
Rujukan Terkait: [ARCHITECTURE.md](ARCHITECTURE.md) | [DESIGN-SYSTEM.md](DESIGN-SYSTEM.md) | [SECURITY.md](SECURITY.md) | [TESTING.md](TESTING.md)

---

## 01 Prinsip Dasar & Disiplin YAGNI

1. **Strict PHP & Kejelasan**: seluruh berkas PHP wajib mengaktifkan `declare(strict_types=1);`, mengikuti standar **PSR-12**, dan menuliskan tipe parameter serta tipe kembalian secara eksplisit.
2. **Simplicity First (YAGNI Radikal)**: tulis kode sesedikit mungkin yang benar, terbaca, dan dapat diuji.
   - Dilarang membuat *Repository Pattern*, *DTO* berlebih, atau *Interface* abstrak untuk satu implementasi saja; Eloquent Model + Query Scope + Livewire Form Object sudah mencukupi untuk skala RAKAMA.
   - Jika memakai jalan pintas yang disengaja untuk kesederhanaan, tandai dengan komentar:
     `// ponytail: [alasan penyederhanaan & syarat untuk ditingkatkan]`
3. **Surgical Changes**: ubah hanya berkas dan baris yang relevan dengan tugas. Dilarang memformat ulang berkas lain yang tidak diminta.
4. **Larangan Mutlak Emoji**: dilarang menyematkan karakter emoji atau emoticon di seluruh kode PHP, template Blade, berkas terjemahan `lang/*`, komentar kode, seeder, data contoh, pesan commit, maupun teks UI. Gunakan ikon SVG outline inline / Lucide `1.5px`.

---

## 02 Standar PHP 8.3+ & PSR-12

- **Deklarasi Strict Types**: baris pertama tepat setelah `<?php`:
  ```php
  <?php

  declare(strict_types=1);

  namespace App\Models;
  ```
- **Indentasi**: 4 spasi (bukan tab), newline UNIX (`LF`), satu baris kosong di akhir berkas.
- **Panjang Baris**: maksimal 120 karakter.
- **Urutan `use` Imports**: urut abjad per kelompok, dipisahkan satu baris kosong:
  1. Class global / namespace PHP & Laravel / vendor (`Illuminate\*`, `Livewire\*`).
  2. Class internal aplikasi (`App\*`).
  3. Function/constant imports (`use function ...;`).
- **Tipe Eksplisit**: wajib gunakan *typed properties*, parameter types, return types, dan *constructor property promotion* bila cocok.
- **Imutabilitas**: gunakan `readonly` pada property service/value object yang tidak berubah setelah konstruksi.

---

## 03 Konvensi Penamaan

| Artefak | Konvensi | Contoh Benar | Contoh Salah |
| :--- | :--- | :--- | :--- |
| Model Eloquent | Singular `PascalCase` | `BusinessUnit`, `HeroSlide`, `SiteSetting`, `PageView` | `BusinessUnits`, `hero_slide` |
| Tabel Database | Plural `snake_case` | `business_units`, `hero_slides`, `contact_messages` | `BusinessUnit`, `pageView` |
| Kolom Database | `snake_case`, dwibahasa akhiran `_id` / `_en` | `title_id`, `title_en`, `is_published`, `sort_order` | `titleId`, `judul` |
| File Migrasi | Timestamp + deskripsi `snake_case` | `2026_12_25_000001_create_business_units_table.php` | `create_units.php` |
| Controller | Singular + `Controller` | `BusinessUnitController`, `LocaleController` | `UnitsCtrl`, `business_controller` |
| Middleware | `PascalCase` deskriptif | `SetLocale`, `TrackPageView`, `SecurityHeaders` | `LocaleMW`, `track_view` |
| Livewire Component | `PascalCase` per namespace `Public`/`Admin` | `App\Livewire\Public\PostArchive`, `App\Livewire\Admin\PostManager` | `post_list`, `AdminPosts` |
| Livewire Form Object | Singular + `Form` di `app/Livewire/Forms/` | `ContactForm`, `PostForm`, `BusinessUnitForm` | `PostValidation`, `FormPost` |
| Blade View / Partial | `kebab-case.blade.php` | `unit-show.blade.php`, `partner-marquee.blade.php` | `unitShow.blade.php` |
| Blade Component | `kebab-case` terkelompok | `<x-ui.button>`, `<x-layout.navbar>` | `<x-PrimaryBtn>` |
| Route Name | `dot.case` plural/kontekstual | `home`, `units.show`, `blog.index`, `admin.posts.index` | `unitDetail`, `ADMIN_POSTS` |
| Translation Key | `file.section.key` (`snake_case`) | `nav.business_units`, `contact.form.submit`, `admin.status.unread` | `nav.UnitUsaha`, `submit_btn_1` |
| Konstanta / Enum Case | `UPPER_SNAKE_CASE` / `PascalCase` (Backed Enum) | `MAX_UPLOAD_KB`, `PostStatus::Published` | `maxUploadKb` |

### 3.1 Konvensi Translation Keys (`lang/id/*.php` & `lang/en/*.php`)

1. Seluruh teks statis UI (label navigasi, tombol, placeholder, pesan validasi, status kosong/error, footer, title SEO default) wajib berasal dari `__('file.key')`, bukan ditulis langsung di Blade.
2. Struktur berkas dikelompokkan ringkas: `nav.php`, `common.php`, `home.php`, `contact.php`, `search.php`, dan `admin.php`.
3. **Paritas Kunci 100%**: setiap kunci yang ditambahkan di `lang/id/*.php` wajib langsung ditambahkan di `lang/en/*.php` dengan struktur array identik.
4. Untuk data dinamis database, gunakan kolom `*_id` dan `*_en` melalui trait `HasLocalizedAttributes`:
   ```php
   {{ $post->localized('title') }}
   // Jika app()->getLocale() === 'en' dan title_en terisi -> title_en
   // Jika kosong atau null -> otomatis fallback ke title_id
   ```

---

## 04 Pembagian Tanggung Jawab: Blade, Livewire v3, dan Alpine.js

```mermaid
flowchart TD
    UI["Kebutuhan Interaksi UI"] --> NeedServer{"Perlu baca/tulis DB atau validasi server?"}
    NeedServer -->|"Tidak (murni visual/state browser)"| Alpine["Gunakan Alpine.js (+ x-cloak)"]
    NeedServer -->|"Ya"| NeedReactive{"Perlu filter/paging/form reaktif tanpa reload?"}
    NeedReactive -->|"Ya"| Livewire["Gunakan Livewire v3 (+ Form Object)"]
    NeedReactive -->|"Tidak (render halaman awal / SEO)"| Controller["Gunakan Controller + Blade Archetype"]
```

| Lapisan | Digunakan Untuk | Dilarang Digunakan Untuk |
| :--- | :--- | :--- |
| Controller + Blade | Halaman publik SEO (`home`, `/profil`, `/blog/{slug}`, `/unit-usaha/{slug}`), redirect 301, `sitemap.xml` | Logika filter dinamis berbelit via AJAX manual |
| Livewire v3 | Pencarian global, filter direktori/berita, formulir kontak, login admin, seluruh CRUD `/admin/*` | Toggle dropdown, drawer mobile, animasi counter, modal visual murni |
| Alpine.js | Mega menu dropdown, drawer mobile, modal konfirmasi lokal, widget aksesibilitas, carousel hero, marquee pause-on-hover | Fetching API/DB untuk CRUD, menyimpan state otorisasi |

---

## 05 Konvensi Livewire v3 & Form Objects

1. **Form Objects Wajib untuk Form >= 3 Field**: simpan validasi, properti input, `setFromModel()`, dan payload penyimpanan di `app/Livewire/Forms/*Form.php` agar komponen utama tetap ramping.
2. **Atribut Deklaratif**:
   - `#[Validate(...)]` pada properti Form Object (dengan pesan validasi terlokalisasi atau `lang/{locale}/validation.php`).
   - `#[Url]` untuk filter pencarian, kategori, dan tab agar URL dapat dibagikan/di-bookmark.
   - `#[Computed]` untuk query turunan yang dipakai ulang dalam satu siklus render.
3. **Optimasi Jaringan**:
   - Gunakan `wire:model.blur` untuk input teks form (nama, email, slug, judul).
   - Gunakan `wire:model.live.debounce.300ms` untuk kotak pencarian dan filter langsung.
   - Gunakan `wire:navigate` pada seluruh tautan navigasi internal publik maupun sidebar admin.
   - Wajib pasang `wire:key="item-{{ $item->id }}"` di setiap `@foreach` / `@forelse`.
4. **File Upload Aman**: gunakan `WithFileUploads`, batasi MIME & ukuran pada rules validasi (mis. `image|mimes:jpg,jpeg,png,webp|max:2048` atau `mimes:pdf|max:10240`), dan delegasikan penyimpanan serta penghapusan file lama ke `MediaStorageService`.

Contoh pola Form Object ringkas:

```php
<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use Livewire\Attributes\Validate;
use Livewire\Form;

final class ContactForm extends Form
{
    #[Validate('required|string|min:2|max:120')]
    public string $name = '';

    #[Validate('required|email|max:191')]
    public string $email = '';

    #[Validate('required|string|min:3|max:180')]
    public string $subject = '';

    #[Validate('required|string|min:10|max:3000')]
    public string $message = '';

    /** @return array{name: string, email: string, subject: string, message: string} */
    public function payload(): array
    {
        return [
            'name' => trim($this->name),
            'email' => strtolower(trim($this->email)),
            'subject' => trim($this->subject),
            'message' => trim($this->message),
        ];
    }
}
```

---

## 06 Konvensi Alpine.js

1. **Wajib `x-cloak`**: seluruh elemen yang tersembunyi secara awal (`x-show`, modal, dropdown, drawer) wajib memiliki atribut `x-cloak`, dipasangkan dengan aturan CSS di `resources/css/app.css`:
   ```css
   [x-cloak] {
       display: none !important;
   }
   ```
2. **Kompleksitas Terkendali**: logika lebih dari 5 baris ekspresi (mis. hero carousel timer atau widget aksesibilitas font-size/kontras) wajib diekstrak ke `Alpine.data('namaKomponen', () => ({ ... }))` di `resources/js/app.js`, bukan ditumpuk di atribut HTML `x-data`.
3. **Aksesibilitas Interaksi**: setiap trigger dropdown/drawer wajib memperbarui `:aria-expanded="open"`, mendukung tombol `Escape` untuk menutup (`@keydown.escape.window="open = false"`), dan mengembalikan fokus ke pemicu bila modal ditutup.
4. **Jangan Pasang Alpine Ganda**: gunakan instance Alpine.js bawaan Livewire v3 (jangan `npm install alpinejs` atau memanggil `Alpine.start()` ulang).

---

## 07 Eloquent, Database & Pencegahan N+1

1. **Eager Loading Wajib**: selalu sertakan `with([...])` saat memuat relasi di koleksi/loop (mis. `Post::query()->with(['category', 'author'])->published()->latest('published_at')->paginate(9)`).
2. **Deteksi Otomatis Saat Dev & Test**: aktifkan di `AppServiceProvider::boot()`:
   ```php
   Model::preventLazyLoading(! app()->isProduction());
   ```
3. **Mass Assignment Ketat**: definisikan `$fillable` secara eksplisit pada setiap model. **Dilarang** memakai `protected $guarded = [];`.
4. **Query Scopes Terukur**: gunakan scope lokal yang jelas untuk query berulang, misalnya `scopePublished`, `scopeActive`, `scopeOrdered`, dan `scopeOfEntityType`.
5. **Casting Eksplisit**: gunakan method `casts(): array` untuk `boolean`, `integer`, `datetime`, `date`, dan enum PHP bila relevan.
6. **Transaksi & Keamanan SQL**:
   - Gunakan `DB::transaction(...)` saat mutasi menyentuh lebih dari satu tabel atau menggabungkan perubahan DB + berkas media.
   - Seluruh filter dinamis wajib menggunakan parameter binding Eloquent/Query Builder; dilarang melakukan konkatenasi string ke dalam `whereRaw` atau `DB::raw`.

---

## 08 Penanganan Loading, Empty, dan Error States

Setiap komponen dinamis (pencarian, direktori, arsip berita, formulir kontak, serta seluruh tabel/form CMS admin) wajib menyediakan representasi eksplisit untuk semua state berikut:

1. **Loading State**:
   - Tombol submit wajib memakai `wire:loading.attr="disabled"` dan mengganti label atau menampilkan indikator spinner SVG melalui `wire:loading` + `wire:target`.
   - Area daftar/filter menampilkan indikator memuat (`opacity-60` atau skeleton ringan) menggunakan `wire:loading.class="opacity-60"`.
2. **Empty State**:
   - Gunakan `@forelse ... @empty` dengan pesan ramah yang menjelaskan konteks kosong serta tombol aksi pemulihan (mis. "Reset Filter" atau "Tambah Data").
3. **Error State**:
   - Validasi input tampil tepat di bawah field (`@error('form.email') ... @enderror`) dengan atribut `aria-invalid="true"` bila ada galat.
   - Kegagalan aksi server / rate limiting (429) ditampilkan dalam banner alert yang dapat dibaca pembaca layar (`role="alert"`).
   - Jangan pernah menampilkan stack trace, query SQL, atau exception mentah kepada pengguna di UI.

Contoh pola minimal:

```blade
<button
    type="submit"
    wire:loading.attr="disabled"
    wire:target="submit"
    class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-lg px-5 py-2.5 text-sm font-medium disabled:opacity-60"
>
    <span wire:loading.remove wire:target="submit">{{ __('contact.form.submit') }}</span>
    <span wire:loading wire:target="submit">{{ __('common.loading') }}</span>
</button>
```

---

## 09 Blade, Tailwind CSS & Aksesibilitas

1. **Urutan Class Tailwind**: susun konsisten dari luar ke dalam agar diff mudah dibaca: *layout/display -> positioning -> spacing -> sizing -> typography -> color/background -> border/radius/shadow -> transition/state -> responsive (`sm:`, `md:`, `lg:`)*.
2. **Token Desain Terkunci**: gunakan palet Hex, tipografi, dan skala spacing sesuai [DESIGN-SYSTEM.md](DESIGN-SYSTEM.md); hindari nilai arbitrer yang tidak tercatat.
3. **Mobile-First & Target Sentuh**: seluruh tombol, link navigasi utama, dan kontrol form pada viewport mobile wajib memiliki area klik minimal `44x44px` (`min-h-[44px] min-w-[44px]`). Tabel data lebar di `/admin` wajib dibungkus `overflow-x-auto`.
4. **HTML Semantik & Aksesibilitas**:
   - Tag `<html lang="{{ app()->getLocale() }}">` wajib dinamis.
   - Sediakan tautan *skip to main content* di awal `<body>`.
   - Seluruh gambar konten wajib memiliki `alt` bermakna (gambar dekoratif murni memakai `alt=""` dan `aria-hidden="true"`).
   - Setiap `<input>`, `<select>`, dan `<textarea>` wajib terhubung ke `<label for="...">`.
5. **Output Aman (Anti-XSS)**:
   - Gunakan `{{ $value }}` secara default untuk seluruh output Blade.
   - `{!! $html !!}` hanya diizinkan untuk konten CMS yang **telah** melewati `HtmlSanitizerService` saat penyimpanan, dengan komentar penjelas singkat. Dilarang mutlak memakai `{!! ... !!}` untuk input pengguna publik (mis. `contact_messages`).

---

## 10 Pengujian, Formatting & Pre-Commit Checklist

Perintah verifikasi wajib sebelum menyelesaikan tugas koding:

```powershell
# Periksa & rapikan format kode PHP (PSR-12)
./vendor/bin/pint --test

# Jalankan pengujian PHPUnit
php artisan test

# Pastikan kompilasi aset frontend bersih
npm run build
```

Daftar periksa sebelum commit:
- [ ] Seluruh berkas PHP baru/diubah diawali `declare(strict_types=1);` dan lolos `pint --test`.
- [ ] Tidak ada karakter emoji pada kode, komentar, UI, `lang/*`, maupun seeder.
- [ ] Seluruh kunci teks baru tersedia di `lang/id/*.php` **dan** `lang/en/*.php`.
- [ ] Tidak ada lazy-loading N+1 query (`preventLazyLoading` lolos tanpa error).
- [ ] Seluruh komponen interaktif memiliki penanganan *loading*, *empty*, dan *error states*.
- [ ] Seluruh elemen Alpine.js yang tersembunyi awal memiliki `x-cloak`.
- [ ] Tidak ada kredensial hardcoded, `{!! $untrusted !!}`, atau dependensi di luar [ARCHITECTURE.md](ARCHITECTURE.md).
- [ ] `php artisan test` dan `npm run build` keluar dengan status kode `0`.
