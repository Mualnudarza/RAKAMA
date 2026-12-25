<div class="space-y-5">
    {{-- Toolbar --}}
    <div class="flex flex-col gap-3 rounded-[10px] border border-[#E4E4E7] bg-white p-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-1 flex-col gap-3 sm:flex-row sm:items-center">
            <input
                type="search"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari nama atau jabatan..."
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
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>{{ __('site.common.create') }} Eksekutif</span>
        </button>
    </div>

    {{-- Card Grid --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($executives as $executive)
            @php
                $photoSrc = null;
                if ($executive->photo_path) {
                    $photoSrc = str_starts_with($executive->photo_path, '/') || str_starts_with($executive->photo_path, 'http')
                        ? $executive->photo_path
                        : \Illuminate\Support\Facades\Storage::disk('public')->url($executive->photo_path);
                }
                $initials = collect(explode(' ', trim($executive->name)))
                    ->filter()
                    ->take(2)
                    ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
                    ->implode('');
            @endphp
            <div wire:key="exec-{{ $executive->id }}" class="flex flex-col overflow-hidden rounded-[10px] border border-[#E4E4E7] bg-white">
                <div class="relative aspect-[4/3] bg-[#0D1C2F]">
                    @if ($photoSrc)
                        <img src="{{ $photoSrc }}" alt="{{ $executive->name }}" class="h-full w-full object-cover object-top">
                    @else
                        <div class="flex h-full w-full items-center justify-center text-3xl font-bold tracking-wider text-[#DEE9F6]">
                            {{ $initials !== '' ? $initials : 'EX' }}
                        </div>
                    @endif

                    <div class="absolute right-3 top-3 flex items-center gap-2">
                        <span class="rounded-full bg-[#0D1C2F]/85 px-2.5 py-0.5 text-[11px] font-semibold text-white">
                            #{{ $executive->sort_order }}
                        </span>
                        <button
                            type="button"
                            wire:click="toggleActive({{ $executive->id }})"
                            class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $executive->is_active ? 'bg-[#4ADE80] text-[#18181B]' : 'bg-[#4D5D6D] text-white' }}"
                        >
                            {{ $executive->is_active ? __('site.common.active') : __('site.common.inactive') }}
                        </button>
                    </div>
                </div>

                <div class="flex flex-1 flex-col p-4">
                    <div class="flex-1">
                        <h3 class="font-semibold text-[#18181B]">{{ $executive->name }}</h3>
                        <p class="mt-0.5 text-sm font-medium text-[#0389FF]">{{ $executive->position_id }}</p>
                        @if ($executive->position_en)
                            <p class="text-xs text-[#71717A]">{{ $executive->position_en }}</p>
                        @endif

                        @if ($executive->bio_id)
                            <p class="mt-2 line-clamp-2 text-xs text-[#52525B]">{{ $executive->bio_id }}</p>
                        @else
                            <p class="mt-2 text-xs italic text-[#71717A]">Biografi belum diisi.</p>
                        @endif
                    </div>

                    <div class="mt-4 flex justify-end gap-2 border-t border-[#E4E4E7] pt-3">
                        <button type="button" wire:click="openEdit({{ $executive->id }})" class="rounded-[8px] border border-[#D4D4D8] bg-white px-3 py-1.5 text-xs font-semibold text-[#18181B] hover:bg-[#F4F4F5]">{{ __('site.common.edit') }}</button>
                        <button type="button" wire:click="confirmDelete({{ $executive->id }})" class="rounded-[8px] bg-[#FF6C5F] px-3 py-1.5 text-xs font-semibold text-[#18181B] hover:opacity-90">{{ __('site.common.delete') }}</button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-[10px] border border-[#E4E4E7] bg-white px-6 py-12 text-center text-sm text-[#71717A]">
                {{ __('site.admin.no_records') }}
            </div>
        @endforelse
    </div>

    @if ($executives->hasPages())
        <div class="rounded-[10px] border border-[#E4E4E7] bg-white px-5 py-3">
            {{ $executives->links() }}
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
            <div class="my-4 w-full max-w-3xl rounded-[15px] border border-[#E4E4E7] bg-white shadow-lg">
                <div class="flex items-center justify-between border-b border-[#E4E4E7] px-6 py-4">
                    <h2 class="text-lg font-semibold text-[#18181B]">
                        {{ $editingId ? __('site.common.edit').' Tim Eksekutif' : __('site.common.create').' Tim Eksekutif' }}
                    </h2>
                    <button type="button" wire:click="closeModals" class="rounded-[8px] p-1 text-[#71717A] hover:bg-[#F4F4F5]" aria-label="{{ __('site.common.close') }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="save" class="space-y-5 p-6">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div class="sm:col-span-2">
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Nama Lengkap *</label>
                            <input type="text" wire:model.blur="form.name" placeholder="Nama lengkap & gelar" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                            @error('form.name') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                        </div>
                        <div class="space-y-2">
                            <label class="block text-xs font-semibold text-[#3F3F46]">Urutan</label>
                            <input type="number" min="0" wire:model="form.sort_order" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3 py-2 text-sm text-[#18181B]">
                            @error('form.sort_order') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Foto Profil (opsional)</label>
                        <input type="file" wire:model="form.photo" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-[#52525B] file:mr-3 file:rounded-[8px] file:border-0 file:bg-[#0D1C2F] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#DEE9F6]">
                        <p class="mt-1 text-[11px] text-[#71717A]">{{ __('site.admin.upload_image_hint') }}</p>
                        <p wire:loading wire:target="form.photo" class="mt-1 text-xs font-medium text-[#0389FF]">{{ __('site.common.loading') }}</p>
                        @error('form.photo') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror

                        @if ($form->existing_photo_path)
                            @php
                                $previewSrc = str_starts_with($form->existing_photo_path, '/') || str_starts_with($form->existing_photo_path, 'http')
                                    ? $form->existing_photo_path
                                    : \Illuminate\Support\Facades\Storage::disk('public')->url($form->existing_photo_path);
                            @endphp
                            <div class="mt-3 flex items-center gap-4">
                                <img src="{{ $previewSrc }}" alt="Preview foto" class="h-20 w-20 rounded-[8px] border border-[#E4E4E7] object-cover object-top">
                                <label class="inline-flex items-center gap-2 text-xs font-medium text-[#52525B]">
                                    <input type="checkbox" wire:model="form.remove_photo" class="h-4 w-4 rounded border-[#D4D4D8]">
                                    <span>Hapus foto saat ini</span>
                                </label>
                            </div>
                        @endif
                    </div>

                    <div class="inline-flex rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] p-1">
                        <button type="button" @click="langTab = 'id'" :class="langTab === 'id' ? 'bg-[#0D1C2F] text-white' : 'text-[#52525B]'" class="rounded-[8px] px-4 py-1.5 text-xs font-semibold">{{ __('site.admin.language_id_tab') }}</button>
                        <button type="button" @click="langTab = 'en'" :class="langTab === 'en' ? 'bg-[#0D1C2F] text-white' : 'text-[#52525B]'" class="rounded-[8px] px-4 py-1.5 text-xs font-semibold">{{ __('site.admin.language_en_tab') }}</button>
                    </div>

                    <div x-show="langTab === 'id'" class="space-y-4">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Jabatan (ID) *</label>
                            <input type="text" wire:model.blur="form.position_id" placeholder="Contoh: Direktur Utama" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                            @error('form.position_id') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Biografi (ID)</label>
                            <textarea wire:model.blur="form.bio_id" rows="5" placeholder="Ringkasan latar belakang, pendidikan, dan pengalaman untuk modal biografi." class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]"></textarea>
                            @error('form.bio_id') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div x-show="langTab === 'en'" x-cloak class="space-y-4">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Position (EN)</label>
                            <input type="text" wire:model.blur="form.position_en" placeholder="Example: President Director" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                            @error('form.position_en') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Biography (EN)</label>
                            <textarea wire:model.blur="form.bio_en" rows="5" placeholder="Summary of background, education, and experience for the biography modal." class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]"></textarea>
                            @error('form.bio_en') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="border-t border-[#E4E4E7] pt-4">
                        <label class="inline-flex items-center gap-2 text-sm font-medium text-[#18181B]">
                            <input type="checkbox" wire:model="form.is_active" class="h-4 w-4 rounded border-[#D4D4D8]">
                            <span>{{ __('site.common.active') }}</span>
                        </label>
                    </div>

                    <div class="flex justify-end gap-3 border-t border-[#E4E4E7] pt-4">
                        <button type="button" wire:click="closeModals" class="rounded-[10px] border border-[#D4D4D8] bg-white px-4 py-2 text-sm font-semibold text-[#18181B] hover:bg-[#F4F4F5]">{{ __('site.common.cancel') }}</button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="save,form.photo" class="rounded-[10px] bg-[#212529] px-5 py-2 text-sm font-semibold text-[#EFF1F3] hover:bg-[#181B1E] disabled:opacity-60">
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
