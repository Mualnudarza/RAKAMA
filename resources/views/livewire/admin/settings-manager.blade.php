<div class="space-y-5">
    {{-- Two-Track Architecture Notice --}}
    <div class="rounded-[10px] border border-[#E4E4E7] bg-[#0D1C2F] p-5 text-white">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
            <div class="space-y-1">
                <h2 class="text-sm font-semibold tracking-wide text-[#FFC220]">Pengelolaan Dua Jalur (Two-Track)</h2>
                <p class="text-xs leading-relaxed text-[#E4E4E7]">
                    Halaman ini mengelola pengaturan operasional dinamis (kontak, alamat, media sosial, peta, dokumen PDF, footer, dan logo raster PNG/JPG/WebP).
                    Narasi tetap situs, token desain, serta master logo vektor SVG dikelola terpusat di <code class="rounded bg-white/10 px-1.5 py-0.5 font-mono text-[11px] text-white">docs/business-framework/</code>.
                </p>
            </div>
        </div>
    </div>

    {{-- Direct Links to Standalone Modules --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <a
            href="{{ url('/admin/metrics') }}"
            class="group flex items-center justify-between rounded-[10px] border border-[#E4E4E7] bg-white p-4 transition-colors hover:border-[#0D1C2F]"
        >
            <div>
                <p class="text-sm font-semibold text-[#18181B]">{{ __('site.admin.metrics') }}</p>
                <p class="mt-0.5 text-xs text-[#71717A]">Kelola angka statistik counter halaman beranda secara terpisah.</p>
            </div>
            <span class="rounded-[8px] bg-[#F4F4F5] px-3 py-1.5 text-xs font-semibold text-[#18181B] group-hover:bg-[#0D1C2F] group-hover:text-white">
                Buka
            </span>
        </a>

        <a
            href="{{ url('/admin/partners') }}"
            class="group flex items-center justify-between rounded-[10px] border border-[#E4E4E7] bg-white p-4 transition-colors hover:border-[#0D1C2F]"
        >
            <div>
                <p class="text-sm font-semibold text-[#18181B]">{{ __('site.admin.partners') }}</p>
                <p class="mt-0.5 text-xs text-[#71717A]">Kelola logo dan tautan mitra pada marquee publik secara terpisah.</p>
            </div>
            <span class="rounded-[8px] bg-[#F4F4F5] px-3 py-1.5 text-xs font-semibold text-[#18181B] group-hover:bg-[#0D1C2F] group-hover:text-white">
                Buka
            </span>
        </a>
    </div>

    {{-- General & Operational Settings Form --}}
    <form wire:submit="saveSettings" class="space-y-6">
        {{-- Brand & Logos --}}
        <section class="space-y-4 rounded-[10px] border border-[#E4E4E7] bg-white p-6">
            <h2 class="text-base font-semibold text-[#18181B]">{{ __('site.admin.tab_general') }}</h2>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Nama Brand *</label>
                    <input type="text" wire:model.blur="brand_name" class="w-full max-w-md rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                    @error('brand_name')
                        <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Tagline (ID)</label>
                    <input type="text" wire:model.blur="brand_tagline_id" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Tagline (EN)</label>
                    <input type="text" wire:model.blur="brand_tagline_en" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Deskripsi Singkat (ID)</label>
                    <textarea wire:model.blur="brand_description_id" rows="3" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]"></textarea>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Short Description (EN)</label>
                    <textarea wire:model.blur="brand_description_en" rows="3" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]"></textarea>
                </div>
            </div>

            {{-- Brand Logos --}}
            <div class="grid grid-cols-1 gap-4 border-t border-[#E4E4E7] pt-4 sm:grid-cols-2">
                <div class="space-y-2">
                    <label class="block text-xs font-semibold text-[#3F3F46]">Logo Utama (Latar Terang)</label>
                    <div class="flex h-20 items-center justify-center rounded-[8px] border border-[#E4E4E7] bg-[#F4F4F5] p-3">
                        @if ($brand_logo_upload && ! $errors->has('brand_logo_upload') && method_exists($brand_logo_upload, 'temporaryUrl'))
                            <img src="{{ $brand_logo_upload->temporaryUrl() }}" alt="Pratinjau logo utama baru" class="max-h-14 max-w-full object-contain">
                        @else
                            <img src="{{ $brand_logo !== '' ? $brand_logo : '/images/rakama-logo.svg' }}" alt="Logo utama" class="max-h-14 max-w-full object-contain">
                        @endif
                    </div>
                    <input
                        type="file"
                        wire:model="brand_logo_upload"
                        accept="image/jpeg,image/png,image/webp"
                        class="block w-full text-xs text-[#52525B] file:mr-3 file:rounded-[8px] file:border-0 file:bg-[#0D1C2F] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#DEE9F6]"
                    >
                    <p wire:loading wire:target="brand_logo_upload" class="text-xs font-medium text-[#0389FF]">{{ __('site.common.loading') }}</p>
                    @error('brand_logo_upload')
                        <p class="rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p>
                    @enderror
                    <p class="truncate text-[11px] text-[#71717A]">
                        Aktif: {{ $brand_logo !== '' ? $brand_logo : '/images/rakama-logo.svg (bawaan)' }}
                    </p>
                </div>

                <div class="space-y-2">
                    <label class="block text-xs font-semibold text-[#3F3F46]">Logo Putih (Latar Gelap)</label>
                    <div class="flex h-20 items-center justify-center rounded-[8px] border border-[#0D1C2F] bg-[#0D1C2F] p-3">
                        @if ($brand_logo_white_upload && ! $errors->has('brand_logo_white_upload') && method_exists($brand_logo_white_upload, 'temporaryUrl'))
                            <img src="{{ $brand_logo_white_upload->temporaryUrl() }}" alt="Pratinjau logo putih baru" class="max-h-14 max-w-full object-contain">
                        @else
                            <img src="{{ $brand_logo_white !== '' ? $brand_logo_white : '/images/rakama-logo-white.svg' }}" alt="Logo putih" class="max-h-14 max-w-full object-contain">
                        @endif
                    </div>
                    <input
                        type="file"
                        wire:model="brand_logo_white_upload"
                        accept="image/jpeg,image/png,image/webp"
                        class="block w-full text-xs text-[#52525B] file:mr-3 file:rounded-[8px] file:border-0 file:bg-[#0D1C2F] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#DEE9F6]"
                    >
                    <p wire:loading wire:target="brand_logo_white_upload" class="text-xs font-medium text-[#0389FF]">{{ __('site.common.loading') }}</p>
                    @error('brand_logo_white_upload')
                        <p class="rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p>
                    @enderror
                    <p class="truncate text-[11px] text-[#71717A]">
                        Aktif: {{ $brand_logo_white !== '' ? $brand_logo_white : '/images/rakama-logo-white.svg (bawaan)' }}
                    </p>
                </div>

                <p class="text-[11px] text-[#71717A] sm:col-span-2">
                    Unggahan menerima JPG, PNG, atau WebP maksimal 2 MB. File logo SVG bawaan tidak diunggah lewat panel ini dan dikelola melalui <code class="rounded bg-[#F4F4F5] px-1 py-0.5 font-mono text-[11px] text-[#18181B]">docs/business-framework/</code>.
                </p>
            </div>
        </section>

        {{-- Contact --}}
        <section class="space-y-4 rounded-[10px] border border-[#E4E4E7] bg-white p-6">
            <h2 class="text-base font-semibold text-[#18181B]">{{ __('site.admin.tab_contact') }}</h2>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Lokasi Singkat (ID)</label>
                    <input type="text" wire:model.blur="contact_location_id" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Short Location (EN)</label>
                    <input type="text" wire:model.blur="contact_location_en" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Alamat Lengkap (ID)</label>
                    <textarea wire:model.blur="contact_address_id" rows="2" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]"></textarea>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Full Address (EN)</label>
                    <textarea wire:model.blur="contact_address_en" rows="2" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]"></textarea>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Telepon</label>
                    <input type="text" wire:model.blur="contact_phone" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">WhatsApp</label>
                    <input type="text" wire:model.blur="contact_whatsapp" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Surel Resmi</label>
                    <input type="email" wire:model.blur="contact_email" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                    @error('contact_email')
                        <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Surel Keamanan</label>
                    <input type="email" wire:model.blur="contact_security_email" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                    @error('contact_security_email')
                        <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Jam Layanan (ID)</label>
                    <input type="text" wire:model.blur="contact_hours_id" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Service Hours (EN)</label>
                    <input type="text" wire:model.blur="contact_hours_en" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                </div>
            </div>
        </section>

        {{-- Social, Map & Documents --}}
        <section class="space-y-4 rounded-[10px] border border-[#E4E4E7] bg-white p-6">
            <h2 class="text-base font-semibold text-[#18181B]">{{ __('site.admin.tab_social') }} &amp; {{ __('site.admin.tab_documents') }}</h2>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Instagram URL</label>
                    <input type="url" wire:model.blur="social_instagram" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                    @error('social_instagram')
                        <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">YouTube URL</label>
                    <input type="url" wire:model.blur="social_youtube" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                    @error('social_youtube')
                        <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">LinkedIn URL</label>
                    <input type="url" wire:model.blur="social_linkedin" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                    @error('social_linkedin')
                        <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 border-t border-[#E4E4E7] pt-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">URL Embed Peta (HTTPS)</label>
                    <input type="url" wire:model.blur="map_embed_url" placeholder="https://www.google.com/maps/embed?..." class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                    @error('map_embed_url')
                        <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Koordinat Peta</label>
                    <input type="text" wire:model.blur="map_coordinates" placeholder="-7.9526, 112.6139" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">URL Survei Kepuasan</label>
                    <input type="text" wire:model.blur="survey_url" placeholder="/hubungi-kami atau https://..." class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                    @error('survey_url')
                        <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Unggah Company Profile (PDF)</label>
                    <input type="file" wire:model="compro_pdf_upload" accept="application/pdf,.pdf" class="block w-full text-xs text-[#52525B] file:mr-3 file:rounded-[8px] file:border-0 file:bg-[#0D1C2F] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#DEE9F6]">
                    <p class="mt-1 text-[11px] text-[#71717A]">{{ __('site.admin.upload_pdf_hint') }}</p>
                    @error('compro_pdf_upload')
                        <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p>
                    @enderror
                    @if ($compro_pdf_url)
                        <p class="mt-1 truncate text-xs text-[#52525B]">
                            File aktif:
                            <a href="{{ $compro_pdf_url }}" target="_blank" rel="noopener noreferrer" class="font-medium text-[#0D1C2F] hover:underline">
                                {{ $compro_pdf_url }}
                            </a>
                        </p>
                    @endif
                </div>
            </div>
        </section>

        {{-- Footer --}}
        <section class="space-y-4 rounded-[10px] border border-[#E4E4E7] bg-white p-6">
            <h2 class="text-base font-semibold text-[#18181B]">Footer</h2>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Hak Cipta Footer (ID)</label>
                    <input type="text" wire:model.blur="footer_copyright_id" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Footer Copyright (EN)</label>
                    <input type="text" wire:model.blur="footer_copyright_en" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Disclaimer Footer (ID)</label>
                    <textarea wire:model.blur="footer_disclaimer_id" rows="2" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]"></textarea>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Footer Disclaimer (EN)</label>
                    <textarea wire:model.blur="footer_disclaimer_en" rows="2" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]"></textarea>
                </div>
            </div>
        </section>

        <div class="flex justify-end">
            <button type="submit" wire:loading.attr="disabled" wire:target="saveSettings,brand_logo_upload,brand_logo_white_upload,compro_pdf_upload" class="rounded-[10px] bg-[#212529] px-6 py-2.5 text-sm font-semibold text-[#EFF1F3] hover:bg-[#181B1E] disabled:opacity-60">
                <span wire:loading.remove wire:target="saveSettings">{{ __('site.common.save') }} Pengaturan</span>
                <span wire:loading wire:target="saveSettings">{{ __('site.common.loading') }}</span>
            </button>
        </div>
    </form>
</div>
