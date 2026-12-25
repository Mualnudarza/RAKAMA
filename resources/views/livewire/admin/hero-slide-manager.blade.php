<div class="space-y-5">
    {{-- Toolbar --}}
    <div class="flex items-center justify-between rounded-[10px] border border-[#E4E4E7] bg-white p-4">
        <p class="text-sm text-[#52525B]">Kelola banner carousel utama yang tampil di halaman beranda publik.</p>
        <button
            type="button"
            wire:click="openCreate"
            class="inline-flex items-center gap-2 rounded-[10px] bg-[#212529] px-4 py-2 text-sm font-semibold text-[#EFF1F3] hover:bg-[#181B1E]"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>{{ __('site.common.create') }} Slide</span>
        </button>
    </div>

    {{-- Grid --}}
    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        @forelse ($slides as $slide)
            @php
                $imgSrc = str_starts_with($slide->image_path, '/') || str_starts_with($slide->image_path, 'http')
                    ? $slide->image_path
                    : \Illuminate\Support\Facades\Storage::disk('public')->url($slide->image_path);
            @endphp
            <div wire:key="slide-{{ $slide->id }}" class="overflow-hidden rounded-[10px] border border-[#E4E4E7] bg-white">
                <div class="relative aspect-video bg-[#0D1C2F]">
                    <img src="{{ $imgSrc }}" alt="{{ $slide->title_id }}" class="h-full w-full object-cover">
                    <div class="absolute right-3 top-3 flex items-center gap-2">
                        <span class="rounded-full bg-[#0D1C2F]/85 px-2.5 py-0.5 text-[11px] font-semibold text-white">
                            #{{ $slide->sort_order }}
                        </span>
                        <button
                            type="button"
                            wire:click="toggleActive({{ $slide->id }})"
                            class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $slide->is_active ? 'bg-[#4ADE80] text-[#18181B]' : 'bg-[#4D5D6D] text-white' }}"
                        >
                            {{ $slide->is_active ? __('site.common.active') : __('site.common.inactive') }}
                        </button>
                    </div>
                </div>

                <div class="p-4">
                    <h3 class="font-semibold text-[#18181B]">{{ $slide->title_id }}</h3>
                    @if ($slide->subtitle_id)
                        <p class="mt-1 line-clamp-2 text-xs text-[#52525B]">{{ $slide->subtitle_id }}</p>
                    @endif
                    @if ($slide->cta_url)
                        <p class="mt-2 truncate font-mono text-[11px] text-[#71717A]">
                            CTA: {{ $slide->cta_label_id ?: __('site.hero.default_cta') }} ({{ $slide->cta_url }})
                        </p>
                    @endif

                    <div class="mt-4 flex justify-end gap-2 border-t border-[#E4E4E7] pt-3">
                        <button type="button" wire:click="openEdit({{ $slide->id }})" class="rounded-[8px] border border-[#D4D4D8] bg-white px-3 py-1.5 text-xs font-semibold text-[#18181B] hover:bg-[#F4F4F5]">{{ __('site.common.edit') }}</button>
                        <button type="button" wire:click="confirmDelete({{ $slide->id }})" class="rounded-[8px] bg-[#FF6C5F] px-3 py-1.5 text-xs font-semibold text-[#18181B] hover:opacity-90">{{ __('site.common.delete') }}</button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-[10px] border border-[#E4E4E7] bg-white px-6 py-12 text-center text-sm text-[#71717A]">
                {{ __('site.admin.no_records') }}
            </div>
        @endforelse
    </div>

    {{-- Create / Edit Modal --}}
    @if ($showFormModal)
        <div
            class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-[#050E1A]/60 p-4 sm:p-6"
            role="dialog"
            aria-modal="true"
            x-data="{ langTab: 'id' }"
            @keydown.escape.window="$wire.closeModals()"
        >
            <div class="my-4 w-full max-w-3xl rounded-[15px] border border-[#E4E4E7] bg-white shadow-lg">
                <div class="flex items-center justify-between border-b border-[#E4E4E7] px-6 py-4">
                    <h2 class="text-lg font-semibold text-[#18181B]">
                        {{ $editingId ? __('site.common.edit').' Slide Beranda' : __('site.common.create').' Slide Beranda' }}
                    </h2>
                    <button type="button" wire:click="closeModals" class="rounded-[8px] p-1 text-[#71717A] hover:bg-[#F4F4F5]" aria-label="{{ __('site.common.close') }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="save" class="space-y-5 p-6">
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">
                            Gambar Banner {{ $editingId ? '(opsional jika tidak diganti)' : '*' }}
                        </label>
                        <input type="file" wire:model="form.image" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-[#52525B] file:mr-3 file:rounded-[8px] file:border-0 file:bg-[#0D1C2F] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#DEE9F6]">
                        <p class="mt-1 text-[11px] text-[#71717A]">{{ __('site.admin.upload_image_hint') }}</p>
                        @error('form.image') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror

                        @if ($form->existing_image_path)
                            @php
                                $previewSrc = str_starts_with($form->existing_image_path, '/') || str_starts_with($form->existing_image_path, 'http')
                                    ? $form->existing_image_path
                                    : \Illuminate\Support\Facades\Storage::disk('public')->url($form->existing_image_path);
                            @endphp
                            <img src="{{ $previewSrc }}" alt="Slide preview" class="mt-3 h-28 w-48 rounded-[5px] border border-[#E4E4E7] object-cover">
                        @endif
                    </div>

                    <div class="inline-flex rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] p-1">
                        <button type="button" @click="langTab = 'id'" :class="langTab === 'id' ? 'bg-[#0D1C2F] text-white' : 'text-[#52525B]'" class="rounded-[8px] px-4 py-1.5 text-xs font-semibold">{{ __('site.admin.language_id_tab') }}</button>
                        <button type="button" @click="langTab = 'en'" :class="langTab === 'en' ? 'bg-[#0D1C2F] text-white' : 'text-[#52525B]'" class="rounded-[8px] px-4 py-1.5 text-xs font-semibold">{{ __('site.admin.language_en_tab') }}</button>
                    </div>

                    <div x-show="langTab === 'id'" class="space-y-4">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Judul Slide (ID) *</label>
                            <input type="text" wire:model.blur="form.title_id" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                            @error('form.title_id') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Subjudul (ID)</label>
                            <textarea wire:model.blur="form.subtitle_id" rows="2" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]"></textarea>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Label Tombol CTA (ID)</label>
                            <input type="text" wire:model.blur="form.cta_label_id" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                        </div>
                    </div>

                    <div x-show="langTab === 'en'" x-cloak class="space-y-4">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Slide Title (EN)</label>
                            <input type="text" wire:model.blur="form.title_en" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Subtitle (EN)</label>
                            <textarea wire:model.blur="form.subtitle_en" rows="2" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]"></textarea>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">CTA Button Label (EN)</label>
                            <input type="text" wire:model.blur="form.cta_label_en" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 border-t border-[#E4E4E7] pt-4 sm:grid-cols-3">
                        <div class="sm:col-span-2">
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">URL Tujuan CTA</label>
                            <input type="text" wire:model.blur="form.cta_url" placeholder="/unit-usaha atau https://..." class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                            @error('form.cta_url') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                        </div>
                        <div class="space-y-2">
                            <label class="block text-xs font-semibold text-[#3F3F46]">Urutan</label>
                            <input type="number" min="0" wire:model="form.sort_order" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3 py-2 text-sm text-[#18181B]">
                            <label class="inline-flex items-center gap-2 text-sm font-medium text-[#18181B]">
                                <input type="checkbox" wire:model="form.is_active" class="h-4 w-4 rounded border-[#D4D4D8]">
                                <span>{{ __('site.common.active') }}</span>
                            </label>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 border-t border-[#E4E4E7] pt-4">
                        <button type="button" wire:click="closeModals" class="rounded-[10px] border border-[#D4D4D8] bg-white px-4 py-2 text-sm font-semibold text-[#18181B] hover:bg-[#F4F4F5]">{{ __('site.common.cancel') }}</button>
                        <button type="submit" wire:loading.attr="disabled" class="rounded-[10px] bg-[#212529] px-5 py-2 text-sm font-semibold text-[#EFF1F3] hover:bg-[#181B1E] disabled:opacity-60">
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
                    <span class="block mt-1 font-semibold text-[#18181B]">{{ $deletingLabel }}</span>
                </p>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" wire:click="closeModals" class="rounded-[10px] border border-[#D4D4D8] bg-white px-4 py-2 text-sm font-semibold text-[#18181B] hover:bg-[#F4F4F5]">{{ __('site.common.cancel') }}</button>
                    <button type="button" wire:click="delete" wire:loading.attr="disabled" class="rounded-[10px] bg-[#FF6C5F] px-4 py-2 text-sm font-semibold text-[#18181B] hover:opacity-90">{{ __('site.common.delete') }}</button>
                </div>
            </div>
        </div>
    @endif
</div>
