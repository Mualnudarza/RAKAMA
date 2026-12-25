<div class="space-y-5">
    {{-- Page Header & Public Link --}}
    <div class="flex flex-col gap-3 rounded-[10px] border border-[#E4E4E7] bg-white p-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-base font-semibold text-[#18181B]">Sarana &amp; Prasarana</h2>
            <p class="mt-0.5 text-xs text-[#71717A]">Kelola blok fasilitas beserta badge lokasi, kategori, 4 fitur unggulan, dan kolase 4 foto.</p>
        </div>

        <a
            href="{{ url('/sumber-daya-sarana-prasarana') }}"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex items-center justify-center gap-2 rounded-[10px] border border-[#D4D4D8] bg-white px-4 py-2 text-sm font-semibold text-[#18181B] transition-colors hover:bg-[#F4F4F5]"
        >
            <span>Lihat Halaman Publik</span>
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5h5v5M10 14L19 5M19 13v5a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h5" />
            </svg>
        </a>
    </div>

    {{-- Toolbar --}}
    <div class="flex flex-col gap-3 rounded-[10px] border border-[#E4E4E7] bg-white p-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-1 flex-col gap-3 sm:flex-row sm:items-center">
            <input
                type="search"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari judul, lokasi, atau kategori..."
                class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] placeholder-[#71717A] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF] sm:max-w-xs"
            >

            <select wire:model.live="statusFilter" class="rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                <option value="">Semua Status</option>
                <option value="active">{{ __('site.common.active') }}</option>
                <option value="inactive">{{ __('site.common.inactive') }}</option>
            </select>
        </div>

        <button
            type="button"
            wire:click="openCreate"
            class="inline-flex items-center justify-center gap-2 rounded-[10px] bg-[#212529] px-4 py-2 text-sm font-semibold text-[#EFF1F3] transition-colors hover:bg-[#181B1E]"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>{{ __('site.common.create') }} Fasilitas</span>
        </button>
    </div>

    {{-- Card Grid --}}
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
        @forelse ($facilities as $facility)
            @php
                $images = is_array($facility->images)
                    ? array_values(array_filter($facility->images, static fn ($url): bool => is_string($url) && (str_starts_with($url, '/') && ! str_starts_with($url, '//') || preg_match('#^https?://#i', $url) === 1)))
                    : [];
                $features = is_array($facility->features)
                    ? array_values(array_filter($facility->features, 'is_array'))
                    : [];
            @endphp
            <div wire:key="facility-{{ $facility->id }}" class="flex flex-col overflow-hidden rounded-[10px] border border-[#E4E4E7] bg-white">
                <div class="grid h-44 grid-cols-4 gap-0.5 bg-[#0D1C2F]">
                    @for ($slot = 0; $slot < 4; $slot++)
                        @if (isset($images[$slot]))
                            <img src="{{ $images[$slot] }}" alt="{{ $facility->title_id }} {{ $slot + 1 }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full w-full items-center justify-center bg-[#0D1C2F] text-[11px] font-semibold text-[#DEE9F6]/60">
                                Foto {{ $slot + 1 }}
                            </div>
                        @endif
                    @endfor
                </div>

                <div class="flex flex-1 flex-col p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-1.5 text-[11px] font-semibold text-[#52525B]">
                            <span class="rounded-[6px] border border-[#E4E4E7] bg-[#F4F4F5] px-2 py-0.5">{{ $facility->badge_location_id }}</span>
                            <span class="rounded-[6px] border border-[#E4E4E7] bg-white px-2 py-0.5">{{ $facility->badge_category_id }}</span>
                        </div>

                        <div class="flex shrink-0 items-center gap-2">
                            <span class="rounded-full bg-[#0D1C2F] px-2.5 py-0.5 text-[11px] font-semibold text-white">
                                #{{ $facility->sort_order }}
                            </span>
                            <button
                                type="button"
                                wire:click="toggleActive({{ $facility->id }})"
                                class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $facility->is_active ? 'bg-[#4ADE80] text-[#18181B]' : 'bg-[#4D5D6D] text-white' }}"
                            >
                                {{ $facility->is_active ? __('site.common.active') : __('site.common.inactive') }}
                            </button>
                        </div>
                    </div>

                    <div class="mt-3 flex-1">
                        <h3 class="font-semibold text-[#18181B]">{{ $facility->title_id }}</h3>
                        @if ($facility->title_en)
                            <p class="text-xs text-[#71717A]">{{ $facility->title_en }}</p>
                        @endif
                        <p class="mt-2 line-clamp-2 text-xs text-[#52525B]">{{ $facility->description_id }}</p>

                        <div class="mt-3 flex flex-wrap gap-1.5">
                            @forelse ($features as $feature)
                                @php
                                    $featureIcon = is_string($feature['icon'] ?? null) && in_array($feature['icon'], $allowedIcons, true)
                                        ? $feature['icon']
                                        : 'check-circle';
                                    $featureLabel = (string) ($feature['label_id'] ?? $feature['label_en'] ?? '');
                                @endphp
                                @if ($featureLabel !== '')
                                    <span class="inline-flex items-center gap-1 rounded-[6px] bg-[#F4F4F5] px-2 py-1 text-[11px] font-medium text-[#18181B]">
                                        <x-public.icon :name="$featureIcon" :size="12" class="text-[#0D1C2F]" />
                                        <span>{{ $featureLabel }}</span>
                                    </span>
                                @endif
                            @empty
                                <span class="text-xs italic text-[#71717A]">Belum ada fitur unggulan.</span>
                            @endforelse
                        </div>
                    </div>

                    <div class="mt-4 flex items-center justify-between border-t border-[#E4E4E7] pt-3">
                        <span class="text-xs text-[#71717A]">{{ count($images) }}/4 foto · {{ count($features) }}/4 fitur</span>
                        <div class="flex gap-2">
                            <button type="button" wire:click="openEdit({{ $facility->id }})" class="rounded-[8px] border border-[#D4D4D8] bg-white px-3 py-1.5 text-xs font-semibold text-[#18181B] hover:bg-[#F4F4F5]">
                                {{ __('site.common.edit') }}
                            </button>
                            <button type="button" wire:click="confirmDelete({{ $facility->id }})" class="rounded-[8px] bg-[#FF6C5F] px-3 py-1.5 text-xs font-semibold text-[#18181B] hover:opacity-90">
                                {{ __('site.common.delete') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-[10px] border border-[#E4E4E7] bg-white px-6 py-12 text-center text-sm text-[#71717A]">
                {{ __('site.admin.no_records') }}
            </div>
        @endforelse
    </div>

    @if ($facilities->hasPages())
        <div class="rounded-[10px] border border-[#E4E4E7] bg-white px-5 py-3">
            {{ $facilities->links() }}
        </div>
    @endif

    {{-- Create / Edit Modal --}}
    @if ($showFormModal)
        <div
            class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-[#050E1A]/60 p-4 sm:p-6"
            role="dialog"
            aria-modal="true"
            x-data="{ langTab: 'id' }"
            @keydown.escape.window="$wire.closeModals()"
        >
            <div class="my-4 w-full max-w-4xl rounded-[15px] border border-[#E4E4E7] bg-white shadow-lg">
                <div class="flex items-center justify-between border-b border-[#E4E4E7] px-6 py-4">
                    <h2 class="text-lg font-semibold text-[#18181B]">
                        {{ $editingId ? __('site.common.edit').' Fasilitas' : __('site.common.create').' Fasilitas' }}
                    </h2>
                    <button type="button" wire:click="closeModals" class="rounded-[8px] p-1 text-[#71717A] hover:bg-[#F4F4F5]" aria-label="{{ __('site.common.close') }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="save" class="space-y-6 p-6">
                    {{-- Language Tabs --}}
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="inline-flex rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] p-1">
                            <button type="button" @click="langTab = 'id'" :class="langTab === 'id' ? 'bg-[#0D1C2F] text-white' : 'text-[#52525B]'" class="rounded-[8px] px-4 py-1.5 text-xs font-semibold">{{ __('site.admin.language_id_tab') }}</button>
                            <button type="button" @click="langTab = 'en'" :class="langTab === 'en' ? 'bg-[#0D1C2F] text-white' : 'text-[#52525B]'" class="rounded-[8px] px-4 py-1.5 text-xs font-semibold">{{ __('site.admin.language_en_tab') }}</button>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="flex items-center gap-2">
                                <label class="text-xs font-semibold text-[#3F3F46]">Urutan</label>
                                <input type="number" min="0" wire:model="form.sort_order" class="w-24 rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3 py-1.5 text-sm text-[#18181B]">
                            </div>
                            <label class="inline-flex items-center gap-2 text-sm font-medium text-[#18181B]">
                                <input type="checkbox" wire:model="form.is_active" class="h-4 w-4 rounded border-[#D4D4D8]">
                                <span>{{ __('site.common.active') }}</span>
                            </label>
                        </div>
                    </div>
                    @error('form.sort_order') <p class="rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror

                    {{-- Indonesian Fields --}}
                    <div x-show="langTab === 'id'" class="space-y-4">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Badge Lokasi (ID) *</label>
                                <input type="text" wire:model.blur="form.badge_location_id" placeholder="Contoh: Kawasan Industri Terpadu" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                                @error('form.badge_location_id') <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Badge Kategori (ID) *</label>
                                <input type="text" wire:model.blur="form.badge_category_id" placeholder="Contoh: Manufaktur & Produksi" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                                @error('form.badge_category_id') <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Judul Fasilitas (ID) *</label>
                            <input type="text" wire:model.blur="form.title_id" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                            @error('form.title_id') <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Deskripsi (ID) *</label>
                            <textarea wire:model.blur="form.description_id" rows="4" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]"></textarea>
                            @error('form.description_id') <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- English Fields --}}
                    <div x-show="langTab === 'en'" x-cloak class="space-y-4">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Location Badge (EN)</label>
                                <input type="text" wire:model.blur="form.badge_location_en" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                                @error('form.badge_location_en') <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Category Badge (EN)</label>
                                <input type="text" wire:model.blur="form.badge_category_en" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                                @error('form.badge_category_en') <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Facility Title (EN)</label>
                            <input type="text" wire:model.blur="form.title_en" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                            @error('form.title_en') <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Description (EN)</label>
                            <textarea wire:model.blur="form.description_en" rows="4" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]"></textarea>
                            @error('form.description_en') <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- 4 Feature Rows --}}
                    <div class="space-y-3 border-t border-[#E4E4E7] pt-5">
                        <div>
                            <h3 class="text-sm font-semibold text-[#18181B]">Fitur Unggulan (maksimal 4)</h3>
                            <p class="text-[11px] text-[#71717A]">Baris kosong otomatis diabaikan saat disimpan.</p>
                        </div>

                        <div class="space-y-3">
                            @for ($i = 0; $i < \App\Livewire\Forms\Admin\FacilityForm::FEATURE_SLOTS; $i++)
                                @php
                                    $selectedIcon = $form->features[$i]['icon'] ?? 'check-circle';
                                    if (! in_array($selectedIcon, $allowedIcons, true)) {
                                        $selectedIcon = 'check-circle';
                                    }
                                @endphp
                                <div wire:key="feature-slot-{{ $i }}" class="grid grid-cols-1 gap-3 rounded-[10px] border border-[#E4E4E7] bg-[#FAFAFA] p-3 sm:grid-cols-12 sm:items-end">
                                    <div class="sm:col-span-4">
                                        <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Ikon Fitur {{ $i + 1 }}</label>
                                        <div class="flex items-center gap-2">
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-[8px] border border-[#E4E4E7] bg-white text-[#0D1C2F]">
                                                <x-public.icon :name="$selectedIcon" :size="16" />
                                            </span>
                                            <select wire:model.live="form.features.{{ $i }}.icon" class="w-full rounded-[10px] border border-[#E4E4E7] bg-white px-3 py-2 text-xs text-[#18181B]">
                                                @foreach ($allowedIcons as $iconName)
                                                    <option value="{{ $iconName }}">{{ $iconName }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error("form.features.{$i}.icon") <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror
                                    </div>

                                    <div class="sm:col-span-4">
                                        <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Label (ID)</label>
                                        <input type="text" wire:model.blur="form.features.{{ $i }}.label_id" placeholder="Contoh: Standar Keselamatan Teruji" class="w-full rounded-[10px] border border-[#E4E4E7] bg-white px-3 py-2 text-xs text-[#18181B]">
                                        @error("form.features.{$i}.label_id") <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror
                                    </div>

                                    <div class="sm:col-span-4">
                                        <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Label (EN)</label>
                                        <input type="text" wire:model.blur="form.features.{{ $i }}.label_en" placeholder="Example: Certified Safety Standards" class="w-full rounded-[10px] border border-[#E4E4E7] bg-white px-3 py-2 text-xs text-[#18181B]">
                                        @error("form.features.{$i}.label_en") <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>

                    {{-- 4 Image Collage Slots --}}
                    <div class="space-y-3 border-t border-[#E4E4E7] pt-5">
                        <div>
                            <h3 class="text-sm font-semibold text-[#18181B]">Kolase Foto (4 Slot)</h3>
                            <p class="text-[11px] text-[#71717A]">{{ __('site.admin.upload_image_hint') }} Gambar statis bawaan tetap dipertahankan bila tidak diganti.</p>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            @for ($slot = 0; $slot < \App\Livewire\Forms\Admin\FacilityForm::IMAGE_SLOTS; $slot++)
                                @php
                                    $existingUrl = $form->existing_images[$slot] ?? null;
                                    $safeExistingUrl = is_string($existingUrl) && (str_starts_with($existingUrl, '/') && ! str_starts_with($existingUrl, '//') || preg_match('#^https?://#i', $existingUrl) === 1)
                                        ? $existingUrl
                                        : null;
                                @endphp
                                <div wire:key="image-slot-{{ $slot }}" class="space-y-3 rounded-[10px] border border-[#E4E4E7] bg-[#FAFAFA] p-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="h-16 w-20 shrink-0 overflow-hidden rounded-[8px] border border-[#E4E4E7] bg-[#0D1C2F]">
                                            @if ($safeExistingUrl)
                                                <img src="{{ $safeExistingUrl }}" alt="Slot foto {{ $slot + 1 }}" class="h-full w-full object-cover">
                                            @else
                                                <div class="flex h-full w-full items-center justify-center text-[11px] font-semibold text-[#DEE9F6]/70">
                                                    Slot {{ $slot + 1 }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="min-w-0 flex-1 space-y-1">
                                            <p class="text-xs font-semibold text-[#18181B]">Foto Kolase {{ $slot + 1 }}</p>
                                            @if ($existingUrl)
                                                <p class="truncate text-[11px] text-[#71717A]">{{ $existingUrl }}</p>
                                                <label class="inline-flex items-center gap-2 text-[11px] font-medium text-[#52525B]">
                                                    <input type="checkbox" wire:model="form.remove_images.{{ $slot }}" class="h-3.5 w-3.5 rounded border-[#D4D4D8]">
                                                    <span>Hapus foto slot ini</span>
                                                </label>
                                            @else
                                                <p class="text-[11px] text-[#71717A]">Belum ada gambar</p>
                                            @endif
                                        </div>
                                    </div>

                                    <input
                                        type="file"
                                        wire:model="form.image_uploads.{{ $slot }}"
                                        accept="image/jpeg,image/png,image/webp"
                                        class="block w-full text-xs text-[#52525B] file:mr-3 file:rounded-[8px] file:border-0 file:bg-[#0D1C2F] file:px-3 py-1.5 file:text-xs file:font-semibold file:text-[#DEE9F6]"
                                    >
                                    <p wire:loading wire:target="form.image_uploads.{{ $slot }}" class="text-xs font-medium text-[#0389FF]">{{ __('site.common.loading') }}</p>
                                    @error("form.image_uploads.{$slot}") <p class="rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror
                                </div>
                            @endfor
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 border-t border-[#E4E4E7] pt-4">
                        <button type="button" wire:click="closeModals" class="rounded-[10px] border border-[#D4D4D8] bg-white px-4 py-2 text-sm font-semibold text-[#18181B] hover:bg-[#F4F4F5]">{{ __('site.common.cancel') }}</button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="save,form.image_uploads" class="rounded-[10px] bg-[#212529] px-5 py-2 text-sm font-semibold text-[#EFF1F3] hover:bg-[#181B1E] disabled:opacity-60">
                            <span wire:loading.remove wire:target="save">{{ __('site.common.save') }}</span>
                            <span wire:loading wire:target="save">{{ __('site.common.loading') }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Delete Confirmation Modal --}}
    @if ($showDeleteModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-[#050E1A]/60 p-4" role="dialog" aria-modal="true" @keydown.escape.window="$wire.closeModals()">
            <div class="w-full max-w-md rounded-[15px] border border-[#E4E4E7] bg-white p-6 shadow-lg">
                <h3 class="text-lg font-semibold text-[#18181B]">Konfirmasi Hapus</h3>
                <p class="mt-2 text-sm text-[#52525B]">
                    {{ __('site.common.confirm_delete') }}
                    <span class="mt-1 block font-semibold text-[#18181B]">{{ $deletingLabel }}</span>
                </p>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" wire:click="closeModals" class="rounded-[10px] border border-[#D4D4D8] bg-white px-4 py-2 text-sm font-semibold text-[#18181B] hover:bg-[#F4F4F5]">{{ __('site.common.cancel') }}</button>
                    <button type="button" wire:click="delete" wire:loading.attr="disabled" class="rounded-[10px] bg-[#FF6C5F] px-4 py-2 text-sm font-semibold text-[#18181B] hover:opacity-90">{{ __('site.common.delete') }}</button>
                </div>
            </div>
        </div>
    @endif
</div>
